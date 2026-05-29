<?php
/**
 * Category Meta — Sawt Al Fikr
 *
 * @package SawtAlFikr
 */
defined( 'ABSPATH' ) || exit;

// ============================================================
// Add meta fields to category edit screens
// ============================================================
function sef_category_meta_fields( $term ) {
	$banner      = get_term_meta( $term->term_id, 'sef_cat_banner', true );
	$color       = get_term_meta( $term->term_id, 'sef_cat_color', true ) ?: '#0d4f3c';
	$icon        = get_term_meta( $term->term_id, 'sef_cat_icon', true );
	$description = get_term_meta( $term->term_id, 'sef_cat_description_ur', true );
	$layout      = get_term_meta( $term->term_id, 'sef_cat_layout', true ) ?: 'grid';
	$seo_title   = get_term_meta( $term->term_id, 'sef_cat_seo_title', true );
	$seo_desc    = get_term_meta( $term->term_id, 'sef_cat_seo_desc', true );
	wp_nonce_field( 'sef_category_meta_nonce', 'sef_cat_nonce' );
	?>
	<tr class="form-field">
		<th scope="row"><label for="sef_cat_banner"><?php esc_html_e( 'Category Banner Image', SEF_TEXT_DOMAIN ); ?></label></th>
		<td>
			<input type="hidden" id="sef_cat_banner" name="sef_cat_banner" value="<?php echo esc_attr( $banner ); ?>">
			<div id="sef-cat-banner-preview"><?php if ( $banner ) echo '<img src="' . esc_url( $banner ) . '" style="max-width:300px;border-radius:4px;">'; ?></div>
			<button type="button" class="button" id="sef-cat-banner-upload"><?php esc_html_e( 'Upload Banner', SEF_TEXT_DOMAIN ); ?></button>
			<button type="button" class="button" id="sef-cat-banner-remove" style="<?php echo $banner ? '' : 'display:none'; ?>"><?php esc_html_e( 'Remove', SEF_TEXT_DOMAIN ); ?></button>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="sef_cat_color"><?php esc_html_e( 'Category Accent Color', SEF_TEXT_DOMAIN ); ?></label></th>
		<td><input type="color" id="sef_cat_color" name="sef_cat_color" value="<?php echo esc_attr( $color ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="sef_cat_icon"><?php esc_html_e( 'Category Icon (dashicon name or SVG code)', SEF_TEXT_DOMAIN ); ?></label></th>
		<td><input type="text" id="sef_cat_icon" name="sef_cat_icon" value="<?php echo esc_attr( $icon ); ?>" style="width:100%"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="sef_cat_description_ur"><?php esc_html_e( 'Short Description (Urdu)', SEF_TEXT_DOMAIN ); ?></label></th>
		<td><textarea id="sef_cat_description_ur" name="sef_cat_description_ur" rows="3" style="width:100%;direction:rtl"><?php echo esc_textarea( $description ); ?></textarea></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="sef_cat_layout"><?php esc_html_e( 'Category Page Layout', SEF_TEXT_DOMAIN ); ?></label></th>
		<td>
			<select id="sef_cat_layout" name="sef_cat_layout">
				<option value="grid"     <?php selected( $layout, 'grid' ); ?>><?php esc_html_e( 'Grid', SEF_TEXT_DOMAIN ); ?></option>
				<option value="list"     <?php selected( $layout, 'list' ); ?>><?php esc_html_e( 'List', SEF_TEXT_DOMAIN ); ?></option>
				<option value="magazine" <?php selected( $layout, 'magazine' ); ?>><?php esc_html_e( 'Magazine', SEF_TEXT_DOMAIN ); ?></option>
			</select>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="sef_cat_seo_title"><?php esc_html_e( 'SEO Title', SEF_TEXT_DOMAIN ); ?></label></th>
		<td><input type="text" id="sef_cat_seo_title" name="sef_cat_seo_title" value="<?php echo esc_attr( $seo_title ); ?>" style="width:100%"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="sef_cat_seo_desc"><?php esc_html_e( 'SEO Meta Description', SEF_TEXT_DOMAIN ); ?></label></th>
		<td><textarea id="sef_cat_seo_desc" name="sef_cat_seo_desc" rows="2" style="width:100%"><?php echo esc_textarea( $seo_desc ); ?></textarea></td>
	</tr>

	<script>
	jQuery(function($){
		$('#sef-cat-banner-upload').on('click', function(e){
			e.preventDefault();
			var frame = wp.media({ title: 'Select Banner', library: { type: 'image' } });
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				$('#sef_cat_banner').val(att.url);
				$('#sef-cat-banner-preview').html('<img src="'+att.url+'" style="max-width:300px;border-radius:4px;">');
				$('#sef-cat-banner-remove').show();
			});
			frame.open();
		});
		$('#sef-cat-banner-remove').on('click', function(){
			$('#sef_cat_banner').val('');
			$('#sef-cat-banner-preview').html('');
			$(this).hide();
		});
	});
	</script>
	<?php
}
add_action( 'category_edit_form_fields',       'sef_category_meta_fields' );
add_action( 'islamic_category_edit_form_fields', 'sef_category_meta_fields' );

