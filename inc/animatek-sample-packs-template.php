<?php
/**
 * Samples y patches: todas las descargas gratis en una página, /sample-packs/.
 *
 * Junta lo que antes eran cuatro: sample packs, Sound Pack 01, patches de VCV y ebook. Las tres
 * últimas direcciones redirigen (animatek_redirect_legacy_urls()). Los audios de escucha van en el
 * tema, en audio/; los ZIP están en S3 (bucket animatekcursos).
 *
 * @package Animatek
 */
defined( 'ABSPATH' ) || exit;

/** Lo que trae el Sound Pack 01. También lo pinta template-parts/block-sound-pack.php en los Labs. */
function animatek_sound_pack_contenido(): array {
    return [
        [ 'cantidad' => '38', 'tipo' => 'Drones', 'texto' => 'Texturas largas en C/D menor, para granular o samplear.' ],
        [ 'cantidad' => '9', 'tipo' => 'Bass loops', 'texto' => 'Graves listos para servir de base.' ],
        [ 'cantidad' => '5', 'tipo' => 'Kicks', 'texto' => 'Bombos con pegada que no ensucian la mezcla.' ],
        [ 'cantidad' => '6', 'tipo' => 'Stabs', 'texto' => 'Ataques melódicos para acentuar el track.' ],
        [ 'cantidad' => '2', 'tipo' => 'Hats loops', 'texto' => 'Ritmos de hi-hat para dar aire y movimiento.' ],
        [ 'cantidad' => '3', 'tipo' => 'Proyectos', 'texto' => 'Sesiones reales de Ableton: Nordmodular 01, Subs Julio 2020 y RackFArm.' ],
    ];
}

