<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="ezy-wrap">
  <div class="ezy-header">
    <div>
      <h1><?php esc_html_e( 'AI Scanner', 'ezy-ai-performance-optimizer' ); ?></h1>
      <p><?php esc_html_e( 'Deep-dive AI analysis of your WordPress performance.', 'ezy-ai-performance-optimizer' ); ?></p>
    </div>
  </div>

  <!-- Two-column layout: main content (left) + donate sidebar (right) -->
  <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap">

    <!-- ── Main content ──────────────────────────────────────────────────── -->
    <div style="flex:1 1 560px;min-width:0">

      <!-- Scan trigger card -->
      <div class="ezy-card" style="margin-bottom:24px">
        <div class="ezy-section-title"><span>🔍</span><?php esc_html_e( 'Scan Your Site', 'ezy-ai-performance-optimizer' ); ?></div>
        <p style="color:var(--ezy-muted);margin:0 0 16px">
          <?php esc_html_e( 'The scanner checks page load time, render-blocking resources, image optimisation, plugin overhead, and Core Web Vitals.', 'ezy-ai-performance-optimizer' ); ?>
        </p>

        <p style="font-size:12px;color:var(--ezy-muted);margin:0 0 16px">
          <?php
            /* translators: %d: number of scans run this month */
            echo esc_html( sprintf( __( 'Scans run this month: %d', 'ezy-ai-performance-optimizer' ), $scan_count ) );
          ?>
        </p>

        <button id="ezy-run-scan" type="button" class="ezy-btn ezy-btn-primary" style="min-width:200px"
          data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
          data-nonce="<?php echo esc_attr( wp_create_nonce( 'ezy_ai_perf_nonce' ) ); ?>">
          <svg id="ezy-scan-spinner" style="display:none;vertical-align:middle;margin-right:6px;animation:ezy-spin .8s linear infinite" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
          <span id="ezy-scan-btn-label"><?php esc_html_e( 'Run AI Scan Now', 'ezy-ai-performance-optimizer' ); ?></span>
        </button>

        <!-- Progress + status (visible during scan) -->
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

      <!-- Results (hidden until scan completes) -->
      <div id="ezy-scan-results" style="display:none">

        <!-- Score + CWV metrics -->
        <div class="ezy-grid" style="margin-bottom:20px">

          <!-- Score ring -->
          <div class="ezy-card" style="text-align:center">
            <div class="ezy-card-title" style="margin-bottom:12px"><?php esc_html_e( 'AI Score', 'ezy-ai-performance-optimizer' ); ?></div>
            <svg width="120" height="120" viewBox="0 0 120 120" style="display:block;margin:0 auto 8px">
              <circle cx="60" cy="60" r="45" fill="none" stroke="#F3F4F6" stroke-width="10"/>
              <circle id="ezy-ring-circle" cx="60" cy="60" r="45" fill="none" stroke="#6C63FF" stroke-width="10"
                stroke-linecap="round" stroke-dasharray="283" stroke-dashoffset="283"
                transform="rotate(-90 60 60)" style="transition:stroke-dashoffset .8s ease,stroke .4s"/>
            </svg>
            <div class="ezy-card-value" id="ezy-score-value" style="font-size:42px;font-weight:800">–</div>
            <div id="ezy-score-label" style="font-size:13px;color:var(--ezy-muted);margin-top:4px">out of 100</div>
          </div>

          <div class="ezy-card">
            <div class="ezy-card-title">LCP</div>
            <div class="ezy-card-value" id="ezy-lcp">–</div>
            <div class="ezy-card-sub"><?php esc_html_e( 'Target < 2.5 s', 'ezy-ai-performance-optimizer' ); ?></div>
            <div class="ezy-progress" style="margin-top:8px"><div id="ezy-lcp-bar" class="ezy-progress-bar good" style="width:0%"></div></div>
          </div>

          <div class="ezy-card">
            <div class="ezy-card-title">CLS</div>
            <div class="ezy-card-value" id="ezy-cls">–</div>
            <div class="ezy-card-sub"><?php esc_html_e( 'Target < 0.1', 'ezy-ai-performance-optimizer' ); ?></div>
            <div class="ezy-progress" style="margin-top:8px"><div id="ezy-cls-bar" class="ezy-progress-bar good" style="width:0%"></div></div>
          </div>

          <div class="ezy-card">
            <div class="ezy-card-title">FID / INP</div>
            <div class="ezy-card-value" id="ezy-fid">–</div>
            <div class="ezy-card-sub"><?php esc_html_e( 'Target < 100 ms', 'ezy-ai-performance-optimizer' ); ?></div>
            <div class="ezy-progress" style="margin-top:8px"><div id="ezy-fid-bar" class="ezy-progress-bar good" style="width:0%"></div></div>
          </div>

          <div class="ezy-card">
            <div class="ezy-card-title">TTFB</div>
            <div class="ezy-card-value" id="ezy-ttfb">–</div>
            <div class="ezy-card-sub"><?php esc_html_e( 'Target < 800 ms', 'ezy-ai-performance-optimizer' ); ?></div>
            <div class="ezy-progress" style="margin-top:8px"><div id="ezy-ttfb-bar" class="ezy-progress-bar good" style="width:0%"></div></div>
          </div>
        </div>

        <!-- AI Recommendations -->
        <div class="ezy-card" style="margin-bottom:20px">
          <div class="ezy-section-title"><span>💡</span><?php esc_html_e( 'AI Recommendations', 'ezy-ai-performance-optimizer' ); ?></div>
          <ul class="ezy-suggestions" id="ezy-suggestions" style="margin:12px 0 0;padding-left:20px;line-height:1.8"></ul>
        </div>

        <!-- Apply fixes -->
        <div class="ezy-card">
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

    </div><!-- /.main content -->

    <!-- ── Donate Sidebar ──────────────────────────────────────────────── -->
    <?php include __DIR__ . '/partials/donate-sidebar.php'; ?>

  </div><!-- /.two-column layout -->
</div>
