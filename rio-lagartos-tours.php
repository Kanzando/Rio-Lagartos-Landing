<?php
/**
 * Plugin Name:       Río Lagartos Tours — Landing Premium
 * Plugin URI:        https://riolagartosexperiences.com
 * Description:       Landing transaccional moderna para promocionar tours de pesca y ecoturismo en Río Lagartos. Compatible con USE theme (GSAP nativo) y WaCta (chat WhatsApp). Inserta el shortcode [rio_lagartos_landing] en una página y úsala como Home.
 * Version:           1.4.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Kanzansio Digital
 * Author URI:        https://kanzansio.digital
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       rio-lagartos-tours
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'RLT_VERSION',    '1.4.0' );
define( 'RLT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'RLT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'RLT_HANDLE',     'rio-lagartos-tours' );

require_once RLT_PLUGIN_DIR . 'includes/tours-data.php';
require_once RLT_PLUGIN_DIR . 'includes/testimonials-data.php';
require_once RLT_PLUGIN_DIR . 'includes/class-settings.php';
require_once RLT_PLUGIN_DIR . 'includes/class-frontend.php';

if ( is_admin() ) {
    require_once RLT_PLUGIN_DIR . 'includes/class-admin.php';
}

/**
 * Detecta si USE theme está activo (para reutilizar GSAP y paleta).
 */
function rlt_is_use_theme(): bool {
    if ( defined( 'USE_THEME_VERSION' ) ) { return true; }
    $theme = wp_get_theme();
    return str_contains( strtolower( (string) $theme->get( 'Name' ) ), 'use' );
}

/**
 * Detecta si WaCta está activo.
 */
function rlt_is_wacta_active(): bool {
    return defined( 'WACTA_VERSION' );
}

/**
 * Detecta el idioma actual del sitio o el preferido del visitante.
 * Compatible con GTranslate, TranslatePress, Polylang, WPML y el detector nativo.
 */
function rlt_get_locale(): string {
    // GTranslate / TranslatePress suelen cambiar get_locale() o usar cookies.
    $locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
    if ( ! empty( $_COOKIE['googtrans'] ) ) {
        $parts = explode( '/', sanitize_text_field( wp_unslash( $_COOKIE['googtrans'] ) ) );
        $maybe = end( $parts );
        if ( $maybe ) { $locale = $maybe; }
    }
    if ( ! empty( $_COOKIE['trp-form-language'] ) ) {
        $locale = sanitize_text_field( wp_unslash( $_COOKIE['trp-form-language'] ) );
    }
    return strtolower( substr( (string) $locale, 0, 2 ) ) ?: 'es';
}

/**
 * Configuración pública del plugin (se inyecta en window.rltConfig).
 */
