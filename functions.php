<?php

if (is_file(__DIR__.'/vendor/autoload_packages.php')) {
    require_once __DIR__.'/vendor/autoload_packages.php';
}

function tailpress(): TailPress\Framework\Theme
{
    return TailPress\Framework\Theme::instance()
        ->assets(fn($manager) => $manager
            ->withCompiler(new TailPress\Framework\Assets\ViteCompiler, fn($compiler) => $compiler
                ->registerAsset('resources/css/app.css')
                ->registerAsset('resources/js/app.js')
                ->editorStyleFile('resources/css/editor-style.css')
            )
            ->enqueueAssets()
        )
        ->features(fn($manager) => $manager->add(TailPress\Framework\Features\MenuOptions::class))
        ->menus(fn($manager) => $manager->add('primary', __( 'Primary Menu', 'animatek')))
        ->themeSupport(fn($manager) => $manager->add([
            'title-tag',
            'custom-logo',
            'post-thumbnails',
            'align-wide',
            'wp-block-styles',
            'responsive-embeds',
            'html5' => [
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
            ]
        ]));
}

tailpress();

require_once __DIR__ . '/inc/animatek-webp.php';
require_once __DIR__ . '/inc/animatek-lectura.php';
require_once __DIR__ . '/inc/animatek-buscador.php';
require_once __DIR__ . '/inc/animatek-ofertas.php';
require_once __DIR__ . '/inc/animatek-aula.php';
require_once __DIR__ . '/inc/animatek-archivos-pago.php';
require_once __DIR__ . '/inc/animatek-certificados.php';
require_once __DIR__ . '/inc/animatek-inscripciones.php';
require_once __DIR__ . '/inc/animatek-notas.php';
require_once __DIR__ . '/inc/animatek-preguntas.php';
require_once __DIR__ . '/inc/animatek-privacidad.php';
require_once __DIR__ . '/inc/animatek-citas.php';
require_once __DIR__ . '/inc/animatek-cuenta.php';
require_once __DIR__ . '/inc/animatek-agenda.php';
require_once __DIR__ . '/inc/animatek-calendario.php';
require_once __DIR__ . '/inc/animatek-bonos.php';
require_once __DIR__ . '/inc/animatek-menu.php';
require_once __DIR__ . '/inc/animatek-seo.php';
require_once __DIR__ . '/inc/animatek-tienda.php';
require_once __DIR__ . '/inc/animatek-legal.php';
require_once __DIR__ . '/inc/animatek-seo-mapa.php';
require_once __DIR__ . '/inc/animatek-seo-propio.php';
require_once __DIR__ . '/inc/animatek-iconos.php';


// Tutor LMS 4: la web es clara, forzamos su tema claro.
// Tutor estampa data-tutor-theme en <html> según la preferencia del usuario
// (UserPreference::add_theme_attribute, prioridad 10); aquí lo fijamos a light
// en todas las páginas para que sus componentes usen los tokens claros.
add_filter( 'language_attributes', function ( $output ) {
    if ( false !== strpos( $output, 'data-tutor-theme=' ) ) {
        return preg_replace( '/data-tutor-theme="[^"]*"/', 'data-tutor-theme="light"', $output );
    }
    return $output . ' data-tutor-theme="light"';
}, 20 );

add_filter( 'tutor_user_preference_defaults', function ( $defaults ) {
    $defaults['theme'] = 'light';
    return $defaults;
} );

// Tutor (el editor de P y R, con Pro activo) configura TinyMCE con el
// plugin "codesample", que WordPress no incluye de serie: TinyMCE lanza el
// aviso "Failed to initialize plugin: codesample" (y sin su CSS se pinta
// como una columna roja glitcheada). Sin el plugin, el botón nunca puede
// funcionar, así que lo quitamos de cualquier editor del frontend.
add_filter( 'tiny_mce_before_init', function ( $mce ) {
    if ( is_admin() ) {
        return $mce;
    }
    foreach ( [ 'plugins', 'toolbar1', 'toolbar2' ] as $key ) {
        if ( ! empty( $mce[ $key ] ) && is_string( $mce[ $key ] ) ) {
            $items       = array_map( 'trim', explode( ',', $mce[ $key ] ) );
            $mce[ $key ] = implode( ',', array_diff( $items, [ 'codesample' ] ) );
        }
    }
    return $mce;
}, 20 );

// Modal "Compartir" de los cursos: Tutor solo trae Facebook, X y LinkedIn.
// Su librería SocialShare también soporta whatsapp, email, reddit y pinterest
// (class_prefix "s_" + nombre de la plantilla). El modal sanea icon_html con
// wp_kses permitiendo solo <span>/<i>, así que los iconos que la fuente de
// Tutor no trae (WhatsApp, Pinterest, Email) van como <i> con una máscara
// SVG definida en dark.css (.atk-share-*).
add_filter( 'tutor_social_share_icons', function ( $icons ) {
    $icons['whatsapp'] = [
        'share_class' => 's_whatsapp',
        'icon_html'   => '<i class="tutor-valign-middle atk-share-icon atk-share-whatsapp"></i>',
        'text'        => '',
        'color'       => '#25D366',
    ];
    $icons['reddit'] = [
        'share_class' => 's_reddit',
        'icon_html'   => '<i class="tutor-valign-middle tutor-icon-brand-reddit"></i>',
        'text'        => '',
        'color'       => '#FF4500',
    ];
    $icons['pinterest'] = [
        'share_class' => 's_pinterest',
        'icon_html'   => '<i class="tutor-valign-middle atk-share-icon atk-share-pinterest"></i>',
        'text'        => '',
        'color'       => '#E60023',
    ];
    $icons['email'] = [
        'share_class' => 's_email',
        'icon_html'   => '<i class="tutor-valign-middle atk-share-icon atk-share-email"></i>',
        'text'        => '',
        'color'       => '#64748b',
    ];

    return $icons;
} );


function animatek_enqueue_assets(): void
{
    // Evita cargar el JS/CSS dos veces si TailPress ya los encoló.
    $tailpress_handle = 'tailpress-app';
    if (
        wp_script_is($tailpress_handle, 'enqueued')
        || wp_script_is($tailpress_handle, 'to_enqueue')
        || wp_script_is($tailpress_handle, 'registered')
    ) {
        return;
    }

    $manifest_path = get_theme_file_path('dist/.vite/manifest.json');
    if (file_exists($manifest_path)) {
        $manifest = json_decode(file_get_contents($manifest_path), true);

        $css_file = $manifest['resources/css/app.css']['file'] ?? null;
        $js_file  = $manifest['resources/js/app.js']['file'] ?? null;

        if ($css_file && !wp_style_is('tailpress-app', 'enqueued')) {
            wp_enqueue_style('animatek-main', get_theme_file_uri('dist/'.$css_file), [], null);
        }

        if ($js_file && !wp_script_is('tailpress-app', 'enqueued')) {
            wp_enqueue_script('animatek-main', get_theme_file_uri('dist/'.$js_file), [], null, true);
        }
    }
}

// Se ejecuta después de TailPress (que usa prioridad 10) para detectar si ya encoló los assets.
add_action('wp_enqueue_scripts', 'animatek_enqueue_assets', 20);

add_action('after_setup_theme', function () {
    load_theme_textdomain('animatek', get_template_directory() . '/languages');
});

/**
 * Ítems del menú primario que se pintan como iconos a la derecha del header en
 * vez de dentro del <ul>: cuenta y contacto. La URL sigue saliendo del menú de
 * WordPress, así que se cambia desde Apariencia → Menús como cualquier otra.
 *
 * @return array{cuenta: ?string, contacto: ?string}
 */
function animatek_header_action_items(): array {
    static $cache = null;

    if ( is_array( $cache ) ) {
        return $cache;
    }

    $cache = [ 'cuenta' => null, 'contacto' => null ];

    $locations = get_nav_menu_locations();
    $items     = empty( $locations['primary'] ) ? [] : wp_get_nav_menu_items( $locations['primary'] );

    foreach ( $items ?: [] as $item ) {
        $key = strtolower( trim( (string) $item->title ) );

        if ( array_key_exists( $key, $cache ) && null === $cache[ $key ] ) {
            $cache[ $key ] = $item->url;
        }
    }

    // El icono de cuenta es el que hace que el header se lea de un vistazo, así
    // que no puede depender de que exista un ítem llamado "Cuenta" en el menú.
    if ( null === $cache['cuenta'] ) {
        $cache['cuenta'] = animatek_account_url();
    }

    return $cache;
}

