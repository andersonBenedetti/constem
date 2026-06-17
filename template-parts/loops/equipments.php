<div class="list-equipments">
  <?php

  $query = new WP_Query([
    'post_type' => 'post',
    'posts_per_page' => 3,
    'category_name' => 'mais-solicitados'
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