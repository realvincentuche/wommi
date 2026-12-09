<?php
/** Invitation shown above the footer on every public page. */
defined( 'ABSPATH' ) || exit;
?>
<section class="site-cta" aria-labelledby="site-cta-title">
	<img class="site-cta__photo" src="<?php echo esc_url( wommi_image( 'partner' ) ); ?>" alt="" loading="lazy" decoding="async" width="1100" height="733">
	<div class="wrap site-cta__layout">
		<div class="site-cta__copy">
			<?php wommi_kicker( 'Take Your Next Step' ); ?>
			<h2 id="site-cta-title">There’s a Place <em>for You Here.</em></h2>
		</div>
		<div class="site-cta__actions">
			<?php wommi_button( 'Give', wommi_page_url( 'give' ) ); ?>
			<?php wommi_button( 'Prayer Request', wommi_page_url( 'prayer-request' ), 'mint' ); ?>
			<?php wommi_button( 'Plan a Visit', wommi_page_url( 'visit' ), 'glass' ); ?>
		</div>
	</div>
</section>
