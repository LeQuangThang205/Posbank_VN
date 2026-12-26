<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho A400.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'a400',
	'css_class' => 'a400-pos-printer',
	'model' => 'A400',
	'cat_label' => 'MÁY IN HÓA ĐƠN',
	'cat_icon' => 'assets/image/ico/ico-hardware-list12.png',
	'datasheet_url' => 'https://file.spqms.co.kr/download/down.html?4294_198794',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật A400 (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho máy in hóa đơn nhiệt tốc độ cao A400.',
	'datasheet_date' => '02/02/2026',
	'hero' => array(
		'title' => 'MÁY IN HÓA ĐƠN A400',
		'desc' => 'A400 là máy in hóa đơn nhiệt tốc độ siêu nhanh lên tới 400 mm/giây, đáp ứng xuất sắc nhu cầu in hóa đơn cường độ cao tại nhà hàng và chuỗi bán lẻ. Máy hỗ trợ cả khổ giấy 2 inch (58 mm) và 3 inch (80 mm), đi kèm đầy đủ bộ SDK cho Windows, Android và iOS.',
		'bg' => 'products/a400/bg-fea-intro-A400-pos-printer.jpg',
	),
	'versatile' => array(
		'slogan' => 'HIỆN ĐẠI · SIÊU NHANH · HIỆU QUẢ',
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
				'label' => 'Tốc độ in vượt trội<br>lên tới 400 mm/giây',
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
		'headline' => 'Hiệu năng in ấn siêu tốc 400 mm/giây',
		'desc' => 'Với tốc độ in lên tới 400 mm/giây, A400 là giải pháp lý tưởng cho những cửa hàng có lưu lượng đơn hàng cao cần xuất hóa đơn tức thì. Độ phân giải 203 dpi kết hợp hỗ trợ linh hoạt khổ giấy 50 mm, 58 mm và 80 mm đảm bảo bản in sắc nét, rõ ràng.',
		'bg' => 'products/a400/bg-fea-display-a400-pos-printer.jpg',
		'metrics' => array(),
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'BỀN BỈ & HIỆU QUẢ VƯỢT TRỘI',
		'items' => array(
			array(
				'cate' => 'ĐỘ BỀN CAO',
				'title' => 'Tin cậy tối đa cho cường độ in lớn',
				'desc' => 'A400 được chế tạo để hoạt động bền bỉ lâu dài trong môi trường in hóa đơn liên tục với độ tin cậy MCBF 60 triệu dòng, tuổi thọ đầu in nhiệt 150 km và dao cắt tự động lên tới 1,5 – 2 triệu lần cắt.',
				'image' => 'products/a400/etc-a400-pos-printer-key-item01.jpg',
				'even' => false,
			),
			array(
				'cate' => 'THÂN THIỆN NGƯỜI DÙNG',
				'title' => 'Dễ sử dụng & lắp đặt linh hoạt',
				'desc' => 'Hỗ trợ linh hoạt cả 2 khổ giấy nhiệt phổ biến 2 inch và 3 inch với thao tác mở nắp thả cuộn đơn giản. Máy có thể đặt gọn trên quầy thu ngân hoặc treo tường (tùy chọn) phù hợp với mọi bố trí cửa hàng.',
				'image' => 'products/a400/etc-a400-pos-printer-key-item02.jpg',
				'even' => true,
			),
		),
	),
	'options' => array(
		'cate' => 'KẾT NỐI',
		'title' => 'Kết nối đa dạng & tương thích rộng rãi',
		'desc' => 'A400 dễ dàng tích hợp vào nhiều hệ thống POS chạy Windows, Linux, Android và iOS. Ngoài bộ 3 cổng USB, Serial, Ethernet tiêu chuẩn, máy hỗ trợ mở rộng kết nối không dây Bluetooth 5.2 và Wi-Fi 2.4GHz.',
		'bg' => 'products/a400/bg-fea-options-a400-pos-printer-ETC.jpg',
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
		'desc' => 'Sở hữu thiết kế hiện đại, gọn đẹp, máy in A400 cho phép đặt trực tiếp trên bàn quầy hoặc gắn tường (tùy chọn giá treo), giúp không gian thu ngân luôn ngăn nắp và chuyên nghiệp.',
		'items' => array(
			array(
				'image' => 'products/a400/etc-a400-printer-applications01.jpg',
				'label' => 'Đặt quầy (Counter Top)',
			),
			array(
				'image' => 'products/a400/etc-a400-printer-applications02.jpg',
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
					'val' => '400mm/s',
				),
				array(
					'key' => 'Độ phân giải in',
					'val' => '203 dpi (8dots/mm)',
				),
				array(
					'key' => 'Khổ in',
					'val' => '- 3inch :79.5 +/- 0.5mm(3.13 +/- 0.02inch)
- 2inch: 57.5 +/- 0.5mm(2.26 +/- 0.02inch)
(Tùy chọn) 50 +/- 0.5mm(1.96 +/- 0.02inch)',
				),
			),
		),
		array(
			'group' => 'Phông chữ & Mã vạch (Print Font)',
			'rows' => array(
				array(
					'key' => 'Kích thước ký tự',
					'val' => 'Font A 12 x 24 dots, Font B 9 x 24 dots, Font C 9 x 17 dots',
				),
				array(
					'key' => 'Số ký tự mỗi dòng',
					'val' => 'Font A 48, Font B 64, Font C 64',
				),
				array(
					'key' => 'Bộ ký tự hỗ trợ',
					'val' => 'Alphanumeric: 95
Extended Graphics: 128 x 37 Page
International: 32
Unicode : UTF-8',
				),
				array(
					'key' => 'Loại mã vạch hỗ trợ',
					'val' => '1D : CODABAR, CODE39, CODE93, CODE128, EAN-8, EAN-13, ITF, UPC-A, UPC-E
2D : PDF417, QR Code',
				),
				array(
					'key' => 'Đồ họa & Logo',
					'val' => 'Supporting User-Defined Fonts, Graphics, Logos',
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
					'key' => 'Cơ chế nạp giấy',
					'val' => 'Nạp giấy ma sát (Ma sát (Friction) Feed)',
				),
				array(
					'key' => 'Kiểu lắp giấy',
					'val' => 'Thả cuộn tiện lợi (Drop-in)',
				),
				array(
					'key' => 'Khổ giấy hỗ trợ',
					'val' => '50mm, 58mm, 80mm',
				),
				array(
					'key' => 'Đường kính cuộn giấy',
					'val' => 'Max. 83mm',
				),
				array(
					'key' => 'Độ dày giấy',
					'val' => '70μm',
				),
				array(
					'key' => 'Dao cắt tự động',
					'val' => 'Cắt một phần (Partial cut)',
				),
				array(
					'key' => 'Vách ngăn khổ giấy',
					'val' => '2 inch (58mm) (Tùy chọn)',
				),
			),
		),
		array(
			'group' => 'Độ bền & Tuổi thọ (Reliability)',
			'rows' => array(
				array(
					'key' => 'Tuổi thọ đầu in (TPH)',
					'val' => '150km',
				),
				array(
					'key' => 'Dao cắt tự động',
					'val' => '1,5 triệu lần cắt',
				),
			),
		),
		array(
			'group' => 'Thông số chung (General)',
			'rows' => array(
				array(
					'key' => 'Cổng kết nối',
					'val' => '1 x Serial, 1 x USB 2.0, 1 x Ethernet (10/100M)',
				),
				array(
					'key' => 'Hỗ trợ hệ điều hành di động',
					'val' => 'Android, iOS (SDK)',
				),
				array(
					'key' => 'Bộ đệm nhận dữ liệu',
					'val' => '2MByte',
				),
				array(
					'key' => 'Trình điều khiển (Driver)',
					'val' => 'Windows Driver, OPOS Driver, Linux CUPS Driver, Virtual COM USB Driver, Utility Program',
				),
				array(
					'key' => 'Phần mềm tiện ích',
					'val' => 'NV',
				),
				array(
					'key' => 'Cảm biến tích hợp',
					'val' => 'Hết giấy, Mở nắp,Gần hết giấy',
				),
				array(
					'key' => 'Cổng két đựng tiền',
					'val' => '1 Port',
				),
				array(
					'key' => 'Nguồn điện',
					'val' => 'Adapter 24V, 2.5A (3Pin DIN Plug)',
				),
				array(
					'key' => 'Nhiệt độ & Độ ẩm',
					'val' => 'Hoạt động: 0 ~ 45ºC, 10 ~ 80% RH
Bảo quản: -20 ~ 60ºC, 10 ~ 90% RH',
				),
				array(
					'key' => 'Tiêu chuẩn an toàn',
					'val' => 'CB, PSE, TELEC, FCC, CE, ENERGY STAR',
				),
				array(
					'key' => 'Kích thước (R x C x S)',
					'val' => '127 x 133 x 129 (mm), 5 x 5.24 x 5.08 (in)',
				),
				array(
					'key' => 'Kích thước đóng gói',
					'val' => '267 x 186 x 187 (mm), 10.51 x 7.32 x 7.36 (in)',
				),
				array(
					'key' => 'Trọng lượng',
					'val' => 'Prime Model : 752g, 1.65 lbs
Standard Model : 746g, 1.64 lbs',
				),
				array(
					'key' => 'Màu sắc',
					'val' => 'Xám đậm (Dark Grey), Trắng',
				),
				array(
					'key' => 'Tùy chọn mở rộng',
					'val' => 'Wi-Fi : IEEE 802.11 b/g/n(2.4GHz only) support Wi-Fi optional customization
Bluetooth : V5.2 support Wi-Fi optional customization',
				),
				array(
					'key' => 'Giá treo tường VESA',
					'val' => 'Tùy chọn',
				),
			),
		),
	),
);
