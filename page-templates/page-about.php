<?php
/**
 * Template Name: About Us / ہمارے بارے میں
 *
 * @package SawtAlFikr
 */
get_header();
while ( have_posts() ) : the_post();
	$post_id = get_the_ID();
	$values_json = get_post_meta( $post_id, '_sef_page_values', true );
	$values = $values_json ? json_decode( $values_json, true ) : [];
	if ( ! $values ) {
		$values = [
			[ 'icon' => '📚', 'title' => 'علمی تحقیق',     'description' => 'قرآن و سنت کی روشنی میں علمی تحقیق اور تجزیہ' ],
			[ 'icon' => '🤝', 'title' => 'اتحاد و اتفاق',  'description' => 'مسلمانوں میں اتحاد اور بھائی چارے کا فروغ' ],
			[ 'icon' => '💡', 'title' => 'فکری رہنمائی',   'description' => 'جدید دور کے مسائل کا اسلامی حل' ],
			[ 'icon' => '🌍', 'title' => 'عالمی دعوت',     'description' => 'اسلامی پیغام کو دنیا تک پہنچانا' ],
		];
	}
	$authors = get_users( [
		'role__in'            => [ 'author', 'editor', 'administrator' ],
		'has_published_posts' => true,
		'number'              => 12,
	] );
?>
<main id="main" class="site-main about-page" role="main">

	<!-- Page Hero -->
	<?php if ( has_post_thumbnail() ) : ?>
	<div class="page-hero" style="background-image:url(<?php echo esc_url( get_the_post_thumbnail_url( null, 'sef-banner' ) ); ?>)">
		<div class="page-hero-overlay"></div>
		<div class="container">
			<h1 class="page-hero-title"><?php the_title(); ?></h1>
		</div>
	</div>
	<?php else : ?>
	<div class="page-hero-simple">
		<div class="container"><h1 class="page-title"><?php the_title(); ?></h1></div>
	</div>
	<?php endif; ?>

	<div class="container">

		<!-- Mission Statement -->
		<?php if ( get_the_content() ) : ?>
		<section class="about-mission sef-section">
			<div class="about-mission-inner">
				<h2 class="section-title"><?php esc_html_e( 'ہمارا مشن', SEF_TEXT_DOMAIN ); ?></h2>
				<div class="post-content mission-content">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<!-- Our Values -->
		<?php if ( $values ) : ?>
		<section class="about-values sef-section" aria-labelledby="values-title">
			<h2 class="section-title" id="values-title" style="text-align:center;"><?php esc_html_e( 'ہماری اقدار', SEF_TEXT_DOMAIN ); ?></h2>
			<div class="values-grid grid grid--4">
				<?php foreach ( $values as $v ) : ?>
				<div class="value-card">
					<span class="value-icon" aria-hidden="true"><?php echo esc_html( $v['icon'] ?? '✦' ); ?></span>
					<h3 class="value-title"><?php echo esc_html( $v['title'] ?? '' ); ?></h3>
					<p class="value-desc"><?php echo esc_html( $v['description'] ?? '' ); ?></p>
				</div>
				<?php endforeach; ?>
			</div>
		</section>
		<?php endif; ?>

		<!-- Our Team -->
		<?php if ( $authors ) : ?>
		<section class="about-team sef-section" aria-labelledby="team-title">
			<h2 class="section-title" id="team-title" style="text-align:center;"><?php esc_html_e( 'ہماری ٹیم', SEF_TEXT_DOMAIN ); ?></h2>
			<div class="team-grid grid grid--4">
				<?php foreach ( $authors as $member ) :
					$avatar = get_avatar_url( $member->ID, [ 'size' => 120 ] );
					$bio    = $member->description;
				?>
				<div class="team-card">
					<img src="<?php echo esc_url( $avatar ); ?>" alt="<?php echo esc_attr( $member->display_name ); ?>" width="120" height="120" loading="lazy" class="team-avatar">
					<h3 class="team-name"><?php echo esc_html( $member->display_name ); ?></h3>
					<?php if ( $bio ) : ?>
					<p class="team-bio"><?php echo esc_html( wp_trim_words( $bio, 15, '…' ) ); ?></p>
					<?php endif; ?>
					<a href="<?php echo esc_url( get_author_posts_url( $member->ID ) ); ?>" class="btn btn--outline btn--sm"><?php esc_html_e( 'مضامین', SEF_TEXT_DOMAIN ); ?></a>
				</div>
				<?php endforeach; ?>
			</div>
		</section>
		<?php endif; ?>

		<!-- Contact CTA -->
		<section class="about-cta sef-section" style="text-align:center;">
			<h2><?php esc_html_e( 'رابطہ کریں', SEF_TEXT_DOMAIN ); ?></h2>
			<p><?php esc_html_e( 'آپ کے سوالات اور تجاویز کا ہم خیرمقدم کرتے ہیں۔', SEF_TEXT_DOMAIN ); ?></p>
			<?php
			$contact_page = get_page_by_path( 'contact' );
			$contact_url  = $contact_page ? get_permalink( $contact_page->ID ) : home_url( '/' );
			?>
			<a href="<?php echo esc_url( $contact_url ); ?>" class="btn btn--primary btn--lg">
				<?php esc_html_e( 'رابطہ کریں', SEF_TEXT_DOMAIN ); ?>
			</a>
		</section>

	</div>
</main>

<?php endwhile; get_footer(); ?>
