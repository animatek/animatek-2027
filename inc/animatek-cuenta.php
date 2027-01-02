<?php
/**
 * La cuenta del alumno: los Labs que ha abierto y sus clases 1 a 1.
 *
 * Labs: el formulario recuerda la guía abierta en el navegador; con la sesión iniciada se guarda
 * también en la cuenta (animatek_labs), y desde cualquier otro navegador la guía sale ya abierta.
 *
 * Clases: se apuntan en Citas y mensajes → Clases de alumnos, o en Usuarios → Editar, y salen en
 * /escritorio/clases/.
 * Las grabaciones del almacén se entregan con enlace temporal (inc/animatek-videos-pago.php).
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

/* === Labs === */

/** Los Labs que esta cuenta tiene abiertos: clave => fecha. */
function animatek_labs_de( int $usuario ): array {
    return array_intersect_key( (array) ( get_user_meta( $usuario, 'animatek_labs', true ) ?: array() ), animatek_labs() );
}

/** Va en el formulario del Lab, antes de que mire el navegador. Sin sesión no pinta nada: esa página va en caché. */
function animatek_lab_cuenta( string $llave ): void {
    $lab = (string) strstr( $llave, '_lab', true ); // «vcv_lab_unlocked» → «vcv»
    if ( ! is_user_logged_in() || ! isset( animatek_labs()[ $lab ] ) ) {
        return;
    }
    do_action( 'litespeed_control_set_nocache', 'Lab con la sesión iniciada' );
    if ( isset( animatek_labs_de( get_current_user_id() )[ $lab ] ) ) {
        printf( '<script data-no-optimize="1" data-no-defer="1">try { localStorage.setItem(%s, "true") } catch (e) {}</script>', wp_json_encode( $llave ) );
        return;
    }
    ?>
    <script data-no-optimize="1" data-no-defer="1">
        window.animatekLabAbierto = function () {
            window.animatekLabAbierto = null;
            fetch(<?php echo wp_json_encode( rest_url( 'animatek/v1/lab' ) ); ?>, {
                method: 'POST', credentials: 'same-origin', keepalive: true,
                headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': <?php echo wp_json_encode( wp_create_nonce( 'wp_rest' ) ); ?> },
                body: <?php echo wp_json_encode( wp_json_encode( array( 'lab' => $lab ) ) ); ?>
            }).catch(function () {});
        };
    </script>
    <?php
}

add_action( 'rest_api_init', static function () {
    register_rest_route( 'animatek/v1', '/lab', array(
        'methods'             => 'POST',
        'permission_callback' => 'is_user_logged_in',
        'args'                => array( 'lab' => array( 'required' => true, 'validate_callback' => static fn( $v ) => is_string( $v ) && isset( animatek_labs()[ $v ] ) ) ),
        'callback'            => static function ( WP_REST_Request $r ) {
            $labs = animatek_labs_de( get_current_user_id() );
            $labs += array( $r['lab'] => current_time( 'Y-m-d' ) );
            update_user_meta( get_current_user_id(), 'animatek_labs', $labs );
            return array( 'ok' => true );
        },
    ) );
} );

/** El bloque «Tus Labs» del inicio de la cuenta: primero los abiertos y después los que quedan. */
function animatek_labs_escritorio(): void {
    $mios = animatek_labs_de( get_current_user_id() );
    $labs = array_replace( array_intersect_key( animatek_labs(), $mios ), animatek_labs() );
    echo '<section class="atk-certificados atk-cuenta-labs"><h2>' . ( $mios ? 'Tus Labs' : 'Labs gratis' ) . '</h2><ul>';
    foreach ( $labs as $clave => $lab ) {
        $abierto = isset( $mios[ $clave ] );
        printf(
            '<li><span><strong>%s</strong><small>%s</small></span><a class="atk-enlace" href="%s">%s<span class="screen-reader-text"> %1$s</span></a></li>',
            esc_html( $lab['title'] ),
            esc_html( $abierto ? 'Abierto el ' . mysql2date( 'j \d\e F \d\e Y', $mios[ $clave ] ) : $lab['short'] ),
            esc_url( $lab['url'] ),
            $abierto ? 'Volver a la guía' : 'Empezar'
        );
    }
    echo '</ul></section>';
}

/* === Clases 1 a 1 === */

