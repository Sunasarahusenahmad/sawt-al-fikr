<?php
/**
 * Featured Articles Section — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

$featured_query = new WP_Query( [
	'post_type'      => 'post',
	'posts_per_page' => 6,
	'post_status'    => 'publish',
	'no_found_rows'  => true,
	'meta_query'     => [ [ 'key' => '_sef_is_featured', 'value' => '1' ] ], // phpcs:ignore WordPress.DB.SlowDBQuery
] );

// Fallback to latest posts if none are marked featured
if ( ! $featured_query->have_posts() ) {
	$featured_query = new WP_Query( [
		'post_type'      => 'post',
		'posts_per_page' => 6,
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	] );
}

if ( ! $featured_query->have_posts() ) return;

$posts = $featured_query->posts;
$main  = $posts[0];
$side  = array_slice( $posts, 1, 2 );
?>

<section class="sef-section featured-articles" aria-labelledby="featured-title">
	<div class="container">

		<div class="section-header">
			<h2 class="section-title" id="featured-title">
				<?php esc_html_e( 'خاص', SEF_TEXT_DOMAIN ); ?> <span><?php esc_html_e( 'مضامین', SEF_TEXT_DOMAIN ); ?></span>
			</h2>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ); ?>" class="section-link">
				<?php esc_html_e( 'تمام مضامین', SEF_TEXT_DOMAIN ); ?> ›
			</a>
		</div>

		<div class="featured-grid">

			<!-- Main large card -->
			<?php
			$main_thumb = get_the_post_thumbnail_url( $main->ID, 'sef-featured' );
			$main_cats  = get_the_category( $main->ID );
			$main_cat   = $main_cats ? $main_cats[0] : null;
			$main_lang  = sef_get_language( $main->ID );
			?>
			<article class="featured-card featured-card--main" lang="<?php echo esc_attr( $main_lang ); ?>">
				<?php if ( $main_thumb ) : ?>
				<a href="<?php echo esc_url( get_permalink( $main->ID ) ); ?>" class="card-image-link" tabindex="-1" aria-hidden="true">
					<div class="card-image" style="background-image:url(<?php echo esc_url( $main_thumb ); ?>)">
						<img src="<?php echo esc_url( $main_thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $main->ID ) ); ?>" loading="lazy" class="sr-only">
					</div>
				</a>
				<?php endif; ?>
				<div class="card-body">
					<?php if ( $main_cat ) : ?>
					<a href="<?php echo esc_url( get_category_link( $main_cat->term_id ) ); ?>" class="card-category badge badge--primary">
						<?php echo esc_html( $main_cat->name ); ?>
					</a>
					<?php endif; ?>
					<h3 class="card-title">
						<a href="<?php echo esc_url( get_permalink( $main->ID ) ); ?>"><?php echo esc_html( get_the_title( $main->ID ) ); ?></a>
					</h3>
					<p class="card-excerpt"><?php echo esc_html( sef_excerpt( 30, $main->ID ) ); ?></p>
					<div class="card-meta">
						<span class="card-reading-time">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
							<?php echo esc_html( sef_get_reading_time( $main->ID ) ); ?>
						</span>
						<span class="card-date"><?php echo esc_html( get_the_date( 'd M Y', $main->ID ) ); ?></span>
					</div>
				</div>
			</article>

			<!-- Side stack -->
			<?php if ( $side ) : ?>
			<div class="featured-side">
				<?php foreach ( $side as $s_post ) :
					$s_thumb = get_the_post_thumbnail_url( $s_post->ID, 'sef-card-sm' );
					$s_cats  = get_the_category( $s_post->ID );
					$s_cat   = $s_cats ? $s_cats[0] : null;
					$s_lang  = sef_get_language( $s_post->ID );
				?>
				<article class="featured-card featured-card--side" lang="<?php echo esc_attr( $s_lang ); ?>">
					<?php if ( $s_thumb ) : ?>
					<a href="<?php echo esc_url( get_permalink( $s_post->ID ) ); ?>" class="card-image-link" tabindex="-1" aria-hidden="true">
						<div class="card-image card-image--sm" style="background-image:url(<?php echo esc_url( $s_thumb ); ?>)">
							<img src="<?php echo esc_url( $s_thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $s_post->ID ) ); ?>" loading="lazy" class="sr-only">
						</div>
					</a>
					<?php endif; ?>
					<div class="card-body">
						<?php if ( $s_cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $s_cat->term_id ) ); ?>" class="card-category badge badge--primary">
							<?php echo esc_html( $s_cat->name ); ?>
						</a>
						<?php endif; ?>
						<h3 class="card-title card-title--sm">
							<a href="<?php echo esc_url( get_permalink( $s_post->ID ) ); ?>"><?php echo esc_html( get_the_title( $s_post->ID ) ); ?></a>
						</h3>
						<div class="card-meta">
							<span class="card-reading-time"><?php echo esc_html( sef_get_reading_time( $s_post->ID ) ); ?></span>
							<span class="card-date"><?php echo esc_html( get_the_date( 'd M Y', $s_post->ID ) ); ?></span>
						</div>
					</div>
				</article>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

		</div><!-- .featured-grid -->

		<!-- Additional featured cards row -->
		<?php
		$extra = array_slice( $posts, 3 );
		if ( $extra ) :
		?>
		<div class="featured-extra-grid grid grid--3">
			<?php foreach ( $extra as $ep ) :
				get_template_part( 'template-parts/content/content', null, [ 'post_obj' => $ep, 'size' => 'sef-card' ] );
			endforeach; ?>
		</div>
		<?php endif; ?>

	</div>
</section>
