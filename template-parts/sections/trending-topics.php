<?php
/**
 * Trending Topics Bar — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

$tags = get_tags( [ 'number' => 20, 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true ] );
$cats = get_terms( [ 'taxonomy' => 'islamic_category', 'number' => 10, 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true ] );

if ( empty( $tags ) && empty( $cats ) ) return;
?>

<div class="trending-topics-bar" aria-label="<?php esc_attr_e( 'Trending Topics', SEF_TEXT_DOMAIN ); ?>">
	<div class="container">
		<div class="trending-inner">
			<span class="trending-label"><?php esc_html_e( 'مشہور:', SEF_TEXT_DOMAIN ); ?></span>
			<div class="trending-scroll" role="list">
				<?php foreach ( $cats as $cat ) : ?>
				<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="trending-pill" role="listitem">
					<?php echo esc_html( $cat->name ); ?>
					<span class="trending-count"><?php echo esc_html( number_format_i18n( $cat->count ) ); ?></span>
				</a>
				<?php endforeach; ?>
				<?php foreach ( $tags as $tag ) : ?>
				<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="trending-pill trending-pill--tag" role="listitem">
					#<?php echo esc_html( $tag->name ); ?>
				</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
