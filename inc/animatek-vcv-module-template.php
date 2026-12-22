<?php

require_once __DIR__ . '/animatek-vcv-catalog.php';

function animatek_vcv_modules_data(): array {
    $modules = [
        'uzz-vcv' => [
            'title' => 'UZZ',
            'subtitle' => '16-Step Sequencer',
            'badge' => 'VCV Rack · 2.5.0 · Free & Pro',
            'slug' => '/ultimate-ztep-zequencer-vcvrack/',
            'library_url' => 'https://library.vcvrack.com/Animatek/UZZ',
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/UZZ_UZZ-X_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/UZZ_UZZ-X_Manual_ES.md',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => 'https://animatek.net/wp-content/uploads/2026/06/UZZ_ancha.webp',
            'alt' => 'UZZ sequencer for VCV Rack',
            'intro' => 'Secuenciador de 16 pasos para VCV Rack 2.x. Temporización precisa, improvisación estructurada y flexibilidad modular: cada paso tiene Pitch, Octava, Duración, Mod1/Mod2 y Prob/Pulse.',
            'lead' => [],
            'features_title' => '',
            'features' => [],
            'manual_sections' => [],
            'inputs' => [],
            'outputs' => [],
        ],
        'unit-d' => [
            'title' => 'UNIT-D',
            'subtitle' => 'Deterministic Generative Sequencer',
            'badge' => 'VCV Rack · 2.5.4 · 12 HP',
            'slug' => '/unit-d/',
            'library_url' => 'https://library.vcvrack.com/Animatek/UnitDistanceSeq',
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/UNIT-D_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/UNIT-D_Manual_ES.md',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => 'https://animatek.net/wp-content/uploads/2026/06/Unit-d_imagen.webp',
            'alt' => 'UNIT-D module for VCV Rack',
            'intro' => 'UNIT-D convierte una estructura geométrica en música: genera una nube 2D de nodos, conecta puntos según una regla de distancia y transforma el recorrido por ese grafo en pitch, gates, accents y modulación X/Y.',
            'lead' => [
                'No es un generador aleatorio descontrolado. Con el mismo seed y los mismos parámetros, UNIT-D repite la misma estructura, así que permite explorar patrones vivos sin perder la posibilidad de volver a una frase concreta.',
                'Está pensado para melodías generativas, líneas modulares semi-repetitivas, contrapunto, material polifónico y patches donde pitch, acento y modulación salen de una misma lógica.',
            ],
            'features_title' => 'Concepto musical',
            'features' => [
                ['Puntos = estados musicales', 'Cada nodo del grafo representa una posible nota o estado del patrón.'],
                ['Líneas = transiciones', 'Las conexiones marcan por dónde puede moverse el walker en cada pulso de reloj.'],
                ['X/Y como modulación', 'La posición del nodo genera voltajes relacionados para timbre, filtro, FM, decay o cualquier destino CV.'],
                ['Densidad como energía', 'El número de conexiones controla acentos, movimiento y complejidad musical.'],
                ['LOCK gradual', 'Congela progresivamente frases de 16 o 32 pasos, hacia delante o hacia atrás.'],
                ['Polifonía', 'Modo contextual de 1 a 8 voces con seed compartido o grafos por voz.'],
            ],
            'manual_sections' => [
                ['Quick start', 'Clock a CLK, V/O a un oscilador, GATE a una envolvente, ACC a amplitud/filtro, y X/Y a parámetros tímbricos.'],
                ['Shape', 'SEED, NODES, RADIUS, TOL y DENS definen la geometría base.'],
                ['Traversal', 'WALK, LOCK, GDEN y GLEN definen cómo se interpreta la geometría en el tiempo.'],
                ['Musical reading', 'RNG, V/O, ACC, X e Y deciden cómo el recorrido se convierte en sonido.'],
            ],
            'inputs' => ['CLK', 'RST', 'SEED CV', 'DENS CV'],
            'outputs' => ['V/O', 'GATE', 'ACC', 'X CV', 'Y CV'],
            'video_url' => 'https://www.youtube.com/embed/6QuFSR8-g50',
            'video_title' => 'UNIT-D en el resumen de módulos de Omri Cohen',
            'video_quote' => 'Omri Cohen destacó UNIT-D en su resumen de módulos.',
            'video_date' => 'Julio 2026',
        ],
        'multi' => [
            'title' => 'MULTI',
            'subtitle' => '10HP Expander for OXI-CV / ONE',
            'badge' => 'VCV Rack · 2.5.4 · 10 HP',
            'slug' => '/multi/',
            'library_url' => 'https://library.vcvrack.com/Animatek/OxiCvExp',
            'manual_url' => 'https://animatek.net/oxi-cv/',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => 'https://animatek.net/wp-content/uploads/2026/06/MultExpander.webp',
            'alt' => 'MULTI expander for OXI-CV in VCV Rack',
            'intro' => 'MULTI es el expander de 10 HP para OXI-CV/ONE. Añade ocho tracks configurables con salidas independientes de V/Oct, Gate y Velocity para trabajar en modos Multitrack y Matriceal.',
            'lead' => [
                'Debe colocarse inmediatamente a la derecha del módulo principal para establecer el enlace de expander.',
                'Refleja la configuración activa de tracks y convierte el flujo MIDI del Oxi One en salidas CV multipista dentro de VCV Rack.',
            ],
            'features_title' => 'Qué añade MULTI',
            'features' => [
                ['8 tracks configurables', 'Cada track expone V/Oct, Gate y Velocity de forma independiente.'],
                ['Modo Multitrack', 'Ideal para secuenciar varias voces o instrumentos desde Oxi One.'],
                ['Modo Matriceal', 'Pensado para explotar los modos avanzados del controlador con salidas separadas.'],
                ['Enlace automático', 'Comunicación por expander link al colocarlo junto a OXI-CV/ONE.'],
            ],
            'manual_sections' => [
                ['Colocación', 'MULTI debe ir inmediatamente a la derecha de OXI-CV/ONE.'],
                ['Configuración', 'Los tracks activos se reflejan desde el módulo principal.'],
                ['Uso típico', 'Patch de 8 voces, drums, capas melódicas o control multipista desde Oxi One.'],
            ],
            'inputs' => [],
            'outputs' => ['8x V/OCT', '8x GATE', '8x VELOCITY'],
        ],
        'oxi-cv' => [
            'title' => 'OXI-CV',
            'subtitle' => 'MIDI-to-CV bridge for Oxi One',
            'badge' => 'VCV Rack · 2.5.0 · 6 HP + MULTI expander',
            'slug' => '/oxi-cv/',
            'library_url' => 'https://library.vcvrack.com/Animatek/OxiCv',
            'manual_url' => 'https://animatek.net/oxi-cv/',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => 'https://animatek.net/wp-content/uploads/2026/06/OxiCVancha.webp',
            'alt' => 'OXI-CV module for VCV Rack',
            'intro' => 'OXI-CV es un conversor MIDI-to-CV de 6 HP diseñado para el secuenciador Oxi One, con soporte para Mono, Poly, Chord, Multitrack y Matriceal.',
            'lead' => [
                'Convierte el flujo MIDI del Oxi One en señales V/Oct, Gate, Velocity, CC, Clock, CLK/n y Run dentro de VCV Rack.',
                'El expander MULTI amplía OXI-CV con ocho tracks configurables y salidas independientes de V/Oct, Gate y Velocity.',
            ],
            'features_title' => 'OXI-CV + MULTI',
            'features' => [
                ['V/Oct, Gate, Velocity', 'Salidas principales para controlar una voz desde Oxi One.'],
                ['8 CC outputs', 'Ocho salidas de Control Change con CC configurable por slot.'],
                ['Clock, CLK/n y Run', 'Reloj, divisiones de reloj y transporte sincronizado.'],
                ['MULTI expander', '8 tracks adicionales con V/Oct, Gate y Velocity independientes.'],
            ],
            'manual_sections' => [
                ['OXI-CV', 'Usa el módulo principal para Mono, Poly, Chord y control MIDI-to-CV compacto.'],
                ['MULTI', 'Coloca el expander inmediatamente a la derecha para modos Multitrack y Matriceal.'],
                ['Patch típico', 'Oxi One controla melodía, clocks, CCs y hasta 8 voces separadas dentro de VCV Rack.'],
            ],
            'inputs' => ['MIDI from Oxi One'],
            'outputs' => ['V/OCT', 'GATE', 'VELOCITY', '8x CC', 'CLOCK', 'CLK/n', 'RUN', 'MULTI tracks'],
        ],
        'apc40-ctrl' => [
            'title' => 'APC40 CTRL',
            'subtitle' => 'Akai APC40 MIDI-to-CV Bridge',
            'badge' => 'VCV Rack · 2.5.4 · 13 HP',
            'slug' => '/apc40-ctrl/',
            'library_url' => 'https://library.vcvrack.com/Animatek/Apc40Ctrl',
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/APC40_CTRL_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/APC40_CTRL_Manual_ES.md',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => 'https://animatek.net/wp-content/uploads/2026/06/APC40.webp',
            'alt' => 'APC40 CTRL module for VCV Rack',
            'intro' => 'APC40 CTRL convierte los controles continuos del Akai APC40 en salidas CV dentro de VCV Rack, sin tener que remapear manualmente cada knob o fader.',
            'lead' => [
                'Captura Track Control, Device Control, Cue, Master, Crossfader y los ocho faders de canal.',
                'Cada control principal incluye attenuverter para escalar o invertir el voltaje antes de enviarlo al patch.',
            ],
            'features_title' => 'Mapa de controles',
            'features' => [
                ['Track Controls T1-T8', 'CC 48-55 en canal MIDI 1, con attenuverter por salida.'],
                ['Device Knobs D1-D8', 'CC 16-23 en canal MIDI 1, preparados para modulación directa.'],
                ['Cue, Master y Crossfader', 'CC 47, CC 14 y CC 11 con salida CV independiente.'],
                ['8 Channel Faders', 'Todos usan CC 7, pero en canales MIDI 1-8 para ocho salidas separadas.'],
            ],
            'manual_sections' => [
                ['Rango de salida', 'Los controles entregan 0-10 V antes del escalado/inversión.'],
                ['Canales', 'Los knobs escuchan en canal 1; la columna de faders usa canales 1-8.'],
                ['Uso típico', 'Control performativo de mezclas, sends, morphs, filtros o macros en Rack.'],
            ],
            'inputs' => ['MIDI from APC40'],
            'outputs' => ['T1-T8', 'D1-D8', 'CUE', 'MASTER', 'XFAD', 'F1-F8'],
        ],
        'blank-3' => [
            'title' => 'BLANK 3',
            'subtitle' => '3HP Animatek Blank Panel',
            'badge' => 'VCV Rack · 2.5.4 · 3 HP',
            'slug' => '/blank-3/',
            'library_url' => 'https://library.vcvrack.com/Animatek/Blank3',
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/BLANKS_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/BLANKS_Manual_ES.md',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => 'https://animatek.net/wp-content/uploads/2026/06/Blank.webp',
            'alt' => 'BLANK 3 panel for VCV Rack',
            'intro' => 'BLANK 3 es un panel blank de 3 HP para llenar huecos pequeños en tus patches de VCV Rack manteniendo el lenguaje visual de Animatek.',
            'lead' => [
                'Incluye artwork dark/light y un patrón sutil con logos Animatek animados a baja opacidad.',
                'Desde el menú contextual puedes pausar la animación globalmente para congelar el panel y reducir trabajo en reposo.',
            ],
            'features_title' => 'Utilidad visual',
            'features' => [
                ['3 HP', 'Formato pequeño para completar huecos estrechos.'],
                ['Dark / Light', 'Tema de panel seleccionable desde menú contextual.'],
                ['Animación sutil', 'Logos Animatek con movimiento lento y baja opacidad.'],
                ['Pause animation', 'Opción global para congelar la animación cuando prefieras un rack estático.'],
            ],
            'manual_sections' => [
                ['Uso', 'Añádelo como cualquier módulo de VCV Library para separar zonas del patch.'],
                ['Tema', 'Cambia entre panel claro y oscuro desde el menú contextual.'],
                ['Rendimiento', 'Usa Pause animation si quieres reducir actividad visual en patches grandes.'],
            ],
            'inputs' => [],
            'outputs' => [],
        ],
        'atek303' => [
            'title' => 'ATEK303',
            'subtitle' => 'Acid Synth Voice',
            'badge' => 'VCV Rack · 2.5.9 · 12 HP',
            // Sin página propia todavía: las tarjetas y el menú lateral enlazan al manual.
            'slug' => '',
            'page' => false,
            'library_url' => 'https://library.vcvrack.com/Animatek/ATEK303',
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/ATEK303_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/ATEK303_Manual_ES.md',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => get_theme_file_uri( 'images/vcv/atek303.webp' ),
            'alt' => 'ATEK303 synth voice for VCV Rack',
            'intro' => 'Voz acid monofónica inspirada en la TB-303: oscilador de sierra o cuadrada, filtro resonante, envolvente de decay, accent y slide. Todos los controles de sonido se modulan por CV.',
            'lead' => [],
            'features_title' => '',
            'features' => [],
            'manual_sections' => [],
            'inputs' => [],
            'outputs' => [],
        ],
        'atek303-seq' => [
            'title' => 'ATEK303 SEQ',
            'subtitle' => 'Acid Pattern Generator',
            'badge' => 'VCV Rack · 2.5.9 · 20 HP',
            // Sin página propia todavía: las tarjetas y el menú lateral enlazan al manual.
            'slug' => '',
            'page' => false,
            'library_url' => 'https://library.vcvrack.com/Animatek/ATEK303SEQ',
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/ATEK303SEQ_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/ATEK303SEQ_Manual_ES.md',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => get_theme_file_uri( 'images/vcv/atek303-seq.webp' ),
            'alt' => 'ATEK303 SEQ acid pattern generator for VCV Rack',
            'intro' => 'Generador de patrones acid de hasta 64 pasos para ATEK303 o cualquier voz. Patrones repetibles con semilla, editor de piano roll, importación de MIDI y mutaciones de ritmo, octava, acentos y slides.',
            'lead' => [],
            'features_title' => '',
            'features' => [],
            'manual_sections' => [],
            'inputs' => [],
            'outputs' => [],
        ],
        'cap' => [
            'title' => 'CAP',
            'subtitle' => 'Ducking VCA · Low-Pass Gate',
            'badge' => 'VCV Rack · 2.5.9 · 6 HP',
            // Sin página propia todavía: las tarjetas y el menú lateral enlazan al manual.
            'slug' => '',
            'page' => false,
            'library_url' => 'https://library.vcvrack.com/Animatek/SideChain',
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/CAP_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/CAP_Manual_ES.md',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => get_theme_file_uri( 'images/vcv/cap.webp' ),
            'alt' => 'CAP ducking VCA for VCV Rack',
            'intro' => 'VCA estéreo de ducking que baja el audio en cada trigger y lo recupera con profundidad, tiempo y variación ajustables. También funciona como filtro paso bajo o low-pass gate tipo vactrol, con pan por CV, y varias CAP juntas forman un mezclador sin cables.',
            'lead' => [],
            'features_title' => '',
            'features' => [],
            'manual_sections' => [],
            'inputs' => [],
            'outputs' => [],
        ],
        'bus' => [
            'title' => 'BUS',
            'subtitle' => 'Mixer for CAP',
            'badge' => 'VCV Rack · 2.5.9 · 4 HP',
            // Sin página propia todavía: las tarjetas y el menú lateral enlazan al manual.
            'slug' => '',
            'page' => false,
            'library_url' => 'https://library.vcvrack.com/Animatek/CapBus',
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/BUS_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/BUS_Manual_ES.md',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => get_theme_file_uri( 'images/vcv/bus.webp' ),
            'alt' => 'BUS mixer for CAP in VCV Rack',
            'intro' => 'La salida de mezcla de una fila de CAP: envío y retorno estéreo para un efecto, WET, pan con CV, fader con medidor estéreo y un nombre que se rellena con el efecto conectado. Un BUS cierra su fila, así que una CAP detrás empieza otra en paralelo.',
            'lead' => [],
            'features_title' => '',
            'features' => [],
            'manual_sections' => [],
            'inputs' => [],
            'outputs' => [],
        ],
        'adsrtek' => [
            'title' => 'ADSRTEK',
            'subtitle' => 'Measured ADSR/AD Envelope',
            'badge' => 'VCV Rack · 2.5.9 · 8 HP',
            // Sin página propia todavía: las tarjetas y el menú lateral enlazan al manual.
            'slug' => '',
            'page' => false,
            'library_url' => 'https://library.vcvrack.com/Animatek/AdsrTek',
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/ADSRtek_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/ADSRtek_Manual_ES.md',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => get_theme_file_uri( 'images/vcv/adsrtek.webp' ),
            'alt' => 'ADSRTEK envelope for VCV Rack',
            'intro' => 'Envolvente ADSR y AD modelada sobre medidas de un modular virtual analógico clásico de los 90: su tabla de tiempos, sus ataques log, lineal y exponencial y sus decays secos. Polifónica, con CV en cada etapa, VCA integrado y pantalla que enseña la etapa en curso.',
            'lead' => [],
            'features_title' => '',
            'features' => [],
            'manual_sections' => [],
            'inputs' => [],
            'outputs' => [],
        ],
        'filtertek' => [
            'title' => 'FILTERTEK',
            'subtitle' => 'Measured Multimode Filter',
            'badge' => 'VCV Rack · 2.5.9 · 8 HP',
            // Sin página propia todavía: las tarjetas y el menú lateral enlazan al manual.
            'slug' => '',
            'page' => false,
            'library_url' => 'https://library.vcvrack.com/Animatek/FilterTek',
            'manual_url' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/FILTERtek_Manual_EN.md',
            'manual_url_es' => 'https://github.com/animatek/UZZ-VCV-RACK/blob/main/Manuals/FILTERtek_Manual_ES.md',
            'source_url' => 'https://github.com/animatek/UZZ-VCV-RACK',
            'image' => get_theme_file_uri( 'images/vcv/filtertek.webp' ),
            'alt' => 'FILTERTEK multimode filter for VCV Rack',
            'intro' => 'Filtro multimodo modelado sobre medidas del mismo modular: paso bajo, banda, alto y rechazo de banda a 12 o 24 dB/oct, con su resonancia, control de ganancia y su saturación dura. Estéreo y polifónico, con curva de respuesta en directo, V/oct y CV de corte y resonancia.',
            'lead' => [],
            'features_title' => '',
            'features' => [],
            'manual_sections' => [],
            'inputs' => [],
            'outputs' => [],
        ],
    ];

    return animatek_vcv_catalog_extend( $modules );
}

