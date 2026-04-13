<?php

// Enregistrement du Post Type "Projet"
function projects_register_post_types()
{
  $args = [
    'public'             => true,
    'label'              => 'Projets',
    'show_in_rest'       => true,
    'supports'           => ['title', 'editor', 'thumbnail', 'custom-fields'],
    'menu_icon'          => 'dashicons-portfolio',
  ];
  register_post_type('projet', $args);
}
add_action('init', 'projects_register_post_types');

// Enregistrement du Post Type "Médias"
function medias_register_post_types()
{
  $args = [
    'public'             => true,
    'label'              => 'Médias',
    'show_in_rest'       => true,
    'supports'           => ['title', 'thumbnail'],
    'menu_icon'          => 'dashicons-admin-media',
  ];
  register_post_type('media', $args);
}
add_action('init', 'medias_register_post_types');

// Enregistrement de la taxonomie "Catégorie"
function projects_register_taxonomies()
{
  $args = [
    'public'            => true,
    'label'             => 'Catégories',
    'show_in_rest'      => true,
    'hierarchical'      => true,
  ];
  register_taxonomy('categorie', ['projet'], $args);
}
add_action('init', 'projects_register_taxonomies');