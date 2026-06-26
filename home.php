<?php get_header(); ?>

<main class="archive-equipment">

  <section class="archive-hero container reveal-left">

    <p class="subtitle">nossas máquinas</p>

    <h1 class="title">
      Conheça nossos equipamentos
    </h1>

  </section>

  <section class="equipment-listing container reveal-right">

    <div class="equipment-grid">

      <?php if (have_posts()): ?>

        <?php while (have_posts()):
          the_post(); ?>

          <?php get_template_part(
            'template-parts/components/card',
            'equipment'
          ); ?>

        <?php endwhile; ?>

      <?php endif; ?>

    </div>

    <?php the_posts_pagination(); ?>

  </section>

</main>

<?php get_footer(); ?>