<?php
/** One teaching card in the archive grid. */
defined( 'ABSPATH' ) || exit;

$post_id   = get_the_ID();
$photo     = get_the_post_thumbnail_url( $post_id, 'large' );
$audio_id  = (int) get_post_meta( $post_id, '_wommi_teaching_audio_id', true );
$video_id  = (int) get_post_meta( $post_id, '_wommi_teaching_video_id', true );
$video_url = get_post_meta( $post_id, '_wommi_teaching_video_url', true );
$has_audio = $audio_id && wp_attachment_is( 'audio', $audio_id );
$has_video = $video_url || ( $video_id && wp_attachment_is( 'video', $video_id ) );
$date      = wommi_teaching_date( $post_id );
$terms     = get_the_terms( $post_id, 'teaching_category' );
$category  = $terms && ! is_wp_error( $terms ) ? $terms[0]->name : '';
$excerpt   = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 24 );
$action    = ( $has_audio || $has_video ) ? __( 'Read, watch, or listen', 'wommi' ) : __( 'Read the teaching', 'wommi' );
?>
<article <?php post_class( 'teaching-card' ); ?>>
	<a class="teaching-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<img src="<?php echo esc_url( $photo ?: wommi_image( 'study' ) ); ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
		<?php if ( $has_audio || $has_video ) : ?>
			<span class="teaching-card__badges">
				<?php if ( $has_audio ) : ?><span class="teaching-card__badge"><?php esc_html_e( 'Audio', 'wommi' ); ?></span><?php endif; ?>
				<?php if ( $has_video ) : ?><span class="teaching-card__badge"><?php esc_html_e( 'Video', 'wommi' ); ?></span><?php endif; ?>
			</span>
		<?php endif; ?>
	</a>
	<div class="teaching-card__body">
		<p class="teaching-card__meta"><?php echo esc_html( trim( $date . ( $category ? ' · ' . $category : '' ) ) ); ?></p>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="teaching-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
		<a class="text-link" href="<?php the_permalink(); ?>"><?php echo esc_html( $action ); ?><?php wommi_icon( 'arrow' ); ?></a>
	</div>
</article>
