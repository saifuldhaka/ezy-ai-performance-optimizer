<?php
/**
 * Plugin Name: Ezy AI Performance Optimizer
 * Plugin URI:         https://github.com/saifuldhaka/ezy-ai-performance-optimizer/
 * Description: The AI-powered WordPress performance plugin that actually makes your site faster. Scans every script, image, and plugin on your site, identifies real bottlenecks, and automatically applies targeted fixes — smart script deferral, lazy loading, LCP preload, WooCommerce-aware optimization, and device-specific rules. Watch your Core Web Vitals (LCP, CLS, INP, TTFB) improve with zero manual effort. Runs weekly auto-scans via WP-Cron and emails you a performance digest. All features unlocked — no upsells, no limits.
 * Version:     2.1.1
 * Author:      eHut.tech
 * Author URI:  https://ehut.tech/
 * License:     GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ezy-ai-performance-optimizer
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ─── Constants ──────────────────────────────────────────────────────────────
define( 'EZY_AI_PERF_VERSION',   '2.1.1' );
define( 'EZY_AI_PERF_FILE',      __FILE__ );
define( 'EZY_AI_PERF_DIR',       plugin_dir_path( __FILE__ ) );
define( 'EZY_AI_PERF_URL',       plugin_dir_url( __FILE__ ) );
define( 'EZY_AI_PERF_BASENAME',  plugin_basename( __FILE__ ) );

// ─── Autoloader ─────────────────────────────────────────────────────────────
spl_autoload_register( function ( $class ) {
    $prefix = 'EzyAI\\';
    $base   = EZY_AI_PERF_DIR . 'includes/';
    if ( strncmp( $prefix, $class, strlen( $prefix ) ) !== 0 ) {
        return;
    }
    $relative = str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) );
    $file     = $base . 'class-' . strtolower( str_replace( '_', '-', $relative ) ) . '.php';
    if ( file_exists( $file ) ) {
        require $file;
    }
} );

// ─── Bootstrap ──────────────────────────────────────────────────────────────
require_once EZY_AI_PERF_DIR . 'includes/class-plugin.php';

function ezy_ai_perf() {
    return \EzyAI\Plugin::instance();
}
ezy_ai_perf();

// ─── Activation / Deactivation ──────────────────────────────────────────────
register_activation_hook(   __FILE__, [ 'EzyAI\\Plugin', 'activate'   ] );
register_deactivation_hook( __FILE__, [ 'EzyAI\\Plugin', 'deactivate' ] );
