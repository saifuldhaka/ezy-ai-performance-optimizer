<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="ezy-wrap">
  <div class="ezy-header">
    <div>
      <h1><?php esc_html_e( 'Settings', 'ezy-ai-performance-optimizer' ); ?></h1>
      <p><?php esc_html_e( 'Configure AI optimisation behaviour for your site.', 'ezy-ai-performance-optimizer' ); ?></p>
    </div>
  </div>

  <!-- Two-column layout: Settings (left) + Donate (right) -->
  <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap">

    <!-- ── Settings Form (left) ──────────────────────────────────────────── -->
    <div style="flex:1 1 560px;min-width:0">
      <div class="ezy-card">
        <form method="post">
          <?php wp_nonce_field( 'ezy_ai_settings_nonce' ); ?>

          <?php
          $ezy_ai_settings = get_option( 'ezy_ai_perf_settings', [] );

          $ezy_ai_sections = [
            [
              'icon'  => '⚙️',
              'label' => __( 'Performance', 'ezy-ai-performance-optimizer' ),
              'rows'  => [
                [ 'defer_scripts',       __( 'Smart Script Deferral', 'ezy-ai-performance-optimizer' ),       __( 'AI defers non-critical JavaScript automatically to reduce render-blocking.', 'ezy-ai-performance-optimizer' ) ],
                [ 'preload_critical',    __( 'Preload Critical Assets', 'ezy-ai-performance-optimizer' ),     __( 'Preloads your main stylesheet and hero image for faster LCP.', 'ezy-ai-performance-optimizer' ) ],
                [ 'auto_cwv',            __( 'Auto Core Web Vitals Fix', 'ezy-ai-performance-optimizer' ),    __( 'Automatically apply LCP, CLS, and FID improvements on every page load.', 'ezy-ai-performance-optimizer' ) ],
                [ 'device_optimization', __( 'Device-Based Optimization', 'ezy-ai-performance-optimizer' ),  __( 'Serve mobile-specific optimizations to reduce payload on small screens.', 'ezy-ai-performance-optimizer' ) ],
                [ 'woo_aware',           __( 'WooCommerce-Aware Mode', 'ezy-ai-performance-optimizer' ),      __( 'Skip cart, checkout, and account pages from aggressive optimization.', 'ezy-ai-performance-optimizer' ) ],
              ],
            ],
            [
              'icon'  => '🤖',
              'label' => __( 'AI & Automation', 'ezy-ai-performance-optimizer' ),
              'rows'  => [
                [ 'weekly_scan',     __( 'Weekly AI Learning Scan', 'ezy-ai-performance-optimizer' ), __( 'Run an automated scan every week and apply safe improvements continuously.', 'ezy-ai-performance-optimizer' ) ],
                [ 'custom_ai_rules', __( 'Custom AI Rules', 'ezy-ai-performance-optimizer' ),         __( 'Define per-script rules: defer, async, preload, or exclude from optimization.', 'ezy-ai-performance-optimizer' ) ],
              ],
            ],
            [
              'icon'  => '📄',
              'label' => __( 'Reports', 'ezy-ai-performance-optimizer' ),
              'rows'  => [
                [ 'white_label', __( 'White-Label Reports', 'ezy-ai-performance-optimizer' ), __( 'Generate branded HTML performance reports with your logo and company name.', 'ezy-ai-performance-optimizer' ) ],
              ],
            ],
          ];

          foreach ( $ezy_ai_sections as $ezy_ai_section ) :
          ?>
          <div class="ezy-section-title" style="margin-bottom:16px;margin-top:28px">
            <span><?php echo esc_html( $ezy_ai_section['icon'] ); ?></span>
            <?php echo esc_html( $ezy_ai_section['label'] ); ?>
          </div>
          <?php foreach ( $ezy_ai_section['rows'] as $ezy_ai_row ) :
            list( $ezy_ai_key, $ezy_ai_label, $ezy_ai_desc ) = $ezy_ai_row;
            $ezy_ai_checked = ! empty( $ezy_ai_settings[ $ezy_ai_key ] );
          ?>
          <div class="ezy-settings-row">
            <div>
              <div class="ezy-settings-label"><?php echo esc_html( $ezy_ai_label ); ?></div>
              <div class="ezy-settings-desc"><?php echo esc_html( $ezy_ai_desc ); ?></div>
            </div>
            <label class="ezy-toggle">
              <input type="checkbox" name="<?php echo esc_attr( $ezy_ai_key ); ?>" value="1" <?php checked( $ezy_ai_checked ); ?>>
              <span class="ezy-slider"></span>
            </label>
          </div>
          <?php endforeach; ?>
          <?php endforeach; ?>

          <div style="margin-top:28px">
            <button type="submit" name="ezy_ai_save_settings" class="ezy-btn ezy-btn-primary">
              💾 <?php esc_html_e( 'Save Settings', 'ezy-ai-performance-optimizer' ); ?>
            </button>
          </div>
        </form>
      </div>
    </div><!-- /.settings form -->

    <!-- ── Donate Sidebar (right) ────────────────────────────────────────── -->
    <?php include __DIR__ . '/partials/donate-sidebar.php'; ?>

  </div><!-- /.two-column layout -->
</div>
