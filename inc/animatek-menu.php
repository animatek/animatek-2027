<?php
/**
 * El menú de la cabecera se crea al activar el tema, para no montarlo a mano en la web.
 * Después se edita en Apariencia → Menús; si ya existe, no se toca.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', static function () {
    $nombre = 'Principal 2027';
    $menu   = wp_get_nav_menu_object( $nombre );
    $id     = $menu ? (int) $menu->term_id : wp_create_nav_menu( $nombre );
    if ( is_wp_error( $id ) ) {
        return;
    }
    if ( ! $menu ) {
        $orden = 0;
        foreach ( array(
            'Labs gratis'  => '/labs/',
            'Cursos'       => '/academia/',
            'Clases 1 a 1' => '/clases-privadas/',
            'Tienda'       => '/tienda/',
            'Software'     => '/software/',
            'Blog'         => '/blog/',
            'Sobre mí'     => '/sobre-mi/',
            'Glosario'     => '/glosario/',
            'Contacto'     => '/contacto/',
        ) as $titulo => $ruta ) {
            wp_update_nav_menu_item( $id, 0, array(
                'menu-item-title'    => $titulo,
                'menu-item-url'      => home_url( $ruta ),
                'menu-item-type'     => 'custom',
                'menu-item-status'   => 'publish',
                'menu-item-position' => ++$orden,
            ) );
        }
    }
    // WordPress arrastra el menú del tema anterior: el de este es otro.
    set_theme_mod( 'nav_menu_locations', array( 'primary' => $id ) + (array) get_theme_mod( 'nav_menu_locations', array() ) );
}, 20 );

// Al volver a otro tema, WordPress le pondría este menú y le quitaría el suyo. Sin nada que arrastrar, recupera el que tenía.
add_action( 'switch_theme', static function () {
    update_option( 'theme_switch_menu_locations', array() );
} );

/**
 * El menú de la cabecera: escritorio (paneles) y móvil (acordeón) salen de aquí.
 * Una sección sin 'grupos' es un enlace directo. Cada enlace: [ título, dirección, nota ].
 * La cuenta y el contacto siguen saliendo de Apariencia → Menús.
 *
 * @return array<int,array{titulo:string,url:string,todo?:string,grupos?:array<string,array<int,array{0:string,1:string,2:string}>>}>
 */
function animatek_menu_principal(): array {
    require_once get_theme_file_path( 'inc/animatek-cursos.php' );
    require_once get_theme_file_path( 'inc/animatek-labs.php' );

    $ruta   = static fn( string $r ): string => home_url( $r );
    $cursos = animatek_cursos();
    $curso  = static fn( string $clave, string $nota ): array => [ $cursos[ $clave ]['titulo'], $cursos[ $clave ]['url'], $nota ];
    $labs   = array_map( static fn( array $l ): array => [ $l['title'], $l['url'], $l['short'] ], array_values( animatek_labs() ) );

    return [
        [
            'titulo' => 'Cursos',
            'url'    => $ruta( '/academia/' ),
            'todo'   => 'Ver todos los cursos',
            'grupos' => [
                'Bitwig Studio' => [
                    $curso( 'bitwig', 'Desde cero, por bloques' ),
                ],
                'VCV Rack'      => [
                    $curso( 'vcv-rack', 'Síntesis modular desde la base' ),
                    $curso( 'patch-lab', 'Cinco patches terminados' ),
                    $curso( 'uzz', 'El secuenciador, gratis' ),
                ],
                'Conmigo'       => [
                    [ 'Clases 1 a 1', $ruta( '/clases-privadas/' ), 'Online, con tu proyecto' ],
                    [ 'Consulta gratuita', $ruta( '/consulta-gratuita/' ), '15 minutos para orientarte' ],
                    [ '¿Dudas? Escríbeme', $ruta( '/contacto/' ), 'Sobre un curso o una clase' ],
                ],
            ],
        ],
        [
            'titulo' => 'Aprende gratis',
            'url'    => $ruta( '/labs/' ),
            'todo'   => 'Ver los Labs',
            'grupos' => [
                'Labs'          => $labs,
                'Para empezar'  => [
                    [ '¿Por dónde empiezo?', $ruta( '/empezar/' ), 'Te digo qué ver primero' ],
                    [ 'Glosario', $ruta( '/glosario/' ), 'Cada palabra, explicada' ],
                ],
                'Para seguir'   => [
                    [ 'Blog', $ruta( '/blog/' ), 'Guías, novedades y entrevistas' ],
                    [ 'YouTube', 'https://www.youtube.com/@animatek', 'Vídeos y directos' ],
                ],
            ],
        ],
        [
            'titulo' => 'Software',
            'url'    => $ruta( '/software/' ),
            'todo'   => 'Ver todo el software',
            'grupos' => [
                'Nord Modular G1'  => [
                    [ 'Animatek NME', $ruta( '/animatek-nme/' ), 'El editor moderno' ],
                    [ 'G1-Emu', $ruta( '/g1-emu/' ), 'El emulador, gratis' ],
                ],
                'FM-1 y SMK-37'    => [
                    [ 'ATEK303', $ruta( '/atek303-fm1/' ), 'Voz acid dentro del aparato' ],
                    [ 'Firmwares del FM-1', $ruta( '/fm1/' ), 'Todos, en un sitio' ],
                ],
                'VCV Rack y Live'  => [
                    [ 'Módulos de VCV Rack', $ruta( '/software/vcv-rack/' ), 'Secuenciadores, sonido y MIDI' ],
                    [ 'UZZ para Ableton Live', $ruta( '/ultimate-ztep-zequencer/' ), 'Secuenciador Max for Live' ],
                ],
            ],
        ],
        [ 'titulo' => 'Tienda', 'url' => $ruta( '/tienda/' ) ],
        [ 'titulo' => 'Sobre mí', 'url' => $ruta( '/sobre-mi/' ) ],
    ];
}

/** ¿Este enlace es la página que se está viendo? */
function animatek_menu_es_actual( string $url ): bool {
    return 0 === strpos( $url, home_url() )
        && trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' ) === animatek_current_request_path();
}

/** ¿La página que se está viendo es de esta sección? */
function animatek_menu_seccion_actual( array $seccion ): bool {
    $urls = array_merge( [ $seccion['url'] ], ...array_map( static fn( array $g ): array => array_column( $g, 1 ), array_values( $seccion['grupos'] ?? [] ) ) );
    return (bool) array_filter( $urls, 'animatek_menu_es_actual' );
}
