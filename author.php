<?php
/**
 * The template for displaying author pages.
 *
 * @package Animatek
 */

get_header();

$author = get_queried_object();
$author_id = $author->ID;
$display_name = $author->display_name;
$first_name = get_the_author_meta('first_name', $author_id);
$last_name = get_the_author_meta('last_name', $author_id);
$description = get_the_author_meta('description', $author_id);
$website = get_the_author_meta('user_url', $author_id);
$avatar = get_avatar_url($author_id, ['size' => 200]);

// Title logic
$title = $display_name;
if ($first_name && $last_name) {
    $title = $first_name . ' ' . $last_name;
}
$nombre = $first_name ?: $display_name;
$cursos = function_exists( 'tutor' ) ? new WP_Query( [
    'post_type'      => tutor()->course_post_type,
    'post_status'    => 'publish',
    'author'         => $author_id,
    'posts_per_page' => -1,
] ) : null;
?>
<div id="primary" class="atk-home">
    <header class="atk-wrap atk-entrada atk-entrada--sola">
        <div class="atk-autor">
            <img src="<?php echo esc_url( $avatar ); ?>" alt="" width="160" height="160">
            <div>
                <h1><?php echo esc_html( $title ); ?></h1>
                <?php if ( $website ) : ?><p><a class="atk-enlace" href="<?php echo esc_url( $website ); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html( preg_replace( '#^https?://|/$#', '', $website ) ); ?></a></p><?php endif; ?>
            </div>
        </div>
        <?php if ( $description ) : ?><div class="atk-hero__intro atk-autor__bio"><?php echo wpautop( esc_html( $description ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><?php endif; ?>
    </header>

    <?php if ( $cursos && $cursos->have_posts() ) : ?>
        <section class="atk-wrap atk-banda">
            <h2 class="atk-listado__titulo">Cursos impartidos</h2>
            <div class="atk-tarjetas"><?php
            while ( $cursos->have_posts() ) {
                $cursos->the_post();
                animatek_tarjeta( wp_strip_all_tags( (string) tutor_utils()->get_course_price() ) ?: 'Gratis' );
            }
            wp_reset_postdata();
            ?></div>
        </section>
    <?php endif; ?>

    <section class="atk-wrap atk-banda">
        <h2 class="atk-listado__titulo">Artículos de <?php echo esc_html( $nombre ); ?></h2>
        <?php if ( have_posts() ) : ?>
            <div class="atk-tarjetas"><?php while ( have_posts() ) { the_post(); animatek_tarjeta( animatek_post_datos() ); } ?></div>
            <?php animatek_paginacion(); ?>
        <?php else : ?>
            <p>Aún no ha publicado artículos.</p>
        <?php endif; ?>
    </section>
</div>
<?php
get_footer();
