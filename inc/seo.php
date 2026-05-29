<?php
/**
 * SEO — Meta Tags, Open Graph, Schema.org — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */

defined( 'ABSPATH' ) || exit;

// ── Remove default WP title tag (we handle it) ───────────────
// Note: We use 'title-tag' theme support instead, so just filter it
function sef_document_title_parts( $title ) {
	if ( is_singular() ) {
		$seo_title = get_post_meta( get_the_ID(), '_sef_seo_title', true );
		if ( $seo_title ) {
			$title['title'] = $seo_title;
		}
	}
	return $title;
}
add_filter( 'document_title_parts', 'sef_document_title_parts' );

// ── SEO Head Output ───────────────────────────────────────────
function sef_seo_head_tags() {
	global $post;

	if ( ! is_singular() ) {
		return;
	}

	$post_id       = get_the_ID();
	$seo_title     = get_post_meta( $post_id, '_sef_seo_title', true ) ?: get_the_title();
	$meta_desc     = get_post_meta( $post_id, '_sef_meta_description', true );
	$noindex       = get_post_meta( $post_id, '_sef_noindex', true );
	$canonical_url = get_post_meta( $post_id, '_sef_canonical_url', true ) ?: get_permalink();
	$og_image      = get_post_meta( $post_id, '_sef_og_image', true );

	// Fallback OG image: featured image → default OG image
	if ( ! $og_image ) {
		$og_image = get_the_post_thumbnail_url( $post_id, 'sef-featured' );
	}
	if ( ! $og_image ) {
		$og_image = get_theme_mod( 'sef_default_og_image', '' );
	}

	// Auto-generate meta description from excerpt if empty
	if ( ! $meta_desc ) {
		$meta_desc = wp_trim_words( wp_strip_all_tags( $post->post_excerpt ?: $post->post_content ), 30, '…' );
	}

	$robots = $noindex ? 'noindex,nofollow' : 'index,follow';
	$site_name = get_bloginfo( 'name' );
	$locale    = 'ur_PK';
	?>
	<!-- SEO Meta -->
	<meta name="description" content="<?php echo esc_attr( $meta_desc ); ?>">
	<meta name="robots" content="<?php echo esc_attr( $robots ); ?>">
	<link rel="canonical" href="<?php echo esc_url( $canonical_url ); ?>">

	<!-- Google Search Console -->
	<?php $gsc = get_theme_mod( 'sef_gsc_meta', '' ); if ( $gsc ) : ?>
	<meta name="google-site-verification" content="<?php echo esc_attr( $gsc ); ?>">
	<?php endif; ?>

	<!-- Open Graph -->
	<meta property="og:type" content="article">
	<meta property="og:title" content="<?php echo esc_attr( $seo_title ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $meta_desc ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $canonical_url ); ?>">
	<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
	<meta property="og:locale" content="<?php echo esc_attr( $locale ); ?>">
	<?php if ( $og_image ) : ?>
	<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="630">
	<?php endif; ?>
	<meta property="article:published_time" content="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
	<meta property="article:modified_time" content="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">

	<!-- Twitter Card -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo esc_attr( $seo_title ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $meta_desc ); ?>">
	<?php if ( $og_image ) : ?>
	<meta name="twitter:image" content="<?php echo esc_url( $og_image ); ?>">
	<?php endif; ?>
	<?php $twitter = get_theme_mod( 'sef_twitter_link', '' ); if ( $twitter ) : ?>
	<meta name="twitter:site" content="<?php echo esc_attr( '@' . basename( $twitter ) ); ?>">
	<?php endif; ?>

	<?php
	// ── Schema JSON-LD ─────────────────────────────────────────
	sef_output_schema( $post_id );
}
add_action( 'wp_head', 'sef_seo_head_tags', 10 );

// ── Global SEO (non-singular) ─────────────────────────────────
function sef_global_seo_head() {
	$site_name = get_bloginfo( 'name' );
	$home_url  = home_url( '/' );

	// WebSite schema with SearchAction
	$schema = [
		'@context' => 'https://schema.org',
		'@type'    => 'WebSite',
		'name'     => $site_name,
		'url'      => $home_url,
		'potentialAction' => [
			'@type'       => 'SearchAction',
			'target'      => [
				'@type'       => 'EntryPoint',
				'urlTemplate' => $home_url . '?s={search_term_string}',
			],
			'query-input' => 'required name=search_term_string',
		],
	];

	// Organization schema
	$logo_id  = get_theme_mod( 'custom_logo' );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	$org = [
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'name'     => $site_name,
		'url'      => $home_url,
		'logo'     => $logo_url ?: $home_url . 'wp-content/themes/sawt-al-fikr/assets/images/logo.svg',
		'contactPoint' => [
			'@type'       => 'ContactPoint',
			'contactType' => 'customer support',
			'email'       => get_theme_mod( 'sef_contact_email', get_option( 'admin_email' ) ),
		],
		'sameAs'   => array_filter( [
			get_theme_mod( 'sef_facebook_link', '' ),
			get_theme_mod( 'sef_twitter_link', '' ),
			get_theme_mod( 'sef_youtube_link', '' ),
			get_theme_mod( 'sef_instagram_link', '' ),
		] ),
	];

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'sef_global_seo_head', 12 );

