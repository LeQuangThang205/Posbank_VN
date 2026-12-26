<?php
/**
 * Template Name: POSBANK VN – Quản lý thiết bị tập trung (MDM / PCCL)
 * Description: Bản dựng chuẩn 1:1 theo https://posbank.com/custom/mdm.php — giữ nguyên trọn bộ 18 hình ảnh chính hãng cục bộ, Việt hóa 100% nội dung.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_asset = posbank_vn_asset();

posbank_vn_head(
	array(
		'title'       => 'MDM – Giải pháp Quản lý thiết bị tập trung PCCL – POSBANK Việt Nam',
		'description' => 'Dịch vụ PCCL (MDM Web Console) của POSBANK giúp quản trị tập trung thiết bị Android POS, phân phối ứng dụng, đồng bộ cấu hình, thống kê và điều khiển từ xa an toàn.',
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
			<span>MDM</span>
		</nav>
	</div>

	<section class="cs-header-01">
		<h1 class="cs-tit">MDM</h1>
		<div class="cs-desc"><strong>PCCL</strong> là nền tảng MDM quản trị trực tuyến trên nền web dành cho thiết bị POSBANK với bốn giá trị cốt lõi: Đam mê (Passion) / Hợp tác (Collaboration) / Kết nối (Communication) / Liên kết (Link). Giải pháp giúp doanh nghiệp quản lý tập trung toàn bộ thiết bị Android POS đồng thời tăng cường bảo mật dữ liệu doanh nghiệp — cho phép thiết lập, cập nhật, duy trì bảo mật từ xa và tối ưu hiệu suất vận hành CNTT thông qua quản trị chính sách và phân phối ứng dụng đồng loạt.</div>
	</section>

	<section class="sub-page-wrap">
		<div id="page-tab01" class="page-area on">
			<div class="oemodm-support-wrap">
				<div class="tech-item">
					<div class="cont cont2">
						<div class="tit">Giải pháp quản trị tập trung trên nền Web Console</div>
						<div class="desc">
							<table>
								<tbody>
									<tr>
										<th>·</th>
										<td>Tác tử &amp; Bảng điều khiển giám sát (Agent / Dashboard)</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Quản lý &amp; phân phối ứng dụng (Application Management)</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Quản lý cấu hình thiết bị (Configuration Management)</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Lịch sử thống kê &amp; Thống kê điều khiển từ xa (Statistics)</td>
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
					<div class="pic2"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-01.jpg' ); ?>" alt="Giải pháp quản trị thiết bị tập trung MDM PCCL POSBANK"/></div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">01</div>
		<h2 class="cs-tit">Tác tử &amp; Bảng điều khiển (Agent / Dashboard)</h2>
		<div class="cs-desc">Trang chi tiết Tác tử cung cấp đầy đủ thông tin trạng thái hoạt động của từng thiết bị POS, giúp quản trị viên dễ dàng giám sát hiệu năng vận hành và kịp thời xử lý ngay khi cần thiết.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic" role="img" aria-label="Thiết bị POS kết nối tác tử PCCL"></div>
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-agent-02.jpeg' ); ?>" alt="Giao diện bảng điều khiển và chi tiết thiết bị PCCL" loading="lazy" decoding="async"/>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">02</div>
		<h2 class="cs-tit">Quản lý ứng dụng (Application Management)</h2>
		<div class="cs-desc">Tính năng quản lý ứng dụng của giải pháp MDM (Mobile Device Management) cho phép quản trị viên cài đặt, cập nhật và kiểm soát tập trung hiệu quả các phần mềm trên nhiều thiết bị cùng lúc.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic mdm-pic2" role="img" aria-label="Phân phối ứng dụng trên thiết bị POSBANK"></div>
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-application-02.jpg' ); ?>" alt="Giao diện quản lý và phân phối ứng dụng PCCL" loading="lazy" decoding="async"/>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">03</div>
		<h2 class="cs-tit">Quản lý cấu hình (Configuration Management)</h2>
		<div class="cs-desc">Khả năng quản lý cấu hình chuyên biệt theo từng nhóm thiết bị của giải pháp MDM giúp quản trị viên đồng bộ và kiểm soát tập trung các thiết lập tùy chỉnh cho đa dạng dòng máy POS và Kiosk.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic mdm-pic3" role="img" aria-label="Đồng bộ cấu hình hệ thống POSBANK"></div>
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-configuration-02.jpeg' ); ?>" alt="Giao diện quản lý cấu hình và chính sách thiết bị PCCL" loading="lazy" decoding="async"/>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">04</div>
		<h2 class="cs-tit">Lịch sử thống kê &amp; Thống kê điều khiển từ xa</h2>
		<div class="cs-desc">Màn hình Thống kê điều khiển từ xa trực quan hóa số lượng phiên hỗ trợ kỹ thuật từ xa và xu hướng vận hành theo thời gian, giúp đội ngũ CNTT đánh giá hiệu quả bảo trì toàn chuỗi.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic mdm-pic4" role="img" aria-label="Hỗ trợ và điều khiển từ xa thiết bị POSBANK"></div>
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-statistics-02.png' ); ?>" alt="Giao diện biểu đồ lịch sử thống kê và điều khiển từ xa PCCL" loading="lazy" decoding="async"/>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-desc">Giải pháp PCCL đơn giản hóa hoàn toàn việc kiểm kê và cấu hình thiết bị POS, quản trị hiệu quả và điều khiển từ xa mọi thiết bị đầu cuối trên một giao diện hợp nhất có tính bảo mật cao — giảm tải cho bộ phận CNTT thông qua thực thi chính sách nhất quán và nâng cao hiệu suất vận hành.</div>
		<div class="cs-cs-study-02">
			<ul>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_07.png' ); ?>" alt="Bảo vệ thiết bị" loading="lazy" decoding="async"/></div>
					<div class="cont-02"><div class="desc-02">Bảo vệ</div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_08.png' ); ?>" alt="Bảo mật dữ liệu" loading="lazy" decoding="async"/></div>
					<div class="cont-02"><div class="desc-02">Bảo mật</div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_09.png' ); ?>" alt="Vận hành ổn định" loading="lazy" decoding="async"/></div>
					<div class="cont-02"><div class="desc-02">Vận hành</div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_10.png' ); ?>" alt="Quản trị tập trung" loading="lazy" decoding="async"/></div>
					<div class="cont-02"><div class="desc-02">Quản trị</div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_11.png' ); ?>" alt="Hiệu suất cao" loading="lazy" decoding="async"/></div>
					<div class="cont-02"><div class="desc-02">Hiệu suất</div></div>
				</li>
			</ul>
		</div>
	</section>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần triển khai thiết bị Android POS kèm phần mềm quản trị từ xa PCCL?</h2>
			<p>Liên hệ Multimex Việt Nam để được tư vấn bản quyền PCCL và cấu hình thiết bị đồng bộ cho chuỗi cửa hàng.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url( 'MDM – Quản lý thiết bị tập trung PCCL' ) ); ?>">Yêu cầu tư vấn giải pháp</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
