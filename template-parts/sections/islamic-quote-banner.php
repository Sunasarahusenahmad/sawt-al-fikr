<?php
/**
 * Islamic Quote Banner — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

$quotes = get_posts( [
	'post_type'      => 'islamic_quote',
	'posts_per_page' => 1,
	'orderby'        => 'rand',
	'post_status'    => 'publish',
] );

if ( ! $quotes ) return;

$q           = $quotes[0];
$arabic      = get_post_meta( $q->ID, '_sef_quote_arabic', true );
$urdu        = get_post_meta( $q->ID, '_sef_quote_urdu', true );
$source      = get_post_meta( $q->ID, '_sef_quote_source', true );
$attribution = get_post_meta( $q->ID, '_sef_quote_attribution', true );
?>

<section class="sef-section islamic-quote-banner" aria-label="<?php esc_attr_e( 'Islamic Quote', SEF_TEXT_DOMAIN ); ?>">

	<!-- Arabesque pattern overlay -->
	<div class="quote-pattern" aria-hidden="true">
		<svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" opacity="0.06">
			<defs>
				<pattern id="arabesque" x="0" y="0" width="100" height="100" patternUnits="userSpaceOnUse">
					<circle cx="50" cy="50" r="40" fill="none" stroke="gold" stroke-width="0.8"/>
					<circle cx="50" cy="50" r="25" fill="none" stroke="gold" stroke-width="0.5"/>
					<path d="M10,50 L90,50 M50,10 L50,90 M21,21 L79,79 M79,21 L21,79" stroke="gold" stroke-width="0.4" fill="none"/>
				</pattern>
			</defs>
			<rect width="100%" height="100%" fill="url(#arabesque)"/>
		</svg>
	</div>

	<div class="quote-gold-top" aria-hidden="true"></div>

	<div class="container">
		<div class="quote-inner">

			<div class="quote-mark-open" aria-hidden="true">❝</div>

			<?php if ( $arabic ) : ?>
			<blockquote class="quote-arabic" lang="ar" dir="rtl">
				<?php echo esc_html( $arabic ); ?>
			</blockquote>
			<?php endif; ?>

			<?php if ( $urdu ) : ?>
			<p class="quote-urdu" lang="ur" dir="rtl">
				<?php echo esc_html( $urdu ); ?>
			</p>
			<?php endif; ?>

			<div class="quote-mark-close" aria-hidden="true">❞</div>

			<?php if ( $attribution || $source ) : ?>
			<footer class="quote-attribution">
				<span class="quote-dash" aria-hidden="true">— </span>
				<?php if ( $attribution ) echo esc_html( $attribution ); ?>
				<?php if ( $attribution && $source ) echo ', '; ?>
				<?php if ( $source ) echo '<cite>' . esc_html( $source ) . '</cite>'; ?>
			</footer>
			<?php endif; ?>

		</div>
	</div>

	<div class="quote-gold-bottom" aria-hidden="true"></div>
</section>
