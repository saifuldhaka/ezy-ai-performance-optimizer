<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!-- ── Donate Sidebar ────────────────────────────────────────────────────── -->
<div class="ezy-donate-sidebar" style="flex:0 0 300px;min-width:260px">

  <div class="ezy-card" style="text-align:center;padding:28px 24px">

    <!-- Heart icon -->
    <div style="width:64px;height:64px;border-radius:50%;background:#f0f4f0;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#4a7c5b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
      </svg>
    </div>

    <h2 style="font-size:20px;font-weight:800;color:#1a2b1a;margin:0 0 8px"><?php esc_html_e( 'Support This Plugin', 'ezy-ai-performance-optimizer' ); ?></h2>
    <p style="font-size:13px;color:#5a7a5a;margin:0 0 20px;line-height:1.6">
      <?php esc_html_e( 'Your donation helps keep this plugin free & maintained. Every contribution, big or small, means the world! 🙏', 'ezy-ai-performance-optimizer' ); ?>
    </p>

    <!-- Amount selector -->
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#7a9a7a;margin-bottom:10px;text-align:left">
      <?php esc_html_e( 'Choose an amount', 'ezy-ai-performance-optimizer' ); ?>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px" class="ezy-donate-amounts">
      <button type="button" class="ezy-donate-amt" data-amount="5"
        style="border:1.5px solid #d0ddd0;background:#fff;border-radius:8px;padding:10px 8px;cursor:pointer;font-size:13px;color:#2a4a2a">
        ☕ <strong>$5</strong><br><span style="font-size:11px;color:#7a9a7a"><?php esc_html_e( 'Buy a coffee', 'ezy-ai-performance-optimizer' ); ?></span>
      </button>
      <button type="button" class="ezy-donate-amt ezy-donate-selected" data-amount="10"
        style="border:2px solid #4a7c5b;background:#f0f7f2;border-radius:8px;padding:10px 8px;cursor:pointer;font-size:13px;color:#2a4a2a">
        🤍 <strong>$10</strong><br><span style="font-size:11px;color:#4a7c5b"><?php esc_html_e( 'Show some love', 'ezy-ai-performance-optimizer' ); ?></span>
      </button>
      <button type="button" class="ezy-donate-amt" data-amount="25"
        style="border:1.5px solid #d0ddd0;background:#fff;border-radius:8px;padding:10px 8px;cursor:pointer;font-size:13px;color:#2a4a2a">
        ⭐ <strong>$25</strong><br><span style="font-size:11px;color:#7a9a7a"><?php esc_html_e( 'Be a supporter', 'ezy-ai-performance-optimizer' ); ?></span>
      </button>
      <button type="button" class="ezy-donate-amt" data-amount="50"
        style="border:1.5px solid #d0ddd0;background:#fff;border-radius:8px;padding:10px 8px;cursor:pointer;font-size:13px;color:#2a4a2a">
        ⚡ <strong>$50</strong><br><span style="font-size:11px;color:#7a9a7a"><?php esc_html_e( 'Power it up!', 'ezy-ai-performance-optimizer' ); ?></span>
      </button>
    </div>

    <!-- Custom amount -->
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#7a9a7a;margin-bottom:8px;text-align:left">
      <?php esc_html_e( 'Or enter custom amount', 'ezy-ai-performance-optimizer' ); ?>
    </div>
    <div style="display:flex;align-items:center;border:1.5px solid #d0ddd0;border-radius:8px;overflow:hidden;margin-bottom:14px">
      <span style="padding:0 10px;color:#7a9a7a;font-size:15px;font-weight:600">$</span>
      <input type="number" class="ezy-donate-custom" min="1"
        placeholder="<?php esc_attr_e( 'Enter amount…', 'ezy-ai-performance-optimizer' ); ?>"
        style="flex:1;border:none;outline:none;padding:9px 8px 9px 0;font-size:13px;background:transparent;color:#1a2b1a">
      <span style="padding:0 10px;color:#aaa;font-size:12px">USD</span>
    </div>

    <!-- Confirmation line -->
    <div class="ezy-donate-confirm" style="background:#f0f7f2;border-radius:8px;padding:10px 14px;display:flex;align-items:center;gap:8px;margin-bottom:14px;font-size:13px;color:#2a4a2a">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4a7c5b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" fill="#4a7c5b"/>
      </svg>
      <?php esc_html_e( "You're donating", 'ezy-ai-performance-optimizer' ); ?>
      <strong class="ezy-donate-amount-label">$10.00 USD</strong>
      — <?php esc_html_e( 'thank you!', 'ezy-ai-performance-optimizer' ); ?> 💚
    </div>

    <!-- Donate button -->
    <button type="button" class="ezy-donate-btn"
      style="width:100%;background:#2d5a3d;color:#fff;border:none;border-radius:8px;padding:13px;font-size:15px;font-weight:700;cursor:pointer;letter-spacing:.01em">
      <?php esc_html_e( 'Donate via PayPal', 'ezy-ai-performance-optimizer' ); ?>
    </button>

    <p style="font-size:11px;color:#aaa;margin:10px 0 0">
      <?php esc_html_e( "You'll be redirected to PayPal to complete your donation safely.", 'ezy-ai-performance-optimizer' ); ?>
    </p>
  </div><!-- /.ezy-card -->

  <!-- Plugin info card -->
  <div class="ezy-card" style="margin-top:16px;text-align:center;padding:16px">
    <div style="font-size:12px;color:var(--ezy-muted);margin-bottom:8px"><?php esc_html_e( 'by', 'ezy-ai-performance-optimizer' ); ?> <strong>eHut.tech</strong></div>
    <a href="https://ehut.tech/" target="_blank" rel="noopener noreferrer" style="font-size:12px;color:var(--ezy-primary)">ehut.tech</a>
    &nbsp;·&nbsp;
    <a href="https://github.com/saifuldhaka/ezy-ai-performance-optimizer/" target="_blank" rel="noopener noreferrer" style="font-size:12px;color:var(--ezy-primary)"><?php esc_html_e( 'GitHub', 'ezy-ai-performance-optimizer' ); ?></a>
  </div>

