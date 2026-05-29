<?php
/**
 * Category Archive — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header();
$cat       = get_queried_object();
$banner    = $cat ? get_term_meta( $cat->term_id, 'sef_cat_banner', true ) : '';
$cat_color = $cat ? get_term_meta( $cat->term_id, 'sef_cat_color', true ) : '#0d4f3c';
$cat_desc  = $cat ? get_term_meta( $cat->term_id, 'sef_cat_description_ur', true ) : '';
$layout    = $cat ? ( get_term_meta( $cat->term_id, 'sef_cat_layout', true ) ?: 'grid' ) : 'grid';
?>

<main id="main" class="site-main category-archive" role="main">

	<!-- Category Banner -->
	<div class="category-banner"
		style="<?php echo $banner ? 'background-image:url(' . esc_url( $banner ) . ')' : 'background-color:' . esc_attr( $cat_color ); ?>"
		role="banner"
	>
		<div class="category-banner-overlay" style="background:linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7))"></div>
		<div class="container">
			<div class="category-banner-content">
				<nav class="breadcrumb breadcrumb--light" aria-label="<?php esc_attr_e( 'Breadcrumb', SEF_TEXT_DOMAIN ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'صفحہ اول', SEF_TEXT_DOMAIN ); ?></a>
					<span aria-hidden="true">›</span>
					<span><?php single_term_title(); ?></span>
				</nav>
				<h1 class="category-banner-title"><?php single_term_title(); ?></h1>
				<?php if ( $cat_desc ) : ?>
				<p class="category-banner-desc" lang="ur"><?php echo esc_html( $cat_desc ); ?></p>
				<?php elseif ( $cat && $cat->description ) : ?>
				<p class="category-banner-desc"><?php echo esc_html( $cat->description ); ?></p>
				<?php endif; ?>
				<?php if ( $cat ) : ?>
				<span class="category-post-count badge badge--accent">
					<?php printf(
						esc_html( _n( '%d مضمون', '%d مضامین', $cat->count, SEF_TEXT_DOMAIN ) ),
						esc_html( number_format_i18n( $cat->count ) )
					); ?>
				</span>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="container" style="padding-top: var(--space-10);">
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