/**
 * A dónde lleva el icono de cuenta cuando el menú no trae ítem propio:
 * el escritorio de Tutor, la página /escritorio/ o, en último caso, el login.
 */
function animatek_account_url(): string {
    if ( function_exists( 'tutor_utils' ) ) {
        $dashboard = tutor_utils()->tutor_dashboard_url();

        if ( $dashboard ) {
            return $dashboard;
        }
    }

    $escritorio = get_page_by_path( 'escritorio' );

    if ( $escritorio ) {
        return (string) get_permalink( $escritorio );
    }

    return wp_login_url();
}

/**
 * Inicial para el avatar del header. Sin Gravatar: no queremos una petición
 * externa ni filtrar el correo del usuario en cada carga de página.
 */
function animatek_user_initial( WP_User $user ): string {
    $name = trim( $user->display_name ) !== '' ? $user->display_name : $user->user_login;

    return strtoupper( mb_substr( $name, 0, 1 ) );
}

// Cuenta y contacto no se pintan en la lista: header.php los saca al grupo de acciones.
add_filter( 'wp_nav_menu_objects', function ( $items, $args ) {
    if ( ! isset( $args->theme_location ) || 'primary' !== $args->theme_location ) {
        return $items;
    }

    $fuera = [ 'cuenta', 'contacto' ];

    return array_values( array_filter( $items, static function ( $item ) use ( $fuera ) {
        return ! in_array( strtolower( trim( (string) $item->title ) ), $fuera, true );
    } ) );
}, 10, 2 );


function animatek_current_request_path(): string {
    return trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
}

/** Direcciones viejas y a dónde van. También salen del mapa XML. */
function animatek_redirecciones(): array {
    return [
        'nomad2026'     => home_url( '/animatek-nme/' ),
        'nomad2026_eng' => home_url( '/animatek-nme-eng/' ),
        'multi'         => home_url( '/oxi-cv/#multi' ),
        // Vacías, rotas o repetidas: descartadas.
        'newsletter'          => home_url( '/labs/' ),
        'podcasts'            => home_url( '/blog/' ),
        'instructors'         => home_url( '/sobre-mi/' ),
        'privacy-policy'      => home_url( '/politica-privacidad/' ),
        'terms-conditions'    => home_url( '/condiciones-y-contratacion/' ),
        'membership-pricing'  => home_url( '/academia/' ),
        'courses'             => home_url( '/cursos/' ),
        'tutor-login'         => home_url( '/escritorio/' ),
        // Direcciones antiguas que siguen teniendo visitas.
        'cursos/vcv-101'                 => home_url( '/cursos/vcv-rack-desde-cero/' ),
        'courses/empezando-con-vcv-rack' => home_url( '/cursos/vcv-rack-desde-cero/' ),
        'curso-empezando-con-vcv-rack-sintesis-sustractiva' => home_url( '/cursos/vcv-rack-desde-cero/' ),
        'curso-vcvrack'                  => home_url( '/cursos/vcv-rack-desde-cero/' ),
        'consigue-tu-ebook-de-vcvrack'   => home_url( '/vcvrack-lab/' ),
        'consigue-tu-ebook'              => home_url( '/vcvrack-lab/' ),
        'store-uzz'                      => home_url( '/ultimate-ztep-zequencer/' ),
        'uzz-en-vcvrack'                 => home_url( '/ultimate-ztep-zequencer-vcvrack/' ),
        'descarga-vcv-rack-sound-pack-01'  => home_url( '/sample-packs/#sound-pack-01' ),
        'downloads/vcv-rack-sound-pack-01' => home_url( '/sample-packs/#sound-pack-01' ),
        'bitwig-6-novedades-sampler-deseos' => home_url( '/bitwig-6-deseos-de-la-comunidad/' ),
        'beneficios-de-aprender-vcv-rack-2-mejorando-tus-habilidades-de-produccion-musical' => home_url( '/vcv-rack-2025-guia-principiantes/' ),
        'lp-term-conditions'  => home_url( '/condiciones-y-contratacion/' ),
        'plaits_supermassive' => home_url( '/blog/' ),
        'hacemos-un-tb-303-con-ableton-y-vcv-rack-vst' => home_url( '/blog/' ),
        // Todas las descargas están juntas en /sample-packs/.
        'vcv-rack-sound-pack-01' => home_url( '/sample-packs/#sound-pack-01' ),
        'patches-vcv01'          => home_url( '/sample-packs/#patches' ),
        'patches-vcv'            => home_url( '/sample-packs/#patches' ),
        'ebook-vcvrack'          => home_url( '/vcvrack-lab/' ),
        'packs'                  => home_url( '/sample-packs/' ),
        'patch-lab-01'           => home_url( '/cursos/patch-lab-01/' ), // Tenía página propia; ahora es un curso como los demás.
        'staging'                => home_url( '/' ), // Enlace viejo en un artículo.
        'primegaming'            => home_url( '/sample-packs/' ),
        'gracias-patches'        => home_url( '/sample-packs/#patches' ),
        'gracias-soundpack'      => home_url( '/sample-packs/#sound-pack-01' ),
        'gracias-clases'         => home_url( '/reservar-clase/' ),
        // El registro de sesiones vive en el panel.
        '90-minutos'             => home_url( '/sobre-mi/' ),
        'cardinaldemo'           => home_url( '/vcvrack-lab/' ),
        // Se compra con SureCart, directo al pago: el carrito de Tutor siempre sale vacío.
        'legal'                  => home_url( '/politica-privacidad/' ),
        'cart'                   => home_url( '/tienda/' ),
        'checkout'               => home_url( '/tienda/' ),
        'saved-items'            => home_url( '/tienda/' ),
        'pagina-de-registro-para-instructores' => home_url( '/sobre-mi/' ),
    ];
}

