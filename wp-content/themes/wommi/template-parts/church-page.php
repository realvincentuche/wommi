<?php
/** Built-in church pages. Editors can add page content below these sections. */
defined( 'ABSPATH' ) || exit;

$page = $args['page'];
$slug = $page->post_name;
if ( 'home' === $slug || ! isset( wommi_required_pages()[ $slug ] ) ) {
	return;
}

$church = wommi_church_details();
$engagements = wommi_engagements();
$projects = wommi_projects();
$forms = array(
	'prayer-request' => array( 'We Believe in the Power of Prayer', 'Our prayer ministers will stand with you in prayer. You can also ask to speak with a member of the ministry in person.' ),
	'partner' => array( 'Partner for the Gospel', 'We welcome people who share our vision and want to spread the Gospel and serve their communities.' ),
	'invite' => array( 'Book a Ministry Engagement', 'Our evangelists are available for praise, preaching, or teaching engagements at your church or ministry.' ),
	'connect' => array( 'Take Your Next Step', 'If you prayed the prayer for salvation, we would love to support you in your spiritual growth.' ),
);
?>
<div class="section wrap inner-content">
	<?php switch ( $slug ) :
		case 'about': ?>
			<div class="split inner-about">
				<div>
					<?php wommi_kicker( '2 Peter 1:4' ); ?>
					<h2>Unveiling Your Divine Nature</h2>
					<p class="section-intro">Christ in you. That’s the whole message. At Word of Mouth Church International, we help people discover the life of Christ within them and carry that reality into every corner of the world.</p>
				</div>
				<img class="inner-photo" src="<?php echo esc_url( wommi_image( 'community' ) ); ?>" alt="" width="640" height="800">
			</div>
			<div class="detail-grid">
				<?php foreach ( wommi_beliefs() as $key => $belief ) : ?>
					<section class="detail-card" id="<?php echo esc_attr( $key ); ?>"><h2><?php echo esc_html( $belief[0] ); ?></h2><p><?php echo esc_html( $belief[1] ); ?></p><?php if ( $belief[2] ) : ?><p class="scripture"><?php echo esc_html( $belief[2] ); ?></p><?php endif; ?></section>
				<?php endforeach; ?>
			</div>
			<section class="split inner-founder" id="founder">
				<div class="founder__logo"><img src="<?php echo esc_url( wommi_image( 'oam-logo', 'jpg' ) ); ?>" alt="Odinaka Agummadu Ministries" width="1200" height="372" loading="lazy"></div>
				<div><?php wommi_kicker( 'Meet the Founder' ); ?><h2>Evangelist Odinaka Christian Agummadu Sr.</h2><p><?php echo esc_html( wommi_founder_bio() ); ?></p></div>
			</section>
			<?php break;
		case 'ministry': ?>
			<div class="section-head"><h2>Ways to Engage</h2><p>However the Lord leads you, there’s a place for you here.</p></div>
			<div class="tile-grid">
				<?php foreach ( array( 'archives' => 'archives', 'prayer' => 'prayer-request', 'partner' => 'partner', 'seed' => 'give', 'give' => 'give', 'invite' => 'invite' ) as $key => $target ) : ?>
					<article class="tile"><img src="<?php echo esc_url( wommi_image( $engagements[ $key ][3] ) ); ?>" alt="" width="500" height="300" loading="lazy"><div class="tile__body"><h2><?php echo esc_html( $engagements[ $key ][0] ); ?></h2><p><?php echo esc_html( $engagements[ $key ][1] ); ?></p><?php wommi_button( $engagements[ $key ][2], wommi_page_url( $target ), 'outline' ); ?></div></article>
				<?php endforeach; ?>
			</div>
			<?php break;
		case 'vision-projects': ?>
			<div class="photo-grid">
				<?php foreach ( wommi_project_details() as $key => $project ) : ?>
					<?php
					get_template_part( 'template-parts/photo-card', null, array(
						'title' => $project['title'],
						'copy'  => $project['excerpt'],
						'photo' => $project['card_image'],
						'url'   => wommi_project_url( $key ),
					) );
					?>
				<?php endforeach; ?>
			</div>
			<?php break;
		case 'visit':
		case 'contact': ?>
			<div class="split inner-visit">
				<div>
					<?php wommi_kicker( 'Word of Mouth Church International' ); ?>
					<h2>Join Us in York</h2>
					<address><?php echo esc_html( $church['address'] ); ?></address>
					<p><?php wommi_button( 'Get Directions', $church['map'] ); ?></p>
				</div>
				<div class="detail-card"><h2>Worship and Service Hours</h2>
					<ul class="schedule"><?php foreach ( $church['services'] as $service ) : ?>
						<li><span class="schedule__icon"><?php wommi_icon( 'calendar' ); ?></span><span><strong><?php echo esc_html( $service[0] . ' · ' . $service[1] ); ?></strong><small><?php echo esc_html( $service[2] ); ?></small></span></li>
					<?php endforeach; ?></ul>
				</div>
			</div>
			<?php if ( 'visit' === $slug ) : ?>
				<div class="split visit-details">
					<section class="detail-card" id="membership"><h2>Become a Member</h2><ol><?php foreach ( wommi_membership_steps() as $step ) : ?><li><?php echo esc_html( $step ); ?></li><?php endforeach; ?></ol></section>
					<section class="detail-card"><h2>Ministry Schedule</h2><ul class="plain-list"><?php foreach ( $church['ministry'] as $day => $activity ) : ?><li><strong><?php echo esc_html( $day ); ?></strong><?php echo esc_html( $activity ); ?></li><?php endforeach; ?></ul></section>
				</div>
			<?php endif; ?>
			<?php break;
		case 'archives': ?>
			<div class="section-head"><?php wommi_kicker( 'Food for Your Soul' ); ?><h2>Messages, Articles, and Testimonies</h2></div>
			<div class="detail-grid">
				<?php foreach ( array( 'messages' => 'Messages from Our Pastor', 'testimonies' => 'Testimonies', 'materials' => 'Spiritual Materials' ) as $key => $title ) : ?>
					<section class="detail-card" id="<?php echo esc_attr( $key ); ?>"><h2><?php echo esc_html( $title ); ?></h2>
						<?php if ( 'messages' === $key ) : ?>
							<a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'teaching' ) ); ?>">Explore Teachings <?php wommi_icon( 'arrow' ); ?></a>
						<?php elseif ( wommi_external_url( $key . '_url' ) ) : ?>
							<a class="text-link" href="<?php echo esc_url( wommi_external_url( $key . '_url' ) ); ?>">Explore <?php wommi_icon( 'arrow' ); ?></a>
						<?php else : ?><p>Coming soon.</p><?php endif; ?>
					</section>
				<?php endforeach; ?>
			</div>
			<section class="reading-panel" id="articles">
				<h2>Articles</h2>
				<?php
				$starter_post = get_page_by_path( 'hello-world', OBJECT, 'post' );
				$articles = get_posts( array( 'posts_per_page' => 6, 'post__not_in' => $starter_post ? array( $starter_post->ID ) : array() ) );
				?>
				<?php if ( $articles ) : ?>
					<ul class="plain-list"><?php foreach ( $articles as $article ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $article ) ); ?>"><?php echo esc_html( get_the_title( $article ) ); ?></a></li>
					<?php endforeach; ?></ul>
				<?php else : ?><p>Read the devotional below.</p><?php endif; ?>
			</section>
			<section class="reading-panel" id="devotional">
				<?php wommi_kicker( 'Meditate on This' ); ?>
				<h2>The Reality of You in Christ</h2>
				<p>When you were born again, your old self died with Christ and was raised to new life (Galatians 2:20; Romans 6:4). In that moment, God gave you a new nature, His own nature. You are born of Him. You carry His life inside you. You are His child.</p>
				<p>God has reconciled us to Himself through Jesus Christ and has given us the ministry of reconciliation (2 Corinthians 5:18–19).</p>
			</section>
			<section class="reading-panel" id="salvation">
				<h2>Prayer for Salvation and the Baptism of the Holy Spirit</h2><p><?php echo esc_html( wommi_salvation_prayer() ); ?></p>
				<?php wommi_button( 'I Prayed This Prayer', wommi_page_url( 'connect' ) ); ?>
			</section>
			<?php break;
		case 'give': ?>
			<?php
			$giving_recipients = wommi_giving_recipients();
			$recipient_value   = wp_unslash( $_GET['recipient'] ?? '' );
			$recipient         = is_string( $recipient_value ) ? sanitize_key( $recipient_value ) : '';
			$recipient         = isset( $giving_recipients[ $recipient ] ) ? $recipient : '';
			$purpose_value     = wp_unslash( $_GET['purpose'] ?? '' );
			$purpose           = is_string( $purpose_value ) ? sanitize_key( $purpose_value ) : '';
			$giving_purposes   = wommi_giving_purposes();
			$vision_projects    = wommi_project_details();
			$purpose = isset( $giving_purposes[ $purpose ] ) ? $purpose : ( '' !== $recipient ? 'general' : '' );
			$gift_status_value = wp_unslash( $_GET['gift_status'] ?? '' );
			$gift_status       = is_string( $gift_status_value ) ? sanitize_key( $gift_status_value ) : '';
			?>
			<div class="section-head">
				<?php wommi_kicker( 'Ways to Give' ); ?>
				<h2>Choose where your gift goes</h2>
				<p>First select a recipient. The same giving purposes are available for either recipient.</p>
			</div>
			<div class="giving-flow">
				<?php if ( '' === $recipient ) : ?>
					<form class="giving-form" method="get" action="<?php echo esc_url( wommi_page_url( 'give' ) ); ?>">
						<fieldset>
							<legend>1. Choose a recipient</legend>
							<div class="giving-recipient-grid">
								<?php foreach ( $giving_recipients as $recipient_key => $giving_recipient ) : ?>
									<label class="giving-recipient-option">
										<input type="radio" name="recipient" value="<?php echo esc_attr( $recipient_key ); ?>" required>
										<span><strong><?php echo esc_html( $giving_recipient['label'] ); ?></strong><small>Choose this recipient for your gift.</small></span>
									</label>
								<?php endforeach; ?>
							</div>
						</fieldset>
						<p class="giving-form__actions"><button class="pill pill--gold" type="submit"><span>Continue to giving options</span><span class="pill__icon"><?php wommi_icon( 'arrow' ); ?></span></button></p>
					</form>
				<?php else : ?>
					<section class="reading-panel giving-recipient-summary" aria-labelledby="giving-recipient-title">
						<?php wommi_kicker( 'Selected recipient' ); ?>
						<h2 id="giving-recipient-title"><?php echo esc_html( $giving_recipients[ $recipient ]['label'] ); ?></h2>
						<p>Choose a giving purpose below, or keep General support selected for an undesignated gift. These options are available for either recipient.</p>
						<a class="text-link" href="<?php echo esc_url( wommi_page_url( 'give' ) ); ?>">Change recipient <?php wommi_icon( 'arrow' ); ?></a>
					</section>
					<form class="giving-purpose-form" method="get" action="<?php echo esc_url( wommi_page_url( 'give' ) ); ?>">
						<input type="hidden" name="recipient" value="<?php echo esc_attr( $recipient ); ?>">
						<label for="giving-purpose">2. Choose a giving purpose (optional)</label>
						<select id="giving-purpose" name="purpose" required>
							<optgroup label="Shared giving options">
								<option value="general" <?php selected( $purpose, 'general' ); ?>>General support</option>
								<?php foreach ( array( 'seed', 'kingdom' ) as $purpose_key ) : ?>
									<option value="<?php echo esc_attr( $purpose_key ); ?>" <?php selected( $purpose, $purpose_key ); ?>><?php echo esc_html( $giving_purposes[ $purpose_key ][0] ); ?></option>
								<?php endforeach; ?>
							</optgroup>
							<optgroup label="Vision Projects">
								<?php foreach ( $vision_projects as $project_slug => $project ) : ?>
									<?php $project_purpose = 'project-' . $project_slug; ?>
									<option value="<?php echo esc_attr( $project_purpose ); ?>" <?php selected( $purpose, $project_purpose ); ?>><?php echo esc_html( $project['title'] ); ?></option>
								<?php endforeach; ?>
							</optgroup>
						</select>
						<p class="giving-purpose-form__hint">For project-specific gifts, choose the project name. Include your selected purpose in the bank transfer reference.</p>
						<p class="giving-form__actions"><button class="pill pill--gold" type="submit"><span>Update transfer details</span><span class="pill__icon"><?php wommi_icon( 'arrow' ); ?></span></button></p>
					</form>

					<?php if ( '' !== $purpose ) : ?>
						<section class="detail-card giving-transfer-details" aria-labelledby="giving-transfer-title">
							<?php wommi_kicker( 'Bank transfer' ); ?>
							<h2 id="giving-transfer-title">Transfer to <?php echo esc_html( $giving_recipients[ $recipient ]['label'] ); ?></h2>
							<p><strong>Giving purpose:</strong> <?php echo esc_html( $giving_purposes[ $purpose ][0] ); ?></p>
							<p><?php echo esc_html( $giving_purposes[ $purpose ][1] ); ?></p>
							<p>Choose your gift amount in your bank or transfer app. Include the selected purpose in the transfer reference<?php echo 0 === strpos( $purpose, 'project-' ) ? ' so it can be directed to the project.' : '.'; ?></p>
							<?php if ( ! empty( $giving_recipients[ $recipient ]['account'] ) ) : ?>
								<dl class="giving-bank-details">
									<div><dt>Bank</dt><dd><?php echo esc_html( $giving_recipients[ $recipient ]['account']['bank'] ); ?></dd></div>
									<div><dt>Bank address</dt><dd><?php echo esc_html( $giving_recipients[ $recipient ]['account']['bank_address'] ); ?></dd></div>
									<div><dt>For</dt><dd><?php echo esc_html( $giving_recipients[ $recipient ]['label'] ); ?></dd></div>
									<div><dt>Account number</dt><dd><?php echo esc_html( $giving_recipients[ $recipient ]['account']['account_number'] ); ?></dd></div>
									<div><dt>Routing number</dt><dd><?php echo esc_html( $giving_recipients[ $recipient ]['account']['routing_number'] ); ?></dd></div>
									<div><dt>SWIFT/BIC</dt><dd><?php echo esc_html( $giving_recipients[ $recipient ]['account']['swift'] ); ?></dd></div>
								</dl>
								<div class="giving-notice">
									<h3>After you make the transfer</h3>
									<p>Tell us the amount you sent so the ministry can identify your gift. This notice does not make or verify a payment.</p>
									<?php if ( 'sent' === $gift_status ) : ?>
										<p class="form-notice form-notice--success" role="status">Your transfer notice was emailed to info@wommi.org. The ministry will confirm the transfer against its bank records.</p>
									<?php elseif ( 'invalid' === $gift_status ) : ?>
										<p class="form-notice form-notice--error" role="alert">Please check the amount and, if you chose to share details, provide your name and a valid email address.</p>
									<?php elseif ( 'error' === $gift_status ) : ?>
										<p class="form-notice form-notice--error" role="alert">We could not email your transfer notice. Please contact info@wommi.org.</p>
									<?php endif; ?>
									<form class="giving-notice-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-gift-notice>
										<input type="hidden" name="action" value="wommi_gift_notice">
										<input type="hidden" name="recipient" value="<?php echo esc_attr( $recipient ); ?>">
										<input type="hidden" name="purpose" value="<?php echo esc_attr( $purpose ); ?>">
										<?php wp_nonce_field( 'wommi_gift_notice' ); ?>
										<label for="giving-amount">Amount sent (include currency)</label>
										<input id="giving-amount" name="amount" type="text" inputmode="decimal" maxlength="40" pattern="(?:[A-Za-z]{3}\s*[0-9]+(?:\.[0-9]{1,2})?|[0-9]+(?:\.[0-9]{1,2})?\s*[A-Za-z]{3})" placeholder="e.g. USD 50.00" title="Enter an amount and a three-letter currency code, such as USD 50.00." required>
										<fieldset class="giving-donor-choice">
											<legend>Donor details</legend>
											<label><input type="radio" name="anonymous" value="0" checked> Include my contact details</label>
											<label><input type="radio" name="anonymous" value="1"> Send this notice anonymously</label>
										</fieldset>
										<div class="giving-donor-fields" data-gift-donor-fields>
											<div><label for="giving-donor-name">Full name (required if sharing details)</label><input id="giving-donor-name" name="donor_name" type="text" autocomplete="name" maxlength="120"></div>
											<div><label for="giving-donor-email">Email address (required if sharing details)</label><input id="giving-donor-email" name="donor_email" type="email" autocomplete="email" maxlength="254"></div>
											<div><label for="giving-donor-phone">Phone number (optional)</label><input id="giving-donor-phone" name="donor_phone" type="tel" autocomplete="tel" maxlength="40"></div>
											<div><label for="giving-donor-address">Address (optional)</label><input id="giving-donor-address" name="donor_address" type="text" autocomplete="street-address" maxlength="240"></div>
										</div>
										<p class="giving-privacy-note">If you include your details, they will be emailed to info@wommi.org to help identify your gift and won’t be saved in the site database. An anonymous notice omits your contact details, though your bank may still show sender information on the transfer.</p>
										<div class="giving-honeypot" aria-hidden="true"><label for="giving-website">Leave this field blank</label><input id="giving-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
										<p class="giving-form__actions"><button class="pill pill--gold" type="submit"><span>Email transfer notice</span><span class="pill__icon"><?php wommi_icon( 'arrow' ); ?></span></button></p>
									</form>
								</div>
							<?php else : ?>
								<p class="giving-details-pending" role="status">Payment details for Word of Mouth Church International are not available yet. Please contact <a href="mailto:info@wommi.org">info@wommi.org</a> for giving instructions. Do not use the Odinaka Agummadu Ministries account for this recipient.</p>
							<?php endif; ?>
						</section>
					<?php endif; ?>
				<?php endif; ?>
			</div>
			<?php break;
		case 'join-vision-project':
			$all_projects = wommi_project_details();
			$selected     = sanitize_key( wp_unslash( $_GET['project'] ?? '' ) );
			$status       = sanitize_key( wp_unslash( $_GET['joined'] ?? '' ) );
			?>
			<div class="teachings-layout">
				<div class="teachings-main">
					<section class="reading-panel join-project-panel">
						<?php wommi_kicker( 'Odinaka Agummadu Ministries' ); ?>
						<h2><?php esc_html_e( 'Join a Vision Project', 'wommi' ); ?></h2>
						<p><?php esc_html_e( 'Select a Vision Project and complete the form below. Submissions go directly to info@wommi.org.', 'wommi' ); ?></p>

						<?php if ( '1' === $status ) : ?>
							<p class="form-notice form-notice--success" role="status"><?php esc_html_e( 'Thank you! Your request to join a Vision Project has been sent to info@wommi.org.', 'wommi' ); ?></p>
						<?php elseif ( 'invalid' === $status ) : ?>
							<p class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'Please complete all required fields with a valid email address.', 'wommi' ); ?></p>
						<?php elseif ( 'error' === $status ) : ?>
							<p class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'We could not send your submission right now. Please try again or email info@wommi.org directly.', 'wommi' ); ?></p>
						<?php endif; ?>

						<form class="project-join-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
							<input type="hidden" name="action" value="wommi_join_project">
							<?php wp_nonce_field( 'wommi_join_project' ); ?>

							<div class="project-join-form__grid">
								<label class="project-join-form__full">
									<span><?php esc_html_e( 'Select a vision project', 'wommi' ); ?> *</span>
									<select name="project" required>
										<option value=""><?php esc_html_e( 'Choose a project', 'wommi' ); ?></option>
										<?php foreach ( $all_projects as $project_slug => $project_item ) : ?>
											<option value="<?php echo esc_attr( $project_slug ); ?>" <?php selected( $selected, $project_slug ); ?>><?php echo esc_html( $project_item['title'] ); ?></option>
										<?php endforeach; ?>
									</select>
								</label>

								<label>
									<span><?php esc_html_e( 'Full names', 'wommi' ); ?> *</span>
									<input type="text" name="name" required autocomplete="name" placeholder="<?php esc_attr_e( 'First and last name', 'wommi' ); ?>">
								</label>

								<label>
									<span><?php esc_html_e( 'Home address', 'wommi' ); ?> *</span>
									<input type="text" name="address" required autocomplete="street-address">
								</label>

								<label>
									<span><?php esc_html_e( 'Profession or trade', 'wommi' ); ?> *</span>
									<input type="text" name="profession" required>
								</label>

								<label>
									<span><?php esc_html_e( 'Age', 'wommi' ); ?> *</span>
									<input type="number" name="age" min="1" max="120" required>
								</label>

								<label>
									<span><?php esc_html_e( 'Date of birth', 'wommi' ); ?> *</span>
									<input type="date" name="dob" required>
								</label>

								<label>
									<span><?php esc_html_e( 'Place of birth', 'wommi' ); ?> *</span>
									<input type="text" name="pob" required>
								</label>

								<label>
									<span><?php esc_html_e( 'Phone number', 'wommi' ); ?> *</span>
									<input type="tel" name="telephone" required autocomplete="tel">
								</label>

								<label>
									<span><?php esc_html_e( 'Email address', 'wommi' ); ?> *</span>
									<input type="email" name="email" required autocomplete="email">
								</label>

								<label>
									<span><?php esc_html_e( 'Sex', 'wommi' ); ?> *</span>
									<select name="sex" required>
										<option value=""><?php esc_html_e( 'Select', 'wommi' ); ?></option>
										<option value="Male"><?php esc_html_e( 'Male', 'wommi' ); ?></option>
										<option value="Female"><?php esc_html_e( 'Female', 'wommi' ); ?></option>
									</select>
								</label>

								<label class="project-join-form__full">
									<span><?php esc_html_e( 'Why do you want to join this project?', 'wommi' ); ?> *</span>
									<textarea name="reason" rows="4" required></textarea>
								</label>
							</div>

							<p class="project-join-form__actions">
								<button class="pill pill--gold" type="submit">
									<span><?php esc_html_e( 'Submit Application', 'wommi' ); ?></span>
									<span class="pill__icon"><?php wommi_icon( 'arrow' ); ?></span>
								</button>
							</p>
						</form>
					</section>
				</div>
				<?php get_template_part( 'template-parts/projects-sidebar' ); ?>
			</div>
			<?php break;
		default:
			if ( isset( $forms[ $slug ] ) ) : ?>
				<section class="reading-panel"><h2><?php echo esc_html( $forms[ $slug ][0] ); ?></h2><p><?php echo esc_html( $forms[ $slug ][1] ); ?></p>
					<?php if ( '' === trim( $page->post_content ) ) : ?>
						<p>You can reach the ministry team when you visit the church.</p>
						<?php wommi_button( 'Plan a Visit', wommi_page_url( 'visit' ) ); ?>
					<?php endif; ?>
				</section>
			<?php endif;
			break;
	endswitch; ?>
</div>
