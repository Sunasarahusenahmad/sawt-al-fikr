<?php
/**
 * Custom Post Types — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */

defined( 'ABSPATH' ) || exit;

// ============================================================
// Register All Custom Post Types
// ============================================================
function sef_register_custom_post_types() {

	// 1. Fatwa — فتاویٰ
	register_post_type( 'fatwa', [
		'labels' => [
			'name'               => __( 'فتاویٰ', SEF_TEXT_DOMAIN ),
			'singular_name'      => __( 'فتویٰ', SEF_TEXT_DOMAIN ),
			'add_new'            => __( 'نیا فتویٰ', SEF_TEXT_DOMAIN ),
			'add_new_item'       => __( 'نیا فتویٰ شامل کریں', SEF_TEXT_DOMAIN ),
			'edit_item'          => __( 'فتویٰ ترمیم کریں', SEF_TEXT_DOMAIN ),
			'new_item'           => __( 'نیا فتویٰ', SEF_TEXT_DOMAIN ),
			'view_item'          => __( 'فتویٰ دیکھیں', SEF_TEXT_DOMAIN ),
			'search_items'       => __( 'فتاویٰ تلاش کریں', SEF_TEXT_DOMAIN ),
			'not_found'          => __( 'کوئی فتویٰ نہیں ملا', SEF_TEXT_DOMAIN ),
			'not_found_in_trash' => __( 'ٹریش میں کوئی فتویٰ نہیں', SEF_TEXT_DOMAIN ),
			'menu_name'          => __( 'فتاویٰ', SEF_TEXT_DOMAIN ),
			'all_items'          => __( 'تمام فتاویٰ', SEF_TEXT_DOMAIN ),
		],
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => [ 'slug' => 'fatawa', 'with_front' => false ],
		'capability_type'    => 'post',
		'has_archive'        => 'fatawa',
		'hierarchical'       => false,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-book',
		'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'custom-fields', 'comments', 'revisions' ],
		'taxonomies'         => [ 'islamic_category', 'islamic_tag' ],
	] );

	// 2. Q&A — سوال و جواب
	register_post_type( 'qna', [
		'labels' => [
			'name'               => __( 'سوال و جواب', SEF_TEXT_DOMAIN ),
			'singular_name'      => __( 'سوال جواب', SEF_TEXT_DOMAIN ),
			'add_new'            => __( 'نیا سوال و جواب', SEF_TEXT_DOMAIN ),
			'add_new_item'       => __( 'نیا سوال و جواب شامل کریں', SEF_TEXT_DOMAIN ),
			'edit_item'          => __( 'سوال و جواب ترمیم کریں', SEF_TEXT_DOMAIN ),
			'view_item'          => __( 'سوال و جواب دیکھیں', SEF_TEXT_DOMAIN ),
			'search_items'       => __( 'سوال و جواب تلاش کریں', SEF_TEXT_DOMAIN ),
			'not_found'          => __( 'کوئی سوال و جواب نہیں ملا', SEF_TEXT_DOMAIN ),
			'menu_name'          => __( 'سوال و جواب', SEF_TEXT_DOMAIN ),
			'all_items'          => __( 'تمام سوالات', SEF_TEXT_DOMAIN ),
		],
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => [ 'slug' => 'sawaal-o-jawab', 'with_front' => false ],
		'capability_type'    => 'post',
		'has_archive'        => 'sawaal-o-jawab',
		'hierarchical'       => false,
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-format-chat',
		'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'custom-fields', 'comments', 'revisions' ],
		'taxonomies'         => [ 'islamic_category', 'islamic_tag' ],
	] );

	// 3. Audio Lectures — آڈیو لیکچرز
	register_post_type( 'audio_lecture', [
		'labels' => [
			'name'               => __( 'آڈیو لیکچرز', SEF_TEXT_DOMAIN ),
			'singular_name'      => __( 'آڈیو لیکچر', SEF_TEXT_DOMAIN ),
			'add_new'            => __( 'نیا لیکچر', SEF_TEXT_DOMAIN ),
			'add_new_item'       => __( 'نیا آڈیو لیکچر شامل کریں', SEF_TEXT_DOMAIN ),
			'edit_item'          => __( 'آڈیو لیکچر ترمیم کریں', SEF_TEXT_DOMAIN ),
			'view_item'          => __( 'آڈیو لیکچر سنیں', SEF_TEXT_DOMAIN ),
			'search_items'       => __( 'آڈیو لیکچر تلاش کریں', SEF_TEXT_DOMAIN ),
			'not_found'          => __( 'کوئی آڈیو لیکچر نہیں ملا', SEF_TEXT_DOMAIN ),
			'menu_name'          => __( 'آڈیو لیکچرز', SEF_TEXT_DOMAIN ),
			'all_items'          => __( 'تمام لیکچرز', SEF_TEXT_DOMAIN ),
		],
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => [ 'slug' => 'audio-lectures', 'with_front' => false ],
		'capability_type'    => 'post',
		'has_archive'        => 'audio-lectures',
		'hierarchical'       => false,
		'menu_position'      => 7,
		'menu_icon'          => 'dashicons-format-audio',
		'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'custom-fields', 'comments', 'revisions' ],
		'taxonomies'         => [ 'islamic_category', 'islamic_tag' ],
	] );

	// 4. Islamic Quotes — اسلامی اقوال
	register_post_type( 'islamic_quote', [
		'labels' => [
			'name'               => __( 'اسلامی اقوال', SEF_TEXT_DOMAIN ),
			'singular_name'      => __( 'اسلامی قول', SEF_TEXT_DOMAIN ),
			'add_new'            => __( 'نیا قول', SEF_TEXT_DOMAIN ),
			'add_new_item'       => __( 'نیا قول شامل کریں', SEF_TEXT_DOMAIN ),
			'edit_item'          => __( 'قول ترمیم کریں', SEF_TEXT_DOMAIN ),
			'menu_name'          => __( 'اسلامی اقوال', SEF_TEXT_DOMAIN ),
			'all_items'          => __( 'تمام اقوال', SEF_TEXT_DOMAIN ),
		],
		'public'             => true,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => false,
		'rewrite'            => false,
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 8,
		'menu_icon'          => 'dashicons-format-quote',
		'supports'           => [ 'title', 'editor', 'custom-fields' ],
	] );

	// 5. Daily Hadith — حدیث روز
	register_post_type( 'daily_hadith', [
		'labels' => [
			'name'               => __( 'احادیث', SEF_TEXT_DOMAIN ),
			'singular_name'      => __( 'حدیث', SEF_TEXT_DOMAIN ),
			'add_new'            => __( 'نئی حدیث', SEF_TEXT_DOMAIN ),
			'add_new_item'       => __( 'نئی حدیث شامل کریں', SEF_TEXT_DOMAIN ),
			'edit_item'          => __( 'حدیث ترمیم کریں', SEF_TEXT_DOMAIN ),
			'menu_name'          => __( 'حدیث روز', SEF_TEXT_DOMAIN ),
			'all_items'          => __( 'تمام احادیث', SEF_TEXT_DOMAIN ),
		],
		'public'             => true,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => false,
		'rewrite'            => false,
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 9,
		'menu_icon'          => 'dashicons-star-filled',
		'supports'           => [ 'title', 'editor', 'custom-fields' ],
	] );

	// 6. Daily Ayah — آیت روز
	register_post_type( 'daily_ayah', [
		'labels' => [
			'name'               => __( 'آیات قرآن', SEF_TEXT_DOMAIN ),
			'singular_name'      => __( 'آیت', SEF_TEXT_DOMAIN ),
			'add_new'            => __( 'نئی آیت', SEF_TEXT_DOMAIN ),
			'add_new_item'       => __( 'نئی آیت شامل کریں', SEF_TEXT_DOMAIN ),
			'edit_item'          => __( 'آیت ترمیم کریں', SEF_TEXT_DOMAIN ),
			'menu_name'          => __( 'آیت روز', SEF_TEXT_DOMAIN ),
			'all_items'          => __( 'تمام آیات', SEF_TEXT_DOMAIN ),
		],
		'public'             => true,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => false,
		'rewrite'            => false,
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 10,
		'menu_icon'          => 'dashicons-heart',
		'supports'           => [ 'title', 'editor', 'custom-fields' ],
	] );

	// 7. Featured Banners — بینرز
	register_post_type( 'banner', [
		'labels' => [
			'name'               => __( 'بینرز', SEF_TEXT_DOMAIN ),
			'singular_name'      => __( 'بینر', SEF_TEXT_DOMAIN ),
			'add_new'            => __( 'نیا بینر', SEF_TEXT_DOMAIN ),
			'add_new_item'       => __( 'نیا بینر شامل کریں', SEF_TEXT_DOMAIN ),
			'edit_item'          => __( 'بینر ترمیم کریں', SEF_TEXT_DOMAIN ),
			'menu_name'          => __( 'بینرز', SEF_TEXT_DOMAIN ),
			'all_items'          => __( 'تمام بینرز', SEF_TEXT_DOMAIN ),
		],
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => false,
		'rewrite'            => false,
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 11,
		'menu_icon'          => 'dashicons-images-alt2',
		'supports'           => [ 'title', 'thumbnail', 'custom-fields' ],
	] );
}
add_action( 'init', 'sef_register_custom_post_types' );

// ============================================================
// Flush Rewrite Rules on Activation
// ============================================================
function sef_flush_rewrite_rules() {
	sef_register_custom_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'sef_flush_rewrite_rules' );
