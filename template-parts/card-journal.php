<?php
/**
 * Carte d'un article du journal (accueil, journal de bord, catégories). À appeler dans la boucle.
 *
 * Arguments (get_template_part( 'template-parts/card-journal', null, [ … ] )) :
 *  - heading : balise du titre, h2 sur la page du journal, h3 sous le titre de section de l'accueil.
 *
 * @package wp-stage
 */

$wp_stage_heading  = tag_escape( $args['heading'] ?? 'h2' );
$wp_stage_category = wp_stage_first_term( 'category' );
?>
<article <?php post_class( 'card h-100 border-0 shadow-sm' ); ?>>
	<div class="ratio ratio-21x9 bg-secondary-subtle rounded-top overflow-hidden">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'wp-stage-journal',
				[
					'class'   => 'object-fit-cover rounded-top',
					'sizes'   => '(min-width: 992px) 33vw, (min-width: 768px) 50vw, 100vw',
					'alt'     => '',
					'loading' => 'lazy',
				]
			);
		}
		?>
	</div>
	<div class="card-body">
		<<?php echo $wp_stage_heading; // phpcs:ignore WordPress.Security.EscapeOutput -- tag_escape(). ?> class="card-title h6 fw-semibold text-uppercase mb-1"><?php the_title(); ?></<?php echo $wp_stage_heading; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<?php if ( $wp_stage_category ) : ?>
			<p class="small text-primary text-uppercase mb-3"><?php echo esc_html( $wp_stage_category->name ); ?></p>
		<?php endif; ?>
		<p class="card-text small"><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
	<div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center pb-3">
		<small class="text-body-secondary"><i class="bi bi-calendar-fill me-1" aria-hidden="true"></i><?php echo wp_stage_date(); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans la fonction. ?></small>
		<a class="link-primary link-offset-1 stretched-link" href="<?php the_permalink(); ?>">Lire la suite
			<i class="bi bi-arrow-right" aria-hidden="true"></i><span class="visually-hidden"> : <?php the_title(); ?></span></a>
	</div>
</article>
