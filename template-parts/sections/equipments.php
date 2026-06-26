<section class="section-equipments container reveal-right" aria-labelledby="equipamentos-title">

  <p class="subtitle">nossas máquinas</p>

  <h2 id="equipamentos-title" class="title">Equipamentos mais solicitados</h2>

  <?php get_template_part('template-parts/loops/equipments'); ?>

  <a href="<?php echo esc_url(home_url('/equipamentos')); ?>" class="btn btn-tertiary"
    aria-label="Ver todos os equipamentos disponíveis">

    <span>Ver todos os equipamentos</span>

    <img src="<?php echo esc_url(asset('icons/mdi-light_arrow-right.svg')); ?>" alt="" aria-hidden="true">

  </a>

</section>