<?php
/** Right sidebar shared by the teachings archive, single teaching pages, and teaching search. */
defined( 'ABSPATH' ) || exit;

$current_id = is_singular( 'teaching' ) ? get_the_ID() : 0;

/** How many items each widget may show. */
$limits = array(
	'latest'   => 4,
	'featured' => 3,
	'topics'   => 6,
	'tags'     => 12,
);

$latest = get_posts( array(
	'post_type'      => 'teaching',
	'posts_per_page' => $limits['latest'],
	'post_status'    => 'publish',
	'post__not_in'   => $current_id ? array( $current_id ) : array(),
	'meta_key'       => '_wommi_teaching_date',
	'orderby'        => array( 'meta_value' => 'DESC', 'date' => 'DESC' ),
	'no_found_rows'  => true,
) );

$featured = get_posts( array(
	'post_type'      => 'teaching',
	'posts_per_page' => $limits['featured'],
	'post_status'    => 'publish',
	'post__not_in'   => $current_id ? array( $current_id ) : array(),
	'meta_key'       => '_wommi_teaching_featured',
	'meta_value'     => '1',
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
) );

$topics = get_terms( array(
	'taxonomy'   => 'teaching_category',
	'hide_empty' => true,
	'number'     => $limits['topics'],
	'orderby'    => 'count',
	'order'      => 'DESC',
) );

$tags = get_terms( array(
	'taxonomy'   => 'teaching_tag',
	'hide_empty' => true,
	'number'     => $limits['tags'],
	'orderby'    => 'count',
	'order'      => 'DESC',
) );

$topic_total = wp_count_terms( array( 'taxonomy' => 'teaching_category', 'hide_empty' => true ) );
$has_topics  = $topics && ! is_wp_error( $topics );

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
				<img src="<?php echo esc_url( $photo ?: wommi_image( 'study' ) ); ?>" alt="" width="64" height="64" loading="lazy" decoding="async">
			</a>
			<div>
				<span class="teaching-mini__date"><?php echo esc_html( wommi_teaching_date( $item->ID, 'M j, Y' ) ); ?></span>
				<a class="teaching-mini__title" href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a>
			</div>
		</li>
		<?php
	}
	echo '</ul>';
};
?>
<aside class="teachings-sidebar" aria-label="<?php esc_attr_e( 'Teachings sidebar', 'wommi' ); ?>">
	<section class="teaching-widget">
		<h2 class="teaching-widget__title"><?php esc_html_e( 'Search Teachings', 'wommi' ); ?></h2>
		<form class="teaching-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="sr-only" for="teaching-search-field"><?php esc_html_e( 'Search teachings', 'wommi' ); ?></label>
			<div class="teaching-search__row">
				<input type="search" id="teaching-search-field" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Find a message…', 'wommi' ); ?>" autocomplete="off">
				<input type="hidden" name="post_type" value="teaching">
				<button type="submit"><?php wommi_icon( 'search' ); ?><span class="sr-only"><?php esc_html_e( 'Search', 'wommi' ); ?></span></button>
			</div>
		</form>
	</section>

	<section class="teaching-widget">
		<h2 class="teaching-widget__title"><?php esc_html_e( 'Latest Teachings', 'wommi' ); ?></h2>
		<?php if ( $latest ) : ?>
			<?php $render_list( $latest ); ?>
			<?php if ( $current_id ) : ?>
				<a class="text-link teaching-widget__link" href="<?php echo esc_url( get_post_type_archive_link( 'teaching' ) ); ?>"><?php esc_html_e( 'All Teachings', 'wommi' ); ?><?php wommi_icon( 'arrow' ); ?></a>
			<?php endif; ?>
		<?php else : ?>
			<p class="teaching-widget__empty"><?php esc_html_e( 'New teachings will appear here.', 'wommi' ); ?></p>
		<?php endif; ?>
	</section>

	<section class="teaching-widget teaching-widget--featured">
		<h2 class="teaching-widget__title"><?php esc_html_e( 'Featured Teachings', 'wommi' ); ?></h2>
		<p class="teaching-widget__note"><?php esc_html_e( 'Selected by the pastor.', 'wommi' ); ?></p>
		<?php if ( $featured ) : ?>
			<?php $render_list( $featured ); ?>
		<?php else : ?>
			<p class="teaching-widget__empty"><?php esc_html_e( 'The pastor’s featured teachings will appear here.', 'wommi' ); ?></p>
		<?php endif; ?>
	</section>

	<section class="teaching-widget">
		<h2 class="teaching-widget__title"><?php esc_html_e( 'Topics', 'wommi' ); ?></h2>
		<?php if ( $has_topics ) : ?>
			<ul class="teaching-topics">
				<?php foreach ( $topics as $topic ) : ?>
					<li><a href="<?php echo esc_url( get_term_link( $topic ) ); ?>"><span><?php echo esc_html( $topic->name ); ?></span><span><?php echo esc_html( number_format_i18n( $topic->count ) ); ?></span></a></li>
				<?php endforeach; ?>
			</ul>
			<?php if ( ! is_wp_error( $topic_total ) && $topic_total > $limits['topics'] ) : ?>
				<a class="text-link teaching-widget__link" href="<?php echo esc_url( get_post_type_archive_link( 'teaching' ) ); ?>"><?php esc_html_e( 'All Topics', 'wommi' ); ?><?php wommi_icon( 'arrow' ); ?></a>
			<?php endif; ?>
		<?php else : ?>
			<p class="teaching-widget__empty"><?php esc_html_e( 'Topics will appear as teachings are added.', 'wommi' ); ?></p>
		<?php endif; ?>
	</section>

	<section class="teaching-widget">
		<h2 class="teaching-widget__title"><?php esc_html_e( 'Tags', 'wommi' ); ?></h2>
		<?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
			<div class="teaching-tag-cloud">
				<?php foreach ( $tags as $tag ) : ?>
					<a href="<?php echo esc_url( get_term_link( $tag ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="teaching-widget__empty"><?php esc_html_e( 'Tags will appear as teachings are added.', 'wommi' ); ?></p>
		<?php endif; ?>
	</section>
</aside>
