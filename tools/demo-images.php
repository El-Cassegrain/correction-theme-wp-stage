<?php
/**
 * Images de démonstration : télécharge des photos factices Lorem Picsum (les mêmes « seeds » que la maquette)
 * dans la médiathèque et les pose en image mise en avant des articles et projets qui n'en ont pas, plus la
 * galerie du projet « Multi step form ». Nécessite une connexion Internet.
 *
 * À lancer après tools/demo-content.php :
 *     wp eval-file wp-content/themes/wp-stage/tools/demo-images.php
 *
 * @package wp-stage
 */

if ( ! defined( 'WP_CLI' ) ) {
	exit( "À lancer avec WP-CLI.\n" );
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/**
 * Télécharge une photo Picsum dans la médiathèque.
 *
 * @param string $seed    Graine Picsum (même graine = même photo).
 * @param int    $width   Largeur.
 * @param int    $height  Hauteur.
 * @param int    $post_id Contenu auquel rattacher l'image.
 * @return int ID de la pièce jointe (0 en cas d'échec).
 */
function wp_stage_demo_picsum( $seed, $width, $height, $post_id ) {
	$id = media_sideload_image( "https://picsum.photos/seed/{$seed}/{$width}/{$height}.jpg", $post_id, null, 'id' );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "{$seed} : " . $id->get_error_message() );
		return 0;
	}
	return (int) $id;
}

$journal = get_posts( [ 'posts_per_page' => -1, 'order' => 'DESC' ] );
foreach ( $journal as $i => $post ) {
	if ( ! has_post_thumbnail( $post ) && ( $id = wp_stage_demo_picsum( 'journal-' . ( $i + 1 ), 1400, 600, $post->ID ) ) ) {
		set_post_thumbnail( $post, $id );
		WP_CLI::log( "Image : {$post->post_title}" );
	}
}

$projets = get_posts( [ 'post_type' => 'projet', 'posts_per_page' => -1, 'order' => 'DESC' ] );
foreach ( $projets as $i => $post ) {
	if ( ! has_post_thumbnail( $post ) && ( $id = wp_stage_demo_picsum( 'portfolio-' . ( $i + 1 ), 1200, 1200, $post->ID ) ) ) {
		set_post_thumbnail( $post, $id );
		WP_CLI::log( "Image : {$post->post_title}" );
	}
}

$multi = get_page_by_path( 'multi-step-form', OBJECT, 'projet' );
if ( $multi && function_exists( 'update_field' ) ) {
	for ( $n = 1; $n <= 4; $n++ ) {
		if ( ! get_field( "galerie_{$n}", $multi->ID ) && ( $id = wp_stage_demo_picsum( "capture-{$n}", 1600, 900, $multi->ID ) ) ) {
			update_field( "galerie_{$n}", $id, $multi->ID );
		}
	}
	WP_CLI::log( 'Galerie : Multi step form' );
}

WP_CLI::success( 'Images de démonstration en place.' );
