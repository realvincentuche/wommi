<?php
/** Vision projects archive loop. */
defined( 'ABSPATH' ) || exit;

$projects = wommi_get_projects();
?>
<div class="section wrap projects-shell">
	<div class="teachings-layout">
		<div class="teachings-main">
			<?php if ( $projects ) : ?>
				<div class="teaching-grid">
					<?php foreach ( $projects as $project ) : ?>
						<?php
						setup_postdata( $project );
						get_template_part( 'template-parts/project-card' );
						wp_reset_postdata();
						?>
					<?php endforeach; ?>
				</div>
				<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Previous', 'wommi' ), 'next_text' => __( 'Next', 'wommi' ) ) ); ?>
			<?php else : ?>
				<div class="reading-panel teaching-empty">
					<?php wommi_kicker( 'Vision Projects' ); ?>
					<h2><?php esc_html_e( 'No projects yet', 'wommi' ); ?></h2>
					<p><?php esc_html_e( 'Vision projects will appear here as they are added.', 'wommi' ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/projects-sidebar' ); ?>
	</div>
</div>
<?php wp_reset_postdata(); ?>
