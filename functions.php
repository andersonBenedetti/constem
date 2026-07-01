<?php

if (!defined('ABSPATH')) {
  exit;
}

require_once get_template_directory() . '/inc/theme-support.php';
require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/cmb2.php';

function constem_change_post_labels()
{
  global $menu;
  global $submenu;

  $menu[5][0] = 'Equipamentos';

  $submenu['edit.php'][5][0] = 'Equipamentos';
  $submenu['edit.php'][10][0] = 'Adicionar Equipamento';
  $submenu['edit.php'][16][0] = 'Tags';
}

add_action('admin_menu', 'constem_change_post_labels');

function constem_change_post_object_labels()
{
  global $wp_post_types;

  $labels = &$wp_post_types['post']->labels;

  $labels->name = 'Equipamentos';
  $labels->singular_name = 'Equipamento';
  $labels->add_new = 'Adicionar';
  $labels->add_new_item = 'Adicionar Equipamento';
  $labels->edit_item = 'Editar Equipamento';
  $labels->new_item = 'Equipamento';
  $labels->view_item = 'Ver Equipamento';
  $labels->search_items = 'Buscar Equipamentos';
  $labels->not_found = 'Nenhum Equipamento encontrado';
  $labels->not_found_in_trash = 'Nenhum Equipamento encontrado na lixeira';
  $labels->all_items = 'Equipamentos';
  $labels->menu_name = 'Equipamentos';
  $labels->name_admin_bar = 'Equipamento';
}

add_action('init', 'constem_change_post_object_labels');

add_action('pre_get_posts', 'constem_filter_equipments');

function constem_filter_equipments($query)
{
  if (
    is_admin() ||
    !$query->is_main_query() ||
    !is_home()
  ) {
    return;
  }

  if (isset($_GET['cat']) && $_GET['cat'] !== '') {
    $query->set('cat', (int) $_GET['cat']);
  }

  if (!empty($_GET['s'])) {
    $query->set(
      's',
      sanitize_text_field($_GET['s'])
    );
  }

  $query->set('posts_per_page', 9);
}