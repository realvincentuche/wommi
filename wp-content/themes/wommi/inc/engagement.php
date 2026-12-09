<?php
/** Public contact and engagement forms for church visitors. */
defined( 'ABSPATH' ) || exit;

function wommi_engagement_form_config( $slug ) {
	if ( ! is_string( $slug ) ) {
		return null;
	}
	$forms = array(
		'prayer-request' => array(
			'label'   => 'Prayer request',
			'subject' => 'Prayer request',
			'card_title' => 'Share your prayer request',
			'form_intro' => 'Share a request below. If you would like a call, write Please call me in your message.',
			'fields'  => array(
				'name'    => array( 'label' => 'Full name', 'type' => 'text', 'autocomplete' => 'name', 'required' => true, 'maxlength' => 120 ),
				'email'   => array( 'label' => 'Email address', 'type' => 'email', 'autocomplete' => 'email', 'required' => true, 'maxlength' => 254 ),
				'phone'   => array( 'label' => 'Phone number (optional)', 'type' => 'tel', 'autocomplete' => 'tel', 'required' => false, 'maxlength' => 40 ),
				'request' => array( 'label' => 'Prayer request', 'type' => 'textarea', 'required' => true, 'maxlength' => 3000, 'rows' => 5 ),
			),
			'required' => array( 'name', 'email', 'request' ),
		),
		'partner' => array(
			'label'   => 'Partnership inquiry',
			'subject' => 'Partner with us inquiry',
			'card_title' => 'Become a Partner',
			'form_intro' => 'Leave your name and preferred contact details; our team will follow up about partnering.',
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
			'card_title' => 'Tell us about your engagement',
			'form_intro' => 'Tell us your ministry, where you would like us to come, and the dates you have in mind. We will follow up to discuss the engagement.',
			'fields'  => array(
				'name'          => array( 'label' => 'Full name', 'type' => 'text', 'autocomplete' => 'name', 'required' => true, 'maxlength' => 120 ),
				'email'         => array( 'label' => 'Email address', 'type' => 'email', 'autocomplete' => 'email', 'required' => true, 'maxlength' => 254 ),
				'ministry_name' => array( 'label' => 'Church or ministry name', 'type' => 'text', 'required' => true, 'maxlength' => 160 ),
				'address'       => array( 'label' => 'Church or ministry address (optional)', 'type' => 'text', 'autocomplete' => 'street-address', 'required' => false, 'maxlength' => 240, 'columns' => 2 ),
				'phone'         => array( 'label' => 'Phone number (optional)', 'type' => 'tel', 'autocomplete' => 'tel', 'required' => false, 'maxlength' => 40 ),
				'desired_dates' => array( 'label' => 'Desired engagement dates', 'type' => 'textarea', 'required' => true, 'maxlength' => 1000, 'rows' => 3, 'help' => 'Share your preferred date or dates and any timing details.' ),
			),
			'required' => array( 'name', 'email', 'ministry_name', 'desired_dates' ),
		),
		'connect' => array(
			'label'   => 'Salvation prayer follow-up',
			'subject' => 'Salvation prayer follow-up',
			'card_title' => 'Take Your Next Step',
			'form_intro' => 'If you prayed the prayer above, share your details and someone from our church will contact you to support your next steps in faith.',
			'fields'  => array(
				'name'  => array( 'label' => 'Full name', 'type' => 'text', 'autocomplete' => 'name', 'required' => true, 'maxlength' => 120 ),
				'email' => array( 'label' => 'Email address', 'type' => 'email', 'autocomplete' => 'email', 'required' => true, 'maxlength' => 254 ),
				'phone' => array( 'label' => 'Phone number', 'type' => 'tel', 'autocomplete' => 'tel', 'required' => true, 'maxlength' => 40 ),
			),
			'required' => array( 'name', 'email', 'phone' ),
		),
		'contact' => array(
			'label'      => 'General contact inquiry',
			'subject'    => 'General contact inquiry',
			'anchor'     => 'contact-form',
			'card_title' => 'Send us a message',
			'form_intro' => 'Share a general question and our church team will reply by email.',
			'fields'     => array(
				'name'    => array( 'label' => 'Full name', 'type' => 'text', 'autocomplete' => 'name', 'required' => true, 'maxlength' => 120 ),
				'email'   => array( 'label' => 'Email address', 'type' => 'email', 'autocomplete' => 'email', 'required' => true, 'maxlength' => 254 ),
				'message' => array( 'label' => 'Message', 'type' => 'textarea', 'required' => true, 'maxlength' => 2000, 'rows' => 5 ),
			),
			'required'   => array( 'name', 'email', 'message' ),
		),
		'membership' => array(
			'label'   => 'Membership inquiry',
			'subject' => 'Membership inquiry',
			'page_slug' => 'visit',
			'anchor'  => 'membership-inquiry',
			'card_title' => 'Take Your Next Step',
			'form_intro' => 'Let us know whether you are interested in the Bible foundation class or have a question about becoming a member. Our team will follow up with you.',
			'fields'  => array(
				'interest' => array(
					'label'    => 'What can we help with?',
					'type'     => 'select',
					'required' => true,
					'maxlength' => 40,
					'full'     => true,
					'options'  => array(
						'foundation_class'    => 'I’d like to join the Bible foundation class',
						'membership_question' => 'I have a question about becoming a member',
					),
				),
				'name'    => array( 'label' => 'Full name', 'type' => 'text', 'autocomplete' => 'name', 'required' => true, 'maxlength' => 120 ),
				'email'   => array( 'label' => 'Email address', 'type' => 'email', 'autocomplete' => 'email', 'required' => true, 'maxlength' => 254 ),
				'phone'   => array( 'label' => 'Phone number', 'type' => 'tel', 'autocomplete' => 'tel', 'required' => false, 'maxlength' => 40 ),
				'message' => array( 'label' => 'Message (optional)', 'type' => 'textarea', 'required' => false, 'maxlength' => 1500, 'rows' => 4 ),
			),
			'required' => array( 'interest', 'name', 'email' ),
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
		if ( 'select' === $field['type'] && ! array_key_exists( $fields[ $key ], $field['options'] ) ) {
			$fields[ $key ] = '';
		}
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

	$return_url = add_query_arg( 'engagement_status', $status, wommi_page_url( $config['page_slug'] ?? $slug ) );
	if ( ! empty( $config['anchor'] ) ) {
		$return_url .= '#' . rawurlencode( $config['anchor'] );
	}
	wp_safe_redirect( $return_url );
	exit;
}
add_action( 'admin_post_wommi_engagement_form', 'wommi_handle_engagement_form' );
add_action( 'admin_post_nopriv_wommi_engagement_form', 'wommi_handle_engagement_form' );
