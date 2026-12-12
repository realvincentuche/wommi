<?php
/** Church copy and shared page data. */
defined( 'ABSPATH' ) || exit;

function wommi_church_details() {
	return array(
		'name'     => 'Word of Mouth Ministry International',
		'email'    => 'info@wommi.org',
		'address'  => '42 East Princess St, York, PA 17401, USA',
		'map'      => 'https://www.google.com/maps/search/?api=1&query=42+East+Princess+St%2C+York%2C+PA+17401',
	);
}

function wommi_weekly_schedule() {
	return array(
		array(
			'day'          => 'Sunday',
			'title'        => 'Worship service',
			'details'      => '',
			'time'         => '9:00 a.m. to noon',
			'image'        => 'worship',
			'home_preview' => true,
		),
		array(
			'day'          => 'Monday',
			'title'        => 'Counseling',
			'details'      => '',
			'time'         => '5:30 to 7:30 p.m.',
			'image'        => 'community',
			'home_preview' => true,
		),
		array(
			'day'          => 'Monday',
			'title'        => 'Evangelism and visitation',
			'details'      => '',
			'time'         => '',
			'image'        => '',
			'home_preview' => false,
		),
		array(
			'day'          => 'Wednesday',
			'title'        => 'Midweek service and Bible study',
			'details'      => 'The Hour of the Word, praise and prayer.',
			'time'         => '6:00 to 8:00 p.m.',
			'image'        => 'study',
			'home_preview' => true,
		),
		array(
			'day'          => 'Saturday',
			'title'        => 'Praise, prayer and counseling',
			'details'      => '',
			'time'         => '',
			'image'        => '',
			'home_preview' => false,
		),
	);
}

function wommi_beliefs() {
	return array(
		'vision' => array( 'Our Vision', 'A world where Jesus Christ is the center of every life, where Christ in you, the hope of glory, is the way people live.', 'Colossians 1:27' ),
		'mission' => array( 'Our Mission', 'To seek and save the lost. We teach and preach the uncompromising Word of God simply, practically, and deeply so every soul can meet Jesus.', 'Mark 16:15' ),
		'beliefs' => array( 'What We Believe', 'Christianity is the life of Christ in you. Through the Holy Spirit, we are made one spirit with Him, heavenly sons and daughters of God, right here on earth.', 'Colossians 3:3' ),
		'philosophy' => array( 'Our Philosophy', 'God is love. We love the world He loves, and we go after the lost until they’re found. People are the point.', '' ),
		'doctrine' => array(
			'Our Doctrine',
			array(
				array( 'The Holy Spirit', 'Our only teacher.', '' ),
				array( 'Jesus and the Trinity', 'Jesus is Lord, the Word who was with God and was God. We hold to the Trinity: Father, Son, and Holy Spirit.', 'John 1:1' ),
				array( 'Scripture and baptism', 'Scripture is God’s living, present voice. Baptism is by full immersion.', '' ),
				array( 'The Christian life', 'We walk daily in God’s purpose and in the abundant life Jesus died to give us.', '' ),
			),
		),
		'mandate' => array( 'Our Mandate', 'Word of Mouth Ministries was born in York, Pennsylvania, in a quiet-time encounter with the Lord through 2 Corinthians 5:17–18. God was calling His people back to their true reality in Christ. Every message we preach flows from that encounter with His love.', 'Jeremiah 1:5' ),
	);
}

function wommi_engagements() {
	return array(
		'archives' => array( 'Resources', 'Explore teachings, articles, testimonies, and spiritual materials to strengthen your walk with God.', 'Explore Resources', 'study' ),
		'prayer' => array( 'Prayer Requests', 'Share your need, and our prayer ministers will stand with you before the Lord.', 'Request Prayer', 'prayer' ),
		'partner' => array( 'Partner With Us', 'Join a family committed to saving souls and spreading the true Gospel to the world.', 'Become a Partner', 'partner' ),
		'seed' => array( 'Sow a Seed', 'Help support women, orphans and widows, schools, and new believers in Christ.', 'Sow a Seed', 'outreach' ),
		'give' => array( 'Give Toward Kingdom Expansion', 'Your gift helps carry the Gospel of Grace to the nations.', 'Explore Giving', 'community' ),
		'invite' => array( 'Invite Us to Minister', 'Invite our evangelists to minister in praise, preaching, or teaching at your church or ministry.', 'Book an Engagement', 'fellowship' ),
	);
}

function wommi_resource_categories() {
	return array(
		'articles'           => array( 'Articles', 'Written reflections and teaching to encourage your walk with Christ.' ),
		'testimonies'        => array( 'Testimonies', 'Stories of faith and God’s faithfulness in the lives of our community.' ),
		'spiritual-materials' => array( 'Spiritual Materials', 'Study resources and downloads to support your growth in faith.' ),
	);
}

function wommi_resource_category_url( $slug ) {
	$category = get_category_by_slug( sanitize_title( $slug ) );
	if ( $category && ! is_wp_error( $category ) ) {
		$url = get_category_link( $category->term_id );
		if ( ! is_wp_error( $url ) ) {
			return $url;
		}
	}

	return add_query_arg( 'category_name', sanitize_title( $slug ), home_url( '/' ) );
}

