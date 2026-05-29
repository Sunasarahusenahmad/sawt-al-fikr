<?php
/**
 * Sawt Al Fikr — Master Functions File
 *
 * @package SawtAlFikr
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

// ============================================================
// Constants
// ============================================================
define( 'SEF_VERSION',    '1.0.0' );
define( 'SEF_THEME_DIR',  get_template_directory() );
define( 'SEF_THEME_URI',  get_template_directory_uri() );
define( 'SEF_TEXT_DOMAIN', 'sawt-al-fikr' );

// ============================================================
// Load Include Files
// ============================================================
$sef_includes = [
	'/inc/theme-setup.php',
	'/inc/helpers.php',
	'/inc/custom-post-types.php',
	'/inc/custom-taxonomies.php',
	'/inc/widgets.php',
	'/inc/meta-boxes.php',
	'/inc/customizer.php',
	'/inc/category-meta.php',
	'/inc/enqueue.php',
	'/inc/ajax-handlers.php',
	'/inc/seo.php',
	'/inc/security.php',
	'/inc/performance.php',
	'/inc/api-routes.php',
];

foreach ( $sef_includes as $file ) {
	$path = SEF_THEME_DIR . $file;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}

// ============================================================
// Database Tables — Create on Theme Activation
// ============================================================
function sef_create_database_tables() {
	global $wpdb;
	$charset_collate = $wpdb->get_charset_collate();

	$tables = [

		// Newsletter subscribers
		"CREATE TABLE IF NOT EXISTS {$wpdb->prefix}sef_subscribers (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			name varchar(100) NOT NULL,
			email varchar(200) NOT NULL,
			subscribed_at datetime DEFAULT CURRENT_TIMESTAMP,
			status enum('active','unsubscribed') DEFAULT 'active',
			PRIMARY KEY (id),
			UNIQUE KEY email (email)
		) $charset_collate;",

		// Contact form messages
		"CREATE TABLE IF NOT EXISTS {$wpdb->prefix}sef_messages (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			name varchar(100) NOT NULL,
			email varchar(200) NOT NULL,
			subject varchar(255) NOT NULL,
			message text NOT NULL,
			submitted_at datetime DEFAULT CURRENT_TIMESTAMP,
			is_read tinyint(1) DEFAULT 0,
			PRIMARY KEY (id)
		) $charset_collate;",

		// Course interest registrations
		"CREATE TABLE IF NOT EXISTS {$wpdb->prefix}sef_course_interest (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			name varchar(100) NOT NULL,
			email varchar(200) NOT NULL,
			registered_at datetime DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			UNIQUE KEY email (email)
		) $charset_collate;",
	];

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	foreach ( $tables as $sql ) {
		dbDelta( $sql );
	}

	update_option( 'sef_db_version', SEF_VERSION );
}
add_action( 'after_switch_theme', 'sef_create_database_tables' );

// ============================================================
// Admin Menu Pages
// ============================================================
function sef_register_admin_menus() {
	add_menu_page(
		__( 'صوت الفکر', SEF_TEXT_DOMAIN ),
		__( 'صوت الفکر', SEF_TEXT_DOMAIN ),
		'manage_options',
		'sef-dashboard',
		'sef_dashboard_page',
		'dashicons-book-alt',
		30
	);

	add_submenu_page(
		'sef-dashboard',
		__( 'Theme Settings', SEF_TEXT_DOMAIN ),
		__( 'Theme Settings', SEF_TEXT_DOMAIN ),
		'manage_options',
		'sef-theme-settings',
		'sef_theme_settings_page'
	);

	add_submenu_page(
		'sef-dashboard',
		__( 'Newsletter Subscribers', SEF_TEXT_DOMAIN ),
		__( 'Subscribers', SEF_TEXT_DOMAIN ),
		'manage_options',
		'sef-subscribers',
		'sef_subscribers_page'
	);

	add_submenu_page(
		'sef-dashboard',
		__( 'Contact Messages', SEF_TEXT_DOMAIN ),
		__( 'Messages', SEF_TEXT_DOMAIN ),
		'manage_options',
		'sef-messages',
		'sef_messages_page'
	);

	add_submenu_page(
		'sef-dashboard',
		__( 'Course Interest', SEF_TEXT_DOMAIN ),
		__( 'Course Interest', SEF_TEXT_DOMAIN ),
		'manage_options',
		'sef-course-interest',
		'sef_course_interest_page'
	);

	add_submenu_page(
		'sef-dashboard',
		__( 'Reset View Counters', SEF_TEXT_DOMAIN ),
		__( 'View Counters', SEF_TEXT_DOMAIN ),
		'manage_options',
		'sef-view-counter',
		'sef_view_counter_page'
	);
}
add_action( 'admin_menu', 'sef_register_admin_menus' );

// ============================================================
// Dashboard Page
// ============================================================
function sef_dashboard_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', SEF_TEXT_DOMAIN ) );
	}
	global $wpdb;
	$subscriber_count = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}sef_subscribers WHERE status = 'active'" );
	$message_count    = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}sef_messages WHERE is_read = 0" );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'صوت الفکر — Dashboard', SEF_TEXT_DOMAIN ); ?></h1>
		<div class="welcome-panel">
			<div class="welcome-panel-content">
				<h2><?php esc_html_e( 'خوش آمدید — Welcome', SEF_TEXT_DOMAIN ); ?></h2>
				<p><?php esc_html_e( 'Sawt Al Fikr v1.0.0 — Premium Islamic Publication Theme', SEF_TEXT_DOMAIN ); ?></p>
				<div style="display:flex;gap:20px;margin-top:20px;">
					<div class="postbox" style="padding:20px;min-width:200px;">
						<h3><?php esc_html_e( 'Active Subscribers', SEF_TEXT_DOMAIN ); ?></h3>
						<p style="font-size:2rem;font-weight:700;color:#0d4f3c;"><?php echo esc_html( (int) $subscriber_count ); ?></p>
					</div>
					<div class="postbox" style="padding:20px;min-width:200px;">
						<h3><?php esc_html_e( 'Unread Messages', SEF_TEXT_DOMAIN ); ?></h3>
						<p style="font-size:2rem;font-weight:700;color:#c9a84c;"><?php echo esc_html( (int) $message_count ); ?></p>
					</div>
				</div>
				<p style="margin-top:20px;">
					<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="button button-primary"><?php esc_html_e( 'Open Customizer', SEF_TEXT_DOMAIN ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=sef-subscribers' ) ); ?>" class="button"><?php esc_html_e( 'View Subscribers', SEF_TEXT_DOMAIN ); ?></a>
				</p>
			</div>
		</div>
	</div>
	<?php
}

// ============================================================
// Theme Settings Page (links to Customizer)
// ============================================================
function sef_theme_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', SEF_TEXT_DOMAIN ) );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Theme Settings', SEF_TEXT_DOMAIN ); ?></h1>
		<p><?php esc_html_e( 'All theme settings are managed via the WordPress Customizer.', SEF_TEXT_DOMAIN ); ?></p>
		<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="button button-primary button-hero">
			<?php esc_html_e( 'Open Theme Customizer', SEF_TEXT_DOMAIN ); ?>
		</a>
	</div>
	<?php
}

// ============================================================
// Subscribers Admin Page
// ============================================================
function sef_subscribers_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', SEF_TEXT_DOMAIN ) );
	}
	global $wpdb;

	// Handle export
	if ( isset( $_GET['action'] ) && 'export' === $_GET['action'] ) {
		check_admin_referer( 'sef_export_subscribers' );
		$rows = $wpdb->get_results( "SELECT name, email, subscribed_at, status FROM {$wpdb->prefix}sef_subscribers", ARRAY_A );
		header( 'Content-Type: text/csv; charset=UTF-8' );
		header( 'Content-Disposition: attachment; filename=subscribers.csv' );
		echo "\xEF\xBB\xBF"; // UTF-8 BOM
		echo "Name,Email,Date,Status\n";
		foreach ( $rows as $row ) {
			echo esc_html( $row['name'] ) . ',' . esc_html( $row['email'] ) . ',' . esc_html( $row['subscribed_at'] ) . ',' . esc_html( $row['status'] ) . "\n";
		}
		exit;
	}

	$per_page   = 20;
	$paged      = max( 1, isset( $_GET['paged'] ) ? (int) $_GET['paged'] : 1 );
	$offset     = ( $paged - 1 ) * $per_page;
	$total      = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}sef_subscribers" );
	$rows       = $wpdb->get_results( $wpdb->prepare(
		"SELECT * FROM {$wpdb->prefix}sef_subscribers ORDER BY subscribed_at DESC LIMIT %d OFFSET %d",
		$per_page, $offset
	) );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Newsletter Subscribers', SEF_TEXT_DOMAIN ); ?>
			<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=sef-subscribers&action=export' ), 'sef_export_subscribers' ) ); ?>" class="page-title-action"><?php esc_html_e( 'Export CSV', SEF_TEXT_DOMAIN ); ?></a>
		</h1>
		<p><?php printf( esc_html__( 'Total: %d subscribers', SEF_TEXT_DOMAIN ), $total ); ?></p>
		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Name', SEF_TEXT_DOMAIN ); ?></th>
					<th><?php esc_html_e( 'Email', SEF_TEXT_DOMAIN ); ?></th>
					<th><?php esc_html_e( 'Date', SEF_TEXT_DOMAIN ); ?></th>
					<th><?php esc_html_e( 'Status', SEF_TEXT_DOMAIN ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( $rows ) : foreach ( $rows as $row ) : ?>
				<tr>
					<td><?php echo esc_html( $row->name ); ?></td>
					<td><?php echo esc_html( $row->email ); ?></td>
					<td><?php echo esc_html( $row->subscribed_at ); ?></td>
					<td><?php echo esc_html( $row->status ); ?></td>
				</tr>
				<?php endforeach; else : ?>
				<tr><td colspan="4"><?php esc_html_e( 'No subscribers yet.', SEF_TEXT_DOMAIN ); ?></td></tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

// ============================================================
// Messages Admin Page
// ============================================================
function sef_messages_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', SEF_TEXT_DOMAIN ) );
	}
	global $wpdb;

	// Mark as read
	if ( isset( $_GET['mark_read'] ) && isset( $_GET['_wpnonce'] ) ) {
		if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'sef_mark_read_' . (int) $_GET['mark_read'] ) ) {
			$wpdb->update(
				$wpdb->prefix . 'sef_messages',
				[ 'is_read' => 1 ],
				[ 'id' => (int) $_GET['mark_read'] ],
				[ '%d' ],
				[ '%d' ]
			);
		}
	}

	$rows = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}sef_messages ORDER BY submitted_at DESC LIMIT 50" );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Contact Messages', SEF_TEXT_DOMAIN ); ?></h1>
		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Name', SEF_TEXT_DOMAIN ); ?></th>
					<th><?php esc_html_e( 'Email', SEF_TEXT_DOMAIN ); ?></th>
					<th><?php esc_html_e( 'Subject', SEF_TEXT_DOMAIN ); ?></th>
					<th><?php esc_html_e( 'Message', SEF_TEXT_DOMAIN ); ?></th>
					<th><?php esc_html_e( 'Date', SEF_TEXT_DOMAIN ); ?></th>
					<th><?php esc_html_e( 'Status', SEF_TEXT_DOMAIN ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( $rows ) : foreach ( $rows as $row ) : ?>
				<tr style="<?php echo $row->is_read ? '' : 'font-weight:bold;'; ?>">
					<td><?php echo esc_html( $row->name ); ?></td>
					<td><?php echo esc_html( $row->email ); ?></td>
					<td><?php echo esc_html( $row->subject ); ?></td>
					<td><?php echo esc_html( wp_trim_words( $row->message, 15 ) ); ?></td>
					<td><?php echo esc_html( $row->submitted_at ); ?></td>
					<td>
						<?php if ( ! $row->is_read ) : ?>
							<a href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'mark_read', $row->id ), 'sef_mark_read_' . $row->id ) ); ?>"><?php esc_html_e( 'Mark Read', SEF_TEXT_DOMAIN ); ?></a>
						<?php else : ?>
							<?php esc_html_e( 'Read', SEF_TEXT_DOMAIN ); ?>
						<?php endif; ?>
					</td>
				</tr>
				<?php endforeach; else : ?>
				<tr><td colspan="6"><?php esc_html_e( 'No messages yet.', SEF_TEXT_DOMAIN ); ?></td></tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

// ============================================================
// Course Interest Admin Page
// ============================================================
function sef_course_interest_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', SEF_TEXT_DOMAIN ) );
	}
	global $wpdb;
	$rows = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}sef_course_interest ORDER BY registered_at DESC" );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Course Interest Registrations', SEF_TEXT_DOMAIN ); ?></h1>
		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Name', SEF_TEXT_DOMAIN ); ?></th>
					<th><?php esc_html_e( 'Email', SEF_TEXT_DOMAIN ); ?></th>
					<th><?php esc_html_e( 'Date', SEF_TEXT_DOMAIN ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( $rows ) : foreach ( $rows as $row ) : ?>
				<tr>
					<td><?php echo esc_html( $row->name ); ?></td>
					<td><?php echo esc_html( $row->email ); ?></td>
					<td><?php echo esc_html( $row->registered_at ); ?></td>
				</tr>
				<?php endforeach; else : ?>
				<tr><td colspan="3"><?php esc_html_e( 'No registrations yet.', SEF_TEXT_DOMAIN ); ?></td></tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

// ============================================================
// View Counter Reset Page
// ============================================================
function sef_view_counter_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', SEF_TEXT_DOMAIN ) );
	}

	if ( isset( $_POST['sef_reset_views'] ) && check_admin_referer( 'sef_reset_all_views' ) ) {
		$args = [
			'post_type'      => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		];
		$post_ids = get_posts( $args );
		foreach ( $post_ids as $post_id ) {
			delete_post_meta( $post_id, '_post_views_count' );
		}
		echo '<div class="notice notice-success"><p>' . esc_html__( 'All view counters reset.', SEF_TEXT_DOMAIN ) . '</p></div>';
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Reset View Counters', SEF_TEXT_DOMAIN ); ?></h1>
		<p><?php esc_html_e( 'This will reset the post view count for ALL posts to zero.', SEF_TEXT_DOMAIN ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'sef_reset_all_views' ); ?>
			<input type="submit" name="sef_reset_views" class="button button-primary" value="<?php esc_attr_e( 'Reset All Views', SEF_TEXT_DOMAIN ); ?>"
				onclick="return confirm('<?php esc_attr_e( 'Are you sure? This cannot be undone.', SEF_TEXT_DOMAIN ); ?>');">
		</form>
	</div>
	<?php
}

// ============================================================
// Admin Notice for Authors (Content Formatting Guide)
// ============================================================
function sef_admin_content_notice() {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, [ 'post', 'fatwa', 'qna', 'audio_lecture' ], true ) ) {
		return;
	}
	?>
	<div class="notice notice-info is-dismissible sef-content-guide">
		<p><strong><?php esc_html_e( 'Sawt Al Fikr — Content Formatting Guide:', SEF_TEXT_DOMAIN ); ?></strong></p>
		<ul style="list-style:disc;padding-right:20px;">
			<li><code>.quran-verse-box</code> — <?php esc_html_e( 'Styled Arabic verse card with gold border', SEF_TEXT_DOMAIN ); ?></li>
			<li><code>.hadith-box</code> — <?php esc_html_e( 'Styled hadith box with source citation', SEF_TEXT_DOMAIN ); ?></li>
			<li><code>.important-note</code> — <?php esc_html_e( 'Amber-highlighted note box', SEF_TEXT_DOMAIN ); ?></li>
			<li><code>.islamic-divider</code> — <?php esc_html_e( 'Decorative arabesque divider', SEF_TEXT_DOMAIN ); ?></li>
		</ul>
	</div>
	<?php
}
add_action( 'admin_notices', 'sef_admin_content_notice' );

// ============================================================
// Custom Excerpt Length
// ============================================================
function sef_excerpt_length( $length ) {
	return 25;
}
add_filter( 'excerpt_length', 'sef_excerpt_length' );

function sef_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'sef_excerpt_more' );

// ============================================================
// Disable Emoji Scripts
// ============================================================
function sef_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'sef_disable_emojis' );

// ============================================================
// Comment Form Defaults (Urdu)
// ============================================================
function sef_comment_form_defaults( $defaults ) {
	$defaults['title_reply']        = __( 'تبصرہ کریں', SEF_TEXT_DOMAIN );
	$defaults['label_submit']       = __( 'تبصرہ شائع کریں', SEF_TEXT_DOMAIN );
	$defaults['comment_notes_before'] = '';
	return $defaults;
}
add_filter( 'comment_form_defaults', 'sef_comment_form_defaults' );

// ============================================================
// FUTURE: AI Islamic Search Integration Placeholder
// ============================================================
// Hook: apply_filters('sef_search_results', $results, $query)
// Replace WP_Query with API call to AI search service when ready.
// function sef_ai_search_filter( $results, $query ) {
//     // TODO: Integrate AI Islamic search API here
//     return $results;
// }
// add_filter( 'sef_search_results', 'sef_ai_search_filter', 10, 2 );
