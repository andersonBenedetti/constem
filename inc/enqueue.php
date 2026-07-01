<?php

function constem_enqueue_assets()
{
  // Google Fonts
  wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap',
    [],
    null
  );

  // CSS principal
  wp_enqueue_style(
    'constem-main',
    get_template_directory_uri() . '/assets/css/main.css',
    ['google-fonts'],
    filemtime(get_template_directory() . '/assets/css/main.css')
  );

  // JS principal
  wp_enqueue_script(
    'constem-js',
    get_template_directory_uri() . '/assets/js/main.js',
    [],
    filemtime(get_template_directory() . '/assets/js/main.js'),
    true
  );

  wp_enqueue_script(
    'constem-menu',
    get_template_directory_uri() . '/assets/js/menu.js',
    [],
    filemtime(get_template_directory() . '/assets/js/menu.js'),
    true
  );

  // Swiper CSS
  wp_enqueue_style(
    'swiper',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
    [],
    null
  );

  // Swiper JS
  wp_enqueue_script(
    'swiper',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
    [],
    null,
    true
  );

  wp_enqueue_script(
    'constem-carousel-differences',
    get_template_directory_uri() . '/assets/js/carousel-differences.js',
    ['swiper'],
    filemtime(get_template_directory() . '/assets/js/carousel-differences.js'),
    true
  );

  wp_enqueue_script(
    'constem-animation',
    get_template_directory_uri() . '/assets/js/animation.js',
    ['swiper'],
    filemtime(get_template_directory() . '/assets/js/animation.js'),
    true
  );

  wp_enqueue_script(
    'constem-carousel-hero',
    get_template_directory_uri() . '/assets/js/carousel-hero.js',
    ['swiper'],
    filemtime(get_template_directory() . '/assets/js/carousel-hero.js'),
    true
  );

  wp_enqueue_script(
    'constem-gallery',
    get_template_directory_uri() . '/assets/js/gallery.js',
    ['swiper'],
    filemtime(get_template_directory() . '/assets/js/gallery.js'),
    true
  );

  wp_enqueue_script(
    'constem-filters',
    get_template_directory_uri() . '/assets/js/filters.js',
    [],
    filemtime(get_template_directory() . '/assets/js/filters.js'),
    true
  );
}

add_action('wp_enqueue_scripts', 'constem_enqueue_assets');


function constem_google_fonts_preconnect($hints, $relation_type)
{
  if ('preconnect' === $relation_type) {

    $hints[] = 'https://fonts.googleapis.com';

    $hints[] = [
      'href' => 'https://fonts.gstatic.com',
      'crossorigin' => true,
    ];
  }

  return $hints;
}

add_filter(
  'wp_resource_hints',
  'constem_google_fonts_preconnect',
  10,
  2
);