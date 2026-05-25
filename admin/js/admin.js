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
    // Guard: ensure config object exists
    var cfg = (typeof ezyAiPerfAdmin !== 'undefined') ? ezyAiPerfAdmin : {};
    var ajaxUrl = cfg.ajaxUrl || (window.ajaxurl || '');
    var nonce   = cfg.nonce   || '';

    if (!ajaxUrl) {
      scanError('AJAX URL not found. Please reload the page.');
      return;
    }

    // Visual feedback — start immediately, no i18n required
    $('#ezy-scan-error').hide();
    $('#ezy-scan-results').hide();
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

    // Reveal results
    $('#ezy-scan-results').fadeIn(400);
    setTimeout(function () {
      $('#ezy-scan-results')[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 450);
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
    var $btn = $('#ezy-load-plugins');
    if ($btn.length) $btn.addClass('ezy-loading').prop('disabled', true);

    $.post(ezyAiPerfAdmin.ajaxUrl, {
      action: 'ezy_ai_get_plugin_report',
      nonce:  ezyAiPerfAdmin.nonce
    }, function (res) {
      if ($btn.length) $btn.removeClass('ezy-loading').prop('disabled', false);
      if (!res.success) return;
      renderPluginReport(res.data);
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
    showToast(ezyAiPerfAdmin.i18n.applying);
    $.post(ezyAiPerfAdmin.ajaxUrl, {
      action:            'ezy_ai_apply_optimization',
      nonce:             ezyAiPerfAdmin.nonce,
      optimization_type: type
    }, function (res) {
      if (res.success) {
        showToast('✅ ' + ezyAiPerfAdmin.i18n.applied, 4000);
      } else {
        showToast('⚠️ Could not apply fix.');
      }
    });
  }

  /* ── Score history chart ─────────────────────────────────────────────────── */
  function loadHistoryChart() {
    var ctx = document.getElementById('ezy-history-chart');
    if (!ctx) return;

    $.post(ezyAiPerfAdmin.ajaxUrl, {
      action: 'ezy_ai_get_scan_history',
      nonce:  ezyAiPerfAdmin.nonce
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
    $('#ezy-load-plugins').on('click', loadPluginReport);

    $(document).on('click', '.ezy-apply-fix', function () {
      applyOptimization($(this).data('type'));
    });

    loadHistoryChart();

    // Auto-load plugin report if on plugin page
    if ($('#ezy-plugin-tbody').length) loadPluginReport();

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
