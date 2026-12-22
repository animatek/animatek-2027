<?php
/** El certificado, o el formulario para comprobar uno. Se guarda en PDF con la impresión del navegador (A4 apaisado). */
$c      = $args['certificado'] ?? null;
$codigo = $args['codigo'] ?? '';
?>
<div id="primary" class="atk-home atk-wrap">
<?php if ( ! $c ) : ?>
    <section class="atk-comprobar">
        <h1>Comprobar un certificado</h1>
        <p class="atk-hero__intro"><?php echo $codigo ? 'No hay ningún certificado con ese código. Revisa que esté completo.' : 'Escribe el código que aparece abajo en el certificado.'; ?></p>
        <form action="<?php echo esc_url( home_url( '/certificado/' ) ); ?>" method="get">
            <label for="atk-codigo">Código del certificado</label>
            <div><input id="atk-codigo" name="codigo" value="<?php echo esc_attr( $codigo ); ?>" required autocomplete="off" spellcheck="false"><button class="btn-primary" type="submit">Comprobar</button></div>
        </form>
    </section>
<?php else : $mio = get_current_user_id() === $c['alumno']; ?>
    <style>@page { size: A4 landscape; margin: 0; }</style>
    <div class="atk-diploma-barra">
        <p><?php echo $mio ? '<strong>¡Enhorabuena!</strong> Este es tu certificado.' : '<strong>Certificado auténtico.</strong> Emitido por Animatek.'; ?></p>
        <div>
            <button class="btn-primary" type="button" onclick="window.print()">Guardar en PDF</button>
            <?php if ( $mio ) : ?><button class="atk-enlace" type="button" data-copiar="<?php echo esc_url( $c['url'] ); ?>" onclick="navigator.clipboard.writeText(this.dataset.copiar).then(()=>{this.textContent='Enlace copiado'})">Copiar enlace</button><?php endif; ?>
        </div>
    </div>
    <article class="atk-diploma">
        <div class="atk-diploma__texto">
            <p class="atk-diploma__marca"><img src="<?php echo esc_url( get_theme_file_uri( 'images/portada/Logotek2025azulwebp.webp' ) ); ?>" alt="" width="40" height="40">Animatek</p>
            <div>
                <p class="atk-diploma__rotulo">Certificado de curso</p>
                <h1><?php echo esc_html( $c['nombre'] ); ?></h1>
                <p class="atk-diploma__curso">ha terminado <strong><?php echo esc_html( $c['curso'] ); ?></strong></p>
            </div>
            <dl>
                <div><dt>Fecha</dt><dd><?php echo esc_html( $c['fecha'] ); ?></dd></div>
                <div><dt>Formador</dt><dd>Javier Melgar<br>Bitwig Certified Trainer</dd></div>
            </dl>
        </div>
        <div class="atk-diploma__dibujo"><img src="<?php echo esc_url( $c['imagen'] ); ?>" alt="" width="960" height="640"></div>
        <p class="atk-diploma__pie"><span>Curso online de Animatek, no es una titulación oficial.</span><span>Compruébalo en <?php echo esc_html( preg_replace( '#^https?://#', '', untrailingslashit( home_url( '/certificado' ) ) ) ); ?> con el código <strong><?php echo esc_html( $c['codigo'] ); ?></strong></span></p>
    </article>
    <?php if ( $mio ) : ?>
        <p class="atk-diploma-nota"><?php echo $c['falta'] ? 'Falta tu nombre.' : '¿Tu nombre no sale bien?'; ?> <a class="atk-enlace" href="<?php echo esc_url( tutor_utils()->tutor_dashboard_url( 'account/settings' ) ); ?>">Cámbialo en tu cuenta</a></p>
    <?php elseif ( $c['ficha'] ) : ?>
        <p class="atk-diploma-nota"><a class="atk-enlace" href="<?php echo esc_url( $c['ficha'] ); ?>">Ver de qué va el curso</a></p>
    <?php endif; ?>
<?php endif; ?>
</div>
