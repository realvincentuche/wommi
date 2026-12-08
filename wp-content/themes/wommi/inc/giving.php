<?php
/** Handle donor transfer notifications. */
defined( 'ABSPATH' ) || exit;

function wommi_handle_gift_notice() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_safe_redirect( wommi_page_url( 'give' ) );
		exit;
	}
	check_admin_referer( 'wommi_gift_notice' );

	$recipient_value = wp_unslash( $_POST['recipient'] ?? '' );
	$purpose_value   = wp_unslash( $_POST['purpose'] ?? '' );
	$amount_value    = wp_unslash( $_POST['amount'] ?? '' );
	$anonymous_value = wp_unslash( $_POST['anonymous'] ?? '' );
	$name_value      = wp_unslash( $_POST['donor_name'] ?? '' );
	$email_value     = wp_unslash( $_POST['donor_email'] ?? '' );
	$phone_value     = wp_unslash( $_POST['donor_phone'] ?? '' );
	$address_value   = wp_unslash( $_POST['donor_address'] ?? '' );
	$trap_value      = wp_unslash( $_POST['website'] ?? '' );

	$recipient = is_string( $recipient_value ) ? sanitize_key( $recipient_value ) : '';
	$purpose   = is_string( $purpose_value ) ? sanitize_key( $purpose_value ) : '';
	$amount    = is_string( $amount_value ) ? sanitize_text_field( $amount_value ) : '';
	$anonymous = is_string( $anonymous_value ) && '1' === $anonymous_value;
	$name      = is_string( $name_value ) ? sanitize_text_field( $name_value ) : '';
	$email     = is_string( $email_value ) ? sanitize_email( $email_value ) : '';
	$phone     = is_string( $phone_value ) ? sanitize_text_field( $phone_value ) : '';
	$address   = is_string( $address_value ) ? sanitize_text_field( $address_value ) : '';
	$honeypot  = is_string( $trap_value ) ? sanitize_text_field( $trap_value ) : '';

	$recipients = wommi_giving_recipients();
	$purposes   = wommi_giving_purposes();
	$valid_amount = strlen( $amount ) <= 40
		&& preg_match( '/^(?:[A-Z]{3}\s*\d+(?:\.\d{1,2})?|\d+(?:\.\d{1,2})?\s*[A-Z]{3})$/i', $amount )
		&& (float) preg_replace( '/[^\d.]/', '', $amount ) > 0;
	$valid_recipient = isset( $recipients[ $recipient ] ) && ! empty( $recipients[ $recipient ]['account'] );
	$valid_donor      = $anonymous || ( '' !== $name && strlen( $name ) <= 120 && is_email( $email ) && strlen( $email ) <= 254 && strlen( $phone ) <= 40 && strlen( $address ) <= 240 );
	$status           = 'invalid';

	if ( '' !== $honeypot ) {
		$status = 'sent';
	} elseif ( $valid_recipient && isset( $purposes[ $purpose ] ) && $valid_amount && $valid_donor ) {
		$lines = array(
			'A donor reports sending a bank transfer.',
			'Recipient: ' . $recipients[ $recipient ]['label'],
			'Purpose: ' . $purposes[ $purpose ][0],
			'Amount reported: ' . $amount,
		);

		if ( $anonymous ) {
			$lines[] = 'Donor chose to submit this notice anonymously.';
		} else {
			$lines[] = 'Donor name: ' . $name;
			$lines[] = 'Donor email: ' . $email;
			if ( '' !== $phone ) {
				$lines[] = 'Donor phone: ' . $phone;
			}
			if ( '' !== $address ) {
				$lines[] = 'Donor address: ' . $address;
			}
		}

		$subject = 'Gift transfer notice: ' . $recipients[ $recipient ]['label'];
		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		$status  = wp_mail( 'info@wommi.org', $subject, implode( "\n", $lines ), $headers ) ? 'sent' : 'error';
	}

	$redirect_args = array( 'gift_status' => $status );
	if ( isset( $recipients[ $recipient ] ) ) {
		$redirect_args['recipient'] = $recipient;
	}
	if ( isset( $purposes[ $purpose ] ) ) {
		$redirect_args['purpose'] = $purpose;
	}

	wp_safe_redirect( add_query_arg( $redirect_args, wommi_page_url( 'give' ) ) );
	exit;
}
add_action( 'admin_post_wommi_gift_notice', 'wommi_handle_gift_notice' );
add_action( 'admin_post_nopriv_wommi_gift_notice', 'wommi_handle_gift_notice' );
