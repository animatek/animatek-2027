<?php
/** /glosario/: todos los términos, por orden alfabético, con buscador y filtro por categoría. */
$categorias = animatek_glosario()['categories'];
// Los términos salen del plugin Animatek Glosario. Sin él, del array de siempre.
$terminos = function_exists( 'agl_terminos' ) ? agl_terminos() : animatek_glosario()['terms'];
usort( $terminos, static fn( array $a, array $b ): int => strcasecmp( remove_accents( $a['term'] ), remove_accents( $b['term'] ) ) );

// Lo que no empieza por letra cae en el grupo «#», que va primero.
$grupos = [];
foreach ( $terminos as $termino ) {
    $inicial = strtoupper( mb_substr( remove_accents( $termino['term'] ), 0, 1 ) );
    $grupos[ preg_match( '/[A-Z]/', $inicial ) ? $inicial : '#' ][] = $termino;
}
ksort( $grupos );
$ancla = static fn( string $letra ): string => 'letter-' . ( '#' === $letra ? 'num' : $letra );

get_header();
?>
<div id="primary" class="atk-home">
    <header class="atk-wrap atk-entrada atk-entrada--sola">
        <div>
            <h1>Glosario de producción musical</h1>
            <p class="atk-hero__intro"><?php echo count( $terminos ); ?> términos de síntesis, mezcla, audio digital, VCV Rack y Bitwig Studio, explicados en español.</p>
        </div>
        <div class="atk-buscar">
            <label for="glosario-search" class="sr-only">Buscar un término</label>
            <input type="search" id="glosario-search" placeholder="Buscar un término" autocomplete="off">
        </div>
        <div class="atk-filtros" id="glosario-categories" role="group" aria-label="Categorías">
            <button type="button" data-category="all" aria-pressed="true">Todos</button>
            <?php foreach ( $categorias as $clave => $categoria ) : ?>
                <button type="button" data-category="<?php echo esc_attr( $clave ); ?>" aria-pressed="false"><?php echo esc_html( $categoria['label'] ); ?></button>
            <?php endforeach; ?>
        </div>
        <p id="glosario-cuenta" class="sr-only" role="status"></p>
    </header>

    <nav class="atk-letras" id="glosario-alphabet" aria-label="Ir a una letra">
        <div class="atk-wrap">
            <?php foreach ( array_keys( $grupos ) as $letra ) : ?><a href="#<?php echo esc_attr( $ancla( $letra ) ); ?>"><?php echo esc_html( $letra ); ?></a><?php endforeach; ?>
        </div>
    </nav>

    <div class="atk-wrap atk-glosario">
        <?php // El formulario acompaña todo el listado: al final de la página no llegaba nadie. ?>
        <aside id="glosario-lab-aside"><?php get_template_part( 'template-parts/glosario-lab-form' ); ?></aside>

        <div id="glosario-list">
            <?php foreach ( $grupos as $letra => $lista ) : ?>
                <section class="atk-letra" aria-labelledby="<?php echo esc_attr( $ancla( $letra ) ); ?>">
                    <h2 id="<?php echo esc_attr( $ancla( $letra ) ); ?>"><?php echo esc_html( $letra ); ?></h2>
                    <div class="atk-terminos"><?php foreach ( $lista as $termino ) { animatek_glosario_termino( $termino ); } ?></div>
                </section>
            <?php endforeach; ?>
            <p id="glosario-empty" hidden>No hay ningún término con esa búsqueda. Prueba con otra palabra o con otra categoría.</p>
        </div>
    </div>
</div>

<script>
(function () {
    // Sin tildes ni mayúsculas: «sintesis» encuentra «Síntesis».
    var llano = function (t) { return t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim(); };
    var buscador = document.getElementById('glosario-search');
    var botones = document.querySelectorAll('#glosario-categories button');
    var letras = document.querySelectorAll('#glosario-alphabet a');
    var grupos = Array.from(document.querySelectorAll('.atk-letra'), function (g, i) {
        return { el: g, letra: letras[i], terminos: Array.from(g.querySelectorAll('.atk-termino'), function (t) {
            return { el: t, texto: llano(t.textContent) };
        }) };
    });
    var categoria = 'all';

    function filtrar() {
        var busca = llano(buscador.value), total = 0;
        grupos.forEach(function (g) {
            var hay = 0;
            g.terminos.forEach(function (t) {
                var ver = (categoria === 'all' || t.el.dataset.category === categoria) && t.texto.indexOf(busca) !== -1;
                t.el.hidden = !ver;
                hay += ver;
            });
            g.el.hidden = g.letra.hidden = !hay;
            total += hay;
        });
        document.getElementById('glosario-empty').hidden = total > 0;
        document.getElementById('glosario-cuenta').textContent = total + (total === 1 ? ' término' : ' términos');
    }

    buscador.addEventListener('input', filtrar);
    botones.forEach(function (boton) {
        boton.addEventListener('click', function () {
            botones.forEach(function (b) { b.setAttribute('aria-pressed', b === boton); });
            categoria = boton.dataset.category;
            filtrar();
        });
    });
    if (buscador.value) filtrar(); // el navegador recuerda la búsqueda al volver atrás
})();
</script>
<?php
get_footer();
