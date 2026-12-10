<?php
/**
 * Fonctions d'affichage partagées par les templates : champs ACF, titres de section, fil d'Ariane,
 * dates, badges, filtres et pagination au balisage Bootstrap de la maquette.
 *
 * @package wp-stage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lit un champ ACF sans faire planter le thème si l'extension est désactivée.
 *
 * @param string   $name    Nom du champ.
 * @param int|bool $post_id ID du contenu (false = contenu courant).
 * @return mixed Valeur du champ, ou '' si ACF est absent ou le champ vide.
 */
function wp_stage_field( $name, $post_id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}
	return get_field( $name, $post_id ) ?: '';
}

/**
 * URL d'une page à partir de son slug (ex. « a-propos »), ou l'accueil si la page n'existe pas.
 *
 * @param string $slug Slug de la page.
 * @return string
 */
function wp_stage_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' );
}

/**
 * URL de la page des articles (Réglages > Lecture), c'est-à-dire le journal de bord.
 *
 * @return string
 */
function wp_stage_journal_url() {
	$page_id = (int) get_option( 'page_for_posts' );
	return $page_id ? get_permalink( $page_id ) : home_url( '/' );
}

/**
 * Affiche un titre suivi du trait violet de la maquette.
 *
 * @param string $title Texte du titre (échappé ici).
 * @param array  $args  tag (h1, h2…), class (classes du titre), hr (marge basse du trait), id.
 */
function wp_stage_heading( $title, $args = [] ) {
	$args = wp_parse_args(
		$args,
		[
			'tag'   => 'h2',
			'class' => 'display-6 fw-bold text-uppercase mb-2',
			'hr'    => 'mb-5',
			'id'    => '',
		]
	);
	$tag = tag_escape( $args['tag'] );
	$id  = $args['id'] ? ' id="' . esc_attr( $args['id'] ) . '"' : '';

	printf( '<%1$s class="%2$s"%3$s>%4$s</%1$s>', $tag, esc_attr( $args['class'] ), $id, esc_html( $title ) );
	printf( '<hr class="col-2 col-md-1 border-primary border-5 opacity-100 rounded mt-0 %s">', esc_attr( $args['hr'] ) );
}

/**
 * Fil d'Ariane : Accueil › [Journal de bord | Portfolio] › page courante.
 */
function wp_stage_breadcrumb() {
	$link  = 'link-body-emphasis link-underline-opacity-0 link-underline-opacity-100-hover';
	$items = [];

	if ( ! is_front_page() ) {
		$items[] = [ 'Accueil', home_url( '/' ) ];
	}

	$journal_archive = is_archive() && ! is_post_type_archive( 'projet' ) && ! is_tax( 'type_projet' );
	if ( is_singular( 'post' ) || $journal_archive ) {
		$items[] = [ get_the_title( (int) get_option( 'page_for_posts' ) ), wp_stage_journal_url() ];
	} elseif ( is_singular( 'projet' ) || is_tax( 'type_projet' ) ) {
		$items[] = [ 'Portfolio', get_post_type_archive_link( 'projet' ) ];
	}

	if ( is_front_page() ) {
		$current = 'Accueil';
	} elseif ( is_home() ) {
		$current = get_the_title( (int) get_option( 'page_for_posts' ) );
	} elseif ( is_post_type_archive( 'projet' ) ) {
		$current = 'Portfolio';
	} elseif ( is_category() || is_tax() ) {
		$current = single_term_title( '', false );
	} elseif ( is_archive() ) {
		$current = wp_strip_all_tags( get_the_archive_title() );
	} else {
		$current = get_the_title();
	}
	?>
	<nav aria-label="Fil d'Ariane">
		<ol class="breadcrumb small text-uppercase">
			<?php foreach ( $items as [ $label, $url ] ) : ?>
				<li class="breadcrumb-item"><a class="<?php echo esc_attr( $link ); ?>" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
			<?php endforeach; ?>
			<li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( $current ); ?></li>
		</ol>
	</nav>
	<?php
}

/**
 * Bloc gris « image » affiché quand aucune image n'est renseignée (placeholders de la maquette).
 *
 * @param string $label Légende (ex. « Portrait »).
 * @param string $class Classes du conteneur (ratio, arrondi).
 * @param string $icon  Taille de l'icône (display-4, fs-1…).
 */
function wp_stage_placeholder( $label, $class = 'ratio ratio-4x3 rounded-4', $icon = 'display-4' ) {
	?>
	<div class="<?php echo esc_attr( $class ); ?> bg-body-secondary">
		<div class="d-flex flex-column align-items-center justify-content-center text-body-secondary">
			<i class="bi bi-image <?php echo esc_attr( $icon ); ?>" aria-hidden="true"></i>
			<span class="small"><?php echo esc_html( $label ); ?></span>
		</div>
	</div>
	<?php
}

/**
 * Image ACF (tableau) dans un conteneur à ratio fixe, ou le placeholder si le champ est vide.
 *
 * @param array|string $image Valeur d'un champ image ACF (format « Tableau »).
 * @param string       $label Légende du placeholder et alt par défaut.
 * @param string       $class Classes du conteneur.
 * @param string       $size  Taille d'image WordPress.
 */
function wp_stage_image_or_placeholder( $image, $label, $class = 'ratio ratio-4x3 rounded-4', $size = 'large' ) {
	if ( empty( $image['ID'] ) ) {
		wp_stage_placeholder( $label, $class, str_contains( $class, 'rounded-3' ) ? 'fs-1' : 'display-4' );
		return;
	}
	echo '<div class="' . esc_attr( $class ) . ' overflow-hidden">';
	echo wp_get_attachment_image( $image['ID'], $size, false, [ 'class' => 'object-fit-cover' ] );
	echo '</div>';
}

