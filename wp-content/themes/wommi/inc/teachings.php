<?php
/** Teachings custom post type, media fields, and archive helpers. */
defined( 'ABSPATH' ) || exit;

function wommi_register_teachings() {
	$labels = array(
		'name'               => __( 'Teachings', 'wommi' ),
		'singular_name'      => __( 'Teaching', 'wommi' ),
		'menu_name'          => __( 'Teachings', 'wommi' ),
		'add_new'            => __( 'Add Teaching', 'wommi' ),
		'add_new_item'       => __( 'Add New Teaching', 'wommi' ),
		'edit_item'          => __( 'Edit Teaching', 'wommi' ),
		'new_item'           => __( 'New Teaching', 'wommi' ),
		'view_item'          => __( 'View Teaching', 'wommi' ),
		'view_items'         => __( 'View Teachings', 'wommi' ),
		'search_items'       => __( 'Search Teachings', 'wommi' ),
		'not_found'          => __( 'No teachings found.', 'wommi' ),
		'not_found_in_trash' => __( 'No teachings found in Trash.', 'wommi' ),
		'all_items'          => __( 'All Teachings', 'wommi' ),
		'archives'           => __( 'Teaching Archive', 'wommi' ),
		'featured_image'     => __( 'Teaching photo', 'wommi' ),
		'set_featured_image' => __( 'Set teaching photo', 'wommi' ),
		'remove_featured_image' => __( 'Remove teaching photo', 'wommi' ),
		'use_featured_image' => __( 'Use as teaching photo', 'wommi' ),
	);

	register_post_type( 'teaching', array(
		'labels'             => $labels,
		'public'             => true,
		'show_in_rest'       => true,
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-megaphone',
		'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'has_archive'        => 'teachings',
		'rewrite'            => array( 'slug' => 'teachings', 'with_front' => false ),
		'capability_type'    => 'post',
		'hierarchical'       => false,
	) );

	register_taxonomy( 'teaching_category', 'teaching', array(
		'labels'            => array(
			'name'          => __( 'Topics', 'wommi' ),
			'singular_name' => __( 'Topic', 'wommi' ),
			'search_items'  => __( 'Search Topics', 'wommi' ),
			'all_items'     => __( 'All Topics', 'wommi' ),
			'edit_item'     => __( 'Edit Topic', 'wommi' ),
			'update_item'   => __( 'Update Topic', 'wommi' ),
			'add_new_item'  => __( 'Add New Topic', 'wommi' ),
			'new_item_name' => __( 'New Topic Name', 'wommi' ),
			'menu_name'     => __( 'Topics', 'wommi' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'teaching-category', 'with_front' => false ),
	) );

	register_taxonomy( 'teaching_tag', 'teaching', array(
		'labels'            => array(
			'name'          => __( 'Teaching Tags', 'wommi' ),
			'singular_name' => __( 'Teaching Tag', 'wommi' ),
			'search_items'  => __( 'Search Teaching Tags', 'wommi' ),
			'all_items'     => __( 'All Teaching Tags', 'wommi' ),
			'edit_item'     => __( 'Edit Teaching Tag', 'wommi' ),
			'update_item'   => __( 'Update Teaching Tag', 'wommi' ),
			'add_new_item'  => __( 'Add New Teaching Tag', 'wommi' ),
			'new_item_name' => __( 'New Teaching Tag Name', 'wommi' ),
			'menu_name'     => __( 'Tags', 'wommi' ),
		),
		'public'            => true,
		'hierarchical'      => false,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'teaching-tag', 'with_front' => false ),
	) );
}
add_action( 'init', 'wommi_register_teachings' );

/** Refresh rewrite rules once per theme version so /teachings/ works after deploy. */
function wommi_teachings_flush_rewrites() {
	$version = wp_get_theme()->get( 'Version' );
	if ( get_option( 'wommi_teachings_rewrite' ) === $version ) {
		return;
	}
	flush_rewrite_rules( false );
	update_option( 'wommi_teachings_rewrite', $version );
}
add_action( 'init', 'wommi_teachings_flush_rewrites', 99 );

