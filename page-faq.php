<?php
/**
 * Template Name: POSBANK VN – Câu hỏi thường gặp (FAQ)
 * Description: Bản dựng chuẩn 1:1 theo https://posbank.com/support/faq.php — 6 thẻ danh mục kèm icon chính hãng + danh sách Q/A dạng Accordion đầy đủ 23 câu hỏi chính hãng đã Việt hóa 100%.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_tech_url = posbank_vn_tech_support_url();

$pbvn_faq_tabs = array(
	'top10'       => array(
		'label' => 'TOP 10',
		'items' => array(
			array(
				'q' => 'Xử lý sự cố màn hình cảm ứng – Lỗi hiển thị LCD',
				'a' => '<p>Triệu chứng trên hệ thống POS: Màn hình bị nhấp nháy.</p><ul><li>Kiểm tra kết nối cáp cao áp (inverter).</li><li>Thay thế cáp inverter.</li><li>Thay tấm nền màn hình LCD.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố máy in POS – Chạy in tự kiểm tra (Printer Self Test)',
				'a' => '<p>Quy trình in trang tự kiểm tra (Self Test):</p><ul><li>Tắt nguồn máy in.</li><li>Nhấn giữ nút đẩy giấy (Feed) đồng thời bật lại nguồn máy in.</li><li>Máy in sẽ tự in ra bảng thông tin phần cứng và các thông số cấu hình hiện tại.</li><li>Tắt máy in rồi bật lại bình thường, mở phần mềm bán hàng POS và kiểm tra việc in hóa đơn.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống POS – Lỗi khởi động (Booting)',
				'a' => '<p>Triệu chứng trên hệ thống POS: Máy tự khởi động lại trong quá trình đang vận hành.</p><ul><li>Kiểm tra lại kết nối cáp ổ cứng SATA / ổ lưu trữ SSD.</li><li>Kiểm tra trạng thái thanh nhớ RAM.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống POS – Lỗi nguồn điện (Power)',
				'a' => '<p>Triệu chứng trên hệ thống POS: Máy tắt nguồn đột ngột và không khởi động lên được.</p><ul><li>Kiểm tra kết nối dây nguồn AC.</li><li>Kiểm tra dây cấp nguồn trên bo mạch chủ (mainboard).</li><li>Kiểm tra tình trạng/thiết lập CPU.</li><li>Kiểm tra tình trạng/chân cắm RAM (DRAM).</li><li>Kiểm tra dây cáp nút nguồn.</li><li>Thử thay bộ đổi nguồn (Adapter) chính hãng khác.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống POS – Lỗi màn hình cảm ứng (Touch-screen)',
				'a' => '<p>Triệu chứng trên hệ thống POS: Màn hình cảm ứng không nhận thao tác chạm.</p><ul><li>Kiểm tra kết nối cáp cảm ứng.</li><li>Kiểm tra cáp kết nối giữa bo mạch chủ và màn hình LCD.</li><li>Kiểm tra lại thiết lập trong BIOS.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống POS – Lỗi đèn nền / USB hiển thị',
				'a' => '<p>Triệu chứng trên hệ thống POS: Đèn nền màn hình LCD không sáng.</p><ul><li>Kiểm tra kết nối cáp tín hiệu LCD.</li><li>Kiểm tra kết nối cáp inverter.</li><li>Thay thế cáp inverter.</li><li>Thay tấm nền LCD nếu cần thiết.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống POS – Lỗi đầu đọc thẻ từ (MSR)',
				'a' => '<p>Triệu chứng trên hệ thống POS: Đầu đọc thẻ từ MSR không phản hồi khi quẹt thẻ.</p><ul><li>Kiểm tra kết nối cáp đầu đọc thẻ MSR.</li><li>Kiểm tra cáp kết nối giữa bo mạch chủ và cụm màn hình LCD.</li><li>Kiểm tra cáp kết nối của bo mạch MSR.</li></ul>',
			),
		),
	),
	'pos'         => array(
		'label' => 'MÁY POS',
		'items' => array(
			array(
				'q' => 'Tốc độ khởi động máy POS bị chậm do Microsoft .NET Framework',
				'a' => '<p>Thực hiện theo các bước sau:</p><ul><li>Mở Control Panel → chọn Administrative Tools → vào mục Services và tìm dịch vụ “Microsoft .NET Framework NGENv4.0.30319_X86”.</li><li>Nhấn Stop để dừng dịch vụ và áp dụng (Apply).</li><li>Khởi động lại Windows và kiểm tra xem hệ thống đã vận hành ổn định chưa.</li><li>Nếu tình trạng vẫn tiếp diễn, tiến hành gỡ bỏ và cài đặt lại Microsoft .NET Framework.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống POS – Lỗi bàn phím PS/2',
				'a' => '<p>Triệu chứng trên hệ thống POS: Lỗi kết nối bàn phím cổng PS/2.</p><ul><li>Kiểm tra dây cáp kết nối đầu đọc thẻ / bàn phím.</li><li>Kiểm tra cầu nối (jumper) trên bo mạch chủ.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống POS – Lỗi kết nối mạng (Network)',
				'a' => '<p>Triệu chứng trên hệ thống POS: Không thể truy cập mạng LAN.</p><ul><li>Kiểm tra bộ chia mạng (Hub / Switch) có đang hoạt động bình thường không.</li><li>Kiểm tra kết nối đầu cáp mạng RJ45.</li><li>Kiểm tra đèn tín hiệu cổng LAN có sáng/nhấp nháy không.</li><li>Cài đặt lại trình điều khiển (Driver) card mạng LAN.</li><li>Kiểm tra và thay bo mạch chủ nếu cổng LAN phần cứng bị lỗi.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống POS – Lỗi cổng nối tiếp Serial (COM)',
				'a' => '<p>Triệu chứng trên hệ thống POS: Cổng Serial (COM) không hoạt động.</p><ul><li>Kiểm tra trong Windows Device Manager xem hệ thống đã nhận diện cổng hay chưa.</li><li>Kiểm tra trạng thái và dây kết nối của cổng COM.</li><li>Gỡ bỏ và cài đặt lại trình điều khiển (Driver) cổng Serial.</li><li>Thử chuyển sang cổng Serial khác để kiểm tra.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống POS – Màn hình cảm ứng ngừng hoạt động sau 5 phút khởi động',
				'a' => '<p>Triệu chứng trên hệ thống POS: Cảm ứng bị đơ hoặc không nhận sau khoảng 5 phút kể từ khi bật máy.</p><ul><li>Kiểm tra thiết lập quản lý nguồn cổng USB (USB Control Power Management) trong Windows.</li><li>Tắt chế độ tiết kiệm điện (Energy Saving Mode) cho cổng USB.</li><li>Kiểm tra phiên bản phần mềm cảm ứng hiện tại và cập nhật lên phiên bản mới nhất.</li><li>Tải bộ cài mới nhất tại Trung tâm tải xuống của website hoặc liên hệ đối tác chính hãng POSBANK (Multimex Việt Nam).</li><li>Cài đặt lại phiên bản phần mềm điều khiển cảm ứng mới nhất.</li></ul>',
			),
		),
	),
	'kiosk'       => array(
		'label' => 'KIOSK',
		'items' => array(
			array(
				'q' => 'Xử lý sự cố hệ thống KIOSK – Lỗi kết nối mạng (Network)',
				'a' => '<p>Triệu chứng trên hệ thống KIOSK: Không thể truy cập mạng LAN.</p><ul><li>Kiểm tra bộ chia mạng (Hub / Switch) có đang hoạt động bình thường không.</li><li>Kiểm tra kết nối đầu cáp mạng RJ45.</li><li>Kiểm tra trạng thái đèn LED tại cổng LAN.</li><li>Cài đặt lại trình điều khiển card mạng LAN.</li><li>Kiểm tra hoặc thay thế bo mạch chủ nếu cần.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống KIOSK – Lỗi cổng nối tiếp Serial (COM)',
				'a' => '<p>Triệu chứng trên hệ thống KIOSK: Cổng Serial (COM) không hoạt động.</p><ul><li>Kiểm tra trong Windows Device Manager xem thiết bị đã được nhận diện chưa.</li><li>Kiểm tra trạng thái cổng COM và cáp kết nối.</li><li>Gỡ bỏ và cài đặt lại trình điều khiển (Driver).</li><li>Kiểm tra hoặc đổi sang cổng Serial khác.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố hệ thống KIOSK – Cảm ứng ngừng nhận sau khoảng 5 phút khởi động',
				'a' => '<p>Triệu chứng trên hệ thống KIOSK: Màn hình cảm ứng không phản hồi sau khoảng 5 phút bật máy.</p><ul><li>Kiểm tra mục quản lý nguồn USB (USB Control Power Management) trong hệ điều hành.</li><li>Tắt chế độ tiết kiệm điện (Energy Saving Mode) cho thiết bị USB.</li><li>Kiểm tra và cài đặt phiên bản phần mềm điều khiển cảm ứng mới nhất tải từ Trung tâm tải xuống hoặc từ Multimex Việt Nam.</li></ul>',
			),
		),
	),
	'printer'     => array(
		'label' => 'MÁY IN POS',
		'items' => array(
			array(
				'q' => 'Khi thêm máy in xuất hiện lỗi "The job could not be completed"',
				'a' => '<p>Khắc phục dịch vụ Print Spooler trên Windows:</p><ul><li>Vào Control Panel → Computer Management → Services and Applications → Services → chọn mục Print Spooler, nhấn chuột phải chọn Properties và khởi động lại dịch vụ.</li><li>Khởi động lại máy POS rồi tiến hành cài đặt lại máy in.</li></ul>',
			),
			array(
				'q' => 'Máy in liên tục đẩy giấy ra không ngừng',
				'a' => '<p>Xử lý tình trạng kẹt lệnh in hoặc nhiễu tín hiệu:</p><ul><li>Xóa toàn bộ hàng đợi lệnh in (print queue / dữ liệu đang chờ) trên máy tính và kiểm tra lại dây cáp kết nối cũng như môi trường lắp đặt xem có lỗi truyền tín hiệu không.</li></ul>',
			),
			array(
				'q' => 'Chỉ thay thân máy in nhưng giữ nguyên dây cáp cũ thì không in được',
				'a' => '<p>Lưu ý về sơ đồ chân cáp (pin map) giữa các hãng máy in:</p><ul><li>Nếu máy in cũ thuộc nhà sản xuất khác, chuẩn cấu hình dây cáp có thể khác nhau.</li><li>Ngay cả khi dùng chung kiểu cổng Serial/COM, nếu sơ đồ đấu chân (pin map) khác nhau thì máy sẽ không thể giao tiếp và in được — cần sử dụng đúng dây cáp đi kèm máy in POSBANK.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố máy in POS – Lắp cuộn giấy mới nhưng in ra giấy trắng',
				'a' => '<p>Triệu chứng: Máy chạy bình thường sau khi thay giấy nhưng không hiển thị chữ trên hóa đơn. Nguyên nhân thường do cuộn giấy in nhiệt bị lắp ngược mặt.</p><ul><li>Nhấn nút mở nắp khoang giấy máy in.</li><li>Đảo chiều cuộn giấy nhiệt theo đúng mặt cảm nhiệt.</li><li>Kéo nhẹ mép giấy ra ngoài rồi đóng chặt nắp máy.</li></ul><p>※ Lưu ý: Khi đóng nắp, ấn đều vào chính giữa nắp để giấy tiếp xúc sát với trục cao su.</p>',
			),
		),
	),
	'monitor'     => array(
		'label' => 'MÀN HÌNH POS',
		'items' => array(
			array(
				'q' => 'Xử lý sự cố màn hình cảm ứng – Lỗi hiển thị màu sắc bất thường trên LCD',
				'a' => '<p>Triệu chứng trên hệ thống POS: Màn hình hiển thị sai màu hoặc nhòe màu bất thường.</p><ul><li>Kiểm tra lại kết nối cáp tín hiệu LCD.</li><li>Thay thế cáp tín hiệu LCD mới.</li><li>Thay tấm nền màn hình LCD nếu cáp vẫn tốt.</li></ul>',
			),
		),
	),
	'peripherals' => array(
		'label' => 'NGOẠI VI POS',
		'items' => array(
			array(
				'q' => 'Có thể sử dụng bộ đổi nguồn (Adapter) của bên thứ ba không?',
				'a' => '<p>Khuyến nghị từ nhà sản xuất:</p><ul><li>Khi thay thế hoặc sử dụng bộ nguồn, vui lòng sử dụng đúng Adapter chính hãng POSBANK (không tương thích nếu sơ đồ chân cắm pin map hoặc thông số điện áp khác chuẩn).</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố ngoại vi POS – Két đựng tiền (Cash Drawer) không tự mở',
				'a' => '<p>Triệu chứng: Két đựng tiền không bật mở khi in hóa đơn thanh toán.</p><ul><li>Kiểm tra dây cáp kết nối RJ11/RJ12 của két đựng tiền đã cắm chắc chắn chưa.</li><li>Nếu két nối qua máy in hóa đơn, đảm bảo nguồn điện của máy in đang bật.</li><li>Thực hiện in thử Self Test trên máy in để xác nhận máy in và cổng kích mở két đang hoạt động bình thường.</li></ul>',
			),
			array(
				'q' => 'Xử lý sự cố ngoại vi POS – Máy quét mã vạch cầm tay không hoạt động',
				'a' => '<p>Triệu chứng: Máy quét mã vạch cầm tay không đọc hoặc không truyền dữ liệu vào phần mềm.</p><ul><li>Rút cáp kết nối và cắm lại chắc chắn vào cổng USB/COM.</li><li>Sau khi cắm lại, kiểm tra xem hệ điều hành đã nhận diện thiết bị máy quét chưa.</li><li>Khởi động lại máy POS và quét thử trên trình soạn thảo văn bản.</li></ul>',
			),
		),
	),
);

$pbvn_active_tab = isset( $_GET['cate'] ) ? sanitize_key( wp_unslash( $_GET['cate'] ) ) : 'top10'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( ! isset( $pbvn_faq_tabs[ $pbvn_active_tab ] ) ) {
	$pbvn_active_tab = 'top10';
}

posbank_vn_head(
	array(
		'title'       => 'Câu hỏi thường gặp (FAQ) – POSBANK Việt Nam',
		'description' => 'Giải đáp nhanh các câu hỏi thường gặp về máy POS, Kiosk, máy in POS, màn hình cảm ứng và thiết bị ngoại vi chính hãng POSBANK tại Việt Nam.',
		'body_class'  => 'pbvn-faq-page pbvn-faq-official',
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
			<span>Câu hỏi thường gặp (FAQ)</span>
		</nav>
	</div>

	<section class="sub-header">
		<h1 class="sub-tit">CÂU HỎI THƯỜNG GẶP</h1>
		<div class="sub-desc">Tra cứu nhanh các câu hỏi thường gặp dành cho sản phẩm POSBANK.<br/>Nếu bạn cần hỗ trợ kỹ thuật ngoài các nội dung trong mục FAQ này, vui lòng gửi yêu cầu tới bộ phận <a href="<?php echo esc_url( $pbvn_tech_url ); ?>">[Hỗ trợ kỹ thuật]</a> của chúng tôi.</div>
	</section>

	<section class="sub-page-wrap" id="anc01">
		<div class="ico-tabs-wrap">
			<ul role="tablist" aria-label="Nhóm câu hỏi thường gặp">
				<?php foreach ( $pbvn_faq_tabs as $tab_key => $tab_data ) : ?>
					<?php $is_active = ( $tab_key === $pbvn_active_tab ); ?>
					<li>
						<a href="#faq-tab-<?php echo esc_attr( $tab_key ); ?>"
							class="<?php echo $is_active ? 'on' : ''; ?>"
							role="tab"
							aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
							aria-controls="faq-tab-<?php echo esc_attr( $tab_key ); ?>"
							data-id="faq-tab-<?php echo esc_attr( $tab_key ); ?>"
							data-faq-tab="<?php echo esc_attr( $tab_key ); ?>">
							<div class="ico" aria-hidden="true"></div>
							<div class="txt"><?php echo esc_html( $tab_data['label'] ); ?></div>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<h2 class="cont-tit">HỎI &amp; ĐÁP</h2>

		<?php foreach ( $pbvn_faq_tabs as $tab_key => $tab_data ) : ?>
			<?php $is_active = ( $tab_key === $pbvn_active_tab ); ?>
			<div id="faq-tab-<?php echo esc_attr( $tab_key ); ?>" class="page-area<?php echo $is_active ? ' on' : ''; ?>" role="tabpanel">
				<dl class="toggle-list faq-list">
					<?php foreach ( $tab_data['items'] as $idx => $item ) : ?>
						<dt>
							<a href="javascript:void(0)" role="button" aria-expanded="false" class="pbvn-faq-toggle-btn">
								<div class="tit"><?php echo esc_html( $item['q'] ); ?></div>
								<i class="el-icon-arrow-down" aria-hidden="true"></i>
							</a>
						</dt>
						<dd class="answer">
							<?php echo wp_kses_post( $item['a'] ); ?>
						</dd>
					<?php endforeach; ?>
				</dl>
			</div>
		<?php endforeach; ?>
	</section>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Chưa tìm thấy câu trả lời bạn cần?</h2>
			<p>Tham khảo quy trình bảo hành tại Multimex hoặc gửi yêu cầu trực tiếp tới đội ngũ kỹ thuật POSBANK Việt Nam.</p>
		</div>
		<div class="pbvn-cta-actions">
			<a class="pbvn-btn pbvn-btn-outline-light" href="<?php echo esc_url( home_url( '/ho-tro-ky-thuat/' ) ); ?>">Xem hỗ trợ kỹ thuật</a>
			<a class="pbvn-btn" href="<?php echo esc_url( $pbvn_tech_url ); ?>">Gửi yêu cầu kỹ thuật</a>
		</div>
	</div>
</section>

<?php
posbank_vn_site_footer();
