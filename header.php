<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

  <?php wp_body_open(); ?>

  <header class="site-header">

    <div class="container">

      <a href="<?php echo home_url(); ?>" class="logo" aria-label="<?php bloginfo('name'); ?> - Página inicial">
        <img src="<?php echo asset('images/logo.webp'); ?>" alt="<?php bloginfo('name'); ?>" width="180" height="60"
          loading="eager" fetchpriority="high">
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

        <a href="#" class="btn btn-primary" target="_blank" rel="noopener noreferrer" aria-label="Solicitar orçamento">
          <span>Solicitar orçamento</span>
          <img src="<?php echo asset('icons/mdi-light_arrow-down.svg'); ?>" alt="" aria-hidden="true">
        </a>

      </div>

    </div>

  </header>