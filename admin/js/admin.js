/* Ezy AI Performance Optimizer – Admin JS */
/* global jQuery, ezyAiPerfAdmin, Chart */
(function ($) {
  'use strict';

  var toast;

  function showToast(msg, duration) {
    if (!toast) toast = document.getElementById('ezy-toast');
    if (!toast) return;
    toast.textContent = msg;
    toast.style.display = 'block';
    clearTimeout(toast._t);
    toast._t = setTimeout(function () { toast.style.display = 'none'; }, duration || 3000);
  }

  /* ── AI Scan ─────────────────────────────────────────────────────────────── */
  function scanBtnReset() {
    var $btn = $('#ezy-run-scan');
    $btn.prop('disabled', false);
    $('#ezy-scan-spinner').hide();
    $('#ezy-scan-btn-label').text('Run AI Scan Now');
    $('#ezy-scan-progress-wrap').hide();
    $('#ezy-scan-bar').css('width', '0%');
    $('#ezy-scan-pct').text('0%');
  }

  function scanProgress(pct, msg) {
    $('#ezy-scan-progress-wrap').show();
    $('#ezy-scan-bar').css('width', pct + '%');
    $('#ezy-scan-pct').text(pct + '%');
    if (msg) { $('#ezy-scan-status-text').text(msg); }
  }

  function scanError(msg) {
    scanBtnReset();
    $('#ezy-scan-error').text('⚠️ ' + msg).show();
    setTimeout(function () { $('#ezy-scan-error').fadeOut(); }, 8000);
  }

  function runScan() {
    // Guard: prefer localized object → button data-attrs → global ajaxurl
    var cfg     = (typeof ezyAiPerfAdmin !== 'undefined') ? ezyAiPerfAdmin : {};
    var $btn    = $('#ezy-run-scan');
    var ajaxUrl = cfg.ajaxUrl || $btn.data('ajax-url') || (window.ajaxurl || '');
    var nonce   = cfg.nonce   || $btn.data('nonce')    || '';

    if (!ajaxUrl) {
      scanError('AJAX URL not found. Please reload the page.');
      return;
    }

    // Visual feedback — start immediately, no i18n required
    $('#ezy-scan-error').hide();
    $('#ezy-run-scan').prop('disabled', true);
    $('#ezy-scan-spinner').show();
    $('#ezy-scan-btn-label').text('Scanning…');
    scanProgress(10, 'Connecting to scanner…');

    // Animate progress bar while waiting
    var pct = 10;
    var progressTimer = setInterval(function () {
      if (pct < 85) {
        pct += Math.floor(Math.random() * 8) + 3;
        pct = Math.min(pct, 85);
        var msgs = [
          'Analysing plugins…',
          'Checking render-blocking scripts…',
          'Estimating Core Web Vitals…',
          'Measuring TTFB…',
          'Calculating AI score…'
        ];
        scanProgress(pct, msgs[Math.floor(Math.random() * msgs.length)]);
      }
    }, 600);

    $.post(ajaxUrl, {
      action: 'ezy_ai_run_scan',
      nonce:  nonce
    })
    .done(function (res) {
      clearInterval(progressTimer);
      scanProgress(100, 'Scan complete!');

      setTimeout(function () {
        scanBtnReset();

        if (!res || !res.success) {
          var errMsg = (res && res.data) ? res.data : 'Scan returned an error. Please try again.';
          scanError(errMsg);
          return;
        }
        renderScanResult(res.data);
        showToast('✅ Scan complete!');
      }, 400);
    })
    .fail(function (xhr) {
      clearInterval(progressTimer);
      var errDetail = '';
      if (xhr && xhr.status) { errDetail = ' (HTTP ' + xhr.status + ')'; }
      scanError('Request failed' + errDetail + '. Check your internet connection and try again.');
    });
  }

  function renderScanResult(data) {
    var score = data.score || 0;
    var cwv   = data.cwv   || {};

    // Score ring + value
    $('#ezy-score-value').text(score);
    animateRing(score);
    colorScore(score);
    var scoreLabel = score >= 90 ? '🟢 Excellent' : score >= 50 ? '🟡 Needs Work' : '🔴 Poor';
    $('#ezy-score-label').text(scoreLabel);

    // CWV metrics + mini progress bars
    var lcpMs  = cwv.lcp  || 0;
    var cls    = cwv.cls  || 0;
    var fidMs  = cwv.fid  || 0;
    var ttfbMs = cwv.ttfb || 0;

    setMetric('#ezy-lcp',  lcpMs  ? (lcpMs / 1000).toFixed(2) + ' s'  : '--', lcpMs  < 2500 ? 'good' : lcpMs  < 4000 ? 'warn' : 'bad');
    setMetric('#ezy-cls',  cls    ? cls.toFixed(2)                      : '--', cls    < 0.1  ? 'good' : cls    < 0.25  ? 'warn' : 'bad');
    setMetric('#ezy-fid',  fidMs  ? fidMs.toFixed(0) + ' ms'            : '--', fidMs  < 100  ? 'good' : fidMs  < 300  ? 'warn' : 'bad');
    setMetric('#ezy-ttfb', ttfbMs ? ttfbMs.toFixed(0) + ' ms'          : '--', ttfbMs < 800  ? 'good' : ttfbMs < 1800 ? 'warn' : 'bad');

    // Mini bars (fill % relative to max good threshold)
    setBar('#ezy-lcp-bar',  Math.max(0, 100 - (lcpMs  / 40)),  lcpMs  < 2500 ? 'good' : lcpMs  < 4000 ? 'warn' : 'bad');
    setBar('#ezy-cls-bar',  Math.max(0, 100 - (cls    * 400)), cls    < 0.1  ? 'good' : cls    < 0.25  ? 'warn' : 'bad');
    setBar('#ezy-fid-bar',  Math.max(0, 100 - (fidMs  / 3)),   fidMs  < 100  ? 'good' : fidMs  < 300  ? 'warn' : 'bad');
    setBar('#ezy-ttfb-bar', Math.max(0, 100 - (ttfbMs / 18)), ttfbMs < 800  ? 'good' : ttfbMs < 1800 ? 'warn' : 'bad');

    // Suggestions
    var $list = $('#ezy-suggestions');
    $list.empty();
    (data.suggestions || []).forEach(function (s) {
      $list.append('<li style="margin-bottom:6px">' + $('<span>').text(s).html() + '</li>');
    });
    if (!data.suggestions || !data.suggestions.length) {
      $list.append('<li>🎉 No critical issues found — your site is well-optimized!</li>');
    }

    // Update scan date label
    var now  = new Date();
    var opts = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    $('#ezy-scan-date-label').text('Last scanned: ' + now.toLocaleString(undefined, opts));

    // Scroll to results smoothly
    var $results = $('#ezy-scan-results');
    if ($results.length) {
      setTimeout(function () {
        $results[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 200);
    }
  }

  function setBar(selector, pct, cls) {
    $(selector).css('width', Math.min(100, Math.max(0, pct)) + '%')
               .removeClass('good warn bad').addClass(cls || 'good');
  }

  function setMetric(selector, val, cls) {
    $(selector).text(val).removeClass('good warn bad').addClass(cls || '');
  }

  function animateRing(score) {
    var circle = document.getElementById('ezy-ring-circle');
    if (!circle) return;
    var r = 45, circ = 2 * Math.PI * r;
    circle.style.strokeDasharray  = circ;
    circle.style.strokeDashoffset = circ - (score / 100) * circ;
    circle.setAttribute('stroke', score >= 90 ? '#2ECC71' : score >= 50 ? '#FFB347' : '#FF5B5B');
  }

  function colorScore(score) {
    $('#ezy-score-value').removeClass('good warn bad').addClass(score >= 90 ? 'good' : score >= 50 ? 'warn' : 'bad');
  }

  /* ── Plugin report ───────────────────────────────────────────────────────── */
  function loadPluginReport() {
    // Guard: prefer localized object → button data-attrs → global ajaxurl
    var $btn    = $('#ezy-load-plugins');
    var cfg     = (typeof ezyAiPerfAdmin !== 'undefined') ? ezyAiPerfAdmin : {};
    var ajaxUrl = cfg.ajaxUrl || $btn.data('ajax-url') || (window.ajaxurl || '');
    var nonce   = cfg.nonce   || $btn.data('nonce')    || '';

    if (!ajaxUrl) {
      showToast('⚠️ AJAX URL not found. Please reload the page.');
      return;
    }
    var $label = $btn.find('.ezy-label');
    var $tbody = $('#ezy-plugin-tbody');

    $btn.prop('disabled', true).addClass('ezy-loading');
    $label.text('Analysing…');
    $tbody.html('<tr><td colspan="4" style="text-align:center;color:#9CA3AF;padding:32px">⏳ Scanning plugins, please wait…</td></tr>');

    $.post(ajaxUrl, {
      action: 'ezy_ai_get_plugin_report',
      nonce:  nonce
    })
    .done(function (res) {
      $btn.prop('disabled', false).removeClass('ezy-loading');
      $label.text('Analyse Plugins');
      if (!res || !res.success) {
        $tbody.html('<tr><td colspan="4" style="text-align:center;color:#EF4444;padding:32px">⚠️ Could not load report. Please try again.</td></tr>');
        return;
      }
      renderPluginReport(res.data);
      showToast('✅ Plugin analysis complete!', 4000);
    })
    .fail(function (xhr) {
      $btn.prop('disabled', false).removeClass('ezy-loading');
      $label.text('Analyse Plugins');
      var detail = (xhr && xhr.status) ? ' (HTTP ' + xhr.status + ')' : '';
      $tbody.html('<tr><td colspan="4" style="text-align:center;color:#EF4444;padding:32px">⚠️ Request failed' + detail + '. Please try again.</td></tr>');
    });
  }

  function renderPluginReport(plugins) {
    var $tbody = $('#ezy-plugin-tbody');
    $tbody.empty();
    plugins.forEach(function (p) {
      var row = '<tr>' +
        '<td><strong>' + $('<span>').text(p.name).html() + '</strong><br><small style="color:#6B7280">' + $('<span>').text(p.slug).html() + '</small></td>' +
        '<td>' + $('<span>').text(p.version).html() + '</td>' +
        '<td><span class="ezy-impact ' + p.impact + '">' + p.impact + '</span></td>' +
        '<td>' + ($('<span>').text(p.suggestion).html() || '—') + '</td>' +
        '</tr>';
      $tbody.append(row);
    });
  }

  /* ── Optimization apply ──────────────────────────────────────────────────── */
  function applyOptimization(type) {
    var cfg     = (typeof ezyAiPerfAdmin !== 'undefined') ? ezyAiPerfAdmin : {};
    var ajaxUrl = cfg.ajaxUrl || (window.ajaxurl || '');
    var nonce   = cfg.nonce   || '';
    var i18n    = cfg.i18n    || {};
    if (!ajaxUrl) { showToast('⚠️ AJAX URL missing. Reload the page.'); return; }
    showToast(i18n.applying || 'Applying fix…');
    $.post(ajaxUrl, {
      action:            'ezy_ai_apply_optimization',
      nonce:             nonce,
      optimization_type: type
    }, function (res) {
      if (res && res.success) {
        showToast('✅ ' + (i18n.applied || 'Fix applied! Refreshing…'), 2000);
        setTimeout(function () { window.location.reload(); }, 1200);
      } else {
        showToast('⚠️ Could not apply fix.');
      }
    });
  }

  /* ── Script Inventory ────────────────────────────────────────────────────── */
  function escHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;').replace(/</g, '&lt;')
      .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function loadScriptInventory() {
    var $btn    = $('#ezy-load-scripts');
    var cfg     = (typeof ezyAiPerfAdmin !== 'undefined') ? ezyAiPerfAdmin : {};
    var ajaxUrl = cfg.ajaxUrl || $btn.data('ajax-url') || (window.ajaxurl || '');
    var nonce   = cfg.nonce   || $btn.data('nonce') || '';
    var $wrap   = $('#ezy-script-inventory-wrap');

    if (!ajaxUrl) { showToast('⚠️ AJAX URL missing. Reload the page.'); return; }

    $btn.prop('disabled', true).find('.ezy-label').text('⏳ Scanning…');
    $wrap.html('<p style="color:#9CA3AF;text-align:center;padding:32px 0;margin:0">⏳ Scanning your site\u2019s frontend for scripts and styles\u2026</p>');

    $.post(ajaxUrl, { action: 'ezy_ai_get_scripts', nonce: nonce })
    .done(function (res) {
      $btn.prop('disabled', false).find('.ezy-label').text('🔍 Scan & Load Scripts');
      if (!res || !res.success) {
        $wrap.html('<p style="color:#EF4444;text-align:center;padding:32px 0;margin:0">⚠️ ' + escHtml((res && res.data) ? res.data : 'Could not load scripts.') + '</p>');
        return;
      }
      renderScriptInventory(res.data);
      showToast('✅ Found ' + res.data.total + ' assets!', 4000);
    })
    .fail(function (xhr) {
      $btn.prop('disabled', false).find('.ezy-label').text('🔍 Scan & Load Scripts');
      $wrap.html('<p style="color:#EF4444;text-align:center;padding:32px 0;margin:0">⚠️ Request failed (HTTP ' + (xhr.status || '?') + ').</p>');
    });
  }

  function renderScriptInventory(data) {
    var assets = data.assets || [];
    var $wrap  = $('#ezy-script-inventory-wrap');

    if (!assets.length) {
      $wrap.html('<p style="color:#9CA3AF;text-align:center;padding:32px 0;margin:0">No scripts found. Make sure your site homepage is accessible.</p>');
      return;
    }

    var ruleColors = { auto: '#6B7280', defer: '#2563EB', async: '#7C3AED', remove: '#DC2626' };
    var ruleBgs    = { auto: '#F3F4F6', defer: '#DBEAFE', async: '#EDE9FE', remove: '#FEE2E2' };

    var html = '<p style="font-size:12px;color:#9CA3AF;margin:0 0 12px">📅 ' + escHtml(data.captured_at) + ' &nbsp;·&nbsp; ' + assets.length + ' assets &nbsp;·&nbsp; captured from <code>' + escHtml(data.captured_url) + '</code></p>';
    html += '<div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse;font-size:13px">';
    html += '<thead><tr style="background:#F9FAFB;border-bottom:2px solid #E5E7EB">';
    html += '<th style="text-align:left;padding:10px 12px;font-weight:600;color:#374151;white-space:nowrap">Handle</th>';
    html += '<th style="text-align:left;padding:10px 12px;font-weight:600;color:#374151">Type</th>';
    html += '<th style="text-align:left;padding:10px 12px;font-weight:600;color:#374151">Source (truncated)</th>';
    html += '<th style="text-align:center;padding:10px 12px;font-weight:600;color:#374151;white-space:nowrap">Rule</th>';
    html += '</tr></thead><tbody>';

    assets.forEach(function (a) {
      var rule     = a.rule || 'auto';
      var srcFull  = a.src  || '';
      var srcShort = srcFull.replace(/https?:\/\/[^\/]+/, '');
      if (srcShort.length > 48) { srcShort = srcShort.substring(0, 48) + '…'; }
      var typeBg  = a.type === 'js' ? '#FEF3C7' : '#DBEAFE';
      var typeClr = a.type === 'js' ? '#92400E'  : '#1E40AF';

      html += '<tr style="border-bottom:1px solid #F3F4F6" data-handle="' + escHtml(a.handle) + '">';
      html += '<td style="padding:10px 12px"><code style="font-size:12px;background:#F3F4F6;padding:2px 6px;border-radius:4px">' + escHtml(a.handle) + '</code></td>';
      html += '<td style="padding:10px 12px"><span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;background:' + typeBg + ';color:' + typeClr + '">' + escHtml(a.type.toUpperCase()) + '</span></td>';
      html += '<td style="padding:10px 12px;color:#6B7280;font-size:12px" title="' + escHtml(srcFull) + '">' + escHtml(srcShort) + '</td>';
      html += '<td style="padding:10px 12px;text-align:center"><div style="display:flex;gap:4px;justify-content:center;flex-wrap:nowrap">';
      ['auto', 'defer', 'async', 'remove'].forEach(function (r) {
        var active = rule === r;
        html += '<button type="button" class="ezy-script-rule-btn"' +
          ' data-handle="' + escHtml(a.handle) + '" data-rule="' + r + '"' +
          ' style="font-size:11px;padding:3px 9px;border-radius:6px;cursor:pointer;white-space:nowrap;' +
          'border:1px solid ' + (active ? ruleColors[r] : '#D1D5DB') + ';' +
          'background:' + (active ? ruleBgs[r] : '#fff') + ';' +
          'color:' + (active ? ruleColors[r] : '#9CA3AF') + ';' +
          'font-weight:' + (active ? '700' : '400') + '">' + r + '</button>';
      });
      html += '</div></td></tr>';
    });

    html += '</tbody></table></div>';
    $wrap.html(html);
  }

  function saveScriptRule(handle, rule) {
    var cfg     = (typeof ezyAiPerfAdmin !== 'undefined') ? ezyAiPerfAdmin : {};
    var ajaxUrl = cfg.ajaxUrl || (window.ajaxurl || '');
    var nonce   = cfg.nonce   || '';
    if (!ajaxUrl) { showToast('⚠️ AJAX URL missing.'); return; }

    showToast('Saving rule for ' + handle + '…');
    $.post(ajaxUrl, {
      action: 'ezy_ai_save_script_rule',
      nonce:  nonce,
      handle: handle,
      rule:   rule
    })
    .done(function (res) {
      if (res && res.success) {
        showToast('✅ ' + handle + ' → ' + rule, 4000);
        // Update button styles in the row without re-rendering
        var ruleColors = { auto: '#6B7280', defer: '#2563EB', async: '#7C3AED', remove: '#DC2626' };
        var ruleBgs    = { auto: '#F3F4F6', defer: '#DBEAFE', async: '#EDE9FE', remove: '#FEE2E2' };
        $('tr[data-handle="' + handle + '"] .ezy-script-rule-btn').each(function () {
          var $b = $(this), r = $b.data('rule'), active = (r === rule);
          $b.css({
            'border-color': active ? ruleColors[r] : '#D1D5DB',
            'background'  : active ? ruleBgs[r]    : '#fff',
            'color'       : active ? ruleColors[r] : '#9CA3AF',
            'font-weight' : active ? '700'         : '400'
          });
        });
        // Update rules badge count
        var count = res.data.total_rules;
        var $badge = $('#ezy-rules-badge');
        if (count > 0) {
          $badge.text(count + ' custom ' + (count === 1 ? 'rule' : 'rules') + ' active').show();
        } else {
          $badge.hide();
        }
      } else {
        showToast('⚠️ Could not save rule.');
      }
    })
    .fail(function () { showToast('⚠️ Request failed.'); });
  }

  /* ── Score history chart ─────────────────────────────────────────────────── */
  function loadHistoryChart() {
    var ctx = document.getElementById('ezy-history-chart');
    if (!ctx) return;
    var cfg     = (typeof ezyAiPerfAdmin !== 'undefined') ? ezyAiPerfAdmin : {};
    var ajaxUrl = cfg.ajaxUrl || (window.ajaxurl || '');
    var nonce   = cfg.nonce   || '';
    if (!ajaxUrl) return;

    $.post(ajaxUrl, {
      action: 'ezy_ai_get_scan_history',
      nonce:  nonce
    }, function (res) {
      if (!res.success) return;
      var rows   = res.data.reverse();
      var labels = rows.map(function (r) { return r.scan_date.substring(0, 10); });
      var scores = rows.map(function (r) { return r.score; });

      new Chart(ctx, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: 'AI Performance Score',
            data:  scores,
            borderColor: '#6C63FF',
            backgroundColor: 'rgba(108,99,255,0.12)',
            borderWidth: 3,
            pointRadius: 5,
            pointBackgroundColor: '#6C63FF',
            tension: 0.4,
            fill: true
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            y: { min: 0, max: 100, grid: { color: '#F3F4F6' } },
            x: { grid: { display: false } }
          }
        }
      });
    });
  }

  /* ── Init ────────────────────────────────────────────────────────────────── */
  $(function () {
    // Append toast element
    $('body').append('<div id="ezy-toast"></div>');
    toast = document.getElementById('ezy-toast');

    $('#ezy-run-scan').on('click', function (e) { e.preventDefault(); runScan(); });
    $('#ezy-load-plugins').on('click', function (e) { e.preventDefault(); loadPluginReport(); });

    $(document).on('click', '.ezy-apply-fix', function () {
      applyOptimization($(this).data('type'));
    });

    loadHistoryChart();

    // Auto-load plugin report if on plugin page (only when ezyAiPerfAdmin is available)
    if ($('#ezy-plugin-tbody').length && typeof ezyAiPerfAdmin !== 'undefined') {
      loadPluginReport();
    }

    // Script Optimizer: load inventory + per-script rule buttons
    $('#ezy-load-scripts').on('click', function (e) { e.preventDefault(); loadScriptInventory(); });
    $(document).on('click', '.ezy-script-rule-btn', function () {
      saveScriptRule($(this).data('handle'), $(this).data('rule'));
    });

    // Tabs
    $(document).on('click', '.ezy-tab', function () {
      var target = $(this).data('tab');
      $('.ezy-tab').removeClass('active');
      $(this).addClass('active');
      $('.ezy-tab-content').hide();
      $('#' + target).show();
    });
    $('.ezy-tab:first').trigger('click');
  });

}(jQuery));
