<?php
/**
 * El icono de la pestaña y del móvil. Sustituye al plugin Favicon by RealFaviconGenerator:
 * mientras el plugin siga encendido, los pone él.
 */
defined( 'ABSPATH' ) || exit;

function animatek_iconos_propios(): bool {
    return ! preg_grep( '#^favicon-by-realfavicongenerator/#', (array) get_option( 'active_plugins', [] ) );
}

function animatek_iconos(): void {
    $de = static fn( string $archivo ): string => esc_url( get_theme_file_uri( 'images/iconos/' . $archivo ) );
    echo '<link rel="icon" type="image/png" sizes="96x96" href="' . $de( 'favicon-96x96.png' ) . "\">\n" // phpcs:ignore WordPress.Security.EscapeOutput
        . '<link rel="icon" type="image/svg+xml" href="' . $de( 'favicon.svg' ) . "\">\n"
        . '<link rel="apple-touch-icon" sizes="180x180" href="' . $de( 'apple-touch-icon.png' ) . "\">\n"
        . '<link rel="manifest" href="' . $de( 'site.webmanifest' ) . "\">\n";
}

add_action( 'init', static function () {
    if ( ! animatek_iconos_propios() ) {
        return;
    }
    foreach ( [ 'wp_head', 'admin_head', 'login_head' ] as $sitio ) {
        remove_action( $sitio, 'wp_site_icon', 99 );
        remove_action( $sitio, 'wp_site_icon' );
        add_action( $sitio, 'animatek_iconos', 5 );
    }
    // Los buscadores y los navegadores antiguos piden /favicon.ico sin mirar la página.
    add_action( 'do_faviconico', static function () {
        wp_safe_redirect( get_theme_file_uri( 'images/iconos/favicon.ico' ), 302 );
        exit;
    }, 1 );
} );
