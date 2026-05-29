<?php
/**
 * Front Page Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header();
?>

<main id="main" class="site-main front-page" role="main">

	<?php
	// Section visibility settings
	$show_hero      = get_theme_mod( 'sef_show_hero', true );
	$show_featured  = get_theme_mod( 'sef_show_featured', true );
	$show_latest    = get_theme_mod( 'sef_show_latest', true );
	$show_trending  = get_theme_mod( 'sef_show_trending', true );
	$show_viewed    = get_theme_mod( 'sef_show_most_viewed', true );
	$show_hadith    = get_theme_mod( 'sef_show_hadith', true );
	$show_ayah      = get_theme_mod( 'sef_show_ayah', true );
	$show_cats      = get_theme_mod( 'sef_show_categories', true );
	$show_nl        = get_theme_mod( 'sef_show_newsletter', true );
	$show_authors   = get_theme_mod( 'sef_show_author_spotlight', true );
	$show_quote     = get_theme_mod( 'sef_show_quote_banner', true );

	// Ad header
	$ads_enabled = get_theme_mod( 'sef_ads_enabled', false );
	$header_ad   = get_theme_mod( 'sef_ad_header', '' );
	if ( $ads_enabled && $header_ad ) {
		echo '<div class="ad-section ad-section--header container">' . $header_ad . '</div>'; // phpcs:ignore
	}
	?>

	<?php if ( $show_hero ) : ?>
		<?php get_template_part( 'template-parts/sections/hero-slider' ); ?>
	<?php endif; ?>

	<?php if ( $show_trending ) : ?>
		<?php get_template_part( 'template-parts/sections/trending-topics' ); ?>
	<?php endif; ?>

	<?php if ( $show_featured ) : ?>
		<?php get_template_part( 'template-parts/sections/featured-articles' ); ?>
	<?php endif; ?>

	<?php if ( $show_hadith ) : ?>
		<?php get_template_part( 'template-parts/sections/daily-hadith' ); ?>
	<?php endif; ?>

	<?php if ( $show_latest ) : ?>
		<?php get_template_part( 'template-parts/sections/latest-posts' ); ?>
	<?php endif; ?>

	<?php if ( $show_ayah ) : ?>
		<?php get_template_part( 'template-parts/sections/daily-ayah' ); ?>
	<?php endif; ?>

	<?php if ( $show_viewed ) : ?>
		<?php get_template_part( 'template-parts/sections/most-viewed' ); ?>
	<?php endif; ?>

	<?php if ( $show_cats ) : ?>
		<?php get_template_part( 'template-parts/sections/featured-categories' ); ?>
	<?php endif; ?>

	<?php if ( $show_quote ) : ?>
		<?php get_template_part( 'template-parts/sections/islamic-quote-banner' ); ?>
	<?php endif; ?>

	<?php if ( $show_authors ) : ?>
		<?php get_template_part( 'template-parts/sections/author-spotlight' ); ?>
	<?php endif; ?>

	<?php if ( $show_nl ) : ?>
		<?php get_template_part( 'template-parts/sections/newsletter' ); ?>
	<?php endif; ?>

</main><!-- #main -->

<?php get_footer(); ?>
