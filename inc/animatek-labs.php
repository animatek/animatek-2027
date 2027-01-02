<?php
/**
 * Los Labs: la página /labs/ y la cabecera común de cada guía. Solo en español.
 * Al abrir un Lab nuevo se añade aquí, con su ilustración en images/labs/.
 * El aspecto del contenido de las guías está en resources/css/paginas.css (.atk-lab).
 */

defined( 'ABSPATH' ) || exit;

function animatek_labs(): array {
    return [
        'vcv'    => [
            'url'   => home_url( '/vcvrack-lab/' ),
            'image' => get_theme_file_uri( 'images/labs/vcv-rack.svg' ),
            'meta'  => 'Starter Pack v2.0',
            'title' => 'VCV Rack Lab',
            'short' => 'Monta tu primer sinte',
            'text'  => 'Síntesis modular desde la primera conexión hasta patches complejos, con patches para descargar.',
        ],
        'bitwig' => [
            'url'   => home_url( '/bitwig-lab/' ),
            'image' => get_theme_file_uri( 'images/labs/bitwig.svg' ),
            'meta'  => 'Starter Pack',
            'title' => 'Bitwig Lab',
            'short' => 'Explora el Dashboard y The Grid',
            'text'  => 'Bitwig desde cero: el Dashboard, la ventana principal y tus primeros patches en The Grid.',
        ],
        'fm1'    => [
            'url'   => home_url( '/fm1-lab/' ),
            'image' => get_theme_file_uri( 'images/labs/fm-1.svg' ),
            'meta'  => 'Starter Pack v1.0',
            'title' => 'FM-1 Lab',
            'short' => 'Cambia el firmware sin miedo',
            'text'  => 'Cambiar de firmware del M-VAVE FM‑1 sin miedo, los que merecen la pena y cómo rescatarlo.',
        ],
    ];
}

/**
 * Tres puertas para quien llega por una máquina concreta: su guía, un curso y las clases.
 * Salen al final de sus páginas de Software y de sus artículos (template-parts/labs-filas.php).
 *
 * @param string $tema 'fm1' o 'nord'.
 */
function animatek_puertas( string $tema ): array {
    require_once get_theme_file_path( 'inc/animatek-cursos.php' );
    $labs   = animatek_labs();
    $cursos = animatek_cursos();
    $curso  = static fn( string $clave, string $texto ): array => [
        'url'   => $cursos[ $clave ]['url'],
        'image' => $cursos[ $clave ]['imagen'],
        'title' => $cursos[ $clave ]['titulo'],
        'short' => $texto . ' ' . animatek_curso_precio( $cursos[ $clave ] )['importe'] . '.',
    ];
    $clases = [
        'url'   => home_url( '/clases-privadas/' ),
        'image' => get_theme_file_uri( 'images/empezar/clases.svg' ),
        'title' => 'Clases 1 a 1',
        'short' => 'Bitwig y VCV Rack sobre tu propio proyecto, por videollamada.',
    ];
    return 'nord' === $tema ? [
        [ 'short' => 'El modular de cables y módulos, en el ordenador. Guía gratis con tu email.' ] + $labs['vcv'],
        $curso( 'patch-lab', 'Cinco patches montados cable a cable, con los archivos.' ),
        $clases,
    ] : [
        [ 'short' => 'Cambiar de firmware sin miedo y cómo rescatarlo. Guía gratis con tu email.' ] + $labs['fm1'],
        $curso( 'vcv-rack', 'Osciladores, filtros y envolventes: lo que hay debajo de cada firmware.' ),
        $clases,
    ];
}

/** Las puertas como bloque de una página de Software. En inglés no salen: todo eso está en español. */
function animatek_puertas_render( string $tema ): void {
    ?>
    <section class="sw-bloque" aria-labelledby="sigue">
        <h2 id="sigue"><?php echo 'nord' === $tema ? 'Aprende a parchear' : 'Sácale partido al FM&#8209;1'; ?></h2>
        <?php get_template_part( 'template-parts/labs-filas', null, [ 'puertas' => animatek_puertas( $tema ) ] ); ?>
    </section>
    <?php
}

/** De qué máquina va un artículo: 'fm1', 'nord' o nada. Por la etiqueta o, si no la lleva, por la dirección. */
function animatek_post_maquina(): string {
    $slug = (string) get_post_field( 'post_name' );
    if ( has_tag( 'm-vave-fm-1' ) || preg_match( '/(^|-)fm-?1(-|$)/', $slug ) ) {
        return 'fm1';
    }
    return has_tag( 'nord-modular' ) || str_contains( $slug, 'nord-modular' ) ? 'nord' : '';
}

