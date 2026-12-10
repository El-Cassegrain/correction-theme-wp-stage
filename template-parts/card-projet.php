<?php
/**
 * Vignette carrée d'un projet du portfolio, avec l'overlay révélé au survol / focus
 * (styles : assets/scss/_portfolio.scss du statique). À appeler dans la boucle.
 *
 * @package wp-stage
 */

$wp_stage_type = wp_stage_first_term( 'type_projet' );
$wp_stage_live = wp_stage_field( 'lien_live' );
?>
<article <?php post_class( 'card portfolio-item border-0 rounded-0 text-white' ); ?>>
	<div class="ratio ratio-1x1 bg-secondary-subtle">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'wp-stage-carre',
				[
					'class'   => 'object-fit-cover',
					'sizes'   => '(min-width: 992px) 33vw, (min-width: 768px) 50vw, 100vw',
					'alt'     => '',
					'loading' => 'lazy',
				]
			);
		}
		?>
	</div>
	<div class="card-img-overlay rounded-0 bg-dark bg-opacity-75 d-flex flex-column align-items-center justify-content-center text-center px-5">
		<h3 class="card-title h6 text-uppercase mb-1"><?php the_title(); ?></h3>
		<?php if ( $wp_stage_type ) : ?>
			<p class="small text-white-50 text-uppercase mb-3"><?php echo esc_html( $wp_stage_type->name ); ?></p>
		<?php endif; ?>
		<hr class="w-100 border-light opacity-75 mt-0">
		<p class="card-text small mb-4"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="btn btn-outline-light btn-sm rounded-0 text-uppercase px-3 mb-3" href="<?php the_permalink(); ?>">Étude de cas<span class="visually-hidden"> : <?php the_title(); ?></span></a>
		<?php if ( $wp_stage_live ) : ?>
			<a class="link-light link-underline-opacity-0 link-underline-opacity-100-hover small text-uppercase"
				href="<?php echo esc_url( $wp_stage_live ); ?>" target="_blank" rel="noopener">
				Voir en live <i class="bi bi-box-arrow-up-right ms-1" aria-hidden="true"></i><span class="visually-hidden"> (nouvel onglet)</span>
			</a>
		<?php endif; ?>
	</div>
</article>
