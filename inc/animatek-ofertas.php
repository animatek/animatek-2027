<?php
/**
 * Qué se le ofrece a quien termina de leer: el curso que va con el tema de la página.
 *
 * Sale en los artículos (a media lectura y al final), en el glosario y al final de los Labs. En los 90 días
 * hasta el 22/12/2026 los cursos vendieron 10 de 37 pedidos y solo 6 de 50 artículos enlazaban a alguno.
 * Los nombres, los precios y los enlaces salen de inc/animatek-cursos.php.
 *
 * @package Animatek
 */
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/animatek-cursos.php';
require_once __DIR__ . '/animatek-labs.php';

/** El tema de un artículo: fm1, nord, uzz, bitwig, patches, vcv, equipo o '' (entrevistas y sueltos: no se ofrece nada). */
function animatek_oferta_tema( int $id ): string {
    if ( has_category( 'podcasts', $id ) ) {
        return '';
    }
    $maquina = animatek_post_maquina();
    if ( $maquina ) {
        return $maquina;
    }
    $slug = (string) get_post_field( 'post_name', $id );
    foreach ( [
        'uzz'     => '/uzz/',
        'vcv'     => '/cardinal|guia-principiantes|sustractiv|cables-y-modulos|secuenciadores|midi-externo|minimoog|40-lecciones/',
        'bitwig'  => '/bitwig|the-grid|directo-drone/',
        'patches' => '/vcv|generativ|drone/',
        'equipo'  => '/oxi/',
    ] as $tema => $patron ) {
        if ( preg_match( $patron, $slug ) ) {
            return $tema;
        }
    }
    return has_category( 'vcv-rack', $id ) ? 'vcv' : '';
}

/** La oferta de un tema: curso, texto y la frase de media lectura. null si no hay o si ya tiene el curso. */
function animatek_oferta( string $tema ): ?array {
    $lab   = static fn( string $clave ): string => esc_url( animatek_labs()[ $clave ]['url'] );
    $todas = [
        'vcv'     => [ 'vcv-rack', 'Entiende qué hace cada módulo y por qué. Montamos una voz completa desde el rack vacío, en español y a tu ritmo.', '¿Empiezas con VCV Rack? En <a href="%s">VCV Rack desde cero</a> lo montamos módulo a módulo.' ],
        'patches' => [ 'patch-lab', '¿Empiezas patches y no terminas ninguno? Aquí monto cinco enteros, cable a cable, y te llevas los archivos .vcv para abrirlos.', '¿Quieres ver patches enteros, de cero a sonando? Están en <a href="%s">Patch Lab 01</a>.' ],
        'bitwig'  => [ 'bitwig', 'Bitwig por orden y en español, con un Bitwig Certified Trainer. El curso aún se está creando: entras con precio de fundador y recibes cada bloque al publicarse.', '¿Prefieres aprender Bitwig por orden? Mira <a href="%s">Bitwig desde CERO</a>.' ],
        'uzz'     => [ 'uzz', 'UZZ es mi secuenciador, y en este curso gratis te enseño todas sus funciones, en Bitwig, en Ableton y en VCV Rack.', 'Hay un <a href="%s">curso gratis de UZZ</a> con todas sus funciones.' ],
        'fm1'     => [ 'vcv-rack', 'Debajo de cada firmware hay osciladores, filtros y envolventes. Aquí los aprendes uno a uno con VCV Rack, que es gratis, y luego sabes qué estás tocando en el FM&#8209;1.', '¿Vas a cambiar el firmware? En el <a href="' . $lab( 'fm1' ) . '">FM&#8209;1 Lab</a> tienes la guía gratis, paso a paso.' ],
        'nord'    => [ 'patch-lab', 'Módulos y cables, igual que en el Nord Modular. Monto cinco patches enteros delante de ti y te llevas los archivos.', '' ],
    ];
    if ( 'equipo' === $tema ) {
        return [
            'clave' => '', 'rotulo' => 'Clases 1 a 1', 'titulo' => '¿Se te resiste tu equipo?', 'imagen' => get_theme_file_uri( 'images/empezar/clases.svg' ),
            'texto' => 'Lo conectamos juntos por videollamada, con tus máquinas delante. Los primeros 15 minutos son gratis y sin compromiso.',
            'meta' => [], 'precio' => '', 'antes' => '', 'url' => home_url( '/consulta-gratuita/' ), 'cta' => 'Reservar consulta gratis', 'frase' => '',
        ];
    }
    if ( ! isset( $todas[ $tema ] ) ) {
        return null;
    }
    [ $clave, $texto, $frase ] = $todas[ $tema ];
    $curso = animatek_cursos()[ $clave ];
    if ( is_user_logged_in() && function_exists( 'tutor_utils' ) ) {
        $ficha = get_page_by_path( $curso['slug'], OBJECT, 'courses' );
        if ( $ficha && tutor_utils()->is_enrolled( $ficha->ID ) ) {
            return null;
        }
    }
    $precio = animatek_curso_precio( $curso );
    return [
        'clave' => $clave, 'rotulo' => $precio['gratis'] ? 'Curso gratis' : 'Curso', 'titulo' => $curso['titulo'], 'imagen' => $curso['imagen'], 'texto' => $texto,
        'meta' => $curso['meta'], 'precio' => $precio['importe'], 'antes' => $precio['antes'], 'url' => $curso['url'], 'cta' => $precio['gratis'] ? 'Empezar gratis' : 'Ver el curso',
        'frase' => $frase ? sprintf( $frase, esc_url( $curso['url'] ) ) : '',
    ];
}

