<?php
/**
 * Template Name: Taller online — Bitwig
 *
 * Muestra en directo del curso de Bitwig (page-curso-bitwig-studio.php). Mientras no haya fecha
 * la página no vende: recoge interesados y se les avisa por correo.
 */

$cadena = [
    [
        'name'   => 'Proyecto y pistas',
        'role'   => 'Bitwig configurado de forma sana y un mapa claro: Arranger, Launcher, Browser y dónde va cada cosa.',
        'sesion' => 1,
    ],
    [
        'name'   => 'Clips',
        'role'   => 'Tu primer loop con clips MIDI y de audio, y cuándo usar el Launcher y cuándo el Arranger.',
        'sesion' => 1,
    ],
    [
        'name'   => 'Polymer',
        'role'   => 'El sinte de Bitwig como puerta a la síntesis: un bajo y un lead tuyos, no presets.',
        'sesion' => 1,
    ],
    [
        'name'   => 'Note Operators',
        'role'   => 'Probabilidad, repeticiones y velocidad para que el loop deje de sonar pegado.',
        'sesion' => 2,
    ],
    [
        'name'   => 'Moduladores',
        'role'   => 'LFO, Random, Steps: modular en vez de automatizar, y un primer vistazo a The Grid.',
        'sesion' => 2,
    ],
];

$temario = [
    [
        'num'    => 'Sesión 1',
        'title'  => 'Tu loop, con tus sonidos',
        'bloques' => [
            [
                'min'  => '15 min',
                'name' => 'Bitwig sin perderse',
                'desc' => 'El mapa de la interfaz y una configuración sana: dónde guarda cada cosa, audio, latencia y una plantilla de inicio que te ahorra pasos cada vez.',
            ],
            [
                'min'  => '25 min',
                'name' => 'Pistas, Browser y clips',
                'desc' => 'Tipos de pista, cadenas de dispositivos y tu primer loop con clips. Launcher o Arranger: para qué sirve cada uno, sin pelearse con ellos.',
            ],
            [
                'min'  => '40 min',
                'name' => 'Polymer: tus propios sonidos',
                'desc' => 'Oscilador, filtro y envolvente en el sinte nativo de Bitwig. Diseñamos un bajo y un lead para el loop, entendiendo qué hace cada mando.',
            ],
            [
                'min'  => '10 min',
                'name' => 'Guardar y dejar tarea',
                'desc' => 'Guardas el proyecto y te llevas dos o tres cosas concretas que probar antes de la segunda sesión.',
            ],
        ],
    ],
    [
        'num'    => 'Sesión 2',
        'title'  => 'Que respire, y exportarlo',
        'bloques' => [
            [
                'min'  => '15 min',
                'name' => 'Repaso de proyectos y dudas',
                'desc' => 'Miramos lo que ha montado cada uno, desatascamos lo que se haya atragantado y comparamos soluciones distintas al mismo problema.',
            ],
            [
                'min'  => '15 min',
                'name' => 'Note Operators',
                'desc' => 'Probabilidad, recurrence y repeat: el mismo clip suena distinto cada vuelta sin que parezca un error.',
            ],
            [
                'min'  => '20 min',
                'name' => 'Moduladores',
                'desc' => 'LFO, Random y Steps sobre cualquier parámetro. Por qué modular no es automatizar, y un primer vistazo a The Grid para ver hasta dónde llega esto.',
            ],
            [
                'min'  => '10 min',
                'name' => 'Exportamos',
                'desc' => 'Dejamos el loop terminado y lo exportamos sin clipping, para quedarte con un audio tuyo.',
            ],
        ],
    ],
];

$para_quien = [
    'Gente que acaba de llegar a Bitwig, o que lo tiene y siempre acaba perdida entre menús.',
    'Si vienes de Ableton u otro DAW: vas a reconocer muchas cosas y a ver qué hace distinto Bitwig.',
    'No hace falta saber de síntesis: se explica cada mando al tocarlo.',
];

$que_llevas = [
    'Tu proyecto de Bitwig con un loop propio, guardado y tuyo, para seguir trabajándolo.',
    'El audio exportado, hecho en la segunda sesión.',
    'Un bajo y un lead diseñados por ti en Polymer, en vez de presets.',
    'Lo que se reutiliza siempre: Note Operators y moduladores sobre cualquier parámetro.',
    'Tus dudas resueltas en directo, con nombre y apellidos.',
];

