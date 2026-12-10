<?php
/**
 * Étude de cas d'un projet du portfolio (← portfolio-projet.html).
 *
 * En-tête « cover » : image mise en avant en pleine largeur, titre + chapô (= extrait) + liens posés dessus.
 * Fiche (contexte, rôle, durée, outils) en bandeau sous l'en-tête ; « Contexte et objectifs » = contenu de l'éditeur classique
 * + champ objectifs ; fiche, démarche, résultats, galerie et bilan = champs ACF (groupe « Étude de cas »).
 * Chaque bloc ACF laissé vide est masqué.
 *
 * @package wp-stage
 */

get_header();
the_post();

$wp_stage_type  = wp_stage_first_term( 'type_projet' );
$wp_stage_facts = array_filter(
	[
		'Contexte' => wp_stage_field( 'contexte' ),
		'Rôle'     => wp_stage_field( 'role' ),
		'Durée'    => wp_stage_field( 'duree' ),
	]
);
$wp_stage_tools = wp_stage_list( wp_stage_field( 'outils' ) );
$wp_stage_goals = wp_stage_list( wp_stage_field( 'objectifs' ), false );

/**
 * Lit une série de groupes ACF numérotés (demarche_1…4) et garde ceux dont le champ $required est rempli.
 */
$wp_stage_series = function ( $prefix, $required ) {
	$items = [];
	for ( $i = 1; $i <= 4; $i++ ) {
		$item = wp_stage_field( "{$prefix}_{$i}" );
		if ( ! empty( $item[ $required ] ) ) {
			$items[] = $item;
		}
	}
	return $items;
};
$wp_stage_steps   = $wp_stage_series( 'demarche', 'titre' );
$wp_stage_results = $wp_stage_series( 'resultat', 'valeur' );
$wp_stage_gallery = array_filter( array_map( fn( $i ) => wp_stage_field( "galerie_{$i}" ), range( 1, 4 ) ) );

