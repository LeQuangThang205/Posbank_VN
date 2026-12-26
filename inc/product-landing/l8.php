<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho L8.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'l8',
	'css_class' => 'l8-pos-printer',
	'model' => 'L8',
	'cat_label' => 'MÁY IN TEM KHÔNG GIẤY ĐẾ',
	'cat_icon' => 'assets/image/ico/ico-hardware-list12.png',
	'datasheet_url' => '',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật L8 Linerless (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho máy in tem nhãn không giấy đế L8.',
	'datasheet_date' => '01/03/2026',
	'hero' => array(
		'title' => 'MÁY IN TEM KHÔNG ĐẾ L8',
		'desc' => 'L8 là giải pháp in tem nhãn không giấy đế (Linerless) thế hệ mới, kết hợp hoàn hảo giữa vận hành bền vững và hiệu suất vượt trội. Việc loại bỏ hoàn toàn lớp giấy đế giúp giảm rác thải hướng tới tiêu chuẩn ESG, tăng dung lượng tem mỗi cuộn, kết hợp tính năng cắt thông minh theo đúng chiều dài nội dung giúp tiết kiệm tối đa vật tư cho chuỗi F&B và bán lẻ.',
		'bg' => 'products/l8/bg-fea-intro-L8.jpg',
	),
	'versatile' => array(
		'slogan' => 'KHÔNG GIẤY ĐẾ · CẮT THÔNG MINH · VẬN HÀNH BỀN VỮNG',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-a8-pos-printer-list03.png',
				'label' => 'Hỗ trợ đa dạng khổ giấy<br>tem không giấy đế',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list73.png',
				'label' => 'Thiết kế khối vuông gọn gàng<br>tiết kiệm diện tích quầy',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list20.png',
				'label' => 'Đầy đủ cảm biến thông minh<br>(Hết giấy, Gần hết, Đã nạp, Vạch đen)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list48.png',
				'label' => 'Độ phân giải sắc nét<br>lên tới 203 dpi',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list34.png',
				'label' => 'Thay cuộn giấy thả tay<br>Drop-in tiện lợi',
			),
			array(
				'icon' => 'assets/image/ico/versatile_icons_L8.png',
				'label' => 'Lắp đặt linh hoạt<br>đặt ngang hoặc đặt đứng',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list32.png',
				'label' => 'Hỗ trợ còi báo đơn<br>bên ngoài (Buzzer)',
			),
		),
	),
	'display' => array(
		'title' => 'HIỆU NĂNG IN',
		'headline' => 'In tem nhãn không đế tốc độ cao 170 mm/giây',
		'desc' => 'L8 đạt tốc độ in lên tới 170 mm/giây ngay cả trong giờ cao điểm cùng độ phân giải 203 dpi rõ nét, dễ đọc. Thiết kế không giấy đế loại bỏ hoàn toàn rác giấy lót tại quầy pha chế/bếp, giảm tần suất thay cuộn và tăng năng suất phục vụ.',
		'bg' => 'products/l8/bg-fea-display-L8_1.jpg',
		'metrics' => array(),
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'THÂN THIỆN MÔI TRƯỜNG & TỐI ƯU NĂNG SUẤT',
		'items' => array(
			array(
				'cate' => 'GIẢM RÁC THẢI',
				'title' => 'Loại bỏ hoàn toàn rác giấy đế',
				'desc' => 'Công nghệ in Linerless loại bỏ lớp giấy đế truyền thống, giúp quầy làm việc luôn sạch sẽ, giảm khối lượng rác thải nhựa/giấy và hỗ trợ mục tiêu phát triển bền vững (ESG) của doanh nghiệp.',
				'image' => 'products/l8/bg-fea-key01_L8.jpg',
				'even' => false,
			),
			array(
				'cate' => 'TỐI ƯU HIỆU SUẤT',
				'title' => 'Tăng tốc quy trình dán tem giờ cao điểm',
				'desc' => 'Với tốc độ in nhanh 170 mm/giây, chức năng cắt thông minh đúng độ dài nội dung và không cần bóc bỏ giấy đế, L8 rút ngắn thao tác dán ly/hộp giao hàng và hạn chế thời gian dừng thay giấy.',
				'image' => 'products/l8/bg-fea-key02_L8.jpg',
				'even' => true,
			),
		),
	),
	'options' => array(
		'cate' => 'KẾT NỐI',
		'title' => 'Tích hợp liền mạch & kết nối ổn định',
		'desc' => 'L8 tương thích rộng rãi với Windows, Linux, Mac, OPOS và JPOS. Trang bị đầy đủ cổng USB, Ethernet cùng tùy chọn Bluetooth 5.2 Dual Mode và Wi-Fi 2.4GHz đáp ứng linh hoạt mọi mô hình lắp đặt.',
		'bg' => 'products/l8/bg-fea-connectivity-L8.jpg',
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
			array(
				'value' => 'Wi-Fi 2.4GHz',
				'key' => '',
			),
			array(
				'value' => 'Bluetooth 5.2',
				'key' => '',
			),
		),
	),
	'applications' => array(
		'title' => 'Ứng dụng lắp đặt',
		'desc' => 'Hỗ trợ cả tư thế lắp ngang và lắp đứng (ra giấy mặt trên hoặc mặt trước), L8 dễ dàng thích nghi với mọi quầy pha chế trà sữa, cà phê, bếp nhà hàng và bàn đóng gói giao hàng.',
		'items' => array(
			array(
				'image' => 'products/l8/bg-fea-application-L801.jpg',
				'label' => 'Đặt quầy (Counter Top)',
			),
			array(
				'image' => 'products/l8/bg-fea-application-L802.jpg',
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
					'val' => 'In nhiệt trực tiếp không giấy đế (Direct Thermal Linerless)',
				),
				array(
					'key' => 'Tốc độ in',
					'val' => 'Tối đa 170 mm/s',
				),
				array(
					'key' => 'Độ phân giải in',
					'val' => '203 dpi (8 dots/mm)',
				),
				array(
					'key' => 'Chế độ cắt',
					'val' => 'Cắt thông minh theo chiều dài nhãn (Smart Cutting)',
				),
			),
		),
		array(
			'group' => 'Giấy in & Vật tư (Media)',
			'rows' => array(
				array(
					'key' => 'Loại',
					'val' => 'Giấy tem nhãn nhiệt không giấy đế (Linerless)',
				),
				array(
					'key' => 'Kiểu lắp giấy',
					'val' => 'Thả cuộn tiện lợi (Drop-in)',
				),
				array(
					'key' => 'Cảm biến tích hợp',
					'val' => 'Hết giấy, Gần hết giấy, Đã nạp giấy, Vạch đen (Black Mark)',
				),
			),
		),
		array(
			'group' => 'Cổng kết nối (Interface)',
			'rows' => array(
				array(
					'key' => 'Kết nối có dây',
					'val' => 'USB, Ethernet (LAN)',
				),
				array(
					'key' => 'Kết nối không dây',
					'val' => 'Bluetooth 5.2 Dual Mode, Wi-Fi 2.4GHz',
				),
			),
		),
		array(
			'group' => 'Trình điều khiển & Tương thích',
			'rows' => array(
				array(
					'key' => 'Hệ điều hành & Driver',
					'val' => 'Windows, Linux, Mac, OPOS, JPOS',
				),
			),
		),
		array(
			'group' => 'Thông số chung (General)',
			'rows' => array(
				array(
					'key' => 'Tư thế lắp đặt',
					'val' => 'Linh hoạt đặt ngang, đặt đứng hoặc treo tường',
				),
				array(
					'key' => 'Tùy chọn mở rộng',
					'val' => 'Còi báo đơn hàng bên ngoài (External Buzzer), Bộ giá treo tường',
				),
			),
		),
	),
);
