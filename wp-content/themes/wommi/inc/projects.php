<?php
/** Fixed Vision Projects data, page seeding, and helper functions. */
defined( 'ABSPATH' ) || exit;

/**
 * Return the seven fixed Vision Projects with elaborated client copy and media slugs.
 *
 * @return array<string, array<string, string>>
 */
function wommi_project_details() {
	return array(
		'wisdom' => array(
			'title'        => __( 'Wisdom Project', 'wommi' ),
			'excerpt'      => __( 'Apply God’s wisdom to family, business, finances, mind, and body.', 'wommi' ),
			'card_image'   => 'projects/wisdom-card',
			'banner_image' => 'projects/wisdom-banner',
			'content'      => '<p>The Wisdom Project is for believers who want to understand and apply God’s wisdom in every area of daily life—family, business, home, finances, mind, and body.</p>'
				. '<h4>Family &amp; Home</h4>'
				. '<p>We learn how to build Christ-centered households marked by peace, mutual honor, and godly order, letting the Word of God shape how we love and lead at home.</p>'
				. '<h4>Business &amp; Finances</h4>'
				. '<p>Through practical biblical teaching and fellowship, participants grow in stewardship, integrity, and Spirit-led decision-making in their work, careers, and enterprises.</p>'
				. '<h4>Mind &amp; Body</h4>'
				. '<p>Walking in wisdom includes renewing the mind through Scripture and honoring God with physical and emotional wholeness so we can serve Him fruitfully.</p>',
		),
		'wow' => array(
			'title'        => __( 'W.O.W. Project', 'wommi' ),
			'excerpt'      => __( 'Serve women, orphans, and widows through spiritual care, food, housing, and education.', 'wommi' ),
			'card_image'   => 'projects/wow-card',
			'banner_image' => 'projects/wow-banner',
			'content'      => '<p>W.O.W. stands for Women, Orphans, and Widows. Yielding to the Holy Spirit, this initiative brings tangible hope and lasting change to vulnerable women, children, and families.</p>'
				. '<h4>Spiritual Care &amp; Counseling</h4>'
				. '<p>We walk alongside women and widows with biblical counseling, prayer, and encouragement—reminding every person that they are seen, valued, and equipped by God.</p>'
				. '<h4>Essential Provision</h4>'
				. '<p>Through generous partners and seed gifts, the W.O.W. Project helps meet urgent everyday needs including nutritious food, safe housing, and basic social support.</p>'
				. '<h4>Education &amp; Future Building</h4>'
				. '<p>We invest in schooling, literacy, and practical support for orphans and children so they can grow in confidence, faith, and opportunity.</p>',
		),
		'joseph' => array(
			'title'        => __( 'Joseph Project', 'wommi' ),
			'excerpt'      => __( 'Equip men for mentorship, entrepreneurship, fatherhood, and marketplace ministry.', 'wommi' ),
			'card_image'   => 'projects/joseph-card',
			'banner_image' => 'projects/joseph-banner',
			'content'      => '<p>The Joseph Project equips men to step into their God-given calling as faithful husbands, fathers, mentors, builders, and ambassadors of the Gospel in the marketplace.</p>'
				. '<h4>Mentorship &amp; Fatherhood</h4>'
				. '<p>Men gather for honest encouragement and accountability around godly manhood, marriage, fatherhood, and raising up the next generation with strength and humility.</p>'
				. '<h4>Entrepreneurship &amp; Practical Skills</h4>'
				. '<p>We foster skill acquisition, entrepreneurship development, building and renovation trades, and agricultural and food sustainability initiatives.</p>'
				. '<h4>Marketplace &amp; Civic Impact</h4>'
				. '<p>Taking what we have learned from the Word of God into business, leadership, and civic life, men use their gifts to serve communities and create lasting impact.</p>',
		),
		'hope' => array(
			'title'        => __( 'Hope Project', 'wommi' ),
			'excerpt'      => __( 'Carry hope to the sick, the poor, and the incarcerated through the love of God.', 'wommi' ),
			'card_image'   => 'projects/hope-card',
			'banner_image' => 'projects/hope-banner',
			'content'      => '<p>The Hope Project is about giving of ourselves in love—bringing the comforting presence and hope of Jesus Christ to the sick, the poor, the homeless, and the incarcerated.</p>'
				. '<h4>Hospital &amp; Care Visitation</h4>'
				. '<p>Our outreach teams visit patients in hospitals and care homes to pray, listen, and share the healing love of God with those walking through difficult seasons.</p>'
				. '<h4>Prison &amp; Reentry Outreach</h4>'
				. '<p>We minister to men and women in correctional facilities with the message of grace, forgiveness, and restoration—reminding them that their future in Christ is not over.</p>'
				. '<h4>Serving the Poor &amp; Homeless</h4>'
				. '<p>With compassion and practical care, we meet people in need right where they are, offering dignity, encouragement, and the assurance of God’s love.</p>',
		),
		'soul-winning' => array(
			'title'        => __( 'Soul Winning Project', 'wommi' ),
			'excerpt'      => __( 'Tell the world about the love of God and invite people into fellowship.', 'wommi' ),
			'card_image'   => 'projects/soul-winning-card',
			'banner_image' => 'projects/soul-winning-banner',
			'content'      => '<p>Soul winning is the core of Word of Mouth Ministry International. Because souls are dearest to the heart of God, this project expresses His love by going out and sharing the Gospel of Jesus Christ.</p>'
				. '<h4>Personal Evangelism</h4>'
				. '<p>Believers are equipped to share the Good News simply, warmly, and boldly—telling people that Jesus has delivered us from darkness into the Kingdom of His love.</p>'
				. '<h4>Community Outreach &amp; Invitation</h4>'
				. '<p>Through neighborhood outreach and personal invitations, we welcome people from every background into genuine Christian fellowship and worship.</p>'
				. '<h4>Discipleship &amp; Follow-Up</h4>'
				. '<p>Every new believer is supported through prayer, Bible foundation classes, and house fellowship so they grow strong in the reality of Christ in them.</p>',
		),
		'pastors-vision' => array(
			'title'        => __( 'Pastor’s Vision', 'wommi' ),
			'excerpt'      => __( 'Reach one million souls for the Kingdom and build discipleship centers, schools, and job training for underserved communities.', 'wommi' ),
			'card_image'   => 'projects/pastors-vision-card',
			'banner_image' => 'projects/pastors-vision-banner',
			'content'      => '<p>Pastor’s Vision is the Kingdom expansion mandate given to Evangelist Odinaka Christian Agummadu Sr.—targeting <strong>1,000,000 committed souls</strong> for the Kingdom of God and awakening Christ’s consciousness across the nations.</p>'
				. '<h4>Discipleship Centers &amp; Food Pantries</h4>'
				. '<p>We are working to open 50 discipling and fellowship centers alongside Abundant Life food pantries and outreach ministries—serving the homeless, orphans, and underprivileged with food, clothing, toiletries, and the Word of Truth.</p>'
				. '<h4>Youth &amp; Economic Empowerment</h4>'
				. '<p>To uplift inner-city youth and families, this vision includes recreation centers, gyms, computer labs, IT training centers, and skill acquisition hubs for job training and entrepreneurship.</p>'
				. '<h4>Schools &amp; Senior Care</h4>'
				. '<p>We are building toward daycare centers, pre-schools, junior and senior high schools with Bible-based instruction, and supportive senior citizen housing—taking the Gospel to every generation.</p>',
		),
		// Photo: Pexels 6314987 by Uriel Mont (Pexels license, no attribution required).
		'rope' => array(
			'title'        => __( 'R.O.P.E. Project', 'wommi' ),
			'excerpt'      => __( 'A Rite of Passage Experience that takes teenagers and young men across the Atlantic to encounter the wider world.', 'wommi' ),
			'card_image'   => 'projects/rope-card',
			'banner_image' => 'projects/rope-banner',
			'content'      => '<p>R.O.P.E. stands for the Rite of Passage Experience. At its core, this project takes teenagers, young men, and youth across the Atlantic to encounter the cultures, heritage, and values that shape our world.</p>'
				. '<h4>Cross-Atlantic Cultural Immersion</h4>'
				. '<p>By stepping outside familiar surroundings, young people gain a wider global perspective, deeper gratitude, and a firsthand understanding of different communities and histories.</p>'
				. '<h4>Mentorship &amp; Character Formation</h4>'
				. '<p>Guided by faithful mentors, participants are challenged to grow in responsibility, spiritual maturity, discipline, and godly leadership as they transition into adulthood.</p>'
				. '<h4>Brotherhood &amp; Purpose</h4>'
				. '<p>Shared travel, reflection, and fellowship forge lasting brotherhood and inspire young men to carry Christ’s purpose wherever God sends them.</p>',
		),
	);
}

