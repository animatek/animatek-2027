<?php
/**
 * Portada. Los cursos salen de inc/animatek-cursos.php, los artículos del blog de
 * WordPress, el vídeo del canal (inc/animatek-videos.php) y las citas de
 * inc/animatek-testimonios.php: aquí no se escribe ningún precio ni ninguna fecha.
 */
require_once get_theme_file_path( 'inc/animatek-cursos.php' );
require_once get_theme_file_path( 'inc/animatek-videos.php' );

$atk_img    = static fn( string $f ): string => esc_url( get_theme_file_uri( 'images/portada/' . $f ) );
$atk_video  = animatek_ultimo_video();
$atk_posts  = get_posts( [ 'posts_per_page' => 3, 'ignore_sticky_posts' => true ] );
$atk_citas  = array_column( require get_theme_file_path( 'inc/animatek-testimonios.php' ), null, 'name' );

get_header();
?>
<div id="primary" class="atk-home">

    <section class="atk-wrap atk-hero" aria-labelledby="titular">
        <div>
            <p class="atk-rotulo">Síntesis y producción musical</p>
            <h1 id="titular">Diseña tu <em>propio sonido.</em></h1>
            <p class="atk-hero__intro">Soy Javi. Te enseño a crear música con Bitwig Studio y VCV Rack, cable a cable.</p>
            <div class="atk-hero__acciones">
                <a class="atk-boton" href="#labs">Empezar gratis <span aria-hidden="true">→</span></a>
                <a class="atk-enlace" href="<?php echo esc_url( home_url( '/academia/' ) ); ?>">Ver cursos</a>
            </div>
        </div>
        <div>
            <div class="atk-rack" data-audio="<?php echo esc_url( get_theme_file_uri( 'audio/' ) ); ?>" data-v="<?php echo (int) filemtime( get_theme_file_path( 'audio/rack.wasm' ) ) + (int) filemtime( get_theme_file_path( 'audio/rack-worklet.js' ) ); ?>">
                <img src="<?php echo $atk_img( 'rack.webp' ); ?>" width="840" height="594" fetchpriority="high" alt="Rack con los módulos ATEK303, ECLIPSE y FILTERTEK conectados">
            </div>
            <div class="atk-player">
                <button type="button" id="play" aria-label="Tocar el rack" aria-pressed="false"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 3.5v17L21 12z"/></svg></button>
                <canvas id="wave" aria-hidden="true"></canvas>
                <button type="button" id="otra">Otra línea</button>
                <button type="button" id="settings" aria-label="Ajustar el sonido" aria-controls="controls" aria-expanded="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 7h4m5 0h11M2 17h11m5 0h4"/><circle cx="8.5" cy="7" r="2.5"/><circle cx="15.5" cy="17" r="2.5"/></svg></button>
            </div>
            <div id="controls" hidden>
                <?php foreach ( [ 'cutoff' => 'Corte', 'reso' => 'Resonancia', 'envmod' => 'Envolvente', 'decay' => 'Caída', 'ft-cutoff' => 'Corte de FILTERTEK' ] as $atk_id => $atk_mando ) : ?>
                    <label><?php echo esc_html( $atk_mando ); ?> <input id="m-<?php echo esc_attr( $atk_id ); ?>" type="range" min="0" max="100"></label>
                <?php endforeach; ?>
                <label>Volumen <input id="vol" type="range" min="0" max="100" value="55"></label>
            </div>
            <p class="atk-rack__nota"><span>Gira los mandos del dibujo. </span>Suena el motor real de <a class="atk-enlace" href="<?php echo esc_url( home_url( '/software/vcv-rack/atek303/' ) ); ?>">ATEK303 para VCV Rack</a>.</p>
            <div role="status" id="status"></div>
        </div>
    </section>

    <section class="atk-wrap atk-banda" id="labs">
        <div class="atk-cab">
            <h2>Elige tu Lab</h2>
            <a class="atk-enlace" href="<?php echo esc_url( home_url( '/labs/' ) ); ?>">Guías gratis con tu email</a>
        </div>
        <?php get_template_part( 'template-parts/labs-filas' ); ?>
    </section>

    <?php if ( $atk_video || $atk_posts ) : ?>
    <section class="atk-wrap atk-banda" id="ultimo">
        <div class="atk-cab">
            <h2>Lo último</h2>
            <a class="atk-enlace" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Todo el blog</a>
        </div>
        <div class="atk-ultimo">
            <?php if ( $atk_video ) : ?>
                <a class="atk-video" href="<?php echo esc_url( $atk_video['url'] ); ?>" target="_blank" rel="noopener noreferrer">
                    <span class="atk-video__img"><img src="<?php echo esc_url( $atk_video['imagen'] ); ?>" srcset="<?php echo esc_attr( animatek_video_srcset( $atk_video['imagen'] ) ); ?>" sizes="(max-width: 781px) 92vw, 45vw" alt="" loading="lazy" width="1280" height="720"></span>
                    <h3><?php echo esc_html( $atk_video['titulo'] ); ?></h3>
                    <span class="atk-fecha">Vídeo en YouTube · <?php echo esc_html( date_i18n( 'j \d\e F', $atk_video['fecha'] ) ); ?></span>
                </a>
            <?php endif; ?>
            <div class="atk-posts">
                <?php foreach ( $atk_posts as $atk_post ) : $atk_foto = animatek_foto_webp( get_the_post_thumbnail( $atk_post, 'medium_large', [ 'alt' => '', 'loading' => 'lazy' ] ), (int) get_post_thumbnail_id( $atk_post ) ); ?>
                    <a href="<?php echo esc_url( get_permalink( $atk_post ) ); ?>"<?php echo $atk_foto ? '' : ' class="sin-foto"'; ?>>
                        <?php echo $atk_foto; ?>
                        <div><h3><?php echo esc_html( get_the_title( $atk_post ) ); ?></h3><span class="atk-fecha"><?php echo esc_html( get_the_date( 'j \d\e F', $atk_post ) ); ?></span></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="atk-wrap atk-banda atk-dos" id="recorrido">
        <div>
            <p class="atk-rotulo">Cursos online</p>
            <h2>Aprende conmigo.</h2>
            <p>Empieza por los fundamentos o abre uno de mis proyectos y desmonta el patch a tu ritmo.</p>
        </div>
        <div class="atk-cursos">
            <?php foreach ( animatek_cursos_por_clave( [ 'vcv-rack', 'patch-lab', 'bitwig', 'uzz' ] ) as $atk_n => $atk_curso ) : ?>
                <details<?php echo 0 === $atk_n ? ' open' : ''; ?>>
                    <summary><?php echo esc_html( $atk_curso['titulo'] ); ?> <b><?php echo esc_html( animatek_curso_precio( $atk_curso )['importe'] ); ?></b></summary>
                    <p><?php echo esc_html( $atk_curso['texto'] ); ?></p>
                    <div class="atk-cursos__pie">
                        <span><?php echo esc_html( implode( ' · ', $atk_curso['meta'] ) ); ?></span>
                        <a class="atk-enlace" href="<?php echo esc_url( $atk_curso['url'] ); ?>">Ver curso<span class="sr-only">: <?php echo esc_html( $atk_curso['titulo'] ); ?></span></a>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="atk-soft" id="software">
        <div class="atk-wrap atk-dos">
            <div>
                <p class="atk-rotulo">Software</p>
                <h2>Hecho por Animatek.</h2>
                <div class="atk-tabs" role="group" aria-label="Elige un instrumento">
                    <button type="button" aria-pressed="true" data-product="modular">VCV Rack</button>
                    <button type="button" aria-pressed="false" data-product="nord">Nord G1</button>
                    <button type="button" aria-pressed="false" data-product="acid">FM-1</button>
                    <button type="button" aria-pressed="false" data-product="live">Ableton Live</button>
                </div>
                <div id="modular"><p>Secuencia con ECLIPSE, genera un bajo con ATEK303 y dale forma con FILTERTEK.</p><a class="atk-enlace" href="<?php echo esc_url( home_url( '/software/vcv-rack/' ) ); ?>">Todos los módulos</a></div>
                <div id="nord" hidden><p>Edita patches en Animatek NME y tócalos en el Nord Modular G1 o con G1-Emu.</p><a class="atk-enlace" href="<?php echo esc_url( home_url( '/animatek-nme/' ) ); ?>">Ver el editor</a></div>
                <div id="acid" hidden><p>Programa una línea de bajo acid en el M-VAVE FM-1 con el firmware ATEK303.</p><a class="atk-enlace" href="<?php echo esc_url( home_url( '/atek303-fm1/' ) ); ?>">Explorar ATEK303</a></div>
                <div id="live" hidden><p>Improvisa secuencias de 16 pasos y modula los parámetros de Live con UZZ.</p><a class="atk-enlace" href="<?php echo esc_url( home_url( '/ultimate-ztep-zequencer/' ) ); ?>">UZZ para Max for Live</a></div>
                <a class="atk-boton" href="<?php echo esc_url( home_url( '/software/' ) ); ?>">Todo el software</a>
            </div>
            <div class="atk-vitrina" aria-hidden="true">
                <div class="atk-vitrina__rack" data-art="modular">
                    <?php foreach ( [ 'ATEK303SEQ' => 41.6667, 'ATEK303' => 25, 'Eclipse' => 16.6667, 'FilterTek' => 16.6667 ] as $atk_mod => $atk_ancho ) : ?>
                        <img src="<?php echo $atk_img( $atk_mod . '.webp' ); ?>" alt="" loading="lazy" style="width:<?php echo esc_attr( $atk_ancho ); ?>%">
                    <?php endforeach; ?>
                </div>
                <img src="<?php echo $atk_img( 'nme.webp' ); ?>" alt="" loading="lazy" data-art="nord" hidden>
                <img src="<?php echo $atk_img( 'fm1.webp' ); ?>" alt="" loading="lazy" data-art="acid" hidden>
                <img src="<?php echo $atk_img( 'uzz-live.webp' ); ?>" alt="" loading="lazy" data-art="live" hidden>
            </div>
        </div>
    </section>

    <section class="atk-wrap atk-banda atk-duo" style="border-top:0">
        <div>
            <p class="atk-rotulo">Clases 1 a 1</p>
            <h2>Trae tu proyecto.</h2>
            <p>¿Un patch que se te resiste o un tema que no consigues terminar? Lo escuchamos juntos y trabajamos sobre tu sesión.</p>
            <div class="atk-hero__acciones">
                <a class="atk-boton" href="<?php echo esc_url( home_url( '/clases-privadas/' ) ); ?>">Ver planes y precios</a>
                <a class="atk-enlace" href="<?php echo esc_url( home_url( '/consulta-gratuita/' ) ); ?>">Consulta gratis de 15 min</a>
            </div>
        </div>
        <div>
            <p class="atk-rotulo">Sobre mí</p>
            <h2>Soy Javi Melgar.</h2>
            <p>Llevo más de 25 años creando música electrónica. Soy Bitwig Certified Trainer y diseño módulos para VCV Rack.</p>
            <a class="atk-enlace" href="<?php echo esc_url( home_url( '/sobre-mi/' ) ); ?>">Conoce mi historia</a>
        </div>
    </section>

    <section class="atk-wrap atk-banda" id="alumnos">
        <div class="atk-cab">
            <h2>Lo que dicen los alumnos</h2>
            <a class="atk-enlace" href="<?php echo esc_url( home_url( '/clases-privadas/' ) ); ?>">Cómo son las clases</a>
        </div>
        <?php // Una frase literal de cada testimonio; enteros están en Clases. ?>
        <div class="atk-citas atk-citas--retrato">
            <?php foreach ( [
                'valver'         => [ 'Valver', 'Clases claras, bien estructuradas y muy prácticas.' ],
                'luis-castellon' => [ 'Luis Castellón', 'Desde la primera clase en remoto con Javi he estado haciendo música.' ],
                'jaime-nieto'    => [ 'Jaime Nieto', 'VCV Rack y Bitwig ya son herramientas de uso diario en mi estudio.' ],
            ] as $atk_foto => [ $atk_nombre, $atk_frase ] ) : ?>
                <figure>
                    <img src="<?php echo esc_url( get_theme_file_uri( "images/alumnos/$atk_foto.webp" ) ); ?>" alt="<?php echo esc_attr( $atk_nombre ); ?>" width="700" height="700" loading="lazy">
                    <div>
                        <blockquote>«<?php echo esc_html( $atk_frase ); ?>»</blockquote>
                        <figcaption><b><?php echo esc_html( $atk_nombre ); ?></b><?php echo esc_html( $atk_citas[ $atk_nombre ]['chip'] ); ?></figcaption>
                    </div>
                </figure>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="atk-wrap atk-banda atk-faq"><?php get_template_part( 'template-parts/block-faq' ); ?></div>
</div>
<?php
get_footer();
