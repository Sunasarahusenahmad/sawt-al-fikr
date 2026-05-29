<?php
/**
 * Widgets — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

// ============================================================
// Register Widget Areas
// ============================================================
function sef_register_widget_areas() {
	$sidebars = [
		[ 'id' => 'sidebar-primary', 'name' => __( 'Primary Sidebar', SEF_TEXT_DOMAIN ) ],
		[ 'id' => 'sidebar-single',  'name' => __( 'Single Post Sidebar', SEF_TEXT_DOMAIN ) ],
		[ 'id' => 'footer-1',        'name' => __( 'Footer Column 1', SEF_TEXT_DOMAIN ) ],
		[ 'id' => 'footer-2',        'name' => __( 'Footer Column 2', SEF_TEXT_DOMAIN ) ],
		[ 'id' => 'footer-3',        'name' => __( 'Footer Column 3', SEF_TEXT_DOMAIN ) ],
		[ 'id' => 'before-footer',   'name' => __( 'Before Footer (Full Width)', SEF_TEXT_DOMAIN ) ],
	];

	foreach ( $sidebars as $sb ) {
		register_sidebar( [
			'id'            => $sb['id'],
			'name'          => $sb['name'],
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		] );
	}
}
add_action( 'widgets_init', 'sef_register_widget_areas' );

// ============================================================
// Register All Custom Widgets
// ============================================================
function sef_register_custom_widgets() {
	$widgets = [
		'SEF_Latest_Posts_Widget',
		'SEF_Trending_Widget',
		'SEF_Hadith_Widget',
		'SEF_Ayah_Widget',
		'SEF_Social_Follow_Widget',
		'SEF_Newsletter_Widget',
		'SEF_Author_Widget',
		'SEF_Audio_Widget',
		'SEF_Ad_Widget',
	];
	foreach ( $widgets as $widget ) {
		register_widget( $widget );
	}
}
add_action( 'widgets_init', 'sef_register_custom_widgets' );

// ============================================================
// 1. Latest Posts Widget
// ============================================================
class SEF_Latest_Posts_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'sef_latest_posts', __( 'SEF: Latest Posts', SEF_TEXT_DOMAIN ), [
			'description' => __( 'Show latest posts with thumbnail', SEF_TEXT_DOMAIN ),
		] );
	}

	public function widget( $args, $instance ) {
		$title      = apply_filters( 'widget_title', $instance['title'] ?? __( 'تازہ مضامین', SEF_TEXT_DOMAIN ) );
		$count      = (int) ( $instance['count'] ?? 5 );
		$post_type  = sanitize_text_field( $instance['post_type'] ?? 'post' );

		echo $args['before_widget']; // phpcs:ignore
		if ( $title ) echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore

		$query = new WP_Query( [
			'post_type'      => $post_type,
			'posts_per_page' => $count,
			'no_found_rows'  => true,
		] );

		if ( $query->have_posts() ) :
			echo '<ul class="widget-posts-list">';
			while ( $query->have_posts() ) : $query->the_post();
				echo '<li class="widget-post-item">';
				if ( has_post_thumbnail() ) :
					echo '<a href="' . esc_url( get_permalink() ) . '" class="widget-post-thumb">';
					the_post_thumbnail( 'sef-thumbnail', [ 'loading' => 'lazy' ] );
					echo '</a>';
				endif;
				echo '<div class="widget-post-info">';
				echo '<a href="' . esc_url( get_permalink() ) . '" class="widget-post-title">' . esc_html( get_the_title() ) . '</a>';
				echo '<span class="widget-post-date">' . esc_html( get_the_date() ) . '</span>';
				echo '</div></li>';
			endwhile;
			echo '</ul>';
			wp_reset_postdata();
		endif;

		echo $args['after_widget']; // phpcs:ignore
	}

	public function form( $instance ) {
		$title     = $instance['title'] ?? __( 'تازہ مضامین', SEF_TEXT_DOMAIN );
		$count     = (int) ( $instance['count'] ?? 5 );
		$post_type = $instance['post_type'] ?? 'post';
		?>
		<p><label><?php esc_html_e( 'Title:', SEF_TEXT_DOMAIN ); ?><input class="widefat" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $title ); ?>"></label></p>
		<p><label><?php esc_html_e( 'Count:', SEF_TEXT_DOMAIN ); ?><input type="number" class="tiny-text" name="<?php echo esc_attr( $this->get_field_name( 'count' ) ); ?>" value="<?php echo esc_attr( $count ); ?>" min="1" max="20"></label></p>
		<p><label><?php esc_html_e( 'Post Type:', SEF_TEXT_DOMAIN ); ?>
			<select name="<?php echo esc_attr( $this->get_field_name( 'post_type' ) ); ?>">
				<option value="post" <?php selected( $post_type, 'post' ); ?>><?php esc_html_e( 'Posts', SEF_TEXT_DOMAIN ); ?></option>
				<option value="fatwa" <?php selected( $post_type, 'fatwa' ); ?>><?php esc_html_e( 'Fatawa', SEF_TEXT_DOMAIN ); ?></option>
				<option value="qna" <?php selected( $post_type, 'qna' ); ?>><?php esc_html_e( 'Q&A', SEF_TEXT_DOMAIN ); ?></option>
				<option value="audio_lecture" <?php selected( $post_type, 'audio_lecture' ); ?>><?php esc_html_e( 'Audio Lectures', SEF_TEXT_DOMAIN ); ?></option>
			</select>
		</label></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return [
			'title'     => sanitize_text_field( $new_instance['title'] ),
			'count'     => absint( $new_instance['count'] ),
			'post_type' => sanitize_text_field( $new_instance['post_type'] ),
		];
	}
}

// ============================================================
// 2. Trending Posts Widget
// ============================================================
class SEF_Trending_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'sef_trending', __( 'SEF: Trending Posts', SEF_TEXT_DOMAIN ), [
			'description' => __( 'Show top posts by view count', SEF_TEXT_DOMAIN ),
		] );
	}

	public function widget( $args, $instance ) {
		$title = apply_filters( 'widget_title', $instance['title'] ?? __( 'مشہور مضامین', SEF_TEXT_DOMAIN ) );
		$count = (int) ( $instance['count'] ?? 5 );

		echo $args['before_widget']; // phpcs:ignore
		if ( $title ) echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore

		$query = new WP_Query( [
			'post_type'      => 'post',
			'posts_per_page' => $count,
			'meta_key'       => '_post_views_count', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		] );

		if ( $query->have_posts() ) :
			echo '<ol class="widget-trending-list">';
			$i = 1;
			while ( $query->have_posts() ) : $query->the_post();
				echo '<li class="widget-trending-item">';
				echo '<span class="trending-num">' . esc_html( $i++ ) . '</span>';
				echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
				echo '<span class="trending-views">' . esc_html( sef_get_post_views() ) . '</span>';
				echo '</li>';
			endwhile;
			echo '</ol>';
			wp_reset_postdata();
		endif;

		echo $args['after_widget']; // phpcs:ignore
	}

	public function form( $instance ) {
		$title = $instance['title'] ?? __( 'مشہور مضامین', SEF_TEXT_DOMAIN );
		$count = (int) ( $instance['count'] ?? 5 );
		?>
		<p><label><?php esc_html_e( 'Title:', SEF_TEXT_DOMAIN ); ?><input class="widefat" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $title ); ?>"></label></p>
		<p><label><?php esc_html_e( 'Count:', SEF_TEXT_DOMAIN ); ?><input type="number" class="tiny-text" name="<?php echo esc_attr( $this->get_field_name( 'count' ) ); ?>" value="<?php echo esc_attr( $count ); ?>" min="1" max="10"></label></p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		return [
			'title' => sanitize_text_field( $new_instance['title'] ),
			'count' => absint( $new_instance['count'] ),
		];
	}
}

// ============================================================
// 3. Hadith Widget
// ============================================================
class SEF_Hadith_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'sef_hadith', __( 'SEF: Daily Hadith', SEF_TEXT_DOMAIN ), [
			'description' => __( 'Shows the latest daily hadith', SEF_TEXT_DOMAIN ),
		] );
	}

	public function widget( $args, $instance ) {
		$title = apply_filters( 'widget_title', $instance['title'] ?? __( 'حدیث روز', SEF_TEXT_DOMAIN ) );

		echo $args['before_widget']; // phpcs:ignore
		if ( $title ) echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore

		$hadith = get_posts( [
			'post_type'      => 'daily_hadith',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
		] );

		if ( $hadith ) {
			$h      = $hadith[0];
			$arabic = get_post_meta( $h->ID, '_sef_hadith_arabic', true );
			$urdu   = get_post_meta( $h->ID, '_sef_hadith_urdu', true );
			$source = get_post_meta( $h->ID, '_sef_hadith_source', true );
			?>
			<div class="widget-hadith">
				<?php if ( $arabic ) : ?>
					<p class="hadith-arabic" lang="ar"><?php echo esc_html( $arabic ); ?></p>
				<?php endif; ?>
				<?php if ( $urdu ) : ?>
					<p class="hadith-urdu" lang="ur"><?php echo esc_html( $urdu ); ?></p>
				<?php endif; ?>
				<?php if ( $source ) : ?>
					<cite class="hadith-source"><?php echo esc_html( $source ); ?></cite>
				<?php endif; ?>
			</div>
			<?php
		}

		echo $args['after_widget']; // phpcs:ignore
	}

	public function form( $instance ) {
		$title = $instance['title'] ?? __( 'حدیث روز', SEF_TEXT_DOMAIN );
		echo '<p><label>' . esc_html__( 'Title:', SEF_TEXT_DOMAIN ) . '<input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . esc_attr( $title ) . '"></label></p>';
	}

	public function update( $new_instance, $old_instance ) {
		return [ 'title' => sanitize_text_field( $new_instance['title'] ) ];
	}
}

// ============================================================
// 4. Ayah Widget
// ============================================================
class SEF_Ayah_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'sef_ayah', __( 'SEF: Daily Ayah', SEF_TEXT_DOMAIN ), [
			'description' => __( 'Shows the latest daily Quran verse', SEF_TEXT_DOMAIN ),
		] );
	}

	public function widget( $args, $instance ) {
		$title = apply_filters( 'widget_title', $instance['title'] ?? __( 'آیت روز', SEF_TEXT_DOMAIN ) );

		echo $args['before_widget']; // phpcs:ignore
		if ( $title ) echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore

		$ayah = get_posts( [ 'post_type' => 'daily_ayah', 'posts_per_page' => 1, 'post_status' => 'publish' ] );
		if ( $ayah ) {
			$a       = $ayah[0];
			$arabic  = get_post_meta( $a->ID, '_sef_ayah_arabic', true );
			$urdu    = get_post_meta( $a->ID, '_sef_ayah_urdu', true );
			$surah   = get_post_meta( $a->ID, '_sef_surah_name', true );
			$aya_num = get_post_meta( $a->ID, '_sef_ayah_number', true );
			?>
			<div class="widget-ayah">
				<?php if ( $arabic ) : ?>
					<p class="ayah-arabic" lang="ar"><?php echo esc_html( $arabic ); ?></p>
				<?php endif; ?>
				<?php if ( $urdu ) : ?>
					<p class="ayah-urdu" lang="ur"><?php echo esc_html( $urdu ); ?></p>
				<?php endif; ?>
				<?php if ( $surah ) : ?>
					<cite class="ayah-ref"><?php echo esc_html( $surah ); ?><?php if ( $aya_num ) echo ' : ' . esc_html( $aya_num ); ?></cite>
				<?php endif; ?>
			</div>
			<?php
		}

		echo $args['after_widget']; // phpcs:ignore
	}

	public function form( $instance ) {
		$title = $instance['title'] ?? __( 'آیت روز', SEF_TEXT_DOMAIN );
		echo '<p><label>' . esc_html__( 'Title:', SEF_TEXT_DOMAIN ) . '<input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . esc_attr( $title ) . '"></label></p>';
	}

	public function update( $new_instance, $old_instance ) {
		return [ 'title' => sanitize_text_field( $new_instance['title'] ) ];
	}
}

// ============================================================
// 5. Social Follow Widget
// ============================================================
class SEF_Social_Follow_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'sef_social', __( 'SEF: Social Follow', SEF_TEXT_DOMAIN ), [
			'description' => __( 'Social media links grid', SEF_TEXT_DOMAIN ),
		] );
	}

	public function widget( $args, $instance ) {
		$title = apply_filters( 'widget_title', $instance['title'] ?? __( 'ہمیں فالو کریں', SEF_TEXT_DOMAIN ) );

		echo $args['before_widget']; // phpcs:ignore
		if ( $title ) echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore

		$socials = [
			'whatsapp' => [ 'label' => 'WhatsApp', 'url' => 'https://wa.me/' . get_theme_mod( 'sef_whatsapp_number', '' ), 'icon' => '💬' ],
			'telegram' => [ 'label' => 'Telegram', 'url' => get_theme_mod( 'sef_telegram_link', '' ), 'icon' => '✈️' ],
			'youtube'  => [ 'label' => 'YouTube',  'url' => get_theme_mod( 'sef_youtube_link', '' ), 'icon' => '▶️' ],
			'facebook' => [ 'label' => 'Facebook', 'url' => get_theme_mod( 'sef_facebook_link', '' ), 'icon' => '📘' ],
			'twitter'  => [ 'label' => 'Twitter',  'url' => get_theme_mod( 'sef_twitter_link', '' ), 'icon' => '🐦' ],
		];

		echo '<div class="widget-social-links">';
		foreach ( $socials as $key => $s ) {
			if ( ! $s['url'] ) continue;
			echo '<a href="' . esc_url( $s['url'] ) . '" class="social-link social-link--' . esc_attr( $key ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $s['label'] ) . '">' . esc_html( $s['icon'] ) . ' ' . esc_html( $s['label'] ) . '</a>';
		}
		echo '</div>';

		echo $args['after_widget']; // phpcs:ignore
	}

	public function form( $instance ) {
		$title = $instance['title'] ?? __( 'ہمیں فالو کریں', SEF_TEXT_DOMAIN );
		echo '<p><label>' . esc_html__( 'Title:', SEF_TEXT_DOMAIN ) . '<input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . esc_attr( $title ) . '"></label></p>';
		echo '<p>' . esc_html__( 'Social links are pulled from Theme Customizer > Contact & Social.', SEF_TEXT_DOMAIN ) . '</p>';
	}

	public function update( $new_instance, $old_instance ) {
		return [ 'title' => sanitize_text_field( $new_instance['title'] ) ];
	}
}

// ============================================================
// 6. Newsletter Widget
// ============================================================
class SEF_Newsletter_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'sef_newsletter', __( 'SEF: Newsletter', SEF_TEXT_DOMAIN ), [
			'description' => __( 'Inline newsletter subscription form', SEF_TEXT_DOMAIN ),
		] );
	}

	public function widget( $args, $instance ) {
		$title = apply_filters( 'widget_title', $instance['title'] ?? __( 'نیوزلیٹر', SEF_TEXT_DOMAIN ) );

		echo $args['before_widget']; // phpcs:ignore
		if ( $title ) echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore

		?>
		<div class="widget-newsletter">
			<form class="sef-newsletter-form widget-form" data-nonce="<?php echo esc_attr( wp_create_nonce( 'sef_newsletter_nonce' ) ); ?>">
				<input type="text" name="name" placeholder="<?php esc_attr_e( 'آپ کا نام', SEF_TEXT_DOMAIN ); ?>" required class="form-input" style="margin-bottom:8px;">
				<input type="email" name="email" placeholder="<?php esc_attr_e( 'ای میل ایڈریس', SEF_TEXT_DOMAIN ); ?>" required class="form-input" style="margin-bottom:8px;">
				<input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off">
				<button type="submit" class="btn btn--primary" style="width:100%"><?php esc_html_e( 'سبسکرائب کریں', SEF_TEXT_DOMAIN ); ?></button>
				<p class="newsletter-msg" style="margin-top:8px;font-size:0.85em;"></p>
			</form>
		</div>
		<?php

		echo $args['after_widget']; // phpcs:ignore
	}

	public function form( $instance ) {
		$title = $instance['title'] ?? __( 'نیوزلیٹر', SEF_TEXT_DOMAIN );
		echo '<p><label>' . esc_html__( 'Title:', SEF_TEXT_DOMAIN ) . '<input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . esc_attr( $title ) . '"></label></p>';
	}

	public function update( $new_instance, $old_instance ) {
		return [ 'title' => sanitize_text_field( $new_instance['title'] ) ];
	}
}

// ============================================================
// 7. Author Widget
// ============================================================
class SEF_Author_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'sef_author', __( 'SEF: Author Info', SEF_TEXT_DOMAIN ), [
			'description' => __( 'Show a specific author\'s info', SEF_TEXT_DOMAIN ),
		] );
	}

	public function widget( $args, $instance ) {
		$author_id = (int) ( $instance['author_id'] ?? 0 );
		if ( ! $author_id ) return;

		$user = get_userdata( $author_id );
		if ( ! $user ) return;

		$title = apply_filters( 'widget_title', $instance['title'] ?? __( 'مصنف', SEF_TEXT_DOMAIN ) );

		echo $args['before_widget']; // phpcs:ignore
		if ( $title ) echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore

		?>
		<div class="widget-author">
			<img src="<?php echo esc_url( sef_get_author_avatar_url( $author_id, 80 ) ); ?>" alt="<?php echo esc_attr( $user->display_name ); ?>" width="80" height="80" loading="lazy" class="widget-author-avatar">
			<h4 class="widget-author-name"><?php echo esc_html( $user->display_name ); ?></h4>
			<?php if ( $user->description ) : ?>
				<p class="widget-author-bio"><?php echo esc_html( wp_trim_words( $user->description, 20 ) ); ?></p>
			<?php endif; ?>
			<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" class="btn btn--outline btn--sm"><?php esc_html_e( 'مضامین دیکھیں', SEF_TEXT_DOMAIN ); ?></a>
		</div>
		<?php

		echo $args['after_widget']; // phpcs:ignore
	}

	public function form( $instance ) {
		$author_id = (int) ( $instance['author_id'] ?? 0 );
		echo '<p><label>' . esc_html__( 'Author ID:', SEF_TEXT_DOMAIN ) . '<input type="number" class="widefat" name="' . esc_attr( $this->get_field_name( 'author_id' ) ) . '" value="' . esc_attr( $author_id ) . '"></label></p>';
	}

	public function update( $new_instance, $old_instance ) {
		return [ 'author_id' => absint( $new_instance['author_id'] ) ];
	}
}

// ============================================================
// 8. Audio Lectures Widget
// ============================================================
class SEF_Audio_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'sef_audio', __( 'SEF: Latest Audio Lectures', SEF_TEXT_DOMAIN ), [
			'description' => __( 'Show latest audio lectures', SEF_TEXT_DOMAIN ),
		] );
	}

	public function widget( $args, $instance ) {
		$title = apply_filters( 'widget_title', $instance['title'] ?? __( 'آڈیو لیکچرز', SEF_TEXT_DOMAIN ) );
		$count = (int) ( $instance['count'] ?? 5 );

		echo $args['before_widget']; // phpcs:ignore
		if ( $title ) echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore

		$query = new WP_Query( [ 'post_type' => 'audio_lecture', 'posts_per_page' => $count, 'no_found_rows' => true ] );

		if ( $query->have_posts() ) :
			echo '<ul class="widget-audio-list">';
			while ( $query->have_posts() ) : $query->the_post();
				$duration = get_post_meta( get_the_ID(), '_sef_audio_duration', true );
				$speaker  = get_post_meta( get_the_ID(), '_sef_speaker', true );
				echo '<li class="widget-audio-item">';
				echo '<span class="audio-icon">🎙</span>';
				echo '<div class="audio-info">';
				echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
				if ( $speaker ) echo '<span class="audio-speaker">' . esc_html( $speaker ) . '</span>';
				if ( $duration ) echo '<span class="audio-duration">' . esc_html( $duration ) . '</span>';
				echo '</div></li>';
			endwhile;
			echo '</ul>';
			wp_reset_postdata();
		endif;

		echo $args['after_widget']; // phpcs:ignore
	}

	public function form( $instance ) {
		$title = $instance['title'] ?? __( 'آڈیو لیکچرز', SEF_TEXT_DOMAIN );
		$count = (int) ( $instance['count'] ?? 5 );
		echo '<p><label>' . esc_html__( 'Title:', SEF_TEXT_DOMAIN ) . '<input class="widefat" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" value="' . esc_attr( $title ) . '"></label></p>';
		echo '<p><label>' . esc_html__( 'Count:', SEF_TEXT_DOMAIN ) . '<input type="number" class="tiny-text" name="' . esc_attr( $this->get_field_name( 'count' ) ) . '" value="' . esc_attr( $count ) . '" min="1" max="10"></label></p>';
	}

	public function update( $new_instance, $old_instance ) {
		return [ 'title' => sanitize_text_field( $new_instance['title'] ), 'count' => absint( $new_instance['count'] ) ];
	}
}

// ============================================================
// 9. Ad Widget
// ============================================================
class SEF_Ad_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'sef_ad', __( 'SEF: Advertisement', SEF_TEXT_DOMAIN ), [
			'description' => __( 'Paste raw HTML/script for ad code', SEF_TEXT_DOMAIN ),
		] );
	}

	public function widget( $args, $instance ) {
		$ad_code = $instance['ad_code'] ?? '';
		if ( ! $ad_code || ! get_theme_mod( 'sef_ads_enabled', false ) ) return;
		echo $args['before_widget']; // phpcs:ignore
		echo $ad_code; // phpcs:ignore WordPress.Security.EscapeOutput — admin-set ad code
		echo $args['after_widget']; // phpcs:ignore
	}

	public function form( $instance ) {
		$ad_code = $instance['ad_code'] ?? '';
		echo '<p><label>' . esc_html__( 'Ad Code (HTML/Script):', SEF_TEXT_DOMAIN ) . '<textarea class="widefat" rows="5" name="' . esc_attr( $this->get_field_name( 'ad_code' ) ) . '">' . esc_textarea( $ad_code ) . '</textarea></label></p>';
	}

	public function update( $new_instance, $old_instance ) {
		return [ 'ad_code' => wp_kses_post( $new_instance['ad_code'] ) ];
	}
}
