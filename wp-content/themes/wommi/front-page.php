<?php
defined( 'ABSPATH' ) || exit;
get_header();

$church = wommi_church_details();
$beliefs = wommi_beliefs();
$engagements = wommi_engagements();
$slides = array(
	array( 'hero', 'Word of Mouth Ministry International', 'Christ in You,', 'the Hope of Glory', 'Discover the life of Christ in you and carry that reality into every corner of the world.', 'Plan a Visit', wommi_page_url( 'visit', 'weekly-schedule' ) ),
	array( 'outreach', 'Our Mission', 'To Seek and', 'Save the Lost', 'We teach and preach the uncompromising Word of God simply, practically, and deeply.', 'Explore Our Ministry', wommi_page_url( 'ministry' ) ),
	array( 'worship', 'Mark 11:23', 'You Shall Have', 'Whatever You Say', 'Speak the Word Only.', 'What We Believe', wommi_page_url( 'about' ) ),
);
?>
<main id="main">
	<h1 class="sr-only">Word of Mouth Ministry International</h1>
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

	<section class="section section--about wrap home-intro" id="visit">
		<div class="home-intro__grid">
			<div class="home-visit-copy">
				<?php wommi_kicker( 'Plan Your Visit' ); ?>
				<h2>Worship With Us in York</h2>
				<p class="home-visit-time"><strong>Sunday worship</strong><span>9:00 a.m. to noon</span></p>
				<address class="home-visit-address"><?php echo esc_html( $church['address'] ); ?></address>
				<div class="home-visit-actions">
					<?php wommi_button( 'Plan a Visit', wommi_page_url( 'visit', 'weekly-schedule' ) ); ?>
					<a class="text-link" href="<?php echo esc_url( $church['map'] ); ?>">Get Directions <?php wommi_icon( 'arrow' ); ?></a>
				</div>
			</div>
			<div class="photo-stack home-intro__photos">
				<img class="photo-stack__main" src="<?php echo esc_url( wommi_image( 'community' ) ); ?>" alt="" width="640" height="800" loading="lazy">
				<img class="photo-stack__arch" src="<?php echo esc_url( wommi_image( 'fellowship' ) ); ?>" alt="" width="640" height="800" loading="lazy">
				<div class="photo-stack__gold"><strong>1987</strong><span>Called to<br>the ministry</span></div>
				<div class="photo-stack__green"><?php wommi_icon( 'book' ); ?><span>Speak the<br>Word Only</span></div>
			</div>
			<div class="about-copy home-intro__about" id="about">
				<?php wommi_kicker( 'Who We Are' ); ?>
				<h2>Rooted in Christ.<br>Sharing His Love.</h2>
				<p class="section-intro"><?php echo esc_html( $beliefs['mission'][1] ); ?></p>
				<?php wommi_button( 'Learn About Us', wommi_page_url( 'about' ) ); ?>
			</div>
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

	<section class="section home-support" id="giving">
		<div class="wrap home-support__grid">
			<article class="home-support__card home-support__card--giving">
				<?php wommi_kicker( 'Ways to Give' ); ?>
				<h2>Support the Work</h2>
				<p>Your gift helps share the Gospel and support the ministry’s work.</p>
				<?php wommi_button( 'Give', wommi_page_url( 'give' ) ); ?>
			</article>
			<article class="home-support__card home-support__card--founder" id="founder">
				<?php wommi_kicker( 'Meet the Founder' ); ?>
				<h2>Evangelist Odinaka Christian Agummadu Sr.</h2>
				<img class="home-support__founder-logo" src="<?php echo esc_url( wommi_image( 'oam-logo', 'png' ) ); ?>" alt="Odinaka Agummadu Ministries" width="2000" height="667" loading="lazy">
				<p><?php echo esc_html( wp_trim_words( wommi_founder_bio(), 34 ) ); ?></p>
				<?php wommi_button( 'Our Story', wommi_page_url( 'about', 'founder' ) ); ?>
			</article>
			<article class="home-support__card home-support__card--membership" id="membership">
				<?php wommi_kicker( 'Take the Next Step' ); ?>
				<h2>Become a Member</h2>
				<p>Begin with our five-week Bible foundation class, then take your next steps in baptism and fellowship.</p>
				<?php wommi_button( 'Ask About Membership', wommi_page_url( 'visit', 'membership-inquiry' ) ); ?>
			</article>
		</div>
	</section>

	<section class="section section--green brush-both" id="projects">
		<div class="wrap">
			<div class="section-head section-head--split">
				<div><?php wommi_kicker( 'Odinaka Agummadu Ministries' ); ?><h2>Explore Our Vision Projects</h2></div>
				<div><?php wommi_button( 'View All Vision Projects', wommi_page_url( 'vision-projects' ) ); ?></div>
			</div>
			<div class="photo-grid">
				<?php foreach ( array( 'wisdom', 'wow', 'hope' ) as $slug ) : ?>
					<?php $project = wommi_project_details()[ $slug ]; ?>
					<?php get_template_part( 'template-parts/photo-card', null, array( 'title' => $project['title'], 'copy' => $project['excerpt'], 'photo' => $project['card_image'], 'url' => wommi_project_url( $slug ) ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php if ( wommi_featured_teachings( 3 ) ) : ?>
		<section class="section wrap home-teachings">
			<?php get_template_part( 'template-parts/teachings-featured' ); ?>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/dynamic-content' ); ?>
</main>
<?php get_footer(); ?>
