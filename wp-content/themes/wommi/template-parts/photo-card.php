<?php
/** Image-led link card. */
defined( 'ABSPATH' ) || exit;
?>
<article class="photo-card">
	<a href="<?php echo esc_url( $args['url'] ); ?>">
		<img src="<?php echo esc_url( wommi_image( $args['photo'] ) ); ?>" alt="" width="440" height="450" loading="lazy" decoding="async">
		<div class="photo-card__body">
			<h3><?php echo esc_html( $args['title'] ); ?></h3>
			<p><?php echo esc_html( $args['copy'] ); ?></p>
		</div>
	</a>
</article>
