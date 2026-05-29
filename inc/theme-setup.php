<?php
/**
 * Theme Setup — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */

defined( 'ABSPATH' ) || exit;

// ============================================================
// Theme Supports & Setup
// ============================================================
function sef_theme_setup() {
	// Translations
	load_theme_textdomain( SEF_TEXT_DOMAIN, SEF_THEME_DIR . '/languages' );

	// Content width
	$GLOBALS['content_width'] = 1280;

	// Theme supports
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	] );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'custom-logo', [
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	] );
	add_theme_support( 'custom-background', [
		'default-color' => 'f8f4ef',
	] );
	add_theme_support( 'post-formats', [
		'gallery',
		'video',
		'audio',
		'quote',
		'link',
	] );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'dark-editor-style' );

	// Image sizes
	add_image_size( 'sef-hero',        1920, 900, true );
	add_image_size( 'sef-featured',    800,  500, true );
	add_image_size( 'sef-card',        600,  400, true );
	add_image_size( 'sef-card-sm',     400,  280, true );
	add_image_size( 'sef-square',      400,  400, true );
	add_image_size( 'sef-thumbnail',   200,  140, true );
	add_image_size( 'sef-avatar',      100,  100, true );
	add_image_size( 'sef-category',    800,  400, true );
	add_image_size( 'sef-banner',      1440, 500, true );

	// Navigation menus
	register_nav_menus( [
		'primary'      => __( 'Primary Navigation / مرکزی مینو', SEF_TEXT_DOMAIN ),
		'mobile'       => __( 'Mobile Menu / موبائل مینو', SEF_TEXT_DOMAIN ),
		'footer-col-1' => __( 'Footer Column 1', SEF_TEXT_DOMAIN ),
		'footer-col-2' => __( 'Footer Column 2', SEF_TEXT_DOMAIN ),
		'footer-col-3' => __( 'Footer Column 3', SEF_TEXT_DOMAIN ),
		'category-bar' => __( 'Category Navigation Bar', SEF_TEXT_DOMAIN ),
	] );
}
add_action( 'after_setup_theme', 'sef_theme_setup' );

// ============================================================
// Custom Walker for RTL Navigation
// ============================================================
class SEF_Nav_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="sub-menu" role="menu">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item       = $data_object;
		$classes    = empty( $item->classes ) ? [] : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$class_str  = implode( ' ', array_map( 'esc_attr', $classes ) );

		$output .= '<li class="' . esc_attr( $class_str ) . '" role="none">';

		$atts = [
			'href'   => ! empty( $item->url ) ? $item->url : '#',
			'class'  => 'menu-link' . ( $has_children ? ' has-children' : '' ),
			'role'   => 'menuitem',
		];

		if ( ! empty( $item->target ) ) {
			$atts['target'] = esc_attr( $item->target );
		}
		if ( ! empty( $item->xfn ) ) {
			$atts['rel'] = esc_attr( $item->xfn );
		}
		if ( $has_children ) {
			$atts['aria-haspopup'] = 'true';
			$atts['aria-expanded'] = 'false';
		}

		$attr_str = '';
		foreach ( $atts as $attr => $val ) {
			$attr_str .= ' ' . esc_attr( $attr ) . '="' . esc_attr( $val ) . '"';
		}

		$title  = apply_filters( 'the_title', $item->title, $item->ID );
		$output .= '<a' . $attr_str . '>' . esc_html( $title );
		if ( $has_children && 0 === $depth ) {
			$output .= '<span class="dropdown-arrow" aria-hidden="true">&#x25BE;</span>';
		}
		$output .= '</a>';
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

