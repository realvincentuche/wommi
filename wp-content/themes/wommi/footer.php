<?php
defined( 'ABSPATH' ) || exit;
$church = wommi_church_details();
?>
<footer class="site-footer" id="contact">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<?php wommi_brand(); ?>
			<p>Word of Mouth Church International</p>
			<p>Speak the Word Only.</p>
			<div class="footer-social">
				<?php foreach ( array( 'youtube' => 'YouTube', 'facebook' => 'Facebook', 'instagram' => 'Instagram' ) as $wommi_key => $wommi_label ) : ?>
					<?php if ( wommi_external_url( $wommi_key . '_url' ) ) : ?>
						<a href="<?php echo esc_url( wommi_external_url( $wommi_key . '_url' ) ); ?>"><?php echo esc_html( $wommi_label ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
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
			<h2>Find Us</h2>
			<address><a href="<?php echo esc_url( $church['map'] ); ?>"><?php echo esc_html( $church['address'] ); ?></a></address>
			<p>Sunday worship<br>9:00 a.m. to noon</p>
		</div>
	</div>
	<div class="footer-base"><div class="wrap"><span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> WOMMI. All rights reserved.</span><a href="<?php echo esc_url( wommi_page_url( 'contact' ) ); ?>">Contact Us</a></div></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
