<?php
/** Right sidebar shared by the vision projects archive and single project pages. */
defined( 'ABSPATH' ) || exit;

$current_id = is_singular( 'vision_project' ) ? get_the_ID() : 0;

$projects = get_posts( array(
	'post_type'      => 'vision_project',
	'post_status'    => 'publish',
	'posts_per_page' => 8,
	'post__not_in'   => $current_id ? array( $current_id ) : array(),
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );

$render_list = static function ( $items ) {
	if ( ! $items ) {
		return;
	}
	echo '<ul class="teaching-mini-list">';
	foreach ( $items as $item ) {
		$photo = get_the_post_thumbnail_url( $item, 'thumbnail' );
		?>
		<li class="teaching-mini">
			<a class="teaching-mini__media" href="<?php echo esc_url( get_permalink( $item ) ); ?>" tabindex="-1" aria-hidden="true">
				<img src="<?php echo esc_url( $photo ?: wommi_image( 'outreach' ) ); ?>" alt="" width="64" height="64" loading="lazy" decoding="async">
			</a>
			<div>
				<a class="teaching-mini__title" href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a>
			</div>
		</li>
		<?php
	}
	echo '</ul>';
};
?>
<aside class="teachings-sidebar" aria-label="<?php esc_attr_e( 'Vision projects sidebar', 'wommi' ); ?>">
	<section class="teaching-widget">
		<h2 class="teaching-widget__title"><?php esc_html_e( 'Other Projects', 'wommi' ); ?></h2>
		<?php if ( $projects ) : ?>
			<?php $render_list( $projects ); ?>
			<?php if ( $current_id ) : ?>
				<a class="text-link teaching-widget__link" href="<?php echo esc_url( get_post_type_archive_link( 'vision_project' ) ); ?>"><?php esc_html_e( 'All Projects', 'wommi' ); ?><?php wommi_icon( 'arrow' ); ?></a>
			<?php endif; ?>
		<?php else : ?>
			<p class="teaching-widget__empty"><?php esc_html_e( 'No other projects to show.', 'wommi' ); ?></p>
		<?php endif; ?>
	</section>
</aside>
