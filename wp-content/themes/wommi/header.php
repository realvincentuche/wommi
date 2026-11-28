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
	<a href="<?php echo esc_url( is_front_page() ? '#visit' : wommi_page_url( 'visit' ) ); ?>"><?php wommi_icon( 'calendar' ); ?> <span>Join us this Sunday at 9:00 a.m.</span></a>
	<a class="announcement__give" href="<?php echo esc_url( wommi_page_url( 'give' ) ); ?>">Give Online</a>
</div>
<header class="site-header">
	<div class="site-header__inner">
		<?php wommi_brand(); ?>
		<nav class="site-nav" id="site-menu" aria-label="<?php esc_attr_e( 'Primary navigation', 'wommi' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'wommi_menu_fallback', 'menu_class' => 'menu', 'depth' => 1 ) ); ?>
		</nav>
		<a class="header-location" href="<?php echo esc_url( wommi_page_url( 'visit' ) ); ?>">
			<span class="header-location__icon"><?php wommi_icon( 'pin' ); ?></span>
			<span><small>Visit us in</small><strong>York, Pennsylvania</strong></span>
		</a>
		<div class="header-cta"><?php wommi_button( 'Plan a Visit', wommi_page_url( 'visit' ) ); ?></div>
		<button class="menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="site-menu" type="button"><?php wommi_icon( 'menu' ); ?></button>
	</div>
	<nav class="quick-menu" id="quick-menu" aria-label="Quick links" hidden>
		<a href="<?php echo esc_url( wommi_page_url( 'visit' ) ); ?>">Plan a Visit</a>
		<a href="<?php echo esc_url( wommi_page_url( 'prayer-request' ) ); ?>">Request Prayer</a>
		<a href="<?php echo esc_url( wommi_page_url( 'give' ) ); ?>">Give</a>
	</nav>
</header>
