<?php
/** Cierre del VCV Rack Lab y de los artículos: tres puertas y nada más. Lo demás está en el menú y en el pie. */
defined( 'ABSPATH' ) || exit;
require_once get_theme_file_path( 'inc/animatek-labs.php' );
// Cada artículo enseña lo de su tema (inc/animatek-ofertas.php); las entrevistas, los tres Labs.
$animatek_puertas = is_singular( 'post' ) ? animatek_oferta_puertas( animatek_oferta_tema( get_the_ID() ) ) : ( $args['puertas'] ?? [] );
?>
<aside id="template-part-explora" class="atk-home" aria-label="Sigue aprendiendo">
    <section class="atk-wrap atk-banda">
        <div class="atk-cab">
            <h2>Sigue aprendiendo</h2>
            <?php if ( ! $animatek_puertas ) : ?><a class="atk-enlace" href="<?php echo esc_url( home_url( '/labs/' ) ); ?>">Guías gratis con tu email</a><?php endif; ?>
        </div>
        <?php get_template_part( 'template-parts/labs-filas', null, $animatek_puertas ? [ 'puertas' => $animatek_puertas ] : [] ); ?>
    </section>
</aside>
