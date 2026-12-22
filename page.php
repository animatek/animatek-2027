<?php
/**
 * Default page template.
 *
 * @package Animatek
 */

get_header();
while ( have_posts() ) : the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'atk-wrap atk-pagina' ); ?>>
    <h1><?php the_title(); ?></h1>
    <?php if ( has_excerpt() ) : ?>
        <p class="atk-hero__intro"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
    <?php endif; ?>
    <div class="page-content atk-texto">
        <?php
        // Las legales se pegaron desde Markdown: «Aviso Legal {#aviso-legal}» pasa a ser un ancla de verdad,
        // y sus títulos bajan un nivel porque la página ya tiene el suyo.
        $atk_html = apply_filters( 'the_content', get_the_content() );
        $atk_html = preg_replace( '#<h1([^>]*)>((?:(?!</h1>).)*?)\s*\{\#([\w-]+)\}\s*</h1>#s', '<h1$1 id="$3">$2</h1>', $atk_html );
        echo preg_replace( '#<(/?)h1\b#', '<$1h2', $atk_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        wp_link_pages( [ 'before' => '<p class="atk-nota">Páginas: ', 'after' => '</p>' ] );
        ?>
    </div>
</article>
<?php endwhile;
get_footer();