function animatek_redirect_legacy_urls(): void {
    if ( is_admin() || wp_doing_ajax() ) {
        return;
    }

    $redirects = animatek_redirecciones();

    $request_path = animatek_current_request_path();

    if ( isset( $redirects[ $request_path ] ) ) {
        // Las descripciones de YouTube enlazan con ?utm_…: se conserva para saber de qué vídeo vienen.
        parse_str( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY ), $consulta );
        wp_safe_redirect( add_query_arg( urlencode_deep( $consulta ), $redirects[ $request_path ] ), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'animatek_redirect_legacy_urls', 0 );

function animatek_render_virtual_nme_pages(): void {
    if ( is_admin() || wp_doing_ajax() ) {
        return;
    }

    $locales      = [
        'animatek-nme'     => 'es',
        'animatek-nme-eng' => 'en',
    ];
    $request_path = animatek_current_request_path();

    if ( ! isset( $locales[ $request_path ] ) ) {
        return;
    }

    global $wp_query;
    if ( $wp_query instanceof WP_Query ) {
        $wp_query->is_404  = false;
        $wp_query->is_page = true;
    }

    status_header( 200 );
    get_header();
    require_once get_theme_file_path( 'inc/animatek-nme-template.php' );
    animatek_nme_render_page( $locales[ $request_path ] );
    get_footer();
    exit;
}
add_action( 'template_redirect', 'animatek_render_virtual_nme_pages', 1 );

/** La landing funciona sin crear una entrada en la base de datos de WordPress. */
function animatek_render_virtual_g1_emu_page(): void {
    $locales = [ 'g1-emu' => 'es', 'g1-emu-eng' => 'en' ];
    $request_path = animatek_current_request_path();
    if ( is_admin() || wp_doing_ajax() || ! isset( $locales[ $request_path ] ) ) {
        return;
    }

    global $wp_query;
    if ( $wp_query instanceof WP_Query ) {
        $wp_query->is_404  = false;
        $wp_query->is_page = true;
    }

    status_header( 200 );
    get_header();
    require_once get_theme_file_path( 'inc/animatek-g1-emu-template.php' );
    animatek_g1_emu_render_page( $locales[ $request_path ] );
    get_footer();
    exit;
}
add_action( 'template_redirect', 'animatek_render_virtual_g1_emu_page', 1 );

/** /fm1-eng/ y /atek303-fm1-eng/: las páginas del FM-1 en inglés, sin entrada en la base de datos (las de español
 * son páginas de WordPress con sus plantillas page-fm1.php y page-atek303-fm1.php). */
function animatek_render_virtual_fm1_eng_pages(): void {
    $pages = [ 'fm1-eng' => 'animatek_fm1_render_hub', 'atek303-fm1-eng' => 'animatek_atek303_fm1_render' ];
    $request_path = animatek_current_request_path();
    if ( is_admin() || wp_doing_ajax() || ! isset( $pages[ $request_path ] ) ) {
        return;
    }

    global $wp_query;
    if ( $wp_query instanceof WP_Query ) {
        $wp_query->is_404  = false;
        $wp_query->is_page = true;
    }

    status_header( 200 );
    get_header();
    require_once get_theme_file_path( 'inc/animatek-fm1-template.php' );
    call_user_func( $pages[ $request_path ], 'en' );
    get_footer();
    exit;
}
add_action( 'template_redirect', 'animatek_render_virtual_fm1_eng_pages', 1 );

/** /labs/: las tres puertas de los Labs (inc/animatek-labs.php), sin entrada en la base de datos. */
function animatek_render_virtual_labs_page(): void {
    if ( is_admin() || wp_doing_ajax() || 'labs' !== animatek_current_request_path() ) {
        return;
    }

    global $wp_query;
    if ( $wp_query instanceof WP_Query ) {
        $wp_query->is_404  = false;
        $wp_query->is_page = true;
    }

    status_header( 200 );
    get_header();
    require_once get_theme_file_path( 'inc/animatek-labs.php' );
    animatek_labs_render();
    get_footer();
    exit;
}
add_action( 'template_redirect', 'animatek_render_virtual_labs_page', 1 );

/** /atek303/words/<id>.json: los ficheros de palabras del lector de pantalla del FM-1 (fm1-reader). Cada firmware
 * del ATEK303 lleva grabada esta URL; los ficheros viven en GitHub Pages (rama gh-pages de animatek/FM1-Animatek).
 * El lector los pide desde el navegador en modo CORS, así que la redirección también lleva la cabecera. */
function animatek_atek303_words_redirect(): void {
    $path = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
    if ( ! preg_match( '#^/atek303/words/([0-9a-f]{10})\.json$#', $path, $m ) ) {
        return;
    }
    header( 'Access-Control-Allow-Origin: *' );
    header( 'Cache-Control: public, max-age=86400' );
    wp_redirect( 'https://animatek.github.io/FM1-Animatek/atek303/words/' . $m[1] . '.json', 302, 'Animatek' );
    exit;
}
add_action( 'template_redirect', 'animatek_atek303_words_redirect', 0 );

add_filter( 'language_attributes', function ( $output ) {
    $locales = [ 'g1-emu' => 'es', 'g1-emu-eng' => 'en', 'fm1-eng' => 'en', 'atek303-fm1-eng' => 'en' ];
    $path = animatek_current_request_path();
    if ( ! is_admin() && isset( $locales[ $path ] ) ) {
        $output = preg_replace( '/(?<![\w-])lang="[^"]*"/', 'lang="' . $locales[ $path ] . '"', $output );
    }
    return $output;
}, 21 );



/**
 * Página virtual del manual de Animatek NME, colgando de la landing.
 * El contenido se genera desde manual/*.md del repositorio del editor.
 */
function animatek_render_virtual_nme_manual_pages(): void {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}

	$locales = [
		'animatek-nme/manual'     => 'es',
		'animatek-nme-eng/manual' => 'en',
	];

	$request_path = animatek_current_request_path();

	if ( ! isset( $locales[ $request_path ] ) ) {
		return;
	}

	global $wp_query;
	if ( $wp_query instanceof WP_Query ) {
		$wp_query->is_404  = false;
		$wp_query->is_page = true;
	}

	status_header( 200 );
	get_header();
	require_once get_theme_file_path( 'inc/animatek-nme-manual-template.php' );
	animatek_nme_manual_render_page( $locales[ $request_path ] );
	get_footer();
	exit;
}
add_action( 'template_redirect', 'animatek_render_virtual_nme_manual_pages', 1 );

function animatek_render_virtual_vcv_module_pages(): void {
    if ( is_admin() || wp_doing_ajax() ) {
        return;
    }

    $modules      = [
        'unit-d'     => 'unit-d',
        'unit-d-eng' => 'unit-d|en',
        'oxi-cv-eng' => 'oxi-cv|en',
        'apc40-ctrl' => 'apc40-ctrl',
        'apc40-ctrl-eng' => 'apc40-ctrl|en',
        'blank-3'    => 'blank-3',
        'blank-3-eng' => 'blank-3|en',
        'blank3'     => 'blank-3',
        'blank3-eng' => 'blank-3|en',
    ];
    $request_path = animatek_current_request_path();
    $category     = animatek_vcv_category_route( $request_path );

    if ( ! isset( $modules[ $request_path ] ) && ! $category ) {
        return;
    }

    global $wp_query;
    if ( $wp_query instanceof WP_Query ) {
        $wp_query->is_404  = false;
        $wp_query->is_page = true;
    }

    status_header( 200 );
    get_header();
    require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
    if ( $category ) {
        if ( '' === $category[0] ) {
            animatek_vcv_category_render( $category[1] );
        } else {
            animatek_vcv_ficha_render( $category[0], $category[1] );
        }
    } else {
        $module_parts = explode( '|', $modules[ $request_path ] );
        animatek_vcv_module_render( $module_parts[0], $module_parts[1] ?? 'es' );
    }
    get_footer();
    exit;
}

/**
 * /software/vcv-rack/ (la categoría) y /software/vcv-rack/<módulo>/ (su ficha), con sus
 * -eng bajo /software-eng/. Devuelve [módulo o '', idioma], o null si la ruta no es de aquí
 * o el módulo no tiene ficha en el catálogo (los que tienen página propia van a ella).
 */
function animatek_vcv_category_route( string $request_path ): ?array {
    if ( ! preg_match( '#^(software|software-eng)/vcv-rack(?:/([a-z0-9-]+))?$#', $request_path, $m ) ) {
        return null;
    }

    $locale = 'software-eng' === $m[1] ? 'en' : 'es';
    $key    = $m[2] ?? '';

    if ( '' === $key ) {
        return [ '', $locale ];
    }

    if ( ! function_exists( 'animatek_vcv_modules_data' ) ) {
        require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
    }
    $modules = animatek_vcv_modules_data();

    return ( ( $modules[ $key ]['catalog'] ?? '' ) === $key ) ? [ $key, $locale ] : null;
}
add_action( 'template_redirect', 'animatek_render_virtual_vcv_module_pages', 1 );

function animatek_software_seo_trim_description( string $description, int $max_length = 158 ): string {
    $description = trim( wp_strip_all_tags( $description ) );

    if ( function_exists( 'mb_strlen' ) && mb_strlen( $description ) <= $max_length ) {
        return $description;
    }

    if ( ! function_exists( 'mb_strlen' ) && strlen( $description ) <= $max_length ) {
        return $description;
    }

    if ( function_exists( 'mb_substr' ) ) {
        $short = mb_substr( $description, 0, $max_length - 1 );
    } else {
        $short = substr( $description, 0, $max_length - 1 );
    }

    $last_space = strrpos( $short, ' ' );
    if ( false !== $last_space ) {
        $short = substr( $short, 0, $last_space );
    }

    return rtrim( $short, ' .,;:-' ) . '.';
}

