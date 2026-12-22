<?php
/** Mis notas (/escritorio/notes/): todas las del alumno, por clase. */
defined( 'ABSPATH' ) || exit;

$atk_clases = array();
foreach ( animatek_notas( get_current_user_id() ) as $atk_nota ) {
	if ( 'publish' === get_post_status( $atk_nota['clase'] ) ) {
		$atk_clases[ $atk_nota['clase'] ] = true;
	}
}
?>
<div class="atk-notas-cuenta">
	<h2>Mis notas</h2>
	<?php if ( ! $atk_clases ) : ?>
		<p>Aún no tienes notas. Se toman en la pestaña «Notas», debajo del vídeo de cada clase.</p>
	<?php endif; ?>
	<?php foreach ( array_keys( $atk_clases ) as $atk_clase ) : ?>
		<section>
			<p class="atk-fecha"><?php echo esc_html( get_the_title( (int) tutor_utils()->get_course_id_by( 'lesson', $atk_clase ) ) ); ?></p>
			<h3><a href="<?php echo esc_url( add_query_arg( 'page_tab', 'notas', get_permalink( $atk_clase ) ) ); ?>"><?php echo esc_html( get_the_title( $atk_clase ) ); ?></a></h3>
			<ul><?php foreach ( animatek_notas( get_current_user_id(), $atk_clase ) as $atk_nota ) { echo animatek_nota_html( $atk_nota, false ); } // phpcs:ignore WordPress.Security.EscapeOutput ?></ul>
		</section>
	<?php endforeach; ?>
</div>
