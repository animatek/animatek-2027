<?php
/**
 * La agenda de las clases 1 a 1: el alumno con horas de bono elige día y hora en «Mis clases».
 *
 * El horario se marca en Citas y mensajes → Horario de clases. Un hueco está libre si cae dentro de ese
 * horario, no es un día cerrado, falta más del margen y no pisa otra clase apuntada de ningún alumno
 * ni nada ocupado en Google Calendar (inc/animatek-calendario.php).
 * Las clases se guardan donde siempre (animatek_clases, en inc/animatek-cuenta.php).
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

const ANIMATEK_AGENDA_MINUTOS = 60;  // Lo que dura una clase reservada.
const ANIMATEK_AGENDA_MARGEN  = 24;  // Horas de antelación para reservar o anular.
const ANIMATEK_AGENDA_SEMANAS = 6;   // Hasta dónde se puede mirar.

/** Las clases van siempre en hora de España, diga lo que diga el ajuste de WordPress. */
function animatek_clases_zona(): DateTimeZone {
    return new DateTimeZone( 'Europe/Madrid' );
}

function animatek_agenda(): array {
    return array_merge( array( 'zoom' => '', 'semana' => array(), 'cerrado' => '', 'calendarios' => '' ), (array) get_option( 'animatek_agenda', array() ) );
}

/** El enlace de la videollamada: el propio de la clase o, si no tiene, el de siempre. */
function animatek_clase_enlace( array $clase ): string {
    return ( $clase['enlace'] ?? '' ) ?: animatek_agenda()['zoom'];
}

function animatek_clase_inicio( array $clase ): DateTimeImmutable {
    return new DateTimeImmutable( $clase['fecha'], animatek_clases_zona() );
}

/** Una clase deja de ser «próxima» cuando termina, no cuando empieza: durante la clase hace falta el enlace. */
function animatek_clase_pendiente( array $clase ): bool {
    return animatek_clase_inicio( $clase )->getTimestamp() + 60 * max( 1, (int) $clase['minutos'] ) > time();
}

function animatek_clase_anulable( array $clase ): bool {
    return animatek_clase_inicio( $clase )->getTimestamp() > time() + ANIMATEK_AGENDA_MARGEN * HOUR_IN_SECONDS;
}

/** Los minutos que este alumno puede reservar de una vez; 0 si no le queda bono. */
function animatek_agenda_minutos( int $usuario ): int {
    $quedan = (int) round( 60 * animatek_clases_quedan( animatek_clases_de( $usuario ) ) );
    return $quedan >= 30 ? min( ANIMATEK_AGENDA_MINUTOS, $quedan ) : 0;
}

/** Los días cerrados: una fecha por línea, o dos con un guion para unas vacaciones. */
function animatek_agenda_cerrado( string $texto ): array {
    $dias = array();
    foreach ( preg_split( '/\R/', $texto ) as $linea ) {
        if ( ! preg_match_all( '~(\d{1,2})/(\d{1,2})/(\d{4})~', $linea, $m, PREG_SET_ORDER ) ) {
            continue;
        }
        $fechas = array_map( static fn( $f ) => sprintf( '%04d-%02d-%02d', $f[3], $f[2], $f[1] ), $m );
        $dias[] = array( min( $fechas ), max( $fechas ) );
    }
    return $dias;
}

