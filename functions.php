<?php
function ex_mil_scripts() {
    $dir = get_template_directory();
    $uri = get_template_directory_uri();

    wp_enqueue_style( 'bootstrap', $uri . '/css/bootstrap.min.css' );
    wp_enqueue_style( 'main-style', $uri . '/css/style.css', array(), filemtime( $dir . '/css/style.css' ) );
    wp_enqueue_style( 'font-awesome', $uri . '/css/font-awesome.css' );
    wp_enqueue_style( 'animate', $uri . '/css/animate.css' );
    wp_enqueue_style( 'hover', $uri . '/css/hover.css' );

    wp_enqueue_script( 'jquery', $uri . '/js/jquery.js', array(), null, true );
    wp_enqueue_script( 'bootstrap', $uri . '/js/bootstrap.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'wow', $uri . '/js/wow.js', array(), null, true );
    wp_enqueue_script( 'index-js', $uri . '/js/index.js', array('jquery'), filemtime( $dir . '/js/index.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'ex_mil_scripts' );

require get_template_directory() . '/inc/acf-theme-options.php';
require get_template_directory() . '/inc/acf-home-fields.php';
require get_template_directory() . '/inc/acf-kontakt-fields.php';
require get_template_directory() . '/inc/acf-service-fields.php';