function animatek_oferta_render( string $tema ): void {
    $o = animatek_oferta( $tema );
    if ( ! $o ) {
        return;
    }
    ?>
    <aside class="atk-home atk-wrap" aria-label="<?php echo esc_attr( $o['titulo'] ); ?>">
        <div class="atk-oferta">
            <img src="<?php echo esc_url( $o['imagen'] ); ?>" alt="" width="960" height="640" loading="lazy">
            <div>
                <p class="atk-rotulo"><?php echo esc_html( $o['rotulo'] ); ?></p>
                <h2><?php echo esc_html( $o['titulo'] ); ?></h2>
                <p><?php echo wp_kses( $o['texto'], [] ); ?></p>
                <?php if ( $o['meta'] ) : ?><p class="atk-fecha"><?php echo esc_html( implode( ' · ', $o['meta'] ) ); ?></p><?php endif; ?>
                <div class="atk-oferta__pie">
                    <?php if ( $o['precio'] ) : ?><p class="atk-precio"><?php echo esc_html( $o['precio'] ); ?><?php if ( $o['antes'] ) : ?> <s><span class="sr-only">Antes </span><?php echo esc_html( $o['antes'] ); ?></s><?php endif; ?></p><?php endif; ?>
                    <a class="atk-boton" href="<?php echo esc_url( $o['url'] ); ?>"><?php echo esc_html( $o['cta'] ); ?></a>
                </div>
            </div>
        </div>
    </aside>
    <?php
}

/** Las tres puertas de después: la guía gratis del tema, otra cosa que no sea la oferta y las clases. */
function animatek_oferta_puertas( string $tema ): array {
    $labs   = animatek_labs();
    $cursos = animatek_cursos();
    $curso  = static fn( string $clave ): array => [ 'url' => $cursos[ $clave ]['url'], 'image' => $cursos[ $clave ]['imagen'], 'title' => $cursos[ $clave ]['titulo'], 'short' => $cursos[ $clave ]['subtitulo'] . '. ' . animatek_curso_precio( $cursos[ $clave ] )['importe'] . '.' ];
    $soft   = static fn( string $ruta, string $dibujo, string $titulo, string $texto ): array => [ 'url' => home_url( $ruta ), 'image' => get_theme_file_uri( "images/software/$dibujo.svg" ), 'title' => $titulo, 'short' => $texto ];
    $guia   = static fn( string $clave ): array => [ 'short' => $labs[ $clave ]['short'] . '. Guía gratis con tu email.' ] + $labs[ $clave ];
    $clases = [ 'url' => home_url( '/clases-privadas/' ), 'image' => get_theme_file_uri( 'images/empezar/clases.svg' ), 'title' => 'Clases 1 a 1', 'short' => 'Bitwig y VCV Rack sobre tu propio proyecto, por videollamada.' ];
    return match ( $tema ) {
        'vcv'     => [ $guia( 'vcv' ), $curso( 'patch-lab' ), $clases ],
        'patches' => [ $guia( 'vcv' ), $curso( 'vcv-rack' ), $clases ],
        'uzz'     => [ $guia( 'vcv' ), $curso( 'vcv-rack' ), $clases ],
        'bitwig'  => [ $guia( 'bitwig' ), $curso( 'uzz' ), $clases ],
        'fm1'     => [ $guia( 'fm1' ), $soft( '/atek303-fm1/', 'fm-1', 'ATEK303 para FM-1', 'Mi firmware acid, gratis y con editor web.' ), $clases ],
        'nord'    => [ $guia( 'vcv' ), $soft( '/animatek-nme/', 'nord-modular', 'Animatek NME', 'El editor moderno del Nord Modular G1.' ), $clases ],
        default   => [],
    };
}

/** La frase de media lectura: antes del tercer apartado, y solo si el artículo no enlaza ya a ese sitio. */
add_filter( 'the_content', static function ( $html ) {
    if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || is_feed() ) {
        return $html;
    }
    $oferta = animatek_oferta( animatek_oferta_tema( get_the_ID() ) );
    if ( ! $oferta || ! $oferta['frase'] || ! preg_match( '/href="([^"]+)"/', $oferta['frase'], $m ) ) {
        return $html;
    }
    $ruta = trim( (string) wp_parse_url( $m[1], PHP_URL_PATH ), '/' );
    if ( str_contains( $html, "/$ruta" ) || preg_match_all( '/<h2[ >]/', $html, $h, PREG_OFFSET_CAPTURE ) < 4 ) {
        return $html;
    }
    return substr_replace( $html, '<p class="atk-aparte">' . $oferta['frase'] . '</p>', $h[0][2][1], 0 );
}, 20 );
