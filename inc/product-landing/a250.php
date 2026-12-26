<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho A250.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'a250',
	'css_class' => 'a250-pos-printer',
	'model' => 'A250',
	'cat_label' => 'MÁY IN HÓA ĐƠN',
	'cat_icon' => 'assets/image/ico/ico-hardware-list12.png',
	'datasheet_url' => 'https://file.spqms.co.kr/download/down.html?4303_201538',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật A250 (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho máy in hóa đơn nhiệt tốc độ cao A250.',
	'datasheet_date' => '01/03/2026',
	'hero' => array(
		'title' => 'MÁY IN HÓA ĐƠN A250',
		'desc' => 'A250 là dòng máy in hóa đơn nhiệt hiệu năng cao đạt tốc độ in nhanh 250 mm/giây, đáp ứng trọn vẹn nhu cầu vận hành tại nhà hàng, quán cà phê và chuỗi bán lẻ. Hỗ trợ 2 khổ giấy 2 inch và 3 inch cùng đầy đủ SDK cho Windows, Android và iOS.',
		'bg' => 'products/a250/bg-intro-A250.jpg',
	),
	'versatile' => array(
		'slogan' => 'HIỆN ĐẠI · NHANH CHÓNG · HIỆU QUẢ',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-a8-pos-printer-list03.png',
				'label' => 'In nhiệt trực tiếp 2" & 3"<br>tích hợp dao cắt tự động',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list73.png',
				'label' => 'Thiết kế khối vuông gọn gàng<br>cho quầy thu ngân nhỏ hẹp',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list20.png',
				'label' => 'Đa cảm biến thông minh<br>(Hết giấy, Mở nắp, Vạch đen)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list75.png',
				'label' => 'Tốc độ in nhanh<br>250 mm/giây',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list48.png',
				'label' => 'Độ phân giải sắc nét<br>203 dpi (8 dots/mm)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list34.png',
				'label' => 'Thay giấy thả cuộn<br>Drop-in cực nhanh',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list32.png',
				'label' => 'Hỗ trợ còi báo<br>bên ngoài (Buzzer)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list36.png',
				'label' => 'Đủ 3 cổng tiêu chuẩn<br>USB + Serial + Ethernet',
			),
		),
	),
	'display' => array(
		'title' => 'HIỆU NĂNG IN',
		'headline' => 'Tốc độ in ổn định 250 mm/giây',
		'desc' => 'A250 đáp ứng nhanh nhu cầu xuất hóa đơn liên tục giờ cao điểm với tốc độ 250 mm/giây và độ phân giải 203 dpi sắc nét, hỗ trợ linh hoạt khổ giấy 50 mm, 58 mm và 80 mm.',
		'bg' => 'products/a250/bg-performence-A250.jpg',
		'metrics' => array(),
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'BỀN BỈ & TỐI ƯU CHI PHÍ VẬN HÀNH',
		'items' => array(
			array(
				'cate' => 'ĐỘ BỀN CAO',
				'title' => 'Độ tin cậy vượt trội cho vận hành dài hạn',
				'desc' => 'A250 được thiết kế cho môi trường in hóa đơn cường độ cao với MCBF đạt 60 triệu dòng, tuổi thọ đầu in nhiệt 150 km và độ bền dao cắt tự động lên tới 2 triệu lần cắt.',
				'image' => 'products/a250/etc-key-item01-A250.jpg',
				'even' => false,
			),
			array(
				'cate' => 'THÂN THIỆN NGƯỜI DÙNG',
				'title' => 'Thao tác đơn giản & lắp đặt đa dạng',
				'desc' => 'Hỗ trợ cả 2 khổ giấy nhiệt 2 inch và 3 inch với cơ chế thả cuộn Drop-in tiện lợi. Dễ dàng bố trí đặt bàn thu ngân hoặc gắn tường (tùy chọn) tùy theo không gian cửa hàng.',
				'image' => 'products/a250/etc-key-item02-A250.jpg',
				'even' => true,
			),
		),
	),
	'options' => array(
		'cate' => 'KẾT NỐI',
		'title' => 'Kết nối đa dạng & hỗ trợ đa nền tảng',
		'desc' => 'A250 tương thích với các nền tảng Windows, Linux, Android và iOS. Hỗ trợ đầy đủ USB, Serial, Ethernet cùng tùy chọn mở rộng không dây Bluetooth 5.2 và Wi-Fi 2.4GHz.',
		'bg' => 'products/a250/etc-key-connectivity-A250.jpg',
		'cards' => array(
			array(
				'value' => 'Windows / Linux / iOS',
				'key' => '',
			),
			array(
				'value' => 'USB',
				'key' => '',
			),
			array(
				'value' => 'Serial',
				'key' => '',
			),
			array(
				'value' => 'Wi-Fi',
				'key' => '',
			),
			array(
				'value' => 'Bluetooth',
				'key' => '',
			),
		),
	),
	'applications' => array(
		'title' => 'Ứng dụng lắp đặt',
		'desc' => 'Kiểu dáng khối vuông tinh tế giúp máy in A250 gọn gàng trên mọi mặt quầy hoặc gắn tường (tùy chọn), tối ưu hóa diện tích khu vực thu ngân và bếp.',
		'items' => array(
			array(
				'image' => 'products/a250/bg-fea-application01-A250.jpg',
				'label' => 'Đặt quầy (Counter Top)',
			),
			array(
				'image' => 'products/a250/bg-fea-application02-A250.jpg',
				'label' => 'Treo tường (Wall Mount)',
			),
		),
	),
	'proc_rows' => array(),
	'specs' => array(
		array(
			'group' => 'In ấn (Print)',
			'rows' => array(
				array(
					'key' => 'Phương thức in',
					'val' => 'In nhiệt trực tiếp (Direct Thermal)',
				),
				array(
					'key' => 'Tốc độ in',
					'val' => '250 mm/s',
				),
				array(
					'key' => 'Độ phân giải in',
					'val' => '203 dpi (8 dots/mm)',
				),
				array(
					'key' => 'Khổ in',
					'val' => '3 inch: 79,5 ± 0,5 mm / 2 inch: 57,5 ± 0,5 mm / Tùy chọn 50 mm',
				),
			),
		),
		array(
			'group' => 'Phông chữ & Mã vạch (Print Font)',
			'rows' => array(
				array(
					'key' => 'Loại mã vạch hỗ trợ',
					'val' => '1D (UPC-A, UPC-E, EAN-8, EAN-13, CODE39, CODE93, CODE128, ITF, CODABAR) & 2D (QR Code, PDF417)',
				),
				array(
					'key' => 'Bộ ký tự hỗ trợ',
					'val' => 'Alphanumeric, Extended Graphics, Unicode UTF-8',
				),
				array(
					'key' => 'Đồ họa & Logo',
					'val' => 'Hỗ trợ nạp font, đồ họa và logo tùy chỉnh',
				),
			),
		),
		array(
			'group' => 'Giấy in & Vật tư (Media)',
			'rows' => array(
				array(
					'key' => 'Loại',
					'val' => 'Giấy in nhiệt dạng cuộn',
				),
				array(
					'key' => 'Kiểu lắp giấy',
					'val' => 'Thả cuộn tiện lợi (Drop-in)',
				),
				array(
					'key' => 'Khổ giấy hỗ trợ',
					'val' => '50 mm, 58 mm, 80 mm',
				),
				array(
					'key' => 'Dao cắt tự động',
					'val' => 'Tích hợp dao cắt tự động (Auto Cutter)',
				),
			),
		),
		array(
			'group' => 'Độ bền & Tuổi thọ (Reliability)',
			'rows' => array(
				array(
					'key' => 'Độ tin cậy (MCBF)',
					'val' => '60 triệu dòng',
				),
				array(
					'key' => 'Tuổi thọ đầu in (TPH)',
					'val' => '150 km',
				),
				array(
					'key' => 'Dao cắt tự động',
					'val' => '2 triệu lần cắt',
				),
			),
		),
		array(
			'group' => 'Thông số chung (General)',
			'rows' => array(
				array(
					'key' => 'Cổng kết nối',
					'val' => '1 × USB 2.0, 1 × Serial, 1 × Ethernet (10/100M)',
				),
				array(
					'key' => 'Hỗ trợ hệ điều hành',
					'val' => 'Windows, Linux, Android & iOS (SDK)',
				),
				array(
					'key' => 'Cảm biến tích hợp',
					'val' => 'Hết giấy, Mở nắp, Vạch đen (Black Mark)',
				),
				array(
					'key' => 'Tùy chọn mở rộng',
					'val' => 'Wi-Fi 2.4GHz, Bluetooth 5.2, Còi báo ngoài, Bộ giá treo tường',
				),
			),
		),
	),
);
