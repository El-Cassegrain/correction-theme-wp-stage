<?php
/**
 * Pied de page commun : bord en V, logo, menu du footer (administrable), copyright, puis la modale de contact et wp_footer().
 * Correspond aux blocs FOOTER et MODALE CONTACT des pages statiques.
 *
 * @package wp-stage
 */

?>
	<footer class="site-footer position-relative bg-dark text-white mt-5">
		<?php // Bord supérieur en V : triangle couleur de fond de page posé sur le footer sombre. ?>
		<svg class="d-block w-100" viewBox="0 2 1440 118" height="120" preserveAspectRatio="none" aria-hidden="true">
			<polygon points="0,0 1440,0 720,120" fill="var(--bs-body-bg)" />
		</svg>
		<a class="footer-logo position-absolute start-50 d-flex align-items-center justify-content-center rounded-circle bg-body shadow"
			href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Stage Elisa B. 2026 — retour à l’accueil">
			<?php get_template_part( 'template-parts/svg/logo-icon' ); ?>
		</a>
		<div class="text-center pt-5 mt-4 pb-5">
			<div class="container">
				<p class="fs-4 text-uppercase mb-2">Merci pour votre visite</p>
				<?php
				// Apparence > Menus, emplacement « Menu du footer » : un seul niveau, chaque lien suivi d'une puce.
				// Le bouton Contact (ouvre la modale) est ajouté en fin de liste. Classes des liens : inc/menus.php.
				$wp_stage_contact = '<li class="list-inline-item"><button class="btn btn-link link-light link-offset-2 small p-0 align-baseline" type="button" data-bs-toggle="modal" data-bs-target="#contactModal">Contact</button></li>';
				wp_nav_menu(
					[
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'list-inline small mb-3',
						'depth'          => 1,
						'after'          => '<span class="ms-2" aria-hidden="true">•</span>',
						'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s' . $wp_stage_contact . '</ul>',
						'fallback_cb'    => false,
					]
				);
				?>
				<p class="small text-white-50 mb-0">© Copyright <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
			</div>
		</div>
	</footer>

	<?php get_template_part( 'template-parts/contact-modal' ); ?>

	<?php wp_footer(); // Charge bootstrap.bundle.min.js et main.js (inc/setup.php). ?>
</body>

</html>
