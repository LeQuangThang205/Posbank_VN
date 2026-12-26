<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho PAI TAB.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'pai-tab',
	'css_class' => 'pai-tab',
	'model' => 'PAI TAB',
	'cat_label' => 'TABLET',
	'cat_icon' => 'assets/image/ico/ico-hardware-list20.png',
	'datasheet_url' => 'https://file.spqms.co.kr/download/down.html?4186_174101',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật PAI TAB (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho dòng thiết bị PAI TAB.',
	'datasheet_date' => '10/11/2025',
	'hero' => array(
		'title' => 'PAI TAB',
		'desc' => 'PAI TAB là máy tính bảng POS 10.1 inch chuyên dụng giúp nâng cao hiệu suất phục vụ và trải nghiệm khách hàng. Thiết kế siêu mỏng nhẹ trang bị vi xử lý 8 nhân mượt mà, hỗ trợ Wi-Fi/Bluetooth, pin 6.000 mAh cùng đế sạc POGO bền bỉ. Nhân viên có thể cầm tay ghi món trực tiếp tại bàn hoặc đặt lên đế sạc thành trạm gọi món cố định, mang lại tính cơ động và mở rộng vượt trội cho nhà hàng, bán lẻ.',
		'bg' => 'products/pai-tab/bg-fea-intro-pai-tab.jpg',
	),
	'versatile' => array(
		'slogan' => 'DI ĐỘNG LINH HOẠT & ĐA NĂNG',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-list01.png',
				'label' => 'Màn hình 10.1 inch<br>cảm ứng toàn phần LCD',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list03.png',
				'label' => 'Vi xử lý 8 nhân<br>(Octa-Core) mượt mà',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list04.png',
				'label' => 'Màn hình cảm ứng PCAP<br>sáng rõ & sắc nét',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list96.png',
				'label' => 'Tích hợp pin dung lượng lớn<br>6.000 mAh',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list108.png',
				'label' => 'Camera trước (tiêu chuẩn)<br>& Camera sau (tùy chọn)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list109.png',
				'label' => 'Kết nối không dây<br>Wi-Fi & Bluetooth',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list110.png',
				'label' => 'Đế sạc POGO chuyên dụng<br>(tùy chọn)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list09.png',
				'label' => 'Bảo trì nhanh gọn<br>& thuận tiện',
			),
		),
	),
	'display' => array(
		'title' => 'MÀN HÌNH HIỂN THỊ',
		'sub_1' => 'Màn hình 10.1” IPS LCD &',
		'sub_2' => 'cảm ứng độ chính xác cao',
		'desc' => 'Màn hình 10.1 inch IPS LCD góc nhìn rộng sắc nét cùng cảm ứng PCAP nhạy mượt. Đèn nền LED độ sáng cao đảm bảo hiển thị rõ ràng cả trong không gian ánh sáng yếu hay nhiều phản chiếu.',
		'bg' => 'products/pai-tab/bg-fea-display-pai-tab.jpg',
		'metrics' => array(
			array(
				'value' => '10.1"',
				'key' => 'IPS LCD cảm ứng toàn phần',
			),
			array(
				'value' => '300',
				'key' => 'Độ sáng 300 cd/m², đèn nền LED',
			),
			array(
				'value' => '1280 x 800',
				'key' => 'Độ phân giải màn hình',
			),
		),
	),
	'processor' => array(
		'title' => 'BỘ VI XỬ LÝ',
		'headline' => 'Vi xử lý 8 nhân &<br>hỗ trợ hệ điều hành mới nhất',
		'desc' => 'Trang bị vi xử lý 8 nhân MediaTek MTK 8781 mang lại hiệu năng đa nhiệm mượt mà và ổn định. Hỗ trợ hệ điều hành Android 15 đạt chứng nhận Google GMS, tương thích rộng rãi với các ứng dụng và dịch vụ bán hàng.',
		'bg' => 'assets/image/bg/bg-fea-performance-cpu10.jpg',
		'cpus' => array(
			array(
				'icon' => 'assets/image/etc/etc-performence-cortex-a76.png',
				'label' => 'Arm Cortex-A76',
			),
			array(
				'icon' => 'assets/image/etc/etc-performence-cortex-a55.png',
				'label' => 'Arm Cortex-A55',
			),
		),
		'proc_rows' => array(
			array(
				'name' => 'PAI TAB',
				'lines' => array(
					'MT8781',
					'Dual-core Cortex-A76 tối đa 2.2GHz',
					'Hexa-core Cortex-A55 tối đa 2.0GHz',
				),
			),
		),
		'summary_lines' => array(
			'MT8781',
			'Dual-core Cortex-A76 tối đa 2.2GHz',
			'Hexa-core Cortex-A55 tối đa 2.0GHz',
		),
	),
	'design' => array(
		'title' => 'THIẾT KẾ',
		'headline' => 'LINH HOẠT CẦM TAY &<br>ĐẶT CỐ ĐỊNH TẠI QUẦY',
		'desc' => 'Thân máy mỏng nhẹ lý tưởng để nhân viên mang theo phục vụ tại bàn. Khi đặt lên đế chuyên dụng sẽ chuyển thành trạm gọi món cố định với nguồn sạc POGO ổn định; hỗ trợ thêm tùy chọn pin rời mở rộng thời lượng vận hành.',
		'image' => 'products/pai-tab/etc-fea-design-pai-tab.jpg',
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'CHUYỂN ĐỔI LINH HOẠT GIỮA DI ĐỘNG & CỐ ĐỊNH',
		'items' => array(
			array(
				'title' => 'Chế độ sử dụng kép<br>(Di động cầm tay + Cố định tại quầy)',
				'desc' => 'Sử dụng linh hoạt ở 2 chế độ: cầm tay di động ghi món tại bàn hoặc gắn lên đế sạc thành máy POS / trạm gọi món cố định tại quầy.',
				'image' => 'products/pai-tab/etc-fea-key01_pai-tab.jpg',
				'even' => false,
			),
			array(
				'title' => 'Thời lượng pin bền bỉ & sạc POGO tiện lợi',
				'desc' => 'Pin tích hợp dung lượng 6.000 mAh đáp ứng ca làm việc dài và hỗ trợ sạc nhanh gọn qua đế sạc tiếp điểm POGO, đơn giản hóa quy trình sạc hàng ngày.',
				'image' => 'products/pai-tab/etc-fea-key02_pai-tab.jpg',
				'even' => true,
			),
			array(
				'title' => 'Kết nối không dây Wi-Fi & Bluetooth tốc độ cao',
				'desc' => 'Trang bị Wi-Fi băng tần kép 2.4 GHz / 5 GHz cùng mô-đun Bluetooth ổn định, đảm bảo kết nối mạng mượt mà liên tục cho nghiệp vụ bán hàng.',
				'image' => 'products/pai-tab/etc-fea-key03_pai-tab.jpg',
				'even' => false,
			),
		),
	),
	'extra_banners' => array(),
	'connectivity' => array(
		'cate' => 'KẾT NỐI ĐA DẠNG',
		'title' => 'Khả năng mở rộng & bảo trì thuận tiện',
		'desc' => 'Thiết kế cho phép lắp thêm hoặc thay thế nhanh pin rời giúp giảm thiểu thời gian gián đoạn vận hành, đồng thời tùy chọn bổ sung camera sau phục vụ đa dạng nghiệp vụ quét mã, kiểm kê.',
		'bg' => 'products/pai-tab/bg-fea-connectivity-pai-tab.jpg',
		'image' => '',
		'is_dark' => true,
	),
	'options' => array(
		'cate' => 'NGOẠI VI & TÙY CHỌN',
		'title' => 'Hỗ trợ đế sạc POGO chuyên dụng & pin rời',
		'desc' => 'Hỗ trợ tùy chọn pin mở rộng gắn ngoài và sạc tiện lợi qua tiếp điểm POGO trên đế sạc chuyên dụng.',
		'bg' => 'products/pai-tab/bg-fea-options-pai-tab.jpg',
		'cards' => array(),
	),
	'applications' => array(
		'title' => 'ỨNG DỤNG LẮP ĐẶT',
		'desc' => 'Triển khai linh hoạt làm thiết bị ghi món cầm tay cho nhân viên phục vụ, đặt tại quầy thu ngân hoặc gắn làm trạm tự gọi món ngay tại bàn.',
		'items' => array(
			array(
				'image' => 'products/pai-tab/etc-fea-application-pai-tab01.jpg',
				'label' => '',
			),
			array(
				'image' => 'products/pai-tab/etc-fea-application-pai-tab02.jpg',
				'label' => '',
			),
		),
		'diagram_image' => '',
	),
	'specs' => array(
		array(
			'group' => 'Hệ thống (System)',
			'rows' => array(
				array(
					'key' => 'Vi xử lý (Processors)',
					'val' => 'MT8781

Dual-core Cortex-A76 tối đa 2.2GHz

Hexa-core Cortex-A55 tối đa 2.0GHz',
				),
				array(
					'key' => 'Bộ nhớ RAM',
					'val' => '8GB (LPDDR4 2133 MT/s)',
				),
				array(
					'key' => 'Lưu trữ (Storage)',
					'val' => '128GB (UFS 2.1)',
				),
				array(
					'key' => 'Hệ điều hành',
					'val' => 'Android 15 GMS',
				),
				array(
					'key' => 'Âm thanh (Audio)',
					'val' => 'HD Audio Codec',
				),
			),
		),
		array(
			'group' => 'Màn hình (Display)',
			'rows' => array(
				array(
					'key' => 'Loại tấm nền',
					'val' => '10.1" TFT LCD, Đèn nền LED Backlight',
				),
				array(
					'key' => 'Độ phân giải',
					'val' => '1280 x 800',
				),
				array(
					'key' => 'Độ sáng',
					'val' => '350 cd/m²',
				),
				array(
					'key' => 'Cảm ứng',
					'val' => 'Cảm ứng điện dung đa điểm PCAP',
				),
			),
		),
		array(
			'group' => 'Cổng kết nối (Interface)',
			'rows' => array(
				array(
					'key' => 'Cổng USB',
					'val' => '2 x USB C-Type ( 1 x USB 2.0, 1 x USB(OTG : Host mode only))',
				),
				array(
					'key' => 'Kết nối Wi-Fi / Bluetooth',
					'val' => 'Wi-Fi 2.4G/5G, BT 2.1 Combo module',
				),
				array(
					'key' => 'Loa tích hợp',
					'val' => '2 x 1W',
				),
				array(
					'key' => 'Camera',
					'val' => 'Front 5MP, Rear 13MP(Option)',
				),
			),
		),
		array(
			'group' => 'Nguồn điện (Power)',
			'rows' => array(
				array(
					'key' => 'Bộ nguồn (Power Supply)',
					'val' => '- Adaptor 5V, 2A(USB C-Type Plug)

- Adaptor 5V, 3A(USB C-Type Plug) : Korea',
				),
			),
		),
		array(
			'group' => 'Vật lý & Môi trường (Physical & Environmental)',
			'rows' => array(
				array(
					'key' => 'Nhiệt độ hoạt động',
					'val' => '0 ℃ ~ 60 ℃ (Độ ẩm 10% ~ 90%)',
				),
				array(
					'key' => 'Nhiệt độ bảo quản',
					'val' => '-20 ℃ ~ 80 ℃ (Độ ẩm 10% ~ 90%)',
				),
				array(
					'key' => 'Kích thước (R x S x C)',
					'val' => 'PAI TAB : 246 x 11.3 x 165 (mm), 9.68 x 0.44 x 6.5 (in)

Cradle : 203.3 x 87.5 x 119 (mm), 8.0 x 3.4 x 4.6 (in)',
				),
				array(
					'key' => 'Kích thước đóng gói (R x S x C)',
					'val' => 'TBD',
				),
				array(
					'key' => 'Trọng lượng máy',
					'val' => 'PAI TAB : 0.56kg, 1.23 lbs

Cradle : 0.80kg, 1.76 lbs',
				),
				array(
					'key' => 'Trọng lượng đóng gói',
					'val' => 'TBD',
				),
				array(
					'key' => 'Chứng nhận',
					'val' => 'CE, FCC, KC, JMIC',
				),
				array(
					'key' => 'Màu sắc',
					'val' => 'Black',
				),
			),
		),
	),
);
