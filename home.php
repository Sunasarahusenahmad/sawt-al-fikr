<?php
/**
 * Blog Index Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header(); ?>
<main id="main" class="site-main blog-home" role="main">
<div class="container">
	<header class="archive-header">
		<h1 class="archive-title"><?php esc_html_e( 'تازہ مضامین', SEF_TEXT_DOMAIN ); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
	<div class="posts-grid grid grid--3">
		<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content/content' ); endwhile; ?>
	</div>
	<?php sef_pagination();
	else : get_template_part( 'template-parts/content/content-none' );
	endif; ?>
</div>
</main>
<?php get_footer(); ?>
