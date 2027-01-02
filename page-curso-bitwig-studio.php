<?php
/**
 * Template Name: Curso Bitwig Early Access
 *
 * El precio y las fases salen de inc/animatek-cursos.php; cobra SureCart (inc/animatek-tienda.php).
 * Hay un solo botón de compra, en la caja de la derecha.
 */
require_once get_theme_file_path( 'inc/animatek-cursos.php' );

// Datos de la barra de progreso agrupados por fases. Edita aquí los porcentajes según avance el curso.
$bitwig_fases = [
    [
        'titulo' => 'Fase 1 — Fundamentos',
        'bloques' => [
            ['label' => '0. Setup inicial: ubicaciones y configuración', 'value' => 30],
            ['label' => '1. Funcionamiento básico de Bitwig',            'value' => 0],
            ['label' => '2. Pistas y Browser',                            'value' => 0],
            ['label' => '3. Clips y primer ejemplo',                      'value' => 0],
        ],
    ],
    [
        'titulo' => 'Fase 2 — Síntesis y modulación',
        'bloques' => [
            ['label' => '4. Polymer',         'value' => 0],
            ['label' => '5. Note Operators',  'value' => 0],
            ['label' => '6. Moduladores',     'value' => 0],
        ],
    ],
    [
        'titulo' => 'Fase 3 — The Grid y Sampler',
        'bloques' => [
            ['label' => '7. The Grid — entrada rápida',  'value' => 0],
            ['label' => '8. Sampler',                    'value' => 0],
            ['label' => '9. The Grid — patches prácticos', 'value' => 0],
        ],
    ],
    [
        'titulo' => 'Fase 4 — Cierre',
        'bloques' => [
            ['label' => '10. Automatizaciones y cierre', 'value' => 0],
            ['label' => 'Proyecto final',                'value' => 0],
        ],
    ],
];

// Total global a partir de todos los bloques de todas las fases.
$bitwig_all = array_merge(...array_column($bitwig_fases, 'bloques'));
$bitwig_total = (int) round(array_sum(array_column($bitwig_all, 'value')) / max(1, count($bitwig_all)));

$bitwig_pago = animatek_producto( 'bitwig-desde-cero' )['pago'] ?? home_url( '/tienda/' );

$curso  = animatek_cursos()['bitwig'];
$precio = animatek_curso_precio( $curso );

$bloques = [
    ['n' => '00', 'titulo' => 'Setup inicial: ubicaciones y configuración', 'texto' => 'Ubicaciones de Bitwig (proyectos, biblioteca, paquetes, plugins, samples, caché), audio engine, latencia, MIDI y plantilla de inicio. Empiezas con Bitwig configurado de forma sana.'],
    ['n' => '01', 'titulo' => 'Funcionamiento básico de Bitwig',           'texto' => 'Mapa de la interfaz: Arranger, Launcher, Inspector, Browser, dispositivos, mezclador, transporte y navegación. Entiendes dónde está cada cosa.'],
    ['n' => '02', 'titulo' => 'Pistas y Browser',                          'texto' => 'Tipos de pistas, carga de instrumentos y efectos, Browser, cadenas de dispositivos y ruteo básico. Sabes dónde vive el sonido en tu proyecto.'],
    ['n' => '03', 'titulo' => 'Clips y primer ejemplo',                    'texto' => 'Clips MIDI/audio, escenas, Launcher vs Arranger y creación de tu primer loop musical completo.'],
    ['n' => '04', 'titulo' => 'Polymer',                                   'texto' => 'El sinte nativo de Bitwig como puerta de entrada a la síntesis: oscilador, filtro, envolvente, modulación. Diseñas tu primer bajo, lead y pad propios.'],
    ['n' => '05', 'titulo' => 'Note Operators',                            'texto' => 'Probabilidad, recurrence, occurrence, repeat y velocity para que tus clips dejen de sonar a "loop pegado" y respiren.'],
    ['n' => '06', 'titulo' => 'Moduladores',                               'texto' => 'Macro, LFO, Steps, Random, ADSR, Expressions. Modulación vs automatización, asignación correcta y ejemplos para dar vida a cualquier parámetro.'],
    ['n' => '07', 'titulo' => 'The Grid: entrada rápida',                  'texto' => 'Qué es The Grid, tipos (Poly, FX, Note), señales básicas y primer patch que suena. Llegas con base de síntesis y modulación, así que el salto al modular es natural.'],
    ['n' => '08', 'titulo' => 'Sampler',                                   'texto' => 'Sampler como instrumento creativo: cargar, recortar, afinar, modular y construir tus propios kits o texturas a partir de audio.'],
    ['n' => '09', 'titulo' => 'The Grid: patches prácticos',               'texto' => 'Sinte sustractivo más completo, bajo acid, drone/ambient, percusión, FX Grid y Note Grid. Patches útiles, organizados y con macros para directo.'],
    ['n' => '10', 'titulo' => 'Automatizaciones y cierre',                 'texto' => 'Automatizaciones de pista, de clip y en tiempo real, transiciones, limpieza y export sin clipping. Conviertes el loop del curso en una mini-pieza terminada.'],
    ['n' => '★',  'titulo' => 'Proyecto final',                            'texto' => 'Mini-pieza de 60–90 segundos usando todo lo anterior: pistas, clips, Polymer o Sampler propio, al menos un patch de Grid, Note Operators, moduladores y automatizaciones.'],
];

