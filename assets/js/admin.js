/*!
 * Río Lagartos Tours — Admin JS
 */
(function () {
  'use strict';

  /* ─── TABS ─── */
  var tabs = document.querySelectorAll('.rlt-tab');
  var panels = document.querySelectorAll('.rlt-panel');
  var hiddenTab = document.getElementById('rlt-active-tab');

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var target = tab.dataset.tab;
      tabs.forEach(function (t) { t.classList.toggle('is-active', t === tab); });
      panels.forEach(function (p) { p.classList.toggle('is-active', p.dataset.panel === target); });
      if (hiddenTab) hiddenTab.value = target;

      // Sync URL hash sin recargar
      try {
        var url = new URL(window.location.href);
        url.searchParams.set('tab', target);
        history.replaceState(null, '', url.toString());
      } catch (e) {}
    });
  });

  /* ─── COPY ─── */
  document.querySelectorAll('.rlt-copy').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var text = btn.dataset.copy || '';
      if (!text) return;
      var done = function () {
        var original = btn.textContent;
        btn.textContent = '✓ Copiado';
        btn.classList.add('is-copied');
        setTimeout(function () {
          btn.textContent = original;
          btn.classList.remove('is-copied');
        }, 1600);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done).catch(function () {
          fallback(text); done();
        });
      } else {
        fallback(text); done();
      }
    });
  });

  function fallback(text) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.left = '-9999px';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); } catch (e) {}
    document.body.removeChild(ta);
  }

  /* ─── Auto-fill google_write desde place_id ─── */
  var pidInput = document.getElementById('rlt-g-pid');
  var writeInput = document.getElementById('rlt-g-write');
  if (pidInput && writeInput) {
    pidInput.addEventListener('input', function () {
      var v = pidInput.value.trim();
      if (v && !writeInput.value) {
        writeInput.value = 'https://search.google.com/local/writereview?placeid=' + v;
      }
    });
  }

})();
