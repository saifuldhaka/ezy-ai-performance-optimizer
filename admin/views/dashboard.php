<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="ezy-wrap">

  <div class="ezy-header">
    <div class="ezy-header-logo">
      <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
    </div>
    <div>
      <h1><?php esc_html_e( 'ezy AI Performance Optimizer', 'ezy-ai-performance-optimizer' ); ?>
        <span class="ezy-badge">v<?php echo esc_html( EZY_AI_PERF_VERSION ); ?></span>
      </h1>
      <p><?php esc_html_e( 'AI-powered performance analysis & automatic optimization', 'ezy-ai-performance-optimizer' ); ?></p>
    </div>
  </div>

  <!-- KPI Cards -->
  <div class="ezy-grid">
    <div class="ezy-card">
      <div class="ezy-card-title"><?php esc_html_e( 'AI Score', 'ezy-ai-performance-optimizer' ); ?></div>
      <div class="ezy-score-ring">
        <svg viewBox="0 0 100 100" width="100" height="100">
          <circle cx="50" cy="50" r="45" fill="none" stroke="#E5E7EB" stroke-width="8"/>
          <circle id="ezy-ring-circle" cx="50" cy="50" r="45" fill="none"
                  stroke="#6C63FF" stroke-width="8"
                  stroke-dasharray="283" stroke-dashoffset="283"
                  stroke-linecap="round" style="transition:stroke-dashoffset .8s ease"/>
        </svg>
        <div class="ezy-score-ring-value"><span id="ezy-score-value">–</span></div>
      </div>
      <div class="ezy-card-sub" style="text-align:center"><?php esc_html_e( 'Run a scan to calculate', 'ezy-ai-performance-optimizer' ); ?></div>
    </div>

    <div class="ezy-card">
      <div class="ezy-card-title">LCP</div>
      <div class="ezy-card-value" id="ezy-lcp">–</div>
      <div class="ezy-card-sub"><?php esc_html_e( 'Largest Contentful Paint', 'ezy-ai-performance-optimizer' ); ?></div>
      <div class="ezy-progress" style="margin-top:12px"><div class="ezy-progress-bar good" style="width:0" id="ezy-lcp-bar"></div></div>
    </div>

    <div class="ezy-card">
      <div class="ezy-card-title">CLS</div>
      <div class="ezy-card-value" id="ezy-cls">–</div>
      <div class="ezy-card-sub"><?php esc_html_e( 'Cumulative Layout Shift', 'ezy-ai-performance-optimizer' ); ?></div>
      <div class="ezy-progress" style="margin-top:12px"><div class="ezy-progress-bar good" style="width:0" id="ezy-cls-bar"></div></div>
    </div>

    <div class="ezy-card">
      <div class="ezy-card-title">FID</div>
      <div class="ezy-card-value" id="ezy-fid">–</div>
      <div class="ezy-card-sub"><?php esc_html_e( 'First Input Delay', 'ezy-ai-performance-optimizer' ); ?></div>
    </div>

    <div class="ezy-card">
      <div class="ezy-card-title">TTFB</div>
      <div class="ezy-card-value" id="ezy-ttfb">–</div>
      <div class="ezy-card-sub"><?php esc_html_e( 'Time to First Byte', 'ezy-ai-performance-optimizer' ); ?></div>
    </div>
  </div>

  <!-- Run Scan -->
  <div class="ezy-card" style="margin-bottom:24px">
    <div class="ezy-section-title"><span>🤖</span><?php esc_html_e( 'Run AI Performance Scan', 'ezy-ai-performance-optimizer' ); ?></div>
    <p style="color:#6B7280;font-size:14px;margin-bottom:16px">
      <?php esc_html_e( 'The AI will analyse your page load, scripts, plugins, and Core Web Vitals — then generate smart suggestions.', 'ezy-ai-performance-optimizer' ); ?>
    </p>
    <button id="ezy-run-scan" class="ezy-btn ezy-btn-primary">
      <svg class="ezy-spin" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
      <span class="ezy-label"><?php esc_html_e( 'Run AI Scan', 'ezy-ai-performance-optimizer' ); ?></span>
    </button>
  </div>

  <!-- Scan Results -->
  <div id="ezy-scan-results" style="display:none">
    <div class="ezy-card" style="margin-bottom:24px">
      <div class="ezy-section-title"><span>💡</span><?php esc_html_e( 'AI Suggestions', 'ezy-ai-performance-optimizer' ); ?></div>
      <ul class="ezy-suggestions" id="ezy-suggestions"></ul>
    </div>
  </div>

  <!-- Score History -->
  <div class="ezy-card">
    <div class="ezy-section-title"><span>📈</span><?php esc_html_e( 'Score History', 'ezy-ai-performance-optimizer' ); ?></div>
    <div class="ezy-chart-wrap">
      <canvas id="ezy-history-chart"></canvas>
    </div>
  </div>

  <?php if ( $latest ) : ?>
    <div class="ezy-alert ezy-alert-info" style="margin-top:20px">
      <?php
      printf(
        /* translators: %1$s: date of last run, %2$d: performance score (integer), %3$s: description of applied fix */
        esc_html__( 'Last weekly improvement run: %1$s — Score: %2$d — %3$s', 'ezy-ai-performance-optimizer' ),
        esc_html( $latest['date'] ),
        (int) $latest['score'],
        esc_html( $latest['applied'] )
      ); ?>
    </div>
  <?php endif; ?>

</div>
