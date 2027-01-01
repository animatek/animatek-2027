<?php
/**
 * Los vídeos de las clases se entregan con un enlace temporal.
 *
 * La clase guarda la dirección fija del vídeo. Al enseñarla a un alumno matriculado se cambia por otra
 * firmada que caduca sola. Las clases de muestra conservan la suya: esas páginas se guardan en caché.
 *
 * Necesita en wp-config.php ANIMATEK_VIDEOS_CLAVE y ANIMATEK_VIDEOS_SECRETO, de un usuario que solo
 * pueda leer. Sin ellas no cambia nada.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

const ANIMATEK_VIDEOS_HOST     = 'animatekcursos.s3.us-east-2.amazonaws.com';
const ANIMATEK_VIDEOS_REGION   = 'us-east-2';
const ANIMATEK_VIDEOS_DURACION = 12 * HOUR_IN_SECONDS;

/** Firma una dirección del almacén (AWS Signature V4 en la URL). Si no es de ahí o faltan las claves, la devuelve igual. */
function animatek_video_firmar( string $url, ?int $ahora = null ): string {
    $partes = wp_parse_url( $url );
    if ( ANIMATEK_VIDEOS_HOST !== ( $partes['host'] ?? '' ) || empty( $partes['path'] ) || ! empty( $partes['query'] )
        || ! defined( 'ANIMATEK_VIDEOS_CLAVE' ) || ! defined( 'ANIMATEK_VIDEOS_SECRETO' ) || ! ANIMATEK_VIDEOS_CLAVE || ! ANIMATEK_VIDEOS_SECRETO ) {
        return $url;
    }
    $ahora  = $ahora ?? time();
    $fecha  = gmdate( 'Ymd\THis\Z', $ahora );
    $dia    = substr( $fecha, 0, 8 );
    $ambito = $dia . '/' . ANIMATEK_VIDEOS_REGION . '/s3/aws4_request';

    // En estas direcciones el «+» es un espacio; la firma lo quiere como %20.
    $ruta = implode( '/', array_map( static fn( $t ) => rawurlencode( urldecode( $t ) ), explode( '/', $partes['path'] ) ) );

    $consulta = http_build_query( array(
        'X-Amz-Algorithm'     => 'AWS4-HMAC-SHA256',
        'X-Amz-Credential'    => ANIMATEK_VIDEOS_CLAVE . '/' . $ambito,
        'X-Amz-Date'          => $fecha,
        'X-Amz-Expires'       => ANIMATEK_VIDEOS_DURACION,
        'X-Amz-SignedHeaders' => 'host',
    ), '', '&', PHP_QUERY_RFC3986 );

    $peticion = implode( "\n", array( 'GET', $ruta, $consulta, 'host:' . ANIMATEK_VIDEOS_HOST, '', 'host', 'UNSIGNED-PAYLOAD' ) );
    $texto    = implode( "\n", array( 'AWS4-HMAC-SHA256', $fecha, $ambito, hash( 'sha256', $peticion ) ) );

    $clave = 'AWS4' . ANIMATEK_VIDEOS_SECRETO;
    foreach ( array( $dia, ANIMATEK_VIDEOS_REGION, 's3', 'aws4_request' ) as $paso ) {
        $clave = hash_hmac( 'sha256', $paso, $clave, true );
    }
    return 'https://' . ANIMATEK_VIDEOS_HOST . $ruta . '?' . $consulta . '&X-Amz-Signature=' . hash_hmac( 'sha256', $texto, $clave );
}

/** Solo para quien tiene el curso, o lo edita. Las clases de muestra no lo necesitan. */
function animatek_video_para_alumno( int $clase ): bool {
    if ( ! $clase || ! is_user_logged_in() || get_post_meta( $clase, '_is_preview', true ) ) {
        return false;
    }
    if ( current_user_can( 'edit_others_posts' ) ) {
        return true;
    }
    $curso = (int) tutor_utils()->get_course_id_by_subcontent( $clase );
    return $curso && (bool) tutor_utils()->is_enrolled( $curso );
}

add_filter( 'tutor_lesson/single/video', static function ( $html ) {
    if ( ! str_contains( (string) $html, ANIMATEK_VIDEOS_HOST ) || ! animatek_video_para_alumno( (int) get_the_ID() ) ) {
        return $html;
    }
    do_action( 'litespeed_control_set_nocache', 'vídeo con enlace temporal' );
    return preg_replace_callback(
        '#(\ssrc=)(["\'])(https://' . preg_quote( ANIMATEK_VIDEOS_HOST, '#' ) . '/[^"\']+)\2#',
        static fn( $m ) => $m[1] . $m[2] . esc_url( animatek_video_firmar( html_entity_decode( $m[3], ENT_QUOTES | ENT_HTML5 ) ) ) . $m[2],
        $html
    ) ?? $html;
}, 20 );
