<?php
/**
 * Settings centralizados del plugin.
 * Lee/escribe la option `rlt_settings` con defaults seguros.
 *
 * @package RioLagartosTours
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class RLT_Settings {

    const OPTION = 'rlt_settings';

    /**
     * Defaults completos.
     */
    public static function defaults(): array {
        return [
            // ─── General ───
            'use_as_home'        => 0,      // toggle: usar landing como home
            'home_replace_mode'  => 'append', // 'append' (debajo) | 'replace' (oculta contenido)
            'enable_marquee'     => 1,
            'enable_guide'       => 1,
            'enable_reviews'     => 1,
            'enable_gallery'     => 1,
            'enable_blog'        => 1,
            'enable_map'         => 1,

            // ─── Contacto / Reservas ───
            'whatsapp'           => '5219861123035',
            'mp_reserve_link'    => 'https://mpago.la/1YxFggy',
            'stripe_link'        => '',       // checkout url o vacío = fallback WA
            'reservation_mxn'    => 500,
            'max_group_size'     => 4,
            'currency_margin'    => 0.97,
            'enable_mp'          => 1,
            'enable_stripe'      => 1,
            'enable_wa_pay'      => 1,

            // ─── Reseñas ───
            'reviews_business_name' => 'Rio Lagartos Experiences By Jorge N.',
            'reviews_logo'          => 'https://riolagartosexperiences.com/wp-content/uploads/2025/11/Rio-Lagartos-Experiences-Logo-Transaparente-2.png',
            'reviews_rating'        => 5.0,
            'tripadvisor_count'     => 238,
            'tripadvisor_label'     => 'EXCELLENT',
            'tripadvisor_url'       => 'https://www.tripadvisor.com/Attraction_Review-Rio-Lagartos-Experiences',
            'tripadvisor_write'     => '',
            'google_count'          => 28,
            'google_url'            => 'https://www.google.com/maps/place/Rio+Lagartos+Experiences+By+Jorge+N',
            'google_write'          => '',
            'google_place_id'       => '', // si lo proporciona, generamos el write URL automáticamente

            // ─── Mapa ───
            'map_query'             => 'Rio Lagartos Yucatan',

            // ─── SEO ───
            'seo_emit_jsonld'       => 1,    // emit ItemList de tours
            'seo_respect_theme'     => 1,    // no tocar title/meta del tema
        ];
    }

    /**
     * Lee todos los settings (merge con defaults).
     */
    public static function all(): array {
        $stored = get_option( self::OPTION, [] );
        if ( ! is_array( $stored ) ) { $stored = []; }
        return array_merge( self::defaults(), $stored );
    }

    /**
     * Obtiene un setting específico.
     */
    public static function get( string $key, $fallback = null ) {
        $all = self::all();
        if ( isset( $all[ $key ] ) ) { return $all[ $key ]; }
        return $fallback;
    }

    /**
     * Guarda settings sanitizados.
     */
    public static function save( array $raw ): array {
        $defaults  = self::defaults();
        $sanitized = [];

        foreach ( $defaults as $key => $default ) {
            $val = $raw[ $key ] ?? $default;

            switch ( $key ) {
                case 'use_as_home':
                case 'enable_marquee':
                case 'enable_guide':
                case 'enable_reviews':
                case 'enable_gallery':
                case 'enable_blog':
                case 'enable_map':
                case 'enable_mp':
                case 'enable_stripe':
                case 'enable_wa_pay':
                case 'seo_emit_jsonld':
                case 'seo_respect_theme':
                    $sanitized[ $key ] = empty( $val ) ? 0 : 1;
                    break;

                case 'home_replace_mode':
                    $sanitized[ $key ] = in_array( $val, [ 'append', 'replace' ], true ) ? $val : 'append';
                    break;

                case 'whatsapp':
                    $sanitized[ $key ] = preg_replace( '/[^0-9]/', '', (string) $val );
                    break;

                case 'mp_reserve_link':
                case 'stripe_link':
                case 'tripadvisor_url':
                case 'tripadvisor_write':
                case 'google_url':
                case 'google_write':
                case 'reviews_logo':
                    $sanitized[ $key ] = $val ? esc_url_raw( (string) $val ) : '';
                    break;

                case 'reservation_mxn':
                case 'max_group_size':
                case 'tripadvisor_count':
                case 'google_count':
                    $sanitized[ $key ] = max( 0, (int) $val );
                    break;

                case 'currency_margin':
                case 'reviews_rating':
                    $sanitized[ $key ] = max( 0, min( 5, (float) $val ) );
                    if ( $key === 'currency_margin' ) {
                        $sanitized[ $key ] = max( 0.5, min( 1.5, (float) $val ) );
                    }
                    break;

                default:
                    $sanitized[ $key ] = sanitize_text_field( (string) $val );
            }
        }

        // Auto-genera google_write si dieron place_id
        if ( ! empty( $raw['google_place_id'] ) ) {
            $pid = sanitize_text_field( $raw['google_place_id'] );
            $sanitized['google_place_id'] = $pid;
            if ( empty( $sanitized['google_write'] ) ) {
                $sanitized['google_write'] = 'https://search.google.com/local/writereview?placeid=' . $pid;
            }
        }

        update_option( self::OPTION, $sanitized, false );
        return $sanitized;
    }

    /**
     * Limita el número máximo de grupos (1..10).
     */
    public static function max_group(): int {
        return max( 1, min( 10, (int) self::get( 'max_group_size', 4 ) ) );
    }
}
