<?php
/** Consulta gratuita de 15 minutos. El formulario es propio: inc/animatek-citas.php. */
$citas = array_column( require get_theme_file_path( 'inc/animatek-testimonios.php' ), null, 'name' );
$cita  = $citas['Luis Castellón'] ?? null;
$faqs  = [
    '¿Es realmente gratis?'                         => 'Sí, sin compromiso. Es una toma de contacto para conocernos y ver si te puedo ayudar.',
    '¿Cómo es la llamada?'                          => 'Por videollamada, en Zoom o Discord. Te mando el enlace por correo al confirmar la hora.',
    '¿Necesito tener VCV Rack o Bitwig instalado?'  => 'No para la consulta. Si decides continuar, te ayudo a configurarlo todo.',
];

get_header();
?>
<div id="primary" class="atk-home">
    <section class="atk-wrap atk-entrada atk-entrada--cita">
        <div>
            <p class="atk-rotulo">Consulta gratis</p>
            <h1>Hablemos 15 minutos <em>de tu música.</em></h1>
            <p class="atk-hero__intro">Me cuentas en qué punto estás, vemos dónde te atascas y sales con los siguientes pasos. Sin compromiso.</p>
        </div>
        <?php get_template_part( 'template-parts/form-cita', null, [ 'tipo' => 'consulta' ] ); ?>
    </section>

    <section class="atk-wrap atk-banda">
        <div class="atk-cab"><h2>Qué hacemos en 15 minutos</h2></div>
        <ol class="atk-pasos atk-pasos--tres">
            <li><h3>Escuchar</h3><p>Tu nivel, tus herramientas y dónde te atascas.</p></li>
            <li><h3>Diagnosticar</h3><p>El cuello de botella: señal, ruteo, mezcla…</p></li>
            <li><h3>Planificar</h3><p>Un plan con pasos concretos.</p></li>
        </ol>
        <?php if ( $cita ) : ?>
            <figure class="atk-cita-alumno">
                <blockquote><?php echo wp_kses( $cita['quote'], [ 'strong' => [] ] ); ?></blockquote>
                <figcaption><b><?php echo esc_html( $cita['name'] ); ?></b> · <?php echo esc_html( $cita['chip'] ); ?></figcaption>
            </figure>
        <?php endif; ?>
    </section>

    <section class="atk-wrap atk-banda atk-dos">
        <div><h2>Preguntas</h2><p>¿Ya lo tienes claro? Mira los <a class="atk-enlace" href="<?php echo esc_url( home_url( '/clases-privadas/' ) ); ?>">planes y precios</a>.</p></div>
        <div class="atk-cursos atk-dudas">
            <?php foreach ( $faqs as $q => $a ) : ?><details><summary><?php echo esc_html( $q ); ?></summary><p><?php echo esc_html( $a ); ?></p></details><?php endforeach; ?>
        </div>
    </section>
</div>
<?php
get_footer();
