<?php
function portfolio_setup()
{
  // Adding theme support for title tag
  add_theme_support('title-tag');

  // Adding theme support for post thumbnails
  add_theme_support('post-thumbnails');

  // Registering a custom navigation menu
  register_nav_menus([
    'primary' => __('Primary Menu', 'portfolio'),
  ]);
}

add_action('after_setup_theme', 'portfolio_setup');

function portfolio_scripts()
{
  // Enqueue main stylesheet
  wp_enqueue_style('main-styles', get_stylesheet_uri());
}

add_action('wp_enqueue_scripts', 'portfolio_scripts');

// Import des paramètres d'administration
include "src/admin-options.php";
include "src/post-types.php";
include "src/acf.php";
include "src/api.php";