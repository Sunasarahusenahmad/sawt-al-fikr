<?php
/**
 * Latest Posts Section — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

$latest_query = new WP_Query( [
	'post_type'      => 'post',
	'posts_per_page' => 9,
	'post_status'    => 'publish',
	'no_found_rows'  => true,
] );

if ( ! $latest_query->have_posts() ) return;
?>

<section class="sef-section latest-posts" aria-labelledby="latest-title">
	<div class="container">

		<div class="section-header">
			<h2 class="section-title" id="latest-title">
				<?php esc_html_e( 'تازہ', SEF_TEXT_DOMAIN ); ?> <span><?php esc_html_e( 'مضامین', SEF_TEXT_DOMAIN ); ?></span>
			</h2>
			<a href="<?php echo esc_url( home_url( '/?post_type=post' ) ); ?>" class="section-link">
				<?php esc_html_e( 'تمام مضامین', SEF_TEXT_DOMAIN ); ?> ›
			</a>
		</div>

		<div class="posts-grid grid grid--3">
			<?php while ( $latest_query->have_posts() ) : $latest_query->the_post();
				get_template_part( 'template-parts/content/content' );
			endwhile; wp_reset_postdata(); ?>
		</div>

	</div>
</section>
