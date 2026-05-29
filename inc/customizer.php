<?php
/**
 * WordPress Customizer — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */

defined( 'ABSPATH' ) || exit;

function sef_customize_register( WP_Customize_Manager $wp_customize ) {

	// ============================================================
	// Panel 1: Site Identity (extends existing)
	// ============================================================
	$wp_customize->add_setting( 'sef_tagline_ar', [
		'default'           => 'علم کی روشنی، فکر کی آواز',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	] );
	$wp_customize->add_control( 'sef_tagline_ar', [
		'label'    => __( 'Site Tagline (Urdu/Arabic)', SEF_TEXT_DOMAIN ),
		'section'  => 'title_tagline',
		'type'     => 'text',
		'priority' => 15,
	] );

	// ============================================================
	// Panel 2: Colors
	// ============================================================
	$wp_customize->add_panel( 'sef_colors_panel', [
		'title'    => __( 'Colors / رنگ', SEF_TEXT_DOMAIN ),
		'priority' => 30,
	] );

	$wp_customize->add_section( 'sef_colors', [
		'title'    => __( 'Theme Colors', SEF_TEXT_DOMAIN ),
		'panel'    => 'sef_colors_panel',
	] );

	$color_settings = [
		'sef_color_primary'    => [ 'default' => '#0d4f3c', 'label' => __( 'Primary Color (Emerald)', SEF_TEXT_DOMAIN ) ],
		'sef_color_accent'     => [ 'default' => '#c9a84c', 'label' => __( 'Accent Color (Gold)', SEF_TEXT_DOMAIN ) ],
		'sef_color_background' => [ 'default' => '#ffffff', 'label' => __( 'Background Color', SEF_TEXT_DOMAIN ) ],
		'sef_color_text'       => [ 'default' => '#2c2c2c', 'label' => __( 'Text Color', SEF_TEXT_DOMAIN ) ],
		'sef_header_bg'        => [ 'default' => '#ffffff', 'label' => __( 'Header Background', SEF_TEXT_DOMAIN ) ],
		'sef_footer_bg'        => [ 'default' => '#0a0a0a', 'label' => __( 'Footer Background', SEF_TEXT_DOMAIN ) ],
	];

	foreach ( $color_settings as $id => $config ) {
		$wp_customize->add_setting( $id, [
			'default'           => $config['default'],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, [
			'label'   => $config['label'],
			'section' => 'sef_colors',
		] ) );
	}

	// ============================================================
	// Panel 3: Typography
	// ============================================================
	$wp_customize->add_panel( 'sef_typography_panel', [
		'title'    => __( 'Typography / خطاطی', SEF_TEXT_DOMAIN ),
		'priority' => 35,
	] );

	$wp_customize->add_section( 'sef_typography', [
		'title' => __( 'Typography Settings', SEF_TEXT_DOMAIN ),
		'panel' => 'sef_typography_panel',
	] );

	$wp_customize->add_setting( 'sef_default_language', [
		'default'           => 'ur',
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'sef_default_language', [
		'label'   => __( 'Default Site Language', SEF_TEXT_DOMAIN ),
		'section' => 'sef_typography',
		'type'    => 'select',
		'choices' => [
			'ur' => __( 'اردو (Urdu)', SEF_TEXT_DOMAIN ),
			'ar' => __( 'العربية (Arabic)', SEF_TEXT_DOMAIN ),
			'en' => __( 'English', SEF_TEXT_DOMAIN ),
		],
	] );

	$wp_customize->add_setting( 'sef_body_font_size', [
		'default'           => 16,
		'sanitize_callback' => 'absint',
	] );
	$wp_customize->add_control( 'sef_body_font_size', [
		'label'       => __( 'Body Font Size (px)', SEF_TEXT_DOMAIN ),
		'section'     => 'sef_typography',
		'type'        => 'range',
		'input_attrs' => [ 'min' => 14, 'max' => 22, 'step' => 1 ],
	] );

	// ============================================================
	// Panel 4: Homepage Sections
	// ============================================================
	$wp_customize->add_panel( 'sef_homepage_panel', [
		'title'    => __( 'Homepage Sections / صفحہ اول', SEF_TEXT_DOMAIN ),
		'priority' => 40,
	] );

	$wp_customize->add_section( 'sef_homepage_sections', [
		'title' => __( 'Section Visibility', SEF_TEXT_DOMAIN ),
		'panel' => 'sef_homepage_panel',
	] );

	$sections = [
		'sef_show_hero'            => __( 'Hero Slider', SEF_TEXT_DOMAIN ),
		'sef_show_featured'        => __( 'Featured Articles', SEF_TEXT_DOMAIN ),
		'sef_show_latest'          => __( 'Latest Posts Grid', SEF_TEXT_DOMAIN ),
		'sef_show_trending'        => __( 'Trending Topics', SEF_TEXT_DOMAIN ),
		'sef_show_most_viewed'     => __( 'Most Viewed Posts', SEF_TEXT_DOMAIN ),
		'sef_show_hadith'          => __( 'Daily Hadith', SEF_TEXT_DOMAIN ),
		'sef_show_ayah'            => __( 'Daily Quran Ayah', SEF_TEXT_DOMAIN ),
		'sef_show_categories'      => __( 'Featured Categories', SEF_TEXT_DOMAIN ),
		'sef_show_newsletter'      => __( 'Newsletter', SEF_TEXT_DOMAIN ),
		'sef_show_author_spotlight' => __( 'Author Spotlight', SEF_TEXT_DOMAIN ),
		'sef_show_quote_banner'    => __( 'Islamic Quote Banner', SEF_TEXT_DOMAIN ),
	];

	$priority = 10;
	foreach ( $sections as $id => $label ) {
		$wp_customize->add_setting( $id, [
			'default'           => true,
			'sanitize_callback' => [ 'SEF_Customizer_Sanitize', 'sanitize_checkbox' ],
		] );
		$wp_customize->add_control( $id, [
			'label'    => $label,
			'section'  => 'sef_homepage_sections',
			'type'     => 'checkbox',
			'priority' => $priority,
		] );
		$priority += 10;
	}

	// Section order priorities
	$wp_customize->add_section( 'sef_homepage_order', [
		'title' => __( 'Section Order', SEF_TEXT_DOMAIN ),
		'panel' => 'sef_homepage_panel',
	] );

	// ============================================================
	// Panel 5: Contact & Social
	// ============================================================
	$wp_customize->add_panel( 'sef_contact_panel', [
		'title'    => __( 'Contact & Social / رابطہ', SEF_TEXT_DOMAIN ),
		'priority' => 45,
	] );

	$wp_customize->add_section( 'sef_social', [
		'title' => __( 'Social Media Links', SEF_TEXT_DOMAIN ),
		'panel' => 'sef_contact_panel',
	] );

	$social_fields = [
		'sef_whatsapp_number'  => __( 'WhatsApp Number (with country code)', SEF_TEXT_DOMAIN ),
		'sef_telegram_link'    => __( 'Telegram Channel Link', SEF_TEXT_DOMAIN ),
		'sef_youtube_link'     => __( 'YouTube Channel Link', SEF_TEXT_DOMAIN ),
		'sef_facebook_link'    => __( 'Facebook Page Link', SEF_TEXT_DOMAIN ),
		'sef_twitter_link'     => __( 'Twitter/X Link', SEF_TEXT_DOMAIN ),
		'sef_instagram_link'   => __( 'Instagram Link', SEF_TEXT_DOMAIN ),
		'sef_contact_email'    => __( 'Contact Email Address', SEF_TEXT_DOMAIN ),
	];

	foreach ( $social_fields as $id => $label ) {
		$sanitize = ( 'sef_contact_email' === $id ) ? 'sanitize_email' : 'esc_url_raw';
		if ( 'sef_whatsapp_number' === $id ) {
			$sanitize = 'sanitize_text_field';
		}
		$wp_customize->add_setting( $id, [
			'default'           => '',
			'sanitize_callback' => $sanitize,
		] );
		$wp_customize->add_control( $id, [
			'label'   => $label,
			'section' => 'sef_social',
			'type'    => 'text',
		] );
	}

	// ============================================================
	// Panel 6: SEO & Analytics
	// ============================================================
	$wp_customize->add_panel( 'sef_seo_panel', [
		'title'    => __( 'SEO & Analytics', SEF_TEXT_DOMAIN ),
		'priority' => 50,
	] );

	$wp_customize->add_section( 'sef_seo', [
		'title' => __( 'SEO Settings', SEF_TEXT_DOMAIN ),
		'panel' => 'sef_seo_panel',
	] );

	$wp_customize->add_setting( 'sef_ga_id', [
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'sef_ga_id', [
		'label'       => __( 'Google Analytics ID (G-XXXXXXXX)', SEF_TEXT_DOMAIN ),
		'section'     => 'sef_seo',
		'type'        => 'text',
		'input_attrs' => [ 'placeholder' => 'G-XXXXXXXXXX' ],
	] );

	$wp_customize->add_setting( 'sef_gsc_meta', [
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'sef_gsc_meta', [
		'label'   => __( 'Google Search Console Verification Meta Content', SEF_TEXT_DOMAIN ),
		'section' => 'sef_seo',
		'type'    => 'text',
	] );

	$wp_customize->add_setting( 'sef_default_og_image', [
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	] );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'sef_default_og_image', [
		'label'   => __( 'Default OG Image (for posts without featured image)', SEF_TEXT_DOMAIN ),
		'section' => 'sef_seo',
	] ) );

	// ============================================================
	// Panel 7: Advertisement
	// ============================================================
	$wp_customize->add_panel( 'sef_ads_panel', [
		'title'    => __( 'Advertisement / اشتہارات', SEF_TEXT_DOMAIN ),
		'priority' => 55,
	] );

	$wp_customize->add_section( 'sef_ads', [
		'title' => __( 'Ad Settings', SEF_TEXT_DOMAIN ),
		'panel' => 'sef_ads_panel',
	] );

	$wp_customize->add_setting( 'sef_ads_enabled', [
		'default'           => false,
		'sanitize_callback' => [ 'SEF_Customizer_Sanitize', 'sanitize_checkbox' ],
	] );
	$wp_customize->add_control( 'sef_ads_enabled', [
		'label'   => __( 'Enable Ad Sections', SEF_TEXT_DOMAIN ),
		'section' => 'sef_ads',
		'type'    => 'checkbox',
	] );

	$ad_codes = [
		'sef_ad_header'    => __( 'Header Ad Code (HTML/Script)', SEF_TEXT_DOMAIN ),
		'sef_ad_after_post' => __( 'After-Post Ad Code', SEF_TEXT_DOMAIN ),
		'sef_ad_sidebar'   => __( 'Sidebar Ad Code', SEF_TEXT_DOMAIN ),
	];

	foreach ( $ad_codes as $id => $label ) {
		$wp_customize->add_setting( $id, [
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
		] );
		$wp_customize->add_control( $id, [
			'label'   => $label,
			'section' => 'sef_ads',
			'type'    => 'textarea',
		] );
	}

	// ============================================================
	// Panel 8: Advanced
	// ============================================================
	$wp_customize->add_panel( 'sef_advanced_panel', [
		'title'    => __( 'Advanced Settings', SEF_TEXT_DOMAIN ),
		'priority' => 60,
	] );

	$wp_customize->add_section( 'sef_advanced', [
		'title' => __( 'Advanced Options', SEF_TEXT_DOMAIN ),
		'panel' => 'sef_advanced_panel',
	] );

	// WhatsApp sticky button
	$wp_customize->add_setting( 'sef_whatsapp_sticky', [
		'default'           => true,
		'sanitize_callback' => [ 'SEF_Customizer_Sanitize', 'sanitize_checkbox' ],
	] );
	$wp_customize->add_control( 'sef_whatsapp_sticky', [
		'label'   => __( 'Enable WhatsApp Sticky Button', SEF_TEXT_DOMAIN ),
		'section' => 'sef_advanced',
		'type'    => 'checkbox',
	] );

	$wp_customize->add_setting( 'sef_whatsapp_button_text', [
		'default'           => 'گروپ جوائن کریں',
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'sef_whatsapp_button_text', [
		'label'   => __( 'WhatsApp Button Text', SEF_TEXT_DOMAIN ),
		'section' => 'sef_advanced',
		'type'    => 'text',
	] );

	// Topbar
	$wp_customize->add_setting( 'sef_show_topbar', [
		'default'           => true,
		'sanitize_callback' => [ 'SEF_Customizer_Sanitize', 'sanitize_checkbox' ],
	] );
	$wp_customize->add_control( 'sef_show_topbar', [
		'label'   => __( 'Show Top Bar (Date & Social Icons)', SEF_TEXT_DOMAIN ),
		'section' => 'sef_advanced',
		'type'    => 'checkbox',
	] );

	// Category bar
	$wp_customize->add_setting( 'sef_show_category_bar', [
		'default'           => true,
		'sanitize_callback' => [ 'SEF_Customizer_Sanitize', 'sanitize_checkbox' ],
	] );
	$wp_customize->add_control( 'sef_show_category_bar', [
		'label'   => __( 'Show Category Navigation Bar', SEF_TEXT_DOMAIN ),
		'section' => 'sef_advanced',
		'type'    => 'checkbox',
	] );

	// PWA
	$wp_customize->add_setting( 'sef_pwa_name', [
		'default'           => 'صوت الفکر',
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'sef_pwa_name', [
		'label'   => __( 'PWA App Name', SEF_TEXT_DOMAIN ),
		'section' => 'sef_advanced',
		'type'    => 'text',
	] );

	$wp_customize->add_setting( 'sef_pwa_theme_color', [
		'default'           => '#0d4f3c',
		'sanitize_callback' => 'sanitize_hex_color',
	] );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sef_pwa_theme_color', [
		'label'   => __( 'PWA Theme Color', SEF_TEXT_DOMAIN ),
		'section' => 'sef_advanced',
	] ) );

	// Custom CSS
	$wp_customize->add_setting( 'sef_custom_css', [
		'default'           => '',
		'sanitize_callback' => 'wp_strip_all_tags',
	] );
	$wp_customize->add_control( 'sef_custom_css', [
		'label'   => __( 'Custom CSS', SEF_TEXT_DOMAIN ),
		'section' => 'sef_advanced',
		'type'    => 'textarea',
	] );

	// Custom head code
	$wp_customize->add_setting( 'sef_custom_head_code', [
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
	] );
	$wp_customize->add_control( 'sef_custom_head_code', [
		'label'       => __( 'Custom <head> Code (Analytics, Pixels, etc.)', SEF_TEXT_DOMAIN ),
		'section'     => 'sef_advanced',
		'type'        => 'textarea',
		'description' => __( 'Paste scripts, meta tags, or pixels here.', SEF_TEXT_DOMAIN ),
	] );

	// Map embed
	$wp_customize->add_setting( 'sef_map_embed', [
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
	] );
	$wp_customize->add_control( 'sef_map_embed', [
		'label'   => __( 'Google Maps Embed Code (for Contact page)', SEF_TEXT_DOMAIN ),
		'section' => 'sef_advanced',
		'type'    => 'textarea',
	] );
}
add_action( 'customize_register', 'sef_customize_register' );

// ============================================================
// Sanitization Helper Class
// ============================================================
class SEF_Customizer_Sanitize {
	public static function sanitize_checkbox( $checked ) {
		return ( isset( $checked ) && true === $checked ) ? true : false;
	}
}

// ============================================================
// Customizer Preview Live JS
// ============================================================
function sef_customize_preview_js() {
	wp_enqueue_script(
		'sef-customizer-preview',
		SEF_THEME_URI . '/assets/js/admin.js',
		[ 'customize-preview' ],
		SEF_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'sef_customize_preview_js' );

// ============================================================
// Google Analytics Output
// ============================================================
function sef_output_google_analytics() {
	$ga_id = get_theme_mod( 'sef_ga_id', '' );
	if ( ! $ga_id ) return;
	if ( current_user_can( 'manage_options' ) ) return; // don't track admins
	?>
	<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga_id ); ?>"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', '<?php echo esc_js( $ga_id ); ?>');
	</script>
	<?php
}
add_action( 'wp_head', 'sef_output_google_analytics', 50 );
