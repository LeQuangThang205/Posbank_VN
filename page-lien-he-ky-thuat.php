<?php
/**
 * Template Name: POSBANK VN – Liên hệ kỹ thuật
 * Description: Form nghiệp vụ 2 (Hỗ trợ kỹ thuật & Bảo hành) có upload ảnh/log <= 5MB, mã tiếp nhận tự động PBVN-TECH-*.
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

$pbvn_ff_tech_id = function_exists( 'posbank_vn_get_active_tech_form_id' ) ? (int) posbank_vn_get_active_tech_form_id() : 0;

posbank_vn_head(
	array(
		'title'       => 'Hỗ trợ kỹ thuật & Bảo hành – Liên hệ POSBANK Việt Nam',
		'description' => 'Gửi yêu cầu hỗ trợ kỹ thuật, bảo hành thiết bị POSBANK kèm mã máy, số sê-ri (S/N) và ảnh hoặc nhật ký lỗi tại Multimex Việt Nam.',
		'body_class'  => 'pbvn-contact pbvn-tech-form-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Kỹ thuật &amp; Bảo hành</span>
		<h1>Gửi yêu cầu Hỗ trợ kỹ thuật</h1>
		<p>Cung cấp mã máy, số sê-ri (S/N) và hình ảnh hoặc nhật ký lỗi (nếu có) để kỹ thuật viên Multimex Việt Nam chẩn đoán và hỗ trợ nhanh chóng.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>">Liên hệ</a>
		<span class="sep">/</span>
		<span>Hỗ trợ kỹ thuật &amp; Bảo hành</span>
	</nav>

	<div class="pbvn-form-page-grid">
		<div class="pbvn-form-card" id="form-ky-thuat">
			<h2>Phiếu tiếp nhận kỹ thuật</h2>
			<p>Các trường có dấu <span class="req">*</span> là bắt buộc. Sau khi gửi thành công, hệ thống cấp <strong>Mã tiếp nhận</strong> để quý khách tiện theo dõi.</p>

			<?php if ( $pbvn_ff_tech_id > 0 ) : ?>
				<div class="pbvn-ff-wrap" data-pbvn-prefill-model="<?php echo esc_attr( $pbvn_prefill ); ?>">
					<?php echo do_shortcode( '[fluentform id="' . $pbvn_ff_tech_id . '"]' ); ?>
				</div>
			<?php else : ?>
				<?php if ( 'success' === $pbvn_status ) : ?>
					<div class="pbvn-notice is-success pbvn-ticket-badge" role="status">
						<strong>Tiếp nhận yêu cầu thành công!</strong>
						<?php if ( '' !== $pbvn_ticket ) : ?>
							<div class="pbvn-ticket-code">Mã tiếp nhận: <span><?php echo esc_html( $pbvn_ticket ); ?></span></div>
						<?php endif; ?>
						<p style="margin:6px 0 0;">Email xác nhận đã được gửi tới hộp thư của quý khách. Kỹ thuật viên Multimex sẽ liên hệ hỗ trợ trong giờ hành chính.</p>
					</div>
				<?php elseif ( 'error' === $pbvn_status ) : ?>
					<div class="pbvn-notice is-error" role="alert">
						<?php echo esc_html( isset( $pbvn_errors[ $pbvn_code ] ) ? $pbvn_errors[ $pbvn_code ] : 'Có lỗi xảy ra khi gửi yêu cầu. Vui lòng thử lại.' ); ?>
					</div>
				<?php endif; ?>

				<form id="pbvn_tech_form" class="pbvn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" novalidate>
					<input type="hidden" name="action" value="posbank_vn_tech_lead"/>
					<?php wp_nonce_field( 'posbank_vn_tech_lead', 'posbank_vn_tech_lead_nonce', false ); ?>

					<div class="pbvn-hp" aria-hidden="true">
						<label for="pbvn_tech_hp">Không điền trường này</label>
						<input type="text" id="pbvn_tech_hp" name="pbvn_hp" tabindex="-1" autocomplete="off"/>
					</div>

					<div class="pbvn-form-grid">
						<div>
							<label for="pbvn_t_name">Họ và tên <span class="req">*</span></label>
							<input type="text" id="pbvn_t_name" name="pbvn_name" required maxlength="100" placeholder="VD: Trần Minh B"/>
						</div>
						<div>
							<label for="pbvn_t_company">Công ty / Đơn vị <span class="req">*</span></label>
							<input type="text" id="pbvn_t_company" name="pbvn_company" required maxlength="150" placeholder="VD: Công ty TNHH ABC"/>
						</div>
						<div>
							<label for="pbvn_t_phone">Số điện thoại <span class="req">*</span></label>
							<input type="tel" id="pbvn_t_phone" name="pbvn_phone" required maxlength="30" placeholder="VD: 09xx xxx xxx"/>
						</div>
						<div>
							<label for="pbvn_t_email">Email <span class="req">*</span></label>
							<input type="email" id="pbvn_t_email" name="pbvn_email" required maxlength="100" placeholder="VD: kythuat@congty.vn"/>
						</div>
						<div>
							<label for="pbvn_t_province">Tỉnh / Thành phố <span class="req">*</span></label>
							<select id="pbvn_t_province" name="pbvn_province" required>
								<option value="">— Chọn Tỉnh / Thành phố —</option>
								<?php foreach ( $pbvn_provinces as $prov ) : ?>
									<option value="<?php echo esc_attr( $prov ); ?>"><?php echo esc_html( $prov ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div>
							<label for="pbvn_t_address">Địa chỉ</label>
							<input type="text" id="pbvn_t_address" name="pbvn_address" maxlength="200" placeholder="Số nhà, đường, quận/huyện..."/>
						</div>
						<div>
							<label for="pbvn_t_model">Mã sản phẩm / Dòng máy <span class="req">*</span></label>
							<input type="text" id="pbvn_t_model" name="pbvn_model" class="pbvn-ff-model-input" list="pbvn-model-suggestions" required maxlength="150" value="<?php echo esc_attr( $pbvn_prefill ); ?>" placeholder="VD: FORGED 1560, KDS 2700..."/>
							<datalist id="pbvn-model-suggestions">
								<?php foreach ( $pbvn_model_list as $p_item ) : ?>
									<?php $m_code = (string) posbank_vn_get_acf_or_meta( $p_item->ID, 'pb_model_code', '_pbvn_model', '' ); ?>
									<option value="<?php echo esc_attr( $m_code ? $m_code : $p_item->post_title ); ?>"></option>
								<?php endforeach; ?>
							</datalist>
						</div>
						<div>
							<label for="pbvn_t_serial">Số sê-ri thiết bị (S/N) <span class="req">*</span></label>
							<input type="text" id="pbvn_t_serial" name="pbvn_serial" required maxlength="100" placeholder="Xem tem dán mặt sau hoặc đáy thiết bị"/>
						</div>

						<div class="pbvn-field-full">
							<label for="pbvn_t_message">Mô tả sự cố <span class="req">*</span></label>
							<textarea id="pbvn_t_message" name="pbvn_message" required rows="5" maxlength="2500" placeholder="Mô tả hiện tượng lỗi, thời điểm xảy ra, hệ điều hành đang dùng..."></textarea>
						</div>

						<div class="pbvn-field-full">
							<label for="pbvn_t_file">Đính kèm ảnh chụp / tệp nhật ký lỗi (tùy chọn, tối đa 5MB)</label>
							<input type="file" id="pbvn_t_file" name="pbvn_attachment" accept=".jpg,.jpeg,.png,.pdf,.zip" data-pbvn-max-bytes="5242880"/>
							<p class="pbvn-field-hint">Chấp nhận: <code>.jpg</code>, <code>.jpeg</code>, <code>.png</code>, <code>.pdf</code>, <code>.zip</code> — dung lượng tối đa <strong>5MB</strong>.</p>
							<p id="pbvn-file-error" class="pbvn-file-error" role="alert" hidden></p>
						</div>

						<div class="pbvn-field-full pbvn-consent-stack">
							<label class="pbvn-check-item">
								<input type="checkbox" name="pbvn_privacy_consent" value="1" required/>
								<span>Tôi đã đọc và đồng ý với <a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>" target="_blank" rel="noopener noreferrer">Chính sách bảo mật</a> của POSBANK Việt Nam. <span class="req">*</span></span>
							</label>
						</div>
					</div>

					<div class="pbvn-form-actions">
						<button type="submit" class="pbvn-btn pbvn-btn-primary">Gửi yêu cầu hỗ trợ kỹ thuật</button>
						<a class="pbvn-btn pbvn-btn-ghost" href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>">Hotline <?php echo esc_html( $pbvn_c['hotline'] ); ?></a>
					</div>
				</form>
			<?php endif; ?>
		</div>

		<aside class="pbvn-info-list">
			<div class="pbvn-info-card">
				<div class="icon"><i class="el-icon-service" aria-hidden="true"></i></div>
				<div>
					<h3>Kênh Kỹ thuật trực tiếp</h3>
					<p>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><strong><?php echo esc_html( $pbvn_c['hotline'] ); ?></strong></a></p>
					<p>Email: <a href="mailto:<?php echo esc_attr( $pbvn_c['email_support'] ); ?>"><?php echo esc_html( $pbvn_c['email_support'] ); ?></a></p>
				</div>
			</div>

			<div class="pbvn-info-card">
				<div class="icon"><i class="el-icon-office-building" aria-hidden="true"></i></div>
				<div>
					<h3>3 Trung tâm tiếp nhận bảo hành</h3>
					<p><strong>HN:</strong> <?php echo esc_html( $pbvn_c['address_hn'] ); ?></p>
					<p><strong>ĐN:</strong> <?php echo esc_html( $pbvn_c['address_dn'] ); ?></p>
					<p><strong>HCM:</strong> <?php echo esc_html( $pbvn_c['address_hcm'] ); ?></p>
				</div>
			</div>

			<div class="pbvn-info-card">
				<div class="icon"><i class="el-icon-download" aria-hidden="true"></i></div>
				<div>
					<h3>Tự tra cứu nhanh</h3>
					<p><a href="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">Tải trình điều khiển &amp; tài liệu kỹ thuật →</a></p>
					<p><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">Xem 10 câu hỏi phổ biến nhất →</a></p>
					<p><a href="<?php echo esc_url( home_url( '/ho-tro-ky-thuat/' ) ); ?>">Quy trình bảo hành 4 bước →</a></p>
				</div>
			</div>
		</aside>
	</div>
</div>

<?php
posbank_vn_site_footer();
