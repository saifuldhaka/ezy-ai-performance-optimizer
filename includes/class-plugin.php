<?php
namespace EzyAI;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Main plugin singleton.
 */
final class Plugin {

    private static ?Plugin $instance = null;

    public static function instance(): Plugin {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->init();
        }
        return self::$instance;
    }

    private function __construct() {}

    private function init(): void {
        // Load translations
        // Boot modules
        Scanner::instance();
        ScriptOptimizer::instance();
        CWVOptimizer::instance();
        DeviceOptimizer::instance();
        PluginAnalyzer::instance();
        Scheduler::instance();

        // Admin
        if ( is_admin() ) {
            AdminMenu::instance();
        }

        // Front-end optimizations (outside admin)
        if ( ! is_admin() ) {
            add_action( 'wp_enqueue_scripts', [ $this, 'frontend_assets' ], 999 );
        }
    }

    public function frontend_assets(): void {
        wp_enqueue_script(
            'ezy-ai-perf-frontend',
            EZY_AI_PERF_URL . 'assets/js/frontend.js',
            [],
            EZY_AI_PERF_VERSION,
            true
        );
        wp_localize_script( 'ezy-ai-perf-frontend', 'ezyAiPerf', [
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'ezy_ai_perf_nonce' ),
            'device'  => wp_is_mobile() ? 'mobile' : 'desktop',
        ] );
    }

    // ─── Lifecycle ──────────────────────────────────────────────────────────
    public static function activate(): void {
        // Create DB tables
        global $wpdb;
        $charset = $wpdb->get_charset_collate();

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        // Run each table creation separately — dbDelta works most reliably with one statement per call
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

        // Default options
        add_option( 'ezy_ai_perf_settings', [
            'defer_scripts'         => true,
            'preload_critical'      => true,
            'device_optimization'   => true,
            'auto_cwv'              => true,
            'weekly_scan'           => true,
            'ai_credits'            => 10,
            'subscription'          => 'free',
        ] );

        // Schedule weekly scan
        if ( ! wp_next_scheduled( 'ezy_ai_perf_weekly_scan' ) ) {
            wp_schedule_event( time(), 'weekly', 'ezy_ai_perf_weekly_scan' );
        }

        flush_rewrite_rules();
    }

    public static function deactivate(): void {
        wp_clear_scheduled_hook( 'ezy_ai_perf_weekly_scan' );
        flush_rewrite_rules();
    }
}
