<?php
/**
 * Tutor LMS → Inscripciones: dar y quitar acceso a un curso a mano. Hace falta sin Tutor Pro, que era quien lo traía.
 * No toca el dinero: una devolución se hace en SureCart.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

const ANIMATEK_INSCRIPCIONES = 'animatek-inscripciones';

add_action( 'admin_menu', static function () {
    if ( function_exists( 'tutor_utils' ) && ! defined( 'TUTOR_PRO_VERSION' ) ) {
        add_submenu_page( 'tutor', 'Inscripciones', 'Inscripciones', 'manage_options', ANIMATEK_INSCRIPCIONES, 'animatek_inscripciones_pagina', 5 );
    }
}, 30 );

function animatek_inscripciones_url( array $args = array() ): string {
    return add_query_arg( array( 'page' => ANIMATEK_INSCRIPCIONES ) + $args, admin_url( 'admin.php' ) );
}

function animatek_inscripciones_pagina(): void {
    global $wpdb;
    // phpcs:disable WordPress.Security.NonceVerification -- solo filtra y enseña el resultado.
    $busca  = sanitize_text_field( wp_unslash( is_string( $_GET['busca'] ?? '' ) ? $_GET['busca'] ?? '' : '' ) );
    $aviso  = sanitize_key( is_string( $_GET['hecho'] ?? '' ) ? $_GET['hecho'] ?? '' : '' );
    $pagina = max( 1, absint( $_GET['paged'] ?? 1 ) );
    // phpcs:enable
    $avisos = array(
        'dado'    => array( 'success', 'Ya tiene acceso al curso.' ),
        'tenia'   => array( 'info', 'Ya tenía acceso a ese curso. No he cambiado nada.' ),
        'quitado' => array( 'success', 'Acceso quitado. Conserva su progreso por si vuelves a dárselo.' ),
        'nadie'   => array( 'error', 'No hay ninguna cuenta con ese correo o usuario. Créala antes en Usuarios.' ),
        'fallo'   => array( 'error', 'No se ha podido hacer. Comprueba que el curso está publicado.' ),
    );

    $por    = 30;
    $como   = '%' . $wpdb->esc_like( $busca ) . '%';
    $filtro = $busca ? $wpdb->prepare( ' AND (u.user_email LIKE %s OR u.user_login LIKE %s OR u.display_name LIKE %s)', $como, $como, $como ) : '';
    $desde  = "FROM {$wpdb->posts} e JOIN {$wpdb->users} u ON u.ID = e.post_author JOIN {$wpdb->posts} c ON c.ID = e.post_parent
               WHERE e.post_type = 'tutor_enrolled' AND e.post_status = 'completed'";
    $total  = (int) $wpdb->get_var( "SELECT COUNT(*) $desde $filtro" ); // phpcs:ignore WordPress.DB
    $filas  = $wpdb->get_results( "SELECT e.post_date, u.ID AS alumno, u.display_name, u.user_email, c.ID AS curso, c.post_title $desde $filtro ORDER BY e.post_date DESC, e.ID DESC LIMIT " . $por . ' OFFSET ' . ( $pagina - 1 ) * $por ); // phpcs:ignore WordPress.DB
    $cursos = get_posts( array( 'post_type' => tutor()->course_post_type, 'post_status' => array( 'publish', 'private' ), 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
    ?>
    <div class="wrap">
        <h1>Inscripciones</h1>
        <?php if ( isset( $avisos[ $aviso ] ) ) : ?>
            <div class="notice notice-<?php echo esc_attr( $avisos[ $aviso ][0] ); ?> is-dismissible"><p><?php echo esc_html( $avisos[ $aviso ][1] ); ?></p></div>
        <?php endif; ?>

        <h2>Dar acceso a un curso</h2>
        <p>Entra gratis, sin pasar por la tienda. La persona tiene que tener ya cuenta: si no, <a href="<?php echo esc_url( admin_url( 'user-new.php' ) ); ?>">créala primero</a>.</p>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="animatek_inscripcion">
            <input type="hidden" name="que" value="dar">
            <?php wp_nonce_field( 'animatek-inscripcion' ); ?>
            <label>Correo o usuario <input type="text" name="alumno" class="regular-text" required autocomplete="off"></label>
            <label>Curso
                <select name="curso" required>
                    <option value="">Elige un curso</option>
                    <?php foreach ( $cursos as $c ) : ?>
                        <option value="<?php echo (int) $c->ID; ?>"><?php echo esc_html( get_the_title( $c ) ); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button class="button button-primary">Dar acceso</button>
        </form>

        <h2 style="margin-top:2em">Quién tiene acceso (<?php echo (int) $total; ?>)</h2>
        <form method="get">
            <input type="hidden" name="page" value="<?php echo esc_attr( ANIMATEK_INSCRIPCIONES ); ?>">
            <p><label class="screen-reader-text" for="atk-busca">Buscar</label><input type="search" id="atk-busca" name="busca" value="<?php echo esc_attr( $busca ); ?>" placeholder="Nombre, usuario o correo"> <button class="button">Buscar</button></p>
        </form>
        <table class="widefat striped">
            <thead><tr><th>Alumno</th><th>Curso</th><th>Progreso</th><th>Desde</th><th></th></tr></thead>
            <tbody>
            <?php foreach ( $filas as $f ) : ?>
                <tr>
                    <td><a href="<?php echo esc_url( get_edit_user_link( (int) $f->alumno ) ); ?>"><strong><?php echo esc_html( $f->display_name ); ?></strong></a><br><?php echo esc_html( $f->user_email ); ?></td>
                    <td><?php echo esc_html( get_the_title( (int) $f->curso ) ); ?></td>
                    <td><?php echo (int) tutor_utils()->get_course_completed_percent( (int) $f->curso, (int) $f->alumno ); ?> %</td>
                    <td><?php echo esc_html( mysql2date( 'd/m/Y', $f->post_date ) ); ?></td>
                    <td>
                        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('¿Quitar el acceso a este curso? El dinero, si pagó, se devuelve en SureCart.')">
                            <input type="hidden" name="action" value="animatek_inscripcion">
                            <input type="hidden" name="que" value="quitar">
                            <input type="hidden" name="alumno" value="<?php echo (int) $f->alumno; ?>">
                            <input type="hidden" name="curso" value="<?php echo (int) $f->curso; ?>">
                            <?php wp_nonce_field( 'animatek-inscripcion', '_wpnonce', false ); ?>
                            <button class="button-link button-link-delete">Quitar acceso</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php echo $filas ? '' : '<tr><td colspan="5">No hay nadie.</td></tr>'; ?>
            </tbody>
        </table>
        <div class="tablenav"><div class="tablenav-pages"><?php
            echo wp_kses_post( (string) paginate_links( array( 'base' => add_query_arg( 'paged', '%#%', animatek_inscripciones_url( $busca ? array( 'busca' => rawurlencode( $busca ) ) : array() ) ), 'format' => '', 'total' => (int) ceil( $total / $por ), 'current' => $pagina ) ) );
        ?></div></div>
    </div>
    <?php
}

add_action( 'admin_post_animatek_inscripcion', static function () {
    check_admin_referer( 'animatek-inscripcion' );
    if ( ! current_user_can( 'manage_options' ) || ! function_exists( 'tutor_utils' ) ) {
        wp_die( 'No tienes permiso.' );
    }
    $quitar = 'quitar' === ( $_POST['que'] ?? '' );
    $dato   = sanitize_text_field( wp_unslash( is_string( $_POST['alumno'] ?? '' ) ? $_POST['alumno'] ?? '' : '' ) );
    $curso  = absint( $_POST['curso'] ?? 0 );
    $alumno = $quitar ? get_userdata( absint( $dato ) ) : ( get_user_by( 'email', $dato ) ?: get_user_by( 'login', $dato ) );

    if ( ! $alumno ) {
        $hecho = 'nadie';
    } elseif ( tutor()->course_post_type !== get_post_type( $curso ) ) {
        $hecho = 'fallo';
    } elseif ( $quitar ) {
        tutor_utils()->cancel_course_enrol( $curso, $alumno->ID );
        $hecho = 'quitado';
    } elseif ( tutor_utils()->is_enrolled( $curso, $alumno->ID ) ) {
        $hecho = 'tenia';
    } else {
        $id = (int) tutor_utils()->do_enroll( $curso, 0, $alumno->ID );
        // Un curso con precio en Tutor entra como pendiente: aquí se da por bueno.
        if ( $id && 'completed' !== get_post_status( $id ) ) {
            wp_update_post( array( 'ID' => $id, 'post_status' => 'completed' ) );
            do_action( 'tutor_after_enrolled', $curso, $alumno->ID, $id );
        }
        $hecho = $id ? 'dado' : 'fallo';
    }
    wp_safe_redirect( animatek_inscripciones_url( array( 'hecho' => $hecho ) ) );
    exit;
} );
