<?php
/**
 * Helper Functions — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */

defined( 'ABSPATH' ) || exit;

// ============================================================
// Reading Time
// ============================================================
function sef_get_reading_time( $post_id = 0 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	// Check for override first
	$override = get_post_meta( $post_id, '_sef_reading_time_override', true );
	if ( $override ) {
		return sprintf(
			/* translators: %d: reading time in minutes */
			__( '%d منٹ', SEF_TEXT_DOMAIN ),
			(int) $override
		);
	}

	$content     = get_post_field( 'post_content', $post_id );
	$word_count  = str_word_count( wp_strip_all_tags( $content ) );
	$minutes     = max( 1, (int) ceil( $word_count / 200 ) );

	return sprintf(
		/* translators: %d: reading time in minutes */
		__( '%d منٹ', SEF_TEXT_DOMAIN ),
		$minutes
	);
}

// ============================================================
// Post View Counter
// ============================================================
function sef_increment_post_views( $post_id ) {
	if ( ! $post_id || is_admin() || ( defined( 'DOING_AJAX' ) && DOING_AJAX && ! isset( $_POST['action'] ) ) ) {
		return;
	}

	// Don't count views from logged-in admins
	if ( current_user_can( 'manage_options' ) ) {
		return;
	}

	$count = (int) get_post_meta( $post_id, '_post_views_count', true );
	update_post_meta( $post_id, '_post_views_count', $count + 1 );
}

function sef_get_post_views( $post_id = 0 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$count = (int) get_post_meta( $post_id, '_post_views_count', true );

	if ( $count >= 1000000 ) {
		return round( $count / 1000000, 1 ) . 'M';
	} elseif ( $count >= 1000 ) {
		return round( $count / 1000, 1 ) . 'K';
	}
	return (string) $count;
}

// ============================================================
// Hijri Date Calculation
// ============================================================
function sef_get_hijri_date( $timestamp = 0 ) {
	if ( ! $timestamp ) {
		$timestamp = current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp
	}

	$year  = (int) date( 'Y', $timestamp );
	$month = (int) date( 'n', $timestamp );
	$day   = (int) date( 'j', $timestamp );

	// Julian Day Number
	if ( $month <= 2 ) {
		$year--;
		$month += 12;
	}
	$A = (int) floor( $year / 100 );
	$B = 2 - $A + (int) floor( $A / 4 );
	$jd = (int) floor( 365.25 * ( $year + 4716 ) ) + (int) floor( 30.6001 * ( $month + 1 ) ) + $day + $B - 1524.5;

	// Julian Day to Hijri
	$jd       = $jd - 1948438.5;
	$cycle    = (int) floor( $jd / 10631 );
	$year     = $cycle * 30;
	$jd_rem   = $jd - $cycle * 10631;
	$shift1   = (int) floor( ( $jd_rem + 0.5 ) / 354.367 );
	$year    += $shift1;
	$jd_rem  -= $shift1 * 354.367;
	$h_month  = (int) floor( ( $jd_rem + 0.5 ) / 29.5 ) + 1;
	$h_day    = (int) ceil( $jd_rem + 0.5 - ( 29.5 * ( $h_month - 1 ) ) );

	if ( $h_day < 1 ) {
		$h_month--;
		$h_day += 29;
	}
	if ( $h_month > 12 ) {
		$h_month = 12;
	}

	$months = [
		1  => 'محرم',      2  => 'صفر',
		3  => 'ربیع الاول', 4  => 'ربیع الثانی',
		5  => 'جمادی الاول', 6  => 'جمادی الثانی',
		7  => 'رجب',        8  => 'شعبان',
		9  => 'رمضان',      10 => 'شوال',
		11 => 'ذوالقعدہ',   12 => 'ذوالحجہ',
	];

	return sprintf(
		'%d %s %d ہجری',
		$h_day,
		$months[ $h_month ] ?? '',
		(int) $year
	);
}

