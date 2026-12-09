<?php
defined( 'ABSPATH' ) || exit;
get_header();

$church = wommi_church_details();
$beliefs = wommi_beliefs();
$engagements = wommi_engagements();
?>
<main id="main">
	<section class="hero brush-bottom" aria-label="Welcome to WOMMI">
		<div class="hero__slide hero__slide--hero">
			<img class="hero__image" src="<?php echo esc_url( wommi_image( 'hero' ) ); ?>" alt="" decoding="async" fetchpriority="high">
			<div class="wrap hero__body">
				<?php wommi_kicker( 'Word of Mouth Church International' ); ?>
				<h1>Christ in You,<br><em>the Hope of Glory</em></h1>
				<p class="hero__intro">Discover the life of Christ in you and carry that reality into every corner of the world.</p>
				<div class="hero__actions">
					<?php wommi_button( 'Plan a Visit', wommi_page_url( 'visit', 'weekly-schedule' ), 'glass' ); ?>
					<a class="hero__about-link" href="<?php echo esc_url( wommi_page_url( 'about' ) ); ?>">Who We Are</a>
				</div>
			</div>
		</div>
	</section>

	<section class="section wrap" id="visit">
		<div class="split split--visit">
			<div class="visit-photo">
				<img src="<?php echo esc_url( wommi_image( 'fellowship' ) ); ?>" alt="" width="640" height="800" loading="lazy">
				<img src="<?php echo esc_url( wommi_image( 'outreach' ) ); ?>" alt="" width="960" height="640" loading="lazy">
			</div>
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
		</div>
	</section>

	<section class="section section--about wrap" id="about">
		<div class="split split--about">
			<div class="photo-stack">
				<img class="photo-stack__main" src="<?php echo esc_url( wommi_image( 'community' ) ); ?>" alt="" width="640" height="800" loading="lazy">
				<img class="photo-stack__arch" src="<?php echo esc_url( wommi_image( 'fellowship' ) ); ?>" alt="" width="640" height="800" loading="lazy">
				<div class="photo-stack__gold"><strong>1987</strong><span>Called to<br>the ministry</span></div>
				<div class="photo-stack__green"><?php wommi_icon( 'book' ); ?><span>Speak the<br>Word Only</span></div>
			</div>
			<div class="about-copy">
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

	<section class="section section--cream" id="giving">
		<div class="wrap">
			<div class="giving-preview">
				<div><?php wommi_kicker( 'Ways to Give' ); ?><h2>Support the Work</h2><p>Your gift helps share the Gospel and support the ministry’s work.</p></div>
				<?php wommi_button( 'Give', wommi_page_url( 'give' ), 'outline' ); ?>
			</div>
		</div>
	</section>

	<section class="section wrap" id="founder">
		<div class="section-head section-head--center"><?php wommi_kicker( 'Meet the Founder' ); ?><h2>Evangelist Odinaka Christian Agummadu Sr.</h2></div>
		<div class="split founder founder--preview">
			<div class="founder__logo"><img src="<?php echo esc_url( wommi_image( 'oam-logo', 'png' ) ); ?>" alt="Odinaka Agummadu Ministries" width="2000" height="667" loading="lazy"></div>
			<div><p><?php echo esc_html( wp_trim_words( wommi_founder_bio(), 34 ) ); ?></p><?php wommi_button( 'Our Story', wommi_page_url( 'about', 'founder' ), 'outline' ); ?></div>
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

	<section class="section wrap">
		<div class="split devotional">
			<div><?php wommi_kicker( 'Meditate on This' ); ?><h2>The Reality of<br>You in Christ</h2><p>When you were born again, your old self died with Christ and was raised to new life. You are born of Him. You carry His life inside you.</p><?php wommi_button( 'Read the Devotional', wommi_page_url( 'archives', 'devotional' ) ); ?></div>
			<blockquote><p>“Christ in you, the hope of glory.”</p><cite>Colossians 1:27</cite></blockquote>
		</div>
	</section>

	<section class="connect-banner">
		<img src="<?php echo esc_url( wommi_image( 'outreach' ) ); ?>" alt="" width="960" height="640" loading="lazy">
		<div class="wrap connect-banner__inner"><div class="connect-banner__card"><?php wommi_kicker( 'Take the Next Step' ); ?><h2>Become a Member</h2><p>Begin with our five-week Bible foundation class, then take your next steps in baptism and fellowship.</p><?php wommi_button( 'Ask About Membership', wommi_page_url( 'visit', 'membership-inquiry' ) ); ?></div></div>
	</section>

	<?php if ( wommi_featured_teachings( 3 ) ) : ?>
		<section class="section wrap home-teachings">
			<?php get_template_part( 'template-parts/teachings-featured' ); ?>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/dynamic-content' ); ?>
</main>
<?php get_footer(); ?>