function wommi_teaching_date( $post_id = 0, $format = '' ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$format  = $format ?: get_option( 'date_format' );
	$date    = get_post_meta( $post_id, '_wommi_teaching_date', true );
	if ( $date ) {
		$parsed = date_create_immutable_from_format( '!Y-m-d', $date, wp_timezone() );
		if ( $parsed ) {
			return $parsed->format( $format );
		}
	}
	$timestamp = get_post_timestamp( $post_id );
	return $timestamp ? wp_date( $format, $timestamp ) : '';
}

/** Featured teachings for the archive strip and the home page, newest teaching first. */
function wommi_featured_teachings( $limit = 8 ) {
	static $cache = array();

	$limit = (int) $limit;
	if ( isset( $cache[ $limit ] ) ) {
		return $cache[ $limit ];
	}

	$posts = get_posts( array(
		'post_type'      => 'teaching',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'meta_key'       => '_wommi_teaching_featured',
		'meta_value'     => '1',
		'no_found_rows'  => true,
	) );

	usort(
		$posts,
		static function ( $a, $b ) {
			return strcmp( wommi_teaching_date( $b->ID, 'Y-m-d' ), wommi_teaching_date( $a->ID, 'Y-m-d' ) );
		}
	);

	$cache[ $limit ] = $limit > 0 ? array_slice( $posts, 0, $limit ) : $posts;

	return $cache[ $limit ];
}

function wommi_is_video_url( $url ) {
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! $host ) {
		return false;
	}
	return (bool) preg_match( '/(^|\.)(youtube\.com|youtu\.be|vimeo\.com)$/i', $host );
}

