<?php
/** Right sidebar on individual Vision Project pages listing the other projects. */
defined( 'ABSPATH' ) || exit;

$current_slug = wommi_current_project_slug();
$projects     = wommi_project_details();
if ( $current_slug && isset( $projects[ $current_slug ] ) ) {
	unset( $projects[ $current_slug ] );
}
?>
<aside class="teachings-sidebar" aria-label="<?php esc_attr_e( 'Vision projects sidebar', 'wommi' ); ?>">
	<section class="teaching-widget">
		<h2 class="teaching-widget__title"><?php esc_html_e( 'Other Projects', 'wommi' ); ?></h2>
		<?php if ( $projects ) : ?>
			<ul class="teaching-mini-list">
				<?php foreach ( $projects as $slug => $item ) : ?>
					<li class="teaching-mini">
						<a class="teaching-mini__media" href="<?php echo esc_url( wommi_project_url( $slug ) ); ?>" tabindex="-1" aria-hidden="true">
							<img src="<?php echo esc_url( wommi_image( $item['card_image'] ) ); ?>" alt="" width="64" height="64" loading="lazy" decoding="async">
						</a>
						<div>
							<a class="teaching-mini__title" href="<?php echo esc_url( wommi_project_url( $slug ) ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
							<?php if ( ! empty( $item['excerpt'] ) ) : ?>
								<p class="teaching-mini__excerpt"><?php echo esc_html( $item['excerpt'] ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="teaching-widget__empty"><?php esc_html_e( 'No other projects to show.', 'wommi' ); ?></p>
		<?php endif; ?>
	</section>
</aside>
