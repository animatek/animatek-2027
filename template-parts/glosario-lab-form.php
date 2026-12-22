<?php
/**
 * Formulario del Lab que acompana al listado del glosario.
 *
 * Va en la columna de la izquierda, pegado al scroll, y desaparece en cuanto el
 * visitante deja el email: guarda la misma clave que el locker del Lab, asi que
 * quien se apunta aqui llega a /vcvrack-lab/ con la guia ya desbloqueada.
 *
 * No reutiliza `template-parts/brevo-locker.php` a proposito: aquel es una puerta
 * que tapa un `#locked-content`, y aqui no hay nada que tapar. Comparten el mismo
 * formulario de Brevo via `animatek_vcv_lab_form_action()`.
 *
 * Los ids `sib-form`, `sib-container`, `success-message` y `error-message` son los
 * que busca el script de Brevo; son unicos por pagina, y el glosario no tiene otro
 * formulario suyo.
 */

$action      = animatek_vcv_lab_form_action();
$storage_key = animatek_vcv_lab_storage_key();
?>
<div id="glosario-lab-form" class="glosario-lab-form">

    <p class="atk-rotulo">VCV Rack Lab</p>
    <h2>Saber qué significa está bien. Saber usarlo está mejor.</h2>

    <?php // En móvil el bloque va encima de los términos: sin este párrafo no empuja
          // el glosario una pantalla hacia abajo. ?>
    <p class="glosario-lab-form__texto">Deja tu email y te abro la guía gratuita donde estos términos se convierten en parches que suenan.</p>

    <link rel="stylesheet" href="https://sibforms.com/forms/end-form/build/sib-styles.css">

    <div class="sib-form">
        <div id="sib-form-container" class="sib-form-container">

            <div id="error-message" class="sib-form-message-panel">
                <div class="sib-form-message-panel__text sib-form-message-panel__text--center">
                    <span class="sib-form-message-panel__inner-text">No hemos podido validar tu suscripción.</span>
                </div>
            </div>

            <div id="success-message" class="sib-form-message-panel">
                <div class="sib-form-message-panel__text sib-form-message-panel__text--center">
                    <span class="sib-form-message-panel__inner-text">Listo. Ya tienes el Lab abierto.</span>
                </div>
            </div>

            <div id="sib-container" class="sib-container--large sib-container--vertical">
                <form id="sib-form" method="POST" action="<?php echo esc_url( $action ); ?>" data-type="subscription">
                    <div class="sib-input sib-form-block">
                        <div class="form__entry entry_block">
                            <div class="form__label-row">
                                <label class="entry__label" for="EMAIL">Tu email</label>
                                <div class="entry__field">
                                    <input class="input" type="text" id="EMAIL" name="EMAIL" autocomplete="email"
                                        placeholder="tu@email.com" data-required="true" required />
                                </div>
                            </div>
                            <label class="entry__error entry__error--primary"></label>
                        </div>
                    </div>
                    <div class="sib-form-block">
                        <button class="sib-form-block__button sib-form-block__button-with-loader" form="sib-form"
                            type="submit">
                            <?php // El SVG no es decoracion: al enviar, el script de Brevo hace
                                  // `boton.querySelector("svg").removeClass(...)` sin comprobar si
                                  // existe. Sin el, el clic peta antes de mandar nada. ?>
                            <svg class="icon clickable__icon progress-indicator__icon sib-hide-loader-icon"
                                viewBox="0 0 512 512" aria-hidden="true">
                                <path d="M460.116 373.846l-20.823-12.022c-5.541-3.199-7.54-10.159-4.663-15.874 30.137-59.886 28.343-131.652-5.386-189.946-33.641-58.394-94.896-95.833-161.827-99.676C261.028 55.961 256 50.751 256 44.352V20.309c0-6.904 5.808-12.337 12.703-11.982 83.556 4.306 160.163 50.864 202.11 123.677 42.063 72.696 44.079 162.316 6.031 236.832-3.14 6.148-10.75 8.461-16.728 5.01z" />
                            </svg>
                            Entrar gratis en el Lab
                        </button>
                    </div>
                    <input type="text" name="email_address_check" value="" class="input--hidden">
                    <input type="hidden" name="locale" value="es">
                </form>
            </div>
        </div>
    </div>

    <p class="atk-puerta__nota">
        Solo trucos de VCV Rack. Nada de spam, y te borras cuando quieras.
    </p>
</div>

<script>
    window.REQUIRED_CODE_ERROR_MESSAGE = 'Elija un código de país';
    window.LOCALE = 'es';
    window.EMAIL_INVALID_MESSAGE = window.SMS_INVALID_MESSAGE = "La información que ha proporcionado no es válida.";
    window.REQUIRED_ERROR_MESSAGE = "Este campo no puede quedarse vacío.";
    window.GENERIC_INVALID_MESSAGE = "La información que ha proporcionado no es válida.";
    window.translation = {
        common: {
            selectedList: '{quantity} lista seleccionada',
            selectedLists: '{quantity} listas seleccionadas',
            selectedOption: '{quantity} seleccionado',
            selectedOptions: '{quantity} seleccionados',
        }
    };
    var AUTOHIDE = Boolean(0);
</script>
<script defer src="https://sibforms.com/forms/end-form/build/main.js"></script>
<script>
    (function () {
        var STORAGE_KEY = <?php echo wp_json_encode( $storage_key ); ?>;
        var aside = document.getElementById('glosario-lab-aside');
        var success = document.getElementById('success-message');

        // Se lee aqui mismo, no en DOMContentLoaded: el bloque ya esta en el DOM y
        // asi el que ya esta apuntado no llega a verlo parpadear.
        function esconder() {
            if (aside) aside.remove();
        }

        try {
            if (localStorage.getItem(STORAGE_KEY) === 'true') {
                esconder();
                return;
            }
        } catch (e) {
            // Navegador con el almacenamiento capado: se deja el formulario a la vista.
        }

        // Brevo no avisa de nada: solo destapa su panel de exito. Se vigila ese cambio.
        if (!success) return;
        var observer = new MutationObserver(function () {
            if (success.offsetParent === null) return;
            try {
                localStorage.setItem(STORAGE_KEY, 'true');
            } catch (e) { }
            observer.disconnect();
            setTimeout(esconder, 1200);
        });
        observer.observe(success, { attributes: true, attributeFilter: ['style', 'class'] });
    })();
</script>