/** Los comienzos libres para una clase de estos minutos, como marcas de tiempo. */
function animatek_agenda_huecos( int $minutos, int $edad = 600 ): array {
    global $wpdb;
    $agenda = animatek_agenda();
    if ( ! $minutos || ! $agenda['semana'] ) {
        return array();
    }
    $ocupado = animatek_calendario_ocupado( $edad );
    if ( null === $ocupado ) {
        return array(); // No se sabe qué hay ocupado: mejor no ofrecer nada.
    }
    foreach ( $wpdb->get_col( "SELECT meta_value FROM $wpdb->usermeta WHERE meta_key = 'animatek_clases'" ) as $fila ) {
        foreach ( (array) ( maybe_unserialize( $fila )['lista'] ?? array() ) as $clase ) {
            if ( animatek_clase_pendiente( $clase ) ) {
                $inicio    = animatek_clase_inicio( $clase )->getTimestamp();
                $ocupado[] = array( $inicio, $inicio + 60 * max( 1, (int) $clase['minutos'] ) );
            }
        }
    }
    $cerrado = animatek_agenda_cerrado( $agenda['cerrado'] );
    $desde   = time() + ANIMATEK_AGENDA_MARGEN * HOUR_IN_SECONDS;
    $huecos  = array();
    $hoy     = new DateTimeImmutable( 'today', animatek_clases_zona() );
    for ( $i = 0; $i <= 7 * ANIMATEK_AGENDA_SEMANAS; $i++ ) {
        $dia = $hoy->modify( "+$i days" );
        $f   = $dia->format( 'Y-m-d' );
        foreach ( $cerrado as [ $a, $b ] ) {
            if ( $f >= $a && $f <= $b ) {
                continue 2;
            }
        }
        foreach ( $agenda['semana'][ (int) $dia->format( 'N' ) ] ?? array() as [ $abre, $cierra ] ) {
            $fin = $dia->modify( $cierra )->getTimestamp();
            for ( $t = $dia->modify( $abre )->getTimestamp(); $t + 60 * $minutos <= $fin; $t += HOUR_IN_SECONDS ) {
                $pisa = array_filter( $ocupado, static fn( $o ) => $t < $o[1] && $t + 60 * $minutos > $o[0] );
                if ( $t > $desde && ! $pisa ) {
                    $huecos[] = $t;
                }
            }
        }
    }
    return array_values( array_unique( $huecos ) );
}

/** Todos los alumnos con clases o bono, para la vista de profesor. Primero, el que antes tiene clase. */
function animatek_clases_alumnos(): array {
    $alumnos = array();
    foreach ( get_users( array( 'meta_key' => 'animatek_clases', 'number' => -1 ) ) as $u ) { // phpcs:ignore WordPress.DB.SlowDBQuery
        $clases    = animatek_clases_de( $u->ID ); // De la más nueva a la más antigua.
        $porvenir  = array_filter( $clases['lista'], 'animatek_clase_pendiente' );
        $dadas     = array_udiff( $clases['lista'], $porvenir, static fn( $a, $b ) => strcmp( $a['fecha'], $b['fecha'] ) );
        $proxima   = $porvenir ? end( $porvenir ) : null;
        $ultima    = $dadas ? reset( $dadas ) : null;
        $quedan    = animatek_clases_quedan( $clases );
        $alumnos[] = array(
            'nombre'  => $u->display_name,
            'ficha'   => animatek_clases_ficha_url( $u->ID ),
            'clases'  => $clases,
            'quedan'  => $quedan,
            'proxima' => $proxima,
            'ultima'  => $ultima,
            'activo'  => $quedan || $proxima || ( $ultima && animatek_clase_inicio( $ultima )->getTimestamp() > time() - 60 * DAY_IN_SECONDS ),
        );
    }
    usort( $alumnos, static fn( $a, $b ) => strcmp( $a['proxima']['fecha'] ?? '9', $b['proxima']['fecha'] ?? '9' ) ?: strcasecmp( $a['nombre'], $b['nombre'] ) );
    return $alumnos;
}

/* === Reservar y anular === */

add_action( 'rest_api_init', static function () {
    $numero = array( 'required' => true, 'type' => 'integer', 'minimum' => 1 );
    register_rest_route( 'animatek/v1', '/huecos', array(
        'methods'             => 'GET',
        'permission_callback' => 'is_user_logged_in',
        'callback'            => static function () {
            nocache_headers();
            return animatek_agenda_huecos( animatek_agenda_minutos( get_current_user_id() ) );
        },
    ) );
    foreach ( array( 'reservar', 'anular' ) as $accion ) {
        register_rest_route( 'animatek/v1', "/clase/$accion", array(
            'methods'             => 'POST',
            'permission_callback' => 'is_user_logged_in',
            'args'                => array( 'inicio' => $numero ),
            'callback'            => static fn( WP_REST_Request $r ) => animatek_agenda_cambiar( $accion, (int) $r['inicio'] ),
        ) );
    }
} );

