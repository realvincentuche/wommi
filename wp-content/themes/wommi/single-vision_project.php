<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<main id="main">
	<?php get_template_part( 'template-parts/inner-hero' ); ?>
	<div class="section wrap teachings-shell">
		<div class="teachings-layout">
			<div class="teachings-main project-single">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'project-entry' ); ?>>
						<?php get_template_part( 'template-parts/project-media' ); ?>
						<div class="project-single__content"><?php the_content(); ?><?php wp_link_pages(); ?></div>
					</article>
					<?php
					the_post_navigation( array(
						'prev_text' => '<small>' . esc_html__( 'Previous project', 'wommi' ) . '</small> %title',
						'next_text' => '<small>' . esc_html__( 'Next project', 'wommi' ) . '</small> %title',
					) );
					?>
				<?php endwhile; ?>
			</div>

			<?php get_template_part( 'template-parts/projects-sidebar' ); ?>
		</div>
	</div>
</main>
<?php get_footer(); ?>
