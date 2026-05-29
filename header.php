<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">

	<!-- Reading Progress Bar (shown on single posts via JS) -->
	<div id="reading-progress" aria-hidden="true" role="progressbar" aria-valuemin="0" aria-valuemax="100">
		<div id="reading-progress-bar"></div>
	</div>

	<!-- ============================================================
	     Top Bar
	     ============================================================ -->
	<?php if ( get_theme_mod( 'sef_show_topbar', true ) ) : ?>
	<div class="topbar" role="complementary">
		<div class="container">
			<div class="topbar-inner">
				<div class="topbar-right">
					<!-- Hijri + Gregorian Date -->
					<span class="topbar-date" aria-label="<?php esc_attr_e( 'Today\'s Date', SEF_TEXT_DOMAIN ); ?>">
						<span class="hijri-date"><?php echo esc_html( sef_get_hijri_date() ); ?></span>
						<span class="topbar-sep" aria-hidden="true">|</span>
						<span class="gregorian-date"><?php echo esc_html( date_i18n( 'd F Y' ) ); ?></span>
					</span>
				</div>
				<div class="topbar-left">
					<!-- Social Icons Row -->
					<nav class="topbar-social" aria-label="<?php esc_attr_e( 'Social Media', SEF_TEXT_DOMAIN ); ?>">
						<?php
						$socials = [
							'whatsapp' => [ 'url' => 'https://wa.me/' . get_theme_mod( 'sef_whatsapp_number', '' ), 'icon' => 'W', 'label' => 'WhatsApp' ],
							'telegram' => [ 'url' => get_theme_mod( 'sef_telegram_link', '' ),  'icon' => 'T', 'label' => 'Telegram' ],
							'youtube'  => [ 'url' => get_theme_mod( 'sef_youtube_link', '' ),   'icon' => 'Y', 'label' => 'YouTube' ],
							'facebook' => [ 'url' => get_theme_mod( 'sef_facebook_link', '' ),  'icon' => 'F', 'label' => 'Facebook' ],
							'twitter'  => [ 'url' => get_theme_mod( 'sef_twitter_link', '' ),   'icon' => 'X', 'label' => 'Twitter' ],
						];
						foreach ( $socials as $key => $s ) :
							if ( ! $s['url'] ) continue;
							?>
							<a href="<?php echo esc_url( $s['url'] ); ?>" class="topbar-social-icon topbar-social-icon--<?php echo esc_attr( $key ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $s['label'] ); ?>">
								<?php echo esc_html( $s['icon'] ); ?>
							</a>
						<?php endforeach; ?>
					</nav>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<!-- ============================================================
	     Main Header
	     ============================================================ -->
	<header id="masthead" class="site-header" role="banner">
		<div class="container">
			<div class="header-inner">

				<!-- Logo -->
				<div class="site-branding">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-title-link" rel="home">
							<span class="site-title"><?php bloginfo( 'name' ); ?></span>
						</a>
					<?php endif; ?>
					<?php
					$tagline = get_theme_mod( 'sef_tagline_ar', 'علم کی روشنی، فکر کی آواز' );
					if ( $tagline ) :
						?>
						<p class="site-tagline" lang="ur"><?php echo esc_html( $tagline ); ?></p>
					<?php endif; ?>
				</div>

				<!-- Header Actions: Search + Dark Mode -->
				<div class="header-actions">

					<!-- AJAX Search -->
					<div class="header-search" role="search">
						<label for="header-search-input" class="sr-only"><?php esc_html_e( 'تلاش کریں', SEF_TEXT_DOMAIN ); ?></label>
						<div class="search-wrapper">
							<input
								type="search"
								id="header-search-input"
								class="search-input"
								placeholder="<?php esc_attr_e( 'تلاش کریں...', SEF_TEXT_DOMAIN ); ?>"
								autocomplete="off"
								aria-label="<?php esc_attr_e( 'Search', SEF_TEXT_DOMAIN ); ?>"
								aria-expanded="false"
								aria-controls="search-results-dropdown"
							>
							<button class="search-submit" aria-label="<?php esc_attr_e( 'Search', SEF_TEXT_DOMAIN ); ?>">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
									<circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
								</svg>
							</button>
							<!-- Search Results Dropdown -->
							<div id="search-results-dropdown" class="search-results-dropdown" role="listbox" aria-label="<?php esc_attr_e( 'Search Results', SEF_TEXT_DOMAIN ); ?>" hidden></div>
						</div>
					</div>

					<!-- Dark Mode Toggle -->
					<button
						id="dark-mode-toggle"
						class="dark-mode-toggle"
						aria-label="<?php esc_attr_e( 'Toggle Dark Mode', SEF_TEXT_DOMAIN ); ?>"
						aria-pressed="false"
					>
						<svg class="icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
							<circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
						</svg>
						<svg class="icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
							<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
						</svg>
					</button>

					<!-- Mobile Menu Toggle -->
					<button
						id="mobile-menu-toggle"
						class="mobile-menu-toggle"
						aria-label="<?php esc_attr_e( 'Open Menu', SEF_TEXT_DOMAIN ); ?>"
						aria-expanded="false"
						aria-controls="mobile-menu-panel"
					>
						<span class="hamburger-bar"></span>
						<span class="hamburger-bar"></span>
						<span class="hamburger-bar"></span>
					</button>
				</div>

				<!-- Primary Navigation (desktop) -->
				<nav id="site-navigation" class="site-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', SEF_TEXT_DOMAIN ); ?>">
					<?php
					wp_nav_menu( [
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'primary-menu',
						'walker'         => new SEF_Nav_Walker(),
						'fallback_cb'    => 'sef_nav_fallback',
					] );
					?>
				</nav>

			</div><!-- .header-inner -->
		</div><!-- .container -->

		<!-- ── Category Navigation Bar ───────────────────────────── -->
		<?php if ( get_theme_mod( 'sef_show_category_bar', true ) ) : ?>
		<div class="category-nav-bar" role="navigation" aria-label="<?php esc_attr_e( 'Category Navigation', SEF_TEXT_DOMAIN ); ?>">
			<div class="container">
				<?php
				wp_nav_menu( [
					'theme_location' => 'category-bar',
					'menu_id'        => 'category-bar-menu',
					'menu_class'     => 'category-bar-menu',
					'depth'          => 1,
					'fallback_cb'    => 'sef_category_bar_fallback',
				] );
				?>
			</div>
		</div>
		<?php endif; ?>

	</header><!-- #masthead -->

	<!-- ── Mobile Off-Canvas Menu ────────────────────────────── -->
	<div id="mobile-menu-panel" class="mobile-menu-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Navigation Menu', SEF_TEXT_DOMAIN ); ?>" hidden>
		<div class="mobile-menu-header">
			<button id="mobile-menu-close" class="mobile-menu-close" aria-label="<?php esc_attr_e( 'Close Menu', SEF_TEXT_DOMAIN ); ?>">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<path d="M18 6L6 18M6 6l12 12"/>
				</svg>
			</button>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Mobile Navigation', SEF_TEXT_DOMAIN ); ?>">
			<?php
			wp_nav_menu( [
				'theme_location' => 'mobile',
				'menu_id'        => 'mobile-menu',
				'menu_class'     => 'mobile-menu',
				'walker'         => new SEF_Nav_Walker(),
				'fallback_cb'    => 'sef_nav_fallback',
			] );
			?>
		</nav>
		<!-- Mobile social links -->
		<div class="mobile-menu-social">
			<?php
			$tel = get_theme_mod( 'sef_telegram_link', '' );
			$wa  = get_theme_mod( 'sef_whatsapp_number', '' );
			if ( $wa ) echo '<a href="https://wa.me/' . esc_attr( $wa ) . '" target="_blank" rel="noopener noreferrer" class="mobile-social-btn">WhatsApp</a>';
			if ( $tel ) echo '<a href="' . esc_url( $tel ) . '" target="_blank" rel="noopener noreferrer" class="mobile-social-btn">Telegram</a>';
			?>
		</div>
	</div>
	<div id="mobile-menu-overlay" class="mobile-menu-overlay" hidden></div>

	<!-- ============================================================
	     Main Content Wrapper Start
	     ============================================================ -->
	<div id="content" class="site-content">

<?php
// ── Nav fallback: show category list if no menu assigned ────
function sef_nav_fallback() {
	echo '<ul class="primary-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'صفحہ اول', SEF_TEXT_DOMAIN ) . '</a></li>';
	$cats = get_categories( [ 'number' => 8, 'hide_empty' => true ] );
	foreach ( $cats as $cat ) {
		echo '<li><a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
	}
	echo '</ul>';
}

function sef_category_bar_fallback() {
	$cats = get_categories( [ 'number' => 10, 'hide_empty' => true ] );
	echo '<ul class="category-bar-menu">';
	foreach ( $cats as $cat ) {
		echo '<li><a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
	}
	echo '</ul>';
}
