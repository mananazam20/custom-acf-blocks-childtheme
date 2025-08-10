<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
    <div class="container header-container">
        <div class="header-wrap">
        <!-- Left: Logo -->
        <div class="header-logo">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <?php 
                if ( has_custom_logo() ) {
                    the_custom_logo();
                } else {
                    bloginfo('name');
                }
                ?>
            </a>
        </div>

        <!-- Center: Menu -->
        <nav class="header-nav" role="navigation">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-menu',
                'fallback_cb'    => false,
            ) );
            ?>
        </nav>

        <!-- Right: Login Button -->
        <div class="header-login">
            <a href="<?php echo wp_login_url(); ?>" class="login-btn">Login</a>
        </div>

        <!-- Mobile Menu Toggle -->
        <button class="menu-toggle" aria-label="Toggle Menu">☰</button>
        </div>
    </div>
</header>