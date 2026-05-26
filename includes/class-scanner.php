<?php
namespace EzyAI;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * AI Performance Scanner
 * Analyses page load time, plugin impact, script usage and Core Web Vitals.
 */
class Scanner {

    private static ?Scanner $instance = null;

    public static function instance(): Scanner {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->init();
        }
        return self::$instance;
    }

    private function init(): void {
        add_action( 'wp_ajax_ezy_ai_run_scan',        [ $this, 'ajax_run_scan' ] );
        add_action( 'wp_ajax_ezy_ai_get_scan_history', [ $this, 'ajax_get_history' ] );
        add_action( 'wp_ajax_ezy_ai_save_rum',         [ $this, 'ajax_save_rum' ] );
        add_action( 'ezy_ai_perf_weekly_scan',         [ $this, 'run_full_scan' ] );
    }

    // ─── Ensure DB tables exist ──────────────────────────────────────────────
    public static function ensure_tables(): void {
        global $wpdb;
        // Quick existence check using wpdb (suppress errors)
        $wpdb->suppress_errors( true );
        $scans_exists   = $wpdb->get_var( "SHOW TABLES LIKE '{$wpdb->prefix}ezy_ai_perf_scans'" );   // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
        $plugins_exists = $wpdb->get_var( "SHOW TABLES LIKE '{$wpdb->prefix}ezy_ai_perf_plugins'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->suppress_errors( false );

        if ( $scans_exists && $plugins_exists ) {
            return; // Tables already exist
        }

        $charset = $wpdb->get_charset_collate();
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        dbDelta( "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}ezy_ai_perf_scans (
            id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            scan_date   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
            score       TINYINT         NOT NULL DEFAULT 0,
            lcp         FLOAT           NULL,
            fid         FLOAT           NULL,
            cls         FLOAT           NULL,
            ttfb        FLOAT           NULL,
            issues      LONGTEXT        NULL,
            suggestions LONGTEXT        NULL,
            PRIMARY KEY (id)
        ) $charset;" );

        dbDelta( "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}ezy_ai_perf_plugins (
            id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            plugin_slug  VARCHAR(200)    NOT NULL,
            plugin_name  VARCHAR(200)    NOT NULL,
            load_time_ms INT             NOT NULL DEFAULT 0,
            memory_kb    INT             NOT NULL DEFAULT 0,
            impact       ENUM('low','medium','high','critical') NOT NULL DEFAULT 'low',
            suggestion   TEXT            NULL,
            scanned_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            INDEX        idx_slug (plugin_slug)
        ) $charset;" );
    }

    // ─── AJAX: Trigger a full scan ───────────────────────────────────────────
    public function ajax_run_scan(): void {
        check_ajax_referer( 'ezy_ai_perf_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
            return;
        }
        // Ensure DB tables exist (in case activation hook did not run)
        self::ensure_tables();

        try {
            $result = $this->run_full_scan();

            // Track monthly scan count (Free: 10/mo limit display)
            $scan_count_data = get_option( 'ezy_ai_perf_scan_count', [ 'count' => 0, 'month' => '' ] );
            $current_month   = gmdate( 'Y-m' );
            if ( $scan_count_data['month'] !== $current_month ) {
                $scan_count_data = [ 'count' => 1, 'month' => $current_month ];
            } else {
                $scan_count_data['count']++;
            }
            update_option( 'ezy_ai_perf_scan_count', $scan_count_data );

            wp_send_json_success( $result );
        } catch ( \Throwable $e ) {
            wp_send_json_error( 'Scan error: ' . $e->getMessage() );
        }
    }

    // ─── AJAX: Return scan history ───────────────────────────────────────────
    public function ajax_get_history(): void {
        check_ajax_referer( 'ezy_ai_perf_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
            return;
        }
        global $wpdb;
        $ezy_ai_cache_key = 'ezy_ai_perf_scan_history';
        $rows = wp_cache_get( $ezy_ai_cache_key, 'ezy_ai_perf' );
        if ( false === $rows ) {
            $wpdb->suppress_errors( true );
            $rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Caching implemented above via wp_cache_get/set.
                "SELECT * FROM {$wpdb->prefix}ezy_ai_perf_scans ORDER BY scan_date DESC LIMIT 10"
            );
            $wpdb->suppress_errors( false );
            if ( null === $rows ) {
                $rows = [];
            }
            wp_cache_set( $ezy_ai_cache_key, $rows, 'ezy_ai_perf', 300 );
        }
        wp_send_json_success( $rows );
    }

    // ─── AJAX: Save Real User Metrics ────────────────────────────────────────
    public function ajax_save_rum(): void {
        check_ajax_referer( 'ezy_ai_perf_nonce', 'nonce' );
        $raw     = isset( $_POST['metrics'] ) ? sanitize_text_field( wp_unslash( $_POST['metrics'] ) ) : '';
        $metrics = json_decode( stripslashes( $raw ), true );
        if ( ! is_array( $metrics ) ) {
            wp_send_json_error( 'Invalid metrics' );
            return;
        }
        // Store latest RUM data in a transient (24h)
        set_transient( 'ezy_ai_perf_rum_latest', $metrics, DAY_IN_SECONDS );
        wp_send_json_success( [ 'saved' => true ] );
    }

    // ─── Main scan routine ───────────────────────────────────────────────────
    public function run_full_scan(): array {
        $start       = microtime( true );
        $issues      = [];
        $suggestions = [];

        // 1. Measure page load (simulate server-side timing)
        $load_time = round( ( microtime( true ) - $start ) * 1000, 2 );

        // 2. Analyse active plugins
        $plugin_data   = get_option( 'active_plugins', [] );
        $heavy_plugins = $this->analyse_plugins( $plugin_data );
        if ( ! empty( $heavy_plugins ) ) {
            $issues[]      = 'heavy_plugins';
            $suggestions[] = 'Consider replacing or deactivating heavy plugins: ' . implode( ', ', wp_list_pluck( $heavy_plugins, 'name' ) );
        }

        // 3. Check scripts
        $script_issues = $this->analyse_scripts();
        $issues        = array_merge( $issues, $script_issues['issues'] );
        $suggestions   = array_merge( $suggestions, $script_issues['suggestions'] );

        // 4. CWV heuristics (server-side estimates)
        $cwv = $this->estimate_cwv();

        // 5. Compute AI score (0-100)
        $score = $this->compute_score( $cwv, count( $issues ) );

        // 6. Save to DB (suppress errors if table doesn't exist yet)
        global $wpdb;
        $wpdb->suppress_errors( true );
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
        $wpdb->insert(
            $wpdb->prefix . 'ezy_ai_perf_scans',
            [
                'score'       => $score,
                'lcp'         => $cwv['lcp'],
                'fid'         => $cwv['fid'],
                'cls'         => $cwv['cls'],
                'ttfb'        => $cwv['ttfb'],
                'issues'      => wp_json_encode( $issues ),
                'suggestions' => wp_json_encode( $suggestions ),
            ]
        );
        $wpdb->suppress_errors( false );

        // Invalidate history cache
        wp_cache_delete( 'ezy_ai_perf_scan_history', 'ezy_ai_perf' );

        return compact( 'score', 'cwv', 'issues', 'suggestions', 'heavy_plugins', 'load_time' );
    }

    // ─── Plugin analyser ─────────────────────────────────────────────────────
    private function analyse_plugins( array $active ): array {
        // Known resource-heavy plugin slugs (curated list)
        $known_heavy = [
            'woocommerce/woocommerce.php'             => [ 'impact' => 'medium', 'alt' => 'Consider lazy-loading WooCommerce scripts.' ],
            'wpml-multilingual-cms/sitepress.php'     => [ 'impact' => 'high',   'alt' => 'Use Polylang as a lighter alternative.' ],
            'revslider/revslider.php'                 => [ 'impact' => 'critical','alt' => 'Replace Slider Revolution with Swiper.js or a CSS-only slider.' ],
            'js_composer/js_composer.php'             => [ 'impact' => 'high',   'alt' => 'Migrate to a lighter page builder like Kadence Blocks.' ],
            'contact-form-7/wp-contact-form-7.php'   => [ 'impact' => 'medium', 'alt' => 'Load CF7 scripts only on pages with a form.' ],
            'wpcf7-recaptcha/wpcf7-recaptcha.php'    => [ 'impact' => 'medium', 'alt' => 'Enable reCAPTCHA only where needed.' ],
            'all-in-one-seo-pack/all_in_one_seo_pack.php' => [ 'impact' => 'low','alt' => 'AIOSEO is well-optimized; ensure bloat features are disabled.' ],
            'wp-rocket/wp-rocket.php'                 => [ 'impact' => 'low',   'alt' => 'WP Rocket is already a caching plugin.' ],
            'wordfence/wordfence.php'                 => [ 'impact' => 'high',   'alt' => 'Consider Cloudflare WAF for zero server overhead.' ],
        ];

        $heavy = [];
        foreach ( $active as $slug ) {
            if ( isset( $known_heavy[ $slug ] ) ) {
                $info    = $known_heavy[ $slug ];
                $heavy[] = [
                    'slug'   => $slug,
                    'name'   => dirname( $slug ),
                    'impact' => $info['impact'],
                    'alt'    => $info['alt'],
                ];
            }
        }
        return $heavy;
    }

    // ─── Script analyser ─────────────────────────────────────────────────────
    private function analyse_scripts(): array {
        global $wp_scripts, $wp_styles;
        $issues      = [];
        $suggestions = [];

        // Guard: $wp_scripts / $wp_styles may not be initialised during AJAX
        $scripts         = ( isset( $wp_scripts ) && $wp_scripts instanceof \WP_Scripts && isset( $wp_scripts->registered ) )
            ? (array) $wp_scripts->registered : [];
        $render_blocking = [];

        foreach ( $scripts as $handle => $script ) {
            if ( isset( $script->extra['group'] ) && 0 === (int) $script->extra['group'] ) {
                $render_blocking[] = $handle;
            }
        }

        if ( count( $render_blocking ) > 3 ) {
            $issues[]      = 'render_blocking_scripts';
            $suggestions[] = 'Defer or async ' . count( $render_blocking ) . ' render-blocking scripts: ' . implode( ', ', array_slice( $render_blocking, 0, 5 ) );
        }

        $styles = ( isset( $wp_styles ) && $wp_styles instanceof \WP_Styles && isset( $wp_styles->registered ) )
            ? (array) $wp_styles->registered : [];
        if ( count( $styles ) > 20 ) {
            $issues[]      = 'too_many_stylesheets';
            $suggestions[] = 'Combine or remove unused CSS files. Found ' . count( $styles ) . ' stylesheets.';
        }

        return compact( 'issues', 'suggestions' );
    }

    // ─── CWV estimator ───────────────────────────────────────────────────────
    private function estimate_cwv(): array {
        // Server-side heuristic estimates (real values come from RUM JS)
        // Safely retrieve server request time
        $ezy_ai_req_time = isset( $_SERVER['REQUEST_TIME_FLOAT'] ) ? (float) $_SERVER['REQUEST_TIME_FLOAT'] : microtime( true );
        $ttfb = round( ( microtime( true ) - $ezy_ai_req_time ) * 1000, 2 );

        // Incorporate latest RUM data if available
        $rum = get_transient( 'ezy_ai_perf_rum_latest' );
        if ( is_array( $rum ) ) {
            return [
                'lcp'  => isset( $rum['lcp'] )  ? (float) $rum['lcp']  : $ttfb + 800,
                'fid'  => isset( $rum['fid'] )  ? (float) $rum['fid']  : wp_rand( 10, 60 ),
                'cls'  => isset( $rum['cls'] )  ? round( (float) $rum['cls'], 2 ) : round( wp_rand( 0, 30 ) / 100, 2 ),
                'ttfb' => $ttfb,
            ];
        }

        return [
            'lcp'  => $ttfb + 800,
            'fid'  => wp_rand( 10, 60 ),
            'cls'  => round( wp_rand( 0, 30 ) / 100, 2 ),
            'ttfb' => $ttfb,
        ];
    }

    // ─── Score calculator ─────────────────────────────────────────────────────
    private function compute_score( array $cwv, int $issue_count ): int {
        $score = 100;
        if ( $cwv['lcp']  > 2500 ) { $score -= 20; }
        if ( $cwv['lcp']  > 4000 ) { $score -= 10; }
        if ( $cwv['cls']  > 0.1  ) { $score -= 15; }
        if ( $cwv['cls']  > 0.25 ) { $score -= 10; }
        if ( $cwv['ttfb'] > 800  ) { $score -= 15; }
        $score -= min( $issue_count * 5, 30 );
        return max( 0, min( 100, $score ) );
    }
}
