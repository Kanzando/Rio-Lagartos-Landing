/*!
 * Río Lagartos Tours — Landing JS
 * Reutiliza GSAP del tema USE si está presente. Fallback con IntersectionObserver.
 */
(function () {
  'use strict';

  var root = document.getElementById('rle-root');
  if (!root) return;

  /* ════════════ MODO REEMPLAZAR: oculta header/footer del tema ════════════ */
  if (document.body.classList.contains('rlt-home-replace')) {
    // Selectores que probablemente sean header/footer del tema/Elementor.
    var killSelectors = [
      'header', 'footer',
      '[role="banner"]', '[role="contentinfo"]',
      '.site-header', '.site-footer',
      '.use-header', '.use-footer',
      '[class*="elementor-location-header"]',
      '[class*="elementor-location-footer"]'
    ];
    killSelectors.forEach(function (sel) {
      document.querySelectorAll(sel).forEach(function (el) {
        // No ocultar nada que esté DENTRO de la landing
        if (root.contains(el)) return;
        el.style.setProperty('display', 'none', 'important');
        el.setAttribute('aria-hidden', 'true');
      });
    });
  }

  /* ════════════ FALLBACK DE IMÁGENES ════════════ */
  // Si una imagen marcada con data-rle-fallback no carga, la sustituimos
  // por un SVG gradiente con la inicial del alt — para no romper el layout.
  function buildFallbackSvg(label, w, h) {
    w = w || 800; h = h || 1000;
    var colors = ['#535925-#1a2611', '#888c18-#535925', '#8bbbd9-#5b8cab', '#caa55d-#888c18', '#0b2014-#535925'];
    var pick = colors[Math.abs(hash(label || '')) % colors.length].split('-');
    var initial = (label || 'Río Lagartos').charAt(0).toUpperCase();
    var svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + w + ' ' + h + '">' +
      '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="' + pick[0] + '"/><stop offset="100%" stop-color="' + pick[1] + '"/></linearGradient></defs>' +
      '<rect width="100%" height="100%" fill="url(#g)"/>' +
      '<text x="50%" y="52%" text-anchor="middle" font-family="Georgia, serif" font-style="italic" font-size="' + Math.round(w * 0.3) + '" fill="rgba(255,255,255,.18)">' + escapeXml(initial) + '</text>' +
      '<text x="50%" y="92%" text-anchor="middle" font-family="system-ui, sans-serif" font-weight="600" letter-spacing="6" font-size="' + Math.round(w * 0.03) + '" fill="rgba(255,255,255,.7)">RÍO LAGARTOS</text>' +
      '</svg>';
    return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
  }
  function hash(s) { var h = 0; for (var i = 0; i < s.length; i++) h = (h << 5) - h + s.charCodeAt(i) | 0; return h; }
  function escapeXml(s) { return String(s).replace(/[<>&'"]/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); }

  function attachFallback(img) {
    if (img.dataset.rleFbAttached) return;
    img.dataset.rleFbAttached = '1';
    img.addEventListener('error', function () {
      var alt = img.alt || img.closest('[data-tour]')?.querySelector('.rle-card__title')?.textContent || '';
      img.src = buildFallbackSvg(alt, img.naturalWidth || 800, img.naturalHeight || 1000);
    }, { once: true });
    // Si la imagen ya falló (cargada de cache rota)
    if (img.complete && img.naturalWidth === 0) {
      img.dispatchEvent(new Event('error'));
    }
  }
  // Adjunta a TODAS las imágenes del root (no solo data-rle-fallback)
  root.querySelectorAll('img').forEach(attachFallback);
  // Observer para imágenes añadidas dinámicamente
  new MutationObserver(function (muts) {
    muts.forEach(function (m) {
      m.addedNodes.forEach(function (n) {
        if (n.nodeType !== 1) return;
        if (n.tagName === 'IMG') attachFallback(n);
        if (n.querySelectorAll) n.querySelectorAll('img').forEach(attachFallback);
      });
    });
  }).observe(root, { childList: true, subtree: true });

  var hasGSAP = typeof window.gsap !== 'undefined';
  var hasScrollTrigger = hasGSAP && typeof window.ScrollTrigger !== 'undefined';
  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ════════════ FILTROS PESCA / ECO / TODOS ════════════ */
  var filters = root.querySelectorAll('.rle-filter');
  var pill    = root.querySelector('.rle-filter__pill');
  var cards   = root.querySelectorAll('.rle-card');

  function movePill(target) {
    if (!pill || !target) return;
    var rect = target.getBoundingClientRect();
    var parentRect = target.parentElement.getBoundingClientRect();
    pill.style.width = rect.width + 'px';
    pill.style.transform = 'translateX(' + (rect.left - parentRect.left - 6) + 'px)';
  }

  function applyFilter(cat) {
    cards.forEach(function (card, idx) {
      var matches = cat === 'all' || card.dataset.category === cat;
      if (matches) {
        card.classList.remove('is-hidden');
        card.style.animationDelay = (idx * 0.05) + 's';
        card.style.opacity = '';
        card.style.transform = '';
      } else {
        card.classList.add('is-hidden');
      }
    });
  }

  // Inicializa la pill en el filtro activo
  setTimeout(function () {
    var active = root.querySelector('.rle-filter.is-active');
    if (active) movePill(active);
  }, 50);

  filters.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filters.forEach(function (b) {
        b.classList.remove('is-active');
        b.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('is-active');
      btn.setAttribute('aria-selected', 'true');
      movePill(btn);
      applyFilter(btn.dataset.filter);
      // Notifica al carrusel para que recalcule scroll/nav
      window.dispatchEvent(new CustomEvent('rlt:filter-changed', { detail: { filter: btn.dataset.filter } }));
    });
  });

  window.addEventListener('resize', function () {
    var active = root.querySelector('.rle-filter.is-active');
    if (active) movePill(active);
  });

  /* ════════════ ANIMACIONES SCROLL ════════════ */
  if (!prefersReducedMotion) {
    if (hasScrollTrigger) {
      window.gsap.registerPlugin(window.ScrollTrigger);

      // Reveal genérico para títulos de sección
      // SOLO desplazamiento ligero, SIN opacity (el contenido SIEMPRE es visible).
      // Esto evita títulos invisibles si ScrollTrigger no se dispara correctamente.
      window.gsap.utils.toArray('.rle-section__title, .rle-section__sub, .rle-section__eyebrow').forEach(function (el) {
        window.gsap.fromTo(el,
          { y: 22 },
          {
            y: 0, duration: .7, ease: 'power3.out',
            scrollTrigger: {
              trigger: el, start: 'top 92%',
              toggleActions: 'play none none none', once: true
            },
            immediateRender: false
          }
        );
      });

      // Parallax suave en elementos data-rle-parallax
      window.gsap.utils.toArray('[data-rle-parallax]').forEach(function (el) {
        var amount = parseFloat(el.dataset.rleParallax) || -30;
        window.gsap.to(el, {
          y: amount,
          ease: 'none',
          scrollTrigger: {
            trigger: el,
            start: 'top bottom',
            end: 'bottom top',
            scrub: 1.2
          }
        });
      });

      // Marquee — pausa al hover
      var marquee = root.querySelector('.rle-marquee__track');
      if (marquee) {
        marquee.parentElement.addEventListener('mouseenter', function () {
          marquee.style.animationPlayState = 'paused';
        });
        marquee.parentElement.addEventListener('mouseleave', function () {
          marquee.style.animationPlayState = 'running';
        });
      }

      // Card hover 3D ligero
      cards.forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
          var r = card.getBoundingClientRect();
          var x = (e.clientX - r.left) / r.width - 0.5;
          var y = (e.clientY - r.top) / r.height - 0.5;
          window.gsap.to(card, {
            rotateY: x * 4,
            rotateX: -y * 4,
            duration: 0.4,
            ease: 'power2.out',
            transformPerspective: 800
          });
        });
        card.addEventListener('mouseleave', function () {
          window.gsap.to(card, { rotateY: 0, rotateX: 0, duration: 0.6, ease: 'power3.out' });
        });
      });

    } else {
      // Fallback sin GSAP — IntersectionObserver
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15 });

      root.querySelectorAll('.rle-section__title, .rle-section__sub, .rle-section__eyebrow').forEach(function (el) {
        // SIN ocultar — solo desplazamiento sutil
        el.style.transform = 'translateY(18px)';
        el.style.transition = 'transform .8s ease';
        io.observe(el);
      });
    }
  }

  /* ════════════ WACTA INTEGRATION (botones data-rle-wacta) ════════════ */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-rle-wacta]');
    if (!btn) return;

    var tourId   = btn.dataset.tour || '';
    var intent   = btn.dataset.intent || 'informational';
    var context  = btn.dataset.context || '';

    // Si WaCta está cargado, abre su widget
    if (window.wacta && typeof window.wacta.open === 'function') {
      window.wacta.open();
      // Tracking opcional
      window.dispatchEvent(new CustomEvent('rlt:wacta-intent', {
        detail: { tourId: tourId, intent: intent, context: context }
      }));
      return;
    }

    // Fallback: abrir WhatsApp directo con mensaje pre-llenado
    var cfg = window.rltConfig || {};
    var i18n = window.rltI18n || {};
    var phone = cfg.whatsapp || '5219861123035';
    var msg = 'Hola, me interesa información sobre el tour';
    if (tourId) msg += ' "' + tourId + '"';
    if (cfg.locale === 'en') msg = 'Hi, I would like info about the tour';
    var url = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(msg);
    window.open(url, '_blank', 'noopener');
  });

  /* ════════════ CARRUSEL DE TOURS (horizontal) ════════════ */
  (function initToursCarousel() {
    var carousel = root.querySelector('[data-rle-tours-carousel]');
    if (!carousel) return;

    var track   = carousel.querySelector('[data-rle-tours-track]');
    var prevBtn = carousel.querySelector('[data-rle-tours-prev]');
    var nextBtn = carousel.querySelector('[data-rle-tours-next]');
    var dotsBox = carousel.querySelector('[data-rle-tours-dots]');
    if (!track) return;

    function visibleCards() {
      return Array.from(track.querySelectorAll('.rle-card:not(.is-hidden)'));
    }

    function cardStep() {
      var card = visibleCards()[0];
      if (!card) return 0;
      var gap = parseFloat(getComputedStyle(track).gap) || 22;
      return card.getBoundingClientRect().width + gap;
    }

    function maxScroll() {
      return Math.max(0, track.scrollWidth - track.clientWidth);
    }

    function updateNav() {
      var sl = track.scrollLeft;
      var max = maxScroll();
      if (prevBtn) prevBtn.disabled = sl <= 4;
      if (nextBtn) nextBtn.disabled = sl >= max - 4;
      renderDots();
    }

    function renderDots() {
      if (!dotsBox) return;
      var cards = visibleCards();
      var step  = cardStep() || 1;
      var visibleCount = Math.max(1, Math.round(track.clientWidth / step));
      var pages = Math.max(1, Math.ceil(cards.length / visibleCount));
      var currentPage = Math.round(track.scrollLeft / (step * visibleCount));

      if (dotsBox.children.length !== pages) {
        dotsBox.innerHTML = '';
        for (var i = 0; i < pages; i++) {
          var dot = document.createElement('button');
          dot.type = 'button';
          dot.className = 'rle-carousel__dot';
          dot.setAttribute('aria-label', 'Pág. ' + (i + 1));
          (function (idx) {
            dot.addEventListener('click', function () {
              track.scrollTo({ left: idx * step * visibleCount, behavior: 'smooth' });
            });
          })(i);
          dotsBox.appendChild(dot);
        }
      }
      Array.from(dotsBox.children).forEach(function (d, i) {
        d.classList.toggle('is-active', i === currentPage);
      });
    }

    if (prevBtn) prevBtn.addEventListener('click', function () {
      track.scrollBy({ left: -cardStep() * Math.max(1, Math.floor(track.clientWidth / cardStep())), behavior: 'smooth' });
    });
    if (nextBtn) nextBtn.addEventListener('click', function () {
      track.scrollBy({ left: cardStep() * Math.max(1, Math.floor(track.clientWidth / cardStep())), behavior: 'smooth' });
    });

    var raf;
    track.addEventListener('scroll', function () {
      cancelAnimationFrame(raf);
      raf = requestAnimationFrame(updateNav);
    }, { passive: true });

    var t;
    window.addEventListener('resize', function () {
      clearTimeout(t);
      t = setTimeout(updateNav, 150);
    });

    // Cuando los filtros cambian visibilidad de cards, recalcular
    window.addEventListener('rlt:filter-changed', function () {
      track.scrollTo({ left: 0, behavior: 'auto' });
      setTimeout(updateNav, 50);
    });

    setTimeout(updateNav, 100);
  })();

  /* ════════════ CARRUSEL TESTIMONIOS ════════════ */
  (function initReviewsCarousel() {
    var slider = root.querySelector('[data-rle-reviews]');
    if (!slider) return;

    var track   = slider.querySelector('[data-rle-reviews-track]');
    var prevBtn = slider.querySelector('[data-rle-reviews-prev]');
    var nextBtn = slider.querySelector('[data-rle-reviews-next]');
    var dotsBox = slider.querySelector('[data-rle-reviews-dots]');
    if (!track) return;

    var cards = track.querySelectorAll('.rle-review');

    function getCardWidth() {
      if (!cards.length) return 0;
      var gap = parseFloat(getComputedStyle(track).gap) || 18;
      return cards[0].getBoundingClientRect().width + gap;
    }

    function getVisibleCount() {
      var trackW = track.getBoundingClientRect().width;
      return Math.max(1, Math.round(trackW / getCardWidth()));
    }

    function getPageCount() {
      var visible = getVisibleCount();
      return Math.max(1, Math.ceil(cards.length / visible));
    }

    function currentPage() {
      var visible = getVisibleCount();
      var page = Math.round(track.scrollLeft / (getCardWidth() * visible));
      return Math.min(Math.max(0, page), getPageCount() - 1);
    }

    function goToPage(p) {
      var visible = getVisibleCount();
      track.scrollTo({
        left: p * visible * getCardWidth(),
        behavior: prefersReducedMotion ? 'auto' : 'smooth'
      });
    }

    function renderDots() {
      if (!dotsBox) return;
      var pages = getPageCount();
      dotsBox.innerHTML = '';
      for (var i = 0; i < pages; i++) {
        var dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'rle-reviews__dot';
        dot.setAttribute('aria-label', 'Pág. ' + (i + 1));
        if (i === currentPage()) dot.classList.add('is-active');
        (function (idx) { dot.addEventListener('click', function () { goToPage(idx); }); })(i);
        dotsBox.appendChild(dot);
      }
    }

    function updateState() {
      var page = currentPage();
      var pages = getPageCount();
      if (prevBtn) prevBtn.disabled = page <= 0;
      if (nextBtn) nextBtn.disabled = page >= pages - 1;
      if (dotsBox) {
        dotsBox.querySelectorAll('.rle-reviews__dot').forEach(function (d, i) {
          d.classList.toggle('is-active', i === page);
        });
      }
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { goToPage(currentPage() - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goToPage(currentPage() + 1); });

    var rafId;
    track.addEventListener('scroll', function () {
      if (rafId) cancelAnimationFrame(rafId);
      rafId = requestAnimationFrame(updateState);
    }, { passive: true });

    var resizeT;
    window.addEventListener('resize', function () {
      clearTimeout(resizeT);
      resizeT = setTimeout(function () { renderDots(); updateState(); }, 120);
    });

    // Init
    renderDots();
    updateState();
  })();

  /* ════════════ SMOOTH SCROLL ════════════ */
  root.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var target = document.querySelector(a.getAttribute('href'));
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
    });
  });

})();
