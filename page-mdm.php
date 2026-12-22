<?php
/**
 * Template Name: POSBANK VN – MDM (Quản lý thiết bị tập trung)
 * Description: Giải pháp quản trị thiết bị Android POSBANK MDM (PCCL Web Console Solution) – bố cục chuẩn posbank.com/custom/mdm.php, vận hành bởi Multimex Việt Nam.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_asset = posbank_vn_asset();

posbank_vn_head(
	array(
		'title'       => 'MDM – Giải pháp quản lý thiết bị POS tập trung (PCCL)',
		'description' => 'Giải pháp MDM PCCL trên nền web của POSBANK giúp doanh nghiệp quản lý, cài đặt ứng dụng, cấu hình và điều khiển từ xa thiết bị Android POS an toàn và hiệu quả.',
		'body_class'  => 'pbvn-mdm-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<span>MDM · PCCL</span>
		</nav>
	</div>

	<section class="cs-header-01">
		<h2 class="cs-tit">MDM</h2>
		<div class="cs-desc"><strong>PCCL</strong> (Passion / Collaboration / Communication / Link) là giải pháp quản trị thiết bị MDM trên nền tảng Web Console do POSBANK phát triển. PCCL giúp bộ phận IT quản lý tập trung các thiết bị Android POS, thiết lập cấu hình từ xa, phân phối ứng dụng, cập nhật phần mềm và duy trì mức độ bảo mật dữ liệu doanh nghiệp trên toàn hệ thống chuỗi cửa hàng.</div>
	</section>

	<section class="sub-page-wrap">
		<div id="page-tab01" class="page-area on">
			<div class="oemodm-support-wrap">
				<div class="tech-item">
					<div class="cont cont2">
						<div class="tit">Giải pháp quản trị tập trung trên Web Console</div>
						<div class="desc">
							<table>
								<tbody>
									<tr>
										<th>·</th>
										<td>Agent / Dashboard giám sát trạng thái thiết bị theo thời gian thực</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Application Management – Quản lý &amp; phân phối ứng dụng từ xa</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Configuration Management – Đồng bộ cấu hình theo từng nhóm thiết bị</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Statistics History – Thống kê lịch sử &amp; điều khiển từ xa</td>
									</tr>
								</tbody>
							</table>
						</div>
						<ul>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-custom-list01.png' ); ?>" alt="Dashboard"/></div>
								<span class="txt">Dashboard</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-custom-list02.png' ); ?>" alt="Application"/></div>
								<span class="txt">Application</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-custom-list03.png' ); ?>" alt="Configuration"/></div>
								<span class="txt">Configuration</span>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-custom-list04.png' ); ?>" alt="Statistics"/></div>
								<span class="txt">Statistics</span>
							</li>
						</ul>
					</div>
					<div class="pic2"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-01.jpg' ); ?>" alt="POSBANK MDM PCCL"/></div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">01</div>
		<h2 class="cs-tit">Agent / Dashboard</h2>
		<div class="cs-desc">Trang chi tiết Agent cung cấp thông tin trạng thái hoạt động của từng thiết bị POS, giúp quản trị viên theo dõi hiệu năng và xử lý kịp thời khi có sự cố phát sinh.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic"></div>
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-agent-02.jpeg' ); ?>" alt="MDM Agent Dashboard" loading="lazy"/></div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">02</div>
		<h2 class="cs-tit">Quản lý ứng dụng (Application Management)</h2>
		<div class="cs-desc">Cho phép quản trị viên cài đặt, cập nhật hoặc gỡ bỏ ứng dụng bán hàng đồng loạt trên nhiều thiết bị Android POS từ một giao diện quản trị duy nhất.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic mdm-pic2"></div>
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-application-02.jpg' ); ?>" alt="MDM Application Management" loading="lazy"/></div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">03</div>
		<h2 class="cs-tit">Quản lý cấu hình (Configuration Management)</h2>
		<div class="cs-desc">Quản lý tập trung các thiết lập cấu hình riêng cho từng dòng thiết bị (mạng, màn hình, chính sách bảo mật, chế độ Kiosk) mà không cần thao tác thủ công tại từng cửa hàng.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic mdm-pic3"></div>
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-configuration-02.jpeg' ); ?>" alt="MDM Configuration Management" loading="lazy"/></div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-num">04</div>
		<h2 class="cs-tit">Thống kê &amp; Điều khiển từ xa</h2>
		<div class="cs-desc">Màn hình thống kê lịch sử điều khiển từ xa cung cấp biểu đồ trực quan về số lượt hỗ trợ, xu hướng vận hành và tình trạng kết nối thiết bị trên toàn hệ thống.</div>
	</section>
	<section class="cs-sub mdm-sub">
		<div class="cs-product">
			<div class="mdm-pic mdm-pic4"></div>
			<div class="cs-pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/mdm-statistics-02.png' ); ?>" alt="MDM Remote Control Statistics" loading="lazy"/></div>
		</div>
	</section>

	<section class="cs-header-02">
		<div class="cs-desc">Giải pháp PCCL đơn giản hóa công tác kiểm kê và cấu hình thiết bị POS, điều khiển toàn bộ điểm bán hàng từ xa qua một giao diện thống nhất với mức độ bảo mật nâng cao — giảm tải cho bộ phận IT và tối ưu hiệu quả vận hành chuỗi.</div>
		<div class="cs-cs-study-02">
			<ul>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_07.png' ); ?>" alt="Protection"/></div>
					<div class="cont-02"><div class="desc-02">Protection<br/><small>Bảo vệ thiết bị</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_08.png' ); ?>" alt="Security"/></div>
					<div class="cont-02"><div class="desc-02">Security<br/><small>Bảo mật dữ liệu</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_09.png' ); ?>" alt="Operation"/></div>
					<div class="cont-02"><div class="desc-02">Operation<br/><small>Vận hành ổn định</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_10.png' ); ?>" alt="Management"/></div>
					<div class="cont-02"><div class="desc-02">Management<br/><small>Quản trị tập trung</small></div></div>
				</li>
				<li>
					<div class="l-icon-01"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/cs-icon_11.png' ); ?>" alt="Efficiency"/></div>
					<div class="cont-02"><div class="desc-02">Efficiency<br/><small>Tối ưu hiệu suất</small></div></div>
				</li>
			</ul>
		</div>
	</section>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần triển khai thiết bị Android POS kèm giải pháp MDM?</h2>
			<p>Liên hệ Multimex Việt Nam để được tư vấn bản quyền PCCL và cấu hình thiết bị phù hợp.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url( 'Tư vấn chung / Báo giá' ) ); ?>">Yêu cầu tư vấn MDM</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
