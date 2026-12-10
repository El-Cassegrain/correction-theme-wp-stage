<?php
/**
 * Réglages de base du thème : supports, emplacements de menus, fichiers CSS/JS, titre et description des pages.
 *
 * @package wp-stage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Déclare les fonctionnalités du thème et ses deux emplacements de menu.
 */
function wp_stage_setup() {
	add_theme_support( 'title-tag' );       // WordPress génère la balise <title>.
	add_theme_support( 'post-thumbnails' ); // Images mises en avant (cartes, en-têtes).
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );

	// Formats utilisés par les cartes : 21:9 pour le journal, carré pour le portfolio.
	add_image_size( 'wp-stage-journal', 1400, 600, true );
	add_image_size( 'wp-stage-carre', 1200, 1200, true );

	register_nav_menus(
		[
			'principal' => 'Menu principal',
			'footer'    => 'Menu du footer',
		]
	);
}
add_action( 'after_setup_theme', 'wp_stage_setup' );

/**
 * Charge le CSS compilé, les styles propres au thème, le bundle Bootstrap et le seul JS custom du site.
 * La version du thème (style.css) sert de numéro de cache : l'augmenter force le rechargement.
 */
function wp_stage_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'wp-stage', get_theme_file_uri( 'assets/css/main.css' ), [], $version );
	// Styles propres au thème (en-tête « cover »…), chargés après main.css qu'ils complètent.
	wp_enqueue_style( 'wp-stage-theme', get_theme_file_uri( 'assets/css/theme.css' ), [ 'wp-stage' ], $version );
	wp_enqueue_script( 'bootstrap', get_theme_file_uri( 'assets/vendor/bootstrap/bootstrap.bundle.min.js' ), [], '5.3.9', [ 'in_footer' => true ] );
	wp_enqueue_script( 'wp-stage', get_theme_file_uri( 'assets/js/main.js' ), [ 'bootstrap' ], $version, [ 'in_footer' => true ] );
}
add_action( 'wp_enqueue_scripts', 'wp_stage_assets' );

/**
 * Pas de styles de blocs Gutenberg : le site utilise l'éditeur classique et Bootstrap.
 */
function wp_stage_dequeue_block_styles() {
	foreach ( [ 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ] as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'wp_stage_dequeue_block_styles', 100 );

// Styles globaux (variables --wp--preset--…) et emojis de WordPress : inutiles ici.
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Titre des pages au format de la maquette : « Page — Rapport de stage interactif ».
 */
add_filter( 'document_title_separator', fn() => '—' );

/**
 * Sur l'accueil, la maquette affiche « Accueil — … » plutôt que « Nom du site — Slogan ».
 *
 * @param array $parts Morceaux du titre (title, page, tagline, site).
 * @return array
 */
function wp_stage_front_title( $parts ) {
	if ( is_front_page() ) {
		$parts = [
			'title' => get_the_title( (int) get_option( 'page_on_front' ) ) ?: 'Accueil',
			'site'  => get_bloginfo( 'name' ),
		];
	} elseif ( is_post_type_archive( 'projet' ) ) {
		$parts['title'] = 'Portfolio';
	} elseif ( is_404() ) {
		$parts['title'] = 'Page introuvable';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'wp_stage_front_title' );

/**
 * Meta description : l'extrait du contenu affiché s'il existe, sinon le slogan du site (Réglages > Général).
 */
function wp_stage_meta_description() {
	$description = '';

	if ( is_singular() && has_excerpt() ) {
		$description = get_the_excerpt();
	} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
		$description = get_the_excerpt( (int) get_option( 'page_for_posts' ) );
	} elseif ( is_post_type_archive( 'projet' ) ) {
		$description = 'Les projets réalisés pendant le stage : application web, intégrations WordPress et design.';
	} elseif ( is_category() || is_tax() ) {
		$description = wp_strip_all_tags( term_description() );
	}

	$description = $description ?: get_bloginfo( 'description' );
	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $description ) ) );
	}
}
add_action( 'wp_head', 'wp_stage_meta_description', 1 );

/**
 * Le journal affiche 9 articles par page (grille de 3 × 3) et le portfolio tous les projets.
 *
 * @param WP_Query $query Requête principale.
 */
function wp_stage_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() || $query->is_category() ) {
		$query->set( 'posts_per_page', 9 );
	}
	if ( $query->is_post_type_archive( 'projet' ) || $query->is_tax( 'type_projet' ) ) {
		$query->set( 'posts_per_page', -1 );
	}
}
add_action( 'pre_get_posts', 'wp_stage_posts_per_page' );

/**
 * Extraits courts pour les cartes, sans « [...] ».
 */
add_filter( 'excerpt_length', fn() => 24 );
add_filter( 'excerpt_more', fn() => '…' );
