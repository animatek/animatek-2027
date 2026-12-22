<?php
/**
 * La tienda. SureCart cobra y manda en los precios: de aquí sacan el importe y el enlace de pago
 * la tienda, las fichas, Clases, los cursos (inc/animatek-cursos.php), NME y UZZ. Para cambiar un
 * precio se cambia en SureCart y ya está.
 *
 * Cada botón va directo a /pago/ con su producto. La barra lateral de SureCart solo aparece si se dejó
 * una compra a medias, para poder retomarla.
 *
 * @package Animatek
 */
defined( 'ABSPATH' ) || exit;

/** 29 € o 9,50 €, con espacio duro. */
function animatek_euros( float $n ): string {
    return number_format_i18n( $n, floor( $n ) === $n ? 0 : 2 ) . "\u{00A0}€";
}

/**
 * Los productos publicados en SureCart, por slug.
 *
 * @return array<string,array{id:int,nombre:string,texto:string,precio:float,antes:float,varios:bool,pago:string,url:string}>
 */
function animatek_productos(): array {
    static $productos = null;
    if ( null !== $productos ) {
        return $productos;
    }
    $productos = [];
    if ( ! post_type_exists( 'sc_product' ) || ! class_exists( '\SureCart' ) ) {
        return $productos;
    }
    $caja = \SureCart::pages()->url( 'checkout' );
    foreach ( get_posts( [ 'post_type' => 'sc_product', 'numberposts' => -1, 'post_status' => 'publish' ] ) as $p ) {
        $datos   = json_decode( (string) wp_json_encode( get_post_meta( $p->ID, 'product', true ) ), true );
        $precios = array_values( array_filter( $datos['prices']['data'] ?? [], static fn( $x ) => empty( $x['archived'] ) ) );
        if ( ! $precios ) {
            continue;
        }
        $x = $precios[0];
        $productos[ $p->post_name ] = [
            'id'     => $p->ID,
            'nombre' => trim( $p->post_title ),
            'texto'  => $p->post_excerpt,
            'precio' => $x['amount'] / 100,
            'antes'  => max( 0, (float) ( $x['scratch_amount'] ?? 0 ) / 100 ),
            // Con variantes o varios precios hay que elegir: la ficha la pinta SureCart.
            'varios' => count( $precios ) > 1 || ! empty( $datos['variants']['data'] ) || ! empty( $x['ad_hoc'] ),
            'pago'   => add_query_arg( [ 'line_items' => [ [ 'price_id' => $x['id'], 'quantity' => 1 ] ] ], $caja ),
            'url'    => get_permalink( $p ),
        ];
    }
    return $productos;
}

/** Un producto, o null si SureCart no está o ya no se vende. */
function animatek_producto( string $slug ): ?array {
    return animatek_productos()[ $slug ] ?? null;
}

/**
 * Cómo se enseña cada producto: dibujo, frase, lo que incluye y la página que lo cuenta entero.
 * Uno nuevo de SureCart que no esté aquí sale solo, al final, con su texto y su foto.
 */
