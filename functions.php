<?php
function refugio_style(){

    wp_enqueue_style(
        'refugio_style',
        get_template_directory_uri().'/style.css',
        array(),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts','refugio_style');

function refugio_feliz_menus() {
    register_nav_menus(
        array(
            'menu-principal' => __('Menú Principal','refugio-feliz'),
            'menu-secundario'=>__('Menu Secundario', 'refugiofeliz'),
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

function img_destacada(){
    add_theme_support('post-thumbnails');
}

add_action('after_setup_theme', 'img_destacada');

function footer_widget_init(){
    register_sidebar(array(
        'name' => __('Footer Contacto', 'refugiofeliz'),
        'id' => 'footer-contacto',
        'description' => __('Widgets para el pie de página, contacto', 'refugiofeliz'),
        'before_widget' => '<div id = "%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>'
    ));
}
add_action('widgets_init', 'footer_widget_init');