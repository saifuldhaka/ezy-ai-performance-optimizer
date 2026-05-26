<?php if ( ! defined( 'ABSPATH' ) ) exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
/* ── Pre-compute last-scan values for initial render ───────────────────── */
$has_scan    = ! empty( $last_scan );
$init_score  = 0;
$init_lcp    = '–'; $init_cls = '–'; $init_fid = '–'; $init_ttfb = '–';
$init_lcp_cl = ''; $init_cls_cl = ''; $init_fid_cl = ''; $init_ttfb_cl = '';
$init_suggestions = [];
$init_ring_circ   = round( 2 * M_PI * 45, 4 );
$init_ring_offset = $init_ring_circ; // empty ring by default
$init_ring_color  = '#E5E7EB';
$init_score_label = '–';
$init_scan_date   = '';

if ( $has_scan ) {
	$cwv              = json_decode( isset( $last_scan['cwv'] )         ? $last_scan['cwv']         : '{}',  true );
	$cwv              = is_array( $cwv ) ? $cwv : [];
	$init_suggestions = json_decode( isset( $last_scan['suggestions'] ) ? $last_scan['suggestions'] : '[]',  true );
	$init_suggestions = is_array( $init_suggestions ) ? $init_suggestions : [];
	$init_score       = (int) $last_scan['score'];

	$lcp_ms   = isset( $cwv['lcp'] )  ? (float) $cwv['lcp']  : 0;
	$cls_val  = isset( $cwv['cls'] )  ? (float) $cwv['cls']  : 0;
	$fid_ms   = isset( $cwv['fid'] )  ? (float) $cwv['fid']  : 0;
	$ttfb_ms  = isset( $cwv['ttfb'] ) ? (float) $cwv['ttfb'] : 0;

	$init_lcp  = $lcp_ms  > 0 ? round( $lcp_ms  / 1000, 2 ) . ' s'  : '–';
	$init_cls  = $cls_val > 0 ? number_format( $cls_val, 2 )          : '–';
	$init_fid  = $fid_ms  > 0 ? round( $fid_ms ) . ' ms'             : '–';
	$init_ttfb = $ttfb_ms > 0 ? round( $ttfb_ms ) . ' ms'            : '–';

	$init_lcp_cl  = $lcp_ms  > 0 ? ( $lcp_ms  < 2500 ? 'good' : ( $lcp_ms  < 4000 ? 'warn' : 'bad' ) ) : '';
	$init_cls_cl  = $cls_val > 0 ? ( $cls_val < 0.1  ? 'good' : ( $cls_val < 0.25  ? 'warn' : 'bad' ) ) : '';
	$init_fid_cl  = $fid_ms  > 0 ? ( $fid_ms  < 100  ? 'good' : ( $fid_ms  < 300  ? 'warn' : 'bad' ) ) : '';
	$init_ttfb_cl = $ttfb_ms > 0 ? ( $ttfb_ms < 800  ? 'good' : ( $ttfb_ms < 1800 ? 'warn' : 'bad' ) ) : '';

	$init_ring_offset = $init_ring_circ - ( $init_score / 100 ) * $init_ring_circ;
	$init_ring_color  = $init_score >= 90 ? '#2ECC71' : ( $init_score >= 50 ? '#FFB347' : '#FF5B5B' );
	$init_score_label = $init_score >= 90 ? '🟢 Excellent' : ( $init_score >= 50 ? '🟡 Needs Work' : '🔴 Poor' );
	$init_scan_date   = wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $last_scan['scan_date'] ) );
}
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
?>
<div class="ezy-wrap">

  <!-- Header -->
  <div class="ezy-header">
    <div class="ezy-header-logo">
      <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
    </div>
    <div>
      <h1><?php esc_html_e( 'ezy AI Performance Optimizer', 'ezy-ai-performance-optimizer' ); ?>
        <span class="ezy-badge">v<?php echo esc_html( EZY_AI_PERF_VERSION ); ?></span>
      </h1>
      <p><?php esc_html_e( 'AI-powered performance analysis & automatic optimisation — scan, analyse, fix.', 'ezy-ai-performance-optimizer' ); ?></p>
    </div>
  </div>

  <!-- Two-column layout -->
  <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap">

    <!-- ── Main content ───────────────────────────────────────────────────── -->
    <div style="flex:1 1 560px;min-width:0">

      <!-- ── Scan Trigger Card ─────────────────────────────────────────── -->
      <div class="ezy-card" style="margin-bottom:24px">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
          <div>
            <div class="ezy-section-title" style="margin-bottom:4px">
              <span>🔍</span><?php esc_html_e( 'AI Scanner', 'ezy-ai-performance-optimizer' ); ?>
            </div>
            <p style="color:var(--ezy-muted);margin:0;font-size:13px">
              <?php esc_html_e( 'Checks load time, render-blocking resources, image optimisation, plugin overhead, and Core Web Vitals.', 'ezy-ai-performance-optimizer' ); ?>
              &nbsp;<span style="font-size:12px;color:var(--ezy-muted)">
                <?php
                  /* translators: %d: number of scans run this month */
                  echo esc_html( sprintf( __( '(Scans this month: %d)', 'ezy-ai-performance-optimizer' ), $scan_count ) );
                ?>
              </span>
            </p>
          </div>
          <button id="ezy-run-scan" type="button" class="ezy-btn ezy-btn-primary" style="min-width:200px"
            data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
            data-nonce="<?php echo esc_attr( wp_create_nonce( 'ezy_ai_perf_nonce' ) ); ?>">
            <svg id="ezy-scan-spinner" style="display:none;vertical-align:middle;margin-right:6px;animation:ezy-spin .8s linear infinite" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
            <span id="ezy-scan-btn-label"><?php esc_html_e( 'Run AI Scan Now', 'ezy-ai-performance-optimizer' ); ?></span>
          </button>
        </div>

        <!-- Progress bar (shown during scan) -->
        <div id="ezy-scan-progress-wrap" style="display:none;margin-top:20px">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px">
            <span id="ezy-scan-status-text" style="font-size:13px;color:var(--ezy-muted)">
              <?php esc_html_e( 'Initialising scan…', 'ezy-ai-performance-optimizer' ); ?>
            </span>
            <span id="ezy-scan-pct" style="font-size:13px;font-weight:600;color:var(--ezy-primary)">0%</span>
          </div>
          <div class="ezy-progress">
            <div id="ezy-scan-bar" class="ezy-progress-bar good" style="width:0%"></div>
          </div>
        </div>

        <!-- Inline error notice -->
        <div id="ezy-scan-error" style="display:none;margin-top:16px" class="ezy-alert ezy-alert-danger"></div>
      </div>

      <!-- ── Unified Metrics Section (always visible; pre-filled then updated in-place) -->
      <div id="ezy-scan-results" style="margin-bottom:24px">

        <!-- Section header with last-scan date -->
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:12px">
          <h2 style="margin:0;font-size:16px;font-weight:700;color:var(--ezy-dark)">
            📊 <?php esc_html_e( 'Performance Results', 'ezy-ai-performance-optimizer' ); ?>
          </h2>
          <span id="ezy-scan-date-label" style="font-size:12px;color:var(--ezy-muted)">
            <?php if ( $has_scan ) :
              /* translators: %s: date/time */
              echo esc_html( sprintf( __( 'Last scanned: %s', 'ezy-ai-performance-optimizer' ), $init_scan_date ) );
            endif; ?>
          </span>
        </div>

        <!-- Metrics grid -->
        <div class="ezy-grid" style="margin-bottom:20px">

          <!-- AI Score ring -->
          <div class="ezy-card" style="text-align:center">
            <div class="ezy-card-title" style="margin-bottom:12px"><?php esc_html_e( 'AI Score', 'ezy-ai-performance-optimizer' ); ?></div>
            <svg width="120" height="120" viewBox="0 0 120 120" style="display:block;margin:0 auto 8px">
              <circle cx="60" cy="60" r="45" fill="none" stroke="#F3F4F6" stroke-width="10"/>
              <circle id="ezy-ring-circle" cx="60" cy="60" r="45" fill="none"
                stroke="<?php echo esc_attr( $init_ring_color ); ?>"
                stroke-width="10"
                stroke-linecap="round"
                stroke-dasharray="<?php echo esc_attr( $init_ring_circ ); ?>"
                stroke-dashoffset="<?php echo esc_attr( round( $init_ring_offset, 2 ) ); ?>"
                transform="rotate(-90 60 60)"
                style="transition:stroke-dashoffset .8s ease,stroke .4s"/>
            </svg>
            <div class="ezy-card-value<?php echo $has_scan ? ' ' . esc_attr( $init_score >= 90 ? 'good' : ( $init_score >= 50 ? 'warn' : 'bad' ) ) : ''; ?>"
              id="ezy-score-value"
              style="font-size:42px;font-weight:800">
              <?php echo $has_scan ? esc_html( $init_score ) : '–'; ?>
            </div>
            <div id="ezy-score-label" style="font-size:13px;color:var(--ezy-muted);margin-top:4px">
              <?php echo esc_html( $has_scan ? $init_score_label : __( 'Run a scan to get your score', 'ezy-ai-performance-optimizer' ) ); ?>
            </div>
          </div>

          <!-- LCP -->
          <div class="ezy-card">
            <div class="ezy-card-title">LCP</div>
            <div class="ezy-card-value <?php echo esc_attr( $init_lcp_cl ); ?>" id="ezy-lcp"><?php echo esc_html( $init_lcp ); ?></div>
            <div class="ezy-card-sub"><?php esc_html_e( 'Target < 2.5 s', 'ezy-ai-performance-optimizer' ); ?></div>
            <div class="ezy-progress" style="margin-top:8px">
              <div id="ezy-lcp-bar" class="ezy-progress-bar <?php echo esc_attr( $init_lcp_cl ?: 'good' ); ?>"
                style="width:<?php echo $has_scan && $lcp_ms > 0 ? esc_attr( max( 0, min( 100, 100 - $lcp_ms / 40 ) ) ) : '0'; ?>%"></div>
            </div>
          </div>

          <!-- CLS -->
          <div class="ezy-card">
            <div class="ezy-card-title">CLS</div>
            <div class="ezy-card-value <?php echo esc_attr( $init_cls_cl ); ?>" id="ezy-cls"><?php echo esc_html( $init_cls ); ?></div>
            <div class="ezy-card-sub"><?php esc_html_e( 'Target < 0.1', 'ezy-ai-performance-optimizer' ); ?></div>
            <div class="ezy-progress" style="margin-top:8px">
              <div id="ezy-cls-bar" class="ezy-progress-bar <?php echo esc_attr( $init_cls_cl ?: 'good' ); ?>"
                style="width:<?php echo $has_scan && $cls_val > 0 ? esc_attr( max( 0, min( 100, 100 - $cls_val * 400 ) ) ) : '0'; ?>%"></div>
            </div>
          </div>

          <!-- FID / INP -->
          <div class="ezy-card">
            <div class="ezy-card-title">FID / INP</div>
            <div class="ezy-card-value <?php echo esc_attr( $init_fid_cl ); ?>" id="ezy-fid"><?php echo esc_html( $init_fid ); ?></div>
            <div class="ezy-card-sub"><?php esc_html_e( 'Target < 100 ms', 'ezy-ai-performance-optimizer' ); ?></div>
            <div class="ezy-progress" style="margin-top:8px">
              <div id="ezy-fid-bar" class="ezy-progress-bar <?php echo esc_attr( $init_fid_cl ?: 'good' ); ?>"
                style="width:<?php echo $has_scan && $fid_ms > 0 ? esc_attr( max( 0, min( 100, 100 - $fid_ms / 3 ) ) ) : '0'; ?>%"></div>
            </div>
          </div>

          <!-- TTFB -->
          <div class="ezy-card">
            <div class="ezy-card-title">TTFB</div>
            <div class="ezy-card-value <?php echo esc_attr( $init_ttfb_cl ); ?>" id="ezy-ttfb"><?php echo esc_html( $init_ttfb ); ?></div>
            <div class="ezy-card-sub"><?php esc_html_e( 'Target < 800 ms', 'ezy-ai-performance-optimizer' ); ?></div>
            <div class="ezy-progress" style="margin-top:8px">
              <div id="ezy-ttfb-bar" class="ezy-progress-bar <?php echo esc_attr( $init_ttfb_cl ?: 'good' ); ?>"
                style="width:<?php echo $has_scan && $ttfb_ms > 0 ? esc_attr( max( 0, min( 100, 100 - $ttfb_ms / 18 ) ) ) : '0'; ?>%"></div>
            </div>
          </div>

        </div><!-- /.ezy-grid -->

        <!-- AI Recommendations -->
        <div class="ezy-card" style="margin-bottom:20px">
          <div class="ezy-section-title"><span>💡</span><?php esc_html_e( 'AI Recommendations', 'ezy-ai-performance-optimizer' ); ?></div>
          <ul class="ezy-suggestions" id="ezy-suggestions" style="margin:12px 0 0;padding-left:20px;line-height:1.8">
            <?php if ( ! empty( $init_suggestions ) ) :
              foreach ( $init_suggestions as $s ) : ?>
                <li style="margin-bottom:6px"><?php echo esc_html( $s ); ?></li>
              <?php endforeach;
            elseif ( ! $has_scan ) : ?>
              <li style="color:var(--ezy-muted)"><?php esc_html_e( 'Run a scan above to see AI-powered recommendations.', 'ezy-ai-performance-optimizer' ); ?></li>
            <?php else : ?>
              <li>🎉 <?php esc_html_e( 'No critical issues found — your site is well-optimized!', 'ezy-ai-performance-optimizer' ); ?></li>
            <?php endif; ?>
          </ul>
        </div>

        <!-- Apply Fixes -->
        <div class="ezy-card" style="margin-bottom:24px">
          <div class="ezy-section-title"><span>⚡</span><?php esc_html_e( 'Apply Fixes', 'ezy-ai-performance-optimizer' ); ?></div>
          <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px">
            <button class="ezy-btn ezy-btn-success ezy-apply-fix" type="button" data-type="defer_scripts">
              ⏩ <?php esc_html_e( 'Defer Non-Critical Scripts', 'ezy-ai-performance-optimizer' ); ?>
            </button>
            <button class="ezy-btn ezy-btn-success ezy-apply-fix" type="button" data-type="preload_critical">
              🚀 <?php esc_html_e( 'Preload Critical Assets', 'ezy-ai-performance-optimizer' ); ?>
            </button>
          </div>
          <div id="ezy-fix-status" style="display:none;margin-top:12px" class="ezy-alert ezy-alert-success"></div>
        </div>

      </div><!-- /#ezy-scan-results -->

      <!-- Score History Chart (always visible) -->
      <div class="ezy-card" style="margin-bottom:24px">
        <div class="ezy-section-title"><span>📈</span><?php esc_html_e( 'Score History', 'ezy-ai-performance-optimizer' ); ?></div>
        <div class="ezy-chart-wrap">
          <canvas id="ezy-history-chart"></canvas>
        </div>
      </div>

      <!-- ── Active Optimizations Panel ──────────────────────────────────── -->
      <?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
      $opts = [
        'defer_scripts'    => [ 'icon' => '⚡', 'label' => 'Smart Script Deferral',   'desc' => 'AI defers non-critical JS to reduce render-blocking.' ],
        'preload_critical' => [ 'icon' => '🖼️',  'label' => 'Preload Critical Assets', 'desc' => 'Hero image & main stylesheet preloaded for faster LCP.' ],
        'auto_cwv'         => [ 'icon' => '📊', 'label' => 'Auto Core Web Vitals Fix','desc' => 'LCP, CLS & FID improvements applied on every page load.' ],
        'device_optimizer' => [ 'icon' => '📱', 'label' => 'Device-Based Optimization','desc' => 'Serves lighter payloads to mobile & tablet visitors.' ],
        'woo_aware'        => [ 'icon' => '🛒', 'label' => 'WooCommerce-Aware Mode',  'desc' => 'Skips aggressive optimisation on cart, checkout & account pages.' ],
        'weekly_scan'      => [ 'icon' => '🤖', 'label' => 'Weekly AI Learning Scan', 'desc' => 'Auto-runs every week via WP-Cron and emails a digest.' ],
        'custom_ai_rules'  => [ 'icon' => '🔧', 'label' => 'Custom AI Rules',         'desc' => 'Per-script rules: defer, async, preload or exclude.' ],
        'white_label'      => [ 'icon' => '🏷️',  'label' => 'White-Label Reports',     'desc' => 'Generates branded HTML reports with your logo & company name.' ],
      ];
      $ezy_settings   = (array) get_option( 'ezy_ai_perf_settings', [] );
      $enabled_count  = 0;
      foreach ( $opts as $key => $_ ) {
        if ( ! empty( $ezy_settings[ $key ] ) ) $enabled_count++;
      }
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
      ?>
      <div class="ezy-card" style="margin-bottom:24px">
        <div class="ezy-section-title"><span>✅</span><?php esc_html_e( 'Active Optimizations', 'ezy-ai-performance-optimizer' ); ?>
          <span style="margin-left:auto;font-size:12px;font-weight:400;color:var(--ezy-muted)">
            <?php echo esc_html( $enabled_count ); ?> / <?php echo count( $opts ); ?> <?php esc_html_e( 'enabled', 'ezy-ai-performance-optimizer' ); ?>
            &nbsp;·&nbsp;
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=ezy-ai-perf-settings' ) ); ?>" style="color:var(--ezy-primary);text-decoration:none"><?php esc_html_e( 'Manage →', 'ezy-ai-performance-optimizer' ); ?></a>
          </span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px;margin-top:16px">
          <?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
          foreach ( $opts as $key => $opt ) :
            $is_on = ! empty( $ezy_settings[ $key ] );
          ?>
          <div style="display:flex;align-items:flex-start;gap:12px;padding:14px 16px;border-radius:10px;background:<?php echo $is_on ? 'rgba(99,102,241,0.07)' : '#F9FAFB'; ?>;border:1px solid <?php echo $is_on ? 'rgba(99,102,241,0.25)' : '#E5E7EB'; ?>">
            <span style="font-size:20px;line-height:1;margin-top:1px"><?php echo esc_html( $opt['icon'] ); ?></span>
            <div style="flex:1;min-width:0">
              <div style="font-weight:600;font-size:13px;color:var(--ezy-dark);display:flex;align-items:center;gap:6px">
                <?php echo esc_html( $opt['label'] ); ?>
                <?php if ( $is_on ) : ?>
                  <span style="font-size:10px;font-weight:700;letter-spacing:.5px;padding:2px 7px;border-radius:20px;background:#2ECC71;color:#fff">ON</span>
                <?php else : ?>
                  <span style="font-size:10px;font-weight:700;letter-spacing:.5px;padding:2px 7px;border-radius:20px;background:#E5E7EB;color:#9CA3AF">OFF</span>
                <?php endif; ?>
              </div>
              <div style="font-size:11px;color:var(--ezy-muted);margin-top:3px;line-height:1.45"><?php echo esc_html( $opt['desc'] ); ?></div>
            </div>
          </div>
          <?php endforeach; ?>
          <?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>
        </div>
      </div><!-- /.active optimizations -->

      <?php if ( $latest ) : ?>
        <div class="ezy-alert ezy-alert-info" style="margin-top:20px">
          <?php
          printf(
            /* translators: %1$s: date, %2$d: score, %3$s: fix applied */
            esc_html__( 'Last weekly improvement run: %1$s — Score: %2$d — %3$s', 'ezy-ai-performance-optimizer' ),
            esc_html( $latest['date'] ),
            (int) $latest['score'],
            esc_html( $latest['applied'] )
          ); ?>
        </div>
      <?php endif; ?>

    </div><!-- /.main content -->

    <!-- ── Donate Sidebar ─────────────────────────────────────────────────── -->
    <?php include __DIR__ . '/partials/donate-sidebar.php'; ?>

  </div><!-- /.two-column layout -->
</div>

<script>
/* Update scan date label after a new scan completes */
(function($){
  var _orig = window._ezyRenderScanResult;
  $(document).on('ezy:scan:complete', function(e, data){
    var now = new Date();
    var opts = { year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' };
    $('#ezy-scan-date-label').text('Last scanned: ' + now.toLocaleString(undefined, opts));
  });
}(jQuery));
</script>