$wp_stage_others = new WP_Query(
	[
		'post_type'      => 'projet',
		'posts_per_page' => 3,
		'post__not_in'   => [ get_the_ID() ],
	]
);
?>
<main id="contenu">
	<article <?php post_class(); ?>>
		<?php // En-tête « cover » : image mise en avant en pleine largeur + dégradé + titre (styles : assets/css/theme.css). ?>
		<header class="cover position-relative d-flex align-items-end bg-dark text-body" data-bs-theme="dark">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full', [ 'class' => 'cover-img object-fit-cover', 'sizes' => '100vw', 'loading' => 'eager' ] ); ?>
			<?php endif; ?>
			<div class="cover-overlay" aria-hidden="true"></div>

			<div class="container position-relative pt-3 pb-5">
				<?php wp_stage_breadcrumb(); ?>
				<div class="col-lg-9 mt-5">
					<?php if ( $wp_stage_type ) : ?>
						<p class="small text-uppercase fw-semibold mb-2"><?php echo esc_html( $wp_stage_type->name ); ?></p>
					<?php endif; ?>
					<?php wp_stage_heading( get_the_title(), [ 'tag' => 'h1', 'class' => 'display-5 fw-bold text-uppercase mb-2', 'hr' => 'mb-4' ] ); ?>
					<?php if ( has_excerpt() ) : ?>
						<p class="lead mb-4"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>

					<div class="d-flex flex-wrap gap-3">
						<?php if ( wp_stage_field( 'lien_live' ) ) : ?>
							<a class="btn btn-primary text-uppercase" href="<?php echo esc_url( wp_stage_field( 'lien_live' ) ); ?>" target="_blank" rel="noopener">
								Voir en live <i class="bi bi-box-arrow-up-right ms-2" aria-hidden="true"></i><span class="visually-hidden"> (nouvel onglet)</span>
							</a>
						<?php endif; ?>
						<?php if ( wp_stage_field( 'lien_code' ) ) : ?>
							<a class="btn btn-outline-light text-uppercase" href="<?php echo esc_url( wp_stage_field( 'lien_code' ) ); ?>" target="_blank" rel="noopener">
								<i class="bi bi-github me-2" aria-hidden="true"></i>Code source<span class="visually-hidden"> (nouvel onglet)</span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</header>

		<?php if ( $wp_stage_facts || $wp_stage_tools ) : ?>
			<section class="container pt-5">
				<h2 class="visually-hidden">Fiche du projet</h2>
				<div class="bg-body-tertiary rounded-4 p-4">
					<dl class="row row-cols-2 row-cols-lg-4 g-4 small mb-0">
						<?php foreach ( $wp_stage_facts as $wp_stage_label => $wp_stage_value ) : ?>
							<div class="col">
								<dt class="text-uppercase text-body-secondary mb-1"><?php echo esc_html( $wp_stage_label ); ?></dt>
								<dd class="mb-0"><?php echo esc_html( $wp_stage_value ); ?></dd>
							</div>
						<?php endforeach; ?>
						<?php if ( $wp_stage_tools ) : ?>
							<div class="col">
								<dt class="text-uppercase text-body-secondary mb-1">Outils</dt>
								<dd class="d-flex flex-wrap gap-1 mb-0"><?php wp_stage_badges( $wp_stage_tools, false ); ?></dd>
							</div>
						<?php endif; ?>
					</dl>
				</div>
			</section>
		<?php endif; ?>

		<section class="container py-5">
			<div class="row g-4 g-lg-5">
				<div class="col-lg-6">
					<?php wp_stage_heading( 'Contexte et objectifs' ); ?>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
					<?php if ( $wp_stage_goals ) : ?>
						<ul class="list-unstyled">
							<?php foreach ( $wp_stage_goals as $wp_stage_goal ) : ?>
								<li class="mb-2"><i class="bi bi-check2-circle text-primary me-2" aria-hidden="true"></i><?php echo esc_html( $wp_stage_goal ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
				<?php if ( $wp_stage_steps ) : ?>
					<div class="col-lg-6">
						<?php wp_stage_heading( 'Démarche' ); ?>
						<ol class="list-group list-group-numbered shadow-sm">
							<?php foreach ( $wp_stage_steps as $wp_stage_step ) : ?>
								<li class="list-group-item py-3">
									<span class="fw-semibold"><?php echo esc_html( $wp_stage_step['titre'] ); ?></span>
									<p class="small text-body-secondary mb-0"><?php echo esc_html( $wp_stage_step['texte'] ); ?></p>
								</li>
							<?php endforeach; ?>
						</ol>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( $wp_stage_results ) : ?>
			<section class="container py-5">
				<?php wp_stage_heading( 'Résultats' ); ?>
				<div class="row row-cols-2 row-cols-lg-4 g-4">
					<?php foreach ( $wp_stage_results as $wp_stage_result ) : ?>
						<div class="col">
							<div class="card h-100 border-0 shadow-sm text-center py-3">
								<div class="card-body">
									<p class="display-6 fw-bold text-primary mb-0"><?php echo esc_html( $wp_stage_result['valeur'] ); ?></p>
									<p class="small text-uppercase text-body-secondary mb-0"><?php echo esc_html( $wp_stage_result['libelle'] ); ?></p>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $wp_stage_gallery ) : ?>
			<section class="container py-5">
				<?php wp_stage_heading( 'Galerie' ); ?>
				<div class="row row-cols-1 row-cols-sm-2 g-4">
					<?php foreach ( $wp_stage_gallery as $wp_stage_n => $wp_stage_image ) : ?>
						<div class="col">
							<?php wp_stage_image_or_placeholder( $wp_stage_image, 'Capture ' . ( $wp_stage_n + 1 ), 'ratio ratio-16x9 rounded-3', 'large' ); ?>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( wp_stage_field( 'appris' ) ) : ?>
			<section class="container py-5">
				<div class="bg-body-tertiary rounded-4 p-4 p-lg-5">
					<h2 class="h4 fw-bold text-uppercase">Ce que j’ai appris</h2>
					<p class="mb-0"><?php echo esc_html( wp_stage_field( 'appris' ) ); ?></p>
				</div>
			</section>
		<?php endif; ?>
	</article>

	<?php if ( $wp_stage_others->have_posts() ) : ?>
		<section class="container py-5">
			<?php wp_stage_heading( 'Autres projets' ); ?>
			<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
				<?php
				while ( $wp_stage_others->have_posts() ) :
					$wp_stage_others->the_post();
					?>
					<div class="col">
						<?php get_template_part( 'template-parts/card-projet' ); ?>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<div class="text-center mt-4">
				<a class="btn btn-light text-uppercase px-3" href="<?php echo esc_url( get_post_type_archive_link( 'projet' ) ); ?>">Voir tous les portfolios</a>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
