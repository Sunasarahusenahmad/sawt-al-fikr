<?php
/**
 * Author Archive — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header();
$author      = get_queried_object();
$avatar_url  = get_avatar_url( $author->ID, [ 'size' => 120 ] );
$post_count  = count_user_posts( $author->ID, 'post', true );
?>
<main id="main" class="site-main author-archive" role="main">

	<!-- Author Banner -->
	<div class="author-banner">
		<div class="container">
			<div class="author-banner-inner">
				<img src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( $author->display_name ); ?>" width="120" height="120" loading="lazy" class="author-banner-avatar">
				<div class="author-banner-info">
					<h1 class="author-banner-name"><?php echo esc_html( $author->display_name ); ?></h1>
					<?php if ( $author->description ) : ?>
					<p class="author-banner-bio"><?php echo esc_html( $author->description ); ?></p>
					<?php endif; ?>
					<span class="author-post-count"><?php printf( esc_html( _n( '%d مضمون', '%d مضامین', $post_count, SEF_TEXT_DOMAIN ) ), esc_html( number_format_i18n( $post_count ) ) ); ?></span>
				</div>
			</div>
		</div>
	</div>

	<div class="container" style="padding-top:var(--space-10);">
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
