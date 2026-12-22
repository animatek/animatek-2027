<?php
/**
 * Testimonios de alumnos (inc/animatek-testimonios.php).
 *
 * @var array $args 'sin' => nombres que no salen, porque la página ya los destaca aparte.
 */
defined( 'ABSPATH' ) || exit;

$atk_sin   = $args['sin'] ?? [];
$atk_citas = array_values( array_filter( require get_theme_file_path( 'inc/animatek-testimonios.php' ), static fn( $c ) => ! in_array( $c['name'], $atk_sin, true ) ) );

// Con número impar, el primero va en grande con su retrato y el resto en dos columnas: así no queda uno suelto.
$atk_retrato = 'images/alumnos/' . sanitize_title( $atk_citas[0]['name'] ?? '' ) . '.webp';
$atk_grande  = count( $atk_citas ) % 2 && is_file( get_theme_file_path( $atk_retrato ) ) ? array_shift( $atk_citas ) : null;
?>
<section class="atk-wrap atk-banda" aria-labelledby="alumnos">
    <div class="atk-cab">
        <h2 id="alumnos">Lo que dicen los alumnos</h2>
        <a class="atk-enlace" href="<?php echo esc_url( home_url( '/consulta-gratuita/' ) ); ?>">Consulta gratis de 15 min</a>
    </div>
    <?php if ( $atk_grande ) : ?>
    <div class="atk-voces">
        <figure class="atk-voces__grande">
            <img src="<?php echo esc_url( get_theme_file_uri( $atk_retrato ) ); ?>" alt="" width="600" height="600" loading="lazy">
            <figcaption><b><?php echo esc_html( $atk_grande['name'] ); ?></b><?php echo esc_html( $atk_grande['chip'] ); ?></figcaption>
            <blockquote><?php echo wp_kses( $atk_grande['quote'], [ 'strong' => [] ] ); ?></blockquote>
        </figure>
    <?php endif; ?>
    <div class="atk-citas atk-citas--fotos">
        <?php foreach ( $atk_citas as $atk_cita ) : ?>
            <figure>
                <figcaption>
                    <img src="<?php echo esc_url( $atk_cita['img'] ); ?>" alt="" width="56" height="56" loading="lazy">
                    <span><b><?php echo esc_html( $atk_cita['name'] ); ?></b><?php echo esc_html( $atk_cita['chip'] ); ?></span>
                </figcaption>
                <blockquote><?php echo wp_kses( $atk_cita['quote'], [ 'strong' => [] ] ); ?></blockquote>
            </figure>
        <?php endforeach; ?>
    </div>
    <?php echo $atk_grande ? '</div>' : ''; ?>
</section>
