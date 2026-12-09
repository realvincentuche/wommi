<?php
/** Render the authoritative weekly schedule. */
defined( 'ABSPATH' ) || exit;
?>
<ul class="schedule schedule--full">
	<?php foreach ( wommi_weekly_schedule() as $event ) : ?>
		<li>
			<span class="schedule__icon"><?php wommi_icon( 'calendar' ); ?></span>
			<span>
				<strong><?php echo esc_html( $event['day'] . ' | ' . $event['title'] ); ?></strong>
				<?php if ( $event['details'] ) : ?><small><?php echo esc_html( $event['details'] ); ?></small><?php endif; ?>
				<?php if ( $event['time'] ) : ?>
					<small><?php echo esc_html( $event['time'] ); ?></small>
				<?php else : ?>
					<small>Time not listed. <a href="mailto:info@wommi.org">Contact us for details.</a></small>
				<?php endif; ?>
			</span>
		</li>
	<?php endforeach; ?>
</ul>
