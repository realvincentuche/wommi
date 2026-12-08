<?php
/** One vision project card in the archive grid. */
defined( 'ABSPATH' ) || exit;

$post_id   = get_the_ID();
$photo     = get_the_post_thumbnail_url( $post_id, 'large' );
$excerpt   = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 24 );
?>
<article <?php post_class( 'project-card' ); ?>>
	<a class="project-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<img src="<?php echo esc_url( $photo ?: wommi_image( 'outreach' ) ); ?>" alt="" width="640" height="400" loading="lazy" decoding="async">
	</a>
	<div class="project-card__body">
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="project-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
		<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Explore the project', 'wommi' ); ?><?php wommi_icon( 'arrow' ); ?></a>
	</div>
</article>
