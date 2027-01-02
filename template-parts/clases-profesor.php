<?php
/**
 * Mis clases en la vista de profesor: el mes con las clases de todos los alumnos, las próximas y los
 * alumnos activos con las horas que les quedan. Se carga desde template-parts/clases.php.
 *
 * @package Animatek
 */
defined( 'ABSPATH' ) || exit;

$atk_alumnos  = animatek_clases_alumnos();
$atk_proximas = array();
$atk_por_dia  = array();
foreach ( $atk_alumnos as $atk_a ) {
	foreach ( $atk_a['clases']['lista'] as $atk_c ) {
		$atk_c['alumno'] = $atk_a['nombre'];
		$atk_c['ficha']  = $atk_a['ficha'];
		$atk_por_dia[ substr( $atk_c['fecha'], 0, 10 ) ][] = $atk_c;
		if ( animatek_clase_pendiente( $atk_c ) ) {
			$atk_proximas[] = $atk_c;
		}
	}
}
$atk_orden = static fn( $a, $b ) => strcmp( $a['fecha'], $b['fecha'] );
usort( $atk_proximas, $atk_orden );

$atk_pedido = sanitize_text_field( wp_unslash( $_GET['mes'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
$atk_mes    = new DateTimeImmutable( ( preg_match( '/^20\d\d-(0[1-9]|1[0-2])$/', $atk_pedido ) ? $atk_pedido : wp_date( 'Y-m', null, animatek_clases_zona() ) ) . '-01', animatek_clases_zona() );
$atk_pagina = trailingslashit( animatek_get_student_dashboard_url() ) . 'clases/';
$atk_ir     = static fn( $n ) => esc_url( add_query_arg( 'mes', $atk_mes->modify( $n )->format( 'Y-m' ), $atk_pagina ) );
$atk_fecha  = static fn( $c, $f ) => wp_date( $f, animatek_clase_inicio( $c )->getTimestamp(), animatek_clases_zona() );
$atk_activos = array_filter( $atk_alumnos, static fn( $a ) => $a['activo'] );
$atk_horas   = array_sum( array_column( $atk_activos, 'quedan' ) );
?>
<div class="atk-clases atk-home">
	<div class="atk-clases__titulo"><h2>Mis clases</h2><p><a class="atk-enlace" href="<?php echo esc_url( admin_url( 'edit.php?post_type=animatek_cita&page=animatek-agenda' ) ); ?>">Cambiar mi horario</a></p></div>

	<?php if ( ! animatek_agenda()['semana'] ) : ?>
		<p class="atk-clases__entrada">Aún no has puesto tu horario: hasta entonces, «Pedir día» lleva a tu formulario de contacto.</p>
	<?php endif; ?>

	<?php foreach ( (array) get_option( 'animatek_bonos_sueltos', array() ) as $atk_b ) : ?>
		<p class="atk-clases__entrada"><strong>Bono sin cuenta:</strong> <?php echo esc_html( animatek_clases_horas( $atk_b['horas'] ) . ', comprado el ' . mysql2date( 'j \d\e F', $atk_b['fecha'] ) . '. Se sumará solo al enlazar al cliente con su usuario.' ); ?> <a class="atk-enlace" href="<?php echo esc_url( admin_url( 'admin.php?page=sc-customers&action=edit&id=' . rawurlencode( $atk_b['cliente'] ) ) ); ?>">Ver cliente</a></p>
	<?php endforeach; ?>

	<div class="atk-clases__resumen">
		<section class="atk-clases__proxima">
			<h3>Próxima clase</h3>
			<?php if ( $atk_proximas ) : $atk_c = $atk_proximas[0]; ?>
				<p class="atk-clases__grande"><?php echo esc_html( ucfirst( $atk_fecha( $atk_c, 'l j \d\e F, H:i' ) ) ); ?></p>
				<p><strong><?php echo esc_html( $atk_c['alumno'] ); ?></strong><?php echo esc_html( $atk_c['tema'] ? ' · ' . $atk_c['tema'] : '' ); ?></p>
				<?php if ( animatek_clase_enlace( $atk_c ) ) : ?><div class="atk-clases__abajo"><a class="atk-boton" href="<?php echo esc_url( animatek_clase_enlace( $atk_c ) ); ?>" target="_blank" rel="noopener noreferrer">Entrar en la clase</a></div><?php endif; ?>
			<?php else : ?>
				<p class="atk-clases__grande">Ninguna apuntada</p>
			<?php endif; ?>
		</section>
		<section class="atk-clases__horas">
			<h3>Alumnos activos</h3>
			<p class="atk-clases__grande"><?php echo (int) count( $atk_activos ); ?></p>
			<p><?php echo esc_html( $atk_horas ? 'Les quedan ' . animatek_clases_horas( $atk_horas ) . ' por reservar en total.' : 'Ninguno tiene horas por reservar.' ); ?></p>
			<p><?php echo esc_html( 1 === count( $atk_proximas ) ? '1 clase apuntada por dar.' : count( $atk_proximas ) . ' clases apuntadas por dar.' ); ?></p>
		</section>
	</div>

	<section>
		<div class="atk-cal__cab">
			<a href="<?php echo $atk_ir( '-1 month' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" aria-label="Mes anterior">‹</a>
			<h3><?php echo esc_html( ucfirst( wp_date( 'F Y', $atk_mes->getTimestamp(), animatek_clases_zona() ) ) ); ?></h3>
			<a href="<?php echo $atk_ir( '+1 month' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" aria-label="Mes siguiente">›</a>
		</div>
		<ol class="atk-mes">
			<?php foreach ( array( 'L', 'M', 'X', 'J', 'V', 'S', 'D' ) as $atk_l ) : ?><li class="atk-mes__letra" aria-hidden="true"><?php echo esc_html( $atk_l ); ?></li><?php endforeach; ?>
			<?php
			for ( $atk_n = 1; $atk_n <= (int) $atk_mes->format( 't' ); $atk_n++ ) :
				$atk_d  = $atk_mes->format( 'Y-m-' ) . sprintf( '%02d', $atk_n );
				$atk_cs = $atk_por_dia[ $atk_d ] ?? array();
				usort( $atk_cs, $atk_orden );
				?>
				<li class="<?php echo esc_attr( trim( ( wp_date( 'Y-m-d', null, animatek_clases_zona() ) === $atk_d ? 'es-hoy ' : '' ) . ( $atk_cs ? 'tiene' : '' ) ) ); ?>"<?php echo 1 === $atk_n ? ' style="grid-column-start:' . (int) $atk_mes->format( 'N' ) . '"' : ''; ?>>
					<b><?php echo (int) $atk_n; ?></b>
					<?php foreach ( $atk_cs as $atk_c ) : ?><a href="<?php echo esc_url( $atk_c['ficha'] ); ?>"><?php echo esc_html( $atk_fecha( $atk_c, 'H:i' ) ); ?> <span><?php echo esc_html( $atk_c['alumno'] ); ?></span></a><?php endforeach; ?>
				</li>
			<?php endfor; ?>
		</ol>
	</section>

	<?php if ( count( $atk_proximas ) > 1 ) : ?>
		<section>
			<h3>Después</h3>
			<ul class="atk-clases__lista">
				<?php foreach ( array_slice( $atk_proximas, 1, 10 ) as $atk_c ) : ?>
					<li><a class="atk-clase" href="<?php echo esc_url( $atk_c['ficha'] ); ?>">
						<span class="atk-clase__dia"><b><?php echo esc_html( $atk_fecha( $atk_c, 'j' ) ); ?></b><?php echo esc_html( $atk_fecha( $atk_c, 'M Y' ) ); ?></span>
						<span class="atk-clase__tema"><strong><?php echo esc_html( $atk_c['alumno'] ); ?></strong><small><?php echo esc_html( $atk_fecha( $atk_c, 'l, H:i' ) . ( $atk_c['tema'] ? ' · ' . $atk_c['tema'] : '' ) ); ?></small></span>
					</a></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<section>
		<div class="atk-clases__titulo"><h3>Alumnos activos</h3><a class="atk-enlace" href="<?php echo esc_url( animatek_clases_ficha_url() ); ?>">Añadir clases a otro alumno</a></div>
		<?php if ( ! $atk_activos ) : ?><p>Aún no hay ninguno. Sale aquí quien tenga horas por reservar, una clase apuntada o una en los dos últimos meses.</p><?php endif; ?>
		<ul class="atk-clases__lista">
			<?php foreach ( $atk_activos as $atk_a ) : ?>
				<li><div class="atk-clase atk-clase--alumno">
					<span class="atk-clase__tema"><strong><?php echo esc_html( $atk_a['nombre'] ); ?></strong>
						<small><?php echo esc_html( $atk_a['proxima'] ? 'Próxima: ' . $atk_fecha( $atk_a['proxima'], 'j \d\e F, H:i' ) : ( $atk_a['ultima'] ? 'Sin próxima clase. Última: ' . $atk_fecha( $atk_a['ultima'], 'j \d\e F' ) : 'Sin clases todavía' ) ); ?></small>
					</span>
					<span class="atk-clase__quedan"><?php echo esc_html( $atk_a['clases']['horas'] ? ( $atk_a['quedan'] ? 'Le quedan ' . animatek_clases_horas( $atk_a['quedan'] ) : 'Bono terminado' ) : 'Sin bono' ); ?></span>
					<a class="atk-enlace" href="<?php echo esc_url( $atk_a['ficha'] ); ?>">Ver y apuntar<span class="screen-reader-text"> clases de <?php echo esc_html( $atk_a['nombre'] ); ?></span></a>
				</div></li>
			<?php endforeach; ?>
		</ul>
	</section>
</div>
