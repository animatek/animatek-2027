<?php
/**
 * Theme footer template.
 *
 * @package Animatek
 */
?>
        </main>

        <?php do_action('tailpress_content_end'); ?>
    </div>

    <?php do_action('tailpress_content_after'); ?>

    <?php
    $atk_pie = [
        'Aprende' => [
            'Labs gratis'  => home_url('/labs/'),
            'Cursos de música electrónica' => home_url('/academia/'),
            'Clases 1 a 1' => home_url('/clases-privadas/'),
            'Glosario'     => home_url('/glosario/'),
            'Samples y patches' => home_url('/sample-packs/'),
            'Tienda' => home_url('/tienda/'),
        ],
        'Sígueme' => [
            'YouTube'   => 'https://www.youtube.com/@animatek',
            'Instagram' => 'https://www.instagram.com/animatek',
            'Discord'   => 'https://discord.com/invite/emUkHRrvtk',
            'Patreon'   => 'https://www.patreon.com/c/animatek',
            'GitHub'    => 'https://github.com/animatek',
            'Mastodon'  => 'https://social.bitwig.community/@animatek',
            'Matrix'    => 'https://matrix.to/#/#animatek-academy:matrix.org',
        ],
        'Ayuda y legal' => [
            'Contacto'                   => home_url('/contacto/'),
            'Privacidad y cookies'       => home_url('/politica-privacidad/'),
            'Condiciones de compra'      => home_url('/condiciones-y-contratacion/'),
            'Devoluciones'               => home_url('/reembolso_devoluciones/'),
            'Desistir de una compra'     => home_url('/reembolso_devoluciones/#desistir'),
        ],
    ];
    ?>
    <footer id="colophon" class="atk-pie">
        <div class="atk-wrap">
            <?php do_action('tailpress_footer'); ?>
            <div class="atk-pie__fila">
                <div class="atk-pie__marca">
                    <a class="atk-marca" href="<?php echo esc_url(home_url('/')); ?>">
                        <img src="<?php echo esc_url(get_theme_file_uri('images/portada/Logotek2025azulwebp.webp')); ?>" alt="" width="40" height="40">
                        <?php bloginfo('name'); ?>
                    </a>
                    <p>Síntesis y producción musical con Bitwig Studio y VCV Rack.</p>
                </div>
                <?php foreach ($atk_pie as $atk_titulo => $atk_enlaces) : ?>
                    <nav aria-label="<?php echo esc_attr($atk_titulo); ?>">
                        <h2><?php echo esc_html($atk_titulo); ?></h2>
                        <ul>
                            <?php foreach ($atk_enlaces as $atk_texto => $atk_url) : ?>
                                <li><a href="<?php echo esc_url($atk_url); ?>"<?php echo 'Sígueme' === $atk_titulo ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($atk_texto); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                <?php endforeach; ?>
            </div>
            <p class="atk-pie__fin">&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. Todos los derechos reservados.</p>
        </div>
    </footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
