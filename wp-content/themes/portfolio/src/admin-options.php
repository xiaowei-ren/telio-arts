<?php

function plugin_op_page()
{
  add_menu_page(
    'Paramètres du portfolio',
    'Paramètres du portfolio',
    'manage_options',
    'parametres_portfolio',
    'mon_plugin_rendu_page',
    'dashicons-share',
    60
  );
}
add_action('admin_menu', 'plugin_op_page');

add_action('admin_init', 'mon_plugin_register_settings');

function mon_plugin_register_settings()
{
  // On enregistre une option qui contiendra un tableau de nos réseaux
  register_setting('mon_groupe_options', 'social_links_option');

  // On ajoute une section
  add_settings_section('section_principale', 'Vos URLs de réseaux', null, 'reglages-sociaux');

  $socials_links = ["Instagram","Youtube","TikTok","Threads","Email","Shop"];

  // On ajoute les champs (Exemple pour Facebook)
  foreach ($socials_links as $social) {
    add_settings_field(
      sprintf('%1s_url', $social),
      $social,
      'mon_plugin_field_html',
      'reglages-sociaux',
      'section_principale',
      ['name' => strtolower($social)]
    );
  }
  
}

// Fonction pour afficher le champ input standardisé
function mon_plugin_field_html($args)
{
  $field_name = $args['name'];
  $options = get_option('social_links_option');
  $field_value = isset($options[$field_name]) ? esc_attr($options[$field_name]) : '';
  
  $html_input = '<input type="url" id="%1s" name="social_links_option[%1s]" value="';
  $html_input .= $field_value;
  $html_input .= '" class="regular-text">';
  $html_input = sprintf($html_input, $field_name, $field_name);
  echo $html_input;
}

function mon_plugin_rendu_page()
{
?>
  <div class="wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    <form action="options.php" method="post">
      <?php
      // Affiche les champs cachés de sécurité et de groupe
      settings_fields('mon_groupe_options');
      // Affiche les sections et champs enregistrés
      do_settings_sections('reglages-sociaux');
      // Bouton de validation standard
      submit_button('Enregistrer les liens');
      ?>
    </form>
  </div>
<?php
}
