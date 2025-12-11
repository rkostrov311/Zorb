<?php
/**
 * Подключение скриптов и стилей темы
 */

function zorb_assets() {
	$ver = '0.05';
    // Стили
    wp_enqueue_style('zorb-main_css', get_template_directory_uri() . '/assets/styles/main_global.css', array(), $ver);
    wp_enqueue_style('zorb-font_css', get_template_directory_uri() . '/assets/fonts/stylesheet.css');
    wp_enqueue_style('zorb-font-myriad_css', get_template_directory_uri() . '/assets/fonts/myriad/stylesheet.css');
    wp_enqueue_style('zorb-flat_css', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css');

    // Скрипты
    wp_deregister_script('jquery-core');
    wp_register_script('jquery-core', '//ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js');
    wp_enqueue_script('jquery');

    wp_enqueue_script('zorb-script_libs', get_template_directory_uri() . '/assets/js/libs.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('pickr', 'https://cdn.jsdelivr.net/npm/flatpickr', array(), '3.5.1', true);
    wp_enqueue_script('calc', get_template_directory_uri() . '/assets/js/calc.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);

    // Передаем путь темы в JS
    wp_localize_script('main', 'themeUrl', get_template_directory_uri());
}
add_action('wp_enqueue_scripts', 'zorb_assets');
