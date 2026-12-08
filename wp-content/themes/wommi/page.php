<?php
defined( 'ABSPATH' ) || exit;
get_header();
$page = get_queried_object();
?>
<main id="main">
	<?php get_template_part( 'template-parts/inner-hero' ); ?>
	<?php if ( wommi_current_project_slug() ) : ?>
		<?php get_template_part( 'template-parts/project-single' ); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/church-page', null, array( 'page' => $page ) ); ?>
		<?php get_template_part( 'template-parts/dynamic-content' ); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
