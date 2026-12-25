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
		'description' => 'Giải pháp hệ thống nhúng IoT của POSBANK tại Việt Nam: Bo mạch chủ công nghiệp, máy tính nhúng không quạt PMC BOX, CR Box, máy tính cảm ứng và dịch vụ thiết kế phần cứng theo dự án.',
		'body_class'  => 'pbvn-iot-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<span>Giải pháp IoT</span>
		</nav>
	</div>

	<section class="cs-header-01">
		<h2 class="cs-tit">Giải pháp Hệ thống nhúng IoT</h2>
		<div class="cs-desc">Mảng giải pháp <strong>Hệ thống nhúng IoT</strong> của POSBANK cung cấp dịch vụ tích hợp phần cứng công nghiệp toàn diện, bo mạch chủ chuyên dụng và thiết kế tùy biến theo yêu cầu. Tại Việt Nam, Multimex đồng hành cùng doanh nghiệp triển khai các ứng dụng tự động hóa tối ưu cho bán lẻ, nhà máy thông minh, kho vận và dịch vụ công.</div>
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
										<td>Mô-đun vi xử lý nhúng, thiết kế bo mạch chủ công nghiệp (kiến trúc x86 / ARM)</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Hệ thống máy tính nhúng không quạt nhỏ gọn, hoạt động bền bỉ 24/7</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Máy tính cảm ứng công nghiệp tất cả trong một phục vụ điều khiển dây chuyền</td>
									</tr>
									<tr>
										<th>·</th>
										<td>Thiết kế cơ khí, bo mạch mở rộng và tích hợp thiết bị ngoại vi riêng cho từng khách hàng</td>
									</tr>
								</tbody>
							</table>
						</div>
						<ul class="iot_ul2">
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-apexa-a-1500-list02.png' ); ?>" alt="Bo mạch nhúng công nghiệp"/></div>
								<div class="txt">BO MẠCH NHÚNG<br/><small>CHUẨN CÔNG NGHIỆP</small></div>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list09.png' ); ?>" alt="Hệ thống máy tính nhúng"/></div>
								<div class="txt">HỆ THỐNG NHÚNG<br/><small>KHÔNG QUẠT BỀN BỈ</small></div>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list03.png' ); ?>" alt="Máy tính cảm ứng công nghiệp"/></div>
								<div class="txt">MÁY TÍNH CẢM ỨNG<br/><small>ĐIỀU KHIỂN 24/7</small></div>
							</li>
							<li>
								<div class="spic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list01.png' ); ?>" alt="Dịch vụ thiết kế theo dự án"/></div>
								<div class="txt">THIẾT KẾ TÙY BIẾN<br/><small>THEO YÊU CẦU DỰ ÁN</small></div>
							</li>
						</ul>
					</div>
					<div class="pic2"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/oemodm-03.jpg' ); ?>" alt="Giải pháp hệ thống nhúng IoT POSBANK"/></div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02">
		<h2 class="cs-tit">Sản phẩm &amp; Giải pháp phần cứng tiêu biểu</h2>
		<div class="cs-desc">Liên hệ Multimex Việt Nam để được tư vấn cấu hình chi tiết cho các dòng bo mạch và máy tính nhúng chính hãng POSBANK.</div>
	</section>

	<section class="cs-header-02" id="embedded-boards">
		<div class="cs-num">01</div>
		<h2 class="cs-tit">Bo mạch chủ công nghiệp</h2>
		<div class="cs-desc cs-desc-max">POSBANK cung cấp đa dạng các dòng bo mạch chủ công nghiệp gồm mô-đun vi xử lý gọn nhẹ, bo mạch mở rộng đa cổng kết nối, máy tính đơn bo và bo mạch Mini-ITX, linh hoạt tích hợp vào từng thiết bị chuyên dụng.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_01.jpg' ); ?>" alt="Bo mạch chủ công nghiệp Mini-ITX loại 1 tầng và 2 tầng cổng" loading="lazy"/>
				<div class="pbvn-cs-captions">
					<div class="txt">Bo mạch chủ Mini-ITX<br/>(Thiết kế 1 tầng cổng mỏng gọn)</div>
					<div class="txt">Bo mạch chủ Mini-ITX<br/>(Thiết kế 2 tầng đa cổng kết nối)</div>
				</div>
			</div>
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_02.jpg' ); ?>" alt="Bo mạch chủ máy POS Kiosk và bo mạch mô-đun SOM" loading="lazy"/>
				<div class="pbvn-cs-captions">
					<div class="txt">Bo mạch chủ chuyên dụng<br/>cho máy POS &amp; Kiosk cảm ứng</div>
					<div class="txt">Bo mạch chủ kiến trúc mô-đun<br/>(Bo vi xử lý rời + Bo mở rộng cổng)</div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02" id="embedded-systems">
		<div class="cs-num">02</div>
		<h2 class="cs-tit">Máy tính nhúng không quạt</h2>
		<div class="cs-desc">Các bộ máy tính nhúng vỏ kim loại nhỏ gọn, không quạt tản nhiệt, vận hành bền bỉ cho nhiều ứng dụng: Kiosk tự phục vụ, quầy thanh toán, trạm giao dịch tự động, màn hình quảng cáo kỹ thuật số, máy bán hàng tự động và nhà máy thông minh.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_05.jpg' ); ?>" alt="Máy tính nhúng công nghiệp PMC BOX" loading="lazy"/>
				<div class="pbvn-cs-captions is-single">
					<div class="txt">Máy tính nhúng công nghiệp PMC BOX</div>
				</div>
			</div>
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_06.jpg' ); ?>" alt="Máy tính nhúng nhỏ gọn CR Box" loading="lazy"/>
				<div class="pbvn-cs-captions is-single">
					<div class="txt">Máy tính nhúng nhỏ gọn CR Box</div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02" id="aio-touch">
		<div class="cs-num">03</div>
		<h2 class="cs-tit">Máy tính &amp; Màn hình cảm ứng công nghiệp</h2>
		<div class="cs-desc cs-desc-max">Máy tính cảm ứng liền khối và màn hình khung kim loại công nghiệp ứng dụng trong dây chuyền sản xuất, kho vận thông minh và trạm tra cứu; hỗ trợ lắp đặt linh hoạt dạng để bàn, treo tường, lắp âm mặt tủ hoặc treo trần.</div>
	</section>
	<section class="cs-sub">
		<div class="cs-product">
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_07.jpg' ); ?>" alt="Dòng máy cảm ứng APEXA nhiều kích thước" loading="lazy"/>
				<div class="pbvn-cs-captions is-single">
					<div class="txt">Dòng máy cảm ứng APEXA<br/>(Kích thước: 15" / 15.6" / 21.5")</div>
				</div>
			</div>
			<div class="cs-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_08.jpg' ); ?>" alt="Dòng máy tính màn hình công nghiệp PTC" loading="lazy"/>
				<div class="pbvn-cs-captions is-single">
					<div class="txt">Dòng màn hình công nghiệp PTC<br/>(Kích thước: 12.3" / 15" / 15.6" / 17" / 21.5" / 27" / 32")</div>
				</div>
			</div>
		</div>
	</section>

	<section class="cs-header-02" id="design-in">
		<div class="cs-num">04</div>
		<h2 class="cs-tit">Dịch vụ thiết kế phần cứng theo dự án</h2>
		<div class="cs-desc">POSBANK cung cấp dịch vụ thiết kế và gia công tùy biến từ kết cấu cơ khí, kiểu dáng vỏ máy đến tích hợp thêm mô-đun đọc thẻ, máy in, cảm biến theo bài toán thực tế của doanh nghiệp.</div>
	</section>
	<section class="cs-cs-study-01">
		<ul>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_09.jpg' ); ?>" alt="Hệ thống kiểm soát ra vào và đăng ký y tế" loading="lazy"/></div>
				<div class="cont">
					<div class="desc">Thiết bị kiểm soát ra vào &amp; trạm tiếp đón y tế thông minh</div>
				</div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_10.jpg' ); ?>" alt="Thiết bị gọi món tại bàn và thanh toán tự động" loading="lazy"/></div>
				<div class="cont">
					<div class="desc">Màn hình gọi món tại bàn, cụm thanh toán máy bán hàng tự động &amp; tủ bán lẻ thông minh</div>
				</div>
			</li>
			<li>
				<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/iot_11.jpg' ); ?>" alt="Mô-đun máy in nhiệt mở nắp vỏ sò" loading="lazy"/></div>
				<div class="cont">
					<div class="desc">Mô-đun máy in nhiệt tích hợp cơ chế mở nắp vỏ sò giúp thay cuộn giấy tức thì</div>
				</div>
			</li>
		</ul>
	</section>

	<!-- Form yêu cầu tư vấn IoT gửi về Multimex -->
	<section class="sub-header" id="bao-gia">
		<h2 class="sub-tit">Yêu cầu tư vấn hệ thống nhúng &amp; thiết kế dự án</h2>
		<div class="sub-desc">Multimex Việt Nam tư vấn cấu hình bo mạch nhúng, máy tính công nghiệp và giải pháp sản xuất theo yêu cầu chính hãng POSBANK.</div>
	</section>

	<div class="pbvn-container" style="padding-bottom:72px;">
		<div class="pbvn-form-card" style="max-width:860px;margin:28px auto 0;">
			<?php if ( 'success' === $pbvn_status ) : ?>
				<div class="pbvn-notice is-success" role="status">
					Cảm ơn quý khách! Yêu cầu tư vấn giải pháp hệ thống nhúng IoT đã được gửi tới <strong>Multimex Việt Nam</strong>. Chúng tôi sẽ liên hệ lại trong thời gian sớm nhất.
				</div>
			<?php elseif ( 'error' === $pbvn_status ) : ?>
				<div class="pbvn-notice is-error" role="alert">
					<?php echo esc_html( isset( $pbvn_errors[ $pbvn_code ] ) ? $pbvn_errors[ $pbvn_code ] : 'Có lỗi xảy ra khi gửi yêu cầu. Vui lòng thử lại.' ); ?>
				</div>
			<?php endif; ?>

			<form id="pbvn_lead_form" class="pbvn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<input type="hidden" name="action" value="posbank_vn_lead"/>
				<input type="hidden" name="pbvn_source" value="<?php echo esc_attr( home_url( '/giai-phap-iot/' ) ); ?>"/>
				<input type="hidden" name="pbvn_interest" value="Giải pháp hệ thống nhúng IoT"/>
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
						<label for="pbvn_message">Nhu cầu chi tiết (Bo mạch chủ / Máy tính nhúng / Máy tính công nghiệp / Thiết kế riêng)</label>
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
