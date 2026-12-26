<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho A6E.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'a6e',
	'css_class' => 'a6e-pos-printer',
	'model' => 'A6E',
	'cat_label' => 'MÁY IN HÓA ĐƠN',
	'cat_icon' => 'assets/image/ico/ico-hardware-list12.png',
	'datasheet_url' => '',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật A6E (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho máy in hóa đơn nhiệt A6E.',
	'datasheet_date' => '01/03/2026',
	'hero' => array(
		'title' => 'MÁY IN HÓA ĐƠN A6E',
		'desc' => 'A6E là mẫu máy in hóa đơn POS thiết kế thanh lịch, nhỏ gọn của POSBANK, giúp quầy thu ngân thêm gọn đẹp và tinh tế. Hỗ trợ 2 khổ giấy 2 inch & 3 inch, tốc độ in nhanh 220 mm/giây ở độ phân giải 203 dpi, tích hợp dao cắt tự động và 3 kiểu chuông báo giai điệu tiện lợi.',
		'bg' => 'products/a6e/bg-fea-intro-a6s-pos-printer.jpg',
	),
	'versatile' => array(
		'slogan' => 'GỌN GÀNG · ĐƠN GIẢN · THANH LỊCH',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-a8-pos-printer-list03.png',
				'label' => 'In nhiệt trực tiếp 2" & 3"<br>tích hợp dao cắt tự động',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list73.png',
				'label' => 'Thiết kế nhỏ gọn tiết kiệm<br>diện tích mặt quầy',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list20.png',
				'label' => 'Đa cảm biến thông minh<br>(Hết giấy, Mở nắp, Vạch đen)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list75.png',
				'label' => 'Tốc độ in nhanh<br>220 mm/giây',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list48.png',
				'label' => 'Độ phân giải sắc nét<br>lên tới 203 dpi',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list34.png',
				'label' => 'Thay giấy thả cuộn<br>Drop-in tiện lợi',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list32.png',
				'label' => 'Tích hợp 3 kiểu chuông<br>nhạc báo đơn hàng',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list36.png',
				'label' => 'Đủ 3 cổng tiêu chuẩn<br>USB + Serial + Ethernet',
			),
		),
	),
	'display' => array(
		'title' => 'HIỆU NĂNG IN',
		'headline' => 'Tốc độ in nhanh 220 mm/giây sắc nét',
		'desc' => 'A6E đạt tốc độ in 220 mm/giây giúp phục vụ khách hàng nhanh chóng trong các cửa hàng bán lẻ và nhà hàng đông khách. Độ phân giải 203 dpi đảm bảo ký tự, mã vạch và logo hiển thị sắc nét trên từng tờ hóa đơn.',
		'bg' => 'products/a6e/bg-fea-display-a6s-pos-printer.jpg',
		'metrics' => array(),
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'TỐI ƯU CHI PHÍ & TIỆN DỤNG',
		'items' => array(
			array(
				'cate' => 'ĐỘ TIN CẬY',
				'title' => 'Vận hành bền bỉ lâu dài',
				'desc' => 'Với tuổi thọ MCBF 80.000 giờ, đầu in nhiệt bền bỉ 100 km và dao cắt tự động 1,5 triệu lần cắt, A6E đáp ứng ổn định nhu cầu in hóa đơn liên tục mỗi ngày.',
				'image' => 'products/a6e/etc-a6s-pos-printer-key-item01.jpg',
				'even' => false,
			),
			array(
				'cate' => 'LINH HOẠT',
				'title' => 'Thân thiện & dễ dàng tùy chỉnh',
				'desc' => 'Cho phép chuyển đổi linh hoạt giữa cuộn giấy 58 mm (2 inch) và 80 mm (3 inch) bằng vách ngăn đi kèm, đồng thời hỗ trợ cả kiểu đặt quầy lẫn treo tường gọn gàng.',
				'image' => 'products/a6e/etc-a6s-pos-printer-key-item02.jpg',
				'even' => true,
			),
		),
	),
	'options' => array(
		'cate' => 'KẾT NỐI',
		'title' => 'Kết nối đa dạng & dễ tích hợp',
		'desc' => 'A6E tích hợp sẵn 3 chuẩn giao tiếp USB 2.0, Serial (DB9) và Ethernet (10/100M), cung cấp đầy đủ trình điều khiển cho Windows, OPOS, JPOS, Linux CUPS, Mac và Android.',
		'bg' => 'products/a6e/bg-fea-options-a6s-pos-printer.jpg',
		'cards' => array(
			array(
				'value' => 'Windows / Linux / Mac',
				'key' => '',
			),
			array(
				'value' => 'USB',
				'key' => '',
			),
			array(
				'value' => 'Ethernet',
				'key' => '',
			),
		),
	),
	'applications' => array(
		'title' => 'Ứng dụng lắp đặt',
		'desc' => 'A6E có thể đặt gọn trên mặt quầy hoặc treo tường linh hoạt theo bố trí cửa hàng, mang đến trải nghiệm vận hành tin cậy với đầy đủ tính năng của một máy in POS tiêu chuẩn.',
		'items' => array(
			array(
				'image' => 'products/a6e/etc-a6s-printer-applications01.jpg',
				'label' => 'Đặt quầy (Counter Top)',
			),
			array(
				'image' => 'products/a6e/etc-a6s-printer-applications02.jpg',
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
					'val' => '220 mm/s',
				),
				array(
					'key' => 'Độ phân giải in',
					'val' => '203 dpi (8dots/mm)',
				),
				array(
					'key' => 'Khổ in',
					'val' => '72mm / 48mm',
				),
			),
		),
		array(
			'group' => 'Phông chữ & Mã vạch (Print Font)',
			'rows' => array(
				array(
					'key' => 'Kích thước ký tự',
					'val' => 'Font A 12 x 24 dots, Font B 9 x 17 dots',
				),
				array(
					'key' => 'Số ký tự mỗi dòng',
					'val' => 'Font A 48, Font B 64',
				),
				array(
					'key' => 'Bộ ký tự hỗ trợ',
					'val' => 'Alphanumeric : 95,
Extended Graphics : 128 x 18 Page
International : 16',
				),
				array(
					'key' => 'Loại mã vạch hỗ trợ',
					'val' => '1D : UPC-A, UPC-E, EAN8, EAN13, CODE39, ITF, CODEBAR, CODE193, CODE128
2D : QR Code, PDF417',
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
					'val' => 'Ma sát (Friction)',
				),
				array(
					'key' => 'Kiểu lắp giấy',
					'val' => 'Thả cuộn tiện lợi (Drop-in)',
				),
				array(
					'key' => 'Khổ giấy hỗ trợ',
					'val' => '80mm / 58mm',
				),
				array(
					'key' => 'Đường kính cuộn giấy',
					'val' => 'Max. 80mm',
				),
				array(
					'key' => 'Độ dày giấy',
					'val' => '0.06 ~ 0.08mm',
				),
				array(
					'key' => 'Dao cắt tự động',
					'val' => 'Cắt một phần (Partial cut)',
				),
				array(
					'key' => 'Vách ngăn khổ giấy',
					'val' => '2 inch (58mm)',
				),
			),
		),
		array(
			'group' => 'Độ bền & Tuổi thọ (Reliability)',
			'rows' => array(
				array(
					'key' => 'Độ tin cậy (MCBF)',
					'val' => '80,000H',
				),
				array(
					'key' => 'Tuổi thọ đầu in (TPH)',
					'val' => '100km',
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
					'val' => '1 x USB 2.0, 1 x Serial(DB9), 1 x Ethernet(10/100M)',
				),
				array(
					'key' => 'Hỗ trợ hệ điều hành di động',
					'val' => 'Android',
				),
				array(
					'key' => 'Trình điều khiển (Driver)',
					'val' => 'Windows / OPOS / JPOS / Linux Cups / Mac/ Virtual COM USB Driver',
				),
				array(
					'key' => 'Phần mềm tiện ích',
					'val' => 'Configuration Utility (Config, Interface, NV, Blackmark)',
				),
				array(
					'key' => 'Cảm biến tích hợp',
					'val' => 'Hết giấy, Mở nắp, Đen Mark',
				),
				array(
					'key' => 'Nguồn điện',
					'val' => 'Adapter 24V, 2.5A (3Pin DIN Plug)',
				),
				array(
					'key' => 'Nhiệt độ & Độ ẩm',
					'val' => 'Hoạt động: 0 ~ 45ºC, 10 ~ 80% RH
Bảo quản: -10 ~ 60ºC, 10 ~ 90% RH',
				),
				array(
					'key' => 'Tiêu chuẩn an toàn',
					'val' => 'Theo cấu hình dự án',
				),
				array(
					'key' => 'Kích thước (R x S x C)',
					'val' => '130 x 131 x 173 (mm), 5.12 x 5.16 x 6.81 (in)',
				),
				array(
					'key' => 'Kích thước đóng gói',
					'val' => '291 x 178 x 170 (mm), 11.46 x 7.01 x 6.69 (in)',
				),
				array(
					'key' => 'Trọng lượng',
					'val' => '938g, 2.07 lbs',
				),
				array(
					'key' => 'Màu sắc',
					'val' => '1,816g, 4.00 lbs',
				),
			),
		),
	),
);
