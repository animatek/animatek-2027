<?php
/**
 * Cursos de Tutor LMS dentro del tema: ficha, aula, acceso y cuenta.
 *
 * Tutor sigue mandando en matrículas, permisos, vídeos, progreso y formularios. Aquí solo
 * se añaden piezas con sus ganchos y se quitan pantallas intermedias. El aspecto está en
 * resources/css/aula.css. Parte de la adaptación de Tutor que hizo animatek-studio.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

function animatek_es_curso(): bool {
    return function_exists( 'tutor' ) && is_singular( tutor()->course_post_type );
}

function animatek_es_aula(): bool {
    return function_exists( 'tutor_utils' ) && ! animatek_es_curso()
        && ( is_singular( tutor()->lesson_post_type )
            || ( method_exists( tutor_utils(), 'is_learning_area' ) && tutor_utils()->is_learning_area() ) );
}

function animatek_es_cuenta(): bool {
    return function_exists( 'tutor_utils' ) && is_page() && (int) tutor_utils()->dashboard_page_id() === get_queried_object_id();
}

/** El tema marca la página: la barra de Labs y el pie grande sobran dentro del aula y de la cuenta. */
function animatek_es_zona_alumno(): bool {
    return animatek_es_aula() || animatek_es_cuenta();
}

add_filter( 'body_class', function ( $clases ) {
    if ( animatek_es_curso() ) { $clases[] = 'atk-curso'; }
    if ( animatek_es_aula() ) { $clases[] = 'atk-aula'; }
    if ( animatek_es_cuenta() ) { $clases[] = 'atk-cuenta-pagina'; }
    return $clases;
} );

/* ---------- Menos pantallas ---------- */

// El anuncio «Your learning experience just got a whole lot better» tapaba la primera clase.
add_filter( 'get_user_metadata', function ( $valor, $id, $clave ) {
    return '_tutor_tour_completed' === $clave ? array( '1' ) : $valor;
}, 10, 3 );

// La cuenta va dentro de la web, con su cabecera. Solo al pintar: no se guarda en los ajustes.
add_filter( 'option_tutor_option', function ( $opciones ) {
    if ( ! is_admin() && ! wp_is_serving_rest_request() && is_array( $opciones ) ) {
        $opciones['show_dashboard_site_header'] = 'on';
    }
    return $opciones;
} );
add_filter( 'tutor_theme_header_selector', fn() => '.atk-top' );

// Con sesión pero sin el curso, Tutor enseña un aviso con un botón a la ficha: se va directo a ella.
add_action( 'template_redirect', function () {
    if ( ! is_user_logged_in() || ! function_exists( 'tutor' ) || is_preview() ) {
        return;
    }
    $tipos = array_filter( array( tutor()->lesson_post_type, tutor()->quiz_post_type, tutor()->assignment_post_type ?? '' ) );
    if ( ! is_singular( $tipos ) ) {
        return;
    }
    $id    = get_queried_object_id();
    $curso = (int) tutor_utils()->get_course_id_by_subcontent( $id );
    if ( ! $curso || ! class_exists( '\Tutor\Models\CourseModel' ) ) {
        return;
    }
    $acceso = \Tutor\Models\CourseModel::has_course_content_access( array(
        'current_post_type' => get_post_type( $id ),
        'current_post_id'   => $id,
        'course_id'         => $curso,
        'is_public'         => \TUTOR\Course_List::is_public( $curso ),
        'is_enrolled'       => \Tutor\Models\EnrollmentModel::is_enrolled( $curso ),
    ) );
    if ( ! $acceso && wp_safe_redirect( get_permalink( $curso ) ) ) {
        exit;
    }
}, 20 );

/**
 * En las tarjetas, quien ya tiene el curso va a su ficha: ahí están el progreso, el temario y el botón de seguir.
 */
add_filter( 'animatek_cursos', function ( array $cursos ): array {
    if ( is_admin() || ! is_user_logged_in() || ! function_exists( 'tutor_utils' ) ) {
        return $cursos;
    }
    foreach ( $cursos as &$curso ) {
        $post = get_page_by_path( $curso['slug'], OBJECT, tutor()->course_post_type );
        if ( ! $post || ! tutor_utils()->is_enrolled( $post->ID ) ) {
            continue;
        }
        $curso['url'] = get_permalink( $post );
        $curso['cta'] = 'Ver el curso';
        $curso['mio'] = true;
    }
    return $cursos;
} );

