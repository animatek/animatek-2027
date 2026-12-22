<?php
/**
 * Cierre de página: la consulta gratis, con foto.
 *
 * @var array $args 'titulo', 'foto' (dentro de images/), 'alt', 'ancho' y 'alto'.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="atk-wrap atk-banda atk-consulta" aria-labelledby="consulta">
    <div>
        <h2 id="consulta"><?php echo esc_html( $args['titulo'] ); ?></h2>
        <p>Quince minutos por videollamada, gratis y sin compromiso.</p>
        <ol>
            <li>Me cuentas qué haces y dónde te atascas.</li>
            <li>Vemos juntos qué está fallando.</li>
            <li>Sales con los siguientes pasos claros.</li>
        </ol>
        <a class="atk-boton" href="<?php echo esc_url( home_url( '/consulta-gratuita/' ) ); ?>">Reservar consulta gratis</a>
    </div>
    <img src="<?php echo esc_url( get_theme_file_uri( 'images/' . $args['foto'] ) ); ?>" alt="<?php echo esc_attr( $args['alt'] ); ?>" width="<?php echo (int) $args['ancho']; ?>" height="<?php echo (int) $args['alto']; ?>" loading="lazy">
</section>
