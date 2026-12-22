<?php
/** «Para ti si… / no es para ti si…», en las páginas de venta. $args: si, no, nota (HTML). */
defined( 'ABSPATH' ) || exit;
?>
<section class="atk-wrap atk-banda atk-duo atk-encaje">
    <div>
        <h2>Es para ti si…</h2>
        <ul class="atk-lista"><?php foreach ( $args['si'] as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul>
    </div>
    <div>
        <h2>No es para ti si…</h2>
        <ul class="atk-lista atk-lista--no"><?php foreach ( $args['no'] as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul>
        <?php if ( ! empty( $args['nota'] ) ) : ?><p><?php echo wp_kses_post( $args['nota'] ); ?></p><?php endif; ?>
    </div>
</section>
