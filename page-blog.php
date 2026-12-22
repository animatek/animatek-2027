<?php
/** /blog/: el último artículo en grande y el resto en rejilla. */
$pagina = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$blog   = new WP_Query( [ 'post_type' => 'post', 'posts_per_page' => 7, 'paged' => $pagina ] );

// Los temas con más artículos, para entrar por lo que interesa.
$temas = array_filter(
    get_categories( [ 'orderby' => 'count', 'order' => 'DESC' ] ),
    static fn( WP_Term $t ): bool => ! in_array( $t->slug, [ 'blog', 'articulos', 'sin-categoria', 'uncategorized' ], true )
);

get_header();
?>
<div id="primary" class="atk-home">
    <header class="atk-wrap atk-entrada atk-entrada--sola">
        <div>
            <h1>Blog</h1>
            <p class="atk-hero__intro">Artículos, directos y procesos: producción musical en Linux, Bitwig y VCV Rack.</p>
        </div>
        <?php get_search_form(); ?>
        <?php if ( $temas ) : ?>
            <nav class="atk-filtros" aria-label="Temas">
                <?php foreach ( array_slice( $temas, 0, 8 ) as $tema ) : ?><a href="<?php echo esc_url( get_category_link( $tema ) ); ?>"><?php echo esc_html( mb_strtoupper( mb_substr( $tema->name, 0, 1 ) ) . mb_substr( $tema->name, 1 ) ); ?></a><?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </header>

    <section class="atk-wrap atk-listado" id="articulos" aria-label="Artículos">
        <?php if ( $blog->have_posts() ) : $blog->the_post(); ?>
            <?php animatek_tarjeta( animatek_post_datos(), true ); ?>
            <?php if ( $blog->post_count > 1 ) : ?>
                <div class="atk-tarjetas"><?php while ( $blog->have_posts() ) { $blog->the_post(); animatek_tarjeta( animatek_post_datos() ); } ?></div>
            <?php endif; ?>
            <?php animatek_paginacion( $blog ); ?>
        <?php else : ?>
            <p>Aún no hay artículos publicados.</p>
        <?php endif; wp_reset_postdata(); ?>
    </section>
</div>
<?php
get_footer();
