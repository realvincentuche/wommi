<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'wommi' ); ?></a>
<div class="announcement" id="site-top" tabindex="-1">
	<a href="<?php echo esc_url( is_front_page() ? '#visit' : wommi_page_url( 'visit' ) ); ?>"><?php wommi_icon( 'calendar' ); ?> <span>Join us for Sunday worship in York, PA</span></a>
	<a class="announcement__give" href="<?php echo esc_url( wommi_page_url( 'give' ) ); ?>">Ways to Give</a>
</div>
<header class="site-header">
	<div class="wrap site-header__inner">
		<?php wommi_brand(); ?>
		<nav class="site-nav" id="site-menu" aria-label="<?php esc_attr_e( 'Primary navigation', 'wommi' ); ?>">
			<?php wommi_header_menu( 'header-links' ); ?>
		</nav>
		<?php wommi_header_visit_details( false ); ?>
		<button class="menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="header-menu-panel" type="button"><?php wommi_icon( 'menu' ); ?></button>
	</div>
	<div class="header-menu-panel" id="header-menu-panel" hidden>
		<nav aria-label="<?php esc_attr_e( 'Expanded navigation', 'wommi' ); ?>">
			<?php wommi_header_menu( 'panel-links' ); ?>
		</nav>
		<div class="header-menu-panel__visit">
			<?php wommi_header_visit_details(); ?>
		</div>
	</div>
</header>
