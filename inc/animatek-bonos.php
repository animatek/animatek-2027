<?php
/**
 * Las horas de clase que se compran en la tienda se suman solas a la cuenta del alumno.
 *
 * SureCart avisa de la misma compra varias veces (al pagar, por webhook y al sincronizar clientes), así
 * que cada una se apunta por su número en animatek_bonos y solo cuenta la primera. Las horas van al
 * total de siempre, el de la ficha del alumno (animatek_clases, en inc/animatek-cuenta.php).
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

/** Producto de la tienda => horas de clase. */
const ANIMATEK_BONOS = array( 'clase-privada-1h' => 1, 'bono-clases-5h' => 5, 'bono-clases-10h' => 10 );

// Las compras anteriores a este momento se apuntaron a mano: si SureCart las repite, no se suman otra vez.
add_action( 'init', static fn() => get_option( 'animatek_bonos_desde' ) || add_option( 'animatek_bonos_desde', time() ) );

add_action( 'surecart/purchase_created', 'animatek_bono_comprado' );
add_action( 'surecart/purchase_invoked', 'animatek_bono_comprado' );
add_action( 'surecart/purchase_revoked', 'animatek_bono_retirado' );

/** Las horas que da una compra; 0 si no es de clases. */
function animatek_bono_horas( $compra ): int {
    $producto = (string) ( $compra->product_id ?? '' );
    if ( '' === $producto ) {
        return 0;
    }
    $ids = get_posts( array( 'post_type' => 'sc_product', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => 'sc_id', 'meta_value' => $producto ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
    return $ids ? ( ANIMATEK_BONOS[ get_post_field( 'post_name', $ids[0] ) ] ?? 0 ) * max( 1, (int) ( $compra->quantity ?? 1 ) ) : 0;
}

/** Cambia las clases de un alumno sin que se cruce una reserva, otra compra o la ficha. */
function animatek_clases_a_solas( int $usuario, callable $cambio ) {
    global $wpdb;
    $wpdb->get_var( "SELECT GET_LOCK('animatek_agenda', 10)" );
    wp_cache_delete( $usuario, 'user_meta' );
    try {
        return $cambio();
    } finally {
        $wpdb->query( "SELECT RELEASE_LOCK('animatek_agenda')" );
    }
}

function animatek_bono_comprado( $compra ): void {
    $horas = ! empty( $compra->id ) && empty( $compra->revoked ) ? animatek_bono_horas( $compra ) : 0;
    if ( ! $horas || (int) ( $compra->created_at ?? time() ) < (int) get_option( 'animatek_bonos_desde' ) ) {
        return;
    }
    $usuario = $compra->getWPUser();
    if ( $usuario ) {
        animatek_bono_sumar( $usuario->ID, $compra->id, $horas );
        return;
    }
    // Compró con el correo de una cuenta que ya existe y sin entrar en ella: espera a que se enlacen.
    $sueltos                = (array) get_option( 'animatek_bonos_sueltos', array() );
    $sueltos[ $compra->id ] = array( 'cliente' => (string) $compra->customer_id, 'horas' => $horas, 'fecha' => wp_date( 'Y-m-d', null, animatek_clases_zona() ) );
    update_option( 'animatek_bonos_sueltos', $sueltos, false );
}

function animatek_bono_sumar( int $usuario, string $compra, int $horas ): void {
    $nuevo = animatek_clases_a_solas( $usuario, static function () use ( $usuario, $compra, $horas ) {
        $bonos = (array) ( get_user_meta( $usuario, 'animatek_bonos', true ) ?: array() );
        if ( ! empty( $bonos[ $compra ]['vale'] ) ) {
            return false;
        }
        $bonos[ $compra ] = array( 'horas' => $horas, 'fecha' => $bonos[ $compra ]['fecha'] ?? wp_date( 'Y-m-d', null, animatek_clases_zona() ), 'vale' => true );
        update_user_meta( $usuario, 'animatek_bonos', $bonos );
        animatek_clases_sumar_horas( $usuario, $horas );
        return true;
    } );
    animatek_bono_olvidar( $compra );
    $alumno = $nuevo ? get_userdata( $usuario ) : null;
    if ( $alumno ) {
        wp_mail(
            $alumno->user_email,
            'Ya puedes reservar tus clases',
            "¡Hola!\n\nYa tienes " . animatek_clases_horas( $horas ) . " de clase en tu cuenta. Elige día y hora en el calendario:\n" . trailingslashit( animatek_get_student_dashboard_url() ) . "clases/\n\nSi ninguna hora te va bien, contesta a este correo y buscamos otra.\n\nJavi · Animatek\n",
            array( 'From: ' . ANIMATEK_CITA_REMITE, 'Reply-To: ' . animatek_cita_destino() )
        );
    }
}

/** Dinero devuelto y acceso retirado en SureCart: las horas de esa compra se quitan. */
function animatek_bono_retirado( $compra ): void {
    if ( empty( $compra->id ) ) {
        return;
    }
    animatek_bono_olvidar( $compra->id );
    $usuario = $compra->getWPUser();
    if ( ! $usuario ) {
        return;
    }
    $horas = animatek_clases_a_solas( $usuario->ID, static function () use ( $usuario, $compra ) {
        $bonos = (array) ( get_user_meta( $usuario->ID, 'animatek_bonos', true ) ?: array() );
        if ( empty( $bonos[ $compra->id ]['vale'] ) ) {
            return 0;
        }
        $bonos[ $compra->id ]['vale'] = false;
        update_user_meta( $usuario->ID, 'animatek_bonos', $bonos );
        animatek_clases_sumar_horas( $usuario->ID, -$bonos[ $compra->id ]['horas'] );
        return $bonos[ $compra->id ]['horas'];
    } );
    // Las clases ya reservadas no se borran solas: puede que esa clase se dé igual.
    $clases   = animatek_clases_de( $usuario->ID );
    $porvenir = count( array_filter( $clases['lista'], 'animatek_clase_pendiente' ) );
    if ( $horas && $porvenir && array_sum( array_column( $clases['lista'], 'minutos' ) ) > 60 * $clases['horas'] ) {
        wp_mail(
            animatek_cita_destino(),
            'Bono retirado con clases reservadas: ' . $usuario->display_name,
            "He quitado " . animatek_clases_horas( $horas ) . " del bono de {$usuario->display_name}, pero sigue teniendo clases apuntadas por dar: $porvenir.\n\nMira si hay que anularlas:\n" . animatek_clases_ficha_url( $usuario->ID ),
            array( 'From: ' . ANIMATEK_CITA_REMITE )
        );
    }
}

function animatek_clases_sumar_horas( int $usuario, int $horas ): void {
    $clases          = animatek_clases_de( $usuario );
    $clases['horas'] = max( 0, $clases['horas'] + $horas );
    update_user_meta( $usuario, 'animatek_clases', wp_slash( $clases ) );
}

function animatek_bono_olvidar( string $compra ): void {
    $sueltos = (array) get_option( 'animatek_bonos_sueltos', array() );
    if ( isset( $sueltos[ $compra ] ) ) {
        unset( $sueltos[ $compra ] );
        update_option( 'animatek_bonos_sueltos', $sueltos, false );
    }
}

// Al enlazarse el cliente de SureCart con su cuenta, se le suman los bonos que estaban esperando.
function animatek_bonos_al_enlazar( $meta, $usuario, $clave, $valor ): void {
    if ( 'sc_customer_ids' !== $clave ) {
        return;
    }
    foreach ( (array) get_option( 'animatek_bonos_sueltos', array() ) as $compra => $b ) {
        if ( in_array( $b['cliente'], (array) $valor, true ) ) {
            animatek_bono_sumar( (int) $usuario, (string) $compra, (int) $b['horas'] );
        }
    }
}
add_action( 'added_user_meta', 'animatek_bonos_al_enlazar', 10, 4 );
add_action( 'updated_user_meta', 'animatek_bonos_al_enlazar', 10, 4 );
