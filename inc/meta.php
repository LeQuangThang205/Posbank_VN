<?php
/**
 * POSBANK Việt Nam – Meta boxes cho Sản phẩm, Tin tức, Yêu cầu tư vấn.
 *
 * Dùng meta box thuần WordPress (không phụ thuộc ACF) để theme hoạt động
 * ngay cả khi ACF chưa được cấu hình field group.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
 * Đăng ký meta boxes
 * ===================================================================== */
function posbank_vn_add_meta_boxes() {
	// Khi ACF Free đã active, dùng bộ field ACF chuẩn để tránh trùng 2 khung nhập liệu.
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		add_meta_box(
			'pbvn_product_details',
			'Thông tin sản phẩm (hiển thị trang chủ & trang chi tiết)',
			'posbank_vn_product_meta_box',
			'posbank_product',
			'normal',
			'high'
		);
	}

	add_meta_box(
		'pbvn_news_details',
		'Thông tin hiển thị tin tức',
		'posbank_vn_news_meta_box',
		'posbank_news',
		'normal',
		'default'
	);

	add_meta_box(
		'pbvn_lead_details',
		'Thông tin khách hàng',
		'posbank_vn_lead_meta_box',
		'posbank_lead',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'posbank_vn_add_meta_boxes' );

/* =====================================================================
 * SẢN PHẨM
 * ===================================================================== */
function posbank_vn_product_meta_box( $post ) {
	wp_nonce_field( 'pbvn_product_meta', 'pbvn_product_meta_nonce' );

	$model      = get_post_meta( $post->ID, '_pbvn_model', true );
	$tagline    = get_post_meta( $post->ID, '_pbvn_tagline', true );
	$short_desc = get_post_meta( $post->ID, '_pbvn_short_desc', true );
	$features   = get_post_meta( $post->ID, '_pbvn_features', true );
	$specs      = get_post_meta( $post->ID, '_pbvn_specs', true );
	$datasheet  = get_post_meta( $post->ID, '_pbvn_datasheet', true );
	?>
	<style>
		.pbvn-meta-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
		.pbvn-meta-grid .pbvn-field{margin:0;}
		.pbvn-field{margin:16px 0 0;}
		.pbvn-field label{display:block;font-weight:600;margin-bottom:6px;}
		.pbvn-field input[type=text],.pbvn-field input[type=url],.pbvn-field textarea{width:100%;}
		.pbvn-field .description{margin-top:4px;}
		@media (max-width:820px){.pbvn-meta-grid{grid-template-columns:1fr;}}
	</style>

	<div class="pbvn-meta-grid">
		<div class="pbvn-field">
			<label for="pbvn_model">Mã model</label>
			<input type="text" id="pbvn_model" name="pbvn_model" value="<?php echo esc_attr( $model ); ?>" placeholder="VD: FORGED-1560, KDS-2700..." />
			<p class="description">Tên model kỹ thuật (không bắt buộc).</p>
		</div>
		<div class="pbvn-field">
			<label for="pbvn_tagline">Nhãn danh mục hiển thị</label>
			<input type="text" id="pbvn_tagline" name="pbvn_tagline" value="<?php echo esc_attr( $tagline ); ?>" placeholder="VD: POS cao cấp, Hệ thống hiển thị bếp..." />
			<p class="description">Dòng chữ nhỏ phía trên tên sản phẩm (trang chủ & trang chi tiết).</p>
		</div>
	</div>

	<div class="pbvn-field">
		<label for="pbvn_short_desc">Mô tả ngắn</label>
		<textarea id="pbvn_short_desc" name="pbvn_short_desc" rows="2" placeholder="Mô tả 1 câu về điểm nổi bật của sản phẩm..."><?php echo esc_textarea( $short_desc ); ?></textarea>
	</div>

	<div class="pbvn-field">
		<label for="pbvn_features">Tính năng nổi bật</label>
		<textarea id="pbvn_features" name="pbvn_features" rows="6" placeholder="Thân nhôm đúc nguyên khối | ico-versatile-list99.png&#10;Bộ xử lý Intel thế hệ 13 | ico-versatile-list52.png"><?php echo esc_textarea( $features ); ?></textarea>
		<p class="description">Mỗi dòng một tính năng theo cú pháp <code>Nhãn | tên-file-icon.png</code>. Icon có thể là tên file trong <code>assets/posbank/uploads/</code>, đường dẫn đầy đủ hoặc để trống icon.</p>
	</div>

	<div class="pbvn-field">
		<label for="pbvn_specs">Thông số kỹ thuật</label>
		<textarea id="pbvn_specs" name="pbvn_specs" rows="7" placeholder="Bộ xử lý: Intel Core i5 thế hệ 13&#10;Màn hình: 15.6 inch cảm ứng điện dung"><?php echo esc_textarea( $specs ); ?></textarea>
		<p class="description">Mỗi dòng một thông số theo cú pháp <code>Tên thông số: Giá trị</code>.</p>
	</div>

	<div class="pbvn-field">
		<label for="pbvn_datasheet">Link tài liệu (PDF / Google Drive)</label>
		<input type="url" id="pbvn_datasheet" name="pbvn_datasheet" value="<?php echo esc_attr( $datasheet ); ?>" placeholder="https://..." />
		<p class="description">Không bắt buộc. Hiển thị nút “Tải tài liệu” ở trang chi tiết sản phẩm.</p>
	</div>
	<?php
}

