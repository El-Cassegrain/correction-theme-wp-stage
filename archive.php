<?php
/**
 * Archives des articles (catégorie, date, auteur) : même mise en page que le journal de bord,
 * le filtre de la catégorie affichée étant actif.
 *
 * @package wp-stage
 */

get_header();
get_template_part( 'template-parts/journal-list' );
get_footer();
