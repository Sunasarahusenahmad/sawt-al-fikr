<?php
/**
 * No Results — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
?>
<div class="no-results">
	<div class="no-results-icon" aria-hidden="true">🔍</div>
	<h2 class="no-results-title"><?php esc_html_e( 'کوئی مضمون نہیں ملا', SEF_TEXT_DOMAIN ); ?></h2>
	<p class="no-results-message"><?php esc_html_e( 'آپ کی تلاش سے متعلق کوئی مضمون نہیں ملا۔ براہ کرم مختلف الفاظ سے تلاش کریں۔', SEF_TEXT_DOMAIN ); ?></p>
	<?php get_search_form(); ?>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--outline" style="margin-top:1.5rem;"><?php esc_html_e( 'صفحہ اول پر جائیں', SEF_TEXT_DOMAIN ); ?></a>
</div>