/**
 * Date de publication au format de la maquette (jj/mm/aaaa) dans une balise <time>.
 *
 * @param int|WP_Post|null $post Contenu (null = courant).
 * @return string HTML échappé.
 */
function wp_stage_date( $post = null ) {
	return sprintf(
		'<time datetime="%s">%s</time>',
		esc_attr( get_the_date( 'Y-m-d', $post ) ),
		esc_html( get_the_date( 'd/m/Y', $post ) )
	);
}

/**
 * Premier terme d'une taxonomie pour un contenu : catégorie d'un article, type d'un projet.
 *
 * @param string           $taxonomy Taxonomie (category, type_projet).
 * @param int|WP_Post|null $post     Contenu (null = courant).
 * @return WP_Term|null
 */
function wp_stage_first_term( $taxonomy, $post = null ) {
	$terms = get_the_terms( $post ?? get_post(), $taxonomy );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
}

/**
 * Découpe un champ texte en liste (une valeur par ligne ou séparée par des virgules).
 *
 * @param string $text   Texte saisi dans l'admin.
 * @param bool   $commas true = la virgule sépare aussi les valeurs ; false = uniquement le retour à la ligne.
 * @return string[]
 */
function wp_stage_list( $text, $commas = true ) {
	$pattern = $commas ? '/[\r\n,]+/' : '/[\r\n]+/';
	return array_values( array_filter( array_map( 'trim', preg_split( $pattern, (string) $text ) ) ) );
}

/**
 * Badges gris des compétences / outils.
 *
 * @param string[] $items  Libellés.
 * @param bool     $inline true = <li> de .list-inline (barre latérale, À propos) ; false = <span> simples.
 */
function wp_stage_badges( $items, $inline = true ) {
	foreach ( $items as $item ) {
		$badge = '<span class="badge text-bg-light border fw-normal">' . esc_html( $item ) . '</span>';
		echo $inline ? '<li class="list-inline-item mb-2">' . $badge . '</li>' : $badge . ' '; // phpcs:ignore WordPress.Security.EscapeOutput -- libellé échappé ci-dessus.
	}
}

/**
 * Temps de lecture estimé d'un article (200 mots par minute, 1 minute minimum).
 *
 * @param int|WP_Post|null $post Contenu (null = courant).
 * @return int Minutes.
 */
function wp_stage_reading_time( $post = null ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post ?? get_post() ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Filtres en pastilles (catégories du journal, types de projet).
 *
 * @param WP_Term[] $terms   Termes à proposer.
 * @param string    $all_url Lien du filtre « Tous ».
 * @param string    $label   Libellé accessible de la liste.
 */
function wp_stage_filters( $terms, $all_url, $label ) {
	if ( ! $terms || is_wp_error( $terms ) ) {
		return;
	}
	$current = is_category() || is_tax() ? get_queried_object_id() : 0;
	$pill    = function ( $text, $url, $active ) {
		printf(
			'<li class="nav-item"><a class="nav-link%s" %shref="%s">%s</a></li>',
			$active ? ' active' : ' link-body-emphasis',
			$active ? 'aria-current="page" ' : '',
			esc_url( $url ),
			esc_html( $text )
		);
	};
	?>
	<ul class="nav nav-pills gap-2 small text-uppercase mb-5" aria-label="<?php echo esc_attr( $label ); ?>">
		<?php
		$pill( 'Tous', $all_url, ! $current );
		foreach ( $terms as $term ) {
			$pill( $term->name, get_term_link( $term ), $current === $term->term_id );
		}
		?>
	</ul>
	<?php
}

/**
 * Pagination Bootstrap (.pagination) à partir de paginate_links().
 *
 * @param string $label Libellé accessible de la navigation.
 */
function wp_stage_pagination( $label = 'Pagination' ) {
	$links = paginate_links(
		[
			'type'      => 'array',
			'mid_size'  => 1,
			'prev_text' => '<i class="bi bi-chevron-left" aria-hidden="true"></i><span class="visually-hidden">Précédent</span>',
			'next_text' => '<i class="bi bi-chevron-right" aria-hidden="true"></i><span class="visually-hidden">Suivant</span>',
		]
	);
	if ( ! $links ) {
		return;
	}
	echo '<nav class="mt-5" aria-label="' . esc_attr( $label ) . '"><ul class="pagination justify-content-center">';
	foreach ( $links as $link ) {
		// La page courante est un <span class="page-numbers current" aria-current="page">.
		$active = str_contains( $link, 'page-numbers current' );
		$link   = str_replace( [ 'page-numbers current', 'page-numbers dots', 'page-numbers' ], 'page-link', $link );
		printf( '<li class="page-item%s">%s</li>', $active ? ' active' : '', $link ); // phpcs:ignore WordPress.Security.EscapeOutput -- HTML généré par paginate_links().
	}
	echo '</ul></nav>';
}

/**
 * Bouton qui ouvre la modale de contact.
 *
 * @param string $label Texte du bouton.
 * @param string $class Classes Bootstrap.
 */
function wp_stage_contact_button( $label = 'Me contacter', $class = 'btn btn-primary text-uppercase' ) {
	printf(
		'<button class="%s" type="button" data-bs-toggle="modal" data-bs-target="#contactModal"><i class="bi bi-send-fill me-2" aria-hidden="true"></i>%s</button>',
		esc_attr( $class ),
		esc_html( $label )
	);
}