// ============================================================
// Custom Image Sizes in Media Library
// ============================================================
function sef_custom_image_sizes( $sizes ) {
	return array_merge( $sizes, [
		'sef-hero'      => __( 'SEF Hero (1920×900)', SEF_TEXT_DOMAIN ),
		'sef-featured'  => __( 'SEF Featured (800×500)', SEF_TEXT_DOMAIN ),
		'sef-card'      => __( 'SEF Card (600×400)', SEF_TEXT_DOMAIN ),
		'sef-card-sm'   => __( 'SEF Card Small (400×280)', SEF_TEXT_DOMAIN ),
		'sef-category'  => __( 'SEF Category Banner (800×400)', SEF_TEXT_DOMAIN ),
	] );
}
add_filter( 'image_size_names_choose', 'sef_custom_image_sizes' );

// ============================================================
// RTL language on <html> tag
// ============================================================
function sef_html_lang_attributes( $attr ) {
	$attr .= ' dir="rtl"';
	return $attr;
}
add_filter( 'language_attributes', 'sef_html_lang_attributes' );

// ============================================================
// Editor Styles
// ============================================================
function sef_add_editor_styles() {
	add_editor_style( [
		'https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;600;700&family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;600;700&family=IBM+Plex+Sans+Arabic:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;500;600&display=swap',
		'assets/css/admin.css',
	] );
}
add_action( 'after_setup_theme', 'sef_add_editor_styles' );

// ============================================================
// Customizer CSS Output in <head>
// ============================================================
function sef_customizer_css_output() {
	$primary    = get_theme_mod( 'sef_color_primary',    '#0d4f3c' );
	$accent     = get_theme_mod( 'sef_color_accent',     '#c9a84c' );
	$bg         = get_theme_mod( 'sef_color_background', '#ffffff' );
	$text_color = get_theme_mod( 'sef_color_text',       '#2c2c2c' );
	$header_bg  = get_theme_mod( 'sef_header_bg',        '#ffffff' );
	$footer_bg  = get_theme_mod( 'sef_footer_bg',        '#0a0a0a' );
	$font_size  = get_theme_mod( 'sef_body_font_size',   16 );
	$custom_css = get_theme_mod( 'sef_custom_css',       '' );

	?>
	<style id="sef-customizer-css">
		:root {
			--color-primary: <?php echo esc_attr( $primary ); ?>;
			--color-primary-light: <?php echo esc_attr( sef_lighten_color( $primary, 20 ) ); ?>;
			--color-accent: <?php echo esc_attr( $accent ); ?>;
			--color-surface: <?php echo esc_attr( $bg ); ?>;
			--color-text: <?php echo esc_attr( $text_color ); ?>;
			--font-size-base: <?php echo (int) $font_size; ?>px;
		}
		.site-header { background-color: <?php echo esc_attr( $header_bg ); ?>; }
		.site-footer { background-color: <?php echo esc_attr( $footer_bg ); ?>; }
		<?php if ( $custom_css ) : ?>
		<?php echo wp_strip_all_tags( $custom_css ); ?>
		<?php endif; ?>
	</style>
	<?php
}
add_action( 'wp_head', 'sef_customizer_css_output', 20 );

// Helper to lighten a hex color
function sef_lighten_color( $hex, $percent ) {
	$hex = ltrim( $hex, '#' );
	if ( strlen( $hex ) === 3 ) {
		$hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
	}
	$r = min( 255, (int) hexdec( substr( $hex, 0, 2 ) ) + round( $percent * 2.55 ) );
	$g = min( 255, (int) hexdec( substr( $hex, 2, 2 ) ) + round( $percent * 2.55 ) );
	$b = min( 255, (int) hexdec( substr( $hex, 4, 2 ) ) + round( $percent * 2.55 ) );
	return sprintf( '#%02x%02x%02x', $r, $g, $b );
}

// ============================================================
// Custom Head Code (analytics, pixels, etc.)
// ============================================================
function sef_custom_head_code() {
	$code = get_theme_mod( 'sef_custom_head_code', '' );
	if ( $code ) {
		echo $code; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped — admin-only setting
	}
}
add_action( 'wp_head', 'sef_custom_head_code', 99 );
