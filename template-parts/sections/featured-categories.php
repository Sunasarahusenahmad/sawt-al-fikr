<?php
/**
 * Featured Categories Section — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

// Get Islamic categories that have a banner image set
$all_cats = get_terms( [
	'taxonomy'   => 'islamic_category',
	'hide_empty' => true,
	'number'     => 10,
	'orderby'    => 'count',
	'order'      => 'DESC',
] );

// Fall back to regular categories
if ( ! $all_cats || is_wp_error( $all_cats ) ) {
	$all_cats = get_categories( [ 'hide_empty' => true, 'number' => 10 ] );
}

if ( ! $all_cats ) return;

// Filter to those with banners, show up to 5
$cats_display = [];
foreach ( $all_cats as $cat ) {
	$banner = get_term_meta( $cat->term_id, 'sef_cat_banner', true );
	$cats_display[] = [
		'term'   => $cat,
		'banner' => $banner,
		'color'  => get_term_meta( $cat->term_id, 'sef_cat_color', true ) ?: '#0d4f3c',
		'icon'   => get_term_meta( $cat->term_id, 'sef_cat_icon', true ) ?: '📚',
		'desc'   => get_term_meta( $cat->term_id, 'sef_cat_description_ur', true ),
	];
	if ( count( $cats_display ) >= 5 ) break;
}

if ( ! $cats_display ) return;
?>

<section class="sef-section featured-categories sef-section--dark" aria-labelledby="categories-title">
	<div class="container">
		<div class="section-header" style="border-color: rgba(255,255,255,0.1);">
			<h2 class="section-title" id="categories-title" style="color:#f8f4ef;">
				<?php esc_html_e( 'موضوعات', SEF_TEXT_DOMAIN ); ?> <span style="color:var(--color-accent);"><?php esc_html_e( 'کا انتخاب', SEF_TEXT_DOMAIN ); ?></span>
			</h2>
		</div>

		<div class="categories-grid grid grid--5">
			<?php foreach ( $cats_display as $cd ) :
				$cat  = $cd['term'];
				$link = get_term_link( $cat );
				if ( is_wp_error( $link ) ) continue;
			?>
			<article class="category-card" style="--cat-color: <?php echo esc_attr( $cd['color'] ); ?>">
				<a href="<?php echo esc_url( $link ); ?>" class="category-card-link">
					<div class="category-card-bg"
						<?php if ( $cd['banner'] ) echo 'style="background-image:url(' . esc_url( $cd['banner'] ) . ')"'; ?>
					>
						<div class="category-card-overlay"></div>
					</div>
					<div class="category-card-body">
						<span class="category-card-icon" aria-hidden="true"><?php echo esc_html( $cd['icon'] ); ?></span>
						<h3 class="category-card-name"><?php echo esc_html( $cat->name ); ?></h3>
						<span class="category-card-count">
							<?php printf(
								/* translators: %d: post count */
								esc_html( _n( '%d مضمون', '%d مضامین', $cat->count, SEF_TEXT_DOMAIN ) ),
								esc_html( number_format_i18n( $cat->count ) )
							); ?>
						</span>
						<?php if ( $cd['desc'] ) : ?>
						<p class="category-card-desc" lang="ur"><?php echo esc_html( wp_trim_words( $cd['desc'], 10, '…' ) ); ?></p>
						<?php endif; ?>
					</div>
				</a>
			</article>
			<?php endforeach; ?>
		</div>

	</div>
</section>
