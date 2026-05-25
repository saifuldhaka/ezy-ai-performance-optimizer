<?php
namespace EzyAI;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Smart Script Optimizer
 * Defers, async-loads, or removes scripts based on AI analysis.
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

        if ( ! is_admin() ) {
            // Defer non-critical scripts
            if ( ! empty( $this->settings['defer_scripts'] ) ) {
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

        // AJAX: apply a specific optimization
        add_action( 'wp_ajax_ezy_ai_apply_optimization', [ $this, 'ajax_apply_optimization' ] );
    }

    // ─── Defer / async scripts ───────────────────────────────────────────────
    public function add_defer_async( string $tag, string $handle, string $src ): string {
        // Never defer these critical handles
        $skip = apply_filters( 'ezy_ai_perf_skip_defer', [
            'jquery', 'jquery-core', 'wp-embed',
        ] );
        if ( in_array( $handle, $skip, true ) ) {
            return $tag;
        }
        // Add defer attribute if not present
        if ( strpos( $tag, ' defer' ) === false && strpos( $tag, ' async' ) === false ) {
            $tag = str_replace( ' src=', ' defer src=', $tag );
        }
        return $tag;
    }

    // ─── Preload hints ───────────────────────────────────────────────────────
    public function output_preload_hints(): void {
        // Preload the active theme's main stylesheet
        $stylesheet = get_stylesheet_uri();
        echo '<link rel="preload" href="' . esc_url( $stylesheet ) . '" as="style">' . "\n";
        // Preload Google Fonts if used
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

    // ─── AJAX: Apply a specific optimization ─────────────────────────────────
    public function ajax_apply_optimization(): void {
        check_ajax_referer( 'ezy_ai_perf_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized' );
        }
        $type = sanitize_text_field( wp_unslash( $_POST['optimization_type'] ?? '' ) );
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
        }
        update_option( 'ezy_ai_perf_settings', $settings );
        return [ 'applied' => $type, 'settings' => $settings ];
    }
}
