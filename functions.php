<?php
function refugio_style(){

    wp_enqueue_style(
        'refugio_style',
        get_stylesheet_uri().'/style.css',
        array(),
        '1.0.0'
    );
}

function refugio_feliz_menus() {
    register_nav_menus(
        array(
            'menu-principal' => __('Menú Principal','refugio-feliz'),
        )
    );
}
add_action('after_setup_theme', 'refugio_feliz_menus');

function refugio_setup() {
    add_theme_support('post-thumbnails');
    add_image_size('custom-medium', 600, 400, true);
    add_image_size('custom-large', 1200, 800, true);
}

add_action('after_setup_theme', 'refugio_setup');