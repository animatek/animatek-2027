<?php
/**
 * /software/ y /software-eng/: cuatro puertas, una por instrumento, y lo último publicado.
 * VCV Rack lleva a su categoría (/software/vcv-rack/); las demás van directas al producto
 * mientras tengan uno o dos. Cada producto sale una sola vez.
 * Las ilustraciones comparten trazo con las de los Labs: resources/dibujos/software.py.
 */
function animatek_software_hub_render( string $locale = 'es' ): void {
    if ( ! function_exists( 'animatek_vcv_modules_data' ) ) {
        require_once get_theme_file_path( 'inc/animatek-vcv-module-template.php' );
    }

    $is_en   = 'en' === $locale;
    $suffix  = $is_en ? '-eng' : '';
    $t       = static fn( string $es, string $en ): string => $is_en ? $en : $es;
    $catalog = animatek_vcv_catalog();
    $modules = animatek_vcv_modules_data();
    $vcv_url = animatek_vcv_category_url( $is_en );

    $nme_url = home_url( '/animatek-nme' . $suffix . '/' );
    $g1_url  = home_url( '/g1-emu' . $suffix . '/' );
    $fm1_url = home_url( '/atek303-fm1' . $suffix . '/' );
    $uzz_url = home_url( '/ultimate-ztep-zequencer' . $suffix . '/' );

    $doors = [
        [
            'url'   => $nme_url,
            'image' => get_theme_file_uri( 'images/software/nord-modular.svg' ),
            'meta'  => $t( 'Editor y emulador', 'Editor and emulator' ),
            'title' => 'Nord Modular G1',
            'text'  => $t( 'Animatek NME, el editor moderno (19 €).', 'Animatek NME, the modern editor (€19).' ),
            'also'  => [ $g1_url, $t( 'G1-Emu, el emulador (gratis) →', 'G1-Emu, the emulator (free) →' ) ],
        ],
        [
            'url'   => $vcv_url,
            'image' => get_theme_file_uri( 'images/software/vcv-rack.svg' ),
            'meta'  => sprintf( $t( '%d módulos · gratis', '%d modules · free' ), count( $catalog ) ),
            'title' => 'VCV Rack',
            'text'  => $t( 'Secuenciadores, sonido, MIDI a CV y paneles.', 'Sequencers, sound, MIDI to CV and panels.' ),
        ],
        [
            'url'   => $fm1_url,
            'image' => get_theme_file_uri( 'images/software/fm-1.svg' ),
            'meta'  => $t( 'Firmware · gratis', 'Firmware · free' ),
            'title' => $t( 'M-VAVE FM-1 y SMK-37 Pro', 'M-VAVE FM-1 and SMK-37 Pro' ),
            'text'  => $t( 'ATEK303: voz acid y patrones dentro del aparato.', 'ATEK303: an acid voice and patterns inside the device.' ),
        ],
        [
            'url'   => $uzz_url,
            'image' => get_theme_file_uri( 'images/software/ableton-live.svg' ),
            'meta'  => $t( 'Max for Live · 10 €', 'Max for Live · €10' ),
            'title' => 'Ableton Live',
            'text'  => $t( 'UZZ: 16 pasos con matriz de modulación.', 'UZZ: 16 steps with a modulation matrix.' ),
        ],
    ];

    // Lo último publicado: se cambia a mano al sacar algo nuevo.
    $latest = [
        [ $nme_url, get_theme_file_uri( 'images/software/nord-modular.svg' ), 'Animatek NME 0.30', $t( '40 módulos nuevos de G1-Mods · 29 dic', '40 new G1-Mods modules · 29 Dec' ) ],
        [ animatek_vcv_module_url( $modules['eclipse'], $is_en ), get_theme_file_uri( 'images/software/vcv-rack.svg' ), 'ECLIPSE ' . $t( 'y', 'and' ) . ' ECLIPSE PITCH', $t( 'Nuevos en VCV Rack', 'New in VCV Rack' ) . ' · ' . animatek_vcv_plugin_version() ],
        [ $fm1_url, get_theme_file_uri( 'images/software/fm-1.svg' ), 'ATEK303' . ' 1.7.3', $t( 'También en el SMK-37 Pro, step locks y LFO · 29 dic', 'Now on the SMK-37 Pro, step locks and LFOs · 29 Dec' ) ],
    ];

    ?>
    <div id="primary" class="atk-home atk-sw">
        <div class="sw-wrap">
            <div class="sw-top">
                <span></span>
                <a class="sw-lang" href="<?php echo esc_url( home_url( $is_en ? '/software/' : '/software-eng/' ) ); ?>" hreflang="<?php echo $is_en ? 'es' : 'en'; ?>"><?php echo $is_en ? 'ES' : 'EN'; ?></a>
            </div>

            <section class="sw-head">
                <h1>Software</h1>
                <p><?php echo esc_html( $t( 'Secuenciadores, módulos, editores y emuladores creados por Animatek, para VCV Rack, Ableton Live, el Clavia Nord Modular G1, el M-VAVE FM-1 y el SMK-37 Pro.', 'Sequencers, modules, editors and emulators made by Animatek, for VCV Rack, Ableton Live, the Clavia Nord Modular G1 and the M-VAVE FM-1.' ) ); ?></p>
            </section>

            <section class="sw-puertas">
                <?php foreach ( $doors as $door ) : ?>
                    <div class="sw-pu">
                        <img src="<?php echo esc_url( $door['image'] ); ?>" alt="" width="960" height="640">
                        <a class="sw-stretch" href="<?php echo esc_url( $door['url'] ); ?>" aria-label="<?php echo esc_attr( $door['title'] ); ?>"></a>
                        <div class="sw-tx">
                            <small><?php echo esc_html( $door['meta'] ); ?></small>
                            <h2><?php echo esc_html( $door['title'] ); ?></h2>
                            <p><?php echo esc_html( $door['text'] ); ?></p>
                            <?php if ( ! empty( $door['also'] ) ) : ?>
                                <a class="sw-also" href="<?php echo esc_url( $door['also'][0] ); ?>"><?php echo esc_html( $door['also'][1] ); ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="sw-ult">
                <h2><?php echo esc_html( $t( 'Lo último', 'Latest' ) ); ?></h2>
                <div class="sw-g">
                    <?php foreach ( $latest as [ $url, $image, $title, $text ] ) : ?>
                        <a href="<?php echo esc_url( $url ); ?>">
                            <img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy">
                            <div><b><?php echo esc_html( $title ); ?></b><span><?php echo esc_html( $text ); ?></span></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </div>
    <script>
    // Las anclas de la página anterior siguen llevando a su sitio.
    (function () {
        var destinos = <?php echo wp_json_encode( [ 'vcv-rack' => $vcv_url, 'animatek-nme' => $nme_url, 'max-for-live' => $uzz_url ] ); ?>;
        var ancla = window.location.hash.replace('#', '');
        if (destinos[ancla]) { window.location.replace(destinos[ancla]); }
    })();
    </script>
    <?php
}
