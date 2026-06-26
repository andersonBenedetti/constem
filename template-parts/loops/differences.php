<?php

$differences = [
  [
    'icon' => 'mdi-light_clipboard-text.svg',
    'title' => 'SOLUÇÕES SOB DEMANDA',
    'text' => 'Entendemos que cada obra possui necessidades específicas. Por isso, quando não temos o equipamento disponível em nossa frota, adquirimos novas máquinas para atender o cliente.',
  ],
  [
    'icon' => 'mdi-light_truck.svg',
    'title' => 'MÁQUINAS NOVAS',
    'text' => 'Trabalhamos com equipamentos novos e modernos, garantindo mais desempenho, segurança e eficiência para operações de infraestrutura, terraplenagem, pavimentação e mineração.',
  ],
  [
    'icon' => 'mdi-light_settings.svg',
    'title' => 'MANUTENÇÃO PREVENTIVA',
    'text' => 'Todas as máquinas passam por manutenções preventivas rigorosas, reduzindo riscos de falhas e evitando paradas inesperadas durante a execução da sua obra.',
  ],
  [
    'icon' => 'mdi-light_settings.svg',
    'title' => 'MANUTENÇÃO PREVENTIVA',
    'text' => 'Todas as máquinas passam por manutenções preventivas rigorosas, reduzindo riscos de falhas e evitando paradas inesperadas durante a execução da sua obra.',
  ],
  [
    'icon' => 'mdi-light_settings.svg',
    'title' => 'MANUTENÇÃO PREVENTIVA',
    'text' => 'Todas as máquinas passam por manutenções preventivas rigorosas, reduzindo riscos de falhas e evitando paradas inesperadas durante a execução da sua obra.',
  ],
  [
    'icon' => 'mdi-light_settings.svg',
    'title' => 'MANUTENÇÃO PREVENTIVA',
    'text' => 'Todas as máquinas passam por manutenções preventivas rigorosas, reduzindo riscos de falhas e evitando paradas inesperadas durante a execução da sua obra.',
  ],
];

?>

<div class="container swiper differences-swiper" aria-label="Diferenciais da empresa">

  <ul class="list-differences swiper-wrapper">

    <?php foreach ($differences as $difference): ?>

      <li class="swiper-slide">

        <img src="<?php echo esc_url(asset('icons/' . $difference['icon'])); ?>" alt="" aria-hidden="true" width="40"
          height="40" loading="lazy" decoding="async">

        <h3><?php echo esc_html($difference['title']); ?></h3>

        <p><?php echo esc_html($difference['text']); ?></p>

      </li>

    <?php endforeach; ?>

  </ul>

</div>