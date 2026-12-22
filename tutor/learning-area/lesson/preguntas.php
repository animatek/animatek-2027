<?php
/**
 * Pestaña «Preguntas» de la clase (inc/animatek-preguntas.php). Tutor las esconde en «Más»: aquí se pregunta debajo
 * del vídeo. Se guardan por el mismo camino que las suyas y cada conversación se abre en su pantalla.
 */
defined( 'ABSPATH' ) || exit;

$atk_filtro    = array( 'course_id' => (int) $course_id, 'order' => 'DESC' );
$atk_todas     = add_query_arg( 'subpage', 'qna', get_permalink( $course_id ) );
$atk_total     = (int) tutor_utils()->get_qa_questions( 0, 5, '', null, null, null, null, true, $atk_filtro );
$atk_preguntas = $atk_total ? tutor_utils()->get_qa_questions( 0, 5, '', null, null, null, null, false, $atk_filtro ) : array();
?>
<div x-show="activeTab === 'preguntas'" x-cloak class="tutor-tab-panel atk-notas atk-preguntas" role="tabpanel">
	<form data-preguntas="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
		<input type="hidden" name="action" value="tutor_qna_create_update">
		<input type="hidden" name="course_id" value="<?php echo (int) $course_id; ?>">
		<input type="hidden" name="<?php echo esc_attr( tutor()->nonce ); ?>" value="<?php echo esc_attr( wp_create_nonce( tutor()->nonce_action ) ); ?>">
		<label for="atk-pregunta-texto">¿Qué no te sale?</label>
		<textarea id="atk-pregunta-texto" name="answer" rows="3" maxlength="5000" required></textarea>
		<div class="atk-notas__pie">
			<button type="submit" class="btn-primary">Enviar pregunta</button>
			<span>Te contesto yo y te aviso por correo.</span>
		</div>
		<p class="atk-notas__error" role="alert"></p>
	</form>
	<?php if ( $atk_preguntas ) : ?>
	<ul>
		<?php foreach ( $atk_preguntas as $atk_p ) : $atk_r = (int) ( $atk_p->answer_count ?? 0 ); $atk_nombre = strtok( tutor_utils()->display_name( $atk_p->user_id ), '@' ); // Hay quien se llama como su correo. ?>
		<li>
			<a href="<?php echo esc_url( add_query_arg( 'question_id', (int) $atk_p->comment_ID, $atk_todas ) ); ?>"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( stripslashes( $atk_p->comment_content ) ), 26 ) ); ?></a>
			<p><?php echo esc_html( $atk_nombre . ' · ' . ( $atk_r ? sprintf( _n( '%d respuesta', '%d respuestas', $atk_r, 'animatek' ), $atk_r ) : 'Sin respuesta todavía' ) ); ?></p>
		</li>
		<?php endforeach; ?>
	</ul>
	<?php endif; ?>
	<p class="atk-notas__privadas">Las ven los demás alumnos del curso.<?php if ( $atk_total > 5 ) : ?> <a href="<?php echo esc_url( $atk_todas ); ?>">Ver las <?php echo (int) $atk_total; ?></a><?php endif; ?></p>
</div>