function wommi_seed_resource_categories() {
	if ( get_option( 'wommi_resource_categories_seeded' ) ) {
		return;
	}
	$term_ids = array();
	foreach ( wommi_resource_categories() as $slug => $resource ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $resource[0], 'category', array( 'slug' => $slug, 'description' => $resource[1] ) );
			if ( is_wp_error( $term ) ) {
				return;
			}
			$term_ids[ $slug ] = (int) $term['term_id'];
		} else {
			$term_ids[ $slug ] = (int) $term->term_id;
		}
	}

	$classified_ids = array_values( $term_ids );
	$articles_id    = $term_ids['articles'];
	$posts          = get_posts( array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'post_name__not_in' => array( 'hello-world' ),
		'no_found_rows'  => true,
	) );
	foreach ( $posts as $post_id ) {
		$current_ids = wp_get_post_categories( $post_id );
		if ( array_intersect( $current_ids, array_diff( $classified_ids, array( $articles_id ) ) ) ) {
			continue;
		}
		if ( ! in_array( $articles_id, $current_ids, true ) ) {
			$current_ids[] = $articles_id;
			wp_set_post_categories( $post_id, $current_ids );
		}
	}
	update_option( 'wommi_resource_categories_seeded', 1, false );
}
add_action( 'init', 'wommi_seed_resource_categories', 20 );

function wommi_giving_recipients() {
	return array(
		'church' => array(
			'label'   => 'Word of Mouth Ministry International',
			'account' => null,
		),
		'ministries' => array(
			'label'   => 'Odinaka Agummadu Ministries',
			'account' => array(
				'bank'           => 'Woodforest National Bank',
				'bank_address'   => '4250 Phillips Hwy, Jacksonville, Florida 32207',
				'account_number' => '8257129935',
				'routing_number' => '314972853',
				'swift'          => 'WONAUS44 or WONAUS44XXX',
			),
		),
	);
}

function wommi_giving_purposes() {
	$engagements = wommi_engagements();
	$purposes    = array(
		'general' => array( 'General support', 'Support the ongoing work of the selected recipient.' ),
		'seed'    => array( $engagements['seed'][0], $engagements['seed'][1] ),
		'kingdom' => array( 'Kingdom Expansion', $engagements['give'][1] ),
	);
	foreach ( wommi_project_details() as $project_slug => $project ) {
		$purposes[ 'project-' . $project_slug ] = array( $project['title'], $project['excerpt'] );
	}
	return $purposes;
}

function wommi_projects() {
	return array(
		'wisdom' => array( 'Wisdom Project', 'Apply God’s wisdom to family, business, finances, mind, and body.' ),
		'wow' => array( 'W.O.W. Project', 'Serve women, orphans, and widows through spiritual care, food, housing, and education.' ),
		'joseph' => array( 'Joseph Project', 'Equip men for mentorship, entrepreneurship, fatherhood, and ministry in the marketplace.' ),
		'hope' => array( 'Hope Project', 'Carry hope to the sick, the poor, and the incarcerated through the love of God.' ),
		'soul-winning' => array( 'Soul Winning Project', 'Tell the world about the love of God and invite people into fellowship.' ),
		'pastors-vision' => array( 'Pastor’s Vision', 'Reach one million souls for the Kingdom and support discipleship centers, schools, and job training for underserved communities.' ),
		'rope' => array( 'R.O.P.E. Project', 'A Rite of Passage Experience that takes young men across the Atlantic to encounter the wider world.' ),
	);
}

function wommi_membership_steps() {
	return array(
		array(
			'title'       => 'Complete the Bible foundation classes',
			'description' => 'The five-week classes cover new birth and the mind, the Holy Spirit, the Word and faith, healing, love, prosperity and work, and evangelism and discipleship.',
		),
		array( 'title' => 'Be baptized by immersion', 'description' => '' ),
		array( 'title' => 'Join a house fellowship or cell group', 'description' => '' ),
		array( 'title' => 'Attend four Sunday services', 'description' => '' ),
		array( 'title' => 'Receive your certificate of membership', 'description' => '' ),
	);
}

function wommi_founder_bio() {
	return 'Evangelist Odinaka Christian Agummadu Sr. was born in Enugu, Nigeria, and educated in Nigeria and the United States. Called into ministry as an evangelist, teacher, and preacher in 1987, he has devoted his life to expanding the Kingdom of God. He is married to Paris Agummadu, and together they are blessed with Joy, Odinaka Jr., and Ebuka. He also serves as an international business consultant and a visionary for Kingdom expansion worldwide.';
}

function wommi_salvation_prayer() {
	return 'Heavenly Father, I come to You in the name of Jesus. Your Word says whoever calls on the name of the Lord will be saved (Acts 2:21). I’m calling on You now. I confess that Jesus is Lord, and I believe in my heart that God raised Him from the dead (Romans 10:9–10). I repent, and I turn away from sin and the devil, for good. Jesus is my Lord. I am reborn, a child of Almighty God, saved! Now fill me with Your Holy Spirit (Luke 11:13), and let Him rise within me as I praise You, in Jesus’ Name. Amen.';
}
