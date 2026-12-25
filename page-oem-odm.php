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
		'title'       => 'Thiết kế & Sản xuất thiết bị POS / Kiosk theo yêu cầu – POSBANK Việt Nam',
		'description' => 'Dịch vụ thiết kế và sản xuất thiết bị POS, Kiosk tùy biến theo yêu cầu dự án của POSBANK, tư vấn & triển khai tại Việt Nam bởi Multimex.',
		'body_class'  => 'pbvn-oem-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<span>Sản xuất theo yêu cầu</span>
		</nav>
	</div>

	<section class="cs-header-01">
		<h2 class="cs-tit">Thiết kế &amp; Sản xuất theo yêu cầu</h2>
		<div class="cs-desc">POSBANK là một trong những nhà sản xuất hàng đầu thế giới về thiết bị POS và Kiosk với hệ thống dây chuyền công nghệ tiên tiến nhằm đảm bảo chất lượng sản phẩm ở mức cao nhất. Với năng lực nghiên cứu phát triển và nhà máy sản xuất khép kín, POSBANK cùng Multimex Việt Nam thiết kế, tùy biến kiểu dáng và cấu hình tối ưu cho từng yêu cầu dự án riêng biệt của doanh nghiệp.</div>
	</section>

	<section class="sub-page-wrap">
		<div id="page-tab01" class="page-area on">
			<div class="oemodm-support-wrap">
				<div class="tech-item">
					<div class="cont cont2">
						<div class="tit">Năng lực Phát triển &amp; Sản xuất phần cứng theo dự án</div>
						<div class="desc">
							<table>
								<tbody>
									<tr>
										<th>·</th>
										<td>Đội ngũ kỹ sư chuyên sâu: Nghiên cứu bo mạch điện tử, dựng hình cơ khí 3D, chế tạo khuôn mẫu, lắp ráp và kiểm định</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Quy trình &amp; tiêu chuẩn rõ ràng: Tổ chức triển khai bài bản, tuân thủ nghiêm ngặt tiêu chuẩn an toàn công nghiệp</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Cam kết chất lượng: Kiểm soát chất lượng xuất xưởng 100% và đảm bảo linh kiện hậu mãi lâu dài</td>
									</tr>
								</tbody>
							</table>
						</div>
						<ul>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list033.png' ); ?>" alt="Máy POS thu ngân"/></div>
								<span class="txt">MÁY POS</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-kiosk-list02.png' ); ?>" alt="Kiosk tự phục vụ"/></div>
								<span class="txt">KIOSK</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list02_bck.png' ); ?>" alt="Kiosk màn hình lớn"/></div>
								<span class="txt">KIOSK LỚN</span>
							</li>
						</ul>
					</div>
					<div class="pic2"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/oemodm-01.jpg' ); ?>" alt="Đội ngũ kỹ sư thiết kế và sản xuất thiết bị theo yêu cầu"/></div>
				</div>
			</div>
		</div>
	</section>

	<!-- Mẫu 01 -->
	<section class="cs-header-02">
		<div class="cs-num">01</div>
		<h2 class="cs-tit">APEXA® PRIME – Kiểu đặt quầy thu ngân</h2>
		<div class="cs-desc">Mẫu thiết bị tích hợp trạm tự thanh toán ngay trên bàn quầy phát triển từ nền tảng máy POS APEXA® PRIME, phù hợp triển khai rộng rãi trong chuỗi bán lẻ. Cột đèn báo trạng thái giúp nhân viên giám sát trực quan và hỗ trợ khách hàng kịp thời.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/apexa-prime-01.jpg' ); ?>" alt="APEXA PRIME kiểu đặt quầy thu ngân" loading="lazy"/></div>
			<div class="cs-spec">
				<h5>Thông số chính</h5>
				<ul>
					<li>Hệ thống: Intel Core™ i3 / Celeron®</li>
					<li>Màn hình: 15" TFT LCD, đèn nền LED</li>
					<li>Tùy chọn tích hợp: Cột đèn báo trạng thái, đầu đọc mã vạch 2D, loa hướng dẫn, máy in hóa đơn, đầu đọc thẻ &amp; bảng ký điện tử, tay quét mã cầm tay</li>
					<li>Kích thước: 534mm x 547mm x 335mm</li>
				</ul>
				<div class="cs-pdetail">
					<h5>Các góc nhìn thiết bị</h5>
					<div class="pd-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/apexa-prime-cs-01.jpg' ); ?>" alt="Chi tiết các góc nhìn APEXA PRIME" loading="lazy"/></div>
				</div>
			</div>
		</div>
	</section>
	<section class="cs-cs-study-01">
		<dl><dt>Ứng dụng triển khai thực tế</dt></dl>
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
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-03.jpg' ); ?>" alt="Chuỗi nhà thuốc" loading="lazy"/></div>
				<div class="cont"><div class="desc">Chuỗi nhà thuốc</div></div>
			</li>
		</ul>
	</section>

	<!-- Mẫu 02 -->
	<section class="cs-header-02">
		<div class="cs-num">02</div>
		<h2 class="cs-tit">MAZIC GW-1560 – Kiểu gắn tường gọn gàng</h2>
		<div class="cs-desc">Dòng Kiosk phát triển từ thân máy nhôm đúc cao cấp MAZIC GW-1560 của POSBANK, treo tường gọn gàng để tiết kiệm tối đa diện tích lối đi — linh hoạt làm máy cấp số thứ tự giao dịch hoặc trạm tự gọi món, tự thanh toán.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mazic-cs-01.jpg' ); ?>" alt="Kiosk MAZIC GW-1560 gắn tường" loading="lazy"/></div>
			<div class="cs-spec">
				<h5>Thông số chính</h5>
				<ul>
					<li>Hệ thống: Intel Core™ i5 / i3 / Celeron®</li>
					<li>Màn hình: 15.6" TFT LCD, đèn nền LED</li>
					<li>Tùy chọn tích hợp: Máy in nhiệt cắt tự động, đầu đọc thẻ thanh toán, đầu đọc mã vạch 2D</li>
					<li>Kích thước: 241mm x 216mm x 868mm</li>
				</ul>
				<div class="cs-pdetail">
					<h5>Các góc nhìn thiết bị</h5>
					<div class="pd-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mazic-cs-02.jpg' ); ?>" alt="Chi tiết các góc nhìn MAZIC GW-1560" loading="lazy"/></div>
				</div>
			</div>
		</div>
	</section>
	<section class="cs-cs-study-01">
		<dl><dt>Ứng dụng triển khai thực tế</dt></dl>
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
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-06.jpg' ); ?>" alt="Ngân hàng và điểm giao dịch" loading="lazy"/></div>
				<div class="cont"><div class="desc">Ngân hàng &amp; Điểm giao dịch</div></div>
			</li>
		</ul>
	</section>

	<!-- Mẫu 03 -->
	<section class="cs-header-02">
		<div class="cs-num">03</div>
		<h2 class="cs-tit">BIGPOS® 2150 – Kiểu chân đứng độc lập</h2>
		<div class="cs-desc">Kiosk chân đứng BIGPOS® 2150 tích hợp mô-đun nhận &amp; thối trả tiền mặt tự động, đặt ngay khu vực sảnh đón khách giúp khép kín quy trình mua vé, chọn dịch vụ và thanh toán không cần nhân viên trực quầy.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/bigpos-2150-cs-01.jpg' ); ?>" alt="Kiosk chân đứng BIGPOS 2150" loading="lazy"/></div>
			<div class="cs-spec">
				<h5>Thông số chính</h5>
				<ul>
					<li>Hệ thống: Intel Core™ i5 / i3 / Celeron®</li>
					<li>Màn hình: 21.5" TFT LCD, đèn nền LED</li>
					<li>Tùy chọn tích hợp: Đầu đọc mã vạch 2D, máy in hóa đơn, bộ nhận &amp; hoàn trả tiền giấy, bo mạch điều khiển</li>
					<li>Kích thước thân: 360mm x 890mm x 125mm · Chân đế: 540mm x 10mm x 420mm</li>
				</ul>
				<div class="cs-pdetail">
					<h5>Các góc nhìn thiết bị</h5>
					<div class="pd-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/bigpos-2150-cs-02.jpg' ); ?>" alt="Chi tiết bên trong Kiosk BIGPOS 2150" loading="lazy"/></div>
				</div>
			</div>
		</div>
	</section>
	<section class="cs-cs-study-01">
		<dl><dt>Ứng dụng triển khai thực tế</dt></dl>
		<ul>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-07.jpg' ); ?>" alt="Hệ thống nhà sách" loading="lazy"/></div>
				<div class="cont"><div class="desc">Hệ thống nhà sách</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-08.jpg' ); ?>" alt="Cà phê học tập và không gian làm việc" loading="lazy"/></div>
				<div class="cont"><div class="desc">Cà phê học tập &amp; Không gian làm việc</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-09.jpg' ); ?>" alt="Bệnh viện và phòng khám" loading="lazy"/></div>
				<div class="cont"><div class="desc">Bệnh viện &amp; Phòng khám</div></div>
			</li>
		</ul>
	</section>

	<!-- Mẫu 04 -->
	<section class="cs-header-02">
		<div class="cs-num">04</div>
		<h2 class="cs-tit">BIGPOS® 2700 – Kiểu chân đứng màn hình lớn 27"</h2>
		<div class="cs-desc">Trang bị đầy đủ mô-đun thanh toán trên nền tảng Kiosk màn hình lớn 27 inch sắc nét, phù hợp đặt tại sảnh nhà hàng, siêu thị hoặc khu vui chơi để khách tự chọn món, mua vé và nhận hóa đơn tức thì.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/bigpos-2700-cs-01.jpg' ); ?>" alt="Kiosk màn hình lớn 27 inch BIGPOS 2700" loading="lazy"/></div>
			<div class="cs-spec">
				<h5>Thông số chính</h5>
				<ul>
					<li>Hệ thống: Intel Core™ i5 / i3 / Celeron®</li>
					<li>Màn hình: 27" TFT LCD, đèn nền LED</li>
					<li>Tùy chọn tích hợp: Bộ nhận/trả tiền lẻ, bộ nhận/trả tiền giấy, máy in hóa đơn tốc độ cao</li>
					<li>Kích thước thân: 430mm x 870mm x 140mm · Chân đế: 600mm x 10mm x 450mm</li>
				</ul>
				<div class="cs-pdetail">
					<h5>Các góc nhìn thiết bị</h5>
					<div class="pd-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/bigpos-2700-cs-02.jpg' ); ?>" alt="Chi tiết thiết bị BIGPOS 2700" loading="lazy"/></div>
				</div>
			</div>
		</div>
	</section>
	<section class="cs-cs-study-01">
		<dl><dt>Ứng dụng triển khai thực tế</dt></dl>
		<ul>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-10.jpg' ); ?>" alt="Chuỗi nhà hàng" loading="lazy"/></div>
				<div class="cont"><div class="desc">Chuỗi nhà hàng</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-11.jpg' ); ?>" alt="Siêu thị và cửa hàng tiện lợi" loading="lazy"/></div>
				<div class="cont"><div class="desc">Siêu thị &amp; Cửa hàng tiện lợi</div></div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/custom-d-12.jpg' ); ?>" alt="Khu vui chơi và giải trí" loading="lazy"/></div>
				<div class="cont"><div class="desc">Khu vui chơi &amp; Giải trí</div></div>
			</li>
		</ul>
	</section>

	<section class="cs-header-02">
		<div class="cs-desc">POSBANK cung cấp giải pháp phần cứng POS &amp; Kiosk thiết kế riêng với cấu hình và màu sắc nhận diện tối ưu cho từng thương hiệu — sẵn sàng cho các chuỗi nhà hàng, cà phê nhượng quyền, khách sạn, trung tâm thương mại và tập đoàn bán lẻ.</div>
		<div class="cs-cs-study-02">
			<ul>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_01.png' ); ?>" alt="Đổi mới công nghệ"/></div>
					<div class="cont-02"><div class="desc-02">ĐỔI MỚI<br/><small>Công nghệ tiên phong</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_02.png' ); ?>" alt="Đồng hành khách hàng"/></div>
					<div class="cont-02"><div class="desc-02">KHÁCH HÀNG<br/><small>Tận tâm đồng hành</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_03.png' ); ?>" alt="Đối tác tin cậy"/></div>
					<div class="cont-02"><div class="desc-02">TIN CẬY<br/><small>Cam kết bền vững</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_04.png' ); ?>" alt="Tư vấn chiến lược"/></div>
					<div class="cont-02"><div class="desc-02">CHIẾN LƯỢC<br/><small>Tối ưu mô hình</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_05.png' ); ?>" alt="Mở rộng tăng trưởng"/></div>
					<div class="cont-02"><div class="desc-02">TĂNG TRƯỞNG<br/><small>Mở rộng quy mô chuỗi</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_06.png' ); ?>" alt="Kiểm định chất lượng"/></div>
					<div class="cont-02"><div class="desc-02">CHẤT LƯỢNG<br/><small>Tiêu chuẩn quốc tế</small></div></div>
				</li>
			</ul>
		</div>
	</section>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần thiết kế &amp; sản xuất thiết bị POS / Kiosk riêng theo dự án?</h2>
			<p>Liên hệ Multimex Việt Nam để trao đổi yêu cầu kỹ thuật, kiểu dáng thương hiệu và số lượng đặt hàng dự án.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url( 'Thiết kế & Sản xuất theo yêu cầu' ) ); ?>">Yêu cầu tư vấn dự án</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
