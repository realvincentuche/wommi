<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main">
	<?php get_template_part( 'template-parts/inner-hero' ); ?>
	<div class="section wrap teachings-shell">
		<div class="teachings-layout">
			<div class="teachings-main teaching-single">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'teaching-entry' ); ?>>
						<div class="teaching-single__meta">
							<span class="teaching-single__date"><?php wommi_icon( 'calendar' ); ?><?php echo esc_html( wommi_teaching_date() ); ?></span>
							<?php $categories = get_the_terms( get_the_ID(), 'teaching_category' ); ?>
							<?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
								<span class="teaching-single__cats">
									<?php foreach ( $categories as $category ) : ?>
										<a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
									<?php endforeach; ?>
								</span>
							<?php endif; ?>
						</div>
						<?php get_template_part( 'template-parts/teaching-media' ); ?>
						<div class="teaching-single__content"><?php the_content(); ?><?php wp_link_pages(); ?></div>
						<?php $tags = get_the_terms( get_the_ID(), 'teaching_tag' ); ?>
						<?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
							<div class="teaching-single__terms">
								<?php foreach ( $tags as $tag ) : ?>
									<a class="teaching-tag" href="<?php echo esc_url( get_term_link( $tag ) ); ?>">#<?php echo esc_html( $tag->name ); ?></a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</article>
					<?php
					the_post_navigation( array(
						'prev_text' => '<small>' . esc_html__( 'Previous teaching', 'wommi' ) . '</small> %title',
						'next_text' => '<small>' . esc_html__( 'Next teaching', 'wommi' ) . '</small> %title',
					) );
					?>
				<?php endwhile; ?>
			</div>

			<?php get_template_part( 'template-parts/teachings-sidebar' ); ?>
		</div>
	</div>
</main>
<?php get_footer(); ?>
