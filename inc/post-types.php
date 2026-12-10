<?php
/**
 * Portfolio : custom post type « projet » (archive sur /portfolio/) et sa taxonomie « type_projet »
 * (Application web, WordPress, Design…), utilisée par les filtres de l'archive.
 *
 * Après toute modification ici : Réglages > Permaliens > Enregistrer, sinon /portfolio/ renvoie une 404.
 *
 * @package wp-stage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Déclare le type de contenu « projet » et la taxonomie « type_projet ».
 */
function wp_stage_register_post_types() {
	register_post_type(
		'projet',
		[
			'label'        => 'Projets',
			'labels'       => [
				'singular_name' => 'Projet',
				'add_new_item'  => 'Ajouter un projet',
				'edit_item'     => 'Modifier le projet',
				'all_items'     => 'Tous les projets',
			],
			'public'       => true,
			'has_archive'  => 'portfolio',
			'rewrite'      => [ 'slug' => 'portfolio' ],
			'menu_icon'    => 'dashicons-portfolio',
			'menu_position' => 5,
			'supports'     => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
			'show_in_rest' => false, // Éditeur classique : pas besoin de l'API REST de Gutenberg.
		]
	);

	register_taxonomy(
		'type_projet',
		'projet',
		[
			'label'             => 'Types de projet',
			'labels'            => [ 'singular_name' => 'Type de projet' ],
			'public'            => true,
			'hierarchical'      => true, // Cases à cocher dans l'admin, comme les catégories.
			'show_admin_column' => true,
			// Pas « portfolio/type » : la règle des pièces jointes de /portfolio/<projet>/ capterait ces URL.
			'rewrite'           => [ 'slug' => 'type-de-projet' ],
		]
	);
}
add_action( 'init', 'wp_stage_register_post_types' );
