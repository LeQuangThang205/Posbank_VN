<?php
/**
 * Template Name: POSBANK VN – Tư vấn & Báo giá
 * Description: Form nghiệp vụ 1 (ưu tiên Fluent Forms Free kèm Entries/Export Excel, fallback PHP form đầy đủ).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c         = posbank_vn_contact_info();
$pbvn_provinces = posbank_vn_vietnam_provinces();
$pbvn_groups    = posbank_vn_interest_groups();

$pbvn_prefill = '';
if ( isset( $_GET['model'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$pbvn_prefill = sanitize_text_field( wp_unslash( $_GET['model'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
} elseif ( isset( $_GET['product'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$pbvn_prefill = sanitize_text_field( wp_unslash( $_GET['product'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

$pbvn_status = isset( $_GET['pbvn_lead'] ) ? sanitize_key( wp_unslash( $_GET['pbvn_lead'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_code   = isset( $_GET['pbvn_code'] ) ? sanitize_key( wp_unslash( $_GET['pbvn_code'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$pbvn_errors = array(
	'session'    => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và gửi lại yêu cầu.',
	'rate_limit' => 'Bạn đã gửi quá nhiều yêu cầu liên tiếp. Vui lòng thử lại sau ít phút.',
	'name'       => 'Vui lòng nhập họ và tên.',
	'company'    => 'Vui lòng nhập tên công ty / đơn vị.',
	'contact'    => 'Vui lòng nhập số điện thoại hợp lệ.',
	'email'      => 'Vui lòng nhập địa chỉ email hợp lệ.',
	'province'   => 'Vui lòng chọn Tỉnh / Thành phố.',
	'message'    => 'Vui lòng nhập nội dung yêu cầu.',
	'consent'    => 'Vui lòng đồng ý với Chính sách bảo mật để tiếp tục.',
	'save'       => 'Không thể lưu yêu cầu lúc này. Vui lòng thử lại hoặc gọi hotline ' . $pbvn_c['hotline'] . '.',
);

$pbvn_ff_id = function_exists( 'posbank_vn_get_active_quote_form_id' ) ? (int) posbank_vn_get_active_quote_form_id() : 0;

posbank_vn_head(
	array(
		'title'       => 'Tư vấn & Báo giá – POSBANK Việt Nam',
		'description' => 'Gửi yêu cầu tư vấn cấu hình, báo giá thiết bị POS, Kiosk, KDS và hợp tác dự án POSBANK tại Việt Nam qua Multimex.',
		'body_class'  => 'pbvn-contact pbvn-quote-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Kinh doanh</span>
		<h1>Yêu cầu Tư vấn &amp; Báo giá</h1>
		<p>Đội ngũ kinh doanh Multimex Việt Nam sẽ tiếp nhận và gửi báo giá, tư vấn cấu hình tối ưu trong vòng 24 giờ làm việc.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>">Liên hệ</a>
		<span class="sep">/</span>
		<span>Tư vấn &amp; Báo giá</span>
	</nav>

	<div class="pbvn-form-page-grid">
		<div class="pbvn-form-card" id="bao-gia">
			<h2>Thông tin yêu cầu báo giá</h2>
			<p>Các trường có dấu <span class="req">*</span> là bắt buộc. Thông tin của quý khách được bảo mật theo <a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>">Chính sách bảo mật</a>.</p>

			<?php if ( $pbvn_ff_id > 0 ) : ?>
				<div class="pbvn-ff-wrap" data-pbvn-prefill-model="<?php echo esc_attr( $pbvn_prefill ); ?>">
					<?php echo do_shortcode( '[fluentform id="' . $pbvn_ff_id . '"]' ); ?>
				</div>
			<?php else : ?>
				<?php if ( 'success' === $pbvn_status ) : ?>
					<div class="pbvn-notice is-success" role="status">
						<strong>Cảm ơn quý khách!</strong> Yêu cầu tư vấn / báo giá đã được gửi tới đội ngũ kinh doanh <strong><?php echo esc_html( $pbvn_c['short'] ); ?></strong>. Chúng tôi sẽ phản hồi trong vòng 24 giờ làm việc.
					</div>
				<?php elseif ( 'error' === $pbvn_status ) : ?>
					<div class="pbvn-notice is-error" role="alert">
						<?php echo esc_html( isset( $pbvn_errors[ $pbvn_code ] ) ? $pbvn_errors[ $pbvn_code ] : 'Có lỗi xảy ra khi gửi yêu cầu. Vui lòng thử lại.' ); ?>
					</div>
				<?php endif; ?>

				<form id="pbvn_lead_form" class="pbvn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
					<input type="hidden" name="action" value="posbank_vn_lead"/>
					<input type="hidden" name="pbvn_form_mode" value="quote_full"/>
					<input type="hidden" name="pbvn_source" value="<?php echo esc_attr( home_url( '/lien-he-bao-gia/' ) ); ?>"/>
					<?php wp_nonce_field( 'posbank_vn_lead', 'posbank_vn_lead_nonce', false ); ?>

					<div class="pbvn-hp" aria-hidden="true">
						<label for="pbvn_hp">Không điền trường này</label>
						<input type="text" id="pbvn_hp" name="pbvn_hp" tabindex="-1" autocomplete="off"/>
					</div>

					<div class="pbvn-form-grid">
						<div>
							<label for="pbvn_name">Họ và tên <span class="req">*</span></label>
							<input type="text" id="pbvn_name" name="pbvn_name" required maxlength="100" placeholder="VD: Nguyễn Văn A" autocomplete="name"/>
						</div>
						<div>
							<label for="pbvn_company">Công ty / Đơn vị <span class="req">*</span></label>
							<input type="text" id="pbvn_company" name="pbvn_company" required maxlength="150" placeholder="VD: Công ty TNHH ABC" autocomplete="organization"/>
						</div>
						<div>
							<label for="pbvn_phone">Số điện thoại <span class="req">*</span></label>
							<input type="tel" id="pbvn_phone" name="pbvn_phone" required maxlength="30" placeholder="VD: 09xx xxx xxx" autocomplete="tel"/>
						</div>
						<div>
							<label for="pbvn_email">Email <span class="req">*</span></label>
							<input type="email" id="pbvn_email" name="pbvn_email" required maxlength="100" placeholder="VD: ban@congty.vn" autocomplete="email"/>
						</div>
						<div>
							<label for="pbvn_province">Tỉnh / Thành phố <span class="req">*</span></label>
							<select id="pbvn_province" name="pbvn_province" required>
								<option value="">— Chọn Tỉnh / Thành phố —</option>
								<?php foreach ( $pbvn_provinces as $prov ) : ?>
									<option value="<?php echo esc_attr( $prov ); ?>"><?php echo esc_html( $prov ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div>
							<label for="pbvn_address">Địa chỉ</label>
							<input type="text" id="pbvn_address" name="pbvn_address" maxlength="200" placeholder="Số nhà, đường, quận/huyện..."/>
						</div>

						<div class="pbvn-field-full">
							<label>Sản phẩm / Giải pháp quan tâm</label>
							<div class="pbvn-checkbox-grid">
								<?php foreach ( $pbvn_groups as $g ) : ?>
									<label class="pbvn-check-item">
										<input type="checkbox" name="pbvn_product_groups[]" value="<?php echo esc_attr( $g ); ?>" <?php checked( strtolower( $pbvn_prefill ) === strtolower( $g ) ); ?>/>
										<span><?php echo esc_html( $g ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="pbvn-field-full">
							<label for="pbvn_model">Mã máy đang quan tâm</label>
							<input type="text" id="pbvn_model" name="pbvn_model" class="pbvn-ff-model-input" maxlength="150" value="<?php echo esc_attr( $pbvn_prefill ); ?>" placeholder="VD: FORGED 1560, MAZIC K 2150..."/>
						</div>

						<div class="pbvn-field-full">
							<label for="pbvn_message">Nội dung yêu cầu <span class="req">*</span></label>
							<textarea id="pbvn_message" name="pbvn_message" required rows="5" maxlength="2000" placeholder="Số lượng dự kiến, mô hình kinh doanh, thời gian cần triển khai..."></textarea>
						</div>

						<div class="pbvn-field-full pbvn-consent-stack">
							<label class="pbvn-check-item">
								<input type="checkbox" name="pbvn_newsletter" value="1"/>
								<span>Đăng ký nhận bản tin sản phẩm &amp; chương trình ưu đãi từ POSBANK Việt Nam.</span>
							</label>
							<label class="pbvn-check-item">
								<input type="checkbox" name="pbvn_privacy_consent" value="1" required/>
								<span>Tôi đã đọc và đồng ý với <a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>" target="_blank" rel="noopener noreferrer">Chính sách bảo mật</a> của POSBANK Việt Nam. <span class="req">*</span></span>
							</label>
						</div>
					</div>

					<div class="pbvn-form-actions">
						<button type="submit" class="pbvn-btn pbvn-btn-primary">Gửi yêu cầu tư vấn / báo giá</button>
						<a class="pbvn-btn pbvn-btn-ghost" href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>">Hotline <?php echo esc_html( $pbvn_c['hotline'] ); ?></a>
					</div>
				</form>
			<?php endif; ?>
		</div>

		<aside class="pbvn-info-list">
			<div class="pbvn-info-card">
				<div class="icon"><i class="el-icon-phone-outline" aria-hidden="true"></i></div>
				<div>
					<h3>Hotline Kinh doanh</h3>
					<p><a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><strong><?php echo esc_html( $pbvn_c['hotline'] ); ?></strong></a></p>
					<p>Điện thoại HN: <?php echo esc_html( $pbvn_c['phone_hn'] ); ?><br/>Điện thoại HCM: <?php echo esc_html( $pbvn_c['phone_hcm'] ); ?></p>
				</div>
			</div>

			<div class="pbvn-info-card">
				<div class="icon"><i class="el-icon-message" aria-hidden="true"></i></div>
				<div>
					<h3>Email &amp; Zalo</h3>
					<p>Email kinh doanh: <a href="mailto:<?php echo esc_attr( $pbvn_c['email'] ); ?>"><?php echo esc_html( $pbvn_c['email'] ); ?></a></p>
					<?php if ( ! empty( $pbvn_c['zalo'] ) ) : ?>
						<p><a href="<?php echo esc_url( $pbvn_c['zalo'] ); ?>" target="_blank" rel="noopener noreferrer">Nhắn Zalo tư vấn ngay ↗</a></p>
					<?php endif; ?>
					<p>Giờ làm việc: Thứ 2 – Thứ 6 (8:00 – 17:30)</p>
				</div>
			</div>

			<div class="pbvn-info-card">
				<div class="icon"><i class="el-icon-s-tools" aria-hidden="true"></i></div>
				<div>
					<h3>Cần hỗ trợ kỹ thuật / bảo hành?</h3>
					<p>Vui lòng gửi phiếu kỹ thuật kèm mã máy, số sê-ri (S/N) và ảnh chụp lỗi để được kỹ thuật viên xử lý nhanh hơn.</p>
					<p style="margin-top:8px;"><a href="<?php echo esc_url( posbank_vn_tech_support_url() ); ?>">Chuyển sang Biểu mẫu Kỹ thuật →</a></p>
				</div>
			</div>
		</aside>
	</div>
</div>

<?php
posbank_vn_site_footer();
