<?php
/**
 * En-tête commun à toutes les pages : <head>, logo, menu principal et bouton Contact.
 * Correspond au bloc HEADER des pages statiques (index.html… lignes <!doctype> à </header>).
 *
 * @package wp-stage
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#FFFFFF">
	<link rel="icon" href="<?php echo esc_url( get_theme_file_uri( 'assets/favicon/favicon.ico' ) ); ?>" sizes="32x32">
	<?php // id="favicon" : main.js bascule vers favicon_light.svg quand le navigateur est en thème sombre. ?>
	<link rel="icon" href="<?php echo esc_url( get_theme_file_uri( 'assets/favicon/favicon.svg' ) ); ?>" type="image/svg+xml" id="favicon">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<a class="visually-hidden-focusable btn btn-primary position-absolute top-0 start-0 m-2 z-3" href="#contenu">Aller au contenu</a>

	<header class="sticky-top">
		<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm py-3" aria-label="Navigation principale">
			<div class="container">
				<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( 'Stage Elisa B. 2026 — accueil' ); ?>">
					<?php get_template_part( 'template-parts/svg/logo' ); ?>
				</a>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
					aria-controls="mainNav" aria-expanded="false" aria-label="Ouvrir le menu">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="mainNav">
					<?php
					// Apparence > Menus, emplacement « Menu principal ». Deux niveaux : un élément avec des sous-éléments
					// devient un dropdown Bootstrap (WP_Bootstrap_Navwalker). Padding et état actif : inc/menus.php.
					wp_nav_menu(
						[
							'theme_location' => 'principal',
							'container'      => false,
							'menu_class'     => 'navbar-nav nav-underline text-uppercase mx-auto my-3 my-lg-0',
							'depth'          => 2,
							'walker'         => new WP_Bootstrap_Navwalker(),
							'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
						]
					);
					?>
					<button id="header-contact-btn" class="btn btn-primary text-uppercase" type="button" data-bs-toggle="modal"
						data-bs-target="#contactModal">
						<i class="bi bi-send-fill me-2" aria-hidden="true"></i>Contact
					</button>
				</div>
			</div>
		</nav>
	</header>