/** Replace the default "Archives: Teachings" title with the ministry heading. */
function wommi_teaching_archive_title( $title ) {
	if ( is_post_type_archive( 'teaching' ) && ! is_search() ) {
		return __( 'Teachings from Our Pastor', 'wommi' );
	}
	if ( is_tax( array( 'teaching_category', 'teaching_tag' ) ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			return $term->name;
		}
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'wommi_teaching_archive_title' );

function wommi_teaching_document_title( $parts ) {
	if ( is_post_type_archive( 'teaching' ) && ! is_search() ) {
		$parts['title'] = __( 'Teachings from Our Pastor', 'wommi' );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'wommi_teaching_document_title' );

/** Send teaching-only searches through the teachings layout. */
function wommi_teaching_search_template( $template ) {
	if ( is_search() && 'teaching' === get_query_var( 'post_type' ) ) {
		$found = locate_template( 'archive-teaching.php' );
		if ( $found ) {
			return $found;
		}
	}
	return $template;
}
add_filter( 'template_include', 'wommi_teaching_search_template' );

/** Store custom teaching fields. */
function wommi_add_teaching_meta_box() {
	add_meta_box( 'wommi_teaching_details', __( 'Teaching details', 'wommi' ), 'wommi_teaching_meta_box', 'teaching', 'normal', 'high' );
}
add_action( 'add_meta_boxes_teaching', 'wommi_add_teaching_meta_box' );

function wommi_teaching_meta_box( $post ) {
	wp_nonce_field( 'wommi_teaching_save', 'wommi_teaching_nonce' );
	$date      = get_post_meta( $post->ID, '_wommi_teaching_date', true );
	$featured  = get_post_meta( $post->ID, '_wommi_teaching_featured', true );
	$audio_id  = (int) get_post_meta( $post->ID, '_wommi_teaching_audio_id', true );
	$video_id  = (int) get_post_meta( $post->ID, '_wommi_teaching_video_id', true );
	$video_url = get_post_meta( $post->ID, '_wommi_teaching_video_url', true );
	?>
	<div class="wommi-teaching-fields">
		<p>
			<label for="wommi_teaching_date"><strong><?php esc_html_e( 'Date of teaching', 'wommi' ); ?></strong></label><br>
			<input type="date" id="wommi_teaching_date" name="wommi_teaching_date" value="<?php echo esc_attr( $date ); ?>">
			<span class="description"><?php esc_html_e( 'Shown on the teaching page. Leave blank to use the publish date.', 'wommi' ); ?></span>
		</p>
		<p>
			<label><input type="checkbox" name="wommi_teaching_featured" value="1"<?php checked( '1', $featured ); ?>> <strong><?php esc_html_e( 'Feature this teaching', 'wommi' ); ?></strong></label><br>
			<span class="description"><?php esc_html_e( 'Featured teachings appear in the strip on the Teachings page and the home page.', 'wommi' ); ?></span>
		</p>
		<div class="wommi-media-field" data-type="audio">
			<p><strong><?php esc_html_e( 'Audio file', 'wommi' ); ?></strong></p>
			<input type="hidden" id="wommi_teaching_audio_id" name="wommi_teaching_audio_id" value="<?php echo esc_attr( $audio_id ?: '' ); ?>">
			<p>
				<button type="button" class="button wommi-media-select"><?php esc_html_e( 'Select audio', 'wommi' ); ?></button>
				<button type="button" class="button-link wommi-media-remove"<?php echo $audio_id ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove', 'wommi' ); ?></button>
			</p>
			<p class="wommi-media-name description"><?php echo $audio_id ? esc_html( get_the_title( $audio_id ) ) : esc_html__( 'No audio selected.', 'wommi' ); ?></p>
		</div>
		<div class="wommi-media-field" data-type="video">
			<p><strong><?php esc_html_e( 'Video file', 'wommi' ); ?></strong></p>
			<input type="hidden" id="wommi_teaching_video_id" name="wommi_teaching_video_id" value="<?php echo esc_attr( $video_id ?: '' ); ?>">
			<p>
				<button type="button" class="button wommi-media-select"><?php esc_html_e( 'Select video', 'wommi' ); ?></button>
				<button type="button" class="button-link wommi-media-remove"<?php echo $video_id ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove', 'wommi' ); ?></button>
			</p>
			<p class="wommi-media-name description"><?php echo $video_id ? esc_html( get_the_title( $video_id ) ) : esc_html__( 'No video selected.', 'wommi' ); ?></p>
		</div>
		<p>
			<label for="wommi_teaching_video_url"><strong><?php esc_html_e( 'Video link (YouTube or Vimeo)', 'wommi' ); ?></strong></label><br>
			<input type="url" class="widefat" id="wommi_teaching_video_url" name="wommi_teaching_video_url" value="<?php echo esc_attr( $video_url ); ?>" placeholder="https://www.youtube.com/watch?v=...">
			<span class="description"><?php esc_html_e( 'Use this for long videos. When both are set, both players are shown.', 'wommi' ); ?></span>
		</p>
	</div>
	<?php
}

function wommi_teachings_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || 'teaching' !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'wommi-teaching-admin', get_template_directory_uri() . '/assets/js/teaching-admin.js', array( 'jquery' ), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'admin_enqueue_scripts', 'wommi_teachings_admin_assets' );

function wommi_save_teaching_meta( $post_id ) {
	if ( ! isset( $_POST['wommi_teaching_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wommi_teaching_nonce'] ) ), 'wommi_teaching_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$date = isset( $_POST['wommi_teaching_date'] ) ? sanitize_text_field( wp_unslash( $_POST['wommi_teaching_date'] ) ) : '';
	if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		list( $year, $month, $day ) = array_map( 'intval', explode( '-', $date ) );
		if ( ! checkdate( $month, $day, $year ) ) {
			$date = '';
		}
	} else {
		$date = '';
	}
	if ( $date ) {
		update_post_meta( $post_id, '_wommi_teaching_date', $date );
	} else {
		delete_post_meta( $post_id, '_wommi_teaching_date' );
	}

	foreach ( array( 'audio' => '_wommi_teaching_audio_id', 'video' => '_wommi_teaching_video_id' ) as $key => $meta_key ) {
		$attachment_id = isset( $_POST[ 'wommi_teaching_' . $key . '_id' ] ) ? absint( $_POST[ 'wommi_teaching_' . $key . '_id' ] ) : 0;
		if ( $attachment_id && 'attachment' === get_post_type( $attachment_id ) ) {
			update_post_meta( $post_id, $meta_key, $attachment_id );
		} else {
			delete_post_meta( $post_id, $meta_key );
		}
	}

	$video_url = isset( $_POST['wommi_teaching_video_url'] ) ? esc_url_raw( wp_unslash( $_POST['wommi_teaching_video_url'] ) ) : '';
	if ( $video_url && ! wommi_is_video_url( $video_url ) ) {
		$video_url = '';
	}
	if ( $video_url ) {
		update_post_meta( $post_id, '_wommi_teaching_video_url', $video_url );
	} else {
		delete_post_meta( $post_id, '_wommi_teaching_video_url' );
	}

	if ( isset( $_POST['wommi_teaching_featured'] ) ) {
		update_post_meta( $post_id, '_wommi_teaching_featured', '1' );
	} else {
		delete_post_meta( $post_id, '_wommi_teaching_featured' );
	}
}
add_action( 'save_post_teaching', 'wommi_save_teaching_meta' );

