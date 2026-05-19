<?php
/**
 * Reseñas combinadas (Google + TripAdvisor).
 *
 * Las reseñas se cargan estáticamente aquí. Si más adelante deseas conectarlas
 * a las APIs reales, filtra `rlt_testimonials` desde tu plugin/tema.
 *
 * @package RioLagartosTours
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * URLs y stats agregados de las plataformas.
 * EDITA estos valores para que apunten a TUS perfiles reales.
 */
function rlt_get_reviews_meta(): array {
    $s = class_exists( 'RLT_Settings' ) ? RLT_Settings::all() : [];

    return apply_filters( 'rlt_reviews_meta', [
        'rating'             => (float) ( $s['reviews_rating']        ?? 5.0 ),
        'business_name'      => (string) ( $s['reviews_business_name'] ?? 'Rio Lagartos Experiences By Jorge N.' ),
        'logo'               => (string) ( $s['reviews_logo']          ?? '' ),

        'tripadvisor_count'  => (int)    ( $s['tripadvisor_count']     ?? 238 ),
        'tripadvisor_label'  => (string) ( $s['tripadvisor_label']     ?? 'EXCELLENT' ),
        'tripadvisor_url'    => (string) ( $s['tripadvisor_url']       ?? '' ),
        'tripadvisor_write'  => (string) ( $s['tripadvisor_write']     ?? '' ),

        'google_count'       => (int)    ( $s['google_count']          ?? 28 ),
        'google_url'         => (string) ( $s['google_url']            ?? '' ),
        'google_write'       => (string) ( $s['google_write']          ?? '' ),
    ] );
}

/**
 * Catálogo de reseñas (mostradas en el carrusel unificado).
 * Mezcla Google + TripAdvisor en el mismo array — cada item declara su `source`.
 */
function rlt_get_testimonials(): array {
    return apply_filters( 'rlt_testimonials', [
        // ───── TripAdvisor ─────
        [
            'source'  => 'tripadvisor',
            'name'    => 'Roving692895',
            'avatar'  => '',
            'avatar_color' => '#caa55d',
            'date'    => '9 months ago',
            'rating'  => 5,
            'title'   => [
                'es' => 'Día inolvidable en Río Lagartos',
                'en' => 'Unforgettable day in Río Lagartos',
            ],
            'text'    => [
                'es' => 'Excelente atención por parte de Jorge, es un conocedor del lugar y nos llevó a los mejores rincones de la ría. Un día perfecto en familia.',
                'en' => 'Excellent service from Jorge, he knows the area and took us to the best spots in the lagoon. A perfect family day.',
            ],
            'url'     => 'https://www.tripadvisor.com/Attraction_Review-Rio-Lagartos-Experiences',
        ],
        [
            'source'  => 'tripadvisor',
            'name'    => 'Robbe Deschee...',
            'avatar'  => '',
            'avatar_color' => '#5b8cab',
            'date'    => '10 months ago',
            'rating'  => 5,
            'title'   => [
                'es' => 'Increíble experiencia con Jorge',
                'en' => 'Amazing experience with Jorge',
            ],
            'text'    => [
                'es' => 'Tuvimos un viaje en barco absolutamente increíble hoy. Jorge fue muy profesional y amable. ¡Altamente recomendado!',
                'en' => 'We had an absolutely amazing boat trip today. Jorge was very professional and kind. Highly recommended!',
            ],
            'url'     => 'https://www.tripadvisor.com/Attraction_Review-Rio-Lagartos-Experiences',
        ],
        [
            'source'  => 'tripadvisor',
            'name'    => 'Coastal2705428...',
            'avatar'  => '',
            'avatar_color' => '#e07a5f',
            'date'    => '10 months ago',
            'rating'  => 5,
            'title'   => [
                'es' => 'Guía turístico increíble',
                'en' => 'Incredible tour guide',
            ],
            'text'    => [
                'es' => 'Jorge era un guía turístico increíble. Muy informativo y amable. El tour fue genial — mostró una gran cantidad de fauna local.',
                'en' => 'Jorge was an incredible tour guide. Very informative and kind. Great tour — showed us tons of local wildlife.',
            ],
            'url'     => 'https://www.tripadvisor.com/Attraction_Review-Rio-Lagartos-Experiences',
        ],

        // ───── Google ─────
        [
            'source'  => 'google',
            'name'    => 'Clément Bascoul',
            'avatar'  => '', // C inicial generada por CSS
            'avatar_color' => '#a78bfa',
            'date'    => '1 year ago',
            'rating'  => 5,
            'title'   => [
                'es' => 'Súper experiencia',
                'en' => 'Super experience',
            ],
            'text'    => [
                'es' => 'Súper experiencia. Vimos un cocodrilo, el atardecer, montones de aves y nos hicieron una mascarilla de arcilla. El guía fue excelente.',
                'en' => 'Super experience. We saw a crocodile, the sunset, lots of birds and they made us a clay mask. The guide was excellent.',
            ],
            'url'     => 'https://www.google.com/maps/place/Rio+Lagartos+Experiences+By+Jorge+N',
        ],
        [
            'source'  => 'google',
            'name'    => 'Bene Dikt',
            'avatar'  => '',
            'avatar_color' => '#94a3b8',
            'date'    => '1 year ago',
            'rating'  => 5,
            'title'   => [
                'es' => 'Tour con Ricardo',
                'en' => 'Tour with Ricardo',
            ],
            'text'    => [
                'es' => 'Hicimos un tour de tres horas con Ricardo. Fue muy amable y conocedor, con mucha paciencia. ¡Recomendadísimo!',
                'en' => 'We took a three-hour tour with Ricardo. Very nice and knowledgeable guide with a lot of patience. Highly recommended!',
            ],
            'url'     => 'https://www.google.com/maps/place/Rio+Lagartos+Experiences+By+Jorge+N',
        ],
        [
            'source'  => 'google',
            'name'    => 'Arthur Hierz',
            'avatar'  => '',
            'avatar_color' => '#888c18',
            'date'    => '1 year ago',
            'rating'  => 5,
            'title'   => [
                'es' => 'Súper acogida, Jorge es genial',
                'en' => 'Great welcome, Jorge is awesome',
            ],
            'text'    => [
                'es' => 'Súper bien recibidos. Jorge es muy simpático y apasionado por su región. Los tours en barco fueron magníficos.',
                'en' => 'Wonderful welcome. Jorge is super friendly and passionate about his region. The boat tours were magnificent.',
            ],
            'url'     => 'https://www.google.com/maps/place/Rio+Lagartos+Experiences+By+Jorge+N',
        ],
    ] );
}
