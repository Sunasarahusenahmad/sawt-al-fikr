<?php
/**
 * Single Post Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header();

while ( have_posts() ) : the_post();
	$post_id    = get_the_ID();
	$lang       = sef_get_language( $post_id );
	$author_id  = get_the_author_meta( 'ID' );
	$share      = sef_social_share_links( $post_id );
	$references = get_post_meta( $post_id, '_sef_references', true ) ?: [];
	$ad_after   = get_theme_mod( 'sef_ad_after_post', '' );
	$ads_on     = get_theme_mod( 'sef_ads_enabled', false );

	// Increment view count via AJAX (handled in JS), also do it server-side as fallback
	sef_increment_post_views( $post_id );
?>

<main id="main" class="site-main single-post-main" role="main">
<div class="container">
<div class="single-post-layout">

	<!-- ── Article ─────────────────────────────────────────── -->
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?> lang="<?php echo esc_attr( $lang ); ?>">

		<!-- Breadcrumb -->
		<?php echo wp_kses_post( sef_get_breadcrumb() ); ?>

		<!-- Post Header -->
		<header class="entry-header">

			<!-- Category + Type badges -->
			<div class="entry-badges">
				<?php
				$cats = get_the_category();
				if ( $cats ) :
					?>
					<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>" class="badge badge--primary">
						<?php echo esc_html( $cats[0]->name ); ?>
					</a>
				<?php endif; ?>
			</div>

			<!-- Title -->
			<h1 class="entry-title"><?php the_title(); ?></h1>

			<!-- Post Meta Bar -->
			<div class="entry-meta">
				<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" class="entry-author">
					<img
						src="<?php echo esc_url( get_avatar_url( $author_id, [ 'size' => 48 ] ) ); ?>"
						alt="<?php echo esc_attr( get_the_author_meta( 'display_name', $author_id ) ); ?>"
						width="48" height="48" loading="lazy" class="entry-author-avatar"
					>
					<span class="entry-author-name"><?php the_author(); ?></span>
				</a>

				<div class="entry-meta-details">
					<time class="entry-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
						<?php echo esc_html( get_the_date( 'd F Y' ) ); ?>
					</time>

					<span class="entry-reading-time">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
						<?php echo esc_html( sef_get_reading_time( $post_id ) ); ?>
					</span>

					<span class="entry-views" id="post-views-display" data-post-id="<?php echo esc_attr( $post_id ); ?>">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
						<?php echo esc_html( sef_get_post_views( $post_id ) ); ?>
					</span>
				</div>
			</div>

			<!-- Featured Image -->
			<?php if ( has_post_thumbnail() ) : ?>
			<div class="entry-featured-image">
				<?php the_post_thumbnail( 'sef-featured', [ 'loading' => 'eager', 'class' => 'entry-image' ] ); ?>
			</div>
			<?php endif; ?>

		</header><!-- .entry-header -->

		<!-- Reading Tools Bar -->
		<div class="reading-tools" aria-label="<?php esc_attr_e( 'Reading Tools', SEF_TEXT_DOMAIN ); ?>">
			<!-- Font Size Controls -->
			<div class="font-size-controls" role="group" aria-label="<?php esc_attr_e( 'Font Size', SEF_TEXT_DOMAIN ); ?>">
				<button class="font-size-btn js-font-decrease" aria-label="<?php esc_attr_e( 'Decrease font size', SEF_TEXT_DOMAIN ); ?>">A-</button>
				<button class="font-size-btn js-font-reset" aria-label="<?php esc_attr_e( 'Reset font size', SEF_TEXT_DOMAIN ); ?>">A</button>
				<button class="font-size-btn js-font-increase" aria-label="<?php esc_attr_e( 'Increase font size', SEF_TEXT_DOMAIN ); ?>">A+</button>
			</div>

			<!-- Share Buttons Row -->
			<div class="entry-share" aria-label="<?php esc_attr_e( 'Share this article', SEF_TEXT_DOMAIN ); ?>">
				<a href="<?php echo esc_url( $share['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-btn--whatsapp">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>
					<?php esc_html_e( 'واٹس ایپ', SEF_TEXT_DOMAIN ); ?>
				</a>
				<a href="<?php echo esc_url( $share['telegram'] ); ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-btn--telegram">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.447 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.12l-6.869 4.326-2.96-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.131.829.941z"/></svg>
					<?php esc_html_e( 'ٹیلیگرام', SEF_TEXT_DOMAIN ); ?>
				</a>
				<button class="share-btn share-btn--copy js-copy-link" data-url="<?php echo esc_attr( get_permalink() ); ?>">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
					<?php esc_html_e( 'لنک کاپی', SEF_TEXT_DOMAIN ); ?>
				</button>
				<button class="share-btn share-btn--print js-print">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
					<?php esc_html_e( 'پرنٹ', SEF_TEXT_DOMAIN ); ?>
				</button>
			</div>
		</div>

		<!-- Table of Contents placeholder -->
		<div id="toc-container" class="toc-container" aria-label="<?php esc_attr_e( 'Table of Contents', SEF_TEXT_DOMAIN ); ?>" hidden>
			<h2 class="toc-title"><?php esc_html_e( 'فہرست مضامین', SEF_TEXT_DOMAIN ); ?></h2>
			<nav class="toc-nav" aria-label="<?php esc_attr_e( 'Article outline', SEF_TEXT_DOMAIN ); ?>"></nav>
		</div>

		<!-- Post Content -->
		<div class="entry-content post-content" itemprop="articleBody">
			<?php the_content( __( 'مکمل مضمون پڑھیں', SEF_TEXT_DOMAIN ) ); ?>
			<?php
			wp_link_pages( [
				'before' => '<div class="page-links">' . esc_html__( 'صفحات:', SEF_TEXT_DOMAIN ),
				'after'  => '</div>',
			] );
			?>
		</div>

		<!-- References / Hawala -->
		<?php if ( $references ) : ?>
		<div class="entry-references" aria-labelledby="references-title">
			<h3 id="references-title" class="references-title">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
				<?php esc_html_e( 'حوالہ جات', SEF_TEXT_DOMAIN ); ?>
			</h3>
			<ol class="references-list">
				<?php foreach ( $references as $ref ) : ?>
				<li class="reference-item">
					<span class="ref-text"><?php echo esc_html( $ref['text'] ?? '' ); ?></span>
					<?php if ( $ref['book'] ?? '' ) : ?>
					<cite class="ref-book"><?php echo esc_html( $ref['book'] ); ?></cite>
					<?php endif; ?>
				</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<?php endif; ?>

		<!-- Post Tags -->
		<?php
		$tags = get_the_tags();
		$is_tags = get_the_terms( $post_id, 'islamic_tag' );
		?>
		<?php if ( $tags || ( $is_tags && ! is_wp_error( $is_tags ) ) ) : ?>
		<div class="entry-tags">
			<span class="entry-tags-label"><?php esc_html_e( 'ٹیگز:', SEF_TEXT_DOMAIN ); ?></span>
			<?php if ( $tags ) foreach ( $tags as $tag ) : ?>
				<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="entry-tag badge badge--outline"><?php echo esc_html( $tag->name ); ?></a>
			<?php endforeach; ?>
			<?php if ( $is_tags && ! is_wp_error( $is_tags ) ) foreach ( $is_tags as $it ) : ?>
				<a href="<?php echo esc_url( get_term_link( $it ) ); ?>" class="entry-tag badge badge--outline"><?php echo esc_html( $it->name ); ?></a>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

		<!-- Ad after post -->
		<?php if ( $ads_on && $ad_after ) : ?>
		<div class="ad-section ad-section--after-post"><?php echo $ad_after; // phpcs:ignore ?></div>
		<?php endif; ?>

		<!-- Post Navigation -->
		<nav class="post-navigation" aria-label="<?php esc_attr_e( 'Post Navigation', SEF_TEXT_DOMAIN ); ?>">
			<div class="post-nav-prev">
				<?php
				$prev = get_previous_post();
				if ( $prev ) :
					echo '<a href="' . esc_url( get_permalink( $prev->ID ) ) . '" class="post-nav-link post-nav-link--prev">';
					echo '<span class="nav-label">' . esc_html__( 'پچھلا مضمون', SEF_TEXT_DOMAIN ) . '</span>';
					echo '<span class="nav-title">' . esc_html( get_the_title( $prev->ID ) ) . '</span>';
					echo '</a>';
				endif;
				?>
			</div>
			<div class="post-nav-next">
				<?php
				$next = get_next_post();
				if ( $next ) :
					echo '<a href="' . esc_url( get_permalink( $next->ID ) ) . '" class="post-nav-link post-nav-link--next">';
					echo '<span class="nav-label">' . esc_html__( 'اگلا مضمون', SEF_TEXT_DOMAIN ) . '</span>';
					echo '<span class="nav-title">' . esc_html( get_the_title( $next->ID ) ) . '</span>';
					echo '</a>';
				endif;
				?>
			</div>
		</nav>

		<!-- Author Bio Box -->
		<div class="author-box">
			<img
				src="<?php echo esc_url( get_avatar_url( $author_id, [ 'size' => 100 ] ) ); ?>"
				alt="<?php echo esc_attr( get_the_author_meta( 'display_name', $author_id ) ); ?>"
				width="100" height="100" loading="lazy" class="author-box-avatar"
			>
			<div class="author-box-info">
				<h3 class="author-box-name">
					<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?></a>
				</h3>
				<?php $bio = get_the_author_meta( 'description', $author_id ); if ( $bio ) : ?>
				<p class="author-box-bio"><?php echo esc_html( $bio ); ?></p>
				<?php endif; ?>
				<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" class="btn btn--outline btn--sm">
					<?php esc_html_e( 'تمام مضامین دیکھیں', SEF_TEXT_DOMAIN ); ?>
				</a>
			</div>
		</div>

		<!-- Related Posts -->
		<?php
		$related = sef_get_related_posts( $post_id, 4 );
		if ( $related->have_posts() ) :
		?>
		<section class="related-posts" aria-labelledby="related-title">
			<h2 class="related-posts-title" id="related-title">
				<?php esc_html_e( 'متعلقہ مضامین', SEF_TEXT_DOMAIN ); ?>
			</h2>
			<div class="related-posts-grid grid grid--4">
				<?php while ( $related->have_posts() ) : $related->the_post();
					get_template_part( 'template-parts/content/content' );
				endwhile; wp_reset_postdata(); ?>
			</div>
		</section>
		<?php endif; ?>

		<!-- Comments -->
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>

	</article>

	<!-- ── Sticky Left Sidebar (desktop share) ─────────────── -->
	<aside class="share-bar-sticky" aria-label="<?php esc_attr_e( 'Quick Share', SEF_TEXT_DOMAIN ); ?>">
		<a href="<?php echo esc_url( $share['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer" class="share-sticky-btn share-sticky-btn--wa" aria-label="<?php esc_attr_e( 'Share on WhatsApp', SEF_TEXT_DOMAIN ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>
		</a>
		<a href="<?php echo esc_url( $share['telegram'] ); ?>" target="_blank" rel="noopener noreferrer" class="share-sticky-btn share-sticky-btn--tg" aria-label="<?php esc_attr_e( 'Share on Telegram', SEF_TEXT_DOMAIN ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.447 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.12l-6.869 4.326-2.96-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.131.829.941z"/></svg>
		</a>
		<button class="share-sticky-btn js-copy-link" data-url="<?php echo esc_attr( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'Copy Link', SEF_TEXT_DOMAIN ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
		</button>
		<button class="share-sticky-btn js-bookmark" aria-label="<?php esc_attr_e( 'Bookmark', SEF_TEXT_DOMAIN ); ?>" data-post-id="<?php echo esc_attr( $post_id ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
		</button>
		<button class="share-sticky-btn js-print" aria-label="<?php esc_attr_e( 'Print', SEF_TEXT_DOMAIN ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
		</button>
	</aside>

</div><!-- .single-post-layout -->
</div><!-- .container -->
</main>

<?php endwhile; ?>

<?php get_footer(); ?>
