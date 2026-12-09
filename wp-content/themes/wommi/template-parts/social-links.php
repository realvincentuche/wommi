<?php
/** Shared social profile links for the Contact page and footer. */
defined( 'ABSPATH' ) || exit;

$variant = 'footer' === ( $args['variant'] ?? '' ) ? 'footer' : 'contact';
$socials = array(
	'youtube'   => 'YouTube',
	'facebook'  => 'Facebook',
	'instagram' => 'Instagram',
);
?>
<nav class="<?php echo esc_attr( 'footer' === $variant ? 'footer-social' : 'contact-social' ); ?>" aria-label="Social media">
	<?php foreach ( $socials as $key => $label ) : ?>
		<?php $profile_url = wommi_social_profile_url( $key . '_url' ); ?>
		<a href="<?php echo esc_url( $profile_url ?: '#' ); ?>" aria-label="<?php echo esc_attr( $label ); ?>">
			<?php wommi_icon( $key ); ?>
			<?php if ( 'contact' === $variant ) : ?><span><?php echo esc_html( $label ); ?></span><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
