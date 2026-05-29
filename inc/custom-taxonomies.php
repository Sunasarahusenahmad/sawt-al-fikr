<?php
/**
 * Custom Taxonomies — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */

defined( 'ABSPATH' ) || exit;

function sef_register_custom_taxonomies() {

	// Islamic Category — shared hierarchical taxonomy
	register_taxonomy( 'islamic_category', [ 'post', 'fatwa', 'qna', 'audio_lecture' ], [
		'labels' => [
			'name'              => __( 'اسلامی موضوعات', SEF_TEXT_DOMAIN ),
			'singular_name'     => __( 'اسلامی موضوع', SEF_TEXT_DOMAIN ),
			'search_items'      => __( 'موضوع تلاش کریں', SEF_TEXT_DOMAIN ),
			'all_items'         => __( 'تمام موضوعات', SEF_TEXT_DOMAIN ),
			'parent_item'       => __( 'مرکزی موضوع', SEF_TEXT_DOMAIN ),
			'parent_item_colon' => __( 'مرکزی موضوع:', SEF_TEXT_DOMAIN ),
			'edit_item'         => __( 'موضوع ترمیم کریں', SEF_TEXT_DOMAIN ),
			'update_item'       => __( 'موضوع اپڈیٹ کریں', SEF_TEXT_DOMAIN ),
			'add_new_item'      => __( 'نیا موضوع شامل کریں', SEF_TEXT_DOMAIN ),
			'new_item_name'     => __( 'نئے موضوع کا نام', SEF_TEXT_DOMAIN ),
			'menu_name'         => __( 'اسلامی موضوعات', SEF_TEXT_DOMAIN ),
		],
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_in_menu'      => true,
		'show_in_nav_menus' => true,
		'show_in_rest'      => true,
		'show_tagcloud'     => true,
		'show_in_quick_edit' => true,
		'query_var'         => true,
		'rewrite'           => [ 'slug' => 'mauzu', 'with_front' => false, 'hierarchical' => true ],
		'capabilities'      => [
			'manage_terms' => 'manage_categories',
			'edit_terms'   => 'manage_categories',
			'delete_terms' => 'manage_categories',
			'assign_terms' => 'edit_posts',
		],
	] );

	// Islamic Tag — shared flat taxonomy
	register_taxonomy( 'islamic_tag', [ 'post', 'fatwa', 'qna', 'audio_lecture' ], [
		'labels' => [
			'name'                       => __( 'اسلامی ٹیگز', SEF_TEXT_DOMAIN ),
			'singular_name'              => __( 'اسلامی ٹیگ', SEF_TEXT_DOMAIN ),
			'search_items'               => __( 'ٹیگ تلاش کریں', SEF_TEXT_DOMAIN ),
			'popular_items'              => __( 'مشہور ٹیگز', SEF_TEXT_DOMAIN ),
			'all_items'                  => __( 'تمام ٹیگز', SEF_TEXT_DOMAIN ),
			'edit_item'                  => __( 'ٹیگ ترمیم کریں', SEF_TEXT_DOMAIN ),
			'update_item'                => __( 'ٹیگ اپڈیٹ کریں', SEF_TEXT_DOMAIN ),
			'add_new_item'               => __( 'نیا ٹیگ شامل کریں', SEF_TEXT_DOMAIN ),
			'new_item_name'              => __( 'نئے ٹیگ کا نام', SEF_TEXT_DOMAIN ),
			'separate_items_with_commas' => __( 'ٹیگز کو کاما سے الگ کریں', SEF_TEXT_DOMAIN ),
			'add_or_remove_items'        => __( 'ٹیگز شامل یا ہٹائیں', SEF_TEXT_DOMAIN ),
			'choose_from_most_used'      => __( 'عام ٹیگز میں سے منتخب کریں', SEF_TEXT_DOMAIN ),
			'not_found'                  => __( 'کوئی ٹیگ نہیں ملا', SEF_TEXT_DOMAIN ),
			'menu_name'                  => __( 'اسلامی ٹیگز', SEF_TEXT_DOMAIN ),
		],
		'hierarchical'      => false,
		'public'            => true,
		'show_ui'           => true,
		'show_in_menu'      => true,
		'show_in_nav_menus' => true,
		'show_in_rest'      => true,
		'show_tagcloud'     => true,
		'show_in_quick_edit' => true,
		'query_var'         => true,
		'rewrite'           => [ 'slug' => 'tag', 'with_front' => false ],
	] );
}
add_action( 'init', 'sef_register_custom_taxonomies' );

// ============================================================
// Pre-populate Islamic Categories
// ============================================================
function sef_prepopulate_islamic_categories() {
	if ( get_option( 'sef_categories_seeded' ) ) {
		return;
	}

	$categories = [
		[ 'name' => 'رسومات کی اصلاح',  'slug' => 'rusumaat-ki-islah',   'description' => 'سماجی رسومات کی اصلاح سے متعلق مضامین' ],
		[ 'name' => 'اختلافی مسائل',    'slug' => 'ikhtilafi-masail',    'description' => 'علمی اختلافی مسائل کا تجزیہ' ],
		[ 'name' => 'علمی مضامین',       'slug' => 'ilmi-mazameen',       'description' => 'علمی و تحقیقی مضامین' ],
		[ 'name' => 'فکری ارتداد',       'slug' => 'fikri-irtidad',       'description' => 'جدید فکری چیلنجز کا جواب' ],
		[ 'name' => 'سوال و جواب',       'slug' => 'sawaal-o-jawab-tax',  'description' => 'دینی سوالات کے جوابات' ],
		[ 'name' => 'تفسیر قرآن',        'slug' => 'tafsir-quran',        'description' => 'قرآن کریم کی تفسیر' ],
		[ 'name' => 'شرح احادیث',        'slug' => 'sharah-ahadith',      'description' => 'احادیث نبوی کی شرح' ],
		[ 'name' => 'فقہ اسلامی',        'slug' => 'fiqh-islami',         'description' => 'اسلامی فقہ کے مسائل' ],
		[ 'name' => 'عقیدہ',             'slug' => 'aqeedah',             'description' => 'اسلامی عقیدہ و ایمانیات' ],
		[ 'name' => 'سیرت نبوی',         'slug' => 'seerat-e-nabawi',     'description' => 'رسول اللہ ﷺ کی سیرت مبارکہ' ],
	];

	foreach ( $categories as $cat ) {
		if ( ! term_exists( $cat['slug'], 'islamic_category' ) ) {
			wp_insert_term(
				$cat['name'],
				'islamic_category',
				[
					'slug'        => $cat['slug'],
					'description' => $cat['description'],
				]
			);
		}
	}

	update_option( 'sef_categories_seeded', true );
}
add_action( 'init', 'sef_prepopulate_islamic_categories' );
