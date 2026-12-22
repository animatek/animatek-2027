<?php
/**
 * Lo que ven los buscadores y las redes: idioma, imagen al compartir, páginas del blog,
 * glosario y mapa XML. Los títulos escritos a mano están en inc/animatek-seo.php.
 *
 * @package Animatek
 */
defined( 'ABSPATH' ) || exit;

/** Idioma de verdad en <html>: las páginas -eng salían como español. */
add_filter( 'language_attributes', static function ( $atributos ) {
    $contexto = is_admin() ? [] : animatek_software_seo_context();
    return empty( $contexto['lang'] ) ? $atributos : preg_replace( '/(?<![\w-])lang="[^"]*"/', 'lang="' . esc_attr( $contexto['lang'] ) . '"', $atributos );
}, 22 );

/* === Títulos y descripciones que faltan. Si la página ya los tiene en Rank Math, mandan los suyos === */

function animatek_seo_suplentes(): array {
    return [
        'vcvrack-lab'                => [ 'VCV Rack Lab: aprende síntesis modular gratis | Animatek', 'Guía gratis de VCV Rack en español: instalación, primeros patches, módulos y vídeos ordenados para aprender síntesis modular desde cero.' ],
        'blog'                       => [ 'Blog de producción musical: Bitwig y VCV Rack | Animatek', 'Tutoriales, directos y pruebas de sintes: Bitwig, VCV Rack, el M-VAVE FM-1 y producción musical en Linux, explicados en español.' ],
        'tienda'                     => [ 'Tienda: cursos, patches y secuenciadores | Animatek', 'Cursos de VCV Rack y Bitwig, clases 1 a 1, patches y software musical de Animatek. Pago único y acceso inmediato.' ],
        'contacto'                   => [ 'Contacto | Animatek', 'Escríbeme para clases, cursos, talleres, charlas, directos o dudas con Bitwig, VCV Rack y el software de Animatek.' ],
        'reservar-clase'             => [ 'Reserva tu clase de Bitwig o VCV Rack | Animatek', 'Dime qué quieres trabajar y cuándo te viene bien, y te propongo una hora. Clases 1 a 1 online de Bitwig, VCV Rack y síntesis, en español.' ],
        'condiciones-y-contratacion' => [ '', 'Condiciones de compra de Animatek: cómo se compra, precios, entrega, cursos online, clases y lo que puedes hacer con cada producto.' ],
        'reembolso_devoluciones'     => [ '', 'Devoluciones en Animatek: plazos para clases, cursos y descargas, y el formulario para desistir de una compra con justificante por correo.' ],
        'politica-privacidad'        => [ '', 'Aviso legal de Animatek, qué datos se usan y para qué, quién los trata, tus derechos y las pocas cookies que usa la web.' ],
    ];
}

function animatek_seo_suplente( int $cual, string $meta, $valor ) {
    $suplente = animatek_seo_suplentes()[ animatek_current_request_path() ][ $cual ] ?? '';
    return $suplente && is_page() && ( ! get_post_meta( get_queried_object_id(), $meta, true ) || animatek_legal_actual() ) ? $suplente : $valor;
}

/** Corta por la última frase que quepa y, si no la hay, por la última palabra. */
function animatek_seo_recortar( string $texto, int $max = 155 ): string {
    $texto = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $texto ) ) );
    if ( mb_strlen( $texto ) <= $max + 5 ) {
        return $texto;
    }
    $trozo = mb_substr( $texto, 0, $max );
    if ( preg_match( '/^.{70,}[.!?](?=\s)/u', $trozo . ' ', $m ) ) {
        return $m[0];
    }
    return rtrim( preg_replace( '/\s+\S*$/u', '', $trozo ), ' ,;:.(—-' ) . '…';
}

