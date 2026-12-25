<?php
/**
 * Template Name: POSBANK VN – Hỗ trợ
 * Description: Trang Hub điều hướng sang 3 khu vực Hỗ trợ: Trung tâm tải về, Hỗ trợ kỹ thuật & Bảo hành, và Câu hỏi thường gặp (FAQ).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

posbank_vn_head(
	array(
		'title'       => 'Hỗ trợ khách hàng tại Việt Nam',
		'description' => 'Điều hướng Trung tâm tải về, Hỗ trợ kỹ thuật & Bảo hành và Câu hỏi thường gặp cho thiết bị POSBANK tại Việt Nam – vận hành bởi Multimex.',
		'body_class'  => 'pbvn-support',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Hỗ trợ</span>
		<h1>Hỗ trợ khách hàng tại Việt Nam</h1>
		<p>Multimex Việt Nam cung cấp đầy đủ tài liệu kỹ thuật, trình điều khiển chính hãng, dịch vụ bảo hành trực tiếp và kho giải đáp nhanh cho toàn bộ thiết bị POSBANK.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<span>Hỗ trợ</span>
	</nav>
</div>

<section class="pbvn-section">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Trung tâm hỗ trợ</span>
			<h2>Chọn dịch vụ hỗ trợ bạn cần</h2>
			<p>Truy cập nhanh đúng chuyên mục tài liệu, bảo hành kỹ thuật hoặc giải đáp thắc mắc thường gặp.</p>
		</div>

		<div class="pbvn-cap-grid pbvn-support-hub-grid">
			<article class="pbvn-cap-card pbvn-hub-card">
				<div class="pbvn-cap-icon"><i class="el-icon-download" aria-hidden="true"></i></div>
				<h3>Trung tâm tải về</h3>
				<p>Lọc theo 3 cấp (Loại tài liệu → Danh mục → Dòng máy) để tải ấn phẩm giới thiệu, thông số kỹ thuật, trình điều khiển, phần mềm và hướng dẫn lắp đặt mới nhất.</p>
				<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm pbvn-hub-cta" href="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">Mở Trung tâm tải về →</a>
			</article>

			<article class="pbvn-cap-card pbvn-hub-card">
				<div class="pbvn-cap-icon"><i class="el-icon-service" aria-hidden="true"></i></div>
				<h3>Hỗ trợ kỹ thuật &amp; Bảo hành</h3>
				<p>Xem quy trình tiếp nhận &amp; bảo hành 4 bước, đường dây nóng/email kỹ thuật và địa chỉ 3 trung tâm Hà Nội, Đà Nẵng, TP. Hồ Chí Minh.</p>
				<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm pbvn-hub-cta" href="<?php echo esc_url( home_url( '/ho-tro-ky-thuat/' ) ); ?>">Xem quy trình bảo hành →</a>
			</article>

			<article class="pbvn-cap-card pbvn-hub-card">
				<div class="pbvn-cap-icon"><i class="el-icon-question" aria-hidden="true"></i></div>
				<h3>Câu hỏi thường gặp</h3>
				<p>Tra cứu 10 câu hỏi phổ biến nhất và toàn bộ thắc mắc theo từng chủ đề về phần cứng, cảm ứng, nguồn điện, trình điều khiển và bảo hành Multimex.</p>
				<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm pbvn-hub-cta" href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">Xem câu hỏi thường gặp →</a>
			</article>
		</div>
	</div>
</section>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần hỗ trợ kỹ thuật khẩn cấp?</h2>
			<p>Gửi yêu cầu trực tiếp cho đội ngũ kỹ thuật Multimex Việt Nam để được kiểm tra và phản hồi nhanh nhất.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_tech_support_url() ); ?>">Gửi yêu cầu hỗ trợ kỹ thuật</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
