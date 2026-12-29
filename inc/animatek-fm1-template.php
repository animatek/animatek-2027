<?php
/**
 * Firmwares de Animatek para el M-VAVE FM-1: el índice (/fm1/, /fm1-eng/) y la página del ATEK303 (/atek303-fm1/,
 * /atek303-fm1-eng/) con su manual, en español y en inglés. Contenido: el repo FM1-Animatek (atek303/README.md).
 *
 * El ATEK303 se descarga de la release de GitHub (la más nueva: ATEK303_FM1_VERSION) y está enviado a The Firmware
 * Hub; se toca también en el navegador (GitHub Pages del repo). Al sacar otra versión, cambiar la constante.
 * Las capturas de la pantalla salen del simulador de fm1-base con los presets de fábrica (240 px, a 480 sin suavizar).
 */

const ATEK303_FM1_VERSION = '1.7.3';

require_once get_theme_file_path( 'inc/animatek-labs.php' );

/** El repo público de los firmwares (GPL-3.0). */
function animatek_fm1_repo_url( string $path = '' ): string {
    return 'https://github.com/animatek/FM1-Animatek' . ( '' !== $path ? '/tree/main/' . $path : '' );
}

/** Los enlaces del ATEK303: la release, el .fwsc, la versión para el navegador, la cheat sheet y el hub. */
function animatek_atek303_fm1_links(): array {
    return [
        'release' => 'https://github.com/animatek/FM1-Animatek/releases/tag/atek303-v' . ATEK303_FM1_VERSION,
        'fwsc'    => 'https://github.com/animatek/FM1-Animatek/releases/download/atek303-v' . ATEK303_FM1_VERSION . '/atek303-' . ATEK303_FM1_VERSION . '.fwsc',
        'fwsc_smk' => 'https://github.com/animatek/FM1-Animatek/releases/download/atek303-v' . ATEK303_FM1_VERSION . '/atek303-' . ATEK303_FM1_VERSION . '-smk37-pro.fwsc',
        'play'    => 'https://animatek.github.io/FM1-Animatek/atek303/play/',
        // El SMK-37 Pro en el navegador: fm1-emu, de Joakim Eriksson, con nuestro paquete. A 240 MHz; a 120 se corta.
        'play_smk' => 'https://joakimeriksson.github.io/fm1-emu/smk37/?package=' . rawurlencode( 'https://animatek.github.io/FM1-Animatek/atek303/firmware/atek303-' . ATEK303_FM1_VERSION . '-smk37-pro.fwsc' ) . '&name=ATEK303+' . ATEK303_FM1_VERSION . '&mhz=240',
        'editor'  => 'https://animatek.github.io/FM1-Animatek/atek303/editor/',
        'install' => 'https://animatek.github.io/FM1-Animatek/atek303/install/',
        'install_smk' => 'https://animatek.github.io/FM1-Animatek/atek303/install-smk37/',
        'cheat_smk' => 'https://animatek.github.io/FM1-Animatek/atek303/cheatsheet-smk37/',
        'cheat'   => 'https://animatek.github.io/FM1-Animatek/atek303/cheatsheet/',
        'hub'     => 'https://thefirmwarehub.com/',
        'code'    => animatek_fm1_repo_url( 'atek303' ),
    ];
}

/** El texto en el idioma de la página. */
function animatek_fm1_t( string $lang, string $es, string $en ): string {
    return 'en' === $lang ? $en : $es;
}

