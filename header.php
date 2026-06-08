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

      <a href="<?php echo home_url(); ?>" class="logo">
        <img src="<?php echo asset('images/logo.webp'); ?>" alt="Constem">
      </a>

      <button class="menu-toggle" aria-label="Abrir menu">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <div class="header-right">
        <?php get_template_part('template-parts/header/navigation'); ?>

        <a href="#" class="btn btn-primary" target="_blank">
          <span>Solicitar orçamento</span>
          <img src="<?php echo asset('icons/mdi-light_arrow-down.svg'); ?>" alt="Seta">
        </a>
      </div>

    </div>

  </header>