/* ---------- Carátulas ---------- */

/** La carátula del catálogo para un curso de Tutor, o '' si el curso no está en él. */
function animatek_curso_caratula( $post ): string {
    static $por_slug = null;
    if ( ! function_exists( 'tutor' ) || is_admin() || tutor()->course_post_type !== get_post_type( $post ) ) {
        return '';
    }
    if ( null === $por_slug ) {
        require_once get_theme_file_path( 'inc/animatek-cursos.php' );
        $por_slug = array_column( animatek_cursos(), 'imagen', 'slug' );
    }
    return $por_slug[ get_post_field( 'post_name', $post ) ] ?? '';
}

// La ficha, el listado y la cuenta usan el mismo dibujo. En WordPress se queda la imagen destacada, que es la
// que sale al compartir el enlace (las redes no admiten SVG).
add_filter( 'post_thumbnail_url', function ( $url, $post ) {
    return animatek_curso_caratula( $post ) ?: $url;
}, 10, 2 );
add_filter( 'tutor_course_thumb_url', function ( $url, $id ) {
    return animatek_curso_caratula( $id ) ?: $url;
}, 10, 2 );
add_filter( 'post_thumbnail_html', function ( $html, $id ) {
    $dibujo = $html ? animatek_curso_caratula( $id ) : '';
    return $dibujo ? '<img src="' . esc_url( $dibujo ) . '" alt="" width="960" height="640">' : $html;
}, 10, 2 );

/* ---------- Ficha del curso ---------- */

/** Nivel y duración, según los ajustes de Tutor. */
function animatek_curso_datos( int $id ): string {
    $datos = array();
    if ( get_tutor_option( 'enable_course_level', true ) ) {
        $datos[] = get_tutor_course_level( $id );
    }
    if ( get_tutor_option( 'enable_course_duration' ) ) {
        $datos[] = trim( wp_strip_all_tags( str_replace( '</span><span', '</span> <span', (string) get_tutor_course_duration_context( $id, true ) ) ) );
        $datos[] = preg_replace( '/(?<=\d) m$/', ' min', (string) array_pop( $datos ) );
    }
    return implode( ' · ', array_filter( $datos ) );
}

/** Primera clase abierta del curso, o 0 si no tiene ninguna. */
function animatek_curso_muestra( int $id ): int {
    global $wpdb;
    return (int) $wpdb->get_var( $wpdb->prepare(
        "SELECT l.ID FROM $wpdb->posts t
         JOIN $wpdb->posts l ON l.post_parent = t.ID AND l.post_type = %s AND l.post_status = 'publish'
         JOIN $wpdb->postmeta m ON m.post_id = l.ID AND m.meta_key = '_is_preview' AND m.meta_value = '1'
         WHERE t.post_parent = %d AND t.post_type = 'topics' ORDER BY t.menu_order, l.menu_order LIMIT 1",
        tutor()->lesson_post_type,
        $id
    ) );
}

add_action( 'tutor_course/single/before/wrap', function () {
    if ( animatek_es_curso() ) {
        echo '<nav class="atk-wrap atk-miga atk-curso__miga" aria-label="Migas"><a href="' . esc_url( home_url( '/academia/' ) ) . '">Cursos</a> / <span aria-current="page">'
            . esc_html( get_the_title( get_queried_object_id() ) ) . '</span></nav>';
    }
} );

add_action( 'tutor_course/single/before/inner-wrap', function () {
    $id = get_queried_object_id();
    if ( animatek_es_curso() && has_excerpt( $id ) && ! post_password_required( $id ) ) {
        echo '<p class="atk-curso__intro">' . esc_html( wp_strip_all_tags( get_the_excerpt( $id ) ) ) . '</p>';
    }
} );

// La portada encabeza la caja de acceso. Sin vídeo, Tutor ya la pone a la izquierda y ahí se oculta.
add_action( 'tutor_course/single/before/sidebar', function () {
    if ( animatek_es_curso() && has_post_thumbnail( get_queried_object_id() ) ) {
        echo '<div class="atk-curso__portada">' . get_the_post_thumbnail( get_queried_object_id(), 'large', array( 'alt' => '', 'loading' => 'eager' ) ) . '</div>';
    }
} );

