<?php
/**
 * Most Viewed Posts Section — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

$viewed_query = new WP_Query( [
	'post_type'      => 'post',
	'posts_per_page' => 5,
	'post_status'    => 'publish',
	'no_found_rows'  => true,
	'meta_key'       => '_post_views_count', // phpcs:ignore WordPress.DB.SlowDBQuery
	'orderby'        => 'meta_value_num',
	'order'          => 'DESC',
] );

if ( ! $viewed_query->have_posts() ) return;
?>

<section class="sef-section most-viewed" aria-labelledby="most-viewed-title">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title" id="most-viewed-title">
				<?php esc_html_e( 'سب سے زیادہ', SEF_TEXT_DOMAIN ); ?> <span><?php esc_html_e( 'پڑھے گئے', SEF_TEXT_DOMAIN ); ?></span>
			</h2>
		</div>
		<ol class="most-viewed-list">
			<?php $i = 1; while ( $viewed_query->have_posts() ) : $viewed_query->the_post(); ?>
			<li class="most-viewed-item">
				<span class="viewed-rank" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i++ ) ); ?></span>
				<?php if ( has_post_thumbnail() ) : ?>
				<a href="<?php the_permalink(); ?>" class="viewed-thumb" tabindex="-1" aria-hidden="true">
					<?php the_post_thumbnail( 'sef-thumbnail', [ 'loading' => 'lazy' ] ); ?>
				</a>
				<?php endif; ?>
				<div class="viewed-info">
					<h3 class="viewed-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<div class="viewed-meta">
						<span class="viewed-count">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
							<?php echo esc_html( sef_get_post_views() ); ?>
						</span>
						<span class="viewed-date"><?php the_date(); ?></span>
					</div>
				</div>
			</li>
			<?php endwhile; wp_reset_postdata(); ?>
		</ol>
	</div>
</section>
