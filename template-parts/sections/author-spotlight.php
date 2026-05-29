<?php
/**
 * Author Spotlight Section — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

// Get authors with most published posts
$authors = get_users( [
	'role__in'   => [ 'author', 'editor', 'administrator' ],
	'orderby'    => 'post_count',
	'order'      => 'DESC',
	'number'     => 4,
	'has_published_posts' => true,
] );

if ( ! $authors ) return;
?>

<section class="sef-section author-spotlight sef-section--beige" aria-labelledby="authors-title">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title" id="authors-title">
				<?php esc_html_e( 'ہمارے', SEF_TEXT_DOMAIN ); ?> <span><?php esc_html_e( 'مصنفین', SEF_TEXT_DOMAIN ); ?></span>
			</h2>
		</div>

		<div class="authors-grid grid grid--4">
			<?php foreach ( $authors as $author ) :
				$post_count  = count_user_posts( $author->ID, 'post', true );
				$avatar_url  = get_avatar_url( $author->ID, [ 'size' => 120 ] );
				$bio         = $author->description;
				$author_link = get_author_posts_url( $author->ID );
			?>
			<article class="author-card">
				<a href="<?php echo esc_url( $author_link ); ?>" class="author-card-avatar-link">
					<img
						src="<?php echo esc_url( $avatar_url ); ?>"
						alt="<?php echo esc_attr( $author->display_name ); ?>"
						width="120"
						height="120"
						loading="lazy"
						class="author-card-avatar"
					>
				</a>
				<div class="author-card-body">
					<h3 class="author-card-name">
						<a href="<?php echo esc_url( $author_link ); ?>"><?php echo esc_html( $author->display_name ); ?></a>
					</h3>
					<?php if ( $bio ) : ?>
					<p class="author-card-bio"><?php echo esc_html( wp_trim_words( $bio, 15, '…' ) ); ?></p>
					<?php endif; ?>
					<div class="author-card-meta">
						<span class="author-post-count">
							<?php printf(
								/* translators: %d: number of posts */
								esc_html( _n( '%d مضمون', '%d مضامین', $post_count, SEF_TEXT_DOMAIN ) ),
								esc_html( number_format_i18n( $post_count ) )
							); ?>
						</span>
					</div>
					<a href="<?php echo esc_url( $author_link ); ?>" class="btn btn--outline btn--sm author-card-btn">
						<?php esc_html_e( 'مضامین دیکھیں', SEF_TEXT_DOMAIN ); ?>
					</a>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
