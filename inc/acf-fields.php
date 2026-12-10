<?php
/**
 * Groupes de champs ACF, déclarés en PHP pour être versionnés avec le thème (ils n'apparaissent donc pas
 * dans ACF > Groupes de champs, mais bien dans les écrans d'édition).
 *
 * ACF gratuit n'a pas de champ « Répéteur » : les blocs répétés de la maquette (3 missions, 4 compétences,
 * 4 étapes de démarche…) sont des champs « Groupe » numérotés, un par carte. Un bloc laissé vide est masqué.
 *
 * Lecture dans les templates : wp_stage_field( 'nom' ) (inc/template-tags.php), toujours échappé à l'affichage.
 *
 * @package wp-stage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Raccourci de déclaration d'un champ ACF.
 *
 * @param string $name  Nom du champ (clé utilisée dans get_field()).
 * @param string $label Libellé dans l'admin.
 * @param string $type  Type ACF (text, textarea, url, image, group…).
 * @param array  $extra Réglages supplémentaires (instructions, sub_fields…).
 * @param string $scope Préfixe de la clé, pour qu'elle soit unique entre groupes.
 * @return array
 */
function wp_stage_acf( $name, $label, $type = 'text', $extra = [], $scope = '' ) {
	$field = array_merge(
		[
			'key'   => 'field_wp_stage_' . ( $scope ? $scope . '_' : '' ) . $name,
			'name'  => $name,
			'label' => $label,
			'type'  => $type,
		],
		$extra
	);
	if ( 'image' === $type ) {
		$field += [ 'return_format' => 'array', 'preview_size' => 'medium' ];
	}
	if ( 'textarea' === $type ) {
		$field += [ 'rows' => 3, 'new_lines' => '' ];
	}
	return $field;
}

/**
 * Série de champs « Groupe » numérotés (mission_1, mission_2…), chacun avec les mêmes sous-champs.
 *
 * @param string $prefix Préfixe des noms (mission → mission_1…).
 * @param string $label  Libellé (« Mission » → « Mission 1 »…).
 * @param int    $count  Nombre de groupes.
 * @param array  $subs   Sous-champs : [ nom => [ libellé, type ] ].
 * @return array[]
 */
function wp_stage_acf_groups( $prefix, $label, $count, $subs ) {
	$groups = [];
	for ( $i = 1; $i <= $count; $i++ ) {
		$sub_fields = [];
		foreach ( $subs as $name => [ $sub_label, $type ] ) {
			$sub_fields[] = wp_stage_acf( $name, $sub_label, $type, [], "{$prefix}_{$i}" );
		}
		$groups[] = wp_stage_acf( "{$prefix}_{$i}", "{$label} {$i}", 'group', [ 'layout' => 'block', 'sub_fields' => $sub_fields ] );
	}
	return $groups;
}

/**
 * Onglet ACF, pour aérer les longs groupes de champs.
 *
 * @param string $label Libellé de l'onglet.
 * @return array
 */
function wp_stage_acf_tab( $label ) {
	return wp_stage_acf( 'tab_' . sanitize_title( $label ), $label, 'tab' );
}

/**
 * Déclare les quatre groupes de champs : Accueil, À propos, Article du journal, Étude de cas (projet).
 */
