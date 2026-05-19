<?php
/**
 * Parcial: sección de reseñas (Google + TripAdvisor unificado).
 *
 * @var array  $reviews_meta
 * @var array  $reviews
 * @var int    $total_count
 * @var array  $strings
 * @var string $locale
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! isset( $reviews_meta ) ) { $reviews_meta = rlt_get_reviews_meta(); }
if ( ! isset( $reviews ) )      { $reviews      = rlt_get_testimonials(); }
if ( ! isset( $total_count ) )  { $total_count  = (int) $reviews_meta['google_count'] + (int) $reviews_meta['tripadvisor_count']; }
?>
<section class="rle-reviews" id="rle-reviews" aria-labelledby="rle-reviews-title">
  <div class="rle-container">
    <div class="rle-reviews__layout">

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
            <?php if ( ! empty( $reviews_meta['google_write'] ) ) : ?>
            <a class="rle-reviews__write-btn rle-reviews__write-btn--g" href="<?php echo esc_url( $reviews_meta['google_write'] ); ?>" target="_blank" rel="noopener nofollow">
              <span class="rle-reviews__source-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="16" height="16"><path fill="#4285F4" d="M22.5 12.27c0-.74-.07-1.45-.2-2.13H12v4.03h5.9c-.25 1.37-1.03 2.53-2.18 3.31v2.74h3.52c2.06-1.9 3.26-4.7 3.26-7.95z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.52-2.74c-.97.66-2.22 1.05-3.76 1.05-2.89 0-5.34-1.95-6.21-4.58H2.16v2.84C3.97 20.55 7.69 23 12 23z"/><path fill="#FBBC05" d="M5.79 14.07a6.61 6.61 0 010-4.14V7.09H2.16a11 11 0 000 9.82l3.63-2.84z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.07.56 4.21 1.65l3.12-3.12C17.45 2.13 14.96 1 12 1 7.69 1 3.97 3.45 2.16 7.09l3.63 2.84C6.66 7.3 9.11 5.38 12 5.38z"/></svg>
              </span>
              <span><?php echo esc_html( $strings['reviews_write_g'] ); ?></span>
            </a>
            <?php endif; ?>
            <?php if ( ! empty( $reviews_meta['tripadvisor_write'] ) ) : ?>
            <a class="rle-reviews__write-btn rle-reviews__write-btn--ta" href="<?php echo esc_url( $reviews_meta['tripadvisor_write'] ); ?>" target="_blank" rel="noopener nofollow">
              <span class="rle-reviews__source-icon" aria-hidden="true">
                <svg viewBox="0 0 32 32" width="16" height="16"><circle cx="16" cy="16" r="16" fill="#00aa6c"/><circle cx="11" cy="16" r="4.2" fill="#fff"/><circle cx="21" cy="16" r="4.2" fill="#fff"/><circle cx="11" cy="16" r="1.8" fill="#000"/><circle cx="21" cy="16" r="1.8" fill="#000"/></svg>
              </span>
              <span><?php echo esc_html( $strings['reviews_write_ta'] ); ?></span>
            </a>
            <?php endif; ?>
          </div>
        </div>
      </aside>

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
