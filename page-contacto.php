<?php
/** Contacto. El formulario es el mismo de las citas: guarda el mensaje en «Citas y mensajes» y avisa por correo. */
$correo = antispambot( ANIMATEK_LEGAL_CORREO );

get_header();
?>
<div id="primary" class="atk-home">
    <section class="atk-wrap atk-entrada atk-contacto">
        <div>
            <p class="atk-rotulo">Contacto</p>
            <h1>Hablemos de música.</h1>
            <p class="atk-hero__intro">Clases, colaboraciones, licencias o una duda con un curso: cuéntamelo y te respondo normalmente en 24-48 horas.</p>
            <dl class="atk-temas">
                <div><dt>Clases</dt><dd>¿Quieres empezar ya? Reserva 15 minutos gratis y lo vemos.<br><a class="atk-enlace" href="<?php echo esc_url( home_url( '/consulta-gratuita/' ) ); ?>">Reservar consulta gratis</a></dd></div>
                <div><dt>Comunidad</dt><dd>Para dudas de patches, suele ser más rápido el Discord.<br><a class="atk-enlace" href="https://discord.com/invite/emUkHRrvtk">Entrar al Discord</a></dd></div>
                <div><dt>Correo</dt><dd><a class="atk-enlace atk-correo" href="mailto:<?php echo esc_attr( $correo ); ?>"><?php echo esc_html( $correo ); ?></a></dd></div>
            </dl>
        </div>
        <?php get_template_part( 'template-parts/form-cita', null, [ 'tipo' => 'contacto' ] ); ?>
    </section>
</div>
<?php
get_footer();
