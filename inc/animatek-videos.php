<?php
/**
 * El último vídeo largo del canal, del RSS público de YouTube (la lista UULF… deja
 * fuera Shorts y directos). Se guarda seis horas; si YouTube falla, se conserva el
 * último bueno y se reintenta a la media hora, así la portada nunca se queda esperando.
 */
defined( 'ABSPATH' ) || exit;

/** @return array{titulo:string,url:string,imagen:string,fecha:int}|null */
function animatek_ultimo_video(): ?array {
    if ( get_transient( 'animatek_video_al_dia' ) ) {
        return get_option( 'animatek_ultimo_video' ) ?: null;
    }
    // Antes de pedirlo: dos visitas a la vez no lanzan dos peticiones.
    set_transient( 'animatek_video_al_dia', 1, 30 * MINUTE_IN_SECONDS );

    $respuesta = wp_remote_get( 'https://www.youtube.com/feeds/videos.xml?playlist_id=UULFOhsyW1eQQKaExThK35GNzg', [ 'timeout' => 4 ] );
    $xml       = 200 === wp_remote_retrieve_response_code( $respuesta )
        ? simplexml_load_string( wp_remote_retrieve_body( $respuesta ), 'SimpleXMLElement', LIBXML_NOERROR | LIBXML_NOWARNING )
        : false;
    $id        = $xml && isset( $xml->entry[0] ) ? (string) $xml->entry[0]->children( 'yt', true )->videoId : '';

    if ( ! preg_match( '/^[\w-]{11}$/', $id ) ) {
        return get_option( 'animatek_ultimo_video' ) ?: null;
    }

    $video = [
        'titulo' => (string) $xml->entry[0]->title,
        'url'    => 'https://www.youtube.com/watch?v=' . $id,
        'imagen' => 'https://i.ytimg.com/vi/' . $id . '/maxresdefault.jpg',
        'fecha'  => (int) strtotime( (string) $xml->entry[0]->published ),
    ];
    update_option( 'animatek_ultimo_video', $video, false );
    set_transient( 'animatek_video_al_dia', 1, 6 * HOUR_IN_SECONDS );

    return $video;
}

/** La miniatura de YouTube en WebP y en tres anchos, para que cada pantalla baje la suya. */
function animatek_video_srcset( string $imagen ): string {
    if ( ! preg_match( '~/vi/([\w-]{11})/~', $imagen, $m ) ) {
        return '';
    }
    $base = "https://i.ytimg.com/vi_webp/{$m[1]}/";
    return "{$base}mqdefault.webp 320w, {$base}sddefault.webp 640w, {$base}maxresdefault.webp 1280w";
}
