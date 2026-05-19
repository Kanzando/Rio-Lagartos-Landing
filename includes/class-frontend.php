<?php
/**
 * Frontend integration:
 *  - Toggle "usar como home" sin tocar SEO.
 *  - Shortcodes individuales reutilizables.
 *
 * @package RioLagartosTours
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class RLT_Frontend {

    public static function init(): void {
        // Auto-home: solo si el toggle está activo.
        add_filter( 'the_content', [ __CLASS__, 'maybe_inject_into_home' ], 9 );

        // Shortcodes adicionales.
        add_action( 'init', [ __CLASS__, 'register_shortcodes' ] );

        // Body class para que el CSS pueda apuntar a la home con landing
        add_filter( 'body_class', [ __CLASS__, 'body_class' ] );
    }

    /**
     * Si el toggle está activo y estamos en is_front_page() (página estática),
     * antepone (o reemplaza) la landing en el contenido SIN tocar el head.
     */
    public static function maybe_inject_into_home( string $content ): string {
        if ( ! function_exists( 'is_front_page' ) ) { return $content; }
        if ( ! is_front_page() || ! is_singular() || is_admin() ) { return $content; }
        if ( ! in_the_loop() || ! is_main_query() ) { return $content; }

        $use_as_home = (int) RLT_Settings::get( 'use_as_home', 0 );
        if ( ! $use_as_home ) { return $content; }

        // Si la página ya tiene el shortcode, no duplicar.
        if ( has_shortcode( $content, 'rio_lagartos_landing' ) ) { return $content; }

        $mode    = (string) RLT_Settings::get( 'home_replace_mode', 'append' );
        $landing = do_shortcode( '[rio_lagartos_landing]' );

        if ( $mode === 'replace' ) {
            // Contenido original oculto pero indexable
            $original_for_seo = '<div class="rlt-seo-hidden" hidden aria-hidden="true" style="position:absolute;left:-99999px;width:1px;height:1px;overflow:hidden">' . $content . '</div>';
            return $landing . $original_for_seo;
        }

        // Append (default)
        return $landing . $content;
    }

    public static function body_class( $classes ) {
        if ( function_exists( 'is_front_page' ) && is_front_page() && (int) RLT_Settings::get( 'use_as_home', 0 ) ) {
            $classes[] = 'rlt-home-active';
            $mode = (string) RLT_Settings::get( 'home_replace_mode', 'append' );
            if ( $mode === 'replace' ) {
                $classes[] = 'rlt-home-replace';
            } else {
                $classes[] = 'rlt-home-append';
            }
        }
        return $classes;
    }

    /**
     * Registra los shortcodes reutilizables.
     */
    public static function register_shortcodes(): void {
        add_shortcode( 'rlt_button',  [ __CLASS__, 'shortcode_button' ] );
        add_shortcode( 'rlt_reviews', [ __CLASS__, 'shortcode_reviews' ] );
        add_shortcode( 'rlt_tours',   [ __CLASS__, 'shortcode_tours' ] );
    }

    /**
     * [rlt_button type="book|mp|stripe|whatsapp|info" tour="" label="" text="" style="primary"]
     */
    public static function shortcode_button( $atts ): string {
        $atts = shortcode_atts( [
            'type'  => 'book',
            'tour'  => '',
            'label' => '',
            'text'  => '',
            'style' => 'primary',
            'size'  => 'md',
        ], $atts, 'rlt_button' );

        global $rlt_shortcode_used;
        $rlt_shortcode_used = true;

        $cfg     = rlt_get_config();
        $locale  = $cfg['locale'];
        $i18n    = rlt_get_i18n();
        $strings = $i18n[ $locale ] ?? $i18n['es'];

        $tour     = sanitize_key( $atts['tour'] );
        $style    = in_array( $atts['style'], [ 'primary', 'ghost', 'accent' ], true ) ? $atts['style'] : 'primary';
        $size     = in_array( $atts['size'],  [ 'sm', 'md', 'lg' ], true ) ? $atts['size'] : 'md';
        $class    = 'rle-btn rle-btn--' . $style . ' rle-btn--' . $size . ' rlt-sc-btn';
        $type     = $atts['type'];

        // Etiquetas por defecto
        $defaults = [
            'book'     => $strings['tour_book']   ?? 'Reservar',
            'mp'       => $strings['reserve_pay_mp'] ?? 'Pagar con Mercado Pago',
            'stripe'   => $strings['reserve_pay_stripe'] ?? 'Pagar con Stripe',
            'whatsapp' => $strings['guide_cta']   ?? 'WhatsApp',
            'info'     => $strings['tour_info']   ?? 'Más info',
        ];
        $label = $atts['label'] !== '' ? $atts['label'] : ( $defaults[ $type ] ?? 'Click' );

        $icon_book = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>';
        $icon_wa   = '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M20.5 3.5A11.94 11.94 0 0012.04 0C5.49 0 .16 5.33.16 11.88c0 2.09.55 4.13 1.59 5.93L0 24l6.36-1.67a11.83 11.83 0 005.67 1.45h.01c6.55 0 11.88-5.33 11.88-11.88 0-3.17-1.24-6.16-3.42-8.4z"/></svg>';
        $icon_card = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>';
        $icon_chat = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>';

        $whatsapp  = RLT_Settings::get( 'whatsapp', '5219861123035' );
        $mp_link   = RLT_Settings::get( 'mp_reserve_link', '' );
        $stripe    = RLT_Settings::get( 'stripe_link', '' );

        switch ( $type ) {
            case 'mp':
                if ( ! RLT_Settings::get( 'enable_mp', 1 ) || ! $mp_link ) { return ''; }
                return sprintf(
                    '<a class="%s rlt-pay-btn" href="%s" target="_blank" rel="noopener" data-tour="%s">%s<span>%s</span></a>',
                    esc_attr( $class ), esc_url( $mp_link ), esc_attr( $tour ), $icon_card, esc_html( $label )
                );

            case 'stripe':
                if ( ! RLT_Settings::get( 'enable_stripe', 1 ) ) { return ''; }
                if ( ! $stripe ) {
                    // Fallback al modal de reserva
                    return sprintf(
                        '<button type="button" class="%s" data-rle-open-booking data-tour="%s">%s<span>%s</span></button>',
                        esc_attr( $class ), esc_attr( $tour ), $icon_card, esc_html( $label )
                    );
                }
                return sprintf(
                    '<a class="%s" href="%s" target="_blank" rel="noopener" data-tour="%s">%s<span>%s</span></a>',
                    esc_attr( $class ), esc_url( $stripe ), esc_attr( $tour ), $icon_card, esc_html( $label )
                );

            case 'whatsapp':
                $msg = $atts['text'] ?: ( ( $locale === 'en' ) ? 'Hi, I would like more info' : 'Hola, me interesa información' );
                $url = 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $whatsapp ) . '?text=' . rawurlencode( $msg );
                return sprintf(
                    '<a class="%s" href="%s" target="_blank" rel="noopener" data-rle-wacta data-intent="informational" data-tour="%s">%s<span>%s</span></a>',
                    esc_attr( $class ), esc_url( $url ), esc_attr( $tour ), $icon_wa, esc_html( $label )
                );

            case 'info':
                return sprintf(
                    '<button type="button" class="%s" data-rle-wacta data-intent="informational" data-tour="%s">%s<span>%s</span></button>',
                    esc_attr( $class ), esc_attr( $tour ), $icon_chat, esc_html( $label )
                );

            case 'book':
            default:
                return sprintf(
                    '<button type="button" class="%s" data-rle-open-booking data-intent="transactional" data-tour="%s">%s<span>%s</span></button>',
                    esc_attr( $class ), esc_attr( $tour ), $icon_book, esc_html( $label )
                );
        }
    }

    /**
     * [rlt_reviews]
     */
    public static function shortcode_reviews(): string {
        global $rlt_shortcode_used;
        $rlt_shortcode_used = true;

        $cfg     = rlt_get_config();
        $locale  = $cfg['locale'];
        $i18n    = rlt_get_i18n();
        $strings = $i18n[ $locale ] ?? $i18n['es'];

        ob_start();
        $reviews_meta = rlt_get_reviews_meta();
        $reviews      = rlt_get_testimonials();
        $total_count  = (int) $reviews_meta['google_count'] + (int) $reviews_meta['tripadvisor_count'];
        echo '<div class="rle-root">';
        include RLT_PLUGIN_DIR . 'templates/parts/reviews.php';
        echo '</div>';
        return (string) ob_get_clean();
    }

    /**
     * [rlt_tours filter="all|pesca|ecoturismo"]
     */
    public static function shortcode_tours( $atts ): string {
        $atts = shortcode_atts( [ 'filter' => 'all' ], $atts, 'rlt_tours' );

        global $rlt_shortcode_used;
        $rlt_shortcode_used = true;

        $cfg     = rlt_get_config();
        $locale  = $cfg['locale'];
        $i18n    = rlt_get_i18n();
        $strings = $i18n[ $locale ] ?? $i18n['es'];
        $tours   = rlt_get_tours();

        if ( in_array( $atts['filter'], [ 'pesca', 'ecoturismo' ], true ) ) {
            $tours = array_filter( $tours, fn( $t ) => $t['category'] === $atts['filter'] );
        }

        ob_start();
        echo '<div class="rle-root">';
        include RLT_PLUGIN_DIR . 'templates/parts/tours-grid.php';
        echo '</div>';
        return (string) ob_get_clean();
    }
}

RLT_Frontend::init();
