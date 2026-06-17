<div class="equipment-card">

  <a href="<?php the_permalink(); ?>">

    <div class="img-card">
      <?php the_post_thumbnail('medium_large'); ?>
    </div>

    <div class="infos-card">
      <h3><?php the_title(); ?></h3>

      <span class="btn btn-primary" target="_blank" rel="noopener noreferrer" aria-label="Mais informações">
        <span>mais informações</span>
        <img src="<?php echo asset('icons/mdi-light_arrow-right.svg'); ?>" alt="" aria-hidden="tdiv">
      </span>
    </div>

  </a>

</div>