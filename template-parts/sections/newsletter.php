<?php
/**
 * Newsletter Section — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;
?>

<section class="sef-section newsletter-section sef-section--primary" aria-labelledby="newsletter-title">

	<!-- Geometric pattern overlay -->
	<div class="newsletter-pattern" aria-hidden="true">
		<svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="xMidYMid slice">
			<defs>
				<pattern id="nl-geo" x="0" y="0" width="60" height="60" patternUnits="userSpaceOnUse">
					<polygon points="30,3 57,18 57,42 30,57 3,42 3,18" fill="none" stroke="rgba(201,168,76,0.15)" stroke-width="1"/>
				</pattern>
			</defs>
			<rect width="100%" height="100%" fill="url(#nl-geo)"/>
		</svg>
	</div>

	<div class="container">
		<div class="newsletter-inner">

			<div class="newsletter-icon" aria-hidden="true">
				<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
					<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
					<polyline points="22,6 12,13 2,6"/>
				</svg>
			</div>

			<div class="newsletter-text">
				<h2 class="newsletter-title" id="newsletter-title">
					<?php esc_html_e( 'علمی اپڈیٹس حاصل کریں', SEF_TEXT_DOMAIN ); ?>
				</h2>
				<p class="newsletter-subtitle">
					<?php esc_html_e( 'ہفتہ وار اسلامی مضامین اپنے ای میل پر پائیں — کوئی اسپیم نہیں', SEF_TEXT_DOMAIN ); ?>
				</p>
			</div>

			<form
				class="sef-newsletter-form newsletter-form"
				data-nonce="<?php echo esc_attr( wp_create_nonce( 'sef_newsletter_nonce' ) ); ?>"
				novalidate
			>
				<div class="newsletter-fields">
					<div class="newsletter-field">
						<label for="nl-name" class="sr-only"><?php esc_html_e( 'آپ کا نام', SEF_TEXT_DOMAIN ); ?></label>
						<input
							type="text"
							id="nl-name"
							name="name"
							class="newsletter-input"
							placeholder="<?php esc_attr_e( 'آپ کا نام', SEF_TEXT_DOMAIN ); ?>"
							required
							autocomplete="name"
						>
					</div>
					<div class="newsletter-field">
						<label for="nl-email" class="sr-only"><?php esc_html_e( 'ای میل ایڈریس', SEF_TEXT_DOMAIN ); ?></label>
						<input
							type="email"
							id="nl-email"
							name="email"
							class="newsletter-input"
							placeholder="<?php esc_attr_e( 'ای میل ایڈریس', SEF_TEXT_DOMAIN ); ?>"
							required
							autocomplete="email"
						>
					</div>
					<!-- Honeypot -->
					<input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
					<button type="submit" class="btn btn--accent newsletter-btn">
						<span class="btn-text"><?php esc_html_e( 'سبسکرائب کریں', SEF_TEXT_DOMAIN ); ?></span>
						<svg class="btn-loading" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none" aria-hidden="true"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
					</button>
				</div>
				<p class="newsletter-msg" role="status" aria-live="polite"></p>
			</form>

		</div>
	</div>
</section>
