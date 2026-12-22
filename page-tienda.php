<?php
/**
 * La tienda (/tienda/). Productos y precios salen de SureCart: inc/animatek-tienda.php. Si SureCart
 * no responde, queda el contenido de la página, que es su listado de siempre.
 *
 * @package Animatek
 */

get_header();
while ( have_posts() ) :
    the_post();
    if ( animatek_productos() ) {
        animatek_tienda_render();
    } else { ?>
        <div id="primary" class="atk-home">
            <header class="atk-wrap atk-entrada atk-entrada--sola"><div><h1><?php the_title(); ?></h1></div></header>
            <article class="atk-wrap animatek-tienda"><?php the_content(); ?></article>
        </div>
    <?php }
endwhile;
get_footer();
