<?php
/** El artículo: cabecera, imagen, texto, el cierre con las guías y los artículos vecinos. */
$minutos  = max( 1, (int) ceil( count( preg_split( '/\s+/u', trim( wp_strip_all_tags( get_the_content() ) ) ) ) / 220 ) );
$temas    = animatek_post_temas();
$etiquetas = get_the_tags() ?: [];
$vecinos  = array_filter( [ 'Artículo anterior' => get_previous_post(), 'Artículo siguiente' => get_next_post() ] );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'atk-home' ); ?>>
    <header class="atk-wrap atk-articulo__cab">
        <p class="atk-miga"><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a><?php foreach ( array_slice( $temas, 0, 1 ) as $tema ) : ?> › <a href="<?php echo esc_url( get_category_link( $tema ) ); ?>"><?php echo esc_html( $tema->name ); ?></a><?php endforeach; ?></p>
        <h1><?php echo wp_kses_post( animatek_titulo() ); ?></h1>
        <div class="atk-firma">
            <img src="https://animatek.net/wp-content/uploads/2025/04/Javier_Melgar_animatek.webp" alt="" width="48" height="48">
            <p><b><?php the_author(); ?></b><br><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j \d\e F \d\e Y' ) ); ?></time> · <?php echo (int) $minutos; ?> min de lectura</p>
        </div>
    </header>
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="atk-wrap atk-articulo__foto"><?php the_post_thumbnail( 'full', [ 'loading' => 'eager' ] ); ?></div>
    <?php endif; ?>

    <div class="atk-wrap">
        <div class="post-content atk-texto">
            <?php
            the_content();
            wp_link_pages( [ 'before' => '<nav class="atk-paginas" aria-label="Páginas del artículo">', 'after' => '</nav>' ] );
            ?>
        </div>
        <?php if ( $etiquetas ) : ?>
            <p class="atk-etiquetas"><?php foreach ( $etiquetas as $etiqueta ) : ?><a href="<?php echo esc_url( get_tag_link( $etiqueta ) ); ?>">#<?php echo esc_html( $etiqueta->name ); ?></a> <?php endforeach; ?></p>
        <?php endif; ?>
    </div>

    <?php animatek_oferta_render( animatek_oferta_tema( get_the_ID() ) ); ?>

    <?php if ( $vecinos ) : ?>
        <nav class="atk-wrap atk-vecinos" aria-label="Más artículos">
            <?php foreach ( $vecinos as $rotulo => $vecino ) : ?>
                <a href="<?php echo esc_url( get_permalink( $vecino ) ); ?>"><span class="atk-fecha"><?php echo esc_html( $rotulo ); ?></span><b><?php echo esc_html( get_the_title( $vecino ) ); ?></b></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>

    <?php get_template_part( 'template-parts/block-explora' ); ?>
</article>