function animatek_sample_packs_render_page(): void {
    $zip    = 'https://animatekcursos.s3.us-east-2.amazonaws.com/Packs/positronicos-sample-pack.zip';
    $lab    = home_url( '/vcvrack-lab/#descargas' );
    $img    = static fn( string $f ): string => esc_url( get_theme_file_uri( 'images/' . $f ) );
    $audios = [
        'dawn'      => [ 'Dawn', 'Loop y drone' ],
        'ghost'     => [ 'Ghost', 'Drone' ],
        'aurora'    => [ 'Aurora', 'Loop' ],
        'law-spark' => [ 'Law Spark', 'Glitch' ],
    ];
    ?>
    <div id="primary" class="atk-home">
        <section class="atk-wrap atk-entrada atk-packs">
            <div>
                <h1>Samples y patches gratis</h1>
                <p class="atk-hero__intro">Sonidos sacados de directos y sesiones de verdad, y patches de VCV Rack para abrir y tocar.</p>
                <ul class="atk-packs__indice">
                    <li><a href="#positronicos"><b>POSITRONICOS</b> 65 WAV de un directo</a></li>
                    <li><a href="#sound-pack-01"><b>Sound Pack 01</b> Drones, bajos y bombos</a></li>
                    <li><a href="#patches"><b>Patches de VCV Rack</b> Plantillas, la 303 y Plaits</a></li>
                </ul>
            </div>
            <figure><img src="<?php echo $img( 'packs/positronicos.webp' ); ?>" width="1100" height="1100" fetchpriority="high" alt="Portada de POSITRONICOS: una cápsula con circuitos sobre un paisaje de dunas al anochecer"></figure>
        </section>

        <section class="atk-wrap atk-banda atk-dos" id="positronicos">
            <div>
                <h2>POSITRONICOS</h2>
                <p>Loops, drones, fragmentos y glitches de un directo de casi 7 horas. Para sampler, granular, texturas y transiciones.</p>
                <p class="atk-packs__pie"><a class="atk-boton" href="<?php echo esc_url( $zip ); ?>">Descargar el ZIP</a></p>
                <p>65 WAV, 1 h 43 min. Pesa 1,09 GB y no pide email.</p>
            </div>
            <div>
                <ul class="atk-escucha" aria-label="Escucha cuatro sonidos del pack">
                    <?php foreach ( $audios as $archivo => [ $nombre, $tipo ] ) : ?>
                        <li>
                            <button type="button" data-escucha="<?php echo esc_url( get_theme_file_uri( "audio/positronicos/$archivo.mp3" ) ); ?>" aria-pressed="false">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path class="atk-escucha__play" d="M8 5v14l11-7z"/><path class="atk-escucha__pausa" d="M7 5h4v14H7zM13 5h4v14h-4z"/></svg>
                                <span><b><?php echo esc_html( $nombre ); ?></b> <?php echo esc_html( $tipo ); ?></span>
                                <i aria-hidden="true"></i>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="atk-packs__enlaces">
                    <a class="atk-enlace" href="https://youtube.com/live/sU7Q4shIREE" target="_blank" rel="noopener">Ver el directo</a>
                    <a class="atk-enlace" href="https://animatek.bandcamp.com/album/positronicos" target="_blank" rel="noopener">Escuchar el disco en Bandcamp</a>
                </p>
            </div>
        </section>

        <section class="atk-wrap atk-banda atk-dos" id="sound-pack-01">
            <div>
                <h2>Sound Pack 01</h2>
                <p>Las texturas y los graves con los que empiezo un tema, hechos con VCV Rack y sintes modulares. Valen para cualquier DAW.</p>
                <p class="atk-packs__pie"><a class="atk-boton" href="<?php echo esc_url( $lab ); ?>">Descargar en el Lab</a></p>
                <p>865 MB. El Lab es gratis y se abre con tu email.</p>
            </div>
            <dl class="atk-temas">
                <?php foreach ( animatek_sound_pack_contenido() as $i ) : ?>
                    <div><dt><?php echo esc_html( $i['cantidad'] . ' ' . mb_strtolower( $i['tipo'] ) ); ?></dt><dd><?php echo esc_html( $i['texto'] ); ?></dd></div>
                <?php endforeach; ?>
            </dl>
        </section>

        <section class="atk-wrap atk-banda" id="patches">
            <div class="atk-cab">
                <h2>Patches de VCV Rack</h2>
                <a class="atk-enlace" href="<?php echo esc_url( $lab ); ?>">Descargarlos en el Lab</a>
            </div>
            <div class="atk-trio atk-packs__patches">
                <a href="<?php echo esc_url( $lab ); ?>">
                    <img src="<?php echo $img( 'packs/plantilla-2026.webp' ); ?>" width="1200" height="643" loading="lazy" alt="Plantilla 2026 en VCV Rack: reloj, mezclador, efectos y grabación ya cableados">
                    <h3>Plantilla 2026</h3>
                    <p>Reloj, mezclador, envíos y efectos ya cableados. La pegas en un rack vacío y empiezas por el sonido.</p>
                </a>
                <a href="<?php echo esc_url( $lab ); ?>">
                    <img src="<?php echo $img( 'packs/fixedrack.webp' ); ?>" width="1200" height="719" loading="lazy" alt="FixedRack en VCV Rack: secuenciador, osciladores, filtro, envolvente y osciloscopio">
                    <h3>FixedRack · 40 cosas</h3>
                    <p>Un rack fijo para aprender con los módulos justos: osciladores, filtro, envolvente, secuenciador y osciloscopio.</p>
                </a>
                <a href="<?php echo esc_url( $lab ); ?>">
                    <img src="<?php echo $img( 'labs/vcv-rack.svg' ); ?>" width="960" height="640" loading="lazy" alt="">
                    <h3>Los de los tutoriales</h3>
                    <p>La TB-303 hecha en VCV Rack, dos patches de Plaits, tres plantillas de mezclador y el tutorial de MindMeld.</p>
                </a>
            </div>
        </section>

        <section class="atk-wrap atk-banda atk-cierre atk-cierre--dibujo">
            <div>
                <h2>¿Prefieres montarlos tú?</h2>
                <p>En Patch Lab 01 construimos cinco patches de principio a fin, con los archivos incluidos.</p>
                <a class="atk-boton" href="<?php echo esc_url( home_url( '/cursos/patch-lab-01/' ) ); ?>">Ver Patch Lab 01</a>
            </div>
            <img src="<?php echo $img( 'cursos/patch-lab.svg' ); ?>" alt="" width="960" height="640" loading="lazy">
        </section>
    </div>
    <?php
}