/** Return the permalink for one fixed Vision Project page. */
function wommi_project_url( $slug ) {
	$page = get_page_by_path( 'vision-projects/' . $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( '/vision-projects/' . $slug . '/' );
}

/** Return the active project slug if viewing a Vision Project child page, else empty string. */
function wommi_current_project_slug() {
	if ( ! is_page() ) {
		return '';
	}
	$page = get_queried_object();
	if ( ! ( $page instanceof WP_Post ) || ! $page->post_parent ) {
		return '';
	}
	$parent = get_post( $page->post_parent );
	if ( ! ( $parent instanceof WP_Post ) || 'vision-projects' !== $parent->post_name ) {
		return '';
	}
	$projects = wommi_project_details();
	return isset( $projects[ $page->post_name ] ) ? $page->post_name : '';
}

/** Add body class on individual Vision Project pages for hero excerpt wrapping. */
function wommi_project_body_class( $classes ) {
	if ( wommi_current_project_slug() ) {
		$classes[] = 'is-vision-project';
	}
	return $classes;
}
add_filter( 'body_class', 'wommi_project_body_class' );

/** Render stored Vision Project subheadings as fourth-level headings. */
function wommi_project_content_headings( $content ) {
	if ( ! wommi_current_project_slug() ) {
		return $content;
	}
	return preg_replace( '/<(\/?)h3\b([^>]*)>/i', '<$1h4$2>', $content );
}
add_filter( 'the_content', 'wommi_project_content_headings', 20 );

/** Seed the seven fixed Vision Project child pages under vision-projects. */
function wommi_seed_project_pages( $parent_id = 0 ) {
	if ( ! $parent_id ) {
		$parent = get_page_by_path( 'vision-projects' );
		$parent_id = $parent ? (int) $parent->ID : 0;
	}
	if ( ! $parent_id ) {
		return;
	}

	$order = 1;
	foreach ( wommi_project_details() as $slug => $project ) {
		$existing = get_page_by_path( 'vision-projects/' . $slug );
		if ( ! $existing ) {
			wp_insert_post( array(
				'post_title'   => $project['title'],
				'post_name'    => $slug,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_parent'  => $parent_id,
				'post_excerpt' => $project['excerpt'],
				'post_content' => $project['content'],
				'menu_order'   => $order,
			), true );
		}
		++$order;
	}
}

/** Handle the Join a Vision Project form submission and email info@wommi.org. */
function wommi_handle_join_project() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_safe_redirect( wommi_page_url( 'join-vision-project' ) );
		exit;
	}

	check_admin_referer( 'wommi_join_project' );

	$projects = wommi_project_details();
	$slug     = sanitize_key( wp_unslash( $_POST['project'] ?? '' ) );
	$redirect = wommi_page_url( 'join-vision-project' );
	$age_value = wp_unslash( $_POST['age'] ?? '' );
	$age_value = is_scalar( $age_value ) ? trim( (string) $age_value ) : '';
	$age       = '' === $age_value ? '' : ( ctype_digit( $age_value ) ? (int) $age_value : 0 );

	$fields = array(
		'name'       => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
		'address'    => sanitize_text_field( wp_unslash( $_POST['address'] ?? '' ) ),
		'profession' => sanitize_text_field( wp_unslash( $_POST['profession'] ?? '' ) ),
		'age'        => $age,
		'dob'        => sanitize_text_field( wp_unslash( $_POST['dob'] ?? '' ) ),
		'pob'        => sanitize_text_field( wp_unslash( $_POST['pob'] ?? '' ) ),
		'telephone'  => sanitize_text_field( wp_unslash( $_POST['telephone'] ?? '' ) ),
		'email'      => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'sex'        => sanitize_text_field( wp_unslash( $_POST['sex'] ?? '' ) ),
		'reason'     => sanitize_textarea_field( wp_unslash( $_POST['reason'] ?? '' ) ),
	);

	$invalid_age = '' !== $fields['age'] && ( 1 > $fields['age'] || 120 < $fields['age'] );
	$invalid_sex = ! in_array( $fields['sex'], array( '', 'Male', 'Female' ), true );

	if (
		! isset( $projects[ $slug ] ) ||
		! is_email( $fields['email'] ) ||
		'' === $fields['name'] ||
		'' === $fields['reason'] ||
		$invalid_age ||
		$invalid_sex
	) {
		wp_safe_redirect( add_query_arg( array( 'project' => $slug, 'joined' => 'invalid' ), $redirect ) );
		exit;
	}

	$project_title = $projects[ $slug ]['title'];
	/* translators: %s is the Vision Project title. */
	$subject = sprintf( __( 'Vision Project inquiry: %s', 'wommi' ), $project_title );
	$lines   = array(
		'Project: ' . $project_title,
		'Name: ' . $fields['name'],
		'Email: ' . $fields['email'],
		'Reason for interest:',
		$fields['reason'],
	);
	$optional_fields = array(
		'address'    => 'Home address',
		'profession' => 'Profession or trade',
		'age'        => 'Age',
		'dob'        => 'Date of birth',
		'pob'        => 'Place of birth',
		'telephone'  => 'Phone number',
		'sex'        => 'Sex',
	);
	foreach ( $optional_fields as $field => $label ) {
		if ( '' !== (string) $fields[ $field ] ) {
			$lines[] = $label . ': ' . $fields[ $field ];
		}
	}
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $fields['name'], $fields['email'] ),
	);

	$sent = wp_mail( 'info@wommi.org', $subject, implode( "\n", $lines ), $headers );
	wp_safe_redirect( add_query_arg( array( 'project' => $slug, 'joined' => $sent ? '1' : 'error' ), $redirect ) );
	exit;
}
add_action( 'admin_post_wommi_join_project', 'wommi_handle_join_project' );
add_action( 'admin_post_nopriv_wommi_join_project', 'wommi_handle_join_project' );

