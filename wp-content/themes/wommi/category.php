<?php
defined( 'ABSPATH' ) || exit;
get_header();
$term = get_queried_object();
$resource_categories = wommi_resource_categories();
$category_title = $term instanceof WP_Term && isset( $resource_categories[ $term->slug ] ) ? $resource_categories[ $term->slug ][0] : ( $term instanceof WP_Term ? $term->name : 'Resources' );
?>
<main id="main">
	<?php get_template_part( 'template-parts/inner-hero' ); ?>
	<section class="section wrap resource-archive" aria-label="Resource articles">
		<?php if ( have_posts() ) : ?>
			<div class="resource-post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/resource-post-card', null, array( 'post' => get_post() ) ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Previous', 'wommi' ), 'next_text' => __( 'Next', 'wommi' ) ) ); ?>
		<?php else : ?>
			<div class="reading-panel resource-empty">
				<h2><?php echo esc_html( sprintf( 'No %s published yet', strtolower( $category_title ) ) ); ?></h2>
				<p>Check back soon for new resources.</p>
				<?php wommi_button( 'Back to Resources', wommi_page_url( 'archives' ), 'outline' ); ?>
			</div>
		<?php endif; ?>
	</section>
</main>
<?php get_footer(); ?>
