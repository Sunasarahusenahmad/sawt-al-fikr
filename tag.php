<?php
/**
 * Tag Archive — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header(); ?>
<main id="main" class="site-main tag-archive" role="main">
<div class="container">
	<header class="archive-header">
		<span class="archive-eyebrow"><?php esc_html_e( 'ٹیگ', SEF_TEXT_DOMAIN ); ?></span>
		<h1 class="archive-title">#<?php single_term_title(); ?></h1>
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
