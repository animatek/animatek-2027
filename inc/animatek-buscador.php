<?php
/**
 * El buscador, por grupos: lo propio (cursos, guías, software…), el glosario y el blog.
 * Las páginas no se buscan en WordPress: su título suele ser el slug y su texto está en la plantilla,
 * así que salen de esta lista, con su nombre y su dibujo. Página nueva que deba encontrarse: una línea aquí.
 *
 * @package Animatek
 */
defined( 'ABSPATH' ) || exit;

/** @return array<int, array{0:string,1:string,2:string,3:string,4:string,5?:string}> tipo, nombre, texto, url, imagen y palabras de más. */
function animatek_buscador_paginas(): array {
    require_once get_theme_file_path( 'inc/animatek-cursos.php' );
    require_once get_theme_file_path( 'inc/animatek-labs.php' );
    if ( ! function_exists( 'animatek_vcv_modules_data' ) ) {
        require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
    }
    $img    = static fn( string $f ): string => get_theme_file_uri( "images/$f" );
    $extra  = [ 'vcv-rack' => 'introducción principiantes síntesis modular', 'patch-lab' => 'vcv rack patches techno drone generativo', 'uzz' => 'vcv rack secuenciador', 'bitwig' => 'studio daw the grid' ];
    $listas = [];

    foreach ( animatek_cursos() as $clave => $c ) {
        $listas[] = [ 'Curso', $c['titulo'], $c['subtitulo'], $c['url'], $c['imagen'], $extra[ $clave ] ?? '' ];
    }
    foreach ( animatek_labs() as $l ) {
        $listas[] = [ 'Guía gratis', $l['title'], $l['text'], $l['url'], $l['image'], 'pdf ebook starter pack aprender' ];
    }
    $listas[] = [ 'Clases', 'Clases 1 a 1', 'Online, en español y sobre tu proyecto: Bitwig, VCV Rack y directo híbrido.', home_url( '/clases-privadas/' ), $img( 'empezar/clases.svg' ), 'privadas mentoría profesor particulares precio síntesis modular' ];
    $listas[] = [ 'Clases', 'Consulta gratis de 15 minutos', 'Vemos en qué punto estás y por dónde seguir.', home_url( '/consulta-gratuita/' ), $img( 'empezar/atascado.svg' ), 'cita reservar llamada' ];
    $listas[] = [ 'Software', 'Animatek NME', 'El editor moderno para el Clavia Nord Modular G1.', home_url( '/animatek-nme/' ), $img( 'software/nord-modular.svg' ), 'nomad patches midi' ];
    $listas[] = [ 'Software', 'G1-Emu', 'El Nord Modular G1 emulado en tu ordenador.', home_url( '/g1-emu/' ), $img( 'equipo/nord-g1.svg' ), 'emulador clavia plugin vst clap' ];
    $listas[] = [ 'Software', 'ATEK303 para FM-1 y SMK-37 Pro', 'Firmware con voz acid y patrones para el M-VAVE FM-1 y el SMK-37 Pro.', home_url( '/atek303-fm1/' ), $img( 'software/fm-1.svg' ), 'tb-303 fm1 smk37 smk-37' ];
    $listas[] = [ 'Software', 'UZZ para Ableton Live', 'El secuenciador de 16 pasos, en Max for Live.', home_url( '/ultimate-ztep-zequencer/' ), $img( 'software/ableton-live.svg' ), 'ultimate ztep zequencer m4l' ];
    $listas[] = [ 'Software', 'Módulos para VCV Rack', 'Secuenciadores, sonido, MIDI a CV y paneles, gratis.', animatek_vcv_category_url( false ), $img( 'software/vcv-rack.svg' ), 'plugin módulo' ];
    $listas[] = [ 'Descargas', 'Samples y patches gratis', 'Packs de sonidos y patches para descargar.', home_url( '/sample-packs/' ), $img( 'cursos/patch-lab.svg' ), 'sample packs vcv rack ableton sound pack descarga' ];
    $listas[] = [ 'Guía', '¿Por dónde empiezo?', 'Contesta unas preguntas y te digo tu siguiente paso.', home_url( '/empezar/' ), $img( 'empezar/cero.svg' ), 'empezar principiante desde cero' ];
    $listas[] = [ 'Página', 'Mi equipo', 'Los sintes, el modular y el software con los que trabajo.', home_url( '/gear/' ), $img( 'equipo/elektron.svg' ), 'gear elektron octatrack digitakt oxi one hardware' ];
    $listas[] = [ 'Página', 'Sobre mí', 'Javier Melgar, Animatek: más de 25 años de música electrónica.', home_url( '/sobre-mi/' ), $img( 'sobre-mi/directo.webp' ), 'biografía certified trainer' ];
    $listas[] = [ 'Página', 'Contacto', 'Escríbeme para clases, talleres, directos o dudas.', home_url( '/contacto/' ), $img( 'empezar/concreto.svg' ), 'correo email escribir ayuda' ];

    $datos = animatek_vcv_modules_data();
    foreach ( animatek_vcv_catalog() as $clave => $m ) {
        if ( isset( $datos[ $clave ] ) ) {
            $listas[] = [ 'Módulo de VCV Rack', $m['name'], $m['short_es'], animatek_vcv_module_url( $datos[ $clave ], false ), $m['shot'], str_replace( '-', ' ', $clave ) . ' ' . animatek_vcv_families()[ $m['family'] ]['es'] ];
        }
    }
    return $listas;
}