function posbank_vn_save_product_meta( $post_id, $post ) {
	if ( ! isset( $_POST['pbvn_product_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pbvn_product_meta_nonce'] ) ), 'pbvn_product_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array( '_pbvn_model', '_pbvn_tagline', '_pbvn_short_desc', '_pbvn_features', '_pbvn_specs' );
	foreach ( $text_fields as $key ) {
		$post_key = ltrim( $key, '_' );
		$value    = isset( $_POST[ $post_key ] ) ? wp_unslash( $_POST[ $post_key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$value    = ( '_pbvn_short_desc' === $key || '_pbvn_features' === $key || '_pbvn_specs' === $key )
			? sanitize_textarea_field( $value )
			: sanitize_text_field( $value );

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}

	$datasheet = isset( $_POST['pbvn_datasheet'] ) ? esc_url_raw( wp_unslash( $_POST['pbvn_datasheet'] ) ) : '';
	if ( '' === $datasheet ) {
		delete_post_meta( $post_id, '_pbvn_datasheet' );
	} else {
		update_post_meta( $post_id, '_pbvn_datasheet', $datasheet );
	}
}
add_action( 'save_post_posbank_product', 'posbank_vn_save_product_meta', 10, 2 );

/* =====================================================================
 * TIN TỨC
 * ===================================================================== */
function posbank_vn_news_meta_box( $post ) {
	wp_nonce_field( 'pbvn_news_meta', 'pbvn_news_meta_nonce' );
	$excerpt = get_post_meta( $post->ID, '_pbvn_news_excerpt', true );
	?>
	<p>
		<label for="pbvn_news_excerpt" style="display:block;font-weight:600;margin-bottom:6px;">Mô tả ngắn (hiển thị ở trang chủ &amp; danh sách tin tức)</label>
		<textarea id="pbvn_news_excerpt" name="pbvn_news_excerpt" rows="3" style="width:100%;" placeholder="Tóm tắt 1–2 câu cho tin tức..."><?php echo esc_textarea( $excerpt ); ?></textarea>
	</p>
	<p class="description">Nếu để trống, hệ thống dùng phần mô tả (Excerpt) hoặc 30 từ đầu của nội dung. Ảnh đại diện chọn ở cột bên phải.</p>
	<?php
}

function posbank_vn_save_news_meta( $post_id, $post ) {
	if ( ! isset( $_POST['pbvn_news_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pbvn_news_meta_nonce'] ) ), 'pbvn_news_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$excerpt = isset( $_POST['pbvn_news_excerpt'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pbvn_news_excerpt'] ) ) : '';
	if ( '' === $excerpt ) {
		delete_post_meta( $post_id, '_pbvn_news_excerpt' );
	} else {
		update_post_meta( $post_id, '_pbvn_news_excerpt', $excerpt );
	}
}
add_action( 'save_post_posbank_news', 'posbank_vn_save_news_meta', 10, 2 );

/* =====================================================================
 * YÊU CẦU TƯ VẤN (LEAD)
 * ===================================================================== */
