<?php
/**
 * Footer Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
?>

	</div><!-- #content .site-content -->

	<!-- ============================================================
	     Site Footer
	     ============================================================ -->
	<footer id="colophon" class="site-footer" role="contentinfo">

		<!-- ── Before Footer Widget Area ─────────────────────────── -->
		<?php if ( is_active_sidebar( 'before-footer' ) ) : ?>
		<div class="before-footer-area">
			<div class="container">
				<?php dynamic_sidebar( 'before-footer' ); ?>
			</div>
		</div>
		<?php endif; ?>

		<!-- ── Footer Newsletter Bar ──────────────────────────────── -->
		<?php if ( get_theme_mod( 'sef_show_newsletter', true ) && is_front_page() === false ) : ?>
		<div class="footer-newsletter-bar">
			<div class="container">
				<div class="footer-nl-inner">
					<div class="footer-nl-text">
						<h3><?php esc_html_e( 'علمی اپڈیٹس حاصل کریں', SEF_TEXT_DOMAIN ); ?></h3>
						<p><?php esc_html_e( 'ہفتہ وار اسلامی مضامین اپنے ای میل پر پائیں', SEF_TEXT_DOMAIN ); ?></p>
					</div>
					<form class="sef-newsletter-form footer-nl-form" data-nonce="<?php echo esc_attr( wp_create_nonce( 'sef_newsletter_nonce' ) ); ?>">
						<input type="text" name="name" placeholder="<?php esc_attr_e( 'نام', SEF_TEXT_DOMAIN ); ?>" required class="footer-nl-input">
						<input type="email" name="email" placeholder="<?php esc_attr_e( 'ای میل', SEF_TEXT_DOMAIN ); ?>" required class="footer-nl-input">
						<input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off">
						<button type="submit" class="btn btn--accent"><?php esc_html_e( 'سبسکرائب کریں', SEF_TEXT_DOMAIN ); ?></button>
					</form>
					<p class="newsletter-msg footer-nl-msg" role="status" aria-live="polite"></p>
				</div>
			</div>
		</div>
		<?php endif; ?>

		<!-- ── Footer Main Grid ───────────────────────────────────── -->
		<div class="footer-main">
			<div class="container">
				<div class="footer-main-grid">

					<!-- Column 1: Logo + tagline + social -->
					<div class="footer-col footer-col--brand">
						<?php if ( has_custom_logo() ) : ?>
							<div class="footer-logo"><?php the_custom_logo(); ?></div>
						<?php else : ?>
							<div class="footer-logo">
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-site-name"><?php bloginfo( 'name' ); ?></a>
							</div>
						<?php endif; ?>

						<p class="footer-tagline" lang="ur"><?php echo esc_html( get_theme_mod( 'sef_tagline_ar', 'علم کی روشنی، فکر کی آواز' ) ); ?></p>
						<p class="footer-desc"><?php esc_html_e( 'صوت الفکر — ایک علمی و اسلامی ڈیجیٹل پلیٹ فارم جو قرآن و سنت کی روشنی میں فکری مسائل کا جواب دیتا ہے۔', SEF_TEXT_DOMAIN ); ?></p>

						<nav class="footer-social" aria-label="<?php esc_attr_e( 'Social Links', SEF_TEXT_DOMAIN ); ?>">
							<?php
							$footer_socials = [
								[ 'url' => 'https://wa.me/' . get_theme_mod( 'sef_whatsapp_number', '' ), 'label' => 'WhatsApp',  'key' => 'whatsapp' ],
								[ 'url' => get_theme_mod( 'sef_telegram_link', '' ),   'label' => 'Telegram',  'key' => 'telegram' ],
								[ 'url' => get_theme_mod( 'sef_youtube_link', '' ),    'label' => 'YouTube',   'key' => 'youtube' ],
								[ 'url' => get_theme_mod( 'sef_facebook_link', '' ),   'label' => 'Facebook',  'key' => 'facebook' ],
								[ 'url' => get_theme_mod( 'sef_twitter_link', '' ),    'label' => 'Twitter',   'key' => 'twitter' ],
								[ 'url' => get_theme_mod( 'sef_instagram_link', '' ),  'label' => 'Instagram', 'key' => 'instagram' ],
							];
							foreach ( $footer_socials as $s ) :
								if ( ! $s['url'] || 'https://wa.me/' === $s['url'] ) continue;
								?>
								<a href="<?php echo esc_url( $s['url'] ); ?>" class="footer-social-icon footer-social-icon--<?php echo esc_attr( $s['key'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $s['label'] ); ?>">
									<span aria-hidden="true"><?php echo esc_html( strtoupper( substr( $s['label'], 0, 1 ) ) ); ?></span>
								</a>
							<?php endforeach; ?>
						</nav>
					</div>

					<!-- Column 2: Footer Menu 1 -->
					<div class="footer-col footer-col--menu">
						<h3 class="footer-col-title"><?php esc_html_e( 'مضامین', SEF_TEXT_DOMAIN ); ?></h3>
						<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
							<?php dynamic_sidebar( 'footer-1' ); ?>
						<?php else : ?>
							<?php wp_nav_menu( [
								'theme_location' => 'footer-col-1',
								'depth'          => 1,
								'menu_class'     => 'footer-menu',
								'fallback_cb'    => 'sef_footer_menu_fallback',
							] ); ?>
						<?php endif; ?>
					</div>

					<!-- Column 3: Footer Menu 2 -->
					<div class="footer-col footer-col--menu">
						<h3 class="footer-col-title"><?php esc_html_e( 'روابط', SEF_TEXT_DOMAIN ); ?></h3>
						<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
							<?php dynamic_sidebar( 'footer-2' ); ?>
						<?php else : ?>
							<?php wp_nav_menu( [
								'theme_location' => 'footer-col-2',
								'depth'          => 1,
								'menu_class'     => 'footer-menu',
								'fallback_cb'    => '__return_false',
							] ); ?>
						<?php endif; ?>
					</div>

					<!-- Column 4: Latest Posts -->
					<div class="footer-col footer-col--posts">
						<h3 class="footer-col-title"><?php esc_html_e( 'تازہ مضامین', SEF_TEXT_DOMAIN ); ?></h3>
						<?php
						$latest = new WP_Query( [
							'post_type'      => 'post',
							'posts_per_page' => 3,
							'no_found_rows'  => true,
						] );
						if ( $latest->have_posts() ) :
							echo '<ul class="footer-posts-list">';
							while ( $latest->have_posts() ) : $latest->the_post();
								echo '<li class="footer-post-item">';
								echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
								echo '<span class="footer-post-date">' . esc_html( get_the_date() ) . '</span>';
								echo '</li>';
							endwhile;
							echo '</ul>';
							wp_reset_postdata();
						endif;
						?>
					</div>

				</div><!-- .footer-main-grid -->
			</div><!-- .container -->
		</div><!-- .footer-main -->

		<!-- ── Footer Bottom Bar ──────────────────────────────────── -->
		<div class="footer-bottom">
			<div class="container">
				<div class="footer-bottom-inner">
					<div class="footer-copyright">
						<?php
						$copyright = get_theme_mod( 'sef_copyright_text', '' );
						if ( $copyright ) {
							echo wp_kses_post( $copyright );
						} else {
							printf(
								/* translators: 1: year, 2: site name */
								esc_html__( '© %1$s %2$s — جملہ حقوق محفوظ ہیں', SEF_TEXT_DOMAIN ),
								esc_html( date( 'Y' ) ),
								esc_html( get_bloginfo( 'name' ) )
							);
						}
						?>
					</div>
					<nav class="footer-bottom-nav" aria-label="<?php esc_attr_e( 'Footer Legal Links', SEF_TEXT_DOMAIN ); ?>">
						<?php wp_nav_menu( [
							'theme_location' => 'footer-col-3',
							'depth'          => 1,
							'menu_class'     => 'footer-bottom-menu',
							'fallback_cb'    => '__return_false',
						] ); ?>
					</nav>
				</div>
			</div>
		</div><!-- .footer-bottom -->

	</footer><!-- #colophon -->

