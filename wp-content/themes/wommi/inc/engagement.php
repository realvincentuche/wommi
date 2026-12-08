<?php
/** Public engagement forms for prayer, partnership, and ministry invitations. */
defined( 'ABSPATH' ) || exit;

function wommi_engagement_form_config( $slug ) {
	if ( ! is_string( $slug ) ) {
		return null;
	}
	$forms = array(
		'prayer-request' => array(
			'label'   => 'Prayer request',
			'subject' => 'Prayer request',
			'fields'  => array(
				'name'    => array( 'label' => 'Full name', 'type' => 'text', 'autocomplete' => 'name', 'required' => true, 'maxlength' => 120 ),
				'email'   => array( 'label' => 'Email address', 'type' => 'email', 'autocomplete' => 'email', 'required' => true, 'maxlength' => 254 ),
				'phone'   => array( 'label' => 'Phone number (optional)', 'type' => 'tel', 'autocomplete' => 'tel', 'required' => false, 'maxlength' => 40 ),
				'request' => array( 'label' => 'Prayer request', 'type' => 'textarea', 'required' => true, 'maxlength' => 3000, 'rows' => 5, 'help' => 'Share your prayer request, or write Please call me if you would like a prayer minister to call.' ),
			),
			'required' => array( 'name', 'email', 'request' ),
		),
		'partner' => array(
			'label'   => 'Partnership inquiry',
			'subject' => 'Partner with us inquiry',
			'fields'  => array(
				'name'  => array( 'label' => 'Full name', 'type' => 'text', 'autocomplete' => 'name', 'required' => true, 'maxlength' => 120 ),
				'email' => array( 'label' => 'Email address', 'type' => 'email', 'autocomplete' => 'email', 'required' => true, 'maxlength' => 254 ),
				'phone' => array( 'label' => 'Phone number (optional)', 'type' => 'tel', 'autocomplete' => 'tel', 'required' => false, 'maxlength' => 40 ),
			),
			'required' => array( 'name', 'email' ),
		),
		'invite' => array(
			'label'   => 'Ministry engagement inquiry',
			'subject' => 'Ministry engagement inquiry',
			'fields'  => array(
				'name'          => array( 'label' => 'Full name', 'type' => 'text', 'autocomplete' => 'name', 'required' => true, 'maxlength' => 120 ),
				'email'         => array( 'label' => 'Email address', 'type' => 'email', 'autocomplete' => 'email', 'required' => true, 'maxlength' => 254 ),
				'ministry_name' => array( 'label' => 'Church or ministry name', 'type' => 'text', 'required' => true, 'maxlength' => 160 ),
				'address'       => array( 'label' => 'Church or ministry address (optional)', 'type' => 'text', 'autocomplete' => 'street-address', 'required' => false, 'maxlength' => 240 ),
				'phone'         => array( 'label' => 'Phone number (optional)', 'type' => 'tel', 'autocomplete' => 'tel', 'required' => false, 'maxlength' => 40 ),
				'desired_dates' => array( 'label' => 'Desired engagement dates', 'type' => 'textarea', 'required' => true, 'maxlength' => 1000, 'rows' => 3, 'help' => 'Share your preferred date or dates and any timing details.' ),
			),
			'required' => array( 'name', 'email', 'ministry_name', 'desired_dates' ),
		),
	);

	return $forms[ $slug ] ?? null;
}

function wommi_handle_engagement_form() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
	check_admin_referer( 'wommi_engagement_form', 'wommi_engagement_nonce' );

	$slug_value = wp_unslash( $_POST['engagement_type'] ?? '' );
	$slug       = is_string( $slug_value ) ? sanitize_key( $slug_value ) : '';
	$config     = wommi_engagement_form_config( $slug );
	if ( ! $config ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	$fields = array();
	foreach ( $config['fields'] as $key => $field ) {
		$value        = wp_unslash( $_POST[ $key ] ?? '' );
		$value        = is_string( $value ) ? $value : '';
		$fields[ $key ]  = 'textarea' === $field['type'] ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
	}
	$email = sanitize_email( $fields['email'] ?? '' );
	if ( isset( $fields['email'] ) ) {
		$fields['email'] = $email;
	}

	$honeypot_value = wp_unslash( $_POST['website'] ?? '' );
	$honeypot       = is_string( $honeypot_value ) ? sanitize_text_field( $honeypot_value ) : '';
	$valid          = '' === $honeypot;
	foreach ( $config['fields'] as $key => $field ) {
		if ( strlen( $fields[ $key ] ) > $field['maxlength'] ) {
			$valid = false;
		}
	}
	foreach ( $config['required'] as $required_field ) {
		if ( empty( $fields[ $required_field ] ) ) {
			$valid = false;
		}
	}
	$valid = $valid && is_email( $email );

	$status = 'invalid';
	if ( '' !== $honeypot ) {
		// Silently accept spam-bot submissions without sending or storing them.
		$status = 'sent';
	} elseif ( $valid ) {
		$lines = array( 'Website form: ' . $config['label'] );
		foreach ( $config['fields'] as $key => $field ) {
			if ( '' !== $fields[ $key ] ) {
				$lines[] = $field['label'] . ':';
				$lines[] = $fields[ $key ];
			}
		}
		$headers = array(
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . $email,
		);
		$status = wp_mail( 'info@wommi.org', 'Website: ' . $config['subject'], implode( "\n", $lines ), $headers ) ? 'sent' : 'error';
	}

	wp_safe_redirect( add_query_arg( 'engagement_status', $status, wommi_page_url( $slug ) ) );
	exit;
}
add_action( 'admin_post_wommi_engagement_form', 'wommi_handle_engagement_form' );
add_action( 'admin_post_nopriv_wommi_engagement_form', 'wommi_handle_engagement_form' );
