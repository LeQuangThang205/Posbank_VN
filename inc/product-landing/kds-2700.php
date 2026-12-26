<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho KDS 2700.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'kds-2700',
	'css_class' => 'kds-2700',
	'model' => 'KDS 2700',
	'cat_label' => 'KDS',
	'cat_icon' => 'assets/image/ico/ico-hardware-list03.png',
	'datasheet_url' => 'https://file.spqms.co.kr/download/down.html?4027_147992',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật KDS 2700 (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho dòng thiết bị KDS 2700.',
	'datasheet_date' => '2026',
	'hero' => array(
		'title' => 'KDS 2700',
		'desc' => 'Màn hình hiển thị bếp KDS tăng cường độ bền vượt trội nhờ thiết kế chống bụi nước chuẩn IP54 và lớp phủ bảo vệ bo mạch (Conformal Coating). Tích hợp Wi-Fi ăng-ten rời mở rộng vùng phủ sóng, kính chống chói (AG) giảm mỏi mắt, chống bám vân tay (AF), hỗ trợ bàn phím bếp Bump Bar tiện lợi và mở rộng linh hoạt thành Kiosk.',
		'bg' => 'products/kds/bg-fea-intro-kds-2700.jpg',
	),
	'versatile' => array(
		'slogan' => 'CHỐNG NƯỚC, CHỐNG BỤI & ĐỘ BỀN VƯỢT TRỘI',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-list01.png',
				'label' => 'Màn hình bếp 27"<br>Full HD sắc nét',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list03.png',
				'label' => 'Tùy chọn vi xử lý<br>Windows / Android',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list04.png',
				'label' => 'Màn hình cảm ứng PCAP<br>sáng rõ & sắc nét',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list85.png',
				'label' => 'Phủ bảo vệ bo mạch<br>& chống bụi nước IP54',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list90.png',
				'label' => 'Chống chói (AG) &<br>chống bám vân tay (AF)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list87.png',
				'label' => 'Ăng-ten Wi-Fi rời<br>tăng tầm phủ sóng',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list91.png',
				'label' => 'Cấp nguồn qua cáp mạng<br>PoE (1 dây duy nhất)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list92.png',
				'label' => 'Tích hợp linh hoạt<br>vào hệ thống Kiosk',
			),
		),
	),
	'display' => array(
		'title' => 'MÀN HÌNH HIỂN THỊ',
		'sub_1' => 'Màn hình 27” Full HD sáng rõ',
		'sub_2' => 'Phản hồi cảm ứng chính xác & tinh tế',
		'desc' => 'Màn hình lớn 27 inch đèn nền LED sáng rõ giúp đầu bếp quan sát đơn món chính xác từ xa trong mọi điều kiện ánh sáng khu bếp, kết hợp cảm ứng điện dung PCAP phản hồi nhạy mượt.',
		'bg' => 'products/kds/bg-fea-display-kds-2700.jpg',
		'metrics' => array(
			array(
				'value' => '27"',
				'key' => 'TFT LCD / PCAP Touch',
			),
			array(
				'value' => '300',
				'key' => 'Độ sáng (cd/m²), đèn nền LED',
			),
			array(
				'value' => '1920 x 1080',
				'key' => 'Độ phân giải Full HD',
			),
		),
	),
	'processor' => array(
		'title' => 'BỘ VI XỬ LÝ',
		'headline' => 'Hiệu năng vượt trội với vi xử lý mới nhất<br>cho cả Windows và Android',
		'desc' => 'Vi xử lý Intel thế hệ 12 (N97/N95) cải thiện tới 20% hiệu năng so với thế hệ trước (theo PCMARK 10), cùng tùy chọn vi xử lý RK3399 chuyên dụng cho Android — giúp doanh nghiệp linh hoạt chọn cấu hình xử lý đơn bếp nhanh và ổn định.',
		'bg' => 'assets/image/bg/bg-fea-performance-cpu4.jpg',
		'cpus' => array(
			array(
				'icon' => 'assets/image/etc/etc-performence-n97.png',
				'label' => 'Intel® N95
Intel® N97',
			),
			array(
				'icon' => 'assets/image/etc/etc-performence-cortex-a72.png',
				'label' => 'Arm Cortex-A72',
			),
			array(
				'icon' => 'assets/image/etc/etc-performence-cortex-a53.png',
				'label' => 'Arm Cortex-A53',
			),
		),
		'proc_rows' => array(
			array(
				'name' => 'KDS AN-2700',
				'lines' => array(
					'Intel® Processor N97 6M Cache, tối đa 3.60 GHz',
					'Intel® Processor N95 6M Cache, tối đa 3.60 GHz',
				),
			),
			array(
				'name' => 'KDS Q1-2700',
				'lines' => array(
					'QCS6490',
					'Kryo670',
					'1 x Gold @ 2.7GHz, 3 x Gold @ 2.4GHz, 4 x Silver @ 1.95GHz',
				),
			),
			array(
				'name' => 'KDS A4-2700',
				'lines' => array(
					'RK3576',
					'Quad Cortex-A72 @ 2.2 GHz',
					'Quad Cortex-A53 @ 2.0 GHz',
				),
			),
			array(
				'name' => 'KDS A2-2700',
				'lines' => array(
					'RK3399',
					'Dual-core Cortex-A72 tối đa 1.8GHz',
					'Quad-core Cortex-A53 tối đa 1.4GHz',
				),
			),
		),
		'summary_lines' => array(
			'KDS AN-2700: Intel® Processor N97 6M Cache, tối đa 3.60 GHz / Intel® Processor N95 6M Cache, tối đa 3.60 GHz',
			'KDS Q1-2700: QCS6490 / Kryo670 / 1 x Gold @ 2.7GHz, 3 x Gold @ 2.4GHz, 4 x Silver @ 1.95GHz',
			'KDS A4-2700: RK3576 / Quad Cortex-A72 @ 2.2 GHz / Quad Cortex-A53 @ 2.0 GHz',
			'KDS A2-2700: RK3399 / Dual-core Cortex-A72 tối đa 1.8GHz / Quad-core Cortex-A53 tối đa 1.4GHz',
		),
	),
	'design' => array(
		'title' => 'THIẾT KẾ',
		'headline' => 'Cấu trúc tối ưu chuyên biệt<br>cho môi trường khu bếp',
		'desc' => 'Thiết kế tinh gọn, chắc chắn giúp tối ưu không gian và hòa hợp tự nhiên trong khu bếp. Dễ dàng lắp đặt cùng độ bền cao đáp ứng hoàn hảo từ nhà hàng cao cấp (Fine Dining) đến chuỗi phục vụ nhanh (QSR).',
		'image' => 'products/kds/etc-fea-design-kds-2700.jpg',
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'KẾT NỐI BỀN BỈ & VẬN HÀNH LIỀN MẠCH',
		'items' => array(
			array(
				'title' => 'Phủ bảo vệ bo mạch Conformal Coating<br>tăng độ tin cậy & tuổi thọ thiết bị',
				'desc' => 'Lớp phủ bảo vệ bo mạch (Conformal Coating) che chắn linh kiện điện tử khỏi hơi ẩm, bụi mịn, dầu mỡ và hóa chất trong bếp, giảm thiểu hư hại do ăn mòn, kéo dài tuổi thọ và tối ưu chi phí bảo trì.',
				'image' => 'products/kds/etc-fea-kds-2700-key-item01.jpg',
				'even' => false,
			),
			array(
				'title' => 'Chống bụi và chống nước chuẩn IP54',
				'desc' => 'Tiêu chuẩn IP54 ngăn bụi bẩn xâm nhập và chống nước bắn hiệu quả, đảm bảo thiết bị vận hành ổn định, tin cậy trong môi trường bếp nóng ẩm.',
				'image' => 'products/kds/etc-fea-kds-2700-key-item02.jpg',
				'even' => true,
			),
			array(
				'title' => 'Ăng-ten Wi-Fi rời tăng cường độ ổn định mạng',
				'desc' => 'Ăng-ten Wi-Fi rời giúp tăng cường cường độ tín hiệu và mở rộng phạm vi kết nối không dây ổn định ngay cả khi nhiều thiết bị bếp hoạt động đồng thời, giảm thiểu hệ thống dây cáp rườm rà.',
				'image' => 'products/kds/etc-fea-kds-2700-key-item03.jpg',
				'even' => false,
			),
		),
	),
	'extra_banners' => array(),
	'connectivity' => array(
		'cate' => 'KẾT NỐI ĐA DẠNG',
		'title' => 'Cấp nguồn qua cáp mạng PoE (Power Over Ethernet)',
		'desc' => 'Công nghệ PoE (Power Over Ethernet) truyền đồng thời nguồn điện và dữ liệu chỉ qua một sợi cáp mạng duy nhất, không cần đi dây nguồn riêng, giúp lắp đặt gọn đẹp, quản lý nguồn tập trung và dễ thay đổi vị trí treo màn hình. (Phiên bản Windows bổ sung 1 cổng HDMI).',
		'bg' => 'products/kds/bg-fea-connectivity-KDS2700-rev.jpg',
		'image' => '',
		'is_dark' => true,
	),
	'options' => array(
		'cate' => 'NGOẠI VI & TÙY CHỌN',
		'title' => 'Bàn phím điều khiển bếp Bump Bar (Tùy chọn)',
		'desc' => 'Bàn phím bếp Bump Bar hỗ trợ tùy biến 20 phím chức năng thao tác nhanh, giúp đầu bếp xác nhận và chuyển trạng thái món tức thì mà không cần chạm màn hình, nâng cao hiệu suất khu bếp.',
		'bg' => 'products/kds/bg-kds-2700-fea-options.jpg',
		'cards' => array(),
	),
	'applications' => array(
		'title' => 'ỨNG DỤNG LẮP ĐẶT',
		'desc' => 'Lắp đặt linh hoạt không giới hạn không gian trên kệ bếp, mặt bàn hoặc treo tường; có thể kết hợp thêm chân đế đứng để triển khai như màn hình Kiosk.',
		'items' => array(
			array(
				'image' => 'products/kds/etc-kds-2700-applications01.jpg',
				'label' => '',
			),
			array(
				'image' => 'products/kds/etc-kds-2700-applications02.jpg',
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
					'val' => '[KDS AN-2700]

Intel® Processor N97 6M Cache, tối đa 3.60 GHz

Intel® Processor N95 6M Cache, tối đa 3.60 GHz



[KDS Q1-2700]

QCS6490

Kryo670

1 x Gold @ 2.7GHz, 3 x Gold @ 2.4GHz, 4 x Silver @ 1.95GHz



[KDS A4-2700]

RK3576

Quad Cortex-A72 @ 2.2 GHz

Quad Cortex-A53 @ 2.0 GHz



[KDS A2-2700]

RK3399

Dual-core Cortex-A72 tối đa 1.8GHz

Quad-core Cortex-A53 tối đa 1.4GHz',
				),
				array(
					'key' => 'Chipset',
					'val' => '[KDS AN-2700]

Intel® Alder Lake-N



[KDS Q1-2700]

N/A



[KDS A4-2700]

N/A



[KDS A2-2700]

N/A',
				),
				array(
					'key' => 'Bộ nhớ RAM',
					'val' => '[KDS AN-2700]

4GB (DDR4 3200 MT/s, Max 16GB)



[KDS Q1-2700]

LPDDR4 6GB (Max 32GB)



[KDS A4-2700]

LPDDR4 6GB (Max 16GB)



[KDS A2-2700]

LPDDR4 4GB Tiêu chuẩn',
				),
				array(
					'key' => 'Lưu trữ (Storage)',
					'val' => '[KDS AN-2700]

Form factor : NVMe M.2 2242-D2-M (Không giới hạn dung lượng)

Mountable : 1 x NVMe M.2 2242 128GB (Factory default)



[KDS Q1-2700]

UFS 128GB (Max 128GB)



[KDS A4-2700]

eMMC 128GB (Max 128GB)



[KDS A2-2700]

eMMC 32GB, On-board (Max.64GB)',
				),
				array(
					'key' => 'Hệ điều hành',
					'val' => '[KDS AN-2700]

Windows 10 IoT Enterprise LTSC Ver. 21H1 or higher

Windows 11 IoT Enterprise LTSC Ver. 24H2 or higher



[KDS Q1-2700]

Android 13 GMS



[KDS A4-2700]

Android 14 GMS



[KDS A2-2700]

Android 9 / 12 GMS',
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
					'val' => '27" TFT LCD, Đèn nền LED Backlight',
				),
				array(
					'key' => 'Độ phân giải',
					'val' => '1920 x 1080',
				),
				array(
					'key' => 'Độ sáng',
					'val' => '300 cd/m² (typ.)',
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
					'key' => 'Xuất hình (Display)',
					'val' => '1 x HDMI 1.2',
				),
				array(
					'key' => 'Cổng USB',
					'val' => '4 (2 x USB 3.0, 2 x USB 2.0)',
				),
				array(
					'key' => 'Cổng nối tiếp (Serial)',
					'val' => '2 (COM1~2, RJ-45, Full Signal)',
				),
				array(
					'key' => 'Mạng LAN',
					'val' => '1 x Gigabit Ethernet (RJ-45)',
				),
			),
		),
		array(
			'group' => 'Nguồn điện (Power)',
			'rows' => array(
				array(
					'key' => 'Bộ nguồn (Power Supply)',
					'val' => '- Adaptor 24V, 2.5A (DIN 3 Pin Jack)

- AC Inlet Socket

- PoE++ 12V, 5A',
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
					'val' => '-20 ℃ ~60 ℃ (Độ ẩm 10% ~ 90%)',
				),
				array(
					'key' => 'Kích thước (R x C x S)',
					'val' => '(W)636.8 x (D)46 x (H)387 (mm), (W)25.1 x (D)1.8 x (H)15.2 (in)',
				),
				array(
					'key' => 'Kích thước đóng gói (R x C x S)',
					'val' => '(W)760 x (D)160 x (H)517 (mm), (W)29.9 x (D)6.29 x (H)20.3 (in)',
				),
				array(
					'key' => 'Trọng lượng máy',
					'val' => '8.3kg, 18.3 lbs',
				),
				array(
					'key' => 'Trọng lượng đóng gói',
					'val' => '9.7kg, 21.4 lbs',
				),
				array(
					'key' => 'Chứng nhận',
					'val' => 'CE,FCC,KC',
				),
				array(
					'key' => 'Màu sắc',
					'val' => 'Black',
				),
			),
		),
		array(
			'group' => 'Tùy chọn & Thiết bị ngoại vi (Options & Peripherals)',
			'rows' => array(
				array(
					'key' => 'Đầu đọc thẻ từ (MSR)',
					'val' => 'Tuân thủ chuẩn ISO 7811, Support 1/2/3 Track',
				),
				array(
					'key' => 'Đầu đọc thẻ chip (SCR)',
					'val' => 'EMV Level 1',
				),
				array(
					'key' => 'Camera',
					'val' => 'Hỗ trợ',
				),
				array(
					'key' => 'Bộ ngàm treo tường',
					'val' => 'Chuẩn VESA 100 x 100(mm), (W x D x H)186 x 22 x 168 (mm)',
				),
				array(
					'key' => 'Loa tích hợp',
					'val' => '2 x 3W(Stereo)',
				),
				array(
					'key' => 'Kết nối Wi-Fi',
					'val' => '[KDS AN-2700]

Wi-Fi 2.4G/5G (MIMO) / BT 5.2



[KDS Q1-2700]

Wi-Fi 2.4G/5G, BT 5.3 Combo MIMO



[KDS A4-2700]

Wi-Fi 2.4G/5G, BT 5.3 Combo MIMO



[KDS A2-2700]

Wi-Fi 2.4G/5G, BT 5.0 Combo',
				),
			),
		),
	),
);
