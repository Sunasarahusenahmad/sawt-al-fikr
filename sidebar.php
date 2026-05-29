<?php
/**
 * Primary Sidebar — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

if ( ! is_active_sidebar( 'sidebar-primary' ) ) return;
?>
<aside id="secondary" class="widget-area sidebar-primary" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', SEF_TEXT_DOMAIN ); ?>">
	<?php dynamic_sidebar( 'sidebar-primary' ); ?>
</aside>
