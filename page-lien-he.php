<?php
/**
 * Template Name: POSBANK VN – Liên hệ
 * Description: Trang Hub Liên hệ Multimex Việt Nam điều hướng sang 2 form nghiệp vụ (Báo giá & Kỹ thuật) và 3 chi nhánh.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c = posbank_vn_contact_info();

posbank_vn_head(
	array(
		'title'       => 'Liên hệ – POSBANK Việt Nam',
		'description' => 'Liên hệ Multimex Việt Nam – chọn Yêu cầu Tư vấn / Báo giá hoặc Hỗ trợ kỹ thuật & Bảo hành chính hãng POSBANK. Hotline ' . $pbvn_c['hotline'] . '.',
		'body_class'  => 'pbvn-contact pbvn-contact-hub',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Liên hệ</span>
		<h1>Liên hệ <?php echo esc_html( $pbvn_c['short'] ); ?></h1>
		<p>Chọn đúng kênh tiếp nhận để đội ngũ kinh doanh hoặc kỹ thuật của chúng tôi hỗ trợ quý khách nhanh chóng nhất.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<span>Liên hệ</span>
	</nav>
</div>

<section class="pbvn-section">
	<div class="pbvn-container">
		<div class="pbvn-contact-hub-grid">
			<article class="pbvn-hub-big-card" id="bao-gia">
				<div class="pbvn-cap-icon"><i class="el-icon-document" aria-hidden="true"></i></div>
				<h2>Yêu cầu Tư vấn / Báo giá</h2>
				<p>Dành cho khách hàng doanh nghiệp, đại lý và đối tác dự án cần tư vấn cấu hình, báo giá số lượng, đặt hàng dự án hoặc hợp tác sản xuất theo yêu cầu.</p>
				<ul>
					<li>Email kinh doanh: <a href="mailto:<?php echo esc_attr( $pbvn_c['email'] ); ?>"><?php echo esc_html( $pbvn_c['email'] ); ?></a></li>
					<li>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a></li>
				</ul>
				<a class="pbvn-btn pbvn-btn-primary" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Mở biểu mẫu Tư vấn &amp; Báo giá →</a>
			</article>

			<article class="pbvn-hub-big-card is-tech" id="ky-thuat">
				<div class="pbvn-cap-icon"><i class="el-icon-s-tools" aria-hidden="true"></i></div>
				<h2>Hỗ trợ kỹ thuật &amp; Bảo hành</h2>
				<p>Dành cho khách hàng đang sử dụng thiết bị POSBANK cần hỗ trợ cài đặt trình điều khiển, xử lý sự cố (đính kèm ảnh chụp/nhật ký lỗi ≤ 5MB) hoặc gửi bảo hành chính hãng.</p>
				<ul>
					<li>Email kỹ thuật: <a href="mailto:<?php echo esc_attr( $pbvn_c['email_support'] ); ?>"><?php echo esc_html( $pbvn_c['email_support'] ); ?></a></li>
					<li>Cấp mã tiếp nhận tự động (<code>PBVN-TECH-...</code>)</li>
				</ul>
				<a class="pbvn-btn pbvn-btn-primary" href="<?php echo esc_url( posbank_vn_tech_support_url() ); ?>">Mở biểu mẫu Hỗ trợ kỹ thuật →</a>
			</article>
		</div>
	</div>
</section>

<section class="pbvn-section is-soft">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">3 Chi nhánh toàn quốc</span>
			<h2>Hệ thống văn phòng <?php echo esc_html( $pbvn_c['short'] ); ?></h2>
			<p>Trực tiếp tư vấn, giao nhận và tiếp nhận bảo hành tại Hà Nội, Đà Nẵng và TP. Hồ Chí Minh.</p>
		</div>

		<div class="pbvn-office-grid">
			<div class="pbvn-office-card">
				<span class="label">Miền Bắc · Trụ sở chính</span>
				<h3>Hà Nội</h3>
				<p><?php echo esc_html( $pbvn_c['address_hn'] ); ?></p>
				<p>Điện thoại: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hn_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hn'] ); ?></a></p>
			</div>
			<div class="pbvn-office-card">
				<span class="label">Miền Trung · Chi nhánh</span>
				<h3>Đà Nẵng</h3>
				<p><?php echo esc_html( $pbvn_c['address_dn'] ); ?></p>
				<p>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a></p>
			</div>
			<div class="pbvn-office-card">
				<span class="label">Miền Nam · Chi nhánh</span>
				<h3>TP. Hồ Chí Minh</h3>
				<p><?php echo esc_html( $pbvn_c['address_hcm'] ); ?></p>
				<p>Điện thoại: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hcm_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hcm'] ); ?></a></p>
			</div>
		</div>

		<div style="text-align:center;margin-top:26px;">
			<a class="pbvn-btn pbvn-btn-outline pbvn-btn-sm" href="<?php echo esc_url( home_url( '/phan-phoi-viet-nam/#ban-do-chi-nhanh' ) ); ?>">Xem bản đồ chỉ đường 3 chi nhánh →</a>
		</div>
	</div>
</section>

<?php
posbank_vn_site_footer();
