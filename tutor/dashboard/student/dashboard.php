<?php
/**
 * Inicio de la cuenta del alumno. Copia de Tutor LMS 4.2.4
 * (templates/dashboard/student/dashboard.php) con dos cambios: «Continuar aprendiendo»
 * va antes que las estadísticas, y se añaden los Labs y los certificados. Al actualizar Tutor, comparar con su plantilla.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

use TUTOR\User;
use Tutor\Models\CourseModel;

$user_id               = get_current_user_id();
$user_data             = get_userdata( $user_id );
$is_instructor_pending = User::has_pending_instructor_application( $user_id );

$enrolled_course       = CourseModel::get_enrolled_courses_by_user( $user_id, array( 'private', 'publish' ) );
$enrolled_course_count = $enrolled_course ? $enrolled_course->post_count : 0;

do_action( 'tutor_before_dashboard_content' );
tutor_load_template( 'dashboard.components.profile-completion' );

if ( $is_instructor_pending ) {
	tutor_load_template( 'dashboard.instructor.instructor-request-alert' );
}

if ( 0 === $enrolled_course_count ) {
	tutor_load_template( $is_instructor_pending ? 'dashboard.instructor.dashboard-empty' : 'dashboard.student.dashboard-empty' );
	animatek_labs_escritorio();
	return;
}

// Con todo terminado, Tutor pinta aquí una caja vacía: mejor pasar directamente a los certificados.
$en_marcha = CourseModel::get_active_courses_by_user( $user_id, 0, 1, array( 'post_status' => array( 'private', 'publish' ) ) );
if ( $en_marcha && $en_marcha->have_posts() ) {
	tutor_load_template( 'dashboard.student.continue-learning', array( 'user_id' => $user_id ) );
}

do_action( 'tutor_after_continue_learning_section' );

animatek_labs_escritorio();
animatek_certificados_escritorio();

tutor_load_template(
	'dashboard.student.stats',
	array(
		'user_id'   => $user_id,
		'user_data' => $user_data,
	)
);
