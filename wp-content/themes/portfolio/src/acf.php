<?php

add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$prefix = 'projet_';

	acf_add_local_field_group([
	'key' => prefixed_value('fields'),
	'title' => 'Paramètres du projet',
	'fields' => [
		[
			'key' => prefixed_value('order'),
			'label' => 'Ordre',
			'name' => prefixed_value('order'),
			'aria-label' => '',
			'type' => 'number',
			'instructions' => 'Ordre d\'affichage. Ne pas saisir de valeur équivaut à placer ce projet en dernier.',
			'required' => 0,
			'min' => 1,
			'max' => '',
		],
		[
			'key' => prefixed_value('medias'),
			'label' => 'Médias',
			'name' => prefixed_value('medias'),
			'type' => 'post_object',
			'instructions' => "Sélectionner les médias pertinents pour ce projet (apparaîtront dans l'ordre de sélection)",
			'required' => 0,
			'conditional_logic' => 0,
			'post_type' => ['attachment'],
			'return_format' => 'id',
			'multiple' => 1,
			'allow_null' => 0,
			'allow_in_bindings' => 0,
			'bidirectional' => 0,
			'ui' => 1,
		],
	],
	'location' => [
		[
			[
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'projet',
			],
		],
	],
	'menu_order' => -1,
	'position' => 'side',
	'style' => 'default',
	'label_placement' => 'top',
	'instruction_placement' => 'label',
	'hide_on_screen' => '',
	'active' => true,
	'description' => '',
	'show_in_rest' => 1,
	'display_title' => '',
	'allow_ai_access' => false,
	'ai_description' => '',
]);
} );

function prefixed_value($value) {
	return sprintf('projet_%1s', $value);
} 