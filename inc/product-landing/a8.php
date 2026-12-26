<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho A8.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'a8',
	'css_class' => 'a8-pos-printer',
	'model' => 'A8',
	'cat_label' => 'MÁY IN HÓA ĐƠN',
	'cat_icon' => 'assets/image/ico/ico-hardware-list12.png',
	'datasheet_url' => '',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật A8 (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho máy in hóa đơn khối vuông nhỏ gọn A8.',
	'datasheet_date' => '01/03/2026',
	'hero' => array(
		'title' => 'MÁY IN HÓA ĐƠN A8',
		'desc' => 'A8 là dòng máy in hóa đơn thiết kế khối vuông siêu gọn của POSBANK, phát huy tối đa ưu thế tại các quầy thu ngân có không gian hạn chế. Cơ cấu linh hoạt cho phép chuyển đổi hướng ra giấy mặt trên hoặc mặt trước, đồng thời tương thích hoàn hảo với thiết bị di động Android và iOS.',
		'bg' => 'products/a8/bg-fea-intro-a8-pos-printer.jpg',
	),
	'versatile' => array(
		'slogan' => 'NHỎ GỌN · TIN CẬY · BỀN BỈ',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-list20.png',
				'label' => 'Máy in nhiệt trực tiếp 3"<br>chống kẹt giấy tối ưu',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list73.png',
				'label' => 'Thiết kế khối vuông siêu gọn<br>130 × 129 × 130 mm',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-a8-pos-printer-list03.png',
				'label' => 'Ra giấy mặt trên hoặc<br>mặt trước cực linh hoạt',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list75.png',
				'label' => 'Tốc độ in nhanh<br>lên tới 250 mm/giây',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list48.png',
				'label' => 'Độ phân giải sắc nét<br>203 dpi (8 dots/mm)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-a8-pos-printer-list06.png',
				'label' => 'Serial + USB + Ethernet<br>(Tùy chọn Wi-Fi + Bluetooth)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list53.png',
				'label' => 'Kết nối không dây tùy chọn<br>cho thiết bị di động',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-a8-pos-printer-list08.png',
				'label' => 'Thân thiện mPOS, tương thích<br>Android và iOS',
			),
		),
	),
	'display' => array(
		'title' => 'HIỆU NĂNG IN',
		'headline' => 'Tốc độ in 250 mm/giây trong thân máy siêu gọn',
		'desc' => 'Đạt tốc độ in 250 mm/giây cùng độ phân giải 203 dpi sắc nét, A8 giúp tăng tốc quy trình thanh toán tại các điểm bán đông khách trong ngành bán lẻ và F&B mà vẫn chiếm diện tích tối thiểu trên quầy.',
		'bg' => 'products/a8/bg-fea-display-a8-pos-printer.jpg',
		'metrics' => array(),
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'THIẾT KẾ KHỐI VUÔNG HIỆN ĐẠI',
		'items' => array(
			array(
				'cate' => 'ĐỘ TIN CẬY',
				'title' => 'Độ bền cao cho cường độ in lớn',
				'desc' => 'Với MCBF đạt 60 triệu dòng, tuổi thọ đầu in 150 km và dao cắt tự động 1,5 triệu lần cắt, A8 đảm bảo hiệu suất vận hành ổn định, hạn chế tối đa gián đoạn tại quầy thu ngân.',
				'image' => 'products/a8/etc-a8-pos-printer-key-item01.jpg',
				'even' => false,
			),
			array(
				'cate' => 'LINH HOẠT',
				'title' => 'Bố trí linh hoạt mọi vị trí quầy',
				'desc' => 'Hỗ trợ cuộn giấy 80 mm (và 58 mm với vách ngăn) cùng thiết kế ra giấy mặt trên hoặc mặt trước, cho phép đặt trên mặt quầy, dưới gầm quầy hoặc treo tường tiện lợi.',
				'image' => 'products/a8/etc-a8-pos-printer-key-item02.jpg',
				'even' => true,
			),
		),
	),
	'options' => array(
		'cate' => 'KẾT NỐI',
		'title' => 'Tương thích rộng rãi & đa kết nối',
		'desc' => 'A8 hỗ trợ đầy đủ USB, Serial, Ethernet cùng tùy chọn mô-đun Wi-Fi và Bluetooth giúp kết nối liền mạch với cả hệ thống POS cố định lẫn máy tính bảng mPOS chạy Android, iOS.',
		'bg' => 'products/a8/bg-fea-options-a8-pos-printer.jpg',
		'cards' => array(
			array(
				'value' => 'Windows / OPOS / Linux',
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
		'desc' => 'Kiểu dáng khối vuông hiện đại kết hợp tùy chọn ra giấy mặt trên / mặt trước cho phép bố trí A8 gọn gàng trên quầy, dưới gầm quầy hoặc gắn tường tùy theo không gian cửa hàng.',
		'items' => array(
			array(
				'image' => 'products/a8/etc-a8-printer-applications01.jpg',
				'label' => 'Đặt quầy (Counter Top)',
			),
			array(
				'image' => 'products/a8/etc-a8-printer-applications02.jpg',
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
					'val' => '250mm/s',
				),
				array(
					'key' => 'Độ phân giải in',
					'val' => '203 dpi (8dots/mm)',
				),
				array(
					'key' => 'Khổ in',
					'val' => '72mm',
				),
			),
		),
		array(
			'group' => 'Phông chữ & Mã vạch (Print Font)',
			'rows' => array(
				array(
					'key' => 'Kích thước ký tự',
					'val' => 'Font A 13 x 26 dots, Font B 10 x 20 dots, Extra Font A 12 x 24',
				),
				array(
					'key' => 'Số ký tự mỗi dòng',
					'val' => 'Font A 42, Font B 56, Extra Font A 48',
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
					'val' => '1D : Coda Bar, Code39, Code93, Code128, EAN-8, EAN-13, ITF, UPC-A, UPC-E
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
					'val' => '58mm, 80mm',
				),
				array(
					'key' => 'Đường kính cuộn giấy',
					'val' => 'Max. 83mm',
				),
				array(
					'key' => 'Độ dày giấy',
					'val' => '70um',
				),
				array(
					'key' => 'Dao cắt tự động',
					'val' => 'Tùy chọn cắt rời hoàn toàn hoặc cắt một phần',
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
					'key' => 'Độ tin cậy (MCBF)',
					'val' => '60 triệu dòng',
				),
				array(
					'key' => 'Tuổi thọ đầu in (TPH)',
					'val' => '150 km',
				),
				array(
					'key' => 'Dao cắt tự động',
					'val' => '1.5 triệu lần cắt',
				),
			),
		),
		array(
			'group' => 'Thông số chung (General)',
			'rows' => array(
				array(
					'key' => 'Cổng kết nối',
					'val' => 'Prime Model : Serial x 1 , USB 2.0 x 1 , Ethernet x 1 (10/100M)
Standard Model: Serial x 2 (DB9, RJ45) , USB 2.0 x 1',
				),
				array(
					'key' => 'Hỗ trợ hệ điều hành di động',
					'val' => 'Android, iOS (SDK)',
				),
				array(
					'key' => 'Bộ đệm nhận dữ liệu',
					'val' => '4kb',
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
					'val' => 'Hết giấy, Mở nắp',
				),
				array(
					'key' => 'Cổng két đựng tiền',
					'val' => '1 Port',
				),
				array(
					'key' => 'Nguồn điện',
					'val' => 'Adapter 24V, 2A (3Pin DIN Plug)',
				),
				array(
					'key' => 'Nhiệt độ & Độ ẩm',
					'val' => 'Hoạt động: 0 ~ 45ºC, 10 ~ 80% RH
Bảo quản: -20 ~ 60ºC, 10 ~ 90% RH',
				),
				array(
					'key' => 'Tiêu chuẩn an toàn',
					'val' => 'CE, FCC, KC',
				),
				array(
					'key' => 'Kích thước (R x S x C)',
					'val' => '130 x 129 x 130.2 (mm) , 5.1 x 5.07 x 5.1 (in)',
				),
				array(
					'key' => 'Kích thước đóng gói',
					'val' => '242 x 162 x 195 (mm) , 9.5 x 6.37 x 7.67 (in)',
				),
				array(
					'key' => 'Trọng lượng',
					'val' => 'Weight
Prime Model : 752g, 1.65 lbs
Standard Model : 746g, 1.64 lbs
Packing Weight
2.000g, 4.40l bs',
				),
				array(
					'key' => 'Màu sắc',
					'val' => 'Xám đậm (Dark Grey), Trắng',
				),
				array(
					'key' => 'Tùy chọn mở rộng',
					'val' => 'WIFI + BT Combo / Serial Cable',
				),
				array(
					'key' => 'Giá treo tường VESA',
					'val' => 'Tùy chọn',
				),
				array(
					'key' => 'Phụ kiện trong hộp',
					'val' => 'A8, Power Supply (Adapter, Power Cord), Paper Roll (30¨ª), Installation Guide,
USB Cable, Serial Cable (Tùy chọn)',
				),
			),
		),
	),
);
