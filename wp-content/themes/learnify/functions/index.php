<?php

function custom_enqueue_styles()
{

    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';

    wp_enqueue_style(
        'google-roboto',
        'https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'bootstrap-style',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css',
        array()
    );

    wp_enqueue_style(
        'remixicon-style',
        'https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css',
        array()
    );

    wp_enqueue_style(
        'custom-style',
        get_home_url() . '/assets/scss/style.min.css',
        array(),
        date('YmdHis')
    );
}
add_action('wp_enqueue_scripts', 'custom_enqueue_styles');

function custom_enqueue_scripts()
{

    wp_enqueue_script(
        'bootstrap-script',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js',
        array('jquery'),
        '1.0',
        true
    );

    wp_enqueue_script(
        'slick-script',
        'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js',
        array('jquery'),
        '1.0',
        true
    );

    wp_enqueue_script(
        'custom-script',
        get_home_url() . '/assets/js/main.js',
        array('jquery'),
        date('YmdHis'),
        true
    );
}
add_action('wp_enqueue_scripts', 'custom_enqueue_scripts');
