<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<main id="main">
	<?php get_template_part( 'template-parts/inner-hero' ); ?>
	<div class="section wrap"><p>We couldn’t find the page you’re looking for.</p><?php wommi_button( 'Back to Home', home_url( '/' ) ); ?></div>
</main>
<?php get_footer(); ?>
