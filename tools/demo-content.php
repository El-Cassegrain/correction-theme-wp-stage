<?php
/**
 * Contenu de démonstration repris de la maquette statique : pages, articles du journal, projets, menus,
 * réglages de lecture et valeurs des champs ACF. Les images (Lorem Picsum) sont ajoutées par tools/demo-images.php.
 *
 * Ce fichier n'est jamais chargé par le thème. À lancer une fois, avec WP-CLI (Local > Open site shell) :
 *     wp eval-file wp-content/themes/wp-stage/tools/demo-content.php
 * Relancer le script met à jour les contenus existants (repérés par leur slug) au lieu de les dupliquer.
 *
 * @package wp-stage
 */

if ( ! defined( 'WP_CLI' ) || ! function_exists( 'update_field' ) ) {
	exit( "À lancer avec WP-CLI, ACF activé.\n" );
}

/**
 * Lit un contenu HTML de tools/content/ et le met sur une ligne : wpautop() changerait sinon chaque retour
 * à la ligne interne d'un paragraphe en <br>.
 *
 * @param string $name Nom du fichier sans extension.
 * @param array  $vars Remplacements {{CLE}} => valeur.
 * @return string
 */
function wp_stage_demo_html( $name, $vars = [] ) {
	$html = file_get_contents( __DIR__ . "/content/{$name}.html" );
	foreach ( $vars as $key => $value ) {
		$html = str_replace( '{{' . $key . '}}', $value, $html );
	}
	return trim( preg_replace( '/\s+/', ' ', $html ) );
}

/**
 * Crée ou met à jour un contenu repéré par son slug et son type.
 *
 * @param array $data Arguments de wp_insert_post() (post_name et post_type obligatoires).
 * @return int ID du contenu.
 */
