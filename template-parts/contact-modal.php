<?php
/**
 * Modale de contact, ouverte par tous les boutons [data-bs-target="#contactModal"].
 *
 * Le formulaire est posté sur admin-post.php (traitement : inc/contact.php). La validation reste celle de
 * Bootstrap côté navigateur ; au retour, main.js rouvre la modale sur #contactSuccess ou #contactError.
 *
 * @package wp-stage
 */

?>
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
		<div class="modal-content">
			<div class="modal-header">
				<h2 class="modal-title fs-5 fw-bold text-uppercase" id="contactModalLabel">
					<i class="bi bi-send-fill text-primary me-2" aria-hidden="true"></i>Me contacter
				</h2>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
			</div>
			<div class="modal-body">
				<form id="contactForm" class="needs-validation" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
					<input type="hidden" name="action" value="wp_stage_contact">
					<?php wp_nonce_field( 'wp_stage_contact', 'wp_stage_contact_nonce' ); ?>

					<?php // Champ piège pour les robots : masqué aux humains et aux lecteurs d'écran. ?>
					<div class="d-none" aria-hidden="true">
						<label for="contactWebsite">Site web</label>
						<input type="text" id="contactWebsite" name="site_web" tabindex="-1" autocomplete="off">
					</div>

					<p class="text-body-secondary small mb-4">
						Une question sur le stage, un projet ou une proposition d’alternance ? Je vous réponds sous 48 h.
						Les champs marqués d’un <span class="text-danger">*</span> sont obligatoires.
					</p>
					<div class="row g-3">
						<div class="col-md-6">
							<label for="contactName" class="form-label">Nom et prénom <span class="text-danger">*</span></label>
							<input type="text" class="form-control" id="contactName" name="name" autocomplete="name" required>
							<div class="invalid-feedback">Indiquez votre nom.</div>
						</div>
						<div class="col-md-6">
							<label for="contactEmail" class="form-label">Adresse e-mail <span class="text-danger">*</span></label>
							<input type="email" class="form-control" id="contactEmail" name="email" autocomplete="email" required>
							<div class="invalid-feedback">Indiquez une adresse e-mail valide.</div>
						</div>
						<div class="col-md-6">
							<label for="contactCompany" class="form-label">Entreprise / école</label>
							<input type="text" class="form-control" id="contactCompany" name="company" autocomplete="organization">
						</div>
						<div class="col-md-6">
							<label for="contactSubject" class="form-label">Objet <span class="text-danger">*</span></label>
							<select class="form-select" id="contactSubject" name="subject" required>
								<option value="" selected disabled>Choisir…</option>
								<?php foreach ( wp_stage_contact_subjects() as $wp_stage_subject ) : ?>
									<option value="<?php echo esc_attr( $wp_stage_subject ); ?>"><?php echo esc_html( $wp_stage_subject ); ?></option>
								<?php endforeach; ?>
							</select>
							<div class="invalid-feedback">Choisissez un objet.</div>
						</div>
						<div class="col-12">
							<label for="contactMessage" class="form-label">Message <span class="text-danger">*</span></label>
							<textarea class="form-control" id="contactMessage" name="message" rows="5" minlength="20"
								aria-describedby="contactMessageHelp" required></textarea>
							<div id="contactMessageHelp" class="form-text">20 caractères minimum.</div>
							<div class="invalid-feedback">Votre message doit contenir au moins 20 caractères.</div>
						</div>
						<div class="col-12">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" id="contactConsent" name="consent" value="1" required>
								<label class="form-check-label small" for="contactConsent">
									J’accepte que mes données soient utilisées uniquement pour répondre à ma demande
									(<a href="<?php echo esc_url( wp_stage_page_url( 'mentions-legales' ) . '#donnees' ); ?>">en savoir plus</a>). <span class="text-danger">*</span>
								</label>
								<div class="invalid-feedback">Votre accord est nécessaire pour envoyer le message.</div>
							</div>
						</div>
					</div>
				</form>
				<div id="contactSuccess" class="alert alert-success d-flex gap-3 align-items-start d-none mb-0" role="status" tabindex="-1">
					<i class="bi bi-check-circle-fill fs-4 lh-1" aria-hidden="true"></i>
					<div>
						<p class="fw-semibold mb-1">Message envoyé, merci !</p>
						<p class="small mb-0">Je vous réponds dans les meilleurs délais à l’adresse indiquée.</p>
					</div>
				</div>
				<div id="contactError" class="alert alert-danger d-flex gap-3 align-items-start d-none mb-0" role="alert" tabindex="-1">
					<i class="bi bi-exclamation-triangle-fill fs-4 lh-1" aria-hidden="true"></i>
					<div>
						<p class="fw-semibold mb-1">Le message n’a pas pu être envoyé.</p>
						<p class="small mb-0">Vérifiez les champs puis réessayez dans quelques instants.</p>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light text-uppercase" data-bs-dismiss="modal">Fermer</button>
				<button type="submit" form="contactForm" class="btn btn-primary text-uppercase">
					<i class="bi bi-send-fill me-2" aria-hidden="true"></i>Envoyer
				</button>
			</div>
		</div>
	</div>
</div>
