<?php
/**
 * Página de UZZ para Max for Live (Ultimate ZTEP Zequencer), en español e inglés.
 *
 * El marcado se escribe una vez y el texto vive en un diccionario:
 *
 *     animatek_ztep_m4l_render( 'es' );   // page-ultimate-ztep-zequencer.php
 *     animatek_ztep_m4l_render( 'en' );   // …-eng.php
 *
 * UZZ para VCV Rack ya no vive aquí: usa la ficha del catálogo
 * (animatek_vcv_ficha_render en inc/animatek-vcv-catalog.php), en su dirección de siempre.
 *
 * Para cambiar un texto se toca el diccionario de abajo, en el idioma que sea.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

/**
 * Devuelve un traductor: una función que dada una clave da el texto del idioma.
 *
 * @param array  $textos Diccionario clave => ['es'=>…, 'en'=>…].
 * @param string $locale 'es' o 'en'.
 *
 * @return callable(string):string
 */
function animatek_ztep_traductor( array $textos, string $locale ): callable {
	return static function ( string $clave ) use ( $textos, $locale ): string {
		if ( ! isset( $textos[ $clave ] ) ) {
			return '';
		}
		// Si falta la traducción se cae al español antes que dejar un hueco.
		return $textos[ $clave ][ $locale ] ?? $textos[ $clave ]['es'];
	};
}

/**
 * Página de UZZ para Max for Live.
 *
 * @param string $locale 'es' o 'en'.
 */
