<?php
/** Featured teachings strip above the archive grid. */
defined( 'ABSPATH' ) || exit;

if ( ! is_post_type_archive( 'teaching' ) || is_search() ) {
	return;
}

$featured_query = new WP_Query( array(
	'post_type'           => 'teaching',
	'post_status'         => 'publish',
	'posts_per_page'      => -1,
	'meta_key'            => '_wommi_teaching_featured',
	'meta_value'          => '1',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );

$featured = $featured_query->posts;

if ( ! $featured ) {
	wp_reset_postdata();
	return;
}

usort(
	$featured,
	static function ( $a, $b ) {
		return strcmp( wommi_teaching_date( $b->ID, 'Y-m-d' ), wommi_teaching_date( $a->ID, 'Y-m-d' ) );
	}
);

$featured    = array_slice( $featured, 0, 8 );
$count       = count( $featured );
$is_carousel = $count >= 5;
?>
<section class="featured-teachings <?php echo $is_carousel ? 'is-carousel' : 'is-static'; ?>" aria-labelledby="featured-teachings-title"<?php echo $is_carousel ? ' data-featured-carousel' : ''; ?>>
	<div class="featured-teachings__head">
		<div>
			<h2 class="featured-teachings__title" id="featured-teachings-title"><?php esc_html_e( 'Featured Teachings', 'wommi' ); ?></h2>
			<p class="featured-teachings__note"><?php esc_html_e( 'Selected by the pastor.', 'wommi' ); ?></p>
		</div>
		<?php if ( $is_carousel ) : ?>
			<div class="featured-teachings__controls">
				<button class="featured-teachings__control featured-teachings__control--prev" type="button" data-featured-step="-1" aria-label="<?php esc_attr_e( 'Previous featured teaching', 'wommi' ); ?>"><?php wommi_icon( 'arrow' ); ?></button>
				<button class="featured-teachings__control" type="button" data-featured-step="1" aria-label="<?php esc_attr_e( 'Next featured teaching', 'wommi' ); ?>"><?php wommi_icon( 'arrow' ); ?></button>
				<button class="featured-teachings__control featured-teachings__toggle" type="button" data-featured-toggle aria-label="<?php esc_attr_e( 'Pause featured teachings', 'wommi' ); ?>">
					<span class="featured-teachings__pause"><?php wommi_icon( 'pause' ); ?></span>
					<span class="featured-teachings__play"><?php wommi_icon( 'play' ); ?></span>
				</button>
			</div>
		<?php endif; ?>
	</div>

	<div class="featured-teachings__viewport"<?php echo $is_carousel ? ' data-featured-viewport' : ''; ?>>
		<div class="featured-teachings__track"<?php echo $is_carousel ? ' data-featured-track' : ''; ?>>
			<?php foreach ( $featured as $featured_post ) : ?>
				<?php
				$post = $featured_post;
				setup_postdata( $post );
				?>
				<div class="featured-slide" data-featured-slide>
					<?php get_template_part( 'template-parts/teaching-card' ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<?php if ( $is_carousel ) : ?>
		<p class="sr-only" aria-live="polite" data-featured-status></p>
	<?php endif; ?>
</section>
<?php wp_reset_postdata(); ?>
