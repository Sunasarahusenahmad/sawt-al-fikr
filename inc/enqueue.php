<?php
/**
 * Enqueue Scripts & Styles — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */

defined( 'ABSPATH' ) || exit;

function sef_enqueue_assets() {
	// ── Google Fonts (single optimised request) ─────────────────
	wp_enqueue_style(
		'sef-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;600;700&family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;600;700&family=IBM+Plex+Sans+Arabic:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;500;600&display=swap',
		[],
		null
	);

	// ── Main stylesheet ─────────────────────────────────────────
	wp_enqueue_style(
		'sef-main',
		SEF_THEME_URI . '/assets/css/main.css',
		[ 'sef-fonts' ],
		filemtime( SEF_THEME_DIR . '/assets/css/main.css' )
	);

	// ── Hero CSS (homepage only) ─────────────────────────────────
	if ( is_front_page() ) {
		wp_enqueue_style(
			'sef-hero',
			SEF_THEME_URI . '/assets/css/hero.css',
			[ 'sef-main' ],
			filemtime( SEF_THEME_DIR . '/assets/css/hero.css' )
		);
	}

	// ── Single post CSS ──────────────────────────────────────────
	if ( is_singular() ) {
		wp_enqueue_style(
			'sef-single',
			SEF_THEME_URI . '/assets/css/single.css',
			[ 'sef-main' ],
			filemtime( SEF_THEME_DIR . '/assets/css/single.css' )
		);
	}

	// ── Dark mode ────────────────────────────────────────────────
	wp_enqueue_style(
		'sef-dark-mode',
		SEF_THEME_URI . '/assets/css/dark-mode.css',
		[ 'sef-main' ],
		filemtime( SEF_THEME_DIR . '/assets/css/dark-mode.css' )
	);

	// ── Islamic Elements ─────────────────────────────────────────
	wp_enqueue_style(
		'sef-islamic',
		SEF_THEME_URI . '/assets/css/islamic-elements.css',
		[ 'sef-main' ],
		filemtime( SEF_THEME_DIR . '/assets/css/islamic-elements.css' )
	);

	// ── Comments ─────────────────────────────────────────────────
	if ( is_singular() && comments_open() ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// ── Core JS ──────────────────────────────────────────────────
	wp_enqueue_script(
		'sef-main',
		SEF_THEME_URI . '/assets/js/main.js',
		[],
		filemtime( SEF_THEME_DIR . '/assets/js/main.js' ),
		true
	);
	wp_script_add_data( 'sef-main', 'defer', true );

	// ── Hero Slider ──────────────────────────────────────────────
	if ( is_front_page() ) {
		wp_enqueue_script(
			'sef-hero-slider',
			SEF_THEME_URI . '/assets/js/hero-slider.js',
			[ 'sef-main' ],
			filemtime( SEF_THEME_DIR . '/assets/js/hero-slider.js' ),
			true
		);
		wp_script_add_data( 'sef-hero-slider', 'defer', true );
	}

	// ── AJAX Search ──────────────────────────────────────────────
	wp_enqueue_script(
		'sef-ajax-search',
		SEF_THEME_URI . '/assets/js/ajax-search.js',
		[ 'sef-main' ],
		filemtime( SEF_THEME_DIR . '/assets/js/ajax-search.js' ),
		true
	);
	wp_script_add_data( 'sef-ajax-search', 'defer', true );

	// ── Single post scripts ───────────────────────────────────────
	if ( is_singular() ) {
		$single_scripts = [
			'sef-reading-progress' => 'reading-progress.js',
			'sef-toc'              => 'toc.js',
			'sef-share'            => 'share.js',
			'sef-font-size'        => 'font-size.js',
		];
		foreach ( $single_scripts as $handle => $file ) {
			wp_enqueue_script(
				$handle,
				SEF_THEME_URI . '/assets/js/' . $file,
				[ 'sef-main' ],
				filemtime( SEF_THEME_DIR . '/assets/js/' . $file ),
				true
			);
			wp_script_add_data( $handle, 'defer', true );
		}
	}

	// ── Lazy Load enhancement ────────────────────────────────────
	wp_enqueue_script(
		'sef-lazy-load',
		SEF_THEME_URI . '/assets/js/lazy-load.js',
		[],
		filemtime( SEF_THEME_DIR . '/assets/js/lazy-load.js' ),
		true
	);
	wp_script_add_data( 'sef-lazy-load', 'defer', true );

	// ── Pass PHP data to JS ───────────────────────────────────────
	wp_localize_script( 'sef-main', 'SEF', [
		'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
		'nonce'     => wp_create_nonce( 'sef_nonce' ),
		'homeUrl'   => home_url( '/' ),
		'themeUrl'  => SEF_THEME_URI,
		'whatsapp'  => get_theme_mod( 'sef_whatsapp_number', '' ),
		'isRTL'     => is_rtl(),
		'postId'    => get_the_ID(),
		'strings'   => [
			'searching'    => __( 'تلاش ہو رہی ہے...', SEF_TEXT_DOMAIN ),
			'noResults'    => __( 'کوئی نتیجہ نہیں ملا', SEF_TEXT_DOMAIN ),
			'copied'       => __( 'کاپی ہو گیا!', SEF_TEXT_DOMAIN ),
			'subscribe'    => __( 'شکریہ! آپ سبسکرائب ہو گئے۔', SEF_TEXT_DOMAIN ),
			'errorMsg'     => __( 'کچھ غلط ہو گیا۔ دوبارہ کوشش کریں۔', SEF_TEXT_DOMAIN ),
			'sending'      => __( 'بھیج رہے ہیں...', SEF_TEXT_DOMAIN ),
			'sent'         => __( 'پیغام بھیج دیا گیا۔', SEF_TEXT_DOMAIN ),
		],
	] );
}
add_action( 'wp_enqueue_scripts', 'sef_enqueue_assets' );

// ── Admin assets ─────────────────────────────────────────────
function sef_enqueue_admin_assets( $hook ) {
	wp_enqueue_style(
		'sef-admin',
		SEF_THEME_URI . '/assets/css/admin.css',
		[],
		SEF_VERSION
	);

	// Only on post edit screens
	$post_screens = [ 'post.php', 'post-new.php' ];
	if ( in_array( $hook, $post_screens, true ) ) {
		wp_enqueue_media();
		wp_enqueue_script(
			'sef-admin',
			SEF_THEME_URI . '/assets/js/admin.js',
			[ 'jquery' ],
			SEF_VERSION,
			true
		);
	}
}
add_action( 'admin_enqueue_scripts', 'sef_enqueue_admin_assets' );

// ── Preconnect & font preload hints ──────────────────────────
add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}, 1 );

// ── PWA manifest link ────────────────────────────────────────
add_action( 'wp_head', function () {
	echo '<link rel="manifest" href="' . esc_url( SEF_THEME_URI . '/manifest.json' ) . '">' . "\n";
	$pwa_color = get_theme_mod( 'sef_pwa_theme_color', '#0d4f3c' );
	echo '<meta name="theme-color" content="' . esc_attr( $pwa_color ) . '">' . "\n";
}, 5 );

// ── Defer attribute helper (WP < 6.3 fallback) ───────────────
function sef_script_add_defer( $tag, $handle, $src ) {
	$deferred = [
		'sef-main',
		'sef-hero-slider',
		'sef-ajax-search',
		'sef-reading-progress',
		'sef-toc',
		'sef-share',
		'sef-font-size',
		'sef-lazy-load',
	];
	if ( in_array( $handle, $deferred, true ) ) {
		if ( strpos( $tag, ' defer' ) === false ) {
			$tag = str_replace( ' src=', ' defer src=', $tag );
		}
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'sef_script_add_defer', 10, 3 );
