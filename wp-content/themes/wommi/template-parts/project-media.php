<?php
/** Featured image card for a single vision project. */
defined( 'ABSPATH' ) || exit;

$post_id   = get_the_ID();
$photo     = get_the_post_thumbnail_url( $post_id, 'large' );

if ( ! $photo ) {
	return;
}
?>
<div class="project-media">
	<img class="project-media__image" src="<?php echo esc_url( $photo ); ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
</div>