function posbank_vn_lead_meta_box( $post ) {
	wp_nonce_field( 'pbvn_lead_meta', 'pbvn_lead_meta_nonce' );

	$type       = get_post_meta( $post->ID, '_pbvn_lead_type', true );
	$ticket     = get_post_meta( $post->ID, '_pbvn_lead_ticket', true );
	$name       = get_post_meta( $post->ID, '_pbvn_lead_name', true );
	$company    = get_post_meta( $post->ID, '_pbvn_lead_company', true );
	$phone      = get_post_meta( $post->ID, '_pbvn_lead_phone', true );
	$email      = get_post_meta( $post->ID, '_pbvn_lead_email', true );
	$province   = get_post_meta( $post->ID, '_pbvn_lead_province', true );
	$address    = get_post_meta( $post->ID, '_pbvn_lead_address', true );
	$model      = get_post_meta( $post->ID, '_pbvn_lead_model', true );
	$serial     = get_post_meta( $post->ID, '_pbvn_lead_serial', true );
	$interest   = get_post_meta( $post->ID, '_pbvn_lead_interest', true );
	$message    = get_post_meta( $post->ID, '_pbvn_lead_message', true );
	$att_url    = get_post_meta( $post->ID, '_pbvn_lead_attachment_url', true );
	$newsletter = get_post_meta( $post->ID, '_pbvn_lead_newsletter', true );
	$source     = get_post_meta( $post->ID, '_pbvn_lead_source', true );
	$time       = get_post_meta( $post->ID, '_pbvn_lead_time', true );
	$status     = get_post_meta( $post->ID, '_pbvn_lead_status', true );
	$status     = $status ? $status : 'new';

	$type_labels = array(
		'quote'      => 'Báo giá / Tư vấn',
		'tech'       => 'Hỗ trợ kỹ thuật & Bảo hành',
		'newsletter' => 'Đăng ký bản tin',
	);
	$type_text   = isset( $type_labels[ $type ] ) ? $type_labels[ $type ] : 'Báo giá / Tư vấn';

	$statuses = array(
		'new'       => 'Mới',
		'contacted' => 'Đã liên hệ',
		'quoted'    => 'Đã báo giá',
		'closed'    => 'Hoàn tất / Đóng',
	);
	?>
	<style>
		.pbvn-lead-table{width:100%;border-collapse:collapse;}
		.pbvn-lead-table th{text-align:left;padding:10px 12px;width:190px;background:#f6f7f7;border:1px solid #dcdcde;font-weight:600;}
		.pbvn-lead-table td{padding:10px 12px;border:1px solid #dcdcde;word-break:break-word;}
		.pbvn-lead-table td a{color:#2271b1;}
		.pbvn-lead-msg{white-space:pre-wrap;}
	</style>
	<table class="pbvn-lead-table">
		<tr><th>Loại yêu cầu</th><td><strong><?php echo esc_html( $type_text ); ?></strong></td></tr>
		<?php if ( $ticket ) : ?>
			<tr><th>Mã tiếp nhận</th><td><strong style="color:#006bcc;"><?php echo esc_html( $ticket ); ?></strong></td></tr>
		<?php endif; ?>
		<tr><th>Họ và tên</th><td><?php echo esc_html( $name ? $name : '—' ); ?></td></tr>
		<tr><th>Công ty / Đơn vị</th><td><?php echo esc_html( $company ? $company : '—' ); ?></td></tr>
		<tr><th>Số điện thoại</th><td><?php echo $phone ? '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>' : '—'; ?></td></tr>
		<tr><th>Email</th><td><?php echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—'; ?></td></tr>
		<tr><th>Tỉnh / Thành phố</th><td><?php echo esc_html( $province ? $province : '—' ); ?></td></tr>
		<tr><th>Địa chỉ</th><td><?php echo esc_html( $address ? $address : '—' ); ?></td></tr>
		<tr><th>Model sản phẩm</th><td><?php echo esc_html( $model ? $model : '—' ); ?></td></tr>
		<?php if ( $serial ) : ?>
			<tr><th>Số Serial (S/N)</th><td><?php echo esc_html( $serial ); ?></td></tr>
		<?php endif; ?>
		<tr><th>Sản phẩm / nhu cầu</th><td><?php echo esc_html( $interest ? $interest : '—' ); ?></td></tr>
		<tr><th>Nội dung / Mô tả lỗi</th><td class="pbvn-lead-msg"><?php echo esc_html( $message ? $message : '—' ); ?></td></tr>
		<?php if ( $att_url ) : ?>
			<tr><th>File đính kèm</th><td><a href="<?php echo esc_url( $att_url ); ?>" target="_blank" rel="noopener noreferrer">Mở / tải file đính kèm ↗</a></td></tr>
		<?php endif; ?>
		<tr><th>Đăng ký nhận bản tin</th><td><?php echo '1' === (string) $newsletter ? 'Có' : 'Không'; ?></td></tr>
		<tr><th>Nguồn (trang gửi)</th><td><?php echo esc_html( $source ? $source : '—' ); ?></td></tr>
		<tr><th>Thời gian</th><td><?php echo esc_html( $time ? $time : get_the_date( 'd/m/Y H:i', $post ) ); ?></td></tr>
		<tr>
			<th><label for="pbvn_lead_status">Trạng thái xử lý</label></th>
			<td>
				<select id="pbvn_lead_status" name="pbvn_lead_status">
					<?php foreach ( $statuses as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $status, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
	</table>
	<?php
}

function posbank_vn_save_lead_meta( $post_id, $post ) {
	if ( ! isset( $_POST['pbvn_lead_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pbvn_lead_meta_nonce'] ) ), 'pbvn_lead_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$allowed = array( 'new', 'contacted', 'quoted', 'closed' );
	$status  = isset( $_POST['pbvn_lead_status'] ) ? sanitize_key( wp_unslash( $_POST['pbvn_lead_status'] ) ) : 'new';
	if ( ! in_array( $status, $allowed, true ) ) {
		$status = 'new';
	}
	update_post_meta( $post_id, '_pbvn_lead_status', $status );
}
add_action( 'save_post_posbank_lead', 'posbank_vn_save_lead_meta', 10, 2 );
