<?php
/**
 * Menus : classes Bootstrap des deux emplacements administrables dans Apparence > Menus.
 *
 * - Menu principal (header.php) : rendu par WP_Bootstrap_Navwalker (inc/class-wp-bootstrap-navwalker.php),
 *   qui pose déjà .nav-item, .nav-link, .dropdown, .dropdown-menu et .dropdown-item. Un élément qui a des
 *   sous-éléments devient un bouton de dropdown (son propre lien n'est plus suivi : mettre la page elle-même
 *   en premier sous-élément, comme « Tous les articles » sous « Journal de bord »).
 *   On ajoute ici le padding des liens et l'état actif : fond clair et trait du bas en couleur primary.
 * - Menu du footer (footer.php) : liens en ligne (.list-inline-item) séparés par une puce, un seul niveau.
 *
 * @package wp-stage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Indique si un élément du menu correspond à la rubrique affichée.
 *
 * WordPress marque déjà la page courante, le parent d'un sous-élément courant et la page des articles quand on lit
 * un article (current_page_parent). On ajoute le cas du portfolio : un lien vers l'archive des projets est actif
 * sur un projet ou un type de projet.
 *
 * @param WP_Post $item Élément de menu.
 * @return bool
 */
function wp_stage_menu_item_is_active( $item ) {
	if ( $item->current || $item->current_item_ancestor ) {
		return true;
	}
	if ( is_singular( 'post' ) || is_category() ) {
		return in_array( 'current_page_parent', (array) $item->classes, true );
	}
	if ( is_singular( 'projet' ) || is_post_type_archive( 'projet' ) || is_tax( 'type_projet' ) ) {
		return untrailingslashit( $item->url ) === untrailingslashit( get_post_type_archive_link( 'projet' ) );
	}
	return false;
}

/**
 * Ajoute .list-inline-item sur les <li> du menu du footer (le walker s'occupe de ceux du menu principal).
 *
 * @param string[] $classes Classes du <li>.
 * @param WP_Post  $item    Élément de menu.
 * @param stdClass $args    Arguments de wp_nav_menu().
 * @return string[]
 */
function wp_stage_menu_li_class( $classes, $item, $args ) {
	if ( 'footer' === $args->theme_location ) {
		$classes[] = 'list-inline-item';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'wp_stage_menu_li_class', 10, 3 );

/**
 * Classes des liens : padding et état actif dans le header, liens clairs dans le footer.
 *
 * Header, 1er niveau : .px-3 pour aérer les liens ; actif = fond .bg-primary-subtle et trait du bas
 * .border-primary (le trait vient de .nav-underline, qui le met sinon de la couleur du texte).
 * Header, sous-menu : .active sur la page affichée, que Bootstrap affiche en fond primary.
 *
 * @param array    $atts  Attributs du <a>, dont la classe posée par le walker.
 * @param WP_Post  $item  Élément de menu.
 * @param stdClass $args  Arguments de wp_nav_menu().
 * @param int      $depth Profondeur de l'élément (0 = premier niveau).
 * @return array
 */
function wp_stage_menu_link_atts( $atts, $item, $args, $depth = 0 ) {
	if ( 'footer' === $args->theme_location ) {
		$atts['class'] = 'link-light link-offset-2';
		return $atts;
	}
	if ( 'principal' !== $args->theme_location ) {
		return $atts;
	}

	$class = $atts['class'] ?? '';
	if ( 0 === $depth ) {
		$class .= ' px-3';
	}

	// Dans un sous-menu, seul le lien de la page affichée est actif (sinon « Tous les articles » le serait aussi
	// sur une catégorie ou un article, via current_page_parent).
	$active = 0 === $depth ? wp_stage_menu_item_is_active( $item ) : $item->current;
	if ( $active ) {
		$class .= 0 === $depth ? ' active border-primary bg-primary-subtle rounded-top' : ' active';
		// Pas d'aria-current sur le bouton d'un dropdown : ce n'est pas un lien vers la page.
		if ( ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
			$atts['aria-current'] = 'page';
		}
	}

	$atts['class'] = trim( $class );
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'wp_stage_menu_link_atts', 10, 4 );
