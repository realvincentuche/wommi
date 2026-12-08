<?php
defined( 'ABSPATH' ) || exit;
get_header();

$church = wommi_church_details();
$beliefs = wommi_beliefs();
$engagements = wommi_engagements();
$projects = wommi_projects();
$slides = array(
	array( 'hero', 'Welcome to Word of Mouth Church', 'Christ in You,', 'the Hope of Glory', 'Discover the life of Christ in you and carry that reality into every corner of the world.', 'Join Us Sunday', wommi_page_url( 'visit' ) ),
	array( 'outreach', 'Our Mission', 'To Seek and', 'Save the Lost', 'We teach and preach the uncompromising Word of God simply, practically, and deeply.', 'Explore Our Ministry', wommi_page_url( 'ministry' ) ),
	array( 'worship', 'Mark 11:23', 'You Shall Have', 'Whatever You Say', 'Speak the Word Only.', 'What We Believe', wommi_page_url( 'about' ) ),
);
?>
<main id="main">
	<h1 class="sr-only">Word of Mouth Church International</h1>
	<section class="hero brush-bottom" aria-label="Welcome to WOMMI" aria-roledescription="carousel" data-carousel>
		<div class="hero__controls" hidden>
			<button class="hero__control hero__control--previous" type="button" data-slide-step="-1" aria-label="Previous slide"><?php wommi_icon( 'arrow' ); ?></button>
			<div class="hero__dots" role="group" aria-label="Choose a welcome slide">
				<?php foreach ( $slides as $index => $slide ) : ?>
					<button type="button" data-slide-control aria-label="<?php echo esc_attr( $slide[2] . ' ' . $slide[3] ); ?>" aria-controls="hero-slide-<?php echo esc_attr( $index ); ?>" aria-pressed="<?php echo $index ? 'false' : 'true'; ?>"></button>
				<?php endforeach; ?>
			</div>
			<button class="hero__control" type="button" data-slide-step="1" aria-label="Next slide"><?php wommi_icon( 'arrow' ); ?></button>
			<button class="hero__control hero__rotation" type="button" data-slide-toggle aria-label="Pause slideshow"><span class="hero__pause-icon"><?php wommi_icon( 'pause' ); ?></span><span class="hero__play-icon"><?php wommi_icon( 'play' ); ?></span></button>
		</div>
		<p class="sr-only" aria-live="polite" data-slide-status></p>
		<?php foreach ( $slides as $index => $slide ) : ?>
			<div class="hero__slide hero__slide--<?php echo esc_attr( $slide[0] ); ?>" id="hero-slide-<?php echo esc_attr( $index ); ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d of %d', $index + 1, count( $slides ) ) ); ?>" data-slide <?php echo $index ? 'hidden' : 'data-active'; ?>>
				<img class="hero__image" src="<?php echo esc_url( wommi_image( $slide[0] ) ); ?>" alt="" decoding="async" <?php echo $index ? 'loading="lazy"' : 'fetchpriority="high"'; ?>>
				<div class="wrap hero__body">
					<?php wommi_kicker( $slide[1] ); ?>
					<h2><?php echo esc_html( $slide[2] ); ?><br><em><?php echo esc_html( $slide[3] ); ?></em></h2>
					<p class="hero__intro"><?php echo esc_html( $slide[4] ); ?></p>
					<div class="hero__actions">
						<?php wommi_button( $slide[5], $slide[6], 'glass' ); ?>
						<div class="hero__invitation">
							<span class="hero__avatars" aria-hidden="true">
								<?php foreach ( array( 'community', 'fellowship', 'outreach' ) as $photo ) : ?>
									<img src="<?php echo esc_url( wommi_image( $photo ) ); ?>" alt="" width="36" height="36">
								<?php endforeach; ?>
							</span>
							<span><strong>All are welcome</strong><small>Worship with us in York, PA</small></span>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</section>

	<?php if ( wommi_featured_teachings() ) : ?>
		<div class="section wrap home-teachings">
			<?php get_template_part( 'template-parts/teachings-featured' ); ?>
		</div>
	<?php endif; ?>

	<section class="section section--about wrap" id="about">
		<div class="split split--about">
			<div class="photo-stack">
				<img class="photo-stack__main" src="<?php echo esc_url( wommi_image( 'community' ) ); ?>" alt="" width="640" height="800" loading="lazy">
				<img class="photo-stack__arch" src="<?php echo esc_url( wommi_image( 'fellowship' ) ); ?>" alt="" width="640" height="800" loading="lazy">
				<div class="photo-stack__gold"><strong>1987</strong><span>Called to<br>the ministry</span></div>
				<div class="photo-stack__green"><?php wommi_icon( 'book' ); ?><span>Speak the<br>Word Only</span></div>
			</div>
			<div class="about-copy">
				<?php wommi_kicker( 'About Us' ); ?>
				<h2>Unveiling Your<br>Divine Nature</h2>
				<div class="about-tabs" data-tabs>
					<div class="tabs-buttons" role="tablist" aria-label="About our church">
						<?php foreach ( array( 'mandate' => 'Our History', 'mission' => 'Our Mission', 'vision' => 'Our Vision' ) as $key => $label ) : ?>
							<button type="button" id="tab-<?php echo esc_attr( $key ); ?>" role="tab" aria-selected="<?php echo 'mandate' === $key ? 'true' : 'false'; ?>" aria-controls="about-<?php echo esc_attr( $key ); ?>" tabindex="<?php echo 'mandate' === $key ? '0' : '-1'; ?>"><?php echo esc_html( $label ); ?></button>
						<?php endforeach; ?>
					</div>
					<?php foreach ( array( 'mandate', 'mission', 'vision' ) as $key ) : ?>
						<div role="tabpanel" id="about-<?php echo esc_attr( $key ); ?>" aria-labelledby="tab-<?php echo esc_attr( $key ); ?>" tabindex="0" <?php echo 'mandate' === $key ? '' : 'hidden'; ?>>
							<p><?php echo esc_html( $beliefs[ $key ][1] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
				<ul class="about-list"><li>Christ in you, the hope of glory</li><li>The uncompromising Word of God</li><li>Sharing the love of Jesus with the world</li></ul>
				<div class="about-copy__actions">
					<?php wommi_button( 'Explore More', wommi_page_url( 'about' ) ); ?>
					<p><strong>2 Peter 1:4</strong><small>Partakers of the divine nature</small></p>
				</div>
			</div>
		</div>
		<div class="number-row">
			<?php foreach ( array( array( 'cross', '1987', 'Founder’s call to ministry' ), array( 'heart', '7', 'Vision projects' ), array( 'calendar', '3', 'Weekly gatherings' ), array( 'people', '5', 'Steps to membership' ) ) as $number ) : ?>
				<div>
					<span class="number-row__icon"><?php wommi_icon( $number[0] ); ?></span>
					<strong><span class="sr-only"><?php echo esc_html( $number[1] ); ?></span><span data-count-to="<?php echo esc_attr( $number[1] ); ?>" aria-hidden="true"><?php echo esc_html( $number[1] ); ?></span></strong>
					<span><?php echo esc_html( $number[2] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="section section--green brush-both" id="ministry">
		<div class="wrap">
			<div class="section-head section-head--split">
				<div><?php wommi_kicker( 'What We Do' ); ?><h2>Find Your Place<br>in Our Ministry</h2></div>
				<div><p>However the Lord leads you, there’s a place for you here.</p><a class="text-link" href="<?php echo esc_url( wommi_page_url( 'ministry' ) ); ?>">View All Ministries <?php wommi_icon( 'arrow' ); ?></a></div>
			</div>
			<div class="photo-grid">
				<?php foreach ( array( 'archives' => 'archives', 'prayer' => 'prayer-request', 'partner' => 'partner' ) as $key => $slug ) : ?>
					<?php get_template_part( 'template-parts/photo-card', null, array( 'title' => $engagements[ $key ][0], 'copy' => $engagements[ $key ][1], 'photo' => $engagements[ $key ][3], 'url' => wommi_page_url( $slug ) ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section wrap" id="visit">
		<div class="split split--visit">
			<div class="visit-photo">
				<img src="<?php echo esc_url( wommi_image( 'fellowship' ) ); ?>" alt="" width="640" height="800" loading="lazy">
				<img src="<?php echo esc_url( wommi_image( 'outreach' ) ); ?>" alt="" width="960" height="640" loading="lazy">
			</div>
			<div>
				<?php wommi_kicker( 'Join Us in York' ); ?>
				<h2>Worship With Us</h2>
				<p class="section-intro">Join us for worship, Bible study, or counseling.</p>
				<ul class="schedule">
					<?php foreach ( $church['services'] as $service ) : ?>
						<li><span class="schedule__icon"><?php wommi_icon( 'calendar' ); ?></span><span><strong><?php echo esc_html( $service[0] . ' · ' . $service[1] ); ?></strong><small><?php echo esc_html( $service[2] ); ?></small></span></li>
					<?php endforeach; ?>
				</ul>
				<?php wommi_button( 'Plan a Visit', wommi_page_url( 'visit' ) ); ?>
			</div>
		</div>
	</section>

	<section class="section section--cream" id="giving">
		<div class="wrap">
			<div class="section-head section-head--center"><?php wommi_kicker( 'Ways to Give' ); ?><h2>Your Gift Can Change Lives</h2><p>Support the work of the ministry and help carry the Gospel of Grace to the nations.</p></div>
			<div class="tile-grid">
				<?php foreach ( array( 'seed' => 'sow-a-seed', 'give' => 'kingdom-expansion', 'invite' => '' ) as $key => $anchor ) : ?>
					<article class="tile">
						<img src="<?php echo esc_url( wommi_image( $engagements[ $key ][3] ) ); ?>" alt="" width="500" height="300" loading="lazy">
						<div class="tile__body">
							<h3><?php echo esc_html( $engagements[ $key ][0] ); ?></h3><p><?php echo esc_html( $engagements[ $key ][1] ); ?></p>
							<?php wommi_button( $engagements[ $key ][2], wommi_page_url( 'invite' === $key ? 'invite' : 'give', $anchor ), 'outline' ); ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section wrap" id="founder">
		<div class="section-head section-head--center"><?php wommi_kicker( 'Meet the Founder' ); ?><h2>Evangelist Odinaka Christian Agummadu Sr.</h2></div>
		<div class="split founder">
			<div class="founder__logo"><img src="<?php echo esc_url( wommi_image( 'oam-logo', 'jpg' ) ); ?>" alt="Odinaka Agummadu Ministries" width="1200" height="372" loading="lazy"></div>
			<div><p><?php echo esc_html( wommi_founder_bio() ); ?></p><?php wommi_button( 'Our Story', wommi_page_url( 'about', 'founder' ), 'outline' ); ?></div>
		</div>
	</section>

	<section class="section section--green brush-both" id="projects">
		<div class="wrap">
			<div class="section-head section-head--split">
				<div><?php wommi_kicker( 'Odinaka Agummadu Ministries' ); ?><h2>Explore Our<br>Vision Projects</h2></div>
				<div><?php wommi_button( 'View All Projects', wommi_page_url( 'vision-projects' ) ); ?></div>
			</div>
			<div class="photo-grid">
				<?php foreach ( array( 'wisdom' => 'community', 'wow' => 'outreach', 'hope' => 'fellowship' ) as $slug => $photo ) : ?>
					<?php get_template_part( 'template-parts/photo-card', null, array( 'title' => $projects[ $slug ][0], 'copy' => $projects[ $slug ][1], 'photo' => $photo, 'url' => wommi_page_url( 'vision-projects', $slug ) ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section wrap">
		<div class="split devotional">
			<div><?php wommi_kicker( 'Meditate on This' ); ?><h2>The Reality of<br>You in Christ</h2><p>When you were born again, your old self died with Christ and was raised to new life. You are born of Him. You carry His life inside you.</p><?php wommi_button( 'Read the Devotional', wommi_page_url( 'archives', 'devotional' ) ); ?></div>
			<blockquote><p>“Christ in you, the hope of glory.”</p><cite>Colossians 1:27</cite></blockquote>
		</div>
	</section>

	<section class="connect-banner">
		<img src="<?php echo esc_url( wommi_image( 'outreach' ) ); ?>" alt="" width="960" height="640" loading="lazy">
		<div class="wrap connect-banner__inner"><div class="connect-banner__card"><?php wommi_kicker( 'Take the Next Step' ); ?><h2>Become a Member</h2><p>Begin with our five-week Bible foundation class, then take your next steps in baptism and fellowship.</p><?php wommi_button( 'See Membership Steps', wommi_page_url( 'visit', 'membership' ) ); ?></div></div>
	</section>

	<section class="section wrap">
		<div class="section-head section-head--center"><?php wommi_kicker( 'Weekly Gatherings' ); ?><h2>Join Us This Week</h2></div>
		<div class="gathering-grid">
			<?php foreach ( array( array( $church['services'][0], 'worship' ), array( $church['services'][2], 'study' ) ) as $gathering ) : ?>
				<article class="gathering">
					<img src="<?php echo esc_url( wommi_image( $gathering[1] ) ); ?>" alt="" width="640" height="365" loading="lazy">
					<div class="gathering__body">
						<p><?php wommi_icon( 'calendar' ); ?> <?php echo esc_html( $gathering[0][0] . ' · ' . $gathering[0][2] ); ?></p>
						<h3><?php echo esc_html( $gathering[0][1] ); ?></h3>
						<a class="text-link" href="<?php echo esc_url( wommi_page_url( 'visit' ) ); ?>">Plan a Visit <?php wommi_icon( 'arrow' ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="section wrap" id="resources">
		<div class="section-head section-head--split"><div><?php wommi_kicker( 'Food for Your Soul' ); ?><h2>Explore the Archives</h2></div><div><a class="text-link" href="<?php echo esc_url( wommi_page_url( 'archives' ) ); ?>">View All Resources <?php wommi_icon( 'arrow' ); ?></a></div></div>
		<div class="tile-grid">
			<?php foreach ( array( array( 'Messages from Our Pastor', 'community', 'messages' ), array( 'The Reality of You in Christ', 'fellowship', 'devotional' ), array( 'Prayer for Salvation', 'outreach', 'salvation' ) ) as $resource ) : ?>
				<article class="tile tile--resource"><a href="<?php echo esc_url( wommi_page_url( 'archives', $resource[2] ) ); ?>"><img src="<?php echo esc_url( wommi_image( $resource[1] ) ); ?>" alt="" width="500" height="300" loading="lazy"><h3><?php echo esc_html( $resource[0] ); ?> <?php wommi_icon( 'arrow' ); ?></h3></a></article>
			<?php endforeach; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/dynamic-content' ); ?>
</main>
<?php get_footer(); ?>
