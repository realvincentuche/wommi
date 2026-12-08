<?php
/** Recipient-first giving flow and transfer instructions. */
defined( 'ABSPATH' ) || exit;

$giving_recipients = wommi_giving_recipients();
$recipient_value   = wp_unslash( $_GET['recipient'] ?? '' );
$recipient         = is_string( $recipient_value ) ? sanitize_key( $recipient_value ) : '';
$recipient         = isset( $giving_recipients[ $recipient ] ) ? $recipient : '';
$purpose_value     = wp_unslash( $_GET['purpose'] ?? '' );
$purpose           = is_string( $purpose_value ) ? sanitize_key( $purpose_value ) : '';
$giving_purposes   = wommi_giving_purposes();
$purpose           = isset( $giving_purposes[ $purpose ] ) ? $purpose : 'general';
$gift_status_value = wp_unslash( $_GET['gift_status'] ?? '' );
$gift_status       = is_string( $gift_status_value ) ? sanitize_key( $gift_status_value ) : '';
$account_fields    = array(
	'bank'           => 'Bank',
	'bank_address'   => 'Bank address',
	'account_number' => 'Account number',
	'routing_number' => 'Routing number',
	'swift'          => 'SWIFT/BIC',
);
?>
<div class="section-head">
	<?php wommi_kicker( 'Ways to Give' ); ?>
	<h2>Choose where your gift goes</h2>
	<p>Choose a recipient first. Then select a purpose, gift amount, and donor details before viewing its payment details.</p>
