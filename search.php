<?php
/** Resultados de búsqueda, por grupos: inc/animatek-buscador.php. */
$atk_busca    = get_search_query( false );
$atk_primera  = ! is_paged() && '' !== trim( $atk_busca );
$atk_paginas  = $atk_primera ? animatek_buscador_hallar( $atk_busca ) : [];
$atk_terminos = null;
if ( $atk_primera && post_type_exists( 'glosario' ) ) {
    // Los que llevan la palabra en el nombre; si no hay, los tres primeros que hablan de ella.
    foreach ( [ 'post_title' => 6, 'post_excerpt' => 3 ] as $atk_donde => $atk_max ) {
        $atk_terminos = new WP_Query( [ 'post_type' => 'glosario', 's' => $atk_busca, 'search_columns' => [ $atk_donde ], 'posts_per_page' => $atk_max, 'no_found_rows' => true ] );
        if ( $atk_terminos->have_posts() ) {
            break;
        }
    }
}
$atk_blog     = (int) $GLOBALS['wp_query']->found_posts;
$atk_hay      = $atk_paginas || $atk_blog || ( $atk_terminos && $atk_terminos->have_posts() );
get_header();
?>
<div id="primary" class="atk-home">
    <header class="atk-wrap atk-entrada atk-entrada--sola">
        <div>
            <h1>Buscar</h1>
            <p class="atk-hero__intro" role="status"><?php echo esc_html( sprintf( $atk_hay ? 'Esto es lo que hay sobre «%s».' : 'No hay nada con «%s». Prueba con otras palabras o mira el glosario.', $atk_busca ) ); ?></p>
        </div>
        <?php get_search_form(); ?>
    </header>

    <?php if ( $atk_paginas ) : ?>
    <section class="atk-wrap atk-hallado" aria-labelledby="h-paginas">
        <h2 id="h-paginas">Cursos, guías y software</h2>
        <div class="atk-tarjetas">
            <?php foreach ( $atk_paginas as [ $atk_tipo, $atk_nombre, $atk_texto, $atk_url, $atk_img ] ) : ?>
                <article class="atk-tarjeta<?php echo 'Módulo de VCV Rack' === $atk_tipo ? ' atk-tarjeta--modulo' : ''; ?>">
                    <a href="<?php echo esc_url( $atk_url ); ?>">
                        <img src="<?php echo esc_url( $atk_img ); ?>" alt="" width="960" height="640" loading="lazy">
                        <p class="atk-fecha"><?php echo esc_html( $atk_tipo ); ?></p>
                        <h3><?php echo esc_html( $atk_nombre ); ?></h3>
                        <p><?php echo esc_html( $atk_texto ); ?></p>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ( $atk_terminos && $atk_terminos->have_posts() ) : ?>
    <section class="atk-wrap atk-hallado" aria-labelledby="h-glosario">
        <h2 id="h-glosario">En el glosario</h2>
        <ul class="atk-terminos">
            <?php while ( $atk_terminos->have_posts() ) : $atk_terminos->the_post(); ?>
                <li><a href="<?php the_permalink(); ?>"><b><?php echo wp_kses_post( animatek_titulo() ); ?></b><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></a></li>
            <?php endwhile; wp_reset_postdata(); ?>
        </ul>
    </section>
    <?php endif; ?>

    <?php if ( have_posts() ) : ?>
    <section class="atk-wrap atk-hallado" aria-labelledby="h-blog">
        <h2 id="h-blog">En el blog</h2>
        <div class="atk-tarjetas atk-tarjetas--blog"><?php while ( have_posts() ) { the_post(); animatek_tarjeta( animatek_post_datos() ); } ?></div>
        <?php animatek_paginacion(); ?>
    </section>
    <?php endif; ?>

    <?php if ( ! $atk_hay ) : ?>
    <p class="atk-wrap atk-listado"><a class="atk-boton atk-boton--linea" href="<?php echo esc_url( home_url( '/glosario/' ) ); ?>">Ir al glosario</a></p>
    <?php endif; ?>
</div>
<?php
get_footer();
