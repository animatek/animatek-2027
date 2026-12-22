<?php
/** Pestaña «Notas» de la clase (inc/animatek-notas.php). No es copia de Tutor: la versión gratuita no la trae. */
defined( 'ABSPATH' ) || exit;

$atk_notas = animatek_notas( get_current_user_id(), (int) $lesson_id );
?>
<div x-show="activeTab === 'notas'" x-cloak class="tutor-tab-panel atk-notas" role="tabpanel" data-notas="<?php echo (int) $lesson_id; ?>" data-url="<?php echo esc_url( rest_url( 'animatek/v1/notas' ) ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'wp_rest' ) ); ?>">
	<form>
		<label for="atk-nota-texto">Nueva nota</label>
		<textarea id="atk-nota-texto" rows="3" maxlength="<?php echo (int) ANIMATEK_NOTA_LARGO; ?>" required></textarea>
		<div class="atk-notas__pie">
			<button type="submit" class="btn-primary">Guardar nota</button>
			<label class="atk-notas__minuto" hidden><input type="checkbox" checked> En el minuto <strong>0:00</strong></label>
		</div>
		<p class="atk-notas__error" role="alert"></p>
	</form>
	<ul><?php echo implode( '', array_map( 'animatek_nota_html', $atk_notas ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></ul>
	<p class="atk-notas__privadas">Son tuyas: los demás alumnos no las ven.</p>
</div>
