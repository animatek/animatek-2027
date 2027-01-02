<?php
/**
 * La barra negra de encima de la cabecera. Un solo mensaje: la oferta que haya y, sin oferta, los Labs.
 *
 * Para poner uno: rellenar $aviso. 'hasta' es el último día (AAAA-MM-DD) y al pasar se quita solo.
 * Con la sesión de administrador, cualquier página con ?ver-aviso enseña cómo queda.
 */
defined( 'ABSPATH' ) || exit;

$aviso = [
    'texto'  => '',
    'enlace' => '',
    'url'    => '',
    'hasta'  => '',
];

if ( isset( $_GET['ver-aviso'] ) && current_user_can( 'manage_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $aviso = [ 'texto' => 'Aquí va el texto de la oferta.', 'enlace' => 'Y aquí su enlace', 'url' => home_url( '/academia/' ), 'hasta' => '' ];
}
if ( ! $aviso['texto'] || ( $aviso['hasta'] && current_time( 'Y-m-d' ) > $aviso['hasta'] ) ) {
    $aviso = [ 'texto' => 'Labs gratis de VCV Rack, Bitwig y FM-1.', 'enlace' => 'Empieza hoy', 'url' => home_url( '/labs/' ), 'hasta' => '' ];
}
?>
<aside class="atk-aviso atk-aviso--barra" aria-label="Aviso">
    <p><?php echo esc_html( $aviso['texto'] ); ?><?php if ( $aviso['url'] ) : ?> <a href="<?php echo esc_url( $aviso['url'] ); ?>"><?php echo esc_html( $aviso['enlace'] ); ?></a><?php endif; ?></p>
</aside>
