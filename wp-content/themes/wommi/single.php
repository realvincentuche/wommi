<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<main id="main">
	<?php get_template_part( 'template-parts/inner-hero' ); ?>
	<div class="wrap posts">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</article>
			<?php the_post_navigation(); ?>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer(); ?>
