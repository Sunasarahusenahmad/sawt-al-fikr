<?php
/**
 * Search Results Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header();
$search_query = get_search_query();
$filter_type  = sanitize_text_field( $_GET['type'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification
$valid_types  = [ '', 'post', 'fatwa', 'qna', 'audio_lecture' ];
if ( ! in_array( $filter_type, $valid_types, true ) ) $filter_type = '';
?>

<main id="main" class="site-main search-results-page" role="main">
<div class="container">

	<header class="search-header">
		<h1 class="search-title">
			<?php
			if ( $search_query ) {
				printf( esc_html__( 'تلاش: "%s"', SEF_TEXT_DOMAIN ), '<span class="search-term">' . esc_html( $search_query ) . '</span>' );
			} else {
				esc_html_e( 'تلاش', SEF_TEXT_DOMAIN );
			}
			?>
		</h1>
		<?php if ( have_posts() ) : ?>
		<p class="search-count">
			<?php printf(
				esc_html( _n( '%d نتیجہ ملا', '%d نتائج ملے', $GLOBALS['wp_query']->found_posts, SEF_TEXT_DOMAIN ) ),
				esc_html( number_format_i18n( $GLOBALS['wp_query']->found_posts ) )
			); ?>
		</p>
		<?php endif; ?>
	</header>

	<!-- Filter Tabs -->
	<div class="search-filters" role="tablist" aria-label="<?php esc_attr_e( 'Filter by type', SEF_TEXT_DOMAIN ); ?>">
		<?php
		$filters = [
			''               => __( 'تمام', SEF_TEXT_DOMAIN ),
			'post'           => __( 'مضامین', SEF_TEXT_DOMAIN ),
			'fatwa'          => __( 'فتاویٰ', SEF_TEXT_DOMAIN ),
			'qna'            => __( 'سوال و جواب', SEF_TEXT_DOMAIN ),
			'audio_lecture'  => __( 'آڈیو', SEF_TEXT_DOMAIN ),
		];
		foreach ( $filters as $type => $label ) :
			$url = add_query_arg( [ 's' => $search_query, 'type' => $type ], home_url( '/' ) );
			$active = ( $type === $filter_type );
		?>
		<a
			href="<?php echo esc_url( $url ); ?>"
			class="search-filter-btn<?php echo $active ? ' is-active' : ''; ?>"
			role="tab"
			aria-selected="<?php echo $active ? 'true' : 'false'; ?>"
		><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
	</div>

	<?php if ( have_posts() ) : ?>
	<div class="posts-grid grid grid--3" role="tabpanel">
		<?php while ( have_posts() ) : the_post();
			get_template_part( 'template-parts/content/content-search' );
		endwhile; ?>
	</div>
	<?php sef_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/content-none' ); ?>
	<?php endif; ?>

</div>
</main>

<?php get_footer(); ?>
