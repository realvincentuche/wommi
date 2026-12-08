<?php
/** Individual Vision Project page layout with content, prev/next navigation, and sidebar. */
defined( 'ABSPATH' ) || exit;

$slug     = wommi_current_project_slug();
$projects = wommi_project_details();
$project  = $projects[ $slug ] ?? null;
if ( ! $project ) {
	return;
}

$keys       = array_keys( $projects );
$index      = array_search( $slug, $keys, true );
$prev_slug  = ( false !== $index && $index > 0 ) ? $keys[ $index - 1 ] : '';
$next_slug  = ( false !== $index && $index < count( $keys ) - 1 ) ? $keys[ $index + 1 ] : '';
$prev_item  = $prev_slug ? $projects[ $prev_slug ] : null;
$next_item  = $next_slug ? $projects[ $next_slug ] : null;
?>
<div class="section wrap teachings-shell">
	<div class="teachings-layout">
		<div class="teachings-main project-single">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'project-entry' ); ?>>
					<div class="project-single__content">
						<?php
						if ( '' !== trim( get_the_content() ) ) {
							the_content();
							wp_link_pages();
						} else {
							echo wp_kses_post( $project['content'] );
						}
						?>
					</div>
					<div class="project-single__cta">
						<?php wommi_button( __( 'Join a Vision Project', 'wommi' ), add_query_arg( 'project', $slug, wommi_page_url( 'join-vision-project' ) ) ); ?>
					</div>
					<?php if ( 'rope' === $slug ) : ?>
						<p class="project-credit">
							<?php
							echo wp_kses_post( sprintf(
								/* translators: 1: photographer, 2: license, 3: source. */
								__( 'Photos: %1$s (cropped), %2$s, via %3$s.', 'wommi' ),
								'<a href="https://commons.wikimedia.org/wiki/File:Nigerian_Youths_Having_Fun_at_Takwa_Bay_Beach,_Lagos.jpg" rel="nofollow">KING DAYO</a>',
								'<a href="https://creativecommons.org/licenses/by-sa/4.0/" rel="nofollow">CC BY-SA 4.0</a>',
								'<a href="https://commons.wikimedia.org/" rel="nofollow">Wikimedia Commons</a>'
							) );
							?>
						</p>
					<?php endif; ?>
				</article>
			<?php endwhile; ?>

			<?php if ( $prev_item || $next_item ) : ?>
				<nav class="navigation post-navigation project-navigation" aria-label="<?php esc_attr_e( 'Project navigation', 'wommi' ); ?>">
					<div class="nav-links">
						<?php if ( $prev_item ) : ?>
							<div class="nav-previous">
								<a class="project-nav-card" href="<?php echo esc_url( wommi_project_url( $prev_slug ) ); ?>" rel="prev">
									<span class="project-nav-card__media">
										<img src="<?php echo esc_url( wommi_image( $prev_item['card_image'] ) ); ?>" alt="" width="64" height="64" loading="lazy" decoding="async">
									</span>
									<span class="project-nav-card__text">
										<small><?php esc_html_e( 'Previous project', 'wommi' ); ?></small>
										<span class="project-nav-card__title"><?php echo esc_html( $prev_item['title'] ); ?></span>
									</span>
								</a>
							</div>
						<?php endif; ?>
						<?php if ( $next_item ) : ?>
							<div class="nav-next">
								<a class="project-nav-card project-nav-card--next" href="<?php echo esc_url( wommi_project_url( $next_slug ) ); ?>" rel="next">
									<span class="project-nav-card__text">
										<small><?php esc_html_e( 'Next project', 'wommi' ); ?></small>
										<span class="project-nav-card__title"><?php echo esc_html( $next_item['title'] ); ?></span>
									</span>
									<span class="project-nav-card__media">
										<img src="<?php echo esc_url( wommi_image( $next_item['card_image'] ) ); ?>" alt="" width="64" height="64" loading="lazy" decoding="async">
									</span>
								</a>
							</div>
						<?php endif; ?>
					</div>
				</nav>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/projects-sidebar' ); ?>
	</div>
</div>
