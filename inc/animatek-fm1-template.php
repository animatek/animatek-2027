<?php
/**
 * Firmwares de Animatek para el M-VAVE FM-1: el índice (/fm1/, /fm1-eng/) y la página del ATEK303 (/atek303-fm1/,
 * /atek303-fm1-eng/) con su manual, en español y en inglés. Contenido: el repo FM1-Animatek (atek303/README.md).
 *
 * El ATEK303 se descarga de la release de GitHub (la más nueva: ATEK303_FM1_VERSION) y está enviado a The Firmware
 * Hub; se toca también en el navegador (GitHub Pages del repo). Al sacar otra versión, cambiar la constante.
 * Las capturas de la pantalla salen del simulador de fm1-base con los presets de fábrica (240 px, a 480 sin suavizar).
 */

const ATEK303_FM1_VERSION = '1.6.1';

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
        'play'    => 'https://animatek.github.io/FM1-Animatek/atek303/play/',
        'editor'  => 'https://animatek.github.io/FM1-Animatek/atek303/editor/',
        'install' => 'https://animatek.github.io/FM1-Animatek/atek303/install/',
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
                <source srcset="<?php echo esc_url( get_theme_file_uri( 'images/atek303-fm1-web.webp' ) ); ?>" type="image/webp">
                <img src="<?php echo esc_url( get_theme_file_uri( 'images/atek303-fm1-web.png' ) ); ?>" alt="<?php echo esc_attr( animatek_fm1_t( $lang, 'El editor web del ATEK303 sonando en el navegador: los 32 knobs en un panel, el visor y los botones del patrón', 'The ATEK303 web editor playing in the browser: the 32 knobs on one panel, the display and the pattern buttons' ) ); ?>" width="1208" height="752">
            </picture>
        </a>
        <figcaption><?php echo esc_html( animatek_fm1_t( $lang, 'El editor web del ATEK303: el sonido, los pasos y los presets del FM-1 en la pantalla grande, y sin FM-1 suena en el navegador. Pulsa la imagen para abrirlo.', 'The ATEK303 web editor: the FM-1\'s sound, steps and presets on the big screen, and with no FM-1 it plays in the browser. Click the picture to open it.' ) ); ?></figcaption>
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
            'image'  => get_theme_file_uri( 'images/atek303-fm1-seq.png' ),
            'alt'    => animatek_fm1_t( $lang, 'Pantalla del ATEK303 en el FM-1 con el preset COSMIC TRAX sonando', 'ATEK303 screen on the FM-1 playing the COSMIC TRAX preset' ),
            'title'  => 'ATEK303',
            'meta'   => animatek_fm1_t( $lang, 'Versión ', 'Version ' ) . ATEK303_FM1_VERSION . animatek_fm1_t( $lang, ' · Gratis · GPLv3', ' · Free · GPLv3' ),
            'text'   => animatek_fm1_t( $lang, 'La voz del ATEK303 de VCV Rack y su generador de patrones acid de 64 pasos, con efectos, editor de pasos, 12 presets de fábrica y MIDI. Se toca también en el navegador.', 'The ATEK303 voice from VCV Rack and its 64-step acid pattern generator, with effects, a step editor, 12 factory presets and MIDI. You can also play it in the browser.' ),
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
            'kicker'   => 'Firmware for the M-VAVE FM-1 · Version ' . $v . ' · GPLv3',
            'subtitle' => 'The VCV Rack 303, inside the FM-1.',
            'lead'     => 'The ATEK303 voice and its acid pattern generator, in a pocket synth. Press PLAY and a line plays; turn the knobs and it moves. And now a web editor puts the whole sound, the steps and the presets on the big screen, and plays in the browser even without an FM-1.',
            'links'    => [ 'Play in browser', 'Web editor', 'Download ' . $v, 'Firmware Hub', 'Cheat sheet', 'What\'s new', 'Code' ],
            'more'     => [ 'Read the manual', 'ATEK303 in VCV Rack' ],
            'shot'     => [ 'The ATEK303 web editor: the 32 knobs on one panel, the bike ride in the display and the pattern buttons', 'The web editor playing in the browser, no FM-1 needed. Click the picture to open it.' ],
            'features' => [
                'The ATEK303 voice'          => 'The same engine as the VCV Rack module: Open303 with the ATEK oscillator and diode filter, modelled on the 303 schematic, 14 oscillators on WAVE and the module\'s fine tuning. Against the original the difference stays at -51 dB: it is the same sound.',
                'The acid pattern generator' => 'SEQ makes a new line of up to 64 steps; the mutations change the rhythm, the octaves or the slides and accents. It is the ATEK303 SEQ algorithm: the same seed gives the same pattern in VCV and on the FM-1.',
                'Web editor'                 => 'Every knob on one panel, both ways: turn it on screen or on the FM-1. A 303 pattern sheet to paint the 64 steps with the mouse, the presets as files and the bike ride in the display. With no FM-1 it plays in the browser; plug one in and it becomes its editor.',
                'Stereo effects'             => 'Distortion (overdrive, RAT or fuzz), chorus or flanger, a tempo-synced ping-pong delay and a plate reverb. At the output, a limiter that makes it louder without clipping.',
                'Step editor and presets'    => 'A piano roll in pages of 16 steps to touch up the pattern note by note, 15 factory presets and 32 slots with a save screen that asks before overwriting.',
                'MIDI in and out'            => 'Notes, CC 74 to 80 and clock in; the sequencer\'s notes, the clock and, if you like, the four knobs (CC 74 to 77) go out over USB, to record the line in your DAW or play another synth with it.',
            ],
            'gallery_title' => 'The screens',
            'gallery'  => [
                'seq'       => 'Playing: the four knobs of the page as dials and, above them, a ride through 12 landscapes at the tempo. The road\'s dashes are the pattern: grey a note, yellow an accent, cyan a slide.',
                'patt'      => 'PATT page: DENSITY, RANGE, ACCENTS and SLIDES regrow the pattern from its seed. LOCK on the road: SEQ mutates instead of making a new one.',
                'delay'     => 'DELAY page: the ping-pong follows the tempo. At the bottom, the pages separated by dots.',
                'editor'    => 'The step editor: the note in the piano roll; octave, gate, accent and slide underneath.',
                'save'      => 'SAVE: slot and a new acid name.',
                'overwrite' => 'Over a slot in use it asks before replacing it: NO / YES.',
                'options'   => 'OPTIONS: colour (the six of the Animatek modules for VCV), MIDI channels, notes, clock and knobs out, CLK OFFSET.',
                'cutmin'    => 'The fine tuning of the VCV module and CUTOFF MIN: the cutoff down to 60 or 30 Hz.',
                'intro'     => 'The intro when it starts: the landscapes rush past until the mountains.',
            ],
            'manual_kicker' => 'Manual',
            'manual_title'  => 'How to use it',
            'buttons_title' => 'The buttons',
            'buttons'  => [
                [ 'PLAY', 'Starts and stops the sequencer. If MIDI clock comes in, it follows it.' ],
                [ 'SEQ', 'A new pattern (new seed). While playing, it comes in on the next bar. With LOCK on, it mutates the three layers instead.' ],
                [ 'OCT− + SEQ', 'LOCK: SEQ mutates instead of making a new seed (SEQ lit).' ],
                [ 'ENV / LFO / ARP', 'Mutate the rhythm, the notes (octaves) and the slides and accents of the page on view. In the editor, ENV toggles the accent and LFO the slide.' ],
                [ 'REC', 'Undoes the last mutation or edit.' ],
                [ 'EDIT', 'Step editor → SEQ → PATT, in turn.' ],
                [ 'ALGO', 'WAVE, from any page.' ],
                [ 'HOME', 'Steps through VCF, VOICE, PATT and SEQ; from the editor, the list or an effect, back to VCF.' ],
                [ 'GLO', 'OPTIONS (also OCT− + HOME): colour, MIDI, knob CCs, fine tuning and CUTOFF MIN.' ],
                [ 'FX', 'Jumps to the effect pages; pressed again, to the next one.' ],
                [ 'SAVE', 'Opens the save screen: slot and name; over a slot in use it asks OVERWRITE? NO / YES.' ],
                [ 'OCT− / OCT+', 'The octave (OCT− on release, since it also works in combinations).' ],
                [ 'Keys', 'With the sequencer stopped they play the voice: legato slides and a hard press is an accent. With the sequencer running they transpose the pattern: the key becomes the root.' ],
            ],
            'pages_title' => 'The pages',
            'pages_text'  => 'SELECT walks the eight pages; each puts four parameters on K1 to K4. The menu at the bottom of the screen marks the page you are on.',
            'pages'    => [
                [ 'VCF', 'CUTOFF, RESO, ENV MOD, DECAY' ],
                [ 'VOICE', 'ACCENT, TUNE, WAVE (14 oscillators: saw, square and layered ones), GATE (length of the sequencer\'s notes)' ],
                [ 'PATT', 'DENSITY, RANGE, ACCENTS, SLIDES: the pattern regrows from its seed as you turn them' ],
                [ 'SEQ', 'STEPS (1 to 64), SCALE, TEMPO, ROOT' ],
                [ 'DELAY', 'TIME (1/16 to dotted 1/4), FEEDBACK, TONE, MIX' ],
                [ 'CHOR', 'TYPE (chorus or flanger), RATE, DEPTH, MIX' ],
                [ 'DRIVE', 'TYPE (off, overdrive, RAT, fuzz), DRIVE, TONE, LEVEL' ],
                [ 'REVRB', 'DECAY, DAMP, PRE-DELAY, MIX' ],
            ],
            'manual'   => [
                'First steps' => [
                    'Press PLAY: preset 01, COSMIC TRAX, plays.',
                    'Press SEQ for another pattern, or ENV, LFO and ARP to mutate the one playing. REC undoes.',
                    'Turn K1 to K4 to change the sound. SELECT changes page and the menu at the bottom tells you where you are.',
                    'Press a key while it plays to transpose the line.',
                    'Press SAVE twice: it is kept as a preset with an acid name.',
                ],
                'The sequencer' => [
                    'Patterns come from the ATEK303 SEQ generator: scale degrees with their octave, ties, slides and accents. SCALE and ROOT change the output without losing the pattern.',
                    'Up to 64 steps in four pages of 16. On screen, the road of the ride draws the pattern: a dash a step, the one playing under the bike.',
                    'DENSITY, RANGE, ACCENTS and SLIDES regrow the pattern from the same seed in real time: raising the density adds notes without changing the ones there.',
                    'With external MIDI clock it follows START, STOP and CONTINUE at six ticks a step, step-exact with the DAW. CLK OFFSET (OPTIONS) moves it a few milliseconds to sit with another machine.',
                ],
                'The step editor' => [
                    'EDIT opens it. SELECT walks the steps and the page follows.',
                    'K1 changes the note a semitone at a time, K2 the octave, K3 the accent and slide and K4 the gate (rest, note or tie). A key sets the step\'s note and moves on.',
                    'ENV toggles the accent and LFO the slide. A slide into the same note plays legato, as on a 303.',
                    'Hold OCT− and turn K4 to change the pattern length (1 to 64 steps).',
                ],
                'The web editor' => [
                    'Open the editor in Chrome or Edge, connect the FM-1 over USB and press Connect FM-1: the 32 knobs show on one panel and move both ways, and the LEDs follow the FM-1\'s page.',
                    'STEP EDIT is a 303 pattern sheet with the 64 steps: click or drag to paint notes, octaves, ties, accents and slides.',
                    'PRESETS: load, save, rename (double-click) and erase, and keep them as files (.atek, one; .atekbank, all 32). Right-click a preset for everything.',
                    'No FM-1? Play it here: the same ATEK303 sounds in the browser (on a phone too) and the computer keys play notes. Plug in an FM-1 and the editor moves to it.',
                ],
                'Presets' => [
                    '15 factory presets and 32 slots in the FM-1\'s memory, with an internal backup copy: a power cut halfway through saving does not lose them.',
                    'Each preset keeps the pattern (with its seed and mutations), the voice, the effects, the tempo, the scale, the root and the octave.',
                    'Turn PRESETS to open the list: the cursor loads each preset as it passes. While playing, the change waits for the end of the pattern, as on a 303 (NEXT). ENV twice deletes the selected one and HOME closes the list.',
                    'The presets can be copied to the computer and back from the browser (Backup page) or from the web editor.',
                ],
                'OPTIONS (GLO, or OCT− + HOME)' => [
                    'COLOR: the six colours of the Animatek modules for VCV Rack.',
                    'MIDI: input and output channels, the sequencer\'s notes and the clock out, the knobs out as CC 74 to 77 (KNOB CC OUT) and CLK OFFSET.',
                    'FINE TUNING: the same menu as the VCV ATEK303 (pulse width, oscillator droops, filter drive, slide time, auto-legato, saturations, analogue drift and unit) and CUTOFF MIN: the cutoff\'s bottom at 314 Hz (the 303\'s), 60 or 30 Hz.',
                    'The options belong to the unit, not to the presets, and are saved when you close the menu.',
                ],
                'MIDI' => [
                    'In over USB and the TRS minijack: with the sequencer stopped, notes play the voice (velocity 100 or more: accent; overlapping notes: slide); running, they transpose the pattern.',
                    'CC 74 cutoff, 75 resonance, 76 env mod, 77 decay, 78 accent, 79 tune and 80 wave.',
                    'Out over USB only (the minijack is an input): the keys and the sequencer\'s notes (accent at velocity 127) and, if switched on, the clock and the knobs.',
                ],
            ],
            'install_title' => 'Install',
            'install'  => [
                'Install it from The Firmware Hub, or from the browser with our installer (Chrome or Edge, over USB), or download the .fwsc file of release ' . $v . ' on GitHub.',
                'Tested on a real FM-1: it installs from the stock V15 firmware and from another firmware, and you can leave it again. It carries the community update loader, so you can always install another one over it or go back to the official M-VAVE firmware.',
                'Updating keeps your presets and your OPTIONS.',
            ],
            'credits_title' => 'Credits and licence',
            'credits'  => [
                'ATEK303 for FM-1 is free software (GPL-3.0) by Animatek.',
                'The voice starts from Open303 by Robin Schmidt (MIT licence).',
                'It runs on fm1-base by Charles Vestal (MPL-2.0) and felucca-bsp by Hügelton Instruments (MPL-2.0).',
            ],
        ];
    }
    return [
        'kicker'   => 'Firmware para M-VAVE FM-1 · Versión ' . $v . ' · GPLv3',
        'subtitle' => 'El 303 de VCV Rack, dentro del FM-1.',
        'lead'     => 'La voz del ATEK303 y su generador de patrones acid, en un sinte de bolsillo. Pulsas PLAY y suena una línea; giras los knobs y se mueve. Y ahora un editor web pone el sonido entero, los pasos y los presets en la pantalla grande, y suena en el navegador aunque no tengas un FM-1.',
        'links'    => [ 'Tocar en el navegador', 'Editor web', 'Descargar ' . $v, 'Firmware Hub', 'Cheat sheet', 'Novedades', 'Código' ],
        'more'     => [ 'Leer el manual', 'ATEK303 en VCV Rack' ],
        'shot'     => [ 'El editor web del ATEK303: los 32 knobs en un panel, el viaje en bici en el visor y los botones del patrón', 'El editor web sonando en el navegador, sin FM-1. Pulsa la imagen para abrirlo.' ],
        'features' => [
            'La voz del ATEK303'           => 'El mismo motor que el módulo de VCV Rack: Open303 con el oscilador y el filtro de diodos de ATEK, modelados sobre el esquema del 303, 14 osciladores en WAVE y el ajuste fino del módulo. Comparado con el original, la diferencia queda a -51 dB: es el mismo sonido.',
            'El generador de patrones acid' => 'SEQ crea una línea nueva de hasta 64 pasos; las mutaciones cambian el ritmo, las octavas o los slides y acentos. Es el algoritmo del ATEK303 SEQ: la misma semilla da el mismo patrón en VCV y en el FM-1.',
            'Editor web'                   => 'Todos los knobs en un panel, en los dos sentidos: los giras en la pantalla o en el FM-1. Una hoja de patrón del 303 para pintar los 64 pasos con el ratón, los presets como archivos y el viaje en bici en el visor. Sin FM-1 suena en el navegador; al conectar uno pasa a ser su editor.',
            'Efectos en estéreo'           => 'Distorsión (overdrive, RAT o fuzz), chorus o flanger, delay ping-pong sincronizado al tempo y una reverb de placa. A la salida, un limitador que sube el volumen sin recortar.',
            'Editor de pasos y presets'     => 'Un piano roll por páginas de 16 pasos para retocar el patrón nota a nota, 15 presets de fábrica y 32 huecos con pantalla de guardar y confirmación.',
            'MIDI de entrada y salida'      => 'Notas, CC del 74 al 80 y reloj de entrada; las notas del secuenciador, el reloj y, si quieres, los cuatro knobs (CC 74 a 77) salen por USB, para grabar la línea en el DAW o tocar otro sinte con ella.',
        ],
        'gallery_title' => 'Las pantallas',
        'gallery'  => [
            'seq'       => 'Sonando: los cuatro knobs de la página como diales y, encima, un viaje por 12 paisajes al tempo. Las rayas de la carretera son el patrón: gris una nota, amarillo un acento, cyan un slide.',
            'patt'      => 'Página PATT: DENSITY, RANGE, ACCENTS y SLIDES regeneran el patrón desde su semilla. LOCK en la carretera: SEQ muta en vez de crear uno nuevo.',
            'delay'     => 'Página DELAY: el ping-pong sigue el tempo. Abajo, las páginas separadas por puntos.',
            'editor'    => 'El editor de pasos: la nota en el piano roll; octava, gate, acento y slide debajo.',
            'save'      => 'SAVE: hueco y un nombre acid nuevo.',
            'overwrite' => 'Sobre un hueco ocupado pregunta antes de pisarlo: NO / YES.',
            'options'   => 'OPTIONS: color (los seis de los módulos de Animatek para VCV), canales MIDI, notas, reloj y knobs de salida, CLK OFFSET.',
            'cutmin'    => 'El ajuste fino del módulo de VCV y CUTOFF MIN: el corte hasta 60 o 30 Hz.',
            'intro'     => 'La intro al encender: los paisajes pasan hasta llegar a la montaña.',
        ],
        'manual_kicker' => 'Manual',
        'manual_title'  => 'Cómo se usa',
        'buttons_title' => 'Los botones',
        'buttons'  => [
            [ 'PLAY', 'Arranca y para el secuenciador. Si le llega reloj MIDI, lo sigue.' ],
            [ 'SEQ', 'Un patrón nuevo (semilla nueva). Sonando, entra en el siguiente compás. Con LOCK activo, muta las tres capas en lugar de crear uno nuevo.' ],
            [ 'OCT− + SEQ', 'LOCK: SEQ muta en vez de crear una semilla nueva (SEQ encendido).' ],
            [ 'ENV / LFO / ARP', 'Mutan el ritmo, las notas (octavas) y los slides y acentos de la página a la vista. En el editor, ENV pone o quita el acento y LFO el slide.' ],
            [ 'REC', 'Deshace la última mutación o edición.' ],
            [ 'EDIT', 'Editor de pasos → SEQ → PATT, por turnos.' ],
            [ 'ALGO', 'WAVE, desde cualquier página.' ],
            [ 'HOME', 'Recorre VCF, VOICE, PATT y SEQ; desde el editor, la lista o un efecto, vuelve a VCF.' ],
            [ 'GLO', 'OPTIONS (también OCT− + HOME): color, MIDI, CC de los knobs, ajuste fino y CUTOFF MIN.' ],
            [ 'FX', 'Salta a las páginas de efectos; pulsado otra vez, a la siguiente.' ],
            [ 'SAVE', 'Abre la pantalla de guardar: hueco y nombre; sobre un hueco ocupado pregunta OVERWRITE? NO / YES.' ],
            [ 'OCT− / OCT+', 'La octava (OCT− al soltarlo, porque también sirve para combinaciones).' ],
            [ 'Teclas', 'Con el secuenciador parado, tocan la voz: legato hace slide y una pulsación fuerte es un acento. Con el secuenciador sonando, transportan el patrón: la tecla pasa a ser la nota base.' ],
        ],
        'pages_title' => 'Las páginas',
        'pages_text'  => 'SELECT recorre las ocho páginas; cada una reparte cuatro parámetros en K1 a K4. El menú al pie de la pantalla marca la página en la que estás.',
        'pages'    => [
            [ 'VCF', 'CUTOFF, RESO, ENV MOD, DECAY' ],
            [ 'VOICE', 'ACCENT, TUNE, WAVE (14 osciladores: sierra, cuadrada y combinaciones), GATE (duración de las notas del secuenciador)' ],
            [ 'PATT', 'DENSITY, RANGE, ACCENTS, SLIDES: el patrón vuelve a crecer desde su semilla al girarlos' ],
            [ 'SEQ', 'STEPS (1 a 64), SCALE, TEMPO, ROOT' ],
            [ 'DELAY', 'TIME (de 1/16 a 1/4 con puntillo), FEEDBACK, TONE, MIX' ],
            [ 'CHOR', 'TYPE (chorus o flanger), RATE, DEPTH, MIX' ],
            [ 'DRIVE', 'TYPE (off, overdrive, RAT, fuzz), DRIVE, TONE, LEVEL' ],
            [ 'REVRB', 'DECAY, DAMP, PRE-DELAY, MIX' ],
        ],
        'manual'   => [
            'Primeros pasos' => [
                'Pulsa PLAY: suena el preset 01, COSMIC TRAX.',
                'Pulsa SEQ para generar otro patrón, o ENV, LFO y ARP para mutar el que suena. REC deshace.',
                'Gira K1 a K4 para cambiar el sonido. SELECT cambia de página y el menú de abajo te dice dónde estás.',
                'Pulsa una tecla mientras suena para transportar la línea.',
                'Pulsa SAVE dos veces: se guarda como preset con un nombre acid.',
            ],
            'El secuenciador' => [
                'Los patrones salen del generador del ATEK303 SEQ: grados de escala con su octava, ties, slides y acentos. SCALE y ROOT cambian la salida sin perder el patrón.',
                'Hasta 64 pasos en cuatro páginas de 16. En pantalla, la carretera del viaje dibuja el patrón: una raya por paso, la que suena bajo la bici.',
                'DENSITY, RANGE, ACCENTS y SLIDES regeneran el patrón desde la misma semilla en tiempo real: subir la densidad añade notas sin cambiar las que había.',
                'Con reloj MIDI externo sigue START, STOP y CONTINUE, a seis pulsos por paso, clavado con el DAW. CLK OFFSET (OPTIONS) lo adelanta o retrasa unos milisegundos para cuadrarlo con otra máquina.',
            ],
            'El editor de pasos' => [
                'EDIT lo abre. SELECT recorre los pasos y la página le sigue.',
                'K1 cambia la nota de semitono en semitono, K2 la octava, K3 el acento y el slide y K4 el gate (silencio, nota o tie). Una tecla pone la nota del paso y pasa al siguiente.',
                'ENV pone o quita el acento y LFO el slide. Un slide hacia la misma nota suena legato, como en un 303.',
                'OCT− mantenido y K4 cambian la longitud del patrón (de 1 a 64 pasos).',
            ],
            'El editor web' => [
                'Abre el editor en Chrome o Edge, conecta el FM-1 por USB y pulsa Connect FM-1: los 32 knobs salen en un panel y se mueven en los dos sentidos, y los LEDs siguen la página del FM-1.',
                'STEP EDIT es una hoja de patrón del 303 con los 64 pasos: haz clic o arrastra para pintar notas, octavas, ties, acentos y slides.',
                'PRESETS: cargar, guardar, renombrar (doble clic) y borrar, y guardarlos como archivos (.atek, uno; .atekbank, los 32). Con el botón derecho sobre un preset, todo a mano.',
                '¿Sin FM-1? Play it here: el mismo ATEK303 suena en el navegador (también en el móvil) y las teclas del ordenador tocan notas. Conecta un FM-1 y el editor pasa a él.',
            ],
            'Presets' => [
                '15 presets de fábrica y 32 huecos en la memoria del FM-1, con copia de seguridad interna: un corte de luz a mitad de guardar no los pierde.',
                'Cada preset guarda el patrón (con su semilla y mutaciones), la voz, los efectos, el tempo, la escala, la raíz y la octava.',
                'Gira PRESETS para abrir la lista: el cursor carga cada preset al pasar. Sonando, el cambio espera al final del patrón, como en un 303 (NEXT). ENV dos veces borra el seleccionado y HOME cierra la lista.',
                'Los presets se pueden copiar al ordenador y devolver desde el navegador (página Backup) o desde el editor web.',
            ],
            'OPTIONS (GLO, u OCT− + HOME)' => [
                'COLOR: los seis colores de los módulos de Animatek para VCV Rack.',
                'MIDI: canales de entrada y salida, las notas del secuenciador y el reloj de salida, los knobs como CC 74 a 77 (KNOB CC OUT) y CLK OFFSET.',
                'FINE TUNING: el mismo menú del ATEK303 de VCV (anchura de pulso, caídas del oscilador, drive del filtro, tiempo de slide, auto-legato, saturaciones, deriva analógica y unidad) y CUTOFF MIN: el fondo del corte en 314 Hz (el del 303), 60 o 30 Hz.',
                'Las opciones son del aparato, no de los presets, y se guardan al cerrar.',
            ],
            'MIDI' => [
                'Entrada por USB y por el minijack TRS: con el secuenciador parado, las notas tocan la voz (velocidad 100 o más: acento; notas solapadas: slide); sonando, transportan el patrón.',
                'CC 74 cutoff, 75 resonancia, 76 env mod, 77 decay, 78 accent, 79 tune y 80 wave.',
                'Salida solo por USB (el minijack es de entrada): las teclas y las notas del secuenciador (acento con velocidad 127) y, si se activan, el reloj y los knobs.',
            ],
        ],
        'install_title' => 'Instalación',
        'install'  => [
            'Instálalo desde The Firmware Hub, o desde el navegador con nuestro instalador (Chrome o Edge, por USB), o descarga el archivo .fwsc de la release ' . $v . ' en GitHub.',
            'Probado en un FM-1 real: se instala desde el firmware oficial V15 y desde otro firmware, y se puede salir de él. Lleva la vía de actualización de la comunidad, así que siempre se puede instalar otro encima o volver al oficial de M-VAVE.',
            'Al actualizar se conservan tus presets y tus OPTIONS.',
        ],
        'credits_title' => 'Créditos y licencia',
        'credits'  => [
            'ATEK303 para FM-1 es software libre (GPL-3.0) de Animatek.',
            'La voz parte de Open303, de Robin Schmidt (licencia MIT).',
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
        return get_theme_file_uri( 'images/atek303-fm1-' . $name . '.png' );
    };
    $icon_links = [
        [ 'icon' => 'play', 'url' => $links['play'], 'label' => $c['links'][0], 'external' => true ],
        [ 'icon' => 'sliders', 'url' => $links['editor'], 'label' => $c['links'][1], 'external' => true ],
        [ 'icon' => 'download', 'url' => $links['fwsc'], 'label' => $c['links'][2] ],
        [ 'icon' => 'plug', 'url' => $links['hub'], 'label' => $c['links'][3], 'external' => true ],
        [ 'icon' => 'doc', 'url' => $links['cheat'], 'label' => $c['links'][4], 'external' => true ],
        [ 'icon' => 'notes', 'url' => $links['release'], 'label' => $c['links'][5], 'external' => true ],
        [ 'icon' => 'code', 'url' => $links['code'], 'label' => $c['links'][6], 'external' => true ],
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
            <section id="manual" class="sw-bloque" style="border-top:0">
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
