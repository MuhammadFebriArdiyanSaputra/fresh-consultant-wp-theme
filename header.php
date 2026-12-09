<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Lewati ke konten</a>

<header class="site-header" id="site-header">
    <div class="container header-inner">

        <a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
            <img class="site-logo__dark" src="<?php echo esc_url( fresh_img( 'logo.png' ) ); ?>" alt="Fresh Consultant" height="56">
            <img class="site-logo__light" src="<?php echo esc_url( fresh_img( 'logo-light.png' ) ); ?>" alt="" height="56">
        </a>

        <button class="nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false" aria-label="Buka menu">
            <span class="nav-toggle__bar"></span>
            <span class="nav-toggle__bar"></span>
            <span class="nav-toggle__bar"></span>
        </button>

        <nav class="primary-nav" id="primary-nav" aria-label="Menu utama">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-menu',
                'fallback_cb'    => 'fresh_nav_fallback',
            ) );
            ?>
            <a class="btn btn-primary nav-cta" href="<?php echo esc_url( home_url( '/pendaftaran/' ) ); ?>">Hubungi Kami</a>
        </nav>

        <div class="header-actions">
            <button class="search-toggle" type="button" aria-controls="header-search" aria-expanded="false" aria-label="Cari">
                <?php echo fresh_icon( 'search', 18 ); ?>
            </button>
            <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/pendaftaran/' ) ); ?>">Hubungi Kami</a>
        </div>
    </div>

    <div class="header-search" id="header-search" hidden>
        <div class="container">
            <form role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ?: home_url( '/pelatihan/' ) ); ?>">
                <input type="search" name="q" placeholder="Cari pelatihan atau kompetensi..." value="<?php echo isset( $_GET['q'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ) : ''; ?>">
                <button class="btn btn-primary" type="submit">Cari</button>
            </form>
        </div>
    </div>
</header>

<main id="main" class="site-main">