$incluye = [
    'Acceso al curso <strong>Bitwig desde CERO</strong> conforme se publiquen los bloques.',
    'Todas las actualizaciones de la primera edición incluidas.',
    'Precio fundador antes de que suba al precio final.',
    '<strong>Plantilla Bitwig Starter de Animatek</strong> (Bloque 0–2 ya configurados).',
    'Pack de presets <strong>Polymer Starter</strong> y <strong>Grid Starter</strong> conforme se publiquen los bloques 4 y 7/9.',
    '<strong>Mini-kit Sampler</strong> para el bloque 8.',
    'Posibilidad de enviar dudas para priorizar lecciones.',
    'Acceso a ejemplos / proyectos descargables cuando estén disponibles.',
];

$faqs = [
    ['¿El curso está terminado?', 'No. Está en producción. Por eso esta página es una preventa / Early Access con precio fundador reducido.'],
    ['¿En qué orden voy a aprender?', 'El curso sigue una ruta de creación musical real: primero dejas Bitwig configurado (Bloque 0), entiendes la interfaz (1), creas pistas y clips (2–3), diseñas tus propios sonidos en Polymer (4), das vida a tus loops con Note Operators (5) y moduladores (6), entras en The Grid (7), exploras Sampler (8), profundizas en Grid (9) y cierras con automatizaciones y una mini-pieza propia (10 + proyecto final).'],
    ['¿Por qué Polymer y los moduladores van antes de The Grid?', 'Para que cuando llegues a The Grid ya sepas qué es un oscilador, un filtro, una envolvente y una modulación. El salto al modular deja de ser traumático: solo cambia el formato visual, no los conceptos.'],
    ['¿El precio va a subir?', 'Sí. Hay tres fases claras: Early Access fundador a 29€ mientras el curso está en producción, semana de lanzamiento a 39€ durante aproximadamente 7 días, y precio final a 50€. La subida no es una sorpresa: se avisa antes y está explicado en la página.'],
    ['¿Por qué cuesta menos ahora?', 'Porque el curso todavía se está construyendo. Entras antes, pagas menos y recibes las actualizaciones conforme se publiquen.'],
    ['¿Qué pasa si compro ahora?', 'Tendrás acceso al curso y recibirás las lecciones conforme se publiquen. Las actualizaciones de la primera edición estarán incluidas.'],
    ['¿Cuándo estará completo?', 'La idea es publicarlo por bloques. El progreso se actualiza en esta página con la barra de avance.'],
    ['¿Necesito saber Bitwig antes?', 'No. El curso empieza por Bloque 0 (configuración inicial) y Bloque 1 (mapa de la interfaz) antes de tocar nada musical.'],
    ['¿Necesito saber síntesis modular?', 'No, aunque si vienes de VCV Rack te resultará familiar. Polymer prepara los conceptos antes y The Grid se explica desde cero.'],
    ['¿Es solo para The Grid?', 'No. The Grid es una parte importante (dos bloques: entrada rápida y patches prácticos), pero antes trabajaremos toda la base de Bitwig: configuración, interfaz, pistas, clips, Polymer, Note Operators y moduladores.'],
    ['¿Habrá proyectos descargables?', 'Sí: plantilla Bitwig Starter, presets Polymer Starter, presets Grid Starter, mini-kit Sampler y proyecto final de ejemplo, conforme avancen los bloques.'],
    ['¿Puedo pedir temas o dudas?', 'Sí. Una ventaja del Early Access es que puedes enviar dudas para ayudar a priorizar lecciones.'],
];

