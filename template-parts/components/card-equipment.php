<div class="equipment-card">

  <a href="<?php the_permalink(); ?>" aria-label="Ver detalhes do equipamento <?php echo esc_attr(get_the_title()); ?>">

    <div class="img-card">
      <?php the_post_thumbnail('medium_large'); ?>
    </div>

    <div class="infos-card">

      <h3><?php the_title(); ?></h3>

      <span class="btn btn-primary" aria-hidden="true">
        <span>Mais informações</span>
        <img src="<?php echo esc_url(asset('icons/mdi-light_arrow-right.svg')); ?>" alt="" aria-hidden="true" width="20"
          height="20" decoding="async">
      </span>

    </div>

  </a>

</div>