// Se puede probar antes de comprar.
add_action( 'tutor_course/single/entry/after', function ( $id ) {
    if ( ! animatek_es_curso() || tutor_utils()->is_enrolled( $id ) ) {
        return;
    }
    $muestra = animatek_curso_muestra( (int) $id );
    if ( $muestra ) {
        echo '<a class="tutor-btn tutor-btn-outline-primary tutor-btn-block atk-curso__muestra" href="' . esc_url( get_permalink( $muestra ) ) . '">Ver una clase gratis</a>';
    }
} );

// Las dudas, al lado del botón. Quien ya tiene el curso pregunta dentro.
add_action( 'tutor_course/single/entry/after', function ( $id ) {
    if ( animatek_es_curso() && ! tutor_utils()->is_enrolled( $id ) ) {
        echo '<p class="atk-curso__dudas">' . ( animatek_curso_es_de_pago( (int) $id ) ? '¿Dudas antes de comprar?' : '¿Dudas con el curso?' )
            . ' <a href="' . esc_url( home_url( '/contacto/#cita' ) ) . '">Escríbeme</a></p>';
    }
}, 20 );

add_action( 'tutor_course/single/after/sidebar', function () {
    if ( animatek_es_curso() ) {
        echo '<div class="atk-curso__ayuda"><h3>¿Lo vemos juntos?</h3><p>Trae tu proyecto a una clase individual y resolvemos lo que se te resista.</p><a class="atk-enlace" href="'
            . esc_url( home_url( '/clases-privadas/' ) ) . '">Ver clases 1 a 1</a></div>';
    }
} );

/* ---------- Cursos de pago ---------- */

/** Los cursos que cobra SureCart: la matrícula llega con la compra, no desde el botón de Tutor. */
function animatek_curso_es_de_pago( int $id ): bool {
    static $memoria = array();
    if ( isset( $memoria[ $id ] ) ) {
        return $memoria[ $id ];
    }
    global $wpdb;
    $tabla   = $wpdb->prefix . 'surecart_integrations';
    $errores = $wpdb->suppress_errors();
    $pago    = (bool) $wpdb->get_var( $wpdb->prepare( "SELECT 1 FROM {$tabla} WHERE integration_id = %d AND provider = 'surecart/tutor-course' LIMIT 1", $id ) ); // phpcs:ignore WordPress.DB
    $wpdb->suppress_errors( $errores );
    require_once __DIR__ . '/animatek-cursos.php';
    foreach ( $pago ? array() : animatek_cursos() as $curso ) {
        $pago = $pago || ( null !== ( $curso['precio'] ?? null ) && get_post_field( 'post_name', $id ) === $curso['slug'] );
    }
    return $memoria[ $id ] = $pago;
}

// Solo se cierran las vías por las que un alumno se apunta a sí mismo. SureCart, OttoKit y las
// matrículas a mano del panel no pasan por aquí: quien paga entra como siempre.
add_filter( 'tutor_allow_course_enrollment', function ( $permitido, $id ) {
    // phpcs:disable WordPress.Security.NonceVerification -- solo se mira qué se está pidiendo; el nonce lo comprueba Tutor.
    $formulario = '_tutor_course_enroll_now' === ( $_POST['tutor_course_action'] ?? '' );
    $ajax       = wp_doing_ajax() && in_array( $_REQUEST['action'] ?? '', array( 'tutor_course_enrollment', 'tutor_handle_api_calls' ), true );
    // phpcs:enable
    return ( $formulario || $ajax ) && animatek_curso_es_de_pago( (int) $id ) ? false : $permitido;
}, 20, 2 );
add_filter( 'tutor_allow_guest_attempt_enrollment', fn( $permitido, $id ) => animatek_curso_es_de_pago( (int) $id ) ? false : $permitido, 20, 2 );

