<?php
/**
 * Menú de la cabecera en escritorio: cada sección abre un panel (resources/js/cabecera.js).
 */
defined( 'ABSPATH' ) || exit;
?>
<nav id="primary-navigation" class="atk-menu" aria-label="<?php esc_attr_e( 'Principal', 'animatek' ); ?>">
    <ul class="atk-menu__lista">
        <?php foreach ( animatek_menu_principal() as $i => $seccion ) : ?>
            <?php $actual = animatek_menu_seccion_actual( $seccion ) ? ' es-actual' : ''; ?>
            <?php if ( empty( $seccion['grupos'] ) ) : ?>
                <li><a class="atk-menu__boton<?php echo esc_attr( $actual ); ?>" href="<?php echo esc_url( $seccion['url'] ); ?>"<?php echo $actual ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $seccion['titulo'] ); ?></a></li>
                <?php continue; ?>
            <?php endif; ?>
            <li data-panel>
                <button type="button" class="atk-menu__boton<?php echo esc_attr( $actual ); ?>" aria-expanded="false" aria-controls="atk-panel-<?php echo (int) $i; ?>"><?php echo esc_html( $seccion['titulo'] ); ?></button>
                <div class="atk-panel" id="atk-panel-<?php echo (int) $i; ?>">
                    <div class="atk-wrap atk-panel__grupos">
                        <?php foreach ( $seccion['grupos'] as $rotulo => $enlaces ) : ?>
                            <div>
                                <p class="atk-panel__rotulo"><?php echo esc_html( $rotulo ); ?></p>
                                <ul>
                                    <?php foreach ( $enlaces as [ $titulo, $url, $nota ] ) : ?>
                                        <li><a href="<?php echo esc_url( $url ); ?>"<?php echo animatek_menu_es_actual( $url ) ? ' aria-current="page"' : ''; ?>><b><?php echo esc_html( $titulo ); ?></b><span><?php echo esc_html( $nota ); ?></span></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="atk-panel__pie"><div class="atk-wrap"><a href="<?php echo esc_url( $seccion['url'] ); ?>"><?php echo esc_html( $seccion['todo'] ); ?> <span aria-hidden="true">→</span></a></div></div>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
