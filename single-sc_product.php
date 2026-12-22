<?php
/**
 * Ficha de producto de SureCart (post type sc_product). La pinta inc/animatek-tienda.php; si el
 * producto tiene varios precios o variantes, se queda la de SureCart, que deja elegir.
 *
 * @package Animatek
 */

get_header();
while ( have_posts() ) :
    the_post();
    $atk_ficha = animatek_tienda_ficha( (string) get_post_field( 'post_name' ) ); ?>
<div id="primary" class="atk-home atk-tienda">
    <nav class="atk-wrap atk-miga atk-curso__miga" aria-label="<?php esc_attr_e( 'Migas', 'animatek' ); ?>">
        <a href="<?php echo esc_url( home_url( '/tienda/' ) ); ?>"><?php esc_html_e( 'Tienda', 'animatek' ); ?></a> / <span aria-current="page"><?php echo esc_html( $atk_ficha['titulo'] ?? get_the_title() ); ?></span>
    </nav>
    <?php if ( $atk_ficha && ! $atk_ficha['varios'] ) : animatek_tienda_ficha_render( $atk_ficha ); else : ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'atk-wrap animatek-tienda' ); ?>><?php the_content(); ?></article>
    <?php endif; ?>
</div>
<?php endwhile;
get_footer();
