<?php
/**
 * Los archivos de las clases de pago solo se entregan a quien tiene el curso.
 *
 * Tutor enlaza la dirección directa de /uploads/ y WordPress la publica en su API: cualquiera podía
 * bajarlos. Aquí el enlace pasa por WordPress, que comprueba la matrícula, y la dirección directa se
 * cierra desde uploads/.htaccess. Los archivos no se mueven: al cambiar de tema todo vuelve a como estaba.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/animatek-videos-pago.php'; // Los vídeos, que no están en /uploads/.

const ANIMATEK_ARCHIVOS_MARCA = 'Animatek archivos de pago';

/** Archivo => cursos que lo llevan. Fuera los de cursos gratis y los de clases de muestra. */
function animatek_archivos_pago(): array {
    static $mapa = null;
    if ( null !== $mapa ) {
        return $mapa;
    }
    $mapa = get_transient( 'animatek_archivos_pago' );
    if ( is_array( $mapa ) || ! function_exists( 'tutor_utils' ) ) {
        return $mapa = is_array( $mapa ) ? $mapa : array();
    }
    global $wpdb;
    $mapa  = array();
    $libre = array();
    foreach ( $wpdb->get_results( "SELECT post_id, meta_value FROM $wpdb->postmeta WHERE meta_key = '_tutor_attachments' AND meta_value <> ''" ) as $fila ) {
        $id    = (int) $fila->post_id;
        $curso = tutor()->course_post_type === get_post_type( $id ) ? $id : (int) tutor_utils()->get_course_id_by_subcontent( $id );
        $pago  = $curso && animatek_curso_es_de_pago( $curso ) && ! get_post_meta( $id, '_is_preview', true );
        foreach ( array_filter( array_map( 'absint', (array) maybe_unserialize( $fila->meta_value ) ) ) as $archivo ) {
            if ( $pago ) {
                $mapa[ $archivo ][] = $curso;
            } else {
                $libre[ $archivo ] = true;
            }
        }
    }
    $mapa = array_diff_key( $mapa, $libre );
    set_transient( 'animatek_archivos_pago', $mapa, HOUR_IN_SECONDS );
    return $mapa;
}

function animatek_archivo_permitido( int $archivo ): bool {
    if ( current_user_can( 'edit_others_posts' ) ) {
        return true;
    }
    foreach ( is_user_logged_in() ? ( animatek_archivos_pago()[ $archivo ] ?? array() ) : array() as $curso ) {
        if ( tutor_utils()->is_enrolled( $curso ) ) {
            return true;
        }
    }
    return false;
}

// Al cambiar los archivos de una clase, o qué cursos son de pago, la lista se rehace.
foreach ( array( 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ) as $animatek_gancho ) {
    add_action( $animatek_gancho, static function ( $a, $b, $clave ) {
        if ( in_array( $clave, array( '_tutor_attachments', '_is_preview' ), true ) ) {
            delete_transient( 'animatek_archivos_pago' );
        }
    }, 10, 3 );
}
unset( $animatek_gancho );

// El nombre va al final porque Tutor saca de ahí el tipo de archivo.
add_filter( 'wp_get_attachment_url', static function ( $url, $id ) {
    return isset( animatek_archivos_pago()[ $id ] )
        ? home_url( '/?atk_archivo=' . (int) $id . '&nombre=' . rawurlencode( wp_basename( (string) get_attached_file( $id ) ) ) )
        : $url;
}, 20, 2 );

