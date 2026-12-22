<?php
/** Artículos de una categoría. */
get_header();
animatek_archivo( single_cat_title( '', false ), category_description(), 'No hay artículos en esta categoría todavía.' );
get_footer();
