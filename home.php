<?php get_header(); ?>

<main class="archive-equipment">

  <section class="archive-hero reveal-left">
    <div class="container">

      <h1 class="title">
        Todos os equipamentos
      </h1>

    </div>
  </section>

  <section class="equipment-listing container reveal-right">

    <form class="form-filters" method="get"
      action="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>">

      <div class="form-group">

        <label for="equipment-category">Filtre por categoria</label>

        <?php
        wp_dropdown_categories([
          'show_option_all' => 'Todas as categorias',
          'taxonomy' => 'category',
          'name' => 'cat',
          'id' => 'equipment-category',
          'selected' => isset($_GET['cat']) ? (int) $_GET['cat'] : 0,
          'value_field' => 'term_id',
        ]);
        ?>

      </div>

      <div class="form-group">

        <div class="search-field">

          <input type="search" id="equipment-search" name="s" placeholder="Busca"
            value="<?php echo esc_attr(get_search_query()); ?>">

          <button type="submit" class="search-submit" aria-label="Pesquisar">

            <img src="<?php echo asset('icons/iconoir_search.svg'); ?>" alt="" aria-hidden="true">

          </button>

        </div>

      </div>

    </form>

    <div class="equipment-grid">

      <?php if (have_posts()): ?>

        <?php while (have_posts()):
          the_post(); ?>

          <?php get_template_part(
            'template-parts/components/card',
            'equipment'
          ); ?>

        <?php endwhile; ?>

      <?php else: ?>

        <p>Nenhum equipamento encontrado.</p>

      <?php endif; ?>

    </div>

    <?php
    the_posts_pagination([
      'prev_text' => 'Anterior',
      'next_text' => 'Próximo',
    ]);
    ?>

  </section>

</main>

<?php get_footer(); ?>