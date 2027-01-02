<?php
/**
 * Locker de contenido con formulario nativo de Brevo.
 *
 * Renderiza la "puerta" (gate) que oculta el contenido bloqueado
 * hasta que el visitante se suscribe. Tras el éxito, el JS marca
 * la suscripción en localStorage y revela el contenedor que tenga
 * id="locked-content".
 *
 * @var array $args {
 *     @type string $form_action  URL POST del formulario Brevo (obligatorio).
 *     @type string $storage_key  Clave de localStorage para recordar el desbloqueo.
 *     @type string $title        Encabezado del locker.
 *     @type string $description  HTML de la descripción (puede contener <strong>).
 *     @type string $email_label  Texto de la etiqueta del input email.
 *     @type string $email_help   Ayuda opcional bajo el input.
 *     @type array  $extra_hidden Pares ['name' => 'value'] de inputs hidden adicionales.
 *     @type string $gate_class   Clases extra para el contenedor exterior.
 *     @type string $box_class    Clases extra para la tarjeta interior.
 * }
 */

$defaults = [
    'form_action'  => '',
    'storage_key'  => 'animatek_locker_unlocked',
    'title'        => 'Desbloquea el contenido',
    'description'  => 'Introduce tu email para acceder <strong>GRATIS</strong>.',
    'email_label'  => 'Tu email',
    'email_help'   => '',
    'extra_hidden' => [],
    'gate_class'   => '',
    'box_class'    => '',
];

$args = wp_parse_args(is_array($args ?? null) ? $args : [], $defaults);

if (empty($args['form_action'])) {
    return;
}
?>
<?php animatek_lab_cuenta( $args['storage_key'] ); ?>
<?php /* Quien ya dejó su correo no llega a ver el formulario: esconderlo después movía la página. */ ?>
<script data-no-optimize="1" data-no-defer="1">try { if (localStorage.getItem(<?php echo wp_json_encode($args['storage_key']); ?>) === 'true') document.documentElement.classList.add('lab-abierto') } catch (e) {}</script>
<div id="locker-gate" class="atk-puerta atk-wrap <?php echo esc_attr($args['gate_class']); ?>">
    <div class="atk-puerta__caja <?php echo esc_attr($args['box_class']); ?>">
        <div class="atk-puerta__texto">
            <h2><?php echo esc_html($args['title']); ?></h2>
            <p><?php echo wp_kses_post($args['description']); ?></p>
        </div>
        <div>

        <style>
            #sib-container input:-ms-input-placeholder,
            #sib-container input::placeholder,
            #sib-container textarea::placeholder { text-align: left; font-family: Helvetica, sans-serif; color: #c0ccda; }
            #sib-container a { text-decoration: underline; color: #2BB2FC; }
            .sib-form-message-panel { display: none; }
        </style>
        <link rel="stylesheet" href="https://sibforms.com/forms/end-form/build/sib-styles.css">

        <div class="sib-form" style="text-align: center;">
            <div id="sib-form-container" class="sib-form-container" style="display: inline-block; width: 100%; max-width: 540px;">
                <div id="error-message" class="sib-form-message-panel" style="font-size:16px; text-align:left; font-family:Helvetica, sans-serif; color:#661d1d; background-color:#ffeded; border-radius:3px; border-color:#ff4949;max-width:540px;">
                    <div class="sib-form-message-panel__text sib-form-message-panel__text--center">
                        <span class="sib-form-message-panel__inner-text">No hemos podido validar tu email.</span>
                    </div>
                </div>

                <div id="success-message" class="sib-form-message-panel" style="font-size:16px; text-align:left; font-family:Helvetica, sans-serif; color:#085229; background-color:#e7faf0; border-radius:3px; border-color:#13ce66;max-width:540px;">
                    <div class="sib-form-message-panel__text sib-form-message-panel__text--center">
                        <span class="sib-form-message-panel__inner-text">¡Hecho! Abriendo la guía…</span>
                    </div>
                </div>

                <div id="sib-container" class="sib-container--large sib-container--vertical" style="text-align:center; background-color:rgba(255,255,255,1); max-width:540px; border-radius:3px; border-width:1px; border-color:#C0CCD9; border-style:solid; direction:ltr">
                    <form id="sib-form" method="POST" action="<?php echo esc_url($args['form_action']); ?>" data-type="subscription">
                        <div style="padding: 8px 0;">
                            <div class="sib-input sib-form-block">
                                <div class="form__entry entry_block">
                                    <div class="form__label-row">
                                        <label class="entry__label" style="font-weight: 700; text-align:left; font-size:16px; font-family:Helvetica, sans-serif; color:#3c4858;" for="EMAIL" data-required="*"><?php echo esc_html($args['email_label']); ?></label>
                                        <div class="entry__field">
                                            <input class="input " type="text" id="EMAIL" name="EMAIL" autocomplete="email" inputmode="email" placeholder="tu@email.com" data-required="true" required />
                                        </div>
                                    </div>
                                    <label class="entry__error entry__error--primary" style="font-size:16px; text-align:left; font-family:Helvetica, sans-serif; color:#661d1d; background-color:#ffeded; border-radius:3px; border-color:#ff4949;"></label>
                                    <?php if (!empty($args['email_help'])): ?>
                                    <label class="entry__specification" style="font-size:12px; text-align:left; font-family:Helvetica, sans-serif; color:#8390A4;">
                                        <?php echo esc_html($args['email_help']); ?>
                                    </label>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div style="padding: 8px 0;">
                            <div class="sib-form-block" style="text-align: left">
                                <button class="sib-form-block__button sib-form-block__button-with-loader" style="font-size:16px; text-align:left; font-weight:700; font-family:Helvetica, sans-serif; color:#FFFFFF; background-color:#3E4857; border-radius:3px; border-width:0px;" form="sib-form" type="submit">
                                    <svg class="icon clickable__icon progress-indicator__icon sib-hide-loader-icon" viewBox="0 0 512 512">
                                        <path d="M460.116 373.846l-20.823-12.022c-5.541-3.199-7.54-10.159-4.663-15.874 30.137-59.886 28.343-131.652-5.386-189.946-33.641-58.394-94.896-95.833-161.827-99.676C261.028 55.961 256 50.751 256 44.352V20.309c0-6.904 5.808-12.337 12.703-11.982 83.556 4.306 160.163 50.864 202.11 123.677 42.063 72.696 44.079 162.316 6.031 236.832-3.14 6.148-10.75 8.461-16.728 5.01z" />
                                    </svg>
                                    Abrir la guía
                                </button>
                            </div>
                        </div>
                        <input type="text" name="email_address_check" value="" class="input--hidden">
                        <input type="hidden" name="locale" value="es">
                        <?php foreach ($args['extra_hidden'] as $name => $value): ?>
                        <input type="hidden" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>">
                        <?php endforeach; ?>
                        <?php // De qué vídeo de YouTube viene; lo rellena origen-video.php ?>
                        <input type="hidden" name="ORIGEN_VIDEO" value="">
                    </form>
                </div>
            </div>
        </div>

        <?php get_template_part('template-parts/origen-video'); ?>

        <p class="atk-puerta__nota">Si el formulario no carga, prueba a desactivar el bloqueador de anuncios.</p>
        </div>
    </div>
