<?php
/**
 * Single Fatwa Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header();
while ( have_posts() ) : the_post();
	$post_id     = get_the_ID();
	$fatwa_num   = get_post_meta( $post_id, '_sef_fatwa_number', true );
	$scholar     = get_post_meta( $post_id, '_sef_scholar_name', true );
	$references  = get_post_meta( $post_id, '_sef_references', true ) ?: [];
	$lang        = sef_get_language( $post_id );
	$share       = sef_social_share_links( $post_id );
	sef_increment_post_views( $post_id );
?>
<main id="main" class="site-main single-fatwa-main" role="main">
<div class="container container--narrow">

	<?php echo wp_kses_post( sef_get_breadcrumb() ); ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article single-fatwa' ); ?> lang="<?php echo esc_attr( $lang ); ?>">

		<header class="entry-header">
			<div class="entry-badges">
				<span class="badge badge--primary"><?php esc_html_e( 'فتویٰ', SEF_TEXT_DOMAIN ); ?></span>
				<?php if ( $fatwa_num ) : ?>
				<span class="badge badge--muted"><?php esc_html_e( 'نمبر:', SEF_TEXT_DOMAIN ); ?> <?php echo esc_html( $fatwa_num ); ?></span>
				<?php endif; ?>
			</div>

			<h1 class="entry-title"><?php the_title(); ?></h1>

			<?php if ( $scholar ) : ?>
			<div class="fatwa-scholar">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
				<strong><?php esc_html_e( 'عالم:', SEF_TEXT_DOMAIN ); ?></strong>
				<span class="scholar-name"><?php echo esc_html( $scholar ); ?></span>
			</div>
			<?php endif; ?>

			<div class="entry-meta">
				<time class="entry-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd F Y' ) ); ?></time>
				<span class="entry-reading-time"><?php echo esc_html( sef_get_reading_time( $post_id ) ); ?></span>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
			<div class="entry-featured-image"><?php the_post_thumbnail( 'sef-featured', [ 'loading' => 'eager' ] ); ?></div>
			<?php endif; ?>
		</header>

		<div class="entry-content post-content"><?php the_content(); ?></div>

		<!-- References -->
		<?php if ( $references ) : ?>
		<div class="entry-references">
			<h3 class="references-title"><?php esc_html_e( 'حوالہ جات و مراجع', SEF_TEXT_DOMAIN ); ?></h3>
			<ol class="references-list">
				<?php foreach ( $references as $ref ) : ?>
				<li class="reference-item">
					<span><?php echo esc_html( $ref['text'] ?? '' ); ?></span>
					<?php if ( $ref['book'] ?? '' ) echo '<cite>' . esc_html( $ref['book'] ) . '</cite>'; ?>
				</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<?php endif; ?>

		<!-- Entry Share -->
		<div class="entry-share">
			<a href="<?php echo esc_url( $share['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-btn--whatsapp"><?php esc_html_e( 'واٹس ایپ', SEF_TEXT_DOMAIN ); ?></a>
			<a href="<?php echo esc_url( $share['telegram'] ); ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-btn--telegram"><?php esc_html_e( 'ٹیلیگرام', SEF_TEXT_DOMAIN ); ?></a>
			<button class="share-btn js-copy-link" data-url="<?php echo esc_attr( get_permalink() ); ?>"><?php esc_html_e( 'لنک کاپی', SEF_TEXT_DOMAIN ); ?></button>
		</div>

		<!-- Related Fatwas -->
		<?php
		$related = sef_get_related_posts( $post_id, 4 );
		if ( $related->have_posts() ) :
		?>
		<section class="related-posts">
			<h2 class="related-posts-title"><?php esc_html_e( 'متعلقہ فتاویٰ', SEF_TEXT_DOMAIN ); ?></h2>
			<div class="related-posts-grid grid grid--4">
				<?php while ( $related->have_posts() ) : $related->the_post();
					get_template_part( 'template-parts/content/content-fatwa' );
				endwhile; wp_reset_postdata(); ?>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
	</article>

</div>
</main>
<?php endwhile; get_footer(); ?>
