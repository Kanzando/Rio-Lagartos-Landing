/*!
 * Río Lagartos Tours — Booking modal & flow
 * - Apertura del modal desde cualquier botón [data-rle-open-booking]
 * - Stepper de personas (1-4)
 * - Cálculo de resumen (reserva $500 MXN + resto en sitio)
 * - Integración con Mercado Pago, Stripe y WhatsApp (WaCta)
 * - Lead capture al endpoint REST /rlt/v1/lead
 */
(function () {
  'use strict';

  var modal = document.getElementById('rle-modal');
  if (!modal) return;

  var form = document.getElementById('rle-booking-form');
  var tourSel = document.getElementById('rle-tour-select');
  var groupInput = document.getElementById('rle-group-size');
  var depositEl = document.getElementById('rle-summary-deposit');
  var remainingEl = document.getElementById('rle-summary-remaining');

  function cfg() { return window.rltConfig || {}; }
  function i18n() { return window.rltI18n || {}; }

  /* ════════════ ABRIR / CERRAR MODAL ════════════ */
  function openModal(preselectTour) {
    if (preselectTour && tourSel) {
      tourSel.value = preselectTour;
    }
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    updateSummary();

    // Foco en el primer campo accesible
    setTimeout(function () {
      var first = modal.querySelector('select, input');
      if (first) first.focus();
    }, 300);
  }

  function closeModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  document.addEventListener('click', function (e) {
    var opener = e.target.closest('[data-rle-open-booking]');
    if (opener) {
      e.preventDefault();
      openModal(opener.dataset.tour || '');
      return;
    }
    var closer = e.target.closest('[data-rle-close]');
    if (closer) {
      e.preventDefault();
      closeModal();
    }
  });

  // Escape para cerrar
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
  });

  /* ════════════ STEPPER DE PERSONAS ════════════ */
  modal.querySelectorAll('[data-rle-step]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var delta = parseInt(btn.dataset.rleStep, 10);
      var current = parseInt(groupInput.value, 10) || 1;
      var max = cfg().maxGroupSize || 4;
      var next = Math.min(Math.max(1, current + delta), max);
      groupInput.value = next;
      updateSummary();
    });
  });

  /* ════════════ RESUMEN ════════════ */
  function getSelectedTour() {
    if (!tourSel) return null;
    var opt = tourSel.options[tourSel.selectedIndex];
    if (!opt || !opt.value) return null;
    return {
      id: opt.value,
      label: opt.textContent,
      mxn: parseFloat(opt.dataset.price) || 0
    };
  }

  function updateSummary() {
    var deposit = cfg().reservationMxn || 500;
    var currency = window.rltCurrency || 'MXN';
    var rates = window.rltRates || {};
    var tour = getSelectedTour();
    var group = parseInt(groupInput.value, 10) || 1;

    // El depósito es fijo en $500 MXN (apartar el lugar), no se convierte —
    // SE COBRA en MXN porque es el link de Mercado Pago.
    // Pero para mostrar al usuario en su moneda, lo convertimos visualmente.
    var depositVisible = deposit;
    var depositLabel;
    if (currency === 'MXN') {
      depositLabel = '$' + deposit + ' MXN';
    } else if (window.rltCurrencyApi) {
      depositVisible = window.rltCurrencyApi.convert(deposit, currency, rates);
      depositLabel = window.rltCurrencyApi.format(depositVisible, currency) + ' (~$' + deposit + ' MXN)';
    } else {
      depositLabel = '$' + deposit + ' MXN';
    }

    depositEl.textContent = depositLabel;

    if (tour && tour.mxn) {
      var totalMxn = tour.mxn * group;
      var remainingMxn = Math.max(0, totalMxn - deposit);
      var remainingLabel;
      if (currency === 'MXN') {
        remainingLabel = '$' + remainingMxn.toLocaleString('es-MX') + ' MXN';
      } else if (window.rltCurrencyApi) {
        var conv = window.rltCurrencyApi.convert(remainingMxn, currency, rates);
        remainingLabel = window.rltCurrencyApi.format(conv, currency);
      } else {
        remainingLabel = '$' + remainingMxn.toLocaleString('es-MX') + ' MXN';
      }
      remainingEl.textContent = remainingLabel;
    } else {
      remainingEl.textContent = '—';
    }
  }

  if (tourSel) tourSel.addEventListener('change', updateSummary);
  window.addEventListener('rlt:currency-changed', updateSummary);

  /* ════════════ LEAD CAPTURE ════════════ */
  function captureLead(intent) {
    if (!form) return Promise.resolve();
    var fd = new FormData(form);
    var data = {
      tour_id: fd.get('tour_id') || '',
      group_size: parseInt(fd.get('group_size'), 10) || 1,
      language: fd.get('language') || cfg().locale || 'es',
      currency: fd.get('currency') || window.rltCurrency || 'MXN',
      intent: intent || 'transactional',
      name: fd.get('name') || '',
      email: fd.get('email') || '',
      phone: fd.get('phone') || ''
    };
    if (!cfg().restUrl) return Promise.resolve(data);
    return fetch(cfg().restUrl + 'lead', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': cfg().nonce || ''
      },
      body: JSON.stringify(data)
    }).then(function (r) { return r.json(); })
      .then(function () { return data; })
      .catch(function () { return data; });
  }

  /* ════════════ ACCIONES DE PAGO ════════════ */
  function whatsappUrl(data) {
    var phone = cfg().whatsapp || '5219861123035';
    var tour = data.tour_id || '(tour por confirmar)';
    var lines;
    if (data.language === 'en') {
      lines = [
        'Hi! I want to book a tour:',
        '• Tour: ' + tour,
        '• Group: ' + data.group_size + ' people',
        '• Currency: ' + data.currency,
        '• Name: ' + (data.name || '—'),
        '• Email: ' + (data.email || '—')
      ];
    } else {
      lines = [
        '¡Hola! Quiero reservar un tour:',
        '• Tour: ' + tour,
        '• Grupo: ' + data.group_size + ' personas',
        '• Moneda: ' + data.currency,
        '• Nombre: ' + (data.name || '—'),
        '• Email: ' + (data.email || '—')
      ];
    }
    var text = encodeURIComponent(lines.join('\n'));
    return 'https://wa.me/' + phone + '?text=' + text;
  }

  function validateForm() {
    if (!form) return false;
    var requiredFields = ['tour_id', 'name', 'email', 'phone'];
    for (var i = 0; i < requiredFields.length; i++) {
      var el = form.querySelector('[name="' + requiredFields[i] + '"]');
      if (!el || !el.value) {
        if (el) el.focus();
        // Pequeño shake visual
        var legend = el && el.closest('fieldset') && el.closest('fieldset').querySelector('legend');
        if (legend) {
          legend.style.color = '#e07a5f';
          setTimeout(function () { legend.style.color = ''; }, 1600);
        }
        return false;
      }
    }
    return true;
  }

  modal.querySelectorAll('[data-rle-pay]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      var method = btn.dataset.rlePay;

      // Para Mercado Pago no requerimos nombre/email obligatorio (el link ya abre)
      // pero capturamos lead igualmente para CRM.
      if (method !== 'mp' && !validateForm()) {
        e.preventDefault();
        return;
      }

      captureLead('transactional-' + method).then(function (data) {
        if (method === 'mp') {
          // El href ya apunta a mpago.la — solo trackeamos.
          window.dispatchEvent(new CustomEvent('rlt:booking', { detail: { method: 'mp', data: data } }));
          // Si el botón es <a>, dejamos que continúe; si es button, lo redirigimos.
          if (btn.tagName !== 'A') {
            window.open(cfg().mpReserveLink, '_blank', 'noopener');
          }
        } else if (method === 'stripe') {
          // Si más adelante tienes Checkout Sessions, aquí va el fetch.
          // Por ahora, redirigimos a la página de Stripe o fallback WhatsApp.
          window.dispatchEvent(new CustomEvent('rlt:booking', { detail: { method: 'stripe', data: data } }));
          alert((cfg().locale === 'en')
            ? 'You will be redirected to coordinate the Stripe payment via WhatsApp.'
            : 'Te conectaremos por WhatsApp para coordinar el pago con Stripe.');
          window.open(whatsappUrl(data), '_blank', 'noopener');
        } else if (method === 'wa') {
          window.dispatchEvent(new CustomEvent('rlt:booking', { detail: { method: 'wa', data: data } }));
          // Si WaCta está disponible, lo abrimos como atajo además del fallback nativo
          if (window.wacta && typeof window.wacta.open === 'function') {
            window.wacta.open();
          }
          window.open(whatsappUrl(data), '_blank', 'noopener');
        }
      });
    });
  });

  /* ════════════ INIT ════════════ */
  updateSummary();

  // Si llegamos con hash #reservar, abrir el modal automáticamente
  if (window.location.hash === '#reservar' || window.location.hash === '#book') {
    setTimeout(function () { openModal(); }, 400);
  }

})();