/** Every teaching gets a date, even when saved through the REST API. */
function wommi_teaching_default_date( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
		return;
	}
	if ( 'publish' !== get_post_status( $post_id ) ) {
		return;
	}
	if ( get_post_meta( $post_id, '_wommi_teaching_date', true ) ) {
		return;
	}
	$date = get_the_date( 'Y-m-d', $post_id );
	if ( $date ) {
		update_post_meta( $post_id, '_wommi_teaching_date', $date );
	}
}
add_action( 'save_post_teaching', 'wommi_teaching_default_date', 20 );

function wommi_teaching_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['teaching_photo']    = __( 'Photo', 'wommi' );
			$new['teaching_date']     = __( 'Teaching date', 'wommi' );
			$new['teaching_featured'] = __( 'Featured', 'wommi' );
			$new['teaching_audio']    = __( 'Audio', 'wommi' );
			$new['teaching_video']    = __( 'Video', 'wommi' );
		}
	}
	return $new;
}
add_filter( 'manage_teaching_posts_columns', 'wommi_teaching_columns' );

function wommi_teaching_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'teaching_photo':
			echo get_the_post_thumbnail( $post_id, array( 60, 60 ) ) ?: '&mdash;';
			break;
		case 'teaching_date':
			echo esc_html( wommi_teaching_date( $post_id ) ?: '&mdash;' );
			break;
		case 'teaching_featured':
			echo '1' === get_post_meta( $post_id, '_wommi_teaching_featured', true ) ? esc_html__( 'Featured', 'wommi' ) : '&mdash;';
			break;
		case 'teaching_audio':
			$audio_id = (int) get_post_meta( $post_id, '_wommi_teaching_audio_id', true );
			echo $audio_id && wp_attachment_is( 'audio', $audio_id ) ? esc_html__( 'Audio', 'wommi' ) : '&mdash;';
			break;
		case 'teaching_video':
			$video_id  = (int) get_post_meta( $post_id, '_wommi_teaching_video_id', true );
			$video_url = get_post_meta( $post_id, '_wommi_teaching_video_url', true );
			echo ( $video_url || ( $video_id && wp_attachment_is( 'video', $video_id ) ) ) ? esc_html__( 'Video', 'wommi' ) : '&mdash;';
			break;
	}
}
add_action( 'manage_teaching_posts_custom_column', 'wommi_teaching_column_content', 10, 2 );

function wommi_teaching_sortable_columns( $columns ) {
	$columns['teaching_date'] = 'teaching_date';
	return $columns;
}
add_filter( 'manage_edit-teaching_sortable_columns', 'wommi_teaching_sortable_columns' );

function wommi_teaching_admin_order( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'teaching' !== $query->get( 'post_type' ) ) {
		return;
	}
	if ( 'teaching_date' === $query->get( 'orderby' ) ) {
		$query->set( 'meta_key', '_wommi_teaching_date' );
		$query->set( 'orderby', 'meta_value' );
	}
}
add_action( 'pre_get_posts', 'wommi_teaching_admin_order' );

/** Newest teaching date first on the archive and taxonomy pages. */
function wommi_teaching_archive_order( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'teaching' ) || $query->is_tax( array( 'teaching_category', 'teaching_tag' ) ) ) {
		$query->set( 'meta_key', '_wommi_teaching_date' );
		$query->set( 'orderby', array( 'meta_value' => 'DESC', 'date' => 'DESC' ) );
		$query->set( 'posts_per_page', 12 );
	}
}
add_action( 'pre_get_posts', 'wommi_teaching_archive_order' );
