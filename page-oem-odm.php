<?php
/**
 * Template Name: POSBANK VN – OEM·ODM
 * Description: Dịch vụ thiết kế & sản xuất theo yêu cầu OEM·ODM của POSBANK tại Việt Nam (bố cục chuẩn posbank.com/custom/custom.php, vận hành bởi Multimex).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_asset = posbank_vn_asset();

posbank_vn_head(
	array(
		'title'       => 'OEM·ODM – Thiết kế & Sản xuất POS/Kiosk theo yêu cầu',
		'description' => 'Dịch vụ OEM·ODM phát triển thiết bị POS và Kiosk tùy biến theo yêu cầu dự án của POSBANK, tư vấn & triển khai tại Việt Nam bởi Multimex.',
		'body_class'  => 'pbvn-oem-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<span>OEM·ODM</span>
		</nav>
	</div>

	<section class="cs-header-01">
		<h2 class="cs-tit">OEM·ODM</h2>
		<div class="cs-desc">POSBANK là một trong những nhà sản xuất hàng đầu về thiết bị POS và Kiosk với hệ thống dây chuyền công nghệ tiên tiến nhằm đảm bảo chất lượng sản phẩm ở mức cao nhất. Với năng lực nghiên cứu phát triển và sản xuất nội bộ, POSBANK cùng Multimex Việt Nam thiết kế và điều phối dự án để mang lại cấu hình tối ưu cho từng yêu cầu lắp đặt và mở rộng của khách hàng.</div>
	</section>

	<section class="sub-page-wrap">
		<div id="page-tab01" class="page-area on">
			<div class="oemodm-support-wrap">
				<div class="tech-item">
					<div class="cont cont2">
						<div class="tit">Phát triển &amp; Sản xuất POS / Kiosk OEM · ODM</div>
						<div class="desc">
							<table>
								<tbody>
									<tr>
										<th>·</th>
										<td>Đội ngũ kỹ sư chuyên sâu: Nghiên cứu linh kiện điện tử, thiết kế &amp; dựng hình 3D, thiết kế kỹ thuật/sản xuất, lắp ráp và đóng gói</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Quy trình &amp; tiêu chuẩn rõ ràng: Tổ chức triển khai bài bản, tuân thủ nghiêm ngặt tiêu chuẩn công nghiệp</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Cam kết chất lượng: Kiểm soát chất lượng xuất xưởng và hỗ trợ hậu mãi lâu dài</td>
									</tr>
								</tbody>
							</table>
						</div>
						<ul>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list033.png' ); ?>" alt="POS"/></div>
								<span class="txt">POS</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-kiosk-list02.png' ); ?>" alt="Kiosk"/></div>
								<span class="txt">KIOSK</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list02_bck.png' ); ?>" alt="BCK"/></div>
								<span class="txt">BCK</span>
							</li>
						</ul>
					</div>
					<div class="pic2"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/oemodm-01.jpg' ); ?>" alt="OEM ODM Manufacturing"/></div>
				</div>
			</div>
		</div>
	</section>

	<!-- Case 01 -->
	<section class="cs-header-02">
		<div class="cs-num">01</div>
		<h2 class="cs-tit">APEXA® PRIME – Counter Top Type</h2>
		<div class="cs-desc">Mẫu thiết bị tích hợp chức năng tự thanh toán (Self-checkout) trên nền tảng máy POS APEXA® PRIME, phù hợp triển khai rộng rãi trong ngành bán lẻ. Đèn báo trạng thái tùy chọn giúp tăng hiệu suất thanh toán và hỗ trợ quản lý cửa hàng trực quan.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/apexa-prime-01.jpg' ); ?>" alt="APEXA PRIME Counter Top" loading="lazy"/></div>
			<div class="cs-spec">
				<h5>Thông số chính</h5>
				<ul>
					<li>Hệ thống: Intel Core™ i3 / Celeron®</li>
					<li>Màn hình: 15" TFT LCD, đèn nền LED</li>
					<li>Tùy chọn tích hợp: Đèn báo trạng thái, đầu đọc mã vạch 2D, loa, máy in hóa đơn, đầu đọc thẻ &amp; Sign Pad, máy quét cầm tay</li>
					<li>Kích thước: 534mm x 547mm x 335mm</li>
				</ul>
				<div class="cs-pdetail">
					<h5>Chi tiết sản phẩm</h5>
					<div class="pd-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/apexa-prime-cs-01.jpg' ); ?>" alt="APEXA PRIME Details" loading="lazy"/></div>
				</div>
			</div>
		</div>
	</section>
	<section class="cs-cs-study-01">
		<dl><dt>Ứng dụng thực tế (Case Study)</dt></dl>
		<ul>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-01.jpg' ); ?>" alt="Cửa hàng tiện lợi" loading="lazy"/></div>
				<div class="cont"><div class="desc">Cửa hàng tiện lợi</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-02.jpg' ); ?>" alt="Cửa hàng bán lẻ" loading="lazy"/></div>
				<div class="cont"><div class="desc">Cửa hàng bán lẻ</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-03.jpg' ); ?>" alt="Nhà thuốc" loading="lazy"/></div>
				<div class="cont"><div class="desc">Chuỗi nhà thuốc</div></div>
			</li>
		</ul>
	</section>

	<!-- Case 02 -->
	<section class="cs-header-02">
		<div class="cs-num">02</div>
		<h2 class="cs-tit">MAZIC GW-1560 – Wallmount Type</h2>
		<div class="cs-desc">Dòng Kiosk phát triển từ model MAZIC GW-1560 vỏ nhôm đúc cao cấp của POSBANK, gắn tường gọn gàng để tiết kiệm diện tích và nâng tầm không gian cửa hàng — linh hoạt làm máy lấy số thứ tự hoặc trạm tự thanh toán.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mazic-cs-01.jpg' ); ?>" alt="MAZIC GW-1560 Wallmount" loading="lazy"/></div>
			<div class="cs-spec">
				<h5>Thông số chính</h5>
				<ul>
					<li>Hệ thống: Intel Core™ i5 / i3 / Celeron®</li>
					<li>Màn hình: 15.6" TFT LCD, đèn nền LED</li>
					<li>Tùy chọn tích hợp: Máy in nhiệt, đầu đọc thẻ, đầu đọc mã vạch 2D</li>
					<li>Kích thước: 241mm x 216mm x 868mm</li>
				</ul>
				<div class="cs-pdetail">
					<h5>Chi tiết sản phẩm</h5>
					<div class="pd-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mazic-cs-02.jpg' ); ?>" alt="MAZIC GW-1560 Details" loading="lazy"/></div>
				</div>
			</div>
		</div>
	</section>
	<section class="cs-cs-study-01">
		<dl><dt>Ứng dụng thực tế (Case Study)</dt></dl>
		<ul>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-04.jpg' ); ?>" alt="Cửa hàng tiện lợi" loading="lazy"/></div>
				<div class="cont"><div class="desc">Cửa hàng tiện lợi</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-05.jpg' ); ?>" alt="Cửa hàng bán lẻ" loading="lazy"/></div>
				<div class="cont"><div class="desc">Cửa hàng bán lẻ</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-06.jpg' ); ?>" alt="Ngân hàng" loading="lazy"/></div>
				<div class="cont"><div class="desc">Ngân hàng &amp; Điểm giao dịch</div></div>
			</li>
		</ul>
	</section>

	<!-- Case 03 -->
	<section class="cs-header-02">
		<div class="cs-num">03</div>
		<h2 class="cs-tit">BIGPOS® 2150 – Stand Type</h2>
		<div class="cs-desc">Kiosk đứng BIGPOS® 2150 tích hợp bộ nhận &amp; thu hồi tiền mặt, lắp đặt ngay khu vực lối vào cửa hàng giúp đơn giản hóa quy trình giao dịch và nâng cao hiệu quả vận hành.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/bigpos-2150-cs-01.jpg' ); ?>" alt="BIGPOS 2150 Stand" loading="lazy"/></div>
			<div class="cs-spec">
				<h5>Thông số chính</h5>
				<ul>
					<li>Hệ thống: Intel Core™ i5 / i3 / Celeron®</li>
					<li>Màn hình: 21.5" TFT LCD, đèn nền LED</li>
					<li>Tùy chọn tích hợp: Đầu đọc mã vạch 2D, máy in, bộ nhận &amp; thu hồi tiền giấy, bo mạch điều khiển</li>
					<li>Kích thước thân: 360mm x 890mm x 125mm · Chân đế: 540mm x 10mm x 420mm</li>
				</ul>
				<div class="cs-pdetail">
					<h5>Chi tiết sản phẩm</h5>
					<div class="pd-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/bigpos-2150-cs-02.jpg' ); ?>" alt="BIGPOS 2150 Details" loading="lazy"/></div>
				</div>
			</div>
		</div>
	</section>
	<section class="cs-cs-study-01">
		<dl><dt>Ứng dụng thực tế (Case Study)</dt></dl>
		<ul>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-07.jpg' ); ?>" alt="Nhà sách" loading="lazy"/></div>
				<div class="cont"><div class="desc">Nhà sách</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-08.jpg' ); ?>" alt="Study Cafe" loading="lazy"/></div>
				<div class="cont"><div class="desc">Study Café &amp; Không gian làm việc</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-09.jpg' ); ?>" alt="Bệnh viện" loading="lazy"/></div>
				<div class="cont"><div class="desc">Bệnh viện &amp; Phòng khám</div></div>
			</li>
		</ul>
	</section>

	<!-- Case 04 -->
	<section class="cs-header-02">
		<div class="cs-num">04</div>
		<h2 class="cs-tit">BIGPOS® 2700 – Stand Type</h2>
		<div class="cs-desc">Trang bị mô-đun tiền mặt trên nền tảng Kiosk màn hình lớn 27 inch, phù hợp đặt tại khu vực trong nhà hoặc sảnh cửa hàng để khách tự chọn dịch vụ và thanh toán nhanh chóng.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/bigpos-2700-cs-01.jpg' ); ?>" alt="BIGPOS 2700 Stand" loading="lazy"/></div>
			<div class="cs-spec">
				<h5>Thông số chính</h5>
				<ul>
					<li>Hệ thống: Intel Core™ i5 / i3 / Celeron®</li>
					<li>Màn hình: 27" TFT LCD, đèn nền LED</li>
					<li>Tùy chọn tích hợp: Bộ nhận/trả xu, bộ nhận/trả tiền giấy, máy in hóa đơn</li>
					<li>Kích thước thân: 430mm x 870mm x 140mm · Chân đế: 600mm x 10mm x 450mm</li>
				</ul>
				<div class="cs-pdetail">
					<h5>Chi tiết sản phẩm</h5>
					<div class="pd-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/bigpos-2700-cs-02.jpg' ); ?>" alt="BIGPOS 2700 Details" loading="lazy"/></div>
				</div>
			</div>
		</div>
	</section>
	<section class="cs-cs-study-01">
		<dl><dt>Ứng dụng thực tế (Case Study)</dt></dl>
		<ul>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-10.jpg' ); ?>" alt="Nhà hàng" loading="lazy"/></div>
				<div class="cont"><div class="desc">Nhà hàng</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-11.jpg' ); ?>" alt="Siêu thị" loading="lazy"/></div>
				<div class="cont"><div class="desc">Siêu thị / Minimart</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-12.jpg' ); ?>" alt="Khu giải trí" loading="lazy"/></div>
				<div class="cont"><div class="desc">Khu vui chơi &amp; Giải trí</div></div>
			</li>
		</ul>
	</section>

	<section class="cs-header-02">
		<div class="cs-desc">POSBANK cung cấp giải pháp POS &amp; Kiosk tùy biến với cấu hình và tính năng tối ưu cho từng doanh nghiệp, sẵn sàng cho các mô hình nhà hàng, chuỗi café, nhượng quyền, khách sạn, trung tâm thương mại và bán lẻ.</div>
		<div class="cs-cs-study-02">
			<ul>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_01.png' ); ?>" alt="Innovation"/></div>
					<div class="cont-02"><div class="desc-02">INNOVATION<br/><small>Đổi mới</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_02.png' ); ?>" alt="Clients"/></div>
					<div class="cont-02"><div class="desc-02">CLIENTS<br/><small>Khách hàng</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_03.png' ); ?>" alt="Trust"/></div>
					<div class="cont-02"><div class="desc-02">TRUST<br/><small>Tin cậy</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_04.png' ); ?>" alt="Strategy"/></div>
					<div class="cont-02"><div class="desc-02">STRATEGY<br/><small>Chiến lược</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_05.png' ); ?>" alt="Growth"/></div>
					<div class="cont-02"><div class="desc-02">GROWTH<br/><small>Tăng trưởng</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_06.png' ); ?>" alt="Quality"/></div>
					<div class="cont-02"><div class="desc-02">QUALITY<br/><small>Chất lượng</small></div></div>
				</li>
			</ul>
		</div>
	</section>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần tùy biến thiết bị POS / Kiosk theo dự án (OEM·ODM)?</h2>
			<p>Liên hệ Multimex Việt Nam để trao đổi yêu cầu kỹ thuật, thiết kế và số lượng đặt hàng dự án.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url( 'Dự án / Đấu thầu' ) ); ?>">Yêu cầu tư vấn OEM·ODM</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
