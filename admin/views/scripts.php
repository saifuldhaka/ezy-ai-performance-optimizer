<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="ezy-wrap">
  <div class="ezy-header">
    <div><h1><?php esc_html_e( 'Script Optimizer', 'ezy-ai-performance-optimizer' ); ?></h1>
    <p><?php esc_html_e( 'Control how JavaScript and CSS assets are loaded.', 'ezy-ai-performance-optimizer' ); ?></p></div>
  </div>

  <div class="ezy-grid">
    <div class="ezy-card">
      <div class="ezy-section-title"><span>⏩</span><?php esc_html_e( 'Defer Scripts', 'ezy-ai-performance-optimizer' ); ?></div>
      <p style="font-size:14px;color:#6B7280;margin-bottom:16px">
        <?php esc_html_e( 'AI automatically defers non-critical scripts to reduce render-blocking and improve FCP.', 'ezy-ai-performance-optimizer' ); ?>
      </p>
      <button class="ezy-btn ezy-btn-success ezy-apply-fix" data-type="defer_scripts">
        <?php esc_html_e( 'Enable Smart Defer', 'ezy-ai-performance-optimizer' ); ?>
      </button>
      <button class="ezy-btn ezy-btn-outline ezy-apply-fix" data-type="disable_defer" style="margin-left:8px">
        <?php esc_html_e( 'Disable', 'ezy-ai-performance-optimizer' ); ?>
      </button>
    </div>

    <div class="ezy-card">
      <div class="ezy-section-title"><span>🚀</span><?php esc_html_e( 'Preload Critical Assets', 'ezy-ai-performance-optimizer' ); ?></div>
      <p style="font-size:14px;color:#6B7280;margin-bottom:16px">
        <?php esc_html_e( 'AI identifies and preloads your theme stylesheet and hero image for faster LCP.', 'ezy-ai-performance-optimizer' ); ?>
      </p>
      <button class="ezy-btn ezy-btn-success ezy-apply-fix" data-type="preload_critical">
        <?php esc_html_e( 'Enable Preload', 'ezy-ai-performance-optimizer' ); ?>
      </button>
    </div>

    <div class="ezy-card">
      <div class="ezy-section-title"><span>🖼️</span><?php esc_html_e( 'Lazy Load', 'ezy-ai-performance-optimizer' ); ?></div>
      <p style="font-size:14px;color:#6B7280;margin-bottom:16px">
        <?php esc_html_e( 'All below-the-fold images and iframes are automatically lazy-loaded.', 'ezy-ai-performance-optimizer' ); ?>
      </p>
      <span class="ezy-impact low"><?php esc_html_e( 'Active', 'ezy-ai-performance-optimizer' ); ?></span>
    </div>

    <div class="ezy-card">
      <div class="ezy-section-title"><span>🔗</span><?php esc_html_e( 'Remove Query Strings', 'ezy-ai-performance-optimizer' ); ?></div>
      <p style="font-size:14px;color:#6B7280;margin-bottom:16px">
        <?php esc_html_e( 'Query strings are stripped from static resources to improve CDN caching.', 'ezy-ai-performance-optimizer' ); ?>
      </p>
      <span class="ezy-impact low"><?php esc_html_e( 'Active', 'ezy-ai-performance-optimizer' ); ?></span>
    </div>
  </div>
</div>
