<?php
/**
 * AJAX Handlers — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */

defined( 'ABSPATH' ) || exit;

// ============================================================
// Live Search
// ============================================================
function sef_live_search() {
	check_ajax_referer( 'sef_nonce', 'nonce' );

	$query = sanitize_text_field( wp_unslash( $_POST['query'] ?? '' ) );
	if ( strlen( $query ) < 2 ) {
		wp_send_json_error( [ 'message' => __( 'Query too short', SEF_TEXT_DOMAIN ) ] );
	}

	$post_types = [ 'post', 'fatwa', 'qna', 'audio_lecture' ];

	$args = [
		'post_type'      => $post_types,
		'posts_per_page' => 8,
		's'              => $query,
		'post_status'    => 'publish',
		'no_found_rows'  => true,
		'fields'         => 'ids',
	];

	// FUTURE: apply_filters( 'sef_search_results', $results, $query ) for AI search
	$search = new WP_Query( $args );
	$results = [];

	if ( $search->have_posts() ) {
		$post_type_labels = [
			'post'          => __( 'مضمون', SEF_TEXT_DOMAIN ),
			'fatwa'         => __( 'فتویٰ', SEF_TEXT_DOMAIN ),
			'qna'           => __( 'سوال و جواب', SEF_TEXT_DOMAIN ),
			'audio_lecture' => __( 'آڈیو لیکچر', SEF_TEXT_DOMAIN ),
		];

		foreach ( $search->posts as $post_id ) {
			$thumbnail = get_the_post_thumbnail_url( $post_id, 'thumbnail' );
			if ( ! $thumbnail ) {
				$thumbnail = SEF_THEME_URI . '/assets/images/placeholder.webp';
			}
			$results[] = [
				'id'         => $post_id,
				'title'      => get_the_title( $post_id ),
				'url'        => get_permalink( $post_id ),
				'thumbnail'  => esc_url( $thumbnail ),
				'type'       => esc_html( $post_type_labels[ get_post_type( $post_id ) ] ?? '' ),
				'date'       => get_the_date( 'd M Y', $post_id ),
				'excerpt'    => wp_trim_words( get_the_excerpt( $post_id ), 10, '…' ),
			];
		}
	}

	wp_send_json_success( $results );
}
add_action( 'wp_ajax_sef_live_search',        'sef_live_search' );
add_action( 'wp_ajax_nopriv_sef_live_search', 'sef_live_search' );

// ============================================================
// Post View Counter (AJAX increment)
// ============================================================
function sef_ajax_increment_views() {
	check_ajax_referer( 'sef_nonce', 'nonce' );

	$post_id = absint( $_POST['post_id'] ?? 0 );
	if ( ! $post_id ) {
		wp_send_json_error();
	}

	// Rate limit: check if same session already counted
	$session_key = 'sef_viewed_' . $post_id;
	if ( isset( $_COOKIE[ $session_key ] ) ) {
		wp_send_json_success( [ 'views' => sef_get_post_views( $post_id ) ] );
	}

	sef_increment_post_views( $post_id );

	// Set cookie for 24h to prevent repeated counting
	setcookie( $session_key, '1', time() + DAY_IN_SECONDS, '/', '', is_ssl(), true );

	wp_send_json_success( [ 'views' => sef_get_post_views( $post_id ) ] );
}
add_action( 'wp_ajax_sef_increment_views',        'sef_ajax_increment_views' );
add_action( 'wp_ajax_nopriv_sef_increment_views', 'sef_ajax_increment_views' );

