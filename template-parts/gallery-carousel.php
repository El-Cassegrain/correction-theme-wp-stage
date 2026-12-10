<?php
/**
 * Galerie en carrousel de l'accueil (« Derniers journaux », « Derniers portfolios »).
 *
 * Le HTML regroupe les cartes par 3 ; main.js ([data-gallery-carousel]) les regroupe ensuite par 1, 2 ou 3
 * selon la largeur d'écran et régénère les indicateurs.
 *
 * Arguments :
 *  - id    : id du carrousel (journauxCarousel…) ;
 *  - label : libellé accessible ;
 *  - next  : texte caché du bouton « suivant » ;
 *  - query : WP_Query des contenus à afficher ;
 *  - card  : template-part de la carte (template-parts/card-journal…) ;
 *  - heading : balise des titres de cartes (transmise à la carte).
 *
 * @package wp-stage
 */

$wp_stage_query = $args['query'];
$wp_stage_id    = $args['id'];
$wp_stage_pages = (int) ceil( $wp_stage_query->post_count / 3 );

if ( ! $wp_stage_query->have_posts() ) {
	echo '<p class="text-body-secondary">Aucun contenu pour le moment.</p>';
	return;
}
?>
<div id="<?php echo esc_attr( $wp_stage_id ); ?>" class="carousel slide carousel-dark" data-gallery-carousel aria-label="<?php echo esc_attr( $args['label'] ); ?>">
	<div class="row align-items-center g-3">
		<div class="col">
			<div class="carousel-inner">
				<?php
				$wp_stage_index = 0;
				while ( $wp_stage_query->have_posts() ) :
					$wp_stage_query->the_post();
					if ( 0 === $wp_stage_index % 3 ) :
						?>
						<div class="carousel-item<?php echo 0 === $wp_stage_index ? ' active' : ''; ?>">
							<div class="row row-cols-1 row-cols-md-3 g-4">
						<?php
					endif;
					?>
								<div class="col">
									<?php get_template_part( $args['card'], null, [ 'heading' => $args['heading'] ?? 'h3' ] ); ?>
								</div>
					<?php
					$wp_stage_index++;
					if ( 0 === $wp_stage_index % 3 || $wp_stage_index === $wp_stage_query->post_count ) :
						?>
							</div>
						</div>
						<?php
					endif;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
		<div class="col-12 col-md-auto text-end">
			<button class="btn btn-outline-primary btn-lg" type="button" data-bs-target="#<?php echo esc_attr( $wp_stage_id ); ?>" data-bs-slide="next">
				<i class="bi bi-chevron-right" aria-hidden="true"></i>
				<span class="visually-hidden"><?php echo esc_html( $args['next'] ); ?></span>
			</button>
		</div>
	</div>
	<div class="carousel-indicators position-static mt-4 mb-0">
		<?php for ( $wp_stage_page = 0; $wp_stage_page < $wp_stage_pages; $wp_stage_page++ ) : ?>
			<button type="button" data-bs-target="#<?php echo esc_attr( $wp_stage_id ); ?>" data-bs-slide-to="<?php echo esc_attr( $wp_stage_page ); ?>"
				<?php echo 0 === $wp_stage_page ? 'class="active" aria-current="true"' : ''; ?> aria-label="Page <?php echo esc_attr( $wp_stage_page + 1 ); ?>"></button>
		<?php endfor; ?>
	</div>
</div>
