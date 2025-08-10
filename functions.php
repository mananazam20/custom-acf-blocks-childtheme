<?php

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('twentytwentyfive-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('assetsonar-child-style', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
    wp_enqueue_script('assetsonar-child-script', get_stylesheet_directory_uri() . '/assets/custom.js', array('jquery'), true );
});



function assetsonar_register_acf_blocks() {
   
    
    register_block_type( __DIR__ . '/blocks/main-banner' );
    register_block_type( __DIR__ . '/blocks/feature-benefit' );
    register_block_type( __DIR__ . '/blocks/quote' );
    register_block_type( __DIR__ . '/blocks/signup' );
}

add_action( 'init', 'assetsonar_register_acf_blocks' );

// Allow SVG upload
function allow_svg_upload($mimes) {
    $mimes['svg']  = 'image/svg+xml';
    $mimes['svgz'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'allow_svg_upload');


function my_custom_fonts() {
    wp_enqueue_style(
        'my-google-fonts',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap',
        array(),
        null
    );
}
add_action('wp_enqueue_scripts', 'my_custom_fonts');