/** Las clases de un alumno: horas contratadas y la lista, de la más nueva a la más antigua. */
function animatek_clases_de( int $usuario ): array {
    $datos = (array) ( get_user_meta( $usuario, 'animatek_clases', true ) ?: array() );
    $lista = (array) ( $datos['lista'] ?? array() );
    usort( $lista, static fn( $a, $b ) => strcmp( $b['fecha'], $a['fecha'] ) );
    return array( 'horas' => (float) ( $datos['horas'] ?? 0 ), 'lista' => $lista );
}

/** Las horas de bono sin gastar ni reservar: las contratadas menos todas las clases apuntadas. */
function animatek_clases_quedan( array $clases ): float {
    return max( 0, $clases['horas'] - array_sum( array_column( $clases['lista'], 'minutos' ) ) / 60 );
}

function animatek_clases_horas( float $n ): string {
    return number_format_i18n( $n, fmod( $n, 1.0 ) ? ( fmod( $n * 2, 1.0 ) ? 2 : 1 ) : 0 ) . ( 1.0 === $n ? ' hora' : ' horas' );
}

// «Mis clases» en el menú de la cuenta, con o sin clases: sin ellas enseña cómo reservarlas.
// Sale en la vista de alumno y en la de profesor, debajo de los cursos.
function animatek_clases_menu( array $menu ): array {
    $clases = array( 'clases' => array( 'title' => 'Mis clases', 'icon' => 'video-camera', 'active_icon' => 'video-camera-fill' ) );
    $nuevo  = array();
    foreach ( $menu as $clave => $punto ) {
        $nuevo[ $clave ] = $punto;
        if ( in_array( $clave, array( 'courses', 'my-courses' ), true ) ) {
            $nuevo += $clases;
        }
    }
    return $nuevo + $clases;
}
add_filter( 'tutor_dashboard/nav_items', 'animatek_clases_menu', 20 );
add_filter( 'tutor_dashboard/instructor_nav_items', 'animatek_clases_menu', 20 );
add_filter( 'load_dashboard_template_part_from_other_location', static fn( $ruta, $pagina = '' ) => 'clases' === $pagina ? get_theme_file_path( 'template-parts/clases.php' ) : $ruta, 20, 2 );

// La dirección /escritorio/clases/ es nueva: WordPress tiene que rehacer sus reglas una vez.
add_action( 'init', static function () {
    if ( '1' !== get_option( 'animatek_cuenta_reglas' ) && function_exists( 'tutor_utils' ) ) {
        update_option( 'animatek_cuenta_reglas', '1' );
        flush_rewrite_rules( false );
    }
}, 999 );

/* --- La ficha del alumno en WordPress --- */

function animatek_clases_fila( array $c = array() ): string {
    $c += array( 'fecha' => '', 'minutos' => 60, 'tema' => '', 'video' => '', 'enlace' => '' );
    return sprintf(
        '<tr><td><input type="datetime-local" name="atk_clase[fecha][]" value="%s" aria-label="Fecha y hora"></td><td><input type="number" min="0" step="5" name="atk_clase[minutos][]" value="%d" style="width:5.5em" aria-label="Minutos"></td><td><input type="text" name="atk_clase[tema][]" value="%s" style="width:100%%" aria-label="Tema"></td><td><input type="url" name="atk_clase[video][]" value="%s" placeholder="https://…" style="width:100%%" aria-label="Grabación"></td><td><input type="url" name="atk_clase[enlace][]" value="%s" placeholder="El de siempre" style="width:100%%" aria-label="Enlace de Zoom"></td><td><button type="button" class="button-link button-link-delete atk-clase-quitar">Quitar</button></td></tr>',
        esc_attr( $c['fecha'] ), (int) $c['minutos'], esc_attr( $c['tema'] ), esc_attr( $c['video'] ), esc_attr( $c['enlace'] )
    );
}

