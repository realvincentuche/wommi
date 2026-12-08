<?php
/** Teachings archive and taxonomy loop. */
defined( 'ABSPATH' ) || exit;

$is_term      = is_tax( array( 'teaching_category', 'teaching_tag' ) );
$categories   = get_terms( array( 'taxonomy' => 'teaching_category', 'hide_empty' => true ) );
$archive_url  = get_post_type_archive_link( 'teaching' );
$current_term = $is_term ? get_queried_object_id() : 0;
?>
<div class="section wrap teachings-shell">
	<?php get_template_part( 'template-parts/teachings-featured' ); ?>
	<div class="teachings-layout">
		<div class="teachings-main">
			<?php if ( $categories && ! is_wp_error( $categories ) && ! is_search() ) : ?>
				<nav class="teaching-filters" aria-label="<?php esc_attr_e( 'Teaching topics', 'wommi' ); ?>">
					<a class="teaching-filter" href="<?php echo esc_url( $archive_url ); ?>"<?php echo $is_term ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All Teachings', 'wommi' ); ?></a>
					<?php foreach ( $categories as $category ) : ?>
						<a class="teaching-filter" href="<?php echo esc_url( get_term_link( $category ) ); ?>"<?php echo ( $current_term === $category->term_id && is_tax( 'teaching_category' ) ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $category->name ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="teaching-grid">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'template-parts/teaching-card' ); ?>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Previous', 'wommi' ), 'next_text' => __( 'Next', 'wommi' ) ) ); ?>
			<?php else : ?>
				<?php if ( is_search() ) : ?>
					<div class="reading-panel teaching-empty">
						<?php wommi_kicker( 'No Results' ); ?>
						<h2><?php esc_html_e( 'No teachings found', 'wommi' ); ?></h2>
						<p>
							<?php
							printf(
								/* translators: %s is the search query. */
								esc_html__( 'Nothing matches “%s”. Try another word or browse every message.', 'wommi' ),
								esc_html( get_search_query( false ) )
							);
							?>
						</p>
						<?php wommi_button( 'Browse All Teachings', $archive_url ); ?>
					</div>
				<?php else : ?>
					<div class="reading-panel teaching-empty">
						<?php wommi_kicker( 'Coming Soon' ); ?>
						<h2><?php esc_html_e( 'Teachings are on the way', 'wommi' ); ?></h2>
						<p><?php esc_html_e( 'New messages from our pastor will appear here. In the meantime, explore the articles and devotional in the archives.', 'wommi' ); ?></p>
						<?php wommi_button( 'Explore the Archives', wommi_page_url( 'archives' ) ); ?>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/teachings-sidebar' ); ?>
	</div>
</div>