function animatek_tienda_catalogo(): array {
    return [
        'cursos' => [
            'titulo'    => 'Cursos',
            'nota'      => 'A tu ritmo, con acceso de por vida.',
            'productos' => [
                'patch-lab-01-vcv-rack-basico' => [
                    'titulo'  => 'Pack VCV Rack',
                    'texto'   => 'VCV Rack desde cero y Patch Lab 01 juntos: primero entiendes cada módulo y después montas cinco patches enteros.',
                    'imagen'  => [ 'cursos/vcv-rack.svg', 'cursos/patch-lab.svg' ],
                    'incluye' => [ 'Los dos cursos completos', 'Los archivos .vcv de los cinco patches', 'Las plantillas de techno', 'Todo con VCV Rack gratuito' ],
                ],
                'introduccion-a-vcv-rack'      => [
                    'titulo'  => 'VCV Rack desde cero',
                    'texto'   => 'Qué hace cada módulo y por qué, construyendo una voz completa paso a paso.',
                    'imagen'  => [ 'cursos/vcv-rack.svg' ],
                    'mas'     => '/cursos/vcv-rack-desde-cero/',
                    'incluye' => [ '34 lecciones', 'Osciladores, filtros, VCA, envolventes y secuenciación', 'Para empezar sin saber nada', 'Todo con VCV Rack gratuito' ],
                ],
                'patch-lab-01'                 => [
                    'titulo'  => 'Patch Lab 01',
                    'texto'   => 'Cinco patches terminados, montados delante de ti cable a cable.',
                    'imagen'  => [ 'cursos/patch-lab.svg' ],
                    'mas'     => '/cursos/patch-lab-01/',
                    'incluye' => [ '2 h 07 min de vídeo', 'Los cinco archivos .vcv', 'Dos plantillas y siete selecciones de voz', 'La lista completa de módulos' ],
                ],
                'bitwig-desde-cero'            => [
                    'titulo'  => 'Bitwig desde CERO',
                    'texto'   => 'El DAW completo. Todavía se está grabando: entras a precio de fundador y recibes las lecciones según salen.',
                    'imagen'  => [ 'cursos/bitwig.svg' ],
                    'mas'     => '/curso-bitwig-studio/',
                    'incluye' => [ 'Pistas, clips y dispositivos', 'El flujo de trabajo oficial de Bitwig', 'Lecciones nuevas según se publican', 'Sin pagar la diferencia cuando suba' ],
                ],
            ],
        ],
        'clases' => [
            'titulo'    => 'Clases 1 a 1',
            'nota'      => 'Por videollamada y sobre tu proyecto. Al pagar me dices qué días te vienen bien y cerramos la hora.',
            'productos' => [
                'clase-privada-1h' => [ 'titulo' => 'Una hora', 'texto' => 'Para resolver una duda concreta o desbloquear un proyecto.', 'imagen' => [ 'empezar/clases.svg' ], 'mas' => '/clases-privadas/' ],
                'bono-clases-5h'   => [ 'titulo' => 'Programa de 5 horas', 'texto' => 'Montas tu sistema de trabajo en VCV Rack o Bitwig, con un plan entre sesiones.', 'imagen' => [ 'empezar/clases.svg' ], 'mas' => '/clases-privadas/' ],
                'bono-clases-10h'  => [ 'titulo' => 'Mentoría de 10 horas', 'texto' => 'De cero a un tema o un mini set terminado, con VCV Rack y Bitwig.', 'imagen' => [ 'empezar/clases.svg' ], 'mas' => '/clases-privadas/' ],
            ],
        ],
        'software' => [
            'titulo'    => 'Software',
            'nota'      => 'Herramientas propias. Lo descargas al pagar.',
            'productos' => [
                'animatek-nme'       => [
                    'titulo'  => 'Animatek NME',
                    'texto'   => 'El editor moderno para el Nord Modular G1. Instaladores para Windows, macOS y Linux.',
                    'imagen'  => [ 'software/nord-modular.svg' ],
                    'mas'     => '/animatek-nme/',
                    'incluye' => [ 'Instaladores para Windows, macOS y Linux', 'Actualizaciones incluidas', 'Edición de patches y bancos', 'Código abierto, también compilable gratis' ],
                ],
                'ultimate-ztep-zeq'  => [
                    'titulo'  => 'Ultimate Ztep Zeq',
                    'texto'   => 'El secuenciador por pasos para improvisar, en Max for Live para Ableton.',
                    'imagen'  => [ 'software/ableton-live.svg' ],
                    'mas'     => '/ultimate-ztep-zequencer/',
                    'incluye' => [ 'Dispositivo de Max for Live', 'Parámetros aleatorios para improvisar', 'Matriz de modulación para automatizar Ableton', 'Curso de UZZ gratis en la web' ],
                ],
            ],
        ],
    ];
}

