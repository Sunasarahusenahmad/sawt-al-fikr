<?php
/**
 * Daily Hadith Section — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

$hadith_posts = get_posts( [
	'post_type'      => 'daily_hadith',
	'posts_per_page' => 1,
	'post_status'    => 'publish',
] );

if ( ! $hadith_posts ) return;

$h      = $hadith_posts[0];
$arabic = get_post_meta( $h->ID, '_sef_hadith_arabic', true );
$urdu   = get_post_meta( $h->ID, '_sef_hadith_urdu', true );
$source = get_post_meta( $h->ID, '_sef_hadith_source', true ) ?: __( 'صحیح بخاری', SEF_TEXT_DOMAIN );
$chain  = get_post_meta( $h->ID, '_sef_narrator_chain', true );
$grade  = get_post_meta( $h->ID, '_sef_hadith_grade', true );
?>

<section class="sef-section daily-hadith" aria-labelledby="hadith-title">
	<div class="hadith-ornament-top" aria-hidden="true">
		<div class="gold-line"></div>
		<span class="ornament-text">❋ ❋ ❋</span>
		<div class="gold-line"></div>
	</div>

	<div class="container">
		<div class="hadith-content">

			<div class="hadith-header">
				<h2 class="hadith-section-title" id="hadith-title">
					<span class="hadith-icon" aria-hidden="true">📿</span>
					<?php esc_html_e( 'حدیث روز', SEF_TEXT_DOMAIN ); ?>
				</h2>
				<time class="hadith-date" datetime="<?php echo esc_attr( get_the_date( 'c', $h->ID ) ); ?>">
					<?php echo esc_html( get_the_date( 'd F Y', $h->ID ) ); ?>
				</time>
			</div>

			<?php if ( $arabic ) : ?>
			<blockquote class="hadith-arabic-text" lang="ar" dir="rtl">
				<?php echo esc_html( $arabic ); ?>
			</blockquote>
			<?php endif; ?>

			<?php if ( $urdu ) : ?>
			<p class="hadith-urdu-text" lang="ur" dir="rtl">
				<?php echo esc_html( $urdu ); ?>
			</p>
			<?php endif; ?>

			<footer class="hadith-footer">
				<?php if ( $source ) : ?>
				<cite class="hadith-source">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
					<?php echo esc_html( $source ); ?>
					<?php if ( $chain ) echo ' — ' . esc_html( $chain ); ?>
				</cite>
				<?php endif; ?>
				<?php if ( $grade ) : ?>
				<span class="hadith-grade-badge"><?php echo wp_kses_post( sef_hadith_grade_badge( $grade ) ); ?></span>
				<?php endif; ?>
			</footer>

		</div>
	</div>

	<div class="hadith-ornament-bottom" aria-hidden="true">
		<div class="gold-line"></div>
	</div>
</section>
