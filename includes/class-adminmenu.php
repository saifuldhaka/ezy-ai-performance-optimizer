<?php
namespace EzyAI;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Admin menu + dashboard pages.
 */
class AdminMenu {

    private static ?AdminMenu $instance = null;

    /** @var string[] Hook suffixes returned by add_*_page() — used to gate asset loading. */
    private array $page_hooks = [];

    public static function instance(): AdminMenu {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->init();
        }
        return self::$instance;
    }

    private function init(): void {
        add_action( 'admin_menu', [ $this, 'register_menus' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
    }

    public function register_menus(): void {
        $this->page_hooks[] = (string) add_menu_page(
            __( 'ezy AI Performance', 'ezy-ai-performance-optimizer' ),
            __( 'ezy AI Performance', 'ezy-ai-performance-optimizer' ),
            'manage_options',
            'ezy-ai-performance-optimizer',
            [ $this, 'render_dashboard' ],
            'dashicons-performance',
            80
        );
        // Note: the first add_submenu_page re-registers the top-level page as "Dashboard" —
        // its hook suffix equals the menu-page hook already captured above, so no need to store it separately.
        add_submenu_page( 'ezy-ai-performance-optimizer', __( 'Dashboard & Scanner', 'ezy-ai-performance-optimizer' ), __( 'Dashboard', 'ezy-ai-performance-optimizer' ), 'manage_options', 'ezy-ai-performance-optimizer', [ $this, 'render_dashboard' ] );
        $this->page_hooks[] = (string) add_submenu_page( 'ezy-ai-performance-optimizer', __( 'Plugin Analyzer', 'ezy-ai-performance-optimizer' ), __( 'Plugin Analyzer', 'ezy-ai-performance-optimizer' ), 'manage_options', 'ezy-ai-perf-plugins',   [ $this, 'render_plugins' ] );
        $this->page_hooks[] = (string) add_submenu_page( 'ezy-ai-performance-optimizer', __( 'Script Optimizer', 'ezy-ai-performance-optimizer' ), __( 'Script Optimizer', 'ezy-ai-performance-optimizer' ), 'manage_options', 'ezy-ai-perf-scripts', [ $this, 'render_scripts' ] );
        $this->page_hooks[] = (string) add_submenu_page( 'ezy-ai-performance-optimizer', __( 'Settings', 'ezy-ai-performance-optimizer' ),     __( 'Settings', 'ezy-ai-performance-optimizer' ),     'manage_options', 'ezy-ai-perf-settings',         [ $this, 'render_settings' ] );
    }

    public function enqueue_assets( string $hook ): void {
        // Use the exact hook suffixes stored at menu-registration time — most reliable method.
        if ( ! in_array( $hook, $this->page_hooks, true ) ) return;

        wp_enqueue_style(
            'ezy-ai-perf-admin',
            EZY_AI_PERF_URL . 'admin/css/admin.css',
            [],
            EZY_AI_PERF_VERSION
        );
        wp_enqueue_script(
            'chart-js',
            EZY_AI_PERF_URL . 'admin/js/chart.umd.min.js',
            [],
            '4.4.0',
            true
        );
        wp_enqueue_script(
            'ezy-ai-perf-admin',
            EZY_AI_PERF_URL . 'admin/js/admin.js',
            [ 'jquery', 'chart-js' ],
            EZY_AI_PERF_VERSION,
            true
        );
        wp_localize_script( 'ezy-ai-perf-admin', 'ezyAiPerfAdmin', [
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'ezy_ai_perf_nonce' ),
            'i18n'    => [
                'scanning'  => __( 'AI Scanning…', 'ezy-ai-performance-optimizer' ),
                'scanDone'  => __( 'Scan Complete!', 'ezy-ai-performance-optimizer' ),
                'applying'  => __( 'Applying fix…', 'ezy-ai-performance-optimizer' ),
                'applied'   => __( 'Fix applied!', 'ezy-ai-performance-optimizer' ),
            ],
        ] );
    }

    // ─── Dashboard ────────────────────────────────────────────────────────────
    public function render_dashboard(): void {
        global $wpdb;
        $log    = get_option( 'ezy_ai_perf_improvement_log', [] );
        $latest = ! empty( $log ) ? end( $log ) : null;

        // Last scan snapshot from DB
        $last_scan = $wpdb->get_row( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
            "SELECT * FROM {$wpdb->prefix}ezy_ai_perf_scans ORDER BY scan_date DESC LIMIT 1",
            ARRAY_A
        );

        // Monthly scan counter (informational — no limit enforced)
        $scan_count_data = get_option( 'ezy_ai_perf_scan_count', [ 'count' => 0, 'month' => '' ] );
        $current_month   = gmdate( 'Y-m' );
        $scan_count      = ( $scan_count_data['month'] === $current_month ) ? (int) $scan_count_data['count'] : 0;

        require EZY_AI_PERF_DIR . 'admin/views/dashboard.php';
    }

    public function render_scanner(): void {
        // Monthly scan counter (informational only — no limit)
        $scan_count_data = get_option( 'ezy_ai_perf_scan_count', [ 'count' => 0, 'month' => '' ] );
        $current_month   = gmdate( 'Y-m' );
        $scan_count      = ( $scan_count_data['month'] === $current_month ) ? (int) $scan_count_data['count'] : 0;
        require EZY_AI_PERF_DIR . 'admin/views/scanner.php';
    }

    public function render_plugins(): void {
        require EZY_AI_PERF_DIR . 'admin/views/plugins.php';
    }

    public function render_scripts(): void {
        require EZY_AI_PERF_DIR . 'admin/views/scripts.php';
    }

    public function render_settings(): void {
        if ( isset( $_POST['ezy_ai_save_settings'] ) && check_admin_referer( 'ezy_ai_settings_nonce' ) ) {
            $new = [
                'defer_scripts'       => ! empty( $_POST['defer_scripts'] ),
                'preload_critical'    => ! empty( $_POST['preload_critical'] ),
                'device_optimization' => ! empty( $_POST['device_optimization'] ),
                'auto_cwv'            => ! empty( $_POST['auto_cwv'] ),
                'woo_aware'           => ! empty( $_POST['woo_aware'] ),
                'weekly_scan'         => ! empty( $_POST['weekly_scan'] ),
                'custom_ai_rules'     => ! empty( $_POST['custom_ai_rules'] ),
                'white_label'         => ! empty( $_POST['white_label'] ),
            ];
            $saved = array_merge( get_option( 'ezy_ai_perf_settings', [] ), $new );
            update_option( 'ezy_ai_perf_settings', $saved );
            echo '<div class="notice notice-success"><p>' . esc_html__( 'Settings saved!', 'ezy-ai-performance-optimizer' ) . '</p></div>';
        }
        $ezy_ai_settings = get_option( 'ezy_ai_perf_settings', [] );
        require EZY_AI_PERF_DIR . 'admin/views/settings.php';
    }
}
