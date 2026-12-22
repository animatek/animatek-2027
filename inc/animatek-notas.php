<?php
/**
 * Notas de los alumnos en las clases, sin Tutor Pro.
 *
 * Mismo formato que Tutor Pro (comentario «lesson_note» y el minuto en «_tutor_note_info»): las que ya había
 * siguen saliendo, y si algún día vuelve Pro encontrará también las de aquí. Cada cual ve solo las suyas.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

const ANIMATEK_NOTA_LARGO  = 3000;
const ANIMATEK_NOTAS_CLASE = 200;

/** Las notas de una cuenta: de una clase, por orden del vídeo, o de todas, con la última clase anotada primero. */
function animatek_notas( int $alumno, int $clase = 0 ): array {
    if ( ! $alumno ) {
        return array();
    }
    $notas = array();
    foreach ( get_comments( array_filter( array( 'type' => 'lesson_note', 'user_id' => $alumno, 'post_id' => $clase, 'status' => 'approve', 'orderby' => 'comment_ID', 'order' => $clase ? 'ASC' : 'DESC' ) ) ) as $c ) {
        $info    = json_decode( (string) get_comment_meta( (int) $c->comment_ID, '_tutor_note_info', true ), true );
        $minuto  = is_array( $info ) && is_numeric( $info['video_start'] ?? null ) ? (int) $info['video_start'] : null;
        $notas[] = array( 'id' => (int) $c->comment_ID, 'clase' => (int) $c->comment_post_ID, 'texto' => $c->comment_content, 'minuto' => $minuto, 'fecha' => $c->comment_date );
    }
    if ( $clase ) {
        usort( $notas, static fn( $a, $b ) => array( $a['minuto'] ?? PHP_INT_MAX, $a['id'] ) <=> array( $b['minuto'] ?? PHP_INT_MAX, $b['id'] ) );
    }
    return $notas;
}

function animatek_nota_reloj( int $s ): string {
    return $s >= HOUR_IN_SECONDS ? sprintf( '%d:%02d:%02d', $s / 3600, $s / 60 % 60, $s % 60 ) : sprintf( '%d:%02d', $s / 60, $s % 60 );
}

/** Una nota. En la clase el minuto mueve el vídeo; en la cuenta es un enlace a ese punto de la clase. */
function animatek_nota_html( array $nota, bool $en_clase = true ): string {
    $minuto = '';
    if ( null !== $nota['minuto'] ) {
        $reloj  = esc_html( animatek_nota_reloj( $nota['minuto'] ) );
        $minuto = $en_clase
            ? '<button type="button" class="atk-apunte__minuto" data-minuto="' . (int) $nota['minuto'] . '" aria-label="Ir al minuto ' . $reloj . ' del vídeo">' . $reloj . '</button>'
            : '<a class="atk-apunte__minuto" href="' . esc_url( add_query_arg( array( 'page_tab' => 'notas', 'minuto' => $nota['minuto'] ), get_permalink( $nota['clase'] ) ) ) . '" aria-label="Ver la clase en el minuto ' . $reloj . '">' . $reloj . '</a>';
    }
    return '<li class="atk-apunte" data-nota="' . (int) $nota['id'] . '">' . $minuto
        . '<div class="atk-apunte__texto">' . nl2br( esc_html( $nota['texto'] ) ) . '</div>'
        . ( $en_clase ? '<div class="atk-apunte__botones"><button type="button" data-nota-editar>Editar</button><button type="button" data-nota-borrar>Borrar</button></div>' : '' ) . '</li>';
}

/** ¿Puede tomar notas en esta clase? Las mismas condiciones que para verla. */
function animatek_notas_puede( int $clase ): bool {
    if ( ! is_user_logged_in() || ! function_exists( 'tutor' ) || tutor()->lesson_post_type !== get_post_type( $clase ) || 'publish' !== get_post_status( $clase ) ) {
        return false;
    }
    $curso = (int) tutor_utils()->get_course_id_by( 'lesson', $clase );
    return $curso && ( \TUTOR\Course_List::is_public( $curso ) || tutor_utils()->has_enrolled_content_access( 'lesson', $clase ) );
}

add_action( 'rest_api_init', static function () {
    $dentro = static fn() => is_user_logged_in();
    register_rest_route( 'animatek/v1', '/notas', array( 'methods' => 'POST', 'callback' => 'animatek_nota_guardar', 'permission_callback' => $dentro ) );
    register_rest_route( 'animatek/v1', '/notas/(?P<id>\d+)', array(
        array( 'methods' => 'POST', 'callback' => 'animatek_nota_guardar', 'permission_callback' => $dentro ),
        array( 'methods' => 'DELETE', 'callback' => 'animatek_nota_borrar', 'permission_callback' => $dentro ),
    ) );
} );

