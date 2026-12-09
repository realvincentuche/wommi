<?php
/** Featured teachings strip on the teachings archive and the home page. */
defined( 'ABSPATH' ) || exit;

$on_archive = is_post_type_archive( 'teaching' ) && ! is_search();
if ( ! $on_archive && ! is_front_page() ) {
	return;
}

$featured = wommi_featured_teachings( is_front_page() ? 3 : 8 );

if ( ! $featured ) {
	return;
}

$count       = count( $featured );
$is_carousel = $count >= 5;
?>
<section class="featured-teachings <?php echo $is_carousel ? 'is-carousel' : 'is-static'; ?>" aria-labelledby="featured-teachings-title"<?php echo $is_carousel ? ' data-featured-carousel' : ''; ?>>
	<div class="featured-teachings__head">
		<div>
			<h2 class="featured-teachings__title" id="featured-teachings-title"><?php esc_html_e( 'Featured Teachings', 'wommi' ); ?></h2>
			<p class="featured-teachings__note"><?php esc_html_e( 'Selected by the pastor.', 'wommi' ); ?></p>
		</div>
		<?php if ( is_front_page() ) : ?>
			<a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'teaching' ) ); ?>">All Teachings <?php wommi_icon( 'arrow' ); ?></a>
		<?php endif; ?>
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
