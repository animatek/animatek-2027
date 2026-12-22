<?php
/** Una categoría del glosario. Si falta este archivo, la pinta el plugin con su propia plantilla. */
$categoria = get_queried_object();
$fichas = get_posts( [
    'post_type'   => 'glosario',
    'numberposts' => -1,
    'orderby'     => 'title',
    'order'       => 'ASC',
    'tax_query'   => [ [ 'taxonomy' => 'glosario_categoria', 'terms' => $categoria->term_id ] ],
] );
get_header();
?>
<div id="primary" class="atk-home">
    <header class="atk-wrap atk-entrada atk-entrada--sola">
        <div>
            <p class="atk-miga"><a href="<?php echo esc_url( home_url( '/glosario/' ) ); ?>">Glosario</a></p>
            <h1><?php echo esc_html( $categoria->name ); ?></h1>
            <p class="atk-hero__intro"><?php echo esc_html( sprintf( _n( '%d término en esta categoría.', '%d términos en esta categoría.', count( $fichas ), 'animatek' ), count( $fichas ) ) ); ?></p>
        </div>
    </header>
    <section class="atk-wrap atk-listado" aria-label="Términos">
        <div class="atk-terminos"><?php foreach ( $fichas as $ficha ) { animatek_glosario_termino( animatek_glosario_de_post( $ficha, $categoria->slug ) ); } ?></div>
    </section>
</div>
<?php
if ( function_exists( 'agl_schema_conjunto' ) ) {
    echo agl_schema_conjunto( $fichas ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
get_footer();
