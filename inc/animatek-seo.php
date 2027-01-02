<?php
/**
 * Títulos y descripciones para Google, y los datos de los cursos.
 *
 * Mandan sobre lo que haya en Rank Math. La clave es la ruta; un título vacío deja el que ya tuviera.
 * Las páginas de software llevan los suyos en animatek_software_seo_context() (functions.php).
 * Medidas: título hasta 60 caracteres, descripción hasta 155.
 */
defined( 'ABSPATH' ) || exit;

function animatek_seo_textos(): array {
    return [
        'fm1-lab' => [
            'FM-1 Lab: guía gratis del M-VAVE FM-1 | Animatek',
            'Cambia el firmware del M-VAVE FM-1 sin miedo: cuáles merecen la pena, cómo probarlos en el navegador y qué hacer si se bloquea. Gratis, con PDF.',
        ],
        'curso-bitwig-studio' => [
            'Curso de Bitwig Studio en español | Animatek',
            'Aprende Bitwig desde cero con un Bitwig Certified Trainer: pistas, clips, Polymer, moduladores y The Grid. Curso en desarrollo, con acceso anticipado.',
        ],
        'consulta-gratuita' => [
            'Consulta gratis de 15 minutos sobre tu música | Animatek',
            'Cuéntame dónde te atascas con Bitwig, VCV Rack o tu tema. En 15 minutos vemos qué falla y sales con los siguientes pasos. Gratis y sin compromiso.',
        ],
        'empezar' => [
            '¿Por dónde empiezo con la síntesis? | Animatek',
            'Contesta unas preguntas rápidas y te digo por dónde empezar con VCV Rack, Bitwig o la síntesis modular, según tu nivel y lo que quieres hacer.',
        ],
        'taller-sintetizador-modular' => [
            'Taller de Bitwig online y en directo | Animatek',
            'Dos sesiones por Zoom para montar un loop propio en Bitwig, darle vida con modulación y exportarlo. Grupo reducido. Apúntate y te aviso de la fecha.',
        ],
        'cursos' => [
            'Todos los cursos online de Animatek: Bitwig y VCV Rack',
            'Cursos en español de Bitwig Studio y VCV Rack, a tu ritmo y con acceso para siempre. Elige por programa y empieza por el que encaje con tu nivel.',
        ],
        'cursos/bitwig-desde-cero' => [
            'Bitwig desde cero: lecciones del curso | Animatek',
            'Lecciones del curso de Bitwig Studio de Animatek, del primer arranque a The Grid. Se publica por bloques: entra ahora y recibe los nuevos al salir.',
        ],
        'cursos/patch-lab-01' => [
            'Patch Lab 01: cinco patches de VCV Rack | Animatek',
            'Cinco patches completos de VCV Rack construidos desde cero y explicados cable a cable, en 2 horas de vídeo. Con los archivos .vcv para abrirlos.',
        ],
        'cursos/vcv-rack-desde-cero' => [
            '',
            'Curso de síntesis modular con VCV Rack en español: voltajes, osciladores, filtros, envolventes y secuenciación, desde el rack vacío y a tu ritmo.',
        ],
        'cursos/curso-uzz' => [
            'Curso de UZZ gratis: el secuenciador, paso a paso | Animatek',
            'Curso gratis de UZZ, el secuenciador por pasos de Animatek: funciones, salidas y patrones para improvisar en Bitwig, Ableton y VCV Rack.',
        ],
        'vcvrack-lab' => [
            'VCV Rack Lab: guía gratis en español desde cero | Animatek',
            'Guía gratis de VCV Rack en español: instalación, primeros patches, qué hace cada módulo y vídeos ordenados para aprender síntesis modular desde cero.',
        ],
        'cardinal-vst-gratis-vcv-rack-daw' => [
            'Cardinal: VCV Rack gratis como VST en tu DAW | Animatek',
            'Qué es Cardinal, dónde se descarga y cómo se instala: el modular basado en VCV Rack que funciona gratis como plugin en tu DAW, con un patch paso a paso.',
        ],
        // Artículos cuyo título no cabía en Google. En la web se sigue viendo el largo.
        'ambivalent-instruments-vcv-rack' => [ 'Ambivalent Instruments en VCV Rack: Grainer y techno oscuro' ],
        'bitwig-6-beta-11-linux-cachyos-recurrence' => [ 'Bitwig 6 Beta 11 en Linux: Reverse, Recurrence y loops' ],
        'como-controlar-vcv-rack-con-midi-externo-el-patch-definitivo-de-4ms' => [ 'Cómo controlar VCV Rack con MIDI externo y 4ms | Animatek' ],
        'crea-un-sintetizador-sustractivo-basico-con-secuenciador-en-vcv-rack-2' => [ 'Crea un sintetizador sustractivo en VCV Rack 2 | Animatek' ],
        'podcast-produccion-musical-viernes-sonoros' => [ 'Viernes Sonoros: podcast de producción musical | Animatek' ],
        'vcv-patch-nano-random-live' => [ 'Drone complejo en VCV Rack con el Random de Nano | Animatek' ],
        'vcv-rack-2025-guia-principiantes' => [
            'VCV Rack desde cero: guía para principiantes | Animatek',
            'Qué es VCV Rack, cómo instalarlo gratis y cómo montar tu primer patch modular paso a paso. Guía en español con vídeo y ebook gratis.',
        ],
        'academia' => [
            'Cursos de música electrónica online en español | Animatek',
            'Aprende música electrónica desde cero y en español: síntesis con VCV Rack y producción con Bitwig Studio. A tu ritmo y con acceso para siempre.',
        ],
        'clases-privadas' => [
            'Clases de Bitwig y VCV Rack online 1 a 1 | Animatek',
            'Clases particulares en español con Javier Melgar, formador certificado por Bitwig. Trabajamos sobre tus proyectos, a tu nivel. Primera consulta gratis.',
        ],
        '' => [
            'Animatek: aprende síntesis con Bitwig y VCV Rack',
            'Cursos, clases y guías gratis para crear música con Bitwig Studio y VCV Rack, y software propio para el Nord Modular G1 y el M-VAVE FM-1.',
        ],
        'sobre-mi' => [
            'Javier Melgar (Animatek), profesor de Bitwig y VCV Rack',
            'Más de 25 años haciendo música electrónica. Bitwig Certified Trainer, profesor de síntesis y autor de módulos para VCV Rack y editores para el Nord G1.',
        ],
        'products/animatek-nme' => [
            '',
            'Modern editor for the Clavia Nord Modular G1 on Windows, macOS and Linux. Edit patches, manage banks and talk to your synth. One-time payment.',
        ],
        'products/patch-lab-01' => [
            '',
            'Curso con cinco patches de VCV Rack construidos desde cero. 2 h 07 de vídeo, los cinco archivos .vcv y dos plantillas. Pago único, acceso para siempre.',
        ],
        'products/patch-lab-01-vcv-rack-basico' => [
            '',
            'Los dos cursos de VCV Rack en un pack: empieza desde el rack vacío, monta tu primer sinte y termina con cinco patches completos. Pago único.',
        ],
        'products/introduccion-a-vcv-rack' => [
            '',
            'Aprende síntesis modular con VCV Rack 2, gratis en tu ordenador. Osciladores, filtros, envolventes y secuenciación desde cero, con curso en español.',
        ],
        'products/bitwig-desde-cero' => [
            '',
            'Curso de Bitwig Studio con un Bitwig Certified Trainer. Está en desarrollo: entra con precio fundador y recibe cada bloque nuevo según se publica.',
        ],
    ];
}