// ============================================================
// Newsletter Subscription
// ============================================================
function sef_newsletter_subscribe() {
	check_ajax_referer( 'sef_newsletter_nonce', 'nonce' );

	// Honeypot check
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_error( [ 'message' => 'Bot detected.' ] );
	}

	$name  = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

	if ( ! $name ) {
		wp_send_json_error( [ 'message' => __( 'نام درج کریں', SEF_TEXT_DOMAIN ) ] );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( [ 'message' => __( 'درست ای میل درج کریں', SEF_TEXT_DOMAIN ) ] );
	}

	global $wpdb;
	$table = $wpdb->prefix . 'sef_subscribers';

	// Check duplicate
	$existing = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( $existing ) {
		wp_send_json_error( [ 'message' => __( 'آپ پہلے سے سبسکرائب ہیں', SEF_TEXT_DOMAIN ) ] );
	}

	$inserted = $wpdb->insert(
		$table,
		[
			'name'          => $name,
			'email'         => $email,
			'subscribed_at' => current_time( 'mysql' ),
			'status'        => 'active',
		],
		[ '%s', '%s', '%s', '%s' ]
	);

	if ( $inserted ) {
		// Send welcome email
		$admin_email = get_option( 'admin_email' );
		wp_mail(
			$email,
			__( 'صوت الفکر — خوش آمدید', SEF_TEXT_DOMAIN ),
			sprintf(
				__( "السلام علیکم %s!\n\nآپ نے صوت الفکر کا نیوزلیٹر سبسکرائب کر لیا ہے۔\nاب آپ کو ہفتہ وار اسلامی مضامین اپنے ای میل پر ملیں گے۔\n\nجزاک اللہ خیرا", SEF_TEXT_DOMAIN ),
				$name
			),
			[ 'From: صوت الفکر <' . $admin_email . '>' ]
		);

		wp_send_json_success( [ 'message' => __( 'شکریہ! آپ سبسکرائب ہو گئے۔', SEF_TEXT_DOMAIN ) ] );
	} else {
		wp_send_json_error( [ 'message' => __( 'کچھ غلط ہو گیا۔ دوبارہ کوشش کریں۔', SEF_TEXT_DOMAIN ) ] );
	}
}
add_action( 'wp_ajax_sef_newsletter_subscribe',        'sef_newsletter_subscribe' );
add_action( 'wp_ajax_nopriv_sef_newsletter_subscribe', 'sef_newsletter_subscribe' );

// ============================================================
// Contact Form Submission
// ============================================================
function sef_contact_form_submit() {
	check_ajax_referer( 'sef_contact_nonce', 'nonce' );

	// Honeypot
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_error( [ 'message' => 'Bot detected.' ] );
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( ! $name || ! $email || ! $subject || ! $message ) {
		wp_send_json_error( [ 'message' => __( 'تمام خانے پُر کریں', SEF_TEXT_DOMAIN ) ] );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( [ 'message' => __( 'درست ای میل درج کریں', SEF_TEXT_DOMAIN ) ] );
	}

	global $wpdb;
	$wpdb->insert(
		$wpdb->prefix . 'sef_messages',
		[
			'name'         => $name,
			'email'        => $email,
			'subject'      => $subject,
			'message'      => $message,
			'submitted_at' => current_time( 'mysql' ),
			'is_read'      => 0,
		],
		[ '%s', '%s', '%s', '%s', '%s', '%d' ]
	);

	$admin_email = get_theme_mod( 'sef_contact_email', get_option( 'admin_email' ) );
	$mail_body   = sprintf(
		"نام: %s\nای میل: %s\nموضوع: %s\n\n%s",
		$name, $email, $subject, $message
	);
	wp_mail( $admin_email, 'صوت الفکر — نیا پیغام: ' . $subject, $mail_body, [ 'Reply-To: ' . $email ] );

	wp_send_json_success( [ 'message' => __( 'پیغام بھیج دیا گیا۔ جزاک اللہ خیرا!', SEF_TEXT_DOMAIN ) ] );
}
add_action( 'wp_ajax_sef_contact_form',        'sef_contact_form_submit' );
add_action( 'wp_ajax_nopriv_sef_contact_form', 'sef_contact_form_submit' );

// ============================================================
// Course Interest Registration
// ============================================================
function sef_course_interest_register() {
	check_ajax_referer( 'sef_course_nonce', 'nonce' );

	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_error();
	}

	$name  = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

	if ( ! $name || ! is_email( $email ) ) {
		wp_send_json_error( [ 'message' => __( 'نام اور ای میل درج کریں', SEF_TEXT_DOMAIN ) ] );
	}

	global $wpdb;
	$existing = $wpdb->get_var( $wpdb->prepare(
		"SELECT id FROM {$wpdb->prefix}sef_course_interest WHERE email = %s",
		$email
	) );

	if ( $existing ) {
		wp_send_json_error( [ 'message' => __( 'یہ ای میل پہلے سے رجسٹر ہے', SEF_TEXT_DOMAIN ) ] );
	}

	$wpdb->insert(
		$wpdb->prefix . 'sef_course_interest',
		[
			'name'          => $name,
			'email'         => $email,
			'registered_at' => current_time( 'mysql' ),
		],
		[ '%s', '%s', '%s' ]
	);

	wp_send_json_success( [ 'message' => __( 'آپ کا شکریہ! جب کورسز شروع ہوں گے آپ کو اطلاع دی جائے گی۔', SEF_TEXT_DOMAIN ) ] );
}
add_action( 'wp_ajax_sef_course_interest',        'sef_course_interest_register' );
add_action( 'wp_ajax_nopriv_sef_course_interest', 'sef_course_interest_register' );
