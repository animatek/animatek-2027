<?php
/**
 * Preguntas de los cursos: pestaña en cada clase y correos al profesor cuando un alumno escribe y al alumno cuando
 * le contestan. Las preguntas se guardan siempre en Tutor LMS → Preguntas y respuestas, falle o no el correo.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

// Tutor lanza este gancho con cada pregunta y con cada respuesta, sea de quien sea.
add_action( 'tutor_after_asked_question', static function ( $datos ) {
    if ( defined( 'TUTOR_PRO_VERSION' ) || ! is_array( $datos ) ) {
        return; // Pro manda los suyos.
    }
    $autor   = get_userdata( (int) ( $datos['user_id'] ?? 0 ) );
    $hilo    = (int) ( $datos['comment_parent'] ?? 0 );
    $primera = $hilo ? get_comment( $hilo ) : null;
    $alumno  = $primera ? get_userdata( (int) $primera->user_id ) : $autor;
    if ( ! $autor || ! $alumno ) {
        return;
    }

    if ( ! $hilo ) {
        // $wpdb->insert_id ya es de otra tabla, y get_comments() no entiende el estado «approved» de Tutor.
        global $wpdb;
        $hilo = (int) $wpdb->get_var( $wpdb->prepare( "SELECT MAX(comment_ID) FROM $wpdb->comments WHERE comment_type = 'tutor_q_and_a' AND comment_parent = 0 AND user_id = %d AND comment_post_ID = %d", $autor->ID, (int) $datos['comment_post_ID'] ) );
    }

    $una_linea = static fn( $t ): string => trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $t ), ENT_QUOTES, 'UTF-8' ) ) );
    $curso     = $una_linea( get_the_title( (int) $datos['comment_post_ID'] ) );
    $texto     = trim( html_entity_decode( wp_strip_all_tags( preg_replace( '#<(br\s*/?|/p|/li)>#i', "\n", (string) $datos['comment_content'] ) ), ENT_QUOTES, 'UTF-8' ) );
    $nombre    = $una_linea( $autor->display_name );

    // Tutor guarda la pregunta en el curso; la clase se sabe por la página desde la que se envía.
    $clase = $primera ? 0 : url_to_postid( (string) wp_get_referer() );
    $desde = $clase && 'lesson' === get_post_type( $clase ) ? 'Desde la clase: ' . $una_linea( get_the_title( $clase ) ) . "\n\n" : '';

    if ( $autor->ID === $alumno->ID ) {
        wp_mail(
            animatek_cita_destino(),
            ( $primera ? 'Han contestado en ' : 'Pregunta en ' ) . $curso,
            "$nombre ({$autor->user_email}) ha escrito en «{$curso}»:\n\n$texto\n\n{$desde}Contéstale aquí, para que la respuesta quede en el curso:\n" . add_query_arg( array( 'page' => 'question_answer', 'question_id' => $hilo ), admin_url( 'admin.php' ) ) . "\n",
            array( 'From: ' . ANIMATEK_CITA_REMITE, 'Reply-To: ' . $autor->user_email )
        );
        return;
    }

    wp_mail(
        $alumno->user_email,
        'Respuesta a tu pregunta en ' . $curso,
        "¡Hola!\n\n$nombre ha contestado a tu pregunta en «{$curso}»:\n\n$texto\n\nVer la conversación y seguir preguntando:\n" . add_query_arg( array( 'tab' => 'qna', 'id' => $hilo ), tutor_utils()->tutor_dashboard_url( 'discussions' ) ) . "\n\nJavi · Animatek\n",
        array( 'From: ' . ANIMATEK_CITA_REMITE, 'Reply-To: ' . animatek_cita_destino() )
    );
} );

// Pestaña «Preguntas» de la clase, antes de «Notas»: tutor/learning-area/lesson/preguntas.php.
add_filter( 'tutor_lesson_single_nav_items', static function ( $pestanas ) {
    if ( isset( $pestanas['files']['label'] ) ) {
        $pestanas['files']['label'] = 'Archivos'; // «Archivos De Ejercicios» no cabe en el móvil.
    }
    $clase = (int) get_the_ID();
    $curso = (int) tutor_utils()->get_course_id_by_content( $clase );
    if ( $curso && is_user_logged_in() && \TUTOR\Q_And_A::is_enabled_for_course( $curso ) && \TUTOR\Q_And_A::has_qna_access( get_current_user_id(), $curso ) ) {
        $pestanas['preguntas'] = array( 'id' => 'preguntas', 'label' => 'Preguntas', 'value' => 'preguntas', 'icon' => \TUTOR\Icon::QA, 'template' => 'learning-area.lesson.preguntas' );
    }
    return $pestanas;
}, 9 );

// Preguntas en todos los cursos al estrenar el tema. Solo una vez: después manda lo que se elija en cada curso.
function animatek_preguntas_activar(): int {
    if ( ! function_exists( 'tutor' ) || get_option( 'animatek_preguntas_activadas' ) ) {
        return 0;
    }
    $cursos = get_posts( array( 'post_type' => tutor()->course_post_type, 'post_status' => array( 'publish', 'private', 'draft', 'pending', 'future' ), 'numberposts' => -1, 'fields' => 'ids' ) );
    foreach ( $cursos as $id ) {
        update_post_meta( $id, '_tutor_enable_qa', 'yes' );
    }
    update_option( 'animatek_preguntas_activadas', 1, false );
    return count( $cursos );
}
add_action( 'after_switch_theme', 'animatek_preguntas_activar', 30 );