// ============================================================
// Breadcrumb
// ============================================================
function sef_get_breadcrumb() {
	$separator = '<span class="breadcrumb-separator" aria-hidden="true">›</span>';
	$output    = '';
	$output   .= '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', SEF_TEXT_DOMAIN ) . '">';
	$output   .= '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'صفحہ اول', SEF_TEXT_DOMAIN ) . '</a>';
	$output   .= $separator;

	if ( is_singular() ) {
		$post_type = get_post_type();

		if ( 'post' === $post_type ) {
			$categories = get_the_category();
			if ( $categories ) {
				$output .= '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
				$output .= $separator;
			}
		} elseif ( 'fatwa' === $post_type ) {
			$output .= '<a href="' . esc_url( get_post_type_archive_link( 'fatwa' ) ) . '">' . esc_html__( 'فتاویٰ', SEF_TEXT_DOMAIN ) . '</a>';
			$output .= $separator;
		} elseif ( 'qna' === $post_type ) {
			$output .= '<a href="' . esc_url( get_post_type_archive_link( 'qna' ) ) . '">' . esc_html__( 'سوال و جواب', SEF_TEXT_DOMAIN ) . '</a>';
			$output .= $separator;
		} elseif ( 'audio_lecture' === $post_type ) {
			$output .= '<a href="' . esc_url( get_post_type_archive_link( 'audio_lecture' ) ) . '">' . esc_html__( 'آڈیو لیکچرز', SEF_TEXT_DOMAIN ) . '</a>';
			$output .= $separator;
		}

		$output .= '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';

	} elseif ( is_category() || is_tax() ) {
		$output .= '<span aria-current="page">' . esc_html( single_term_title( '', false ) ) . '</span>';
	} elseif ( is_author() ) {
		$output .= '<span aria-current="page">' . esc_html( get_the_author() ) . '</span>';
	} elseif ( is_search() ) {
		$output .= '<span aria-current="page">' . sprintf(
			/* translators: %s: search query */
			esc_html__( 'تلاش: %s', SEF_TEXT_DOMAIN ),
			esc_html( get_search_query() )
		) . '</span>';
	} elseif ( is_archive() ) {
		$output .= '<span aria-current="page">' . esc_html( get_the_archive_title() ) . '</span>';
	}

	$output .= '</nav>';
	return $output;
}

// ============================================================
// Related Posts
// ============================================================
function sef_get_related_posts( $post_id = 0, $limit = 4 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$post_type  = get_post_type( $post_id );
	$categories = wp_get_post_terms( $post_id, 'category', [ 'fields' => 'ids' ] );
	$is_cat     = ! is_wp_error( $categories ) && $categories;

	$tax_query = [];
	if ( $is_cat ) {
		$tax_query = [ [
			'taxonomy' => 'category',
			'field'    => 'term_id',
			'terms'    => $categories,
		] ];
	} else {
		$terms = wp_get_post_terms( $post_id, 'islamic_category', [ 'fields' => 'ids' ] );
		if ( ! is_wp_error( $terms ) && $terms ) {
			$tax_query = [ [
				'taxonomy' => 'islamic_category',
				'field'    => 'term_id',
				'terms'    => $terms,
			] ];
		}
	}

	$args = [
		'post_type'      => $post_type,
		'posts_per_page' => $limit,
		'post__not_in'   => [ $post_id ],
		'orderby'        => 'rand',
		'no_found_rows'  => true,
	];

	if ( $tax_query ) {
		$args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery
	}

	return new WP_Query( $args );
}

// ============================================================
// Get Post Language
// ============================================================
function sef_get_language( $post_id = 0 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$lang = get_post_meta( $post_id, '_sef_language', true );
	return $lang ?: get_theme_mod( 'sef_default_language', 'ur' );
}

// ============================================================
// Custom Excerpt
// ============================================================
function sef_excerpt( $length = 25, $post_id = 0 ) {
	if ( $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post ) return '';
		$excerpt = $post->post_excerpt ?: wp_trim_words( wp_strip_all_tags( $post->post_content ), $length, '…' );
	} else {
		$excerpt = get_the_excerpt();
		$excerpt = wp_trim_words( $excerpt, $length, '…' );
	}
	return esc_html( $excerpt );
}

// ============================================================
// Social Share Links
// ============================================================
function sef_social_share_links( $post_id = 0 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$url   = rawurlencode( get_permalink( $post_id ) );
	$title = rawurlencode( get_the_title( $post_id ) );

	return [
		'whatsapp' => 'https://wa.me/?text=' . $title . '%20' . $url,
		'telegram' => 'https://t.me/share/url?url=' . $url . '&text=' . $title,
		'twitter'  => 'https://twitter.com/intent/tweet?text=' . $title . '&url=' . $url,
		'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $url,
		'raw_url'  => get_permalink( $post_id ),
	];
}

// ============================================================
// Is RTL Post
// ============================================================
function sef_is_rtl_post( $post_id = 0 ) {
	$lang = sef_get_language( $post_id );
	return in_array( $lang, [ 'ur', 'ar' ], true );
}