/** La nota pedida, solo si es de quien la pide. */
function animatek_nota_mia( int $id ): ?WP_Comment {
    $c = get_comment( $id );
    return $c && 'lesson_note' === $c->comment_type && (int) $c->user_id === get_current_user_id() ? $c : null;
}

function animatek_nota_guardar( WP_REST_Request $r ) {
    $texto = is_string( $r['texto'] ) ? mb_substr( trim( sanitize_textarea_field( $r['texto'] ) ), 0, ANIMATEK_NOTA_LARGO ) : '';
    if ( '' === $texto ) {
        return new WP_Error( 'vacia', 'Escribe algo antes de guardar.', array( 'status' => 400 ) );
    }

    $id = (int) $r['id'];
    if ( $id ) {
        $nota = animatek_nota_mia( $id );
        if ( ! $nota ) {
            return new WP_Error( 'ajena', 'Esa nota ya no existe.', array( 'status' => 404 ) );
        }
        wp_update_comment( wp_slash( array( 'comment_ID' => $id, 'comment_content' => $texto ) ) );
        $clase = (int) $nota->comment_post_ID;
    } else {
        $clase = (int) $r['clase'];
        if ( ! animatek_notas_puede( $clase ) ) {
            return new WP_Error( 'sin_acceso', 'No tienes acceso a esta clase.', array( 'status' => 403 ) );
        }
        if ( count( animatek_notas( get_current_user_id(), $clase ) ) >= ANIMATEK_NOTAS_CLASE ) {
            return new WP_Error( 'muchas', 'Has llegado al máximo de notas en esta clase.', array( 'status' => 400 ) );
        }
        $minuto = is_numeric( $r['minuto'] ) ? (string) min( DAY_IN_SECONDS, max( 0, (int) $r['minuto'] ) ) : null;
        $yo     = wp_get_current_user();
        $id     = (int) wp_insert_comment( wp_slash( array(
            'comment_post_ID'  => $clase,
            'comment_author'   => $yo->user_login,
            'comment_content'  => $texto,
            'comment_approved' => '1',
            'comment_agent'    => 'TutorLMSPlugin',
            'comment_type'     => 'lesson_note',
            'user_id'          => $yo->ID,
            'comment_meta'     => array( '_tutor_note_info' => wp_json_encode( null === $minuto ? array( 'type' => 'regular' ) : array( 'type' => 'video', 'video_start' => $minuto, 'video_end' => $minuto ) ) ),
        ) ) );
        if ( ! $id ) {
            return new WP_Error( 'fallo', 'No se ha podido guardar. Prueba otra vez.', array( 'status' => 500 ) );
        }
    }
    return array( 'id' => $id, 'lista' => implode( '', array_map( 'animatek_nota_html', animatek_notas( get_current_user_id(), $clase ) ) ) );
}

function animatek_nota_borrar( WP_REST_Request $r ) {
    if ( ! animatek_nota_mia( (int) $r['id'] ) ) {
        return new WP_Error( 'ajena', 'Esa nota ya no existe.', array( 'status' => 404 ) );
    }
    return array( 'ok' => wp_delete_comment( (int) $r['id'], true ) );
}

/* ---------- Dónde salen ---------- */

add_action( 'init', static function () {
    if ( defined( 'TUTOR_PRO_VERSION' ) || ! function_exists( 'tutor_utils' ) ) {
        return; // Pro trae las suyas, sobre los mismos datos.
    }
    // Pestaña «Notas» de la clase: tutor/learning-area/lesson/notas.php.
    add_filter( 'tutor_lesson_single_nav_items', static function ( $pestanas ) {
        if ( animatek_notas_puede( (int) get_the_ID() ) ) {
            $pestanas['notas'] = array( 'id' => 'notas', 'label' => 'Notas', 'value' => 'notas', 'icon' => 'notes', 'template' => 'learning-area.lesson.notas' );
        }
        return $pestanas;
    } );
    // «Mis notas» en la cuenta, en la misma dirección que tenía Pro (/escritorio/notes/). Sin notas, no sale en el menú.
    add_filter( 'tutor_dashboard/nav_items', static function ( $menu ) {
        $nuevo = array();
        foreach ( $menu as $clave => $punto ) {
            $nuevo[ $clave ] = $punto;
            if ( 'courses' === $clave ) {
                $nuevo['notes'] = array( 'title' => 'Mis notas', 'icon' => 'notes', 'active_icon' => 'notes-fill', 'show_ui' => is_user_logged_in() && (bool) get_comments( array( 'type' => 'lesson_note', 'user_id' => get_current_user_id(), 'number' => 1, 'fields' => 'ids' ) ) );
            }
        }
        return $nuevo;
    } );
    add_filter( 'load_dashboard_template_part_from_other_location', static fn( $ruta, $pagina = '' ) => 'notes' === $pagina ? get_theme_file_path( 'template-parts/notas.php' ) : $ruta, 10, 2 );
}, 5 );
