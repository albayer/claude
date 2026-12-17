/* KAPA Bilişim — site betiği: mobil menü, çerez onayı, takip kodları */
(function () {
  'use strict';

  // Mobil menü
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Çerez onayı
  var KEY = 'kapa_consent';
  function getConsent() {
    try { return localStorage.getItem(KEY); } catch (e) { return null; }
  }
  function setConsent(v) {
    try { localStorage.setItem(KEY, v); } catch (e) { /* özel modda depolama kapalı olabilir */ }
  }

  function addScript(src) {
    var s = document.createElement('script');
    s.async = true;
    s.src = src;
    document.head.appendChild(s);
  }

  function loadTracking() {
    var t = window.KAPA_TRACKING;
    if (!t || window.__kapaTrackingLoaded) { return; }
    window.__kapaTrackingLoaded = true;

    if (t.gtm) {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
      addScript('https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(t.gtm));
    }
    if (t.ga4) {
      window.dataLayer = window.dataLayer || [];
      window.gtag = function () { window.dataLayer.push(arguments); };
      window.gtag('js', new Date());
      window.gtag('config', t.ga4);
      addScript('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(t.ga4));
    }
    if (t.pixel) {
      /* Meta Pixel temel kodu */
      !function (f, b, e, v, n, tt, s) {
        if (f.fbq) { return; } n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); };
        if (!f._fbq) { f._fbq = n; } n.push = n; n.loaded = true; n.version = '2.0'; n.queue = [];
        tt = b.createElement(e); tt.async = true; tt.src = v; s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(tt, s);
      }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
      window.fbq('init', t.pixel);
      window.fbq('track', 'PageView');
    }
  }

  var banner = document.getElementById('cookie-banner');
  var consent = getConsent();
  var t = window.KAPA_TRACKING;

  if (t && !t.needsConsent) {
    loadTracking();
  } else if (consent === 'accept') {
    loadTracking();
  } else if (consent === null && banner && t) {
    // Takip kodu yoksa çerez bandına gerek yok
    banner.hidden = false;
  }

  if (banner) {
    banner.addEventListener('click', function (ev) {
      var btn = ev.target.closest('[data-consent]');
      if (!btn) { return; }
      var value = btn.getAttribute('data-consent');
      setConsent(value);
      banner.hidden = true;
      if (value === 'accept') { loadTracking(); }
    });
  }

  // ===== Dönüşüm takibi =====
  // 1) Form kaynağı: hangi sayfadan siteye girildi, formdan önce hangi yazı/hizmet sayfası okundu.
  //    Sekme kapanınca silinir; yalnızca form gönderilirse mesajla birlikte kaydedilir.
  var path = location.pathname;
  try {
    if (!sessionStorage.getItem('kapa_landing')) {
      sessionStorage.setItem('kapa_landing', path);
      var ref = document.referrer ? new URL(document.referrer) : null;
      sessionStorage.setItem('kapa_referrer', ref && ref.host !== location.host ? ref.host : '');
    }
    if (!/\/(iletisim|contact)\/?$/.test(path)) { sessionStorage.setItem('kapa_source', path); }
    document.querySelectorAll('input[data-attr]').forEach(function (i) {
      var k = { landing: 'kapa_landing', source: 'kapa_source', referrer: 'kapa_referrer' }[i.getAttribute('data-attr')];
      i.value = sessionStorage.getItem(k) || '';
    });
  } catch (e) { /* depolama kapalıysa kaynak bilgisi gönderilmez */ }

  // 2) GA4 / GTM / Meta olayları (yalnızca çerez onayı verildiyse ve kod tanımlıysa)
  function track(name, params) {
    if (!window.__kapaTrackingLoaded) { return; }
    params = params || {};
    try { params.content_source = sessionStorage.getItem('kapa_source') || ''; } catch (e) { /* yok say */ }
    if (window.gtag) { window.gtag('event', name, params); }
    else if (window.dataLayer) { var o = { event: name }; for (var k in params) { o[k] = params[k]; } window.dataLayer.push(o); }
    if (window.fbq && name === 'generate_lead') { window.fbq('track', 'Lead'); }
  }
  if (document.querySelector('[data-conversion="lead"]')) { track('generate_lead', { method: 'form' }); }
  document.addEventListener('click', function (ev) {
    var a = ev.target.closest('a[href]');
    if (!a) { return; }
    var h = a.getAttribute('href');
    if (/^tel:/.test(h)) { track('click_phone'); }
    else if (/wa\.me|whatsapp/.test(h)) { track('click_whatsapp'); }
    else if (/^mailto:/.test(h)) { track('click_email'); }
  });

  // Çerez politikası sayfasındaki "tercihimi değiştir" butonu
  document.addEventListener('click', function (ev) {
    var reset = ev.target.closest('[data-consent-reset]');
    if (!reset) { return; }
    try { localStorage.removeItem(KEY); } catch (e) { /* yok say */ }
    if (banner) {
      banner.hidden = false;
      banner.scrollIntoView({ block: 'nearest' });
    }
    var msg = reset.getAttribute('data-done');
    if (msg) { reset.textContent = msg; }
  });
})();