function animatek_software_seo_context(): ?array {
    static $cache = [];

    $request_path = animatek_current_request_path();
    $site_name    = 'Animatek';

    // Las rutas virtuales desmarcan el 404 en template_redirect. Si a estas
    // alturas la consulta sigue siendo un 404, es que la pagina real ya no
    // existe: no le damos titulo ni robots indexables.
    if ( did_action( 'template_redirect' ) && is_404() ) {
        return null;
    }

    if ( array_key_exists( $request_path, $cache ) ) {
        return $cache[ $request_path ];
    }

    $software_image = 'https://animatek.net/wp-content/uploads/2026/04/UZZ_2_5.webp';
    $nme_image      = 'https://animatek.net/wp-content/uploads/2026/06/ANIMATEK-NME_imagen.png';
    $uzz_max_image  = 'https://animatek.net/wp-content/uploads/2017/08/screenshot.png';

    $contexts = [
        'software' => [
            'title'       => 'Software musical: VCV Rack, Ableton y Nord Modular',
            'description' => 'Secuenciadores, módulos y editores de Animatek para VCV Rack, Ableton Live y Clavia Nord Modular G1. Descubre software musical propio.',
            'canonical'   => home_url( '/software/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => $software_image,
            'type'        => 'website',
            'alternates'  => [
                'es'        => home_url( '/software/' ),
                'en'        => home_url( '/software-eng/' ),
                'x-default' => home_url( '/software/' ),
            ],
            'schema_type' => 'CollectionPage',
        ],
        'software-eng' => [
            'title'       => 'Music Software: VCV Rack, Ableton and Nord Modular',
            'description' => 'Sequencers, VCV Rack modules and editors by Animatek for VCV Rack, Ableton Live and the Clavia Nord Modular G1.',
            'canonical'   => home_url( '/software-eng/' ),
            'locale'      => 'en_US',
            'lang'        => 'en',
            'image'       => $software_image,
            'type'        => 'website',
            'alternates'  => [
                'es'        => home_url( '/software/' ),
                'en'        => home_url( '/software-eng/' ),
                'x-default' => home_url( '/software/' ),
            ],
            'schema_type' => 'CollectionPage',
        ],
        'sample-packs' => [
            'title'       => 'Samples WAV y patches de VCV Rack gratis',
            'description' => 'Descarga gratis samples WAV sacados de directos (drones, loops, bajos y glitches) y patches de VCV Rack listos para abrir y tocar.',
            'canonical'   => home_url( '/sample-packs/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => get_theme_file_uri( 'images/packs/positronicos.jpg' ),
            'type'        => 'website',
            'alternates'  => [
                'es'        => home_url( '/sample-packs/' ),
                'x-default' => home_url( '/sample-packs/' ),
            ],
            'schema_type' => 'CollectionPage',
        ],
        'labs' => [
            'title'       => 'Labs gratis: VCV Rack, Bitwig y M-VAVE FM-1',
            'description' => 'Guías completas y gratis de Animatek para empezar de cero con VCV Rack, Bitwig y el M-VAVE FM-1, con patches para descargar.',
            'canonical'   => home_url( '/labs/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => get_theme_file_uri( 'images/atek303-fm1-og.png' ),
            'type'        => 'website',
            'alternates'  => [
                'es'        => home_url( '/labs/' ),
                'x-default' => home_url( '/labs/' ),
            ],
            'schema_type' => 'CollectionPage',
        ],
        // Firmwares para el M-VAVE FM-1. /fm1/ es el índice y aún no se enlaza desde ningún sitio (solo hay
        // un firmware y la tarjeta de Software va directa al ATEK303), pero se indexa y sale en el sitemap.
        'fm1' => [
            'title'       => 'Firmware para el M-VAVE FM-1: ATEK303 gratis',
            'description' => 'Instala ATEK303 en tu M-VAVE FM-1 y conviértelo en una máquina acid tipo 303, con secuenciador y efectos. Gratis, y puedes probarlo en el navegador.',
            'canonical'   => home_url( '/fm1/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => get_theme_file_uri( 'images/atek303-fm1-og.png' ),
            'type'        => 'website',
            'alternates'  => [
                'es'        => home_url( '/fm1/' ),
                'en'        => home_url( '/fm1-eng/' ),
                'x-default' => home_url( '/fm1/' ),
            ],
            'schema_type' => 'CollectionPage',
        ],
        'fm1-eng' => [
            'title'       => 'M-VAVE FM-1 Firmware: ATEK303, Free Download',
            'description' => 'Turn your M-VAVE FM-1 into a 303-style acid machine with ATEK303: sequencer, effects and web editor. Free and open source. Try it in your browser.',
            'canonical'   => home_url( '/fm1-eng/' ),
            'locale'      => 'en_US',
            'lang'        => 'en',
            'image'       => get_theme_file_uri( 'images/atek303-fm1-og.png' ),
            'type'        => 'website',
            'alternates'  => [
                'es'        => home_url( '/fm1/' ),
                'en'        => home_url( '/fm1-eng/' ),
                'x-default' => home_url( '/fm1/' ),
            ],
            'schema_type' => 'CollectionPage',
        ],
        'atek303-fm1' => [
            'title'       => 'ATEK303 para FM-1 y SMK-37 Pro: firmware 303',
            'description' => 'Firmware 303 gratis para el M-VAVE FM-1 y el SMK-37 Pro: voz acid, patrones, step locks, dos LFO, 46 escalas, efectos y MIDI. Se toca en el navegador.',
            'canonical'   => home_url( '/atek303-fm1/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => get_theme_file_uri( 'images/atek303-fm1-og.png' ),
            'type'        => 'website',
            'alternates'  => [
                'es'        => home_url( '/atek303-fm1/' ),
                'en'        => home_url( '/atek303-fm1-eng/' ),
                'x-default' => home_url( '/atek303-fm1/' ),
            ],
            'schema_type' => 'SoftwareApplication',
            'app'         => [
                'name'            => 'ATEK303 para M-VAVE FM-1 y SMK-37 Pro',
                'category'        => 'MusicApplication',
                'operatingSystem' => 'M-VAVE FM-1, SMK-37 Pro (firmware)',
                'url'             => home_url( '/atek303-fm1/' ),
            ],
        ],
        'atek303-fm1-eng' => [
            'title'       => 'ATEK303 for FM-1 and SMK-37 Pro: 303 firmware',
            'description' => 'Free 303 firmware for the M-VAVE FM-1 and SMK-37 Pro: acid voice, patterns, step locks, two LFOs, 46 scales, effects and MIDI. Play it in your browser.',
            'canonical'   => home_url( '/atek303-fm1-eng/' ),
            'locale'      => 'en_US',
            'lang'        => 'en',
            'image'       => get_theme_file_uri( 'images/atek303-fm1-og.png' ),
            'type'        => 'website',
            'alternates'  => [
                'es'        => home_url( '/atek303-fm1/' ),
                'en'        => home_url( '/atek303-fm1-eng/' ),
                'x-default' => home_url( '/atek303-fm1/' ),
            ],
            'schema_type' => 'SoftwareApplication',
            'app'         => [
                'name'            => 'ATEK303 for M-VAVE FM-1 and SMK-37 Pro',
                'category'        => 'MusicApplication',
                'operatingSystem' => 'M-VAVE FM-1, SMK-37 Pro (firmware)',
                'url'             => home_url( '/atek303-fm1-eng/' ),
            ],
        ],
        'g1-emu' => [
            'title'       => 'G1-Emu - Emulador del Nord Modular G1',
            'description' => 'Emulador de código abierto del Nord Modular G1 para Linux, macOS y Windows. Conecta Animatek NME, carga tus patches y toca. Pre-alpha; requiere ROM propia.',
            'canonical'   => home_url( '/g1-emu/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => get_theme_file_uri( 'images/g1-emu.png' ),
            'type'        => 'product',
            'alternates'  => [
                'es'        => home_url( '/g1-emu/' ),
                'en'        => home_url( '/g1-emu-eng/' ),
                'x-default' => home_url( '/g1-emu/' ),
            ],
            'schema_type' => 'SoftwareApplication',
            'app'         => [
                'name' => 'G1-Emu',
                'category' => 'MusicApplication',
                'operatingSystem' => 'Windows, macOS, Linux',
                'url' => home_url( '/g1-emu/' ),
            ],
        ],
        'g1-emu-eng' => [
            'title'       => 'G1-Emu - Nord Modular G1 Emulator',
            'description' => 'Open-source Nord Modular G1 emulator for Linux, macOS and Windows. Connect Animatek NME, load patches and play. Pre-alpha; requires your own ROM.',
            'canonical'   => home_url( '/g1-emu-eng/' ),
            'locale'      => 'en_US',
            'lang'        => 'en',
            'image'       => get_theme_file_uri( 'images/g1-emu.png' ),
            'type'        => 'product',
            'alternates'  => [
                'es'        => home_url( '/g1-emu/' ),
                'en'        => home_url( '/g1-emu-eng/' ),
                'x-default' => home_url( '/g1-emu/' ),
            ],
            'schema_type' => 'SoftwareApplication',
            'app'         => [
                'name' => 'G1-Emu',
                'category' => 'MusicApplication',
                'operatingSystem' => 'Windows, macOS, Linux',
                'url' => home_url( '/g1-emu-eng/' ),
            ],
        ],
        'animatek-nme' => [
            'title'       => 'Animatek NME - Editor moderno para Nord Modular G1',
            'description' => 'Editor nativo y open-source para Clavia Nord Modular G1. Edita patches .pch, módulos, cables, morphs, MIDI y bancos sin Java antiguo.',
            'canonical'   => home_url( '/animatek-nme/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => $nme_image,
            'type'        => 'product',
            'alternates'  => [
                'es'        => home_url( '/animatek-nme/' ),
                'en'        => home_url( '/animatek-nme-eng/' ),
                'x-default' => home_url( '/animatek-nme/' ),
            ],
            'schema_type' => 'SoftwareApplication',
            'app'         => [
                'name' => 'Animatek NME',
                'category' => 'MusicApplication',
                'operatingSystem' => 'Windows, macOS, Linux',
                'url' => home_url( '/animatek-nme/' ),
            ],
        ],
        'animatek-nme-eng' => [
            'title'       => 'Nord Modular Editor for Windows, Mac and Linux: NME',
            'description' => 'Animatek NME, the modern editor for the Clavia Nord Modular G1: patches, cables, morphs and banks, with no old Java. Open source, also VST3 and CLAP.',
            'canonical'   => home_url( '/animatek-nme-eng/' ),
            'locale'      => 'en_US',
            'lang'        => 'en',
            'image'       => $nme_image,
            'type'        => 'product',
            'alternates'  => [
                'es'        => home_url( '/animatek-nme/' ),
                'en'        => home_url( '/animatek-nme-eng/' ),
                'x-default' => home_url( '/animatek-nme/' ),
            ],
            'schema_type' => 'SoftwareApplication',
            'app'         => [
                'name' => 'Animatek NME',
                'category' => 'MusicApplication',
                'operatingSystem' => 'Windows, macOS, Linux',
                'url' => home_url( '/animatek-nme-eng/' ),
            ],
        ],
        // Estas tres no tienen imagen social propia: se queda la que ponga
        // Rank Math por defecto hasta que haya una por pagina.
        'glosario' => [
            'title'       => 'Glosario de producción musical, síntesis y audio',
            'description' => 'Términos esenciales de síntesis, mezcla, audio digital, VCV Rack y Bitwig Studio explicados en claro. Tu referencia rápida de producción musical.',
            'canonical'   => home_url( '/glosario/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => '',
            'type'        => 'website',
            'schema_type' => 'WebPage',
        ],
        // Copy heredado del bloque que page-gear.php imprimia por su cuenta.
        'gear' => [
            'title'       => 'Mi equipo y setup de producción musical',
            'description' => 'Los sintes, secuenciadores, módulos Eurorack y programas con los que hago música: Octatrack, Digitakt, Nord Modular G1, OXI One, Bitwig y VCV Rack.',
            'canonical'   => home_url( '/gear/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => get_stylesheet_directory_uri() . '/screenshot.png',
            'type'        => 'website',
            'schema_type' => 'WebPage',
        ],
        'bitwig-lab' => [
            'title'       => 'Bitwig Starter Pack: aprende Bitwig Studio desde cero',
            'description' => 'Guía gratuita de Bitwig Studio: la ventana principal, los módulos básicos y tus primeros patches, en vídeos cortos y ordenados para empezar.',
            'canonical'   => home_url( '/bitwig-lab/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => '',
            'type'        => 'website',
            'schema_type' => 'WebPage',
        ],
        'animatek-nme/manual' => [
            'title'       => 'Manual de Animatek NME - Editor para Nord Modular G1',
            'description' => 'Manual de usuario de Animatek NME: instalación, conexión del Nord Modular G1, edición de patches, slots, MIDI y formatos de archivo.',
            'canonical'   => home_url( '/animatek-nme/manual/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => $nme_image,
            'type'        => 'website',
            'alternates'  => [
                'es'        => home_url( '/animatek-nme/manual/' ),
                'en'        => home_url( '/animatek-nme-eng/manual/' ),
                'x-default' => home_url( '/animatek-nme/manual/' ),
            ],
            'schema_type' => 'TechArticle',
            'breadcrumb_parent' => [
                'name' => 'Animatek NME',
                'item' => home_url( '/animatek-nme/' ),
            ],
        ],
        'animatek-nme-eng/manual' => [
            'title'       => 'Animatek NME Manual - Nord Modular G1 Editor',
            'description' => 'User manual for Animatek NME: installing it, connecting the Nord Modular G1, editing patches, working with slots, MIDI and file formats.',
            'canonical'   => home_url( '/animatek-nme-eng/manual/' ),
            'locale'      => 'en_US',
            'lang'        => 'en',
            'image'       => $nme_image,
            'type'        => 'website',
            'alternates'  => [
                'es'        => home_url( '/animatek-nme/manual/' ),
                'en'        => home_url( '/animatek-nme-eng/manual/' ),
                'x-default' => home_url( '/animatek-nme/manual/' ),
            ],
            'schema_type' => 'TechArticle',
            'breadcrumb_parent' => [
                'name' => 'Animatek NME',
                'item' => home_url( '/animatek-nme-eng/' ),
            ],
        ],
        'ultimate-ztep-zequencer' => [
            'title'       => 'UZZ Max for Live - Secuenciador de 16 pasos para Ableton',
            'description' => 'Secuenciador Max for Live de 16 pasos con funciones random y matriz de modulación para controlar parámetros de Ableton Live.',
            'canonical'   => home_url( '/ultimate-ztep-zequencer/' ),
            'locale'      => 'es_ES',
            'lang'        => 'es',
            'image'       => $uzz_max_image,
            'type'        => 'product',
            'alternates'  => [
                'es'        => home_url( '/ultimate-ztep-zequencer/' ),
                'en'        => home_url( '/ultimate-ztep-zequencer-eng/' ),
                'x-default' => home_url( '/ultimate-ztep-zequencer/' ),
            ],
            'schema_type' => 'SoftwareApplication',
            'app'         => [
                'name' => 'UZZ Max for Live',
                'category' => 'MusicApplication',
                'operatingSystem' => 'Ableton Live with Max for Live',
                'url' => home_url( '/ultimate-ztep-zequencer/' ),
                'offers' => [
                    '@type' => 'Offer',
                    'price' => '10',
                    'priceCurrency' => 'EUR',
                    'availability' => 'https://schema.org/InStock',
                    'url' => home_url( '/ultimate-ztep-zequencer/' ),
                ],
            ],
        ],
        'ultimate-ztep-zequencer-eng' => [
            'title'       => 'UZZ Max for Live - 16-Step Sequencer for Ableton',
            'description' => '16-step Max for Live sequencer with random functions and a modulation matrix for controlling Ableton Live parameters.',
            'canonical'   => home_url( '/ultimate-ztep-zequencer-eng/' ),
            'locale'      => 'en_US',
            'lang'        => 'en',
            'image'       => $uzz_max_image,
            'type'        => 'product',
            'alternates'  => [
                'es'        => home_url( '/ultimate-ztep-zequencer/' ),
                'en'        => home_url( '/ultimate-ztep-zequencer-eng/' ),
                'x-default' => home_url( '/ultimate-ztep-zequencer/' ),
            ],
            'schema_type' => 'SoftwareApplication',
            'app'         => [
                'name' => 'UZZ Max for Live',
                'category' => 'MusicApplication',
                'operatingSystem' => 'Ableton Live with Max for Live',
                'url' => home_url( '/ultimate-ztep-zequencer-eng/' ),
                'offers' => [
                    '@type' => 'Offer',
                    'price' => '10',
                    'priceCurrency' => 'EUR',
                    'availability' => 'https://schema.org/InStock',
                    'url' => home_url( '/ultimate-ztep-zequencer-eng/' ),
                ],
            ],
        ],
    ];

    $module_routes = [
        'ultimate-ztep-zequencer-vcvrack'     => [ 'uzz-vcv', 'es' ],
        'ultimate-ztep-zequencer-vcvrack-eng' => [ 'uzz-vcv', 'en' ],
        'unit-d'                              => [ 'unit-d', 'es' ],
        'unit-d-eng'                          => [ 'unit-d', 'en' ],
        'oxi-cv'                              => [ 'oxi-cv', 'es' ],
        'oxi-cv-eng'                          => [ 'oxi-cv', 'en' ],
        'apc40-ctrl'                          => [ 'apc40-ctrl', 'es' ],
        'apc40-ctrl-eng'                      => [ 'apc40-ctrl', 'en' ],
        'blank-3'                             => [ 'blank-3', 'es' ],
        'blank-3-eng'                         => [ 'blank-3', 'en' ],
        'blank3'                              => [ 'blank-3', 'es' ],
        'blank3-eng'                          => [ 'blank-3', 'en' ],
    ];

    $category_route = animatek_vcv_category_route( $request_path );

    if ( $category_route && '' === $category_route[0] ) {
        if ( ! function_exists( 'animatek_vcv_modules_data' ) ) {
            require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
        }
        $is_en      = 'en' === $category_route[1];
        $es_url     = animatek_vcv_category_url( false );
        $en_url     = animatek_vcv_category_url( true );
        $count      = count( animatek_vcv_catalog() );
        $contexts[ $request_path ] = [
            'title'       => $is_en ? sprintf( '%d free VCV Rack modules', $count ) : sprintf( '%d módulos gratis para VCV Rack', $count ),
            'description' => $is_en
                ? 'Sequencers, an acid voice, envelopes, filters and MIDI to CV by Animatek, free and open source in the VCV Library.'
                : 'Secuenciadores, una voz acid, envolventes, filtros y MIDI a CV de Animatek, gratis y open source en la VCV Library.',
            'canonical'   => $is_en ? $en_url : $es_url,
            'locale'      => $is_en ? 'en_US' : 'es_ES',
            'lang'        => $category_route[1],
            'image'       => get_theme_file_uri( 'images/vcv/rack/Eclipse.webp' ),
            'type'        => 'website',
            'alternates'  => [
                'es'        => $es_url,
                'en'        => $en_url,
                'x-default' => $es_url,
            ],
            'schema_type' => 'CollectionPage',
        ];
    } elseif ( $category_route ) {
        $module_routes[ $request_path ] = $category_route;
    }

    if ( isset( $module_routes[ $request_path ] ) ) {
        if ( ! function_exists( 'animatek_vcv_modules_data' ) ) {
            require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
        }

        [ $module_slug, $lang ] = $module_routes[ $request_path ];
        $modules = animatek_vcv_modules_data();
        $module  = $modules[ $module_slug ] ?? null;

        if ( $module ) {
            if ( 'en' === $lang ) {
                $module = array_replace( $module, animatek_vcv_module_en_copy( $module_slug ) );
            }

            $es_url    = animatek_vcv_module_url( $modules[ $module_slug ], false );
            $en_url    = animatek_vcv_module_url( $modules[ $module_slug ], true );
            $url       = 'en' === $lang ? $en_url : $es_url;
            $title     = sprintf( '%s - %s para VCV Rack', $module['title'], $module['subtitle'] );

            if ( 'en' === $lang ) {
                $title = sprintf( '%s - %s for VCV Rack', $module['title'], $module['subtitle'] );
            }

            $contexts[ $request_path ] = [
                'breadcrumb_parent' => empty( $modules[ $module_slug ]['catalog'] ) ? null : [
                    'name' => 'VCV Rack',
                    'item' => animatek_vcv_category_url( 'en' === $lang ),
                ],
                'title'       => $title,
                'description' => animatek_software_seo_trim_description( $module['intro'] ),
                'canonical'   => $url,
                'locale'      => 'en' === $lang ? 'en_US' : 'es_ES',
                'lang'        => $lang,
                'image'       => $module['image'],
                'type'        => 'product',
                'alternates'  => [
                    'es'        => $es_url,
                    'en'        => $en_url,
                    'x-default' => $es_url,
                ],
                'schema_type' => 'SoftwareApplication',
                'app'         => [
                    'name' => $module['title'] . ' VCV Rack',
                    'category' => 'MusicApplication',
                    'operatingSystem' => 'VCV Rack 2',
                    'url' => $url,
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => '0',
                        'priceCurrency' => 'EUR',
                        'availability' => 'https://schema.org/InStock',
                        'url' => $module['library_url'],
                    ],
                ],
            ];
        }
    }

    $context = $contexts[ $request_path ] ?? null;

    if ( ! $context ) {
        $cache[ $request_path ] = null;

        return null;
    }

    $context['site_name'] = $site_name;

    $cache[ $request_path ] = $context;

    return $context;
}

function animatek_nme_document_title_parts( array $title ): array {
    $seo_context = animatek_software_seo_context();

    if ( $seo_context ) {
        $title['title'] = $seo_context['title'];
        $title['site']  = 'Animatek';
        unset( $title['tagline'] );

        return $title;
    }

    $request_path = animatek_current_request_path();

    if ( is_page( 'animatek-nme' ) || 'animatek-nme' === $request_path ) {
        $title['title'] = 'Animatek NME - Nord Modular Editor G1';
    } elseif ( is_page( 'animatek-nme-eng' ) || 'animatek-nme-eng' === $request_path ) {
        $title['title'] = 'Animatek NME - Nord Modular Editor G1';
    } elseif ( in_array( $request_path, [ 'unit-d', 'unit-d-eng', 'oxi-cv-eng', 'apc40-ctrl', 'apc40-ctrl-eng', 'blank-3', 'blank-3-eng', 'blank3', 'blank3-eng' ], true ) ) {
        $titles = [
            'unit-d'     => 'UNIT-D - VCV Rack Module',
            'unit-d-eng' => 'UNIT-D - VCV Rack Module',
            'oxi-cv-eng' => 'OXI-CV - VCV Rack Module',
            'apc40-ctrl' => 'APC40 CTRL - VCV Rack Module',
            'apc40-ctrl-eng' => 'APC40 CTRL - VCV Rack Module',
            'blank-3'    => 'BLANK 3 - VCV Rack Module',
            'blank-3-eng' => 'BLANK 3 - VCV Rack Module',
            'blank3'     => 'BLANK 3 - VCV Rack Module',
            'blank3-eng' => 'BLANK 3 - VCV Rack Module',
        ];
        $title['title'] = $titles[ $request_path ];
    }

    return $title;
}
add_filter( 'document_title_parts', 'animatek_nme_document_title_parts' );

/**
 * Título tal y como se imprime en <title> y en las etiquetas sociales.
 */
function animatek_software_seo_full_title( array $context ): string {
    return $context['title'] . ' | Animatek';
}

/**
 * Puente con Rank Math para las rutas virtuales (manual de NME, /sample-packs/).
 *
 * Esas rutas no existen como página en la base de datos: WordPress marca la
 * consulta como 404 y Rank Math ya ha resuelto su contexto cuando
 * template_redirect la desmarca, así que imprimía "Página no encontrada" en el
 * <title> y en og:title. Le damos los valores de animatek_software_seo_context()
 * para que use los nuestros. Sin Rank Math instalado estos filtros no se
 * ejecutan y manda animatek_nme_document_title_parts().
 */
function animatek_rank_math_apply_seo_context(): void {
    add_filter(
        'rank_math/frontend/title',
        static function ( $title ) {
            $context = animatek_software_seo_context();

            return $context ? animatek_software_seo_full_title( $context ) : $title;
        }
    );

    add_filter(
        'rank_math/frontend/description',
        static function ( $description ) {
            $context = animatek_software_seo_context();

            return $context ? animatek_software_seo_trim_description( $context['description'] ) : $description;
        }
    );

    add_filter(
        'rank_math/frontend/canonical',
        static function ( $canonical ) {
            $context = animatek_software_seo_context();

            return $context ? $context['canonical'] : $canonical;
        }
    );

    add_filter(
        'rank_math/frontend/robots',
        static function ( $robots ) {
            if ( ! animatek_software_seo_context() ) {
                return $robots;
            }

            return [
                'index'             => 'index',
                'follow'            => 'follow',
                'max-image-preview' => 'max-image-preview:large',
            ];
        }
    );

    // og:type lo resuelve Rank Math por tipo de contenido y en estas rutas
    // devolvia "article"; el tema declara website o product.
    add_filter(
        'rank_math/opengraph/type',
        static function ( $type ) {
            $context = animatek_software_seo_context();

            if ( ! $context ) {
                return $type;
            }

            return 'product' === ( $context['type'] ?? '' ) ? 'product' : 'website';
        }
    );

    // La imagen social no sale de un post con miniatura, asi que se la damos
    // por el hook que Rank Math expone para eso.
    foreach ( [ 'facebook', 'twitter' ] as $network ) {
        add_action(
            'rank_math/opengraph/' . $network . '/add_images',
            static function ( $image_object ) {
                $context = animatek_software_seo_context();

                if ( $context && ! empty( $context['image'] ) && is_object( $image_object ) && method_exists( $image_object, 'add_image_by_url' ) ) {
                    $image_object->add_image_by_url( $context['image'] );
                }
            }
        );
    }

    // Rank Math pasa cada etiqueta social por rank_math/opengraph/{red}/{propiedad}.
    $social_tags = [
        'facebook/og_title'           => 'title',
        'facebook/og_description'     => 'description',
        'facebook/og_url'             => 'canonical',
        'facebook/og_image'           => 'image',
        'twitter/twitter_title'       => 'title',
        'twitter/twitter_description' => 'description',
        'twitter/twitter_image'       => 'image',
        // Sin esto las páginas -eng salían como og:locale es_ES (la del sitio).
        'facebook/og_locale'          => 'locale',
    ];

    foreach ( $social_tags as $filter => $key ) {
        add_filter(
            'rank_math/opengraph/' . $filter,
            static function ( $value ) use ( $key ) {
                $context = animatek_software_seo_context();

                if ( ! $context ) {
                    return $value;
                }

                if ( 'title' === $key ) {
                    return animatek_software_seo_full_title( $context );
                }

                if ( 'description' === $key ) {
                    return animatek_software_seo_trim_description( $context['description'] );
                }

                // Sin imagen propia se respeta la que haya resuelto Rank Math.
                return empty( $context[ $key ] ) ? $value : $context[ $key ];
            }
        );
    }
}
add_action( 'wp', 'animatek_rank_math_apply_seo_context' );

/**
 * El idioma del schema de Rank Math. Marca todo el sitio como «es», y en las
 * páginas -eng el WebPage salía con inLanguage "es" mientras el nuestro decía
 * "en": dos datos contradictorios en la misma página.
 */
add_filter(
    'rank_math/json_ld',
    static function ( $data ) {
        $context = function_exists( 'animatek_software_seo_context' ) ? animatek_software_seo_context() : null;
        if ( ! $context || empty( $context['lang'] ) || ! is_array( $data ) ) {
            return $data;
        }
        foreach ( $data as $key => $entity ) {
            if ( is_array( $entity ) && 'WebPage' === ( $entity['@type'] ?? '' ) ) {
                $data[ $key ]['inLanguage'] = $context['lang'];
            }
        }
        return $data;
    },
    99
);

function animatek_software_schema_graph( array $context ): array {
    $organization = [
        '@type' => 'Organization',
        '@id'   => home_url( '/#organization' ),
        'name'  => 'Animatek',
        'url'   => home_url( '/' ),
        'logo'  => get_stylesheet_directory_uri() . '/screenshot.png',
    ];

    $web_page = [
        '@type'       => $context['schema_type'] ?? 'WebPage',
        '@id'         => trailingslashit( $context['canonical'] ) . '#webpage',
        'url'         => $context['canonical'],
        'name'        => $context['title'],
        'description' => $context['description'],
        'inLanguage'  => $context['lang'] ?? 'es',
        'isPartOf'    => [
            '@type' => 'WebSite',
            '@id'   => home_url( '/#website' ),
            'name'  => 'Animatek',
            'url'   => home_url( '/' ),
        ],
        'publisher'   => [
            '@id' => home_url( '/#organization' ),
        ],
        'image'       => empty( $context['image'] ) ? null : [
            '@type' => 'ImageObject',
            'url'   => $context['image'],
        ],
    ];

    if ( 'SoftwareApplication' === ( $context['schema_type'] ?? '' ) && ! empty( $context['app'] ) ) {
        $web_page = array_merge(
            $web_page,
            [
                '@type'               => 'SoftwareApplication',
                'applicationCategory' => $context['app']['category'] ?? 'MusicApplication',
                'operatingSystem'     => $context['app']['operatingSystem'] ?? '',
                'softwareVersion'     => $context['app']['softwareVersion'] ?? null,
                'downloadUrl'         => $context['app']['downloadUrl'] ?? null,
                'offers'              => $context['app']['offers'] ?? null,
                'author'              => [
                    '@id' => home_url( '/#organization' ),
                ],
            ]
        );

        $web_page['name'] = $context['app']['name'] ?? $context['title'];
    }

    $web_page = array_filter(
        $web_page,
        static function ( $value ) {
            return null !== $value && '' !== $value;
        }
    );

    $software_url = 'en' === ( $context['lang'] ?? 'es' ) ? home_url( '/software-eng/' ) : home_url( '/software/' );
    $breadcrumb = [
        '@type'           => 'BreadcrumbList',
        '@id'             => trailingslashit( $context['canonical'] ) . '#breadcrumb',
        'itemListElement' => [
            [
                '@type'    => 'ListItem',
                'position' => 1,
                'name'     => 'Animatek',
                'item'     => home_url( '/' ),
            ],
            [
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => 'Software',
                'item'     => $software_url,
            ],
        ],
    ];

    if ( ! in_array( animatek_current_request_path(), [ 'software', 'software-eng' ], true ) ) {
        // Las páginas que cuelgan de otra (el manual, bajo la landing de NME)
        // insertan a su padre antes de aparecer ellas.
        if ( ! empty( $context['breadcrumb_parent'] ) ) {
            $breadcrumb['itemListElement'][] = [
                '@type'    => 'ListItem',
                'position' => 3,
                'name'     => $context['breadcrumb_parent']['name'],
                'item'     => $context['breadcrumb_parent']['item'],
            ];
        }

        $breadcrumb['itemListElement'][] = [
            '@type'    => 'ListItem',
            'position' => count( $breadcrumb['itemListElement'] ) + 1,
            'name'     => $context['title'],
            'item'     => $context['canonical'],
        ];
    }

    return [
        '@context' => 'https://schema.org',
        '@graph'   => [
            $organization,
            $web_page,
            $breadcrumb,
        ],
    ];
}

/** Lo que el título, la descripción y las etiquetas sociales no cubren en el software: los hreflang y sus datos. */
function animatek_render_software_seo_head(): void {
    $context = animatek_software_seo_context();

    if ( ! $context ) {
        return;
    }

    foreach ( $context['alternates'] ?? [] as $hreflang => $url ) :
        ?>
        <link rel="alternate" hreflang="<?php echo esc_attr( $hreflang ); ?>" href="<?php echo esc_url( $url ); ?>">
        <?php
    endforeach;

    ?>
    <script type="application/ld+json"><?php echo wp_json_encode( animatek_software_schema_graph( $context ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
    <?php
}
add_action( 'wp_head', 'animatek_render_software_seo_head', 2 );

/** La categoría VCV Rack y las fichas del catálogo, en los dos idiomas. */
function animatek_vcv_sitemap_urls(): array {
    if ( ! function_exists( 'animatek_vcv_modules_data' ) ) {
        require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
    }

    $urls = [ animatek_vcv_category_url( false ), animatek_vcv_category_url( true ) ];
    foreach ( animatek_vcv_modules_data() as $module ) {
        if ( ! empty( $module['catalog'] ) ) {
            $urls[] = animatek_vcv_module_url( $module, false );
            $urls[] = animatek_vcv_module_url( $module, true );
        }
    }

    return $urls;
}

function animatek_software_sitemap_urls(): array {
    return [
        home_url( '/labs/' ),
        home_url( '/sample-packs/' ),
        home_url( '/software/' ),
        home_url( '/software-eng/' ),
        home_url( '/g1-emu/' ),
        home_url( '/g1-emu-eng/' ),
        home_url( '/animatek-nme/' ),
        home_url( '/animatek-nme-eng/' ),
        home_url( '/animatek-nme/manual/' ),
        home_url( '/animatek-nme-eng/manual/' ),
        home_url( '/ultimate-ztep-zequencer/' ),
        home_url( '/ultimate-ztep-zequencer-eng/' ),
        home_url( '/ultimate-ztep-zequencer-vcvrack/' ),
        home_url( '/ultimate-ztep-zequencer-vcvrack-eng/' ),
        home_url( '/unit-d/' ),
        home_url( '/unit-d-eng/' ),
        home_url( '/oxi-cv/' ),
        home_url( '/oxi-cv-eng/' ),
        home_url( '/apc40-ctrl/' ),
        home_url( '/apc40-ctrl-eng/' ),
        home_url( '/blank-3/' ),
        home_url( '/blank-3-eng/' ),
        ...animatek_vcv_sitemap_urls(),
        home_url( '/fm1/' ),
        home_url( '/fm1-eng/' ),
        home_url( '/atek303-fm1/' ),
        home_url( '/atek303-fm1-eng/' ),
    ];
}

function animatek_render_software_sitemap(): void {
    if ( 'animatek-software-sitemap.xml' !== animatek_current_request_path() ) {
        return;
    }

    $lastmod_sources = [
        __FILE__,
        get_theme_file_path( 'inc/animatek-software-hub.php' ),
        get_theme_file_path( 'inc/animatek-nme-template.php' ),
        get_theme_file_path( 'inc/animatek-g1-emu-template.php' ),
        get_theme_file_path( 'inc/animatek-vcv-module-template.php' ),
    ];
    $lastmod = 0;

    foreach ( $lastmod_sources as $source ) {
        if ( file_exists( $source ) ) {
            $lastmod = max( $lastmod, (int) filemtime( $source ) );
        }
    }

    $lastmod = $lastmod ? gmdate( 'c', $lastmod ) : gmdate( 'c' );

    status_header( 200 );
    header( 'Content-Type: application/xml; charset=UTF-8' );

    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ( animatek_software_sitemap_urls() as $url ) {
        echo "\t<url>\n";
        echo "\t\t<loc>" . esc_url( $url ) . "</loc>\n";
        echo "\t\t<lastmod>" . esc_html( $lastmod ) . "</lastmod>\n";
        echo "\t\t<changefreq>weekly</changefreq>\n";
        echo "\t\t<priority>0.8</priority>\n";
        echo "\t</url>\n";
    }

    echo '</urlset>';
    exit;
}
add_action( 'template_redirect', 'animatek_render_software_sitemap', 0 );

function animatek_add_software_sitemap_to_robots( string $output, bool $public ): string {
    if ( ! $public ) {
        return $output;
    }

    $sitemap = 'Sitemap: ' . home_url( '/animatek-software-sitemap.xml' );

    if ( false === strpos( $output, $sitemap ) ) {
        $output = rtrim( $output ) . "\n" . $sitemap . "\n";
    }

    return $output;
}
add_filter( 'robots_txt', 'animatek_add_software_sitemap_to_robots', 10, 2 );

/**
 * Devuelve la mejor URL disponible para el panel de alumno.
 * Tutor LMS decide el slug final en ajustes, así que evitamos hardcodear /my-account/.
 */
function animatek_get_student_dashboard_url(): string {
    if ( function_exists( 'tutor_utils' ) && is_object( tutor_utils() ) && method_exists( tutor_utils(), 'tutor_dashboard_url' ) ) {
        $dashboard_url = tutor_utils()->tutor_dashboard_url();

        if ( is_string( $dashboard_url ) && $dashboard_url ) {
            return $dashboard_url;
        }
    }

    return home_url( '/academia/' );
}

/**
 * URL del login social de Google provista por Nextend Social Login.
 * En producción aparece como /wp-login.php?loginSocial=google.
 */
function animatek_get_google_login_url( string $redirect_to = '' ): string {
    $args = [
        'loginSocial' => 'google',
    ];

    if ( $redirect_to ) {
        // Nextend puede ignorarlo según configuración, pero no rompe el flujo.
        $args['redirect_to'] = $redirect_to;
    }

    return add_query_arg( $args, wp_login_url() );
}

/**
 * Tras login, prioriza redirecciones legítimas de cursos protegidos.
 * Si no hay destino claro, manda al dashboard de Tutor LMS.
 */
function animatek_login_redirect( $redirect_to, $requested_redirect_to, $user ) {
    if ( is_wp_error( $user ) || ! $user instanceof WP_User ) {
        return $redirect_to;
    }

    if ( user_can( $user, 'manage_options' ) ) {
        return admin_url();
    }

    if ( $requested_redirect_to ) {
        $safe_requested = wp_validate_redirect( $requested_redirect_to, '' );
        if ( $safe_requested && false === strpos( $safe_requested, 'wp-login.php' ) ) {
            return $safe_requested;
        }
    }

    return animatek_get_student_dashboard_url();
}
add_filter( 'login_redirect', 'animatek_login_redirect', 10, 3 );

/**
 * Redirige visitas públicas normales de wp-login.php al acceso de alumnos.
 * No toca POST, Google login, reset de contraseña, logout ni flujos internos.
 */
function animatek_redirect_plain_wp_login(): void {
    if ( is_user_logged_in() || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
        return;
    }

    if ( isset( $_GET['loginSocial'] ) || isset( $_GET['interim-login'] ) || isset( $_GET['reauth'] ) ) {
        return;
    }

    $action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : 'login';
    $allowed_actions = [
        'lostpassword',
        'retrievepassword',
        'rp',
        'resetpass',
        'logout',
        'postpass',
        'register',
        'checkemail',
        'confirm_admin_email',
    ];

    if ( in_array( $action, $allowed_actions, true ) ) {
        return;
    }

    // /entrar/ no existe como página: el acceso es el escritorio de Tutor, que enseña su formulario.
    $entrar_url = animatek_get_student_dashboard_url();

    if ( isset( $_GET['redirect_to'] ) ) {
        $redirect_to = esc_url_raw( wp_unslash( $_GET['redirect_to'] ) );
        if ( $redirect_to ) {
            $entrar_url = add_query_arg( 'redirect_to', $redirect_to, $entrar_url );
        }
    }

    wp_safe_redirect( $entrar_url );
    exit;
}
add_action( 'login_init', 'animatek_redirect_plain_wp_login' );

/**
 * Página virtual /sample-packs/ para publicar sample packs sin depender de crear
 * una página manual en WordPress. Si existe una página real con ese slug, esta
 * ruta sigue renderizando el mismo diseño.
 */
function animatek_render_virtual_sample_packs_page(): void {
    if ( is_admin() || wp_doing_ajax() ) {
        return;
    }

    if ( 'sample-packs' !== animatek_current_request_path() ) {
        return;
    }

    global $wp_query;
    if ( $wp_query instanceof WP_Query ) {
        $wp_query->is_404  = false;
        $wp_query->is_page = true;
    }

    status_header( 200 );
    get_header();
    require_once get_theme_file_path( 'inc/animatek-sample-packs-template.php' );
    animatek_sample_packs_render_page();
    get_footer();
    exit;
}
add_action( 'template_redirect', 'animatek_render_virtual_sample_packs_page', 1 );

/**
 * LiteSpeed Cache minifica mal el bundle de Tutor: la copia optimizada de
 * assets/js/tutor.js que sirve desde /wp-content/litespeed/js/ se queda sin dos
 * llaves de cierre y revienta con "SyntaxError: expected expression, got ')'".
 * Al no ejecutarse el bundle no se registra ningún listener de Tutor, así que
 * "Mostrar más" (y el resto de <a href="#"> de Tutor) navegan a la propia URL
 * con almohadilla en lugar de desplegar.
 *
 * data-no-optimize="1" es la marca que LiteSpeed respeta para dejar un script
 * tal cual viene del plugin.
 */
function animatek_skip_litespeed_optimize_tutor_js( $tag, $handle ) {
    $handles = array( 'tutor-script', 'tutor-frontend' );

    if ( ! in_array( $handle, $handles, true ) ) {
        return $tag;
    }

    if ( false !== strpos( $tag, 'data-no-optimize' ) ) {
        return $tag;
    }

    return str_replace( '<script ', '<script data-no-optimize="1" ', $tag );
}
add_filter( 'script_loader_tag', 'animatek_skip_litespeed_optimize_tutor_js', 10, 2 );

/**
 * Formulario de Brevo del VCV Rack Lab.
 *
 * Lo usan la pagina del Lab (`page-vcvrack-lab.php`) y el bloque del glosario
 * (`template-parts/glosario-lab-form.php`). Apuntan a la misma lista a proposito:
 * quien deja el email en el glosario entra en el mismo funnel y, como la clave de
 * desbloqueo se guarda por dominio, llega al Lab con la guia ya abierta.
 */
function animatek_vcv_lab_form_action(): string {
	return 'https://a2fe0a0a.sibforms.com/serve/MUIFAJ7u_rehkbgjVzfqm6y_yjiQolKzVyo89ILCoEHDPbMaV_cMfO0v8065Fa93pICNPLiCPPEbXwgp3buCV3Y2iGucvWQkLU3LJOHzTdwMuPCZ9pjadvWB1lTj2pNevi3UqD4piecNiS2IZKId7-bClPvI1UNgV6X1ajohFeK_xzUkDZdSLhNfawxaV-Gh0tQZ8UZLHUWFKRM_';
}

/** Clave de localStorage que marca que el visitante ya tiene el Lab desbloqueado. */
function animatek_vcv_lab_storage_key(): string {
	return 'vcv_lab_unlocked';
}

/**
 * Las páginas de software llevan los títulos en blanco, como las cuatro puertas: el modo
 * oscuro del tema (dark.css) pinta h1 y h2 de azul con !important en toda la web.
 */
function animatek_is_software_path( string $path = '' ): bool {
    $path = '' === $path ? animatek_current_request_path() : $path;

    return (bool) preg_match( '#^(software|animatek-nme|g1-emu|fm1|atek303-fm1|ultimate-ztep-zequencer|ultimate-ztep-zequencer-vcvrack|unit-d|apc40-ctrl|blank-?3|oxi-cv)(-eng)?(/|$)#', $path );
}

add_filter( 'body_class', static function ( array $classes ): array {
    if ( animatek_is_software_path() ) {
        $classes[] = 'animatek-software';
    }
    return $classes;
} );
