<?php
/**
 * Mis compras (/panel-de-clientes/): pedidos y descargas de SureCart con la cabecera de la web.
 * El contenido y los permisos son suyos. Se carga desde inc/animatek-tienda.php.
 *
 * @package Animatek
 */

$atk_datos   = ( new \SureCart\Controllers\Web\DashboardController() )->getData();
$atk_nombres = [ 'dashboard' => 'Resumen', 'orders' => 'Pedidos', 'downloads' => 'Descargas', 'invoices' => 'Facturas', 'account' => 'Mis datos', 'billing' => 'Facturación' ];
$atk_menu    = array_intersect_key( array_merge( $atk_datos['navigation'], $atk_datos['account_navigation'] ), $atk_nombres );

get_header(); ?>
<div id="primary" class="atk-home atk-wrap atk-compras<?php echo is_user_logged_in() ? '' : ' atk-compras--fuera'; ?>">
    <div class="atk-compras__cab">
        <h1>Mis compras</h1>
        <?php if ( is_user_logged_in() ) : ?>
            <p><a class="atk-enlace" href="<?php echo esc_url( animatek_get_student_dashboard_url() ); ?>">Mis cursos</a> <a class="atk-enlace" href="<?php echo esc_url( home_url( '/reembolso_devoluciones/#desistir' ) ); ?>">Desistir de una compra</a> <a class="atk-enlace" href="<?php echo esc_url( $atk_datos['logout_link'] ); ?>">Salir</a></p>
        <?php else : ?>
            <p class="atk-hero__intro">Tus pedidos y tus descargas. Entra con el correo con el que compraste.</p>
        <?php endif; ?>
    </div>
    <?php if ( is_user_logged_in() ) : ?>
        <nav class="atk-compras__menu" aria-label="Mis compras">
            <?php foreach ( $atk_menu as $clave => $item ) : ?>
                <a href="<?php echo esc_url( $item['href'] ); ?>"<?php echo $item['active'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $atk_nombres[ $clave ] ); ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
    <div class="atk-compras__cuerpo"><?php while ( have_posts() ) { the_post(); the_content(); } ?></div>
</div>
<?php get_footer();
