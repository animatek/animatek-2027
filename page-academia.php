<?php
/**
 * Template Name: Academia
 *
 * Los cursos salen del catálogo del tema (inc/animatek-cursos.php), que es el único sitio
 * donde se editan. Las ofertas ('precio_antes' +
 * 'oferta_hasta') caducan solas.
 */
require_once get_theme_file_path( 'inc/animatek-cursos.php' );

$catalogo = animatek_cursos();
$cursos   = animatek_cursos_academia();
$early    = array_filter( $catalogo, static fn( $c ) => ! empty( $c['early'] ) );

// Ruta recomendada. Añade pasos según crezca el catálogo.
$ruta = [
    [ $catalogo['vcv-rack']['titulo'], 'Los fundamentos: qué hace cada módulo y por qué.', $catalogo['vcv-rack']['url'] ],
    [ $catalogo['patch-lab']['titulo'], 'Ya sabes las piezas: ahora monta máquinas enteras.', $catalogo['patch-lab']['url'] ],
    [ 'Clases 1 a 1', 'Revisamos tus proyectos y lo que se te resista.', home_url( '/clases-privadas/' ) ],
];

// Qué se aprende y en qué curso: [ tema, texto, clave del catálogo ].
$temas = [
    [ 'Síntesis', 'Montas un sintetizador pieza a pieza y ves qué hace cada una. VCV Rack es muy visual, y lo que aprendes te sirve luego en un sinte analógico, en Bitwig o en Ableton.', 'vcv-rack' ],
    [ 'Secuencias', 'Para que el patrón no sea un martilleo: pasos, probabilidad y variación. Este curso es gratis.', 'uzz' ],
    [ 'Patches completos', 'Techno, drone y música generativa. Cinco patches, del rack vacío a sonando, y por qué va cada cable donde va.', 'patch-lab' ],
    [ 'Producción', 'Batería, bajo y melodía en un tema sencillo con Bitwig Studio. Todavía lo estoy grabando y sale por bloques.', 'bitwig' ],
];

$faqs = [
    [
        'q' => '¿Qué curso hago primero?',
        'a' => 'Si empiezas de cero, VCV Rack desde cero: ahí están los fundamentos (osciladores, filtros, VCA, envolventes, 1V/oct). Si eso ya lo tienes y lo que te falta es terminar patches, ve directo a Patch Lab 01.',
    ],
    [
        'q' => '¿Puedo aprender música electrónica desde cero?',
        'a' => 'Sí. No hace falta saber solfeo ni haber tocado un sintetizador. Para VCV Rack desde cero y para UZZ no: empezamos desde cero. Patch Lab 01 es de nivel intermedio y da por sabidas las piezas básicas de síntesis.',
    ],
    [
        'q' => '¿Qué necesito para empezar?',
        'a' => 'Un ordenador y unos auriculares. No hacen falta sintetizadores ni un teclado MIDI: con VCV Rack el sintetizador lo montas en la pantalla. Y tampoco cientos de módulos, que es la trampa de VCV: con dos o tres osciladores ya puedes hacer un drone que funcione.',
    ],
    [
        'q' => '¿Me sirven si uso Ableton Live u otro programa?',
        'a' => 'La síntesis te sirve igual: un filtro o una envolvente hacen lo mismo en VCV Rack, en un sinte analógico, en Bitwig o en Ableton. El curso de Bitwig sí es para trabajar en Bitwig. Y el de UZZ incluye cómo usarlo en Ableton Live.',
    ],
    [
        'q' => '¿Y si lo conecto todo y no suena?',
        'a' => 'Pasa muchísimo, y a mí también en los directos. Casi siempre falta un disparo, hay un nivel bajado o un cable está en otra entrada. Por eso explico qué hace cada conexión: así sabes dónde mirar. Y si sigues atascado, escríbeme.',
    ],
    [
        'q' => '¿El software es gratuito?',
        'a' => 'VCV Rack tiene versión gratuita y open source, y los cursos de VCV Rack funcionan con ella: no hace falta Rack Pro. Los módulos que se usan en Patch Lab 01 son todos gratuitos y están en la biblioteca oficial de VCV. Bitwig sí es un programa comercial y necesitas licencia.',
    ],
    [
        'q' => '¿Cómo accedo a los cursos?',
        'a' => 'Acceso online en tu panel, disponible 24/7 para aprender a tu ritmo, con las futuras actualizaciones incluidas.',
    ],
    [
        'q' => '¿Tengo acceso para siempre?',
        'a' => 'Sí. Una vez dentro, el curso es tuyo: entras cuando quieras, avanzas a tu ritmo e incluye las futuras actualizaciones del contenido.',
    ],
    [
        'q' => '¿Qué pasa cuando termina un precio de lanzamiento?',
        'a' => 'El precio sube a su valor normal en la fecha anunciada. Y si alguna vez recoloco un curso y su precio cambia, quien ya lo compró mantiene el acceso completo y todas las actualizaciones, sin pagar ni recuperar la diferencia.',
    ],
    [
        'q' => '¿Puedo combinar curso y mentoría?',
        'a' => 'Sí, es la forma más rápida de avanzar. Sigues el curso a tu ritmo y reservas sesiones 1:1 para revisar proyectos y resolver dudas concretas.',
    ],
];

