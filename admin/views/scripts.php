<?php if ( ! defined( 'ABSPATH' ) ) exit;
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$opts        = get_option( 'ezy_ai_perf_settings', [] );
$rules       = get_option( 'ezy_ai_script_rules', [] );
$rules_count = count( $rules );

$global_features = [
    'defer_scripts'    => [ 'icon' => '⏩', 'label' => 'Smart Script Deferral',   'desc' => 'Adds defer to non-critical JS — removes render-blocking and improves FCP.', 'enable_type' => 'defer_scripts',    'disable_type' => 'disable_defer' ],
    'preload_critical' => [ 'icon' => '🚀', 'label' => 'Preload Critical Assets', 'desc' => 'Injects <link rel="preload"> for your theme stylesheet & hero image to speed up LCP.', 'enable_type' => 'preload_critical', 'disable_type' => 'disable_preload' ],
];
$always_on = [
    [ 'icon' => '🖼️', 'label' => 'Lazy Load Images & iFrames', 'desc' => 'Automatically adds loading="lazy" to all below-fold images and iframes.' ],
    [ 'icon' => '🔗', 'label' => 'Remove Query Strings',        'desc' => 'Strips ?ver= from static asset URLs so CDNs can cache them properly.' ],
];
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
?>
<div class="ezy-wrap">
  <div class="ezy-header">
    <div>
      <h1><?php esc_html_e( 'Script Optimizer', 'ezy-ai-performance-optimizer' ); ?></h1>
      <p><?php esc_html_e( 'Control exactly how every JavaScript and CSS asset loads on your site.', 'ezy-ai-performance-optimizer' ); ?></p>
    </div>
  </div>

  <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap">
    <div style="flex:1 1 560px;min-width:0">

      <!-- ── Global Optimizations ────────────────────────────────────────── -->
      <div class="ezy-card" style="margin-bottom:20px">
        <div class="ezy-section-title" style="margin-bottom:16px">
          <span>⚙️</span><?php esc_html_e( 'Global Optimizations', 'ezy-ai-performance-optimizer' ); ?>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px">

          <?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
          foreach ( $global_features as $key => $f ) :
            $on = ! empty( $opts[ $key ] );
          ?>
          <div id="ezy-feat-<?php echo esc_attr( $key ); ?>"
               style="border:1px solid <?php echo $on ? '#D1FAE5' : '#E5E7EB'; ?>;border-radius:10px;padding:14px;background:<?php echo $on ? '#F0FDF4' : '#FAFAFA'; ?>;transition:all .2s">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
              <strong style="font-size:13px"><?php echo esc_html( $f['icon'] . ' ' . $f['label'] ); ?></strong>
              <span class="ezy-feat-badge" style="font-size:11px;font-weight:700;padding:2px 10px;border-radius:20px;background:<?php echo $on ? '#D1FAE5' : '#E5E7EB'; ?>;color:<?php echo $on ? '#065F46' : '#6B7280'; ?>">
                <?php echo $on ? 'ON' : 'OFF'; ?>
              </span>
            </div>
            <p style="font-size:12px;color:#6B7280;margin:0 0 10px"><?php echo esc_html( $f['desc'] ); ?></p>
            <?php if ( $on ) : ?>
              <button type="button"
                      class="ezy-btn ezy-btn-outline ezy-apply-fix"
                      style="font-size:12px;padding:4px 12px"
                      data-type="<?php echo esc_attr( $f['disable_type'] ); ?>"
                      data-feature="<?php echo esc_attr( $key ); ?>">
                <?php esc_html_e( 'Disable', 'ezy-ai-performance-optimizer' ); ?>
              </button>
            <?php else : ?>
              <button type="button"
                      class="ezy-btn ezy-btn-success ezy-apply-fix"
                      style="font-size:12px;padding:4px 12px"
                      data-type="<?php echo esc_attr( $f['enable_type'] ); ?>"
                      data-feature="<?php echo esc_attr( $key ); ?>">
                <?php esc_html_e( 'Enable', 'ezy-ai-performance-optimizer' ); ?>
              </button>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
          <?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>

          <?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
          foreach ( $always_on as $f ) : ?>
          <div style="border:1px solid #D1FAE5;border-radius:10px;padding:14px;background:#F0FDF4">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
              <strong style="font-size:13px"><?php echo esc_html( $f['icon'] . ' ' . $f['label'] ); ?></strong>
              <span style="font-size:11px;font-weight:700;padding:2px 10px;border-radius:20px;background:#D1FAE5;color:#065F46">ON</span>
            </div>
            <p style="font-size:12px;color:#6B7280;margin:0"><?php echo esc_html( $f['desc'] ); ?></p>
          </div>
          <?php endforeach; ?>
          <?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>

        </div>
      </div>

      <!-- ── Script Inventory ─────────────────────────────────────────────── -->
      <div class="ezy-card">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px">
          <div class="ezy-section-title" style="margin:0">
            <span>📋</span>
            <?php esc_html_e( 'Script Inventory', 'ezy-ai-performance-optimizer' ); ?>
            <?php if ( $rules_count > 0 ) : ?>
              <span id="ezy-rules-badge" style="margin-left:8px;font-size:11px;font-weight:700;padding:2px 10px;border-radius:20px;background:#EDE9FE;color:#5B21B6">
                <?php echo esc_html( $rules_count . ' custom ' . ( 1 === $rules_count ? 'rule' : 'rules' ) . ' active' ); ?>
              </span>
            <?php else : ?>
              <span id="ezy-rules-badge" style="display:none;margin-left:8px;font-size:11px;font-weight:700;padding:2px 10px;border-radius:20px;background:#EDE9FE;color:#5B21B6"></span>
            <?php endif; ?>
          </div>
          <button type="button" id="ezy-load-scripts" class="ezy-btn ezy-btn-primary"
                  data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
                  data-nonce="<?php echo esc_attr( wp_create_nonce( 'ezy_ai_perf_nonce' ) ); ?>">
            <span class="ezy-label">🔍 <?php esc_html_e( 'Scan & Load Scripts', 'ezy-ai-performance-optimizer' ); ?></span>
          </button>
        </div>

        <p style="font-size:13px;color:#6B7280;margin:0 0 16px">
          <?php esc_html_e( 'See every JS and CSS asset loaded on your site. Set per-script rules — Defer, Async, or Remove. Rules apply on the next frontend page load.', 'ezy-ai-performance-optimizer' ); ?>
        </p>

        <div id="ezy-script-inventory-wrap">
          <p style="color:#9CA3AF;text-align:center;padding:32px 0;margin:0">
            ⏳ <?php esc_html_e( 'Click "Scan & Load Scripts" to view all assets.', 'ezy-ai-performance-optimizer' ); ?>
          </p>
        </div>
      </div>

    </div><!-- /.main -->
    <?php include __DIR__ . '/partials/donate-sidebar.php'; ?>
  </div>
</div>
