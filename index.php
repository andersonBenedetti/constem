<?php get_header(); ?>

<main id="main-content" role="main">

  <div class="container">

    <?php if (have_posts()): ?>

      <?php while (have_posts()):
        the_post(); ?>

        <article>

          <h1><?php the_title(); ?></h1>

          <div class="page-content">
            <?php the_content(); ?>
          </div>

        </article>

      <?php endwhile; ?>

    <?php endif; ?>

  </div>

</main>

<?php get_footer(); ?>