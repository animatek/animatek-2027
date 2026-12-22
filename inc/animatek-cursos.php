<?php
/**
 * Catálogo de cursos — punto único de verdad del tema.
 *
 * Para cambiar un precio o un texto se toca este archivo.
 *
 * El precio lo pone SureCart (la relación está al final de animatek_cursos()): el de este archivo solo
 * vale si SureCart no está. TutorLMS tiene además su propio campo, que no se usa.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

/**
 * Todos los cursos, en el orden en que se muestran.
 *
 * Campos:
 *   titulo / subtitulo   Nombre y frase corta.
 *   gancho               Frase de una línea para las tarjetas compactas.
 *   imagen / alt         Carátula de 960x640. Las dibuja resources/dibujos/cursos.py.
 *   texto                Descripción larga (Academia).
 *   texto_corto          Descripción para bloques compactos (Labs).
 *   badge / badge_cls    Etiqueta sobre la portada.
 *   etiqueta / et_cls    Etiqueta de la escalera ("Empieza aquí"…).
 *   meta                 Hasta 3 datos: lecciones, duración, nivel.
 *   duracion             La misma duración para Google, en formato ISO 8601. Opcional.
 *   precio               Número en euros, o null si es gratis.
 *   precio_antes         Precio normal cuando hay oferta. Al caducar pasa a ser
 *                        el precio que se muestra: la subida es automática.
 *   oferta_texto         Nombre de la oferta ("Precio fundador").
 *   oferta_hasta         Último día, 'Y-m-d'. Vacío = sin oferta.
 *   destacado            true para resaltarlo con borde de color.
 *   slug                 El del curso en TutorLMS.
 *   url / cta            Destino y texto del botón.
 *   ficha                Texto y «¿Qué aprenderás?» de la ficha /cursos/…; sustituyen a los escritos en Tutor.
 *   en_academia          false para no listarlo en /academia/.
 *
 * @return array<string,array<string,mixed>> Catálogo indexado por clave.
 */
