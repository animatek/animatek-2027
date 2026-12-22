<?php
/**
 * Template Name: Mi Equipo y Setup
 *
 * Con qué hago música. Dibujos en resources/dibujos/equipo.py; la foto del rack es la de verdad.
 * El title y la description salen de animatek_software_seo_context() ('gear').
 *
 * @package Animatek
 */

// Enlaces de afiliado: van con rel="sponsored" y con el aviso de la cabecera.
$gear_bitwig  = 'https://www.bitwig.com/en/buy/?ref=220025';
$gear_thomann = 'https://thmn.to/thocf/fkyrpit1bl';

$gear_aparatos = [
    [ 'elektron', 'Elektron Octatrack y Digitakt', 'El Octatrack es el cerebro del directo: procesa y mezcla todo lo demás en tiempo real. El Digitakt lleva el ritmo, con sus samples y su secuenciador.', null ],
    [ 'nord-g1', 'Nord Modular G1', 'Un modular dentro de un sinte: dibujas el patch en el ordenador y suena en su propio procesador. Para mantenerlo vivo hice Animatek NME, su editor moderno.', [ '/animatek-nme/', 'Ver Animatek NME' ] ],
    [ 'oxi-one', 'OXI One Mk1', 'El secuenciador con el que dirijo el Eurorack y los sintes, por CV y por MIDI. Sus modos generativos son media improvisación.', [ '/oxi-cv/', 'Ver OXI-CV, mi módulo para conectarlo con VCV' ] ],
    [ 'bitwig-connect', 'Bitwig Connect 4/12', 'La tarjeta de sonido. Sus salidas dan voltaje continuo, así que Bitwig manda CV directamente a los módulos, sin nada por medio.', [ $gear_bitwig, 'Verla en Bitwig' ] ],
];

$gear_modulos = [
    'Nano Modules'           => 'ONA (oscilador), MAR (ruido, azar y LFO) y FONT (filtro). Marca española, con un diseño excelente.',
    'OXI Coral'              => 'Ocho voces y varios motores de síntesis en 14 HP. Con el OXI One hace una banda entera.',
    'Dreadbox Eudemonia'     => 'Mezclador, filtro y VCA en un módulo, con el sonido cálido de la casa.',
    'Behringer System 100'   => 'Los 112, 130 y 140: dos osciladores, dos VCA y dos envolventes con LFO.',
    'Tiptop Audio uZeus'     => 'La alimentación de todo el rack en 4 HP.',
];

$gear_programas = [
    [ 'cursos/bitwig.svg', 'Bitwig Studio', 'Mi DAW. Los moduladores, The Grid y la salida de CV hacen que el ordenador se comporte como un modular más.', [ $gear_bitwig, 'Conseguir Bitwig' ] ],
    [ 'software/vcv-rack.svg', 'VCV Rack', 'Un Eurorack entero, gratis y en la pantalla. Con él doy los cursos y los directos.', [ '/vcvrack-lab/', 'Empezar con el VCV Rack Lab' ] ],
    [ 'software/fm-1.svg', 'Mis propias herramientas', 'Lo que no encontraba lo he ido programando: módulos para VCV Rack, editores, emuladores y firmware.', [ '/software/', 'Ver el software' ] ],
];

$gear_enlace = static function ( ?array $e ): void {
    if ( ! $e ) {
        return;
    }
    $fuera = 0 === strpos( $e[0], 'http' );
    printf(
        '<p><a class="atk-enlace" href="%s"%s>%s</a></p>',
        esc_url( $fuera ? $e[0] : home_url( $e[0] ) ),
        $fuera ? ' target="_blank" rel="sponsored noopener"' : '',
        esc_html( $e[1] )
    );
};

get_header(); ?>

