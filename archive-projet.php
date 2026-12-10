<?php
/**
 * Portfolio = archive du custom post type « projet » sur /portfolio/ (← portfolio.html).
 * Sert aussi aux pages de filtre par type de projet (taxonomy-type_projet.php).
 *
 * @package wp-stage
 */

get_header();
?>
<main id="contenu">
	<section class="container pt-3 pb-5">
		<?php wp_stage_breadcrumb(); ?>
		<?php wp_stage_heading( 'Portfolio', [ 'tag' => 'h1', 'class' => 'fw-bold text-uppercase mb-2' ] ); ?>
		<p class="lead col-lg-8 mb-4">
			Les projets menés pendant le stage, de l’application professionnelle aux missions annexes.
			Survolez une vignette pour découvrir le projet.
		</p>

		<?php wp_stage_filters( get_terms( [ 'taxonomy' => 'type_projet', 'hide_empty' => true ] ), get_post_type_archive_link( 'projet' ), 'Filtrer par type de projet' ); ?>

		<?php if ( have_posts() ) : ?>
			<?php // Overlay visible au hover / focus (cf. assets/scss/_portfolio.scss du statique). ?>
			<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<div class="col">
						<?php get_template_part( 'template-parts/card-projet' ); ?>
					</div>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<p class="text-body-secondary">Aucun projet pour le moment.</p>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
