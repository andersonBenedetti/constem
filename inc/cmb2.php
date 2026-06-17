<?php

add_action('cmb2_admin_init', 'constem_equipment_metabox');

function constem_equipment_metabox()
{
  $cmb = new_cmb2_box([
    'id' => 'equipment_gallery',
    'title' => 'Galeria de Imagens',
    'object_types' => ['post'],
  ]);

  $cmb->add_field([
    'name' => 'Galeria',
    'id' => 'gallery',
    'type' => 'file_list',
    'preview_size' => 'thumbnail',
  ]);
}