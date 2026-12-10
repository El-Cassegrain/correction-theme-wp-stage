<?php
/**
 * Liste du journal de bord (← journal.html) : titre, chapô, filtres par catégorie, grille de cartes et pagination.
 * Utilisée par home.php (tous les articles) et archive.php (une catégorie, un mois…).
 *
 * Titre et chapô viennent de la page des articles (Réglages > Lecture) : titre et extrait de la page « Journal de bord ».
 *
 * @package wp-stage
 */

$wp_stage_posts_page = (int) get_option( 'page_for_posts' );
$wp_stage_lead       = $wp_stage_posts_page ? get_post_field( 'post_excerpt', $wp_stage_posts_page ) : '';
?>
<main id="contenu">
	<section class="container pt-3 pb-5">
		<?php wp_stage_breadcrumb(); ?>
		<?php wp_stage_heading( $wp_stage_posts_page ? get_the_title( $wp_stage_posts_page ) : 'Journal de bord', [ 'tag' => 'h1', 'class' => 'fw-bold text-uppercase mb-2' ] ); ?>
		<?php if ( $wp_stage_lead ) : ?>
			<p class="lead col-lg-8 mb-4"><?php echo esc_html( $wp_stage_lead ); ?></p>
		<?php endif; ?>

		<?php wp_stage_filters( get_categories( [ 'hide_empty' => true ] ), wp_stage_journal_url(), 'Filtrer par catégorie' ); ?>

		<?php if ( have_posts() ) : ?>
			<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<div class="col">
						<?php get_template_part( 'template-parts/card-journal', null, [ 'heading' => 'h2' ] ); ?>
					</div>
				<?php endwhile; ?>
			</div>
			<?php wp_stage_pagination( 'Pagination du journal' ); ?>
		<?php else : ?>
			<p class="text-body-secondary">Aucun article pour le moment.</p>
		<?php endif; ?>
	</section>
</main>
