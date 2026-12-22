<?php
/** Página a la que llega quien compra una clase. El formulario es propio: inc/animatek-citas.php. */
$correo = antispambot( ANIMATEK_LEGAL_CORREO );

get_header();
?>
<div id="primary" class="atk-home">
    <section class="atk-wrap atk-entrada atk-entrada--cita">
        <div>
            <p class="atk-rotulo">Clases 1 a 1</p>
            <h1>¡Gracias por tu compra! <em>Vamos a ponerle hora.</em></h1>
            <p class="atk-hero__intro">Usa el mismo correo con el que has comprado y te propongo una hora en 24-48 horas.</p>
        </div>
        <?php get_template_part( 'template-parts/form-cita', null, [ 'tipo' => 'clase' ] ); ?>
    </section>

    <section class="atk-wrap atk-banda">
        <div class="atk-cab"><h2>Y después</h2></div>
        <ol class="atk-pasos atk-pasos--tres">
            <li><h3>Entra en Discord</h3><p>Damos la clase allí. <a class="atk-enlace" href="https://discord.com/invite/emUkHRrvtk" target="_blank" rel="noopener noreferrer">Unirte al servidor</a></p></li>
            <li><h3>Prepara tus dudas</h3><p>Compartimos pantalla y trabajamos sobre tus proyectos.</p></li>
            <li><h3>Repásala después</h3><p>La clase se graba y puedes verla las veces que quieras.</p></li>
        </ol>
        <p class="atk-cita-alumno">¿Algún problema? Escríbeme por Discord o a <a class="atk-enlace atk-correo" href="mailto:<?php echo esc_attr( $correo ); ?>"><?php echo esc_html( $correo ); ?></a>.</p>
    </section>
</div>
<?php
get_footer();
