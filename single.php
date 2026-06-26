<?php get_header(); ?>

<main class="single-equipment">

  <?php if (have_posts()): ?>

    <?php while (have_posts()):
      the_post(); ?>

      <?php
      $gallery = get_post_meta(get_the_ID(), 'gallery', true);
      ?>

      <section class="equipment-hero reveal-right" aria-labelledby="equipment-title">

        <div class="container">

          <div class="equipment-grid">

            <?php if (!empty($gallery)): ?>

              <div class="equipment-gallery">

                <div class="swiper equipment-gallery-main">

                  <div class="swiper-wrapper">

                    <?php foreach ($gallery as $attachment_id => $url): ?>

                      <div class="swiper-slide">

                        <?php
                        echo wp_get_attachment_image(
                          $attachment_id,
                          'large',
                          false,
                          [
                            'loading' => 'eager',
                            'decoding' => 'async'
                          ]
                        );
                        ?>

                      </div>

                    <?php endforeach; ?>

                  </div>

                  <div class="swiper-button-next"></div>
                  <div class="swiper-button-prev"></div>

                </div>

                <div class="swiper equipment-gallery-thumbs">

                  <div class="swiper-wrapper">

                    <?php foreach ($gallery as $attachment_id => $url): ?>

                      <div class="swiper-slide">

                        <?php
                        echo wp_get_attachment_image(
                          $attachment_id,
                          'thumbnail',
                          false,
                          [
                            'loading' => 'lazy',
                            'decoding' => 'async'
                          ]
                        );
                        ?>

                      </div>

                    <?php endforeach; ?>

                  </div>

                </div>

              </div>

            <?php endif; ?>

            <div class="equipment-content">

              <h1 id="equipment-title"><?php the_title(); ?></h1>

              <div class="equipment-infos">
                <?php the_content(); ?>
              </div>

              <a href="#orcamento" class="btn btn-primary" aria-label="Solicitar orçamento deste equipamento">

                <span>Solicitar orçamento</span>

                <img src="<?php echo esc_url(asset('icons/mdi-light_arrow-down.svg')); ?>" alt="" aria-hidden="true">

              </a>

            </div>

          </div>

        </div>

      </section>

      <?php get_template_part('template-parts/sections/equipment-form'); ?>

    <?php endwhile; ?>

  <?php endif; ?>

  <?php get_template_part('template-parts/sections/equipments'); ?>

  <?php get_template_part('template-parts/sections/single-contact'); ?>

  <?php get_template_part('template-parts/sections/differences'); ?>

</main>

<?php get_footer(); ?>