<?php
/**
 * Page générique (← credits.html, mentions-legales.html) : fil d'Ariane, titre, puis le contenu de l'éditeur classique.
 *
 * Le contenu peut reprendre le balisage Bootstrap de la maquette (onglet « Texte » de l'éditeur) :
 * sections <section class="py-5">, cartes, tableaux .table, etc.
 *
 * @package wp-stage
 */

get_header();
the_post();
?>
<main id="contenu">
	<article <?php post_class( 'container pt-3 pb-5' ); ?>>
		<?php wp_stage_breadcrumb(); ?>
		<?php wp_stage_heading( get_the_title(), [ 'tag' => 'h1', 'class' => 'fw-bold text-uppercase mb-2' ] ); ?>
		<div class="entry-content">
			<?php the_content(); ?>
		</div>
	</article>
</main>
<?php
get_footer();