/** Lo que se sabe de un producto: el catálogo encima de SureCart. */
function animatek_tienda_ficha( string $slug ): ?array {
    $p = animatek_producto( $slug );
    if ( ! $p ) {
        return null;
    }
    $c = [];
    foreach ( animatek_tienda_catalogo() as $grupo ) {
        $c = $grupo['productos'][ $slug ] ?? $c;
    }
    $foto = get_the_post_thumbnail_url( $p['id'], 'large' ) ?: get_theme_file_uri( 'images/empezar/concreto.svg' );
    return [
        'slug'     => $slug,
        'titulo'   => $c['titulo'] ?? $p['nombre'],
        'frase'    => $c['texto'] ?? wp_trim_words( wp_strip_all_tags( str_replace( '<', ' <', $p['texto'] ) ), 24 ),
        'imagenes' => isset( $c['imagen'] ) ? array_map( static fn( $i ) => get_theme_file_uri( "images/$i" ), $c['imagen'] ) : [ $foto ],
        'mas'      => isset( $c['mas'] ) ? home_url( $c['mas'] ) : $p['url'],
        'incluye'  => $c['incluye'] ?? [],
        'propia'   => (bool) $c,
    ] + $p;
}

function animatek_tienda_precio( array $f ): void {
    ?>
    <p class="atk-precio"><?php echo esc_html( animatek_euros( $f['precio'] ) ); ?><?php if ( $f['antes'] > $f['precio'] ) : ?> <s><span class="sr-only">Antes </span><?php echo esc_html( animatek_euros( $f['antes'] ) ); ?></s><?php endif; ?></p>
    <?php
}

function animatek_tienda_comprar( array $f, string $clase = '' ): void {
    ?>
    <a class="atk-boton <?php echo esc_attr( $clase ); ?>" href="<?php echo esc_url( $f['varios'] ? $f['url'] : $f['pago'] ); ?>"><?php echo $f['varios'] ? 'Elegir' : 'Comprar'; ?><span class="sr-only">: <?php echo esc_html( $f['titulo'] ); ?></span></a>
    <?php
}

