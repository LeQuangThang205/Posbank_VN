<?php
/**
 * Template Name: POSBANK VN – Giải pháp IoT
 * Description: Trang Embedded IoT Business (Hệ thống nhúng, Bo mạch nhúng, Box PC công nghiệp, Thiết kế theo yêu cầu) – chuẩn hóa đường dẫn /giai-phap-iot/.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c     = posbank_vn_contact_info();
$pbvn_asset = posbank_vn_asset();

$pbvn_status = isset( $_GET['pbvn_lead'] ) ? sanitize_key( wp_unslash( $_GET['pbvn_lead'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_code   = isset( $_GET['pbvn_code'] ) ? sanitize_key( wp_unslash( $_GET['pbvn_code'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$pbvn_errors = array(
	'session' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và gửi lại yêu cầu.',
	'name'    => 'Vui lòng nhập họ và tên.',
	'email'   => 'Địa chỉ email không hợp lệ. Vui lòng kiểm tra lại.',
	'contact' => 'Vui lòng nhập số điện thoại hợp lệ hoặc email để chúng tôi liên hệ.',
	'save'    => 'Không thể lưu yêu cầu lúc này. Vui lòng thử lại hoặc gọi hotline ' . $pbvn_c['hotline'] . '.',
);

posbank_vn_head(
	array(
		'title'       => 'Giải pháp IoT – Hệ thống nhúng & Bo mạch công nghiệp',
		'description' => 'Giải pháp Embedded IoT của POSBANK tại Việt Nam: Bo mạch nhúng (Mini-ITX, SOM), Hệ thống nhúng (PMC BOX, CR Box), All-in-One Touch Computer và dịch vụ Design-in OEM/ODM.',
		'body_class'  => 'pbvn-iot-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<span>Giải pháp IoT</span>
		</nav>
	</div>

	<section class="cs-header-01">
		<h2 class="cs-tit">Embedded IoT Business</h2>
		<div class="cs-desc">Mảng giải pháp <strong>Embedded IoT</strong> của POSBANK cung cấp dịch vụ tích hợp hệ thống toàn diện, phần cứng nhúng công nghiệp và thiết kế tùy biến theo yêu cầu. Tại Việt Nam, Multimex đồng hành cùng doanh nghiệp để triển khai các ứng dụng IoT tối ưu cho bán lẻ, nhà máy thông minh, tự động hóa và dịch vụ.</div>
	</section>

	<section class="sub-page-wrap">
		<div id="page-tab01" class="page-area on">
			<div class="oemodm-support-wrap">
				<div class="tech-item">
					<div class="cont cont2 cont3">
						<div class="tit">4 Lĩnh vực cốt lõi trong Hệ thống nhúng IoT</div>
						<div class="desc">
							<table>
								<tbody>
									<tr>
										<th>·</th>
										<td>Mô-đun nhúng, thiết kế bo mạch chủ lõi (kiến trúc x86 / ARM)</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Thiết kế hệ thống nâng cao dựa trên bo mạch chủ (Máy tính nhúng Embedded Box)</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Mở rộng dòng máy tính cảm ứng All-in-One phục vụ nền tảng điều khiển hệ thống</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Cung cấp thiết bị, thiết kế cơ khí/điện tử và giải pháp ứng dụng riêng cho từng khách hàng</td>
									</tr>
								</tbody>
							</table>
						</div>
						<ul class="iot_ul2">
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-apexa-a-1500-list02.png' ); ?>" alt="Embedded Boards"/></div>
								<div class="txt">BO MẠCH NHÚNG<br/><small>EMBEDDED BOARDS</small></div>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list09.png' ); ?>" alt="Embedded Systems"/></div>
								<div class="txt">HỆ THỐNG NHÚNG<br/><small>EMBEDDED SYSTEMS</small></div>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list03.png' ); ?>" alt="AIO Touch Computer"/></div>
								<div class="txt">AIO TOUCH<br/><small>COMPUTER</small></div>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list01.png' ); ?>" alt="Design-in Services"/></div>
								<div class="txt">DESIGN-IN<br/><small>SERVICES</small></div>
							</li>
						</ul>
					</div>
					<div class="pic2"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/oemodm-03.jpg' ); ?>" alt="POSBANK Embedded IoT"/></div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<h2 class="cs-tit">Sản phẩm &amp; Giải pháp liên quan</h2>
		<div class="cs-desc">Liên hệ Multimex Việt Nam để được tư vấn cấu hình chi tiết cho các dòng sản phẩm Embedded IoT chính hãng POSBANK.</div>
	</section>

	<section class="cs-header-02" id="embedded-boards">
		<div class="cs-num">01</div>
		<h2 class="cs-tit">Bo mạch nhúng (Embedded Boards)</h2>
		<div class="cs-desc cs-desc-max">POSBANK cung cấp đầy đủ các dòng bo mạch nhúng bao gồm Computer-on-Module (SOM), bo mạch mở rộng đa cổng I/O, máy tính đơn bo (SBC) và bo mạch chủ công nghiệp, linh hoạt theo nhu cầu tích hợp của từng dự án.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_01.jpg' ); ?>" alt="Mini ITX Mainboard Single & Dual Layer" loading="lazy"/>
				<div class="pbvn-cs-captions">
					<div class="txt">Mini ITX Mainboard<br/>(Single Layer)</div>
					<div class="txt">Mini ITX Mainboard<br/>(Dual Layer)</div>
				</div>
			</div>
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_02.jpg' ); ?>" alt="KIOSK/AIO Mainboard & SOM Mainboard" loading="lazy"/>
				<div class="pbvn-cs-captions">
					<div class="txt">KIOSK/AIO Touch Computer Mainboard</div>
					<div class="txt">SOM based Mainboard<br/>(Compact CPU Board + I/O Board)</div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02" id="embedded-systems">
		<div class="cs-num">02</div>
		<h2 class="cs-tit">Hệ thống nhúng (Embedded Systems)</h2>
		<div class="cs-desc">Các bộ máy tính nhúng nhỏ gọn, không quạt, vận hành bền bỉ cho nhiều ứng dụng: Kiosk gọi món, thanh toán POS, ATM, màn hình quảng cáo số (DID), máy bán hàng tự động, nhà máy/văn phòng thông minh và điều khiển robot.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_05.jpg' ); ?>" alt="PMC BOX" loading="lazy"/>
				<div class="pbvn-cs-captions is-single">
					<div class="txt">PMC BOX</div>
				</div>
			</div>
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_06.jpg' ); ?>" alt="CR Box" loading="lazy"/>
				<div class="pbvn-cs-captions is-single">
					<div class="txt">CR Box</div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02" id="aio-touch">
		<div class="cs-num">03</div>
		<h2 class="cs-tit">All-in-One Touch Computer &amp; Frame Computer</h2>
		<div class="cs-desc cs-desc-max">Máy tính cảm ứng All-in-One và màn hình khung công nghiệp ứng dụng trong nhà máy thông minh, kho vận thông minh và điều khiển quy trình sản xuất; hỗ trợ lắp đặt linh hoạt dạng để bàn, treo tường, âm tủ hoặc gắn trần.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_07.jpg' ); ?>" alt="APEXA Series" loading="lazy"/>
				<div class="pbvn-cs-captions is-single">
					<div class="txt">APEXA Series<br/>(15" / 15.6" / 21.5")</div>
				</div>
			</div>
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_08.jpg' ); ?>" alt="PTC Series" loading="lazy"/>
				<div class="pbvn-cs-captions is-single">
					<div class="txt">PTC Series<br/>(12.3" / 15" / 15.6" / 17" / 21.5" / 27" / 32")</div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02" id="design-in">
		<div class="cs-num">04</div>
		<h2 class="cs-tit">Dịch vụ Design-in Services</h2>
		<div class="cs-desc">POSBANK cung cấp dịch vụ thiết kế tùy biến (OEM/ODM, thiết kế kết cấu, kiểu dáng vỏ ngoài, bổ sung thiết bị ngoại vi theo yêu cầu) đáp ứng đa dạng bài toán thực tế của doanh nghiệp.</div>
	</section>
	<section class="cs-cs-study-01">
		<ul>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_09.jpg' ); ?>" alt="Hệ thống kiểm soát ra vào" loading="lazy"/></div>
				<div class="cont">
					<div class="desc">Hệ thống kiểm soát ra vào &amp; quản lý y tế tại điểm giao dịch</div>
				</div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_10.jpg' ); ?>" alt="Mini Kiosk gọi món tại bàn" loading="lazy"/></div>
				<div class="cont">
					<div class="desc">Mini Kiosk gọi món tại bàn (e-Order/Menu), thanh toán máy bán hàng tự động &amp; tủ trưng bày không người lái</div>
				</div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_11.jpg' ); ?>" alt="Mô-đun máy in dạng vỏ sò" loading="lazy"/></div>
				<div class="cont">
					<div class="desc">Mô-đun máy in thiết kế mở nắp dạng vỏ sò (Clam shell) giúp thay giấy nhanh chóng</div>
				</div>
			</li>
		</ul>
	</section>

	<!-- Form yêu cầu tư vấn IoT / OEM-ODM gửi về Multimex -->
	<section class="sub-header" id="bao-gia">
		<h2 class="sub-tit">Yêu cầu tư vấn sản phẩm IoT / OEM·ODM</h2>
		<div class="sub-desc">Multimex Việt Nam tư vấn giải pháp phần cứng nhúng, tích hợp hệ thống và hợp tác OEM/ODM chính hãng POSBANK tại Việt Nam.</div>
	</section>

	<div class="pbvn-container" style="padding-bottom:72px;">
		<div class="pbvn-form-card" style="max-width:860px;margin:28px auto 0;">
			<?php if ( 'success' === $pbvn_status ) : ?>
				<div class="pbvn-notice is-success" role="status">
					Cảm ơn quý khách! Yêu cầu tư vấn giải pháp Embedded IoT đã được gửi tới <strong>Multimex Việt Nam</strong>. Chúng tôi sẽ liên hệ lại trong thời gian sớm nhất.
				</div>
			<?php elseif ( 'error' === $pbvn_status ) : ?>
				<div class="pbvn-notice is-error" role="alert">
					<?php echo esc_html( isset( $pbvn_errors[ $pbvn_code ] ) ? $pbvn_errors[ $pbvn_code ] : 'Có lỗi xảy ra khi gửi yêu cầu. Vui lòng thử lại.' ); ?>
				</div>
			<?php endif; ?>

			<form id="pbvn_lead_form" class="pbvn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<input type="hidden" name="action" value="posbank_vn_lead"/>
				<input type="hidden" name="pbvn_source" value="<?php echo esc_attr( home_url( '/giai-phap-iot/' ) ); ?>"/>
				<input type="hidden" name="pbvn_interest" value="Embedded IoT / Hệ thống nhúng"/>
				<?php wp_nonce_field( 'posbank_vn_lead', 'posbank_vn_lead_nonce', false ); ?>

				<div class="pbvn-hp" aria-hidden="true">
					<label for="pbvn_hp">Không điền trường này</label>
					<input type="text" id="pbvn_hp" name="pbvn_hp" tabindex="-1" autocomplete="off"/>
				</div>

				<div class="pbvn-form-grid">
					<div>
						<label for="pbvn_name">Họ và tên <span class="req">*</span></label>
						<input type="text" id="pbvn_name" name="pbvn_name" required maxlength="100" placeholder="VD: Nguyễn Văn A"/>
					</div>
					<div>
						<label for="pbvn_company">Công ty / Đơn vị <span class="req">*</span></label>
						<input type="text" id="pbvn_company" name="pbvn_company" maxlength="150" placeholder="VD: Công ty TNHH ABC"/>
					</div>
					<div>
						<label for="pbvn_phone">Số điện thoại <span class="req">*</span></label>
						<input type="tel" id="pbvn_phone" name="pbvn_phone" required maxlength="30" placeholder="VD: 09xx xxx xxx"/>
					</div>
					<div>
						<label for="pbvn_email">Email</label>
						<input type="email" id="pbvn_email" name="pbvn_email" maxlength="100" placeholder="VD: ban@congty.vn"/>
					</div>
					<div class="pbvn-field-full">
						<label for="pbvn_message">Nhu cầu chi tiết (Bo mạch nhúng / Box PC / Panel PC / OEM·ODM)</label>
						<textarea id="pbvn_message" name="pbvn_message" rows="4" maxlength="2000" placeholder="Mô tả ứng dụng triển khai, cấu hình mong muốn và số lượng dự kiến..."></textarea>
					</div>
				</div>

				<div class="pbvn-form-actions">
					<button type="submit" class="pbvn-btn pbvn-btn-primary">Gửi yêu cầu tư vấn IoT</button>
					<a class="pbvn-btn pbvn-btn-ghost" href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>">Hotline <?php echo esc_html( $pbvn_c['hotline'] ); ?></a>
				</div>
			</form>
		</div>
	</div>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần tư vấn phần cứng nhúng IoT cho dự án?</h2>
			<p>Liên hệ Multimex Việt Nam để được tư vấn cấu hình, tài liệu kỹ thuật và báo giá dự án.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url( 'Giải pháp IoT' ) ); ?>">Yêu cầu tư vấn Giải pháp IoT</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
