=== Río Lagartos Tours — Landing Premium ===
Contributors: kanzansiodigital
Tags: landing-page, tours, río lagartos, ecoturismo, pesca, wacta, use-theme
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

Landing transaccional moderna para promocionar tours de pesca y ecoturismo en Río Lagartos.
Pensado para sinergia con USE theme (GSAP nativo) y WaCta (chat WhatsApp).

== Descripción ==

Plugin auto-contenido que añade un shortcode [rio_lagartos_landing] para insertar una
landing completa dentro de cualquier página de WordPress, conservando el header y footer
del tema.

Características clave:

* Hero cinematográfico con animación de texto (GSAP si está disponible, fallback nativo).
* Filtros pesca / ecoturismo con grid masonry y cards hover 3D.
* Sección sticky "Conoce a Jorge" con parallax suave.
* Sección de reserva con $500 MXN de apartado + resto en sitio.
* Modal de reserva con stepper de personas (máx 4), idioma, moneda.
* Conversión automática de divisas con tipo de cambio "a favor" (-3%).
* Integración nativa con WaCta vía `window.wacta.open()`.
* Botones de pago Mercado Pago, Stripe y WhatsApp.
* Lead capture vía REST /rlt/v1/lead → guarda en options + dispara wacta_lead_saved.
* JSON-LD ItemList de tours para SEO.
* Compatible con GTranslate / TranslatePress / Polylang / WPML.
* Mobile-first, prefers-reduced-motion respetado.

== Instalación ==

1. Sube la carpeta `rio-lagartos-tours/` a `/wp-content/plugins/`.
2. Activa el plugin desde el menú Plugins.
3. Crea una página nueva (ej. "Inicio").
4. Pega el shortcode: `[rio_lagartos_landing]`
5. (Opcional) En Ajustes > Lectura, selecciona esta página como página de inicio.

El plugin detecta automáticamente:
- USE theme (constante USE_THEME_VERSION) → reutiliza GSAP del tema.
- WaCta (constante WACTA_VERSION) → conecta los botones del chat.

== Personalización ==

Puedes filtrar el catálogo de tours desde tu functions.php:

    add_filter( 'rlt_tours', function( $tours ) {
        $tours[0]['price_mxn'] = 5000;
        return $tours;
    } );

O cambiar la configuración global:

    add_filter( 'rlt_config', function( $cfg ) {
        $cfg['whatsapp'] = '5219861234567';
        $cfg['mpReserveLink'] = 'https://mpago.la/MIenlace';
        return $cfg;
    } );

== Atributos del shortcode ==

* `show_hero`     (true/false, default true)
* `show_blog`     (true/false, default true)
* `show_gallery`  (true/false, default true)

Ejemplo: `[rio_lagartos_landing show_blog="false"]`

== Performance ==

* CSS crítico inline en <head> para LCP < 2.5s
* GSAP solo se carga si NO está presente en el tema USE
* Imágenes con loading="lazy" + decoding="async"
* Preconnect + preload de la imagen hero
* Layer `@layer rle` para encapsulación CSS

== Changelog ==

= 1.0.0 =
* Lanzamiento inicial.
