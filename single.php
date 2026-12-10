<?php
/**
 * Article du journal de bord (← journal-article.html).
 *
 * En-tête « cover » : image à la une en pleine largeur, titre posé dessus avec un dégradé pour le contraste.
 * Contenu = éditeur classique (un premier paragraphe en class="lead" pour le chapô) ;
 * semaine du stage et compétences mobilisées = champs ACF (groupe « Journal de bord », colonne de droite).
 * Le temps de lecture est calculé à partir du nombre de mots.
 *
 * @package wp-stage
 */

get_header();
the_post();

$wp_stage_category = wp_stage_first_term( 'category' );
$wp_stage_week     = wp_stage_field( 'semaine' );
$wp_stage_skills   = wp_stage_list( wp_stage_field( 'competences' ) );
$wp_stage_previous = get_previous_post();
$wp_stage_next     = get_next_post();
$wp_stage_others   = get_posts(
	[
		'posts_per_page' => 4,
		'post__not_in'   => [ get_the_ID() ],
	]
);
?>
<main id="contenu">
	<article <?php post_class(); ?>>
		<?php // En-tête « cover » : image à la une en pleine largeur + dégradé + titre (styles : assets/css/theme.css). ?>
		<header class="cover position-relative d-flex align-items-end bg-dark text-body" data-bs-theme="dark">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full', [ 'class' => 'cover-img object-fit-cover', 'sizes' => '100vw', 'loading' => 'eager' ] ); ?>
			<?php endif; ?>
			<div class="cover-overlay" aria-hidden="true"></div>

			<div class="container position-relative pt-3 pb-5">
				<?php wp_stage_breadcrumb(); ?>
				<div class="col-lg-9 mt-5">
					<?php if ( $wp_stage_category ) : ?>
						<a class="badge text-bg-primary text-uppercase text-decoration-none mb-3" href="<?php echo esc_url( get_category_link( $wp_stage_category ) ); ?>"><?php echo esc_html( $wp_stage_category->name ); ?></a>
					<?php endif; ?>
					<?php wp_stage_heading( get_the_title(), [ 'tag' => 'h1', 'class' => 'display-5 fw-bold text-uppercase mb-2', 'hr' => 'mb-4' ] ); ?>
					<ul class="list-inline small text-body-secondary mb-0">
						<li class="list-inline-item me-3"><i class="bi bi-calendar-fill me-1" aria-hidden="true"></i><?php echo wp_stage_date(); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans la fonction. ?></li>
						<li class="list-inline-item me-3"><i class="bi bi-clock-fill me-1" aria-hidden="true"></i><?php echo esc_html( wp_stage_reading_time() ); ?> min de lecture</li>
						<?php if ( $wp_stage_week ) : ?>
							<li class="list-inline-item"><i class="bi bi-flag-fill me-1" aria-hidden="true"></i>Semaine <?php echo esc_html( $wp_stage_week ); ?></li>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</header>

		<div class="container py-5">
			<div class="row g-4 g-lg-5">
				<div class="col-lg-8">
					<div class="entry-content">
						<?php the_content(); ?>
					</div>

					<?php if ( $wp_stage_previous || $wp_stage_next ) : ?>
						<nav class="d-flex flex-column flex-sm-row justify-content-between gap-3 border-top pt-4 mt-5" aria-label="Articles voisins">
							<?php if ( $wp_stage_previous ) : ?>
								<a class="btn btn-light text-uppercase text-start" href="<?php echo esc_url( get_permalink( $wp_stage_previous ) ); ?>">
									<i class="bi bi-arrow-left me-2" aria-hidden="true"></i><span class="visually-hidden">Article précédent : </span><?php echo esc_html( get_the_title( $wp_stage_previous ) ); ?>
								</a>
							<?php endif; ?>
							<?php if ( $wp_stage_next ) : ?>
								<a class="btn btn-light text-uppercase text-end ms-sm-auto" href="<?php echo esc_url( get_permalink( $wp_stage_next ) ); ?>">
									<span class="visually-hidden">Article suivant : </span><?php echo esc_html( get_the_title( $wp_stage_next ) ); ?><i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
								</a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>
				</div>

				<aside class="col-lg-4">
					<div class="vstack gap-4 sticky-lg-top">
						<?php if ( $wp_stage_skills ) : ?>
							<div class="card border-0 shadow-sm">
								<div class="card-body">
									<h2 class="h6 fw-semibold text-uppercase mb-3">Compétences mobilisées</h2>
									<ul class="list-inline mb-0">
										<?php wp_stage_badges( $wp_stage_skills ); ?>
									</ul>
								</div>
							</div>
						<?php endif; ?>
						<?php if ( $wp_stage_others ) : ?>
							<div class="card border-0 shadow-sm">
								<div class="card-header bg-transparent">
									<h2 class="h6 fw-semibold text-uppercase my-2">Autres journaux</h2>
								</div>
								<div class="list-group list-group-flush">
									<?php
									foreach ( $wp_stage_others as $wp_stage_other ) :
										$wp_stage_other_cat = wp_stage_first_term( 'category', $wp_stage_other );
										?>
										<a class="list-group-item list-group-item-action py-3" href="<?php echo esc_url( get_permalink( $wp_stage_other ) ); ?>">
											<span class="d-block small fw-semibold text-uppercase"><?php echo esc_html( get_the_title( $wp_stage_other ) ); ?></span>
											<small class="text-body-secondary"><?php echo wp_stage_date( $wp_stage_other ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo $wp_stage_other_cat ? ' · ' . esc_html( $wp_stage_other_cat->name ) : ''; ?></small>
										</a>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</aside>
			</div>
		</div>
	</article>
</main>
<?php
get_footer();
