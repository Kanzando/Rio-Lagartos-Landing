<?php
/**
 * Template HTML de la landing.
 *
 * Variables disponibles desde el shortcode handler:
 * @var array $tours
 * @var array $strings
 * @var array $config
 * @var string $locale
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

$pesca_tours = array_filter( $tours, fn( $t ) => $t['category'] === 'pesca' );
$eco_tours   = array_filter( $tours, fn( $t ) => $t['category'] === 'ecoturismo' );
$featured    = $tours[7]; // Flamencos como destacado

/* === Jerarquía SEO dinámica ===
 * Modo 'replace' → la landing es la única página, hero usa H1.
 * Modo 'append'  → el contenido del editor ya tiene su H1, hero usa H2 para no duplicar.
 * Shortcode en otra página → siempre H2 (no es la home principal). */
$rlt_is_replace = ( $config['useAsHome'] && $config['homeMode'] === 'replace' );
$h_hero = $rlt_is_replace ? 'h1' : 'h2';
?>
<div id="rle-root" class="rle-root" data-locale="<?php echo esc_attr( $locale ); ?>" data-wacta="<?php echo $config['wactaActive'] ? '1' : '0'; ?>">

  <!-- ═══════════ HERO CINEMATOGRÁFICO — 100svh max ═══════════ -->
  <section class="rle-hero" id="rle-hero" aria-label="Río Lagartos Experiences">
    <div class="rle-hero__media" aria-hidden="true">
      <picture class="rle-hero__pic">
        <img src="https://riolagartosexperiences.com/wp-content/uploads/2025/10/rio-lagarto.webp"
             alt=""
             fetchpriority="high"
             decoding="async"
             width="1920" height="1080">
      </picture>
      <div class="rle-hero__veil"></div>
    </div>

    <div class="rle-hero__inner">
      <!-- Bloque central: eyebrow + título + sub + CTAs -->
      <div class="rle-hero__center">
        <div class="rle-hero__eyebrow">
          <span class="rle-hero__dot"></span>
          <span><?php echo esc_html( $strings['hero_eyebrow'] ); ?></span>
        </div>
        <<?php echo $h_hero; ?> class="rle-hero__title">
          <span class="rle-hero__line"><?php echo esc_html( $strings['hero_title_1'] ); ?></span>
          <span class="rle-hero__line rle-hero__line--italic"><?php echo esc_html( $strings['hero_title_2'] ); ?></span>
        </<?php echo $h_hero; ?>>

        <p class="rle-hero__sub">
          <?php echo esc_html( $strings['hero_sub'] ); ?>
        </p>

        <div class="rle-hero__ctas">
          <button type="button" class="rle-btn rle-btn--primary" data-rle-open-booking>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <span><?php echo esc_html( $strings['hero_cta_book'] ); ?></span>
          </button>

          <a href="#rle-tours" class="rle-btn rle-btn--ghost">
            <span><?php echo esc_html( $strings['hero_cta_explore'] ); ?></span>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          </a>
        </div>
      </div>

      <!-- Banda inferior: badges + scroll indicator -->
      <div class="rle-hero__bottom">
        <ul class="rle-hero__badges">
          <li><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s-8-4.5-8-12V5l8-3 8 3v5c0 7.5-8 12-8 12z"/></svg><?php echo esc_html( $strings['badge_secured'] ); ?></li>
          <li><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 12h18M3 6h18M3 18h18"/></svg><?php echo esc_html( $strings['badge_eco'] ); ?></li>
          <li><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r="9"/></svg><?php echo esc_html( $strings['badge_local'] ); ?></li>
          <li><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="3"/></svg><?php echo esc_html( $strings['badge_small'] ); ?></li>
        </ul>
      </div>
    </div>
  </section>

  <?php if ( ! empty( $config['sections']['marquee'] ) ) : ?>
  <!-- ═══════════ MARQUEE TICKER ═══════════ -->
  <div class="rle-marquee" aria-hidden="true">
    <div class="rle-marquee__track">
      <?php for ( $i = 0; $i < 2; $i++ ) : ?>
        <span>Flamencos rosados</span><span aria-hidden="true">✦</span>
        <span>Pesca con mosca</span><span aria-hidden="true">✦</span>
        <span>Reserva de la Biósfera</span><span aria-hidden="true">✦</span>
        <span>Avistamiento de cocodrilos</span><span aria-hidden="true">✦</span>
        <span>350+ especies de aves</span><span aria-hidden="true">✦</span>
        <span>Sábalo · Róbalo · Permits</span><span aria-hidden="true">✦</span>
      <?php endfor; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- ═══════════ SECCIÓN TOURS ═══════════ -->
  <section class="rle-tours" id="rle-tours">
    <div class="rle-container">
      <header class="rle-section__head">
        <div class="rle-section__eyebrow"><?php echo esc_html( $strings['tours_eyebrow'] ); ?></div>
        <h2 class="rle-section__title"><?php echo esc_html( $strings['tours_title'] ); ?></h2>
        <p class="rle-section__sub"><?php echo esc_html( $strings['tours_sub'] ); ?></p>

        <div class="rle-filters" role="tablist" aria-label="Filtrar tours">
          <button type="button" class="rle-filter is-active" data-filter="all" role="tab" aria-selected="true"><?php echo esc_html( $strings['filter_all'] ); ?></button>
          <button type="button" class="rle-filter" data-filter="pesca" role="tab" aria-selected="false"><?php echo esc_html( $strings['filter_pesca'] ); ?></button>
          <button type="button" class="rle-filter" data-filter="ecoturismo" role="tab" aria-selected="false"><?php echo esc_html( $strings['filter_eco'] ); ?></button>
          <span class="rle-filter__pill" aria-hidden="true"></span>
        </div>
      </header>

      <div class="rle-carousel" data-rle-tours-carousel>
        <button type="button" class="rle-carousel__nav rle-carousel__nav--prev" data-rle-tours-prev aria-label="Anterior">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <button type="button" class="rle-carousel__nav rle-carousel__nav--next" data-rle-tours-next aria-label="Siguiente">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
        </button>

        <div class="rle-carousel__track" id="rle-grid" data-rle-tours-track>
        <?php foreach ( $tours as $i => $t ) :
            $title   = $t['title'][ $locale ] ?? $t['title']['es'];
            $tagline = $t['tagline'][ $locale ] ?? $t['tagline']['es'];
            $desc    = $t['desc'][ $locale ] ?? $t['desc']['es'];
        ?>
        <article class="rle-card rle-card--<?php echo esc_attr( $t['category'] ); ?>"
                 data-category="<?php echo esc_attr( $t['category'] ); ?>"
                 data-tour="<?php echo esc_attr( $t['id'] ); ?>"
                 data-price="<?php echo esc_attr( (string) $t['price_mxn'] ); ?>"
                 style="--rle-card-index: <?php echo (int) $i; ?>;">
          <a class="rle-card__link" href="<?php echo esc_url( $t['url'] ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
            <div class="rle-card__media">
              <img src="<?php echo esc_url( $t['image'] ); ?>"
                   alt="<?php echo esc_attr( $title ); ?>"
                   loading="lazy"
                   decoding="async"
                   width="788" height="1080">
              <span class="rle-card__badge"><?php echo esc_html( $t['badge'] ); ?></span>
            </div>
            <div class="rle-card__body">
              <div class="rle-card__meta">
                <span class="rle-card__category"><?php echo esc_html( $t['category'] === 'pesca' ? $strings['filter_pesca'] : $strings['filter_eco'] ); ?></span>
                <span class="rle-card__duration"><svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg><?php echo esc_html( $t['duration'] ); ?></span>
              </div>
              <h3 class="rle-card__title"><?php echo esc_html( $title ); ?></h3>
              <p class="rle-card__tagline"><?php echo esc_html( $tagline ); ?></p>
              <div class="rle-card__foot">
                <span class="rle-card__price">
                  <span class="rle-card__price-label"><?php echo esc_html( $strings['tour_from'] ); ?></span>
                  <span class="rle-card__price-value"
                        data-rle-price
                        data-mxn="<?php echo esc_attr( (string) $t['price_mxn'] ); ?>">$<?php echo number_format( $t['price_mxn'], 0, '.', ',' ); ?> MXN</span>
                </span>
                <span class="rle-card__arrow" aria-hidden="true">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
                </span>
              </div>
            </div>
          </a>

          <div class="rle-card__actions">
            <button type="button" class="rle-card__cta rle-card__cta--book"
                    data-rle-open-booking
                    data-tour="<?php echo esc_attr( $t['id'] ); ?>"
                    data-intent="transactional">
              <?php echo esc_html( $strings['tour_book'] ); ?>
            </button>
            <button type="button" class="rle-card__cta rle-card__cta--info"
                    data-rle-wacta
                    data-tour="<?php echo esc_attr( $t['id'] ); ?>"
                    data-intent="informational">
              <?php echo esc_html( $strings['tour_info'] ); ?>
            </button>
          </div>
        </article>
        <?php endforeach; ?>
        </div>
        <div class="rle-carousel__dots" data-rle-tours-dots aria-hidden="true"></div>
      </div>
    </div>
  </section>

  <?php if ( ! empty( $config['sections']['guide'] ) ) : ?>
  <!-- ═══════════ SECCIÓN GUÍA (sticky storytelling) ═══════════ -->
  <section class="rle-guide" id="rle-guide" aria-labelledby="rle-guide-title">
    <div class="rle-container rle-guide__container">
      <div class="rle-guide__media" data-rle-parallax="-40">
        <img src="https://riolagartosexperiences.com/wp-content/uploads/2026/05/Flyfishing-Tour-1.webp"
             alt="Jorge — guía local"
             loading="lazy"
             decoding="async"
             width="700" height="900"
             data-rle-fallback>
        <span class="rle-guide__sticker" aria-hidden="true">JORGE</span>
      </div>

      <div class="rle-guide__body">
        <div class="rle-section__eyebrow"><?php echo esc_html( $strings['guide_eyebrow'] ); ?></div>
        <h2 id="rle-guide-title" class="rle-section__title rle-guide__title">
          <?php echo esc_html( $strings['guide_title'] ); ?>
        </h2>
        <p class="rle-guide__body-text"><?php echo esc_html( $strings['guide_body'] ); ?></p>

        <dl class="rle-guide__stats">
          <div><dt>20+</dt><dd>años en la ría</dd></div>
          <div><dt>350+</dt><dd>especies registradas</dd></div>
          <div><dt>2</dt><dd>idiomas (ES / EN)</dd></div>
        </dl>

        <button type="button" class="rle-btn rle-btn--primary" data-rle-wacta data-intent="informational" data-context="guide">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M20.5 3.5A11.94 11.94 0 0012.04 0C5.49 0 .16 5.33.16 11.88c0 2.09.55 4.13 1.59 5.93L0 24l6.36-1.67a11.83 11.83 0 005.67 1.45h.01c6.55 0 11.88-5.33 11.88-11.88 0-3.17-1.24-6.16-3.42-8.4z"/></svg>
          <span><?php echo esc_html( $strings['guide_cta'] ); ?></span>
        </button>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( ! empty( $config['sections']['reviews'] ) ) : ?>
  <!-- ═══════════ TESTIMONIOS — CARRUSEL UNIFICADO ═══════════ -->
  <?php
    $reviews_meta = rlt_get_reviews_meta();
    $reviews      = rlt_get_testimonials();
    $total_count  = (int) $reviews_meta['google_count'] + (int) $reviews_meta['tripadvisor_count'];
  ?>
  <section class="rle-reviews" id="rle-reviews" aria-labelledby="rle-reviews-title">
    <div class="rle-container">
      <div class="rle-reviews__layout">

        <!-- Panel izquierdo: stats agregados + CTAs -->
        <aside class="rle-reviews__panel">
          <div class="rle-reviews__panel-top">
            <div class="rle-section__eyebrow"><?php echo esc_html( $strings['reviews_eyebrow'] ); ?></div>
            <div class="rle-reviews__label"><?php echo esc_html( $strings['reviews_label'] ); ?></div>
            <div class="rle-reviews__stars rle-reviews__stars--lg" aria-label="5 / 5">
              <?php for ( $i = 0; $i < 5; $i++ ) : ?>
                <span class="rle-reviews__circle" aria-hidden="true">
                  <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><circle cx="12" cy="12" r="6"/></svg>
                </span>
              <?php endfor; ?>
            </div>
            <p class="rle-reviews__based">
              <?php echo esc_html( $strings['reviews_based_on'] ); ?>
              <strong><?php echo (int) $total_count; ?> <?php echo esc_html( $strings['reviews_reviews'] ); ?></strong>
            </p>

            <ul class="rle-reviews__sources" aria-label="Plataformas">
              <li class="rle-reviews__source rle-reviews__source--ta">
                <span class="rle-reviews__source-icon" aria-hidden="true">
                  <svg viewBox="0 0 32 32" width="20" height="20"><circle cx="16" cy="16" r="16" fill="#00aa6c"/><circle cx="11" cy="16" r="4.2" fill="#fff"/><circle cx="21" cy="16" r="4.2" fill="#fff"/><circle cx="11" cy="16" r="1.8" fill="#000"/><circle cx="21" cy="16" r="1.8" fill="#000"/></svg>
                </span>
                <span class="rle-reviews__source-name">Tripadvisor</span>
                <span class="rle-reviews__source-count"><?php echo (int) $reviews_meta['tripadvisor_count']; ?></span>
              </li>
              <li class="rle-reviews__source rle-reviews__source--g">
                <span class="rle-reviews__source-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" width="20" height="20"><path fill="#4285F4" d="M22.5 12.27c0-.74-.07-1.45-.2-2.13H12v4.03h5.9c-.25 1.37-1.03 2.53-2.18 3.31v2.74h3.52c2.06-1.9 3.26-4.7 3.26-7.95z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.52-2.74c-.97.66-2.22 1.05-3.76 1.05-2.89 0-5.34-1.95-6.21-4.58H2.16v2.84C3.97 20.55 7.69 23 12 23z"/><path fill="#FBBC05" d="M5.79 14.07a6.61 6.61 0 010-4.14V7.09H2.16a11 11 0 000 9.82l3.63-2.84z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.07.56 4.21 1.65l3.12-3.12C17.45 2.13 14.96 1 12 1 7.69 1 3.97 3.45 2.16 7.09l3.63 2.84C6.66 7.3 9.11 5.38 12 5.38z"/></svg>
                </span>
                <span class="rle-reviews__source-name">Google</span>
                <span class="rle-reviews__source-count"><?php echo (int) $reviews_meta['google_count']; ?></span>
              </li>
            </ul>
          </div>

          <div class="rle-reviews__panel-bot">
            <h2 id="rle-reviews-title" class="rle-reviews__biz"><?php echo esc_html( $reviews_meta['business_name'] ); ?></h2>
            <div class="rle-reviews__write">
              <a class="rle-reviews__write-btn rle-reviews__write-btn--g" href="<?php echo esc_url( $reviews_meta['google_write'] ); ?>" target="_blank" rel="noopener nofollow">
                <span class="rle-reviews__source-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" width="16" height="16"><path fill="#4285F4" d="M22.5 12.27c0-.74-.07-1.45-.2-2.13H12v4.03h5.9c-.25 1.37-1.03 2.53-2.18 3.31v2.74h3.52c2.06-1.9 3.26-4.7 3.26-7.95z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.52-2.74c-.97.66-2.22 1.05-3.76 1.05-2.89 0-5.34-1.95-6.21-4.58H2.16v2.84C3.97 20.55 7.69 23 12 23z"/><path fill="#FBBC05" d="M5.79 14.07a6.61 6.61 0 010-4.14V7.09H2.16a11 11 0 000 9.82l3.63-2.84z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.07.56 4.21 1.65l3.12-3.12C17.45 2.13 14.96 1 12 1 7.69 1 3.97 3.45 2.16 7.09l3.63 2.84C6.66 7.3 9.11 5.38 12 5.38z"/></svg>
                </span>
                <span><?php echo esc_html( $strings['reviews_write_g'] ); ?></span>
              </a>
              <a class="rle-reviews__write-btn rle-reviews__write-btn--ta" href="<?php echo esc_url( $reviews_meta['tripadvisor_write'] ); ?>" target="_blank" rel="noopener nofollow">
                <span class="rle-reviews__source-icon" aria-hidden="true">
                  <svg viewBox="0 0 32 32" width="16" height="16"><circle cx="16" cy="16" r="16" fill="#00aa6c"/><circle cx="11" cy="16" r="4.2" fill="#fff"/><circle cx="21" cy="16" r="4.2" fill="#fff"/><circle cx="11" cy="16" r="1.8" fill="#000"/><circle cx="21" cy="16" r="1.8" fill="#000"/></svg>
                </span>
                <span><?php echo esc_html( $strings['reviews_write_ta'] ); ?></span>
              </a>
            </div>
          </div>
        </aside>

        <!-- Carrusel derecho -->
        <div class="rle-reviews__slider" data-rle-reviews>
          <button type="button" class="rle-reviews__nav rle-reviews__nav--prev" data-rle-reviews-prev aria-label="<?php echo esc_attr( $strings['reviews_prev'] ); ?>">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
          </button>

          <div class="rle-reviews__track" data-rle-reviews-track>
            <?php foreach ( $reviews as $r ) :
              $title = $r['title'][ $locale ] ?? $r['title']['es'];
              $text  = $r['text'][ $locale ]  ?? $r['text']['es'];
              $is_g  = ( $r['source'] === 'google' );
              $initial = mb_strtoupper( mb_substr( $r['name'], 0, 1 ) );
              $avatar_color = isset( $r['avatar_color'] ) ? $r['avatar_color'] : '#888c18';
            ?>
            <article class="rle-review">
              <header class="rle-review__head">
                <?php if ( ! empty( $r['avatar'] ) ) : ?>
                  <span class="rle-review__avatar"><img src="<?php echo esc_url( $r['avatar'] ); ?>" alt="" loading="lazy" decoding="async" width="44" height="44"></span>
                <?php else : ?>
                  <span class="rle-review__avatar rle-review__avatar--initial" style="background:<?php echo esc_attr( $avatar_color ); ?>"><?php echo esc_html( $initial ); ?></span>
                <?php endif; ?>

                <div class="rle-review__id">
                  <span class="rle-review__name"><?php echo esc_html( $r['name'] ); ?></span>
                  <span class="rle-review__date"><?php echo esc_html( $r['date'] ); ?></span>
                </div>

                <span class="rle-review__source" aria-label="<?php echo esc_attr( $is_g ? 'Google' : 'Tripadvisor' ); ?>">
                  <?php if ( $is_g ) : ?>
                    <svg viewBox="0 0 24 24" width="22" height="22"><path fill="#4285F4" d="M22.5 12.27c0-.74-.07-1.45-.2-2.13H12v4.03h5.9c-.25 1.37-1.03 2.53-2.18 3.31v2.74h3.52c2.06-1.9 3.26-4.7 3.26-7.95z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.52-2.74c-.97.66-2.22 1.05-3.76 1.05-2.89 0-5.34-1.95-6.21-4.58H2.16v2.84C3.97 20.55 7.69 23 12 23z"/><path fill="#FBBC05" d="M5.79 14.07a6.61 6.61 0 010-4.14V7.09H2.16a11 11 0 000 9.82l3.63-2.84z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.07.56 4.21 1.65l3.12-3.12C17.45 2.13 14.96 1 12 1 7.69 1 3.97 3.45 2.16 7.09l3.63 2.84C6.66 7.3 9.11 5.38 12 5.38z"/></svg>
                  <?php else : ?>
                    <svg viewBox="0 0 32 32" width="22" height="22"><circle cx="16" cy="16" r="16" fill="#00aa6c"/><circle cx="11" cy="16" r="4.2" fill="#fff"/><circle cx="21" cy="16" r="4.2" fill="#fff"/><circle cx="11" cy="16" r="1.8" fill="#000"/><circle cx="21" cy="16" r="1.8" fill="#000"/></svg>
                  <?php endif; ?>
                </span>
              </header>

              <div class="rle-review__stars <?php echo $is_g ? 'rle-review__stars--g' : 'rle-review__stars--ta'; ?>" aria-label="<?php echo (int) $r['rating']; ?> / 5">
                <?php for ( $i = 0; $i < (int) $r['rating']; $i++ ) :
                  if ( $is_g ) : ?>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="#fbbc05" aria-hidden="true"><path d="M12 .587l3.668 7.431 8.207 1.192-5.938 5.79 1.402 8.18L12 18.897l-7.339 3.863 1.402-8.18L.125 8.71l8.207-1.192z"/></svg>
                  <?php else : ?>
                    <span class="rle-reviews__circle rle-reviews__circle--sm" aria-hidden="true">
                      <svg viewBox="0 0 24 24" width="10" height="10" fill="currentColor"><circle cx="12" cy="12" r="6"/></svg>
                    </span>
                  <?php endif;
                endfor; ?>
                <svg viewBox="0 0 24 24" width="14" height="14" fill="#1a8cff" class="rle-review__verified" aria-label="Verificado"><circle cx="12" cy="12" r="11"/><path d="M7 12l3 3 7-7" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </div>

              <h3 class="rle-review__title"><?php echo esc_html( $title ); ?></h3>
              <p class="rle-review__text"><?php echo esc_html( $text ); ?></p>

              <a class="rle-review__more" href="<?php echo esc_url( $r['url'] ); ?>" target="_blank" rel="noopener nofollow">
                <?php echo esc_html( $strings['reviews_read_more'] ); ?>
              </a>
            </article>
            <?php endforeach; ?>
          </div>

          <button type="button" class="rle-reviews__nav rle-reviews__nav--next" data-rle-reviews-next aria-label="<?php echo esc_attr( $strings['reviews_next'] ); ?>">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
          </button>

          <div class="rle-reviews__dots" data-rle-reviews-dots aria-hidden="true"></div>
        </div>

      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ═══════════ RESERVA STICKY (cinta de oferta) ═══════════ -->
  <section class="rle-reserve" id="rle-reserve">
    <div class="rle-container">
      <div class="rle-reserve__card">
        <div class="rle-reserve__head">
          <div class="rle-section__eyebrow rle-section__eyebrow--light"><?php echo esc_html( $strings['reserve_eyebrow'] ); ?></div>
          <h2 class="rle-reserve__title"><?php echo esc_html( $strings['reserve_title'] ); ?></h2>
          <p class="rle-reserve__body"><?php echo esc_html( $strings['reserve_body'] ); ?></p>
        </div>

        <div class="rle-reserve__grid">
          <div class="rle-reserve__step">
            <span class="rle-reserve__num">01</span>
            <h3><?php echo esc_html( $strings['reserve_step1'] ); ?></h3>
          </div>
          <div class="rle-reserve__step">
            <span class="rle-reserve__num">02</span>
            <h3><?php echo esc_html( $strings['reserve_step2'] ); ?> · 1–4</h3>
          </div>
          <div class="rle-reserve__step">
            <span class="rle-reserve__num">03</span>
            <h3><?php echo esc_html( $strings['reserve_step3'] ); ?> · $500 MXN</h3>
          </div>
        </div>

        <button type="button" class="rle-btn rle-btn--accent rle-reserve__cta" data-rle-open-booking>
          <span><?php echo esc_html( $strings['nav_reservar'] ); ?></span>
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>

        <div class="rle-reserve__pays">
          <img src="https://riolagartosexperiences.com/wp-content/uploads/2026/05/Mercado_Pago.svg" alt="Mercado Pago" loading="lazy" width="80" height="20">
          <img src="https://riolagartosexperiences.com/wp-content/uploads/2026/05/Stripe_Logo_revised_2016.svg" alt="Stripe" loading="lazy" width="60" height="25">
          <span class="rle-reserve__pays-wa">+ WhatsApp</span>
        </div>
      </div>
    </div>
  </section>

  <?php if ( $atts['show_gallery'] === 'true' && ! empty( $config['sections']['gallery'] ) ) : ?>
  <!-- ═══════════ GALERÍA BENTO ═══════════ -->
  <section class="rle-gallery" id="rle-gallery">
    <div class="rle-container">
      <header class="rle-section__head">
        <div class="rle-section__eyebrow"><?php echo esc_html( $strings['gallery_eyebrow'] ); ?></div>
        <h2 class="rle-section__title"><?php echo esc_html( $strings['gallery_title'] ); ?></h2>
      </header>

      <div class="rle-bento">
        <a href="https://riolagartosexperiences.com/galeria/" class="rle-bento__cell rle-bento__cell--lg">
          <img src="https://riolagartosexperiences.com/wp-content/uploads/2025/10/rio-lagarto.webp" alt="Flamencos rosados en Río Lagartos" loading="lazy" decoding="async" data-rle-fallback>
          <span class="rle-bento__tag">Flamencos</span>
        </a>
        <a href="https://riolagartosexperiences.com/galeria/" class="rle-bento__cell">
          <img src="https://riolagartosexperiences.com/wp-content/uploads/2026/05/tour-de-cocodrilos-rio-lagarto-experience-5-810x1080.webp" alt="Manglares" loading="lazy" decoding="async" data-rle-fallback>
          <span class="rle-bento__tag">Manglares</span>
        </a>
        <a href="https://riolagartosexperiences.com/galeria/" class="rle-bento__cell">
          <img src="https://riolagartosexperiences.com/wp-content/uploads/2026/05/avistamientos-de-aves-rio-lagartos-806x1080.webp" alt="Aves" loading="lazy" decoding="async" data-rle-fallback>
          <span class="rle-bento__tag">Birdwatching</span>
        </a>
        <a href="https://riolagartosexperiences.com/galeria/" class="rle-bento__cell rle-bento__cell--wide">
          <img src="https://riolagartosexperiences.com/wp-content/uploads/2026/05/campamentos-en-rio-lagartos-788x1080.webp" alt="Camping" loading="lazy" decoding="async" data-rle-fallback>
          <span class="rle-bento__tag">Camping</span>
        </a>
        <a href="https://riolagartosexperiences.com/galeria/" class="rle-bento__cell">
          <img src="https://riolagartosexperiences.com/wp-content/uploads/2025/11/Gemini_Generated_Image_e55tice55tice55t.png" alt="Ecoturismo" loading="lazy" decoding="async" data-rle-fallback>
          <span class="rle-bento__tag">Ecoturismo</span>
        </a>
      </div>

      <a class="rle-btn rle-btn--ghost rle-gallery__cta" href="https://riolagartosexperiences.com/galeria/">
        <span><?php echo esc_html( $strings['gallery_cta'] ); ?></span>
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $atts['show_blog'] === 'true' && ! empty( $config['sections']['blog'] ) ) : ?>
  <!-- ═══════════ BLOG TEASER ═══════════ -->
  <section class="rle-blog" id="rle-blog">
    <div class="rle-container rle-blog__container">
      <div class="rle-blog__copy">
        <div class="rle-section__eyebrow"><?php echo esc_html( $strings['blog_eyebrow'] ); ?></div>
        <h2 class="rle-section__title"><?php echo esc_html( $strings['blog_title'] ); ?></h2>
        <p class="rle-blog__body"><?php echo esc_html( $strings['blog_body'] ); ?></p>
        <a href="https://riolagartosexperiences.com/que-hacer-en-rio-lagartos/" class="rle-btn rle-btn--primary">
          <span><?php echo esc_html( $strings['blog_cta'] ); ?></span>
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
      </div>
      <div class="rle-blog__visual" data-rle-parallax="-30">
        <img src="https://riolagartosexperiences.com/wp-content/uploads/2025/11/Gemini_Generated_Image_e55tice55tice55t.png" alt="" loading="lazy" decoding="async" width="600" height="600" data-rle-fallback>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( ! empty( $config['sections']['map'] ) ) : ?>
  <!-- ═══════════ MAPA + CTA FINAL ═══════════ -->
  <section class="rle-map" id="rle-map">
    <div class="rle-container">
      <header class="rle-section__head rle-section__head--left">
        <div class="rle-section__eyebrow"><?php echo esc_html( $strings['map_eyebrow'] ); ?></div>
        <h2 class="rle-section__title"><?php echo esc_html( $strings['map_title'] ); ?></h2>
      </header>
      <div class="rle-map__embed">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3709.725646842406!2d-88.1593376!3d21.596629699999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f524d547be4d373%3A0xff9a2174e93e4d9c!2sRio%20Lagartos%20Experiences%3A%20Boat%20Tour%20By%20Local%20Guide!5e0!3m2!1ses-419!2smx!4v1779164433427!5m2!1ses-419!2smx"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen
          aria-label="Mapa: Rio Lagartos Experiences"
          title="Rio Lagartos Experiences — Boat Tour By Local Guide"></iframe>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- FAB removido: WaCta provee su propio widget de WhatsApp flotante -->

  <!-- ═══════════ MODAL DE RESERVA ═══════════ -->
  <div class="rle-modal" id="rle-modal" aria-hidden="true" role="dialog" aria-labelledby="rle-modal-title">
    <div class="rle-modal__overlay" data-rle-close></div>
    <div class="rle-modal__panel" role="document">
      <button type="button" class="rle-modal__close" data-rle-close aria-label="<?php echo esc_attr( $strings['close'] ); ?>">×</button>

      <header class="rle-modal__head">
        <div class="rle-section__eyebrow rle-section__eyebrow--light"><?php echo esc_html( $strings['reserve_eyebrow'] ); ?></div>
        <h3 id="rle-modal-title" class="rle-modal__title"><?php echo esc_html( $strings['reserve_title'] ); ?></h3>
      </header>

      <form class="rle-modal__form" id="rle-booking-form" novalidate>

        <!-- Selector de tour -->
        <fieldset class="rle-field">
          <legend><?php echo esc_html( $strings['reserve_step1'] ); ?></legend>
          <div class="rle-field__select">
            <select name="tour_id" id="rle-tour-select" required>
              <option value=""><?php echo esc_html( $strings['select_tour'] ); ?></option>
              <?php foreach ( $tours as $t ) :
                $title = $t['title'][ $locale ] ?? $t['title']['es']; ?>
                <option value="<?php echo esc_attr( $t['id'] ); ?>" data-price="<?php echo esc_attr( (string) $t['price_mxn'] ); ?>"><?php echo esc_html( $title ); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </fieldset>

        <!-- Personas -->
        <fieldset class="rle-field">
          <legend><?php echo esc_html( $strings['reserve_step2'] ); ?> <small>(<?php echo esc_html( $strings['reserve_max'] ); ?>)</small></legend>
          <div class="rle-stepper">
            <button type="button" class="rle-stepper__btn" data-rle-step="-1" aria-label="−">−</button>
            <input type="number" name="group_size" id="rle-group-size" value="2" min="1" max="4" readonly>
            <button type="button" class="rle-stepper__btn" data-rle-step="1" aria-label="+">+</button>
          </div>
        </fieldset>

        <!-- Idioma / Moneda -->
        <div class="rle-field-row">
          <fieldset class="rle-field">
            <legend><?php echo esc_html( $strings['lang_label'] ); ?></legend>
            <select name="language" id="rle-language">
              <option value="es">Español</option>
              <option value="en">English</option>
            </select>
          </fieldset>
          <fieldset class="rle-field">
            <legend><?php echo esc_html( $strings['currency_label'] ); ?></legend>
            <select name="currency" id="rle-currency">
              <option value="MXN">MXN $</option>
              <option value="USD">USD $</option>
              <option value="EUR">EUR €</option>
              <option value="CAD">CAD $</option>
              <option value="GBP">GBP £</option>
            </select>
          </fieldset>
        </div>

        <!-- Datos contacto -->
        <fieldset class="rle-field">
          <legend>Contacto</legend>
          <div class="rle-field-row">
            <input type="text" name="name" placeholder="Nombre / Name" autocomplete="name" required>
            <input type="email" name="email" placeholder="Email" autocomplete="email" required>
          </div>
          <input type="tel" name="phone" placeholder="WhatsApp / Phone" autocomplete="tel" required>
        </fieldset>

        <!-- Resumen -->
        <div class="rle-summary" id="rle-summary">
          <div class="rle-summary__row">
            <span><?php echo esc_html( $strings['reserve_total'] ); ?></span>
            <strong id="rle-summary-deposit">$500 MXN</strong>
          </div>
          <div class="rle-summary__row rle-summary__row--muted">
            <span><?php echo esc_html( $strings['reserve_remaining'] ); ?></span>
            <span id="rle-summary-remaining">—</span>
          </div>
        </div>

        <!-- Pagos -->
        <div class="rle-pay">
          <?php if ( ! empty( $config['pays']['mp'] ) && ! empty( $config['mpReserveLink'] ) ) : ?>
          <a href="<?php echo esc_url( $config['mpReserveLink'] ); ?>"
             target="_blank" rel="noopener"
             class="rle-pay__btn rle-pay__btn--mp"
             data-rle-pay="mp">
            <img src="https://riolagartosexperiences.com/wp-content/uploads/2026/05/Mercado_Pago.svg" alt="Mercado Pago" width="90" height="22">
            <span><?php echo esc_html( $strings['reserve_pay_mp'] ); ?></span>
          </a>
          <?php endif; ?>
          <?php if ( ! empty( $config['pays']['stripe'] ) ) : ?>
          <button type="button" class="rle-pay__btn rle-pay__btn--stripe" data-rle-pay="stripe">
            <img src="https://riolagartosexperiences.com/wp-content/uploads/2026/05/Stripe_Logo_revised_2016.svg" alt="Stripe" width="60" height="25">
            <span><?php echo esc_html( $strings['reserve_pay_stripe'] ); ?></span>
          </button>
          <?php endif; ?>
          <?php
          // Solo muestra el botón WA si WaCta NO está activo (anti-duplicación).
          // Cuando WaCta está activo, su widget ya provee la conversación.
          if ( ! empty( $config['pays']['wa'] ) && empty( $config['wactaActive'] ) ) : ?>
          <button type="button" class="rle-pay__btn rle-pay__btn--wa" data-rle-pay="wa">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M20.5 3.5A11.94 11.94 0 0012.04 0C5.49 0 .16 5.33.16 11.88c0 2.09.55 4.13 1.59 5.93L0 24l6.36-1.67a11.83 11.83 0 005.67 1.45h.01c6.55 0 11.88-5.33 11.88-11.88 0-3.17-1.24-6.16-3.42-8.4z"/></svg>
            <span><?php echo esc_html( $strings['reserve_pay_wa'] ); ?></span>
          </button>
          <?php endif; ?>
        </div>

        <p class="rle-modal__fineprint">
          <?php echo esc_html( $strings['reserve_body'] ); ?>
        </p>
      </form>
    </div>
  </div>

</div>
<?php
// JSON-LD: ItemList de Tours (sumativo al schema del tema, no lo reemplaza).
if ( empty( $config['seo']['jsonld'] ) ) { return; }
$itemList = [
  '@context' => 'https://schema.org',
  '@type'    => 'ItemList',
  'name'     => 'Tours en Río Lagartos',
  'itemListElement' => [],
];
foreach ( $tours as $idx => $t ) {
  $title = $t['title'][ $locale ] ?? $t['title']['es'];
  $itemList['itemListElement'][] = [
    '@type'    => 'ListItem',
    'position' => $idx + 1,
    'item'     => [
      '@type'       => 'TouristTrip',
      'name'        => $title,
      'image'       => $t['image'],
      'url'         => $t['url'],
      'description' => ( $t['desc'][ $locale ] ?? $t['desc']['es'] ),
      'offers'      => [
        '@type'         => 'Offer',
        'priceCurrency' => 'MXN',
        'price'         => $t['price_mxn'],
        'availability'  => 'https://schema.org/InStock',
      ],
    ],
  ];
}
echo "<script type=\"application/ld+json\">" . wp_json_encode( $itemList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>";