$encaja = [
    'Has abierto Bitwig y te has sentido un poco perdido.',
    'Vienes de Ableton, FL Studio, Logic u otro DAW y quieres entender la lógica de Bitwig.',
    'Te interesa The Grid, pero no quieres saltar al vacío sin entender antes el programa.',
    'Quieres producir música electrónica con un flujo más modular y flexible.',
    'Quieres aprender desde la práctica, no desde una lista infinita de funciones.',
];
$no_encaja = [
    'Buscas un curso avanzado de mezcla o mastering.',
    'Quieres solo trucos rápidos sin entender el fondo.',
    'Ya dominas Bitwig a nivel avanzado y The Grid en profundidad.',
];

get_header();
?>
<div id="primary" class="atk-home">

    <section class="atk-wrap atk-entrada atk-venta">
        <div>
            <p class="atk-miga"><a href="<?php echo esc_url( home_url( '/academia/' ) ); ?>">Cursos</a> / Bitwig</p>
            <h1>Aprende Bitwig <em>desde CERO.</em></h1>
            <p class="atk-hero__intro">Un curso práctico para entender Bitwig desde la base y crear música electrónica con un flujo claro y propio, sin perderte entre menús, clips y cables virtuales.</p>
            <p class="atk-aviso"><b>El curso todavía no está completo.</b> Lo estoy creando en público y puedes ver el progreso bloque a bloque. Si entras ahora pagas precio fundador y recibes las lecciones conforme se publican.</p>
            <div class="atk-hero__acciones">
                <a class="atk-enlace" href="#temario">Ver el temario</a>
                <a class="atk-enlace" href="#lista-interesados">Prefiero que me avises</a>
            </div>
        </div>
        <aside class="atk-plan atk-plan--fuerte" id="comprar" aria-label="Comprar el curso">
            <img src="<?php echo esc_url( $curso['imagen'] ); ?>" alt="" width="960" height="640">
            <?php if ( ! empty( $curso['mio'] ) ) : ?>
                <h2 class="atk-subtitulo">Ya tienes este curso</h2>
                <a class="atk-boton" href="<?php echo esc_url( $curso['url'] ); ?>"><?php echo esc_html( $curso['cta'] ); ?></a>
            <?php else : ?>
                <p class="atk-precio"><?php echo esc_html( $precio['importe'] ); ?> <small>precio fundador</small></p>
                <dl class="atk-fases">
                    <?php foreach ( $curso['fases'] as [ $importe, $cuando ] ) : ?>
                        <div><dt><?php echo esc_html( $cuando ); ?></dt><dd><?php echo esc_html( $importe ); ?></dd></div>
                    <?php endforeach; ?>
                </dl>
                <div class="atk-comprar"><a href="<?php echo esc_url( $bitwig_pago ); ?>">Comprar el curso</a></div>
                <p class="atk-plan__nota">Pago único, con todas las actualizaciones de la primera edición.</p>
                <p class="atk-curso__dudas">¿Dudas antes de comprar? <a href="<?php echo esc_url( home_url( '/contacto/#cita' ) ); ?>">Escríbeme</a></p>
            <?php endif; ?>
        </aside>
    </section>

    <section class="atk-wrap atk-banda atk-dos" id="progreso">
        <div>
            <p class="atk-rotulo">Progreso</p>
            <h2>Cómo va el curso: <?php echo (int) $bitwig_total; ?>&nbsp;%</h2>
            <p>Lo creo por bloques. Aquí ves en qué punto está cada parte y qué viene después.</p>
            <p>Sí, como Brandon Sanderson con sus novelas, pero con moduladores, clips y The Grid.</p>
            <a class="atk-enlace" href="<?php echo esc_url( home_url( '/cursos/' . $curso['slug'] . '/' ) ); ?>">Ver las clases publicadas</a>
        </div>
        <div class="atk-avance">
            <?php foreach ( $bitwig_fases as $fase ) : ?>
                <h3><?php echo esc_html( $fase['titulo'] ); ?></h3>
                <ul>
                    <?php foreach ( $fase['bloques'] as $item ) : ?>
                        <li style="--v:<?php echo (int) $item['value']; ?>%"><span><?php echo esc_html( $item['label'] ); ?></span><b><?php echo (int) $item['value']; ?>&nbsp;%</b></li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="atk-wrap atk-banda atk-dos" id="temario">
        <div>
            <h2>Temario</h2>
            <p>De la primera vez que abres Bitwig a tu primera pieza con The Grid. 11 bloques en el orden real en que se aprende.</p>
        </div>
        <div class="atk-cursos atk-dudas">
            <?php foreach ( $bloques as $i => $b ) : ?>
                <details<?php echo 0 === $i ? ' open' : ''; ?>><summary><span class="atk-num"><?php echo esc_html( $b['n'] ); ?></span><?php echo esc_html( $b['titulo'] ); ?></summary><p><?php echo esc_html( $b['texto'] ); ?></p></details>
            <?php endforeach; ?>
        </div>
    </section>

    <?php get_template_part( 'template-parts/block-encaje', null, [ 'si' => $encaja, 'no' => $no_encaja ] ); ?>

    <section class="atk-wrap atk-banda atk-dos">
        <div>
            <h2>Qué recibes al entrar ahora</h2>
            <p>No compras una biblioteca cerrada: es acceso anticipado a una formación que crece bloque a bloque.</p>
        </div>
        <ul class="atk-lista">
            <?php foreach ( $incluye as $i ) : ?><li><?php echo wp_kses( $i, [ 'strong' => [] ] ); ?></li><?php endforeach; ?>
        </ul>
    </section>

    <section class="atk-wrap atk-banda atk-dos">
        <div><img class="atk-retrato" src="<?php echo esc_url( get_theme_file_uri( 'images/sobre-mi/bitwig-trainer.webp' ) ); ?>" width="874" height="825" loading="lazy" alt="Javier Melgar con el diploma de Bitwig Certified Trainer"></div>
        <div class="atk-relato">
            <h2>Bitwig explicado desde la música, no desde el manual</h2>
            <p>Soy Javi Melgar, Animatek. Llevo más de 25 años haciendo música electrónica y soy <a class="atk-enlace" href="https://www.bitwig.com/certified/javier-melgar-39/" target="_blank" rel="noopener">Bitwig Certified Trainer</a>. También desarrollo módulos para VCV Rack y trabajo desde una mentalidad modular: entender la señal y construir desde dentro.</p>
            <p>Este curso no va de memorizar todos los botones. Va de entender cómo piensa Bitwig para que puedas producir con más claridad.</p>
        </div>
    </section>

    <section class="atk-wrap atk-banda atk-puerta" id="lista-interesados">
        <div class="atk-puerta__caja">
            <div class="atk-puerta__texto">
                <h2>¿Prefieres esperar un poco?</h2>
                <p>Apúntate y te aviso cuando haya nuevos bloques, demos gratuitas y fecha de lanzamiento.</p>
            </div>
            <div><?php get_template_part( 'template-parts/brevo-form-bitwig', null, [ 'etiqueta' => 'Tu email', 'boton' => 'Avísame' ] ); ?></div>
        </div>
    </section>

    <section class="atk-wrap atk-banda atk-dos">
        <div><h2>Preguntas frecuentes</h2></div>
        <div class="atk-cursos atk-dudas">
            <?php foreach ( $faqs as [ $q, $a ] ) : ?>
                <details><summary><?php echo esc_html( $q ); ?></summary><p><?php echo esc_html( $a ); ?></p></details>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?php
get_footer();
