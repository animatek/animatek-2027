<?php
/**
 * Miniaturas en WebP para los listados. Junto a cada tamaño JPG o PNG se guarda su copia
 * «foto-768x432.jpg.webp»: el original no se toca. Las copias se hacen en segundo plano y,
 * mientras no están, se sirve la imagen de siempre.
 */
defined( 'ABSPATH' ) || exit;

/** Los archivos de una foto que salen en los listados: la completa y sus tamaños. */
function animatek_webp_archivos( int $id ): array {
    $meta     = wp_get_attachment_metadata( $id );
    $original = get_attached_file( $id );
    if ( ! $original || empty( $meta['sizes'] ) || ! in_array( get_post_mime_type( $id ), [ 'image/jpeg', 'image/png' ], true ) ) {
        return [];
    }
    $tamanos = array_map( static fn( $t ) => dirname( $original ) . '/' . $t['file'], $meta['sizes'] );
    return array_values( array_unique( [ $original, ...array_values( $tamanos ) ] ) );
}

/** El HTML de una foto, con las direcciones de los tamaños que ya tienen copia en WebP. */
function animatek_foto_webp( string $html, int $id ): string {
    $faltan = false;
    foreach ( $html ? animatek_webp_archivos( $id ) : [] as $archivo ) {
        if ( is_file( "$archivo.webp" ) ) {
            // Una copia vacía es una foto que en WebP no pesa menos: se queda como estaba.
            if ( filesize( "$archivo.webp" ) ) {
                $nombre = basename( $archivo );
                $html   = preg_replace( '~/' . preg_quote( $nombre, '~' ) . '(?=[\s"])~', "/$nombre.webp", $html );
            }
        } elseif ( is_file( $archivo ) ) {
            $faltan = true;
        }
    }
    if ( $faltan && wp_image_editor_supports( [ 'mime_type' => 'image/webp' ] ) && ! wp_next_scheduled( 'animatek_webp', [ $id ] ) ) {
        wp_schedule_single_event( time(), 'animatek_webp', [ $id ] );
    }
    return $html;
}

add_action( 'animatek_webp', function ( $id ): void {
    foreach ( animatek_webp_archivos( (int) $id ) as $archivo ) {
        if ( ! is_file( $archivo ) || is_file( "$archivo.webp" ) ) {
            continue;
        }
        $editor = wp_get_image_editor( $archivo );
        if ( is_wp_error( $editor ) ) {
            continue;
        }
        $editor->set_quality( 80 );
        $hecha = $editor->save( "$archivo.webp", 'image/webp' );
        clearstatcache();
        if ( ! is_wp_error( $hecha ) && is_file( "$archivo.webp" ) && filesize( "$archivo.webp" ) >= filesize( $archivo ) ) {
            file_put_contents( "$archivo.webp", '' );
        }
    }
} );

/** Al borrar una foto se van también sus copias. */
add_action( 'delete_attachment', function ( $id ): void {
    foreach ( animatek_webp_archivos( (int) $id ) as $archivo ) {
        if ( is_file( "$archivo.webp" ) ) {
            wp_delete_file( "$archivo.webp" );
        }
    }
} );