// ── Per-post Schema output ────────────────────────────────────
function sef_output_schema( $post_id ) {
	$post_type = get_post_type( $post_id );
	$schemas   = [];

	// Breadcrumb for all singulars
	$schemas[] = sef_breadcrumb_schema( $post_id );

	switch ( $post_type ) {
		case 'post':
		case 'fatwa':
			$schemas[] = sef_article_schema( $post_id );
			break;
		case 'qna':
			$schemas[] = sef_faq_schema( $post_id );
			break;
		case 'audio_lecture':
			$schemas[] = sef_audio_schema( $post_id );
			break;
	}

	foreach ( $schemas as $schema ) {
		if ( $schema ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
		}
	}
}

// Article schema
function sef_article_schema( $post_id ) {
	$author_id    = get_post_field( 'post_author', $post_id );
	$thumbnail    = get_the_post_thumbnail_url( $post_id, 'full' );
	$default_img  = get_theme_mod( 'sef_default_og_image', '' );
	$og_image     = get_post_meta( $post_id, '_sef_og_image', true ) ?: $thumbnail ?: $default_img;
	$meta_desc    = get_post_meta( $post_id, '_sef_meta_description', true )
		?: wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post_id ) ), 30, '…' );

	return [
		'@context'         => 'https://schema.org',
		'@type'            => 'Article',
		'headline'         => get_the_title( $post_id ),
		'description'      => $meta_desc,
		'image'            => $og_image ?: null,
		'datePublished'    => get_the_date( 'c', $post_id ),
		'dateModified'     => get_the_modified_date( 'c', $post_id ),
		'author'           => [
			'@type' => 'Person',
			'name'  => get_the_author_meta( 'display_name', $author_id ),
			'url'   => get_author_posts_url( $author_id ),
		],
		'publisher'        => [
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'logo'  => [ '@type' => 'ImageObject', 'url' => SEF_THEME_URI . '/assets/images/logo.svg' ],
		],
		'mainEntityOfPage' => [ '@type' => 'WebPage', '@id' => get_permalink( $post_id ) ],
		'inLanguage'       => sef_get_language( $post_id ) === 'en' ? 'en' : 'ur',
	];
}

// FAQ / Q&A schema
function sef_faq_schema( $post_id ) {
	$question = get_the_title( $post_id );
	$answer   = wp_trim_words( wp_strip_all_tags( get_the_content( null, false, $post_id ) ), 80, '…' );
	return [
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => [ [
			'@type'          => 'Question',
			'name'           => $question,
			'acceptedAnswer' => [
				'@type' => 'Answer',
				'text'  => $answer,
			],
		] ],
	];
}

// AudioObject schema
function sef_audio_schema( $post_id ) {
	$audio_url = get_post_meta( $post_id, '_sef_audio_url', true );
	if ( ! $audio_url ) return null;
	$duration  = get_post_meta( $post_id, '_sef_audio_duration', true );
	$speaker   = get_post_meta( $post_id, '_sef_speaker', true );
	return [
		'@context'    => 'https://schema.org',
		'@type'       => 'AudioObject',
		'name'        => get_the_title( $post_id ),
		'contentUrl'  => $audio_url,
		'duration'    => $duration ? 'PT' . str_replace( ':', 'H', $duration ) : null,
		'description' => get_the_excerpt( $post_id ),
		'creator'     => $speaker ? [ '@type' => 'Person', 'name' => $speaker ] : null,
	];
}

// Breadcrumb schema
function sef_breadcrumb_schema( $post_id ) {
	$items = [
		[ '@type' => 'ListItem', 'position' => 1, 'name' => __( 'صفحہ اول', SEF_TEXT_DOMAIN ), 'item' => home_url( '/' ) ],
	];

	$post_type = get_post_type( $post_id );
	$position  = 2;

	if ( 'post' === $post_type ) {
		$cats = get_the_category( $post_id );
		if ( $cats ) {
			$items[] = [ '@type' => 'ListItem', 'position' => $position++, 'name' => $cats[0]->name, 'item' => get_category_link( $cats[0]->term_id ) ];
		}
	} elseif ( in_array( $post_type, [ 'fatwa', 'qna', 'audio_lecture' ], true ) ) {
		$archive = get_post_type_archive_link( $post_type );
		$obj     = get_post_type_object( $post_type );
		if ( $archive && $obj ) {
			$items[] = [ '@type' => 'ListItem', 'position' => $position++, 'name' => $obj->labels->name, 'item' => $archive ];
		}
	}

	$items[] = [ '@type' => 'ListItem', 'position' => $position, 'name' => get_the_title( $post_id ), 'item' => get_permalink( $post_id ) ];

	return [
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	];
}
