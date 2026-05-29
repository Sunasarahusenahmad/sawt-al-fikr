<?php
/**
 * Default Page Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header();
while ( have_posts() ) : the_post(); ?>
<main id="main" class="site-main default-page" role="main">
<div class="container container--narrow">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-article' ); ?>>
		<header class="entry-header">
			<?php if ( has_post_thumbnail() ) : ?>
			<div class="entry-featured-image page-hero" style="background-image:url(<?php echo esc_url( get_the_post_thumbnail_url( null, 'sef-banner' ) ); ?>)">
				<div class="page-hero-overlay"></div>
				<h1 class="entry-title page-hero-title"><?php the_title(); ?></h1>
			</div>
			<?php else : ?>
			<h1 class="entry-title"><?php the_title(); ?></h1>
			<?php endif; ?>
		</header>
		<div class="entry-content post-content"><?php the_content(); ?></div>
	</article>
	<?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
</div>
</main>
<?php endwhile; get_footer(); ?>