/** Los accesos del ATEK303 como iconos, con su nombre debajo. */
function animatek_fm1_icon_links( array $items ): void {
    $icons = [
        'play'     => '<path d="M8 5v14l11-7z" fill="currentColor"/>',
        'download' => '<path d="M12 4v11m0 0l-4.5-4.5M12 15l4.5-4.5M5 19h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'plug'     => '<path d="M9 3v5M15 3v5M6 8h12v3a6 6 0 0 1-12 0zM12 17v4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'doc'      => '<path d="M7 3h7l5 5v13H7zM14 3v5h5M10 13h6M10 17h6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'notes'    => '<path d="M4 5h16v11H9l-5 4zM8 9h8M8 12h5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'code'     => '<path d="M9 7l-5 5 5 5M15 7l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'sliders'  => '<path d="M5 4v16M12 4v16M19 4v16M3 15h4M10 8h4M17 13h4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
    ];
    ?>
    <div class="sw-accesos">
        <?php foreach ( $items as $it ) : ?>
            <a href="<?php echo esc_url( $it['url'] ); ?>"<?php echo ! empty( $it['external'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                <span><svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><?php echo $icons[ $it['icon'] ]; // phpcs:ignore -- SVG fijo de arriba ?></svg></span>
                <span><?php echo esc_html( $it['label'] ); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
    <?php
}

/** La versión del navegador con el ATEK303 sonando: el FM-1 entero, con la pantalla de verdad. */
function animatek_fm1_render_web_shot( string $lang = 'es' ): void {
    ?>
    <figure>
        <a href="<?php echo esc_url( animatek_atek303_fm1_links()['editor'] ); ?>" target="_blank" rel="noopener noreferrer">
            <picture>
                <source srcset="<?php echo esc_url( get_theme_file_uri( 'images/atek303-17-editor-web.webp' ) ); ?>" type="image/webp">
                <img src="<?php echo esc_url( get_theme_file_uri( 'images/atek303-17-editor-web.png' ) ); ?>" alt="<?php echo esc_attr( animatek_fm1_t( $lang, 'El editor web del ATEK303 sonando en el navegador: todos los knobs en un panel, el visor y los botones del patrón', 'The ATEK303 web editor playing in the browser: all the knobs on one panel, the display and the pattern buttons' ) ); ?>" width="1180" height="866">
            </picture>
        </a>
        <figcaption><?php echo esc_html( animatek_fm1_t( $lang, 'El editor web del ATEK303: el sonido, los pasos y los patrones de tu aparato en la pantalla grande. Sin aparato, suena en el navegador. Pulsa la imagen para abrirlo.', 'The ATEK303 web editor: the sound, steps and patterns of your device on the big screen. With no device, it plays in the browser. Click the picture to open it.' ) ); ?></figcaption>
    </figure>
    <?php
}

/** El aviso común: firmware no oficial, a tu riesgo, cómo volver atrás. */
function animatek_fm1_render_safety( string $lang = 'es' ): void {
    $tips = 'en' === $lang ? [
        'Back up first'           => 'Before changing firmware, save your sounds and projects with the tool of the firmware you have. Each firmware uses the memory its own way, and the new one may overwrite what was there.',
        'Battery and cable'       => 'A charged battery, a data cable straight to the computer (no USB hub) and Chrome or Edge, the browsers with Web MIDI. Do not unplug anything until it finishes.',
        'Back to the stock one'   => 'You can always go back to the M-VAVE firmware with its updater or with The Firmware Hub.',
        'If something goes wrong' => 'If the firmware fails to start twice, the FM-1 drops into a safe mode with USB on, to reinstall. Holding REC at power-on enters the chip\'s update mode. For an FM-1 that does not start, there are community rescue tools over USB.',
    ] : [
        'Copia de seguridad'   => 'Antes de cambiar de firmware, guarda tus sonidos y proyectos con la herramienta del firmware que tengas. Cada firmware usa la memoria a su manera y el nuevo puede pisar lo anterior.',
        'Batería y cable'      => 'Batería cargada, cable de datos directo al ordenador (sin hub USB) y Chrome o Edge, que son los navegadores con Web MIDI. No desconectes nada hasta que termine.',
        'Vuelta al oficial'    => 'Siempre puedes volver al firmware de M-VAVE con su actualizador o con The Firmware Hub.',
        'Si algo sale mal'     => 'Si el firmware falla dos veces al arrancar, el FM-1 entra solo en un modo seguro con el USB activo para reinstalar. Mantener REC al encender lleva al modo de actualización del chip. Para un FM-1 que no arranca existen herramientas de rescate por USB de la comunidad.',
    ];
    ?>
    <section class="sw-wrap sw-bloque">
        <div>
            <p class="atk-rotulo"><?php echo esc_html( animatek_fm1_t( $lang, 'Antes de instalar', 'Before you install' ) ); ?></p>
            <h2><?php echo esc_html( animatek_fm1_t( $lang, 'Un firmware no oficial se instala a tu riesgo', 'An unofficial firmware is installed at your own risk' ) ); ?></h2>
            <p class="sw-texto"><?php echo esc_html( animatek_fm1_t( $lang, 'Instalar un firmware de la comunidad es seguro si se hace con cuidado, pero no lo hace ni lo respalda M-VAVE. Cuatro cosas que conviene saber:', 'Installing a community firmware is safe if you take care, but it is not made or endorsed by M-VAVE. Four things worth knowing:' ) ); ?></p>
        </div>
        <div class="sw-puntos">
            <?php foreach ( $tips as $title => $text ) : ?>
                <div><h3><?php echo esc_html( $title ); ?></h3><p><?php echo esc_html( $text ); ?></p></div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
}

function animatek_fm1_render_trademarks( string $lang = 'es' ): void {
    ?>
    <section class="sw-wrap sw-fin">
            <p class="sw-marca"><?php echo esc_html( animatek_fm1_t( $lang, 'M-VAVE y FM-1 son marcas de sus propietarios; TB-303 es una marca de Roland Corporation. Se usan aquí solo para identificar el aparato y el sonido de referencia. Estos firmwares son proyectos independientes de Animatek, sin relación con M-VAVE ni con Roland.', 'M-VAVE and FM-1 are trademarks of their owners; TB-303 is a trademark of Roland Corporation. They are used here only to identify the device and the reference sound. These firmwares are independent Animatek projects, not affiliated with M-VAVE or Roland.' ) ); ?></p>
    </section>
    <?php
}

/** /fm1/ y /fm1-eng/: los firmwares de Animatek para el FM-1. */
function animatek_fm1_render_hub( string $lang = 'es' ): void {
    if ( ! function_exists( 'animatek_software_top' ) ) {
        require_once get_theme_file_path( 'inc/animatek-vcv-catalog.php' );
    }
    $en = 'en' === $lang;
    $firmwares = [
        [
            'url'    => home_url( $en ? '/atek303-fm1-eng/' : '/atek303-fm1/' ),
            'image'  => get_theme_file_uri( 'images/atek303-17-seq.png' ),
            'alt'    => animatek_fm1_t( $lang, 'Pantalla del ATEK303 en el FM-1 sonando', 'ATEK303 playing on the FM-1 screen' ),
            'title'  => 'ATEK303',
            'meta'   => animatek_fm1_t( $lang, 'Versión ', 'Version ' ) . ATEK303_FM1_VERSION . animatek_fm1_t( $lang, ' · Gratis · GPLv3', ' · Free · GPLv3' ),
            'text'   => animatek_fm1_t( $lang, 'La voz del ATEK303 de VCV Rack y su generador de patrones acid, con step locks, dos LFO, 46 escalas, efectos y MIDI. También para el SMK-37 Pro, y se toca en el navegador.', 'The ATEK303 voice from VCV Rack and its acid pattern generator, with step locks, two LFOs, 46 scales, effects and MIDI. Also for the SMK-37 Pro, and it plays in the browser.' ),
        ],
    ];
    ?>
    <div id="primary" class="atk-home atk-sw">
        <div class="sw-wrap">
            <?php animatek_software_top( [ [ 'Software', home_url( $en ? '/software-eng/' : '/software/' ) ], [ 'M-VAVE FM-1', '' ] ], home_url( $en ? '/fm1/' : '/fm1-eng/' ), $en ); ?>
            <section class="sw-split">
                <div>
                    <h1><?php echo esc_html( animatek_fm1_t( $lang, 'Firmwares para el FM-1', 'Firmwares for the FM-1' ) ); ?></h1>
                    <p class="intro"><?php echo esc_html( animatek_fm1_t( $lang, 'El M-VAVE FM-1 es un sinte de bolsillo que se puede reprogramar: le instalas otro firmware y se convierte en otro instrumento. Aquí van los que hacemos en Animatek. Son gratis y de código abierto.', 'The M-VAVE FM-1 is a pocket synth you can reprogram: install another firmware and it becomes another instrument. These are the ones we make at Animatek. They are free and open source.' ) ); ?></p>
                    <div class="sw-ctas">
                        <a class="sw-btn sec" href="<?php echo esc_url( animatek_fm1_repo_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( animatek_fm1_t( $lang, 'Código en GitHub', 'Code on GitHub' ) ); ?></a>
                    </div>
                    <p class="sw-nota"><a href="<?php echo esc_url( home_url( '/fm1-lab/' ) ); ?>"><?php echo esc_html( animatek_fm1_t( $lang, '¿Primera vez cambiando de firmware? Empieza por el FM-1 Lab →', 'First time flashing a firmware? Start with the FM-1 Lab (in Spanish) →' ) ); ?></a></p>
                </div>
                <?php animatek_fm1_render_web_shot( $lang ); ?>
            </section>

            <section class="sw-bloque sw-firm">
                <?php foreach ( $firmwares as $fw ) : ?>
                    <a href="<?php echo esc_url( $fw['url'] ); ?>">
                        <img src="<?php echo esc_url( $fw['image'] ); ?>" alt="<?php echo esc_attr( $fw['alt'] ); ?>" width="480" height="480" loading="lazy">
                        <div>
                            <p><?php echo esc_html( $fw['meta'] ); ?></p>
                            <h2><?php echo esc_html( $fw['title'] ); ?></h2>
                            <p><?php echo esc_html( $fw['text'] ); ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
                <div>
                    <p><?php echo esc_html( animatek_fm1_t( $lang, 'Próximamente', 'Coming next' ) ); ?></p>
                    <h3><?php echo esc_html( animatek_fm1_t( $lang, 'Más firmwares', 'More firmwares' ) ); ?></h3>
                    <p><?php echo esc_html( animatek_fm1_t( $lang, 'El ATEK303 es el primero. Habrá más: cuando estén probados en un FM-1 real, aparecerán aquí.', 'ATEK303 is the first. More will come: once tested on a real FM-1, they will show up here.' ) ); ?></p>
                </div>
            </section>
        </div>

        <?php animatek_fm1_render_safety( $lang ); ?>
        <?php if ( 'es' === $lang ) : ?><div class="sw-wrap"><?php animatek_puertas_render( 'fm1' ); ?></div><?php endif; ?>
        <?php animatek_fm1_render_trademarks( $lang ); ?>
    </div>
    <?php
}

/** El texto de la página del ATEK303, en un idioma. */
function animatek_atek303_fm1_copy( string $lang ): array {
    $v = ATEK303_FM1_VERSION;
    if ( 'en' === $lang ) {
        return [
            'kicker'   => 'Firmware for the M-VAVE FM-1 and SMK-37 Pro · Version ' . $v . ' · GPLv3',
            'subtitle' => 'The VCV Rack 303, inside your FM-1 or your SMK-37 Pro.',
            'lead'     => 'The ATEK303 voice and its acid pattern generator, with step locks, two LFOs, 46 scales and stereo effects. Press PLAY and a line plays; turn the knobs and it moves. No device yet? It plays in your browser.',
            'links'    => [ 'Play on the FM-1', 'Play on the SMK-37 Pro', 'Web editor', 'Download for FM-1', 'Download for SMK-37 Pro', 'FM-1 cheat sheet', 'SMK-37 Pro cheat sheet', 'What\'s new', 'Code' ],
            'more'     => [ 'Read the manual', 'ATEK303 in VCV Rack' ],
            'features' => [
                'The ATEK303 voice'          => 'The engine of the VCV Rack module: Open303 with the ATEK oscillator and diode filter, and 14 oscillators on WAVE. Two sound models to choose from: A CLASSIC, the module\'s, and B CIRCUIT, with values taken from the 303\'s circuit.',
                'Lines that write themselves' => 'One button makes a new acid line of up to 64 steps, or mutates the one you have. EUCLID deals out the rhythm in a circle, and TURING changes the notes as the line plays, until you lock it.',
                'Step locks and two LFOs'    => 'Hold a step and turn a knob: that step gets its own cutoff, delay or whatever you choose. The two LFOs follow the tempo, and move the filter, the envelope, the accent, DRIVE, the delay or the reverb.',
                '46 scales'                  => 'In seven groups: ACID, MODES, MINOR, MAJOR, EAST, TENSE and MICRO, which is microtonal. The keys play the notes of the scale. On the SMK-37 Pro you can also load your own tunings.',
                'Stereo effects'             => 'DRIVE (overdrive, rat, fuzz and crush), LOW CUT, CHORUS (chorus, flanger and phaser), a ping-pong DELAY in time with the tempo and a room REVERB.',
                'Sequencer or sound module'  => 'It sends notes, clock and knobs to your DAW or to other gear, and follows external clock. With SEQUENCER in OFF it becomes a sound module: another sequencer plays it, and the clock drives only the delay and the LFOs.',
            ],
            'gallery_title' => 'The screens',
            'gallery'  => [
                'seq'      => 'Playing: the four knobs of the page and, above them, the ride at the tempo. The dashes on the road are the pattern.',
                'patterns' => 'The patterns: two banks of 64, on the keys. Hold SEL and press several keys to play them in a row.',
                'lfo'      => 'An LFO: depth, wave, rate and what it moves.',
                'euclid'   => 'EUCLID: the rhythm as a ring. HITS says how many steps sound.',
                'turing'   => 'TURING: the notes change on every pass. With LOCK at 100 % the line stays as it is.',
                'editor'   => 'The step editor: note, octave, gate, accent and slide, step by step.',
                'scales'   => 'The scales: in blue the notes of the scale, and in white the one playing.',
                'options'  => 'OPTIONS: colour, contrast, scene, MIDI, fine tuning and SEQUENCER.',
                'contrast' => 'High contrast, in any of the colours. SCENE can show the notes of the pattern instead of the ride.',
            ],
            'smk_kicker' => 'M-VAVE SMK-37 Pro',
            'smk_title'  => 'On the SMK-37 Pro, the pads are the steps',
            'smk_text'   => 'The same ATEK303, laid out for the keyboard: K1 to K8 are always the 303\'s knobs, the faders are the page on screen and the 16 pads are the steps.',
            'smk'        => [
                'Step locks on the pads'  => 'Hold a pad and move a knob or a fader. Hold it and press a key, and it takes that note.',
                'Record as you play'      => 'Step by step with SEQ REC, or live and on the grid with SEQ REC + SEQ PLAY.',
                'Plays your other gear'   => 'Notes and knobs go out over USB and MIDI OUT. With CLOCK OUT in ON, it also passes on the clock from your computer, so whatever hangs from the jack follows too.',
                'Your own tunings'        => 'Eight slots for .scl and .tun files, loaded from the web editor.',
            ],
            'smk_shots'  => [
                'vcf'       => 'Playing on the SMK-37 Pro.',
                'sequencer' => 'SEQUENCER: the 16 steps on the pads.',
                'scales'    => 'The scales, on the SCALE button.',
            ],
            'smk_cta'    => [ 'Play on the SMK-37 Pro', 'Install on the SMK-37 Pro', 'SMK-37 Pro cheat sheet' ],
            'smk_emu'    => 'It plays in the browser on fm1-emu, the emulator by Joakim Eriksson.',
            'smk_note'   => 'For the Pro only: it has not been tested on the Elite or the MKE-P37. First copy the whole memory with M-Flasher, because it holds your keyboard\'s calibration.',
            'manual_kicker' => 'FM-1 manual',
            'manual_title'  => 'How to use it on the FM-1',
            'buttons_title' => 'The buttons',
            'buttons'  => [
                [ 'PLAY', 'Starts and stops the sequencer. If MIDI clock comes in, it follows it.' ],
                [ 'SELECT', 'The tempo. In the editor it walks the steps, and in the lists it walks the list.' ],
                [ 'SEQ', 'A new line when you let it go. Hold it half a second first and it mutates the one you have.' ],
                [ 'SEQ + white keys', 'Two keys: loop those steps. One key: end the loop, or set the last step.' ],
                [ 'REC', 'The step sequencer: the 16 white keys are the steps.' ],
                [ 'ARP', 'The step locks: hold a white key and turn K1 to K4.' ],
                [ 'HOME', 'VCF and VOICE. Press again for the next page, as on all the page buttons.' ],
                [ 'FX', 'DRIVE, LOW CUT, CHORUS, DELAY and REVERB.' ],
                [ 'LFO', 'LFO 1 and LFO 2.' ],
                [ 'EDIT', 'The step editor, EUCLID, TURING, PATTERN and SEQ.' ],
                [ 'ENV', 'The scales: K1 the scale, K2 the root.' ],
                [ 'ALGO', 'The wave, from any page.' ],
                [ 'SEL', 'The patterns: a white key loads one. Hold it and press several to chain them.' ],
                [ 'SAVE', 'With a white key, saves the pattern there. If it is in use, press the same key again to confirm.' ],
                [ 'GLO', 'OPTIONS: colour, MIDI, fine tuning, sound model and SEQUENCER.' ],
                [ 'OCT− + REC', 'Undo. It also calls off what is waiting to come in (NEXT).' ],
                [ 'Keys', 'With the sequencer stopped they play the voice: overlapping notes slide and a hard press is an accent. While it plays, they transpose the line.' ],
            ],
            'pages_title' => 'The pages',
            'pages_text'  => 'Each button opens its own pages, and each page puts up to four controls on K1 to K4. The menu at the bottom of the screen marks where you are.',
            'pages'    => [
                [ 'VCF', 'CUTOFF, RESO, ENV MOD, DECAY' ],
                [ 'VOICE', 'ACCENT, TUNE, GATE' ],
                [ 'EUCLID', 'HITS, STEPS, ROTATE, ACCENTS' ],
                [ 'TURING', 'LOCK, NOTES, RANGE, ACCENTS' ],
                [ 'PATTERN', 'DENSITY, RANGE, ACCENTS, SLIDES' ],
                [ 'SEQ', 'STEPS (1 to 64), TEMPO, RATE (1 bar to 1/32), SWING' ],
                [ 'LFO 1 · 2', 'DEPTH, WAVE, RATE, DEST' ],
                [ 'SCALES', 'SCALE, ROOT' ],
                [ 'DRIVE', 'TYPE (overdrive, rat, fuzz, crush), DRIVE, TONE, LEVEL' ],
                [ 'LOW CUT', 'Off, or from 60 to 600 Hz' ],
                [ 'CHORUS', 'TYPE (chorus, flanger, phaser), RATE, DEPTH, MIX' ],
                [ 'DELAY', 'TIME, FEEDBACK, TONE, MIX' ],
                [ 'REVERB', 'DECAY, DAMP, SIZE, MIX' ],
            ],
            'manual'   => [
                'First steps' => [
                    'Press PLAY: the first factory pattern, COSMIC TRAX, plays.',
                    'Turn K1 to K4 to change the sound.',
                    'Press SEQ for another line. Hold it half a second and let go to mutate the one playing.',
                    'Press a key while it plays to transpose the line.',
                    'Press SAVE and a white key to keep it.',
                ],
                'Steps on the keys' => [
                    'Press REC: the 16 white keys are the steps. A tap puts a note, and another takes it away.',
                    'Hold a key and turn K1 to K4 to change that step.',
                    'The first four black keys are the pages of 16, up to 64 steps.',
                    'EDIT opens the editor, with all the steps in view. A key writes the note and moves on.',
                ],
                'Step locks' => [
                    'Press ARP, hold a white key and turn K1 to K4: only that step changes.',
                    'Without letting go of the key, HOME, FX and LFO change the page.',
                    'ARP with the key held clears its locks.',
                    'Step locks and loops are not saved with the pattern.',
                ],
                'Patterns' => [
                    'Two banks of 64. Bank A comes with 15 patterns, and bank B with 34 lines after acid classics.',
                    'SELECT chooses which 16 are on the keys, and PRESETS the bank.',
                    'While it plays, the new pattern waits for the end of the current one, and the tempo stays.',
                    'Hold SEL and press the keys in the order you want: they play in a row, up to 32, round and round. The chain is not saved.',
                    'Each pattern keeps its sound, effects, LFOs and scale. ENV twice deletes the selected one.',
                    'PATTERN LOADS, in OPTIONS, chooses whether a pattern brings its sound or only the sequence.',
                ],
                'The web editor' => [
                    'Open it in Chrome or Edge, connect the FM-1 or the SMK-37 Pro over USB and press Connect: the knobs move both ways.',
                    'STEP EDIT shows the 64 steps, to paint them with the mouse.',
                    'PRESETS loads, saves and renames the patterns, and keeps them as files on your computer.',
                    'SCREEN shows the screen of your device, also in OBS.',
                    'No device? Press Play it here and it plays in the browser.',
                ],
                'OPTIONS (GLO)' => [
                    'SELECT walks the list and K1 to K4 change the value.',
                    'COLOR, CONTRAST and SCENE: how the screen looks.',
                    'MIDI: channels, notes, clock and knobs out, and CLK OFFSET to sit with another machine.',
                    'Fine tuning, as in the VCV Rack module, CUTOFF MIN and SOUND MODEL.',
                    'SEQUENCER: in OFF, a Start does not start it and the notes you send always play.',
                    'The options belong to the device, not to the patterns.',
                ],
                'MIDI' => [
                    'In over USB and the minijack: with the sequencer stopped, notes play the voice; while it runs, they transpose the pattern.',
                    'CC 74 cutoff, 75 resonance, 76 env mod, 77 decay, 78 accent, 79 tune and 80 wave.',
                    'Out over USB: the notes and, if you switch them on, the clock and the knobs. The FM-1\'s minijack is an input.',
                    'The sound goes over USB too: you can record it on the computer.',
                ],
                'With a screen reader' => [
                    'With fm1-reader, by Charles Vestal, your computer reads the screen aloud over USB.',
                ],
            ],
            'install_title' => 'Install',
            'install'  => [
                'FM-1: from the browser with our installer (Chrome or Edge, over USB) or from The Firmware Hub. SMK-37 Pro: with its own installer. Each device has its own file: do not mix them up.',
                'Tested on a real FM-1 and a real SMK-37 Pro. Updating keeps your patterns and your OPTIONS.',
            ],
            'install_links' => [ 'FM-1 installer', 'SMK-37 Pro installer', 'The Firmware Hub' ],
            'credits_title' => 'Credits and licence',
            'credits'  => [
                'ATEK303 is free software (GPL-3.0) by Animatek.',
                'The voice starts from Open303 by Robin Schmidt (MIT licence). B CIRCUIT is after DW-303 by David Whiting, and CRUSH, PHASER and the reverb are after Fune by Leo Kuroshita (Hügelton Instruments).',
                'It runs on fm1-base by Charles Vestal (MPL-2.0) and felucca-bsp by Hügelton Instruments (MPL-2.0).',
            ],
        ];
    }
    return [
        'kicker'   => 'Firmware para M-VAVE FM-1 y SMK-37 Pro · Versión ' . $v . ' · GPLv3',
        'subtitle' => 'El 303 de VCV Rack, dentro de tu FM-1 o de tu SMK-37 Pro.',
        'lead'     => 'La voz del ATEK303 y su generador de patrones acid, con step locks, dos LFO, 46 escalas y efectos en estéreo. Pulsas PLAY y suena una línea; giras los knobs y se mueve. ¿Aún no tienes el aparato? Suena en tu navegador.',
        'links'    => [ 'Tocar en el FM‑1', 'Tocar en el SMK‑37', 'Editor web', 'Descargar para FM-1', 'Descargar para SMK-37 Pro', 'Chuleta FM-1', 'Chuleta SMK-37 Pro', 'Novedades', 'Código' ],
        'more'     => [ 'Leer el manual', 'ATEK303 en VCV Rack' ],
        'features' => [
            'La voz del ATEK303'            => 'El motor del módulo de VCV Rack: Open303 con el oscilador y el filtro de diodos de ATEK, y 14 osciladores en WAVE. Con dos modelos de sonido: A CLASSIC, el del módulo, y B CIRCUIT, con valores sacados del circuito del 303.',
            'Líneas que se escriben solas'  => 'Un botón crea una línea acid nueva de hasta 64 pasos, o muta la que tienes. EUCLID reparte el ritmo en un círculo y TURING cambia las notas mientras suena, hasta que la bloqueas.',
            'Step locks y dos LFO'          => 'Mantén un paso y gira un knob: ese paso tiene su propio cutoff, su delay o lo que quieras. Los dos LFO van al tempo y mueven el filtro, la envolvente, el acento, DRIVE, el delay o la reverb.',
            '46 escalas'                    => 'En siete grupos: ACID, MODES, MINOR, MAJOR, EAST, TENSE y MICRO, que es microtonal. Las teclas tocan las notas de la escala. En el SMK-37 Pro puedes cargar además tus propias afinaciones.',
            'Efectos en estéreo'            => 'DRIVE (overdrive, rat, fuzz y crush), LOW CUT, CHORUS (chorus, flanger y phaser), un DELAY ping-pong al tempo y una REVERB de sala.',
            'Secuenciador o módulo de sonido' => 'Manda notas, reloj y knobs a tu DAW o a otros aparatos, y sigue un reloj externo. Con SEQUENCER en OFF pasa a ser un módulo de sonido: lo toca otro secuenciador y el reloj mueve solo el delay y los LFO.',
        ],
        'gallery_title' => 'Las pantallas',
        'gallery'  => [
            'seq'      => 'Sonando: los cuatro knobs de la página y, encima, el viaje en bici al tempo. Las rayas de la carretera son el patrón.',
            'patterns' => 'Los patrones: dos bancos de 64, en las teclas. Mantén SEL y pulsa varias para que suenen seguidos.',
            'lfo'      => 'Un LFO: profundidad, onda, velocidad y qué mueve.',
            'euclid'   => 'EUCLID: el ritmo en forma de anillo. HITS dice cuántos pasos suenan.',
            'turing'   => 'TURING: las notas cambian en cada vuelta. Con LOCK al 100 % la línea se queda como está.',
            'editor'   => 'El editor de pasos: nota, octava, gate, acento y slide, paso a paso.',
            'scales'   => 'Las escalas: en azul las notas de la escala y en blanco la que suena.',
            'options'  => 'OPTIONS: color, contraste, escena, MIDI, ajuste fino y SEQUENCER.',
            'contrast' => 'Alto contraste, con cualquiera de los colores. SCENE puede enseñar las notas del patrón en vez de la bici.',
        ],
        'smk_kicker' => 'M-VAVE SMK-37 Pro',
        'smk_title'  => 'En el SMK-37 Pro, los pads son los pasos',
        'smk_text'   => 'El mismo ATEK303, repartido para el teclado: K1 a K8 son siempre los mandos del 303, los faders son la página de la pantalla y los 16 pads son los pasos.',
        'smk'        => [
            'Step locks en los pads'  => 'Mantén un pad y mueve un knob o un fader. Mantenlo y pulsa una tecla, y se queda con esa nota.',
            'Graba tocando'           => 'Paso a paso con SEQ REC, o en vivo y a tempo con SEQ REC + SEQ PLAY.',
            'Toca tus otros aparatos' => 'Las notas y los knobs salen por USB y por MIDI OUT. Con CLOCK OUT en ON reenvía también el reloj de tu ordenador, y lo que cuelgue del jack lo sigue.',
            'Tus propias afinaciones' => 'Ocho huecos para archivos .scl y .tun, que se cargan desde el editor web.',
        ],
        'smk_shots'  => [
            'vcf'       => 'Sonando en el SMK-37 Pro.',
            'sequencer' => 'SEQUENCER: los 16 pasos en los pads.',
            'scales'    => 'Las escalas, en el botón SCALE.',
        ],
        'smk_cta'    => [ 'Tocar en el SMK-37', 'Instalar en el SMK-37 Pro', 'Chuleta del SMK-37 Pro' ],
        'smk_emu'    => 'Se toca en el navegador con fm1-emu, el emulador de Joakim Eriksson.',
        'smk_note'   => 'Solo para el Pro: no está probado en el Elite ni en el MKE-P37. Antes, copia la memoria entera con M-Flasher, porque guarda la calibración de tu teclado.',
        'manual_kicker' => 'Manual del FM-1',
        'manual_title'  => 'Cómo se usa en el FM-1',
        'buttons_title' => 'Los botones',
        'buttons'  => [
            [ 'PLAY', 'Arranca y para el secuenciador. Si le llega reloj MIDI, lo sigue.' ],
            [ 'SELECT', 'El tempo. En el editor recorre los pasos y en las listas, la lista.' ],
            [ 'SEQ', 'Una línea nueva al soltarlo. Si lo mantienes medio segundo, muta la que tienes.' ],
            [ 'SEQ + teclas blancas', 'Dos teclas: repite esos pasos en bucle. Una: quita el bucle o pone el último paso.' ],
            [ 'REC', 'El secuenciador por pasos: las 16 teclas blancas son los pasos.' ],
            [ 'ARP', 'Los step locks: mantén una tecla blanca y gira K1 a K4.' ],
            [ 'HOME', 'VCF y VOICE. Otro toque pasa a la página siguiente, como en todos los botones de página.' ],
            [ 'FX', 'DRIVE, LOW CUT, CHORUS, DELAY y REVERB.' ],
            [ 'LFO', 'LFO 1 y LFO 2.' ],
            [ 'EDIT', 'El editor de pasos, EUCLID, TURING, PATTERN y SEQ.' ],
            [ 'ENV', 'Las escalas: K1 la escala y K2 la nota base.' ],
            [ 'ALGO', 'La onda, desde cualquier página.' ],
            [ 'SEL', 'Los patrones: una tecla blanca carga uno. Mantenlo y pulsa varias para encadenarlos.' ],
            [ 'SAVE', 'Con una tecla blanca, guarda ahí el patrón. Si está ocupada, la misma tecla otra vez lo confirma.' ],
            [ 'GLO', 'OPTIONS: color, MIDI, ajuste fino, modelo de sonido y SEQUENCER.' ],
            [ 'OCT− + REC', 'Deshacer. También anula lo que espera para entrar (NEXT).' ],
            [ 'Teclas', 'Con el secuenciador parado tocan la voz: las notas solapadas hacen slide y una pulsación fuerte es un acento. Sonando, transportan la línea.' ],
        ],
        'pages_title' => 'Las páginas',
        'pages_text'  => 'Cada botón abre las suyas y cada página pone hasta cuatro mandos en K1 a K4. El menú al pie de la pantalla marca dónde estás.',
        'pages'    => [
            [ 'VCF', 'CUTOFF, RESO, ENV MOD, DECAY' ],
            [ 'VOICE', 'ACCENT, TUNE, GATE' ],
            [ 'EUCLID', 'HITS, STEPS, ROTATE, ACCENTS' ],
            [ 'TURING', 'LOCK, NOTES, RANGE, ACCENTS' ],
            [ 'PATTERN', 'DENSITY, RANGE, ACCENTS, SLIDES' ],
            [ 'SEQ', 'STEPS (1 a 64), TEMPO, RATE (de 1 compás a 1/32), SWING' ],
            [ 'LFO 1 · 2', 'DEPTH, WAVE, RATE, DEST' ],
            [ 'SCALES', 'SCALE, ROOT' ],
            [ 'DRIVE', 'TYPE (overdrive, rat, fuzz, crush), DRIVE, TONE, LEVEL' ],
            [ 'LOW CUT', 'Apagado, o de 60 a 600 Hz' ],
            [ 'CHORUS', 'TYPE (chorus, flanger, phaser), RATE, DEPTH, MIX' ],
            [ 'DELAY', 'TIME, FEEDBACK, TONE, MIX' ],
            [ 'REVERB', 'DECAY, DAMP, SIZE, MIX' ],
        ],
        'manual'   => [
            'Primeros pasos' => [
                'Pulsa PLAY: suena el primer patrón de fábrica, COSMIC TRAX.',
                'Gira K1 a K4 para cambiar el sonido.',
                'Pulsa SEQ para otra línea. Mantenlo medio segundo y suéltalo para mutar la que suena.',
                'Pulsa una tecla mientras suena para transportar la línea.',
                'Pulsa SAVE y una tecla blanca para guardarla.',
            ],
            'Los pasos en las teclas' => [
                'Pulsa REC: las 16 teclas blancas son los pasos. Un toque pone la nota y otro la quita.',
                'Mantén una tecla y gira K1 a K4 para cambiar ese paso.',
                'Las cuatro primeras teclas negras son las páginas de 16, hasta 64 pasos.',
                'EDIT abre el editor, con todos los pasos a la vista. Una tecla escribe la nota y pasa al siguiente.',
            ],
            'Step locks' => [
                'Pulsa ARP, mantén una tecla blanca y gira K1 a K4: cambia solo ese paso.',
                'Sin soltar la tecla, HOME, FX y LFO cambian de página.',
                'ARP con la tecla mantenida quita sus locks.',
                'Los step locks y los bucles no se guardan con el patrón.',
            ],
            'Patrones' => [
                'Dos bancos de 64. El A trae 15 patrones y el B, 34 líneas inspiradas en clásicos del acid.',
                'SELECT elige qué 16 están en las teclas y PRESETS, el banco.',
                'Sonando, el patrón nuevo espera a que acabe el que suena, y el tempo se queda.',
                'Mantén SEL y pulsa las teclas en el orden que quieras: suenan seguidos, hasta 32, en bucle. La cadena no se guarda.',
                'Cada patrón guarda su sonido, sus efectos, sus LFO y su escala. ENV dos veces borra el seleccionado.',
                'PATTERN LOADS, en OPTIONS, elige si un patrón trae su sonido o solo la secuencia.',
            ],
            'El editor web' => [
                'Ábrelo en Chrome o Edge, conecta el FM-1 o el SMK-37 Pro por USB y pulsa Connect: los knobs se mueven en los dos sentidos.',
                'STEP EDIT enseña los 64 pasos, para pintarlos con el ratón.',
                'PRESETS carga, guarda y renombra los patrones, y los guarda como archivos en tu ordenador.',
                'SCREEN enseña la pantalla de tu aparato, también en OBS.',
                '¿Sin aparato? Pulsa Play it here y suena en el navegador.',
            ],
            'OPTIONS (GLO)' => [
                'SELECT recorre la lista y K1 a K4 cambian el valor.',
                'COLOR, CONTRAST y SCENE: cómo se ve la pantalla.',
                'MIDI: canales, notas, reloj y knobs de salida, y CLK OFFSET para cuadrarlo con otra máquina.',
                'El ajuste fino del módulo de VCV Rack, CUTOFF MIN y SOUND MODEL.',
                'SEQUENCER: en OFF, un Start no lo arranca y las notas que le mandas suenan siempre.',
                'Las opciones son del aparato, no de los patrones.',
            ],
            'MIDI' => [
                'Entrada por USB y por el minijack: con el secuenciador parado, las notas tocan la voz; sonando, transportan el patrón.',
                'CC 74 cutoff, 75 resonancia, 76 env mod, 77 decay, 78 accent, 79 tune y 80 wave.',
                'Salida por USB: las notas y, si los activas, el reloj y los knobs. El minijack del FM-1 es de entrada.',
                'El sonido también va por USB: puedes grabarlo en el ordenador.',
            ],
            'Con lector de pantalla' => [
                'Con fm1-reader, de Charles Vestal, tu ordenador lee la pantalla en voz alta por USB.',
            ],
        ],
        'install_title' => 'Instalación',
        'install'  => [
            'FM-1: desde el navegador con nuestro instalador (Chrome o Edge, por USB) o desde The Firmware Hub. SMK-37 Pro: con su propio instalador. Cada aparato tiene su archivo: no los mezcles.',
            'Probado en un FM-1 y en un SMK-37 Pro reales. Al actualizar se conservan tus patrones y tus OPTIONS.',
        ],
        'install_links' => [ 'Instalador del FM-1', 'Instalador del SMK-37 Pro', 'The Firmware Hub' ],
        'credits_title' => 'Créditos y licencia',
        'credits'  => [
            'ATEK303 es software libre (GPL-3.0) de Animatek.',
            'La voz parte de Open303, de Robin Schmidt (licencia MIT). B CIRCUIT sigue a DW-303, de David Whiting, y CRUSH, PHASER y la reverb, a Fune, de Leo Kuroshita (Hügelton Instruments).',
            'Funciona sobre fm1-base, de Charles Vestal (MPL-2.0), y felucca-bsp, de Hügelton Instruments (MPL-2.0).',
        ],
    ];
}

/** /atek303-fm1/ y /atek303-fm1-eng/: el ATEK303 para el FM-1, con su manual. */
function animatek_atek303_fm1_render( string $lang = 'es' ): void {
    $c = animatek_atek303_fm1_copy( $lang );
    $links = animatek_atek303_fm1_links();
    if ( ! function_exists( 'animatek_vcv_modules_data' ) ) {
        require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
    }
    $modules = animatek_vcv_modules_data();
    $vcv_url = isset( $modules['atek303'] ) ? animatek_vcv_module_url( $modules['atek303'], 'en' === $lang ) : animatek_vcv_category_url( 'en' === $lang );
    $img = static function ( string $name ): string {
        return get_theme_file_uri( 'images/atek303-17-' . $name . '.png' );
    };
    $icon_links = [
        [ 'icon' => 'play', 'url' => $links['play'], 'label' => $c['links'][0], 'external' => true ],
        [ 'icon' => 'play', 'url' => $links['play_smk'], 'label' => $c['links'][1], 'external' => true ],
        [ 'icon' => 'sliders', 'url' => $links['editor'], 'label' => $c['links'][2], 'external' => true ],
        [ 'icon' => 'download', 'url' => $links['fwsc'], 'label' => $c['links'][3] ],
        [ 'icon' => 'download', 'url' => $links['fwsc_smk'], 'label' => $c['links'][4] ],
        [ 'icon' => 'doc', 'url' => $links['cheat'], 'label' => $c['links'][5], 'external' => true ],
        [ 'icon' => 'doc', 'url' => $links['cheat_smk'], 'label' => $c['links'][6], 'external' => true ],
        [ 'icon' => 'notes', 'url' => $links['release'], 'label' => $c['links'][7], 'external' => true ],
        [ 'icon' => 'code', 'url' => $links['code'], 'label' => $c['links'][8], 'external' => true ],
    ];
    ?>
    <div id="primary" class="atk-home atk-sw">
            <div class="sw-wrap">
                <?php
                $is_en  = 'en' === $lang;
                $suffix = $is_en ? '-eng' : '';
                animatek_software_top(
                    [ [ 'Software', home_url( '/software' . $suffix . '/' ) ], [ 'M-VAVE FM-1', home_url( '/fm1' . $suffix . '/' ) ], [ 'ATEK303', '' ] ],
                    home_url( $is_en ? '/atek303-fm1/' : '/atek303-fm1-eng/' ),
                    $is_en
                );
                ?>
                <section class="sw-split">
                    <div>
                        <span class="sw-kicker azul"><?php echo esc_html( $c['kicker'] ); ?></span>
                        <h1>ATEK303</h1>
                        <p class="lead"><?php echo esc_html( $c['subtitle'] ); ?></p>
                        <p class="intro"><?php echo esc_html( $c['lead'] ); ?></p>
                        <?php animatek_fm1_icon_links( $icon_links ); ?>
                        <p class="sw-nota">
                            <a href="#manual"><?php echo esc_html( $c['more'][0] ); ?></a> · <a href="<?php echo esc_url( $vcv_url ); ?>"><?php echo esc_html( $c['more'][1] ); ?></a> · <a href="<?php echo esc_url( home_url( '/fm1-lab/' ) ); ?>"><?php echo esc_html( animatek_fm1_t( $lang, 'FM-1 Lab: cambiar de firmware sin miedo', 'FM-1 Lab: flashing without fear (in Spanish)' ) ); ?></a>
                        </p>
                    </div>
                    <?php animatek_fm1_render_web_shot( $lang ); ?>
                </section>

                <section class="sw-bloque sw-puntos">
                    <?php foreach ( $c['features'] as $title => $text ) : ?>
                        <div><b><?php echo esc_html( $title ); ?></b><p><?php echo esc_html( $text ); ?></p></div>
                    <?php endforeach; ?>
                </section>
            </div>

        <section class="atk-soft atk-sw sw-oscuro">
            <div class="sw-wrap">
                <h2><?php echo esc_html( $c['gallery_title'] ); ?></h2>
                <div class="sw-pantallas">
                    <?php foreach ( $c['gallery'] as $name => $caption ) : ?>
                        <figure>
                            <img src="<?php echo esc_url( $img( $name ) ); ?>" alt="<?php echo esc_attr( $caption ); ?>" width="480" height="480" loading="lazy">
                            <figcaption><?php echo esc_html( $caption ); ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <div class="sw-wrap">
            <section id="smk-37" class="sw-bloque" style="border-top:0">
                <p class="atk-rotulo"><?php echo esc_html( $c['smk_kicker'] ); ?></p>
                <h2><?php echo esc_html( $c['smk_title'] ); ?></h2>
                <p class="sw-texto"><?php echo esc_html( $c['smk_text'] ); ?></p>
                <div class="sw-puntos">
                    <?php foreach ( $c['smk'] as $title => $text ) : ?>
                        <div><h3><?php echo esc_html( $title ); ?></h3><p><?php echo esc_html( $text ); ?></p></div>
                    <?php endforeach; ?>
                </div>
                <div class="sw-pantallas sw-pantallas--claro">
                    <?php foreach ( $c['smk_shots'] as $name => $caption ) : ?>
                        <figure>
                            <img src="<?php echo esc_url( $img( 'smk37-' . $name ) ); ?>" alt="<?php echo esc_attr( $caption ); ?>" width="480" height="480" loading="lazy">
                            <figcaption><?php echo esc_html( $caption ); ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
                <p class="sw-texto"><?php echo esc_html( $c['smk_note'] ); ?></p>
                <div class="sw-ctas">
                    <a class="sw-btn azul" href="<?php echo esc_url( $links['play_smk'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $c['smk_cta'][0] ); ?></a>
                    <a class="sw-btn sec" href="<?php echo esc_url( $links['install_smk'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $c['smk_cta'][1] ); ?></a>
                    <a class="sw-btn sec" href="<?php echo esc_url( $links['cheat_smk'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $c['smk_cta'][2] ); ?></a>
                </div>
                <p class="sw-nota"><?php echo esc_html( $c['smk_emu'] ); ?></p>
            </section>

            <section id="manual" class="sw-bloque">
                <p class="atk-rotulo"><?php echo esc_html( $c['manual_kicker'] ); ?></p>
                <h2><?php echo esc_html( $c['manual_title'] ); ?></h2>

                <h3><?php echo esc_html( $c['buttons_title'] ); ?></h3>
                <table class="sw-tabla">
                    <tbody>
                        <?php foreach ( $c['buttons'] as $row ) : ?>
                            <tr><th scope="row"><?php echo esc_html( $row[0] ); ?></th><td><?php echo esc_html( $row[1] ); ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <h3><?php echo esc_html( $c['pages_title'] ); ?></h3>
                <p class="sw-texto"><?php echo esc_html( $c['pages_text'] ); ?></p>
                <table class="sw-tabla">
                    <tbody>
                        <?php foreach ( $c['pages'] as $row ) : ?>
                            <tr><th scope="row"><?php echo esc_html( $row[0] ); ?></th><td><?php echo esc_html( $row[1] ); ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="sw-manual">
                    <?php foreach ( $c['manual'] as $title => $items ) : ?>
                        <div>
                            <h3><?php echo esc_html( $title ); ?></h3>
                            <ul>
                                <?php foreach ( $items as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="sw-bloque sw-dos">
                <div class="sw-caja">
                    <h2><?php echo esc_html( $c['install_title'] ); ?></h2>
                    <?php foreach ( $c['install'] as $p ) : ?><p><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
                    <?php foreach ( [ 'install', 'install_smk', 'hub' ] as $n => $key ) : ?><p><a href="<?php echo esc_url( $links[ $key ] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $c['install_links'][ $n ] ); ?> →</a></p><?php endforeach; ?>
                </div>
                <div class="sw-caja">
                    <h2><?php echo esc_html( $c['credits_title'] ); ?></h2>
                    <?php foreach ( $c['credits'] as $p ) : ?><p><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
                </div>
            </section>
        </div>

        <?php animatek_fm1_render_safety( $lang ); ?>
        <?php if ( 'es' === $lang ) : ?><div class="sw-wrap"><?php animatek_puertas_render( 'fm1' ); ?></div><?php endif; ?>
        <?php animatek_fm1_render_trademarks( $lang ); ?>
    </div>
    <?php
}