function animatek_buscador_llano( string $t ): string {
    return ' ' . trim( preg_replace( '/[^a-z0-9]+/', ' ', strtolower( remove_accents( $t ) ) ) );
}

/** Las páginas que casan con todas las palabras; primero las que las llevan en el nombre. */
function animatek_buscador_hallar( string $busca, int $max = 6 ): array {
    $palabras = array_filter( explode( ' ', trim( animatek_buscador_llano( $busca ) ) ), 'strlen' );
    $largas   = array_filter( $palabras, static fn( $p ) => strlen( $p ) > 2 && ! in_array( $p, [ 'con', 'para', 'por', 'los', 'las', 'del', 'una' ], true ) );
    $palabras = $largas ?: $palabras;
    if ( ! $palabras ) {
        return [];
    }
    $casa = static function ( string $texto ) use ( $palabras ): bool {
        $texto = animatek_buscador_llano( $texto );
        $junto = str_replace( ' ', '', $texto ); // «fm1» encuentra «FM-1».
        foreach ( $palabras as $p ) {
            $raiz = strlen( $p ) > 4 ? preg_replace( '/(es|s)$/', '', $p ) : $p; // «cursos» encuentra «curso».
            if ( ! str_contains( $texto, " $raiz" ) && ! ( preg_match( '/\d/', $p ) && str_contains( $junto, $p ) ) ) {
                return false;
            }
        }
        return true;
    };
    $nombre = [];
    $resto  = [];
    foreach ( animatek_buscador_paginas() as $pagina ) {
        if ( $casa( $pagina[1] ) ) {
            $nombre[] = $pagina;
        } elseif ( $casa( implode( ' ', [ $pagina[0] === 'Módulo de VCV Rack' ? '' : $pagina[0], $pagina[1], $pagina[2], $pagina[5] ?? '' ] ) ) ) {
            $resto[] = $pagina;
        }
    }
    return array_slice( array_merge( $nombre, $resto ), 0, $max );
}

// WordPress solo busca en el blog: páginas, cursos y productos salen de la lista, y el glosario va aparte.
add_action( 'pre_get_posts', static function ( WP_Query $q ) {
    if ( ! is_admin() && $q->is_main_query() && $q->is_search() && ! $q->is_feed() ) {
        $q->set( 'post_type', 'post' );
        $q->set( 'posts_per_page', 9 ); // Tres filas de tres.
    }
} );
