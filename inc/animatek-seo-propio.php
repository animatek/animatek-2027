<?php
/**
 * Lo que hacía Rank Math, hecho por el tema. Solo trabaja si Rank Math está apagado.
 *
 * Usa los mismos filtros (rank_math/…) que ya usan functions.php, animatek-seo.php y animatek-seo-mapa.php:
 * así los textos se escriben una vez y valen con el plugin encendido o apagado. También lee los títulos,
 * las descripciones y la verificación de Google que quedaron guardados en la base de datos.
 *
 * Para una entrada nueva no hay que rellenar nada: el título es el suyo y la descripción, su extracto.
 *
 * @package Animatek
 */
defined( 'ABSPATH' ) || exit;

function animatek_seo_propio(): bool {
    return ! defined( 'RANK_MATH_VERSION' ) && ! class_exists( 'RankMath' );
}

/** Un dato que dejó escrito Rank Math en la entrada o en la categoría que se ve. */
function animatek_seo_meta( string $clave ) {
    $id = get_queried_object_id();
    if ( ! $id ) {
        return '';
    }
    if ( is_singular() ) {
        return get_post_meta( $id, 'rank_math_' . $clave, true );
    }
    return is_category() || is_tag() || is_tax() ? get_term_meta( $id, 'rank_math_' . $clave, true ) : '';
}

/** Cambia las variables de Rank Math (%title%, %sep%…); si queda alguna sin conocer, no se usa el texto. */
function animatek_seo_variables( string $texto ): string {
    $texto = strtr( $texto, [
        '%title%' => is_singular() ? wp_strip_all_tags( get_the_title( get_queried_object_id() ) ) : '', '%term%' => is_singular() ? '' : single_term_title( '', false ),
        '%sep%' => '|', '%sitename%' => 'Animatek', '%sitedesc%' => get_bloginfo( 'description' ), '%page%' => '', '%excerpt%' => animatek_seo_resumen(),
        '%currentyear%' => wp_date( 'Y' ),
    ] );
    return preg_match( '/%[a-z_]+(\([^)]*\))?%/i', $texto ) ? '' : trim( preg_replace( '/\s+/u', ' ', $texto ) );
}

/** El extracto o, si no hay, el principio del texto. */
function animatek_seo_resumen(): string {
    if ( is_category() || is_tag() || is_tax() ) {
        return trim( wp_strip_all_tags( term_description() ) );
    }
    $post = is_singular() ? get_queried_object() : null;
    if ( ! $post instanceof WP_Post || post_password_required( $post ) ) {
        return '';
    }
    $texto = $post->post_excerpt ?: strip_shortcodes( preg_replace( '#<(script|style|figure|h[1-6])\b.*?</\1>#is', ' ', $post->post_content ) );
    return html_entity_decode( trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( preg_replace( '#</?(p|div|li|ul|ol|br|h[1-6]|td|tr)\b#i', ' $0', $texto ) ) ) ), ENT_QUOTES, 'UTF-8' );
}

function animatek_seo_titulo(): string {
    $titulo = animatek_seo_variables( (string) animatek_seo_meta( 'title' ) );
    if ( ! $titulo ) {
        $nombre = match ( true ) {
            is_404()                               => 'Página no encontrada',
            is_search()                            => 'Buscar: ' . get_search_query( false ),
            is_singular()                          => get_the_title( get_queried_object_id() ),
            is_category() || is_tag() || is_tax()  => single_term_title( '', false ),
            is_author()                            => get_the_author_meta( 'display_name', get_queried_object_id() ),
            is_post_type_archive()                 => post_type_archive_title( '', false ),
            default                                => '',
        };
        $nombre = html_entity_decode( trim( wp_strip_all_tags( (string) $nombre ) ), ENT_QUOTES, 'UTF-8' );
        $titulo = $nombre ? "$nombre | Animatek" : 'Animatek';
    }
    return (string) apply_filters( 'rank_math/frontend/title', $titulo );
}

function animatek_seo_descripcion(): string {
    if ( is_404() || is_search() ) {
        return '';
    }
    $texto = animatek_seo_variables( (string) animatek_seo_meta( 'description' ) ) ?: animatek_seo_resumen();
    return (string) apply_filters( 'rank_math/frontend/description', $texto );
}

