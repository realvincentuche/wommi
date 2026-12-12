<?php
/** Built-in church pages. Editors can add page content below these sections. */
defined( 'ABSPATH' ) || exit;

$page = $args['page'];
$slug = $page->post_name;
if ( 'home' === $slug || ! isset( wommi_required_pages()[ $slug ] ) ) {
	return;
}

$church = wommi_church_details();
$engagements = wommi_engagements();
$projects = wommi_projects();
?>
<div class="section wrap inner-content<?php echo 'about' === $slug ? ' inner-content--about' : ''; ?>">
	<?php switch ( $slug ) :
		case 'about': ?>
			<?php $beliefs = wommi_beliefs(); ?>
			<section class="split inner-about about-intro" aria-labelledby="about-intro-title">
				<div class="about-intro__copy">
					<?php wommi_kicker( '2 Peter 1:4' ); ?>
					<h2 id="about-intro-title">Unveiling Your Divine Nature</h2>
					<p class="section-intro">Christ in you. That’s the whole message. At Word of Mouth Ministry International, we help people discover the life of Christ within them and carry that reality into every corner of the world.</p>
					<div class="about-intro__actions">
						<?php wommi_button( 'What We Believe', '#beliefs' ); ?>
						<?php wommi_button( 'Meet the Founder', '#founder', 'outline' ); ?>
					</div>
				</div>
				<img class="inner-photo" src="<?php echo esc_url( wommi_image( 'community' ) ); ?>" alt="" width="640" height="800" loading="lazy">
			</section>

			<section class="about-purpose" aria-labelledby="about-purpose-title">
				<header class="about-section-head">
					<?php wommi_kicker( 'Our Purpose' ); ?>
					<h2 id="about-purpose-title">Our Vision and Mission</h2>
				</header>
				<div class="about-purpose__grid">
					<?php foreach ( array( 'vision', 'mission' ) as $index => $key ) : ?>
						<article class="about-purpose__card" id="<?php echo esc_attr( $key ); ?>">
							<span class="about-purpose__number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
							<h3><?php echo esc_html( $beliefs[ $key ][0] ); ?></h3>
							<p><?php echo esc_html( $beliefs[ $key ][1] ); ?></p>
							<p class="scripture"><?php echo esc_html( $beliefs[ $key ][2] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<blockquote class="about-scripture">
				<p>“Christ in you, the hope of glory.”</p>
				<cite>Colossians 1:27</cite>
			</blockquote>

			<section class="about-beliefs" id="beliefs" aria-labelledby="about-beliefs-title">
				<header class="about-section-head">
					<?php wommi_kicker( 'Our Faith' ); ?>
					<h2 id="about-beliefs-title">What guides our church</h2>
				</header>
				<div class="about-beliefs__cards">
					<article class="about-belief-card about-belief-card--beliefs">
						<span class="about-belief-card__index" aria-hidden="true">01</span>
						<h3><?php echo esc_html( $beliefs['beliefs'][0] ); ?></h3>
						<p class="about-belief-card__statement"><?php echo esc_html( $beliefs['beliefs'][1] ); ?></p>
						<p class="scripture"><?php echo esc_html( $beliefs['beliefs'][2] ); ?></p>
					</article>
					<article class="about-belief-card about-belief-card--philosophy" id="philosophy">
						<span class="about-belief-card__index" aria-hidden="true">02</span>
						<h3><?php echo esc_html( $beliefs['philosophy'][0] ); ?></h3>
						<p class="about-belief-card__statement"><?php echo esc_html( $beliefs['philosophy'][1] ); ?></p>
					</article>
					<article class="about-belief-card about-belief-card--doctrine" id="doctrine">
						<span class="about-belief-card__index" aria-hidden="true">03</span>
						<h3><?php echo esc_html( $beliefs['doctrine'][0] ); ?></h3>
						<ol class="about-doctrine__list">
							<?php foreach ( $beliefs['doctrine'][1] as $principle ) : ?>
								<li class="about-doctrine__item">
									<strong><?php echo esc_html( $principle[0] ); ?></strong>
									<p><?php echo esc_html( $principle[1] ); ?></p>
									<?php if ( $principle[2] ) : ?><p class="scripture"><?php echo esc_html( $principle[2] ); ?></p><?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ol>
					</article>
				</div>
			</section>

			<section class="about-mandate" id="mandate" aria-labelledby="about-mandate-title">
				<div class="about-mandate__copy">
					<?php wommi_kicker( 'Our Mandate' ); ?>
					<h2 id="about-mandate-title">A ministry rooted in Christ</h2>
					<p><?php echo esc_html( $beliefs['mandate'][1] ); ?></p>
				</div>
				<aside class="about-mandate__note">
					<span>Where the ministry began</span>
					<strong>York, Pennsylvania</strong>
					<cite><?php echo esc_html( $beliefs['mandate'][2] ); ?></cite>
				</aside>
			</section>

			<section class="about-founder" id="founder" aria-labelledby="about-founder-title">
				<div class="about-founder__identity">
					<div class="about-founder__portrait"><img src="<?php echo esc_url( wommi_image( 'founder-portrait', 'jpg' ) ); ?>" alt="Evangelist Odinaka Christian Agummadu Sr." width="960" height="1280" loading="lazy" decoding="async"></div>
					<div class="about-founder__logo"><img src="<?php echo esc_url( wommi_image( 'oam-logo', 'png' ) ); ?>" alt="Odinaka Agummadu Ministries" width="2000" height="667" loading="lazy" decoding="async"></div>
					<div class="about-founder__fact"><strong>1987</strong><span>Called into ministry as an evangelist, a teacher, and a preacher of the word of God.</span></div>
				</div>
				<div class="about-founder__copy">
					<?php wommi_kicker( 'Meet the Founder' ); ?>
					<h2 id="about-founder-title">Evangelist Odinaka Christian Agummadu Sr.</h2>
					<p>Born in Enugu, Nigeria, and educated in Nigeria and the United States, he has devoted his life to expanding the Kingdom of God. He is married to Paris Agummadu, and together they are blessed with Joy, Odinaka Jr., and Ebuka. He also serves as an international business consultant and a visionary for Kingdom expansion worldwide.</p>
				</div>
			</section>

			<section class="about-next" aria-labelledby="about-next-title">
				<div class="about-next__copy">
					<?php wommi_kicker( 'Keep exploring' ); ?>
					<h2 id="about-next-title">The ministry in practice</h2>
					<p>Word of Mouth Ministry International is based in York, Pennsylvania. The seven vision projects put its ministry into practice in communities.</p>
				</div>
				<div class="about-next__actions">
					<?php wommi_button( 'Plan a Visit', wommi_page_url( 'visit' ) ); ?>
					<?php wommi_button( 'Explore Vision Projects', wommi_page_url( 'vision-projects' ), 'outline' ); ?>
				</div>
			</section>
			<?php break;
		case 'ministry': ?>
			<div class="section-head"><h2>Ways to Engage</h2><p>However the Lord leads you, there’s a place for you here.</p></div>
			<div class="tile-grid">
				<?php foreach ( array( 'archives' => 'archives', 'prayer' => 'prayer-request', 'partner' => 'partner', 'seed' => 'give', 'give' => 'give', 'invite' => 'invite' ) as $key => $target ) : ?>
					<article class="tile"><img src="<?php echo esc_url( wommi_image( $engagements[ $key ][3] ) ); ?>" alt="" width="500" height="300" loading="lazy"><div class="tile__body"><h2><?php echo esc_html( $engagements[ $key ][0] ); ?></h2><p><?php echo esc_html( $engagements[ $key ][1] ); ?></p><?php wommi_button( $engagements[ $key ][2], wommi_page_url( $target ), 'outline' ); ?></div></article>
				<?php endforeach; ?>
			</div>
			<?php break;
		case 'vision-projects': ?>
			<div class="photo-grid">
				<?php foreach ( wommi_project_details() as $key => $project ) : ?>
					<?php
					get_template_part( 'template-parts/photo-card', null, array(
						'title' => $project['title'],
						'copy'  => $project['excerpt'],
						'photo' => $project['card_image'],
						'url'   => wommi_project_url( $key ),
					) );
					?>
				<?php endforeach; ?>
			</div>
			<?php break;
		case 'visit': ?>
			<div class="plan-visit-layout">
				<section class="visit-location-card" aria-labelledby="visit-location-title">
					<?php wommi_kicker( 'Visit Us in York' ); ?>
					<h2 id="visit-location-title">Find Us in York</h2>
					<p>Use this address to plan your visit to Word of Mouth Ministry International.</p>
					<address><span><?php wommi_icon( 'pin' ); ?></span><?php echo esc_html( $church['address'] ); ?></address>
					<?php wommi_button( 'Get Directions', $church['map'] ); ?>
				</section>
				<section class="detail-card" id="weekly-schedule"><h2>Weekly Schedule</h2>
					<?php get_template_part( 'template-parts/weekly-schedule' ); ?>
				</section>
			</div>
			<section class="membership-section" id="membership" aria-labelledby="membership-title">
				<header class="membership-section__header">
					<?php wommi_kicker( 'Your Next Step' ); ?>
					<h2 id="membership-title">Become a Member</h2>
					<p>Start with the Bible foundation classes, then continue through these five steps.</p>
				</header>
				<div class="membership-section__layout">
					<ol class="membership-timeline">
						<?php foreach ( wommi_membership_steps() as $index => $step ) : ?>
							<li>
								<span class="membership-timeline__number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
								<div class="membership-timeline__content">
									<h3><?php echo esc_html( $step['title'] ); ?></h3>
									<?php if ( $step['description'] ) : ?><p><?php echo esc_html( $step['description'] ); ?></p><?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
					<div class="membership-section__inquiry">
						<?php get_template_part( 'template-parts/engagement-form', null, array( 'slug' => 'membership' ) ); ?>
					</div>
				</div>
			</section>
			<?php break;
		case 'contact': ?>
			<?php
			$sunday_service = null;
			foreach ( wommi_weekly_schedule() as $event ) {
				if ( 'Sunday' === $event['day'] && 'Worship service' === $event['title'] ) {
					$sunday_service = $event;
					break;
				}
			}
			?>
			<div class="contact-page">
				<section class="contact-main" aria-label="Contact the church">
					<div class="contact-main__intro">
						<?php wommi_kicker( 'Get in touch' ); ?>
						<h2>How can we help?</h2>
						<p>For a general question, send us a message or email the church directly.</p>
						<div class="contact-main__reach">
							<a class="contact-main__email" href="<?php echo esc_url( 'mailto:' . $church['email'] ); ?>">
								<span>Email the church</span>
								<strong><?php echo esc_html( $church['email'] ); ?></strong>
							</a>
							<div class="contact-main__social">
								<h3>Follow us</h3>
								<?php get_template_part( 'template-parts/social-links', null, array( 'variant' => 'contact' ) ); ?>
							</div>
						</div>
					</div>
					<div class="contact-main__form">
						<?php get_template_part( 'template-parts/engagement-form', null, array( 'slug' => 'contact' ) ); ?>
					</div>
				</section>

				<section class="contact-visit" aria-labelledby="contact-visit-title">
					<div class="contact-visit__address">
						<?php wommi_kicker( 'Visit us in York' ); ?>
						<h2 id="contact-visit-title">Come worship with us</h2>
						<address><?php echo esc_html( $church['address'] ); ?></address>
					</div>
					<?php if ( $sunday_service ) : ?>
						<div class="contact-visit__service">
							<span>Sunday worship</span>
							<strong><?php echo esc_html( $sunday_service['time'] ); ?></strong>
						</div>
					<?php endif; ?>
					<div class="contact-visit__actions">
						<?php wommi_button( 'Get Directions', $church['map'], 'outline' ); ?>
						<?php wommi_button( 'Plan a Visit', wommi_page_url( 'visit' ) ); ?>
					</div>
				</section>
			</div>
			<?php break;
		case 'archives': ?>
			<section class="resource-hub" aria-label="Browse resources">
				<div class="section-head"><h2>Explore the Library</h2><p>Choose a collection of teachings, testimonies, and study resources for your walk with God.</p></div>
				<div class="resource-hub-grid">
					<?php
					$teaching_count = (int) wp_count_posts( 'teaching' )->publish;
					$hub_items = array(
						array( 'Teachings', 'Teachings from our pastor to encourage and build your faith.', get_post_type_archive_link( 'teaching' ), $teaching_count ),
					);
					foreach ( wommi_resource_categories() as $category_slug => $resource ) :
						$category = get_category_by_slug( $category_slug );
						$hub_items[] = array( $resource[0], $resource[1], wommi_resource_category_url( $category_slug ), $category ? (int) $category->count : 0 );
					endforeach;
					foreach ( $hub_items as $hub_item ) : ?>
						<a class="resource-hub-card" href="<?php echo esc_url( $hub_item[2] ); ?>">
							<span class="resource-hub-card__eyebrow"><?php echo esc_html( number_format_i18n( $hub_item[3] ) . ' ' . ( 1 === $hub_item[3] ? 'item' : 'items' ) ); ?></span>
							<h3><?php echo esc_html( $hub_item[0] ); ?></h3>
							<p><?php echo esc_html( $hub_item[1] ); ?></p>
							<span class="resource-hub-card__link">Browse collection <?php wommi_icon( 'arrow' ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
			<section class="resource-latest" id="articles" aria-labelledby="resource-latest-title">
				<div class="section-head resource-latest__head"><div><?php wommi_kicker( 'From the Blog' ); ?><h2 id="resource-latest-title">Latest Articles</h2></div><?php wommi_button( 'View All Articles', wommi_resource_category_url( 'articles' ), 'outline' ); ?></div>
				<?php
				$article_category = get_category_by_slug( 'articles' );
				$latest_articles = $article_category ? get_posts( array( 'category' => $article_category->term_id, 'posts_per_page' => 3, 'post_status' => 'publish' ) ) : array();
				?>
				<?php if ( $latest_articles ) : ?>
					<div class="resource-post-grid">
						<?php foreach ( $latest_articles as $resource_post ) : get_template_part( 'template-parts/resource-post-card', null, array( 'post' => $resource_post ) ); endforeach; ?>
					</div>
				<?php else : ?>
					<div class="reading-panel resource-empty"><h3>Articles are on the way</h3><p>New articles will appear here as they are published.</p></div>
				<?php endif; ?>
			</section>
			<section class="reading-panel resource-devotional" id="devotional">
				<?php wommi_kicker( 'Meditate on This' ); ?>
				<h2>The Reality of You in Christ</h2>
				<p>When you were born again, your old self died with Christ and was raised to new life (Galatians 2:20; Romans 6:4). In that moment, God gave you a new nature, His own nature. You are born of Him. You carry His life inside you. You are His child.</p>
				<p>God has reconciled us to Himself through Jesus Christ and has given us the ministry of reconciliation (2 Corinthians 5:18–19).</p>
			</section>
			<section class="resource-next-step"><div><h2>Looking for a new beginning?</h2><p>Read a prayer of salvation and let us know if you would like someone from the church to follow up with you.</p></div><?php wommi_button( 'Connect With Us', wommi_page_url( 'connect' ) ); ?></section>
			<?php break;
		case 'connect': ?>
			<section class="reading-panel salvation-panel">
				<?php wommi_kicker( 'A New Beginning' ); ?>
				<h2>Prayer for Salvation and the Baptism of the Holy Spirit</h2>
				<p><?php echo esc_html( wommi_salvation_prayer() ); ?></p>
			</section>
			<?php get_template_part( 'template-parts/engagement-form', null, array( 'slug' => 'connect' ) ); ?>
			<?php break;
		case 'give': ?>
			<?php get_template_part( 'template-parts/giving-flow' ); ?>
			<?php break;
		case 'join-vision-project':
			$all_projects = wommi_project_details();
			$selected     = sanitize_key( wp_unslash( $_GET['project'] ?? '' ) );
			$status       = sanitize_key( wp_unslash( $_GET['joined'] ?? '' ) );
			?>
			<div class="teachings-layout">
				<div class="teachings-main">
					<section class="reading-panel join-project-panel">
						<?php wommi_kicker( 'Odinaka Agummadu Ministries' ); ?>
						<h2><?php esc_html_e( 'Join a Vision Project', 'wommi' ); ?></h2>
						<p><?php esc_html_e( 'This is an initial inquiry, not a commitment. Select a project, provide your name and email, and briefly tell us why you are interested. Fields marked * are required; all other personal details are optional. If a project needs more information later, our team will explain why before asking.', 'wommi' ); ?></p>
						<p class="project-join-form__privacy"><?php esc_html_e( 'Your submission is emailed to info@wommi.org and is not stored in this website\'s database.', 'wommi' ); ?></p>

						<?php if ( '1' === $status ) : ?>
							<p class="form-notice form-notice--success" role="status"><?php esc_html_e( 'Thank you! Your Vision Project inquiry has been sent to info@wommi.org.', 'wommi' ); ?></p>
						<?php elseif ( 'invalid' === $status ) : ?>
							<p class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'Please select a project, provide your name and a valid email address, and tell us briefly why you are interested.', 'wommi' ); ?></p>
						<?php elseif ( 'error' === $status ) : ?>
							<p class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'We could not send your submission right now. Please try again or email info@wommi.org directly.', 'wommi' ); ?></p>
						<?php endif; ?>

						<form class="project-join-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
							<input type="hidden" name="action" value="wommi_join_project">
							<?php wp_nonce_field( 'wommi_join_project' ); ?>

							<div class="project-join-form__grid">
								<label class="project-join-form__full">
									<span><?php esc_html_e( 'Select a vision project', 'wommi' ); ?> *</span>
									<select name="project" required>
										<option value=""><?php esc_html_e( 'Choose a project', 'wommi' ); ?></option>
										<?php foreach ( $all_projects as $project_slug => $project_item ) : ?>
											<option value="<?php echo esc_attr( $project_slug ); ?>" <?php selected( $selected, $project_slug ); ?>><?php echo esc_html( $project_item['title'] ); ?></option>
										<?php endforeach; ?>
									</select>
								</label>

								<label>
									<span><?php esc_html_e( 'Full name', 'wommi' ); ?> *</span>
									<input type="text" name="name" required autocomplete="name" placeholder="<?php esc_attr_e( 'First and last name', 'wommi' ); ?>">
								</label>

								<label>
									<span><?php esc_html_e( 'Home address (optional)', 'wommi' ); ?></span>
									<input type="text" name="address" autocomplete="street-address">
									<small><?php esc_html_e( 'Not needed for an initial inquiry. Share it only if you are comfortable.', 'wommi' ); ?></small>
								</label>

								<label>
									<span><?php esc_html_e( 'Profession or trade (optional)', 'wommi' ); ?></span>
									<input type="text" name="profession">
									<small><?php esc_html_e( 'Can help us understand skills you may want to contribute.', 'wommi' ); ?></small>
								</label>

								<label>
									<span><?php esc_html_e( 'Age (optional)', 'wommi' ); ?></span>
									<input type="number" name="age" min="1" max="120">
									<small><?php esc_html_e( 'May help us check age suitability for the selected project.', 'wommi' ); ?></small>
								</label>

								<label>
									<span><?php esc_html_e( 'Date of birth (optional)', 'wommi' ); ?></span>
									<input type="date" name="dob">
									<small><?php esc_html_e( 'Leave blank for now. If age verification is needed later, we will explain why.', 'wommi' ); ?></small>
								</label>

								<label>
									<span><?php esc_html_e( 'Place of birth (optional)', 'wommi' ); ?></span>
									<input type="text" name="pob">
									<small><?php esc_html_e( 'Not needed to reply to your inquiry. Share only if you are comfortable.', 'wommi' ); ?></small>
								</label>

								<label>
									<span><?php esc_html_e( 'Phone number (optional)', 'wommi' ); ?></span>
									<input type="tel" name="telephone" autocomplete="tel">
									<small><?php esc_html_e( 'Optional; we can follow up by email.', 'wommi' ); ?></small>
								</label>

								<label>
									<span><?php esc_html_e( 'Email address', 'wommi' ); ?> *</span>
									<input type="email" name="email" required autocomplete="email">
								</label>

								<label>
									<span><?php esc_html_e( 'Sex (optional)', 'wommi' ); ?></span>
									<select name="sex">
										<option value=""><?php esc_html_e( 'Select', 'wommi' ); ?></option>
										<option value="Male"><?php esc_html_e( 'Male', 'wommi' ); ?></option>
										<option value="Female"><?php esc_html_e( 'Female', 'wommi' ); ?></option>
									</select>
									<small><?php esc_html_e( 'Not needed for an initial inquiry. Share only if you are comfortable.', 'wommi' ); ?></small>
								</label>

								<label class="project-join-form__full">
									<span><?php esc_html_e( 'Why are you interested in this project?', 'wommi' ); ?> *</span>
									<textarea name="reason" rows="4" required></textarea>
								</label>
							</div>

							<p class="project-join-form__actions">
								<button class="pill pill--gold" type="submit">
									<span><?php esc_html_e( 'Send Inquiry', 'wommi' ); ?></span>
									<span class="pill__icon"><?php wommi_icon( 'arrow' ); ?></span>
								</button>
							</p>
						</form>
					</section>
				</div>
				<?php get_template_part( 'template-parts/projects-sidebar' ); ?>
			</div>
			<?php break;
		default:
			if ( in_array( $slug, array( 'prayer-request', 'partner', 'invite' ), true ) ) : ?>
				<?php get_template_part( 'template-parts/engagement-form', null, array( 'slug' => $slug ) ); ?>
			<?php endif;
			break;
	endswitch; ?>
</div>
