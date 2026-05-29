<?php
/**
 * Single Q&A Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
get_header();
while ( have_posts() ) : the_post();
	$post_id    = get_the_ID();
	$questioner = get_post_meta( $post_id, '_sef_questioner_name', true );
	$answer_by  = get_post_meta( $post_id, '_sef_answer_by', true );
	$q_summary  = get_post_meta( $post_id, '_sef_question_summary', true );
	$lang       = sef_get_language( $post_id );
	$share      = sef_social_share_links( $post_id );
	sef_increment_post_views( $post_id );
?>
<main id="main" class="site-main single-qna-main" role="main">
<div class="container container--narrow">

	<?php echo wp_kses_post( sef_get_breadcrumb() ); ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article single-qna' ); ?> lang="<?php echo esc_attr( $lang ); ?>">

		<header class="entry-header">
			<span class="badge badge--primary"><?php esc_html_e( 'سوال و جواب', SEF_TEXT_DOMAIN ); ?></span>
		</header>

		<!-- Question Box -->
		<div class="qna-question-box" role="region" aria-label="<?php esc_attr_e( 'Question', SEF_TEXT_DOMAIN ); ?>">
			<div class="question-icon" aria-hidden="true">؟</div>
			<div class="question-body">
				<h1 class="entry-title question-title"><?php the_title(); ?></h1>
				<?php if ( $q_summary ) : ?>
				<p class="question-summary" lang="ur"><?php echo esc_html( $q_summary ); ?></p>
				<?php endif; ?>
				<?php if ( $questioner ) : ?>
				<p class="questioner-name"><?php esc_html_e( 'سائل:', SEF_TEXT_DOMAIN ); ?> <span><?php echo esc_html( $questioner ); ?></span></p>
				<?php endif; ?>
			</div>
		</div>

		<!-- Answer -->
		<div class="qna-answer" role="region" aria-label="<?php esc_attr_e( 'Answer', SEF_TEXT_DOMAIN ); ?>">
			<?php if ( $answer_by ) : ?>
			<div class="answer-by">
				<strong><?php esc_html_e( 'جواب:', SEF_TEXT_DOMAIN ); ?></strong>
				<span><?php echo esc_html( $answer_by ); ?></span>
			</div>
			<?php endif; ?>
			<div class="entry-content post-content"><?php the_content(); ?></div>
		</div>

		<div class="entry-meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd F Y' ) ); ?></time>
		</div>

		<div class="entry-share">
			<a href="<?php echo esc_url( $share['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-btn--whatsapp"><?php esc_html_e( 'شیئر', SEF_TEXT_DOMAIN ); ?></a>
			<a href="<?php echo esc_url( $share['telegram'] ); ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-btn--telegram"><?php esc_html_e( 'ٹیلیگرام', SEF_TEXT_DOMAIN ); ?></a>
			<button class="share-btn js-copy-link" data-url="<?php echo esc_attr( get_permalink() ); ?>"><?php esc_html_e( 'لنک کاپی', SEF_TEXT_DOMAIN ); ?></button>
		</div>

		<?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
	</article>

</div>
</main>
<?php endwhile; get_footer(); ?>