/** El título y la descripción de la página que se está viendo, o null si no los fijamos aquí. */
function animatek_seo_actual(): ?array {
    if ( is_admin() || is_search() || is_404() || is_preview() ) {
        return null;
    }
    $ruta = animatek_current_request_path();
    if ( '' === $ruta && ! is_front_page() ) {
        return null;
    }

    return animatek_seo_textos()[ $ruta ] ?? null;
}

add_filter( 'rank_math/frontend/title', static function ( $titulo ) {
    return ( animatek_seo_actual()[0] ?? '' ) ?: $titulo;
}, 20 );

add_filter( 'rank_math/frontend/description', static function ( $descripcion ) {
    return animatek_seo_actual()[1] ?? $descripcion;
}, 20 );

/* --- Productos: SureCart imprime otra descripción, larguísima, además de la de Rank Math --- */

add_filter( 'sc_display_product_seo_meta', static function ( $mostrar, $producto ) {
    $seo = animatek_seo_actual();
    if ( ! $mostrar || ! $seo || animatek_seo_propio() ) {
        return $mostrar;
    }
    $foto = $producto->featured_image ? ( $producto->featured_image->attributes( 'full' )->src ?? '' ) : '';
    $meta = [
        'og:locale'      => get_locale(),
        'og:type'        => 'website',
        'og:title'       => $producto->page_title,
        'og:description' => $seo[1],
        'og:url'         => $producto->permalink,
        'og:site_name'   => get_bloginfo( 'name' ),
        'og:image'       => $foto,
    ];
    foreach ( array_filter( $meta ) as $propiedad => $valor ) {
        printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $propiedad ), esc_attr( trim( $valor ) ) );
    }
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

    return false;
}, 10, 2 );

