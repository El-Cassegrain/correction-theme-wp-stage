<?php
/**
 * Template de secours, obligatoire dans tout thème : utilisé quand aucun template plus précis n'existe
 * (résultats de recherche, par exemple). Affiche la liste au format du journal de bord.
 *
 * @package wp-stage
 */

get_header();
get_template_part( 'template-parts/journal-list' );
get_footer();
