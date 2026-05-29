<?php
/**
 * Fatwa Card — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
$post_id   = get_the_ID();
$fatwa_num = get_post_meta( $post_id, '_sef_fatwa_number', true );
$scholar   = get_post_meta( $post_id, '_sef_scholar_name', true );
$lang      = sef_get_language( $post_id );
?>
<article <?php post_class( 'post-card fatwa-card' ); ?> lang="<?php echo esc_attr( $lang ); ?>">
	<?php if ( has_post_thumbnail() ) : ?>
	<div class="post-card-image">
		<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'sef-card', [ 'loading' => 'lazy' ] ); ?></a>
		<span class="badge badge--primary"><?php esc_html_e( 'فتویٰ', SEF_TEXT_DOMAIN ); ?></span>
	</div>
	<?php endif; ?>
	<div class="post-card-body">
		<?php if ( $fatwa_num ) : ?><span class="fatwa-num badge badge--muted">#<?php echo esc_html( $fatwa_num ); ?></span><?php endif; ?>
		<h3 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $scholar ) : ?><p class="fatwa-scholar-name"><?php echo esc_html( $scholar ); ?></p><?php endif; ?>
		<div class="post-card-meta">
			<span class="card-date"><?php the_date(); ?></span>
			<span class="card-reading-time"><?php echo esc_html( sef_get_reading_time( $post_id ) ); ?></span>
		</div>
	</div>
</article>
