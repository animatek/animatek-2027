<?php
/** Formulario de cita (inc/animatek-citas.php). $args['tipo']: consulta, clase o contacto. */
defined( 'ABSPATH' ) || exit;

$atk_tipo = in_array( $args['tipo'] ?? '', [ 'clase', 'contacto' ], true ) ? $args['tipo'] : 'consulta';
$atk_msj  = 'contacto' === $atk_tipo;
$atk_op   = animatek_cita_opciones();
$atk_res  = sanitize_key( $_GET['cita'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification
$atk_priv = get_privacy_policy_url() ?: home_url( '/politica-privacidad/' );
?>
<div class="atk-plan atk-plan--fuerte atk-cita" id="cita" tabindex="-1">
    <div class="atk-cita__hecho"<?php echo 'ok' === $atk_res ? '' : ' hidden'; ?>>
        <h2 class="atk-subtitulo"><?php echo $atk_msj ? 'Mensaje recibido' : 'Petición recibida'; ?></h2>
        <p><?php echo $atk_msj ? 'Te contesto en 24-48 horas.' : 'Te escribo en 24-48 horas con una hora concreta y el enlace.'; ?> Si no ves mi correo, mira en spam.</p>
    </div>
    <form action="<?php echo esc_url( rest_url( 'animatek/v1/cita' ) ); ?>" method="post"<?php echo 'ok' === $atk_res ? ' hidden' : ''; ?>>
        <input type="hidden" name="tipo" value="<?php echo esc_attr( $atk_tipo ); ?>">
        <input type="hidden" name="zona" value="">
        <p class="atk-cita__trampa" aria-hidden="true"><label>No rellenes esto <input type="text" name="web" tabindex="-1" autocomplete="off"></label></p>
        <div class="atk-cita__datos">
            <label>Nombre <input type="text" name="nombre" required maxlength="80" autocomplete="name"></label>
            <label>Correo <input type="email" name="correo" required maxlength="120" autocomplete="email"></label>
        </div>
        <?php if ( ! $atk_msj ) : ?>
        <fieldset>
            <legend>¿Cuándo te va mejor?</legend>
            <?php foreach ( $atk_op['cuando'] as $atk_v => $atk_t ) : ?>
                <label class="atk-chip"><input type="checkbox" name="cuando[]" value="<?php echo esc_attr( $atk_v ); ?>"><span><?php echo esc_html( $atk_t ); ?></span></label>
            <?php endforeach; ?>
        </fieldset>
        <?php endif; ?>
        <label><?php echo esc_html( [ 'clase' => '¿Qué quieres trabajar?', 'contacto' => 'Mensaje' ][ $atk_tipo ] ?? '¿Dónde te atascas?' ); ?> <textarea name="mensaje" rows="<?php echo $atk_msj ? '6" required' : '2"'; ?> maxlength="3000"></textarea></label>
        <p class="atk-cita__error" role="alert"><?php echo 'error' === $atk_res ? 'No se ha enviado. Revisa el nombre y el correo.' : ''; ?></p>
        <button class="atk-boton" type="submit"><?php echo esc_html( [ 'clase' => 'Pedir hora', 'contacto' => 'Enviar mensaje' ][ $atk_tipo ] ?? 'Pedir mi consulta' ); ?></button>
        <p class="atk-plan__nota"><?php echo $atk_msj ? 'Te contesto por correo en 24-48 horas.' : 'Te propongo una hora por correo en 24-48 horas.'; ?> <a href="<?php echo esc_url( $atk_priv ); ?>">Privacidad</a>.</p>
    </form>
</div>
