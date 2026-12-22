<?php
/** Landing de G1-Emu. Contenido: README y docs/release-notes del emulador. */
function animatek_g1_emu_render_page( string $locale = 'es' ): void {
    $is_en = 'en' === $locale;
    $suffix = $is_en ? '-eng' : '';
    require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );

    $github = 'https://github.com/animatek/G1-Emu';
    $patreon_url = 'https://www.patreon.com/c/animatek';
    $copy = $is_en ? [
        'badge' => 'Pre-alpha · Open source · GPLv3',
        'subtitle' => 'The Nord Modular G1, emulated.',
        'hero' => 'The modular synth on your computer: its original operating system, an interactive panel and your .pch patches. Edit with Animatek NME and play on Linux, macOS or Windows.',
        'patreon' => 'Support on Patreon',
        'download' => 'Download on GitHub',
        'repository' => 'View repository',
        'rom_notice' => 'You need your own ROM and a compatible editor. No ROMs or firmware are included or provided.',
        'image_alt' => 'G1-Emu panel with the emulated synthesizer’s display, knobs, buttons and LEDs',
        'caption' => 'The emulator’s panel. Modules and cables are edited in an external editor.',
        'features_title' => 'A G1 on the other end of the PC Port.',
        'intro' => 'G1-Emu is the instrument; NME is the editor. Add modules, connect cables and send the patch to the emulator just as you would with the hardware. Other editors that speak the G1 protocol work too.',
        'listen_title' => 'How it sounds',
        'listen_text' => 'Sound Demo 01: G1-Emu alpha 10 playing a dozen and a half patches from start to finish, no talking. Pads, an organ, drones, sequencers and a four-slot patch with morphs, all loaded from Animatek NME.',
        'video_title' => 'Nord Modular G1 emulated (G1-Emu alpha 10) · Sound Demo 01',
        'start_title' => 'From first launch to first sound',
        'nme' => 'Discover Animatek NME',
        'docs' => 'Documentation',
        'windows' => 'Getting started on Windows',
        'community_title' => 'Built with the community',
        'status' => 'It already boots, connects to NME and plays in real time. It is still a pre-alpha: testing, hardware comparisons and unfinished features remain. Each release documents its improvements and known limitations.',
        'contribute_text' => 'You can contribute code, patch tests, recordings from a real G1, documentation or reproducible bug reports. This is a community project made in spare time, with no support service.',
        'contribute' => 'How to contribute',
        'issues' => 'Bugs and suggestions on GitHub',
        'roadmap' => 'Roadmap',
        'independent_title' => 'An independent project',
        'credits' => 'G1-Emu is open-source software licensed under GPLv3, started by Animatek on the Gearmulator core, building on the work of The Usual Suspects and the joelanders fork.',
        'trademarks' => 'It is not affiliated with, connected to or endorsed by Clavia DMI. Nord and Nord Modular are trademarks of Clavia DMI and are used here to identify the instrument being emulated.',
        'own_rom' => 'The ROM must be dumped from your own unit. The project does not distribute firmware or accept requests for ROMs.',
        'explore' => 'Explore G1-Emu on GitHub',
    ] : [
        'badge' => 'Pre-alpha · Código abierto · GPLv3',
        'subtitle' => 'El Nord Modular G1, emulado.',
        'hero' => 'El sintetizador modular en tu ordenador: su sistema operativo original, un panel interactivo y tus patches .pch. Edita desde Animatek NME y toca en Linux, macOS o Windows.',
        'patreon' => 'Apoyar en Patreon',
        'download' => 'Descargar en GitHub',
        'repository' => 'Ver repositorio',
        'rom_notice' => 'Necesitas tu propia ROM y un editor compatible. No se incluyen ni se proporcionan ROMs o firmware.',
        'image_alt' => 'Panel de G1-Emu con pantalla, controles giratorios, botones y LEDs del sintetizador emulado',
        'caption' => 'El panel del emulador. La edición de módulos y cables se realiza desde un editor externo.',
        'features_title' => 'Un G1 al otro lado del PC Port.',
        'intro' => 'G1-Emu hace de instrumento; NME hace de editor. Crea módulos, conecta cables y envía el patch al emulador como lo harías con el sintetizador físico. También admite otros editores que hablen el protocolo del G1.',
        'listen_title' => 'Así suena',
        'listen_text' => 'Sound Demo 01: G1-Emu alpha 10 tocando una quincena de patches de principio a fin, sin hablar. Pads, un órgano, drones, secuenciadores y un patch de cuatro slots con morphs, todos cargados desde Animatek NME.',
        'video_title' => 'Nord Modular G1 emulado (G1-Emu alpha 10) · Sound Demo 01',
        'start_title' => 'Del primer arranque al primer sonido',
        'nme' => 'Descubrir Animatek NME',
        'docs' => 'Documentación',
        'windows' => 'Primeros pasos en Windows',
        'community_title' => 'En desarrollo, con la comunidad',
        'status' => 'Ya arranca, se conecta con NME y suena en tiempo real. Sigue siendo una pre-alpha: quedan validaciones, comparaciones con hardware y funciones por completar. Las notas de cada versión recogen los avances y las limitaciones conocidas.',
        'contribute_text' => 'Puedes contribuir con código, pruebas de patches, grabaciones del G1 real, documentación o informes de errores reproducibles. Es un proyecto comunitario realizado en tiempo libre, sin servicio de soporte.',
        'contribute' => 'Cómo colaborar',
        'issues' => 'Errores y propuestas en GitHub',
        'roadmap' => 'Hoja de ruta',
        'independent_title' => 'Proyecto independiente',
        'credits' => 'G1-Emu es software de código abierto bajo licencia GPLv3, iniciado por Animatek sobre el núcleo de Gearmulator, con el trabajo de The Usual Suspects y el fork de joelanders como base.',
        'trademarks' => 'No está afiliado, conectado ni respaldado por Clavia DMI. Nord y Nord Modular son marcas de Clavia DMI y se utilizan aquí para identificar el instrumento emulado.',
        'own_rom' => 'La ROM debe proceder de tu propia unidad. El proyecto no distribuye firmware ni atiende solicitudes de ROMs.',
        'explore' => 'Explorar G1-Emu en GitHub',
    ];
    $features = $is_en ? [
        'The original OS on emulated hardware' => 'The Nord Modular G1 rack OS 3.03 runs on an emulated Motorola 68331 and four emulated DSP56303s. The engine is built on Gearmulator.',
        'A hands-on panel' => 'A display, 18 knobs, master volume, buttons and LEDs in a dedicated window. Settings brings together ROM selection, the audio device and output level.',
        'Bring your patches to life' => 'Oscillators, filters, envelopes, clocks and effects such as chorus and overdrive already run in real time. Saved patches stay in flash memory between sessions.',
        'Audio and MIDI for your studio' => 'PC Port connects to the editor; MIDI carries notes and controllers. On Linux, JACK provides four outputs and two inputs; without JACK, ALSA provides outputs 1/2. A VST3 is in beta, for now built from source, to play it inside your DAW.',
    ] : [
        'El sistema original, en hardware emulado' => 'El OS 3.03 del Nord Modular G1 rack se ejecuta sobre un Motorola 68331 y cuatro DSP56303 emulados. El motor se apoya en Gearmulator.',
        'Un panel que puedes tocar' => 'Pantalla, 18 controles giratorios, volumen general, botones y LEDs en una ventana propia. Settings reúne la selección de ROM, el dispositivo de audio y el nivel de salida.',
        'Patches que vuelven a sonar' => 'Osciladores, filtros, envolventes, relojes y efectos como chorus y overdrive ya funcionan en tiempo real. Los patches guardados se conservan en la memoria flash entre sesiones.',
        'Audio y MIDI para tu estudio' => 'PC Port para comunicarte con el editor y MIDI para notas y controladores. En Linux, JACK ofrece cuatro salidas y dos entradas; sin JACK, ALSA permite usar las salidas 1/2. Hay un VST3 en beta, por ahora compilándolo desde el código, para tocarlo dentro de tu DAW.',
    ];
    $steps = $is_en ? [
        'Download your build' => 'GitHub Releases has builds and release notes for Linux, macOS and Windows. These are unsigned pre-release versions.',
        'Select your ROM' => 'You need your own 512 KB ROM dump from a Nord Modular rack running OS 3.03. When you open G1-Emu, select the file in the window or in Settings.',
        'Connect the editor' => 'In Animatek NME, select PC Port as both MIDI input and output. Windows uses two separate loopMIDI cables: follow the guide linked below.',
        'Load a patch and play' => 'The slots start empty. Create or open a .pch file in your editor, send it to the emulator and play notes through the MIDI port. Without a loaded patch, there is no sound.',
    ] : [
        'Descarga tu versión' => 'En GitHub Releases encontrarás las compilaciones y sus notas para Linux, macOS y Windows. Son versiones preliminares y todavía no están firmadas.',
        'Selecciona tu ROM' => 'Necesitas un volcado propio de 512 KB de un Nord Modular rack con OS 3.03. Al abrir G1-Emu, selecciona el archivo desde la ventana o desde Settings.',
        'Conecta el editor' => 'En Animatek NME, selecciona PC Port como entrada y salida MIDI. En Windows se utilizan dos cables loopMIDI separados: sigue la guía enlazada más abajo.',
        'Carga un patch y toca' => 'Los slots empiezan vacíos. Crea o abre un archivo .pch en el editor, envíalo al emulador y manda notas por el puerto MIDI. Sin un patch cargado no hay sonido.',
    ];
    ?>
    <div id="primary" class="atk-home atk-sw">
        <div class="sw-wrap">
            <?php animatek_software_top( [ [ 'Software', home_url( '/software' . $suffix . '/' ) ], [ 'G1-Emu', '' ] ], home_url( $is_en ? '/g1-emu/' : '/g1-emu-eng/' ), $is_en ); ?>

            <section class="sw-split">
                <div>
                    <span class="sw-kicker azul"><?php echo esc_html( $copy['badge'] ); ?></span>
                    <h1>G1-Emu</h1>
                    <p class="lead"><?php echo esc_html( $copy['subtitle'] ); ?></p>
                    <p class="intro"><?php echo esc_html( $copy['hero'] ); ?></p>
                    <div class="sw-ctas">
                        <a class="sw-btn azul" href="<?php echo esc_url( $github . '/releases' ); ?>"><?php echo esc_html( $copy['download'] ); ?></a>
                        <a class="sw-btn sec" href="<?php echo esc_url( $patreon_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $copy['patreon'] ); ?></a>
                        <a class="sw-btn sec" href="<?php echo esc_url( $github ); ?>"><?php echo esc_html( $copy['repository'] ); ?></a>
                    </div>
                    <p class="sw-aviso"><?php echo esc_html( $copy['rom_notice'] ); ?></p>
                </div>
                <figure>
                    <img src="<?php echo esc_url( get_theme_file_uri( 'images/g1-emu.png' ) ); ?>" alt="<?php echo esc_attr( $copy['image_alt'] ); ?>" width="1600" height="660" fetchpriority="high">
                    <figcaption><?php echo esc_html( $copy['caption'] ); ?></figcaption>
                </figure>
            </section>

            <section class="sw-bloque" aria-labelledby="g1-features">
                <h2 id="g1-features"><?php echo esc_html( $copy['features_title'] ); ?></h2>
                <p class="sw-texto"><?php echo esc_html( $copy['intro'] ); ?></p>
                <div class="sw-puntos">
                    <?php foreach ( $features as $title => $text ) : ?>
                        <div><b><?php echo esc_html( $title ); ?></b><p><?php echo esc_html( $text ); ?></p></div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="sw-bloque" aria-labelledby="g1-listen">
                <div class="sw-video">
                    <iframe src="https://www.youtube-nocookie.com/embed/3Pyff1PP19w" title="<?php echo esc_attr( $copy['video_title'] ); ?>" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    <div>
                        <h2 id="g1-listen"><?php echo esc_html( $copy['listen_title'] ); ?></h2>
                        <p><?php echo esc_html( $copy['listen_text'] ); ?></p>
                    </div>
                </div>
            </section>

            <section class="sw-bloque" aria-labelledby="g1-start">
                <h2 id="g1-start"><?php echo esc_html( $copy['start_title'] ); ?></h2>
                <ol class="sw-pasos">
                    <?php foreach ( $steps as $title => $text ) : ?>
                        <li><b><?php echo esc_html( $title ); ?></b><p><?php echo esc_html( $text ); ?></p></li>
                    <?php endforeach; ?>
                </ol>
                <div class="sw-ctas">
                    <a class="sw-btn azul" href="<?php echo esc_url( home_url( '/animatek-nme' . $suffix . '/' ) ); ?>"><?php echo esc_html( $copy['nme'] ); ?></a>
                    <a class="sw-btn sec" href="<?php echo esc_url( $github . '/blob/main/README.md' ); ?>"><?php echo esc_html( $copy['docs'] ); ?></a>
                    <a class="sw-btn sec" href="<?php echo esc_url( $github . '/blob/main/WINDOWS.md' ); ?>"><?php echo esc_html( $copy['windows'] ); ?></a>
                </div>
            </section>

            <?php
            if ( ! $is_en ) {
                require_once get_theme_file_path( 'inc/animatek-labs.php' );
                animatek_puertas_render( 'nord' );
            }
            ?>

            <section class="sw-bloque">
                <h2><?php echo esc_html( $is_en ? 'G1 news in your inbox' : 'Novedades del G1 en tu correo' ); ?></h2>
                <div class="sw-lista-form"><?php get_template_part( 'template-parts/brevo-form-g1', null, [ 'locale' => $is_en ? 'en' : 'es', 'compact' => true ] ); ?></div>
            </section>

            <section class="sw-bloque sw-fin">
                <div class="sw-dos">
                    <div class="sw-caja">
                        <h2><?php echo esc_html( $copy['community_title'] ); ?></h2>
                        <p><?php echo esc_html( $copy['status'] ); ?></p>
                        <p><?php echo esc_html( $copy['contribute_text'] ); ?></p>
                        <div class="sw-enlaces">
                            <a href="<?php echo esc_url( $github . '/blob/main/CONTRIBUTING.md' ); ?>"><?php echo esc_html( $copy['contribute'] ); ?></a>
                            <a href="<?php echo esc_url( $github . '/issues' ); ?>"><?php echo esc_html( $copy['issues'] ); ?></a>
                            <a href="<?php echo esc_url( $github . '/blob/main/ROADMAP.md' ); ?>"><?php echo esc_html( $copy['roadmap'] ); ?></a>
                        </div>
                    </div>
                    <div class="sw-caja">
                        <h2><?php echo esc_html( $copy['independent_title'] ); ?></h2>
                        <p><?php echo esc_html( $copy['credits'] ); ?></p>
                        <p><?php echo esc_html( $copy['trademarks'] ); ?></p>
                        <p><?php echo esc_html( $copy['own_rom'] ); ?></p>
                        <div class="sw-enlaces"><a href="<?php echo esc_url( $github ); ?>"><?php echo esc_html( $copy['explore'] ); ?> →</a></div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <?php
}
