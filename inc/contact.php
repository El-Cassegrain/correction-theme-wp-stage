<?php
/**
 * Formulaire de la modale de contact (template-parts/contact-modal.php) : remplace l'envoi simulé du statique.
 *
 * Le formulaire est posté sur admin-post.php avec action=wp_stage_contact. Le traitement vérifie le nonce,
 * ignore les robots (champ piège « site_web » rempli), nettoie et valide les champs, envoie le message à
 * l'adresse e-mail d'administration (Réglages > Général) puis revient sur la page d'origine avec
 * ?contact=envoye ou ?contact=erreur, que assets/js/main.js lit pour rouvrir la modale sur le bon message.
 *
 * En local : les e-mails arrivent dans Mailpit (Local > onglet du site > Tools > Mailpit).
 *
 * @package wp-stage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Objets proposés dans la liste déroulante (la valeur envoyée doit en faire partie).
 *
 * @return string[]
 */
function wp_stage_contact_subjects() {
	return [
		'Question sur le stage',
		'Proposition d’alternance ou d’emploi',
		'Retour sur un projet du portfolio',
		'Autre demande',
	];
}

/**
 * Traite l'envoi du formulaire de contact, pour les visiteurs connectés ou non.
 */
function wp_stage_handle_contact() {
	check_admin_referer( 'wp_stage_contact', 'wp_stage_contact_nonce' );

	$back = wp_get_referer() ?: home_url( '/' );
	$back = remove_query_arg( 'contact', $back );

	// Champ piège invisible : un humain le laisse vide. On fait comme si tout s'était bien passé.
	if ( ! empty( $_POST['site_web'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'envoye', $back ) );
		exit;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$company = sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$consent = ! empty( $_POST['consent'] );

	$valid = $name && is_email( $email ) && $consent
		&& in_array( $subject, wp_stage_contact_subjects(), true )
		&& mb_strlen( $message ) >= 20;

	$sent = false;
	if ( $valid ) {
		$body = sprintf(
			"Nom : %s\nE-mail : %s\nEntreprise / école : %s\nObjet : %s\n\n%s\n",
			$name,
			$email,
			$company ?: '—',
			$subject,
			$message
		);
		$sent = wp_mail(
			get_option( 'admin_email' ),
			sprintf( '[%s] %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $subject ),
			$body,
			[ sprintf( 'Reply-To: %s <%s>', $name, $email ) ]
		);
	}

	wp_safe_redirect( add_query_arg( 'contact', $sent ? 'envoye' : 'erreur', $back ) );
	exit;
}
add_action( 'admin_post_nopriv_wp_stage_contact', 'wp_stage_handle_contact' );
add_action( 'admin_post_wp_stage_contact', 'wp_stage_handle_contact' );