// Si la caja de SureCart no sale, Tutor enseñaría «Gratis» y «Inscribirse». Se pone el precio y el pago directo, y sin ellos, un aviso.
add_filter( 'tutor/course/single/entry-box/free', function ( $html, $id ) {
    if ( ! str_contains( (string) $html, '_tutor_course_enroll_now' ) || ! animatek_curso_es_de_pago( (int) $id ) ) {
        return $html;
    }
    $curso = animatek_curso_del_catalogo( (int) $id );
    if ( ! empty( $curso['pago'] ) ) {
        return '<p class="atk-curso__precio">' . esc_html( animatek_curso_precio( $curso )['importe'] ) . '</p><a class="tutor-btn tutor-btn-primary tutor-btn-lg tutor-btn-block" href="' . esc_url( $curso['pago'] ) . '">Comprar el curso</a>';
    }
    return '<p class="atk-curso__sincompra">La compra no responde ahora mismo. Prueba en unos minutos o <a href="' . esc_url( home_url( '/contacto/' ) ) . '">escríbeme</a>.</p>';
}, 99, 2 );

/** La entrada del catálogo de un curso de Tutor, o [] si no está. */
function animatek_curso_del_catalogo( int $id ): array {
    require_once __DIR__ . '/animatek-cursos.php';
    return array_column( animatek_cursos(), null, 'slug' )[ get_post_field( 'post_name', $id ) ] ?? array();
}

// El texto y los logros salen del catálogo; un curso que no esté ahí enseña los de Tutor.
add_filter( 'tutor_course_about_content', function ( $texto ) {
    $ficha = animatek_curso_del_catalogo( (int) get_the_ID() )['ficha']['texto'] ?? array();
    return $ficha ? '<p>' . implode( '</p><p>', array_map( 'esc_html', $ficha ) ) . '</p>' : $texto;
} );
add_filter( 'tutor_course/single/benefits', fn( $lista, $id ) => is_admin() ? $lista : ( animatek_curso_del_catalogo( (int) $id )['ficha']['logros'] ?? $lista ), 10, 2 );

// En las demás listas hay marcas de Markdown: «## Lo que necesitas», «- Un ordenador».
foreach ( array( 'requirements', 'target_audience', 'material_includes' ) as $atk_lista ) {
    add_filter( "tutor_course/single/$atk_lista", fn( $lista ) => is_admin() || ! is_array( $lista ) ? $lista : preg_replace( '/^[-*•]\s+/u', '', array_filter( (array) $lista, fn( $x ) => ! str_starts_with( $x, '#' ) ) ) );
}

// «Principiante» en la caja e «Intermedio» al lado: manda el catálogo. Y la fecha, en su orden.
add_filter( 'tutor/course/single/sidebar/metadata', function ( $datos, $id ) {
    $nivel = array_values( array_intersect( animatek_curso_del_catalogo( (int) $id )['meta'] ?? array(), array( 'Principiante', 'Intermedio', 'Avanzado' ) ) )[0] ?? '';
    foreach ( $datos as &$dato ) {
        if ( 'tutor-icon-level' === $dato['icon_class'] && $nivel ) {
            $dato['value'] = $nivel;
        } elseif ( 'tutor-icon-refresh-o' === $dato['icon_class'] && $dato['value'] ) {
            $dato['value'] = 'Actualizado en ' . get_the_modified_date( 'F \d\e Y', $id );
        }
    }
    return $datos;
}, 10, 2 );

// El título de la ficha es el único h1; en el texto de los cursos hay alguno más.
add_filter( 'the_content', fn( $html ) => animatek_es_curso() ? preg_replace( '#<(/?)h1(?=[\s>])#i', '<$1h2', $html ) : $html, 20 );

/* ---------- Aula ---------- */

// Tutor llega a este gancho después de comprobar el acceso. La vista nueva y la clásica usan ganchos distintos.
function animatek_clase_titulo(): void {
    static $puesto = false;
    if ( $puesto || ! is_singular( tutor()->lesson_post_type ) ) {
        return;
    }
    $puesto = true;
    $id     = get_queried_object_id();
    $bloque = get_the_title( wp_get_post_parent_id( $id ) );
    echo '<header class="atk-clase__cab"><p>' . esc_html( $bloque ) . '</p><h1>' . esc_html( get_the_title( $id ) ) . '</h1></header>';
}
add_action( 'init', function () {
    if ( function_exists( 'tutor' ) ) {
        add_action( 'tutor_single_content_' . tutor()->lesson_post_type, 'animatek_clase_titulo', 5 );
        add_action( 'tutor_lesson_before_the_content', 'animatek_clase_titulo', 5 );
    }
} );

/* ---------- Acceso ---------- */