function animatek_seo_robots(): array {
    $guardado = (array) animatek_seo_meta( 'robots' );
    $fuera    = is_404() || is_search() || is_author() || is_date() || is_tag() || is_attachment() || in_array( 'noindex', $guardado, true )
        || ( ( is_category() || is_tax() ) && ! ( get_queried_object()->count ?? 0 ) );
    $robots   = [ 'index' => $fuera ? 'noindex' : 'index', 'follow' => in_array( 'nofollow', $guardado, true ) ? 'nofollow' : 'follow' ];
    if ( ! $fuera ) {
        $robots += [ 'max-snippet' => 'max-snippet:-1', 'max-video-preview' => 'max-video-preview:-1', 'max-image-preview' => 'max-image-preview:large' ];
    }
    return array_values( (array) apply_filters( 'rank_math/frontend/robots', $robots ) );
}

function animatek_seo_canonica(): string {
    if ( is_404() || is_search() ) {
        return '';
    }
    $url = (string) ( animatek_seo_meta( 'canonical_url' ) ?: ( is_singular() ? wp_get_canonical_url( get_queried_object_id() ) : '' ) );
    if ( ! $url ) {
        $url = match ( true ) {
            is_front_page()                        => home_url( '/' ),
            is_category() || is_tag() || is_tax()  => (string) get_term_link( get_queried_object() ),
            is_author()                            => get_author_posts_url( get_queried_object_id() ),
            is_post_type_archive()                 => (string) get_post_type_archive_link( get_query_var( 'post_type' ) ),
            default                                => '',
        };
        // Rutas que pone un plugin, como el listado de cursos de Tutor.
        $url    = $url ?: home_url( '/' . preg_replace( '#/page/\d+$#', '', animatek_current_request_path() ) . '/' );
        $pagina = (int) get_query_var( 'paged' );
        $url    = $url && $pagina > 1 ? trailingslashit( $url ) . "page/$pagina/" : $url;
    }
    return (string) apply_filters( 'rank_math/frontend/canonical', $url );
}