add_filter( 'rank_math/frontend/title', static function ( $titulo ) {
    $titulo = animatek_seo_suplente( 0, 'rank_math_title', $titulo );
    if ( is_singular( 'glosario' ) && ! get_post_meta( get_the_ID(), 'rank_math_title', true ) ) {
        $termino = wp_strip_all_tags( get_the_title() );
        $titulo  = mb_strlen( $termino ) <= 32 ? "$termino: qué es | Glosario Animatek" : "$termino | Glosario Animatek";
    }
    $pagina = max( (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
    $titulo = preg_replace( '/ [·•–-] Animatek$/u', ' | Animatek', $titulo ); // Un solo separador en toda la web.
    if ( $pagina > 1 ) {
        $titulo = preg_replace( '/( \| Animatek)?$/u', " · Página $pagina$1", $titulo, 1 );
    }
    // Google corta hacia los 60 caracteres: si no cabe, sobra la marca y no el tema.
    return mb_strlen( $titulo ) > 62 ? preg_replace( '/ \| (Glosario )?Animatek$/u', '', $titulo ) : $titulo;
}, 30 );

add_filter( 'rank_math/frontend/description', static function ( $texto ) {
    $texto = (string) animatek_seo_suplente( 1, 'rank_math_description', $texto );
    if ( is_category() && '' === trim( $texto ) ) {
        return sprintf( 'Artículos sobre %s en el blog de Animatek: tutoriales, directos y pruebas explicados en español.', single_cat_title( '', false ) );
    }
    if ( is_tax( 'glosario_categoria' ) && '' === trim( $texto ) ) {
        return sprintf( 'Términos de %s explicados en claro en el glosario de producción musical y síntesis de Animatek.', single_term_title( '', false ) );
    }
    if ( is_singular( 'glosario' ) && mb_strlen( $texto ) < 75 ) {
        $texto = get_the_title() . ': ' . rtrim( $texto ) . ' Explicado en el glosario de síntesis de Animatek.';
    }
    // Las entrevistas antiguas son solo un vídeo: sin texto no había de dónde sacar la descripción.
    if ( is_singular( 'post' ) && '' === trim( $texto ) ) {
        $texto = get_the_title() . ': vídeo de Animatek sobre música electrónica y producción musical, en español.';
    }
    return animatek_seo_recortar( $texto );
}, 30 );

// La página 2 del blog decía que su dirección buena era la primera, y Google no seguía hasta los artículos viejos.
add_filter( 'rank_math/frontend/canonical', static function ( $url ) {
    $pagina = max( (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
    return is_page( 'blog' ) && $pagina > 1 ? home_url( "/blog/page/$pagina/" ) : $url;
}, 30 );

/* === Imagen al compartir (1200x630): resources/dibujos/social.cjs === */

function animatek_seo_imagen(): string {
    $de = [
        '' => 'inicio', 'labs' => 'labs', 'vcvrack-lab' => 'lab-vcv', 'bitwig-lab' => 'lab-bitwig', 'fm1-lab' => 'lab-fm1', 'empezar' => 'empezar',
        'academia' => 'cursos', 'cursos' => 'cursos', 'curso-bitwig-studio' => 'curso-bitwig', 'cursos/bitwig-desde-cero' => 'curso-bitwig', 'cursos/patch-lab-01' => 'patch-lab',
        'clases-privadas' => 'clases', 'reservar-clase' => 'clases', 'consulta-gratuita' => 'consulta',
        'tienda' => 'tienda', 'blog' => 'blog', 'gear' => 'gear', 'sample-packs' => 'samples', 'contacto' => 'contacto',
        'software' => 'software', 'glosario' => 'glosario',
    ];
    $ruta   = preg_replace( '#/page/\d+$#', '', animatek_current_request_path() );
    $imagen = $de[ $ruta ] ?? ( is_singular( 'glosario' ) ? 'glosario' : ( is_singular( 'courses' ) ? 'cursos' : '' ) );
    return $imagen ? get_theme_file_uri( "images/social/$imagen.jpg" ) : '';
}

foreach ( [ 'facebook', 'twitter' ] as $atk_red ) {
    add_action( "rank_math/opengraph/$atk_red/add_images", static function ( $imagenes ) {
        if ( animatek_seo_imagen() ) {
            $imagenes->add_image( [ 'url' => animatek_seo_imagen(), 'width' => 1200, 'height' => 630, 'type' => 'image/jpeg' ] );
        }
    }, 5 );
    // Sin foto propia, la portada; antes salía la del antiguo bono de clases.
    add_action( "rank_math/opengraph/$atk_red/add_additional_images", static function ( $imagenes ) {
        if ( ! $imagenes->has_images() ) {
            $imagenes->add_image( [ 'url' => get_theme_file_uri( 'images/social/inicio.jpg' ), 'width' => 1200, 'height' => 630, 'type' => 'image/jpeg' ] );
        }
    } );
}
add_filter( 'rank_math/opengraph/pre_set_default_image', '__return_true' );
unset( $atk_red );

// Tutor repite en cada curso las etiquetas sociales, con el texto entero del curso como descripción.
add_action( 'wp', static function () {
    foreach ( $GLOBALS['wp_filter']['wp_head']->callbacks[10] ?? [] as $gancho ) {
        if ( is_array( $gancho['function'] ) && 'social_share_content' === $gancho['function'][1] ) {
            remove_action( 'wp_head', $gancho['function'], 10 );
        }
    }
} );

/* === Qué se indexa y mapa XML === */

function animatek_seo_oculta(): bool {
    return is_singular( [ 'lesson', 'tutor_quiz', 'tutor_assignments' ] ) || is_category( [ 'blog', 'sin-categoria', 'uncategorized' ] )
        || is_tax( [ 'course-category', 'course-tag' ] ); // Repiten el listado de cursos.
}

add_filter( 'rank_math/frontend/robots', static fn( $robots ) => animatek_seo_oculta() ? [ 'index' => 'noindex', 'follow' => 'follow' ] : $robots, 30 );
add_filter( 'rank_math/sitemap/exclude_post_type', static fn( $fuera, $tipo ) => $fuera || in_array( $tipo, [ 'lesson', 'tutor_quiz', 'tutor_assignments' ], true ), 10, 2 );

// Fuera del mapa lo que redirige y lo que no se indexa: Google lo cuenta como error.
add_filter( 'rank_math/sitemap/entry', static function ( $url, $clase = '', $objeto = null ) {
    if ( ! is_array( $url ) ) {
        return $url;
    }
    $ruta = trim( (string) wp_parse_url( $url['loc'] ?? '', PHP_URL_PATH ), '/' );
    if ( isset( animatek_redirecciones()[ $ruta ] ) || ( 'term' === $clase && in_array( $objeto->slug ?? '', [ 'blog', 'sin-categoria', 'uncategorized' ], true ) ) ) {
        return false;
    }
    return $url;
}, 20, 3 );

// El mapa del software, los Labs y las descargas, dentro del índice que ya lee Google.
add_filter( 'rank_math/sitemap/index', static fn( $xml ) => $xml . "\t<sitemap>\n\t\t<loc>" . esc_url( home_url( '/animatek-software-sitemap.xml' ) ) . "</loc>\n\t\t<lastmod>" . gmdate( 'c', filemtime( get_theme_file_path( 'style.css' ) ) ) . "</lastmod>\n\t</sitemap>\n" );

// Rank Math guarda el mapa hecho: al estrenar versión del tema se rehace.
add_action( 'init', static function () {
    $version = wp_get_theme()->get( 'Name' ) . wp_get_theme()->get( 'Version' ) . '-1';
    if ( get_option( 'animatek_mapa_version' ) !== $version && class_exists( '\RankMath\Sitemap\Cache' ) ) {
        update_option( 'animatek_mapa_version', $version );
        \RankMath\Sitemap\Cache::invalidate_storage();
    }
}, 99 );
