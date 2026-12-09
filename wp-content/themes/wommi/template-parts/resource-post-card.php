<?php
/** A post card used in resource previews and category archives. */
defined( 'ABSPATH' ) || exit;

$resource_post = $args['post'] ?? null;
if ( ! $resource_post instanceof WP_Post ) {
	return;
}
?>
<article class="resource-post-card">
	<a class="resource-post-card__image" href="<?php echo esc_url( get_permalink( $resource_post ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail( $resource_post ) ) : ?>
			<?php echo get_the_post_thumbnail( $resource_post, 'large', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( wommi_image( 'study' ) ); ?>" alt="" width="640" height="420" loading="lazy" decoding="async">
		<?php endif; ?>
	</a>
	<div class="resource-post-card__body">
		<p class="resource-post-card__date"><?php echo esc_html( get_the_date( '', $resource_post ) ); ?></p>
		<h2><a href="<?php echo esc_url( get_permalink( $resource_post ) ); ?>"><?php echo esc_html( get_the_title( $resource_post ) ); ?></a></h2>
		<p><?php echo esc_html( get_the_excerpt( $resource_post ) ); ?></p>
		<a class="text-link" href="<?php echo esc_url( get_permalink( $resource_post ) ); ?>">Read more <?php wommi_icon( 'arrow' ); ?></a>
	</div>
</article>
