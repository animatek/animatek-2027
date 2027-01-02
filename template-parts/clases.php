<?php
/**
 * Mis clases (/escritorio/clases/): arriba la próxima clase y las horas que quedan, después las clases
 * dadas con su grabación y al final cómo reservar más. Los datos y la ficha donde se apuntan están en
 * inc/animatek-cuenta.php.
 *
 * @package Animatek
 */
defined( 'ABSPATH' ) || exit;

do_action( 'litespeed_control_set_nocache', 'clases del alumno' );
if ( \TUTOR\User::is_instructor_view() && current_user_can( ANIMATEK_CITA_PERMISO ) ) {
	require __DIR__ . '/clases-profesor.php';
	return;
}
$atk_clases   = animatek_clases_de( get_current_user_id() );
$atk_proximas = array_reverse( array_filter( $atk_clases['lista'], 'animatek_clase_pendiente' ) );
$atk_dadas    = array_filter( $atk_clases['lista'], static fn( $c ) => ! animatek_clase_pendiente( $c ) );
$atk_fecha    = static fn( $c, $f ) => mysql2date( $f, str_replace( 'T', ' ', $c['fecha'] ) . ':00' );
$atk_tema     = static fn( $c ) => $c['tema'] ?: 'Clase 1 a 1';
$atk_tiene    = $atk_clases['lista'] || $atk_clases['horas'];
$atk_quedan   = animatek_clases_quedan( $atk_clases );
$atk_primera  = $atk_proximas ? array_shift( $atk_proximas ) : null;
$atk_planes   = array_filter( array_map( 'animatek_tienda_ficha', array( 'clase-privada-1h', 'bono-clases-5h', 'bono-clases-10h' ) ) );
$atk_contacto = home_url( '/contacto/' );
$atk_reserva  = animatek_agenda()['semana'] && animatek_agenda_minutos( get_current_user_id() ); // Sin horario puesto, se pide por mensaje.
$atk_anular   = static function ( $c ) {
	if ( animatek_clase_anulable( $c ) ) {
		printf( '<button type="button" class="atk-enlace" data-anular="%d">Anular</button>', (int) animatek_clase_inicio( $c )->getTimestamp() );
	}
};

