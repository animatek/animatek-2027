<?php
/**
 * Template Name: Empezar
 *
 * "¿Por dónde empiezo?" — el enrutador, en su página propia.
 *
 * Es el enlace para pegar en las descripciones de YouTube. El recorrido y las
 * listas están en inc/animatek-empezar.php y los pinta
 * template-parts/block-enrutador.php, que es el mismo que vive dentro del Lab.
 *
 * Aquí cada resultado empuja al Lab, que es lo único de todo esto que deja un
 * correo en la lista; los vídeos se abren dentro de la página para no regalar
 * la visita a YouTube.
 *
 * @package Animatek
 */

get_header();
?>
<div id="primary" class="atk-home">
    <section class="atk-wrap atk-entrada atk-entrada--sola atk-empezar__cab">
        <div>
            <h1>Dime en qué punto estás y te digo qué ver</h1>
            <p class="atk-hero__intro">Hay más de cuatrocientos vídeos en el canal y no todos valen para ti hoy. Dos preguntas y te doy una lista corta, en orden, con lo gratis por delante.</p>
        </div>
    </section>

    <div class="atk-wrap atk-empezar">
        <?php get_template_part( 'template-parts/block-enrutador', null, [ 'contexto' => 'publico', 'nivel' => 'h2' ] ); ?>
        <p class="atk-nota">
            El canal, los Labs y el <a class="atk-enlace" href="<?php echo esc_url( home_url( '/glosario/' ) ); ?>">glosario</a> son gratis.
            Si prefieres un camino ordenado, están los <a class="atk-enlace" href="<?php echo esc_url( home_url( '/academia/' ) ); ?>">cursos de música electrónica</a>.
        </p>
    </div>
</div>
<?php
get_footer();
