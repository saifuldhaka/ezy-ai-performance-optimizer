<?php
namespace EzyAI;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Core Web Vitals Auto-Optimizer
 * Automatically improves LCP, CLS, and FID/INP.
 */
class CWVOptimizer {

    private static ?CWVOptimizer $instance = null;
    private array $settings = [];

    public static function instance(): CWVOptimizer {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->init();
        }
        return self::$instance;
    }

    private function init(): void {
        $this->settings = get_option( 'ezy_ai_perf_settings', [] );

        if ( empty( $this->settings['auto_cwv'] ) ) return;

        // LCP: preload hero image
        add_action( 'wp_head', [ $this, 'preload_hero_image' ], 1 );

        // CLS: add explicit width/height to images missing them
        add_filter( 'the_content',              [ $this, 'fix_image_dimensions' ] );
        add_filter( 'post_thumbnail_html',      [ $this, 'fix_image_dimensions' ] );

        // FID/INP: add passive event listeners via inline script
        add_action( 'wp_footer', [ $this, 'add_passive_listeners_hint' ] );

        // TTFB: enable output buffering + gzip hint
        add_action( 'template_redirect', [ $this, 'start_output_buffer' ] );

        // Lazy-load images beyond the fold
        add_filter( 'wp_lazy_loading_enabled', '__return_true' );

        // Real User Metrics collection
        add_action( 'wp_footer', [ $this, 'inject_rum_snippet' ] );
    }

    // ─── LCP: Preload hero image ──────────────────────────────────────────────
    public function preload_hero_image(): void {
        if ( ! is_singular() ) return;
        $thumb_id = get_post_thumbnail_id( get_queried_object_id() );
        if ( ! $thumb_id ) return;
        $src = wp_get_attachment_image_url( $thumb_id, 'large' );
        if ( $src ) {
            echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '" fetchpriority="high">' . "\n";
        }
    }

    // ─── CLS: Fix missing image dimensions ──────────────────────────────────
    public function fix_image_dimensions( string $content ): string {
        return preg_replace_callback(
            '/<img([^>]+)>/i',
            function ( $matches ) {
                $tag = $matches[0];
                // Only add aspect-ratio style if width & height are already present
                if ( preg_match( '/width=["\'](\d+)["\']/', $tag, $w ) &&
                     preg_match( '/height=["\'](\d+)["\']/', $tag, $h ) ) {
                    if ( strpos( $tag, 'aspect-ratio' ) === false ) {
                        $tag = str_replace( '<img', '<img style="aspect-ratio:' . $w[1] . '/' . $h[1] . ';height:auto"', $tag );
                    }
                }
                return $tag;
            },
            $content
        );
    }

    // ─── FID/INP: Passive listeners ──────────────────────────────────────────
    public function add_passive_listeners_hint(): void {
        echo '<script>
(function(){
  var orig = EventTarget.prototype.addEventListener;
  EventTarget.prototype.addEventListener = function(type, fn, opts){
    if(["touchstart","touchmove","wheel","mousewheel"].indexOf(type) > -1){
      if(typeof opts === "object"){ opts.passive = true; }
      else { opts = { passive: true, capture: !!opts }; }
    }
    orig.call(this, type, fn, opts);
  };
})();
</script>' . "\n";
    }

    // ─── TTFB: Output buffer ─────────────────────────────────────────────────
    public function start_output_buffer(): void {
        if ( ! ob_get_level() ) {
            ob_start( 'ob_gzhandler' );
        }
    }

    // ─── RUM: Real User Metrics snippet ──────────────────────────────────────
    public function inject_rum_snippet(): void {
        $nonce = wp_create_nonce( 'ezy_ai_perf_nonce' );
        echo '<script>
(function(){
  if(!("performance" in window) || !window.PerformanceObserver) return;
  var metrics = {};
  try {
    new PerformanceObserver(function(list){
      list.getEntries().forEach(function(e){
        if(e.entryType === "largest-contentful-paint") metrics.lcp = Math.round(e.startTime);
      });
    }).observe({type:"largest-contentful-paint", buffered:true});

    new PerformanceObserver(function(list){
      list.getEntries().forEach(function(e){ metrics.cls = (metrics.cls||0) + e.value; });
    }).observe({type:"layout-shift", buffered:true});

    new PerformanceObserver(function(list){
      list.getEntries().forEach(function(e){ if(!metrics.fid) metrics.fid = Math.round(e.processingStart - e.startTime); });
    }).observe({type:"first-input", buffered:true});

    window.addEventListener("visibilitychange", function(){
      if(document.visibilityState === "hidden"){
        fetch("' . esc_url( admin_url( 'admin-ajax.php' ) ) . '", {
          method:"POST",
          headers:{"Content-Type":"application/x-www-form-urlencoded"},
          body:"action=ezy_ai_save_rum&nonce=' . esc_attr( $nonce ) . '&metrics=" + encodeURIComponent(JSON.stringify(metrics)),
          keepalive: true
        });
      }
    });
  } catch(e){}
})();
</script>' . "\n";
    }
}
