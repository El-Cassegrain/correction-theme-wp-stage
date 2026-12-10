<?php
/**
 * Page introuvable (← 404.html).
 *
 * @package wp-stage
 */

get_header();
?>
<main id="contenu">
	<section class="container py-5 text-center">
		<p class="display-1 fw-bold text-primary mb-0">404</p>
		<?php wp_stage_heading( 'Page introuvable', [ 'tag' => 'h1', 'class' => 'h3 fw-bold text-uppercase mb-2', 'hr' => 'mx-auto mb-4' ] ); ?>
		<p class="col-lg-6 mx-auto mb-5">
			La page demandée n’existe pas ou a été déplacée. Vous pouvez revenir à l’accueil ou parcourir le journal de bord.
		</p>
		<div class="d-flex flex-wrap justify-content-center gap-3">
			<a class="btn btn-primary text-uppercase" href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="bi bi-house-fill me-2" aria-hidden="true"></i>Accueil</a>
			<a class="btn btn-light text-uppercase" href="<?php echo esc_url( wp_stage_journal_url() ); ?>">Journal de bord</a>
			<a class="btn btn-light text-uppercase" href="<?php echo esc_url( wp_stage_page_url( 'plan-du-site' ) ); ?>">Plan du site</a>
		</div>
	</section>
</main>
<?php
get_footer();
