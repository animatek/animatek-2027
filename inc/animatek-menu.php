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
