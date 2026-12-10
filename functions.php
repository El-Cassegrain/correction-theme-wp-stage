<?php
/**
 * functions.php — point d'entrée du thème WP Stage 2026.
 *
 * Chaque responsabilité vit dans son propre fichier de inc/ :
 *  - setup.php         supports du thème, menus, chargement des CSS/JS, <title>, meta description ;
 *  - post-types.php    custom post type « projet » (portfolio) et taxonomie « type_projet » ;
 *  - class-wp-bootstrap-navwalker.php  walker Bootstrap du menu principal (sous-menus en dropdown) ;
 *  - menus.php         classes Bootstrap des menus du header et du footer, état actif ;
 *  - template-tags.php fonctions d'affichage réutilisées par les templates (fil d'Ariane, cartes, pagination…) ;
 *  - acf-fields.php    groupes de champs ACF déclarés en PHP (versionnés avec le thème) ;
 *  - contact.php       traitement du formulaire de la modale de contact (admin-post.php + wp_mail).
 *
 * @package wp-stage
 */

defined( 'ABSPATH' ) || exit;

foreach ( [ 'setup', 'post-types', 'class-wp-bootstrap-navwalker', 'menus', 'template-tags', 'acf-fields', 'contact' ] as $wp_stage_file ) {
	require_once get_template_directory() . '/inc/' . $wp_stage_file . '.php';
}
