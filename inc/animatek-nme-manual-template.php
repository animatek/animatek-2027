<?php
/**
 * Manual de usuario de Animatek NME.
 *
 * El contenido no se escribe aquí: vive en manual/*.md del repositorio
 * Animatek-NME y se vuelca a inc/animatek-nme-manual-data.php con
 * `python3 tools/build-web-manual.py`. Este archivo es solo la página.
 */

function animatek_nme_manual_data(): array {
	static $data = null;

	if ( null === $data ) {
		$path = get_theme_file_path( 'inc/animatek-nme-manual-data.php' );
		$data = is_readable( $path ) ? (array) require $path : [];
	}

	return $data;
}

function animatek_nme_manual_render_page( string $locale = 'es' ): void {
	if ( ! function_exists( 'animatek_vcv_modules_nav' ) ) {
		require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
	}

	$is_en = 'en' === $locale;
	$data  = animatek_nme_manual_data();

	$chapters = $data['chapters'][ $locale ] ?? $data['chapters']['en'] ?? [];
	$version  = $data['version'] ?? '';

	$patreon_url = 'https://www.patreon.com/c/animatek';
	$github_url  = 'https://github.com/animatek/Animatek-NME';

	$copy = $is_en ? [
		'badge'       => trim( 'User manual · v' . $version, ' ·v' ) ?: 'User manual',
		'title'       => 'Manual',
		'subtitle'    => 'Animatek NME · Nord Modular Editor G1',
		'lead'        => 'Everything the editor does: installing it, connecting your synth, editing patches, working with the four slots, and the file formats it uses. Nine chapters, written to be read once end to end and dipped into afterwards.',
		'toc'         => 'Chapters',
		'lang_label'  => 'ES',
		'lang_url'    => home_url( '/animatek-nme/manual/' ),
		'back_label'  => 'Animatek NME',
		'back_url'    => home_url( '/animatek-nme-eng/' ),
		'disclaimer'  => 'Nord Modular is a trademark of Clavia DMI AB. This project is an independent, community-developed editor and is not affiliated with or endorsed by Clavia.',
		'cta_title'   => 'Do you own a Nord Modular G1 and want to try the editor?',
		'cta_body'    => 'Animatek NME is in active development. You can support the project and get the builds through Patreon, or follow the code and report issues on GitHub.',
		'cta_patreon' => 'Become a supporter',
		'cta_github'  => 'View on GitHub',
		'foot'        => 'This manual covers Animatek NME %s. It is also in the repository, under manual/.',
		'empty'       => 'The manual has not been generated yet.',
	] : [
		'badge'       => trim( 'Manual de usuario · v' . $version, ' ·v' ) ?: 'Manual de usuario',
		'title'       => 'Manual',
		'subtitle'    => 'Animatek NME · Nord Modular Editor G1',
		'lead'        => 'Todo lo que hace el editor: instalarlo, conectar el sintetizador, editar patches, trabajar con los cuatro slots, y los formatos de archivo que usa. Nueve capítulos, pensados para leer del tirón la primera vez y consultar por partes después.',
		'toc'         => 'Capítulos',
		'lang_label'  => 'EN',
		'lang_url'    => home_url( '/animatek-nme-eng/manual/' ),
		'back_label'  => 'Animatek NME',
		'back_url'    => home_url( '/animatek-nme/' ),
		'disclaimer'  => 'Nord Modular es una marca registrada de Clavia DMI AB. Este proyecto es un editor independiente desarrollado por la comunidad y no está afiliado ni respaldado por Clavia.',
		'cta_title'   => '¿Tienes un Nord Modular G1 y quieres probar el editor?',
		'cta_body'    => 'Animatek NME está en desarrollo activo. Puedes apoyar el proyecto y acceder a las builds desde Patreon, o seguir el código y reportar issues en GitHub.',
		'cta_patreon' => 'Convertirse en supporter',
		'cta_github'  => 'Ver en GitHub',
		'foot'        => 'Manual correspondiente a Animatek NME %s. También está en el repositorio, en manual/.',
		'empty'       => 'El manual todavía no se ha generado.',
	];

	?>

	<div id="primary" class="atk-home atk-sw">
		<div class="sw-wrap">
			<?php animatek_software_top( [ [ 'Software', home_url( $is_en ? '/software-eng/' : '/software/' ) ], [ $copy['back_label'], $copy['back_url'] ], [ $copy['title'], '' ] ], $copy['lang_url'], $is_en ); ?>

			<header class="sw-head">
				<p class="sw-kicker azul"><?php echo esc_html( $copy['badge'] ); ?></p>
				<h1><?php echo esc_html( $copy['title'] ); ?></h1>
				<p><?php echo esc_html( $copy['lead'] ); ?></p>
			</header>

			<div class="sw-guia">
				<nav class="sw-guia__indice" id="nme-manual-toc" aria-label="<?php echo esc_attr( $copy['toc'] ); ?>">
					<h2><?php echo esc_html( $copy['toc'] ); ?></h2>
					<?php foreach ( $chapters as $chapter ) : ?>
						<a href="#<?php echo esc_attr( $chapter['id'] ); ?>"><?php echo esc_html( $chapter['title'] ); ?></a>
					<?php endforeach; ?>
				</nav>

				<div class="sw-guia__texto">
					<?php if ( empty( $chapters ) ) : ?>
						<p><?php echo esc_html( $copy['empty'] ); ?></p>
					<?php endif; ?>

					<?php foreach ( $chapters as $chapter ) : ?>
						<section id="<?php echo esc_attr( $chapter['id'] ); ?>" class="nme-manual-chapter">
							<p class="atk-fecha"><?php echo esc_html( ( $is_en ? 'Chapter ' : 'Capítulo ' ) . $chapter['num'] ); ?></p>
							<h2><?php echo esc_html( $chapter['title'] ); ?></h2>
							<?php
							// Generated from the manual's markdown; the generator escapes
							// every value it interpolates, so this is intentionally raw.
							echo $chapter['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</section>
					<?php endforeach; ?>
				</div>
			</div>

			<section class="sw-fin">
				<div class="sw-banda">
					<div>
						<h2><?php echo esc_html( $copy['cta_title'] ); ?></h2>
						<p><?php echo esc_html( $copy['cta_body'] ); ?></p>
					</div>
					<div class="sw-ctas">
						<a class="sw-btn azul" href="<?php echo esc_url( $patreon_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $copy['cta_patreon'] ); ?></a>
						<a class="sw-btn sec" href="<?php echo esc_url( $github_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $copy['cta_github'] ); ?></a>
					</div>
				</div>
				<p class="sw-marca"><?php echo esc_html( sprintf( $copy['foot'], $version ) ); ?> <?php echo esc_html( $copy['disclaimer'] ); ?></p>
			</section>
		</div>
	</div>

	<script>
	( function () {
		var toc = document.getElementById( 'nme-manual-toc' );
		var sections = document.querySelectorAll( '.nme-manual-chapter' );

		if ( ! toc || ! sections.length || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}

		var links = {};
		Array.prototype.forEach.call( toc.querySelectorAll( 'a' ), function ( a ) {
			links[ a.getAttribute( 'href' ).slice( 1 ) ] = a;
		} );

		var visible = {};

		function paint() {
			var current = '';
			Array.prototype.forEach.call( sections, function ( section ) {
				if ( ! current && visible[ section.id ] ) {
					current = section.id;
				}
			} );
			Object.keys( links ).forEach( function ( id ) {
				links[ id ].classList.toggle( 'is-current', id === current );
			} );
		}

		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				visible[ entry.target.id ] = entry.isIntersecting;
			} );
			paint();
		}, { rootMargin: '0px 0px -70% 0px', threshold: 0 } );

		Array.prototype.forEach.call( sections, function ( section ) {
			observer.observe( section );
		} );
	}() );
	</script>
	<?php
}