</div><!-- /.ezy-donate-sidebar -->

<script>
/* Donate sidebar — works on every page (scoped to nearest sidebar) */
(function() {
  var paypalEmail = 'abssaiful@gmail.com';

  document.querySelectorAll('.ezy-donate-sidebar').forEach(function(sidebar) {
    var selectedAmount = 10;
    var amtBtns  = sidebar.querySelectorAll('.ezy-donate-amt');
    var customIn = sidebar.querySelector('.ezy-donate-custom');
    var label    = sidebar.querySelector('.ezy-donate-amount-label');
    var btn      = sidebar.querySelector('.ezy-donate-btn');

    function updateConfirm(amt) {
      if (label) label.textContent = '$' + parseFloat(amt).toFixed(2) + ' USD';
    }

    function clearSelection() {
      amtBtns.forEach(function(b) {
        b.style.border     = '1.5px solid #d0ddd0';
        b.style.background = '#fff';
        var sp = b.querySelector('span');
        if (sp) sp.style.color = '#7a9a7a';
      });
    }

    amtBtns.forEach(function(b) {
      b.addEventListener('click', function() {
        selectedAmount = parseFloat(b.dataset.amount);
        clearSelection();
        b.style.border     = '2px solid #4a7c5b';
        b.style.background = '#f0f7f2';
        var sp = b.querySelector('span');
        if (sp) sp.style.color = '#4a7c5b';
        customIn.value = '';
        updateConfirm(selectedAmount);
      });
    });

    customIn.addEventListener('input', function() {
      var val = parseFloat(this.value);
      if (val > 0) {
        selectedAmount = val;
        clearSelection();
        updateConfirm(val);
      }
    });

    btn.addEventListener('click', function() {
      if (!selectedAmount || selectedAmount < 1) {
        alert('Please enter a valid donation amount.');
        return;
      }
      var url = 'https://www.paypal.com/donate/?business=' + encodeURIComponent(paypalEmail)
              + '&amount=' + encodeURIComponent(selectedAmount.toFixed(2))
              + '&currency_code=USD';
      window.open(url, '_blank', 'noopener,noreferrer');
    });

    updateConfirm(selectedAmount);
  });
})();
</script>
