<?php
/** Condiciones de compra. @package Animatek */
$atk_dev  = esc_url( home_url( '/reembolso_devoluciones/' ) );
$atk_priv = esc_url( home_url( '/politica-privacidad/#politica-de-privacidad' ) );
?>
<p>Estas condiciones se aplican a todo lo que se vende en animatek.net. Léelas antes de comprar: al hacer el pedido las aceptas.</p>

<h2>Quién vende</h2>
<?php echo animatek_legal_titular(); // phpcs:ignore ?>

<h2>Qué se vende</h2>
<ul>
    <li><strong>Cursos online</strong> en vídeo, que se ven en tu cuenta de esta web.</li>
    <li><strong>Clases y mentorías</strong> individuales por videollamada.</li>
    <li><strong>Descargas:</strong> samples, patches y software musical.</li>
    <li><strong>Cursos presenciales</strong>, cuando los hay. La fecha, el lugar y las plazas se dicen en su página.</li>
</ul>
<p>Lo que incluye cada producto y lo que necesitas para usarlo está en su página de venta.</p>

<h2>Cómo se compra</h2>
<ol>
    <li>Eliges el producto y ves el resumen con el precio final.</li>
    <li>Escribes tu nombre y tu correo, y eliges tarjeta o PayPal.</li>
    <li>Marcas la casilla de acceso inmediato y pagas. Hasta ese momento puedes corregir o quitar lo que quieras.</li>
    <li>Recibes un correo con el pedido. Guárdalo: es tu comprobante.</li>
</ol>
<p>Para comprar tienes que ser mayor de edad. El contrato se hace en español.</p>

<h2>Precio y pago</h2>
<p>Los precios están en euros y con los impuestos incluidos. Pueden cambiar, pero nunca en un pedido ya hecho. El pago lo gestionan Stripe (tarjeta) y PayPal; los datos de tu tarjeta no pasan por esta web ni se guardan en ella.</p>

<h2>Entrega</h2>
<ul>
    <li><strong>Cursos y descargas:</strong> inmediata, en tu cuenta y por correo.</li>
    <li><strong>Clases:</strong> acordamos el día y la hora por correo después del pago.</li>
</ul>

<h2>Devoluciones</h2>
<p>Las clases que no hayamos dado se pueden devolver en 14 días. En los cursos y las descargas pierdes ese plazo al pedir el acceso inmediato, pero si algo falla lo arreglo o te devuelvo el dinero. Está todo explicado en <a href="<?php echo $atk_dev; // phpcs:ignore ?>">Devoluciones</a>.</p>

<h2>Cursos online</h2>
<p>El acceso es personal y dura mientras el curso siga publicado y tengas tu cuenta. Si algún día retiro un curso que has pagado, te aviso con tiempo y te ofrezco una alternativa razonable o el reembolso.</p>

<h2>Clases</h2>
<p>Si no puedes venir, avísame con 48 horas y la movemos. Si avisas más tarde o no apareces, la clase cuenta como dada. Si soy yo quien no puede, eliges entre otra fecha y la devolución íntegra.</p>

<h2>Cursos presenciales</h2>
<p>Si se cancela, eliges entre otra fecha y la devolución íntegra.</p>

<h2>Qué puedes hacer con lo que compras</h2>
<ul>
    <li>Usarlo para ti, también en tu trabajo y en tu música, publicada o no.</li>
    <li>No puedes compartir tu cuenta, ni revender, regalar o publicar los vídeos, los samples, los patches o los programas tal cual.</li>
    <li>El software libre se rige por su propia licencia, que va siempre con él y manda sobre lo anterior.</li>
</ul>
<p>Si alguien reparte el contenido sin permiso, puedo cerrarle el acceso.</p>

<h2>Responsabilidad</h2>
<p>Pongo todo el cuidado en que la web y los productos funcionen, pero no respondo de los cortes o fallos que no dependen de mí, como los de tu conexión o los de otros servicios. Nada de lo que dice esta página recorta los derechos que la ley te da como consumidor.</p>

<h2>Reclamaciones</h2>
<p>Escríbeme a <?php echo animatek_legal_correo(); // phpcs:ignore ?> y lo resolvemos. Si no llegamos a un acuerdo, puedes acudir a la oficina de consumo de tu municipio o comunidad autónoma. Si vives en otro país de la Unión Europea, al <a href="https://cec.consumo.gob.es/">Centro Europeo del Consumidor</a>.</p>
<p>Se aplica la ley española y, si hay que ir a juicio, deciden los juzgados de tu domicilio.</p>

<h2>Tus datos</h2>
<p>Uso los datos de la compra como cuento en la <a href="<?php echo $atk_priv; // phpcs:ignore ?>">política de privacidad</a>.</p>

<h2>Cambios</h2>
<p>Si cambio estas condiciones, a tu compra se le aplican las que había el día que la hiciste.</p>
