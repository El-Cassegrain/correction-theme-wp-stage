<?php
/**
 * Template Name: À propos
 *
 * Page À propos (← a-propos.html). Présentation de l'étudiante = contenu de l'éditeur classique,
 * portrait = image mise en avant ; entreprise, missions, déroulé, compétences et appel à l'action = champs ACF
 * (groupe « À propos », affiché quand ce modèle est choisi dans Attributs de la page > Modèle).
 *
 * @package wp-stage
 */

get_header();
the_post();

$wp_stage_infos = [
	'geo-alt-fill' => wp_stage_field( 'entreprise_lieu' ),
	'people-fill'  => wp_stage_field( 'entreprise_clients' ),
	'tools'        => wp_stage_field( 'entreprise_outils' ),
];
$wp_stage_weeks = wp_stage_list( wp_stage_field( 'deroule' ), false ); // Une ligne par semaine (les virgules restent dans le texte).
?>
<main id="contenu">
	<section class="container pt-3 pb-5" id="etudiant">
		<?php wp_stage_breadcrumb(); ?>
		<div class="row align-items-center g-5">
			<div class="col-lg-7 order-2 order-lg-1">
				<?php wp_stage_heading( get_the_title(), [ 'tag' => 'h1', 'class' => 'fw-bold text-uppercase mb-2' ] ); ?>
				<div class="entry-content mb-4">
					<?php the_content(); ?>
				</div>
				<div class="d-flex flex-wrap gap-3">
					<?php wp_stage_contact_button(); ?>
					<a class="btn btn-link link-body-emphasis link-underline-opacity-0 link-underline-opacity-100-hover text-uppercase" href="<?php echo esc_url( wp_stage_journal_url() ); ?>">Lire le journal</a>
				</div>
			</div>
			<div class="col-lg-5 order-1 order-lg-2">
				<div class="col-8 col-md-6 col-lg-10 mx-auto">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="ratio ratio-1x1 rounded-circle overflow-hidden">
							<?php the_post_thumbnail( 'medium_large', [ 'class' => 'object-fit-cover' ] ); ?>
						</div>
					<?php else : ?>
						<?php wp_stage_placeholder( 'Portrait', 'ratio ratio-1x1 rounded-circle' ); ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php if ( wp_stage_field( 'entreprise_nom' ) ) : ?>
		<section class="container py-5" id="entreprise">
			<?php wp_stage_heading( 'L’entreprise d’accueil' ); ?>
			<div class="card border-0 shadow-sm overflow-hidden">
				<div class="row g-0 align-items-center">
					<div class="col-md-4">
						<?php wp_stage_image_or_placeholder( wp_stage_field( 'entreprise_image' ), 'Entreprise', 'ratio ratio-4x3 rounded-0' ); ?>
					</div>
					<div class="col-md-8">
						<div class="card-body p-4 p-lg-5">
							<h3 class="h5 fw-semibold text-uppercase mb-1"><?php echo esc_html( wp_stage_field( 'entreprise_nom' ) ); ?></h3>
							<p class="small text-primary text-uppercase mb-3"><?php echo esc_html( wp_stage_field( 'entreprise_metier' ) ); ?></p>
							<p><?php echo esc_html( wp_stage_field( 'entreprise_description' ) ); ?></p>
							<ul class="list-unstyled small mb-0">
								<?php foreach ( array_filter( $wp_stage_infos ) as $wp_stage_icon => $wp_stage_info ) : ?>
									<li class="mb-2"><i class="bi bi-<?php echo esc_attr( $wp_stage_icon ); ?> text-body-secondary me-2" aria-hidden="true"></i><?php echo esc_html( $wp_stage_info ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="container py-5">
		<?php wp_stage_heading( 'Mes missions' ); ?>
		<div class="row row-cols-1 row-cols-md-3 g-4">
			<?php
			for ( $wp_stage_i = 1; $wp_stage_i <= 3; $wp_stage_i++ ) :
				$wp_stage_mission = wp_stage_field( "mission_{$wp_stage_i}" );
				if ( empty( $wp_stage_mission['titre'] ) ) {
					continue;
				}
				?>
				<div class="col">
					<div class="card h-100 border-0 shadow-sm text-center p-3">
						<div class="card-body">
							<span class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle p-3 mb-3">
								<i class="bi bi-<?php echo esc_attr( $wp_stage_mission['icone'] ?: 'star' ); ?> fs-3 lh-1" aria-hidden="true"></i>
							</span>
							<h3 class="h6 fw-semibold text-uppercase"><?php echo esc_html( $wp_stage_mission['titre'] ); ?></h3>
							<p class="small text-body-secondary mb-0"><?php echo esc_html( $wp_stage_mission['texte'] ); ?></p>
						</div>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</section>

	<section class="container py-5">
		<div class="row g-5">
			<div class="col-lg-6">
				<?php wp_stage_heading( 'Déroulé du stage' ); ?>
				<ol class="list-group list-group-numbered shadow-sm">
					<?php foreach ( $wp_stage_weeks as $wp_stage_n => $wp_stage_week ) : ?>
						<li class="list-group-item d-flex justify-content-between align-items-start gap-3 py-3">
							<div class="ms-2 me-auto">
								<div class="fw-semibold text-uppercase small">Semaine <?php echo esc_html( $wp_stage_n + 1 ); ?></div>
								<?php echo esc_html( $wp_stage_week ); ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
			<div class="col-lg-6">
				<?php wp_stage_heading( 'Compétences' ); ?>
				<div class="row row-cols-1 row-cols-sm-2 g-4">
					<?php
					for ( $wp_stage_i = 1; $wp_stage_i <= 4; $wp_stage_i++ ) :
						$wp_stage_skill = wp_stage_field( "competence_{$wp_stage_i}" );
						if ( empty( $wp_stage_skill['titre'] ) ) {
							continue;
						}
						?>
						<div class="col">
							<div class="card h-100 border-0 shadow-sm">
								<div class="card-body">
									<h3 class="h6 fw-semibold text-uppercase mb-3"><i class="bi bi-<?php echo esc_attr( $wp_stage_skill['icone'] ?: 'check2-circle' ); ?> text-primary me-2" aria-hidden="true"></i><?php echo esc_html( $wp_stage_skill['titre'] ); ?></h3>
									<ul class="list-inline mb-0">
										<?php wp_stage_badges( wp_stage_list( $wp_stage_skill['liste'] ) ); ?>
									</ul>
								</div>
							</div>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</div>
	</section>

	<?php if ( wp_stage_field( 'cta_titre' ) ) : ?>
		<section class="container py-5">
			<div class="bg-primary-subtle rounded-4 p-4 p-lg-5 text-center">
				<h2 class="h3 fw-bold text-uppercase"><?php echo esc_html( wp_stage_field( 'cta_titre' ) ); ?></h2>
				<p class="col-lg-8 mx-auto mb-4"><?php echo esc_html( wp_stage_field( 'cta_texte' ) ); ?></p>
				<?php wp_stage_contact_button( 'Me contacter', 'btn btn-primary btn-lg text-uppercase' ); ?>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
