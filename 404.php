<?php
/**
 * 404 Error Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header(); ?>

<main id="main" class="site-main error-404-page" role="main">
<div class="container">
	<div class="error-404-inner">

		<div class="error-number" aria-hidden="true">٤٠٤</div>

		<div class="error-content">
			<h1 class="error-title"><?php esc_html_e( 'صفحہ نہیں ملا', SEF_TEXT_DOMAIN ); ?></h1>
			<p class="error-message"><?php esc_html_e( 'آپ جو صفحہ تلاش کر رہے ہیں وہ موجود نہیں، منتقل ہو گیا، یا ہٹا دیا گیا ہے۔', SEF_TEXT_DOMAIN ); ?></p>

			<div class="error-actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
					<?php esc_html_e( 'صفحہ اول پر جائیں', SEF_TEXT_DOMAIN ); ?>
				</a>
			</div>

			<div class="error-search">
				<p><?php esc_html_e( 'یا تلاش کریں:', SEF_TEXT_DOMAIN ); ?></p>
				<?php get_search_form(); ?>
			</div>

			<!-- Popular Categories -->
			<div class="error-categories">
				<h2><?php esc_html_e( 'مشہور موضوعات', SEF_TEXT_DOMAIN ); ?></h2>
				<div class="error-cats-list">
					<?php
					$cats = get_terms( [
						'taxonomy'   => 'islamic_category',
						'number'     => 8,
						'orderby'    => 'count',
						'order'      => 'DESC',
						'hide_empty' => true,
					] );
					if ( $cats && ! is_wp_error( $cats ) ) {
						foreach ( $cats as $cat ) {
							echo '<a href="' . esc_url( get_term_link( $cat ) ) . '" class="badge badge--outline">' . esc_html( $cat->name ) . '</a>';
						}
					}
					?>
				</div>
			</div>
		</div>

		<div class="error-ornament" aria-hidden="true">
			<svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
				<polygon points="60,5 115,32.5 115,87.5 60,115 5,87.5 5,32.5" fill="none" stroke="var(--color-accent)" stroke-width="1" opacity="0.3"/>
				<polygon points="60,20 100,42.5 100,77.5 60,100 20,77.5 20,42.5" fill="none" stroke="var(--color-accent)" stroke-width="0.5" opacity="0.2"/>
				<circle cx="60" cy="60" r="20" fill="none" stroke="var(--color-accent)" stroke-width="0.8" opacity="0.4"/>
			</svg>
		</div>

	</div>
</div>
</main>

<?php get_footer(); ?>