/** La imagen al compartir: la nuestra, la elegida a mano, la destacada, la del producto o la de portada. */
function animatek_seo_foto(): array {
    $url = animatek_seo_imagen() ?: ( animatek_software_seo_context()['image'] ?? '' ) ?: (string) animatek_seo_meta( 'facebook_image' );
    $id  = ! $url && is_singular() ? (int) get_post_thumbnail_id( get_queried_object_id() ) : 0;
    if ( $id && ( $foto = wp_get_attachment_image_src( $id, 'full' ) ) ) {
        return [ 'url' => $foto[0], 'width' => $foto[1], 'height' => $foto[2], 'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ), 'type' => (string) get_post_mime_type( $id ) ];
    }
    if ( ! $url && is_singular( 'sc_product' ) && function_exists( 'sc_get_product' ) ) {
        $producto = sc_get_product( get_queried_object_id() );
        $url      = $producto && $producto->featured_image ? (string) ( $producto->featured_image->attributes( 'full' )->src ?? '' ) : '';
    }
    $url = $url ?: get_theme_file_uri( 'images/social/inicio.jpg' );
    return [ 'url' => $url ] + ( str_contains( $url, '/images/social/' ) ? [ 'width' => 1200, 'height' => 630, 'type' => 'image/jpeg' ] : [] );
}

/** Quién publica, qué web es y qué página: lo mínimo que lee Google, sin repetir lo que ya dan software, cursos y glosario. */
function animatek_seo_datos( string $titulo, string $descripcion, string $url, array $foto ): array {
    $quien = home_url( '/#organization' );
    $grafo = [
        [
            '@type' => 'Organization', '@id' => $quien, 'name' => 'Animatek', 'url' => home_url( '/' ),
            'logo' => [ '@type' => 'ImageObject', 'url' => get_theme_file_uri( 'images/iconos/web-app-manifest-512x512.png' ), 'width' => 512, 'height' => 512 ],
            'founder' => [ '@type' => 'Person', '@id' => home_url( '/#javier' ), 'name' => 'Javier Melgar', 'url' => home_url( '/sobre-mi/' ) ],
            'sameAs' => [ 'https://www.youtube.com/@animatek', 'https://github.com/animatek' ],
        ],
        [
            '@type' => 'WebSite', '@id' => home_url( '/#website' ), 'url' => home_url( '/' ), 'name' => 'Animatek', 'inLanguage' => 'es', 'publisher' => [ '@id' => $quien ],
            'potentialAction' => [ '@type' => 'SearchAction', 'target' => home_url( '/?s={search_term_string}' ), 'query-input' => 'required name=search_term_string' ],
        ],
        [
            '@type' => is_front_page() || ! ( is_category() || is_tax() ) ? 'WebPage' : 'CollectionPage', '@id' => $url . '#webpage', 'url' => $url, 'name' => $titulo,
            'description' => $descripcion, 'inLanguage' => 'es', 'isPartOf' => [ '@id' => home_url( '/#website' ) ], 'primaryImageOfPage' => [ '@type' => 'ImageObject', 'url' => $foto['url'] ],
        ],
    ];
    if ( is_singular( 'post' ) ) {
        $post    = get_queried_object();
        $grafo[] = [
            '@type' => 'BlogPosting', '@id' => $url . '#articulo', 'headline' => wp_strip_all_tags( get_the_title( $post ) ), 'description' => $descripcion, 'image' => $foto['url'],
            'datePublished' => get_post_time( 'c', false, $post ), 'dateModified' => get_post_modified_time( 'c', false, $post ), 'inLanguage' => 'es',
            'author' => [ '@id' => home_url( '/#javier' ) ], 'publisher' => [ '@id' => $quien ], 'mainEntityOfPage' => [ '@id' => $url . '#webpage' ],
        ];
        $grafo[] = [ '@type' => 'BreadcrumbList', 'itemListElement' => [
            [ '@type' => 'ListItem', 'position' => 1, 'name' => 'Animatek', 'item' => home_url( '/' ) ],
            [ '@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => home_url( '/blog/' ) ],
            [ '@type' => 'ListItem', 'position' => 3, 'name' => wp_strip_all_tags( get_the_title( $post ) ), 'item' => $url ],
        ] ];
    }
    return [ '@context' => 'https://schema.org', '@graph' => $grafo ];
}

function animatek_seo_cabecera(): void {
    $titulo      = animatek_seo_titulo();
    $descripcion = animatek_seo_descripcion();
    $url         = animatek_seo_canonica();
    $foto        = animatek_seo_foto();
    $contexto    = animatek_software_seo_context() ?: [];
    $robots      = animatek_seo_robots();
    $google      = is_front_page() ? trim( (string) ( get_option( 'rank-math-options-general', [] )['google_verify'] ?? '' ) ) : '';

    $meta = [ [ 'name', 'description', $descripcion ], [ 'name', 'robots', implode( ', ', $robots ) ], [ 'name', 'google-site-verification', $google ] ];
    if ( ! is_404() && ! is_search() ) {
        $es_entrada = is_singular( 'post' );
        array_push( $meta,
            [ 'property', 'og:locale', $contexto['locale'] ?? 'es_ES' ],
            [ 'property', 'og:type', $es_entrada ? 'article' : ( is_singular( 'sc_product' ) || 'product' === ( $contexto['type'] ?? '' ) ? 'product' : 'website' ) ],
            [ 'property', 'og:title', $titulo ], [ 'property', 'og:description', $descripcion ], [ 'property', 'og:url', $url ], [ 'property', 'og:site_name', 'Animatek' ],
            [ 'property', 'og:image', $foto['url'] ]
        );
        foreach ( [ 'width', 'height', 'alt', 'type' ] as $dato ) {
            $meta[] = [ 'property', "og:image:$dato", (string) ( $foto[ $dato ] ?? '' ) ];
        }
        if ( $es_entrada ) {
            $meta[] = [ 'property', 'article:published_time', get_post_time( 'c', false, get_queried_object() ) ];
            $meta[] = [ 'property', 'article:modified_time', get_post_modified_time( 'c', false, get_queried_object() ) ];
        }
        $meta[] = [ 'name', 'twitter:card', 'summary_large_image' ];
    }
    foreach ( $meta as [ $tipo, $nombre, $valor ] ) {
        if ( '' !== (string) $valor ) {
            printf( "<meta %s=\"%s\" content=\"%s\">\n", $tipo, esc_attr( $nombre ), esc_attr( $valor ) ); // phpcs:ignore WordPress.Security.EscapeOutput
        }
    }
    if ( $url ) {
        echo '<link rel="canonical" href="' . esc_url( $url ) . "\">\n";
    }
    if ( $url && ! $contexto && ! in_array( 'noindex', $robots, true ) ) {
        echo '<script type="application/ld+json">' . wp_json_encode( animatek_seo_datos( $titulo, $descripcion, $url, $foto ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . "</script>\n";
    }
}

add_action( 'wp', static function () {
    if ( ! animatek_seo_propio() || is_admin() || is_feed() ) {
        return;
    }
    add_filter( 'pre_get_document_title', static fn() => esc_html( animatek_seo_titulo() ), 99 );
    add_action( 'wp_head', 'animatek_seo_cabecera', 1 );
    remove_action( 'wp_head', 'rel_canonical' );
    remove_filter( 'wp_robots', 'wp_robots_max_image_preview_large' );
    remove_action( 'wp_head', 'wp_robots', 1 );
    add_filter( 'sc_display_product_seo_meta', '__return_false', 99 );
} );

/* === Mapa XML, en la misma dirección que ya conoce Google === */

/** Los tipos de contenido del mapa: nombre del archivo → tipo. */
function animatek_mapa_tipos(): array {
    return array_filter( [ 'post' => 'post', 'page' => 'page', 'glosario' => 'glosario', 'sc_product' => 'sc_product', 'courses' => 'courses' ], 'post_type_exists' );
}

function animatek_mapa_entradas( string $tipo ): array {
    $lista = [];
    if ( 'category' === $tipo ) {
        foreach ( get_categories( [ 'hide_empty' => true ] ) as $tema ) {
            $lista[] = apply_filters( 'rank_math/sitemap/entry', [ 'loc' => get_term_link( $tema ), 'mod' => '' ], 'term', $tema );
        }
        return array_values( array_filter( $lista ) );
    }
    if ( 'page' === $tipo && 'page' !== get_option( 'show_on_front' ) ) {
        $lista[] = [ 'loc' => home_url( '/' ), 'mod' => (string) get_lastpostmodified( 'gmt' ) ? mysql2date( 'c', get_lastpostmodified( 'gmt' ), false ) : '' ];
    }
    if ( 'courses' === $tipo ) {
        $lista[] = [ 'loc' => home_url( '/cursos/' ), 'mod' => '' ];
    }
    $entradas = get_posts( [ 'post_type' => $tipo, 'post_status' => 'publish', 'has_password' => false, 'numberposts' => 2000, 'orderby' => 'modified', 'order' => 'DESC' ] );
    foreach ( $entradas as $post ) {
        if ( in_array( 'noindex', (array) get_post_meta( $post->ID, 'rank_math_robots', true ), true ) ) {
            continue;
        }
        $lista[] = apply_filters( 'rank_math/sitemap/entry', [
            'loc'  => get_permalink( $post ),
            'mod'  => get_post_modified_time( 'c', true, $post ),
            'foto' => (string) get_the_post_thumbnail_url( $post, 'full' ),
        ], 'post', $post );
    }
    return array_values( array_filter( $lista ) );
}

add_action( 'template_redirect', static function () {
    $ruta = animatek_current_request_path();
    if ( ! animatek_seo_propio() || ! preg_match( '#^(?:(sitemap_index|sitemap|wp-sitemap[a-z0-9_-]*)|([a-z_-]+)-sitemap)\.xml$#', $ruta, $m ) ) {
        return;
    }
    // Las otras direcciones de mapa que ha tenido la web, también la de categorías de curso de Rank Math.
    if ( ( ! empty( $m[1] ) && 'sitemap_index' !== $m[1] ) || 'course-category-sitemap.xml' === $ruta ) {
        wp_safe_redirect( home_url( '/sitemap_index.xml' ), 301 );
        exit;
    }
    $tipos = [ ...array_keys( animatek_mapa_tipos() ), 'category' ];
    if ( ! empty( $m[2] ) && ! in_array( $m[2], $tipos, true ) ) {
        return;
    }
    status_header( 200 );
    header( 'Content-Type: application/xml; charset=UTF-8' );
    header( 'X-Robots-Tag: noindex, follow' );
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    if ( ! empty( $m[2] ) ) {
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        foreach ( animatek_mapa_entradas( $m[2] ) as $una ) {
            echo "\t<url><loc>" . esc_url( $una['loc'] ) . '</loc>' . ( $una['mod'] ? '<lastmod>' . esc_html( $una['mod'] ) . '</lastmod>' : '' )
                . ( empty( $una['foto'] ) ? '' : '<image:image><image:loc>' . esc_url( $una['foto'] ) . '</image:loc></image:image>' ) . "</url>\n";
        }
        exit( '</urlset>' );
    }
    $indice = '';
    foreach ( $tipos as $tipo ) {
        $lista = animatek_mapa_entradas( $tipo );
        if ( $lista ) {
            $ultima  = max( array_column( $lista, 'mod' ) );
            $indice .= "\t<sitemap><loc>" . esc_url( home_url( "/$tipo-sitemap.xml" ) ) . '</loc>' . ( $ultima ? "<lastmod>$ultima</lastmod>" : '' ) . "</sitemap>\n";
        }
    }
    echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n" . apply_filters( 'rank_math/sitemap/index', $indice ) . '</sitemapindex>'; // phpcs:ignore WordPress.Security.EscapeOutput
    exit;
}, 0 );

// El mapa de WordPress repetiría lo mismo con otros nombres.
add_filter( 'wp_sitemaps_enabled', static fn( $si ) => animatek_seo_propio() ? false : $si );
add_filter( 'robots_txt', static fn( $texto, $publica ) => animatek_seo_propio() && $publica ? rtrim( $texto ) . "\n\nSitemap: " . home_url( '/sitemap_index.xml' ) . "\n" : $texto, 9, 2 );
