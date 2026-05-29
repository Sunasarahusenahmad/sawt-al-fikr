<?php
/**
 * Template Name: Contact / رابطہ
 *
 * @package SawtAlFikr
 */
get_header();
while ( have_posts() ) : the_post();
	$map_embed   = get_theme_mod( 'sef_map_embed', '' );
	$whatsapp    = get_theme_mod( 'sef_whatsapp_number', '' );
	$email       = get_theme_mod( 'sef_contact_email', get_option( 'admin_email' ) );
	$telegram    = get_theme_mod( 'sef_telegram_link', '' );
?>
<main id="main" class="site-main contact-page" role="main">

	<!-- Page Hero -->
	<?php if ( has_post_thumbnail() ) : ?>
	<div class="page-hero" style="background-image:url(<?php echo esc_url( get_the_post_thumbnail_url( null, 'sef-banner' ) ); ?>)">
		<div class="page-hero-overlay"></div>
		<div class="container"><h1 class="page-hero-title"><?php the_title(); ?></h1></div>
	</div>
	<?php else : ?>
	<div class="page-hero-simple"><div class="container"><h1 class="page-title"><?php the_title(); ?></h1></div></div>
	<?php endif; ?>

	<div class="container">
	<div class="contact-layout">

		<!-- Contact Form -->
		<div class="contact-form-col">
			<h2 class="contact-form-title"><?php esc_html_e( 'پیغام بھیجیں', SEF_TEXT_DOMAIN ); ?></h2>

			<form
				id="sef-contact-form"
				class="contact-form"
				novalidate
				data-nonce="<?php echo esc_attr( wp_create_nonce( 'sef_contact_nonce' ) ); ?>"
			>
				<div class="form-group">
					<label for="contact-name" class="form-label"><?php esc_html_e( 'نام *', SEF_TEXT_DOMAIN ); ?></label>
					<input type="text" id="contact-name" name="name" class="form-input" required autocomplete="name" placeholder="<?php esc_attr_e( 'آپ کا نام', SEF_TEXT_DOMAIN ); ?>">
				</div>

				<div class="form-group">
					<label for="contact-email" class="form-label"><?php esc_html_e( 'ای میل *', SEF_TEXT_DOMAIN ); ?></label>
					<input type="email" id="contact-email" name="email" class="form-input" required autocomplete="email" placeholder="<?php esc_attr_e( 'ای میل ایڈریس', SEF_TEXT_DOMAIN ); ?>">
				</div>

				<div class="form-group">
					<label for="contact-subject" class="form-label"><?php esc_html_e( 'موضوع *', SEF_TEXT_DOMAIN ); ?></label>
					<input type="text" id="contact-subject" name="subject" class="form-input" required placeholder="<?php esc_attr_e( 'پیغام کا موضوع', SEF_TEXT_DOMAIN ); ?>">
				</div>

				<div class="form-group">
					<label for="contact-message" class="form-label"><?php esc_html_e( 'پیغام *', SEF_TEXT_DOMAIN ); ?></label>
					<textarea id="contact-message" name="message" class="form-textarea" required rows="6" placeholder="<?php esc_attr_e( 'اپنا پیغام یہاں لکھیں...', SEF_TEXT_DOMAIN ); ?>"></textarea>
				</div>

				<!-- Honeypot -->
				<input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

				<button type="submit" class="btn btn--primary btn--lg">
					<span class="btn-text"><?php esc_html_e( 'پیغام بھیجیں', SEF_TEXT_DOMAIN ); ?></span>
					<svg class="btn-loading" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none" aria-hidden="true"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
				</button>

				<div class="contact-form-msg" role="status" aria-live="polite"></div>
			</form>

			<script>
			(function(){
				var form = document.getElementById('sef-contact-form');
				if (!form) return;
				form.addEventListener('submit', function(e){
					e.preventDefault();
					var btn     = form.querySelector('button[type=submit]');
					var msgEl   = form.querySelector('.contact-form-msg');
					var btnText = btn.querySelector('.btn-text');
					var loading = btn.querySelector('.btn-loading');
					var data    = new FormData(form);
					data.append('action', 'sef_contact_form');
					data.append('nonce', form.dataset.nonce);
					btn.disabled = true;
					if (loading) loading.style.display = 'inline-block';
					if (btnText) btnText.style.opacity = '0.5';
					fetch(SEF.ajaxUrl, { method:'POST', body:data })
						.then(r => r.json())
						.then(function(res){
							btn.disabled = false;
							if (loading) loading.style.display = 'none';
							if (btnText) btnText.style.opacity = '1';
							msgEl.textContent = res.data?.message || (res.success ? '<?php echo esc_js( __( 'پیغام بھیج دیا گیا۔', SEF_TEXT_DOMAIN ) ); ?>' : '<?php echo esc_js( __( 'خرابی ہوئی۔', SEF_TEXT_DOMAIN ) ); ?>');
							msgEl.className = 'contact-form-msg ' + (res.success ? 'success' : 'error');
							if (res.success) form.reset();
						})
						.catch(function(){
							btn.disabled = false;
							msgEl.textContent = '<?php echo esc_js( __( 'نیٹ ورک خرابی۔', SEF_TEXT_DOMAIN ) ); ?>';
							msgEl.className = 'contact-form-msg error';
						});
				});
			})();
			</script>
		</div>

		<!-- Contact Info Sidebar -->
		<aside class="contact-info-col">
			<h2 class="contact-info-title"><?php esc_html_e( 'رابطے کی معلومات', SEF_TEXT_DOMAIN ); ?></h2>

			<div class="contact-cards">

				<?php if ( $email ) : ?>
				<div class="contact-card">
					<span class="contact-card-icon" aria-hidden="true">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
					</span>
					<div class="contact-card-info">
						<strong><?php esc_html_e( 'ای میل', SEF_TEXT_DOMAIN ); ?></strong>
						<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
					</div>
				</div>
				<?php endif; ?>

				<?php if ( $whatsapp ) : ?>
				<div class="contact-card">
					<span class="contact-card-icon" aria-hidden="true">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>
					</span>
					<div class="contact-card-info">
						<strong>WhatsApp</strong>
						<a href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $whatsapp ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $whatsapp ); ?></a>
					</div>
				</div>
				<?php endif; ?>

				<?php if ( $telegram ) : ?>
				<div class="contact-card">
					<span class="contact-card-icon" aria-hidden="true">✈️</span>
					<div class="contact-card-info">
						<strong>Telegram</strong>
						<a href="<?php echo esc_url( $telegram ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'ہمارا چینل', SEF_TEXT_DOMAIN ); ?></a>
					</div>
				</div>
				<?php endif; ?>

			</div>

			<?php if ( get_the_content() ) : ?>
			<div class="contact-page-content post-content" style="margin-top:2rem;">
				<?php the_content(); ?>
			</div>
			<?php endif; ?>

			<!-- Map Embed -->
			<?php if ( $map_embed ) : ?>
			<div class="contact-map" style="margin-top:2rem;">
				<?php echo $map_embed; // phpcs:ignore WordPress.Security.EscapeOutput — admin-set embed ?>
			</div>
			<?php endif; ?>
		</aside>

	</div><!-- .contact-layout -->
	</div><!-- .container -->
</main>

<?php endwhile; get_footer(); ?>
