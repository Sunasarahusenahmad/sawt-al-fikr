<?php
/**
 * Single Audio Lecture Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header();
while ( have_posts() ) : the_post();
	$post_id         = get_the_ID();
	$audio_url       = get_post_meta( $post_id, '_sef_audio_url', true );
	$duration        = get_post_meta( $post_id, '_sef_audio_duration', true );
	$speaker         = get_post_meta( $post_id, '_sef_speaker', true );
	$series          = get_post_meta( $post_id, '_sef_lecture_series', true );
	$download_allowed = get_post_meta( $post_id, '_sef_download_allowed', true );
	$lang            = sef_get_language( $post_id );
	$share           = sef_social_share_links( $post_id );
	sef_increment_post_views( $post_id );
?>
<main id="main" class="site-main single-audio-main" role="main">
<div class="container container--narrow">

	<?php echo wp_kses_post( sef_get_breadcrumb() ); ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article single-audio-lecture' ); ?> lang="<?php echo esc_attr( $lang ); ?>">

		<header class="entry-header">
			<span class="badge badge--primary"><?php esc_html_e( 'آڈیو لیکچر', SEF_TEXT_DOMAIN ); ?></span>

			<h1 class="entry-title"><?php the_title(); ?></h1>

			<div class="lecture-details">
				<?php if ( $speaker ) : ?>
				<span class="lecture-speaker">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
					<?php echo esc_html( $speaker ); ?>
				</span>
				<?php endif; ?>
				<?php if ( $series ) : ?>
				<span class="lecture-series">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
					<?php echo esc_html( $series ); ?>
				</span>
				<?php endif; ?>
				<?php if ( $duration ) : ?>
				<span class="lecture-duration">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
					<?php echo esc_html( $duration ); ?>
				</span>
				<?php endif; ?>
				<time class="entry-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd F Y' ) ); ?></time>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
			<div class="entry-featured-image"><?php the_post_thumbnail( 'sef-featured', [ 'loading' => 'eager' ] ); ?></div>
			<?php endif; ?>
		</header>

		<!-- Custom Audio Player -->
		<?php if ( $audio_url ) : ?>
		<div class="audio-player-wrapper" role="region" aria-label="<?php esc_attr_e( 'Audio Player', SEF_TEXT_DOMAIN ); ?>">
			<div class="custom-audio-player" data-src="<?php echo esc_attr( $audio_url ); ?>">

				<!-- Hidden native audio element -->
				<audio id="sef-audio" preload="metadata" aria-hidden="true">
					<source src="<?php echo esc_url( $audio_url ); ?>" type="audio/mpeg">
					<source src="<?php echo esc_url( $audio_url ); ?>" type="audio/ogg">
					<?php esc_html_e( 'آپ کا براؤزر آڈیو سپورٹ نہیں کرتا۔', SEF_TEXT_DOMAIN ); ?>
				</audio>

				<!-- Player Controls -->
				<div class="audio-controls">
					<!-- Play/Pause -->
					<button class="audio-play-pause" id="audio-play-pause" aria-label="<?php esc_attr_e( 'Play', SEF_TEXT_DOMAIN ); ?>">
						<svg class="icon-play" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"/></svg>
						<svg class="icon-pause" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="display:none"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
					</button>

					<!-- Time display -->
					<div class="audio-time" id="audio-time">
						<span id="audio-current">0:00</span>
						<span class="audio-time-sep">/</span>
						<span id="audio-duration"><?php echo esc_html( $duration ?: '0:00' ); ?></span>
					</div>

					<!-- Progress bar -->
					<div class="audio-progress" role="slider" aria-label="<?php esc_attr_e( 'Seek', SEF_TEXT_DOMAIN ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" tabindex="0">
						<div class="audio-progress-track">
							<div class="audio-progress-fill" id="audio-progress-fill"></div>
							<div class="audio-progress-thumb" id="audio-progress-thumb"></div>
						</div>
					</div>

					<!-- Volume -->
					<div class="audio-volume">
						<button class="audio-mute" id="audio-mute" aria-label="<?php esc_attr_e( 'Mute', SEF_TEXT_DOMAIN ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
						</button>
						<input type="range" class="audio-volume-slider" id="audio-volume" min="0" max="1" step="0.1" value="1" aria-label="<?php esc_attr_e( 'Volume', SEF_TEXT_DOMAIN ); ?>">
					</div>

					<!-- Speed -->
					<div class="audio-speed">
						<select id="audio-speed" class="audio-speed-select" aria-label="<?php esc_attr_e( 'Playback Speed', SEF_TEXT_DOMAIN ); ?>">
							<option value="0.75">0.75x</option>
							<option value="1" selected>1x</option>
							<option value="1.25">1.25x</option>
							<option value="1.5">1.5x</option>
							<option value="2">2x</option>
						</select>
					</div>

					<!-- Download -->
					<?php if ( $download_allowed ) : ?>
					<a href="<?php echo esc_url( $audio_url ); ?>" download class="audio-download btn btn--ghost btn--sm" aria-label="<?php esc_attr_e( 'Download Audio', SEF_TEXT_DOMAIN ); ?>">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
						<?php esc_html_e( 'ڈاؤنلوڈ', SEF_TEXT_DOMAIN ); ?>
					</a>
					<?php endif; ?>
				</div><!-- .audio-controls -->
			</div><!-- .custom-audio-player -->
		</div>
		<?php endif; ?>

		<!-- Transcript / Description -->
		<?php if ( get_the_content() ) : ?>
		<div class="audio-transcript">
			<h2 class="transcript-title"><?php esc_html_e( 'تفصیل / ٹرانسکرپٹ', SEF_TEXT_DOMAIN ); ?></h2>
			<div class="entry-content post-content"><?php the_content(); ?></div>
		</div>
		<?php endif; ?>

		<!-- Share -->
		<div class="entry-share">
			<a href="<?php echo esc_url( $share['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-btn--whatsapp"><?php esc_html_e( 'شیئر', SEF_TEXT_DOMAIN ); ?></a>
			<a href="<?php echo esc_url( $share['telegram'] ); ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-btn--telegram"><?php esc_html_e( 'ٹیلیگرام', SEF_TEXT_DOMAIN ); ?></a>
			<button class="share-btn js-copy-link" data-url="<?php echo esc_attr( get_permalink() ); ?>"><?php esc_html_e( 'لنک کاپی', SEF_TEXT_DOMAIN ); ?></button>
		</div>

		<?php
		$related = sef_get_related_posts( $post_id, 4 );
		if ( $related->have_posts() ) :
		?>
		<section class="related-posts">
			<h2 class="related-posts-title"><?php esc_html_e( 'مزید لیکچرز', SEF_TEXT_DOMAIN ); ?></h2>
			<div class="related-posts-grid grid grid--4">
				<?php while ( $related->have_posts() ) : $related->the_post();
					get_template_part( 'template-parts/content/content-audio' );
				endwhile; wp_reset_postdata(); ?>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
	</article>

</div>
</main>
<?php endwhile; get_footer(); ?>