function animatek_cursos(): array {
	static $cursos = null;

	if ( null !== $cursos ) {
		return $cursos;
	}

	$cursos = array(

		'patch-lab' => array(
			'slug'        => 'patch-lab-01',
			'titulo'       => 'Patch Lab 01',
			'subtitulo'    => '5 patches completos de VCV Rack, de cero a sonando',
			'gancho'       => 'Cinco patches terminados',
			'imagen'       => get_theme_file_uri( 'images/cursos/patch-lab.svg' ),
			'alt'          => 'Patch Lab 01, curso de VCV Rack de Animatek',
			'texto'        => 'Cinco patches construidos delante de ti, cable a cable: una plantilla base de techno, un track completo, dos sistemas autogenerativos y un drone armónico. Incluye los archivos .vcv para abrirlos, romperlos y hacerlos tuyos.',
			'texto_corto'  => 'Ya sabes lo que hace un VCA y aun así no terminas nada. Aquí se montan cinco patches enteros delante de ti —techno, dos generativos y un drone— con los archivos .vcv y dos plantillas para que los abras y los rompas.',
			'badge'        => 'Nuevo',
			'badge_cls'    => 'bg-primary text-white shadow',
			'etiqueta'     => 'El siguiente paso',
			'et_cls'       => 'bg-primary text-white',
			'meta'         => array( '6 lecciones', '2h 07 de vídeo', 'Intermedio' ),
			'duracion'     => 'PT2H7M',
			// 19 € es el precio, no una oferta: sin precio_antes ni fecha, así no
			// sale tachado ni con cuenta atrás. Cuadra con SureCart.
			'precio'       => 19,
			'destacado'    => true,
			'url'          => 'https://animatek.net/cursos/patch-lab-01/',
			'cta'          => 'Ver el curso',
			'ficha'       => array(
				'texto'  => array(
					'Aquí no se repite la teoría: se montan cinco patches completos, de rack vacío a patch sonando, y se explica por qué va cada cable donde va.',
					'Un techno con su bombo, su bajo, sus voces y su mezcla; dos sistemas autogenerativos que tocan solos sin convertirse en ruido; un patch con variación y probabilidad; y un drone armónico con ocho octavadores. Antes de nada, una plantilla base para no volver a empezar desde cero.',
					'Te llevas los archivos .vcv, dos plantillas, siete selecciones de voz y la lista de módulos. Todo funciona con la versión gratuita de VCV Rack.',
					'Es de nivel intermedio: da por sabido qué hacen un oscilador, un filtro o un VCA. Si empiezas de cero, haz antes VCV Rack desde cero.',
				),
				'logros' => array(
					'Terminar un patch de techno entero y ordenado',
					'Crear sistemas autogenerativos que suenen musicales',
					'Meter variación y probabilidad en una secuencia',
					'Construir un drone armónico polifónico',
					'Preparar tu propia plantilla de 8 y 16 pasos',
					'Leer un patch grande sin perderte',
				),
			),
		),

		'vcv-rack'  => array(
			'slug'        => 'vcv-rack-desde-cero',
			'titulo'      => 'VCV Rack desde cero',
			'subtitulo'   => 'Síntesis modular desde cero, con los módulos esenciales',
			'gancho'      => 'Los fundamentos',
			'imagen'      => get_theme_file_uri( 'images/cursos/vcv-rack.svg' ),
			'alt'         => 'Curso VCV Rack desde cero',
			'texto'       => 'Fundamentos reales de síntesis con VCV Rack 2 usando solo los módulos esenciales. Construyes una voz sustractiva desde cero y entiendes voltajes, osciladores, filtros, VCA, envolventes, modulación, secuenciación y control por voltaje.',
			'texto_corto' => 'Qué hace cada módulo y por qué. Osciladores, filtros, VCA, envolventes y control por voltaje, construyendo una voz completa paso a paso. Si el Lab te ha dejado con ganas pero con dudas, empieza aquí.',
			'badge'       => 'Más vendido',
			'badge_cls'   => 'bg-amber-400 text-amber-950 shadow',
			'etiqueta'    => 'Empieza aquí',
			'et_cls'      => 'bg-amber-400 text-amber-950',
			'meta'        => array( '34 lecciones', 'Principiante', 'A tu ritmo' ),
			'precio'      => 29,
			'url'         => 'https://animatek.net/cursos/vcv-rack-desde-cero/',
			'cta'         => 'Empezar el curso',
			'ficha'       => array(
				'texto'  => array(
					'Los sintetizadores modulares siempre te han llamado la atención, pero ese laberinto de cables echa para atrás, y el hardware cuesta una fortuna.',
					'En este curso montas tu propio sintetizador modular desde cero con VCV Rack 2, que es gratuito. Sin hardware y sin experiencia previa. Al terminar entenderás cómo funciona cualquier sintetizador, sea software o hardware.',
					'Son lecciones prácticas y directas, en cinco bloques que van construyendo el sintetizador paso a paso.',
				),
				'logros' => array(
					'Montar una voz completa: oscilador, filtro, VCA y envolvente',
					'Dar movimiento al sonido con LFO y atenuadores',
					'Entender el voltaje: unipolar, bipolar y control de tono',
					'Usar ruido y tablas de ondas',
					'Crear secuencias con SEQ3 y conmutadores',
					'Sincronizar los efectos con el tempo',
				),
			),
		),

		'bitwig'    => array(
			'slug'        => 'bitwig-desde-cero',
			'titulo'      => 'Bitwig desde CERO',
			'subtitulo'   => 'El DAW completo, por un Certified Trainer',
			'gancho'      => 'El DAW, de cero y bien hecho',
			'imagen'      => get_theme_file_uri( 'images/cursos/bitwig.svg' ),
			'alt'         => 'Curso Bitwig desde CERO de Animatek',
			'texto'       => 'Pistas, clips, dispositivos y el flujo de trabajo oficial de Bitwig Studio, enseñado por un Bitwig Certified Trainer. El curso se está creando en público y se publica por bloques.',
			'texto_corto' => 'Pistas, clips, dispositivos y el flujo de trabajo oficial de Bitwig, por un Certified Trainer. Está en producción y se publica por bloques: si entras ahora, entras como alumno fundador y recibes las lecciones según salen.',
			'badge'       => 'Early Access',
			'badge_cls'   => 'bg-purple-500 text-white shadow',
			'etiqueta'    => 'Empieza aquí',
			'et_cls'      => 'bg-amber-400 text-amber-950',
			'meta'        => array( 'En producción', 'Principiante', 'Por bloques' ),
			'precio'      => 29,
			'url'         => 'https://animatek.net/curso-bitwig-studio/',
			'cta'         => 'Ver la página del curso',
			'ficha'       => array(
				'texto'  => array(
					'El curso está en desarrollo: las lecciones se van publicando por bloques.',
					'Es tu punto de entrada práctico a Bitwig Studio. Construimos un proyecto real desde el primer minuto con Polymer y Drum Machine, y por el camino vemos lo esencial: pistas, ruteos, edición, moduladores, automatización y un primer contacto con The Grid.',
				),
				'logros' => array(
					'Configurar Bitwig: audio, MIDI, latencia y ubicaciones',
					'Crear un tema sencillo con batería, bajo y lead',
					'Dar vida al sonido con moduladores',
					'Automatizar parámetros de forma musical',
					'Editar y rutear sin sorpresas de volumen',
					'Montar un primer patch en The Grid',
					'Exportar con un nivel correcto',
					'Guardar presets y plantillas propias',
				),
			),

			// --- solo para el bloque de Early Access de la Academia ---
			// Va aparte de los tres cursos terminados para que nadie lo compre
			// creyendo que está completo. Lleva a la landing, que explica en qué estado está.
			'early'       => true,
			'fases'       => array(
				array( '29 €', 'Ahora, mientras se produce' ),
				array( '39 €', 'Semana de lanzamiento' ),
				array( '50 €', 'Precio final' ),
			),

			// Fuera de la rejilla de cursos terminados: tiene su propia sección.
			'en_academia' => false,
		),

		'uzz'       => array(
			'slug'        => 'curso-uzz',
			'titulo'      => 'Curso UZZ',
			'subtitulo'   => 'El secuenciador por pasos para improvisar',
			'gancho'      => '16 lecciones, sin tarjeta',
			'imagen'      => get_theme_file_uri( 'images/cursos/uzz.svg' ),
			'alt'         => 'Curso UZZ gratis',
			'texto'       => 'Curso gratuito para dominar UZZ, el secuenciador por pasos diseñado para improvisar y crear patrones complejos con rapidez. Aprendes todas sus funciones, salidas y posibilidades dentro de Bitwig, Ableton y VCV Rack.',
			'texto_corto' => 'UZZ es un secuenciador por pasos que hice yo, y no existe otra formación sobre él en ningún sitio. Funciona en Bitwig, en Ableton y en VCV Rack. El curso es gratuito y no pide tarjeta.',
			'badge'       => 'Gratis',
			'badge_cls'   => 'bg-green-400 text-green-950 shadow',
			'etiqueta'    => 'Gratis',
			'et_cls'      => 'bg-green-500 text-white',
			'meta'        => array( '16 lecciones', 'Principiante', 'Sin tarjeta' ),
			'precio'      => null,
			'url'         => 'https://animatek.net/cursos/curso-uzz/',
			'cta'         => 'Empezar gratis',
			'ficha'       => array(
				'texto'  => array(
					'UZZ es un secuenciador por pasos hecho para trabajar rápido, improvisar y construir patrones complejos sin perder el control.',
					'En este curso gratuito ves cómo funciona cada sección, cómo se comportan sus salidas y cómo aprovecharlo en Bitwig, Ableton y VCV Rack: de la configuración básica a patches con modulación, probabilidad y control externo por MIDI.',
				),
				'logros' => array(
					'Manejar todas las secciones de UZZ',
					'Conectar bien sus salidas',
					'Crear secuencias rítmicas y melódicas',
					'Usar modulación, probabilidad y parámetros globales',
					'Secuenciar instrumentos en Bitwig y Ableton Live',
					'Montar patches musicales en VCV Rack',
				),
			),
		),

	);

	foreach ( array( 'patch-lab' => 'patch-lab-01', 'vcv-rack' => 'introduccion-a-vcv-rack', 'bitwig' => 'bitwig-desde-cero' ) as $clave => $slug ) {
		$producto = function_exists( 'animatek_producto' ) ? animatek_producto( $slug ) : null;
		if ( $producto ) {
			$cursos[ $clave ]['precio'] = $producto['precio'];
			$cursos[ $clave ]['pago']   = $producto['pago'];
			unset( $cursos[ $clave ]['precio_antes'] );
		}
	}
	foreach ( $cursos as &$curso ) {
		foreach ( array( 'url' ) as $campo ) {
			if ( isset( $curso[ $campo ] ) ) {
				$curso[ $campo ] = str_replace( 'https://animatek.net', home_url(), $curso[ $campo ] );
			}
		}
	}
	unset( $curso );

	/**
	 * Permite ajustar el catálogo sin tocar este archivo.
	 *
	 * @param array $cursos Catálogo completo.
	 */
	$cursos = apply_filters( 'animatek_cursos', $cursos );

	return $cursos;
}