$faq = [
    [
        'q' => '¿Cuándo es exactamente y cuánto cuesta?',
        'a' => 'Todavía no hay fecha ni precio cerrados. Si te apuntas a la lista de espera, te escribo en cuanto estén, antes de anunciarlo en ningún otro sitio.',
    ],
    [
        'q' => '¿Tiene que ver con el curso de Bitwig?',
        'a' => 'Sí: es una muestra en directo de lo que enseño en el curso «Bitwig desde CERO», que está ahora en producción. Si tienes el curso o lo compras, el taller te va a salir más barato; el detalle lo cuento cuando abra las plazas.',
    ],
    [
        'q' => '¿Necesito saber algo antes?',
        'a' => 'No. Empezamos por un proyecto vacío y se explica cada cosa al usarla. Si nunca has abierto Bitwig, este es justo el sitio.',
    ],
    [
        'q' => '¿Qué necesito tener?',
        'a' => 'Bitwig Studio instalado, un ordenador, auriculares o altavoces, y conexión para el Zoom. No hace falta ningún plugin aparte. Si tienes una edición reducida de Bitwig y no sabes si te vale, escríbeme y lo miramos.',
    ],
    [
        'q' => '¿Es en directo o son vídeos?',
        'a' => 'En directo, las dos sesiones, por Zoom. Puedes interrumpir y preguntar cuando quieras: de eso se trata.',
    ],
    [
        'q' => '¿Cuánta gente vamos a ser?',
        'a' => 'Veinte como mucho. El taller está pensado para que dé tiempo a mirar lo que ha hecho cada uno en la segunda sesión.',
    ],
];

get_header();
?>
<div id="primary" class="atk-home">

    <section class="atk-wrap atk-entrada atk-venta">
        <div>
            <p class="atk-rotulo">Taller online en directo</p>
            <h1>De un proyecto vacío a un loop <em>que respira.</em></h1>
            <p class="atk-hero__intro">Dos sesiones de Bitwig por Zoom: montamos un loop propio con tus sonidos, le damos vida con modulación y lo exportamos. Con tiempo para tus dudas.</p>
            <p class="atk-fecha">Dos sesiones · En directo por Zoom · 20 personas como mucho</p>
        </div>
        <aside class="atk-puerta atk-plan atk-plan--fuerte" id="lista-de-espera">
            <h2 class="atk-subtitulo">Te aviso cuando abra plazas</h2>
            <p>Aún no hay fecha ni precio. Apuntarte no te reserva ni te cobra nada.</p>
            <?php get_template_part( 'template-parts/brevo-form-bitwig', null, [ 'etiqueta' => 'Tu email', 'boton' => 'Avísame' ] ); ?>
            <p class="atk-plan__nota">Entras en la lista de Bitwig: solo te escribo de Bitwig y te das de baja con un clic.</p>
        </aside>
    </section>

    <section class="atk-wrap atk-banda">
        <div class="atk-cab"><h2>Lo que sales construyendo</h2></div>
        <ol class="atk-pasos atk-pasos--cinco">
            <?php foreach ( $cadena as $m ) : ?>
                <li><h3><?php echo esc_html( $m['name'] ); ?></h3><p><?php echo esc_html( $m['role'] ); ?></p><p class="atk-fecha">Sesión <?php echo (int) $m['sesion']; ?></p></li>
            <?php endforeach; ?>
        </ol>
    </section>

    <?php foreach ( $temario as $s ) : ?>
        <section class="atk-wrap atk-banda atk-dos">
            <div><p class="atk-rotulo"><?php echo esc_html( $s['num'] ); ?></p><h2><?php echo esc_html( $s['title'] ); ?></h2></div>
            <dl class="atk-temas">
                <?php foreach ( $s['bloques'] as $b ) : ?>
                    <div><dt><?php echo esc_html( $b['name'] ); ?></dt><dd><?php echo esc_html( $b['desc'] ); ?> <b><?php echo esc_html( $b['min'] ); ?>.</b></dd></div>
                <?php endforeach; ?>
            </dl>
        </section>
    <?php endforeach; ?>

    <section class="atk-wrap atk-banda atk-duo atk-encaje">
        <div><h2>Para quién es</h2><ul class="atk-lista"><?php foreach ( $para_quien as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul>
            <p>Si ya produces en Bitwig con soltura, se te va a quedar corto.</p></div>
        <div><h2>Qué te llevas</h2><ul class="atk-lista"><?php foreach ( $que_llevas as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul></div>
    </section>

    <section class="atk-wrap atk-banda atk-dos">
        <div><h2>Preguntas</h2><p>¿No quieres esperar? El curso <a class="atk-enlace" href="<?php echo esc_url( home_url( '/curso-bitwig-studio/' ) ); ?>">Bitwig desde CERO</a> ya está abierto.</p></div>
        <div class="atk-cursos atk-dudas">
            <?php foreach ( $faq as $i ) : ?><details><summary><?php echo esc_html( $i['q'] ); ?></summary><p><?php echo esc_html( $i['a'] ); ?></p></details><?php endforeach; ?>
        </div>
    </section>
</div>
<?php
get_footer();