function animatek_tienda_tarjeta( array $f, string $nivel = 'h3' ): void {
    $doble = count( $f['imagenes'] ) > 1;
    ?>
    <article class="atk-articulo<?php echo $doble ? ' atk-articulo--pack' : ''; ?>">
        <a class="atk-articulo__img" href="<?php echo esc_url( $f['mas'] ); ?>" tabindex="-1" aria-hidden="true">
            <?php foreach ( $f['imagenes'] as $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="" width="960" height="640" loading="lazy"><?php endforeach; ?>
        </a>
        <div class="atk-articulo__texto">
            <<?php echo $nivel; ?>><a href="<?php echo esc_url( $f['mas'] ); ?>"><?php echo esc_html( $f['titulo'] ); ?></a></<?php echo $nivel; ?>>
            <p><?php echo esc_html( $f['frase'] ); ?></p>
            <div class="atk-articulo__pie">
                <?php animatek_tienda_precio( $f ); ?>
                <?php animatek_tienda_comprar( $f ); ?>
            </div>
        </div>
    </article>
    <?php
}

function animatek_tienda_render(): void {
    $grupos  = animatek_tienda_catalogo();
    $puestos = array_merge( ...array_map( static fn( $g ) => array_keys( $g['productos'] ), array_values( $grupos ) ) );
    $sueltos = array_diff( array_keys( animatek_productos() ), $puestos );
    if ( $sueltos ) {
        $grupos['mas'] = [ 'titulo' => 'Más', 'nota' => '', 'productos' => array_fill_keys( $sueltos, [] ) ];
    }
    $grupos = array_filter( array_map( static function ( $g ) {
        $g['fichas'] = array_filter( array_map( 'animatek_tienda_ficha', array_keys( $g['productos'] ) ) );
        return $g;
    }, $grupos ), static fn( $g ) => (bool) $g['fichas'] );
    ?>
    <div id="primary" class="atk-home atk-tienda">
        <section class="atk-wrap atk-entrada atk-entrada--sola">
            <div>
                <h1><?php the_title(); ?></h1>
                <p class="atk-hero__intro">Cursos, clases y software para VCV Rack, Bitwig y el Nord Modular G1. Pago único, sin suscripciones.</p>
            </div>
        </section>

        <?php foreach ( $grupos as $id => $g ) : ?>
            <section class="atk-wrap atk-banda" id="<?php echo esc_attr( $id ); ?>" aria-labelledby="t-<?php echo esc_attr( $id ); ?>">
                <div class="atk-cab">
                    <h2 id="t-<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $g['titulo'] ); ?></h2>
                    <?php if ( $g['nota'] ) : ?><p><?php echo esc_html( $g['nota'] ); ?></p><?php endif; ?>
                </div>
                <?php if ( 'clases' === $id ) : ?>
                    <ul class="atk-tarifas">
                        <?php foreach ( $g['fichas'] as $f ) : ?>
                            <li>
                                <div><h3><?php echo esc_html( $f['titulo'] ); ?></h3><p><?php echo esc_html( $f['frase'] ); ?></p></div>
                                <?php animatek_tienda_precio( $f ); ?>
                                <?php animatek_tienda_comprar( $f, 'atk-boton--linea' ); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="atk-tarifas__pie"><a class="atk-enlace" href="<?php echo esc_url( home_url( '/clases-privadas/' ) ); ?>">Qué incluye cada plan</a> <a class="atk-enlace" href="<?php echo esc_url( home_url( '/consulta-gratuita/' ) ); ?>">Consulta gratis de 15 min</a></p>
                <?php else : ?>
                    <div class="atk-articulos"><?php foreach ( $g['fichas'] as $f ) { animatek_tienda_tarjeta( $f ); } ?></div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>

        <section class="atk-wrap atk-banda atk-cierre atk-cierre--dibujo">
            <div>
                <h2>¿Prefieres probar antes?</h2>
                <p>Los Labs, los samples y los patches son gratis.</p>
                <div class="atk-hero__acciones">
                    <a class="atk-boton" href="<?php echo esc_url( home_url( '/labs/' ) ); ?>">Ver los Labs</a>
                    <a class="atk-enlace" href="<?php echo esc_url( home_url( '/sample-packs/' ) ); ?>">Samples y patches</a>
                </div>
            </div>
            <img src="<?php echo esc_url( get_theme_file_uri( 'images/empezar/generativo.svg' ) ); ?>" alt="" width="960" height="640" loading="lazy">
        </section>
    </div>
    <?php
}

/** La ficha de un producto: dibujo, precio, un botón y lo que incluye. */
function animatek_tienda_ficha_render( array $f ): void {
    $texto = wp_kses_post( $f['texto'] );
    // SureCart guarda la descripción con el nombre repetido como título.
    $texto = (string) preg_replace( '#<h1[^>]*>.*?</h1>|<p>\s*</p>#s', '', $texto );
    $texto = str_replace( [ '&nbsp;', "\u{00A0}" ], ' ', $texto );
    $otros = array_slice( array_diff( [ 'introduccion-a-vcv-rack', 'patch-lab-01', 'animatek-nme', 'patch-lab-01-vcv-rack-basico' ], [ $f['slug'] ] ), 0, 3 );
    ?>
    <section class="atk-wrap atk-producto">
        <div class="atk-producto__img<?php echo count( $f['imagenes'] ) > 1 ? ' atk-producto__img--dos' : ''; ?>">
            <?php foreach ( $f['imagenes'] as $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="" width="960" height="640"><?php endforeach; ?>
        </div>
        <div>
            <h1><?php echo esc_html( $f['titulo'] ); ?></h1>
            <p class="atk-hero__intro"><?php echo esc_html( $f['frase'] ); ?></p>
            <?php animatek_tienda_precio( $f ); ?>
            <?php animatek_tienda_comprar( $f ); ?>
            <p class="atk-producto__nota">Pago único con tarjeta o PayPal.</p>
            <?php if ( $f['incluye'] ) : ?>
                <h2>Qué incluye</h2>
                <ul class="atk-producto__lista"><?php foreach ( $f['incluye'] as $i ) : ?><li><?php echo esc_html( $i ); ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
            <?php if ( $f['mas'] !== $f['url'] ) : ?><p><a class="atk-enlace" href="<?php echo esc_url( $f['mas'] ); ?>">Verlo con detalle</a></p><?php endif; ?>
        </div>
    </section>
    <?php if ( trim( wp_strip_all_tags( $texto ) ) ) : ?>
        <section class="atk-wrap atk-banda atk-dos">
            <div><h2>De qué va</h2></div>
            <div class="atk-producto__texto"><?php echo $texto; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses_post() arriba. ?></div>
        </section>
    <?php endif; ?>
    <section class="atk-wrap atk-banda" aria-labelledby="otros">
        <div class="atk-cab"><h2 id="otros">También en la tienda</h2><a class="atk-enlace" href="<?php echo esc_url( home_url( '/tienda/' ) ); ?>">Ver todo</a></div>
        <div class="atk-articulos"><?php foreach ( array_filter( array_map( 'animatek_tienda_ficha', $otros ) ) as $o ) { $o['imagenes'] = array_slice( $o['imagenes'], -1 ); animatek_tienda_tarjeta( $o ); } ?></div>
    </section>
    <?php
}

/* === /pago/: con la marca, sin menú que distraiga y con el formulario de SureCart dentro === */

function animatek_es_pago(): bool {
    static $es = null;
    if ( null === $es && did_action( 'wp' ) ) {
        $id = class_exists( '\SureCart' ) ? (int) \SureCart::pages()->getId( 'checkout' ) : 0;
        $es = $id && is_page( $id );
    }
    return (bool) $es;
}

add_filter( 'template_include', static fn( $plantilla ) => animatek_es_pago() ? get_theme_file_path( 'template-parts/pago.php' ) : $plantilla, 99 );

/* === /panel-de-clientes/: pedidos y descargas === */

function animatek_es_compras(): bool {
    $id = class_exists( '\SureCart' ) ? (int) \SureCart::pages()->getId( 'dashboard' ) : 0;
    return $id && is_page( $id );
}

add_filter( 'body_class', static fn( $clases ) => animatek_es_compras() ? array_merge( $clases, [ 'atk-compras-pagina' ] ) : $clases );
add_filter( 'template_include', static fn( $plantilla ) => animatek_es_compras() ? get_theme_file_path( 'template-parts/compras.php' ) : $plantilla, 99 );

// Desde la cuenta se llega a las compras, tanto con el menú de alumno como con el de profesor.
add_filter( 'tutor_dashboard/nav_ui_items', static function ( $menu ) {
    if ( class_exists( '\SureCart' ) ) {
        $menu['compras'] = [ 'title' => 'Mis compras', 'icon' => 'bag', 'url' => \SureCart::pages()->url( 'dashboard' ) ];
    }
    return $menu;
}, 20 );

// Nueve productos digitales no necesitan lista de deseos («Guardar para más tarde»).
add_filter( 'pre_option_surecart_saved_items_enabled', static fn() => 0 );

add_filter( 'body_class', static fn( $clases ) => animatek_es_pago() ? array_merge( $clases, [ 'atk-pago' ] ) : $clases );

// Son productos digitales: se puede quitar una línea, pero no comprar tres del mismo.
add_filter( 'render_block_surecart/line-items', static fn( $html ) => str_replace( 'editable="1"', 'editable="false"', $html ) );

// Sin foto en SureCart, el resumen del pago enseña el dibujo del producto y no un cuadro gris.
add_filter( 'surecart/product-line-item-image/fallback_src', static function ( $src, $producto ) {
    foreach ( animatek_tienda_catalogo() as $grupo ) {
        if ( isset( $grupo['productos'][ $producto->slug ]['imagen'] ) ) {
            return get_theme_file_uri( 'images/tienda/' . basename( end( $grupo['productos'][ $producto->slug ]['imagen'] ), '.svg' ) . '.webp' ); // cuadradas: SureCart rellena de gris lo demás
        }
    }
    return $src;
}, 10, 2 );

// La barra lateral trae de serie dos textos en inglés escritos en el propio contenido.
add_filter( 'render_block', static fn( $html ) => str_contains( $html, 'Review My' ) || str_contains( $html, 'Taxes' )
    ? preg_replace( [ '/Review\s+My\s+Order/', '/Taxes\s+(&amp;|&#038;|&)\s+shipping\s+calculated\s+at\s+checkout/' ], [ 'Tu compra', 'Impuestos incluidos' ], $html )
    : $html );

// No se vende nada por suscripción: ese apartado vacío sobra en «Mis compras».
add_filter( 'render_block_surecart/customer-subscriptions', '__return_empty_string' );
