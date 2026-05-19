<?php
/**
 * Parcial: grid de cards de tours.
 *
 * @var array  $tours
 * @var array  $strings
 * @var string $locale
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<div class="rle-grid" id="rle-grid">
  <?php foreach ( array_values( $tours ) as $i => $t ) :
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