<div id="primary" class="atk-home atk-equipo">
    <section class="atk-wrap atk-entrada atk-equipo__entrada">
        <div>
            <h1>Con qué hago música</h1>
            <p class="atk-hero__intro">Lo que ves en los vídeos y en los directos: los aparatos, el rack y los programas que uso cada semana.</p>
            <p class="atk-equipo__aviso">Los enlaces a Bitwig y a Thomann son de afiliado: si compras desde ellos me llevo una comisión y a ti te cuesta lo mismo.</p>
            <p><a class="atk-boton" href="<?php echo esc_url( $gear_thomann ); ?>" target="_blank" rel="sponsored noopener">Ver el equipo en Thomann</a></p>
        </div>
        <figure><img src="<?php echo esc_url( get_theme_file_uri( 'images/sobre-mi/directo.webp' ) ); ?>" alt="Animatek en directo, con el Nord Modular, el OXI One y los Elektron sobre la mesa" width="1476" height="984"></figure>
    </section>

    <section class="atk-wrap atk-banda" aria-labelledby="aparatos">
        <h2 id="aparatos">Los aparatos</h2>
        <div class="atk-articulos">
            <?php foreach ( $gear_aparatos as [ $img, $nombre, $texto, $enlace ] ) : ?>
                <article class="atk-articulo">
                    <div class="atk-articulo__img"><img src="<?php echo esc_url( get_theme_file_uri( "images/equipo/$img.svg" ) ); ?>" alt="" width="960" height="640" loading="lazy"></div>
                    <div class="atk-articulo__texto"><h3><?php echo esc_html( $nombre ); ?></h3><p><?php echo esc_html( $texto ); ?></p><?php $gear_enlace( $enlace ); ?></div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="atk-wrap atk-banda" aria-labelledby="rack">
        <h2 id="rack">El rack</h2>
        <img class="atk-equipo__rack" src="<?php echo esc_url( get_theme_file_uri( 'images/equipo/rack.webp' ) ); ?>" alt="El rack Eurorack de Animatek, con todos sus módulos de frente" width="1476" height="382" loading="lazy">
        <dl class="atk-equipo__modulos">
            <?php foreach ( $gear_modulos as $nombre => $texto ) : ?><div><dt><?php echo esc_html( $nombre ); ?></dt><dd><?php echo esc_html( $texto ); ?></dd></div><?php endforeach; ?>
        </dl>
    </section>

    <section class="atk-wrap atk-banda" aria-labelledby="programas">
        <div class="atk-cab"><h2 id="programas">Los programas</h2><p>Todo sobre Linux: uso <a class="atk-enlace" href="https://cachyos.org" target="_blank" rel="noopener">CachyOS</a>.</p></div>
        <div class="atk-articulos">
            <?php foreach ( $gear_programas as [ $img, $nombre, $texto, $enlace ] ) : ?>
                <article class="atk-articulo">
                    <div class="atk-articulo__img"><img src="<?php echo esc_url( get_theme_file_uri( "images/$img" ) ); ?>" alt="" width="960" height="640" loading="lazy"></div>
                    <div class="atk-articulo__texto"><h3><?php echo esc_html( $nombre ); ?></h3><p><?php echo esc_html( $texto ); ?></p><?php $gear_enlace( $enlace ); ?></div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="atk-wrap atk-banda atk-cierre atk-cierre--dibujo">
        <div>
            <h2>¿Dudas con tu equipo?</h2>
            <p>Cuéntame qué tienes y qué quieres hacer. En 15 minutos te digo qué te falta, si es que te falta algo.</p>
            <div class="atk-hero__acciones">
                <a class="atk-boton" href="<?php echo esc_url( home_url( '/consulta-gratuita/' ) ); ?>">Consulta gratis</a>
                <a class="atk-enlace" href="<?php echo esc_url( home_url( '/academia/' ) ); ?>">Ver los cursos</a>
            </div>
        </div>
        <img src="<?php echo esc_url( get_theme_file_uri( 'images/empezar/hibrido.svg' ) ); ?>" alt="" width="960" height="640" loading="lazy">
    </section>
</div>
<?php get_footer();
