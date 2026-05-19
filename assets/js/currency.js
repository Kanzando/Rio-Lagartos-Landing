/*!
 * Río Lagartos Tours — Currency converter
 * Detecta el idioma del visitante y aplica tipo de cambio "a favor" (menor)
 * según indicación del cliente. Cachea en localStorage 6h para evitar hits a la API.
 */
(function () {
  'use strict';

  var CACHE_KEY = 'rlt_rates';
  var CACHE_TTL = 6 * 60 * 60 * 1000; // 6h

  function cfg() { return window.rltConfig || {}; }

  function getCachedRates() {
    try {
      var raw = localStorage.getItem(CACHE_KEY);
      if (!raw) return null;
      var parsed = JSON.parse(raw);
      if (!parsed.ts || Date.now() - parsed.ts > CACHE_TTL) return null;
      return parsed.rates;
    } catch (e) { return null; }
  }

  function setCachedRates(rates) {
    try { localStorage.setItem(CACHE_KEY, JSON.stringify({ ts: Date.now(), rates: rates })); } catch (e) {}
  }

  function fallbackRates() {
    return cfg().fallbackRates || { USD: 0.055, EUR: 0.050, CAD: 0.075, GBP: 0.043 };
  }

  /**
   * Aplica margen "a favor": el cambio resultante en USD/EUR es ligeramente menor
   * que el real, para que el cliente nunca pierda en la conversión cuando cobra.
   */
  function applyFavorableMargin(rates) {
    var margin = cfg().currencyMargin || 0.97;
    var adjusted = {};
    Object.keys(rates).forEach(function (k) {
      adjusted[k] = rates[k] * margin;
    });
    return adjusted;
  }

  function fetchRates() {
    return new Promise(function (resolve) {
      var url = cfg().currencyApi;
      if (!url || !window.fetch) return resolve(fallbackRates());

      var cached = getCachedRates();
      if (cached) return resolve(cached);

      fetch(url, { cache: 'force-cache' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (data && data.rates) {
            var adjusted = applyFavorableMargin({
              USD: data.rates.USD,
              EUR: data.rates.EUR,
              CAD: data.rates.CAD,
              GBP: data.rates.GBP
            });
            setCachedRates(adjusted);
            resolve(adjusted);
          } else {
            resolve(fallbackRates());
          }
        })
        .catch(function () { resolve(fallbackRates()); });
    });
  }

  var SYMBOLS = { MXN: '$', USD: 'US$', EUR: '€', CAD: 'CA$', GBP: '£' };

  function format(amount, currency) {
    var sym = SYMBOLS[currency] || (currency + ' ');
    try {
      var locale = (cfg().locale === 'en') ? 'en-US' : 'es-MX';
      var formatted = new Intl.NumberFormat(locale, {
        style: 'decimal',
        maximumFractionDigits: currency === 'MXN' ? 0 : 2,
        minimumFractionDigits: 0
      }).format(amount);
      return sym + formatted + (currency === 'MXN' ? ' MXN' : '');
    } catch (e) {
      return sym + Math.round(amount) + (currency === 'MXN' ? ' MXN' : '');
    }
  }

  function convert(mxnAmount, targetCurrency, rates) {
    if (targetCurrency === 'MXN') return mxnAmount;
    var rate = rates[targetCurrency] || 0;
    return mxnAmount * rate;
  }

  /**
   * Detecta moneda preferida según locale del navegador y/o cookies de traducción.
   * Regla del cliente: si no es español-MX, mostrar USD por defecto.
   */
  function detectPreferredCurrency() {
    var locale = cfg().locale || 'es';
    var navLang = (navigator.language || 'es-MX').toLowerCase();
    if (locale === 'es' && navLang.indexOf('es-mx') === 0) return 'MXN';
    if (locale === 'es') return 'MXN';
    // Para cualquier otro idioma: USD por defecto
    var map = { en: 'USD', fr: 'EUR', de: 'EUR', it: 'EUR', pt: 'USD' };
    return map[locale] || 'USD';
  }

  /**
   * Actualiza todos los elementos [data-rle-price] con la moneda dada.
   */
  function updatePrices(currency, rates) {
    document.querySelectorAll('[data-rle-price]').forEach(function (el) {
      var mxn = parseFloat(el.dataset.mxn) || 0;
      var converted = convert(mxn, currency, rates);
      el.textContent = format(converted, currency);
    });
  }

  // Inicialización
  fetchRates().then(function (rates) {
    window.rltRates = rates;
    var preferred = detectPreferredCurrency();
    window.rltCurrency = preferred;
    updatePrices(preferred, rates);

    // Sincronizar el select de moneda en el modal
    var sel = document.getElementById('rle-currency');
    if (sel) {
      sel.value = preferred;
      sel.addEventListener('change', function () {
        window.rltCurrency = sel.value;
        updatePrices(sel.value, rates);
        window.dispatchEvent(new CustomEvent('rlt:currency-changed', { detail: { currency: sel.value } }));
      });
    }

    // Sincronizar idioma
    var langSel = document.getElementById('rle-language');
    if (langSel) {
      langSel.value = (cfg().locale === 'en') ? 'en' : 'es';
    }
  });

  // API pública
  window.rltCurrencyApi = {
    convert: convert,
    format: format,
    getRates: function () { return window.rltRates; },
    update: updatePrices
  };

})();
