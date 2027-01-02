<?php
/**
 * El mismo menú en el móvil: un acordeón. Con el mismo «name», al abrir una sección se cierra la otra.
 */
defined( 'ABSPATH' ) || exit;
?>
<ul class="atk-movil">
    <?php foreach ( animatek_menu_principal() as $seccion ) : ?>
        <li>
            <?php if ( empty( $seccion['grupos'] ) ) : ?>
                <a class="atk-movil__titulo" href="<?php echo esc_url( $seccion['url'] ); ?>"><?php echo esc_html( $seccion['titulo'] ); ?></a>
            <?php else : ?>
                <details name="menu-movil">
                    <summary class="atk-movil__titulo"><?php echo esc_html( $seccion['titulo'] ); ?></summary>
                    <div class="atk-movil__grupos">
                        <?php foreach ( $seccion['grupos'] as $rotulo => $enlaces ) : ?>
                            <p><?php echo esc_html( $rotulo ); ?></p>
                            <ul>
                                <?php foreach ( $enlaces as [ $titulo, $url ] ) : ?>
                                    <li><a href="<?php echo esc_url( $url ); ?>"<?php echo animatek_menu_es_actual( $url ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $titulo ); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endforeach; ?>
                        <a class="atk-movil__todo" href="<?php echo esc_url( $seccion['url'] ); ?>"><?php echo esc_html( $seccion['todo'] ); ?> <span aria-hidden="true">→</span></a>
                    </div>
                </details>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
