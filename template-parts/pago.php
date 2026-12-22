<?php
/**
 * Página de pago (/pago/). El formulario es el de SureCart; aquí solo va lo de alrededor.
 * Se carga desde inc/animatek-tienda.php, sin tocar la plantilla que tenga puesta la página.
 *
 * @package Animatek
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="claro">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); do_action( 'surecart_template_blank_body_open' ); ?>
<header class="atk-wrap atk-pago__cab">
    <a class="atk-pago__marca" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'images/portada/Logotek2025azulwebp.webp' ) ); ?>" alt="" width="34" height="34"> Animatek</a>
    <a class="atk-enlace" href="<?php echo esc_url( home_url( '/tienda/' ) ); ?>">Volver a la tienda</a>
</header>
<main id="primary" class="atk-home atk-wrap">
    <h1>Finalizar compra</h1>
    <div class="atk-pago__vacio" data-pago-vacio hidden>
        <p>No hay nada que pagar todavía.</p>
        <a class="atk-boton" href="<?php echo esc_url( home_url( '/tienda/' ) ); ?>">Ir a la tienda</a>
    </div>
    <div class="atk-pago__form" data-pago>
        <?php while ( have_posts() ) { the_post(); the_content(); } ?>
    </div>
    <p class="atk-pago__pie">¿Alguna duda antes de pagar? <a class="atk-enlace" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Escríbeme</a></p>
</main>
<?php wp_footer(); ?>
</body>
</html>
