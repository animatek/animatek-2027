<?php
/**
 * Peticiones de clase y de consulta gratuita. Sustituye a Simply Schedule Appointments.
 *
 * Quien pide dice cuándo le va bien; se le contesta con la hora. Cada petición se guarda
 * primero en WordPress (menú «Citas») y después se avisa por correo: si el correo falla, no se pierde.
 *
 * El remitente va fijo y es del propio dominio.
 */
defined( 'ABSPATH' ) || exit;

const ANIMATEK_CITA_REMITE = 'Javi de Animatek <javiermelgar@animatek.net>';

/** Quién ve las peticiones: administración y edición. */
const ANIMATEK_CITA_PERMISO = 'edit_others_posts';

function animatek_cita_opciones(): array {
    return [
        'tipo'   => [ 'consulta' => 'Consulta gratuita', 'clase' => 'Clase privada', 'devolucion' => 'Desistimiento', 'contacto' => 'Mensaje' ],
        'cuando' => [ 'manana' => 'Mañanas', 'tarde' => 'Tardes', 'noche' => 'Noches', 'sabado' => 'Sábados' ],
    ];
}

/** A quién se avisa: el correo de administración de WordPress, salvo que un filtro diga otra cosa. */
function animatek_cita_destino(): string {
    return (string) apply_filters( 'animatek_cita_destino', get_option( 'admin_email' ) );
}

