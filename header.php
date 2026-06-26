<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="format-detection" content="telephone=no">

  <?php if (is_singular() && pings_open()): ?>
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
  <?php endif; ?>

  <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

  <?php wp_body_open(); ?>

  <header class="site-header">

    <div class="container">

      <a href="<?php echo esc_url(home_url('/')); ?>" class="logo"
        aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> - Página inicial">
        <img src="<?php echo esc_url(asset('images/logo.webp')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
          width="180" height="60" loading="eager" fetchpriority="high" decoding="async">
      </a>

      <button class="menu-toggle" type="button" aria-label="Abrir menu principal" aria-expanded="false"
        aria-controls="primary-menu">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <div class="header-right">

        <nav id="primary-menu" aria-label="Menu principal">
          <?php get_template_part('template-parts/header/navigation'); ?>
        </nav>

        <a href="#" class="btn btn-secondary" target="_blank" rel="noopener noreferrer"
          aria-label="Solicitar orçamento">
          <span>Solicitar orçamento</span>
          <img src="<?php echo esc_url(asset('icons/mdi-light_arrow-down.svg')); ?>" alt="" aria-hidden="true"
            width="20" height="20" decoding="async">
        </a>

      </div>

    </div>

  </header>