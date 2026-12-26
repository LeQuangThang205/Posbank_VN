<?php
/**
 * Template Name: POSBANK VN – Tư vấn & Báo giá
 * Description: Giao diện 1:1 chuẩn posbank.com/contact/inquiry-gen.php (bảng .tbw01 tối giản,
 * 63 tỉnh/TP Việt Nam, prefill ?model=, lưu CPT posbank_lead + gửi email qua FluentSMTP).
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

// Chia đều nhóm sản phẩm quan tâm thành 2 cột giống 1:1 posbank.com/contact/inquiry-gen.php.
$pbvn_half   = (int) ceil( count( $pbvn_groups ) / 2 );
$pbvn_col_1  = array_slice( $pbvn_groups, 0, $pbvn_half );
$pbvn_col_2  = array_slice( $pbvn_groups, $pbvn_half );

posbank_vn_head(
	array(
		'title'       => 'Tư vấn & Báo giá – POSBANK Việt Nam',
		'description' => 'Gửi yêu cầu tư vấn cấu hình, báo giá thiết bị POS, Kiosk, KDS và hợp tác dự án POSBANK tại Việt Nam qua Multimex.',
		'body_class'  => 'pbvn-contact pbvn-quote-page pbvn-inquiry-official',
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
			<span>Tư vấn &amp; Báo giá</span>
		</nav>
	</div>

	<section class="sub-header">
		<h1 class="sub-tit">TƯ VẤN &amp; BÁO GIÁ</h1>
		<div class="sub-desc">
			Nếu quý khách cần hỗ trợ tư vấn sản phẩm hoặc yêu cầu báo giá, vui lòng gửi biểu mẫu <strong>[Tư vấn &amp; Báo giá]</strong> cho chúng tôi.
		</div>
	</section>

	<section class="sub-page-wrap" id="bao-gia">
		<div class="tbl-wrap">
			<?php if ( 'success' === $pbvn_status ) : ?>
				<div class="pbvn-notice is-success pbvn-inquiry-notice" role="status">
					<strong>Cảm ơn quý khách!</strong> Yêu cầu tư vấn / báo giá đã được gửi tới đội ngũ kinh doanh <strong><?php echo esc_html( $pbvn_c['short'] ); ?></strong>. Chúng tôi sẽ phản hồi trong vòng 24 giờ làm việc.
				</div>
			<?php elseif ( 'error' === $pbvn_status ) : ?>
				<div class="pbvn-notice is-error pbvn-inquiry-notice" role="alert">
					<?php echo esc_html( isset( $pbvn_errors[ $pbvn_code ] ) ? $pbvn_errors[ $pbvn_code ] : 'Có lỗi xảy ra khi gửi yêu cầu. Vui lòng thử lại.' ); ?>
				</div>
			<?php endif; ?>

			<form id="pbvn_lead_form" class="pbvn-inquiry-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="posbank_vn_lead"/>
				<input type="hidden" name="pbvn_form_mode" value="quote_full"/>
				<input type="hidden" name="pbvn_source" value="<?php echo esc_attr( home_url( '/lien-he-bao-gia/' ) ); ?>"/>
				<?php wp_nonce_field( 'posbank_vn_lead', 'posbank_vn_lead_nonce', false ); ?>

				<div class="pbvn-hp" aria-hidden="true">
					<label for="pbvn_hp">Không điền trường này</label>
					<input type="text" id="pbvn_hp" name="pbvn_hp" tabindex="-1" autocomplete="off"/>
				</div>

				<table class="tbw01">
					<tbody>
						<tr>
							<th scope="row"><label for="pbvn_name">Họ và tên <mark>*</mark></label></th>
							<td colspan="2">
								<div class="form-item">
									<input type="text" class="inp" id="pbvn_name" name="pbvn_name" required maxlength="100" placeholder="Họ và tên" autocomplete="name"/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_company">Công ty / Đơn vị <mark>*</mark></label></th>
							<td colspan="2">
								<div class="form-item">
									<input type="text" class="inp" id="pbvn_company" name="pbvn_company" required maxlength="150" placeholder="Tên công ty hoặc đơn vị" autocomplete="organization"/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_phone">Số điện thoại <mark>*</mark></label></th>
							<td colspan="2">
								<div class="form-item">
									<input type="tel" class="inp" id="pbvn_phone" name="pbvn_phone" required maxlength="30" placeholder="Số điện thoại liên hệ" autocomplete="tel"/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_email">Email <mark>*</mark></label></th>
							<td colspan="2">
								<div class="form-item">
									<input type="email" class="inp" id="pbvn_email" name="pbvn_email" required maxlength="100" placeholder="Địa chỉ email" autocomplete="email"/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_province">Tỉnh / Thành phố <mark>*</mark></label></th>
							<td colspan="2">
								<select class="region_select" id="pbvn_province" name="pbvn_province" required>
									<option value="">Chọn Tỉnh / Thành phố</option>
									<?php foreach ( $pbvn_provinces as $prov ) : ?>
										<option value="<?php echo esc_attr( $prov ); ?>"><?php echo esc_html( $prov ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_address">Địa chỉ</label></th>
							<td colspan="2">
								<div class="form-item">
									<input type="text" class="inp" id="pbvn_address" name="pbvn_address" maxlength="200" placeholder="Số nhà, đường, quận/huyện"/>
								</div>
							</td>
						</tr>
						<tr class="pbvn-row-interest">
							<th scope="row">Sản phẩm quan tâm</th>
							<td class="pbvn-wish-col">
								<?php foreach ( $pbvn_col_1 as $g ) : ?>
									<label class="wish_div">
										<input type="checkbox" class="wish_input" name="pbvn_product_groups[]" value="<?php echo esc_attr( $g ); ?>" <?php checked( strtolower( $pbvn_prefill ) === strtolower( $g ) ); ?>/>
										<span><?php echo esc_html( $g ); ?></span>
									</label>
								<?php endforeach; ?>
							</td>
							<td class="pbvn-wish-col">
								<?php foreach ( $pbvn_col_2 as $g ) : ?>
									<label class="wish_div">
										<input type="checkbox" class="wish_input" name="pbvn_product_groups[]" value="<?php echo esc_attr( $g ); ?>" <?php checked( strtolower( $pbvn_prefill ) === strtolower( $g ) ); ?>/>
										<span><?php echo esc_html( $g ); ?></span>
									</label>
								<?php endforeach; ?>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_model">Mã máy đang quan tâm</label></th>
							<td colspan="2">
								<div class="form-item">
									<input type="text" class="inp pbvn-ff-model-input" id="pbvn_model" name="pbvn_model" maxlength="150" value="<?php echo esc_attr( $pbvn_prefill ); ?>" placeholder="VD: FORGED 1560, MAZIC PRIME 1560, MAZIC K 2150..."/>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="pbvn_message">Nội dung yêu cầu <mark>*</mark></label></th>
							<td colspan="2">
								<div class="form-item">
									<textarea class="textarea" id="pbvn_message" name="pbvn_message" required maxlength="2000" placeholder="Nhập nội dung cần tư vấn (số lượng dự kiến, mô hình kinh doanh, thời gian triển khai...)"></textarea>
								</div>
							</td>
						</tr>
					</tbody>
				</table>

				<div class="agree-box">
					<label class="pbvn-agree-row">
						<input type="checkbox" class="subs_check" name="pbvn_newsletter" value="1"/>
						<span>Đăng ký nhận bản tin sản phẩm &amp; sự kiện từ POSBANK Việt Nam</span>
					</label>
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
					<strong><?php echo esc_html( $pbvn_c['distributor'] ); ?></strong>
					<span>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a> · Email: <a href="mailto:<?php echo esc_attr( $pbvn_c['email'] ); ?>"><?php echo esc_html( $pbvn_c['email'] ); ?></a></span>
				</div>
				<a class="pbvn-inquiry-switch" href="<?php echo esc_url( posbank_vn_tech_support_url() ); ?>">Cần hỗ trợ kỹ thuật / bảo hành? Chuyển sang Biểu mẫu Kỹ thuật →</a>
			</div>
		</div>
	</section>
</main>

<?php
posbank_vn_site_footer();