/**
 * La ruta de arriba de las páginas de software («Software › VCV Rack › UZZ»). Sustituye al
 * menú de pastillas que repetía todos los productos en cada página. El botón EN/ES lo pone
 * cada página a su lado, como antes.
 */
function animatek_vcv_modules_nav( string $current_slug, string $locale = 'es' ): void {
    $is_en   = 'en' === $locale;
    $suffix  = $is_en ? '-eng' : '';
    $current = preg_replace( '/-eng(?=$|\/)/', '', $current_slug );

    $software = [ 'Software', home_url( '/software' . $suffix . '/' ) ];
    $nme      = [ 'Animatek NME', home_url( '/animatek-nme' . $suffix . '/' ) ];
    $vcv      = [ 'VCV Rack', animatek_vcv_category_url( $is_en ) ];

    $trails = [
        'animatek-nme'                    => [ $software, [ 'Animatek NME', '' ] ],
        'animatek-nme/manual'             => [ $software, $nme, [ $is_en ? 'Manual' : 'Manual', '' ] ],
        'g1-emu'                          => [ $software, [ 'G1-Emu', '' ] ],
        'ultimate-ztep-zequencer'         => [ $software, [ 'Ableton Live', '' ], [ 'UZZ', '' ] ],
        'ultimate-ztep-zequencer-vcvrack' => [ $software, $vcv, [ 'UZZ', '' ] ],
        'oxi-cv'                          => [ $software, $vcv, [ 'ONE', '' ] ],
    ];
    $trail = $trails[ $current ] ?? [ $software ];
    ?>
    <nav class="animatek-software-ruta flex flex-wrap items-center gap-2 text-base font-semibold text-slate-500 dark:text-slate-400" aria-label="<?php echo esc_attr( $is_en ? 'Breadcrumb' : 'Ruta' ); ?>">
        <?php foreach ( $trail as $n => [ $label, $url ] ) : ?>
            <?php if ( $n > 0 ) : ?><span aria-hidden="true">›</span><?php endif; ?>
            <?php if ( $url ) : ?>
                <a href="<?php echo esc_url( $url ); ?>" class="text-primary hover:underline dark:text-sky-300"><?php echo esc_html( $label ); ?></a>
            <?php else : ?>
                <span aria-current="page"><?php echo esc_html( $label ); ?></span>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    <?php
}