/**
 * Devuelve unos cursos concretos, en el orden pedido.
 *
 * @param string[] $claves Claves del catálogo.
 *
 * @return array<int,array<string,mixed>>
 */
function animatek_cursos_por_clave( array $claves ): array {
	$catalogo = animatek_cursos();
	$salida   = array();

	foreach ( $claves as $clave ) {
		if ( isset( $catalogo[ $clave ] ) ) {
			$salida[] = $catalogo[ $clave ];
		}
	}

	return $salida;
}

/**
 * Los cursos que se listan en /academia/.
 *
 * @return array<int,array<string,mixed>>
 */
function animatek_cursos_academia(): array {
	return array_values(
		array_filter(
			animatek_cursos(),
			static function ( array $curso ): bool {
				return false !== ( $curso['en_academia'] ?? true );
			}
		)
	);
}

/**
 * Resuelve precio y oferta de un curso según la fecha de hoy.
 *
 * Cuando la oferta caduca, el precio pasa solo a 'precio_antes'. Así una subida
 * programada no depende de que nadie se acuerde de tocar nada.
 *
 * @param array $curso Entrada del catálogo.
 *
 * @return array{gratis:bool,importe:string,antes:string,oferta:string,hasta:string,vigente:bool}
 */
function animatek_curso_precio( array $curso ): array {
	$precio  = $curso['precio'] ?? null;
	$antes   = $curso['precio_antes'] ?? null;
	$hasta   = $curso['oferta_hasta'] ?? '';
	$vigente = $hasta && $antes && current_time( 'timestamp' ) <= strtotime( $hasta . ' 23:59:59' );

	if ( ! $vigente && $antes ) {
		$precio = $antes;
	}

	return array(
		'gratis'  => null === $precio,
		'importe' => null === $precio ? 'Gratis' : $precio . "\u{00A0}€",
		'antes'   => $vigente ? $antes . "\u{00A0}€" : '',
		'oferta'  => $vigente ? ( $curso['oferta_texto'] ?? 'Oferta' ) : '',
		'hasta'   => $vigente ? date_i18n( 'j F', strtotime( $hasta ) ) : '',
		'vigente' => $vigente,
	);
}
