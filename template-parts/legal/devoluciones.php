<?php
/** Devoluciones. @package Animatek */
$atk_res = sanitize_key( $_GET['cita'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification
?>
<h2>Clases y mentorías</h2>
<p>Tienes 14 días desde la compra para cambiar de idea, sin explicar por qué. Te devuelvo todo lo que hayas pagado por las clases que no hayamos dado. Si ya hemos dado alguna dentro de esos 14 días porque tú lo pediste, se descuenta su parte.</p>
<p>Para mover una clase de día, avísame con 48 horas.</p>

<h2>Cursos, samples, patches y software</h2>
<p>El acceso es inmediato: puedes verlo o descargarlo todo nada más pagar. Por eso, al comprar marcas una casilla en la que pides ese acceso y aceptas que pierdes los 14 días de devolución.</p>
<p><strong>Si algo falla, eso no cambia nada.</strong> Si un archivo está roto, el curso no se ve o el producto no es lo que decía su página, escríbeme. Lo arreglo y, si no se puede, te devuelvo el dinero. Tienes la garantía legal de conformidad de los contenidos digitales, que es de dos años.</p>
<p>¿Has pagado dos veces o te has equivocado de producto? Escríbeme también.</p>

<h2 id="desistir">Desistir de una compra aquí</h2>
<div class="atk-cita atk-desistir" id="cita" tabindex="-1">
    <div class="atk-cita__hecho"<?php echo 'ok' === $atk_res ? '' : ' hidden'; ?>>
        <p><strong>Desistimiento recibido.</strong> Te he mandado un correo con la fecha y la hora: guárdalo como justificante. Si no lo ves, mira en spam.</p>
    </div>
    <form action="<?php echo esc_url( rest_url( 'animatek/v1/cita' ) ); ?>" method="post"<?php echo 'ok' === $atk_res ? ' hidden' : ''; ?>>
        <input type="hidden" name="tipo" value="devolucion">
        <p class="atk-cita__trampa" aria-hidden="true"><label>No rellenes esto <input type="text" name="web" tabindex="-1" autocomplete="off"></label></p>
        <div class="atk-cita__datos">
            <label>Nombre <input type="text" name="nombre" required maxlength="80" autocomplete="name"></label>
            <label>Correo con el que compraste <input type="email" name="correo" required maxlength="120" autocomplete="email"></label>
        </div>
        <label>Qué compraste, o el número de pedido <input type="text" name="pedido" required maxlength="160"></label>
        <p class="atk-cita__error" role="alert"><?php echo 'error' === $atk_res ? 'No se ha enviado. Revisa los tres campos.' : ''; ?></p>
        <button class="atk-boton" type="submit">Confirmar desistimiento</button>
    </form>
</div>
<p>Si lo prefieres, escríbeme a <?php echo animatek_legal_correo(); // phpcs:ignore ?>. Vale igual.</p>

<h2>Cuándo recibes el dinero</h2>
<p>Como máximo 14 días después de pedirlo, por el mismo medio con el que pagaste y sin gastos para ti.</p>

<h2>Compras anteriores</h2>
<p>Si compraste antes de la fecha de esta página, valen las condiciones que había cuando compraste.</p>
