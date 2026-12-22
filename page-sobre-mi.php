<?php
/**
 * Template Name: Sobre mí
 */

require_once get_theme_file_path( 'inc/animatek-videos.php' );

$foto     = static fn( string $f ): string => esc_url( get_theme_file_uri( 'images/sobre-mi/' . $f ) );

$formacion = [
    [ 'Bitwig Certified Trainer', 'Certificado por Bitwig en 2022', 'https://www.bitwig.com/certified/javier-melgar-39/', 'Ver en bitwig.com' ],
    [ 'Producción sonora', 'Curso con Ableton Live para la Junta de Andalucía', 'https://www.juntadeandalucia.es/cultura/aaiicc/formacion-y-residencias/cursos/produccion-sonora-con-ableton-live-con-javier-melgar', 'Ver el curso' ],
    [ 'DJ: técnica y oficio', 'Curso para la Junta de Andalucía', 'https://www.juntadeandalucia.es/cultura/aaiicc/formacion-y-residencias/cursos/dj-tecnica-y-oficio-artistico', 'Ver el curso' ],
];

$ahora = [
    [ 'Clases 1 a 1', 'Es mi trabajo principal. Online, sin temario fijo y centradas en lo que necesitas ese día.', home_url( '/clases-privadas/' ), 'Ver las clases', get_theme_file_uri( 'images/empezar/clases.svg' ) ],
    [ 'Cursos', 'Para entender el modular de verdad, desde la base, y no solo que el patch suene.', home_url( '/academia/' ), 'Ver los cursos', get_theme_file_uri( 'images/cursos/vcv-rack.svg' ) ],
    [ 'Software', 'Hago mis herramientas: módulos para VCV Rack, el editor NME para el Nord Modular y firmware para el FM-1.', home_url( '/software/' ), 'Ver el software', get_theme_file_uri( 'images/software/nord-modular.svg' ) ],
    [ 'YouTube', 'Tutoriales en español, jams modulares en directo y «Viernes Sonoros», con entrevistas.', 'https://www.youtube.com/@animatek', 'Ver el canal', animatek_ultimo_video()['imagen'] ?? get_theme_file_uri( 'images/labs/bitwig.svg' ) ],
];

$dudas = [
    [ '¿Esto es para mí aunque empiece desde cero?', 'Sí. Trabajo con personas que no saben nada de síntesis modular y con productores que llevan años produciendo y quieren profundizar. Lo importante no es el nivel, sino las ganas de entender.' ],
    [ '¿Cómo funcionan las clases privadas?', 'Son sesiones online 1 a 1 con pantalla compartida. Nos centramos en lo que tú necesitas ese día: un concepto, un problema concreto, un proyecto atascado. Sin estructura rígida, orientadas a que salgas con algo resuelto.' ],
    [ '¿Puedo grabar la sesión?', 'Sí. Yo mismo grabo cada sesión y la subo a YouTube en modo privado para que puedas verla todas las veces que necesites, sin límite de tiempo.' ],
    [ '¿Eres flexible con los horarios?', 'En la medida de lo posible, sí. Escríbeme y buscamos un hueco que nos venga bien a los dos.' ],
    [ '¿Tengo soporte si me quedo atascado entre sesiones?', 'Sí. Mis cursos incluyen soporte y acceso al <a class="atk-enlace" href="https://discord.com/invite/emUkHRrvtk">Discord</a> de la comunidad. En las clases privadas también puedes escribirme si surge una duda puntual.' ],
    [ '¿Haces formación presencial?', 'Puntualmente, en talleres y masterclasses. El grueso de la formación es online. Si te interesa algo presencial, <a class="atk-enlace" href="' . esc_url( home_url( '/contacto/' ) ) . '">escríbeme</a> y vemos opciones.' ],
];