// Lo que va a la izquierda y en medio de cada clase: el día en grande y el tema.
$atk_fila = static function ( $c ) use ( $atk_fecha, $atk_tema ) {
	printf(
		'<span class="atk-clase__dia"><b>%s</b>%s</span><span class="atk-clase__tema"><strong>%s</strong><small>%s</small></span>',
		esc_html( $atk_fecha( $c, 'j' ) ),
		esc_html( $atk_fecha( $c, 'M Y' ) ),
		esc_html( $atk_tema( $c ) ),
		esc_html( animatek_clase_pendiente( $c ) ? $atk_fecha( $c, 'l, H:i' ) . ' (hora de España)' : ( $c['minutos'] ? $c['minutos'] . ' minutos' : '' ) )
	);
};
?>
<div class="atk-clases atk-home">
	<h2>Mis clases</h2>
	<?php if ( isset( $_GET['reservada'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?><p class="atk-clases__hecho" role="status">Clase reservada. Te he mandado un correo con la fecha y el enlace.</p><?php endif; ?>

	<?php if ( $atk_tiene ) : ?>
		<div class="atk-clases__resumen">
			<section class="atk-clases__proxima">
				<h3>Próxima clase</h3>
				<?php if ( $atk_primera ) : ?>
					<p class="atk-clases__grande"><?php echo esc_html( ucfirst( $atk_fecha( $atk_primera, 'l j \d\e F' ) ) ); ?></p>
					<p>A las <?php echo esc_html( $atk_fecha( $atk_primera, 'H:i' ) ); ?>, hora de España</p>
					<p><strong><?php echo esc_html( $atk_tema( $atk_primera ) ); ?></strong></p>
					<div class="atk-clases__abajo">
						<?php if ( animatek_clase_enlace( $atk_primera ) ) : ?><a class="atk-boton" href="<?php echo esc_url( animatek_clase_enlace( $atk_primera ) ); ?>" target="_blank" rel="noopener noreferrer">Entrar en la clase</a><?php endif; ?>
						<?php $atk_anular( $atk_primera ); ?>
					</div>
				<?php else : ?>
					<p class="atk-clases__grande">Sin fecha todavía</p>
					<p><?php echo esc_html( $atk_reserva ? 'Elige día y hora en el calendario.' : 'Escríbeme y buscamos día.' ); ?></p>
				<?php endif; ?>
			</section>
			<?php if ( $atk_clases['horas'] ) : ?>
				<section class="atk-clases__horas">
					<h3>Tus horas</h3>
					<p class="atk-clases__grande"><?php echo esc_html( $atk_quedan ? animatek_clases_horas( $atk_quedan ) : 'Bono terminado' ); ?></p>
					<p><?php echo esc_html( $atk_quedan ? 'Te quedan por reservar, de las ' . animatek_clases_horas( $atk_clases['horas'] ) . ' de tu bono' : 'Has usado las ' . animatek_clases_horas( $atk_clases['horas'] ) ); ?></p>
					<div class="atk-clases__barra" aria-hidden="true"><span style="width:<?php echo (int) round( 100 * $atk_quedan / $atk_clases['horas'] ); ?>%"></span></div>
					<?php if ( $atk_quedan ) : ?><a class="atk-boton" href="<?php echo esc_url( $atk_contacto ); ?>"<?php echo $atk_reserva ? ' data-pedir-dia' : ''; ?>>Pedir día</a><?php endif; ?>
				</section>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $atk_tiene ) : ?>
		<section class="atk-reserva" data-reserva data-api="<?php echo esc_url( rest_url( 'animatek/v1/' ) ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'wp_rest' ) ); ?>" hidden>
			<h3>Elige día y hora</h3>
			<div class="atk-cal" data-calendario></div>
		</section>
	<?php endif; ?>

	<?php if ( $atk_proximas ) : ?>
		<section>
			<h3>Después</h3>
			<ul class="atk-clases__lista"><?php foreach ( $atk_proximas as $atk_c ) : ?><li><div class="atk-clase"><?php $atk_fila( $atk_c ); ?><span class="atk-clase__ver atk-clase__ver--sin"><?php $atk_anular( $atk_c ); ?></span></div></li><?php endforeach; ?></ul>
		</section>
	<?php endif; ?>

	<?php if ( $atk_dadas ) : ?>
		<section>
			<h3>Clases dadas</h3>
			<ul class="atk-clases__lista">
				<?php foreach ( $atk_dadas as $atk_c ) : ?>
					<li>
						<?php if ( $atk_c['video'] && ANIMATEK_VIDEOS_HOST === wp_parse_url( $atk_c['video'], PHP_URL_HOST ) ) : ?>
							<details>
								<summary class="atk-clase"><?php $atk_fila( $atk_c ); ?><span class="atk-clase__ver">Ver grabación</span></summary>
								<video controls preload="none" playsinline controlslist="nodownload" src="<?php echo esc_url( animatek_video_firmar( $atk_c['video'] ) ); ?>"></video>
							</details>
						<?php elseif ( $atk_c['video'] ) : ?>
							<a class="atk-clase" href="<?php echo esc_url( $atk_c['video'] ); ?>" target="_blank" rel="noopener noreferrer"><?php $atk_fila( $atk_c ); ?><span class="atk-clase__ver">Ver grabación</span></a>
						<?php else : ?>
							<div class="atk-clase"><?php $atk_fila( $atk_c ); ?></div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php ob_start(); ?>
		<ul class="atk-clases__planes">
			<?php foreach ( $atk_planes as $atk_f ) : $atk_cinco = 'bono-clases-5h' === $atk_f['slug']; ?>
				<li>
					<h4><?php echo esc_html( $atk_f['titulo'] ); ?></h4>
					<?php animatek_tienda_precio( $atk_f ); ?>
					<p><?php echo esc_html( $atk_f['frase'] ); ?></p>
					<?php animatek_tienda_comprar( $atk_f, $atk_cinco && ! $atk_quedan ? '' : 'atk-boton--linea' ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<p><a class="atk-enlace" href="<?php echo esc_url( home_url( '/clases-privadas/' ) ); ?>">Qué incluye cada plan</a></p>
	<?php $atk_html = ob_get_clean(); ?>

	<?php if ( $atk_quedan ) : // Con horas por gastar, la compra se queda recogida. ?>
		<details class="atk-clases__mas"><summary class="atk-enlace">Comprar más horas</summary><?php echo $atk_html; // phpcs:ignore WordPress.Security.EscapeOutput ?></details>
	<?php elseif ( $atk_tiene ) : ?>
		<section><h3>Reservar más clases</h3><?php echo $atk_html; // phpcs:ignore WordPress.Security.EscapeOutput ?></section>
	<?php else : ?>
		<div class="atk-clases__entrada">
			<div><p class="atk-clases__grande">Una clase sobre tu proyecto</p><p>Por videollamada y en español. Si no sabes qué plan te va, hablamos 15 minutos gratis.</p></div>
			<a class="atk-boton" href="<?php echo esc_url( home_url( '/consulta-gratuita/' ) ); ?>">Consulta gratis</a>
		</div>
		<section><h3>Elige tu plan</h3><?php echo $atk_html; // phpcs:ignore WordPress.Security.EscapeOutput ?></section>
	<?php endif; ?>
</div>
