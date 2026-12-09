<?php
defined( 'ABSPATH' ) || exit;
$church = wommi_church_details();
$email = sanitize_email( get_theme_mod( 'wommi_public_email', $church['email'] ) );
$phone = trim( get_theme_mod( 'wommi_public_phone', '' ) );
$phone_digits = preg_replace( '/[^0-9]/', '', $phone );
$phone_link = $phone_digits ? 'tel:' . ( str_starts_with( $phone, '+' ) ? '+' : '' ) . $phone_digits : '';
$socials = array(
	'youtube'   => array( 'YouTube', 'https://www.youtube.com/' ),
	'facebook'  => array( 'Facebook', 'https://www.facebook.com/' ),
	'instagram' => array( 'Instagram', 'https://www.instagram.com/' ),
);
get_template_part( 'template-parts/site-cta' );
?>
<footer class="site-footer" id="contact">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<?php wommi_brand(); ?>
			<p>Word of Mouth Church International</p>
			<p>Speak the Word Only.</p>
			<nav class="footer-social" aria-label="Social media">
				<?php foreach ( $socials as $key => $social ) : ?>
					<?php
					$profile_url = wommi_social_profile_url( $key . '_url' );
					$label = $profile_url ? $social[0] : $social[0] . ' homepage';
					?>
					<a href="<?php echo esc_url( $profile_url ?: $social[1] ); ?>" aria-label="<?php echo esc_attr( $label ); ?>"><?php wommi_icon( $key ); ?></a>
				<?php endforeach; ?>
			</nav>
		</div>
		<div>
			<h2>Explore</h2>
			<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'wommi_menu_fallback', 'depth' => 1 ) ); ?>
		</div>
		<div>
			<h2>Get Involved</h2>
			<ul>
				<li><a href="<?php echo esc_url( wommi_page_url( 'visit' ) ); ?>">Plan a Visit</a></li>
				<li><a href="<?php echo esc_url( wommi_page_url( 'prayer-request' ) ); ?>">Request Prayer</a></li>
				<li><a href="<?php echo esc_url( wommi_page_url( 'partner' ) ); ?>">Become a Partner</a></li>
				<li><a href="<?php echo esc_url( wommi_page_url( 'give' ) ); ?>">Give</a></li>
			</ul>
		</div>
		<div>
			<h2>Contact &amp; Visit</h2>
			<address>
				<ul class="footer-contact">
					<li><?php wommi_icon( 'pin' ); ?><a href="<?php echo esc_url( $church['map'] ); ?>"><?php echo esc_html( $church['address'] ); ?></a></li>
					<li><?php wommi_icon( 'email' ); ?>
						<?php if ( $email ) : ?>
							<a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
						<?php else : ?>
							<span>Email coming soon</span>
						<?php endif; ?>
					</li>
					<li><?php wommi_icon( 'phone' ); ?>
						<?php if ( $phone_link ) : ?>
							<a href="<?php echo esc_url( $phone_link ); ?>"><?php echo esc_html( $phone ); ?></a>
						<?php else : ?>
							<span>Phone coming soon</span>
						<?php endif; ?>
					</li>
					<li><?php wommi_icon( 'globe' ); ?><a href="https://wommi.org/">wommi.org</a></li>
					<li><?php wommi_icon( 'calendar' ); ?><span>Sunday worship<br>9:00 a.m. to noon</span></li>
				</ul>
			</address>
		</div>
	</div>
	<div class="footer-base"><div class="wrap"><span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> WOMMI. All rights reserved.</span><a href="<?php echo esc_url( wommi_page_url( 'contact' ) ); ?>">Contact Us</a></div></div>
</footer>
<a class="back-to-top" href="#site-top" aria-label="Back to top" hidden><span><?php wommi_icon( 'up' ); ?></span></a>
<?php wp_footer(); ?>
</body>
</html>
