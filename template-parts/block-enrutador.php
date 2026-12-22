<?php
/**
 * Enrutador "¿Por dónde empiezo?".
 *
 * Dos preguntas y una lista curada. Vive en dos sitios con el mismo contenido
 * (inc/animatek-empezar.php) y distinto papel:
 *
 *   'publico'  — la página /empezar/, que es el enlace de las descripciones de
 *                YouTube. Ahí cada resultado empuja al Lab, que es lo único de
 *                todo esto que deja un correo en la lista.
 *   'lab'      — dentro del propio Lab, sustituyendo la lista plana de
 *                tutoriales recomendados. Ahí el Lab ya no se anuncia (estás
 *                dentro): su tarjeta se cambia por un salto al capítulo que
 *                responde a esa pregunta.
 *
 * Uso:
 *     get_template_part( 'template-parts/block-enrutador', null, array(
 *         'contexto' => 'lab',   // 'publico' por defecto
 *         'lab'      => 'vcv',   // en qué Lab estamos, para no anunciarlo
 *     ) );
 *
 * Los vídeos se abren dentro de la página, no en YouTube: mandar fuera a quien
 * acaba de decirte qué necesita es regalar la visita.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/animatek-empezar.php' );
require_once get_theme_file_path( 'inc/animatek-cursos.php' );

$animatek_contexto = ( $args['contexto'] ?? 'publico' ) === 'lab' ? 'lab' : 'publico';
$animatek_lab      = $args['lab'] ?? '';
$animatek_id       = 'enrutador-' . $animatek_contexto;

// Nivel de los titulares: en /empezar/ cuelgan del h1 del hero; dentro del Lab,
// del h2 de la sección. Saltarse un nivel se nota con lector de pantalla.
$animatek_h  = in_array( $args['nivel'] ?? '', array( 'h2', 'h3', 'h4' ), true ) ? $args['nivel'] : 'h3';
$animatek_h2 = 'h2' === $animatek_h ? 'h3' : 'h4';

$animatek_pasos      = animatek_empezar_pasos();
$animatek_resultados = animatek_empezar_resultados();

// La URL del Lab en el que estamos: su tarjeta no se pinta, se cambia por el salto.
$animatek_lab_propio = 'vcv' === $animatek_lab ? '/vcvrack-lab/' : ( 'bitwig' === $animatek_lab ? '/bitwig-lab/' : '' );

// Qué respuesta lleva a cada panel: su texto encabeza el segundo paso y su dibujo, el resultado.
$animatek_origen = array();
foreach ( $animatek_pasos as $animatek_paso ) {
	foreach ( $animatek_paso['opciones'] as $animatek_opcion ) {
		$animatek_origen[ $animatek_opcion['siguiente'] ?? $animatek_opcion['resultado'] ] = $animatek_opcion;
	}
}
$animatek_dibujo = static fn( string $nombre ): string => get_theme_file_uri( "images/{$nombre}.svg" );

// Los Labs llevan su dibujo; el resto de páginas propias, solo texto.
$animatek_dibujos = array(
	'/vcvrack-lab/'  => 'labs/vcv-rack',
	'/bitwig-lab/'   => 'labs/bitwig',
	'/fm1-lab/'      => 'labs/fm-1',
	'/software/'     => 'software/vcv-rack',
	'/atek303-fm1/'  => 'software/fm-1',
	'/animatek-nme/' => 'software/nord-modular',
	'/gear/'         => 'empezar/hardware',
	'/glosario/'     => 'empezar/senal',
);
$animatek_flecha = static fn( string $trazo ): string => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="' . $trazo . '" /></svg>';
?>

<div
	class="enrutador"
	id="<?php echo esc_attr( $animatek_id ); ?>"
	data-enrutador
	<?php
	// Solo la página pública escribe el resultado en la URL: dentro del Lab el
	// hash es de las secciones de la guía y no se le pisa.
	echo 'publico' === $animatek_contexto ? 'data-hash="1"' : '';
	?>>

	<?php foreach ( $animatek_pasos as $animatek_clave => $animatek_paso ) : ?>
		<section
			class="empezar-panel"
			id="<?php echo esc_attr( $animatek_id . '-paso-' . $animatek_clave ); ?>"
			data-panel="paso-<?php echo esc_attr( $animatek_clave ); ?>"
			<?php echo 'inicio' === $animatek_clave ? '' : 'hidden'; ?>>

			<p class="empezar-paso">
				<?php printf( esc_html__( 'Paso %d de 2', 'animatek' ), (int) $animatek_paso['paso'] ); ?>
				<?php if ( isset( $animatek_origen[ $animatek_clave ] ) ) : ?>
					<span><?php echo esc_html( $animatek_origen[ $animatek_clave ]['texto'] ); ?></span>
					<button type="button" data-volver><?php esc_html_e( 'Cambiar', 'animatek' ); ?></button>
				<?php endif; ?>
			</p>
			<<?php echo $animatek_h; ?> class="empezar-pregunta" tabindex="-1" data-titulo>
				<?php echo esc_html( $animatek_paso['pregunta'] ); ?>
			</<?php echo $animatek_h; ?>>

			<div class="empezar-opciones" data-n="<?php echo count( $animatek_paso['opciones'] ); ?>">
				<?php foreach ( $animatek_paso['opciones'] as $animatek_opcion ) : ?>
					<button
						type="button"
						class="empezar-opcion"
						data-ir="<?php echo esc_attr( isset( $animatek_opcion['siguiente'] ) ? 'paso-' . $animatek_opcion['siguiente'] : 'res-' . $animatek_opcion['resultado'] ); ?>">
						<span class="empezar-opcion__dibujo"><img src="<?php echo esc_url( $animatek_dibujo( $animatek_opcion['imagen'] ) ); ?>" alt="" width="960" height="640"<?php echo 'inicio' === $animatek_clave && 'publico' === $animatek_contexto ? '' : ' loading="lazy"'; ?>></span>
						<span class="empezar-opcion__texto">
							<b><?php echo esc_html( $animatek_opcion['texto'] ); ?></b>
							<span><?php echo esc_html( $animatek_opcion['detalle'] ); ?></span>
						</span>
						<?php echo $animatek_flecha( 'M5 12h14M13 6l6 6-6 6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>

	<?php foreach ( $animatek_resultados as $animatek_clave => $animatek_res ) : ?>
		<section
			class="empezar-panel"
			id="<?php echo esc_attr( $animatek_id . '-res-' . $animatek_clave ); ?>"
			data-panel="res-<?php echo esc_attr( $animatek_clave ); ?>"
			hidden>

			<?php
			// Quien ya contestó en /empezar/ no tiene que volver a contestar aquí
			// dentro: el JS guarda la elección y abre directamente su resultado.
			// Este aviso es el que explica por qué se ha saltado las preguntas.
			?>
			<p class="empezar-memoria" hidden>
				<span><?php esc_html_e( 'Esto es lo que elegiste la última vez.', 'animatek' ); ?></span>
				<button type="button" data-reiniciar><?php esc_html_e( 'Elegir otra cosa', 'animatek' ); ?></button>
			</p>

			<div class="empezar-resultado">
				<div>
					<p class="empezar-paso"><?php esc_html_e( 'Tu camino', 'animatek' ); ?></p>
					<<?php echo $animatek_h; ?> class="empezar-pregunta" tabindex="-1" data-titulo>
						<?php echo esc_html( $animatek_res['titulo'] ); ?>
					</<?php echo $animatek_h; ?>>
					<p><?php echo esc_html( $animatek_res['texto'] ); ?></p>
				</div>
				<?php if ( isset( $animatek_origen[ $animatek_clave ] ) ) : ?>
					<img src="<?php echo esc_url( $animatek_dibujo( $animatek_origen[ $animatek_clave ]['imagen'] ) ); ?>" alt="" width="960" height="640" loading="lazy">
				<?php endif; ?>
			</div>

			<?php
			// Dentro del Lab, su propia tarjeta sobra: se cambia por el salto al capítulo.
			$animatek_enlaces = array();
			$animatek_salto   = 0;

			foreach ( $animatek_res['enlaces'] ?? array() as $animatek_enlace ) {
				if ( $animatek_lab_propio && $animatek_lab_propio === $animatek_enlace['url'] ) {
					$animatek_salto = (int) ( $animatek_res['seccion'] ?? 0 );
					continue;
				}

				$animatek_enlaces[] = $animatek_enlace;
			}
			?>

			<?php if ( $animatek_salto ) : ?>
				<?php
				// La 12 es la de descargas y ya tenía su propia ancla de antes:
				// no se le cambia, que está enlazada desde fuera.
				$animatek_ancla = 12 === $animatek_salto ? '#descargas' : '#seccion-' . $animatek_salto;
				?>
				<a class="empezar-salto" href="<?php echo esc_attr( $animatek_ancla ); ?>">
					<b><?php echo (int) $animatek_salto; ?></b>
					<span>
						<?php esc_html_e( 'Ir a esa sección de la guía', 'animatek' ); ?>
						<small><?php echo esc_html( 12 === $animatek_salto ? __( 'Ya la tienes desbloqueada, justo debajo.', 'animatek' ) : __( 'Ya la tienes desbloqueada, más arriba en esta página.', 'animatek' ) ); ?></small>
					</span>
					<?php echo $animatek_flecha( 'M12 5v14M6 13l6 6 6-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endif; ?>

			<?php if ( $animatek_enlaces ) : ?>
				<div class="empezar-fichas">
					<?php foreach ( $animatek_enlaces as $animatek_enlace ) : ?>
						<?php $animatek_puerta = ! empty( $animatek_enlace['correo'] ); ?>
						<a class="empezar-ficha<?php echo $animatek_puerta ? ' empezar-ficha--puerta' : ''; ?>" href="<?php echo esc_url( home_url( $animatek_enlace['url'] ) ); ?>">
							<?php if ( isset( $animatek_dibujos[ $animatek_enlace['url'] ] ) ) : ?>
								<img src="<?php echo esc_url( $animatek_dibujo( $animatek_dibujos[ $animatek_enlace['url'] ] ) ); ?>" alt="" width="960" height="640" loading="lazy">
							<?php endif; ?>
							<span>
								<small><?php echo esc_html( $animatek_puerta ? __( 'Guía completa, gratis con tu correo', 'animatek' ) : ( $animatek_enlace['etiqueta'] ?? __( 'Gratis', 'animatek' ) ) ); ?></small>
								<b><?php echo esc_html( $animatek_enlace['titulo'] ); ?></b>
								<?php echo esc_html( $animatek_enlace['texto'] ); ?>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $animatek_res['videos'] ) ) : ?>
				<<?php echo $animatek_h2; ?> class="empezar-sub"><?php esc_html_e( 'Los vídeos, en este orden', 'animatek' ); ?></<?php echo $animatek_h2; ?>>
				<?php // Una sola pantalla: el JS cambia el vídeo ahí al pulsar en la lista. ?>
				<div class="empezar-videos">
					<div class="empezar-pantalla">
						<button type="button" data-video="<?php echo esc_attr( $animatek_res['videos'][0]['id'] ); ?>" aria-label="<?php echo esc_attr( 'Ver «' . $animatek_res['videos'][0]['titulo'] . '»' ); ?>">
							<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $animatek_res['videos'][0]['id'] ); ?>/maxresdefault.jpg" alt="" width="1280" height="720" loading="lazy" decoding="async">
							<svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z" /></svg>
						</button>
					</div>
					<ol>
						<?php foreach ( $animatek_res['videos'] as $animatek_i => $animatek_video ) : ?>
							<li>
								<button type="button" class="empezar-video" data-video="<?php echo esc_attr( $animatek_video['id'] ); ?>"<?php echo $animatek_i ? '' : ' aria-current="true"'; ?>>
									<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $animatek_video['id'] ); ?>/mqdefault.jpg" alt="" width="320" height="180" loading="lazy" decoding="async">
									<span>
										<b><?php echo (int) $animatek_i + 1; ?>. <?php echo esc_html( $animatek_video['titulo'] ); ?></b>
										<?php echo $animatek_video['min'] >= 60 ? esc_html__( 'Directo', 'animatek' ) . ' · ' : ''; ?><?php echo esc_html( animatek_empezar_duracion( (int) $animatek_video['min'] ) ); ?>
									</span>
								</button>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			<?php endif; ?>

			<?php
			$animatek_cursos_res = empty( $animatek_res['cursos'] )
				? array()
				: animatek_cursos_por_clave( $animatek_res['cursos'] );
			?>
			<?php if ( $animatek_cursos_res ) : ?>
				<<?php echo $animatek_h2; ?> class="empezar-sub"><?php esc_html_e( 'Si quieres el camino ordenado', 'animatek' ); ?></<?php echo $animatek_h2; ?>>
				<div class="empezar-fichas">
					<?php foreach ( $animatek_cursos_res as $animatek_curso ) : ?>
						<a class="empezar-ficha" href="<?php echo esc_url( $animatek_curso['url'] ); ?>">
							<img src="<?php echo esc_url( $animatek_curso['imagen'] ); ?>" alt="" width="960" height="640" loading="lazy">
							<span>
								<small><?php echo esc_html( 'Curso · ' . animatek_curso_precio( $animatek_curso )['importe'] ); ?></small>
								<b><?php echo esc_html( $animatek_curso['titulo'] ); ?></b>
								<?php echo esc_html( $animatek_curso['gancho'] ); ?>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="empezar-pie">
				<button type="button" data-volver><?php echo $animatek_flecha( 'M19 12H5M11 18l-6-6 6-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Volver', 'animatek' ); ?></button>
				<button type="button" data-reiniciar><?php esc_html_e( 'Empezar otra vez', 'animatek' ); ?></button>
			</div>
		</section>
	<?php endforeach; ?>
</div>
