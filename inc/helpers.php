<?php

function asset($file)
{
  return get_template_directory_uri() . '/assets/' . ltrim($file, '/');
}