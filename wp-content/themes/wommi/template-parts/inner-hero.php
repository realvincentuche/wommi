<?php
/** Shared photo banner for pages other than the homepage. */
defined( 'ABSPATH' ) || exit;

if ( is_front_page() ) {
	return;
}

$title = __( 'Articles', 'wommi' );
$kicker = '';
$kicker_url = '';
$intro = '';
$show_home = true;
$photo = 'worship';
$page = get_queried_object();
$featured_image_id = 0;

if ( is_404() ) {
	$title = __( 'Page not found', 'wommi' );
} elseif ( is_search() ) {
	/* translators: %s is the search query. */
	$title = sprintf( __( 'Search results for “%s”', 'wommi' ), get_search_query( false ) );
	if ( 'teaching' === get_query_var( 'post_type' ) ) {
		$kicker    = __( 'Teachings', 'wommi' );
		$show_home = false;
	}
	$photo = 'study';
} elseif ( is_post_type_archive( 'teaching' ) ) {
	$title = __( 'Teachings', 'wommi' );
	$kicker = __( 'Food for Your Soul', 'wommi' );
	$intro = __( 'Teachings that encourage, inspire, and build your faith. Listen, watch, or read at your own pace.', 'wommi' );
	$show_home = false;
	$photo = 'study';
} elseif ( is_tax( array( 'teaching_category', 'teaching_tag' ) ) ) {
	$term = get_queried_object();
	$title = $term instanceof WP_Term ? $term->name : __( 'Teachings', 'wommi' );
	$kicker = is_tax( 'teaching_category' ) ? __( 'Topics', 'wommi' ) : __( 'Tags', 'wommi' );
	$intro = $term instanceof WP_Term ? $term->description : '';
	$show_home = false;
	$photo = 'study';
} elseif ( is_category() ) {
	$term = get_queried_object();
	$resource_categories = wommi_resource_categories();
	$title = $term instanceof WP_Term && isset( $resource_categories[ $term->slug ] )
		? __( $resource_categories[ $term->slug ][0], 'wommi' )
		: ( $term instanceof WP_Term ? $term->name : __( 'Resources', 'wommi' ) );
	$kicker = $term instanceof WP_Term && isset( $resource_categories[ $term->slug ] ) ? __( 'Resources', 'wommi' ) : __( 'Articles', 'wommi' );
	if ( $term instanceof WP_Term && isset( $resource_categories[ $term->slug ] ) ) {
		$show_home = false;
	}
	$intro = $term instanceof WP_Term && $term->description ? $term->description : '';
	$photo = 'study';
} elseif ( is_archive() ) {
	$title = wp_strip_all_tags( get_the_archive_title() );
	$photo = 'study';
} elseif ( $page instanceof WP_Post ) {
	$page_titles = wommi_required_pages();
	$title = isset( $page_titles[ $page->post_name ] ) ? __( $page_titles[ $page->post_name ], 'wommi' ) : get_the_title( $page );
	$project_slug = wommi_current_project_slug();
	$show_home = ! is_singular( 'teaching' ) && ! is_page( 'vision-projects' ) && ! is_page( 'join-vision-project' ) && ! $project_slug;
	$photos = array(
		'about'           => 'community',
		'ministry'        => 'partner',
		'vision-projects' => 'outreach',
		'visit'           => 'worship',
		'archives'        => 'study',
		'give'            => 'outreach',
		'contact'         => 'fellowship',
		'prayer-request'  => 'prayer',
		'partner'             => 'partner',
		'invite'              => 'worship',
		'connect'             => 'fellowship',
		'join-vision-project' => 'partner',
	);
	$photo = $photos[ $page->post_name ] ?? ( is_page() ? 'worship' : 'study' );
	if ( ! post_password_required( $page ) ) {
		$featured_image_id = get_post_thumbnail_id( $page );
	}
	if ( is_page( 'vision-projects' ) ) {
		$title  = __( 'Vision Projects', 'wommi' );
		$kicker = __( 'Odinaka Agummadu Ministries', 'wommi' );
		$intro  = __( 'Put God’s Word to work. Explore our outreach, discipleship, and ministry initiatives.', 'wommi' );
	} elseif ( is_page( 'visit' ) ) {
		$kicker = __( 'Word of Mouth Ministry International', 'wommi' );
		$intro  = __( 'Join us for worship in York. Find the weekly schedule, directions, and the steps to becoming a member.', 'wommi' );
	} elseif ( is_page( 'join-vision-project' ) ) {
		$kicker = __( 'Odinaka Agummadu Ministries', 'wommi' );
		$intro  = __( 'Choose a Vision Project and share your details below to get involved.', 'wommi' );
	} elseif ( is_page( 'prayer-request' ) ) {
		$intro = __( 'We believe in the power of prayer. Share your need and our prayer ministers will stand with you.', 'wommi' );
	} elseif ( is_page( 'partner' ) ) {
		$intro = __( 'Join us in spreading the true Gospel and serving our communities.', 'wommi' );
	} elseif ( is_page( 'invite' ) ) {
		$intro = __( 'Our evangelists are available for praise, preaching, or teaching at your church or ministry.', 'wommi' );
	} elseif ( is_page( 'archives' ) ) {
		$title = __( 'Resources', 'wommi' );
		$kicker = __( 'Explore and Grow', 'wommi' );
		$intro = __( 'Explore teachings, articles, testimonies, and spiritual materials to strengthen your walk with God.', 'wommi' );
		$show_home = false;
	} elseif ( is_page( 'connect' ) ) {
		$title = __( 'Connect With Us', 'wommi' );
		$kicker = __( 'Your Next Step', 'wommi' );
		$intro = __( 'If you have prayed to receive salvation, we would be glad to walk with you as you begin your life in Christ.', 'wommi' );
	} elseif ( $project_slug ) {
		$project    = wommi_project_details()[ $project_slug ];
		$kicker     = __( 'All Vision Projects', 'wommi' );
		$kicker_url = wommi_page_url( 'vision-projects' );
		$intro      = has_excerpt( $page ) ? get_the_excerpt( $page ) : $project['excerpt'];
		$photo      = $project['banner_image'];
	}
}

