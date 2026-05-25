<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="ezy-wrap">
  <div class="ezy-header">
    <div><h1><?php esc_html_e( 'Settings', 'ezy-ai-performance-optimizer' ); ?></h1>
    <p><?php esc_html_e( 'Configure AI optimization behaviour and manage your subscription.', 'ezy-ai-performance-optimizer' ); ?></p></div>
  </div>

  <!-- ⚙️ General Settings (Free) -->
  <div class="ezy-card">
    <form method="post">
      <?php wp_nonce_field( 'ezy_ai_settings_nonce' ); ?>

      <div class="ezy-section-title" style="margin-bottom:16px;">
        <span>⚙️</span><?php esc_html_e( 'General Settings', 'ezy-ai-performance-optimizer' ); ?>
        <span class="ezy-plan-badge free" style="margin-left:8px;background:#e8f5e9;color:#2e7d32;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;"><?php esc_html_e( 'Free', 'ezy-ai-performance-optimizer' ); ?></span>
      </div>

      <?php
      $ezy_ai_settings = get_option( 'ezy_ai_perf_settings', [] );
      $ezy_ai_free_rows = [
        [ 'defer_scripts',    __( 'Smart Script Deferral', 'ezy-ai-performance-optimizer' ),    __( 'AI defers non-critical JavaScript automatically to reduce render-blocking.', 'ezy-ai-performance-optimizer' ) ],
        [ 'preload_critical', __( 'Preload Critical Assets', 'ezy-ai-performance-optimizer' ),  __( 'Preloads your main stylesheet and hero image for faster LCP.', 'ezy-ai-performance-optimizer' ) ],
        [ 'auto_cwv',         __( 'Auto Core Web Vitals Fix', 'ezy-ai-performance-optimizer' ), __( 'Automatically apply LCP, CLS, and FID improvements on every page load.', 'ezy-ai-performance-optimizer' ) ],
      ];
      foreach ( $ezy_ai_free_rows as $ezy_ai_row ) :
        list( $ezy_ai_key, $ezy_ai_label, $ezy_ai_desc ) = $ezy_ai_row;
        $ezy_ai_checked = ! empty( $ezy_ai_settings[ $key ] );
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

      <!-- ⭐ Pro-Only Settings (locked in Free) -->
      <div class="ezy-section-title" style="margin-top:32px;margin-bottom:16px;">
        <span>⭐</span><?php esc_html_e( 'Pro Settings', 'ezy-ai-performance-optimizer' ); ?>
        <span style="margin-left:8px;background:#FFF8E1;color:#d97706;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">Pro Only</span>
      </div>

      <?php
      $ezy_ai_pro_rows = [
        [ 'device_optimization', __( 'Device-Based Optimization', 'ezy-ai-performance-optimizer' ),  __( 'Serve mobile-specific optimizations to reduce payload on small screens.', 'ezy-ai-performance-optimizer' ) ],
        [ 'weekly_scan',         __( 'Weekly AI Learning Scan', 'ezy-ai-performance-optimizer' ),     __( 'Run an automated scan every week and apply safe improvements continuously.', 'ezy-ai-performance-optimizer' ) ],
        [ 'white_label',         __( 'White-Label Reports', 'ezy-ai-performance-optimizer' ),         __( 'Generate branded HTML performance reports with your logo and company name.', 'ezy-ai-performance-optimizer' ) ],
        [ 'custom_ai_rules',     __( 'Custom AI Rules', 'ezy-ai-performance-optimizer' ),             __( 'Define per-script rules: defer, async, preload, or exclude from optimization.', 'ezy-ai-performance-optimizer' ) ],
        [ 'woo_aware',           __( 'WooCommerce-Aware Mode', 'ezy-ai-performance-optimizer' ),      __( 'Skip cart, checkout, and account pages from aggressive optimization.', 'ezy-ai-performance-optimizer' ) ],
      ];
      foreach ( $ezy_ai_pro_rows as $ezy_ai_row ) :
        list( $ezy_ai_key, $ezy_ai_label, $ezy_ai_desc ) = $ezy_ai_row;
      ?>
      <div class="ezy-settings-row ezy-locked" style="opacity:0.55;pointer-events:none;">
        <div>
          <div class="ezy-settings-label">🔒 <?php echo esc_html( $ezy_ai_label ); ?></div>
          <div class="ezy-settings-desc"><?php echo esc_html( $ezy_ai_desc ); ?></div>
        </div>
        <label class="ezy-toggle">
          <input type="checkbox" disabled>
          <span class="ezy-slider"></span>
        </label>
      </div>
      <?php endforeach; ?>

      <div style="margin-top:24px">
        <button type="submit" name="ezy_ai_save_settings" class="ezy-btn ezy-btn-primary">
          💾 <?php esc_html_e( 'Save Settings', 'ezy-ai-performance-optimizer' ); ?>
        </button>
      </div>
    </form>
  </div>

  <!-- 💳 Subscription & AI Credits -->
  <div class="ezy-card" style="margin-top:24px;">
    <div class="ezy-section-title" style="margin-bottom:20px;">
      <span>💳</span><?php esc_html_e( 'Subscription & AI Credits', 'ezy-ai-performance-optimizer' ); ?>
    </div>

    <!-- AI Credits Usage Bar (Free) -->
    <div style="background:#F9FAFB;border:1px solid #E5E7EB;border-radius:12px;padding:16px 20px;margin-bottom:24px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
        <span style="font-weight:600;color:#374151;">🤖 <?php esc_html_e( 'AI Credits Used This Month', 'ezy-ai-performance-optimizer' ); ?></span>
        <span style="font-size:13px;color:#6B7280;"><?php esc_html_e( '8 of 10 used', 'ezy-ai-performance-optimizer' ); ?></span>
      </div>
      <div style="background:#E5E7EB;border-radius:99px;height:10px;overflow:hidden;">
        <div style="width:80%;background:linear-gradient(90deg,#6C63FF,#a78bfa);height:100%;border-radius:99px;"></div>
      </div>
      <p style="font-size:12px;color:#9CA3AF;margin-top:8px;">
        <?php esc_html_e( 'You have 2 free scans remaining. Upgrade to Pro for unlimited AI scans.', 'ezy-ai-performance-optimizer' ); ?>
      </p>
    </div>

    <!-- Pricing Cards: Free vs Pro -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;max-width:700px;">

      <!-- Free Plan -->
      <div style="border:2px solid #E5E7EB;border-top:4px solid #6C63FF;border-radius:12px;padding:24px;text-align:center;position:relative;">
        <div style="font-size:18px;font-weight:800;color:#6C63FF;"><?php esc_html_e( 'Free', 'ezy-ai-performance-optimizer' ); ?></div>
        <div style="font-size:32px;font-weight:900;margin:8px 0;">$0<span style="font-size:14px;font-weight:400;color:#6B7280;">/mo</span></div>
        <div style="font-size:12px;color:#6B7280;margin-bottom:16px;"><?php esc_html_e( '10 AI scans per month', 'ezy-ai-performance-optimizer' ); ?></div>
        <span style="display:inline-block;background:#e8f5e9;color:#2e7d32;padding:5px 18px;border-radius:20px;font-weight:600;font-size:12px;">
          ✓ <?php esc_html_e( 'Current Plan', 'ezy-ai-performance-optimizer' ); ?>
        </span>
      </div>

      <!-- Pro Plan -->
      <div style="border:2px solid #FFB800;border-top:4px solid #FFB800;border-radius:12px;padding:24px;text-align:center;position:relative;box-shadow:0 4px 20px rgba(255,184,0,0.15);">
        <div style="position:absolute;top:-13px;left:50%;transform:translateX(-50%);background:#FFB800;color:#fff;font-size:10px;font-weight:800;padding:3px 14px;border-radius:20px;white-space:nowrap;">
          ⭐ <?php esc_html_e( 'MOST POPULAR', 'ezy-ai-performance-optimizer' ); ?>
        </div>
        <div style="font-size:18px;font-weight:800;color:#d97706;"><?php esc_html_e( 'Pro', 'ezy-ai-performance-optimizer' ); ?></div>
        <div style="font-size:32px;font-weight:900;margin:8px 0;">$29<span style="font-size:14px;font-weight:400;color:#6B7280;">/mo</span></div>
        <div style="font-size:12px;color:#6B7280;margin-bottom:16px;"><?php esc_html_e( 'Unlimited scans + all features', 'ezy-ai-performance-optimizer' ); ?></div>
        <a href="https://ehut.tech/ezy-ai-performance-optimizer#pricing" target="_blank" rel="noopener noreferrer"
           style="display:inline-block;background:linear-gradient(135deg,#FFB800,#f59e0b);color:#fff;font-weight:700;font-size:13px;padding:8px 22px;border-radius:8px;text-decoration:none;">
          ⭐ <?php esc_html_e( 'Upgrade to Pro', 'ezy-ai-performance-optimizer' ); ?> &rarr;
        </a>
      </div>
    </div>

    <!-- Feature Comparison Table -->
    <div style="margin-top:28px;overflow-x:auto;">
      <table style="width:100%;max-width:700px;border-collapse:collapse;font-size:13px;">
        <thead>
          <tr style="background:#F3F4F6;">
            <th style="text-align:left;padding:12px 16px;font-weight:700;color:#374151;border-bottom:2px solid #E5E7EB;">
              <?php esc_html_e( 'Feature', 'ezy-ai-performance-optimizer' ); ?>
            </th>
            <th style="text-align:center;padding:12px 16px;font-weight:700;color:#6C63FF;border-bottom:2px solid #E5E7EB;">
              <?php esc_html_e( 'Free', 'ezy-ai-performance-optimizer' ); ?>
            </th>
            <th style="text-align:center;padding:12px 16px;font-weight:700;color:#d97706;border-bottom:2px solid #E5E7EB;">
              ⭐ <?php esc_html_e( 'Pro', 'ezy-ai-performance-optimizer' ); ?>
            </th>
          </tr>
        </thead>
        <tbody>
          <?php
          $ezy_ai_comparison = [
            [ 'AI Scans / Month',                '10',   'Unlimited' ],
            [ 'Core Web Vitals Dashboard',        '✅',   '✅' ],
            [ 'Smart Script Deferral',            '✅',   '✅' ],
            [ 'LCP Preload + Lazy Load',          '✅',   '✅' ],
            [ 'Plugin Analyzer',                  'Top 5','Full ✅' ],
            [ 'Device-Based Optimization',        '✗',    '✅' ],
            [ 'Weekly AI Learning Scan',          '✗',    '✅' ],
            [ 'White-Label Reports',              '✗',    '✅' ],
            [ 'Custom AI Rules (per script)',      '✗',    '✅' ],
            [ 'WooCommerce-Aware Mode',           '✗',    '✅' ],
            [ 'INP Measurement',                  '✗',    '✅' ],
            [ 'Unlimited Sites',                  '✗',    '✅' ],
            [ 'Priority Support',                 '✗',    '✅' ],
            [ '30-Day Money-Back Guarantee',      '✗',    '✅' ],
          ];
          foreach ( $ezy_ai_comparison as $ezy_ai_i => $ezy_ai_row ) :
            $ezy_ai_bg = ( $ezy_ai_i % 2 === 0 ) ? '#FFFFFF' : '#F9FAFB';
            $ezy_ai_is_pro_only = ( $ezy_ai_row[1] === '✗' );
          ?>
          <tr style="background:<?php echo esc_attr( $ezy_ai_bg ); ?>;">
            <td style="padding:10px 16px;color:#374151;border-bottom:1px solid #F3F4F6;font-weight:<?php echo $ezy_ai_is_pro_only ? '600' : '400'; ?>;">
              <?php echo esc_html( $ezy_ai_row[0] ); ?>
            </td>
            <td style="padding:10px 16px;text-align:center;border-bottom:1px solid #F3F4F6;color:<?php echo $ezy_ai_row[1] === '✗' ? '#9CA3AF' : '#374151'; ?>;">
              <?php echo esc_html( $ezy_ai_row[1] ); ?>
            </td>
            <td style="padding:10px 16px;text-align:center;border-bottom:1px solid #F3F4F6;color:<?php echo $ezy_ai_row[2] === '✅' || strpos($ezy_ai_row[2],'✅') !== false ? '#16a34a' : '#374151'; ?>;font-weight:600;">
              <?php echo esc_html( $ezy_ai_row[2] ); ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- CTA -->
    <div style="margin-top:24px;padding:20px;background:linear-gradient(135deg,#FFF8E1,#FFFDE7);border:1px solid #FFB800;border-radius:12px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
      <div>
        <div style="font-weight:700;color:#92400e;font-size:14px;">⚡ <?php esc_html_e( 'Ready to unlock all features?', 'ezy-ai-performance-optimizer' ); ?></div>
        <div style="font-size:12px;color:#78350f;margin-top:4px;"><?php esc_html_e( 'Get unlimited AI scans, white-label reports, device optimization & more.', 'ezy-ai-performance-optimizer' ); ?></div>
      </div>
      <a href="https://ehut.tech/ezy-ai-performance-optimizer#pricing" target="_blank" rel="noopener noreferrer"
         style="background:linear-gradient(135deg,#FFB800,#f59e0b);color:#fff;font-weight:700;font-size:13px;padding:10px 24px;border-radius:8px;text-decoration:none;white-space:nowrap;">
        ⭐ <?php esc_html_e( 'Upgrade to Pro — $29/mo', 'ezy-ai-performance-optimizer' ); ?> &rarr;
      </a>
    </div>

    <p style="font-size:11px;color:#9CA3AF;margin-top:12px;text-align:center;">
      <?php esc_html_e( '30-day money-back guarantee · Cancel anytime · Billed monthly', 'ezy-ai-performance-optimizer' ); ?>
    </p>
  </div>

</div>
