<?php
/**
 * /cursos/ y sus categorías. Sustituye a templates/archive-course.php de Tutor (4.2.4).
 *
 * Los cursos los da Tutor; el texto, la portada y el precio, inc/animatek-cursos.php si el curso
 * está ahí. Sin botones de carrito: se compra en la página del curso. Un curso nuevo que no esté
 * en el catálogo sale igual, con los datos de Tutor.
 */
defined( 'ABSPATH' ) || exit;
require_once get_theme_file_path( 'inc/animatek-cursos.php' );

$atk_catalogo = [];
foreach ( animatek_cursos() as $c ) {
    $atk_catalogo[ $c['slug'] ] = $c;
}
$atk_categorias = get_terms( [ 'taxonomy' => 'course-category', 'hide_empty' => true ] );
$atk_actual     = is_tax( 'course-category' ) ? get_queried_object() : null;

get_header();
?>
<div id="primary" class="atk-home">
    <section class="atk-wrap atk-entrada atk-entrada--sola">
        <div>
            <p class="atk-rotulo">Cursos online</p>
            <h1><?php echo esc_html( $atk_actual ? 'Cursos de ' . $atk_actual->name : 'Todos los cursos' ); ?></h1>
            <p class="atk-hero__intro">A tu ritmo y con acceso para siempre. ¿No sabes por cuál empezar? <a class="atk-enlace" href="<?php echo esc_url( home_url( '/academia/' ) ); ?>">Mira la ruta de los cursos de música electrónica</a>.</p>
            <?php if ( is_array( $atk_categorias ) && count( $atk_categorias ) > 1 ) : ?>
                <nav class="atk-hero__acciones" aria-label="Filtrar por programa">
                    <a class="atk-filtro" href="<?php echo esc_url( get_post_type_archive_link( 'courses' ) ); ?>"<?php echo $atk_actual ? '' : ' aria-current="page"'; ?>>Todos</a>
                    <?php foreach ( $atk_categorias as $t ) : ?>
                        <a class="atk-filtro" href="<?php echo esc_url( get_term_link( $t ) ); ?>"<?php echo $atk_actual && $atk_actual->term_id === $t->term_id ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $t->name ); ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </div>
    </section>

    <section class="atk-wrap atk-fichas" aria-label="Cursos">
        <?php if ( ! have_posts() ) : ?><p>Todavía no hay cursos aquí.</p><?php endif; ?>
        <?php
        while ( have_posts() ) :
            the_post();
            $c      = $atk_catalogo[ get_post_field( 'post_name' ) ] ?? null;
            $mio    = is_user_logged_in() && tutor_utils()->is_enrolled( get_the_ID() );
            $titulo = $c['titulo'] ?? get_the_title();
            $img    = $c['imagen'] ?? get_the_post_thumbnail_url( null, 'large' );
            $texto  = $c['texto'] ?? wp_strip_all_tags( get_post_field( 'post_excerpt' ) );
            $meta   = $c ? implode( ' · ', $c['meta'] ) : animatek_curso_datos( get_the_ID() );
            $url    = $mio ? get_permalink() : ( $c['url'] ?? get_permalink() );
            $precio = $c ? animatek_curso_precio( $c )['importe'] : '';
            ?>
            <article class="atk-ficha<?php echo $img ? '' : ' atk-ficha--sin'; ?>">
                <?php if ( $img ) : ?><a class="atk-ficha__img" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url( $img ); ?>" alt="" width="960" height="640" loading="lazy"></a><?php endif; ?>
                <div>
                    <h2><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $titulo ); ?></a></h2>
                    <?php if ( $c ) : ?><p class="atk-ficha__sub"><?php echo esc_html( $c['subtitulo'] ); ?></p><?php endif; ?>
                    <?php if ( $texto ) : ?><p><?php echo esc_html( $texto ); ?></p><?php endif; ?>
                    <?php if ( $meta ) : ?><p class="atk-fecha"><?php echo esc_html( $meta ); ?></p><?php endif; ?>
                </div>
                <div class="atk-ficha__compra">
                    <?php if ( $mio ) : ?>
                        <p class="atk-fecha">Ya lo tienes · <?php echo (int) tutor_utils()->get_course_completed_percent( get_the_ID() ); ?> % hecho</p>
                    <?php elseif ( $precio ) : ?>
                        <p class="atk-precio"><?php echo esc_html( $precio ); ?></p>
                    <?php endif; ?>
                    <a class="atk-boton" href="<?php echo esc_url( $url ); ?>">Ver el curso<span class="sr-only">: <?php echo esc_html( $titulo ); ?></span></a>
                </div>
            </article>
        <?php endwhile; ?>
        <?php the_posts_pagination( [ 'prev_text' => 'Anterior', 'next_text' => 'Siguiente' ] ); ?>
    </section>
</div>
<?php
get_footer();
