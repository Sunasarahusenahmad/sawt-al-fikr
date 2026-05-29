<?php
/**
 * Hero Slider Section — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

// Query hero-featured posts and banners
$hero_args = [
	'post_type'      => [ 'post', 'fatwa', 'qna', 'banner' ],
	'posts_per_page' => 7,
	'post_status'    => 'publish',
	'no_found_rows'  => true,
	'meta_query'     => [ // phpcs:ignore WordPress.DB.SlowDBQuery
		[
			'key'   => '_sef_is_hero',
			'value' => '1',
		],
	],
];

$hero_query = new WP_Query( $hero_args );

// Fallback: latest 5 posts with featured images if no hero posts set
if ( ! $hero_query->have_posts() ) {
	$hero_query = new WP_Query( [
		'post_type'      => 'post',
		'posts_per_page' => 5,
		'post_status'    => 'publish',
		'no_found_rows'  => true,
		'meta_query'     => [ [ 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ] ], // phpcs:ignore WordPress.DB.SlowDBQuery
	] );
}

if ( ! $hero_query->have_posts() ) return;

$slides     = $hero_query->posts;
$slide_count = count( $slides );
?>

<section class="hero-slider" aria-label="<?php esc_attr_e( 'Featured Articles Slider', SEF_TEXT_DOMAIN ); ?>" data-interval="6000">

	<!-- Geometric pattern overlay -->
	<div class="hero-pattern" aria-hidden="true">
		<svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="xMidYMid slice">
			<defs>
				<pattern id="hero-geo" x="0" y="0" width="80" height="80" patternUnits="userSpaceOnUse">
					<polygon points="40,4 76,22 76,58 40,76 4,58 4,22" fill="none" stroke="rgba(201,168,76,0.12)" stroke-width="1"/>
					<polygon points="40,16 64,28 64,52 40,64 16,52 16,28" fill="none" stroke="rgba(201,168,76,0.07)" stroke-width="0.5"/>
				</pattern>
			</defs>
			<rect width="100%" height="100%" fill="url(#hero-geo)"/>
		</svg>
	</div>

	<!-- Slides -->
	<div class="slider-track" role="list">
		<?php foreach ( $slides as $index => $slide ) :
			setup_postdata( $GLOBALS['post'] = $slide );
			$bg_img    = get_the_post_thumbnail_url( $slide->ID, 'sef-hero' );
			$is_active = ( 0 === $index );
			$cats      = [];
			if ( 'post' === $slide->post_type ) {
				$cats = get_the_category( $slide->ID );
			} else {
				$cats = get_the_terms( $slide->ID, 'islamic_category' );
			}
			$cat_name = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : sef_get_post_type_label( $slide->post_type );

			// Banner CPT: use banner link
			$slide_url    = ( 'banner' === $slide->post_type )
				? ( get_post_meta( $slide->ID, '_sef_banner_link', true ) ?: '#' )
				: get_permalink( $slide->ID );
			$btn_text     = ( 'banner' === $slide->post_type )
				? ( get_post_meta( $slide->ID, '_sef_banner_button_text', true ) ?: __( 'مزید پڑھیں', SEF_TEXT_DOMAIN ) )
				: __( 'مزید پڑھیں', SEF_TEXT_DOMAIN );
			$excerpt      = wp_trim_words( get_the_excerpt( $slide->ID ), 20, '…' );
			$lang         = sef_get_language( $slide->ID );
		?>
		<div
			class="slide<?php echo $is_active ? ' is-active' : ''; ?>"
			role="listitem"
			aria-label="<?php printf( esc_attr__( 'Slide %1$d of %2$d', SEF_TEXT_DOMAIN ), $index + 1, $slide_count ); ?>"
			aria-hidden="<?php echo $is_active ? 'false' : 'true'; ?>"
			style="<?php echo $bg_img ? 'background-image:url(' . esc_url( $bg_img ) . ')' : 'background-color:var(--color-primary)'; ?>"
		>
			<div class="slide-overlay" aria-hidden="true"></div>

			<div class="container">
				<div class="slide-content" lang="<?php echo esc_attr( $lang ); ?>">

					<?php if ( $cat_name ) : ?>
					<span class="slide-category badge badge--accent"><?php echo esc_html( $cat_name ); ?></span>
					<?php endif; ?>

					<h2 class="slide-title">
						<a href="<?php echo esc_url( $slide_url ); ?>"><?php echo esc_html( get_the_title( $slide->ID ) ); ?></a>
					</h2>

					<?php if ( $excerpt ) : ?>
					<p class="slide-excerpt"><?php echo esc_html( $excerpt ); ?></p>
					<?php endif; ?>

					<a href="<?php echo esc_url( $slide_url ); ?>" class="btn btn--accent slide-btn">
						<?php echo esc_html( $btn_text ); ?>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
					</a>

				</div>
			</div>
		</div>
		<?php endforeach; wp_reset_postdata(); ?>
	</div>

	<!-- Prev / Next Controls -->
	<?php if ( $slide_count > 1 ) : ?>
	<button class="slider-prev slider-control" aria-label="<?php esc_attr_e( 'Previous Slide', SEF_TEXT_DOMAIN ); ?>">
		<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
	</button>
	<button class="slider-next slider-control" aria-label="<?php esc_attr_e( 'Next Slide', SEF_TEXT_DOMAIN ); ?>">
		<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
	</button>

	<!-- Slide Indicators -->
	<div class="slider-dots" role="tablist" aria-label="<?php esc_attr_e( 'Slide Navigation', SEF_TEXT_DOMAIN ); ?>">
		<?php for ( $i = 0; $i < $slide_count; $i++ ) : ?>
		<button
			class="slider-dot<?php echo 0 === $i ? ' is-active' : ''; ?>"
			role="tab"
			aria-label="<?php printf( esc_attr__( 'Go to slide %d', SEF_TEXT_DOMAIN ), $i + 1 ); ?>"
			aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
			data-index="<?php echo esc_attr( $i ); ?>"
		></button>
		<?php endfor; ?>
	</div>

	<!-- Pause Button -->
	<button class="slider-pause" aria-label="<?php esc_attr_e( 'Pause Slider', SEF_TEXT_DOMAIN ); ?>" aria-pressed="false">
		<svg class="icon-pause" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
		<svg class="icon-play" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="display:none"><polygon points="5 3 19 12 5 21 5 3"/></svg>
	</button>
	<?php endif; ?>

</section><!-- .hero-slider -->
