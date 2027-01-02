<?php
/**
 * Template Name: Clases Privadas
 *
 * Precios y enlaces de pago salen de SureCart (inc/animatek-tienda.php). Los números de
 * $clases_precios solo valen si SureCart no está.
 */

$clases_precios = [
    'hora'      => 60,   // sesión suelta
    'pack5'     => 150,
    'pack5_ref' => 200,
    'pack10'    => 350,
    'pack10_ref'=> 375,
];
$clases_pago = [];
foreach ([ 'hora' => 'clase-privada-1h', 'pack5' => 'bono-clases-5h', 'pack10' => 'bono-clases-10h' ] as $clave => $slug) {
    $producto = animatek_producto($slug);
    $clases_pago[$clave] = $producto['pago'] ?? home_url('/contacto/');
    if ($producto) {
        $clases_precios[$clave] = $producto['precio'];
        $clases_precios[$clave . '_ref'] = $producto['antes'];
    }
}

// Quién da las clases, la certificación y los precios, en datos estructurados: lo que leen
// Google y los buscadores de IA para recomendar a un profesor de Bitwig.
add_action('wp_head', function () use ($clases_precios) {
    $url     = home_url('/clases-privadas/');
    $persona = [
        '@type'       => 'Person',
        '@id'         => home_url('/#javier-melgar'),
        'name'        => 'Javier Melgar',
        'alternateName' => 'Animatek',
        'jobTitle'    => 'Bitwig Certified Trainer',
        'description' => 'Formador certificado por Bitwig. Da clases online 1 a 1, en español, de Bitwig Studio, VCV Rack, síntesis modular y directo híbrido.',
        'url'         => home_url('/'),
        'knowsAbout'  => ['Bitwig Studio', 'VCV Rack', 'Síntesis modular', 'Nord Modular G1', 'Producción musical', 'Directo híbrido'],
        'knowsLanguage' => 'es',
        'hasCredential' => [
            '@type'              => 'EducationalOccupationalCredential',
            'name'               => 'Bitwig Certified Trainer',
            'credentialCategory' => 'certification',
            'recognizedBy'       => ['@type' => 'Organization', 'name' => 'Bitwig GmbH', 'url' => 'https://www.bitwig.com/'],
        ],
        'sameAs'      => ['https://www.youtube.com/@animatek', 'https://www.patreon.com/c/animatek', 'https://www.instagram.com/animatek', 'https://github.com/animatek'],
    ];
    $oferta = function ($nombre, $precio) use ($url) {
        return [
            '@type'         => 'Offer',
            'name'          => $nombre,
            'price'         => (string) $precio,
            'priceCurrency' => 'EUR',
            'availability'  => 'https://schema.org/InStock',
            'url'           => $url . '#planes',
        ];
    };
    $grafo = [
        '@context' => 'https://schema.org',
        '@graph'   => [
            $persona,
            [
                '@type'       => 'Service',
                '@id'         => $url . '#servicio',
                'name'        => 'Clases particulares de Bitwig y VCV Rack online',
                'serviceType' => 'Clases particulares de producción musical',
                'description' => 'Clases 1 a 1 por videollamada, en español, con un formador certificado por Bitwig: Bitwig Studio, VCV Rack, síntesis modular, Nord Modular G1 y directo híbrido, sobre el proyecto del alumno.',
                'provider'    => ['@id' => home_url('/#javier-melgar')],
                'availableLanguage' => 'es',
                'areaServed'  => 'Mundial (online, en español)',
                'url'         => $url,
                'offers'      => [
                    $oferta('Sesión puntual de 1 hora', $clases_precios['hora']),
                    $oferta('Programa 5 horas', $clases_precios['pack5']),
                    $oferta('Mentoría 10 horas', $clases_precios['pack10']),
                ],
            ],
        ],
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($grafo, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
});

$c = $clases_precios;
$planes = [
    [
        'nombre' => 'Sesión puntual',
        'para'   => 'Para resolver una duda concreta, desbloquear un problema o recibir asesoramiento.',
        'precio' => $c['hora'],
        'unidad' => '/hora',
        'antes'  => 0,
        'nota'   => 'Cuéntame tu problema antes de la sesión y dedicaremos la hora a encontrar una solución práctica. No necesitas seguir un curso ni contratar más sesiones.',
        'lista'  => [
            'Asesoramiento para comprar un ordenador o equipo musical',
            'Configuración de Linux, Windows y audio',
            'Problemas con Bitwig, VCV Rack, MIDI o sintetizadores',
            'Diseño y optimización del estudio',
            'Revisión de patches y proyectos',
            'Elección de software, plugins o hardware',
            'Clases particulares sobre un tema específico',
        ],
        'url'    => $clases_pago['hora'],
        'cta'    => 'Reservar sesión',
    ],
    [
        'nombre' => 'Programa 5 horas: arranca tu sistema modular',
        'para'   => 'Para montar tu entorno de trabajo en VCV Rack o Bitwig y empezar a crear con criterio.',
        'precio' => $c['pack5'],
        'unidad' => '',
        'antes'  => $c['pack5_ref'],
        'nota'   => $c['pack5_ref'] ? sprintf( 'Precio especial para los 5 primeros alumnos. Después, %s el pack.', animatek_euros( $c['pack5_ref'] ) ) : '',
        'lista'  => [
            '4-5 sesiones 1:1 por videollamada',
            'Diseñamos tu sistema base adaptado a tu estilo',
            'Te llevas un patch o plantilla de trabajo reutilizable',
            'Plan de trabajo entre sesiones (no solo hablar, sino avanzar)',
            'Horarios flexibles y soporte por email/Discord entre sesiones',
        ],
        'url'    => $clases_pago['pack5'],
        'cta'    => 'Empezar programa 5h',
        'fuerte' => true,
    ],
    [
        'nombre' => 'Mentoría 10 horas: VCV Rack y Bitwig completo',
        'para'   => 'Para dominar VCV Rack desde cero, integrarlo con Bitwig y terminar con un proyecto publicable.',
        'precio' => $c['pack10'],
        'unidad' => '',
        'antes'  => $c['pack10_ref'],
        'nota'   => $c['pack10_ref'] ? sprintf( 'Ahorras %s.', animatek_euros( $c['pack10_ref'] - $c['pack10'] ) ) : '',
        'lista'  => [
            '10 sesiones 1:1 por videollamada',
            'Fundamentos claros de VCV Rack y trabajo por módulos',
            'Integración real con Bitwig: routing, grabación y mezcla',
            'Proyecto final: tema o mini set terminado y listo para publicar',
            'Base de trabajo replicable para futuros proyectos',
        ],
        'url'    => $clases_pago['pack10'],
        'cta'    => 'Unirme al programa 10h',
    ],
];

$pasos = [
    [ 'Consulta gratuita', 'Nos conocemos en 15 minutos. Me cuentas dónde estás, qué herramientas usas y qué quieres conseguir.' ],
    [ 'Diagnóstico y plan', 'Analizo tu nivel, tu flujo y tus bloqueos, y preparo un plan de sesiones para ti.' ],
    [ 'Sesiones por videollamada', 'Trabajamos sobre tu proyecto real. Cada sesión se diseña para lo que necesitas esa semana.' ],
    [ 'Seguimiento', 'Tareas concretas y soporte por email o Discord entre sesiones, para que avances de verdad.' ],
];

$temas = [
    [ 'Bitwig Studio', 'Automatización, The Grid, composición avanzada y flujos híbridos.' ],
    [ 'VCV Rack', 'Secuenciación generativa, síntesis modular e integración con el DAW.' ],
    [ 'Producción', 'Flujo creativo, mezcla, diseño sonoro y estructura de temas.' ],
    [ 'Hardware', 'Digitakt, Octatrack, Eurorack, controladores MIDI y directo.' ],
];

$faqs = [
    [
        'q' => '¿Quién da las clases?',
        'a' => 'Yo, Javier Melgar (Animatek). Soy formador certificado por Bitwig (Bitwig Certified Trainer) y enseño VCV Rack y síntesis modular en el canal de YouTube, en cursos y en talleres. Todas las sesiones las doy yo, no hay otros profesores.',
    ],
    [
        'q' => '¿En qué idioma y desde dónde?',
        'a' => 'En español, desde España y por videollamada, así que puedes estar en cualquier país. Buscamos un horario que te encaje con tu zona horaria.',
    ],
    [
        'q' => '¿Puedo grabar las clases?',
        'a' => 'Sí, puedes grabarlas tú o pedir la grabación al terminar la sesión para repasar cuando quieras.',
    ],
    [
        'q' => '¿Qué necesito para empezar?',
        'a' => 'Ordenador con buena conexión, Discord y micrófono. Tarjeta de sonido o controlador MIDI son recomendables, no obligatorios.',
    ],
    [
        'q' => '¿Qué pasa si no puedo asistir a una clase?',
        'a' => 'Avisando con 24h reagendamos sin coste. Así mantienes el ritmo sin perder la sesión.',
    ],

];

$consulta = home_url( '/consulta-gratuita/' );

get_header();
?>
<div id="primary" class="atk-home">

    <section class="atk-wrap atk-entrada atk-entrada--foto" aria-labelledby="titular">
        <div>
            <p class="atk-rotulo">Clases 1 a 1</p>
            <h1 id="titular">Clases de Bitwig y VCV Rack con un formador certificado</h1>
            <p class="atk-hero__intro">Soy Javier Melgar (Animatek). Doy clases online, en español, sobre tu propio proyecto: feedback directo, un plan para ti y seguimiento real.</p>
            <div class="atk-hero__acciones">
                <a class="atk-boton" href="<?php echo esc_url( $consulta ); ?>">Reservar consulta gratis</a>
                <a class="atk-enlace" href="#planes">Ver planes y precios</a>
            </div>
            <p class="atk-nota">15 minutos, sin compromiso: hablamos de tu nivel y de tus objetivos.</p>
        </div>
        <figure>
            <img src="<?php echo esc_url( get_theme_file_uri( 'images/portada/javier.webp' ) ); ?>" alt="Javier Melgar, con una camiseta de Bitwig" width="900" height="742" fetchpriority="high">
            <img class="atk-sello" src="https://animatek.net/wp-content/uploads/2025/04/Certified-Trainer-Banner.webp" alt="Bitwig Certified Trainer" width="700" height="239">
        </figure>
    </section>

    <section class="atk-wrap atk-banda" id="planes" aria-labelledby="titulo-planes">
        <div class="atk-cab">
            <h2 id="titulo-planes">Elige tu plan</h2>
            <a class="atk-enlace" href="<?php echo esc_url( $consulta ); ?>">¿No sabes cuál? Consulta gratis</a>
        </div>
        <div class="atk-planes">
            <?php foreach ( $planes as $plan ) : ?>
                <article class="atk-plan<?php echo empty( $plan['fuerte'] ) ? '' : ' atk-plan--fuerte'; ?>">
                    <h3><?php echo esc_html( $plan['nombre'] ); ?></h3>
                    <p><?php echo esc_html( $plan['para'] ); ?></p>
                    <p class="atk-precio"><?php echo esc_html( animatek_euros( $plan['precio'] ) ); ?><?php if ( $plan['unidad'] ) : ?><small><?php echo esc_html( $plan['unidad'] ); ?></small><?php endif; ?><?php if ( $plan['antes'] ) : ?> <s><span class="sr-only">Antes </span><?php echo esc_html( animatek_euros( $plan['antes'] ) ); ?></s><?php endif; ?></p>
                    <p class="atk-plan__nota"><?php echo esc_html( $plan['nota'] ); ?></p>
                    <ul>
                        <?php foreach ( $plan['lista'] as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?>
                    </ul>
                    <a class="atk-boton<?php echo empty( $plan['fuerte'] ) ? ' atk-boton--linea' : ''; ?>" href="<?php echo esc_url( $plan['url'] ); ?>"><?php echo esc_html( $plan['cta'] ); ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="atk-wrap atk-banda" aria-labelledby="como">
        <div class="atk-cab"><h2 id="como">Cómo funcionan las clases</h2></div>
        <ol class="atk-pasos">
            <?php foreach ( $pasos as [ $nombre, $texto ] ) : ?>
                <li><h3><?php echo esc_html( $nombre ); ?></h3><p><?php echo esc_html( $texto ); ?></p></li>
            <?php endforeach; ?>
        </ol>
    </section>

    <section class="atk-wrap atk-banda atk-dos" aria-labelledby="temas">
        <div>
            <h2 id="temas">Qué puedes aprender</h2>
            <p>Lo que tú necesites para tu proyecto, no un temario cerrado.</p>
        </div>
        <dl class="atk-temas">
            <?php foreach ( $temas as [ $nombre, $texto ] ) : ?>
                <div><dt><?php echo esc_html( $nombre ); ?></dt><dd><?php echo esc_html( $texto ); ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </section>

    <section class="atk-wrap atk-banda" aria-label="Testimonio de Valver">
        <figure class="atk-destacado">
            <img src="https://animatek.net/wp-content/uploads/2026/03/Valver.webp" alt="Valver" width="800" height="800" loading="lazy">
            <div>
                <figcaption><b>Valver</b> Artista visual e instalaciones</figcaption>
                <blockquote>He contratado un bono de 5 horas de clases con Javier Melgar para centrarme en VCV Rack y sistemas sonoros generativos. Lo que más destaco es cómo explica: parte de una idea muy simple —que al final todo es voltaje— y desde ahí va construyendo todo con una lógica aplastante.</blockquote>
            </div>
        </figure>
    </section>

    <?php get_template_part( 'template-parts/block-testimonios', null, [ 'sin' => [ 'Valver' ] ] ); ?>

    <section class="atk-wrap atk-banda atk-dos" aria-labelledby="dudas">
        <div>
            <h2 id="dudas">Preguntas frecuentes</h2>
            <p>¿Prefieres ir a tu ritmo? Mira los <a class="atk-enlace" href="<?php echo esc_url( home_url( '/academia/' ) ); ?>">cursos de música electrónica online</a>.</p>
        </div>
        <div class="atk-cursos atk-dudas">
            <?php foreach ( $faqs as $faq ) : ?>
                <details><summary><?php echo esc_html( $faq['q'] ); ?></summary><p><?php echo esc_html( $faq['a'] ); ?></p></details>
            <?php endforeach; ?>
        </div>
    </section>

    <?php get_template_part( 'template-parts/block-consulta', null, [ 'titulo' => '¿Empezamos?', 'foto' => 'sobre-mi/directo.webp', 'alt' => 'Javier Melgar tocando en directo con sintetizadores y portátil', 'ancho' => 1476, 'alto' => 984 ] ); ?>
</div>
<?php
get_footer();