function animatek_ztep_m4l_render( string $locale = 'es' ): void {
	$textos = array(
		'm001' => array(
			'es' => 'Secuenciador de 16 pasos creado en Max for Live, con funciones aleatorias y una matriz de modulación capaz de controlar cualquier parámetro de Live. Una herramienta orientada al directo, diseñada para improvisar y generar secuencias en evolución al vuelo.',
			'en' => '16-step sequencer built in Max for Live with random functions and a modulation matrix that can control any parameter in Live. Performance-oriented to improvise and generate evolving sequences on the fly.',
		),
		'm002' => array(
			'es' => 'Interfaz UZZ Max for Live',
			'en' => 'UZZ Max for Live Interface',
		),
		'm003' => array(
			'es' => 'El cerebro de tu Live Set',
			'en' => 'The brain of your Live Set',
		),
		'm004' => array(
			'es' => 'UZZ no es solo un secuenciador más. Es una herramienta diseñada para romper bloqueos creativos. Con este dispositivo podrás crear secuencias increíbles modificando sus parámetros aleatoriamente.',
			'en' => 'UZZ is built to break creative blocks. Twist a couple of knobs and turn a basic MIDI line into a pattern with pitch, swing, probability, and modulation variations.',
		),
		'm005' => array(
			'es' => 'Además, su verdadera potencia reside en la capacidad de <strong>automatizar cualquier parámetro de Ableton</strong> utilizando su matriz de modulaciones. Convierte una secuencia MIDI simple en una estructura compleja de cambios tímbricos y rítmicos.',
			'en' => 'Its real power is the ability to <strong>automate any Ableton parameter</strong> using its modulation matrix. Turn a simple MIDI loop into a complex structure of timbral and rhythmic changes.',
		),
		'm006' => array(
			'es' => 'Parámetros por paso',
			'en' => 'Per-step parameters',
		),
		'm007' => array(
			'es' => 'Pitch & Octava:</strong> rango de 0 a 12 semitonos y desplazamiento de -2 a +2 octavas por paso.',
			'en' => 'Pitch & Octave:</strong> 0 to 12 semitones and -2 to +2 octaves per step.',
		),
		'm008' => array(
			'es' => 'Velocidad & Duración:</strong> ajuste dinámico de velocity (0-127) y duración de nota (128n a 2n).',
			'en' => 'Velocity & Duration:</strong> velocity 0-127 and note lengths from 1/128 to 1/2.',
		),
		'm009' => array(
			'es' => 'Modo Play/Mute:</strong> activa o desactiva pasos individuales para crear ritmos sincopados.',
			'en' => 'Play/Mute:</strong> mute steps to build syncopated grooves.',
		),
		'm010' => array(
			'es' => 'Controles M1-M2:</strong> dos secuenciadores extra dedicados exclusivamente a modulación.',
			'en' => 'M1-M2 lanes:</strong> two extra sequencers dedicated to modulation.',
		),
		'm011' => array(
			'es' => 'Control Global',
			'en' => 'Global control',
		),
		'm012' => array(
			'es' => 'Dirección de Reproducción:</strong> Forward, Backward, Back & Forth, Random y Drunk (Ebrio).',
			'en' => 'Playback direction:</strong> Forward, Backward, Back & Forth, Random, and Drunk.',
		),
		'm013' => array(
			'es' => 'Cuantización:</strong> desde 1/2 hasta 1/32, incluyendo tresillos (Triplets) y puntillo (Dotted).',
			'en' => 'Quantization:</strong> from 1/2 to 1/32, including triplets and dotted values.',
		),
		'm014' => array(
			'es' => 'Escalas Generativas:</strong> selecciona tónica y escala (Chromática, Dórica, Mixolidia, Pentatónica, etc.).',
			'en' => 'Generative scales:</strong> pick tonic and scale (Chromatic, Dorian, Mixolydian, Pentatonic, etc.).',
		),
		'm015' => array(
			'es' => 'añade groove y humanización porcentual.',
			'en' => 'add groove and humanization by percentage.',
		),
		'm016' => array(
			'es' => 'Workflow Rápido',
			'en' => 'Fast workflow',
		),
		'm017' => array(
			'es' => 'Olvídate de guardar presets manualmente. UZZ guarda el estado al cambiar de slot. Copia y pega patrones al vuelo.',
			'en' => 'Forget manual preset saving. UZZ stores state when switching slots. Copy and paste patterns on the fly.',
		),
		'm018' => array(
			'es' => 'Envía señales de modulación desde el Tono, Velocidad, Duración o los controles M1/M2 hacia cualquier destino en Ableton o hardware externo.',
			'en' => 'Route modulation from Pitch, Velocity, Duration, or M1/M2 lanes to any destination in Ableton or external hardware.',
		),
		'm019' => array(
			'es' => '4x Mapas de Parámetros (Ableton)',
			'en' => '4x Parameter Maps (Ableton)',
		),
		'm020' => array(
			'es' => '10€',
			'en' => '€10',
		),
		'm021' => array(
			'es' => 'Versión 3.2',
			'en' => 'Version 3.2',
		),
		'm022' => array(
			'es' => 'Comprar Ahora',
			'en' => 'Buy now',
		),
		'm023' => array(
			'es' => 'Pago seguro & Descarga inmediata',
			'en' => 'Secure payment & instant download',
		),
		'm024' => array(
			'es' => 'Requisitos del Sistema',
			'en' => 'System requirements',
		),
		'm025' => array(
			'es' => 'Ableton Live 10, 11 o 12 Suite con licencia de Max for Live',
			'en' => 'Ableton Live 10, 11 or 12 Suite with a Max for Live license',
		),
		'm026' => array(
			'es' => '*Incluye versión Legacy (UZZ 2.1) compatible con Ableton 8 / Max 6.',
			'en' => '*Includes Legacy version (UZZ 2.1) compatible with Ableton 8 / Max 6.',
		),
		'm027' => array(
			'es' => 'Novedades v3.2',
			'en' => 'What\'s new v3.2',
		),
		'm028' => array(
			'es' => 'Código optimizado: 48% más ligero y rápido.',
			'en' => 'Optimized code: 48% lighter and faster.',
		),
		'm029' => array(
			'es' => 'Interfaz gráfica mejorada y menús desplegables.',
			'en' => 'Improved GUI and dropdown menus.',
		),
		'm030' => array(
			'es' => 'Ajuste automático de cuantización.',
			'en' => 'Auto-quantize adjustment.',
		),
		'm031' => array(
			'es' => 'Sistema de Copy/Paste de presets.',
			'en' => 'Copy/Paste preset system.',
		),
		'm032' => array(
			'es' => 'Compatible con Push (Bancos experimentales).',
			'en' => 'Push compatibility (experimental banks).',
		),
	);

	$uzz = animatek_producto( 'ultimate-ztep-zeq' );
	if ( $uzz ) { // el precio lo pone SureCart
		$textos['m020'] = array( 'es' => animatek_euros( $uzz['precio'] ), 'en' => '€' . $uzz['precio'] );
	}
	$t = animatek_ztep_traductor( $textos, $locale );

	require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
	$es      = 'es' === $locale;
	$suffix  = $es ? '' : '-eng';
	$buy_url = animatek_producto( 'ultimate-ztep-zeq' )['pago'] ?? home_url( '/tienda/' );
	$audio   = 'https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/playlists/7336598&show_artwork=false&color=%232C7FFF&auto_play=false&hide_related=true&show_comments=false&show_user=true&show_reposts=false&show_teaser=false';
	?>
    <div id="primary" class="atk-home atk-sw">
        <div class="sw-wrap">
            <?php animatek_software_top( array( array( 'Software', home_url( '/software' . $suffix . '/' ) ), array( 'Ableton Live', '' ), array( 'UZZ', '' ) ), home_url( $es ? '/ultimate-ztep-zequencer-eng/' : '/ultimate-ztep-zequencer/' ), ! $es ); ?>

            <section class="sw-split">
                <div>
                    <span class="sw-kicker azul">Max for Live · <?php echo $t( 'm021' ); ?></span>
                    <h1>UZZ</h1>
                    <p class="lead">Ultimate Ztep Zequencer</p>
                    <p class="intro"><?php echo $t( 'm001' ); ?></p>
                    <div class="sw-chips"><span>Live 10 · 11 · 12 Suite</span><span>Max for Live</span><span>16 <?php echo $es ? 'pasos' : 'steps'; ?></span></div>
                    <div class="sw-ctas">
                        <a class="sw-btn azul" href="<?php echo esc_url( $buy_url ); ?>"><?php echo $t( 'm022' ); ?> · <?php echo $t( 'm020' ); ?></a>
                        <a class="sw-btn sec" href="#uzz-audio"><?php echo $es ? 'Escuchar' : 'Listen'; ?></a>
                    </div>
                    <p class="sw-nota"><?php echo $t( 'm023' ); ?>.</p>
                </div>
                <figure>
                    <img src="https://animatek.net/wp-content/uploads/2017/08/screenshot.png" alt="<?php echo esc_attr( $t( 'm002' ) ); ?>" fetchpriority="high">
                </figure>
            </section>

            <section class="sw-bloque">
                <h2><?php echo $t( 'm003' ); ?></h2>
                <p class="sw-texto"><?php echo $t( 'm004' ); ?></p>
                <p class="sw-texto"><?php echo $t( 'm005' ); ?></p>
            </section>

            <section class="sw-bloque">
                <div class="sw-dos">
                    <div class="sw-caja">
                        <h2><?php echo $t( 'm006' ); ?></h2>
                        <ul class="sw-lista">
                            <li><strong><?php echo $t( 'm007' ); ?></li>
                            <li><strong><?php echo $t( 'm008' ); ?></li>
                            <li><strong><?php echo $t( 'm009' ); ?></li>
                            <li><strong><?php echo $t( 'm010' ); ?></li>
                        </ul>
                    </div>
                    <div class="sw-caja">
                        <h2><?php echo $t( 'm011' ); ?></h2>
                        <ul class="sw-lista">
                            <li><strong><?php echo $t( 'm012' ); ?></li>
                            <li><strong><?php echo $t( 'm013' ); ?></li>
                            <li><strong><?php echo $t( 'm014' ); ?></li>
                            <li><strong>Swing:</strong> <?php echo $t( 'm015' ); ?></li>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="sw-bloque">
                <h2><?php echo $t( 'm016' ); ?></h2>
                <p class="sw-texto"><?php echo $t( 'm017' ); ?></p>
                <p class="sw-texto"><?php echo $t( 'm018' ); ?></p>
                <div class="sw-chips"><span><?php echo $t( 'm019' ); ?></span></div>
            </section>

            <section class="sw-bloque sw-audio" id="uzz-audio">
                <h2><?php echo $es ? 'Así suena' : 'How it sounds'; ?></h2>
                <iframe scrolling="no" allow="autoplay" loading="lazy" title="UZZ · SoundCloud" src="<?php echo esc_url( $audio ); ?>"></iframe>
            </section>

            <section class="sw-bloque">
                <div class="sw-dos">
                    <div class="sw-caja">
                        <h2><?php echo $t( 'm027' ); ?></h2>
                        <ul class="sw-lista">
                            <li><?php echo $t( 'm028' ); ?></li>
                            <li><?php echo $t( 'm029' ); ?></li>
                            <li><?php echo $t( 'm030' ); ?></li>
                            <li><?php echo $t( 'm031' ); ?></li>
                            <li><?php echo $t( 'm032' ); ?></li>
                        </ul>
                    </div>
                    <div class="sw-caja">
                        <h2><?php echo $t( 'm024' ); ?></h2>
                        <p><?php echo $t( 'm025' ); ?></p>
                        <p><?php echo $t( 'm026' ); ?></p>
                    </div>
                </div>
            </section>

            <section class="sw-bloque sw-fin">
                <div class="sw-banda">
                    <div>
                        <div class="sw-precio"><?php echo $t( 'm020' ); ?><small><?php echo $t( 'm021' ); ?> · <?php echo $t( 'm023' ); ?></small></div>
                    </div>
                    <div class="sw-ctas"><a class="sw-btn azul" href="<?php echo esc_url( $buy_url ); ?>"><?php echo $t( 'm022' ); ?></a></div>
                </div>
            </section>
        </div>
    </div>
	<?php
}
