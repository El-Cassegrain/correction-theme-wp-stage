<?php
/**
 * Plan du site (← plan-du-site.html), généré automatiquement : pages publiées, articles du journal et projets.
 * Template choisi par WordPress pour la page dont le slug est « plan-du-site ».
 *
 * @package wp-stage
 */

get_header();
the_post();

$wp_stage_columns = [
	[
		'title' => 'Pages',
		'icon'  => 'signpost-2-fill',
		'posts' => get_pages( [ 'sort_column' => 'menu_order,post_title' ] ),
	],
	[
		'title' => get_the_title( (int) get_option( 'page_for_posts' ) ) ?: 'Journal de bord',
		'icon'  => 'journal-text',
		'posts' => get_posts( [ 'posts_per_page' => -1 ] ),
	],
	[
		'title' => 'Portfolio',
		'icon'  => 'grid-fill',
		'posts' => get_posts( [ 'post_type' => 'projet', 'posts_per_page' => -1 ] ),
	],
];
?>
<main id="contenu">
	<section class="container pt-3 pb-5">
		<?php wp_stage_breadcrumb(); ?>
		<?php wp_stage_heading( get_the_title(), [ 'tag' => 'h1', 'class' => 'fw-bold text-uppercase mb-2' ] ); ?>
		<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
			<?php foreach ( $wp_stage_columns as $wp_stage_column ) : ?>
				<div class="col">
					<div class="card h-100 border-0 shadow-sm">
						<div class="card-body">
							<h2 class="h6 fw-semibold text-uppercase mb-3"><i class="bi bi-<?php echo esc_attr( $wp_stage_column['icon'] ); ?> text-primary me-2" aria-hidden="true"></i><?php echo esc_html( $wp_stage_column['title'] ); ?></h2>
							<ul class="small mb-0">
								<?php foreach ( $wp_stage_column['posts'] as $wp_stage_item ) : ?>
									<li><a class="link-body-emphasis link-offset-1" href="<?php echo esc_url( get_permalink( $wp_stage_item ) ); ?>"><?php echo esc_html( get_the_title( $wp_stage_item ) ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
</main>
<?php
get_footer();
