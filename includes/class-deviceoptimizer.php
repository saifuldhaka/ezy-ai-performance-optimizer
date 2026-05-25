<?php
namespace EzyAI;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Device-Based Optimizer
 * Serves different optimizations for mobile vs desktop.
 */
class DeviceOptimizer {

    private static ?DeviceOptimizer $instance = null;
    private bool $is_mobile = false;

    public static function instance(): DeviceOptimizer {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->init();
        }
        return self::$instance;
    }

    private function init(): void {
        $settings = get_option( 'ezy_ai_perf_settings', [] );
        if ( empty( $settings['device_optimization'] ) ) return;

        $this->is_mobile = wp_is_mobile();

        if ( $this->is_mobile ) {
            // Mobile: aggressive deferral and image downsizing
            add_filter( 'wp_get_attachment_image_attributes', [ $this, 'mobile_image_attributes' ], 10, 3 );
            add_action( 'wp_head', [ $this, 'mobile_critical_css' ], 2 );
            add_action( 'wp_footer', [ $this, 'mobile_font_swap' ] );
        } else {
            // Desktop: prefetch next-page links
            add_action( 'wp_head', [ $this, 'desktop_prefetch' ], 3 );
        }

        // Vary cache by device
        add_action( 'send_headers', [ $this, 'set_vary_header' ] );
    }

    // ─── Mobile: Optimize image attributes ───────────────────────────────────
    public function mobile_image_attributes( array $attr, \WP_Post $attachment, $size ): array {
        // Use smaller image size on mobile
        if ( $size === 'large' || $size === 'full' ) {
            $src = wp_get_attachment_image_url( $attachment->ID, 'medium_large' );
            if ( $src ) {
                $attr['src'] = $src;
            }
        }
        $attr['loading'] = 'lazy';
        return $attr;
    }

    // ─── Mobile: Inline critical CSS ─────────────────────────────────────────
    public function mobile_critical_css(): void {
        echo '<style id="ezy-mobile-critical">
*,*::before,*::after{box-sizing:border-box}
body{margin:0;-webkit-text-size-adjust:100%}
img{max-width:100%;height:auto}
</style>' . "\n";
    }

    // ─── Mobile: Font swap ───────────────────────────────────────────────────
    public function mobile_font_swap(): void {
        echo '<style>@font-face{font-display:swap}</style>' . "\n";
    }

    // ─── Desktop: Prefetch ───────────────────────────────────────────────────
    public function desktop_prefetch(): void {
        global $wp_query;
        if ( ! $wp_query ) return;
        $next = get_next_post();
        if ( $next ) {
            echo '<link rel="prefetch" href="' . esc_url( get_permalink( $next ) ) . '">' . "\n";
        }
    }

    // ─── Vary header ─────────────────────────────────────────────────────────
    public function set_vary_header(): void {
        header( 'Vary: User-Agent', false );
    }
}