add_action( 'template_redirect', static function () {
    $id = absint( $_GET['atk_archivo'] ?? 0 ); // phpcs:ignore WordPress.Security.NonceVerification
    if ( ! $id ) {
        return;
    }
    defined( 'DONOTCACHEPAGE' ) || define( 'DONOTCACHEPAGE', true );
    nocache_headers();
    header( 'X-LiteSpeed-Cache-Control: no-cache' );
    header( 'X-Robots-Tag: noindex' );

    $cursos = animatek_archivos_pago()[ $id ] ?? array();
    if ( ! $cursos ) {
        wp_safe_redirect( home_url( '/cursos/' ) );
        exit;
    }
    if ( ! animatek_archivo_permitido( $id ) ) {
        wp_safe_redirect( get_permalink( $cursos[0] ) ); // La ficha tiene la compra y el acceso.
        exit;
    }
    $ruta = (string) get_attached_file( $id );
    if ( ! is_file( $ruta ) || ! is_readable( $ruta ) ) {
        wp_die( 'No encuentro este archivo. Escríbeme y te lo mando.', '', array( 'response' => 404 ) );
    }
    while ( ob_get_level() ) {
        ob_end_clean();
    }
    header( 'Content-Type: ' . ( wp_check_filetype( $ruta )['type'] ?: 'application/octet-stream' ) );
    header( 'Content-Length: ' . filesize( $ruta ) );
    header( 'Content-Disposition: attachment; filename="' . str_replace( array( '"', "\r", "\n" ), '', wp_basename( $ruta ) ) . '"' );
    header( 'X-Content-Type-Options: nosniff' );
    if ( 'HEAD' !== $_SERVER['REQUEST_METHOD'] ) {
        readfile( $ruta ); // phpcs:ignore WordPress.WP.AlternativeFunctions
    }
    exit;
}, 0 );

// La API de medios daba la lista completa, con la dirección real en «guid».
add_filter( 'rest_attachment_query', static function ( $args ) {
    if ( ! current_user_can( 'edit_others_posts' ) ) {
        $args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), array_keys( animatek_archivos_pago() ) );
    }
    return $args;
} );
add_filter( 'rest_request_before_callbacks', static function ( $respuesta, $h, $peticion ) {
    return preg_match( '#^/wp/v2/media/(\d+)#', $peticion->get_route(), $m ) && isset( animatek_archivos_pago()[ (int) $m[1] ] ) && ! current_user_can( 'edit_others_posts' )
        ? new WP_Error( 'rest_post_invalid_id', 'No existe.', array( 'status' => 404 ) )
        : $respuesta;
}, 10, 3 );

/** Cierra la dirección directa. Va por nombre: es el mismo tipo de regla que el hosting ya usa en esa carpeta. */
function animatek_archivos_cerrar(): void {
    $nombres = array();
    foreach ( array_keys( animatek_archivos_pago() ) as $id ) {
        $nombres[] = wp_basename( (string) get_attached_file( $id ) );
    }
    $nombres = array_unique( array_filter( $nombres ) );
    sort( $nombres );
    $reglas = $nombres ? array_merge(
        array( '<FilesMatch "^(' . implode( '|', array_map( static fn( $n ) => str_replace( '"', '', preg_quote( $n ) ), $nombres ) ) . ')$">' ),
        array( 'Require all denied', '</FilesMatch>' )
    ) : array();
    $huella = md5( implode( "\n", $reglas ) );
    $htaccess = wp_get_upload_dir()['basedir'] . '/.htaccess';
    if ( get_option( 'animatek_archivos_cerrados' ) === $huella && ( ! $reglas || str_contains( (string) @file_get_contents( $htaccess ), $reglas[0] ) ) ) {
        return;
    }
    require_once ABSPATH . 'wp-admin/includes/misc.php';
    if ( insert_with_markers( $htaccess, ANIMATEK_ARCHIVOS_MARCA, $reglas ) ) {
        update_option( 'animatek_archivos_cerrados', $huella );
        return;
    }
    add_action( 'admin_notices', static function () {
        echo '<div class="notice notice-error"><p>No he podido cerrar los archivos de las clases de pago: revisa los permisos de <code>uploads/.htaccess</code>.</p></div>';
    } );
}
add_action( 'admin_init', static function () {
    if ( ! wp_doing_ajax() && current_user_can( 'manage_options' ) && function_exists( 'tutor_utils' ) ) {
        animatek_archivos_cerrar();
    }
} );

// Sin este tema los enlaces vuelven a ser directos: si la regla se quedara, los alumnos no podrían bajar nada.
add_action( 'switch_theme', static function () {
    require_once ABSPATH . 'wp-admin/includes/misc.php';
    insert_with_markers( wp_get_upload_dir()['basedir'] . '/.htaccess', ANIMATEK_ARCHIVOS_MARCA, array() );
    delete_option( 'animatek_archivos_cerrados' );
    delete_transient( 'animatek_archivos_pago' );
} );
