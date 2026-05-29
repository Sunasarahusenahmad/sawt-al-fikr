<?php
/**
 * Standard Post Card — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */

// Support both loop context and passed post object
if ( isset( $args['post_obj'] ) ) {
	$card_post = $args['post_obj'];
	setup_postdata( $GLOBALS['post'] = $card_post );
	$post_id = $card_post->ID;
} else {
	$post_id = get_the_ID();
}

$size       = $args['size'] ?? 'sef-card';
$thumb_url  = get_the_post_thumbnail_url( $post_id, $size );
$post_type  = get_post_type( $post_id );
$lang       = sef_get_language( $post_id );
$author_id  = get_post_field( 'post_author', $post_id );
$categories = get_the_category( $post_id );
if ( ! $categories ) {
	$categories = get_the_terms( $post_id, 'islamic_category' );
}
$primary_cat = ( $categories && ! is_wp_error( $categories ) ) ? $categories[0] : null;
$share_links = sef_social_share_links( $post_id );
?>

<article <?php post_class( 'post-card', $post_id ); ?> lang="<?php echo esc_attr( $lang ); ?>">

	<!-- Card Image -->
	<?php if ( $thumb_url ) : ?>
	<div class="post-card-image">
		<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="post-card-image-link" tabindex="-1" aria-hidden="true">
			<img
				src="<?php echo esc_url( $thumb_url ); ?>"
				alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>"
				loading="lazy"
				class="post-card-thumb"
				width="600"
				height="400"
			>
		</a>
		<?php if ( $primary_cat ) : ?>
		<a
			href="<?php echo esc_url( get_term_link( $primary_cat ) ); ?>"
			class="post-card-category badge badge--primary"
		><?php echo esc_html( $primary_cat->name ); ?></a>
		<?php endif; ?>
	</div>
	<?php else : ?>
	<div class="post-card-image post-card-image--placeholder">
		<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" tabindex="-1" aria-hidden="true">
			<div class="post-card-placeholder-bg">
				<span class="post-type-icon" aria-hidden="true">
					<?php
					$icons = [ 'post' => '📄', 'fatwa' => '📖', 'qna' => '💬', 'audio_lecture' => '🎙' ];
					echo esc_html( $icons[ $post_type ] ?? '📄' );
					?>
				</span>
			</div>
		</a>
		<?php if ( $primary_cat ) : ?>
		<a href="<?php echo esc_url( get_term_link( $primary_cat ) ); ?>" class="post-card-category badge badge--primary"><?php echo esc_html( $primary_cat->name ); ?></a>
		<?php endif; ?>
	</div>
	<?php endif; ?>

	<!-- Card Body -->
	<div class="post-card-body">

		<!-- Post Type Badge (non-post types) -->
		<?php if ( 'post' !== $post_type ) : ?>
		<span class="post-type-label badge badge--muted"><?php echo esc_html( sef_get_post_type_label( $post_type ) ); ?></span>
		<?php endif; ?>

		<!-- Title -->
		<h3 class="post-card-title">
			<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
				<?php echo esc_html( get_the_title( $post_id ) ); ?>
			</a>
		</h3>

		<!-- Excerpt -->
		<p class="post-card-excerpt"><?php echo esc_html( sef_excerpt( 18, $post_id ) ); ?></p>

		<!-- Meta -->
		<div class="post-card-meta">
			<div class="card-author">
				<img
					src="<?php echo esc_url( get_avatar_url( $author_id, [ 'size' => 32 ] ) ); ?>"
					alt="<?php echo esc_attr( get_the_author_meta( 'display_name', $author_id ) ); ?>"
					width="32"
					height="32"
					loading="lazy"
					class="card-author-avatar"
				>
				<span class="card-author-name"><?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?></span>
			</div>
			<div class="card-meta-right">
				<span class="card-date" title="<?php echo esc_attr( get_the_date( 'j F Y', $post_id ) ); ?>">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
					<?php echo esc_html( get_the_date( 'd M Y', $post_id ) ); ?>
				</span>
				<span class="card-reading-time">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
					<?php echo esc_html( sef_get_reading_time( $post_id ) ); ?>
				</span>
			</div>
		</div>

	</div><!-- .post-card-body -->

	<!-- Quick Share -->
	<div class="post-card-share" aria-label="<?php esc_attr_e( 'Share', SEF_TEXT_DOMAIN ); ?>">
		<a href="<?php echo esc_url( $share_links['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer" class="card-share-btn card-share-btn--wa" aria-label="<?php esc_attr_e( 'Share on WhatsApp', SEF_TEXT_DOMAIN ); ?>">W</a>
		<a href="<?php echo esc_url( $share_links['telegram'] ); ?>" target="_blank" rel="noopener noreferrer" class="card-share-btn card-share-btn--tg" aria-label="<?php esc_attr_e( 'Share on Telegram', SEF_TEXT_DOMAIN ); ?>">T</a>
		<button class="card-share-btn card-share-btn--copy js-copy-link" data-url="<?php echo esc_attr( get_permalink( $post_id ) ); ?>" aria-label="<?php esc_attr_e( 'Copy Link', SEF_TEXT_DOMAIN ); ?>">🔗</button>
	</div>

</article>

<?php
if ( isset( $args['post_obj'] ) ) {
	wp_reset_postdata();
}
