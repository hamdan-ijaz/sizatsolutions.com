<!DOCTYPE html>
<html lang="<?php bloginfo( 'language' ); ?>">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="top-bar">
  <div class="container">
    <div class="top-links">
      <span><?php echo esc_html( get_field( 'topbar_message', 'option' ) ); ?></span>
    </div>
    <div class="top-right">
      <span><i class="fa-solid fa-phone"></i> <?php echo esc_html( get_field( 'topbar_phone', 'option' ) ); ?></span>
      <span><i class="fa-solid fa-envelope"></i> <?php echo esc_html( get_field( 'topbar_email', 'option' ) ); ?></span>
      <span class="badge"><i class="fa-solid fa-clock"></i> <?php echo esc_html( get_field( 'topbar_badge', 'option' ) ); ?></span>
      <span class="lang-switch"><i class="fa-solid fa-globe"></i> EN <i class="fa-solid fa-chevron-down"></i></span>
    </div>
  </div>
</div>

<header class="site-header">
  <div class="container">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
      <span class="logo-mark"><?php echo esc_html( get_field( 'logo_mark', 'option' ) ); ?></span>
      <span class="logo-text"><?php echo esc_html( get_field( 'logo_text', 'option' ) ); ?><small><?php echo esc_html( get_field( 'logo_subtext', 'option' ) ); ?></small></span>
    </a>
    <nav class="main-nav">
      <?php
      wp_nav_menu( array(
        'theme_location' => 'primary',
        'container'      => false,
        'items_wrap'     => '%3$s',
        'walker'         => new Sizat_Nav_Walker(),
      ) );
      ?>
    </nav>
    <div class="header-actions">
      <button class="icon-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
      <?php
      $cta_link = get_field( 'header_cta_link', 'option' );
      $cta_url  = $cta_link ? get_permalink( $cta_link ) : home_url( '/contact/' );
      ?>
      <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn-primary"><i class="fa-regular fa-calendar-check"></i> <?php echo esc_html( get_field( 'header_cta_text', 'option' ) ); ?></a>
      <button class="icon-btn nav-toggle"><i class="fa-solid fa-bars"></i></button>
    </div>
  </div>
</header>
