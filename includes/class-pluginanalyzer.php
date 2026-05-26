<?php
namespace EzyAI;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Plugin Analyzer
 * Detects heavy plugins/themes and suggests lightweight replacements.
 */
class PluginAnalyzer {

    private static ?PluginAnalyzer $instance = null;

    // Replacement suggestions database
    private const REPLACEMENTS = [
        'revslider'        => [ 'name' => 'Slider Revolution',    'replace' => 'Swiper.js (free) or MetaSlider',        'saving' => '~400KB JS removed' ],
        'js_composer'      => [ 'name' => 'WPBakery Page Builder', 'replace' => 'Kadence Blocks or Gutenberg',           'saving' => '~300KB JS removed' ],
        'wpml-multilingual-cms' => [ 'name' => 'WPML',            'replace' => 'Polylang (lighter, free)',               'saving' => '~50ms TTFB reduction' ],
        'wordfence'        => [ 'name' => 'Wordfence',            'replace' => 'Cloudflare WAF (zero server load)',      'saving' => '~200ms per request' ],
        'contact-form-7'   => [ 'name' => 'Contact Form 7',       'replace' => 'WPForms Lite or Fluent Forms',           'saving' => '~80KB CSS/JS per page' ],
        'disqus-comment-system' => [ 'name' => 'Disqus Comments', 'replace' => 'Native WP comments (load Disqus async)', 'saving' => '~300KB third-party JS' ],
        'google-analytics-for-wordpress' => [ 'name' => 'MonsterInsights', 'replace' => 'Use native GA4 tag via header', 'saving' => '~100KB JS removed' ],
    ];

    public static function instance(): PluginAnalyzer {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->init();
        }
        return self::$instance;
    }

    private function init(): void {
        add_action( 'wp_ajax_ezy_ai_get_plugin_report', [ $this, 'ajax_get_report' ] );
    }

    public function ajax_get_report(): void {
        check_ajax_referer( 'ezy_ai_perf_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
            return;
        }
        // get_plugin_data() lives in wp-admin/includes/plugin.php — ensure it is loaded during AJAX.
        if ( ! function_exists( 'get_plugin_data' ) ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }
        wp_send_json_success( $this->generate_report() );
    }

    public function generate_report(): array {
        $active  = get_option( 'active_plugins', [] );
        $report  = [];

        foreach ( $active as $plugin_path ) {
            $slug = dirname( $plugin_path );
            $data = get_plugin_data( WP_PLUGIN_DIR . '/' . $plugin_path, false, false );
            $impact = 'low';
            $suggestion = '';

            if ( isset( self::REPLACEMENTS[ $slug ] ) ) {
                $info       = self::REPLACEMENTS[ $slug ];
                $impact     = 'high';
                $suggestion = 'Replace with ' . $info['replace'] . '. Estimated saving: ' . $info['saving'];
            }

            $report[] = [
                'slug'       => $slug,
                'name'       => $data['Name'] ?? $slug,
                'version'    => $data['Version'] ?? 'N/A',
                'impact'     => $impact,
                'suggestion' => $suggestion,
            ];
        }

        // Sort by impact
        usort( $report, function ( $a, $b ) {
            $order = [ 'critical' => 0, 'high' => 1, 'medium' => 2, 'low' => 3 ];
            return ( $order[ $a['impact'] ] ?? 4 ) <=> ( $order[ $b['impact'] ] ?? 4 );
        } );

        return $report;
    }
}
