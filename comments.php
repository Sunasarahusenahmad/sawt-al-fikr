<?php
/**
 * Comments Template — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>

	<h2 class="comments-title">
		<?php
		$comment_count = get_comments_number();
		printf(
			/* translators: %d comment count */
			esc_html( _n( '%d تبصرہ', '%d تبصرے', $comment_count, SEF_TEXT_DOMAIN ) ),
			esc_html( number_format_i18n( $comment_count ) )
		);
		?>
	</h2>

	<ol class="comment-list">
		<?php
		wp_list_comments( [
			'style'       => 'ol',
			'short_ping'  => true,
			'avatar_size' => 56,
			'callback'    => 'sef_comment_template',
		] );
		?>
	</ol>

	<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
	<nav class="comment-navigation" aria-label="<?php esc_attr_e( 'Comment Navigation', SEF_TEXT_DOMAIN ); ?>">
		<div class="nav-previous"><?php previous_comments_link( __( '← پرانے تبصرے', SEF_TEXT_DOMAIN ) ); ?></div>
		<div class="nav-next"><?php next_comments_link( __( 'نئے تبصرے →', SEF_TEXT_DOMAIN ) ); ?></div>
	</nav>
	<?php endif; ?>

	<?php endif; // have_comments() ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
	<p class="no-comments"><?php esc_html_e( 'تبصرے بند ہیں۔', SEF_TEXT_DOMAIN ); ?></p>
	<?php endif; ?>

	<?php
	comment_form( [
		'title_reply'          => __( 'تبصرہ کریں', SEF_TEXT_DOMAIN ),
		'title_reply_before'   => '<h2 id="reply-title" class="comment-reply-title">',
		'title_reply_after'    => '</h2>',
		'cancel_reply_link'    => __( 'منسوخ کریں', SEF_TEXT_DOMAIN ),
		'label_submit'         => __( 'تبصرہ شائع کریں', SEF_TEXT_DOMAIN ),
		'class_submit'         => 'btn btn--primary',
		'comment_notes_before' => '',
		'fields'               => [
			'author' => '<div class="comment-form-row"><div class="comment-form-col"><label for="author">' . __( 'نام', SEF_TEXT_DOMAIN ) . ' <span class="required" aria-hidden="true">*</span></label><input id="author" name="author" type="text" class="form-input" required autocomplete="name"></div>',
			'email'  => '<div class="comment-form-col"><label for="email">' . __( 'ای میل', SEF_TEXT_DOMAIN ) . ' <span class="required" aria-hidden="true">*</span></label><input id="email" name="email" type="email" class="form-input" required autocomplete="email"></div></div>',
			'url'    => '',
		],
		'comment_field'        => '<div class="comment-form-row"><label for="comment">' . __( 'تبصرہ', SEF_TEXT_DOMAIN ) . ' <span class="required" aria-hidden="true">*</span></label><textarea id="comment" name="comment" class="form-textarea" required rows="6"></textarea></div>',
	] );
	?>

</section><!-- #comments -->

<?php
// Custom comment template callback
function sef_comment_template( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment-item', $comment ); ?>>
		<div class="comment-body">
			<div class="comment-meta">
				<div class="comment-author-avatar">
					<?php echo get_avatar( $comment, 56, '', '', [ 'class' => 'comment-avatar' ] ); ?>
				</div>
				<div class="comment-author-info">
					<span class="comment-author-name"><?php comment_author(); ?></span>
					<time class="comment-date" datetime="<?php comment_date( 'c' ); ?>"><?php comment_date( 'd F Y' ); ?></time>
				</div>
				<div class="comment-actions">
					<?php
					comment_reply_link( array_merge( $args, [
						'add_below' => 'div-comment',
						'depth'     => $depth,
						'max_depth' => $args['max_depth'],
						'before'    => '<span class="reply-link">',
						'after'     => '</span>',
					] ) );
					?>
				</div>
			</div>

			<?php if ( '0' === $comment->comment_approved ) : ?>
			<p class="comment-awaiting-moderation"><?php esc_html_e( 'آپ کا تبصرہ منتظرِ نظرثانی ہے۔', SEF_TEXT_DOMAIN ); ?></p>
			<?php endif; ?>

			<div class="comment-content" id="div-comment-<?php comment_ID(); ?>">
				<?php comment_text(); ?>
			</div>
		</div>
	<?php
}
