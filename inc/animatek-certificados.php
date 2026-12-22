<?php
/**
 * Certificados de los cursos, sin Tutor Pro.
 *
 * Tutor gratuito ya guarda quién termina cada curso, cuándo y con qué código (comentario «course_completed»).
 * Aquí se enseña en /certificado/<código>/. Es el mismo código que usaba Tutor Pro: los enlaces antiguos,
 * con ?cert_hash=, siguen valiendo. No se guarda nada nuevo.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

function animatek_certificado_url( string $codigo ): string {
    return home_url( '/certificado/' . $codigo . '/' );
}

/** Todo lo que sale en el papel, o null si el código no existe. */
function animatek_certificado( string $codigo ): ?array {
    global $wpdb;
    if ( ! preg_match( '/^[A-Za-z0-9]{12,40}$/', $codigo ) ) {
        return null;
    }
    $fila = $wpdb->get_row( $wpdb->prepare(
        "SELECT user_id, comment_post_ID, comment_date, comment_content FROM $wpdb->comments
         WHERE comment_type = 'course_completed' AND comment_agent = 'TutorLMSPlugin' AND comment_content = %s LIMIT 1",
        $codigo
    ) );
    $alumno = $fila ? get_userdata( (int) $fila->user_id ) : false;
    $curso  = $fila ? get_post( (int) $fila->comment_post_ID ) : null;
    if ( ! $alumno || ! $curso || ! hash_equals( $fila->comment_content, $codigo ) ) {
        return null;
    }

    // En algunas cuentas el nombre visible es el correo: ese no se enseña nunca.
    $nombre = trim( $alumno->first_name . ' ' . $alumno->last_name ) ?: trim( $alumno->display_name );
    $falta  = '' === $nombre || str_contains( $nombre, '@' );

    require_once __DIR__ . '/animatek-cursos.php';
    $catalogo = current( array_filter( animatek_cursos(), static fn( $c ) => $c['slug'] === $curso->post_name ) ) ?: array();
    $respaldo = str_contains( $curso->post_name, 'bitwig' ) ? 'bitwig' : 'vcv-rack';

    return array(
        'codigo' => $codigo,
        'alumno' => (int) $alumno->ID,
        'nombre' => $falta ? 'Estudiante de Animatek' : $nombre,
        'falta'  => $falta,
        'curso'  => get_the_title( $curso ),
        'ficha'  => 'publish' === $curso->post_status ? get_permalink( $curso ) : '',
        'imagen' => $catalogo['imagen'] ?? get_theme_file_uri( "images/cursos/$respaldo.svg" ),
        'fecha'  => mysql2date( 'j \d\e F \d\e Y', $fila->comment_date ),
        'url'    => animatek_certificado_url( $codigo ),
    );
}

/** Los de una cuenta: título del curso y enlace, el más reciente primero. */
function animatek_certificados_de( int $alumno ): array {
    global $wpdb;
    $filas = $alumno ? $wpdb->get_results( $wpdb->prepare(
        "SELECT comment_post_ID AS curso, comment_content AS codigo, comment_date AS fecha FROM $wpdb->comments
         WHERE comment_type = 'course_completed' AND comment_agent = 'TutorLMSPlugin' AND user_id = %d ORDER BY comment_date DESC",
        $alumno
    ) ) : array();
    return array_filter( $filas, static fn( $f ) => (bool) get_post( (int) $f->curso ) );
}

/** El enlace al certificado de quien está dentro, si ha terminado ese curso. */
function animatek_certificado_enlace( int $curso, string $clases = 'atk-enlace' ): string {
    $hecho = is_user_logged_in() ? tutor_utils()->is_completed_course( $curso, get_current_user_id() ) : false;
    return $hecho && ! empty( $hecho->completed_hash )
        ? '<a class="' . esc_attr( $clases ) . '" href="' . esc_url( animatek_certificado_url( $hecho->completed_hash ) ) . '">Ver mi certificado</a>'
        : '';
}

/* ---------- La página ---------- */

