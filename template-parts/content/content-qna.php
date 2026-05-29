<?php
/**
 * Q&A Card — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
$post_id   = get_the_ID();
$answer_by = get_post_meta( $post_id, '_sef_answer_by', true );
$lang      = sef_get_language( $post_id );
?>
<article <?php post_class( 'post-card qna-card' ); ?> lang="<?php echo esc_attr( $lang ); ?>">
	<div class="post-card-body">
		<span class="badge badge--primary"><?php esc_html_e( 'سوال و جواب', SEF_TEXT_DOMAIN ); ?></span>
		<div class="qna-card-q-icon" aria-hidden="true">؟</div>
		<h3 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $answer_by ) : ?><p class="qna-answer-by"><?php esc_html_e( 'جواب:', SEF_TEXT_DOMAIN ); ?> <?php echo esc_html( $answer_by ); ?></p><?php endif; ?>
		<div class="post-card-meta"><span class="card-date"><?php the_date(); ?></span></div>
	</div>
</article>
