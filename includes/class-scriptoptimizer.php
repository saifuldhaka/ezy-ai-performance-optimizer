<?php
namespace EzyAI;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Smart Script Optimizer
 * Defers, async-loads, or removes scripts based on AI analysis.
 * Captures frontend script inventory via wp_footer for admin display.
 */
class ScriptOptimizer {

    private static ?ScriptOptimizer $instance = null;
    private array $settings = [];

    public static function instance(): ScriptOptimizer {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->init();
        }
        return self::$instance;
    }

    private function init(): void {
        $this->settings = get_option( 'ezy_ai_perf_settings', [] );
        $has_rules      = ! empty( get_option( 'ezy_ai_script_rules', [] ) );

        if ( ! is_admin() ) {
            // Always capture the frontend script inventory silently
            add_action( 'wp_footer', [ $this, 'capture_script_inventory' ], 999 );

            // Apply "remove" rules before output
            if ( $has_rules ) {
                add_action( 'wp_enqueue_scripts', [ $this, 'apply_remove_rules' ], 999 );
            }

            // Defer / async filter — active when global defer ON or per-script rules exist
            if ( ! empty( $this->settings['defer_scripts'] ) || $has_rules ) {
                add_filter( 'script_loader_tag', [ $this, 'add_defer_async' ], 10, 3 );
            }

            // Preload critical assets
            if ( ! empty( $this->settings['preload_critical'] ) ) {
                add_action( 'wp_head', [ $this, 'output_preload_hints' ], 1 );
            }

            // Remove query strings from static resources
            add_filter( 'script_loader_src', [ $this, 'remove_query_string' ], 15 );
            add_filter( 'style_loader_src',  [ $this, 'remove_query_string' ], 15 );

            // Lazy-load iframes
            add_filter( 'the_content', [ $this, 'lazy_load_iframes' ] );
        }

        // AJAX handlers
        add_action( 'wp_ajax_ezy_ai_apply_optimization', [ $this, 'ajax_apply_optimization' ] );
        add_action( 'wp_ajax_ezy_ai_get_scripts',        [ $this, 'ajax_get_scripts' ] );
        add_action( 'wp_ajax_ezy_ai_save_script_rule',   [ $this, 'ajax_save_script_rule' ] );
    }

    // ─── Capture frontend script inventory ───────────────────────────────────
    public function capture_script_inventory(): void {
        global $wp_scripts, $wp_styles;

        $req_uri = isset( $_SERVER['REQUEST_URI'] )
            ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) )
            : '/';

        $inventory = [
            'scripts'      => [],
            'styles'       => [],
            'captured_at'  => current_time( 'mysql' ),
            'captured_url' => $req_uri,
        ];

        if ( ! empty( $wp_scripts->registered ) ) {
            $queued = $wp_scripts->queue ?? [];
            foreach ( $wp_scripts->registered as $handle => $script ) {
                if ( ! in_array( $handle, $queued, true ) ) continue;
                if ( ! $script->src ) continue;
                $inventory['scripts'][] = [
                    'handle' => $handle,
                    'src'    => $script->src,
                    'deps'   => $script->deps,
                    'type'   => 'js',
                ];
            }
        }

        if ( ! empty( $wp_styles->registered ) ) {
            $queued = $wp_styles->queue ?? [];
            foreach ( $wp_styles->registered as $handle => $style ) {
                if ( ! in_array( $handle, $queued, true ) ) continue;
                if ( ! $style->src ) continue;
                $inventory['styles'][] = [
                    'handle' => $handle,
                    'src'    => $style->src,
                    'deps'   => $style->deps,
                    'type'   => 'css',
                ];
            }
        }

        set_transient( 'ezy_ai_script_inventory', $inventory, DAY_IN_SECONDS );
    }

    // ─── Apply remove rules on frontend ──────────────────────────────────────
    public function apply_remove_rules(): void {
        $rules = get_option( 'ezy_ai_script_rules', [] );
        foreach ( $rules as $handle => $rule ) {
            if ( 'remove' === $rule ) {
                wp_dequeue_script( $handle );
                wp_dequeue_style( $handle );
            }
        }
    }

    // ─── Defer / async scripts ───────────────────────────────────────────────
    public function add_defer_async( string $tag, string $handle, string $src ): string {
        $rules    = get_option( 'ezy_ai_script_rules', [] );
        $per_rule = $rules[ $handle ] ?? 'auto';

        // Explicit async rule
        if ( 'async' === $per_rule ) {
            if ( strpos( $tag, ' async' ) === false ) {
                $tag = str_replace( ' src=', ' async src=', $tag );
            }
            return $tag;
        }

        // Never defer these critical handles
        $skip = apply_filters( 'ezy_ai_perf_skip_defer', [
            'jquery', 'jquery-core', 'wp-embed',
        ] );
        if ( in_array( $handle, $skip, true ) ) {
            return $tag;
        }

        // Defer if: per-script rule is defer OR global defer is on
        if ( 'defer' === $per_rule || ( 'auto' === $per_rule && ! empty( $this->settings['defer_scripts'] ) ) ) {
            if ( strpos( $tag, ' defer' ) === false && strpos( $tag, ' async' ) === false ) {
                $tag = str_replace( ' src=', ' defer src=', $tag );
            }
        }

        return $tag;
    }

    // ─── Preload hints ───────────────────────────────────────────────────────
    public function output_preload_hints(): void {
        $stylesheet = get_stylesheet_uri();
        echo '<link rel="preload" href="' . esc_url( $stylesheet ) . '" as="style">' . "\n";
        if ( $this->uses_google_fonts() ) {
            echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>' . "\n";
            echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
        }
    }

    // ─── Remove query strings ────────────────────────────────────────────────
    public function remove_query_string( string $src ): string {
        if ( strpos( $src, '?ver=' ) !== false || strpos( $src, '&ver=' ) !== false ) {
            $src = remove_query_arg( 'ver', $src );
        }
        return $src;
    }

    // ─── Lazy-load iframes ───────────────────────────────────────────────────
    public function lazy_load_iframes( string $content ): string {
        return preg_replace( '/<iframe(?![^>]*loading=)/i', '<iframe loading="lazy"', $content );
    }

    // ─── Google Fonts check ──────────────────────────────────────────────────
    private function uses_google_fonts(): bool {
        global $wp_styles;
        if ( empty( $wp_styles->registered ) ) return false;
        foreach ( $wp_styles->registered as $style ) {
            if ( $style->src && strpos( $style->src, 'fonts.googleapis.com' ) !== false ) {
                return true;
            }
        }
        return false;
    }

    // ─── AJAX: Get script inventory ──────────────────────────────────────────
    public function ajax_get_scripts(): void {
        check_ajax_referer( 'ezy_ai_perf_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
        }

        $rules     = get_option( 'ezy_ai_script_rules', [] );
        $inventory = get_transient( 'ezy_ai_script_inventory' );

        if ( false === $inventory ) {
            // Fallback: fetch homepage and parse <script> / <link> tags
            $response = wp_remote_get( // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.wp_remote_get_wp_remote_get
                home_url( '/' ),
                [
                    'timeout'    => 15,
                    'sslverify'  => false,
                    'user-agent' => 'EzyAI-ScriptScanner/1.0',
                ]
            );

            if ( is_wp_error( $response ) ) {
                wp_send_json_error( 'Could not scan frontend. Visit your site homepage once, then try again.' );
                return;
            }

            $body    = wp_remote_retrieve_body( $response );
            $scripts = [];
            $styles  = [];

            preg_match_all( '/<script[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $body, $sm );
            foreach ( $sm[1] as $src ) {
                $handle    = sanitize_key( basename( (string) wp_parse_url( $src, PHP_URL_PATH ), '.js' ) );
                $scripts[] = [ 'handle' => $handle, 'src' => $src, 'type' => 'js', 'deps' => [] ];
            }

            preg_match_all( '/<link[^>]+rel=["\']stylesheet["\'][^>]+href=["\']([^"\']+)["\'][^>]*>/i', $body, $lm );
            foreach ( $lm[1] as $src ) {
                $handle   = sanitize_key( basename( (string) wp_parse_url( $src, PHP_URL_PATH ), '.css' ) );
                $styles[] = [ 'handle' => $handle, 'src' => $src, 'type' => 'css', 'deps' => [] ];
            }

            $inventory = [
                'scripts'      => $scripts,
                'styles'       => $styles,
                'captured_at'  => current_time( 'mysql' ),
                'captured_url' => '/ (live fetch)',
            ];
        }

        $all_assets = array_merge(
            $inventory['scripts'] ?? [],
            $inventory['styles']  ?? []
        );

        foreach ( $all_assets as &$asset ) {
            $asset['rule'] = $rules[ $asset['handle'] ] ?? 'auto';
        }
        unset( $asset );

        wp_send_json_success( [
            'assets'       => $all_assets,
            'captured_at'  => $inventory['captured_at']  ?? '',
            'captured_url' => $inventory['captured_url'] ?? '/',
            'total'        => count( $all_assets ),
            'rules_count'  => count( $rules ),
        ] );
    }

    // ─── AJAX: Save a per-script rule ─────────────────────────────────────────
    public function ajax_save_script_rule(): void {
        check_ajax_referer( 'ezy_ai_perf_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
        }

        $handle = sanitize_text_field( wp_unslash( isset( $_POST['handle'] ) ? $_POST['handle'] : '' ) );
        $rule   = sanitize_text_field( wp_unslash( isset( $_POST['rule'] )   ? $_POST['rule']   : 'auto' ) );

        if ( ! $handle ) {
            wp_send_json_error( 'Invalid handle' );
            return;
        }

        $valid = [ 'auto', 'defer', 'async', 'remove' ];
        if ( ! in_array( $rule, $valid, true ) ) {
            wp_send_json_error( 'Invalid rule' );
            return;
        }

        $rules = get_option( 'ezy_ai_script_rules', [] );
        if ( 'auto' === $rule ) {
            unset( $rules[ $handle ] );
        } else {
            $rules[ $handle ] = $rule;
        }
        update_option( 'ezy_ai_script_rules', $rules );

        wp_send_json_success( [
            'handle'      => $handle,
            'rule'        => $rule,
            'total_rules' => count( $rules ),
        ] );
    }

    // ─── AJAX: Apply a global optimization ───────────────────────────────────
    public function ajax_apply_optimization(): void {
        check_ajax_referer( 'ezy_ai_perf_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
        }
        $type   = sanitize_text_field( wp_unslash( isset( $_POST['optimization_type'] ) ? $_POST['optimization_type'] : '' ) );
        $result = $this->apply( $type );
        wp_send_json_success( $result );
    }

    public function apply( string $type ): array {
        $settings = get_option( 'ezy_ai_perf_settings', [] );
        switch ( $type ) {
            case 'defer_scripts':
                $settings['defer_scripts'] = true;
                break;
            case 'preload_critical':
                $settings['preload_critical'] = true;
                break;
            case 'disable_defer':
                $settings['defer_scripts'] = false;
                break;
            case 'disable_preload':
                $settings['preload_critical'] = false;
                break;
        }
        update_option( 'ezy_ai_perf_settings', $settings );
        return [ 'applied' => $type, 'settings' => $settings ];
    }
}
