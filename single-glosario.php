<?php
/** Ficha de un término. Los datos salen del plugin Animatek Glosario; el diseño es de la web. */
get_header();

while ( have_posts() ) :
    the_post();
    $id       = get_the_ID();
    $lineas   = static fn( string $campo ): array => function_exists( 'agl_lineas' ) ? agl_lineas( get_post_meta( $id, $campo, true ) ) : [];
    $suyas    = get_the_terms( $id, 'glosario_categoria' );
    $suya     = $suyas && ! is_wp_error( $suyas ) ? $suyas[0] : null;
    $cat_slug = $suya->slug ?? 'audio';
    $cat_name = ( animatek_glosario()['categories'][ $cat_slug ] ?? animatek_glosario()['categories']['audio'] )['label'];
    $tipo     = get_post_meta( $id, 'agl_tipo', true );
    $marca    = get_post_meta( $id, 'agl_marca', true );
    $autor    = get_post_meta( $id, 'agl_autor', true );
    $oficial  = get_post_meta( $id, 'agl_url_library', true );
    $afiliado = get_post_meta( $id, 'agl_afiliado', true );
    $videos   = $lineas( 'agl_videos' );

    // La imagen destacada manda (software y marcas); si no hay, la captura de la library,
    // que solo tienen los módulos.
    $captura = has_post_thumbnail( $id )
        ? get_the_post_thumbnail_url( $id, 'large' )
        : ( function_exists( 'agl_captura' ) ? agl_captura( $id ) : '' );

    // El enlace de afiliado sustituye a la web oficial: son el mismo destino. En software la
    // web suele estar también en el campo oficial, y por eso se quitan los repetidos.
    $enlaces = array_unique( array_filter( [
        'Manual'      => get_post_meta( $id, 'agl_manual', true ),
        'Web oficial' => $afiliado ?: get_post_meta( $id, 'agl_web', true ),
        'library.vcvrack.com' === wp_parse_url( (string) $oficial, PHP_URL_HOST ) ? 'VCV Library' : 'Ficha oficial' => $oficial,
    ] ) );

    // Los módulos de una marca, para que su ficha no sea un callejón sin salida.
    $modulos = 'marca' === $tipo && function_exists( 'agl_modulos_de_marca' ) ? agl_modulos_de_marca( $id ) : [];

    $relacionados = get_posts( [
        'post_type'    => 'glosario',
        'post__not_in' => [ $id ],
        'numberposts'  => 6,
        'orderby'      => 'rand',
        'tax_query'    => [ [ 'taxonomy' => 'glosario_categoria', 'field' => 'slug', 'terms' => $cat_slug ] ],
    ] );
    ?>
    <article id="primary" class="atk-home">
        <div class="atk-wrap atk-ficha-termino<?php echo $captura ? ' con-captura' : ''; ?>">
            <div>
                <p class="atk-miga"><a href="<?php echo esc_url( home_url( '/glosario/' ) ); ?>">Glosario</a><?php if ( $suya ) : ?> › <a href="<?php echo esc_url( get_term_link( $suya ) ); ?>"><?php echo esc_html( $cat_name ); ?></a><?php endif; ?></p>
                <h1><?php the_title(); ?></h1>
                <?php $datos = array_filter( [ $marca, ...$lineas( 'agl_etiquetas' ) ] ); if ( $datos ) : ?>
                    <p class="atk-fecha"><?php echo esc_html( implode( ' · ', $datos ) ); ?></p>
                <?php endif; ?>
                <div class="atk-texto"><?php the_content(); ?></div>
                <?php if ( $autor || $enlaces ) : ?>
                    <p class="atk-ficha-termino__enlaces">
                        <?php if ( $autor ) : ?><span>Autor: <?php echo esc_html( $autor ); ?></span><?php endif; ?>
                        <?php foreach ( $enlaces as $rotulo => $url ) : ?>
                            <a class="atk-enlace" href="<?php echo esc_url( $url ); ?>" rel="<?php echo $afiliado && $url === $afiliado ? 'sponsored ' : ''; ?>nofollow noopener" target="_blank"><?php echo esc_html( $rotulo ); ?></a>
                        <?php endforeach; ?>
                    </p>
                <?php endif; ?>
            </div>
            <?php // Si la captura de la library está caída, se quita y el texto ocupa su sitio. ?>
            <?php if ( $captura ) : ?>
                <img src="<?php echo esc_url( $captura ); ?>" alt="<?php the_title_attribute(); ?>" onerror="this.parentNode.classList.remove('con-captura');this.remove()">
            <?php endif; ?>
        </div>

        <?php if ( $videos ) : ?>
            <section class="atk-wrap atk-banda">
                <h2 class="atk-listado__titulo">Dónde lo explico</h2>
                <div class="atk-tarjetas">
                    <?php foreach ( $videos as $video ) : $yt = function_exists( 'agl_video' ) ? agl_video( $video ) : []; ?>
                        <?php if ( $yt ) : ?>
                            <a class="atk-video" href="<?php echo esc_url( $yt['url'] ); ?>" rel="noopener" target="_blank">
                                <span class="atk-video__img"><img src="<?php echo esc_url( $yt['miniatura'] ); ?>" alt="" loading="lazy" onerror="this.remove()"></span>
                                <h3><?php echo esc_html( $yt['momento'] ? 'Lo explico en el ' . $yt['momento'] : 'Ver el vídeo' ); ?></h3>
                                <span class="atk-fecha"><?php echo $yt['momento'] ? 'Se abre en ese momento del vídeo' : 'En YouTube'; ?></span>
                            </a>
                        <?php else : ?>
                            <a class="atk-enlace" href="<?php echo esc_url( $video ); ?>" rel="noopener" target="_blank">Ver el vídeo</a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( $modulos ) : ?>
            <section class="atk-wrap atk-banda">
                <h2 class="atk-listado__titulo">Sus módulos en el glosario</h2>
                <div class="atk-terminos"><?php foreach ( $modulos as $modulo ) { animatek_glosario_termino( animatek_glosario_de_post( $modulo, 'vcvrack' ) ); } ?></div>
            </section>
        <?php endif; ?>

        <?php animatek_oferta_render( [ 'sintesis' => 'vcv', 'vcvrack' => 'vcv', 'bitwig' => 'bitwig', 'audio' => 'bitwig', 'mezcla' => 'bitwig' ][ $cat_slug ] ?? 'vcv' ); ?>

        <?php if ( $relacionados ) : ?>
            <section class="atk-wrap atk-banda">
                <div class="atk-cab">
                    <h2 class="atk-listado__titulo">Más de <?php echo esc_html( $cat_name ); ?></h2>
                    <a class="atk-enlace" href="<?php echo esc_url( home_url( '/glosario/' ) ); ?>">Todo el glosario</a>
                </div>
                <div class="atk-terminos"><?php foreach ( $relacionados as $otro ) { animatek_glosario_termino( animatek_glosario_de_post( $otro, $cat_slug ) ); } ?></div>
            </section>
        <?php endif; ?>
    </article>
    <?php
endwhile;

get_footer();
