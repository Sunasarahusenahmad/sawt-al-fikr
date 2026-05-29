<?php
/**
 * Advertisement Section — Sawt Al Fikr
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

if ( ! get_theme_mod( 'sef_ads_enabled', false ) ) return;
$sidebar_ad = get_theme_mod( 'sef_ad_sidebar', '' );
if ( ! $sidebar_ad ) return;
?>
<div class="ad-section ad-section--sidebar">
    <?php echo $sidebar_ad; // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
