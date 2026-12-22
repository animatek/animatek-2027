<?php get_header(); ?>
<div id="primary" class="atk-home">
    <section class="atk-wrap atk-entrada">
        <div>
            <p class="atk-rotulo">Error 404</p>
            <h1>Aquí no hay nada conectado.</h1>
            <p class="atk-hero__intro">La página que buscas no existe o ha cambiado de sitio. Prueba a buscarla o sigue por aquí.</p>
            <form class="atk-buscar" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <input type="search" name="s" aria-label="Buscar en la web" placeholder="Bitwig, filtros, UZZ…" required>
                <button class="atk-boton">Buscar</button>
            </form>
            <div class="atk-hero__acciones">
                <?php foreach ( [ 'Inicio' => '/', 'Labs gratis' => '/labs/', 'Cursos' => '/academia/', 'Software' => '/software/', 'Contacto' => '/contacto/' ] as $texto => $ruta ) : ?>
                    <a class="atk-enlace" href="<?php echo esc_url( home_url( $ruta ) ); ?>"><?php echo esc_html( $texto ); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <svg class="atk-suelto" viewBox="0 0 640 520" aria-hidden="true">
            <rect x="70" y="30" width="250" height="460" rx="6" fill="#232428"/><rect x="70" y="30" width="250" height="8" fill="#2c7fff"/>
            <text x="195" y="150" text-anchor="middle" font-size="92" font-weight="850" letter-spacing="-5" fill="#fff">404</text>
            <g fill="#0f1012" stroke="#8d919b" stroke-width="6"><circle cx="130" cy="260" r="24"/><circle cx="260" cy="260" r="24"/><circle cx="130" cy="350" r="24"/><circle cx="260" cy="350" r="24"/><circle cx="130" cy="435" r="24"/></g>
            <circle cx="260" cy="435" r="24" fill="#0f1012" stroke="#f6b51e" stroke-width="6"/>
            <path d="M130 260C130 420 350 500 440 400S430 180 540 190" fill="none" stroke="#0b2a7a" stroke-opacity=".15" stroke-width="18" transform="translate(8 14)"/>
            <path d="M130 260C130 420 350 500 440 400S430 180 540 190" fill="none" stroke="#2c7fff" stroke-width="18" stroke-linecap="round"/>
            <circle cx="130" cy="260" r="20" fill="#2c7fff"/>
            <g transform="rotate(5 540 190)"><rect x="528" y="172" width="54" height="36" rx="7" fill="#17181b"/><path d="M582 190h34" stroke="#8d919b" stroke-width="13"/><path d="M616 190h9" stroke="#8d919b" stroke-width="9" stroke-linecap="round"/></g>
        </svg>
    </section>
</div>
<?php
get_footer();
