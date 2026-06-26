<div class="list-equipments" aria-label="Equipamentos mais solicitados">

  <?php

  $query = new WP_Query([
    'post_type' => 'post',
    'posts_per_page' => 3,
    'category_name' => 'mais-solicitados',
    'no_found_rows' => true,
    'ignore_sticky_posts' => true,
    'update_post_meta_cache' => false,
    'update_post_term_cache' => false,
  ]);

  if ($query->have_posts()):

    while ($query->have_posts()):
      $query->the_post();

      get_template_part(
        'template-parts/components/card',
        'equipment'
      );

    endwhile;

    wp_reset_postdata();

  endif;

  ?>

</div>