add_action( 'template_redirect', static function () {
    if ( is_admin() || wp_doing_ajax() ) {
        return;
    }
    $ruta = animatek_current_request_path();

    // phpcs:disable WordPress.Security.NonceVerification -- son enlaces públicos.
    $pedido = $_GET['cert_hash'] ?? ( 'certificado' === $ruta ? ( $_GET['codigo'] ?? '' ) : '' );
    // phpcs:enable
    $pedido = is_string( $pedido ) ? preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $pedido ) ) : '';
    if ( '' !== $pedido ) {
        wp_safe_redirect( animatek_certificado_url( $pedido ), 'certificado' === $ruta ? 302 : 301 );
        exit;
    }
    if ( preg_match( '#^tutor-certificate(-verification)?(-\d+)?$#', $ruta ) ) {
        wp_safe_redirect( home_url( '/certificado/' ), 301 );
        exit;
    }
    if ( ! preg_match( '#^certificado(?:/([A-Za-z0-9]+))?$#', $ruta, $m ) ) {
        return;
    }

    $codigo      = $m[1] ?? '';
    $certificado = $codigo ? animatek_certificado( $codigo ) : null;
    $titulo      = $certificado ? 'Certificado de ' . $certificado['curso'] . ' | Animatek' : 'Comprobar un certificado | Animatek';

    global $wp_query;
    $wp_query->is_404  = false;
    $wp_query->is_page = true;
    status_header( $codigo && ! $certificado ? 404 : 200 );
    nocache_headers(); // El nombre se puede corregir y tiene que verse al momento.
    header( 'X-LiteSpeed-Cache-Control: no-cache' );
    header( 'X-Robots-Tag: noindex' );
    foreach ( array( 'pre_get_document_title', 'rank_math/frontend/title' ) as $gancho ) {
        add_filter( $gancho, static fn() => $titulo, 99 );
    }
    add_filter( 'rank_math/frontend/description', static fn() => 'Certificado de curso emitido por Animatek.', 99 );

    get_header();
    get_template_part( 'template-parts/certificado', null, array( 'certificado' => $certificado, 'codigo' => $codigo ) );
    get_footer();
    exit;
}, 1 );

/* ---------- Dónde lo encuentra el alumno ---------- */

// Mientras Tutor Pro siga instalado, sus botones ya llevan aquí por ?cert_hash=. Al quitarlo salen estos.
add_action( 'init', static function () {
    if ( defined( 'TUTOR_PRO_VERSION' ) || ! function_exists( 'tutor_utils' ) ) {
        return;
    }
    add_action( 'tutor_course/single/actions_btn_group/before', static function () {
        echo animatek_certificado_enlace( (int) get_the_ID(), 'tutor-btn tutor-btn-primary tutor-btn-block atk-certificado-boton' ); // phpcs:ignore WordPress.Security.EscapeOutput
    } );
    add_action( 'tutor_course_action_btn', static function ( $curso ) {
        echo animatek_certificado_enlace( (int) $curso ); // phpcs:ignore WordPress.Security.EscapeOutput
    } );
    add_action( 'tutor_learning_area_before_course_info', static function ( $curso ) {
        $enlace = animatek_certificado_enlace( (int) $curso, 'btn-primary' );
        echo $enlace ? '<div class="atk-certificado-hecho"><p><strong>¡Curso terminado!</strong> Ya tienes tu certificado.</p>' . $enlace . '</div>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput
    } );
    add_filter( 'tutor/course/single/sidebar/metadata', static function ( $datos ) {
        $datos[] = array( 'icon_class' => 'tutor-icon-ribbon-o', 'label' => 'Certificado', 'value' => 'Certificado al terminar' );
        return $datos;
    }, 10 );
} );

/** «Tus certificados» en el escritorio. Sin ninguno, no ocupa sitio. */
function animatek_certificados_escritorio(): void {
    $lista = animatek_certificados_de( get_current_user_id() );
    if ( ! $lista ) {
        return;
    }
    echo '<section class="atk-certificados"><h2>Tus certificados</h2><ul>';
    foreach ( $lista as $c ) {
        printf(
            '<li><span><strong>%s</strong><small>%s</small></span><a class="atk-enlace" href="%s">Ver certificado<span class="screen-reader-text"> de %1$s</span></a></li>',
            esc_html( get_the_title( (int) $c->curso ) ),
            esc_html( mysql2date( 'j \d\e F \d\e Y', $c->fecha ) ),
            esc_url( animatek_certificado_url( $c->codigo ) )
        );
    }
    echo '</ul></section>';
}
