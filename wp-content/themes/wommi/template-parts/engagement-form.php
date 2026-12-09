<?php
/** Render a public engagement form for a built-in church page. */
defined( 'ABSPATH' ) || exit;

$slug   = is_string( $args['slug'] ?? null ) ? sanitize_key( $args['slug'] ) : '';
$config = wommi_engagement_form_config( $slug );
if ( ! $config ) {
	return;
}
$status_value = wp_unslash( $_GET['engagement_status'] ?? '' );
$status       = is_string( $status_value ) ? sanitize_key( $status_value ) : '';
$submit_labels = array(
	'invite'        => 'Send Engagement Inquiry',
	'partner'       => 'Send Partnership Inquiry',
	'membership'    => 'Send Inquiry',
	'prayer-request' => 'Send Prayer Request',
	'connect'       => 'Send My Details',
	'contact'       => 'Send Message',
);
$submit_label = $submit_labels[ $slug ] ?? 'Send';
?>
<form class="engagement-form reading-panel"<?php if ( ! empty( $config['anchor'] ) ) : ?> id="<?php echo esc_attr( $config['anchor'] ); ?>"<?php endif; ?> method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<h2><?php echo esc_html( $config['card_title'] ); ?></h2>
	<p class="engagement-form__intro"><?php echo esc_html( $config['form_intro'] ); ?></p>
	<p class="engagement-form__required-note">Fields marked with * are required.</p>
	<?php if ( 'sent' === $status ) : ?>
		<p class="form-notice form-notice--success" role="status">Thank you. Your message has been sent to info@wommi.org.</p>
	<?php elseif ( 'invalid' === $status ) : ?>
		<p class="form-notice form-notice--error" role="alert">Please complete the required fields and enter a valid email address, then try again.</p>
	<?php elseif ( 'error' === $status ) : ?>
		<p class="form-notice form-notice--error" role="alert">We could not send your message right now. Please try again or email <a href="mailto:info@wommi.org">info@wommi.org</a>.</p>
	<?php endif; ?>
	<input type="hidden" name="action" value="wommi_engagement_form">
	<input type="hidden" name="engagement_type" value="<?php echo esc_attr( $slug ); ?>">
	<?php wp_nonce_field( 'wommi_engagement_form', 'wommi_engagement_nonce' ); ?>
	<div class="engagement-form__grid">
		<?php foreach ( $config['fields'] as $key => $field ) : ?>
			<?php $field_id = 'engagement-' . $slug . '-' . $key; ?>
			<?php $field_class = 'engagement-form__field'; ?>
			<?php if ( 'textarea' === $field['type'] || ! empty( $field['full'] ) ) : $field_class .= ' engagement-form__field--full'; endif; ?>
			<?php if ( 2 === (int) ( $field['columns'] ?? 1 ) ) : $field_class .= ' engagement-form__field--two-columns'; endif; ?>
			<label class="<?php echo esc_attr( $field_class ); ?>" for="<?php echo esc_attr( $field_id ); ?>">
				<span><?php echo esc_html( $field['label'] ); ?><?php if ( $field['required'] ) : ?> <strong aria-hidden="true">*</strong><?php endif; ?></span>
				<?php if ( 'textarea' === $field['type'] ) : ?>
					<textarea id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $key ); ?>" rows="<?php echo esc_attr( $field['rows'] ); ?>" maxlength="<?php echo esc_attr( $field['maxlength'] ); ?>" <?php echo $field['required'] ? 'required' : ''; ?><?php if ( ! empty( $field['help'] ) ) : ?> aria-describedby="<?php echo esc_attr( $field_id ); ?>-help"<?php endif; ?>></textarea>
				<?php elseif ( 'select' === $field['type'] ) : ?>
					<select id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $key ); ?>" <?php echo $field['required'] ? 'required' : ''; ?>>
						<option value="">Choose an option</option>
						<?php foreach ( $field['options'] as $value => $option_label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $option_label ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<input id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $field['type'] ); ?>" maxlength="<?php echo esc_attr( $field['maxlength'] ); ?>"<?php if ( ! empty( $field['autocomplete'] ) ) : ?> autocomplete="<?php echo esc_attr( $field['autocomplete'] ); ?>"<?php endif; ?> <?php echo $field['required'] ? 'required' : ''; ?>>
				<?php endif; ?>
				<?php if ( ! empty( $field['help'] ) ) : ?><small id="<?php echo esc_attr( $field_id ); ?>-help"><?php echo esc_html( $field['help'] ); ?></small><?php endif; ?>
			</label>
		<?php endforeach; ?>
	</div>
	<div class="engagement-form__honeypot" aria-hidden="true"><label for="engagement-website">Leave this field blank</label><input id="engagement-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
	<p class="engagement-form__privacy">Your submission is emailed to info@wommi.org and is not stored in this website's database.</p>
	<p class="engagement-form__actions"><button class="pill pill--gold" type="submit"><span><?php echo esc_html( $submit_label ); ?></span><span class="pill__icon"><?php wommi_icon( 'arrow' ); ?></span></button></p>
</form>