get_header();
?>
<div id="primary" class="atk-home">

    <section class="atk-wrap atk-entrada" aria-labelledby="titular">
        <div>
            <p class="atk-rotulo">Cursos online</p>
            <h1 id="titular">Cursos de música electrónica online</h1>
            <p class="atk-hero__intro">Empezamos con la pantalla vacía y vamos montando algo que suene. Con VCV Rack y Bitwig Studio, en español y a tu ritmo.</p>
            <p class="atk-nota">Acceso de por vida, con las futuras actualizaciones incluidas.</p>
        </div>
        <nav aria-labelledby="ruta">
            <h2 id="ruta" class="atk-subtitulo">¿Por dónde empiezo?</h2>
            <ol class="atk-ruta">
                <?php foreach ( $ruta as [ $nombre, $texto, $url ] ) : ?>
                    <li><a href="<?php echo esc_url( $url ); ?>"><b><?php echo esc_html( $nombre ); ?></b><?php echo esc_html( $texto ); ?></a></li>
                <?php endforeach; ?>
            </ol>
        </nav>
    </section>

    <section class="atk-wrap atk-fichas" id="cursos" aria-label="Cursos disponibles">
        <?php foreach ( $cursos as $curso ) : $precio = animatek_curso_precio( $curso ); ?>
            <article class="atk-ficha">
                <a class="atk-ficha__img" href="<?php echo esc_url( $curso['url'] ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url( $curso['imagen'] ); ?>" alt="" width="960" height="640" loading="lazy"></a>
                <div>
                    <?php if ( ! empty( $curso['badge'] ) && ! $precio['gratis'] ) : ?><p class="atk-rotulo"><?php echo esc_html( $curso['badge'] ); ?></p><?php endif; ?>
                    <h2><a href="<?php echo esc_url( $curso['url'] ); ?>"><?php echo esc_html( $curso['titulo'] ); ?></a></h2>
                    <p class="atk-ficha__sub"><?php echo esc_html( $curso['subtitulo'] ); ?></p>
                    <p><?php echo esc_html( $curso['texto'] ); ?></p>
                    <p class="atk-fecha"><?php echo esc_html( implode( ' · ', $curso['meta'] ) ); ?></p>
                </div>
                <div class="atk-ficha__compra">
                    <?php if ( $precio['oferta'] ) : ?><p class="atk-fecha"><?php echo esc_html( $precio['oferta'] . ' (hasta el ' . $precio['hasta'] . ')' ); ?></p><?php endif; ?>
                    <p class="atk-precio"><?php echo esc_html( $precio['importe'] ); ?><?php if ( $precio['antes'] ) : ?> <s><span class="sr-only">Antes </span><?php echo esc_html( $precio['antes'] ); ?></s><?php endif; ?></p>
                    <a class="atk-boton" href="<?php echo esc_url( $curso['url'] ); ?>"><?php echo esc_html( $curso['cta'] ); ?><span class="sr-only">: <?php echo esc_html( $curso['titulo'] ); ?></span></a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <?php /* Early Access: aparte a propósito, para que nadie lo compre creyendo que está terminado. */ ?>
    <?php foreach ( $early as $curso ) : ?>
        <section class="atk-wrap atk-banda atk-early" aria-labelledby="early">
            <div class="atk-dos">
                <img src="<?php echo esc_url( $curso['imagen'] ); ?>" alt="<?php echo esc_attr( $curso['alt'] ); ?>" width="960" height="640" loading="lazy">
                <div>
                    <p class="atk-rotulo">Se está creando en público</p>
                    <h2 id="early"><?php echo esc_html( $curso['titulo'] ); ?></h2>
                    <p><?php echo esc_html( $curso['texto'] ); ?></p>
                    <p><strong>Todavía no está completo</strong>, y por eso cuesta menos ahora. Si entras hoy pagas precio de fundador y recibes las lecciones conforme se publican, sin pagar la diferencia cuando suba.</p>
                    <?php if ( ! empty( $curso['fases'] ) ) : ?>
                        <dl class="atk-fases">
                            <?php foreach ( $curso['fases'] as [ $importe, $cuando ] ) : ?>
                                <div><dt><?php echo esc_html( $cuando ); ?></dt><dd><?php echo esc_html( $importe ); ?></dd></div>
                            <?php endforeach; ?>
                        </dl>
                    <?php endif; ?>
                    <div class="atk-hero__acciones">
                        <a class="atk-boton" href="<?php echo esc_url( $curso['url'] ); ?>"><?php echo esc_html( $curso['cta'] ); ?></a>
                    </div>
                </div>
            </div>
        </section>
    <?php endforeach; ?>

    <section class="atk-wrap atk-banda atk-dos" aria-labelledby="aprender">
        <div>
            <h2 id="aprender">Así aprendes a hacer música electrónica</h2>
            <p>Poniendo algo que funcione y escuchando qué cambia con cada paso. La teoría llega cuando hace falta, con el sonido delante.</p>
        </div>
        <dl class="atk-temas">
            <?php foreach ( $temas as [ $tema, $texto, $clave ] ) : ?>
                <div><dt><?php echo esc_html( $tema ); ?></dt><dd><?php echo esc_html( $texto ); ?><br><a class="atk-enlace" href="<?php echo esc_url( $catalogo[ $clave ]['url'] ); ?>"><?php echo esc_html( $catalogo[ $clave ]['titulo'] ); ?></a></dd></div>
            <?php endforeach; ?>
        </dl>
    </section>

    <section class="atk-wrap atk-banda atk-duo">
        <div>
            <p class="atk-rotulo">Clases 1 a 1</p>
            <h2>Acompaña tu curso con sesiones privadas</h2>
            <p>Combina el curso con clases para acelerar: revisamos tus proyectos a fondo, resolvemos las dudas técnicas al momento y te llevas la grabación.</p>
            <a class="atk-enlace" href="<?php echo esc_url( home_url( '/clases-privadas/' ) ); ?>">Ver clases privadas</a>
        </div>
        <div>
            <p class="atk-rotulo">Formación oficial</p>
            <h2>Bitwig Studio Certified Trainer</h2>
            <p>Bitwig GmbH me ha evaluado y reconocido como formador autorizado. Para ti significa que aprendes el flujo de trabajo oficial de Bitwig, bien hecho desde el principio.</p>
            <img class="atk-sello" src="https://animatek.net/wp-content/uploads/2025/04/Certified-Trainer-Banner.webp" alt="Bitwig Certified Trainer" width="700" height="239" loading="lazy">
        </div>
    </section>

    <?php get_template_part( 'template-parts/block-testimonios' ); ?>

    <section class="atk-wrap atk-banda atk-dos" aria-labelledby="dudas">
        <div>
            <h2 id="dudas">Dudas antes de empezar</h2>
            <p>Hay más cursos en producción. Entérate el primero en <a class="atk-enlace" href="https://www.youtube.com/@animatek" target="_blank" rel="noopener noreferrer">YouTube</a> o en <a class="atk-enlace" href="https://www.patreon.com/c/animatek" target="_blank" rel="noopener noreferrer">Patreon</a>.</p>
        </div>
        <div class="atk-cursos atk-dudas">
            <?php foreach ( $faqs as $faq ) : ?>
                <details><summary><?php echo esc_html( $faq['q'] ); ?></summary><p><?php echo esc_html( $faq['a'] ); ?></p></details>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?php
get_footer();