function rlt_get_config(): array {
    $s = class_exists( 'RLT_Settings' ) ? RLT_Settings::all() : [];

    $cfg = [
        'version'        => RLT_VERSION,
        'pluginUrl'      => RLT_PLUGIN_URL,
        'restUrl'        => esc_url_raw( rest_url( 'rlt/v1/' ) ),
        'nonce'          => wp_create_nonce( 'wp_rest' ),
        'locale'         => rlt_get_locale(),
        'useTheme'       => rlt_is_use_theme(),
        'wactaActive'    => rlt_is_wacta_active(),
        'whatsapp'       => $s['whatsapp']         ?? '5219861123035',
        'mpReserveLink'  => $s['mp_reserve_link']  ?? 'https://mpago.la/1YxFggy',
        'stripeLink'     => $s['stripe_link']      ?? '',
        'reservationMxn' => (int) ( $s['reservation_mxn'] ?? 500 ),
        'maxGroupSize'   => (int) ( $s['max_group_size']  ?? 4 ),
        'currencyApi'    => 'https://open.er-api.com/v6/latest/MXN',
        'currencyMargin' => (float) ( $s['currency_margin'] ?? 0.97 ),
        'fallbackRates'  => [ 'USD' => 0.055, 'EUR' => 0.050, 'CAD' => 0.075, 'GBP' => 0.043 ],
        'sections'       => [
            'marquee' => (int) ( $s['enable_marquee'] ?? 1 ),
            'guide'   => (int) ( $s['enable_guide']   ?? 1 ),
            'reviews' => (int) ( $s['enable_reviews'] ?? 1 ),
            'gallery' => (int) ( $s['enable_gallery'] ?? 1 ),
            'blog'    => (int) ( $s['enable_blog']    ?? 1 ),
            'map'     => (int) ( $s['enable_map']     ?? 1 ),
            // FAB removido: WaCta provee su propio widget de WhatsApp.
        ],
        'pays'           => [
            'mp'     => (int) ( $s['enable_mp']     ?? 1 ),
            'stripe' => (int) ( $s['enable_stripe'] ?? 1 ),
            'wa'     => (int) ( $s['enable_wa_pay'] ?? 1 ),
        ],
        'seo'            => [
            'jsonld'        => (int) ( $s['seo_emit_jsonld']    ?? 1 ),
            'respect_theme' => (int) ( $s['seo_respect_theme']  ?? 1 ),
        ],
        'mapQuery'       => $s['map_query'] ?? 'Rio Lagartos Yucatan',
        // Modo activo: 'append' o 'replace'. Decide si el hero usa H1 o H2 (jerarquía SEO).
        'homeMode'       => (string) ( $s['home_replace_mode'] ?? 'append' ),
        'useAsHome'      => (int) ( $s['use_as_home'] ?? 0 ),
    ];
    return apply_filters( 'rlt_config', $cfg );
}

/**
 * Registra el shortcode principal.
 */
function rlt_register_shortcode(): void {
    add_shortcode( 'rio_lagartos_landing', 'rlt_render_landing' );
}
add_action( 'init', 'rlt_register_shortcode' );

/**
 * Renderiza la landing.
 */
function rlt_render_landing( $atts = [] ): string {
    $atts = shortcode_atts( [
        'show_hero'    => 'true',
        'show_blog'    => 'true',
        'show_gallery' => 'true',
    ], $atts, 'rio_lagartos_landing' );

    // Marca para que el enqueue cargue los assets en esta página.
    global $rlt_shortcode_used;
    $rlt_shortcode_used = true;

    ob_start();
    $tours    = rlt_get_tours();
    $i18n     = rlt_get_i18n();
    $config   = rlt_get_config();
    $locale   = $config['locale'];
    $strings  = $i18n[ $locale ] ?? $i18n['es'];
    include RLT_PLUGIN_DIR . 'templates/landing.php';
    return (string) ob_get_clean();
}

/**
 * Carga CSS y JS solo si la página actual contiene el shortcode.
 */