</div>
<div class="giving-flow" data-giving-flow>
	<?php if ( 'sent' === $gift_status ) : ?>
		<p class="form-notice form-notice--success" role="status">Your transfer notice was emailed to info@wommi.org. The ministry will confirm the transfer against its bank records.</p>
	<?php elseif ( 'invalid' === $gift_status ) : ?>
		<p class="form-notice form-notice--error" role="alert">Please check the amount and, if you chose to share details, provide your name and a valid email address.</p>
	<?php elseif ( 'error' === $gift_status ) : ?>
		<p class="form-notice form-notice--error" role="alert">We could not email your transfer notice. Please try again or contact info@wommi.org.</p>
	<?php endif; ?>
	<form class="giving-form giving-form--interactive" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-giving-form>
		<input type="hidden" name="action" value="wommi_gift_notice">
		<?php wp_nonce_field( 'wommi_gift_notice' ); ?>
		<fieldset class="giving-recipient-fieldset">
			<legend>1. Choose a recipient</legend>
			<div class="giving-recipient-grid">
				<?php foreach ( $giving_recipients as $recipient_key => $giving_recipient ) : ?>
					<label class="giving-recipient-option" data-recipient-label="<?php echo esc_attr( $giving_recipient['label'] ); ?>">
						<input type="radio" name="recipient" value="<?php echo esc_attr( $recipient_key ); ?>" <?php checked( $recipient, $recipient_key ); ?> required>
						<span><strong><?php echo esc_html( $giving_recipient['label'] ); ?></strong><small>Choose this recipient for your gift.</small></span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<div class="giving-options" data-giving-options aria-live="polite" hidden>
			<div class="reading-panel giving-recipient-summary">
				<?php wommi_kicker( 'Selected recipient' ); ?>
				<h2 data-selected-recipient></h2>
				<p>The same giving purposes and suggested amounts are available for either recipient.</p>
			</div>

			<label for="giving-purpose">2. Choose a giving purpose</label>
			<select id="giving-purpose" name="purpose" required>
				<optgroup label="Shared giving options">
					<option value="general" <?php selected( $purpose, 'general' ); ?>>General support</option>
					<option value="seed" <?php selected( $purpose, 'seed' ); ?>><?php echo esc_html( $giving_purposes['seed'][0] ); ?></option>
					<option value="kingdom" <?php selected( $purpose, 'kingdom' ); ?>><?php echo esc_html( $giving_purposes['kingdom'][0] ); ?></option>
				</optgroup>
				<optgroup label="Vision Projects">
					<?php foreach ( wommi_project_details() as $project_slug => $project ) : ?>
						<?php $project_purpose = 'project-' . $project_slug; ?>
						<option value="<?php echo esc_attr( $project_purpose ); ?>" <?php selected( $purpose, $project_purpose ); ?>><?php echo esc_html( $project['title'] ); ?></option>
					<?php endforeach; ?>
				</optgroup>
			</select>
			<p class="giving-purpose-form__hint">For project-specific gifts, include the selected project name in your transfer reference.</p>

			<div class="giving-amount-section">
				<label for="giving-amount">3. Gift amount (USD)</label>
				<div class="giving-amount-input"><span aria-hidden="true">$</span><input id="giving-amount" name="amount" type="number" min="1" step="0.01" inputmode="decimal" required aria-label="Gift amount in U.S. dollars"></div>
				<p class="giving-purpose-form__hint">Choose a suggested amount or enter a custom amount in dollars.</p>
				<div class="giving-amount-presets" aria-label="Suggested gift amounts">
					<?php foreach ( array( 10, 20, 50, 100, 250 ) as $amount ) : ?>
						<button class="giving-amount-preset" type="button" data-amount-preset="<?php echo esc_attr( $amount ); ?>" aria-pressed="false">$<?php echo esc_html( $amount ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>

			<fieldset class="giving-donor-choice">
				<legend>4. Donor details</legend>
				<label><input type="radio" name="anonymous" value="0" checked> Include my contact details</label>
				<label><input type="radio" name="anonymous" value="1"> Keep my notice anonymous</label>
			</fieldset>
			<div class="giving-donor-fields" data-gift-donor-fields>
				<div><label for="giving-donor-name">Full name</label><input id="giving-donor-name" name="donor_name" type="text" autocomplete="name" maxlength="120"></div>
				<div><label for="giving-donor-email">Email address</label><input id="giving-donor-email" name="donor_email" type="email" autocomplete="email" maxlength="254"></div>
				<div><label for="giving-donor-phone">Phone number (optional)</label><input id="giving-donor-phone" name="donor_phone" type="tel" autocomplete="tel" maxlength="40"></div>
				<div><label for="giving-donor-address">Address (optional)</label><input id="giving-donor-address" name="donor_address" type="text" autocomplete="street-address" maxlength="240"></div>
			</div>
			<p class="giving-privacy-note">If you include your details, they will be emailed to info@wommi.org to help identify your gift and will not be saved in the site database. An anonymous notice omits your contact details, though your bank may still show sender information on the transfer.</p>
			<div class="giving-honeypot" aria-hidden="true"><label for="giving-website">Leave this field blank</label><input id="giving-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
			<p class="giving-form__actions"><button class="pill pill--gold" type="button" data-show-payment><span>Continue to payment details</span><span class="pill__icon"><?php wommi_icon( 'arrow' ); ?></span></button></p>
		</div>

		<section class="detail-card giving-payment-panel" data-giving-payment hidden aria-labelledby="giving-payment-title">
			<?php wommi_kicker( 'Bank transfer' ); ?>
			<h2 id="giving-payment-title" tabindex="-1">Payment details for <span data-transfer-recipient></span></h2>
			<p><strong>Gift amount:</strong> <span data-transfer-amount></span></p>
			<p><strong>Giving purpose:</strong> <span data-transfer-purpose></span></p>
			<p>Make the transfer from your bank or transfer app. Include the selected purpose in the transfer reference.</p>
			<?php foreach ( $giving_recipients as $recipient_key => $giving_recipient ) : ?>
				<div data-payment-details-for="<?php echo esc_attr( $recipient_key ); ?>" hidden>
					<?php if ( ! empty( $giving_recipient['account'] ) ) : ?>
						<dl class="giving-bank-details">
							<div><dt>For</dt><dd><?php echo esc_html( $giving_recipient['label'] ); ?></dd></div>
							<?php foreach ( $account_fields as $field_key => $field_label ) : ?>
								<?php if ( ! empty( $giving_recipient['account'][ $field_key ] ) ) : ?>
									<div><dt><?php echo esc_html( $field_label ); ?></dt><dd><?php echo esc_html( $giving_recipient['account'][ $field_key ] ); ?></dd></div>
								<?php endif; ?>
							<?php endforeach; ?>
						</dl>
						<p class="giving-payment-instructions">After you send the transfer, submit the notice below. This notice does not make or verify a payment.</p>
						<button class="pill pill--gold giving-form__submit" type="submit"><span>Email transfer notice to info@wommi.org</span><span class="pill__icon"><?php wommi_icon( 'arrow' ); ?></span></button>
					<?php else : ?>
						<p class="giving-details-pending" role="status">Payment details for <?php echo esc_html( $giving_recipient['label'] ); ?> are not available yet. Please contact <a href="mailto:info@wommi.org">info@wommi.org</a> for giving instructions. Do not use the account listed for another recipient.</p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</section>
	</form>
	<noscript><p class="giving-details-pending">Enable JavaScript to use the giving form, or email <a href="mailto:info@wommi.org">info@wommi.org</a> for help.</p></noscript>
</div>
