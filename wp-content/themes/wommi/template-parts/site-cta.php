<?php
/** Invitation shown above the footer on every public page. */
defined( 'ABSPATH' ) || exit;
?>
<section class="site-cta" aria-labelledby="site-cta-title">
	<img class="site-cta__photo" src="<?php echo esc_url( wommi_image( 'worship' ) ); ?>" alt="" loading="lazy" decoding="async" width="1100" height="733">
	<div class="wrap site-cta__layout">
		<div class="site-cta__copy">
			<h2 id="site-cta-title">Join us for worship</h2>
			<p>Sunday service is 9:00 a.m. to noon at Word of Mouth Ministry International in York, Pennsylvania.</p>
		</div>
		<div class="site-cta__actions">
			<?php wommi_button( 'Plan a Visit', wommi_page_url( 'visit' ) ); ?>
			<a class="site-cta__secondary" href="<?php echo esc_url( wommi_page_url( 'prayer-request' ) ); ?>">Request prayer</a>
		</div>
	</div>
</section>