function animatek_clases_ficha( WP_User $usuario ): void {
    if ( ! current_user_can( ANIMATEK_CITA_PERMISO ) ) {
        return;
    }
    $clases = animatek_clases_de( $usuario->ID );
    wp_nonce_field( 'animatek_clases_' . $usuario->ID, 'animatek_clases_nonce' );
    $bonos = (array) ( get_user_meta( $usuario->ID, 'animatek_bonos', true ) ?: array() );
    ?>
    <input type="hidden" name="atk_clases_version" value="<?php echo esc_attr( md5( wp_json_encode( $clases ) ) ); ?>">
    <h2 id="clases">Clases 1 a 1</h2>
    <p>Lo que apuntes aquí lo ve el alumno en su cuenta, en «Mis clases». Las clases con fecha futura salen como próximas. Una fila sin fecha no se guarda.</p>
    <p><label>Horas contratadas <input type="number" min="0" step="0.5" name="atk_clases_horas" value="<?php echo esc_attr( $clases['horas'] ?: '' ); ?>" style="width:6em"></label> Las que compra en la tienda se suman solas: aquí solo se corrige o se añade lo que te pague por otro lado.</p>
    <?php if ( $bonos ) : ?><ul class="ul-disc"><?php foreach ( $bonos as $b ) : ?><li><?php echo esc_html( 'Compra del ' . mysql2date( 'j \d\e F \d\e Y', $b['fecha'] ) . ': ' . animatek_clases_horas( $b['horas'] ) . ( $b['vale'] ? '' : ' (devuelta)' ) ); ?></li><?php endforeach; ?></ul><?php endif; ?>
    <table class="widefat striped" id="atk-clases">
        <thead><tr><th style="width:14em">Fecha y hora</th><th style="width:7em">Minutos</th><th>Tema</th><th>Grabación</th><th>Zoom, si no es el de siempre</th><th style="width:5em"></th></tr></thead>
        <tbody><?php echo implode( '', array_map( 'animatek_clases_fila', $clases['lista'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></tbody>
    </table>
    <template id="atk-clase-nueva"><?php echo animatek_clases_fila(); // phpcs:ignore WordPress.Security.EscapeOutput ?></template>
    <p><button type="button" class="button" id="atk-clase-anadir">Añadir clase</button></p>
    <script>
        (function () {
            var filas = document.querySelector('#atk-clases tbody');
            document.getElementById('atk-clase-anadir').addEventListener('click', function () {
                filas.prepend(document.getElementById('atk-clase-nueva').content.cloneNode(true));
                filas.querySelector('input').focus();
            });
            filas.addEventListener('click', function (e) {
                if (e.target.closest('.atk-clase-quitar')) e.target.closest('tr').remove();
            });
        })();
    </script>
    <?php
}
add_action( 'show_user_profile', 'animatek_clases_ficha', 5 );
add_action( 'edit_user_profile', 'animatek_clases_ficha', 5 );

/** Guarda la ficha. Devuelve false si el alumno compró o reservó mientras estaba abierta. */
function animatek_clases_guardar( int $usuario ): bool {
    if ( ! current_user_can( ANIMATEK_CITA_PERMISO ) || ! wp_verify_nonce( sanitize_key( $_POST['animatek_clases_nonce'] ?? '' ), 'animatek_clases_' . $usuario ) ) {
        return true;
    }
    $filas = (array) wp_unslash( $_POST['atk_clase'] ?? array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
    $lista = array();
    foreach ( (array) ( $filas['fecha'] ?? array() ) as $i => $fecha ) {
        if ( ! preg_match( '/^\d{4}-\d\d-\d\dT\d\d:\d\d$/', (string) $fecha ) ) {
            continue;
        }
        $lista[] = array(
            'fecha'   => $fecha,
            'minutos' => absint( $filas['minutos'][ $i ] ?? 60 ),
            'tema'    => sanitize_text_field( $filas['tema'][ $i ] ?? '' ),
            'video'   => esc_url_raw( trim( $filas['video'][ $i ] ?? '' ), array( 'https' ) ),
            'enlace'  => esc_url_raw( trim( $filas['enlace'][ $i ] ?? '' ), array( 'https' ) ),
        );
    }
    $horas    = max( 0, (float) ( $_POST['atk_clases_horas'] ?? 0 ) );
    return animatek_clases_a_solas( $usuario, static function () use ( $usuario, $horas, $lista ) {
        // Si compró o reservó mientras la ficha estaba abierta, guardar borraría ese cambio.
        if ( md5( wp_json_encode( animatek_clases_de( $usuario ) ) ) !== sanitize_key( $_POST['atk_clases_version'] ?? '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
            return false;
        }
        if ( $lista || $horas ) {
            update_user_meta( $usuario, 'animatek_clases', wp_slash( array( 'horas' => $horas, 'lista' => $lista ) ) );
        } else {
            delete_user_meta( $usuario, 'animatek_clases' );
        }
        return true;
    } );
}

const ANIMATEK_CLASES_CRUCE = 'Las clases no se han guardado: el alumno ha comprado o reservado mientras tenías la ficha abierta. Abajo está lo último; repite tu cambio.';

function animatek_clases_guardar_perfil( int $usuario ): void {
    if ( ! animatek_clases_guardar( $usuario ) ) {
        add_action( 'user_profile_update_errors', static fn( WP_Error $e ) => $e->add( 'atk_clases', ANIMATEK_CLASES_CRUCE ) );
    }
}
add_action( 'personal_options_update', 'animatek_clases_guardar_perfil' );
add_action( 'edit_user_profile_update', 'animatek_clases_guardar_perfil' );

/* --- La misma ficha en Citas y mensajes, para quien lleva las clases sin ser administrador --- */

function animatek_clases_ficha_url( int $usuario = 0, array $mas = array() ): string {
    return add_query_arg( array_filter( array( 'post_type' => 'animatek_cita', 'page' => 'animatek-clases', 'alumno' => $usuario ) ) + $mas, admin_url( 'edit.php' ) );
}

add_action( 'admin_menu', static function () {
    add_submenu_page( 'edit.php?post_type=animatek_cita', 'Clases de alumnos', 'Clases de alumnos', ANIMATEK_CITA_PERMISO, 'animatek-clases', 'animatek_clases_pagina' );
} );

function animatek_clases_pagina(): void {
    // phpcs:disable WordPress.Security.NonceVerification
    $correo = sanitize_text_field( wp_unslash( $_GET['correo'] ?? '' ) );
    $alumno = $correo ? ( get_user_by( 'email', $correo ) ?: get_user_by( 'login', $correo ) ) : get_userdata( absint( $_GET['alumno'] ?? 0 ) );
    $estado = sanitize_key( $_GET['estado'] ?? '' );
    // phpcs:enable
    echo '<div class="wrap"><h1>' . esc_html( $alumno ? $alumno->display_name : 'Clases de alumnos' ) . '</h1>';
    if ( 'bien' === $estado ) {
        echo '<div class="notice notice-success"><p>Clases guardadas.</p></div>';
    } elseif ( 'cruce' === $estado ) {
        echo '<div class="notice notice-error"><p>' . esc_html( ANIMATEK_CLASES_CRUCE ) . '</p></div>';
    }
    if ( $alumno ) {
        echo '<p>' . esc_html( $alumno->user_email ) . ' · <a href="' . esc_url( animatek_clases_ficha_url() ) . '">Otro alumno</a></p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="animatek_clases"><input type="hidden" name="alumno" value="' . (int) $alumno->ID . '">';
        animatek_clases_ficha( $alumno );
        submit_button( 'Guardar clases' );
        echo '</form></div>';
        return;
    }
    if ( $correo ) {
        echo '<div class="notice notice-error"><p>No hay ninguna cuenta con ese correo.</p></div>';
    }
    ?>
    <form method="get">
        <input type="hidden" name="post_type" value="animatek_cita"><input type="hidden" name="page" value="animatek-clases">
        <p><label for="atk-correo">Correo del alumno</label><br><input type="text" id="atk-correo" name="correo" class="regular-text" value="<?php echo esc_attr( $correo ); ?>" required> <button class="button button-primary">Abrir su ficha</button></p>
    </form>
    <?php
    $alumnos = animatek_clases_alumnos();
    if ( $alumnos ) {
        echo '<h2>Con clases o bono</h2><ul class="ul-disc">';
        foreach ( $alumnos as $a ) {
            printf( '<li><a href="%s">%s</a>: %s</li>', esc_url( $a['ficha'] ), esc_html( $a['nombre'] ), esc_html( $a['clases']['horas'] ? 'le quedan ' . animatek_clases_horas( $a['quedan'] ) : 'sin bono' ) );
        }
        echo '</ul>';
    }
    echo '</div>';
}

add_action( 'admin_post_animatek_clases', static function () {
    $usuario = absint( $_POST['alumno'] ?? 0 );
    check_admin_referer( 'animatek_clases_' . $usuario, 'animatek_clases_nonce' );
    if ( ! current_user_can( ANIMATEK_CITA_PERMISO ) || ! get_userdata( $usuario ) ) {
        wp_die( 'No tienes permiso.' );
    }
    $bien = animatek_clases_guardar( $usuario );
    wp_safe_redirect( animatek_clases_ficha_url( $usuario, array( 'estado' => $bien ? 'bien' : 'cruce' ) ) );
    exit;
} );
