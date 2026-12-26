<?php
/**
 * Template Name: POSBANK VN – Hỗ trợ kỹ thuật & Bảo hành (Technical Support)
 * Description: Bản dựng chuẩn 1:1 theo https://posbank.com/support/support.php (Phần cứng, Phần mềm, Quy trình 4 bước) kết hợp 3 trung tâm bảo hành Multimex Việt Nam.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c        = posbank_vn_contact_info();
$pbvn_tech_url = posbank_vn_tech_support_url();
$pbvn_asset    = posbank_vn_asset();

posbank_vn_head(
	array(
		'title'       => 'Hỗ trợ kỹ thuật – POSBANK Việt Nam',
		'description' => 'Dịch vụ hỗ trợ kỹ thuật Phần cứng, Phần mềm, quy trình tiếp nhận 4 bước và 3 trung tâm bảo hành chính hãng POSBANK tại Hà Nội, Đà Nẵng và TP. Hồ Chí Minh.',
		'body_class'  => 'pbvn-tech-support-page pbvn-tech-official',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( home_url( '/ho-tro/' ) ); ?>">Hỗ trợ</a>
			<span class="sep">/</span>
			<span>Hỗ trợ kỹ thuật</span>
		</nav>
	</div>

	<section class="sub-header">
		<h1 class="sub-tit">HỖ TRỢ KỸ THUẬT</h1>
		<div class="sub-desc">Chào mừng bạn đến với bộ phận hỗ trợ POSBANK Việt Nam. Chúng tôi luôn sẵn sàng tiếp nhận và giải đáp mọi yêu cầu của bạn.</div>
	</section>

	<section class="sub-page-wrap">
		<div id="page-tab01" class="page-area on">
			<div class="tech-support-wrap">
				<!-- Khối 1: Phần cứng -->
				<div class="tech-item">
					<div class="cont">
						<div class="tit">Phần cứng</div>
						<div class="desc">Mục tiêu của chúng tôi là giúp doanh nghiệp vận hành hiệu quả và thành công hơn thông qua hệ sinh thái máy POS thông minh, Kiosk tự phục vụ, thiết bị ngoại vi cùng dịch vụ hậu mãi chuẩn mực toàn cầu.</div>
						<ul>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-tech-list01.png' ); ?>" alt="Máy POS thu ngân"/></div>
								<span class="txt">MÁY POS</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'uploads/faq/bg-faq-ico-list03.png' ); ?>" alt="Kiosk tự phục vụ"/></div>
								<span class="txt">KIOSK</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-tech-list03.png' ); ?>" alt="Thiết bị ngoại vi POS"/></div>
								<span class="txt">NGOẠI VI POS</span>
							</li>
						</ul>
					</div>
					<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-tech-list01.jpg' ); ?>" alt="Hỗ trợ kỹ thuật phần cứng POSBANK"/></div>
				</div>

				<!-- Khối 2: Phần mềm -->
				<div class="tech-item type01">
					<div class="cont">
						<div class="tit">Phần mềm</div>
						<div class="desc">Hệ thống giải pháp và dịch vụ đồng bộ, tiên tiến giúp quy trình thanh toán diễn ra nhanh chóng, bảo mật và tối ưu vận hành chuyên nghiệp cho ngành bán lẻ, nhà hàng và chuỗi nhượng quyền.</div>
						<ul>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-tech-list04.png' ); ?>" alt="Dịch vụ ẩm thực F&amp;B" loading="lazy" decoding="async"/></div>
								<span class="txt">ẨM THỰC (F&amp;B)</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-tech-list05.png' ); ?>" alt="Bán lẻ" loading="lazy" decoding="async"/></div>
								<span class="txt">BÁN LẺ</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-tech-list06.png' ); ?>" alt="Chuỗi nhượng quyền" loading="lazy" decoding="async"/></div>
								<span class="txt">NHƯỢNG QUYỀN</span>
							</li>
						</ul>
					</div>
					<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-tech-list02.jpg' ); ?>" alt="Hỗ trợ kỹ thuật phần mềm và giải pháp POSBANK" loading="lazy" decoding="async"/></div>
				</div>
			</div>

			<!-- Khối quy trình 4 bước chuẩn posbank.com -->
			<div class="tech-service-wrap">
				<dl>
					<dt>
						<div class="tit">ĐỘI NGŨ CHUYÊN GIA POSBANK LUÔN SẴN SÀNG GIẢI ĐÁP MỌI YÊU CẦU CỦA BẠN.</div>
						<div class="desc">Nếu bạn có bất kỳ câu hỏi nào về sản phẩm POSBANK chưa có trong mục <a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">Câu hỏi thường gặp (FAQ)</a> hoặc trên website, vui lòng gửi yêu cầu tới bộ phận <strong>Hỗ trợ kỹ thuật</strong> của <?php echo esc_html( $pbvn_c['short'] ); ?>.</div>
					</dt>
					<dd>
						<ul>
							<li>
								<span class="num">01</span>
								<div class="txt">Đăng ký dịch vụ</div>
							</li>
							<li>
								<span class="num">02</span>
								<div class="txt">Tiếp nhận yêu cầu</div>
							</li>
							<li>
								<span class="num">03</span>
								<div class="txt">Xử lý kỹ thuật</div>
							</li>
							<li>
								<span class="num">04</span>
								<div class="txt">Thông báo kết quả</div>
							</li>
						</ul>

						<a class="pbvn-tech-inquiry-btn" href="<?php echo esc_url( $pbvn_tech_url ); ?>">
							<span>Gửi yêu cầu hỗ trợ kỹ thuật</span>
							<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-arr-link.jpg' ); ?>" alt="" width="78" height="78" loading="lazy" decoding="async"/>
						</a>
					</dd>
				</dl>
			</div>
		</div>
	</section>
</div>

<section class="pbvn-section" id="kenh-ky-thuat">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Bảo hành chính hãng tại Việt Nam</span>
			<h2>Kênh hỗ trợ kỹ thuật &amp; 3 trung tâm tiếp nhận Multimex</h2>
			<p>Liên hệ trực tiếp trung tâm gần nhất để được đội ngũ kỹ thuật của <strong><?php echo esc_html( $pbvn_c['distributor'] ); ?></strong> hỗ trợ nhanh trong giờ hành chính.</p>
		</div>

		<div class="pbvn-tech-channels">
			<div class="pbvn-office-card pbvn-tech-highlight">
				<span class="label">Hotline &amp; Email kỹ thuật</span>
				<h3>Tiếp nhận toàn quốc</h3>
				<p>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a></p>
				<p>Điện thoại Hà Nội: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hn_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hn'] ); ?></a></p>
				<p>Điện thoại TP.HCM: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hcm_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hcm'] ); ?></a></p>
				<p>Email hỗ trợ: <a href="mailto:<?php echo esc_attr( $pbvn_c['email_support'] ); ?>"><?php echo esc_html( $pbvn_c['email_support'] ); ?></a></p>
			</div>

			<div class="pbvn-office-card">
				<span class="label">Miền Bắc · Trụ sở chính</span>
				<h3>Trung tâm Hà Nội</h3>
				<p><?php echo esc_html( $pbvn_c['address_hn'] ); ?></p>
				<p>Điện thoại: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hn_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hn'] ); ?></a></p>
			</div>

			<div class="pbvn-office-card">
				<span class="label">Miền Trung · Chi nhánh</span>
				<h3>Trung tâm Đà Nẵng</h3>
				<p><?php echo esc_html( $pbvn_c['address_dn'] ); ?></p>
				<p>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a></p>
			</div>

			<div class="pbvn-office-card">
				<span class="label">Miền Nam · Chi nhánh</span>
				<h3>Trung tâm TP. Hồ Chí Minh</h3>
				<p><?php echo esc_html( $pbvn_c['address_hcm'] ); ?></p>
				<p>Điện thoại: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hcm_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hcm'] ); ?></a></p>
			</div>
		</div>
	</div>
</section>

<?php
posbank_vn_site_footer();