function wp_stage_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$icon_help = [ 'instructions' => 'Nom d’une icône Bootstrap Icons, sans « bi- » (ex. : wordpress, code-slash). Liste : icons.getbootstrap.com' ];

	acf_add_local_field_group(
		[
			'key'                   => 'group_wp_stage_accueil',
			'title'                 => 'Accueil — hero',
			'location'              => [ [ [ 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ] ] ],
			'position'              => 'acf_after_title',
			'hide_on_screen'        => [ 'the_content' ],
			'fields'                => [
				wp_stage_acf( 'hero_titre', 'Titre (H1)', 'text', [ 'default_value' => 'Rapport de stage interactif' ] ),
				wp_stage_acf( 'hero_intro', 'Introduction', 'textarea', [ 'rows' => 4 ] ),
				wp_stage_acf( 'etudiante', 'Étudiante', 'text', [ 'instructions' => 'Lien automatique vers la page À propos.' ] ),
				wp_stage_acf( 'formation', 'Formation', 'text' ),
				wp_stage_acf( 'formation_lien', 'Lien de la formation', 'url' ),
				wp_stage_acf( 'formation_detail', 'Précision après la formation', 'text', [ 'instructions' => 'Ex. : 2e année · Université de Limoges' ] ),
				wp_stage_acf( 'entreprise', 'Entreprise d’accueil', 'text' ),
				wp_stage_acf( 'duree', 'Durée du stage', 'text', [ 'instructions' => 'Ex. : Du 7 avril au 30 mai 2026' ] ),
			],
		]
	);

	acf_add_local_field_group(
		[
			'key'      => 'group_wp_stage_a_propos',
			'title'    => 'À propos',
			'location' => [ [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'page-a-propos.php' ] ] ],
			'fields'   => array_merge(
				[
					wp_stage_acf_tab( 'Entreprise' ),
					wp_stage_acf( 'entreprise_nom', 'Nom', 'text' ),
					wp_stage_acf( 'entreprise_metier', 'Activité', 'text' ),
					wp_stage_acf( 'entreprise_description', 'Présentation', 'textarea', [ 'rows' => 4 ] ),
					wp_stage_acf( 'entreprise_image', 'Logo ou photo', 'image' ),
					wp_stage_acf( 'entreprise_lieu', 'Lieu de travail', 'text' ),
					wp_stage_acf( 'entreprise_clients', 'Clients', 'text' ),
					wp_stage_acf( 'entreprise_outils', 'Outils', 'text' ),
					wp_stage_acf_tab( 'Missions' ),
				],
				wp_stage_acf_groups( 'mission', 'Mission', 3, [ 'icone' => [ 'Icône', 'text' ], 'titre' => [ 'Titre', 'text' ], 'texte' => [ 'Texte', 'textarea' ] ] ),
				[
					wp_stage_acf_tab( 'Déroulé' ),
					wp_stage_acf( 'deroule', 'Déroulé semaine par semaine', 'textarea', [ 'rows' => 8, 'instructions' => 'Une ligne par semaine, dans l’ordre.' ] ),
					wp_stage_acf_tab( 'Compétences' ),
				],
				wp_stage_acf_groups( 'competence', 'Famille de compétences', 4, [ 'icone' => [ 'Icône', 'text' ], 'titre' => [ 'Titre', 'text' ], 'liste' => [ 'Compétences (une par ligne)', 'textarea' ] ] ),
				[
					wp_stage_acf_tab( 'Appel à l’action' ),
					wp_stage_acf( 'cta_titre', 'Titre', 'text' ),
					wp_stage_acf( 'cta_texte', 'Texte', 'textarea' ),
				]
			),
		]
	);

	acf_add_local_field_group(
		[
			'key'      => 'group_wp_stage_article',
			'title'    => 'Journal de bord',
			'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ] ] ],
			'position' => 'side',
			'fields'   => [
				wp_stage_acf( 'semaine', 'Semaine du stage', 'number', [ 'min' => 1, 'max' => 8 ] ),
				wp_stage_acf( 'competences', 'Compétences mobilisées', 'textarea', [ 'rows' => 5, 'instructions' => 'Une par ligne.' ] ),
			],
		]
	);

	acf_add_local_field_group(
		[
			'key'      => 'group_wp_stage_projet',
			'title'    => 'Étude de cas',
			'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'projet' ] ] ],
			'fields'   => array_merge(
				[
					wp_stage_acf_tab( 'Fiche' ),
					wp_stage_acf( 'contexte', 'Contexte', 'text' ),
					wp_stage_acf( 'role', 'Rôle', 'text' ),
					wp_stage_acf( 'duree', 'Durée', 'text', [], 'projet' ),
					wp_stage_acf( 'outils', 'Outils', 'textarea', [ 'instructions' => 'Un par ligne.' ] ),
					wp_stage_acf( 'lien_live', 'Lien « Voir en live »', 'url' ),
					wp_stage_acf( 'lien_code', 'Lien du code source', 'url' ),
					wp_stage_acf_tab( 'Étude de cas' ),
					wp_stage_acf( 'objectifs', 'Objectifs', 'textarea', [ 'instructions' => 'Un par ligne. Le texte de contexte est le contenu principal de l’éditeur.' ] ),
				],
				wp_stage_acf_groups( 'demarche', 'Étape de la démarche', 4, [ 'titre' => [ 'Titre', 'text' ], 'texte' => [ 'Texte', 'textarea' ] ] ),
				[ wp_stage_acf_tab( 'Résultats' ) ],
				wp_stage_acf_groups( 'resultat', 'Chiffre clé', 4, [ 'valeur' => [ 'Valeur', 'text' ], 'libelle' => [ 'Libellé', 'text' ] ] ),
				[
					wp_stage_acf_tab( 'Galerie' ),
					wp_stage_acf( 'galerie_1', 'Capture 1', 'image' ),
					wp_stage_acf( 'galerie_2', 'Capture 2', 'image' ),
					wp_stage_acf( 'galerie_3', 'Capture 3', 'image' ),
					wp_stage_acf( 'galerie_4', 'Capture 4', 'image' ),
					wp_stage_acf_tab( 'Bilan' ),
					wp_stage_acf( 'appris', 'Ce que j’ai appris', 'textarea', [ 'rows' => 4 ] ),
				]
			),
		]
	);
}
add_action( 'acf/init', 'wp_stage_register_acf_fields' );
