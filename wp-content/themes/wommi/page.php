<?php
defined( 'ABSPATH' ) || exit;
get_header();
$page = get_queried_object();
?>
<main id="main">
	<?php get_template_part( 'template-parts/inner-hero' ); ?>
	<?php get_template_part( 'template-parts/church-page', null, array( 'page' => $page ) ); ?>
	<?php get_template_part( 'template-parts/dynamic-content' ); ?>
</main>
<?php get_footer(); ?>