// En una clase cerrada, quien no tiene el curso necesita la salida hacia él.
add_action( 'tutor_after_login_form', function () {
    if ( ! animatek_es_aula() ) {
        return;
    }
    $curso = (int) tutor_utils()->get_course_id_by_subcontent( get_queried_object_id() );
    if ( $curso ) {
        echo '<p class="atk-acceso__curso">Esta clase es del curso <a href="' . esc_url( get_permalink( $curso ) ) . '">' . esc_html( get_the_title( $curso ) ) . '</a>.</p>';
    }
} );

// Tutor pinta el saludo como un texto suelto: para los lectores de pantalla la página no tenía título.
add_action( 'tutor/template/login/before/wrap', 'animatek_acceso_titulo' );
function animatek_acceso_titulo(): void {
    if ( animatek_es_cuenta() ) {
        echo '<h1 class="screen-reader-text">Entrar en tu cuenta</h1>';
    }
}

// Al llegar desde wp-login.php con un destino pendiente, el formulario de Tutor lo respeta.
add_filter( 'tutor_after_login_redirect_url', function ( $url ) {
    $destino = isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : '';
    return $destino ? wp_validate_redirect( $destino, $url ) : $url;
} );

/* ---------- Tienda ---------- */

// Un producto puede traer elegida la plantilla de SureCart, que no lleva el estilo del tema.
add_filter( 'template_include', function ( $plantilla ) {
    return is_singular( 'sc_product' ) ? get_theme_file_path( 'single-sc_product.php' ) : $plantilla;
}, 99 );

/* ---------- Textos sin traducir ---------- */

// La traducción de Tutor y de SureCart viene incompleta. Solo se cubre lo que sigue en inglés.
add_filter( 'gettext', function ( $texto, $original, $dominio ) {
    if ( $texto !== $original || ! in_array( $dominio, array( 'tutor', 'tutor-pro', 'surecart' ), true ) || 0 !== strpos( determine_locale(), 'es' ) ) {
        return $texto;
    }
    static $es = array(
        'Notes'                                => 'Notas',
        'Video Notes'                          => 'Notas del vídeo',
        'Take Note'                            => 'Tomar nota',
        'Save Note'                            => 'Guardar nota',
        'No Notes Have Been Added!'            => 'Aún no hay notas',
        'Use notes to save key ideas as you watch' => 'Usa las notas para guardar ideas mientras ves la clase',
        'Cancel'                               => 'Cancelar',
        'Save'                                 => 'Guardar',
        'All'                                  => 'Todas',
        'Filters'                              => 'Filtros',
        'Filter'                               => 'Filtrar',
        'Collections'                          => 'Colecciones',
        'Certificate of completion'            => 'Certificado al terminar',
        'Billing Address'                      => 'Dirección de facturación',
    );
    return $es[ $original ] ?? $texto;
}, 20, 3 );

// En las subpáginas del escritorio, Tutor saca el título de la pestaña de la dirección, en inglés.
add_filter( 'pre_get_document_title', static function ( $titulo ) {
    if ( ! preg_match( '#^escritorio/(?:courses|account)/([a-z-]+)$#', animatek_current_request_path(), $m ) ) {
        return $titulo;
    }
    $es = array(
        'active-courses'    => 'Cursos en marcha',
        'completed-courses' => 'Cursos terminados',
        'wishlist'          => 'Lista de deseos',
        'my-quiz-attempts'  => 'Mis exámenes',
        'profile'           => 'Mi perfil',
        'settings'          => 'Ajustes de la cuenta',
        'reviews'           => 'Mis valoraciones',
        'billing'           => 'Pagos',
    );
    return isset( $es[ $m[1] ] ) ? $es[ $m[1] ] . ' - ' . get_bloginfo( 'name' ) : $titulo;
}, 1000 );

// Tutor pinta la imagen de la ficha sin alt y sin filtro para ponerlo.
add_action( 'template_redirect', static function () {
    if ( is_singular( 'courses' ) ) {
        $nombre = esc_attr( wp_strip_all_tags( get_the_title() ) );
        ob_start( static fn( $html ) => preg_replace( '#(<div class="tutor-course-thumbnail">\s*<img src="[^"]*") />#', '$1 alt="' . $nombre . '" width="960" height="640">', $html, 1 ) ?? $html );
    }
} );