// ============================================================
// Post Type Label (for badges)
// ============================================================
function sef_get_post_type_label( $post_type = '' ) {
	if ( ! $post_type ) {
		$post_type = get_post_type();
	}
	$labels = [
		'post'          => __( 'مضمون', SEF_TEXT_DOMAIN ),
		'fatwa'         => __( 'فتویٰ', SEF_TEXT_DOMAIN ),
		'qna'           => __( 'سوال و جواب', SEF_TEXT_DOMAIN ),
		'audio_lecture' => __( 'آڈیو لیکچر', SEF_TEXT_DOMAIN ),
	];
	return $labels[ $post_type ] ?? '';
}

// ============================================================
// Format Date in Urdu
// ============================================================
function sef_format_date( $post_id = 0 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	return get_the_date( 'd F Y', $post_id );
}

// ============================================================
// Get Author Avatar URL
// ============================================================
function sef_get_author_avatar_url( $user_id, $size = 80 ) {
	return get_avatar_url( $user_id, [ 'size' => $size ] );
}

// ============================================================
// Render Star Rating (for hadith grade)
// ============================================================
function sef_hadith_grade_badge( $grade ) {
	$grades = [
		'sahih'    => [ 'label' => __( 'صحیح', SEF_TEXT_DOMAIN ),   'class' => 'grade--sahih' ],
		'hasan'    => [ 'label' => __( 'حسن', SEF_TEXT_DOMAIN ),    'class' => 'grade--hasan' ],
		'daif'     => [ 'label' => __( 'ضعیف', SEF_TEXT_DOMAIN ),   'class' => 'grade--daif' ],
		'maudu'    => [ 'label' => __( 'موضوع', SEF_TEXT_DOMAIN ),  'class' => 'grade--maudu' ],
	];

	$grade_lower = strtolower( $grade );
	if ( isset( $grades[ $grade_lower ] ) ) {
		return '<span class="hadith-grade ' . esc_attr( $grades[ $grade_lower ]['class'] ) . '">' . esc_html( $grades[ $grade_lower ]['label'] ) . '</span>';
	}

	return '<span class="hadith-grade">' . esc_html( $grade ) . '</span>';
}

// ============================================================
// Render Pagination
// ============================================================
function sef_pagination( $query = null ) {
	global $wp_query;
	$the_query = $query ?: $wp_query;

	$total = (int) $the_query->max_num_pages;
	if ( $total <= 1 ) {
		return;
	}

	$current = max( 1, get_query_var( 'paged' ) );

	echo '<nav class="pagination" aria-label="' . esc_attr__( 'صفحات', SEF_TEXT_DOMAIN ) . '">';
	echo paginate_links( [
		'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
		'format'    => '?paged=%#%',
		'current'   => $current,
		'total'     => $total,
		'prev_text' => '‹',
		'next_text' => '›',
		'type'      => 'plain',
	] );
	echo '</nav>';
}

// ============================================================
// Islamic Geometric SVG Pattern (reusable)
// ============================================================
function sef_geometric_pattern_svg( $opacity = 0.05 ) {
	ob_start();
	?>
	<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120" aria-hidden="true">
		<defs>
			<pattern id="geo" x="0" y="0" width="60" height="60" patternUnits="userSpaceOnUse">
				<polygon points="30,2 58,16 58,44 30,58 2,44 2,16" fill="none" stroke="currentColor" stroke-width="1" opacity="<?php echo esc_attr( $opacity ); ?>"/>
				<polygon points="30,10 50,20 50,40 30,50 10,40 10,20" fill="none" stroke="currentColor" stroke-width="0.5" opacity="<?php echo esc_attr( $opacity * 1.5 ); ?>"/>
			</pattern>
		</defs>
		<rect width="120" height="120" fill="url(#geo)"/>
	</svg>
	<?php
	return ob_get_clean();
}

// ============================================================
// Ornament / Bismillah HTML
// ============================================================
function sef_bismillah() {
	return '<div class="bismillah ornament" aria-label="' . esc_attr__( 'بسم اللہ الرحمٰن الرحیم', SEF_TEXT_DOMAIN ) . '">&#xFDFD;</div>';
}

function sef_separator_ornament() {
	return '<div class="sef-ornament-sep" aria-hidden="true"><span>&#10044;</span> <span>&#10044;</span> <span>&#10044;</span></div>';
}
