<?php
/**
 * Daily Ayah Section — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

$ayah_posts = get_posts( [
	'post_type'      => 'daily_ayah',
	'posts_per_page' => 1,
	'post_status'    => 'publish',
] );

if ( ! $ayah_posts ) return;

$a       = $ayah_posts[0];
$arabic  = get_post_meta( $a->ID, '_sef_ayah_arabic', true );
$urdu    = get_post_meta( $a->ID, '_sef_ayah_urdu', true );
$surah   = get_post_meta( $a->ID, '_sef_surah_name', true );
$aya_num = get_post_meta( $a->ID, '_sef_ayah_number', true );
$para    = get_post_meta( $a->ID, '_sef_para_number', true );
$tafsir  = get_post_meta( $a->ID, '_sef_tafsir_note', true );
?>

<section class="sef-section daily-ayah sef-section--beige" aria-labelledby="ayah-title">
	<div class="container">

		<div class="ayah-wrapper">

			<!-- Bismillah -->
			<div class="bismillah-header" aria-label="<?php esc_attr_e( 'بسم اللہ الرحمٰن الرحیم', SEF_TEXT_DOMAIN ); ?>">
				<span class="bismillah-text" lang="ar">&#xFDFD;</span>
			</div>

			<h2 class="ayah-section-title" id="ayah-title">
				<?php esc_html_e( 'آیت', SEF_TEXT_DOMAIN ); ?> <span><?php esc_html_e( 'روز', SEF_TEXT_DOMAIN ); ?></span>
			</h2>

			<?php if ( $arabic ) : ?>
			<blockquote class="ayah-arabic" lang="ar" dir="rtl">
				<?php echo esc_html( $arabic ); ?>
			</blockquote>
			<?php endif; ?>

			<?php if ( $surah || $aya_num ) : ?>
			<div class="ayah-ref-badge">
				<span class="ayah-ref-text">
					<?php
					if ( $surah ) echo esc_html( $surah );
					if ( $surah && $aya_num ) echo ' : ';
					if ( $aya_num ) echo esc_html( $aya_num );
					if ( $para ) echo ' — ' . esc_html__( 'پارہ', SEF_TEXT_DOMAIN ) . ' ' . esc_html( $para );
					?>
				</span>
			</div>
			<?php endif; ?>

			<?php if ( $urdu ) : ?>
			<p class="ayah-urdu" lang="ur" dir="rtl">
				<?php echo esc_html( $urdu ); ?>
			</p>
			<?php endif; ?>

			<?php if ( $tafsir ) : ?>
			<div class="ayah-tafsir">
				<h3 class="tafsir-title"><?php esc_html_e( 'تفسیر نوٹ', SEF_TEXT_DOMAIN ); ?></h3>
				<p class="tafsir-text" lang="ur" dir="rtl"><?php echo esc_html( $tafsir ); ?></p>
			</div>
			<?php endif; ?>

			<div class="ayah-decorative" aria-hidden="true">
				<span>✦</span><span>✦</span><span>✦</span>
			</div>

		</div>

	</div>
</section>
