<?php
/**
 * Template Name: Tuition / تعلیم
 *
 * @package SawtAlFikr
 */
get_header();
while ( have_posts() ) : the_post();
	$post_id    = get_the_ID();
	$is_active  = get_post_meta( $post_id, '_sef_courses_active', true );
?>
<main id="main" class="site-main tuition-page" role="main">

	<?php if ( $is_active ) : ?>
	<!-- ACTIVE MODE: Show full courses grid -->
	<?php if ( has_post_thumbnail() ) : ?>
	<div class="page-hero" style="background-image:url(<?php echo esc_url( get_the_post_thumbnail_url( null, 'sef-banner' ) ); ?>)">
		<div class="page-hero-overlay"></div>
		<div class="container"><h1 class="page-hero-title"><?php the_title(); ?></h1></div>
	</div>
	<?php else : ?>
	<div class="page-hero-simple"><div class="container"><h1 class="page-title"><?php the_title(); ?></h1></div></div>
	<?php endif; ?>
	<div class="container"><div class="post-content"><?php the_content(); ?></div></div>

	<?php else : ?>
	<!-- COMING SOON MODE -->
	<div class="coming-soon-hero">
		<div class="coming-soon-pattern" aria-hidden="true">
			<svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="xMidYMid slice">
				<defs><pattern id="cs-geo" x="0" y="0" width="80" height="80" patternUnits="userSpaceOnUse">
					<polygon points="40,4 76,22 76,58 40,76 4,58 4,22" fill="none" stroke="rgba(201,168,76,0.2)" stroke-width="1"/>
				</pattern></defs>
				<rect width="100%" height="100%" fill="url(#cs-geo)"/>
			</svg>
		</div>
		<div class="container">
			<div class="coming-soon-content">
				<span class="coming-soon-badge badge badge--accent"><?php esc_html_e( 'جلد آ رہا ہے', SEF_TEXT_DOMAIN ); ?></span>
				<h1 class="coming-soon-title" lang="ur"><?php the_title(); ?></h1>
				<p class="coming-soon-subtitle"><?php esc_html_e( 'آنے والا ہے — Coming Soon', SEF_TEXT_DOMAIN ); ?></p>
				<?php if ( get_the_content() ) : ?>
				<div class="coming-soon-desc"><?php the_content(); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="container">

		<!-- Course Preview Cards -->
		<section class="courses-preview sef-section" aria-labelledby="courses-title">
			<h2 class="section-title" id="courses-title" style="text-align:center;">
				<?php esc_html_e( 'منصوبہ بند', SEF_TEXT_DOMAIN ); ?> <span><?php esc_html_e( 'کورسز', SEF_TEXT_DOMAIN ); ?></span>
			</h2>
			<div class="courses-grid grid grid--4">
				<?php
				$courses = [
					[ 'icon' => '📖', 'title' => 'تفسیر قرآن',      'subtitle' => 'Quran Tafsir',         'badge' => 'جلد آ رہا ہے' ],
					[ 'icon' => '📿', 'title' => 'حدیث کی تعلیم',   'subtitle' => 'Hadith Studies',        'badge' => 'جلد آ رہا ہے' ],
					[ 'icon' => '⚖️', 'title' => 'فقہ اسلامی',       'subtitle' => 'Islamic Jurisprudence', 'badge' => 'جلد آ رہا ہے' ],
					[ 'icon' => '🌙', 'title' => 'عقیدہ',             'subtitle' => 'Islamic Creed',         'badge' => 'جلد آ رہا ہے' ],
				];
				foreach ( $courses as $c ) : ?>
				<div class="course-preview-card">
					<span class="course-icon" aria-hidden="true"><?php echo esc_html( $c['icon'] ); ?></span>
					<h3 class="course-title" lang="ur"><?php echo esc_html( $c['title'] ); ?></h3>
					<p class="course-subtitle"><?php echo esc_html( $c['subtitle'] ); ?></p>
					<span class="course-badge badge badge--accent"><?php echo esc_html( $c['badge'] ); ?></span>
				</div>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- Interest Registration Form -->
		<section class="interest-form-section sef-section" aria-labelledby="interest-title">
			<div class="interest-form-wrapper">
				<h2 id="interest-title" class="interest-form-title">
					<?php esc_html_e( 'آغاز پر مطلع کریں', SEF_TEXT_DOMAIN ); ?>
				</h2>
				<p class="interest-form-desc"><?php esc_html_e( 'اپنا نام اور ای میل درج کریں — جب کورسز شروع ہوں گے آپ کو سب سے پہلے اطلاع ملے گی۔', SEF_TEXT_DOMAIN ); ?></p>

				<form
					class="interest-form"
					id="sef-interest-form"
					data-nonce="<?php echo esc_attr( wp_create_nonce( 'sef_course_nonce' ) ); ?>"
					novalidate
				>
					<div class="interest-form-row">
						<input type="text" name="name" class="form-input" placeholder="<?php esc_attr_e( 'آپ کا نام', SEF_TEXT_DOMAIN ); ?>" required>
						<input type="email" name="email" class="form-input" placeholder="<?php esc_attr_e( 'ای میل ایڈریس', SEF_TEXT_DOMAIN ); ?>" required>
						<input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
						<button type="submit" class="btn btn--primary"><?php esc_html_e( 'مجھے بتائیں', SEF_TEXT_DOMAIN ); ?></button>
					</div>
					<p class="interest-form-msg" role="status" aria-live="polite"></p>
				</form>

				<script>
				(function(){
					var form = document.getElementById('sef-interest-form');
					if (!form) return;
					form.addEventListener('submit', function(e){
						e.preventDefault();
						var msgEl = form.querySelector('.interest-form-msg');
						var data  = new FormData(form);
						data.append('action', 'sef_course_interest');
						data.append('nonce', form.dataset.nonce);
						fetch(SEF.ajaxUrl, { method:'POST', body:data })
							.then(r => r.json())
							.then(function(res){
								msgEl.textContent = res.data?.message || '';
								msgEl.className = 'interest-form-msg ' + (res.success ? 'success' : 'error');
								if (res.success) form.reset();
							});
					});
				})();
				</script>
			</div>
		</section>

		<!-- Social links to stay updated -->
		<div class="coming-soon-social" style="text-align:center;padding-bottom:var(--space-16);">
			<p><?php esc_html_e( 'اپڈیٹس کے لیے ہمیں فالو کریں:', SEF_TEXT_DOMAIN ); ?></p>
			<?php
			$tg = get_theme_mod( 'sef_telegram_link', '' );
			$wa = get_theme_mod( 'sef_whatsapp_number', '' );
			$yt = get_theme_mod( 'sef_youtube_link', '' );
			if ( $tg ) echo '<a href="' . esc_url( $tg ) . '" class="btn btn--outline" target="_blank" rel="noopener noreferrer">Telegram</a> ';
			if ( $wa ) echo '<a href="https://wa.me/' . esc_attr( preg_replace( '/[^0-9]/', '', $wa ) ) . '" class="btn btn--outline" target="_blank" rel="noopener noreferrer">WhatsApp</a> ';
			if ( $yt ) echo '<a href="' . esc_url( $yt ) . '" class="btn btn--outline" target="_blank" rel="noopener noreferrer">YouTube</a>';
			?>
		</div>

	</div><!-- .container -->
	<?php endif; // is_active ?>

</main>
<?php endwhile; get_footer(); ?>