function rlt_enqueue_assets(): void {
    // Encolamos siempre para que esté disponible si se llama vía REST/AJAX,
    // pero usamos wp_register + wp_enqueue en el shortcode para optimizar.
    // Cache busting agresivo: usa el mtime del archivo para que cada deploy via API
    // genere un ?ver= diferente y los navegadores reciban el CSS nuevo al instante.
    $css_path = RLT_PLUGIN_DIR . 'assets/css/landing.css';
    $css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : RLT_VERSION;
    wp_register_style(
        RLT_HANDLE,
        RLT_PLUGIN_URL . 'assets/css/landing.css',
        [],
        $css_ver
    );

    // GSAP solo si USE theme NO lo carga ya.
    if ( ! rlt_is_use_theme() ) {
        wp_register_script(
            'gsap',
            'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
            [],
            '3.12.5',
            [ 'strategy' => 'defer', 'in_footer' => true ]
        );
        wp_register_script(
            'gsap-scrolltrigger',
            'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js',
            [ 'gsap' ],
            '3.12.5',
            [ 'strategy' => 'defer', 'in_footer' => true ]
        );
    }

    $mtime = function( $rel ) {
        $p = RLT_PLUGIN_DIR . $rel;
        return file_exists( $p ) ? (string) filemtime( $p ) : RLT_VERSION;
    };

    wp_register_script(
        RLT_HANDLE . '-landing',
        RLT_PLUGIN_URL . 'assets/js/landing.js',
        rlt_is_use_theme() ? [] : [ 'gsap', 'gsap-scrolltrigger' ],
        $mtime( 'assets/js/landing.js' ),
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    wp_register_script(
        RLT_HANDLE . '-currency',
        RLT_PLUGIN_URL . 'assets/js/currency.js',
        [],
        $mtime( 'assets/js/currency.js' ),
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    wp_register_script(
        RLT_HANDLE . '-booking',
        RLT_PLUGIN_URL . 'assets/js/booking.js',
        [ RLT_HANDLE . '-currency' ],
        $mtime( 'assets/js/booking.js' ),
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );
}
add_action( 'wp_enqueue_scripts', 'rlt_enqueue_assets', 5 );

/**
 * Inyecta los assets en footer solo si el shortcode realmente se usó en la página.
 */
function rlt_maybe_enqueue_assets(): void {
    global $rlt_shortcode_used;
    if ( empty( $rlt_shortcode_used ) ) { return; }
    wp_enqueue_style( RLT_HANDLE );
    wp_enqueue_script( RLT_HANDLE . '-currency' );
    wp_enqueue_script( RLT_HANDLE . '-booking' );
    wp_enqueue_script( RLT_HANDLE . '-landing' );

    // Inyectar configuración para el JS.
    $config_json = wp_json_encode( rlt_get_config() );
    wp_add_inline_script(
        RLT_HANDLE . '-currency',
        'window.rltConfig=' . $config_json . ';',
        'before'
    );

    // Inyectar strings i18n.
    $i18n      = rlt_get_i18n();
    $cfg       = rlt_get_config();
    $strings   = $i18n[ $cfg['locale'] ] ?? $i18n['es'];
    wp_add_inline_script(
        RLT_HANDLE . '-currency',
        'window.rltI18n=' . wp_json_encode( $strings ) . ';',
        'before'
    );
}
add_action( 'wp_footer', 'rlt_maybe_enqueue_assets', 1 );

/**
 * Preload de la imagen hero para mejorar LCP.
 */
function rlt_preload_hero(): void {
    if ( ! is_page() ) { return; }
    $post = get_post();
    if ( ! $post || ! has_shortcode( (string) $post->post_content, 'rio_lagartos_landing' ) ) { return; }
    echo "\n<link rel=\"preconnect\" href=\"https://riolagartosexperiences.com\" crossorigin>\n";
    echo "<link rel=\"preload\" as=\"image\" href=\"https://riolagartosexperiences.com/wp-content/uploads/2025/12/rio-lagartos-experience-1-scaled.png\" fetchpriority=\"high\">\n";
}
add_action( 'wp_head', 'rlt_preload_hero', 2 );

/**
 * Inyecta critical CSS inline (above-the-fold) para evitar FOUC.
 */
function rlt_inline_critical_css(): void {
    $should_inject = false;
    if ( is_page() ) {
        $post = get_post();
        if ( $post && has_shortcode( (string) $post->post_content, 'rio_lagartos_landing' ) ) {
            $should_inject = true;
        }
    }
    // Auto-home también necesita el CSS crítico
    if ( is_front_page() && (int) RLT_Settings::get( 'use_as_home', 0 ) ) {
        $should_inject = true;
    }
    if ( ! $should_inject ) { return; }

    $critical = file_get_contents( RLT_PLUGIN_DIR . 'assets/css/critical.css' );
    if ( $critical ) {
        echo "<style id=\"rlt-critical\">" . $critical . "</style>\n";
    }
}
add_action( 'wp_head', 'rlt_inline_critical_css', 3 );

/**
 * CSS NUCLEAR: se inyecta tarde en wp_head con la máxima prioridad de orden.
 * Garantiza que las reglas de overflow y layout del carrusel ganen sobre
 * cualquier CSS de tema/Elementor — sin depender de @layer ni de cache.
 */
function rlt_inline_nuclear_css(): void {
    $should = false;
    if ( is_front_page() && (int) RLT_Settings::get( 'use_as_home', 0 ) ) { $should = true; }
    if ( is_page() ) {
        $post = get_post();
        if ( $post && has_shortcode( (string) $post->post_content, 'rio_lagartos_landing' ) ) { $should = true; }
    }
    if ( ! $should ) { return; }
    ?>
<style id="rlt-nuclear-css">
/* === NUCLEAR ANTI-OVERFLOW === */
.rle-root,
.rle-root *,
.rle-root *::before,
.rle-root *::after { box-sizing: border-box !important; }

.rle-root {
  overflow-x: clip !important;
  overflow-y: visible !important;
  max-width: 100% !important;
  width: 100% !important;
  position: relative !important;
  contain: paint !important;
  display: block !important;
}

.rle-root > * {
  max-width: 100% !important;
}

html, body { overflow-x: clip !important; }
body.rlt-home-active { overflow-x: clip !important; max-width: 100vw !important; }

/* === MODO REEMPLAZAR: la landing toma toda la página ===
   Oculta header/footer del tema USE y de plugins comunes. El SEO sigue
   intacto porque el contenido original queda en el DOM (oculto visualmente). */
body.rlt-home-replace .use-header,
body.rlt-home-replace [class*="use-header"],
body.rlt-home-replace [data-use-header],
body.rlt-home-replace #use-header,
body.rlt-home-replace .use-footer,
body.rlt-home-replace [class*="use-footer"],
body.rlt-home-replace [data-use-footer],
body.rlt-home-replace #use-footer,
body.rlt-home-replace .site-header,
body.rlt-home-replace .site-footer,
body.rlt-home-replace #masthead,
body.rlt-home-replace #colophon,
body.rlt-home-replace .kz-header,
body.rlt-home-replace .kz-footer,
body.rlt-home-replace [class*="elementor-location-header"],
body.rlt-home-replace [class*="elementor-location-footer"] {
  display: none !important;
  visibility: hidden !important;
  height: 0 !important;
  min-height: 0 !important;
  padding: 0 !important;
  margin: 0 !important;
}

/* Ajustes globales del wrapper de contenido en modo replace */
body.rlt-home-replace {
  padding-top: 0 !important;
  margin-top: 0 !important;
}
body.rlt-home-replace .use-content,
body.rlt-home-replace .use-page,
body.rlt-home-replace main,
body.rlt-home-replace #content,
body.rlt-home-replace #main,
body.rlt-home-replace .entry-content,
body.rlt-home-replace .site-main {
  padding: 0 !important;
  margin: 0 !important;
  max-width: none !important;
  width: 100% !important;
}

/* El contenido original (que queda invisible para SEO) */
body.rlt-home-replace .rlt-seo-hidden {
  position: absolute !important;
  left: -99999px !important;
  width: 1px !important;
  height: 1px !important;
  overflow: hidden !important;
}

/* === CARRUSEL DE TOURS === */
.rle-root .rle-carousel {
  position: relative !important;
  width: 100% !important;
  max-width: 100% !important;
  overflow: hidden !important;
  display: block !important;
}

.rle-root .rle-carousel__track {
  display: flex !important;
  flex-direction: row !important;
  gap: 22px !important;
  overflow-x: auto !important;
  overflow-y: visible !important;
  scroll-snap-type: x mandatory !important;
  scroll-behavior: smooth !important;
  scrollbar-width: none !important;
  -webkit-overflow-scrolling: touch !important;
  padding: 8px 4px 24px !important;
  width: 100% !important;
  max-width: 100% !important;
}

.rle-root .rle-carousel__track::-webkit-scrollbar { display: none !important; }

.rle-root .rle-carousel .rle-card {
  flex: 0 0 320px !important;
  width: 320px !important;
  max-width: 320px !important;
  min-width: 0 !important;
  scroll-snap-align: start !important;
  display: flex !important;
  flex-direction: column !important;
  background: #fff !important;
  border-radius: 24px !important;
  overflow: hidden !important;
  box-shadow: 0 12px 24px -8px rgba(11, 32, 20, .18) !important;
}

.rle-root .rle-carousel .rle-card.is-hidden {
  flex: 0 0 0 !important;
  width: 0 !important;
  max-width: 0 !important;
  margin: 0 !important;
  padding: 0 !important;
  opacity: 0 !important;
  pointer-events: none !important;
  overflow: hidden !important;
}

.rle-root .rle-card__link {
  display: block !important;
  color: inherit !important;
  text-decoration: none !important;
}

.rle-root .rle-card__media {
  position: relative !important;
  width: 100% !important;
  aspect-ratio: 4 / 5 !important;
  overflow: hidden !important;
}

.rle-root .rle-card__media img {
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
  display: block !important;
}

/* === MARQUEE === */
.rle-root .rle-marquee {
  width: 100% !important;
  max-width: 100% !important;
  overflow: hidden !important;
  position: relative !important;
  contain: paint !important;
}

.rle-root .rle-marquee__track {
  width: max-content !important;
  max-width: none !important;
  display: inline-flex !important;
}

/* === HERO MEDIA NO OVERFLOW === */
.rle-root .rle-hero {
  overflow: clip !important;
  position: relative !important;
  width: 100% !important;
  max-width: 100% !important;
}

.rle-root .rle-hero__media,
.rle-root .rle-hero__pic {
  position: absolute !important;
  inset: 0 !important;
  overflow: hidden !important;
}

.rle-root .rle-hero__pic img {
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
  max-width: 100% !important;
}

/* === HEADER USE THEME: SIEMPRE visible sobre el hero verde === */
body.rlt-home-active header,
body.rlt-home-active .use-header,
body.rlt-home-active [class*="use-header"]:not([class*="__"]) {
  background: rgba(255, 255, 255, .92) !important;
  backdrop-filter: blur(14px) !important;
  -webkit-backdrop-filter: blur(14px) !important;
  border-bottom: 1px solid rgba(11, 31, 23, .06) !important;
  box-shadow: 0 4px 16px rgba(11, 31, 23, .05) !important;
}

/* === MOBILE === */
@media (max-width: 640px) {
  .rle-root .rle-marquee { display: none !important; }
  .rle-root .rle-carousel .rle-card {
    flex: 0 0 78vw !important;
    width: 78vw !important;
    max-width: 78vw !important;
  }
  .rle-root .rle-carousel__nav { display: none !important; }
  .rle-root .rle-hero__title {
    font-size: clamp(26px, 9vw, 44px) !important;
    line-height: 1.05 !important;
  }
  .rle-root .rle-hero__ctas {
    flex-direction: column !important;
    gap: 10px !important;
    align-items: stretch !important;
  }
  .rle-root .rle-hero__ctas .rle-btn {
    width: 100% !important;
    justify-content: center !important;
  }
  .rle-root .rle-hero__badges {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 10px 14px !important;
  }
}
</style>
    <?php
}
add_action( 'wp_head', 'rlt_inline_nuclear_css', 999 );

/**
 * Endpoint REST para registrar intenciones de reserva (lead capture).
 * Permite que el front mande {tour_id, group_size, language, currency, intent}
 * y lo guardamos en options + lo notificamos a WaCta si está activo.
 */
function rlt_register_rest_routes(): void {
    register_rest_route( 'rlt/v1', '/lead', [
        'methods'             => 'POST',
        'callback'            => 'rlt_handle_lead',
        'permission_callback' => '__return_true',
        'args'                => [
            'tour_id'    => [ 'sanitize_callback' => 'sanitize_key' ],
            'group_size' => [ 'sanitize_callback' => 'absint' ],
            'language'   => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'currency'   => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'intent'     => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'name'       => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'email'      => [ 'sanitize_callback' => 'sanitize_email' ],
            'phone'      => [ 'sanitize_callback' => 'sanitize_text_field' ],
        ],
    ] );

    // === DEPLOY ENDPOINT ===
    // Permite escribir/leer/listar archivos del propio plugin.
    // Capability 'manage_options' (no afectada por DISALLOW_FILE_EDIT).
    // Confina escritura a RLT_PLUGIN_DIR para imposibilitar path traversal.
    register_rest_route( 'rlt/v1', '/deploy/write', [
        'methods'             => 'POST',
        'callback'            => 'rlt_deploy_write',
        'permission_callback' => function () { return current_user_can( 'manage_options' ); },
    ] );
    register_rest_route( 'rlt/v1', '/deploy/read', [
        'methods'             => 'GET',
        'callback'            => 'rlt_deploy_read',
        'permission_callback' => function () { return current_user_can( 'manage_options' ); },
    ] );
    register_rest_route( 'rlt/v1', '/deploy/list', [
        'methods'             => 'GET',
        'callback'            => 'rlt_deploy_list',
        'permission_callback' => function () { return current_user_can( 'manage_options' ); },
    ] );
    register_rest_route( 'rlt/v1', '/deploy/delete', [
        'methods'             => 'POST',
        'callback'            => 'rlt_deploy_delete',
        'permission_callback' => function () { return current_user_can( 'manage_options' ); },
    ] );

    // === SETTINGS ENDPOINT ===
    register_rest_route( 'rlt/v1', '/options', [
        'methods'             => 'GET',
        'callback'            => function () { return rest_ensure_response( RLT_Settings::all() ); },
        'permission_callback' => function () { return current_user_can( 'manage_options' ); },
    ] );
    register_rest_route( 'rlt/v1', '/options', [
        'methods'             => 'POST',
        'callback'            => function ( WP_REST_Request $r ) {
            $body = $r->get_json_params();
            if ( ! is_array( $body ) ) { $body = $r->get_params(); }
            $saved = RLT_Settings::save( array_merge( RLT_Settings::all(), $body ) );
            return rest_ensure_response( [ 'ok' => true, 'settings' => $saved ] );
        },
        'permission_callback' => function () { return current_user_can( 'manage_options' ); },
    ] );

    // === CACHE BUST endpoint: limpia object cache y opciones internas
    register_rest_route( 'rlt/v1', '/cache/flush', [
        'methods'             => 'POST',
        'callback'            => function () {
            if ( function_exists( 'wp_cache_flush' ) ) wp_cache_flush();
            return rest_ensure_response( [ 'ok' => true ] );
        },
        'permission_callback' => function () { return current_user_can( 'manage_options' ); },
    ] );
}

/**
 * Resuelve un path relativo confinado a RLT_PLUGIN_DIR.
 * Devuelve null si intenta salirse (path traversal).
 */
function rlt_deploy_resolve_path( string $relative ): ?string {
    $relative = ltrim( wp_normalize_path( $relative ), '/\\' );
    if ( $relative === '' ) { return null; }
    if ( strpos( $relative, '..' ) !== false ) { return null; }
    $base = wp_normalize_path( RLT_PLUGIN_DIR );
    $full = wp_normalize_path( $base . $relative );
    if ( strpos( $full, $base ) !== 0 ) { return null; }
    return $full;
}

function rlt_deploy_write( WP_REST_Request $request ) {
    $body = $request->get_json_params();
    if ( empty( $body ) ) { $body = $request->get_params(); }

    $path     = isset( $body['path'] )     ? (string) $body['path']     : '';
    $content  = isset( $body['content'] )  ? (string) $body['content']  : '';
    $encoding = isset( $body['encoding'] ) ? (string) $body['encoding'] : 'utf8';

    $full = rlt_deploy_resolve_path( $path );
    if ( ! $full ) {
        return new WP_Error( 'rlt_bad_path', 'Path inválido', [ 'status' => 400 ] );
    }
    if ( $encoding === 'base64' ) {
        $content = base64_decode( $content, true );
        if ( $content === false ) {
            return new WP_Error( 'rlt_bad_b64', 'Base64 inválido', [ 'status' => 400 ] );
        }
    }

    wp_mkdir_p( dirname( $full ) );
    $bytes = file_put_contents( $full, $content );
    if ( $bytes === false ) {
        return new WP_Error( 'rlt_write_fail', 'No se pudo escribir', [ 'status' => 500 ] );
    }

    // Si es CSS/JS/PHP, bump opciones de cache (opcional)
    return rest_ensure_response( [
        'ok'    => true,
        'path'  => $path,
        'bytes' => $bytes,
        'md5'   => md5_file( $full ),
    ] );
}

function rlt_deploy_read( WP_REST_Request $request ) {
    $path = (string) $request->get_param( 'path' );
    $full = rlt_deploy_resolve_path( $path );
    if ( ! $full || ! file_exists( $full ) ) {
        return new WP_Error( 'rlt_not_found', 'Archivo no encontrado', [ 'status' => 404 ] );
    }
    return rest_ensure_response( [
        'ok'      => true,
        'path'    => $path,
        'content' => file_get_contents( $full ),
        'size'    => filesize( $full ),
        'md5'     => md5_file( $full ),
    ] );
}

function rlt_deploy_list( WP_REST_Request $request ) {
    $iter = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator( RLT_PLUGIN_DIR, RecursiveDirectoryIterator::SKIP_DOTS ),
        RecursiveIteratorIterator::SELF_FIRST
    );
    $base = wp_normalize_path( RLT_PLUGIN_DIR );
    $items = [];
    foreach ( $iter as $file ) {
        $relative = ltrim( str_replace( $base, '', wp_normalize_path( $file->getPathname() ) ), '/' );
        $items[] = [
            'path' => $relative,
            'type' => $file->isDir() ? 'dir' : 'file',
            'size' => $file->isFile() ? $file->getSize() : null,
            'md5'  => $file->isFile() ? md5_file( $file->getPathname() ) : null,
        ];
    }
    return rest_ensure_response( [ 'ok' => true, 'plugin' => 'rio-lagartos-tours', 'version' => RLT_VERSION, 'items' => $items ] );
}

function rlt_deploy_delete( WP_REST_Request $request ) {
    $path = (string) $request->get_param( 'path' );
    $full = rlt_deploy_resolve_path( $path );
    if ( ! $full || ! file_exists( $full ) ) {
        return new WP_Error( 'rlt_not_found', 'No existe', [ 'status' => 404 ] );
    }
    // Solo permitir borrar archivos, no directorios (por seguridad)
    if ( is_dir( $full ) ) {
        return new WP_Error( 'rlt_is_dir', 'No se pueden borrar directorios', [ 'status' => 400 ] );
    }
    unlink( $full );
    return rest_ensure_response( [ 'ok' => true, 'deleted' => $path ] );
}
add_action( 'rest_api_init', 'rlt_register_rest_routes' );

function rlt_handle_lead( WP_REST_Request $request ) {
    $data = [
        'tour_id'    => $request->get_param( 'tour_id' ),
        'group_size' => (int) $request->get_param( 'group_size' ),
        'language'   => $request->get_param( 'language' ),
        'currency'   => $request->get_param( 'currency' ),
        'intent'     => $request->get_param( 'intent' ),
        'name'       => $request->get_param( 'name' ),
        'email'      => $request->get_param( 'email' ),
        'phone'      => $request->get_param( 'phone' ),
    ];

    // Los leads los gestiona WaCta CRM. Solo disparamos el action y él los persiste.
    if ( rlt_is_wacta_active() ) {
        do_action( 'wacta_lead_saved', [
            'name'   => $data['name'],
            'email'  => $data['email'],
            'phone'  => $data['phone'],
            'source' => 'rlt-landing-' . $data['intent'],
            'meta'   => [
                'tour'       => $data['tour_id'],
                'group_size' => $data['group_size'],
                'language'   => $data['language'],
                'currency'   => $data['currency'],
            ],
        ] );
        return rest_ensure_response( [ 'ok' => true, 'crm' => 'wacta' ] );
    }

    // Si WaCta CRM no está activo, devolvemos OK pero avisamos en respuesta.
    // El frontend ya redirige a WhatsApp con los datos pre-llenados, así que
    // ningún lead se pierde — solo no se persiste en CRM.
    return rest_ensure_response( [
        'ok'      => true,
        'crm'     => null,
        'warning' => 'WaCta CRM no está activo. El lead se procesará vía WhatsApp pero no se almacenará.',
    ] );
}

