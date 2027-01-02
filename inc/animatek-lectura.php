<?php
/** Lo que comparten el blog, sus archivos, la búsqueda y los artículos. */
defined( 'ABSPATH' ) || exit;

/** Las categorías que dicen de qué va un artículo: «Blog» y las de relleno no lo dicen. */
function animatek_post_temas( ?int $post_id = null ): array {
    $temas = array_filter(
        get_the_category( $post_id ?? get_the_ID() ),
        static fn( WP_Term $t ): bool => ! in_array( $t->slug, [ 'blog', 'articulos', 'sin-categoria', 'uncategorized' ], true )
    );
    return array_values( $temas );
}

/** El título, con guion que no se parte en los modelos: «FM-1», «TB-303». */
function animatek_titulo(): string {
    return preg_replace( '/(?<=[A-Z])-(?=\d)/', "\u{2011}", get_the_title() );
}

/** La tarjeta de una entrada en un listado. $sobre es lo que va encima del título. */
function animatek_tarjeta( string $sobre = '', bool $grande = false ): void {
    ?>
    <article class="atk-tarjeta<?php echo $grande ? ' atk-tarjeta--grande' : ''; ?>">
        <a href="<?php the_permalink(); ?>">
            <?php
            $atributos = [ 'alt' => '', 'loading' => $grande ? 'eager' : 'lazy' ];
            if ( $grande ) {
                $atributos['sizes'] = '(max-width: 781px) 92vw, 52vw'; // Lo que ocupa de verdad: sin esto el móvil baja una de más.
            }
            echo animatek_foto_webp( get_the_post_thumbnail( null, $grande ? 'large' : 'medium_large', $atributos ), (int) get_post_thumbnail_id() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            ?>
            <div>
                <?php if ( $sobre ) : ?><p class="atk-fecha"><?php echo esc_html( $sobre ); ?></p><?php endif; ?>
                <h2><?php echo wp_kses_post( animatek_titulo() ); ?></h2>
                <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), $grande ? 40 : 24 ) ); ?></p>
            </div>
        </a>
    </article>
    <?php
}

/** «6 de diciembre de 2026 · VCV Rack». */
function animatek_post_datos(): string {
    $temas = animatek_post_temas();
    return implode( ' · ', array_filter( [ get_the_date( 'j \d\e F \d\e Y' ), $temas ? mb_strtoupper( mb_substr( $temas[0]->name, 0, 1 ) ) . mb_substr( $temas[0]->name, 1 ) : '' ] ) );
}

/** Los números de página de un listado. */
function animatek_paginacion( ?WP_Query $consulta = null ): void {
    $consulta ??= $GLOBALS['wp_query'];
    $enlaces = paginate_links( [
        'base'      => str_replace( '999999999', '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
        'current'   => max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) ),
        'total'     => $consulta->max_num_pages,
        'prev_text' => 'Anterior',
        'next_text' => 'Siguiente',
    ] );
    if ( $enlaces ) {
        $enlaces = str_replace( '/page/1/"', '/"', $enlaces ); // La página 1 es la propia portada del listado.
        echo '<nav class="atk-paginas" aria-label="Páginas">' . $enlaces . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}

/** Página de categoría o de etiqueta. */
function animatek_archivo( string $titulo, string $descripcion, string $vacio ): void {
    ?>
    <div id="primary" class="atk-home">
        <header class="atk-wrap atk-entrada atk-entrada--sola">
            <div>
                <p class="atk-miga"><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></p>
                <h1><?php echo esc_html( $titulo ); ?></h1>
                <?php if ( $descripcion ) : ?><div class="atk-hero__intro"><?php echo wp_kses_post( $descripcion ); ?></div><?php endif; ?>
            </div>
        </header>
        <section class="atk-wrap atk-listado">
            <?php if ( have_posts() ) : ?>
                <div class="atk-tarjetas"><?php while ( have_posts() ) { the_post(); animatek_tarjeta( animatek_post_datos() ); } ?></div>
                <?php animatek_paginacion(); ?>
            <?php else : ?>
                <p><?php echo esc_html( $vacio ); ?></p>
            <?php endif; ?>
        </section>
    </div>
    <?php
}

/** Los iconos y las categorías del glosario. Los términos los pone el plugin. */
function animatek_glosario(): array {
    static $datos = null;
    return $datos ??= require get_theme_file_path( 'inc/glosario-data.php' );
}

function animatek_glosario_icono( string $slug, string $categoria ): string {
    $g     = animatek_glosario();
    $clave = $g['icon_map'][ $slug ] ?? $g['cat_icons'][ $categoria ] ?? 'sine';
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( $g['icons'][ $clave ] ?? $g['icons']['sine'] ) . '</svg>';
}

/** Un término en una lista. $termino: term, slug, category, definition y, con el plugin activo, url. */
function animatek_glosario_termino( array $termino ): void {
    $url = $termino['url'] ?? '';
    $tag = $url ? 'a' : 'div';
    ?>
    <<?php echo $tag; ?><?php echo $url ? ' href="' . esc_url( $url ) . '"' : ''; ?> class="atk-termino" data-category="<?php echo esc_attr( $termino['category'] ); ?>">
        <?php echo animatek_glosario_icono( $termino['slug'], $termino['category'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        <b><?php echo esc_html( $termino['term'] ); ?></b>
        <span><?php echo esc_html( $termino['definition'] ); ?></span>
    </<?php echo $tag; ?>>
    <?php
}

/** Una ficha del glosario (WP_Post) con la forma que pide animatek_glosario_termino(). */
function animatek_glosario_de_post( WP_Post $post, string $categoria ): array {
    return [
        'term'       => get_the_title( $post ),
        'slug'       => $post->post_name,
        'category'   => $categoria,
        'definition' => function_exists( 'agl_definicion' ) ? agl_definicion( $post->ID ) : '',
        'url'        => get_permalink( $post ),
    ];
}
