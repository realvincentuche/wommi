<?php
/** Audio and video players for a single teaching. */
defined( 'ABSPATH' ) || exit;

$post_id     = get_the_ID();
$audio_id    = (int) get_post_meta( $post_id, '_wommi_teaching_audio_id', true );
$video_id    = (int) get_post_meta( $post_id, '_wommi_teaching_video_id', true );
$video_url   = get_post_meta( $post_id, '_wommi_teaching_video_url', true );
$audio_url   = $audio_id && wp_attachment_is( 'audio', $audio_id ) ? wp_get_attachment_url( $audio_id ) : '';
$video_file  = $video_id && wp_attachment_is( 'video', $video_id ) ? wp_get_attachment_url( $video_id ) : '';
$video_embed = $video_url ? wp_oembed_get( $video_url ) : '';

if ( ! $audio_url && ! $video_file && ! $video_url ) {
	return;
}
?>
<div class="teaching-media">
	<?php if ( $audio_url ) : ?>
		<section class="teaching-media__item">
			<h2><?php wommi_icon( 'play' ); ?><?php esc_html_e( 'Listen to the teaching', 'wommi' ); ?></h2>
			<audio controls preload="metadata" src="<?php echo esc_url( $audio_url ); ?>"></audio>
			<p class="teaching-media__link"><a class="text-link" href="<?php echo esc_url( $audio_url ); ?>" download><?php esc_html_e( 'Download audio', 'wommi' ); ?><?php wommi_icon( 'arrow' ); ?></a></p>
		</section>
	<?php endif; ?>

	<?php if ( $video_embed || $video_file || $video_url ) : ?>
		<section class="teaching-media__item">
			<h2><?php wommi_icon( 'youtube' ); ?><?php esc_html_e( 'Watch the teaching', 'wommi' ); ?></h2>
			<?php if ( $video_embed ) : ?>
				<div class="teaching-embed"><?php echo $video_embed; // Sanitized oEmbed markup from WordPress. ?></div>
			<?php endif; ?>
			<?php if ( $video_file ) : ?>
				<video class="teaching-media__video" controls preload="metadata" src="<?php echo esc_url( $video_file ); ?>" aria-label="<?php esc_attr_e( 'Uploaded video', 'wommi' ); ?>"></video>
			<?php endif; ?>
			<?php if ( ! $video_embed && $video_url ) : ?>
				<p class="teaching-media__link"><a class="text-link" href="<?php echo esc_url( $video_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Watch on the video site', 'wommi' ); ?><?php wommi_icon( 'arrow' ); ?></a></p>
			<?php endif; ?>
		</section>
	<?php endif; ?>
</div>
