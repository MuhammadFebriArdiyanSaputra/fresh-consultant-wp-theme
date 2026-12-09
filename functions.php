<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/pelatihan.php';
require_once get_template_directory() . '/inc/pelatihan-query.php';
require_once get_template_directory() . '/inc/demo-data.php';
require_once get_template_directory() . '/inc/registration.php';
require_once get_template_directory() . '/inc/pelatihan-detail.php';
require_once get_template_directory() . '/inc/enrollment.php';

function fresh_body_classes( $classes ) {
    if ( is_post_type_archive( 'pelatihan' ) ) {
        $classes[] = 'has-hero';
    }
    return $classes;
}
add_filter( 'body_class', 'fresh_body_classes' );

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
    wp_enqueue_style( 'fresh-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', array(), null );
    wp_enqueue_style( 'fresh-style', get_stylesheet_uri(), array(), '1.0.0' );
    wp_enqueue_style( 'fresh-main', get_template_directory_uri() . '/assets/css/main.css', array( 'fresh-style', 'fresh-fonts' ), '1.0.0' );
    wp_enqueue_script( 'fresh-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true );
    if ( is_page( 'pendaftaran' ) ) {
        wp_enqueue_script( 'fresh-registration', get_template_directory_uri() . '/assets/js/registration.js', array(), '1.0.0', true );
        wp_localize_script( 'fresh-registration', 'freshReg', array(
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'fresh_registration' ),
        ) );
    }
    if ( is_singular( 'pelatihan' ) ) {
        wp_enqueue_script( 'fresh-detail', get_template_directory_uri() . '/assets/js/detail.js', array(), '1.0.0', true );
        wp_localize_script( 'fresh-detail', 'freshEnroll', array(
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'fresh_enrollment' ),
        ) );
    }
}
add_action( 'wp_enqueue_scripts', 'fresh_assets' );