/**
 * Where a module links to: its own page, its ficha under /software/vcv-rack/ (`catalog`),
 * or, for MULTI, its section of the ONE page (`link`).
 */
function animatek_vcv_module_url( array $item, bool $is_en ): string {
    if ( ! empty( $item['link'] ) ) {
        return home_url( $item['link'][ $is_en ? 1 : 0 ] );
    }
    if ( ! empty( $item['catalog'] ) ) {
        return animatek_vcv_category_url( $is_en ) . $item['catalog'] . '/';
    }
    return home_url( $is_en ? rtrim( $item['slug'], '/' ) . '-eng/' : $item['slug'] );
}

function animatek_vcv_module_en_copy( string $module_slug ): array {
    $copy = [
        'uzz-vcv' => [
            'intro' => '16-step sequencer for VCV Rack 2.x. Precise timing, structured improvisation and modular flexibility: every step has Pitch, Octave, Duration, Mod1/Mod2 and Prob/Pulse.',
        ],
        'multi' => [
            'intro' => 'MULTI is the 10HP expander for OXI-CV/ONE. It adds eight configurable tracks with independent V/Oct, Gate and Velocity outputs for Multitrack and Matriceal modes.',
        ],
        'unit-d' => [
            'intro' => 'UNIT-D turns geometry into music: it creates a seeded 2D cloud of nodes, connects points using a distance rule, and turns graph traversal into pitch, gates, accents and X/Y modulation.',
            'lead' => [
                'It is not an uncontrolled random source. With the same seed and the same settings, UNIT-D repeats the same structure, so you can explore living patterns without losing the ability to return to a phrase.',
                'It is built for generative melodies, semi-repetitive modular lines, counterpoint, polyphonic material and patches where pitch, accent and modulation come from one shared logic.',
            ],
            'features_title' => 'Musical concept',
            'features' => [
                ['Points = musical states', 'Each graph node represents a possible note or pattern state.'],
                ['Lines = transitions', 'Connections define where the walker can move on each clock pulse.'],
                ['X/Y as modulation', 'Node position generates related voltages for timbre, filters, FM, decay or any CV destination.'],
                ['Density as energy', 'The number of connections controls accents, movement and musical complexity.'],
                ['Gradual LOCK', 'Progressively freezes 16 or 32-step phrases, forward or reverse.'],
                ['Polyphony', 'Context-menu polyphony from 1 to 8 voices, with shared seed or per-voice graphs.'],
            ],
            'manual_sections' => [
                ['Quick start', 'Patch clock to CLK, V/O to an oscillator, GATE to an envelope, ACC to amplitude/filter, and X/Y to timbral parameters.'],
                ['Shape', 'SEED, NODES, RADIUS, TOL and DENS define the base geometry.'],
                ['Traversal', 'WALK, LOCK, GDEN and GLEN define how that geometry is played over time.'],
                ['Musical reading', 'RNG, V/O, ACC, X and Y decide how traversal becomes sound.'],
            ],
            'video_title' => 'UNIT-D in Omri Cohen\'s module roundup',
            'video_quote' => 'Omri Cohen featured UNIT-D in his module roundup.',
            'video_date' => 'July 2026',
        ],
        'apc40-ctrl' => [
            'intro' => 'APC40 CTRL converts the continuous controls of the Akai APC40 into CV outputs inside VCV Rack, without manually remapping every knob or fader.',
            'lead' => [
                'It captures Track Control, Device Control, Cue, Master, Crossfader and the eight channel faders.',
                'Each main control includes an attenuverter so the voltage can be scaled or inverted before it reaches the patch.',
            ],
            'features_title' => 'Control map',
            'features' => [
                ['Track Controls T1-T8', 'CC 48-55 on MIDI channel 1, with one attenuverter per output.'],
                ['Device Knobs D1-D8', 'CC 16-23 on MIDI channel 1, ready for direct modulation.'],
                ['Cue, Master and Crossfader', 'CC 47, CC 14 and CC 11 with independent CV outputs.'],
                ['8 Channel Faders', 'All use CC 7, but on MIDI channels 1-8 for eight separate outputs.'],
            ],
            'manual_sections' => [
                ['Output range', 'Controls output 0-10 V before scaling or inversion.'],
                ['Channels', 'Knobs listen on channel 1; the fader column uses channels 1-8.'],
                ['Typical use', 'Performance control for mixes, sends, morphs, filters or macros in Rack.'],
            ],
        ],
        'oxi-cv' => [
            'intro' => 'OXI-CV is a 6HP MIDI-to-CV bridge designed for the Oxi One sequencer, covering Mono, Poly, Chord, Multitrack and Matriceal modes.',
            'lead' => [
                'It converts the Oxi One MIDI stream into V/Oct, Gate, Velocity, CC, Clock, CLK/n and Run signals inside VCV Rack.',
                'The MULTI expander extends OXI-CV with eight configurable tracks and independent V/Oct, Gate and Velocity outputs.',
            ],
            'features_title' => 'OXI-CV + MULTI',
            'features' => [
                ['V/Oct, Gate, Velocity', 'Main outputs for controlling one voice from Oxi One.'],
                ['8 CC outputs', 'Eight Control Change outputs with configurable CC number per slot.'],
                ['Clock, CLK/n and Run', 'Clock, clock divisions and synchronized transport.'],
                ['MULTI expander', '8 additional tracks with independent V/Oct, Gate and Velocity outputs.'],
            ],
            'manual_sections' => [
                ['OXI-CV', 'Use the main module for Mono, Poly, Chord and compact MIDI-to-CV control.'],
                ['MULTI', 'Place the expander immediately to the right for Multitrack and Matriceal modes.'],
                ['Typical patch', 'Oxi One controls melody, clocks, CCs and up to 8 separate voices inside VCV Rack.'],
            ],
        ],
        'blank-3' => [
            'intro' => 'BLANK 3 is a 3HP blank panel for filling small gaps in VCV Rack patches while keeping the Animatek visual language.',
            'lead' => [
                'It includes dark/light artwork and a subtle low-opacity animated Animatek logo pattern.',
                'From the context menu, the animation can be paused globally to freeze the panel and reduce idle visual activity.',
            ],
            'features_title' => 'Visual utility',
            'features' => [
                ['3 HP', 'Small format for narrow empty spaces.'],
                ['Dark / Light', 'Panel theme selectable from the context menu.'],
                ['Subtle animation', 'Animatek logos drift slowly at low opacity.'],
                ['Pause animation', 'Global option to freeze animation when you prefer a static rack.'],
            ],
            'manual_sections' => [
                ['Use', 'Add it like any VCV Library module to separate patch zones.'],
                ['Theme', 'Switch between light and dark panel from the context menu.'],
                ['Performance', 'Use Pause animation if you want to reduce visual activity in large patches.'],
            ],
        ],
        'atek303' => [
            'intro' => 'Monophonic acid voice inspired by the TB-303: saw or square oscillator, resonant filter, decay envelope, accent and slide. Every sound control takes CV.',
        ],
        'atek303-seq' => [
            'intro' => 'Acid pattern generator of up to 64 steps for ATEK303 or any voice. Repeatable seeded patterns, a piano-roll editor, MIDI file import, and mutations of rhythm, octave, accents and slides.',
        ],
        'cap' => [
            'intro' => 'Stereo ducking VCA that dips the audio on every trigger and recovers with adjustable depth, timing and variation. It also works as a lowpass filter or vactrol-style low-pass gate, has pan with CV, and CAPs side by side chain into a mixer without cables.',
        ],
        'bus' => [
            'intro' => 'The mix output for a row of CAPs: a stereo send and return for an effect, WET, pan with CV, a fader with a stereo meter and a name that fills in with the patched effect. A BUS closes its row, so a CAP after it starts a parallel one.',
        ],
        'adsrtek' => [
            'intro' => 'ADSR and AD envelope modelled on measurements of a classic 90s virtual-analogue modular: its time table, its log, linear and exponential attacks and its snappy decays. Polyphonic, with CV over every stage, a built-in VCA and a display showing the current stage.',
        ],
        'filtertek' => [
            'intro' => 'Multimode filter modelled on measurements of the same modular: lowpass, bandpass, highpass and band reject at 12 or 24 dB/oct, with its resonance, gain control and hard saturation. Stereo and polyphonic, with a live response curve, V/oct and CV over cutoff and resonance.',
        ],
    ];

    return array_replace( $copy[ $module_slug ] ?? [], animatek_vcv_catalog_en( $module_slug ) );
}

/** UNIT-D, APC40 CTRL y BLANK 3 (y sus -eng) usan la ficha del catálogo, como los demás. */
function animatek_vcv_module_render( string $module_slug, string $locale = 'es' ): void {
    animatek_vcv_ficha_render( $module_slug, $locale );
}
