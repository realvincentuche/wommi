<?php
defined( 'ABSPATH' ) || exit;
$church = wommi_church_details();
$email = sanitize_email( get_theme_mod( 'wommi_public_email', $church['email'] ) );
$phone = trim( get_theme_mod( 'wommi_public_phone', '' ) );
$phone_digits = preg_replace( '/[^0-9]/', '', $phone );
$phone_link = $phone_digits ? 'tel:' . ( str_starts_with( $phone, '+' ) ? '+' : '' ) . $phone_digits : '';
get_template_part( 'template-parts/site-cta' );
?>
<footer class="site-footer" id="contact">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<?php wommi_brand(); ?>
			<p class="footer-brand__name">Word of Mouth Ministry International</p>
			<p class="footer-brand__tagline">Speak the Word Only.</p>
			<?php get_template_part( 'template-parts/social-links', null, array( 'variant' => 'footer' ) ); ?>
		</div>
		<div>
			<h2>Explore</h2>
			<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'wommi_menu_fallback', 'depth' => 1 ) ); ?>
		</div>
		<div>
			<h2>Get Involved</h2>
			<ul>
				<li><a href="<?php echo esc_url( wommi_page_url( 'visit' ) ); ?>">Plan a Visit</a></li>
				<li><a href="<?php echo esc_url( wommi_page_url( 'connect' ) ); ?>">Connect With Us</a></li>
				<li><a href="<?php echo esc_url( wommi_page_url( 'invite' ) ); ?>">Invite Us to Minister</a></li>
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
					<?php if ( $phone_link ) : ?><li><?php wommi_icon( 'phone' ); ?><a href="<?php echo esc_url( $phone_link ); ?>"><?php echo esc_html( $phone ); ?></a></li><?php endif; ?>
					<li><?php wommi_icon( 'calendar' ); ?><span>Sunday worship<br>9:00 a.m. to noon</span></li>
				</ul>
			</address>
		</div>
	</div>
	<div class="footer-base">
		<div class="wrap">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> WOMMI. All rights reserved.</span>
			<span class="footer-credit"><span>Powered with</span><?php wommi_icon( 'heart' ); ?><span>by</span><a class="footer-credit__link" href="https://octravo.com" target="_blank" rel="noopener noreferrer">Octravo <?php wommi_icon( 'external' ); ?></a></span>
		</div>
	</div>
</footer>
<a class="back-to-top" href="#site-top" aria-label="Back to top" hidden><span><?php wommi_icon( 'up' ); ?></span></a>
<?php wp_footer(); ?>
</body>
</html>
