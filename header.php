<?php
/**
 * Theme header template.
 *
 * @package Animatek
 */

$animatek_actions = animatek_header_action_items();
$animatek_user    = is_user_logged_in() ? wp_get_current_user() : null;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="claro">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
    <meta name="google-adsense-account" content="ca-pub-5093101899692258">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-slate-200 text-zinc-900 antialiased'); ?>>
<?php do_action('tailpress_site_before'); ?>

<div id="page" class="min-h-screen flex flex-col">
    <?php do_action('tailpress_header'); ?>

    <a class="atk-skip" href="#content"><?php esc_html_e('Saltar al contenido', 'animatek'); ?></a>
    <header class="atk-top">
        <div class="atk-wrap atk-top__fila">
            <a class="atk-marca" href="<?php echo esc_url(home_url('/')); ?>">
                <img src="<?php echo esc_url(get_theme_file_uri('images/portada/Logotek2025azulwebp.webp')); ?>" alt="" width="40" height="40">
                <?php bloginfo('name'); ?>
            </a>

            <?php if (has_nav_menu('primary')): ?>
                <nav id="primary-navigation" class="atk-menu" aria-label="<?php esc_attr_e('Principal', 'animatek'); ?>">
                    <?php wp_nav_menu(['container' => false, 'theme_location' => 'primary', 'fallback_cb' => false]); ?>
                </nav>
            <?php endif; ?>

            <?php /* La cuenta y el contacto salen del <ul>: ver animatek_header_action_items(). */ ?>
            <div class="atk-acciones">
                <?php if (!empty($animatek_actions['cuenta'])): ?>
                    <a class="atk-cuenta" href="<?php echo esc_url($animatek_actions['cuenta']); ?>">
                        <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0"></path></svg>
                        <span><?php echo $animatek_user ? esc_html__('Mi cuenta', 'animatek') : esc_html__('Entrar', 'animatek'); ?></span>
                    </a>
                <?php endif; ?>
                <?php if (has_nav_menu('primary')): ?>
                    <button type="button" aria-label="<?php esc_attr_e('Abrir menú', 'animatek'); ?>" aria-expanded="false" aria-controls="mobile-nav" id="primary-menu-toggle" class="icon-btn nav-toggle">
                        <svg class="i-open" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 8h20M2 16h20" /></svg>
                        <svg class="i-close" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 5l14 14M19 5 5 19" /></svg>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <?php if (has_nav_menu('primary')): ?>
        <?php
        /**
         * Menú móvil: overlay propio a pantalla completa, no el <ul> de
         * escritorio encogido. El JS (resources/js/app.js) alterna .is-open.
         */
        ?>
        <div class="mobile-nav" id="mobile-nav" aria-hidden="true">
            <nav aria-label="<?php esc_attr_e('Menú móvil', 'animatek'); ?>">
                <?php
                wp_nav_menu([
                    'container'      => false,
                    'menu_class'     => 'mobile-nav__menu',
                    'theme_location' => 'primary',
                    'fallback_cb'    => false,
                ]);
                ?>
            </nav>

            <div class="mobile-nav__meta">
                <?php if (!empty($animatek_actions['cuenta'])): ?>
                    <a class="mobile-nav__btn" href="<?php echo esc_url($animatek_actions['cuenta']); ?>">
                        <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0"></path></svg>
                        <?php echo $animatek_user ? esc_html__('Mi escritorio', 'animatek') : esc_html__('Entrar', 'animatek'); ?>
                    </a>
                <?php endif; ?>

                <?php if (!empty($animatek_actions['contacto'])): ?>
                    <a class="mobile-nav__btn" href="<?php echo esc_url($animatek_actions['contacto']); ?>">
                        <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75A2.25 2.25 0 0 1 4.5 4.5h15a2.25 2.25 0 0 1 2.25 2.25Z"></path><path d="M21.75 7.017a2.25 2.25 0 0 1-1.02 1.89l-6.75 4.5a2.25 2.25 0 0 1-2.46 0l-6.75-4.5a2.25 2.25 0 0 1-1.02-1.89"></path></svg>
                        <?php esc_html_e('Contacto', 'animatek'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php /* En el aula y la cuenta distrae. */ ?>
    <?php if (!animatek_es_zona_alumno()) { get_template_part('template-parts/aviso'); } ?>

    <div id="content" class="site-content grow">
        <?php do_action('tailpress_content_start'); ?>
        <main>
