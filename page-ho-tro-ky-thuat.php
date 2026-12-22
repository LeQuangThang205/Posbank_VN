<?php
/**
 * Template Name: POSBANK VN – Hỗ trợ kỹ thuật & Bảo hành
 * Description: Quy trình tiếp nhận & bảo hành 4 bước, kênh liên hệ kỹ thuật trực tiếp và 3 trung tâm Hà Nội / Đà Nẵng / TP.HCM.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c        = posbank_vn_contact_info();
$pbvn_tech_url = posbank_vn_tech_support_url();

posbank_vn_head(
	array(
		'title'       => 'Hỗ trợ kỹ thuật & Bảo hành – POSBANK Việt Nam',
		'description' => 'Dịch vụ hỗ trợ kỹ thuật, quy trình bảo hành 4 bước và 3 trung tâm tiếp nhận chính hãng POSBANK tại Hà Nội, Đà Nẵng và TP. Hồ Chí Minh.',
		'body_class'  => 'pbvn-tech-support-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Hậu mãi chính hãng</span>
		<h1>Hỗ trợ kỹ thuật &amp; Bảo hành</h1>
		<p>Multimex Việt Nam trực tiếp phụ trách tư vấn kỹ thuật, chẩn đoán từ xa, bảo hành chính hãng và cung ứng linh phụ kiện thay thế cho toàn bộ thiết bị POSBANK trên toàn quốc.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Breadcrumb">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( home_url( '/ho-tro/' ) ); ?>">Hỗ trợ</a>
		<span class="sep">/</span>
		<span>Hỗ trợ kỹ thuật &amp; Bảo hành</span>
	</nav>
</div>

<section class="pbvn-section" id="quy-trinh-bao-hanh">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Quy trình tiêu chuẩn</span>
			<h2>Quy trình tiếp nhận &amp; bảo hành 4 bước</h2>
			<p>Minh bạch, nhanh chóng từ lúc tiếp nhận thông tin sự cố đến khi kiểm định chất lượng và bàn giao lại thiết bị.</p>
		</div>

		<div class="pbvn-steps-grid">
			<article class="pbvn-step-card">
				<div class="pbvn-step-num">01</div>
				<h3>Gửi yêu cầu kèm Model &amp; S/N</h3>
				<p>Khách hàng liên hệ qua Hotline, Email hoặc biểu mẫu kỹ thuật, cung cấp tên model, số Serial (S/N) và mô tả/ảnh lỗi gặp phải.</p>
			</article>

			<article class="pbvn-step-card">
				<div class="pbvn-step-num">02</div>
				<h3>Chẩn đoán &amp; hỗ trợ từ xa</h3>
				<p>Kỹ thuật viên Multimex kiểm tra nhanh qua điện thoại hoặc công cụ điều khiển từ xa để xử lý các lỗi driver, phần mềm, cấu hình cơ bản.</p>
			</article>

			<article class="pbvn-step-card">
				<div class="pbvn-step-num">03</div>
				<h3>Tiếp nhận tại 3 trung tâm</h3>
				<p>Trường hợp cần kiểm tra phần cứng, thiết bị được tiếp nhận tại trung tâm bảo hành Hà Nội, Đà Nẵng hoặc TP. Hồ Chí Minh.</p>
			</article>

			<article class="pbvn-step-card">
				<div class="pbvn-step-num">04</div>
				<h3>Kiểm tra chất lượng &amp; bàn giao</h3>
				<p>Sau khi sửa chữa hoặc thay thế linh kiện chính hãng, thiết bị được chạy kiểm thử ổn định trước khi bàn giao lại cho khách hàng.</p>
			</article>
		</div>
	</div>
</section>

<section class="pbvn-section is-soft" id="kenh-ky-thuat">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Liên hệ trực tiếp</span>
			<h2>Kênh hỗ trợ kỹ thuật &amp; 3 trung tâm bảo hành</h2>
			<p>Liên hệ ngay trung tâm gần nhất để được đội ngũ kỹ thuật Multimex Việt Nam hỗ trợ trong giờ hành chính.</p>
		</div>

		<div class="pbvn-tech-channels">
			<div class="pbvn-office-card pbvn-tech-highlight">
				<span class="label">Hotline &amp; Email kỹ thuật</span>
				<h3>Tiếp nhận toàn quốc</h3>
				<p>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a></p>
				<p>Tel Hà Nội: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hn_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hn'] ); ?></a></p>
				<p>Tel TP.HCM: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hcm_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hcm'] ); ?></a></p>
				<p>Email hỗ trợ: <a href="mailto:<?php echo esc_attr( $pbvn_c['email_support'] ); ?>"><?php echo esc_html( $pbvn_c['email_support'] ); ?></a></p>
			</div>

			<div class="pbvn-office-card">
				<span class="label">Miền Bắc</span>
				<h3>Trung tâm Hà Nội</h3>
				<p><?php echo esc_html( $pbvn_c['address_hn'] ); ?></p>
				<p>Tel: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hn_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hn'] ); ?></a></p>
				<?php if ( ! empty( $pbvn_c['map_hn'] ) ) : ?>
					<p style="margin-top:10px;"><a href="<?php echo esc_url( $pbvn_c['map_hn'] ); ?>" target="_blank" rel="noopener noreferrer">Xem bản đồ →</a></p>
				<?php endif; ?>
			</div>

			<div class="pbvn-office-card">
				<span class="label">Miền Trung</span>
				<h3>Trung tâm Đà Nẵng</h3>
				<p><?php echo esc_html( $pbvn_c['address_dn'] ); ?></p>
				<p>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a></p>
				<?php if ( ! empty( $pbvn_c['map_dn'] ) ) : ?>
					<p style="margin-top:10px;"><a href="<?php echo esc_url( $pbvn_c['map_dn'] ); ?>" target="_blank" rel="noopener noreferrer">Xem bản đồ →</a></p>
				<?php endif; ?>
			</div>

			<div class="pbvn-office-card">
				<span class="label">Miền Nam</span>
				<h3>Trung tâm TP. Hồ Chí Minh</h3>
				<p><?php echo esc_html( $pbvn_c['address_hcm'] ); ?></p>
				<p>Tel: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hcm_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hcm'] ); ?></a></p>
				<?php if ( ! empty( $pbvn_c['map_hcm'] ) ) : ?>
					<p style="margin-top:10px;"><a href="<?php echo esc_url( $pbvn_c['map_hcm'] ); ?>" target="_blank" rel="noopener noreferrer">Xem bản đồ →</a></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần kiểm tra thiết bị hoặc hỗ trợ kỹ thuật ngay?</h2>
			<p>Gửi phiếu yêu cầu cho Multimex hoặc tự tra cứu driver, tài liệu và câu hỏi thường gặp.</p>
		</div>
		<div class="pbvn-cta-actions">
			<a class="pbvn-btn" href="<?php echo esc_url( $pbvn_tech_url ); ?>">Gửi yêu cầu hỗ trợ kỹ thuật</a>
			<a class="pbvn-btn pbvn-btn-outline-light" href="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">Trung tâm tải về</a>
			<a class="pbvn-btn pbvn-btn-outline-light" href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">Câu hỏi thường gặp</a>
		</div>
	</div>
</section>

<?php
posbank_vn_site_footer();
