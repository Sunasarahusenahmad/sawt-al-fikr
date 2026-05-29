<?php
/**
 * REST API Endpoints — Sawt Al Fikr
 * For future mobile app integration.
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

function sef_register_rest_routes() {
	$namespace = 'sef/v1';

	// Posts feed
	register_rest_route( $namespace, '/posts', [
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'sef_api_get_posts',
		'permission_callback' => '__return_true',
		'args' => [
			'page'      => [ 'type' => 'integer', 'default' => 1, 'sanitize_callback' => 'absint' ],
			'per_page'  => [ 'type' => 'integer', 'default' => 10, 'sanitize_callback' => 'absint' ],
			'category'  => [ 'type' => 'string',  'default' => '',  'sanitize_callback' => 'sanitize_text_field' ],
			'post_type' => [ 'type' => 'string',  'default' => 'post', 'sanitize_callback' => 'sanitize_text_field' ],
		],
	] );

	// Single post
	register_rest_route( $namespace, '/posts/(?P<id>\d+)', [
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'sef_api_get_post',
		'permission_callback' => '__return_true',
		'args' => [
			'id' => [ 'type' => 'integer', 'sanitize_callback' => 'absint' ],
		],
	] );

	// Daily hadith
	register_rest_route( $namespace, '/hadith', [
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'sef_api_get_hadith',
		'permission_callback' => '__return_true',
	] );

	// Daily ayah
	register_rest_route( $namespace, '/ayah', [
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'sef_api_get_ayah',
		'permission_callback' => '__return_true',
	] );

	// Search
	register_rest_route( $namespace, '/search', [
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'sef_api_search',
		'permission_callback' => '__return_true',
		'args' => [
			'q' => [ 'required' => true, 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field' ],
		],
	] );
}
add_action( 'rest_api_init', 'sef_register_rest_routes' );

// Helper: format a post for API
function sef_api_format_post( $post_id ) {
	$thumbnail = get_the_post_thumbnail_url( $post_id, 'sef-card' );
	return [
		'id'         => $post_id,
		'title'      => get_the_title( $post_id ),
		'excerpt'    => wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post_id ) ), 30, '…' ),
		'url'        => get_permalink( $post_id ),
		'thumbnail'  => $thumbnail ?: null,
		'date'       => get_the_date( 'c', $post_id ),
		'post_type'  => get_post_type( $post_id ),
		'views'      => (int) get_post_meta( $post_id, '_post_views_count', true ),
		'author'     => get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) ),
		'categories' => wp_get_post_terms( $post_id, 'islamic_category', [ 'fields' => 'names' ] ),
		'language'   => sef_get_language( $post_id ),
	];
}

function sef_api_get_posts( WP_REST_Request $request ) {
	$page      = $request->get_param( 'page' );
	$per_page  = min( 20, $request->get_param( 'per_page' ) );
	$post_type = $request->get_param( 'post_type' );
	$category  = $request->get_param( 'category' );

	$valid_types = [ 'post', 'fatwa', 'qna', 'audio_lecture' ];
	if ( ! in_array( $post_type, $valid_types, true ) ) $post_type = 'post';

	$args = [
		'post_type'      => $post_type,
		'posts_per_page' => $per_page,
		'paged'          => $page,
		'post_status'    => 'publish',
	];

	if ( $category ) {
		$args['tax_query'] = [ [ // phpcs:ignore WordPress.DB.SlowDBQuery
			'taxonomy' => 'islamic_category',
			'field'    => 'slug',
			'terms'    => $category,
		] ];
	}

	$query = new WP_Query( $args );
	$posts = [];
	foreach ( $query->posts as $post ) {
		$posts[] = sef_api_format_post( $post->ID );
	}

	return rest_ensure_response( [
		'posts'       => $posts,
		'total'       => $query->found_posts,
		'total_pages' => $query->max_num_pages,
		'page'        => $page,
	] );
}

function sef_api_get_post( WP_REST_Request $request ) {
	$post_id = $request->get_param( 'id' );
	$post    = get_post( $post_id );

	if ( ! $post || 'publish' !== $post->post_status ) {
		return new WP_Error( 'not_found', __( 'Post not found', SEF_TEXT_DOMAIN ), [ 'status' => 404 ] );
	}

	$data              = sef_api_format_post( $post_id );
	$data['content']   = apply_filters( 'the_content', $post->post_content );
	$data['references'] = get_post_meta( $post_id, '_sef_references', true ) ?: [];

	return rest_ensure_response( $data );
}

function sef_api_get_hadith() {
	$posts = get_posts( [ 'post_type' => 'daily_hadith', 'posts_per_page' => 1, 'post_status' => 'publish' ] );
	if ( ! $posts ) return rest_ensure_response( null );
	$h = $posts[0];
	return rest_ensure_response( [
		'id'     => $h->ID,
		'arabic' => get_post_meta( $h->ID, '_sef_hadith_arabic', true ),
		'urdu'   => get_post_meta( $h->ID, '_sef_hadith_urdu', true ),
		'source' => get_post_meta( $h->ID, '_sef_hadith_source', true ),
		'grade'  => get_post_meta( $h->ID, '_sef_hadith_grade', true ),
		'date'   => get_the_date( 'c', $h->ID ),
	] );
}

function sef_api_get_ayah() {
	$posts = get_posts( [ 'post_type' => 'daily_ayah', 'posts_per_page' => 1, 'post_status' => 'publish' ] );
	if ( ! $posts ) return rest_ensure_response( null );
	$a = $posts[0];
	return rest_ensure_response( [
		'id'           => $a->ID,
		'arabic'       => get_post_meta( $a->ID, '_sef_ayah_arabic', true ),
		'urdu'         => get_post_meta( $a->ID, '_sef_ayah_urdu', true ),
		'surah'        => get_post_meta( $a->ID, '_sef_surah_name', true ),
		'ayah_number'  => (int) get_post_meta( $a->ID, '_sef_ayah_number', true ),
		'para_number'  => (int) get_post_meta( $a->ID, '_sef_para_number', true ),
		'tafsir'       => get_post_meta( $a->ID, '_sef_tafsir_note', true ),
	] );
}

function sef_api_search( WP_REST_Request $request ) {
	$query = $request->get_param( 'q' );
	$search = new WP_Query( [
		'post_type'      => [ 'post', 'fatwa', 'qna', 'audio_lecture' ],
		'posts_per_page' => 10,
		's'              => $query,
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	] );

	$results = [];
	foreach ( $search->posts as $post ) {
		$results[] = sef_api_format_post( $post->ID );
	}

	return rest_ensure_response( [ 'results' => $results, 'query' => $query ] );
}
