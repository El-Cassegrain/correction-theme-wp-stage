<?php
/**
 * Accueil (← index.html) : hero éditable avec ACF (groupe « Accueil — hero »), puis les 9 derniers articles
 * du journal et les 6 derniers projets en carrousels.
 *
 * Réglages > Lecture : « Une page statique », page d'accueil = « Accueil ».
 *
 * @package wp-stage
 */

get_header();

$wp_stage_link_class = 'link-body-emphasis link-underline-opacity-25 link-underline-opacity-100-hover';
$wp_stage_formation  = wp_stage_field( 'formation' );
$wp_stage_infos      = [
	'etudiante'  => wp_stage_field( 'etudiante' ),
	'entreprise' => wp_stage_field( 'entreprise' ),
	'duree'      => wp_stage_field( 'duree' ),
];
?>
<main id="contenu">
	<section class="container pt-3 pb-5">
		<?php wp_stage_breadcrumb(); ?>

		<div class="row align-items-center g-5">
			<div class="col-lg-6">
				<?php wp_stage_heading( wp_stage_field( 'hero_titre' ) ?: get_the_title(), [ 'tag' => 'h1', 'class' => 'fw-bold text-uppercase mb-2' ] ); ?>

				<?php if ( wp_stage_field( 'hero_intro' ) ) : ?>
					<h2 class="h4">Introduction :</h2>
					<p class="mb-4"><?php echo esc_html( wp_stage_field( 'hero_intro' ) ); ?></p>
				<?php endif; ?>

				<ul class="list-unstyled small mb-5">
					<?php if ( $wp_stage_infos['etudiante'] ) : ?>
						<li class="mb-2">
							<i class="bi bi-person-fill text-body-secondary me-1" aria-hidden="true"></i>
							<strong>Étudiante :</strong>
							<a class="<?php echo esc_attr( $wp_stage_link_class ); ?>" href="<?php echo esc_url( wp_stage_page_url( 'a-propos' ) . '#etudiant' ); ?>"><?php echo esc_html( $wp_stage_infos['etudiante'] ); ?></a>
						</li>
					<?php endif; ?>
					<?php if ( $wp_stage_formation ) : ?>
						<li class="mb-2">
							<i class="bi bi-mortarboard-fill text-body-secondary me-1" aria-hidden="true"></i>
							<strong>Formation :</strong>
							<?php if ( wp_stage_field( 'formation_lien' ) ) : ?>
								<a class="<?php echo esc_attr( $wp_stage_link_class ); ?>" href="<?php echo esc_url( wp_stage_field( 'formation_lien' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $wp_stage_formation ); ?><span class="visually-hidden"> (nouvel onglet)</span></a><?php echo wp_stage_field( 'formation_detail' ) ? ',' : ''; ?>
							<?php else : ?>
								<?php echo esc_html( $wp_stage_formation ); ?>
							<?php endif; ?>
							<?php echo esc_html( wp_stage_field( 'formation_detail' ) ); ?>
						</li>
					<?php endif; ?>
					<?php if ( $wp_stage_infos['entreprise'] ) : ?>
						<li class="mb-2">
							<i class="bi bi-briefcase-fill text-body-secondary me-1" aria-hidden="true"></i>
							<strong>Entreprise d’accueil :</strong>
							<a class="<?php echo esc_attr( $wp_stage_link_class ); ?>" href="<?php echo esc_url( wp_stage_page_url( 'a-propos' ) . '#entreprise' ); ?>"><?php echo esc_html( $wp_stage_infos['entreprise'] ); ?></a>
						</li>
					<?php endif; ?>
					<?php if ( $wp_stage_infos['duree'] ) : ?>
						<li>
							<i class="bi bi-calendar-fill text-body-secondary me-1" aria-hidden="true"></i>
							<strong>Durée :</strong> <?php echo esc_html( $wp_stage_infos['duree'] ); ?>
						</li>
					<?php endif; ?>
				</ul>

				<div class="d-flex flex-wrap gap-3">
					<a class="btn btn-primary text-uppercase" href="<?php echo esc_url( wp_stage_page_url( 'a-propos' ) ); ?>">Découvrir mon parcours</a>
					<a class="btn btn-link link-body-emphasis link-underline-opacity-0 link-underline-opacity-100-hover text-uppercase"
						href="<?php echo esc_url( get_post_type_archive_link( 'projet' ) ); ?>">Voir le portfolio</a>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="col-10 col-md-9 mx-auto">
					<?php get_template_part( 'template-parts/svg/hero' ); ?>
				</div>
			</div>
		</div>
	</section>

	<section class="container py-5">
		<?php wp_stage_heading( 'Derniers journaux' ); ?>
		<?php
		get_template_part(
			'template-parts/gallery-carousel',
			null,
			[
				'id'    => 'journauxCarousel',
				'label' => 'Derniers journaux',
				'next'  => 'Journaux suivants',
				'card'  => 'template-parts/card-journal',
				'query' => new WP_Query(
					[
						'post_type'           => 'post',
						'posts_per_page'      => 9,
						'ignore_sticky_posts' => true,
					]
				),
			]
		);
		?>
		<div class="text-center mt-4">
			<a class="btn btn-light text-uppercase px-3" href="<?php echo esc_url( wp_stage_journal_url() ); ?>">Voir tous les journaux</a>
		</div>
	</section>

	<?php // Overlay visible au hover / focus (cf. assets/scss/_portfolio.scss du statique). ?>
	<section class="container py-5">
		<?php wp_stage_heading( 'Derniers portfolios' ); ?>
		<?php
		get_template_part(
			'template-parts/gallery-carousel',
			null,
			[
				'id'    => 'portfoliosCarousel',
				'label' => 'Derniers portfolios',
				'next'  => 'Portfolios suivants',
				'card'  => 'template-parts/card-projet',
				'query' => new WP_Query(
					[
						'post_type'      => 'projet',
						'posts_per_page' => 6,
					]
				),
			]
		);
		?>
		<div class="text-center mt-4">
			<a class="btn btn-light text-uppercase px-3" href="<?php echo esc_url( get_post_type_archive_link( 'projet' ) ); ?>">Voir tous les portfolios</a>
		</div>
	</section>
</main>
<?php
get_footer();
