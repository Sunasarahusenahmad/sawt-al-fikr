<?php
/**
 * Archive Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header(); ?>

<main id="main" class="site-main" role="main">
<div class="container">

	<!-- Archive Header -->
	<header class="archive-header">
		<h1 class="archive-title"><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
	</header>

	<?php if ( have_posts() ) : ?>
	<div class="posts-grid grid grid--3">
		<?php while ( have_posts() ) : the_post();
			get_template_part( 'template-parts/content/content' );
		endwhile; ?>
	</div>
	<?php sef_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/content-none' ); ?>
	<?php endif; ?>

</div>
</main>

<?php get_footer(); ?>
