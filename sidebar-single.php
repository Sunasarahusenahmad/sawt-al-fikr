<?php
/**
 * Single Post Sidebar — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;
if ( ! is_active_sidebar( 'sidebar-single' ) ) return;
?>
<aside class="widget-area sidebar-single" role="complementary" aria-label="<?php esc_attr_e( 'Article Sidebar', SEF_TEXT_DOMAIN ); ?>">
	<?php dynamic_sidebar( 'sidebar-single' ); ?>
</aside>
