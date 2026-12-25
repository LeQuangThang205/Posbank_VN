<?php
/**
 * Template Name: POSBANK VN – Quản lý thiết bị tập trung
 * Description: Giải pháp quản trị thiết bị POS từ xa PCCL của POSBANK (giao diện minh họa & nội dung tiếng Việt 100%, vận hành bởi Multimex Việt Nam).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_asset    = posbank_vn_asset();
$pbvn_vn_asset = posbank_vn_vn_asset();

posbank_vn_head(
	array(
		'title'       => 'Quản lý thiết bị POS tập trung từ xa – POSBANK Việt Nam',
		'description' => 'Giải pháp quản trị thiết bị POS trực tuyến PCCL của POSBANK giúp doanh nghiệp giám sát trạng thái, cài đặt ứng dụng, đồng bộ cấu hình và điều khiển từ xa toàn chuỗi cửa hàng.',
		'body_class'  => 'pbvn-mdm-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<span>Quản lý thiết bị từ xa</span>
		</nav>
	</div>

	<section class="cs-header-01">
		<h2 class="cs-tit">Quản lý thiết bị POS tập trung từ xa</h2>
		<div class="cs-desc"><strong>PCCL</strong> là nền tảng quản trị thiết bị trực tuyến trên trình duyệt do POSBANK phát triển riêng cho hệ sinh thái thiết bị Android POS và Kiosk. Giải pháp giúp đội ngũ kỹ thuật của chuỗi cửa hàng quản lý tập trung hàng trăm điểm bán, thiết lập cấu hình từ xa, cài đặt ứng dụng đồng loạt và bảo vệ dữ liệu vận hành an toàn.</div>
	</section>

	<section class="sub-page-wrap">
		<div id="page-tab01" class="page-area on">
			<div class="oemodm-support-wrap">
				<div class="tech-item">
					<div class="cont cont2">
						<div class="tit">Giải pháp điều hành toàn chuỗi trên một giao diện trực tuyến</div>
						<div class="desc">
							<table>
								<tbody>
									<tr>
										<th>·</th>
										<td>Bảng điều khiển giám sát trạng thái hoạt động, nhiệt độ và kết nối theo thời gian thực</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Quản lý &amp; phân phối phần mềm bán hàng đồng loạt từ xa không cần thao tác tại quầy</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Đồng bộ cấu hình hệ thống, khóa chế độ bán hàng chuyên dụng theo từng nhóm chi nhánh</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Thống kê lịch sử vận hành &amp; kết nối điều khiển màn hình từ xa hỗ trợ nhân viên tức thì</td>
									</tr>
								</tbody>
							</table>
						</div>
						<ul>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-custom-list01.png' ); ?>" alt="Bảng điều khiển"/></div>
								<span class="txt">Bảng điều khiển</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-custom-list02.png' ); ?>" alt="Ứng dụng"/></div>
								<span class="txt">Ứng dụng</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-custom-list03.png' ); ?>" alt="Cấu hình"/></div>
								<span class="txt">Cấu hình</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-custom-list04.png' ); ?>" alt="Thống kê"/></div>
								<span class="txt">Thống kê</span>
							</li>
						</ul>
					</div>
					<div class="pic2"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-configuration-01.jpg' ); ?>" alt="Giải pháp quản trị thiết bị POS tập trung POSBANK"/></div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">01</div>
		<h2 class="cs-tit">Bảng điều khiển &amp; Giám sát thiết bị</h2>
		<div class="cs-desc">Theo dõi trực quan danh sách máy POS theo từng chi nhánh, tình trạng trực tuyến, địa chỉ mạng, mức tải vi xử lý, dung lượng bộ nhớ và nhiệt độ vận hành để phát hiện và xử lý sớm mọi bất thường.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic"></div>
			<div class="cs-pic">
				<figure class="pbvn-mdm-figure">
					<img src="<?php echo esc_url( $pbvn_vn_asset . 'img/pccl-bang-dieu-khien-vi.svg' ); ?>" alt="Giao diện bảng điều khiển giám sát danh sách thiết bị POS" loading="lazy" decoding="async"/>
					<figcaption class="pbvn-img-caption">Minh họa màn hình giám sát trực tuyến trạng thái máy POS, Kiosk và màn hình bếp tại các chi nhánh</figcaption>
				</figure>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">02</div>
		<h2 class="cs-tit">Quản lý &amp; Phân phối ứng dụng từ xa</h2>
		<div class="cs-desc">Cho phép quản trị viên tải lên gói phần mềm nội bộ, cài đặt mới, nâng cấp phiên bản hoặc gỡ bỏ ứng dụng đồng loạt trên hàng trăm máy POS và Kiosk từ một màn hình quản trị duy nhất.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic mdm-pic2"></div>
			<div class="cs-pic">
				<figure class="pbvn-mdm-figure">
					<img src="<?php echo esc_url( $pbvn_vn_asset . 'img/pccl-ung-dung-vi.svg' ); ?>" alt="Giao diện kho ứng dụng và phân phối phần mềm từ xa" loading="lazy" decoding="async"/>
					<figcaption class="pbvn-img-caption">Quản lý phiên bản và đẩy bản cập nhật phần mềm bán hàng đồng loạt tới toàn bộ điểm bán</figcaption>
				</figure>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">03</div>
		<h2 class="cs-tit">Đồng bộ cấu hình &amp; Chính sách bảo mật</h2>
		<div class="cs-desc">Thiết lập tập trung các mẫu cấu hình chuẩn cho từng khu vực (mạng Wi-Fi, độ sáng màn hình, khóa mã PIN kỹ thuật, khóa chế độ chỉ chạy phần mềm bán hàng và hẹn khung giờ cập nhật ban đêm).</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic mdm-pic3"></div>
			<div class="cs-pic">
				<figure class="pbvn-mdm-figure">
					<img src="<?php echo esc_url( $pbvn_vn_asset . 'img/pccl-cau-hinh-vi.svg' ); ?>" alt="Giao diện thiết lập chính sách cấu hình đồng bộ cho nhóm cửa hàng" loading="lazy" decoding="async"/>
					<figcaption class="pbvn-img-caption">Thiết lập chính sách bảo mật, định vị chống thất thoát và khung giờ cập nhật ngoài ca bán hàng</figcaption>
				</figure>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">04</div>
		<h2 class="cs-tit">Thống kê vận hành &amp; Điều khiển từ xa</h2>
		<div class="cs-desc">Cung cấp biểu đồ thống kê số phiên kết nối hỗ trợ kỹ thuật từ xa theo tháng/quý, nhật ký truy cập chi tiết và công cụ điều khiển trực tiếp màn hình quầy thu ngân để gỡ rối tức thì cho nhân viên cửa hàng.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic mdm-pic4"></div>
			<div class="cs-pic">
				<figure class="pbvn-mdm-figure">
					<img src="<?php echo esc_url( $pbvn_vn_asset . 'img/pccl-thong-ke-vi.svg' ); ?>" alt="Giao diện biểu đồ thống kê phiên hỗ trợ và điều khiển kỹ thuật từ xa" loading="lazy" decoding="async"/>
					<figcaption class="pbvn-img-caption">Báo cáo trực quan lịch sử hỗ trợ kỹ thuật từ xa và tỷ lệ duy trì hoạt động ổn định toàn chuỗi</figcaption>
				</figure>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-desc">Giải pháp quản trị tập trung PCCL đơn giản hóa hoàn toàn công tác kiểm kê, cài đặt và hỗ trợ kỹ thuật thiết bị POS cho các chuỗi nhiều chi nhánh — giúp tiết kiệm chi phí đi lại và đảm bảo mọi quầy thu ngân luôn sẵn sàng phục vụ khách hàng.</div>
		<div class="cs-cs-study-02">
			<ul>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_07.png' ); ?>" alt="Bảo vệ thiết bị"/></div>
					<div class="cont-02"><div class="desc-02">BẢO VỆ<br/><small>An toàn thiết bị</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_08.png' ); ?>" alt="Bảo mật dữ liệu"/></div>
					<div class="cont-02"><div class="desc-02">BẢO MẬT<br/><small>An toàn dữ liệu</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_09.png' ); ?>" alt="Vận hành ổn định"/></div>
					<div class="cont-02"><div class="desc-02">VẬN HÀNH<br/><small>Hoạt động liên tục</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_10.png' ); ?>" alt="Quản trị tập trung"/></div>
					<div class="cont-02"><div class="desc-02">QUẢN TRỊ<br/><small>Điều hành tập trung</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_11.png' ); ?>" alt="Tối ưu hiệu suất"/></div>
					<div class="cont-02"><div class="desc-02">HIỆU SUẤT<br/><small>Tiết kiệm nguồn lực</small></div></div>
				</li>
			</ul>
		</div>
	</section>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần triển khai thiết bị Android POS kèm phần mềm quản trị từ xa?</h2>
			<p>Liên hệ Multimex Việt Nam để được tư vấn bản quyền PCCL và cấu hình thiết bị đồng bộ cho chuỗi cửa hàng.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url( 'Quản lý thiết bị tập trung từ xa' ) ); ?>">Yêu cầu tư vấn giải pháp</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
