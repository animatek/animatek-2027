<?php
/**
 * Los datos de las cuentas no salen de la web.
 *
 * Tutor daba a cualquiera el nombre y el usuario de cada cuenta (/wp-json/tutor/v1/author-information/<n>)
 * y una ficha pública por alumno en /profile/. Solo quien da clases tiene ficha pública.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

/** Quien publica cursos es una persona pública en la web; el resto, no. */
function animatek_es_docente( int $id ): bool {
    return $id && function_exists( 'tutor' ) && count_user_posts( $id, tutor()->course_post_type, true ) > 0;
}

// Tutor deja de enlazar las fichas de alumno.
add_filter( 'student_public_profile_layout', static fn( $valor ) => is_admin() ? $valor : 'private' );

add_action( 'template_redirect', static function () {
    global $wp_query;
    $nombre = $wp_query->query['tutor_profile_username'] ?? '';
    if ( ! $nombre ) {
        return;
    }
    $cuenta = get_user_by( 'slug', sanitize_title( $nombre ) );
    if ( $cuenta && ( animatek_es_docente( $cuenta->ID ) || get_current_user_id() === $cuenta->ID || current_user_can( 'list_users' ) ) ) {
        return;
    }
    unset( $wp_query->query['tutor_profile_username'] ); // Si no, Tutor pinta su plantilla encima del 404.
    $wp_query->set_404();
    status_header( 404 );
    nocache_headers();
}, 0 );

add_filter( 'rest_request_before_callbacks', static function ( $respuesta, $h, $peticion ) {
    if ( current_user_can( 'edit_others_posts' ) ) {
        return $respuesta;
    }
    $ruta   = $peticion->get_route();
    $ficha  = preg_match( '#^/tutor/v1/author-information/(\d+)#i', $ruta, $m ) && ! animatek_es_docente( (int) $m[1] );
    $listar = preg_match( '#^/wp/v2/users(/(?!me\b)|$)#i', $ruta );
    return $ficha || $listar ? new WP_Error( 'rest_user_invalid_id', 'No existe.', array( 'status' => 404 ) ) : $respuesta;
}, 10, 3 );

/** Quita de una respuesta lo que sirve para entrar en una cuenta. */
function animatek_sin_datos_de_cuenta( $dato ) {
    if ( is_object( $dato ) ) {
        $dato = get_object_vars( $dato );
    }
    if ( ! is_array( $dato ) ) {
        return $dato;
    }
    unset( $dato['user_login'], $dato['user_nicename'], $dato['user_email'], $dato['user_pass'], $dato['user_activation_key'] );
    return array_map( 'animatek_sin_datos_de_cuenta', $dato );
}
add_filter( 'rest_post_dispatch', static function ( $respuesta, $servidor, $peticion ) {
    if ( $respuesta instanceof WP_REST_Response && str_starts_with( $peticion->get_route(), '/tutor/v1/' ) && ! is_user_logged_in() && 'GET' === $peticion->get_method() ) {
        $respuesta->set_data( animatek_sin_datos_de_cuenta( $respuesta->get_data() ) );
    }
    return $respuesta;
}, 10, 3 );

// Que otra web no pueda meter esta en un marco para engañar con los clics, y dos cabeceras más de rutina.
add_action( 'send_headers', static function () {
    if ( ! headers_sent() ) {
        header( 'X-Frame-Options: SAMEORIGIN' );
        header( 'X-Content-Type-Options: nosniff' );
        header( 'Referrer-Policy: strict-origin-when-cross-origin' );
    }
} );
