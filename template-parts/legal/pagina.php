<?php
/**
 * Envoltorio de las páginas legales. Los textos, en los archivos de al lado.
 *
 * @package Animatek
 */

$atk_legal = animatek_legal_actual();
get_header(); ?>
<article class="atk-wrap atk-pagina atk-legal">
    <h1><?php echo esc_html( $atk_legal['titulo'] ); ?></h1>
    <nav class="atk-legal__menu" aria-label="Páginas legales">
        <?php foreach ( animatek_legales() as $atk_slug => $atk_l ) : ?>
            <a href="<?php echo esc_url( home_url( "/$atk_slug/" ) ); ?>"<?php echo $atk_l === $atk_legal ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $atk_l['corto'] ); ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="page-content atk-texto">
        <?php get_template_part( 'template-parts/legal/' . $atk_legal['archivo'] ); ?>
        <p class="atk-nota">Última actualización: 22 de diciembre de 2026.</p>
    </div>
</article>
<?php get_footer();
