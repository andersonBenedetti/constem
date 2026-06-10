<nav class="main-menu" aria-label="Menu Principal">

  <div class="menu-group">

    <a href="<?php echo home_url(); ?>" class="logo" aria-label="<?php bloginfo('name'); ?> - Página inicial">
      <img src="<?php echo asset('images/logo.webp'); ?>" alt="<?php bloginfo('name'); ?>" width="180" height="60"
        loading="lazy">
    </a>

    <a class="link-local" href="https://share.google/m4mKsA3SKSDxbC1zF" target="_blank" rel="noopener noreferrer"
      aria-label="Ver endereço da empresa no Google Maps">
      Rua José Pinheiro, 803 - Parque Residencial Buriti, Rondonópolis/MT
    </a>

    <a href="tel:+556634233054" aria-label="Ligar para (66) 3423-3054">
      (66) 3423-3054
    </a>

  </div>

  <div class="menu-group">
    <h3>Equipamentos</h3>
    <ul>
      <li><a href="<?php echo home_url('/mineracao'); ?>">Mineração</a></li>
      <li><a href="<?php echo home_url('/pavimentacao'); ?>">Pavimentação</a></li>
      <li><a href="<?php echo home_url('/terraplanagem'); ?>">Terraplanagem</a></li>
    </ul>
  </div>

  <div class="menu-group">
    <h3>Empresa</h3>
    <ul>
      <li><a href="<?php echo home_url('/sobre-nos'); ?>">Sobre nós</a></li>
      <li><a href="<?php echo home_url('/contato'); ?>">Contato</a></li>
    </ul>
  </div>

  <div class="menu-group">
    <h3>Legal</h3>
    <ul>
      <li><a href="<?php echo home_url('/politica-de-privacidade'); ?>">Política de Privacidade</a></li>
      <li><a href="<?php echo home_url('/termos-de-uso'); ?>">Termos de uso</a></li>
    </ul>
  </div>

  <div class="menu-group">
    <h3>Redes sociais</h3>
    <ul>
      <li>
        <a href="#" class="btn btn-secondary" target="_blank" rel="noopener noreferrer">
          <span>Instagram</span>
          <img src="<?php echo asset('icons/uit_facebook-f.svg'); ?>" alt="" aria-hidden="true">
        </a>
      </li>
      <li>
        <a href="#" class="btn btn-secondary" target="_blank" rel="noopener noreferrer">
          <span>Facebook</span>
          <img src="<?php echo asset('icons/uit_facebook-f.svg'); ?>" alt="" aria-hidden="true">
        </a>
      </li>
    </ul>
  </div>

</nav>