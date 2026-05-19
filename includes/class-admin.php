<?php
/**
 * Admin panel del plugin Río Lagartos Tours.
 * Diseño inspirado en USE theme + PaTo Translate.
 *
 * @package RioLagartosTours
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class RLT_Admin {

    public static function init(): void {
        add_action( 'admin_menu',            [ __CLASS__, 'register_menus' ] );
        add_action( 'admin_init',            [ __CLASS__, 'handle_save' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue' ] );
    }

    /**
     * Devuelve el icono para el menú admin.
     * Prefiere el site icon (favicon configurado en Ajustes → General).
     * Si no hay, fallback a SVG palmtree estilo USE theme.
     */
    public static function menu_icon(): string {
        if ( function_exists( 'get_site_icon_url' ) ) {
            $icon = get_site_icon_url( 64 );
            if ( $icon ) { return $icon; }
        }
        // Fallback: SVG inline (palmera USE theme) — codificado como data URI.
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="black"><path d="M12 2C8 2 6 5 6 5s2-1 4-1c1 0 2 .3 3 1-3 1-5 4-5 4s2-1 4-1c2 0 3 1 3 1l-2 13h2l2-13s1 1 3 1c2 0 4 1 4 1s-2-3-5-4c1-.7 2-1 3-1 2 0 4 1 4 1S20 2 16 2c-2 0-3 1-3 1s-1-1-1 0z"/></svg>';
        return 'data:image/svg+xml;base64,' . base64_encode( $svg );
    }

    public static function register_menus(): void {
        $hook = add_menu_page(
            'Río Lagartos Tours',
            'Río Tours',
            'manage_options',
            'rlt-settings',
            [ __CLASS__, 'render_settings_page' ],
            self::menu_icon(),
            58
        );

        add_submenu_page(
            'rlt-settings',
            'Configuración',
            __( 'Configuración', 'rio-lagartos-tours' ),
            'manage_options',
            'rlt-settings',
            [ __CLASS__, 'render_settings_page' ]
        );

        add_submenu_page(
            'rlt-settings',
            'Shortcodes',
            __( 'Shortcodes', 'rio-lagartos-tours' ),
            'manage_options',
            'rlt-shortcodes',
            [ __CLASS__, 'render_shortcodes_page' ]
        );
    }

    public static function enqueue( $hook ): void {
        // El CSS del menú se aplica en todas las pantallas admin (para el icono).
        add_action( 'admin_head', [ __CLASS__, 'inline_menu_icon_css' ] );

        if ( strpos( (string) $hook, 'rlt-' ) === false && strpos( (string) $hook, 'rio-lagartos' ) === false ) {
            return;
        }
        wp_enqueue_style(
            'rlt-admin',
            RLT_PLUGIN_URL . 'assets/css/admin.css',
            [ 'wp-admin' ], // dependencia: garantiza que cargue DESPUÉS del CSS de admin de WP
            RLT_VERSION
        );
        wp_enqueue_script(
            'rlt-admin',
            RLT_PLUGIN_URL . 'assets/js/admin.js',
            [],
            RLT_VERSION,
            true
        );

        // CSS crítico de switches inline al final del head (máxima prioridad por orden).
        add_action( 'admin_print_footer_scripts', [ __CLASS__, 'inline_switch_css' ], 1 );
        add_action( 'admin_head', [ __CLASS__, 'inline_switch_css' ], 999 );
    }

    /**
     * Inyecta el CSS de switches inline para que tenga máxima prioridad
     * sobre cualquier reset de WordPress admin.
     */
    public static function inline_switch_css(): void {
        static $printed = false;
        if ( $printed ) { return; }
        $printed = true;
        ?>
<style id="rlt-switch-css">
.rlt-wrap .rlt-switch{display:inline-flex !important;align-items:center !important;gap:12px !important;cursor:pointer !important;user-select:none !important;position:relative !important;padding:0 !important;margin:0 !important;line-height:1 !important;background:transparent !important;border:0 !important;width:auto !important;height:auto !important;min-width:0 !important;min-height:0 !important;max-width:none !important;max-height:none !important}
.rlt-wrap .rlt-switch input[type="checkbox"]{position:absolute !important;width:1px !important;height:1px !important;padding:0 !important;margin:0 !important;border:0 !important;overflow:hidden !important;white-space:nowrap !important;clip:rect(0 0 0 0) !important;clip-path:inset(50%) !important;-webkit-appearance:none !important;appearance:none !important;background:transparent !important;box-shadow:none !important;opacity:0 !important;pointer-events:none !important;min-width:0 !important;min-height:0 !important;max-width:0 !important;max-height:0 !important;float:none !important;display:block !important}
.rlt-wrap .rlt-switch input[type="checkbox"]::before,.rlt-wrap .rlt-switch input[type="checkbox"]::after{display:none !important;content:none !important;background:none !important}
.rlt-wrap .rlt-switch .rlt-switch__track{display:inline-block !important;position:relative !important;width:44px !important;height:24px !important;min-width:44px !important;min-height:24px !important;max-width:44px !important;max-height:24px !important;background:rgba(11,32,20,.28) !important;border-radius:999px !important;border:0 !important;transition:background .25s ease !important;flex-shrink:0 !important;flex-grow:0 !important;vertical-align:middle !important;margin:0 !important;padding:0 !important;box-sizing:border-box !important;pointer-events:auto !important;overflow:visible !important;clip:auto !important;clip-path:none !important;opacity:1 !important}
.rlt-wrap .rlt-switch .rlt-switch__track::after{content:"" !important;position:absolute !important;top:3px !important;left:3px !important;width:18px !important;height:18px !important;background:#fff !important;border-radius:50% !important;transition:transform .3s cubic-bezier(.34,1.56,.64,1) !important;box-shadow:0 2px 6px rgba(0,0,0,.25) !important;transform:translateX(0) !important;border:0 !important;margin:0 !important;padding:0 !important}
.rlt-wrap .rlt-switch input[type="checkbox"]:checked+.rlt-switch__track{background:#888c18 !important}
.rlt-wrap .rlt-switch input[type="checkbox"]:checked+.rlt-switch__track::after{transform:translateX(20px) !important}
.rlt-wrap .rlt-switch .rlt-switch__label{font-size:14px !important;font-weight:600 !important;color:#0b2014 !important;line-height:1.3 !important;display:inline-block !important;vertical-align:middle !important;white-space:normal !important;overflow:visible !important;text-overflow:clip !important;flex:0 1 auto !important}
.rlt-wrap .rlt-toggles li{padding:14px 16px !important;background:#fbf8f2 !important;border-radius:10px !important;border:1px solid rgba(11,32,20,.1) !important;list-style:none !important}
</style>
        <?php
    }

    /**
     * Suaviza el favicon en el menú admin: redondea, da tamaño consistente
     * y respeta el color activo del item (sin tintar el favicon original).
     */
    public static function inline_menu_icon_css(): void {
        ?>
        <style id="rlt-menu-icon-css">
          #adminmenu #toplevel_page_rlt-settings .wp-menu-image img {
            width: 20px;
            height: 20px;
            border-radius: 4px;
            padding: 0;
            opacity: 1;
            object-fit: cover;
            filter: none;
          }
          #adminmenu #toplevel_page_rlt-settings.current .wp-menu-image img,
          #adminmenu #toplevel_page_rlt-settings:hover .wp-menu-image img {
            box-shadow: 0 0 0 2px rgba(255, 255, 255, .15);
          }
        </style>
        <?php
    }

    public static function handle_save(): void {
        if ( ! isset( $_POST['rlt_save_settings'] ) ) { return; }
        if ( ! current_user_can( 'manage_options' ) ) { return; }
        check_admin_referer( 'rlt_save_settings', 'rlt_nonce' );

        $raw = $_POST['rlt'] ?? [];
        if ( ! is_array( $raw ) ) { $raw = []; }

        RLT_Settings::save( wp_unslash( $raw ) );

        add_settings_error(
            'rlt-settings',
            'rlt-saved',
            __( 'Cambios guardados correctamente.', 'rio-lagartos-tours' ),
            'updated'
        );
        set_transient( 'rlt_admin_notice', 'saved', 30 );

        wp_safe_redirect( add_query_arg( [ 'page' => 'rlt-settings', 'tab' => sanitize_key( $_POST['active_tab'] ?? 'general' ), 'updated' => '1' ], admin_url( 'admin.php' ) ) );
        exit;
    }

    // ─────────────────────────────────────────────────────────
    //  RENDER: SETTINGS
    // ─────────────────────────────────────────────────────────
    public static function render_settings_page(): void {
        $s = RLT_Settings::all();
        $active_tab = sanitize_key( $_GET['tab'] ?? 'general' );
        $valid_tabs = [ 'general', 'reservas', 'reseñas', 'visual', 'seo' ];
        if ( ! in_array( $active_tab, $valid_tabs, true ) ) { $active_tab = 'general'; }

        $use_theme_active = rlt_is_use_theme();
        $wacta_active     = rlt_is_wacta_active();
        $front_page_id    = (int) get_option( 'page_on_front' );
        $front_page_name  = $front_page_id ? get_the_title( $front_page_id ) : '—';
        $show_on_front    = get_option( 'show_on_front' ); // 'page' o 'posts'

        ?>
        <div class="wrap rlt-wrap">

          <!-- Header -->
          <header class="rlt-hero">
            <div class="rlt-hero__left">
              <div class="rlt-hero__brand">
                <svg viewBox="0 0 32 32" width="36" height="36" aria-hidden="true">
                  <circle cx="16" cy="16" r="15" fill="#535925"/>
                  <path d="M9 20c2-3 4-4 7-4s5 1 7 4" fill="none" stroke="#caa55d" stroke-width="2" stroke-linecap="round"/>
                  <circle cx="16" cy="12" r="3" fill="#8bbbd9"/>
                </svg>
                <div>
                  <h1>Río Lagartos Tours</h1>
                  <p>Landing Premium · <span class="rlt-v">v<?php echo esc_html( RLT_VERSION ); ?></span></p>
                </div>
              </div>
            </div>

            <div class="rlt-hero__right">
              <span class="rlt-chip <?php echo $use_theme_active ? 'is-on' : 'is-off'; ?>" title="USE theme">
                <span class="rlt-chip__dot"></span> USE theme
              </span>
              <span class="rlt-chip <?php echo $wacta_active ? 'is-on' : 'is-off'; ?>" title="WaCta">
                <span class="rlt-chip__dot"></span> WaCta
              </span>
              <span class="rlt-chip is-info" title="Home actual">
                <span class="rlt-chip__dot"></span> Home: <?php echo esc_html( $front_page_name ); ?>
              </span>
            </div>
          </header>

          <?php settings_errors( 'rlt-settings' ); ?>

          <?php if ( ! $wacta_active ) : ?>
            <div class="rlt-alert rlt-alert--warn">
              <strong>⚠ WaCta CRM no detectado.</strong>
              Los leads de reserva se gestionan en <strong>WaCta CRM</strong>, no en este plugin. Sin WaCta activo, los visitantes seguirán pudiendo reservar (se redirigen a WhatsApp con los datos pre-llenados), pero no quedará registro en tu CRM.
              <a href="<?php echo esc_url( admin_url( 'plugin-install.php?s=wacta&tab=search&type=term' ) ); ?>">Instalar / activar WaCta</a>
            </div>
          <?php endif; ?>

          <form method="post" class="rlt-form" action="">
            <?php wp_nonce_field( 'rlt_save_settings', 'rlt_nonce' ); ?>
            <input type="hidden" name="active_tab" value="<?php echo esc_attr( $active_tab ); ?>" id="rlt-active-tab">

            <div class="rlt-layout">

              <!-- Sidebar tabs -->
              <nav class="rlt-tabs" role="tablist" aria-label="Configuración">
                <button type="button" class="rlt-tab<?php echo $active_tab === 'general' ? ' is-active' : ''; ?>" data-tab="general" role="tab">
                  <span class="rlt-tab__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                  </span>
                  <span>General</span>
                </button>
                <button type="button" class="rlt-tab<?php echo $active_tab === 'reservas' ? ' is-active' : ''; ?>" data-tab="reservas" role="tab">
                  <span class="rlt-tab__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  </span>
                  <span>Reservas & pagos</span>
                </button>
                <button type="button" class="rlt-tab<?php echo $active_tab === 'reseñas' ? ' is-active' : ''; ?>" data-tab="reseñas" role="tab">
                  <span class="rlt-tab__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15 8 22 9 17 14 18 21 12 18 6 21 7 14 2 9 9 8 12 2"/></svg>
                  </span>
                  <span>Reseñas</span>
                </button>
                <button type="button" class="rlt-tab<?php echo $active_tab === 'visual' ? ' is-active' : ''; ?>" data-tab="visual" role="tab">
                  <span class="rlt-tab__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12h20M12 2v20"/></svg>
                  </span>
                  <span>Secciones visibles</span>
                </button>
                <button type="button" class="rlt-tab<?php echo $active_tab === 'seo' ? ' is-active' : ''; ?>" data-tab="seo" role="tab">
                  <span class="rlt-tab__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                  </span>
                  <span>SEO</span>
                </button>
              </nav>

              <!-- Panels -->
              <div class="rlt-panels">

                <!-- ─────────── GENERAL ─────────── -->
                <section class="rlt-panel<?php echo $active_tab === 'general' ? ' is-active' : ''; ?>" data-panel="general">
                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Usar landing como Página de Inicio</h2>
                      <p>Si activas esto, la landing aparecerá automáticamente en tu home actual <strong><?php echo esc_html( $front_page_name ); ?></strong>, sin importar lo que esté seleccionado en <em>Ajustes → Lectura</em>. La metadata SEO ya configurada con USE theme se conserva intacta.</p>
                    </header>

                    <div class="rlt-row">
                      <label class="rlt-switch">
                        <input type="checkbox" name="rlt[use_as_home]" value="1" <?php checked( $s['use_as_home'], 1 ); ?>>
                        <span class="rlt-switch__track"></span>
                        <span class="rlt-switch__label">Activar landing en la home</span>
                      </label>
                    </div>

                    <div class="rlt-row">
                      <label>Modo de inserción</label>
                      <div class="rlt-radio-group">
                        <label class="rlt-radio">
                          <input type="radio" name="rlt[home_replace_mode]" value="append" <?php checked( $s['home_replace_mode'], 'append' ); ?>>
                          <span>
                            <strong>Anteponer</strong>
                            <small>La landing se muestra arriba. El contenido actual de la home queda debajo (recomendado para conservar copy SEO).</small>
                          </span>
                        </label>
                        <label class="rlt-radio">
                          <input type="radio" name="rlt[home_replace_mode]" value="replace" <?php checked( $s['home_replace_mode'], 'replace' ); ?>>
                          <span>
                            <strong>Reemplazar (takeover total)</strong>
                            <small>La landing ocupa toda la página y <strong>oculta el header y footer del tema</strong>. El contenido original queda en el DOM (invisible) para conservar SEO. Úsalo si quieres que la landing controle 100% la presentación.</small>
                          </span>
                        </label>
                      </div>
                    </div>

                    <?php if ( $show_on_front !== 'page' ) : ?>
                      <div class="rlt-alert">
                        ⚠️ Tu sitio está configurado para mostrar <strong>las últimas entradas</strong> como home, no una página estática. Para que el toggle funcione, ve a <a href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>">Ajustes → Lectura</a> y selecciona <em>"Una página estática"</em>.
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Insertar la landing en cualquier página</h2>
                      <p>Si prefieres no usarla como home, puedes insertar el shortcode en cualquier página o entrada.</p>
                    </header>
                    <div class="rlt-shortcode">
                      <code>[rio_lagartos_landing]</code>
                      <button type="button" class="rlt-copy" data-copy="[rio_lagartos_landing]">Copiar</button>
                    </div>
                    <p class="rlt-help">Atributos opcionales: <code>show_hero</code>, <code>show_blog</code>, <code>show_gallery</code> (true/false).</p>
                  </div>
                </section>

                <!-- ─────────── RESERVAS ─────────── -->
                <section class="rlt-panel<?php echo $active_tab === 'reservas' ? ' is-active' : ''; ?>" data-panel="reservas">
                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Contacto & WhatsApp</h2>
                    </header>
                    <div class="rlt-row">
                      <label for="rlt-whatsapp">Número de WhatsApp <small>(con código de país, sin signos)</small></label>
                      <input type="text" id="rlt-whatsapp" name="rlt[whatsapp]" value="<?php echo esc_attr( $s['whatsapp'] ); ?>" placeholder="5219861123035">
                    </div>
                  </div>

                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Reglas de reserva</h2>
                    </header>
                    <div class="rlt-grid">
                      <div class="rlt-row">
                        <label for="rlt-deposit">Depósito de reserva (MXN)</label>
                        <input type="number" id="rlt-deposit" name="rlt[reservation_mxn]" value="<?php echo esc_attr( $s['reservation_mxn'] ); ?>" min="0">
                      </div>
                      <div class="rlt-row">
                        <label for="rlt-max">Máximo de personas por reserva</label>
                        <input type="number" id="rlt-max" name="rlt[max_group_size]" value="<?php echo esc_attr( $s['max_group_size'] ); ?>" min="1" max="10">
                      </div>
                      <div class="rlt-row">
                        <label for="rlt-margin">Margen de cambio <small>(0.97 = 3% a favor)</small></label>
                        <input type="number" id="rlt-margin" step="0.01" name="rlt[currency_margin]" value="<?php echo esc_attr( $s['currency_margin'] ); ?>" min="0.5" max="1.5">
                      </div>
                    </div>
                  </div>

                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Métodos de pago</h2>
                      <p>Activa los que quieras ofrecer y configura sus links.</p>
                    </header>

                    <div class="rlt-row rlt-row--inline">
                      <label class="rlt-switch">
                        <input type="checkbox" name="rlt[enable_mp]" value="1" <?php checked( $s['enable_mp'], 1 ); ?>>
                        <span class="rlt-switch__track"></span>
                        <span class="rlt-switch__label">Mercado Pago</span>
                      </label>
                    </div>
                    <div class="rlt-row">
                      <label for="rlt-mp">Link de pago Mercado Pago</label>
                      <input type="url" id="rlt-mp" name="rlt[mp_reserve_link]" value="<?php echo esc_attr( $s['mp_reserve_link'] ); ?>" placeholder="https://mpago.la/XXXXXXX">
                      <p class="rlt-help">Genera tu link en Mercado Pago → Cobros → Link de pago.</p>
                    </div>

                    <hr class="rlt-divider">

                    <div class="rlt-row rlt-row--inline">
                      <label class="rlt-switch">
                        <input type="checkbox" name="rlt[enable_stripe]" value="1" <?php checked( $s['enable_stripe'], 1 ); ?>>
                        <span class="rlt-switch__track"></span>
                        <span class="rlt-switch__label">Stripe</span>
                      </label>
                    </div>
                    <div class="rlt-row">
                      <label for="rlt-stripe">Link de Stripe Checkout <small>(opcional, si está vacío usa WhatsApp como fallback)</small></label>
                      <input type="url" id="rlt-stripe" name="rlt[stripe_link]" value="<?php echo esc_attr( $s['stripe_link'] ); ?>" placeholder="https://buy.stripe.com/XXXXXX">
                    </div>

                    <hr class="rlt-divider">

                    <div class="rlt-row rlt-row--inline">
                      <label class="rlt-switch">
                        <input type="checkbox" name="rlt[enable_wa_pay]" value="1" <?php checked( $s['enable_wa_pay'], 1 ); ?>>
                        <span class="rlt-switch__track"></span>
                        <span class="rlt-switch__label">Coordinar por WhatsApp</span>
                      </label>
                      <p class="rlt-help">Usa el número configurado arriba. Si WaCta está activo, también abre el widget.</p>
                    </div>
                  </div>
                </section>

                <!-- ─────────── RESEÑAS ─────────── -->
                <section class="rlt-panel<?php echo $active_tab === 'reseñas' ? ' is-active' : ''; ?>" data-panel="reseñas">
                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Datos generales del negocio</h2>
                    </header>
                    <div class="rlt-grid">
                      <div class="rlt-row">
                        <label for="rlt-biz">Nombre comercial</label>
                        <input type="text" id="rlt-biz" name="rlt[reviews_business_name]" value="<?php echo esc_attr( $s['reviews_business_name'] ); ?>">
                      </div>
                      <div class="rlt-row">
                        <label for="rlt-rating">Calificación promedio</label>
                        <input type="number" id="rlt-rating" step="0.1" name="rlt[reviews_rating]" value="<?php echo esc_attr( $s['reviews_rating'] ); ?>" min="0" max="5">
                      </div>
                    </div>
                  </div>

                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Tripadvisor</h2>
                    </header>
                    <div class="rlt-grid">
                      <div class="rlt-row">
                        <label for="rlt-ta-count">Total de reseñas</label>
                        <input type="number" id="rlt-ta-count" name="rlt[tripadvisor_count]" value="<?php echo esc_attr( $s['tripadvisor_count'] ); ?>" min="0">
                      </div>
                      <div class="rlt-row">
                        <label for="rlt-ta-label">Etiqueta</label>
                        <input type="text" id="rlt-ta-label" name="rlt[tripadvisor_label]" value="<?php echo esc_attr( $s['tripadvisor_label'] ); ?>" placeholder="EXCELLENT">
                      </div>
                    </div>
                    <div class="rlt-row">
                      <label for="rlt-ta-url">URL del perfil</label>
                      <input type="url" id="rlt-ta-url" name="rlt[tripadvisor_url]" value="<?php echo esc_attr( $s['tripadvisor_url'] ); ?>">
                    </div>
                    <div class="rlt-row">
                      <label for="rlt-ta-write">URL para "Escribir reseña"</label>
                      <input type="url" id="rlt-ta-write" name="rlt[tripadvisor_write]" value="<?php echo esc_attr( $s['tripadvisor_write'] ); ?>" placeholder="https://www.tripadvisor.com/UserReview?d=XXXXX">
                      <p class="rlt-help">Encuéntrala en tu perfil de TripAdvisor → botón "Escribir una reseña" → copia la URL.</p>
                    </div>
                  </div>

                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Google</h2>
                    </header>
                    <div class="rlt-grid">
                      <div class="rlt-row">
                        <label for="rlt-g-count">Total de reseñas</label>
                        <input type="number" id="rlt-g-count" name="rlt[google_count]" value="<?php echo esc_attr( $s['google_count'] ); ?>" min="0">
                      </div>
                      <div class="rlt-row">
                        <label for="rlt-g-pid">Place ID <small>(opcional, genera el link automáticamente)</small></label>
                        <input type="text" id="rlt-g-pid" name="rlt[google_place_id]" value="<?php echo esc_attr( $s['google_place_id'] ); ?>" placeholder="ChIJN1t_tDeuEmsRUsoyG83frY4">
                      </div>
                    </div>
                    <div class="rlt-row">
                      <label for="rlt-g-url">URL del perfil de Google Maps</label>
                      <input type="url" id="rlt-g-url" name="rlt[google_url]" value="<?php echo esc_attr( $s['google_url'] ); ?>">
                    </div>
                    <div class="rlt-row">
                      <label for="rlt-g-write">URL para "Escribir reseña" (manual)</label>
                      <input type="url" id="rlt-g-write" name="rlt[google_write]" value="<?php echo esc_attr( $s['google_write'] ); ?>" placeholder="https://search.google.com/local/writereview?placeid=...">
                      <p class="rlt-help">Si dejas el Place ID arriba, esta URL se rellena sola.</p>
                    </div>
                  </div>

                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Visibilidad</h2>
                    </header>
                    <div class="rlt-row">
                      <label class="rlt-switch">
                        <input type="checkbox" name="rlt[enable_reviews]" value="1" <?php checked( $s['enable_reviews'], 1 ); ?>>
                        <span class="rlt-switch__track"></span>
                        <span class="rlt-switch__label">Mostrar sección de reseñas en la landing</span>
                      </label>
                    </div>
                  </div>
                </section>

                <!-- ─────────── VISUAL ─────────── -->
                <section class="rlt-panel<?php echo $active_tab === 'visual' ? ' is-active' : ''; ?>" data-panel="visual">
                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Secciones visibles</h2>
                      <p>Activa o desactiva cualquier bloque de la landing.</p>
                    </header>

                    <ul class="rlt-toggles">
                      <li>
                        <label class="rlt-switch">
                          <input type="checkbox" name="rlt[enable_marquee]" value="1" <?php checked( $s['enable_marquee'], 1 ); ?>>
                          <span class="rlt-switch__track"></span>
                          <span class="rlt-switch__label">Cinta animada (marquee)</span>
                        </label>
                      </li>
                      <li>
                        <label class="rlt-switch">
                          <input type="checkbox" name="rlt[enable_guide]" value="1" <?php checked( $s['enable_guide'], 1 ); ?>>
                          <span class="rlt-switch__track"></span>
                          <span class="rlt-switch__label">Conoce a Jorge</span>
                        </label>
                      </li>
                      <li>
                        <label class="rlt-switch">
                          <input type="checkbox" name="rlt[enable_reviews]" value="1" <?php checked( $s['enable_reviews'], 1 ); ?>>
                          <span class="rlt-switch__track"></span>
                          <span class="rlt-switch__label">Testimonios (Google + TripAdvisor)</span>
                        </label>
                      </li>
                      <li>
                        <label class="rlt-switch">
                          <input type="checkbox" name="rlt[enable_gallery]" value="1" <?php checked( $s['enable_gallery'], 1 ); ?>>
                          <span class="rlt-switch__track"></span>
                          <span class="rlt-switch__label">Galería bento</span>
                        </label>
                      </li>
                      <li>
                        <label class="rlt-switch">
                          <input type="checkbox" name="rlt[enable_blog]" value="1" <?php checked( $s['enable_blog'], 1 ); ?>>
                          <span class="rlt-switch__track"></span>
                          <span class="rlt-switch__label">Bloque Blog ("¿Qué hacer en Río Lagartos?")</span>
                        </label>
                      </li>
                      <li>
                        <label class="rlt-switch">
                          <input type="checkbox" name="rlt[enable_map]" value="1" <?php checked( $s['enable_map'], 1 ); ?>>
                          <span class="rlt-switch__track"></span>
                          <span class="rlt-switch__label">Mapa</span>
                        </label>
                      </li>
                    </ul>
                  </div>

                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Mapa</h2>
                    </header>
                    <div class="rlt-row">
                      <label for="rlt-map-q">Texto de búsqueda en Google Maps</label>
                      <input type="text" id="rlt-map-q" name="rlt[map_query]" value="<?php echo esc_attr( $s['map_query'] ); ?>" placeholder="Rio Lagartos Yucatan">
                    </div>
                  </div>
                </section>

                <!-- ─────────── SEO ─────────── -->
                <section class="rlt-panel<?php echo $active_tab === 'seo' ? ' is-active' : ''; ?>" data-panel="seo">
                  <div class="rlt-card">
                    <header class="rlt-card__head">
                      <h2>Comportamiento SEO</h2>
                      <p>La landing nunca toca el <code>&lt;title&gt;</code>, meta description, canonical ni robots — esos los gestiona tu tema USE / Yoast / Rank Math. Lo único que añade es JSON-LD adicional (lista de tours) que <em>suma</em> al schema existente.</p>
                    </header>

                    <div class="rlt-row">
                      <label class="rlt-switch">
                        <input type="checkbox" name="rlt[seo_emit_jsonld]" value="1" <?php checked( $s['seo_emit_jsonld'], 1 ); ?>>
                        <span class="rlt-switch__track"></span>
                        <span class="rlt-switch__label">Emitir JSON-LD de tours (ItemList)</span>
                      </label>
                      <p class="rlt-help">Recomendado: ayuda a Google a indexar los tours individualmente. No colisiona con el schema Organization/LocalBusiness del tema.</p>
                    </div>

                    <div class="rlt-row">
                      <label class="rlt-switch">
                        <input type="checkbox" name="rlt[seo_respect_theme]" value="1" <?php checked( $s['seo_respect_theme'], 1 ); ?>>
                        <span class="rlt-switch__track"></span>
                        <span class="rlt-switch__label">Respetar SEO del tema USE</span>
                      </label>
                      <p class="rlt-help">Activado (recomendado): no se modifica nada del <code>&lt;head&gt;</code>. El título y meta de la home configurada en USE/Yoast se mantienen.</p>
                    </div>

                    <div class="rlt-alert rlt-alert--info">
                      💡 La landing añade contenido visual pero el SEO sigue declarado por la página. Esto significa que si configuras "Inicio" con USE theme y le pones título/meta description, esos siguen siendo los oficiales — la landing solo enriquece el cuerpo y añade datos estructurados de los tours.
                    </div>
                  </div>
                </section>

              </div>
            </div>

            <!-- Footer sticky -->
            <footer class="rlt-footer">
              <p class="rlt-footer__note">Los cambios se aplican inmediatamente en toda la landing.</p>
              <button type="submit" name="rlt_save_settings" class="rlt-btn rlt-btn--primary">
                Guardar cambios
              </button>
            </footer>
          </form>
        </div>
        <?php
    }

    // ─────────────────────────────────────────────────────────
    //  RENDER: SHORTCODES
    // ─────────────────────────────────────────────────────────
    public static function render_shortcodes_page(): void {
        $codes = [
            [ 'code' => '[rio_lagartos_landing]',                    'desc' => 'Landing completa (todas las secciones según configuración).' ],
            [ 'code' => '[rio_lagartos_landing show_blog="false"]',  'desc' => 'Landing sin el bloque de blog.' ],
            [ 'code' => '[rlt_button type="book"]',                  'desc' => 'Botón "Reservar" — abre el modal.' ],
            [ 'code' => '[rlt_button type="book" tour="flamencos" label="Reservar flamencos"]', 'desc' => 'Botón para reservar un tour específico (pre-selecciona el tour).' ],
            [ 'code' => '[rlt_button type="mp" label="Pagar reserva"]',    'desc' => 'Botón directo a Mercado Pago.' ],
            [ 'code' => '[rlt_button type="stripe" label="Stripe"]',       'desc' => 'Botón directo a Stripe Checkout (si está configurado).' ],
            [ 'code' => '[rlt_button type="whatsapp" text="Hola, quiero info"]', 'desc' => 'Botón WhatsApp con mensaje pre-llenado. Si WaCta está activo, abre el widget.' ],
            [ 'code' => '[rlt_button type="info" tour="cocodrilos-nocturno"]', 'desc' => 'Botón "Más info" que abre el chat con contexto del tour.' ],
            [ 'code' => '[rlt_reviews]',                              'desc' => 'Solo la sección de testimonios Google + Tripadvisor.' ],
            [ 'code' => '[rlt_tours filter="pesca"]',                 'desc' => 'Solo las tarjetas de tours filtradas por categoría (pesca/ecoturismo/all).' ],
        ];
        ?>
        <div class="wrap rlt-wrap">
          <header class="rlt-hero">
            <div class="rlt-hero__brand">
              <h1>Shortcodes disponibles</h1>
              <p>Usa estos códigos en cualquier página, entrada o widget de tu sitio. También funcionan dentro de Elementor / Gutenberg.</p>
            </div>
          </header>

          <div class="rlt-shortcodes-grid">
            <?php foreach ( $codes as $c ) : ?>
              <article class="rlt-card rlt-card--code">
                <code><?php echo esc_html( $c['code'] ); ?></code>
                <p><?php echo esc_html( $c['desc'] ); ?></p>
                <button type="button" class="rlt-copy" data-copy="<?php echo esc_attr( $c['code'] ); ?>">Copiar</button>
              </article>
            <?php endforeach; ?>
          </div>

          <div class="rlt-card">
            <header class="rlt-card__head">
              <h2>Atributos comunes de [rlt_button]</h2>
            </header>
            <table class="rlt-table">
              <thead><tr><th>Atributo</th><th>Valores</th><th>Descripción</th></tr></thead>
              <tbody>
                <tr><td><code>type</code></td><td>book · mp · stripe · whatsapp · info</td><td>Tipo de acción del botón.</td></tr>
                <tr><td><code>label</code></td><td>texto</td><td>Texto visible del botón.</td></tr>
                <tr><td><code>tour</code></td><td>id de tour</td><td>Asocia el botón a un tour específico (pre-selecciona en el modal o en el mensaje).</td></tr>
                <tr><td><code>text</code></td><td>texto</td><td>Mensaje pre-llenado para WhatsApp.</td></tr>
                <tr><td><code>style</code></td><td>primary · ghost · accent</td><td>Estilo visual del botón.</td></tr>
                <tr><td><code>size</code></td><td>sm · md · lg</td><td>Tamaño del botón.</td></tr>
              </tbody>
            </table>
          </div>
        </div>
        <?php
    }
}

RLT_Admin::init();
