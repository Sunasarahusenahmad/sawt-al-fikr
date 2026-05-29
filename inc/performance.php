<?php
/**
 * Performance — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

// Remove WordPress bloat
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );

// Disable block library styles when not using Gutenberg blocks heavily
// add_action( 'wp_enqueue_scripts', function() { wp_dequeue_style( 'wp-block-library' ); }, 100 );

// Lazy loading on all images
add_filter( 'wp_lazy_loading_enabled', '__return_true' );

// Add loading="lazy" to all images in content
function sef_add_lazy_loading( $content ) {
	if ( is_admin() ) return $content;
	return preg_replace( '/<img(?![^>]*loading=)/', '<img loading="lazy"', $content );
}
add_filter( 'the_content', 'sef_add_lazy_loading' );

// Add Cache-Control headers for static assets
function sef_cache_headers() {
	if ( ! is_admin() && ! is_user_logged_in() ) {
		header( 'Cache-Control: public, max-age=3600, stale-while-revalidate=86400' );
	}
}
add_action( 'send_headers', 'sef_cache_headers' );

// Preload critical fonts
add_action( 'wp_head', function() {
	echo '<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Noto+Nastaliq+Urdu:wght@400;700&family=Amiri:wght@400;700&display=swap">' . "\n";
}, 2 );

// Limit post revisions
if ( ! defined( 'WP_POST_REVISIONS' ) ) {
	define( 'WP_POST_REVISIONS', 5 );
}

// Clean up query strings from static resources in HTML (already handled by version removal in security.php)

// Heartbeat API — reduce frequency on front-end
add_filter( 'heartbeat_settings', function( $settings ) {
	$settings['interval'] = 60; // seconds (default 15)
	return $settings;
} );
add_action( 'init', function() {
	if ( ! is_admin() ) {
		wp_deregister_script( 'heartbeat' );
	}
} );

// DNS prefetch for known external domains
add_action( 'wp_head', function() {
	$domains = [
		'//fonts.googleapis.com',
		'//fonts.gstatic.com',
		'//www.googletagmanager.com',
	];
	foreach ( $domains as $domain ) {
		echo '<link rel="dns-prefetch" href="' . esc_url( $domain ) . '">' . "\n";
	}
}, 1 );
