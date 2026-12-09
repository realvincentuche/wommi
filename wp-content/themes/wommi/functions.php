<?php
/** Wommi theme setup and template helpers. */
defined( 'ABSPATH' ) || exit;

require_once get_template_directory() . '/inc/content.php';
require_once get_template_directory() . '/inc/teachings.php';
require_once get_template_directory() . '/inc/projects.php';
require_once get_template_directory() . '/inc/giving.php';
require_once get_template_directory() . '/inc/engagement.php';

function wommi_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary menu', 'wommi' ), 'footer' => __( 'Footer menu', 'wommi' ) ) );
}
add_action( 'after_setup_theme', 'wommi_setup' );

function wommi_theme_site_icon() {
	remove_action( 'wp_head', 'wp_site_icon', 99 );
	add_action( 'wp_head', 'wommi_print_site_icon', 99 );
}
add_action( 'after_setup_theme', 'wommi_theme_site_icon', 20 );

function wommi_print_site_icon() {
	$icon_url = get_theme_file_uri( 'assets/images/wommi-favicon.png' );
	echo '<link rel="icon" href="' . esc_url( $icon_url ) . '" type="image/png" sizes="512x512">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $icon_url ) . '">' . "\n";
}

function wommi_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'wommi-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'wommi-style', get_stylesheet_uri(), array(), $version );
	wp_enqueue_style( 'wommi-main', get_template_directory_uri() . '/assets/css/main.css', array( 'wommi-style', 'wommi-fonts' ), $version );
	wp_enqueue_script( 'wommi-main', get_template_directory_uri() . '/assets/js/main.js', array(), $version, true );
}
add_action( 'wp_enqueue_scripts', 'wommi_assets' );

function wommi_page_url( $slug = 'home', $section = '' ) {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page ) . ( $section ? '#' . $section : '' );
	}
	$fallbacks = array( 'about' => 'about', 'ministry' => 'ministry', 'vision-projects' => 'projects', 'visit' => 'visit', 'archives' => 'resources', 'give' => 'giving', 'contact' => 'contact' );
	return home_url( '/#' . ( $fallbacks[ $slug ] ?? 'contact' ) );
}

function wommi_image( $name, $extension = 'webp' ) {
	$relative = 'assets/images/' . $name . '.' . $extension;
	$path     = get_theme_file_path( $relative );
	$url      = get_theme_file_uri( $relative );
	return file_exists( $path ) ? add_query_arg( 'ver', filemtime( $path ), $url ) : $url;
}

