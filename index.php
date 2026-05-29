<?php
/**
 * Index — Fallback Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header(); ?>
<main id="main" class="site-main" role="main">
<div class="container">
<?php if ( have_posts() ) : ?>
<div class="posts-grid grid grid--3">
<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content/content' ); endwhile; ?>
</div>
<?php sef_pagination(); ?>
<?php else : get_template_part( 'template-parts/content/content-none' ); endif; ?>
</div>
</main>
<?php get_footer(); ?>
