<?php
/**
 * Template Name: UZZ VCV Rack (EN)
 *
 * UZZ para VCV Rack: la ficha del catálogo, en su dirección de siempre.
 */

get_header();

require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
animatek_vcv_ficha_render( 'uzz-vcv', 'en' );

get_footer();