</div><!-- #page .site -->

<!-- ── Back to Top Button ─────────────────────────────────── -->
<button id="back-to-top" class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', SEF_TEXT_DOMAIN ); ?>" hidden>
	<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
		<path d="M18 15l-6-6-6 6"/>
	</svg>
</button>

<!-- ── WhatsApp Sticky Button ─────────────────────────────── -->
<?php
$wa_enabled = get_theme_mod( 'sef_whatsapp_sticky', true );
$wa_number  = get_theme_mod( 'sef_whatsapp_number', '' );
$wa_text    = get_theme_mod( 'sef_whatsapp_button_text', 'گروپ جوائن کریں' );
if ( $wa_enabled && $wa_number ) :
?>
<a
	href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $wa_number ) ); ?>"
	class="whatsapp-sticky"
	target="_blank"
	rel="noopener noreferrer"
	aria-label="<?php echo esc_attr( $wa_text ); ?>"
>
	<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
		<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
	</svg>
	<span class="whatsapp-label"><?php echo esc_html( $wa_text ); ?></span>
	<span class="whatsapp-pulse" aria-hidden="true"></span>
</a>
<?php endif; ?>

<!-- ── Toast notification ─────────────────────────────────── -->
<div id="sef-toast" class="sef-toast" role="status" aria-live="polite" aria-atomic="true"></div>

<?php wp_footer(); ?>

</body>
</html>

<?php
function sef_footer_menu_fallback() {
	$cats = get_categories( [ 'number' => 8, 'hide_empty' => true ] );
	echo '<ul class="footer-menu">';
	foreach ( $cats as $cat ) {
		echo '<li><a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
	}
	echo '</ul>';
}
