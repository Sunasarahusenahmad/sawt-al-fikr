<?php
/**
 * Security — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

// Remove WP version from head
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

// Remove version strings from CSS/JS
function sef_remove_version( $src ) {
	if ( strpos( $src, '?ver=' ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src',  'sef_remove_version', 9999 );
add_filter( 'script_loader_src', 'sef_remove_version', 9999 );

// Disable XML-RPC
add_filter( 'xmlrpc_enabled', '__return_false' );

// Disable REST API for unauthenticated users (optional — comment out if public API needed)
// add_filter( 'rest_authentication_errors', function( $result ) {
//     if ( ! empty( $result ) ) return $result;
//     if ( ! is_user_logged_in() ) return new WP_Error( 'rest_not_logged_in', 'REST API requires authentication.', [ 'status' => 401 ] );
//     return $result;
// });

// Sanitization helpers (re-exported for use across theme)
function sef_sanitize_text( $input ) { return sanitize_text_field( wp_unslash( $input ) ); }
function sef_sanitize_email( $input ) { return sanitize_email( wp_unslash( $input ) ); }
function sef_sanitize_url( $input )   { return esc_url_raw( wp_unslash( $input ) ); }
function sef_sanitize_html( $input )  { return wp_kses_post( wp_unslash( $input ) ); }
