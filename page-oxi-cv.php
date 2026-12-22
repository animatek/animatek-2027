<?php
/**
 * Template Name: OXI-CV
 *
 * ONE (antes OXI-CV) y su expansor MULTI: la ficha del catálogo, en su dirección de siempre.
 */

get_header();

require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
animatek_vcv_ficha_render( 'oxi-cv', 'es' );

get_footer();
