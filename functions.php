<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function fresh_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'fresh-consultant' ),
        'footer'  => __( 'Footer Menu', 'fresh-consultant' ),
    ) );
}
add_action( 'after_setup_theme', 'fresh_setup' );

function fresh_assets() {
    wp_enqueue_style( 'fresh-style', get_stylesheet_uri(), array(), '1.0.0' );
    wp_enqueue_style( 'fresh-main', get_template_directory_uri() . '/assets/css/main.css', array( 'fresh-style' ), '1.0.0' );
    wp_enqueue_script( 'fresh-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'fresh_assets' );