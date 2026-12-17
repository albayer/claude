/* KAPA Bilişim — tema düğmesi (site ve admin ortak). Sistem → Açık → Koyu */
(function () {
  'use strict';
  var KEY = 'kapa_theme';
  var ORDER = ['system', 'light', 'dark'];
  var root = document.documentElement;

  function get() {
    try { var t = localStorage.getItem(KEY); return t === 'light' || t === 'dark' ? t : 'system'; } catch (e) { return 'system'; }
  }
  function apply(t) {
    if (t === 'system') { root.removeAttribute('data-theme'); } else { root.setAttribute('data-theme', t); }
    var m = document.querySelector('meta[name="color-scheme"]');
    if (m) { m.setAttribute('content', t === 'light' ? 'only light' : (t === 'dark' ? 'dark' : 'light dark')); }
    document.querySelectorAll('[data-theme-toggle]').forEach(function (b) {
      b.setAttribute('data-state', t);
      var labels = {};
      try { labels = JSON.parse(b.getAttribute('data-labels') || '{}'); } catch (e) { /* yok say */ }
      if (labels[t]) {
        b.setAttribute('aria-label', labels[t]);
        b.setAttribute('title', labels[t]);
        var txt = b.querySelector('.theme-toggle-text');
        if (txt) { txt.textContent = labels[t]; }
      }
    });
  }
  function set(t) {
    try { if (t === 'system') { localStorage.removeItem(KEY); } else { localStorage.setItem(KEY, t); } } catch (e) { /* yok say */ }
    apply(t);
  }

  apply(get());
  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('[data-theme-toggle]');
    if (!b) { return; }
    var next = ORDER[(ORDER.indexOf(get()) + 1) % ORDER.length];
    set(next);
  });
})();