add_action( 'init', static function () {
    $solo = ANIMATEK_CITA_PERMISO;
    register_post_type( 'animatek_cita', [
        'labels'          => [
            'name' => 'Citas', 'singular_name' => 'Cita', 'menu_name' => 'Citas y mensajes', 'all_items' => 'Todas las citas',
            'edit_item' => 'Petición de cita', 'not_found' => 'No hay ninguna petición.', 'search_items' => 'Buscar citas',
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_rest'    => false,
        'menu_icon'       => 'dashicons-calendar-alt',
        'menu_position'   => 26,
        'supports'        => [ 'title', 'editor' ],
        'map_meta_cap'    => false,
        'capabilities'    => [
            'edit_post' => $solo, 'read_post' => $solo, 'delete_post' => $solo, 'edit_posts' => $solo, 'delete_posts' => $solo,
            'edit_others_posts' => $solo, 'publish_posts' => $solo, 'read_private_posts' => $solo, 'create_posts' => 'do_not_allow',
        ],
    ] );
} );

add_action( 'rest_api_init', static function () {
    register_rest_route( 'animatek/v1', '/cita', [
        'methods'             => 'POST',
        'callback'            => 'animatek_cita_recibir',
        // Pública y sin nonce: la página va en caché (LiteSpeed y Cloudflare) y un nonce caducaría dentro.
        'permission_callback' => '__return_true',
    ] );
} );

function animatek_cita_recibir( WP_REST_Request $r ) {
    $opciones = animatek_cita_opciones();
    $texto    = static fn( string $c, int $max ): string => mb_substr( sanitize_text_field( is_scalar( $r[ $c ] ) ? (string) $r[ $c ] : '' ), 0, $max );
    $varias   = static fn( string $c ): array => array_values( array_intersect_key( $opciones[ $c ], array_flip( array_filter( (array) $r[ $c ], 'is_string' ) ) ) );

    $tipo    = in_array( $r['tipo'], [ 'clase', 'devolucion', 'contacto' ], true ) ? $r['tipo'] : 'consulta';
    $pedido  = $texto( 'pedido', 160 );
    $nombre  = $texto( 'nombre', 80 );
    // sanitize_email() «arregla» direcciones mal escritas y la respuesta iría a otra: esas se rechazan.
    $correo  = is_string( $r['correo'] ) ? trim( $r['correo'] ) : '';
    $correo  = sanitize_email( $correo ) === $correo ? $correo : '';
    $mensaje = is_string( $r['mensaje'] ) ? mb_substr( sanitize_textarea_field( $r['mensaje'] ), 0, 3000 ) : '';
    $cuando  = implode( ', ', $varias( 'cuando' ) ) ?: 'no indicado';

    // El campo trampa no se ve: solo lo rellenan los robots. Se les dice que sí y no se guarda nada.
    if ( '' !== $texto( 'web', 50 ) ) {
        return animatek_cita_responder( $r, $tipo, 200, 'Petición recibida.' );
    }

    $falta = array_filter( [
        '' === $nombre ? 'tu nombre' : '',
        is_email( $correo ) ? '' : 'un correo válido',
        'devolucion' === $tipo && '' === $pedido ? 'qué compraste' : '',
        'contacto' === $tipo && '' === $mensaje ? 'el mensaje' : '',
    ] );
    if ( $falta ) {
        return animatek_cita_responder( $r, $tipo, 400, 'Falta ' . wp_sprintf_l( '%l', $falta ) . '.' );
    }

    $clave  = 'atk_cita_' . md5( wp_salt() . strtolower( $correo ) );
    $global = 'atk_cita_hora';
    if ( (int) get_transient( $clave ) >= 3 || (int) get_transient( $global ) >= 30 ) {
        return animatek_cita_responder( $r, $tipo, 429, 'Ya he recibido varias peticiones. Si es urgente, escríbeme por correo.' );
    }
    set_transient( $clave, (int) get_transient( $clave ) + 1, HOUR_IN_SECONDS );
    set_transient( $global, (int) get_transient( $global ) + 1, HOUR_IN_SECONDS );

    // Es el justificante del cliente: hora de España, diga lo que diga el ajuste de WordPress.
    $fecha = wp_date( 'd/m/Y H:i', null, new DateTimeZone( 'Europe/Madrid' ) ) . ' (hora peninsular española)';
    $ficha = 'devolucion' === $tipo ? [
        'Nombre'     => $nombre,
        'Correo'     => $correo,
        'Compra'     => $pedido,
        'Presentado' => $fecha,
    ] : ( 'contacto' === $tipo ? [ 'Nombre' => $nombre, 'Correo' => $correo ] : [
        'Nombre'       => $nombre,
        'Correo'       => $correo,
        'Le va bien'   => $cuando,
        'Zona horaria' => $texto( 'zona', 60 ) ?: 'no indicada',
    ] );
    $cuerpo = '';
    foreach ( $ficha as $campo => $valor ) {
        $cuerpo .= "$campo: $valor\n";
    }
    $cuerpo .= "\n" . ( $mensaje ?: '(sin mensaje)' );

    $id = wp_insert_post( wp_slash( [
        'post_type'    => 'animatek_cita',
        'post_status'  => 'pending',
        'post_title'   => $opciones['tipo'][ $tipo ] . ': ' . $nombre,
        'post_content' => esc_html( $cuerpo ),
        'meta_input'   => [ '_cita_correo' => $correo, '_cita_cuando' => [ 'devolucion' => $pedido, 'contacto' => '' ][ $tipo ] ?? $cuando ],
    ] ) );

    $aviso = wp_mail(
        animatek_cita_destino(),
        $opciones['tipo'][ $tipo ] . ': ' . $nombre,
        $cuerpo . ( 'devolucion' === $tipo ? "\n\nTienes 14 días desde hoy para devolver el dinero, si le corresponde.\n" : ( 'contacto' === $tipo ? "\n\nResponde a este correo para contestarle.\n" : "\n\nResponde a este correo para proponerle la hora.\n" ) ) . ( $id ? 'Ficha: ' . admin_url( "post.php?post=$id&action=edit" ) : 'OJO: no se ha podido guardar en WordPress.' ),
        [ 'From: ' . ANIMATEK_CITA_REMITE, 'Reply-To: ' . $correo ]
    );
    if ( $id ) {
        update_post_meta( $id, '_cita_aviso', $aviso ? 'si' : 'no' );
    }
    if ( ! $id && ! $aviso ) {
        return animatek_cita_responder( $r, $tipo, 500, 'No se ha podido enviar. Escríbeme por correo, por favor.' );
    }

    // El acuse del desistimiento sí tiene que llevar el contenido, la fecha y la hora (art. 106 bis del
    // RDL 1/2007, desde el 25/01/2027). Los enlaces se quitan para que no sirva de altavoz.
    if ( 'devolucion' === $tipo ) {
        $limpio = static fn( string $t ): string => trim( preg_replace( '#(https?:|www\.)\S*|\S+\.\w{2,}/\S*#i', '', $t ) );
        $acuse  = wp_mail(
            $correo,
            'He recibido tu desistimiento',
            "¡Hola!\n\nHe recibido tu declaración de desistimiento. Guarda este correo como justificante.\n\nPresentada: $fecha\nNombre: {$limpio( $nombre )}\nCompra: {$limpio( $pedido )}\nCorreo: $correo\n\nLa reviso y te contesto por aquí. Si te corresponde la devolución, tendrás el dinero en un máximo de 14 días.\n\nSi no has sido tú, contesta a este correo.\n\nJavi · Animatek\n",
            [ 'From: ' . ANIMATEK_CITA_REMITE, 'Reply-To: ' . animatek_cita_destino() ]
        );
        if ( $id ) {
            update_post_meta( $id, '_cita_acuse', $acuse ? 'si' : 'no' );
        }
        return animatek_cita_responder( $r, $tipo, 200, 'Desistimiento recibido.' );
    }

    // Sin repetir nada de lo escrito: así el formulario no sirve para mandar mensajes a terceros.
    wp_mail(
        $correo,
        'contacto' === $tipo ? 'He recibido tu mensaje' : 'He recibido tu petición',
        "¡Hola!\n\nHe recibido tu " . ( [ 'clase' => 'petición de clase', 'contacto' => 'mensaje' ][ $tipo ] ?? 'petición de consulta gratuita' ) . ' en animatek.net. Te ' . ( 'contacto' === $tipo ? 'contesto en 24-48 horas.' : 'escribo en 24-48 horas con una hora concreta y el enlace.' ) . "\n\nSi no has sido tú, ignora este correo.\n\nJavi · Animatek\n",
        [ 'From: ' . ANIMATEK_CITA_REMITE, 'Reply-To: ' . animatek_cita_destino() ]
    );

    return animatek_cita_responder( $r, $tipo, 200, 'Petición recibida.' );
}

/** Con JavaScript, JSON. Sin él, vuelta a la página con el resultado en la URL. */
function animatek_cita_responder( WP_REST_Request $r, string $tipo, int $codigo, string $mensaje ): WP_REST_Response {
    if ( str_contains( (string) $r->get_header( 'accept' ), 'application/json' ) ) {
        return new WP_REST_Response( [ 'ok' => 200 === $codigo, 'mensaje' => $mensaje ], $codigo );
    }
    $pagina = home_url( [ 'clase' => '/reservar-clase/', 'devolucion' => '/reembolso_devoluciones/', 'contacto' => '/contacto/' ][ $tipo ] ?? '/consulta-gratuita/' );
    return new WP_REST_Response( null, 303, [ 'Location' => add_query_arg( 'cita', 200 === $codigo ? 'ok' : 'error', $pagina ) . '#cita' ] );
}

// ---- Escritorio: pendientes en el menú, columnas y «Marcar como atendida»

add_action( 'admin_menu', static function () {
    global $menu;
    $n = (int) ( wp_count_posts( 'animatek_cita' )->pending ?? 0 );
    foreach ( $n ? $menu : [] as $i => $m ) {
        if ( 'edit.php?post_type=animatek_cita' === $m[2] ) {
            $menu[ $i ][0] .= " <span class='awaiting-mod'>$n</span>"; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
        }
    }
}, 99 );

add_filter( 'manage_animatek_cita_posts_columns', static fn( $c ) => [ 'cb' => $c['cb'], 'title' => 'Petición', 'cuando' => 'Le va bien / compra', 'correo' => 'Correo', 'estado' => 'Estado', 'date' => 'Recibida' ] );

add_action( 'manage_animatek_cita_posts_custom_column', static function ( $columna, $id ) {
    if ( 'cuando' === $columna ) {
        echo esc_html( get_post_meta( $id, '_cita_cuando', true ) );
    } elseif ( 'correo' === $columna ) {
        $correo = get_post_meta( $id, '_cita_correo', true );
        printf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $correo ), esc_html( $correo ) );
    } elseif ( 'estado' === $columna ) {
        echo 'publish' === get_post_status( $id ) ? 'Atendida' : '<strong>Pendiente</strong>';
        echo 'no' === get_post_meta( $id, '_cita_aviso', true ) ? '<br>⚠ El aviso por correo falló' : '';
        echo 'no' === get_post_meta( $id, '_cita_acuse', true ) ? '<br>⚠ El acuse al cliente falló: mándaselo a mano' : '';
    }
}, 10, 2 );

add_filter( 'post_row_actions', static function ( $acciones, $post ) {
    if ( 'animatek_cita' !== $post->post_type || 'pending' !== $post->post_status ) {
        return $acciones;
    }
    $url = wp_nonce_url( admin_url( 'admin-post.php?action=animatek_cita_atendida&id=' . $post->ID ), 'cita-' . $post->ID );
    return [ 'atendida' => '<a href="' . esc_url( $url ) . '">Marcar como atendida</a>' ] + $acciones;
}, 10, 2 );

add_action( 'admin_post_animatek_cita_atendida', static function () {
    $id = absint( $_GET['id'] ?? 0 );
    check_admin_referer( 'cita-' . $id );
    if ( ! current_user_can( ANIMATEK_CITA_PERMISO ) || 'animatek_cita' !== get_post_type( $id ) ) {
        wp_die( 'No tienes permiso.' );
    }
    wp_update_post( [ 'ID' => $id, 'post_status' => 'publish' ] );
    wp_safe_redirect( admin_url( 'edit.php?post_type=animatek_cita' ) );
    exit;
} );
