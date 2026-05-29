<?php
/**
 * Meta Boxes — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */

defined( 'ABSPATH' ) || exit;

// ============================================================
// Register All Meta Boxes
// ============================================================
function sef_register_meta_boxes() {
	// Article Details — applied to post, fatwa, qna
	add_meta_box(
		'sef_article_details',
		__( 'مضمون کی تفصیلات — Article Details', SEF_TEXT_DOMAIN ),
		'sef_article_details_meta_box',
		[ 'post', 'fatwa', 'qna' ],
		'normal',
		'high'
	);

	// Audio Lecture Details
	add_meta_box(
		'sef_audio_details',
		__( 'آڈیو لیکچر — Audio Lecture Details', SEF_TEXT_DOMAIN ),
		'sef_audio_details_meta_box',
		'audio_lecture',
		'normal',
		'high'
	);

	// SEO Details — all post types
	add_meta_box(
		'sef_seo_details',
		__( 'SEO تفصیلات — SEO Details', SEF_TEXT_DOMAIN ),
		'sef_seo_meta_box',
		[ 'post', 'fatwa', 'qna', 'audio_lecture', 'islamic_quote', 'daily_hadith', 'daily_ayah' ],
		'normal',
		'default'
	);

	// Fatwa-specific fields
	add_meta_box(
		'sef_fatwa_details',
		__( 'فتویٰ کی تفصیلات', SEF_TEXT_DOMAIN ),
		'sef_fatwa_details_meta_box',
		'fatwa',
		'normal',
		'high'
	);

	// Q&A specific fields
	add_meta_box(
		'sef_qna_details',
		__( 'سوال و جواب کی تفصیلات', SEF_TEXT_DOMAIN ),
		'sef_qna_details_meta_box',
		'qna',
		'normal',
		'high'
	);

	// Daily Hadith fields
	add_meta_box(
		'sef_hadith_details',
		__( 'حدیث کی تفصیلات', SEF_TEXT_DOMAIN ),
		'sef_hadith_details_meta_box',
		'daily_hadith',
		'normal',
		'high'
	);

	// Daily Ayah fields
	add_meta_box(
		'sef_ayah_details',
		__( 'آیت کی تفصیلات', SEF_TEXT_DOMAIN ),
		'sef_ayah_details_meta_box',
		'daily_ayah',
		'normal',
		'high'
	);

	// Islamic Quote fields
	add_meta_box(
		'sef_quote_details',
		__( 'قول کی تفصیلات', SEF_TEXT_DOMAIN ),
		'sef_quote_details_meta_box',
		'islamic_quote',
		'normal',
		'high'
	);

	// Banner fields
	add_meta_box(
		'sef_banner_details',
		__( 'بینر کی تفصیلات', SEF_TEXT_DOMAIN ),
		'sef_banner_details_meta_box',
		'banner',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sef_register_meta_boxes' );

// ============================================================
// Article Details Meta Box
// ============================================================
function sef_article_details_meta_box( $post ) {
	wp_nonce_field( 'sef_article_meta_nonce', 'sef_article_nonce' );
	$language      = get_post_meta( $post->ID, '_sef_language', true ) ?: 'ur';
	$focus_keyword = get_post_meta( $post->ID, '_sef_focus_keyword', true );
	$reading_time  = get_post_meta( $post->ID, '_sef_reading_time_override', true );
	$views         = get_post_meta( $post->ID, '_post_views_count', true ) ?: 0;
	$is_hero       = get_post_meta( $post->ID, '_sef_is_hero', true );
	$is_featured   = get_post_meta( $post->ID, '_sef_is_featured', true );
	$references    = get_post_meta( $post->ID, '_sef_references', true ) ?: [];
	?>
	<style>
		.sef-meta-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px; }
		.sef-meta-field label { display:block; font-weight:600; margin-bottom:4px; font-size:13px; }
		.sef-meta-field input[type=text],
		.sef-meta-field select { width:100%; padding:6px 10px; border:1px solid #ddd; border-radius:4px; }
		.sef-repeater-row { display:flex; gap:8px; margin-bottom:8px; align-items:flex-start; }
		.sef-repeater-row input { flex:1; }
		.sef-add-ref { margin-top:8px; }
		.sef-views-display { background:#f5f5f5; padding:6px 12px; border-radius:4px; font-weight:700; font-size:16px; display:inline-block; }
	</style>

	<div class="sef-meta-grid">
		<div class="sef-meta-field">
			<label for="sef_language"><?php esc_html_e( 'Post Language / زبان', SEF_TEXT_DOMAIN ); ?></label>
			<select name="sef_language" id="sef_language">
				<option value="ur" <?php selected( $language, 'ur' ); ?>><?php esc_html_e( 'اردو (Urdu)', SEF_TEXT_DOMAIN ); ?></option>
				<option value="ar" <?php selected( $language, 'ar' ); ?>><?php esc_html_e( 'العربية (Arabic)', SEF_TEXT_DOMAIN ); ?></option>
				<option value="en" <?php selected( $language, 'en' ); ?>><?php esc_html_e( 'English', SEF_TEXT_DOMAIN ); ?></option>
			</select>
		</div>

		<div class="sef-meta-field">
			<label for="sef_focus_keyword"><?php esc_html_e( 'Focus Keyword / مرکزی لفظ', SEF_TEXT_DOMAIN ); ?></label>
			<input type="text" name="sef_focus_keyword" id="sef_focus_keyword" value="<?php echo esc_attr( $focus_keyword ); ?>">
		</div>

		<div class="sef-meta-field">
			<label for="sef_reading_time_override"><?php esc_html_e( 'Reading Time Override (minutes) — leave blank for auto', SEF_TEXT_DOMAIN ); ?></label>
			<input type="number" name="sef_reading_time_override" id="sef_reading_time_override" value="<?php echo esc_attr( $reading_time ); ?>" min="1" max="999">
		</div>

		<div class="sef-meta-field">
			<label><?php esc_html_e( 'Post Views', SEF_TEXT_DOMAIN ); ?></label>
			<span class="sef-views-display"><?php echo esc_html( number_format_i18n( (int) $views ) ); ?></span>
		</div>
	</div>

	<div class="sef-meta-grid">
		<div class="sef-meta-field">
			<label>
				<input type="checkbox" name="sef_is_hero" value="1" <?php checked( $is_hero, '1' ); ?>>
				<?php esc_html_e( 'Hero Slider Featured', SEF_TEXT_DOMAIN ); ?>
			</label>
		</div>
		<div class="sef-meta-field">
			<label>
				<input type="checkbox" name="sef_is_featured" value="1" <?php checked( $is_featured, '1' ); ?>>
				<?php esc_html_e( 'Featured Article', SEF_TEXT_DOMAIN ); ?>
			</label>
		</div>
	</div>

	<hr>
	<h4><?php esc_html_e( 'References / حوالہ جات', SEF_TEXT_DOMAIN ); ?></h4>
	<div id="sef-references-repeater">
		<?php if ( $references ) : foreach ( $references as $i => $ref ) : ?>
		<div class="sef-repeater-row">
			<input type="text" name="sef_ref_text[]" placeholder="<?php esc_attr_e( 'Reference text / حوالہ', SEF_TEXT_DOMAIN ); ?>" value="<?php echo esc_attr( $ref['text'] ?? '' ); ?>">
			<input type="text" name="sef_ref_book[]" placeholder="<?php esc_attr_e( 'Book name / کتاب کا نام', SEF_TEXT_DOMAIN ); ?>" value="<?php echo esc_attr( $ref['book'] ?? '' ); ?>">
			<button type="button" class="button sef-remove-ref" title="<?php esc_attr_e( 'Remove', SEF_TEXT_DOMAIN ); ?>">✕</button>
		</div>
		<?php endforeach; endif; ?>
	</div>
	<button type="button" class="button sef-add-ref"><?php esc_html_e( '+ Add Reference', SEF_TEXT_DOMAIN ); ?></button>

	<script>
	(function(){
		document.querySelector('.sef-add-ref')?.addEventListener('click', function(){
			const row = document.createElement('div');
			row.className = 'sef-repeater-row';
			row.innerHTML = '<input type="text" name="sef_ref_text[]" placeholder="<?php esc_attr_e( 'Reference text', SEF_TEXT_DOMAIN ); ?>"><input type="text" name="sef_ref_book[]" placeholder="<?php esc_attr_e( 'Book name', SEF_TEXT_DOMAIN ); ?>"><button type="button" class="button sef-remove-ref">✕</button>';
			document.getElementById('sef-references-repeater').appendChild(row);
		});
		document.getElementById('sef-references-repeater')?.addEventListener('click', function(e){
			if(e.target.classList.contains('sef-remove-ref')){
				e.target.closest('.sef-repeater-row').remove();
			}
		});
	})();
	</script>
	<?php
}

// ============================================================
// Save Article Details
// ============================================================
function sef_save_article_meta( $post_id ) {
	if ( ! isset( $_POST['sef_article_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sef_article_nonce'] ) ), 'sef_article_meta_nonce' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

	update_post_meta( $post_id, '_sef_language',               sanitize_text_field( wp_unslash( $_POST['sef_language'] ?? 'ur' ) ) );
	update_post_meta( $post_id, '_sef_focus_keyword',          sanitize_text_field( wp_unslash( $_POST['sef_focus_keyword'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_reading_time_override',  absint( $_POST['sef_reading_time_override'] ?? 0 ) );
	update_post_meta( $post_id, '_sef_is_hero',                isset( $_POST['sef_is_hero'] ) ? '1' : '0' );
	update_post_meta( $post_id, '_sef_is_featured',            isset( $_POST['sef_is_featured'] ) ? '1' : '0' );

	// References repeater
	$ref_texts = array_map( 'sanitize_text_field', wp_unslash( $_POST['sef_ref_text'] ?? [] ) );
	$ref_books = array_map( 'sanitize_text_field', wp_unslash( $_POST['sef_ref_book'] ?? [] ) );
	$references = [];
	foreach ( $ref_texts as $i => $text ) {
		if ( $text ) {
			$references[] = [
				'text' => $text,
				'book' => $ref_books[ $i ] ?? '',
			];
		}
	}
	update_post_meta( $post_id, '_sef_references', $references );
}
add_action( 'save_post', 'sef_save_article_meta' );

// ============================================================
// Audio Lecture Meta Box
// ============================================================
function sef_audio_details_meta_box( $post ) {
	wp_nonce_field( 'sef_audio_meta_nonce', 'sef_audio_nonce' );
	$audio_id       = get_post_meta( $post->ID, '_sef_audio_id', true );
	$audio_url      = get_post_meta( $post->ID, '_sef_audio_url', true );
	$duration       = get_post_meta( $post->ID, '_sef_audio_duration', true );
	$speaker        = get_post_meta( $post->ID, '_sef_speaker', true );
	$series         = get_post_meta( $post->ID, '_sef_lecture_series', true );
	$download_allow = get_post_meta( $post->ID, '_sef_download_allowed', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="sef_audio_url"><?php esc_html_e( 'Audio File URL', SEF_TEXT_DOMAIN ); ?></label></th>
			<td>
				<input type="text" id="sef_audio_url" name="sef_audio_url" value="<?php echo esc_attr( $audio_url ); ?>" style="width:100%" placeholder="https://">
				<p class="description"><?php esc_html_e( 'Enter URL or use Upload button', SEF_TEXT_DOMAIN ); ?></p>
				<input type="hidden" id="sef_audio_id" name="sef_audio_id" value="<?php echo esc_attr( $audio_id ); ?>">
				<button type="button" class="button" id="sef-audio-upload"><?php esc_html_e( 'Upload / Choose Audio', SEF_TEXT_DOMAIN ); ?></button>
			</td>
		</tr>
		<tr>
			<th><label for="sef_audio_duration"><?php esc_html_e( 'Duration', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_audio_duration" name="sef_audio_duration" value="<?php echo esc_attr( $duration ); ?>" placeholder="1:24:30"></td>
		</tr>
		<tr>
			<th><label for="sef_speaker"><?php esc_html_e( 'Speaker / Ustadh Name', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_speaker" name="sef_speaker" value="<?php echo esc_attr( $speaker ); ?>"></td>
		</tr>
		<tr>
			<th><label for="sef_lecture_series"><?php esc_html_e( 'Lecture Series', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_lecture_series" name="sef_lecture_series" value="<?php echo esc_attr( $series ); ?>"></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Download Allowed', SEF_TEXT_DOMAIN ); ?></th>
			<td><label><input type="checkbox" name="sef_download_allowed" value="1" <?php checked( $download_allow, '1' ); ?>> <?php esc_html_e( 'Allow download', SEF_TEXT_DOMAIN ); ?></label></td>
		</tr>
	</table>
	<script>
	jQuery(function($){
		$('#sef-audio-upload').on('click', function(e){
			e.preventDefault();
			var frame = wp.media({ title: '<?php esc_html_e( 'Select Audio File', SEF_TEXT_DOMAIN ); ?>', library: { type: 'audio' }, button: { text: '<?php esc_html_e( 'Use this audio', SEF_TEXT_DOMAIN ); ?>' } });
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				$('#sef_audio_url').val(att.url);
				$('#sef_audio_id').val(att.id);
			});
			frame.open();
		});
	});
	</script>
	<?php
}

function sef_save_audio_meta( $post_id ) {
	if ( ! isset( $_POST['sef_audio_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sef_audio_nonce'] ) ), 'sef_audio_meta_nonce' ) ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

	update_post_meta( $post_id, '_sef_audio_url',        esc_url_raw( wp_unslash( $_POST['sef_audio_url'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_audio_id',         absint( $_POST['sef_audio_id'] ?? 0 ) );
	update_post_meta( $post_id, '_sef_audio_duration',   sanitize_text_field( wp_unslash( $_POST['sef_audio_duration'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_speaker',          sanitize_text_field( wp_unslash( $_POST['sef_speaker'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_lecture_series',   sanitize_text_field( wp_unslash( $_POST['sef_lecture_series'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_download_allowed', isset( $_POST['sef_download_allowed'] ) ? '1' : '0' );
}
add_action( 'save_post_audio_lecture', 'sef_save_audio_meta' );

// ============================================================
// SEO Meta Box
// ============================================================
function sef_seo_meta_box( $post ) {
	wp_nonce_field( 'sef_seo_meta_nonce', 'sef_seo_nonce' );
	$seo_title     = get_post_meta( $post->ID, '_sef_seo_title', true );
	$meta_desc     = get_post_meta( $post->ID, '_sef_meta_description', true );
	$og_image      = get_post_meta( $post->ID, '_sef_og_image', true );
	$canonical     = get_post_meta( $post->ID, '_sef_canonical_url', true );
	$noindex       = get_post_meta( $post->ID, '_sef_noindex', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="sef_seo_title"><?php esc_html_e( 'SEO Title', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_seo_title" name="sef_seo_title" value="<?php echo esc_attr( $seo_title ); ?>" style="width:100%">
			<p class="description"><?php esc_html_e( 'Leave blank to use post title', SEF_TEXT_DOMAIN ); ?></p></td>
		</tr>
		<tr>
			<th><label for="sef_meta_description"><?php esc_html_e( 'Meta Description', SEF_TEXT_DOMAIN ); ?></label></th>
			<td>
				<textarea id="sef_meta_description" name="sef_meta_description" rows="3" style="width:100%" maxlength="160"><?php echo esc_textarea( $meta_desc ); ?></textarea>
				<p class="description" id="sef-meta-desc-count">0/160 <?php esc_html_e( 'characters', SEF_TEXT_DOMAIN ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label><?php esc_html_e( 'OG Image', SEF_TEXT_DOMAIN ); ?></label></th>
			<td>
				<input type="hidden" id="sef_og_image" name="sef_og_image" value="<?php echo esc_attr( $og_image ); ?>">
				<div id="sef-og-preview"><?php if ( $og_image ) echo '<img src="' . esc_url( $og_image ) . '" style="max-width:200px;">'; ?></div>
				<button type="button" class="button" id="sef-og-upload"><?php esc_html_e( 'Select OG Image', SEF_TEXT_DOMAIN ); ?></button>
				<button type="button" class="button" id="sef-og-remove"><?php esc_html_e( 'Remove', SEF_TEXT_DOMAIN ); ?></button>
			</td>
		</tr>
		<tr>
			<th><label for="sef_canonical_url"><?php esc_html_e( 'Canonical URL', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="url" id="sef_canonical_url" name="sef_canonical_url" value="<?php echo esc_attr( $canonical ); ?>" style="width:100%"></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Robots', SEF_TEXT_DOMAIN ); ?></th>
			<td><label><input type="checkbox" name="sef_noindex" value="1" <?php checked( $noindex, '1' ); ?>> <?php esc_html_e( 'noindex this page', SEF_TEXT_DOMAIN ); ?></label></td>
		</tr>
	</table>
	<script>
	jQuery(function($){
		var ta = $('#sef_meta_description');
		ta.on('input', function(){
			$('#sef-meta-desc-count').text(ta.val().length + '/160 <?php esc_html_e( 'characters', SEF_TEXT_DOMAIN ); ?>');
		}).trigger('input');

		$('#sef-og-upload').on('click', function(e){
			e.preventDefault();
			var frame = wp.media({ title: 'Select OG Image', library: { type: 'image' } });
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				$('#sef_og_image').val(att.url);
				$('#sef-og-preview').html('<img src="'+att.url+'" style="max-width:200px;">');
			});
			frame.open();
		});
		$('#sef-og-remove').on('click', function(){
			$('#sef_og_image').val('');
			$('#sef-og-preview').html('');
		});
	});
	</script>
	<?php
}

function sef_save_seo_meta( $post_id ) {
	if ( ! isset( $_POST['sef_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sef_seo_nonce'] ) ), 'sef_seo_meta_nonce' ) ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

	update_post_meta( $post_id, '_sef_seo_title',        sanitize_text_field( wp_unslash( $_POST['sef_seo_title'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_meta_description', sanitize_textarea_field( wp_unslash( $_POST['sef_meta_description'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_og_image',         esc_url_raw( wp_unslash( $_POST['sef_og_image'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_canonical_url',    esc_url_raw( wp_unslash( $_POST['sef_canonical_url'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_noindex',          isset( $_POST['sef_noindex'] ) ? '1' : '0' );
}
add_action( 'save_post', 'sef_save_seo_meta' );

// ============================================================
// Fatwa Details Meta Box
// ============================================================
function sef_fatwa_details_meta_box( $post ) {
	wp_nonce_field( 'sef_fatwa_meta_nonce', 'sef_fatwa_nonce' );
	$fatwa_num  = get_post_meta( $post->ID, '_sef_fatwa_number', true );
	$scholar    = get_post_meta( $post->ID, '_sef_scholar_name', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="sef_fatwa_number"><?php esc_html_e( 'Fatwa Number / فتویٰ نمبر', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_fatwa_number" name="sef_fatwa_number" value="<?php echo esc_attr( $fatwa_num ); ?>"></td>
		</tr>
		<tr>
			<th><label for="sef_scholar_name"><?php esc_html_e( 'Scholar Name / عالم کا نام', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_scholar_name" name="sef_scholar_name" value="<?php echo esc_attr( $scholar ); ?>" style="width:100%"></td>
		</tr>
	</table>
	<?php
}

function sef_save_fatwa_meta( $post_id ) {
	if ( ! isset( $_POST['sef_fatwa_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sef_fatwa_nonce'] ) ), 'sef_fatwa_meta_nonce' ) ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	update_post_meta( $post_id, '_sef_fatwa_number', sanitize_text_field( wp_unslash( $_POST['sef_fatwa_number'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_scholar_name', sanitize_text_field( wp_unslash( $_POST['sef_scholar_name'] ?? '' ) ) );
}
add_action( 'save_post_fatwa', 'sef_save_fatwa_meta' );

// ============================================================
// Q&A Details Meta Box
// ============================================================
function sef_qna_details_meta_box( $post ) {
	wp_nonce_field( 'sef_qna_meta_nonce', 'sef_qna_nonce' );
	$questioner = get_post_meta( $post->ID, '_sef_questioner_name', true );
	$answer_by  = get_post_meta( $post->ID, '_sef_answer_by', true );
	$q_summary  = get_post_meta( $post->ID, '_sef_question_summary', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="sef_questioner_name"><?php esc_html_e( 'Questioner Name (optional)', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_questioner_name" name="sef_questioner_name" value="<?php echo esc_attr( $questioner ); ?>"></td>
		</tr>
		<tr>
			<th><label for="sef_answer_by"><?php esc_html_e( 'Answer By (Scholar)', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_answer_by" name="sef_answer_by" value="<?php echo esc_attr( $answer_by ); ?>" style="width:100%"></td>
		</tr>
		<tr>
			<th><label for="sef_question_summary"><?php esc_html_e( 'Question Summary', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sef_question_summary" name="sef_question_summary" rows="3" style="width:100%"><?php echo esc_textarea( $q_summary ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

function sef_save_qna_meta( $post_id ) {
	if ( ! isset( $_POST['sef_qna_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sef_qna_nonce'] ) ), 'sef_qna_meta_nonce' ) ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	update_post_meta( $post_id, '_sef_questioner_name',    sanitize_text_field( wp_unslash( $_POST['sef_questioner_name'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_answer_by',          sanitize_text_field( wp_unslash( $_POST['sef_answer_by'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_question_summary',   sanitize_textarea_field( wp_unslash( $_POST['sef_question_summary'] ?? '' ) ) );
}
add_action( 'save_post_qna', 'sef_save_qna_meta' );

// ============================================================
// Hadith Details Meta Box
// ============================================================
function sef_hadith_details_meta_box( $post ) {
	wp_nonce_field( 'sef_hadith_meta_nonce', 'sef_hadith_nonce' );
	$arabic   = get_post_meta( $post->ID, '_sef_hadith_arabic', true );
	$urdu     = get_post_meta( $post->ID, '_sef_hadith_urdu', true );
	$source   = get_post_meta( $post->ID, '_sef_hadith_source', true );
	$chain    = get_post_meta( $post->ID, '_sef_narrator_chain', true );
	$grade    = get_post_meta( $post->ID, '_sef_hadith_grade', true ) ?: 'sahih';
	?>
	<table class="form-table">
		<tr>
			<th><label for="sef_hadith_arabic"><?php esc_html_e( 'Arabic Text / عربی متن', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sef_hadith_arabic" name="sef_hadith_arabic" rows="4" style="width:100%;direction:rtl;font-family:Amiri,serif;font-size:1.2em"><?php echo esc_textarea( $arabic ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="sef_hadith_urdu"><?php esc_html_e( 'Urdu Translation / اردو ترجمہ', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sef_hadith_urdu" name="sef_hadith_urdu" rows="4" style="width:100%;direction:rtl"><?php echo esc_textarea( $urdu ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="sef_hadith_source"><?php esc_html_e( 'Source / ماخذ', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_hadith_source" name="sef_hadith_source" value="<?php echo esc_attr( $source ); ?>" placeholder="صحیح بخاری" style="width:100%"></td>
		</tr>
		<tr>
			<th><label for="sef_narrator_chain"><?php esc_html_e( 'Narrator Chain / سند', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_narrator_chain" name="sef_narrator_chain" value="<?php echo esc_attr( $chain ); ?>" style="width:100%"></td>
		</tr>
		<tr>
			<th><label for="sef_hadith_grade"><?php esc_html_e( 'Grade / درجہ', SEF_TEXT_DOMAIN ); ?></label></th>
			<td>
				<select id="sef_hadith_grade" name="sef_hadith_grade">
					<option value="sahih" <?php selected( $grade, 'sahih' ); ?>><?php esc_html_e( 'صحیح (Sahih)', SEF_TEXT_DOMAIN ); ?></option>
					<option value="hasan" <?php selected( $grade, 'hasan' ); ?>><?php esc_html_e( 'حسن (Hasan)', SEF_TEXT_DOMAIN ); ?></option>
					<option value="daif"  <?php selected( $grade, 'daif' ); ?>><?php esc_html_e( 'ضعیف (Daif)', SEF_TEXT_DOMAIN ); ?></option>
					<option value="maudu" <?php selected( $grade, 'maudu' ); ?>><?php esc_html_e( 'موضوع (Maudu)', SEF_TEXT_DOMAIN ); ?></option>
				</select>
			</td>
		</tr>
	</table>
	<?php
}

function sef_save_hadith_meta( $post_id ) {
	if ( ! isset( $_POST['sef_hadith_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sef_hadith_nonce'] ) ), 'sef_hadith_meta_nonce' ) ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	update_post_meta( $post_id, '_sef_hadith_arabic',   sanitize_textarea_field( wp_unslash( $_POST['sef_hadith_arabic'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_hadith_urdu',     sanitize_textarea_field( wp_unslash( $_POST['sef_hadith_urdu'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_hadith_source',   sanitize_text_field( wp_unslash( $_POST['sef_hadith_source'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_narrator_chain',  sanitize_text_field( wp_unslash( $_POST['sef_narrator_chain'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_hadith_grade',    sanitize_text_field( wp_unslash( $_POST['sef_hadith_grade'] ?? 'sahih' ) ) );
}
add_action( 'save_post_daily_hadith', 'sef_save_hadith_meta' );

// ============================================================
// Ayah Details Meta Box
// ============================================================
function sef_ayah_details_meta_box( $post ) {
	wp_nonce_field( 'sef_ayah_meta_nonce', 'sef_ayah_nonce' );
	$arabic  = get_post_meta( $post->ID, '_sef_ayah_arabic', true );
	$urdu    = get_post_meta( $post->ID, '_sef_ayah_urdu', true );
	$surah   = get_post_meta( $post->ID, '_sef_surah_name', true );
	$aya_num = get_post_meta( $post->ID, '_sef_ayah_number', true );
	$para    = get_post_meta( $post->ID, '_sef_para_number', true );
	$tafsir  = get_post_meta( $post->ID, '_sef_tafsir_note', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="sef_ayah_arabic"><?php esc_html_e( 'Ayah (Arabic) / عربی آیت', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sef_ayah_arabic" name="sef_ayah_arabic" rows="4" style="width:100%;direction:rtl;font-family:Amiri,serif;font-size:1.4em;line-height:2"><?php echo esc_textarea( $arabic ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="sef_ayah_urdu"><?php esc_html_e( 'Urdu Translation / اردو ترجمہ', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sef_ayah_urdu" name="sef_ayah_urdu" rows="4" style="width:100%;direction:rtl"><?php echo esc_textarea( $urdu ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="sef_surah_name"><?php esc_html_e( 'Surah Name / سورہ', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_surah_name" name="sef_surah_name" value="<?php echo esc_attr( $surah ); ?>"></td>
		</tr>
		<tr>
			<th><label for="sef_ayah_number"><?php esc_html_e( 'Ayah Number / آیت نمبر', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="number" id="sef_ayah_number" name="sef_ayah_number" value="<?php echo esc_attr( $aya_num ); ?>" min="1"></td>
		</tr>
		<tr>
			<th><label for="sef_para_number"><?php esc_html_e( 'Para Number / پارہ', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="number" id="sef_para_number" name="sef_para_number" value="<?php echo esc_attr( $para ); ?>" min="1" max="30"></td>
		</tr>
		<tr>
			<th><label for="sef_tafsir_note"><?php esc_html_e( 'Tafsir Note / تفسیر نوٹ', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sef_tafsir_note" name="sef_tafsir_note" rows="4" style="width:100%;direction:rtl"><?php echo esc_textarea( $tafsir ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

function sef_save_ayah_meta( $post_id ) {
	if ( ! isset( $_POST['sef_ayah_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sef_ayah_nonce'] ) ), 'sef_ayah_meta_nonce' ) ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	update_post_meta( $post_id, '_sef_ayah_arabic',  sanitize_textarea_field( wp_unslash( $_POST['sef_ayah_arabic'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_ayah_urdu',    sanitize_textarea_field( wp_unslash( $_POST['sef_ayah_urdu'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_surah_name',   sanitize_text_field( wp_unslash( $_POST['sef_surah_name'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_ayah_number',  absint( $_POST['sef_ayah_number'] ?? 0 ) );
	update_post_meta( $post_id, '_sef_para_number',  absint( $_POST['sef_para_number'] ?? 0 ) );
	update_post_meta( $post_id, '_sef_tafsir_note',  sanitize_textarea_field( wp_unslash( $_POST['sef_tafsir_note'] ?? '' ) ) );
}
add_action( 'save_post_daily_ayah', 'sef_save_ayah_meta' );

// ============================================================
// Islamic Quote Meta Box
// ============================================================
function sef_quote_details_meta_box( $post ) {
	wp_nonce_field( 'sef_quote_meta_nonce', 'sef_quote_nonce' );
	$arabic      = get_post_meta( $post->ID, '_sef_quote_arabic', true );
	$urdu        = get_post_meta( $post->ID, '_sef_quote_urdu', true );
	$source      = get_post_meta( $post->ID, '_sef_quote_source', true );
	$attribution = get_post_meta( $post->ID, '_sef_quote_attribution', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="sef_quote_arabic"><?php esc_html_e( 'Quote (Arabic) / عربی قول', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sef_quote_arabic" name="sef_quote_arabic" rows="3" style="width:100%;direction:rtl;font-family:Amiri,serif;font-size:1.2em"><?php echo esc_textarea( $arabic ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="sef_quote_urdu"><?php esc_html_e( 'Quote (Urdu) / اردو قول', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sef_quote_urdu" name="sef_quote_urdu" rows="3" style="width:100%;direction:rtl"><?php echo esc_textarea( $urdu ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="sef_quote_source"><?php esc_html_e( 'Source / ماخذ', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_quote_source" name="sef_quote_source" value="<?php echo esc_attr( $source ); ?>" style="width:100%"></td>
		</tr>
		<tr>
			<th><label for="sef_quote_attribution"><?php esc_html_e( 'Attribution / حوالہ', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_quote_attribution" name="sef_quote_attribution" value="<?php echo esc_attr( $attribution ); ?>" style="width:100%"></td>
		</tr>
	</table>
	<?php
}

function sef_save_quote_meta( $post_id ) {
	if ( ! isset( $_POST['sef_quote_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sef_quote_nonce'] ) ), 'sef_quote_meta_nonce' ) ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	update_post_meta( $post_id, '_sef_quote_arabic',      sanitize_textarea_field( wp_unslash( $_POST['sef_quote_arabic'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_quote_urdu',        sanitize_textarea_field( wp_unslash( $_POST['sef_quote_urdu'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_quote_source',      sanitize_text_field( wp_unslash( $_POST['sef_quote_source'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_quote_attribution', sanitize_text_field( wp_unslash( $_POST['sef_quote_attribution'] ?? '' ) ) );
}
add_action( 'save_post_islamic_quote', 'sef_save_quote_meta' );

// ============================================================
// Banner Meta Box
// ============================================================
function sef_banner_details_meta_box( $post ) {
	wp_nonce_field( 'sef_banner_meta_nonce', 'sef_banner_nonce' );
	$link     = get_post_meta( $post->ID, '_sef_banner_link', true );
	$subtitle = get_post_meta( $post->ID, '_sef_banner_subtitle', true );
	$btn_text = get_post_meta( $post->ID, '_sef_banner_button_text', true );
	$target   = get_post_meta( $post->ID, '_sef_banner_target', true ) ?: 'homepage';
	?>
	<table class="form-table">
		<tr>
			<th><label for="sef_banner_link"><?php esc_html_e( 'Banner Link URL', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="url" id="sef_banner_link" name="sef_banner_link" value="<?php echo esc_attr( $link ); ?>" style="width:100%"></td>
		</tr>
		<tr>
			<th><label for="sef_banner_subtitle"><?php esc_html_e( 'Banner Subtitle', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_banner_subtitle" name="sef_banner_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" style="width:100%"></td>
		</tr>
		<tr>
			<th><label for="sef_banner_button_text"><?php esc_html_e( 'Button Text', SEF_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sef_banner_button_text" name="sef_banner_button_text" value="<?php echo esc_attr( $btn_text ); ?>"></td>
		</tr>
		<tr>
			<th><label for="sef_banner_target"><?php esc_html_e( 'Show On', SEF_TEXT_DOMAIN ); ?></label></th>
			<td>
				<select id="sef_banner_target" name="sef_banner_target">
					<option value="homepage" <?php selected( $target, 'homepage' ); ?>><?php esc_html_e( 'Homepage Only', SEF_TEXT_DOMAIN ); ?></option>
					<option value="category" <?php selected( $target, 'category' ); ?>><?php esc_html_e( 'Category Pages', SEF_TEXT_DOMAIN ); ?></option>
					<option value="all"      <?php selected( $target, 'all' ); ?>><?php esc_html_e( 'All Pages', SEF_TEXT_DOMAIN ); ?></option>
				</select>
			</td>
		</tr>
	</table>
	<?php
}

function sef_save_banner_meta( $post_id ) {
	if ( ! isset( $_POST['sef_banner_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sef_banner_nonce'] ) ), 'sef_banner_meta_nonce' ) ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	update_post_meta( $post_id, '_sef_banner_link',        esc_url_raw( wp_unslash( $_POST['sef_banner_link'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_banner_subtitle',    sanitize_text_field( wp_unslash( $_POST['sef_banner_subtitle'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_banner_button_text', sanitize_text_field( wp_unslash( $_POST['sef_banner_button_text'] ?? '' ) ) );
	update_post_meta( $post_id, '_sef_banner_target',      sanitize_text_field( wp_unslash( $_POST['sef_banner_target'] ?? 'homepage' ) ) );
}
add_action( 'save_post_banner', 'sef_save_banner_meta' );