function wp_stage_demo_upsert( $data ) {
	$data += [ 'post_status' => 'publish', 'post_author' => 1 ];
	$found = get_posts(
		[
			'name'        => $data['post_name'],
			'post_type'   => $data['post_type'],
			'post_status' => 'any',
			'numberposts' => 1,
		]
	);
	if ( $found ) {
		$data['ID'] = $found[0]->ID;
	}
	$id = wp_insert_post( wp_slash( $data ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	WP_CLI::log( sprintf( '%s « %s » (#%d)', $found ? 'Mis à jour' : 'Créé', $data['post_title'], $id ) );
	return $id;
}

/**
 * Renseigne plusieurs champs ACF d'un coup.
 *
 * @param int   $post_id ID du contenu.
 * @param array $fields  nom => valeur.
 */
function wp_stage_demo_fields( $post_id, $fields ) {
	foreach ( $fields as $name => $value ) {
		update_field( $name, $value, $post_id );
	}
}

// ---------------------------------------------------------------------------------------------------------------------
// Réglages généraux
// ---------------------------------------------------------------------------------------------------------------------
update_option( 'blogname', 'Rapport de stage interactif' );
update_option( 'blogdescription', 'Rapport de stage interactif d’Elisa Bouchouieff, étudiante en DEUST Webmaster et Métiers de l’Internet à l’Université de Limoges : journal de bord, portfolio et bilan de 8 semaines de stage.' );
update_option( 'permalink_structure', '/%postname%/' );

// Contenus par défaut de WordPress : à la corbeille (récupérables).
foreach ( [ [ 'hello-world', 'post' ], [ 'sample-page', 'page' ] ] as [ $slug, $type ] ) {
	$default = get_page_by_path( $slug, OBJECT, $type );
	if ( $default && 'trash' !== $default->post_status ) {
		wp_trash_post( $default->ID );
		WP_CLI::log( "Corbeille : {$slug}" );
	}
}

// ---------------------------------------------------------------------------------------------------------------------
// Pages
// ---------------------------------------------------------------------------------------------------------------------
$accueil = wp_stage_demo_upsert( [ 'post_type' => 'page', 'post_name' => 'accueil', 'post_title' => 'Accueil', 'post_content' => '', 'menu_order' => 1 ] );
$a_propos = wp_stage_demo_upsert(
	[
		'post_type'    => 'page',
		'post_name'    => 'a-propos',
		'post_title'   => 'À propos',
		'post_content' => wp_stage_demo_html( 'a-propos' ),
		'post_excerpt' => 'Présentation d’Elisa Bouchouieff, étudiante en DEUST Webmaster et Métiers de l’Internet à l’Université de Limoges, de son entreprise d’accueil et de ses missions de stage.',
		'menu_order'   => 2,
		'page_template' => 'page-a-propos.php',
	]
);
$journal = wp_stage_demo_upsert(
	[
		'post_type'    => 'page',
		'post_name'    => 'journal-de-bord',
		'post_title'   => 'Journal de bord',
		'post_content' => '',
		'post_excerpt' => 'Chaque semaine, un retour sur ce qui a été fait, appris et parfois raté pendant le stage.',
		'menu_order'   => 3,
	]
);
$credits = wp_stage_demo_upsert( [ 'post_type' => 'page', 'post_name' => 'credits', 'post_title' => 'Crédits', 'post_content' => '', 'post_excerpt' => 'Crédits des ressources utilisées et remerciements.', 'menu_order' => 4 ] );
$mentions = wp_stage_demo_upsert(
	[
		'post_type'    => 'page',
		'post_name'    => 'mentions-legales',
		'post_title'   => 'Mentions légales',
		'post_content' => wp_stage_demo_html( 'mentions-legales', [ 'CREDITS' => get_permalink( $credits ) ] ),
		'post_excerpt' => 'Mentions légales et politique de données personnelles du rapport de stage.',
		'menu_order'   => 5,
	]
);
$plan = wp_stage_demo_upsert( [ 'post_type' => 'page', 'post_name' => 'plan-du-site', 'post_title' => 'Plan du site', 'post_content' => '', 'post_excerpt' => 'Toutes les pages du rapport de stage interactif.', 'menu_order' => 6 ] );

// Le support de cours PDF de la page Crédits passe dans la médiathèque.
// L'ID est mémorisé dans une option pour ne pas réimporter le fichier à chaque lancement.
$pdf_id = (int) get_option( 'wp_stage_demo_pdf' );
if ( ! $pdf_id || ! get_post( $pdf_id ) ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( 'cours.pdf' );
	copy( get_template_directory() . '/assets/doc/WP_Theme_Custom_Vincent_Dubroeucq.pdf', $tmp );
	$pdf_id = media_handle_sideload( [ 'name' => 'WP_Theme_Custom_Vincent_Dubroeucq.pdf', 'tmp_name' => $tmp ], $credits, 'Vincent Dubroeucq — Thème WordPress custom' );
	if ( is_wp_error( $pdf_id ) ) {
		WP_CLI::error( $pdf_id->get_error_message() );
	}
	update_option( 'wp_stage_demo_pdf', $pdf_id, false );
}
wp_update_post( [ 'ID' => $credits, 'post_content' => wp_slash( wp_stage_demo_html( 'credits', [ 'PDF' => wp_get_attachment_url( $pdf_id ) ] ) ) ] );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $accueil );
update_option( 'page_for_posts', $journal );
update_option( 'posts_per_page', 9 );

wp_stage_demo_fields(
	$accueil,
	[
		'hero_titre'       => 'Rapport de stage interactif',
		'hero_intro'       => 'Ce site retrace mes huit semaines de stage de fin de deuxième année du DEUST Webmaster et Métiers de l’Internet, à la Faculté des Sciences & Techniques de l’Université de Limoges. On y trouve mon journal de bord, tenu semaine après semaine, les projets réalisés pour l’entreprise d’accueil et le bilan de ce que ce stage m’a appris.',
		'etudiante'        => 'Elisa Bouchouieff',
		'formation'        => 'DEUST Webmaster et Métiers de l’Internet',
		'formation_lien'   => 'https://www.sciences.unilim.fr/tic/deust-webmaster-et-metiers-de-linternet/',
		'formation_detail' => '2e année · Université de Limoges',
		'entreprise'       => 'Etienne Leriche • Web Designer Freelance',
		'duree'            => '8 semaines, en 2026',
	]
);

wp_stage_demo_fields(
	$a_propos,
	[
		'entreprise_nom'         => 'Etienne Leriche',
		'entreprise_metier'      => 'Web designer freelance',
		'entreprise_description' => 'Web designer indépendant, Etienne accompagne des artisans, des associations et des petites entreprises dans la création de leur site : maquettes, intégration WordPress et applications web sur mesure. Il a été mon tuteur pendant toute la durée du stage.',
		'entreprise_lieu'        => 'Travail en télétravail et en espace de coworking',
		'entreprise_clients'     => 'Une dizaine de clients accompagnés chaque année',
		'entreprise_outils'      => 'Figma, WordPress, NuxtJS, Supabase',
		'mission_1'              => [ 'icone' => 'window-sidebar', 'titre' => 'Application professionnelle', 'texte' => 'Conception et développement d’un tableau de bord de suivi d’activité avec NuxtJS et Supabase.' ],
		'mission_2'              => [ 'icone' => 'wordpress', 'titre' => 'Intégration WordPress', 'texte' => 'Transformation d’une maquette en thème WordPress sur mesure pour un client artisan.' ],
		'mission_3'              => [ 'icone' => 'universal-access', 'titre' => 'Qualité et accessibilité', 'texte' => 'Audits, corrections et bonnes pratiques pour des interfaces utilisables par toutes et tous.' ],
		'deroule'                => implode(
			"\n",
			[
				'Découverte de l’environnement, des outils et des projets clients.',
				'Recueil des besoins et maquettage de l’application sur Figma.',
				'Mise en place de NuxtJS et des premiers composants.',
				'Exercice du formulaire multi-étapes et revue de code.',
				'Connexion à Supabase : authentification et données.',
				'Mission annexe : intégration d’un thème WordPress.',
				'Audit d’accessibilité et développement du tableau de bord.',
				'Finalisation, documentation et préparation de la soutenance.',
			]
		),
		'competence_1'           => [ 'icone' => 'code-slash', 'titre' => 'Front-end', 'liste' => "HTML / CSS\nBootstrap\nJavaScript\nVue.js\nNuxtJS" ],
		'competence_2'           => [ 'icone' => 'database', 'titre' => 'Back-end', 'liste' => "Supabase\nPostgreSQL\nPHP\nWordPress" ],
		'competence_3'           => [ 'icone' => 'palette', 'titre' => 'Design', 'liste' => "Figma\nDesign system\nAccessibilité\nUX writing" ],
		'competence_4'           => [ 'icone' => 'kanban', 'titre' => 'Méthodes', 'liste' => "Git\nRevue de code\nGestion de projet\nRelation client" ],
		'cta_titre'              => 'Une question sur mon stage ?',
		'cta_texte'              => 'Recruteur, enseignant ou simple curieux : écrivez-moi, je vous réponds rapidement.',
	]
);

// ---------------------------------------------------------------------------------------------------------------------
// Journal de bord : catégories et articles (du plus ancien au plus récent)
// ---------------------------------------------------------------------------------------------------------------------
$categories = [];
foreach ( [ 'news' => 'News', 'application-professionnelle' => 'Application professionnelle', 'missions-annexes' => 'Missions annexes' ] as $slug => $name ) {
	$term                = term_exists( $slug, 'category' ) ?: wp_insert_term( $name, 'category', [ 'slug' => $slug ] );
	$categories[ $slug ] = (int) $term['term_id'];
}

$articles = [
	[ 'on-decouvre-lenvironnement-de-travail', 'On découvre l’environnement de travail', 'news', '2025-04-18', 1, 'Présentation des outils, des clients en cours et des méthodes d’un web designer freelance.', "Organisation\nOutils collaboratifs\nRelation client" ],
	[ 'on-maquette-lapplication-sur-figma', 'On maquette l’application sur Figma', 'application-professionnelle', '2025-04-25', 2, 'Parcours utilisateur, wireframes puis maquettes haute fidélité validées avec le tuteur.', "Figma\nUX\nDesign system" ],
	[ 'on-met-en-place-nuxtjs', 'On met en place NuxtJS', 'application-professionnelle', '2025-05-02', 3, 'Initialisation du projet, conventions de code et premiers composants réutilisables.', "NuxtJS\nVue.js\nGit" ],
	[ 'on-construit-un-formulaire-multi-etapes', 'On construit un formulaire multi-étapes', 'missions-annexes', '2025-05-09', 4, 'Un exercice NuxtJS pour maîtriser l’état partagé, la validation et la navigation entre étapes.', "NuxtJS\nTypeScript\nAccessibilité" ],
	[ 'on-branche-supabase', 'On branche Supabase', 'application-professionnelle', '2025-05-16', 5, 'Authentification, tables et règles RLS : l’application quitte les données de démonstration.', "Supabase\nPostgreSQL\nSécurité" ],
	[ 'on-integre-un-theme-wordpress', 'On intègre un thème WordPress', 'missions-annexes', '2025-05-23', 6, 'Découpage d’une maquette en templates, boucle WordPress et premiers champs personnalisés pour un client.', "WordPress\nPHP\nACF\nBootstrap" ],
	[ 'on-teste-laccessibilite', 'On teste l’accessibilité', 'application-professionnelle', '2025-05-30', 7, 'Navigation au clavier, contrastes et lecteur d’écran : un audit qui a révélé plus de surprises que prévu.', "Accessibilité\nRGAA\nLecteur d’écran" ],
	[ 'on-implemente-le-tableau-de-bord', 'On implémente le tableau de bord', 'application-professionnelle', '2025-06-06', 7, 'Graphiques, filtres par période et cartes de statistiques : le cœur de l’application prend forme.', "NuxtJS\nSupabase\nPostgreSQL\nAccessibilité\nPerformance" ],
	[ 'on-prepare-la-soutenance-de-stage', 'On prépare la soutenance de stage', 'news', '2025-06-12', 8, 'Relecture du rapport, choix des projets à montrer et première répétition chronométrée devant le tuteur.', "Communication\nSynthèse\nGestion de projet" ],
];

foreach ( $articles as [ $slug, $title, $category, $date, $week, $excerpt, $skills ] ) {
	$content = 'on-implemente-le-tableau-de-bord' === $slug
		? wp_stage_demo_html( 'article-tableau-de-bord' )
		: '<p class="lead">' . $excerpt . '</p> <h2 class="h4 fw-bold mt-5">Ce que j’ai fait</h2> <p>Texte de démonstration : Elisa remplacera ce paragraphe par le récit de sa semaine, les tâches réalisées et les difficultés rencontrées.</p> <h2 class="h4 fw-bold mt-5">Ce que je retiens</h2> <p class="mb-0">Un ou deux enseignements de la semaine, et ce qui est prévu pour la suivante.</p>';

	$id = wp_stage_demo_upsert(
		[
			'post_type'     => 'post',
			'post_name'     => $slug,
			'post_title'    => $title,
			'post_content'  => $content,
			'post_excerpt'  => $excerpt,
			'post_date'     => "{$date} 09:00:00",
			'post_category' => [ $categories[ $category ] ],
		]
	);
	wp_stage_demo_fields( $id, [ 'semaine' => $week, 'competences' => $skills ] );
}

// ---------------------------------------------------------------------------------------------------------------------
// Portfolio : types et projets (du plus ancien au plus récent ; le plus récent s'affiche en premier)
// ---------------------------------------------------------------------------------------------------------------------
$types = [];
foreach ( [ 'application-web' => 'Application web', 'wordpress' => 'WordPress', 'design' => 'Design' ] as $slug => $name ) {
	$term           = term_exists( $slug, 'type_projet' ) ?: wp_insert_term( $name, 'type_projet', [ 'slug' => $slug ] );
	$types[ $slug ] = (int) $term['term_id'];
}

$projets = [
	[ 'rapport-de-stage', 'Rapport de stage', 'wordpress', 'Le site que vous consultez, intégré avec Bootstrap puis porté sur WordPress.', home_url( '/' ) ],
	[ 'landing-page', 'Landing page', 'design', 'Page de lancement d’une offre de formation, de la maquette à la mise en ligne.', '' ],
	[ 'design-system', 'Design system', 'design', 'Bibliothèque de composants Figma partagée entre maquettes et intégration.', '' ],
	[ 'theme-vitrine', 'Thème vitrine', 'wordpress', 'Intégration d’un thème sur mesure pour le site vitrine d’un artisan local.', '' ],
	[ 'multi-step-form', 'Multi step form', 'application-web', 'Un exercice afin de s’entraîner à l’utilisation du framework front-end NuxtJS.', '' ],
	[ 'tableau-de-bord', 'Tableau de bord', 'application-web', 'L’application professionnelle du stage : suivi d’activité pour une petite entreprise.', '' ],
];

foreach ( $projets as $i => [ $slug, $title, $type, $excerpt, $live ] ) {
	$id = wp_stage_demo_upsert(
		[
			'post_type'    => 'projet',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_excerpt' => $excerpt,
			'post_content' => '<p>Texte de démonstration : le contexte du projet, la demande du client et les contraintes de départ.</p>',
			'post_date'    => sprintf( '2025-06-%02d 09:00:00', 1 + $i ),
		]
	);
	wp_set_object_terms( $id, $types[ $type ], 'type_projet' );
	wp_stage_demo_fields( $id, [ 'lien_live' => $live ] );

	if ( 'multi-step-form' === $slug ) {
		wp_update_post(
			[
				'ID'           => $id,
				'post_excerpt' => 'Un formulaire d’inscription en quatre étapes, réalisé pour s’entraîner à NuxtJS : état partagé, validation et expérience fluide sur mobile.',
				'post_content' => '<p>Avant d’attaquer l’application professionnelle, mon tuteur m’a proposé un exercice court mais complet : reproduire un formulaire d’abonnement en plusieurs étapes, un motif très courant chez ses clients.</p>',
			]
		);
		wp_stage_demo_fields(
			$id,
			[
				'contexte'   => 'Exercice d’entraînement, semaine 4',
				'role'       => 'Conception et développement',
				'duree'      => '3 jours',
				'outils'     => "NuxtJS\nVue 3\nTypeScript\nNuxt UI\nVitest",
				'objectifs'  => "Partager des données entre plusieurs pages sans les perdre\nValider chaque étape avant de passer à la suivante\nGarantir une utilisation complète au clavier et sur mobile",
				'demarche_1' => [ 'titre' => 'Analyse', 'texte' => 'Lecture de l’énoncé, découpage du parcours en quatre étapes et liste des règles de validation.' ],
				'demarche_2' => [ 'titre' => 'Architecture', 'texte' => 'Un composable pour l’état partagé, un composant par étape et une page de récapitulatif.' ],
				'demarche_3' => [ 'titre' => 'Développement', 'texte' => 'Validation à chaque étape, sauvegarde automatique et retour arrière sans perte de données.' ],
				'demarche_4' => [ 'titre' => 'Revue', 'texte' => 'Relecture du code avec le tuteur, puis corrections d’accessibilité et de lisibilité.' ],
				'resultat_1' => [ 'valeur' => '4', 'libelle' => 'étapes' ],
				'resultat_2' => [ 'valeur' => '12', 'libelle' => 'composants' ],
				'resultat_3' => [ 'valeur' => '100 %', 'libelle' => 'navigable au clavier' ],
				'resultat_4' => [ 'valeur' => '3 j', 'libelle' => 'de développement' ],
				'appris'     => 'Penser l’état de l’application avant les écrans. En posant d’abord la structure des données, chaque étape est devenue un simple composant d’affichage, facile à tester et à faire évoluer.',
			]
		);
	}
}

// ---------------------------------------------------------------------------------------------------------------------
// Menus
// ---------------------------------------------------------------------------------------------------------------------
/**
 * Recrée un menu et l'attribue à un emplacement du thème.
 *
 * @param string $name     Nom du menu.
 * @param string $location Emplacement (principal, footer).
 * @param array  $items    Liste de [ libellé, ID de page | WP_Term (catégorie) | URL, sous-éléments (même format, facultatif) ].
 */
function wp_stage_demo_menu( $name, $location, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		wp_delete_nav_menu( $menu->term_id );
	}
	$menu_id  = wp_create_nav_menu( $name );
	$position = 0;
	$add      = function ( $items, $parent_id ) use ( &$add, &$position, $menu_id ) {
		foreach ( $items as $item ) {
			[ $label, $target ] = $item;
			if ( is_int( $target ) ) {
				$args = [ 'menu-item-object-id' => $target, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type' ];
			} elseif ( $target instanceof WP_Term ) {
				$args = [ 'menu-item-object-id' => $target->term_id, 'menu-item-object' => $target->taxonomy, 'menu-item-type' => 'taxonomy' ];
			} else {
				$args = [ 'menu-item-url' => $target, 'menu-item-type' => 'custom' ];
			}
			$item_id = wp_update_nav_menu_item(
				$menu_id,
				0,
				$args + [
					'menu-item-title'     => $label,
					'menu-item-status'    => 'publish',
					'menu-item-position'  => ++$position,
					'menu-item-parent-id' => $parent_id,
				]
			);
			if ( ! empty( $item[2] ) ) {
				$add( $item[2], $item_id );
			}
		}
	};
	$add( $items, 0 );
	$locations              = get_theme_mod( 'nav_menu_locations', [] );
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	WP_CLI::log( "Menu « {$name} » → {$location}" );
}

flush_rewrite_rules();

wp_stage_demo_menu(
	'Principal',
	'principal',
	[
		[ 'Accueil', $accueil ],
		[ 'À propos', $a_propos ],
		// Exemple de dropdown (WP_Bootstrap_Navwalker) : le parent ouvre le sous-menu, d'où « Tous les articles ».
		[
			'Journal de bord',
			$journal,
			array_merge(
				[ [ 'Tous les articles', $journal ] ],
				array_map(
					fn( $term ) => [ $term->name, $term ],
					get_categories( [ 'exclude' => (int) get_option( 'default_category' ) ] )
				)
			),
		],
		[ 'Portfolio', get_post_type_archive_link( 'projet' ) ],
		[ 'Crédits', $credits ],
	]
);
wp_stage_demo_menu(
	'Footer',
	'footer',
	[
		[ 'Mentions légales', $mentions ],
		[ 'Plan du site', $plan ],
		[ 'Ressources WordPress', get_permalink( $credits ) . '#ressources-wordpress' ],
	]
);

WP_CLI::success( 'Contenu de démonstration en place. Lancer ensuite tools/demo-images.php pour les images.' );