// New term forms (add screen)
function sef_category_add_meta_fields( $taxonomy ) {
	?>
	<div class="form-field">
		<label for="sef_cat_color"><?php esc_html_e( 'Accent Color', SEF_TEXT_DOMAIN ); ?></label>
		<input type="color" id="sef_cat_color" name="sef_cat_color" value="#0d4f3c">
	</div>
	<div class="form-field">
		<label for="sef_cat_layout"><?php esc_html_e( 'Layout', SEF_TEXT_DOMAIN ); ?></label>
		<select id="sef_cat_layout" name="sef_cat_layout">
			<option value="grid">Grid</option>
			<option value="list">List</option>
			<option value="magazine">Magazine</option>
		</select>
	</div>
	<?php
}
add_action( 'category_add_form_fields',        'sef_category_add_meta_fields' );
add_action( 'islamic_category_add_form_fields', 'sef_category_add_meta_fields' );

// ── Save category meta ─────────────────────────────────────────
function sef_save_category_meta( $term_id ) {
	if ( ! isset( $_POST['sef_cat_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sef_cat_nonce'] ) ), 'sef_category_meta_nonce' ) ) {
		// For add screen there's no nonce field, just save basic fields
		if ( isset( $_POST['sef_cat_color'] ) ) {
			update_term_meta( $term_id, 'sef_cat_color', sanitize_hex_color( wp_unslash( $_POST['sef_cat_color'] ) ) );
		}
		if ( isset( $_POST['sef_cat_layout'] ) ) {
			update_term_meta( $term_id, 'sef_cat_layout', sanitize_text_field( wp_unslash( $_POST['sef_cat_layout'] ) ) );
		}
		return;
	}

	update_term_meta( $term_id, 'sef_cat_banner',         esc_url_raw( wp_unslash( $_POST['sef_cat_banner'] ?? '' ) ) );
	update_term_meta( $term_id, 'sef_cat_color',          sanitize_hex_color( wp_unslash( $_POST['sef_cat_color'] ?? '#0d4f3c' ) ) );
	update_term_meta( $term_id, 'sef_cat_icon',           sanitize_text_field( wp_unslash( $_POST['sef_cat_icon'] ?? '' ) ) );
	update_term_meta( $term_id, 'sef_cat_description_ur', sanitize_textarea_field( wp_unslash( $_POST['sef_cat_description_ur'] ?? '' ) ) );
	update_term_meta( $term_id, 'sef_cat_layout',         sanitize_text_field( wp_unslash( $_POST['sef_cat_layout'] ?? 'grid' ) ) );
	update_term_meta( $term_id, 'sef_cat_seo_title',      sanitize_text_field( wp_unslash( $_POST['sef_cat_seo_title'] ?? '' ) ) );
	update_term_meta( $term_id, 'sef_cat_seo_desc',       sanitize_textarea_field( wp_unslash( $_POST['sef_cat_seo_desc'] ?? '' ) ) );
}
add_action( 'edited_category',        'sef_save_category_meta' );
add_action( 'created_category',       'sef_save_category_meta' );
add_action( 'edited_islamic_category',  'sef_save_category_meta' );
add_action( 'created_islamic_category', 'sef_save_category_meta' );