/** @return array|WP_Error */
function animatek_agenda_cambiar( string $accion, int $inicio ) {
    global $wpdb;
    $usuario = get_current_user_id();
    if ( 'reservar' === $accion ) {
        animatek_calendario_ocupado( 60 ); // Antes del bloqueo, para no tenerlo cogido mientras responde Google.
    }
    // De uno en uno: si dos alumnos pulsan a la vez el mismo hueco, el segundo ya lo ve ocupado.
    if ( ! $wpdb->get_var( "SELECT GET_LOCK('animatek_agenda', 5)" ) ) {
        return new WP_Error( 'ocupado', 'No he podido guardarlo. Prueba otra vez en un momento.', array( 'status' => 503 ) );
    }
    wp_cache_delete( $usuario, 'user_meta' );
    $clases = animatek_clases_de( $usuario );
    $clase  = null;
    if ( 'reservar' === $accion ) {
        $minutos = animatek_agenda_minutos( $usuario );
        if ( in_array( $inicio, animatek_agenda_huecos( $minutos ), true ) ) {
            $clase             = array( 'fecha' => wp_date( 'Y-m-d\TH:i', $inicio, animatek_clases_zona() ), 'minutos' => $minutos, 'tema' => '', 'video' => '', 'enlace' => '' );
            $clases['lista'][] = $clase;
        }
    } else {
        foreach ( $clases['lista'] as $i => $c ) {
            if ( animatek_clase_inicio( $c )->getTimestamp() === $inicio && animatek_clase_anulable( $c ) ) {
                $clase = $c;
                unset( $clases['lista'][ $i ] );
                break;
            }
        }
    }
    if ( $clase ) {
        update_user_meta( $usuario, 'animatek_clases', wp_slash( array( 'horas' => $clases['horas'], 'lista' => array_values( $clases['lista'] ) ) ) );
    }
    $wpdb->query( "SELECT RELEASE_LOCK('animatek_agenda')" );
    if ( ! $clase ) {
        return new WP_Error( 'no', 'reservar' === $accion ? 'Ese hueco ya no está libre. Elige otro.' : 'Faltan menos de 24 horas: escríbeme y lo vemos.', array( 'status' => 409 ) );
    }
    animatek_agenda_avisar( $accion, $clase );
    return array( 'ok' => true );
}

/** Aviso a los dos, y la ficha en «Citas y mensajes» por si el correo falla. */
function animatek_agenda_avisar( string $accion, array $clase ): void {
    $alumno  = wp_get_current_user();
    $reserva = 'reservar' === $accion;
    $inicio  = animatek_clase_inicio( $clase );
    $cuando  = wp_date( 'l j \d\e F \d\e Y, H:i', $inicio->getTimestamp(), animatek_clases_zona() ) . ' (hora de España)';
    $enlace  = animatek_clase_enlace( $clase );
    $titulo  = ( $reserva ? 'Clase reservada: ' : 'Clase anulada: ' ) . $alumno->display_name;
    $ficha   = "Alumno: {$alumno->display_name}\nCorreo: {$alumno->user_email}\nClase: $cuando\nDuración: {$clase['minutos']} minutos\n";
    $utc     = static fn( int $t ): string => gmdate( 'Ymd\THis\Z', $t );
    $google  = static fn( string $texto ): string => 'https://calendar.google.com/calendar/render?' . http_build_query( array(
        'action'   => 'TEMPLATE',
        'text'     => $texto,
        'dates'    => $utc( $inicio->getTimestamp() ) . '/' . $utc( $inicio->getTimestamp() + 60 * $clase['minutos'] ),
        'location' => $enlace,
    ) );

    $id    = wp_insert_post( wp_slash( array(
        'post_type'    => 'animatek_cita',
        'post_status'  => 'pending',
        'post_title'   => $titulo,
        'post_content' => esc_html( $ficha ),
        'meta_input'   => array( '_cita_correo' => $alumno->user_email, '_cita_cuando' => $cuando ),
    ) ) );
    $aviso = wp_mail(
        animatek_cita_destino(),
        $titulo,
        $ficha . ( $reserva ? "\nAñadir a tu calendario:\n" . $google( 'Clase con ' . $alumno->display_name ) . "\n" : "\nLas horas vuelven a su bono. Si la apuntaste en tu calendario, bórrala de ahí: hasta entonces ese hueco no se ofrece.\n" ) . "\nSus clases: " . animatek_clases_ficha_url( $alumno->ID ),
        array( 'From: ' . ANIMATEK_CITA_REMITE, 'Reply-To: ' . $alumno->user_email )
    );
    if ( $id ) {
        update_post_meta( $id, '_cita_aviso', $aviso ? 'si' : 'no' );
    }
    $pagina = animatek_get_student_dashboard_url();
    wp_mail(
        $alumno->user_email,
        $reserva ? 'Tu clase está reservada' : 'Tu clase está anulada',
        "¡Hola!\n\n" . ( $reserva
            ? "Tu clase está reservada para el $cuando.\n\n" . ( $enlace ? "Entra por aquí a esa hora:\n$enlace\n\n" : '' ) . "Añadir a tu calendario:\n" . $google( 'Clase con Javi de Animatek' ) . "\n\nSi no puedes, anúlala con 24 horas de antelación desde tu cuenta y elige otro día:\n"
            : "He anulado tu clase del $cuando. Las horas vuelven a tu bono y puedes elegir otro día cuando quieras:\n" ) . trailingslashit( $pagina ) . "clases/\n\nJavi · Animatek\n",
        array( 'From: ' . ANIMATEK_CITA_REMITE, 'Reply-To: ' . animatek_cita_destino() )
    );
}

