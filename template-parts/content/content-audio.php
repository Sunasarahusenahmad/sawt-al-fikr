<?php
/**
 * Audio Lecture Card — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
$post_id  = get_the_ID();
$speaker  = get_post_meta( $post_id, '_sef_speaker', true );
$duration = get_post_meta( $post_id, '_sef_audio_duration', true );
$series   = get_post_meta( $post_id, '_sef_lecture_series', true );
$lang     = sef_get_language( $post_id );
?>
<article <?php post_class( 'post-card audio-card' ); ?> lang="<?php echo esc_attr( $lang ); ?>">
	<div class="post-card-image audio-card-image">
		<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'sef-card', [ 'loading' => 'lazy' ] ); ?></a>
		<?php else : ?>
		<div class="audio-card-placeholder"><span aria-hidden="true">🎙</span></div>
		<?php endif; ?>
		<?php if ( $duration ) : ?><span class="audio-duration-badge"><?php echo esc_html( $duration ); ?></span><?php endif; ?>
		<div class="audio-play-overlay" aria-hidden="true">
			<svg width="48" height="48" viewBox="0 0 24 24" fill="white" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="rgba(0,0,0,0.5)"/><polygon points="10 8 16 12 10 16 10 8" fill="white"/></svg>
		</div>
	</div>
	<div class="post-card-body">
		<span class="badge badge--primary"><?php esc_html_e( 'آڈیو لیکچر', SEF_TEXT_DOMAIN ); ?></span>
		<h3 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $speaker ) : ?><p class="audio-speaker"><?php echo esc_html( $speaker ); ?></p><?php endif; ?>
		<?php if ( $series ) : ?><p class="audio-series"><?php echo esc_html( $series ); ?></p><?php endif; ?>
		<div class="post-card-meta"><span class="card-date"><?php the_date(); ?></span></div>
	</div>
</article>
