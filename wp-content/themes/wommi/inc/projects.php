<?php
/** Vision projects post type, archive, and helper functions. */
defined( 'ABSPATH' ) || exit;

/** Register the vision_project post type. */
function wommi_register_projects() {
	$labels = array(
		'name'               => __( 'Vision Projects', 'wommi' ),
		'singular_name'      => __( 'Vision Project', 'wommi' ),
		'add_new'            => __( 'Add Project', 'wommi' ),
		'add_new_item'       => __( 'Add New Vision Project', 'wommi' ),
		'edit_item'          => __( 'Edit Vision Project', 'wommi' ),
		'new_item'           => __( 'New Vision Project', 'wommi' ),
		'view_item'          => __( 'View Vision Project', 'wommi' ),
		'search_items'       => __( 'Search Vision Projects', 'wommi' ),
		'not_found'          => __( 'No vision projects found', 'wommi' ),
		'not_found_in_trash' => __( 'No vision projects found in Trash', 'wommi' ),
		'all_items'          => __( 'All Vision Projects', 'wommi' ),
		'archives'           => __( 'Vision Project Archives', 'wommi' ),
		'insert_into_item'   => __( 'Insert into vision project', 'wommi' ),
		'uploaded_to_this_item' => __( 'Uploaded to this vision project', 'wommi' ),
		'featured_image'     => __( 'Project image', 'wommi' ),
		'set_featured_image' => __( 'Set project image', 'wommi' ),
		'filter_items_list'  => __( 'Filter projects list', 'wommi' ),
		'items_list_navigation' => __( 'Projects list navigation', 'wommi' ),
	);

	register_post_type( 'vision_project', array(
		'label'      => __( 'Vision Projects', 'wommi' ),
		'labels'     => $labels,
		'public'     => true,
		'has_archive' => 'projects',
		'rewrite'    => array( 'slug' => 'projects', 'with_front' => false ),
		'supports'   => array( 'title', 'editor', 'thumbnail', 'revisions' ),
		'show_in_rest' => true,
		'menu_icon'  => 'dashicons-layout',
		'menu_position' => 25,
	) );
}
add_action( 'init', 'wommi_register_projects' );

/** Flush rewrite rules once per theme version so /projects/ works after deploy. */
function wommi_projects_flush_rewrites() {
	$version = wp_get_theme()->get( 'Version' );
	if ( get_option( 'wommi_projects_rewrite' ) === $version ) {
		return;
	}
	flush_rewrite_rules( false );
	update_option( 'wommi_projects_rewrite', $version );
}
add_action( 'init', 'wommi_projects_flush_rewrites', 99 );

/** Get published vision projects, newest first by menu order then date. */
function wommi_get_projects( $args = array() ) {
	$defaults = array(
		'post_type'      => 'vision_project',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'no_found_rows'  => true,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	);
	$args = array_merge( $defaults, $args );
	return get_posts( $args );
}