get_header();
?>
<div id="primary" class="atk-home">

    <section class="atk-wrap atk-entrada atk-entrada--escena">
        <div>
            <h1>Soy Javier Melgar, <em>Animatek.</em></h1>
            <p class="atk-hero__intro">Más de 25 años creando música electrónica. Hoy enseño VCV Rack y Bitwig Studio en español, desde cero hasta nivel avanzado.</p>
            <div class="atk-hero__acciones">
                <a class="atk-boton" href="<?php echo esc_url( home_url( '/clases-privadas/' ) ); ?>">Clases 1 a 1</a>
                <a class="atk-enlace" href="#historia">Leer mi historia</a>
            </div>
        </div>
        <figure>
            <img src="<?php echo $foto( 'ensolab-nord.webp' ); ?>" width="1600" height="1066" fetchpriority="high" alt="Javier Melgar tocando un Nord Modular en directo, entre humo y luz violeta">
            <img class="atk-escena__chica" src="<?php echo $foto( 'tb303.webp' ); ?>" width="742" height="850" alt="Javier Melgar de joven, en un sillón, con una Roland TB-303 entre las manos">
            <figcaption class="atk-pie-foto">En Ensolab, con el Nord Modular. Y con 18 años, con la TB-303.</figcaption>
        </figure>
    </section>

    <section class="atk-wrap atk-banda atk-dos" id="historia">
        <div><h2>Mi historia</h2></div>
        <div class="atk-relato">
            <p>Empecé en los 90 con una TB-303, una TR-909 y una obsesión que me ha acompañado toda la vida: entender cómo funcionan las cosas por dentro.</p>
            <p>No me vale con que algo suene bien. Necesito saber por qué suena así, qué está pasando debajo, cuál es la base. Así aprendí yo: leyendo manuales desde el principio, tomando apuntes, comprendiendo cada función antes de buscar el atajo.</p>
            <p class="atk-relato__idea">Primero el fondo, luego la velocidad. Esa forma de aprender es también la forma en que enseño.</p>
            <p>Desde entonces no he parado. He producido, experimentado y colaborado en proyectos como el netlabel MIGA, Ruido Vírico y The Netlab.</p>
            <p>La docencia llegó casi por sorpresa: alguien me pidió que le explicara cómo trabajaba y descubrí que me encantaba tanto como crear música. Llevo más de una década enseñando, a gente que empieza desde cero y a productores que quieren ir más lejos con la síntesis, el modular o los directos híbridos.</p>
        </div>
    </section>

    <section class="atk-wrap atk-fotos" aria-label="Fotos">
        <figure><img src="<?php echo $foto( 'directo.webp' ); ?>" width="1476" height="984" loading="lazy" alt="Javier Melgar tocando en directo con sintetizadores y portátil ante el público"><figcaption class="atk-pie-foto">En directo, con el equipo sobre la mesa.</figcaption></figure>
        <figure><img src="<?php echo $foto( 'tr808.webp' ); ?>" width="889" height="887" loading="lazy" alt="Javier Melgar de joven, inclinado sobre una TR-808"><figcaption class="atk-pie-foto">Con 18 años y la TR-808.</figcaption></figure>
        <figure><img src="<?php echo $foto( 'bitwig-trainer.webp' ); ?>" width="874" height="825" loading="lazy" alt="Javier Melgar con el diploma de Bitwig Certified Trainer"><figcaption class="atk-pie-foto">Bitwig Certified Trainer, 2022.</figcaption></figure>
    </section>

    <section class="atk-wrap atk-banda atk-dos">
        <div>
            <h2>Dónde he enseñado</h2>
            <img class="atk-suelto atk-foto" src="<?php echo $foto( 'ensolab-pantalla.webp' ); ?>" width="1200" height="800" loading="lazy" alt="Javier Melgar en el escenario, con sus manos sobre los aparatos proyectadas en la pantalla">
        </div>
        <div class="atk-relato">
            <p>Cursos oficiales para la Junta de Andalucía, clases privadas online y formación en DJ y técnica artística.</p>
            <p>Preparar clases, resolver dudas y acompañar a otros me hizo mejor músico: cuando tienes que explicar algo de verdad, lo entiendes a un nivel completamente distinto. Todo lo que enseño son herramientas que uso yo mismo.</p>
            <ul class="atk-titulos">
                <?php foreach ( $formacion as [ $que, $texto, $url, $ver ] ) : ?>
                    <li><p><b><?php echo esc_html( $que ); ?></b><?php echo esc_html( $texto ); ?></p><a class="atk-enlace" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $ver ); ?><span class="sr-only">: <?php echo esc_html( $que ); ?></span></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <figure class="atk-wrap atk-panoramica">
        <img class="atk-suelto atk-foto" src="<?php echo $foto( 'ensolab-publico.webp' ); ?>" width="2000" height="940" loading="lazy" alt="Javier Melgar tocando en un escenario con luces rojas, con el público delante">
    </figure>

    <section class="atk-wrap atk-banda">
        <div class="atk-cab"><h2>Qué hago ahora</h2></div>
        <div class="atk-ahora">
            <?php foreach ( $ahora as [ $que, $texto, $url, $ver, $img ] ) : ?>
                <a href="<?php echo esc_url( $url ); ?>">
                    <img src="<?php echo esc_url( $img ); ?>" alt="" width="960" height="640" loading="lazy">
                    <h3><?php echo esc_html( $que ); ?></h3>
                    <p><?php echo esc_html( $texto ); ?></p>
                    <span class="atk-enlace"><?php echo esc_html( $ver ); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="atk-wrap atk-banda atk-dos">
        <div><h2>Preguntas frecuentes</h2></div>
        <div class="atk-cursos atk-dudas">
            <?php foreach ( $dudas as [ $q, $a ] ) : ?>
                <details><summary><?php echo esc_html( $q ); ?></summary><p><?php echo wp_kses( $a, [ 'a' => [ 'href' => [], 'class' => [] ] ] ); ?></p></details>
            <?php endforeach; ?>
        </div>
    </section>

    <?php get_template_part( 'template-parts/block-consulta', null, [ 'titulo' => '¿Hablamos?', 'foto' => 'portada/javier.webp', 'alt' => 'Javier Melgar con gorra y camiseta de Bitwig', 'ancho' => 900, 'alto' => 742 ] ); ?>
</div>
<?php
get_footer();
