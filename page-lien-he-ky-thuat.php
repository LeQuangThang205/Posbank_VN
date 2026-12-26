<?php
/**
 * Template Name: POSBANK VN – Liên hệ kỹ thuật
 * Description: Giao diện 1:1 chuẩn posbank.com/contact/inquiry-tech.php (bảng .tbw01 tối giản,
 * đính kèm ảnh/nhật ký lỗi <= 5MB, cấp mã tiếp nhận tự động PBVN-TECH-*).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c         = posbank_vn_contact_info();
$pbvn_provinces = posbank_vn_vietnam_provinces();
$pbvn_prefill   = isset( $_GET['model'] ) ? sanitize_text_field( wp_unslash( $_GET['model'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_status    = isset( $_GET['pbvn_tech'] ) ? sanitize_key( wp_unslash( $_GET['pbvn_tech'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_code      = isset( $_GET['pbvn_code'] ) ? sanitize_key( wp_unslash( $_GET['pbvn_code'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_ticket    = isset( $_GET['ticket'] ) ? preg_replace( '/[^A-Z0-9\-]/', '', strtoupper( (string) wp_unslash( $_GET['ticket'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$pbvn_errors = array(
	'session'    => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và gửi lại yêu cầu.',
	'rate_limit' => 'Bạn đã gửi quá nhiều yêu cầu liên tiếp. Vui lòng thử lại sau ít phút.',
	'name'       => 'Vui lòng nhập họ và tên.',
	'company'    => 'Vui lòng nhập tên công ty / đơn vị.',
	'phone'      => 'Vui lòng nhập số điện thoại hợp lệ.',
	'email'      => 'Vui lòng nhập địa chỉ email hợp lệ.',
	'province'   => 'Vui lòng chọn Tỉnh / Thành phố.',
	'model'      => 'Vui lòng nhập mã sản phẩm / dòng máy.',
	'serial'     => 'Vui lòng nhập số sê-ri (S/N) của thiết bị.',
	'message'    => 'Vui lòng mô tả sự cố gặp phải.',
	'consent'    => 'Vui lòng đồng ý với Chính sách bảo mật để tiếp tục.',
	'file_size'  => 'Tệp đính kèm vượt quá dung lượng tối đa 5MB.',
	'file_type'  => 'Định dạng tệp không được hỗ trợ. Chỉ chấp nhận: .jpg, .jpeg, .png, .pdf, .zip.',
	'upload_err' => 'Không thể tải tệp đính kèm lên. Vui lòng thử lại.',
	'save'       => 'Không thể lưu yêu cầu lúc này. Vui lòng gọi hotline ' . $pbvn_c['hotline'] . '.',
);

$pbvn_model_list = get_posts(
	array(
		'post_type'      => 'posbank_product',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);

posbank_vn_head(
	array(
		'title'       => 'Hỗ trợ kỹ thuật & Bảo hành – Liên hệ POSBANK Việt Nam',
		'description' => 'Gửi yêu cầu hỗ trợ kỹ thuật, bảo hành thiết bị POSBANK kèm mã máy, số sê-ri (S/N) và ảnh hoặc nhật ký lỗi tại Multimex Việt Nam.',
		'body_class'  => 'pbvn-contact pbvn-tech-form-page pbvn-inquiry-official',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<main class="pbvn-inquiry-official-main">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>">Liên hệ</a>
			<span class="sep">/</span>
			<span>Hỗ trợ kỹ thuật &amp; Bảo hành</span>
		</nav>
	</div>

	<section class="sub-header">
		<h1 class="sub-tit">HỖ TRỢ KỸ THUẬT</h1>
		<div class="sub-desc">
			Nếu thiết bị cần hỗ trợ kỹ thuật hoặc bảo hành, vui lòng điền biểu mẫu <strong>[Hỗ trợ kỹ thuật]</strong> kèm mã máy và số sê-ri (S/N).
		</div>
	</section>

	<section class="sub-page-wrap" id="form-ky-thuat">
		<div class="tbl-wrap">
			<?php if ( 'success' === $pbvn_status ) : ?>
				<div class="pbvn-notice is-success pbvn-inquiry-notice pbvn-ticket-badge" role="status">
					<strong>Tiếp nhận yêu cầu thành công!</strong>
					<?php if ( '' !== $pbvn_ticket ) : ?>
						<div class="pbvn-ticket-code">Mã tiếp nhận: <span><?php echo esc_html( $pbvn_ticket ); ?></span></div>
					<?php endif; ?>
					<p style="margin:6px 0 0;">Email xác nhận đã được gửi tới hộp thư của quý khách. Kỹ thuật viên Multimex sẽ liên hệ hỗ trợ trong giờ hành chính.</p>
				</div>
			<?php elseif ( 'error' === $pbvn_status ) : ?>
				<div class="pbvn-notice is-error pbvn-inquiry-notice" role="alert">
					<?php echo esc_html( isset( $pbvn_errors[ $pbvn_code ] ) ? $pbvn_errors[ $pbvn_code ] : 'Có lỗi xảy ra khi gửi yêu cầu. Vui lòng thử lại.' ); ?>
				</div>
			<?php endif; ?>

			<form id="pbvn_tech_form" class="pbvn-inquiry-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
				<input type="hidden" name="action" value="posbank_vn_tech_lead"/>
				<?php wp_nonce_field( 'posbank_vn_tech_lead', 'posbank_vn_tech_lead_nonce', false ); ?>

				<div class="pbvn-hp" aria-hidden="true">
					<label for="pbvn_tech_hp">Không điền trường này</label>
					<input type="text" id="pbvn_tech_hp" name="pbvn_hp" tabindex="-1" autocomplete="off"/>
				</div>

				<table class="tbw01">
					<tbody>
						<tr>
							<th scope="row"><label for="pbvn_t_name">Họ và tên <mark>*</mark></label></th>
							<td>
								<div class="form-item">
									<input type="text" class="inp" id="pbvn_t_name" name="pbvn_name" required maxlength="100" placeholder="Họ và tên"/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_t_company">Công ty / Đơn vị <mark>*</mark></label></th>
							<td>
								<div class="form-item">
									<input type="text" class="inp" id="pbvn_t_company" name="pbvn_company" required maxlength="150" placeholder="Tên công ty hoặc đơn vị"/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_t_phone">Số điện thoại <mark>*</mark></label></th>
							<td>
								<div class="form-item">
									<input type="tel" class="inp" id="pbvn_t_phone" name="pbvn_phone" required maxlength="30" placeholder="Số điện thoại liên hệ"/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_t_email">Email <mark>*</mark></label></th>
							<td>
								<div class="form-item">
									<input type="email" class="inp" id="pbvn_t_email" name="pbvn_email" required maxlength="100" placeholder="Địa chỉ email"/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_t_province">Tỉnh / Thành phố <mark>*</mark></label></th>
							<td>
								<select class="region_select" id="pbvn_t_province" name="pbvn_province" required>
									<option value="">Chọn Tỉnh / Thành phố</option>
									<?php foreach ( $pbvn_provinces as $prov ) : ?>
										<option value="<?php echo esc_attr( $prov ); ?>"><?php echo esc_html( $prov ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_t_address">Địa chỉ</label></th>
							<td>
								<div class="form-item">
									<input type="text" class="inp" id="pbvn_t_address" name="pbvn_address" maxlength="200" placeholder="Số nhà, đường, quận/huyện"/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_t_model">Mã sản phẩm <mark>*</mark></label></th>
							<td>
								<div class="form-item">
									<input type="text" class="inp pbvn-ff-model-input" id="pbvn_t_model" name="pbvn_model" list="pbvn-model-suggestions" required maxlength="150" value="<?php echo esc_attr( $pbvn_prefill ); ?>" placeholder="VD: FORGED 1560, MAZIC PRIME 1560, KDS 2700..."/>
									<datalist id="pbvn-model-suggestions">
										<?php foreach ( $pbvn_model_list as $p_item ) : ?>
											<?php $m_code = (string) posbank_vn_get_acf_or_meta( $p_item->ID, 'pb_model_code', '_pbvn_model', '' ); ?>
											<option value="<?php echo esc_attr( $m_code ? $m_code : $p_item->post_title ); ?>"></option>
										<?php endforeach; ?>
									</datalist>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_t_serial">Số sê-ri (S/N) <mark>*</mark></label></th>
							<td>
								<div class="form-item">
									<input type="text" class="inp" id="pbvn_t_serial" name="pbvn_serial" required maxlength="100" placeholder="Xem tem dán mặt sau hoặc đáy thiết bị"/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_t_message">Mô tả sự cố <mark>*</mark></label></th>
							<td>
								<div class="form-item">
									<textarea class="textarea" id="pbvn_t_message" name="pbvn_message" required maxlength="2500" placeholder="Mô tả hiện tượng lỗi, thời điểm xảy ra, hệ điều hành đang sử dụng..."></textarea>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_t_file">Đính kèm ảnh / nhật ký lỗi</label></th>
							<td>
								<div class="pbvn-file-upload-cell">
									<input type="file" id="pbvn_t_file" name="pbvn_attachment" accept=".jpg,.jpeg,.png,.pdf,.zip" data-pbvn-max-bytes="5242880"/>
									<p class="pbvn-field-hint">Tùy chọn · Chấp nhận <code>.jpg</code>, <code>.jpeg</code>, <code>.png</code>, <code>.pdf</code>, <code>.zip</code> — dung lượng tối đa <strong>5MB</strong>.</p>
									<p id="pbvn-file-error" class="pbvn-file-error" role="alert" hidden></p>
								</div>
							</td>
						</tr>
					</tbody>
				</table>

				<div class="agree-box">
					<label class="pbvn-agree-row">
						<input type="checkbox" class="agree_check" name="pbvn_privacy_consent" value="1" required/>
						<span>Tôi đồng ý với <a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>" target="_blank" rel="noopener noreferrer">Chính sách bảo mật</a> của POSBANK Việt Nam <mark>*</mark></span>
					</label>
				</div>

				<div class="page-btn-wrap">
					<button type="submit" class="btn-blue submit-btn">Gửi yêu cầu</button>
					<button type="reset" class="btn-gray reset-btn">Làm lại</button>
				</div>
			</form>

			<div class="pbvn-inquiry-quickbar">
				<div class="pbvn-inquiry-quickbar-item">
					<strong>Kỹ thuật &amp; Bảo hành <?php echo esc_html( $pbvn_c['short'] ); ?></strong>
					<span>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a> · Email: <a href="mailto:<?php echo esc_attr( $pbvn_c['email_support'] ); ?>"><?php echo esc_html( $pbvn_c['email_support'] ); ?></a></span>
				</div>
				<a class="pbvn-inquiry-switch" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Cần tư vấn mua hàng / báo giá? Chuyển sang Biểu mẫu Tư vấn →</a>
			</div>
		</div>
	</section>
</main>

<?php
posbank_vn_site_footer();