/* === Horario de clases, en WordPress === */

add_action( 'admin_menu', static function () {
    add_submenu_page( 'edit.php?post_type=animatek_cita', 'Horario de clases', 'Horario de clases', ANIMATEK_CITA_PERMISO, 'animatek-agenda', 'animatek_agenda_pagina' );
} );

function animatek_agenda_pagina(): void {
    $agenda = animatek_agenda();
    $dias   = array( 1 => 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo' );
    ?>
    <div class="wrap">
        <h1>Horario de clases</h1>
        <?php if ( isset( $_GET['guardado'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?><div class="notice notice-success"><p>Horario guardado.</p></div><?php endif; ?>
        <p>Los alumnos con horas de bono eligen aquí día y hora, de hora en hora. Se pueden reservar desde mañana y hasta dentro de <?php echo (int) ANIMATEK_AGENDA_SEMANAS; ?> semanas. Hora de España.</p>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="animatek_agenda">
            <?php wp_nonce_field( 'animatek_agenda' ); ?>
            <table class="form-table" role="presentation">
                <?php foreach ( $dias as $n => $dia ) : ?>
                    <tr><th scope="row"><?php echo esc_html( $dia ); ?></th><td>
                        <?php foreach ( array( 0, 1 ) as $i ) : $tramo = $agenda['semana'][ $n ][ $i ] ?? array( '', '' ); ?>
                            <?php echo $i ? '&nbsp;&nbsp; y &nbsp;&nbsp;' : ''; ?><input type="time" name="semana[<?php echo (int) $n; ?>][<?php echo (int) $i; ?>][0]" value="<?php echo esc_attr( $tramo[0] ); ?>" aria-label="<?php echo esc_attr( "$dia, desde" ); ?>"> a <input type="time" name="semana[<?php echo (int) $n; ?>][<?php echo (int) $i; ?>][1]" value="<?php echo esc_attr( $tramo[1] ); ?>" aria-label="<?php echo esc_attr( "$dia, hasta" ); ?>">
                        <?php endforeach; ?>
                    </td></tr>
                <?php endforeach; ?>
                <tr><th scope="row"><label for="atk-cerrado">Días que no das clase</label></th><td><textarea id="atk-cerrado" name="cerrado" rows="5" cols="40" placeholder="06/01/2027&#10;01/08/2027 - 31/08/2027"><?php echo esc_textarea( $agenda['cerrado'] ); ?></textarea><p class="description">Uno por línea. Para unas vacaciones, las dos fechas con un guion.</p></td></tr>
                <tr><th scope="row"><label for="atk-zoom">Tu enlace de Zoom</label></th><td><input type="url" id="atk-zoom" name="zoom" class="large-text" value="<?php echo esc_attr( $agenda['zoom'] ); ?>" placeholder="https://zoom.us/j/…"><p class="description">Sale en todas las próximas clases. Si una lleva otro, ponlo en la ficha del alumno.</p></td></tr>
                <tr><th scope="row"><label for="atk-calendarios">Tu Google Calendar</label></th><td>
                    <textarea id="atk-calendarios" name="calendarios" rows="3" class="large-text code" spellcheck="false" autocomplete="off" placeholder="https://calendar.google.com/calendar/ical/…/basic.ics"><?php echo esc_textarea( $agenda['calendarios'] ); ?></textarea>
                    <?php animatek_agenda_estado( $agenda['calendarios'] ); ?>
                    <p class="description">Lo que tengas ahí como «No disponible» deja de ofrecerse. Una dirección por línea, una por calendario.<br>En Google Calendar, en el ordenador: Configuración → el calendario, a la izquierda → Integrar el calendario → <strong>Dirección secreta en formato iCal</strong>. Quien la tenga puede leer tu calendario: no la compartas.</p>
                </td></tr>
            </table>
            <?php submit_button( 'Guardar horario' ); ?>
        </form>
    </div>
    <?php
}

/** Si cada calendario se lee bien, cuándo fue la última vez y cuántos ratos ocupa. */
function animatek_agenda_estado( string $texto ): void {
    $urls = animatek_calendario_direcciones( $texto );
    $mal  = count( array_filter( array_map( 'trim', preg_split( '/\R/', $texto ) ) ) ) - count( $urls );
    if ( $mal > 0 ) {
        echo '<p><strong>⚠ Líneas que no se usan, por no ser una dirección iCal de Google o estar repetidas: ' . (int) $mal . '.</strong></p>';
    }
    animatek_calendario_ocupado();
    $estado = (array) get_option( 'animatek_calendario', array() );
    foreach ( $urls as $i => $url ) {
        $c     = $estado[ md5( $url ) ] ?? array( 'leido' => 0, 'error' => 'Sin leer', 'ratos' => array() );
        $leido = $c['leido'] ? 'Última lectura: ' . wp_date( 'j \d\e F, H:i', $c['leido'], animatek_clases_zona() ) . '.' : 'No se ha podido leer nunca.';
        $nota  = $c['error']
            ? '⚠ ' . $c['error'] . '. ' . $leido . ( $c['leido'] > time() - DAY_IN_SECONDS ? ' Se usa esa copia.' : ' Mientras siga así, no se ofrece ningún hueco.' )
            : '✓ Conectado. ' . $leido . ' ' . count( $c['ratos'] ) . ' ratos ocupados en las próximas semanas.';
        echo '<p><strong>Calendario ' . (int) ( $i + 1 ) . ':</strong> ' . esc_html( $nota ) . '</p>';
    }
}

add_action( 'admin_post_animatek_agenda', static function () {
    check_admin_referer( 'animatek_agenda' );
    if ( ! current_user_can( ANIMATEK_CITA_PERMISO ) ) {
        wp_die( 'No tienes permiso.' );
    }
    $hora   = static fn( $h ): bool => is_string( $h ) && preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $h );
    $semana = array();
    foreach ( (array) wp_unslash( $_POST['semana'] ?? array() ) as $n => $tramos ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
        foreach ( (array) $tramos as $t ) {
            if ( (int) $n >= 1 && (int) $n <= 7 && $hora( $t[0] ?? '' ) && $hora( $t[1] ?? '' ) && $t[0] < $t[1] ) {
                $semana[ (int) $n ][] = array( $t[0], $t[1] );
            }
        }
    }
    update_option( 'animatek_agenda', array(
        'zoom'    => esc_url_raw( trim( wp_unslash( $_POST['zoom'] ?? '' ) ), array( 'https' ) ),
        'semana'  => $semana,
        'cerrado' => sanitize_textarea_field( wp_unslash( $_POST['cerrado'] ?? '' ) ),
        // sanitize_textarea_field() se come los %40 de estas direcciones.
        'calendarios' => implode( "\n", array_map( static fn( $l ) => esc_url_raw( trim( $l ) ), array_filter( preg_split( '/\R/', (string) wp_unslash( $_POST['calendarios'] ?? '' ) ), 'trim' ) ) ), // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
    ), false );
    delete_option( 'animatek_calendario' ); // Se vuelve a leer al abrir la página.
    wp_safe_redirect( admin_url( 'edit.php?post_type=animatek_cita&page=animatek-agenda&guardado=1' ) );
    exit;
} );