add_filter( 'surecart/product/json_schema', static function ( $datos ) {
    $seo = animatek_seo_actual();
    if ( $seo && is_array( $datos ) && $datos ) {
        $datos['description'] = $seo[1];
    }

    return $datos;
} );

/* --- Fuera de Google: pago, cuenta, certificados de Tutor y «Saved Items» --- */

function animatek_seo_es_interna( string $ruta ): bool {
    return (bool) preg_match( '#^(saved-items|pago|panel-de-clientes|registro-de-estudiante|escritorio(/.*)?|dashboard(/.*)?|tutor-certificate(-verification)?(-\d+)?|certificado(/.*)?)$#', $ruta );
}

add_filter( 'rank_math/frontend/robots', static function ( $robots ) {
    return animatek_seo_es_interna( animatek_current_request_path() ) ? [ 'index' => 'noindex', 'follow' => 'follow' ] : $robots;
}, 20 );

add_filter( 'rank_math/sitemap/entry', static function ( $url ) {
    $ruta = trim( (string) wp_parse_url( is_array( $url ) ? ( $url['loc'] ?? '' ) : '', PHP_URL_PATH ), '/' );

    return animatek_seo_es_interna( $ruta ) ? false : $url;
} );

/* --- Datos de curso y precio --- */

/** Un curso del catálogo como schema.org/Course. El precio sale de inc/animatek-cursos.php. */
function animatek_seo_curso( array $curso ): array {
    $ficha  = home_url( '/cursos/' . $curso['slug'] . '/' );
    $precio = animatek_curso_precio( $curso );
    $clase  = [ '@type' => 'CourseInstance', 'courseMode' => 'Online', 'inLanguage' => 'es' ];
    if ( ! empty( $curso['duracion'] ) ) {
        $clase['courseWorkload'] = $curso['duracion'];
    }

    return [
        '@type'               => 'Course',
        '@id'                 => $ficha . '#curso',
        'url'                 => $ficha,
        'name'                => $curso['titulo'],
        'description'         => $curso['texto'],
        'image'               => $curso['imagen'],
        'inLanguage'          => 'es',
        'isAccessibleForFree' => $precio['gratis'],
        'provider'            => [
            '@type'  => 'Organization',
            'name'   => 'Animatek',
            'url'    => home_url( '/' ),
            'sameAs' => [ 'https://www.youtube.com/@animatek', 'https://github.com/animatek' ],
        ],
        'offers'              => [
            '@type'         => 'Offer',
            'category'      => $precio['gratis'] ? 'Free' : 'Paid',
            'price'         => $precio['gratis'] ? '0' : preg_replace( '/[^\d.]/', '', $precio['importe'] ),
            'priceCurrency' => 'EUR',
            'availability'  => 'https://schema.org/InStock',
            'url'           => $ficha,
        ],
        'hasCourseInstance'   => [ $clase ],
    ];
}

add_action( 'wp_head', static function () {
    if ( is_404() || is_search() ) {
        return;
    }
    $ruta     = animatek_current_request_path();
    $paginas  = [ 'curso-bitwig-studio' => 'bitwig' ];
    if ( ! isset( $paginas[ $ruta ] ) && ! preg_match( '#^(academia$|cursos($|/))#', $ruta ) ) {
        return;
    }
    require_once get_theme_file_path( 'inc/animatek-cursos.php' );
    $catalogo = animatek_cursos();
    $datos    = null;

    if ( in_array( $ruta, [ 'academia', 'cursos' ], true ) ) {
        // En la Academia, Bitwig no está en la rejilla pero tiene su propia sección.
        $lista = [];
        foreach ( array_values( $catalogo ) as $i => $curso ) {
            $lista[] = [ '@type' => 'ListItem', 'position' => $i + 1, 'item' => animatek_seo_curso( $curso ) ];
        }
        $datos = [ '@type' => 'ItemList', 'name' => 'Cursos de Animatek', 'itemListElement' => $lista ];
    } else {
        foreach ( $catalogo as $clave => $curso ) {
            if ( 'cursos/' . $curso['slug'] === $ruta || ( $paginas[ $ruta ] ?? '' ) === $clave ) {
                $datos = animatek_seo_curso( $curso );
                break;
            }
        }
    }

    if ( $datos ) {
        echo '<script type="application/ld+json">' . wp_json_encode( [ '@context' => 'https://schema.org' ] + $datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
    }
}, 20 );