function animatek_labs_render(): void {
    ?>
    <div id="primary" class="atk-home">
        <section class="atk-wrap atk-entrada atk-entrada--pasos">
            <div>
                <h1>Empieza por un Lab</h1>
                <p class="atk-hero__intro">Guías gratis y completas para empezar de cero: qué es cada cosa, por dónde empezar y patches para descargar.</p>
            </div>
            <ol class="atk-pasos atk-pasos--lado" aria-label="Cómo funciona">
                <li><h2>Elige un Lab</h2><p>El del programa o el aparato con el que empiezas.</p></li>
                <li><h2>Deja tu email</h2><p>Es lo único que se pide. Te das de baja con un clic.</p></li>
                <li><h2>Entra cuando quieras</h2><p>La guía se queda abierta en ese navegador y la vamos ampliando.</p></li>
            </ol>
        </section>

        <section class="atk-wrap atk-puertas" aria-label="Elige un Lab">
            <?php foreach ( animatek_labs() as $lab ) : ?>
                <a href="<?php echo esc_url( $lab['url'] ); ?>">
                    <img src="<?php echo esc_url( $lab['image'] ); ?>" alt="" width="960" height="640">
                    <span class="atk-fecha"><?php echo esc_html( $lab['meta'] ); ?></span>
                    <h2><?php echo esc_html( $lab['title'] ); ?></h2>
                    <p><?php echo esc_html( $lab['text'] ); ?></p>
                    <span class="atk-enlace">Entrar al Lab</span>
                </a>
            <?php endforeach; ?>
        </section>

        <section class="atk-wrap atk-banda atk-cierre atk-cierre--dibujo">
            <div>
                <h2>¿No sabes por cuál empezar?</h2>
                <p>Contesta un par de preguntas y te digo qué Lab, qué vídeos y en qué orden.</p>
                <a class="atk-boton" href="<?php echo esc_url( home_url( '/empezar/' ) ); ?>">Por dónde empiezo</a>
            </div>
            <img src="<?php echo esc_url( get_theme_file_uri( 'images/empezar/concreto.svg' ) ); ?>" alt="" width="960" height="640" loading="lazy">
        </section>
    </div>
    <?php
}

/**
 * La cabecera de un Lab: ruta, título, texto e imagen, y debajo el índice de la guía.
 * El índice sale de los títulos de las secciones, que se pintan después: por eso la página se
 * guarda hasta get_footer() y entonces se rellena, para que llegue hecho y no mueva nada.
 * Lleva la clase animatek-hero-section para que la impresión del PDF la siga reconociendo.
 *
 * @param array $a lab (clave de animatek_labs(): de ahí salen el nombre y el dibujo), title, version, lead, chips.
 */
function animatek_lab_hero( array $a ): void {
    $lab = animatek_labs()[ $a['lab'] ];
    ob_start();
    ?>
    <div class="atk-home animatek-hero-section">
        <section class="atk-wrap atk-entrada atk-entrada--foto">
            <div>
                <nav class="atk-miga" aria-label="Ruta"><a href="<?php echo esc_url( home_url( '/labs/' ) ); ?>">Labs</a> <span aria-hidden="true">/</span> <span aria-current="page"><?php echo esc_html( $lab['title'] ); ?></span></nav>
                <h1><?php echo esc_html( $a['title'] ); ?><?php if ( ! empty( $a['version'] ) ) : ?> <em><?php echo esc_html( $a['version'] ); ?></em><?php endif; ?></h1>
                <p class="atk-hero__intro"><?php echo esc_html( $a['lead'] ); ?></p>
                <?php if ( ! empty( $a['chips'] ) ) : ?><p class="atk-nota"><?php echo esc_html( implode( ' · ', $a['chips'] ) ); ?></p><?php endif; ?>
            </div>
            <figure><img src="<?php echo esc_url( $lab['image'] ); ?>" alt="" width="960" height="640" fetchpriority="high"></figure>
        </section>
        <nav class="atk-wrap atk-indice" id="lab-indice" aria-labelledby="lab-indice-titulo">
            <h2 id="lab-indice-titulo" class="atk-subtitulo">En esta guía</h2>
            <ol><!--lab-indice--></ol>
        </nav>
    </div>
    <?php
    add_action( 'get_footer', static function (): void {
        $guia   = (string) ob_get_clean();
        $indice = animatek_lab_indice( $guia );
        echo str_replace( '<!--lab-indice-->', $indice, $guia ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }, 0 );
}

/** Las filas del índice: el primer título de cada sección numerada, sin su número ni su icono. */
function animatek_lab_indice( string $html ): string {
    preg_match_all( '~<(?:section|article)\b[^>]*\bid="(seccion-\d+|descargas|parte-\d+)"[^>]*>.*?<h2\b[^>]*>(.*?)</h2>~s', $html, $partes, PREG_SET_ORDER );
    $filas = '';
    foreach ( $partes as [ , $id, $titulo ] ) {
        $texto  = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( preg_replace( '~<(span|svg)\b.*?</\1>~s', '', $titulo ) ) ) );
        $texto  = $texto ?: trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $titulo ) ) );
        $filas .= '<li><a href="#' . $id . '">' . $texto . '</a></li>';
    }
    return $filas;
}
