<?php
/** Shared photo banner for pages other than the homepage. */
defined( 'ABSPATH' ) || exit;

if ( is_front_page() ) {
	return;
}

$title = __( 'Articles', 'wommi' );
$photo = 'worship';
$page = get_queried_object();
$featured_image_id = 0;

if ( is_404() ) {
	$title = __( 'Page not found', 'wommi' );
} elseif ( is_search() ) {
	/* translators: %s is the search query. */
	$title = sprintf( __( 'Search results for “%s”', 'wommi' ), get_search_query( false ) );
	$photo = 'study';
} elseif ( is_archive() ) {
	$title = wp_strip_all_tags( get_the_archive_title() );
	$photo = 'study';
} elseif ( $page instanceof WP_Post ) {
	$title = get_the_title( $page );
	$photos = array(
		'about'           => 'community',
		'ministry'        => 'partner',
		'vision-projects' => 'outreach',
		'visit'           => 'worship',
		'archives'        => 'study',
		'give'            => 'outreach',
		'contact'         => 'fellowship',
		'prayer-request'  => 'prayer',
		'partner'         => 'partner',
		'invite'          => 'worship',
		'connect'         => 'fellowship',
	);
	$photo = $photos[ $page->post_name ] ?? ( is_page() ? 'worship' : 'study' );
	if ( ! post_password_required( $page ) ) {
		$featured_image_id = get_post_thumbnail_id( $page );
	}
}

$banner = $featured_image_id ? wp_get_attachment_image_src( $featured_image_id, 'full' ) : false;
if ( ! $banner ) {
	$path = 'assets/images/banners/' . $photo . '.webp';
	$dimensions = wp_getimagesize( get_theme_file_path( $path ) );
	if ( $dimensions ) {
		$banner = array( get_theme_file_uri( $path ), $dimensions[0], $dimensions[1] );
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
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'wommi' ); ?></a>
		<h1><?php echo esc_html( $title ?: __( 'Untitled', 'wommi' ) ); ?></h1>
	</div>
</header>
