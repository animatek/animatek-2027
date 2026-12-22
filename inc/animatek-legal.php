<?php
/**
 * Páginas legales: textos en template-parts/legal/, con la dirección que ya tenían publicada.
 * El NIF y el domicilio se escriben en Ajustes → Generales: ni van en el código ni se dejan huecos a la vista.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

const ANIMATEK_LEGAL_CORREO = 'javiermelgar@animatek.net';

function animatek_legales(): array {
    return [
        'condiciones-y-contratacion' => [ 'archivo' => 'condiciones', 'titulo' => 'Condiciones de compra', 'corto' => 'Condiciones' ],
        'reembolso_devoluciones'     => [ 'archivo' => 'devoluciones', 'titulo' => 'Devoluciones', 'corto' => 'Devoluciones' ],
        'politica-privacidad'        => [ 'archivo' => 'privacidad', 'titulo' => 'Aviso legal, privacidad y cookies', 'corto' => 'Aviso legal, privacidad y cookies' ],
    ];
}

function animatek_legal_actual(): array {
    $slug = is_page() ? get_post_field( 'post_name', get_queried_object_id() ) : '';
    return animatek_legales()[ $slug ] ?? [];
}

add_filter( 'template_include', static fn( $plantilla ) => animatek_legal_actual() ? get_theme_file_path( 'template-parts/legal/pagina.php' ) : $plantilla, 99 );
add_filter( 'document_title_parts', static fn( $partes ) => animatek_legal_actual() ? array_merge( $partes, [ 'title' => animatek_legal_actual()['titulo'] ] ) : $partes );
add_filter( 'rank_math/frontend/title', static fn( $titulo ) => animatek_legal_actual() ? animatek_legal_actual()['titulo'] . ' · Animatek' : $titulo );

function animatek_legal_correo(): string {
    return '<a href="mailto:' . ANIMATEK_LEGAL_CORREO . '">' . ANIMATEK_LEGAL_CORREO . '</a>';
}

/** Quién responde de la web. Los datos sin rellenar no se pintan. */
function animatek_legal_titular(): string {
    $datos = array_filter( [
        'Titular'            => 'Javier García Melgar',
        'NIF'                => get_option( 'animatek_titular_nif' ),
        'Domicilio'          => get_option( 'animatek_titular_domicilio' ),
        'Actividad'          => 'formación en producción musical y síntesis, y venta de productos digitales',
    ] );
    $html = '';
    foreach ( $datos as $campo => $valor ) {
        $html .= '<li><strong>' . esc_html( $campo ) . ':</strong> ' . esc_html( $valor ) . '</li>';
    }
    return "<ul>$html<li><strong>Correo:</strong> " . animatek_legal_correo() . '</li></ul>';
}

add_action( 'admin_init', static function () {
    foreach ( [ 'animatek_titular_nif' => 'NIF (aviso legal)', 'animatek_titular_domicilio' => 'Domicilio (aviso legal)' ] as $opcion => $rotulo ) {
        register_setting( 'general', $opcion, [ 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ] );
        add_settings_field( $opcion, $rotulo, static function () use ( $opcion ) {
            printf( '<input name="%1$s" id="%1$s" type="text" class="regular-text" value="%2$s"><p class="description">Se publica en el aviso legal, las condiciones y la privacidad.</p>', esc_attr( $opcion ), esc_attr( get_option( $opcion ) ) );
        }, 'general', 'default', [ 'label_for' => $opcion ] );
    }
} );

/*
 * En el pago: sin este consentimiento expreso, quien compra un curso o una descarga conserva 14 días para
 * devolverlo aunque ya lo haya usado (art. 103.m del RDL 1/2007). Queda guardado en el pedido de SureCart.
 */
add_filter( 'render_block_surecart/submit', static function ( $html ) {
    return '<sc-checkbox class="atk-pago__acepto" name="acceso_inmediato" value="Acepta el acceso inmediato y que pierde el desistimiento del contenido digital" required>'
        . 'Quiero acceder ya a los cursos y descargas, y sé que así pierdo los 14 días para devolverlos.</sc-checkbox>'
        . '<p class="atk-pago__legal">Las clases que aún no hemos dado sí se pueden devolver. Al comprar aceptas las <a href="' . esc_url( home_url( '/condiciones-y-contratacion/' ) ) . '" target="_blank">condiciones</a> y la <a href="' . esc_url( home_url( '/politica-privacidad/#politica-de-privacidad' ) ) . '" target="_blank">privacidad</a>.</p>'
        . $html;
} );

// La ficha del curso no carga YouTube (ni sus cookies) hasta que alguien pulsa el vídeo. Se cambia el bloque
// entero: si queda dentro la caja de Plyr, Tutor intenta arrancar el reproductor sobre la portada.
add_filter( 'tutor_course/single/video', static function ( $html ) {
    if ( ! is_singular( 'courses' ) || ! preg_match( '#youtube(?:-nocookie)?\.com/embed/([\w-]{6,20})#', (string) $html, $m ) ) {
        return $html;
    }
    return sprintf(
        '<div class="atk-yt-marco"><button type="button" class="atk-yt" data-yt="%1$s" aria-label="Ver el vídeo del curso"><img src="https://i.ytimg.com/vi/%1$s/maxresdefault.jpg" alt="" width="1280" height="720"><span aria-hidden="true"></span></button></div>',
        esc_attr( $m[1] )
    );
} );

// Tutor pide la letra Inter a Google, que así ve la IP de cada alumno. La web ya la sirve ella misma.
add_action( 'wp_print_styles', static function () {
    if ( isset( wp_styles()->registered['tutor-google-fonts'] ) ) {
        wp_styles()->registered['tutor-google-fonts']->src = false;
    }
}, 99 );
