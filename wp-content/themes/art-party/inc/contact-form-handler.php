<?php
/**
 * Contact Form REST API Handler
 *
 * Registers a REST API endpoint to handle contact form submissions.
 *
 * @package Art_Party
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the REST API route for the contact form.
 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'art-party/v1',
			'/inquiry',
			array(
				'methods'             => 'POST',
				'callback'            => 'art_party_handle_inquiry',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/**
 * Handle the contact form submission.
 *
 * @param WP_REST_Request $request The request object.
 * @return WP_REST_Response
 */
function art_party_handle_inquiry( $request ) {
	// Verify nonce.
	$nonce = $request->get_param( 'contact_nonce' );
	if ( ! wp_verify_nonce( $nonce, 'art_party_contact_form' ) ) {
		return new WP_REST_Response(
			array(
				'success' => false,
				'message' => __( 'Security check failed. Please refresh the page and try again.', 'art-party' ),
			),
			403
		);
	}

	// Check honeypot.
	$honeypot = $request->get_param( 'website' );
	if ( ! empty( $honeypot ) ) {
		// Silent success to not reveal spam detection.
		return new WP_REST_Response(
			array(
				'success' => true,
				'message' => __( 'Thank you for your message!', 'art-party' ),
			),
			200
		);
	}

	// Sanitize inputs.
	$name    = sanitize_text_field( $request->get_param( 'name' ) );
	$email   = sanitize_email( $request->get_param( 'email' ) );
	$phone   = sanitize_text_field( $request->get_param( 'phone' ) );
	$message = sanitize_textarea_field( $request->get_param( 'message' ) );

	// Validate required fields.
	if ( empty( $name ) ) {
		return new WP_REST_Response(
			array(
				'success' => false,
				'message' => __( 'Please provide your name.', 'art-party' ),
			),
			400
		);
	}

	if ( empty( $email ) || ! is_email( $email ) ) {
		return new WP_REST_Response(
			array(
				'success' => false,
				'message' => __( 'Please provide a valid email address.', 'art-party' ),
			),
			400
		);
	}

	if ( empty( $message ) ) {
		return new WP_REST_Response(
			array(
				'success' => false,
				'message' => __( 'Please include a message.', 'art-party' ),
			),
			400
		);
	}

	// Save inquiry as a custom post type.
	$inquiry_id = wp_insert_post(
		array(
			'post_type'   => 'art_party_inquiry',
			'post_title'  => $name,
			'post_status' => 'publish',
		)
	);

	if ( ! is_wp_error( $inquiry_id ) && $inquiry_id ) {
		update_post_meta( $inquiry_id, '_inquiry_email', $email );
		update_post_meta( $inquiry_id, '_inquiry_phone', $phone );
		update_post_meta( $inquiry_id, '_inquiry_message', $message );
	}

	// Get notification email — fall back to admin email.
	$notification_email = get_option( 'admin_email' );

	// Build email.
	$site_name = get_bloginfo( 'name' );
	$subject   = sprintf(
		/* translators: %s: site name */
		__( 'New Inquiry from %s', 'art-party' ),
		$site_name
	);

	$body  = "New contact form submission:\n\n";
	$body .= "Name: {$name}\n";
	$body .= "Email: {$email}\n";
	if ( ! empty( $phone ) ) {
		$body .= "Phone: {$phone}\n";
	}
	$body .= "\nMessage:\n{$message}\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		"Reply-To: {$name} <{$email}>",
	);

	wp_mail( $notification_email, $subject, $body, $headers );

	// Success.
	if ( ! is_wp_error( $inquiry_id ) && $inquiry_id ) {
		return new WP_REST_Response(
			array(
				'success' => true,
				'message' => __( 'Thank you for your message! We\'ll be in touch soon.', 'art-party' ),
			),
			200
		);
	}

	return new WP_REST_Response(
		array(
			'success' => false,
			'message' => __( 'There was an error saving your message. Please try again or contact us directly.', 'art-party' ),
		),
		500
	);
}
