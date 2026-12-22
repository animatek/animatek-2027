<?php
/** Tres puertas con su ilustración: los Labs o, si se pasan, otras ('puertas'). Datos en inc/animatek-labs.php. */
defined( 'ABSPATH' ) || exit;
require_once get_theme_file_path( 'inc/animatek-labs.php' );
?>
<div class="atk-labs">
    <?php foreach ( ( $args['puertas'] ?? animatek_labs() ) as $lab ) : ?>
        <a href="<?php echo esc_url( $lab['url'] ); ?>">
            <img src="<?php echo esc_url( $lab['image'] ); ?>" alt="" width="960" height="640" loading="lazy">
            <div><h3><?php echo esc_html( $lab['title'] ); ?></h3><?php echo esc_html( $lab['short'] ); ?></div>
        </a>
    <?php endforeach; ?>
</div>
