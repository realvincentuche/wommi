<?php
defined( 'ABSPATH' ) || exit;
get_header();
$page = get_queried_object();
?>
<main id="main">
	<header class="inner-hero brush-bottom">
		<div class="wrap">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<h1><?php echo esc_html( get_the_title( $page ) ); ?></h1>
		</div>
	</header>
	<?php get_template_part( 'template-parts/church-page', null, array( 'page' => $page ) ); ?>
	<?php get_template_part( 'template-parts/dynamic-content' ); ?>
</main>
<?php get_footer(); ?>
