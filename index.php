<?php get_header(); ?>

<main>

  <div class="container">

    <?php if (have_posts()): ?>

      <?php while (have_posts()):
        the_post(); ?>

        <h2><?php the_title(); ?></h2>

      <?php endwhile; ?>

    <?php endif; ?>

  </div>

</main>

<?php get_footer(); ?>