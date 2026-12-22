<?php
/** Lo que no tiene plantilla propia: archivos por fecha y entradas sueltas de otros tipos. */
get_header();
if ( is_singular() ) {
    while ( have_posts() ) {
        the_post();
        get_template_part( 'template-parts/content', 'single' );
    }
} else {
    animatek_archivo( wp_strip_all_tags( get_the_archive_title() ), get_the_archive_description(), 'No hay artículos aquí todavía.' );
}
get_footer();