function wommi_menu_fallback( $args = array() ) {
	$location = $args['theme_location'] ?? '';
	$items    = 'primary' === $location
		? array( 'about' => 'Who We Are', 'ministry' => 'Our Ministry', 'vision-projects' => 'Vision Projects', 'archives' => 'Resources', 'give' => 'Give', 'contact' => 'Contact Us' )
		: array( 'home' => 'Home', 'about' => 'Who We Are', 'ministry' => 'Our Ministry', 'vision-projects' => 'Vision Projects', 'archives' => 'Resources', 'contact' => 'Contact Us' );
	$ministry_links = array( 'prayer-request' => 'Prayer Request', 'partner' => 'Partner With Us', 'invite' => 'Invite Us to Minister' );
	$project_links  = array();
	foreach ( wommi_project_details() as $project_slug => $project ) {
		$project_links[ $project_slug ] = $project['title'];
	}
	$resource_links = array(
		'teachings'  => array( 'Teachings', get_post_type_archive_link( 'teaching' ) ),
		'articles'   => array( 'Articles', wommi_resource_category_url( 'articles' ) ),
		'testimonies' => array( 'Testimonies', wommi_resource_category_url( 'testimonies' ) ),
		'materials'  => array( 'Spiritual Materials', wommi_resource_category_url( 'spiritual-materials' ) ),
	);
	$has_submenus = 'primary' === $location && 1 !== (int) ( $args['depth'] ?? 1 );
	echo '<ul class="menu">';
	foreach ( $items as $slug => $label ) {
		$is_projects = 'vision-projects' === $slug;
		$page        = 'home' === $slug ? null : get_page_by_path( $slug );
		$url         = wommi_page_url( $slug );
		if ( $is_projects ) {
			$current = is_page( 'vision-projects' ) || '' !== wommi_current_project_slug();
		} else {
			$current = 'home' === $slug ? is_front_page() : ( $page && is_page( $page->ID ) );
		}
		$has_children = $has_submenus && in_array( $slug, array( 'ministry', 'vision-projects', 'archives' ), true );
		printf( '<li%s><a href="%s"%s>%s</a>', $has_children ? ' class="menu-item-has-children"' : '', esc_url( $url ), $current ? ' aria-current="page"' : '', esc_html( $label ) );
		if ( $has_children ) {
			echo '<ul class="sub-menu">';
			if ( $is_projects ) {
				foreach ( $project_links as $child_slug => $child_label ) {
					printf( '<li><a href="%s"%s>%s</a></li>', esc_url( wommi_project_url( $child_slug ) ), wommi_current_project_slug() === $child_slug ? ' aria-current="page"' : '', esc_html( $child_label ) );
				}
			} elseif ( 'archives' === $slug ) {
				foreach ( $resource_links as $child_slug => $resource ) {
					$is_current = 'teachings' === $child_slug && ( is_post_type_archive( 'teaching' ) || is_singular( 'teaching' ) || is_tax( array( 'teaching_category', 'teaching_tag' ) ) );
					$is_current = $is_current || ( 'articles' === $child_slug && is_category( 'articles' ) );
					$is_current = $is_current || ( 'testimonies' === $child_slug && is_category( 'testimonies' ) );
					$is_current = $is_current || ( 'materials' === $child_slug && is_category( 'spiritual-materials' ) );
					printf( '<li><a href="%s"%s>%s</a></li>', esc_url( $resource[1] ), $is_current ? ' aria-current="page"' : '', esc_html( $resource[0] ) );
				}
			} else {
				foreach ( $ministry_links as $child_slug => $child_label ) {
					$child = get_page_by_path( $child_slug );
					printf( '<li><a href="%s"%s>%s</a></li>', esc_url( wommi_page_url( $child_slug ) ), $child && is_page( $child->ID ) ? ' aria-current="page"' : '', esc_html( $child_label ) );
				}
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

function wommi_header_menu( $menu_id ) {
	wp_nav_menu( array(
		'theme_location' => 'primary',
		'container'      => false,
		'fallback_cb'    => 'wommi_menu_fallback',
		'menu_id'        => $menu_id,
		'menu_class'     => 'menu',
		'depth'          => 2,
	) );
}

function wommi_header_menu_item_id( $id, $item, $args ) {
	if ( in_array( $args->menu_id, array( 'header-links', 'panel-links' ), true ) ) {
		return $id ? $args->menu_id . '-' . $id : '';
	}
	return $id;
}
add_filter( 'nav_menu_item_id', 'wommi_header_menu_item_id', 10, 3 );

function wommi_header_visit_details( $show_location = true ) {
	$visit_url = wommi_page_url( 'visit' );
	?>
	<?php if ( $show_location ) : ?>
		<a class="header-location" href="<?php echo esc_url( $visit_url ); ?>">
			<span class="header-location__icon"><?php wommi_icon( 'pin' ); ?></span>
			<span><small>Visit us in</small><strong>York, Pennsylvania</strong></span>
		</a>
	<?php endif; ?>
	<div class="header-cta"><?php wommi_button( 'Plan a Visit', $visit_url ); ?></div>
	<?php
}

function wommi_required_pages() {
	return array(
		'home' => 'Home',
		'about' => 'Who We Are',
		'ministry' => 'Our Ministry',
		'vision-projects' => 'Vision Projects',
		'visit' => 'Plan a Visit',
		'archives' => 'Resources',
		'give' => 'Give',
		'contact' => 'Contact Us',
		'prayer-request' => 'Prayer Request',
		'partner' => 'Partner With Us',
		'invite' => 'Invite Us to Minister',
		'connect' => 'Connect With Us',
		'join-vision-project' => 'Join a Vision Project',
	);
}

function wommi_customize( $customizer ) {
	$customizer->add_section( 'wommi_social', array( 'title' => __( 'WOMMI Social Profiles', 'wommi' ) ) );
	foreach ( array( 'youtube_url' => 'YouTube URL', 'facebook_url' => 'Facebook URL', 'instagram_url' => 'Instagram URL' ) as $key => $label ) {
		$customizer->add_setting( 'wommi_' . $key, array( 'sanitize_callback' => 'esc_url_raw' ) );
		$customizer->add_control( 'wommi_' . $key, array( 'section' => 'wommi_social', 'label' => $label, 'type' => 'url' ) );
	}
	$customizer->add_section( 'wommi_contact', array( 'title' => __( 'WOMMI Contact Details', 'wommi' ) ) );
	$customizer->add_setting( 'wommi_public_email', array( 'default' => wommi_church_details()['email'], 'sanitize_callback' => 'sanitize_email' ) );
	$customizer->add_control( 'wommi_public_email', array( 'section' => 'wommi_contact', 'label' => __( 'Public email address', 'wommi' ), 'type' => 'email' ) );
	$customizer->add_setting( 'wommi_public_phone', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	$customizer->add_control( 'wommi_public_phone', array( 'section' => 'wommi_contact', 'label' => __( 'Public phone number', 'wommi' ), 'type' => 'tel' ) );
}
add_action( 'customize_register', 'wommi_customize' );

function wommi_social_profile_url( $key ) {
	return get_theme_mod( 'wommi_' . $key, '' );
}

function wommi_normalize_menu_labels( $items, $args ) {
	if ( empty( $args->theme_location ) || ! in_array( $args->theme_location, array( 'primary', 'footer' ), true ) ) {
		return $items;
	}
	$page_labels = wommi_required_pages();
	$title_aliases = array();
	foreach ( $page_labels as $page_label ) {
		$title_aliases[ strtolower( $page_label ) ] = $page_label;
	}
	foreach ( wommi_resource_categories() as $resource ) {
		$title_aliases[ strtolower( $resource[0] ) ] = $resource[0];
	}
	$title_aliases = array_merge( $title_aliases, array(
		'ministry' => 'Our Ministry',
		'projects' => 'Vision Projects',
		'archives' => 'Resources',
		'messages' => 'Teachings',
		'messages from our pastor' => 'Teachings',
		'plan visit' => 'Plan a Visit',
		'giving' => 'Give',
		'contact' => 'Contact Us',
		'prayer' => 'Prayer Request',
		'partner' => 'Partner With Us',
		'invite' => 'Invite Us to Minister',
		'connect' => 'Connect With Us',
	) );
	$resource_parent_ids = array();
	foreach ( $items as $item ) {
		$page = 'page' === $item->object ? get_post( $item->object_id ) : null;
		if ( $page && isset( $page_labels[ $page->post_name ] ) ) {
			$item->title = __( $page_labels[ $page->post_name ], 'wommi' );
		}
		$label = strtolower( trim( wp_strip_all_tags( $item->title ) ) );
		if ( isset( $title_aliases[ $label ] ) ) {
			$item->title = __( $title_aliases[ $label ], 'wommi' );
			$label = strtolower( $title_aliases[ $label ] );
		}
		if ( ( $page && 'archives' === $page->post_name ) || 'resources' === $label ) {
			$resource_parent_ids[] = (int) $item->ID;
		}
	}
	if ( 'primary' !== $args->theme_location ) {
		return $items;
	}
	$items = array_values( array_filter( $items, function ( $item ) {
		$page = 'page' === $item->object ? get_post( $item->object_id ) : null;
		return ! ( ( $page instanceof WP_Post && 'visit' === $page->post_name ) || 'plan a visit' === strtolower( trim( wp_strip_all_tags( $item->title ) ) ) );
	} ) );
	$resource_targets = array(
		'teachings' => get_post_type_archive_link( 'teaching' ),
		'articles' => wommi_resource_category_url( 'articles' ),
		'testimonies' => wommi_resource_category_url( 'testimonies' ),
		'spiritual materials' => wommi_resource_category_url( 'spiritual-materials' ),
	);
	foreach ( $items as $item ) {
		if ( ! in_array( (int) $item->menu_item_parent, $resource_parent_ids, true ) ) {
			continue;
		}
		$label = strtolower( trim( wp_strip_all_tags( $item->title ) ) );
		if ( isset( $resource_targets[ $label ] ) && $resource_targets[ $label ] ) {
			$item->url = $resource_targets[ $label ];
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'wommi_normalize_menu_labels', 10, 2 );

function wommi_canonical_page_document_title( $parts ) {
	if ( is_category() ) {
		$term = get_queried_object();
		$resource_categories = wommi_resource_categories();
		if ( $term instanceof WP_Term && isset( $resource_categories[ $term->slug ] ) ) {
			$parts['title'] = __( $resource_categories[ $term->slug ][0], 'wommi' );
		}
		return $parts;
	}
	if ( ! is_page() ) {
		return $parts;
	}
	$page = get_queried_object();
	$titles = wommi_required_pages();
	if ( $page instanceof WP_Post && isset( $titles[ $page->post_name ] ) ) {
		$parts['title'] = __( $titles[ $page->post_name ], 'wommi' );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'wommi_canonical_page_document_title', 20 );

function wommi_seed_pages() {
	$ids = array();
	foreach ( wommi_required_pages() as $slug => $title ) {
		$page = get_page_by_path( $slug );
		$id = $page ? $page->ID : wp_insert_post( array( 'post_title' => $title, 'post_name' => $slug, 'post_type' => 'page', 'post_status' => 'publish', 'post_content' => '' ), true );
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $slug ] = $id;
		}
	}

	$front_id = (int) get_option( 'page_on_front' );
	if ( isset( $ids['home'] ) && ( ! $front_id || $front_id === (int) $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}
	wommi_seed_project_pages( $ids['vision-projects'] ?? 0 );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'wommi_seed_pages' );

function wommi_setup_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$missing = array();
	foreach ( wommi_required_pages() as $slug => $title ) {
		if ( ! get_page_by_path( $slug ) ) {
			$missing[] = $title;
		}
	}
	if ( ! $missing ) {
		return;
	}
	?>
	<div class="notice notice-warning">
		<p><?php echo esc_html( 'Wommi pages to create: ' . implode( ', ', $missing ) . '.' ); ?></p>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="wommi_setup_pages">
			<?php wp_nonce_field( 'wommi_setup_pages' ); ?>
			<p><?php submit_button( __( 'Create pages now', 'wommi' ), 'secondary', 'submit', false ); ?></p>
		</form>
	</div>
	<?php
}
add_action( 'admin_notices', 'wommi_setup_notice' );

function wommi_setup_pages_handler() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'wommi' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'wommi_setup_pages' );
	wommi_seed_pages();
	wp_safe_redirect( admin_url( 'edit.php?post_type=page' ) );
	exit;
}
add_action( 'admin_post_wommi_setup_pages', 'wommi_setup_pages_handler' );

function wommi_icon( $name ) {
	$icons = array(
		'arrow' => '<path d="M4 12h15m-6-6 6 6-6 6"/>',
		'up' => '<path d="M12 20V4m-6 6 6-6 6 6"/>',
		'pause' => '<path d="M9 5v14m6-14v14" stroke-width="2.3"/>',
		'play' => '<path d="m9 5 11 7-11 7Z" fill="currentColor" stroke="none"/>',
		'email' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 7 9-7"/>',
		'phone' => '<path d="m8 3 2.1 4.7-2.3 2.1a14 14 0 0 0 6.4 6.4l2.1-2.3L21 16l-.7 3.3c-.2 1-1.2 1.7-2.2 1.5A19 19 0 0 1 3.2 5.9c-.2-1 .5-2 1.5-2.2Z"/>',
		'globe' => '<circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/>',
		'facebook' => '<path d="M14 21v-8h3l.5-3H14V8c0-1 .3-2 2-2h2V3h-3c-3 0-4 2-4 5v2H8v3h3v8" stroke-width="2"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01" stroke-width="2.6"/>',
		'youtube' => '<rect x="3" y="5.5" width="18" height="13" rx="4"/><path d="m10 9 5 3-5 3Z" fill="currentColor" stroke="none"/>',
		'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m-12 5h6"/>',
		'pin' => '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
		'book' => '<path d="M12 6c-3-2-6-2-9-1v14c3-1 6-1 9 1 3-2 6-2 9-1V5c-3-1-6-1-9 1v14"/>',
		'heart' => '<path d="M12 20 4.5 12.7a4.8 4.8 0 1 1 6.8-6.8l.7.7.7-.7a4.8 4.8 0 1 1 6.8 6.8Z"/>',
		'external' => '<path d="M14 3h7v7m0-7-10 10"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
		'people' => '<circle cx="9" cy="8" r="3"/><path d="M3 21v-2a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v2m1-16a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5v2"/>',
		'cross' => '<path d="M12 3v18M6 9h12"/>',
		'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
	);
	if ( isset( $icons[ $name ] ) ) {
		printf( '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>', $icons[ $name ] ); // Static icon paths.
	}
}

function wommi_button( $label, $url, $variant = 'gold' ) {
	printf( '<a class="pill pill--%s" href="%s"><span>%s</span><span class="pill__icon">', esc_attr( $variant ), esc_url( $url ), esc_html( $label ) );
	wommi_icon( 'arrow' );
	echo '</span></a>';
}

function wommi_kicker( $text ) {
	echo '<p class="kicker">';
	wommi_icon( 'cross' );
	echo esc_html( $text ) . '</p>';
}

function wommi_brand() {
	?>
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'WOMMI home', 'wommi' ); ?>">
		<img class="brand__mark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/wommi-logo2.png' ) ); ?>" alt="" width="661" height="371">
		<span>WOMMI</span>
	</a>
	<?php
}
