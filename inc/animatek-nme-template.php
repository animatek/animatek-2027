<?php

function animatek_nme_render_page( string $locale = 'es' ): void {
    if ( ! function_exists( 'animatek_vcv_modules_nav' ) ) {
        require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
    }

    $is_en = 'en' === $locale;

    $patreon_url = 'https://www.patreon.com/c/animatek';
    $github_url  = 'https://github.com/animatek/Animatek-NME';
    // Pago único en la tienda (SureCart): el botón va directo al pago; la ficha explica qué se compra
    $producto    = animatek_producto( 'animatek-nme' );
    $product_url = home_url( '/products/animatek-nme/' );
    $buy_url     = $producto['pago'] ?? $product_url;
    $precio      = $producto['precio'] ?? 19;
    $image_url   = 'https://animatekcursos.s3.us-east-2.amazonaws.com/web/NME-029-web.jpg';

    $copy = $is_en ? [
        'template_badge' => 'BETA IN DEVELOPMENT · OPEN SOURCE',
        'lang_label' => 'ES',
        'lang_url' => home_url( '/animatek-nme/' ),
        'hero_text' => 'A modern, native, open-source editor for the legendary Clavia Nord Modular G1, rebuilt from scratch with JUCE/C++. Runs on Windows, macOS and Linux with no Java or legacy runtime required.',
        'buy' => 'Buy now · €' . $precio,
        'buy_note' => 'One-time purchase: ready-to-run builds for Windows, macOS and Linux, updates included. Or build it yourself for free from GitHub.',
        'buy_more' => 'What you get',
        'patreon' => 'Support on Patreon',
        'github' => 'View on GitHub',
        'manual' => 'Read the manual',
        'manual_url' => '/animatek-nme-eng/manual/',
        'disclaimer' => 'Nord Modular is a trademark of Clavia DMI AB. This project is an independent, community-developed editor and is not affiliated with or endorsed by Clavia.',
        'intro_title' => 'What is Animatek NME?',
        'intro_kicker' => 'Native editor · G1 workflow · current systems',
        'intro_lead' => 'A modern control room for the Nord Modular G1: patch editing, hardware communication and bank management rebuilt as one native desktop tool.',
        'intro_points' => [
            'Revives the original Nomad-style patch workflow without old Java runtimes.',
            'Edits .pch patches, modules, cables, morphs, MIDI CCs and hardware knob assignments.',
            'Open source (GPLv3): build it for free, or get the ready-to-run builds in the store or on Patreon.',
        ],
        'stack_title' => 'Technical stack',
        'sections' => [
            'Canvas & navigation' => [
                'Poly/Common modular canvas - pixel-oriented visual patch editing, split like the original editor.',
                'Zoom & pan - canvas zoom, smooth navigation and cable visibility tools.',
                'Enhanced QuickAdd - fast module search, relevance-ranked results and double-click on empty canvas.',
                'Search tags - all 110 modules include hand-written synonyms such as lp, hp, vca, s&h, glide, bitcrush, wah, acid, arpeggio and sidechain.',
                'Favorites - gold-starred modules appear first and persist across sessions.',
                'Multi-selection and fast editing - drag & drop, copy, paste, duplicate and duplicate with cables.',
                '.pch snippets - reusable module groups dragged directly into the canvas.',
                'Full Undo/Redo - modules, cables, parameters, morphs and renames; multi-module operations undo in one step.',
                'Your own shortcuts - change any key in Help → Keyboard Shortcuts; if it is taken, NME offers to swap them.',
                'Zen and Performance views - F6 hides the panels, Shift+F6 leaves only what you play; C hides or shows every cable.',
            ],
            'Modules & visuals' => [
                '110 rendered modules - knobs, sliders, displays and custom components.',
                '382 audited connectors - 1:1 mapping against module descriptors; connector direction and shape derived from descriptors.',
                '43 corrected jacks - jack colours now match their signal type.',
                'Consistent signal colours - audio, control and logic remain recognizable across jacks and cables.',
                'Themes for the whole app - Animatek, Mono (black, white, greys and one blue), a Nord Classic close to Clavia\'s editor and more, plus community themes, a colour editor and an optional Hardware look.',
                'A clean interface - thin outlines instead of boxes, and interface size up to 200 % for 4K screens.',
                'Context-aware icons and displays - waveform shapes, Hz, degrees, BPM, seconds or ratios depending on context.',
                'Cable tools - shake function for overlapping cables and indicators for hidden cables.',
                'Module presets - named parameter snapshots for any module, recalled from the Inspector in one undo step and shared as plain-text .pchp packs.',
                'Per-module DSP cost - shown in the Add Module menu, the browser, Quick Add and the Inspector, with F10 to label the whole patch at once.',
            ],
            'Parameters, morphs and patch management' => [
                'Bidirectional real-time editing - knobs, sliders and buttons synchronized with the synth.',
                'Values on hover - every control reads out in its own units while you point at it or drag it.',
                'Patch-wide readouts - F5, F7, F8, F9 and F10 label values, morph groups, knob assignments, MIDI CCs and DSP cost across the patch.',
                'Morphs and assignments - edit morphs, hardware knobs and MIDI CC mappings from the editor.',
                'Parameter Lock - protect parameters during initialization and randomization.',
                'Patch Mutator - breeds new sounds the way the G2\'s does: mutate, randomize, interpolate and cross, with 8 variations per slot.',
                'Randomize / Initialize - musical randomization with automatic exclusions for morphs, mutes and volumes.',
                'Patch Settings - voices, keyboard/velocity range, pedal, bend range, portamento, octave shift and retrigger.',
                'Snapshots / variations - 8 patch states per slot with interpolation, stored in a .var sidecar so the .pch stays byte-standard.',
            ],
            'Synth communication' => [
                'Full MIDI SysEx - connection, port auto-detection and state synchronization.',
                'Multi-Slot A/B/C/D support - each slot has independent patch state and undo history, and lives in its own tiled sub-window inside the main window.',
                'Several synths at once - real G1s and G1-Emu instances in the same window; the emulator connects over a direct link, without MIDI ports.',
                'Micro Modular - recognised on connect, with its one slot, its three knobs and its slot sets.',
                'G1-Mods - the new module types of a G1-Mods OS, offered only to a synth that has it.',
                'Patch Browser - browse synth memory and local disk presets.',
                '891 patch slots - 9 banks x 99 slots.',
                'Banks straight to the synth\'s memory - as Clavia\'s editor does, .pchList included; save to disk and backup all 9 banks into the library.',
                'OS update over MIDI - Device → Update Synth OS installs an OS image you bring.',
                'Play from the computer keyboard - notes and octaves from the keys, with the Mutator open too.',
                '.pch import/export - compatible with classic patch workflows.',
                'Connection watchdog - recovers stuck fetch states after front-panel bank/patch changes.',
                'Controller Snapshot - sends current MIDI CC assignment values for sequencing and recording workflows.',
            ],
        ],
        'floaters_title' => 'Floating windows',
        'floaters' => [
            'Knob Floater - live overview of 18 assignable knobs + Pedal, On/Off and Aftertouch. Interactive, synced and undoable.',
            'Keyboard Floater - virtual keyboard that plays the synth through the editor protocol, with DRONE and REPEAT modes.',
            'Patch Notes Floater - free-text patch notes saved inside .pch files under [Notes]. Monospaced font for ASCII tables.',
            'Floaters you can resize - the Knob Floater, the Patch Mutator and the Keyboard Floater scale from their corner, from 60 % to 150 %.',
        ],
        'beta_title' => 'Beta log',
        'beta_date' => '0.29.0 · December 6, 2026',
        'teaser_title' => 'What is coming next',
        'teaser' => 'Floaters that remember their size and position, the VST3/CLAP plugin tried in more DAWs, and more G1-Mods modules, plus whatever the testing on real racks turns up. Animatek NME is not just about opening old patches again; it is about making the Nord Modular G1 comfortable in a modern setup.',
        'cta_title' => 'Do you own a Nord Modular G1 and want to try the new editor?',
        'cta_body' => 'Animatek NME is in active beta development. Buy the ready-to-run builds once (€19, updates included), get them as a Patreon supporter, or build it yourself from the code on GitHub.',
        'cta_patreon' => 'Become a supporter',
        'image_alt' => 'Animatek NME Nord Modular G1 editor screenshot',
    ] : [
        'template_badge' => 'BETA EN DESARROLLO · OPEN SOURCE',
        'lang_label' => 'EN',
        'lang_url' => home_url( '/animatek-nme-eng/' ),
        'hero_text' => 'Un editor moderno, nativo y open-source para el legendario Clavia Nord Modular G1, reconstruido desde cero con JUCE/C++. Funciona en Windows, macOS y Linux sin depender de Java ni de entornos legacy.',
        'buy' => 'Comprar ya · ' . animatek_euros( $precio ),
        'buy_note' => 'Pago único: instaladores listos para Windows, macOS y Linux, con las actualizaciones incluidas. O compílalo gratis desde GitHub.',
        'buy_more' => 'Qué incluye',
        'patreon' => 'Apoyar en Patreon',
        'github' => 'Ver en GitHub',
        'manual' => 'Leer el manual',
        'manual_url' => '/animatek-nme/manual/',
        'disclaimer' => 'Nord Modular es una marca registrada de Clavia DMI AB. Este proyecto es un editor independiente desarrollado por la comunidad y no está afiliado ni respaldado por Clavia.',
        'intro_title' => '¿Qué es Animatek NME?',
        'intro_kicker' => 'Editor nativo · workflow G1 · sistemas actuales',
        'intro_lead' => 'Una sala de control moderna para el Nord Modular G1: edición de patches, comunicación con el hardware y gestión de bancos reunidas en una app de escritorio nativa.',
        'intro_points' => [
            'Recupera el flujo de trabajo tipo Nomad sin depender de runtimes Java antiguos.',
            'Edita patches .pch, módulos, cables, morphs, MIDI CCs y asignaciones de knobs físicos.',
            'Open source (GPLv3): compílalo gratis, o llévate los instaladores listos en la tienda o en Patreon.',
        ],
        'stack_title' => 'Stack técnico',
        'sections' => [
            'Canvas & navegación' => [
                'Canvas modular Poly/Common - edición visual orientada a píxel, separando áreas Poly y Common como en el editor original.',
                'Zoom & pan - zoom de canvas, navegación fluida y herramientas de visibilidad de cables.',
                'QuickAdd mejorado - búsqueda rápida de módulos, resultados ordenados por relevancia y doble clic en canvas vacío.',
                'Tags de búsqueda - los 110 módulos incluyen sinónimos escritos a mano: lp, hp, vca, s&h, glide, bitcrush, wah, acid, arpeggio y sidechain.',
                'Favoritos - módulos fijados con estrella dorada, listados primero y persistentes entre sesiones.',
                'Multi-selección y edición rápida - drag & drop, copiar, pegar, duplicar y duplicar cadenas con cables.',
                'Snippets .pch - grupos reutilizables de módulos como snippets arrastrables.',
                'Undo/Redo completo - módulos, cables, parámetros, morphs y renombrados; las operaciones multi-módulo se deshacen en un solo paso.',
                'Tus propios atajos - cambia cualquier tecla en Help → Keyboard Shortcuts; si ya está cogida, NME te ofrece intercambiarlas.',
                'Vistas Zen y Performance - F6 esconde los paneles, Shift+F6 deja solo lo que tocas; C muestra u oculta todos los cables.',
            ],
            'Módulos & visual' => [
                '110 módulos renderizados - knobs, sliders, displays y componentes personalizados.',
                '382 conectores auditados - mapeo 1:1 contra descriptores de módulo; dirección y forma derivadas de los descriptores.',
                '43 jacks corregidos - colores ajustados para coincidir con el tipo de señal.',
                'Colores de señal coherentes - audio, control y lógica mantienen colores reconocibles en conectores y cables.',
                'Temas para toda la app - Animatek, Mono (negro, blanco, grises y un solo azul), un Nord Classic muy cerca del editor de Clavia y más, además de los temas de la comunidad, un editor de color y el aspecto Hardware opcional.',
                'Una interfaz limpia - contorno fino en vez de cajas, y tamaño de interfaz hasta el 200 % para pantallas 4K.',
                'Iconos y displays contextuales - formas de onda, valores en Hz, grados, BPM, segundos o ratios según el módulo.',
                'Cable tools - función shake para redistribuir cables solapados e indicadores para cables ocultos.',
                'Presets de módulo - instantáneas de parámetros con nombre para cualquier módulo, recuperables desde el Inspector en un solo paso de deshacer y compartibles como paquetes .pchp de texto plano.',
                'Coste de DSP por módulo - visible en el menú Add Module, el navegador, Quick Add y el Inspector, con F10 para etiquetar el patch entero de una vez.',
            ],
            'Parámetros, morphs y patch management' => [
                'Edición bidireccional en tiempo real - knobs, sliders y botones sincronizados con el sintetizador.',
                'Valores al pasar el cursor - cada control muestra su valor en sus propias unidades mientras lo apuntas o lo arrastras.',
                'Lecturas de patch completo - F5, F7, F8, F9 y F10 etiquetan valores, grupos de morph, asignaciones de knob, MIDI CC y coste de DSP en todo el patch.',
                'Morphs y asignaciones - edición de morphs, knobs de hardware y MIDI CC desde el editor.',
                'Parameter Lock - bloqueo de parámetros para protegerlos durante inicialización y randomización.',
                'Patch Mutator - cría sonidos nuevos como el del G2: mutar, randomizar, interpolar y cruzar, con 8 variaciones por slot.',
                'Randomize / Initialize - randomización musical con exclusiones automáticas de morphs, mutes y volúmenes.',
                'Patch Settings - control de voces, rango de teclado/velocity, pedal, bend range, portamento, octave shift y retrigger.',
                'Snapshots / variaciones - 8 estados de patch por slot con interpolación, guardados en un sidecar .var para que el .pch siga siendo estándar byte a byte.',
            ],
            'Comunicación con el sintetizador' => [
                'MIDI SysEx completo - conexión, auto-detección de puertos y sincronización de estado.',
                'Soporte Multi-Slot A/B/C/D - cada slot con patch e historial de undo independiente, y con su propia subventana en mosaico dentro de la ventana principal.',
                'Varios sintes a la vez - G1 reales e instancias de G1-Emu en la misma ventana; el emulador se conecta por enlace directo, sin puertos MIDI.',
                'Micro Modular - lo reconoce al conectar, con su único slot, sus tres knobs y sus slot sets.',
                'G1-Mods - los tipos de módulo nuevos de un OS G1-Mods, ofrecidos solo al sinte que lo tiene.',
                'Patch Browser - navegación por memoria del synth y presets locales.',
                '891 slots de patch - 9 bancos x 99 slots.',
                'Bancos directos a la memoria del sinte - como el editor de Clavia, .pchList incluido; guardar a disco y backup de los 9 bancos a la librería.',
                'Actualizar el OS por MIDI - Device → Update Synth OS instala la imagen de OS que tú pongas.',
                'Tocar desde el teclado del ordenador - notas y octavas con las teclas, también con el Mutator abierto.',
                'Import/export .pch - compatible con el flujo clásico de patches.',
                'Watchdog de conexión - recuperación de estados de fetch bloqueados tras cambios desde el panel frontal.',
                'Controller Snapshot - envío de valores actuales de asignaciones MIDI CC para grabación y secuenciación.',
            ],
        ],
        'floaters_title' => 'Ventanas flotantes',
        'floaters' => [
            'Knob Floater - vista de los 18 knobs asignables + Pedal, On/Off y Aftertouch. Interactivo, sincronizado y undoable.',
            'Keyboard Floater - teclado virtual que toca el synth mediante el protocolo del editor, con modos DRONE y REPEAT.',
            'Patch Notes Floater - notas de texto libre por patch guardadas dentro del .pch bajo [Notes]. Mantiene fuente monoespaciada para tablas ASCII.',
            'Flotantes que se redimensionan - el Knob Floater, el Patch Mutator y el Keyboard Floater escalan desde la esquina, del 60 % al 150 %.',
        ],
        'beta_title' => 'Beta log',
        'beta_date' => '0.29.0 · 6 diciembre 2026',
        'teaser_title' => 'Lo próximo',
        'teaser' => 'Que los flotantes recuerden su tamaño y su posición, probar el plugin VST3/CLAP en más DAWs y más módulos de G1-Mods, además de lo que vaya saliendo de las pruebas en racks reales. Animatek NME no busca solo volver a abrir patches antiguos; quiere convertir el Nord Modular G1 en un instrumento cómodo dentro de un setup moderno.',
        'cta_title' => '¿Tienes un Nord Modular G1 y quieres probar el nuevo editor?',
        'cta_body' => 'La beta de Animatek NME está en desarrollo activo. Compra los instaladores una vez (' . animatek_euros( $precio ) . ', actualizaciones incluidas), consíguelos apoyando en Patreon, o compílalo tú desde el código en GitHub.',
        'cta_patreon' => 'Convertirse en supporter',
        'image_alt' => 'Captura de Animatek NME para Nord Modular G1',
    ];

    $stack = $is_en ? [
        'JUCE / native C++' => 'A real desktop application, with no Java layer.',
        'Cross-platform' => 'Linux, Windows and macOS, including universal macOS arm64+x86_64 builds.',
        'MIDI SysEx' => 'Direct communication with the Nord Modular G1.',
        'VST3 / CLAP plugin' => 'The editor inside your DAW, with the slots\' patches saved in the project.',
        'Open Source' => 'Public code on GitHub and open issue tracking.',
        'Ready-to-run builds' => 'One-time purchase in the store, or through Patreon.',
    ] : [
        'JUCE / C++ nativo' => 'Aplicación de escritorio real, sin capa Java.',
        'Multiplataforma' => 'Linux, Windows y macOS, incluyendo binario universal macOS arm64+x86_64.',
        'MIDI SysEx' => 'Comunicación directa con el Nord Modular G1.',
        'Plugin VST3 / CLAP' => 'El editor dentro de tu DAW, con los patches de los slots guardados en el proyecto.',
        'Open Source' => 'Código público en GitHub y seguimiento de issues abierto.',
        'Instaladores listos' => 'Pago único en la tienda, o a través de Patreon.',
    ];

    $beta_items = $is_en ? [
        'A cleaner look - buttons, menus and fields drawn as thin outlines over the window instead of grey or black boxes, with the theme\'s accent for what is on.',
        'A proper right-click menu on a parameter - its name as a title, its module beside it, and ticks on the right in every menu.',
        'Apply in Editor Options - try a theme or a size without closing the window; Cancel goes back to what you last applied.',
        'Interface size up to 200 %, and never larger than your screen.',
        'Two new themes - Mono (black, white, greys and one blue) and a Nord Classic much closer to Clavia\'s editor. Animatek Rack is now simply Animatek.',
        'Floaters you can resize - the Knob Floater, the Patch Mutator and the Keyboard Floater scale from 60 % to 150 %.',
        'Change any shortcut - Help → Keyboard Shortcuts: click a key and press the new one. If it is taken, NME offers to swap them; Restore Defaults puts them all back.',
        'The computer keyboard plays with the Mutator open, and Duplicate puts the copy right below the original.',
        'Overlay labels in full - MIDI CC, assignment, value and DSP cost labels are no longer clipped.',
        'Safer sessions, banks and files - plugin state saved reliably from any DAW thread, store-to-bank refuses G1-Mods patches on a synth without that OS, and an old .var no longer comes back with an overwritten .pch.',
    ] : [
        'Un aspecto más limpio - botones, menús y campos dibujados con un contorno fino sobre la ventana en vez de cajas grises o negras, con el acento del tema para lo que está activo.',
        'Menú de clic derecho en un parámetro - con su nombre como título, su módulo al lado, y los ticks a la derecha en todos los menús.',
        'Apply en Editor Options - prueba un tema o un tamaño sin cerrar la ventana; Cancel vuelve a lo último que aplicaste.',
        'Tamaño de interfaz hasta el 200 %, y nunca más grande que tu pantalla.',
        'Dos temas nuevos - Mono (negro, blanco, grises y un solo azul) y un Nord Classic mucho más cerca del editor de Clavia. Animatek Rack pasa a llamarse Animatek.',
        'Flotantes que se redimensionan - el Knob Floater, el Patch Mutator y el Keyboard Floater escalan del 60 % al 150 %.',
        'Cambia cualquier atajo - Help → Keyboard Shortcuts: haz clic en una tecla y pulsa la nueva. Si ya está cogida, NME te ofrece intercambiarlas; Restore Defaults las devuelve todas.',
        'El teclado del ordenador toca con el Mutator abierto, y Duplicate pone la copia justo debajo del original.',
        'Etiquetas completas sobre el patch - las de MIDI CC, asignaciones, valores y coste de DSP ya no se cortan.',
        'Sesiones, bancos y archivos más seguros - el estado del plugin se guarda bien desde cualquier hilo del DAW, guardar en banco rechaza un patch con módulos G1-Mods en un sinte sin ese OS, y un .var viejo ya no vuelve con un .pch sobrescrito.',
    ];

    $t        = static fn( string $es, string $en ): string => $is_en ? $en : $es;
    $suffix   = $is_en ? '-eng' : '';
    $sections = $copy['sections'];
    $sections[ $copy['floaters_title'] ] = $copy['floaters'];

    ?>
    <div id="primary" class="atk-home atk-sw">
        <div class="sw-wrap">
            <?php animatek_software_top( [ [ 'Software', home_url( '/software' . $suffix . '/' ) ], [ 'Animatek NME', '' ] ], $copy['lang_url'], $is_en ); ?>

            <section class="sw-split">
                <div>
                    <span class="sw-kicker azul"><?php echo esc_html( $copy['template_badge'] ); ?></span>
                    <h1>Animatek NME</h1>
                    <p class="lead">Nord Modular Editor G1</p>
                    <p class="intro"><?php echo esc_html( $copy['hero_text'] ); ?></p>
                    <div class="sw-chips">
                        <span>Windows · macOS · Linux</span><span>VST3 / CLAP</span><span>GPLv3</span><span>v0.29</span>
                    </div>
                    <div class="sw-ctas">
                        <a class="sw-btn azul" href="<?php echo esc_url( $buy_url ); ?>"><?php echo esc_html( $copy['buy'] ); ?></a>
                        <a class="sw-btn sec" href="<?php echo esc_url( home_url( $copy['manual_url'] ) ); ?>"><?php echo esc_html( $copy['manual'] ); ?></a>
                        <a class="sw-btn sec" href="<?php echo esc_url( $patreon_url ); ?>" target="_blank" rel="noopener noreferrer">Patreon</a>
                        <a class="sw-btn sec" href="<?php echo esc_url( $github_url ); ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
                    </div>
                    <p class="sw-nota"><?php echo esc_html( $copy['buy_note'] ); ?> <a href="<?php echo esc_url( $product_url ); ?>"><?php echo esc_html( $copy['buy_more'] ); ?> →</a></p>
                </div>
                <figure>
                    <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $copy['image_alt'] ); ?>" fetchpriority="high">
                </figure>
            </section>

            <section class="sw-bloque">
                <h2><?php echo esc_html( $copy['intro_title'] ); ?></h2>
                <p class="sw-frase"><?php echo esc_html( $copy['intro_lead'] ); ?></p>
                <div class="sw-puntos">
                    <?php foreach ( $copy['intro_points'] as $point ) : ?>
                        <div><p><?php echo esc_html( $point ); ?></p></div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="sw-bloque">
                <h2><?php echo esc_html( $t( 'Novedades de la ', 'New in ' ) . $copy['beta_date'] ); ?></h2>
                <?php animatek_software_list( $beta_items ); ?>
            </section>

            <section class="sw-bloque sw-acord">
                <h2><?php echo esc_html( $t( 'Todo lo que hace', 'Everything it does' ) ); ?></h2>
                <?php foreach ( $sections as $heading => $items ) : ?>
                    <details>
                        <summary><?php echo esc_html( $heading ); ?> <span><?php echo esc_html( sprintf( $t( '%d funciones', '%d features' ), count( $items ) ) ); ?></span></summary>
                        <?php animatek_software_list( $items ); ?>
                    </details>
                <?php endforeach; ?>
            </section>

            <section class="sw-bloque">
                <h2><?php echo esc_html( $copy['stack_title'] ); ?></h2>
                <div class="sw-puntos">
                    <?php foreach ( $stack as $term => $description ) : ?>
                        <div><b><?php echo esc_html( $term ); ?></b><p><?php echo esc_html( $description ); ?></p></div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="sw-bloque">
                <h2><?php echo esc_html( $copy['teaser_title'] ); ?></h2>
                <p class="sw-texto"><?php echo esc_html( $copy['teaser'] ); ?></p>
            </section>

            <?php
            if ( ! $is_en ) {
                require_once get_theme_file_path( 'inc/animatek-labs.php' );
                animatek_puertas_render( 'nord' );
            }
            ?>

            <section class="sw-bloque">
                <h2><?php echo esc_html( $t( 'Novedades del G1 en tu correo', 'G1 news in your inbox' ) ); ?></h2>
                <div class="sw-lista-form"><?php get_template_part( 'template-parts/brevo-form-g1', null, [ 'locale' => $is_en ? 'en' : 'es', 'compact' => true ] ); ?></div>
            </section>

            <section class="sw-bloque sw-fin">
                <div class="sw-banda">
                    <div>
                        <h2><?php echo esc_html( $copy['cta_title'] ); ?></h2>
                        <p><?php echo esc_html( $copy['cta_body'] ); ?></p>
                    </div>
                    <div class="sw-ctas">
                        <a class="sw-btn azul" href="<?php echo esc_url( $buy_url ); ?>"><?php echo esc_html( $copy['buy'] ); ?></a>
                        <a class="sw-btn sec" href="<?php echo esc_url( $patreon_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $copy['cta_patreon'] ); ?></a>
                    </div>
                </div>
                <p class="sw-marca"><?php echo esc_html( $copy['disclaimer'] ); ?></p>
            </section>
        </div>
    </div>
    <?php
}