</div>

<script>
    window.REQUIRED_CODE_ERROR_MESSAGE = 'Elija un código de país';
    window.LOCALE = 'es';
    window.EMAIL_INVALID_MESSAGE = window.SMS_INVALID_MESSAGE = "Revisa el email: no parece válido.";
    window.REQUIRED_ERROR_MESSAGE = "Este campo no puede quedarse vacío.";
    window.GENERIC_INVALID_MESSAGE = "Revisa el email: no parece válido.";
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
        var STORAGE_KEY = <?php echo wp_json_encode($args['storage_key']); ?>;

        document.addEventListener('DOMContentLoaded', function () {
            var lockedContent = document.getElementById('locked-content');
            var lockerGate = document.getElementById('locker-gate');
            var successMessage = document.getElementById('success-message');

            function unlockContent() {
                if (window.animatekLabAbierto) window.animatekLabAbierto();
                if (!lockerGate || !lockedContent) return;
                lockerGate.style.display = 'none';
                lockedContent.classList.remove('blur-xl', 'grayscale', 'opacity-20', 'h-[600px]', 'overflow-hidden', 'select-none', 'pointer-events-none');
                lockedContent.classList.add('opacity-100');
                var overlay = lockedContent.querySelector('.absolute.inset-0.bg-gradient-to-b');
                if (overlay) overlay.style.display = 'none';
            }

            if (localStorage.getItem(STORAGE_KEY) === 'true') {
                unlockContent();
            }

            if (successMessage) {
                var observer = new MutationObserver(function () {
                    if (successMessage.style.display === 'block' || successMessage.style.display === '' || successMessage.offsetParent !== null) {
                        localStorage.setItem(STORAGE_KEY, 'true');
                        setTimeout(function () {
                            unlockContent();
                            lockedContent.scrollIntoView();
                        }, 2000);
                    }
                });
                observer.observe(successMessage, { attributes: true, attributeFilter: ['style', 'class'] });
            }
        });
    })();
</script>
