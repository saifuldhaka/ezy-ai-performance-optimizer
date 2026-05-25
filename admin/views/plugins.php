<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="ezy-wrap">
  <div class="ezy-header">
    <div><h1><?php esc_html_e( 'Plugin Analyzer', 'ezy-ai-performance-optimizer' ); ?></h1>
    <p><?php esc_html_e( 'Detect heavy plugins and get smart replacement suggestions.', 'ezy-ai-performance-optimizer' ); ?></p></div>
  </div>

  <div class="ezy-card">
    <div class="ezy-section-title"><span>🔌</span><?php esc_html_e( 'Active Plugin Impact Report', 'ezy-ai-performance-optimizer' ); ?></div>
    <p style="color:#6B7280;font-size:14px;margin-bottom:16px">
      <?php esc_html_e( 'AI scans all active plugins and flags ones that significantly increase load time, memory usage, or page weight.', 'ezy-ai-performance-optimizer' ); ?>
    </p>
    <button id="ezy-load-plugins" class="ezy-btn ezy-btn-primary" style="margin-bottom:20px">
      <svg class="ezy-spin" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
      <span class="ezy-label"><?php esc_html_e( 'Analyse Plugins', 'ezy-ai-performance-optimizer' ); ?></span>
    </button>

    <div style="overflow-x:auto">
      <table class="ezy-table">
        <thead>
          <tr>
            <th><?php esc_html_e( 'Plugin', 'ezy-ai-performance-optimizer' ); ?></th>
            <th><?php esc_html_e( 'Version', 'ezy-ai-performance-optimizer' ); ?></th>
            <th><?php esc_html_e( 'Impact', 'ezy-ai-performance-optimizer' ); ?></th>
            <th><?php esc_html_e( 'AI Suggestion', 'ezy-ai-performance-optimizer' ); ?></th>
          </tr>
        </thead>
        <tbody id="ezy-plugin-tbody">
          <tr><td colspan="4" style="text-align:center;color:#9CA3AF;padding:32px">
            <?php esc_html_e( 'Click "Analyse Plugins" to load the report.', 'ezy-ai-performance-optimizer' ); ?>
          </td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