$banner = $featured_image_id ? wp_get_attachment_image_src( $featured_image_id, 'full' ) : false;
if ( ! $banner ) {
	$path = str_starts_with( $photo, 'projects/' ) ? 'assets/images/' . $photo . '.webp' : 'assets/images/banners/' . $photo . '.webp';
	$file = get_theme_file_path( $path );
	$dimensions = wp_getimagesize( $file );
	if ( $dimensions ) {
		$banner = array( add_query_arg( 'ver', filemtime( $file ), get_theme_file_uri( $path ) ), $dimensions[0], $dimensions[1] );
	}
}
?>
<header class="inner-hero brush-bottom">
	<?php if ( $banner ) : ?>
		<img
			class="inner-hero__image"
			src="<?php echo esc_url( $banner[0] ); ?>"
			alt=""
			width="<?php echo esc_attr( $banner[1] ); ?>"
			height="<?php echo esc_attr( $banner[2] ); ?>"
			style="<?php echo esc_attr( sprintf( '--banner-width: %dpx; --banner-height: %dpx;', $banner[1], $banner[2] ) ); ?>"
			fetchpriority="high"
			decoding="async"
		>
	<?php endif; ?>
	<div class="wrap inner-hero__body">
		<?php if ( $show_home ) : ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'wommi' ); ?></a><?php endif; ?>
		<?php if ( $kicker ) : ?>
			<p class="kicker"><?php wommi_icon( 'cross' ); ?><?php if ( $kicker_url ) : ?><a href="<?php echo esc_url( $kicker_url ); ?>"><?php echo esc_html( $kicker ); ?></a><?php else : ?><?php echo esc_html( $kicker ); ?><?php endif; ?></p>
		<?php endif; ?>
		<h1><?php echo esc_html( $title ?: __( 'Untitled', 'wommi' ) ); ?></h1>
		<?php if ( $intro ) : ?><div class="inner-hero__intro"><?php echo wp_kses_post( $intro ); ?></div><?php endif; ?>
	</div>
</header>
