<?php

/**
 * Personnalisation de l'API pour faire apparaître les ACF
 */
add_action( 'rest_api_init', 'rest_add_project_fields' );
function rest_add_project_fields() { 
    register_rest_field(
        'projet',
        'custom_fields',
        [ 'get_callback' => 'get_projet_custom_fields' ]
    );
}

function get_projet_custom_fields($projet) {
  $result = [
    'order' => get_field('projet_order', $projet['id'], false),
    'medias' => [],
  ];
  $medias = get_field('projet_medias', $projet['id'], false);
  if (is_array($medias)) {
    foreach ($medias as $media_id) {
      array_push($result['medias'], get_post($media_id)->to_array());
    }
  }

  return $result;
}