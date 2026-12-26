<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho MINT.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'mint',
	'css_class' => 'mint',
	'model' => 'MINT',
	'cat_label' => 'ALL-IN-ONE POS',
	'cat_icon' => 'assets/image/ico/ico-hardware-list17.png',
	'datasheet_url' => 'https://file.spqms.co.kr/download/down.html?4024_147978',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật MINT (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho dòng máy MINT.',
	'datasheet_date' => '05/08/2025',
	'hero' => array(
		'title' => 'MINT',
		'desc' => 'MINT là thiết bị POS tất cả trong một siêu gọn tích hợp thanh toán và in hóa đơn ngay trên một thân máy duy nhất. Thiết bị sở hữu màn hình cảm ứng 10.1 inch có thể gập nghiêng chuyển hướng làm bảng ký điện tử chỉ với một thao tác chạm, đồng thời trang bị đầy đủ cổng USB và Serial đáp ứng đa dạng nhu cầu kết nối.',
		'bg' => 'products/mint/bg-fea-intro-mint.jpg',
	),
	'versatile' => array(
		'slogan' => 'MÁY POS TẤT CẢ TRONG MỘT SIÊU GỌN',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-list03.png',
				'label' => 'Hỗ trợ cả Android &<br>vi xử lý Intel® mới nhất',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list17.png',
				'label' => 'Màn hình gập nghiêng<br>thay thế bảng ký điện tử',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list18.png',
				'label' => 'Màn hình cảm ứng PCAP<br>chạm mượt chính xác',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list19.png',
				'label' => 'Đa dạng cổng kết nối I/O<br>mở rộng hệ thống dễ dàng',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list20.png',
				'label' => 'Máy in nhiệt 80mm tích hợp<br>cắt tự động chống kẹt giấy',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list01.png',
				'label' => 'Màn hình 10.1"<br>sắc nét gọn gàng',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list09.png',
				'label' => 'Thiết kế tháo lắp không cần<br>dụng cụ, bảo trì tiện lợi',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list02.png',
				'label' => 'Thiết bị thanh toán tối ưu<br>cho bán lẻ & nhà hàng',
			),
		),
	),
	'display' => array(
		'title' => 'MÀN HÌNH HIỂN THỊ',
		'sub_1' => 'Màn hình cảm ứng 10.1”',
		'sub_2' => 'Sáng rõ và chạm nhạy mượt mà',
		'desc' => 'Màn hình 10.1 inch sử dụng đèn nền LED tiết kiệm điện cho hình ảnh sáng rõ nét, kết hợp cảm ứng đa điểm PCAP phản hồi nhanh và chính xác.',
		'bg' => 'products/mint/bg-fea-display-mint.jpg',
		'metrics' => array(
			array(
				'value' => '10.1"',
				'key' => 'TFT LCD / PCAP Touch',
			),
			array(
				'value' => '400',
				'key' => 'Độ sáng (cd/m²), đèn nền LED',
			),
			array(
				'value' => '1280 x 800',
				'key' => 'Độ phân giải màn hình',
			),
			array(
				'value' => 'FLAT',
				'key' => 'Màn hình phẳng True-Flat',
			),
		),
	),
	'processor' => array(
		'title' => 'BỘ VI XỬ LÝ',
		'headline' => 'Trang bị bộ vi xử lý hiệu năng cao',
		'desc' => 'Hỗ trợ linh hoạt cả hệ điều hành Android (vi xử lý ARM Cortex-A72/A53) lẫn hệ điều hành Windows (vi xử lý Intel® thế hệ mới) mang lại tốc độ xử lý nhanh và vận hành ổn định.',
		'bg' => 'assets/image/bg/bg-fea-performance-cpu10.jpg',
		'cpus' => array(
			array(
				'icon' => 'assets/image/etc/etc-performence-cortex-a72.png',
				'label' => 'Arm Cortex-A72',
			),
			array(
				'icon' => 'assets/image/etc/etc-performence-cortex-a53.png',
				'label' => 'Arm Cortex-A53',
			),
			array(
				'icon' => 'assets/image/etc/cpu-celeron2.png',
				'label' => 'Intel® Celeron® J6412',
			),
		),
		'proc_rows' => array(
			array(
				'name' => 'MINT TL',
				'lines' => array(
					'Intel® Processor N150 6M Cache, tối đa 3.60 GHz',
				),
			),
			array(
				'name' => 'MINT EL',
				'lines' => array(
					'Intel® Celeron® Processor J6412 1.5M Cache, tối đa 2.60 GHz',
				),
			),
			array(
				'name' => 'MINT A2',
				'lines' => array(
					'RK3399',
					'Dual-core Cortex-A72 tối đa 1.8GHz',
					'Quad-core Cortex-A53 tối đa 1.4GHz',
				),
			),
		),
		'summary_lines' => array(
			'MINT TL: Intel® Processor N150 6M Cache, tối đa 3.60 GHz',
			'MINT EL: Intel® Celeron® Processor J6412 1.5M Cache, tối đa 2.60 GHz',
			'MINT A2: RK3399 / Dual-core Cortex-A72 tối đa 1.8GHz / Quad-core Cortex-A53 tối đa 1.4GHz',
		),
	),
	'design' => array(
		'title' => 'THIẾT KẾ',
		'headline' => 'Quản lý không gian hiệu quả<br>với thiết kế siêu nhỏ gọn',
		'desc' => 'Với thiết kế tinh gọn hiện đại, MINT chiếm diện tích đặt máy tối thiểu nhưng vẫn đảm nhiệm trọn vẹn cả xử lý thanh toán lẫn in hóa đơn, giúp tối đa hóa không gian quầy thu ngân.',
		'image' => 'products/mint/etc-fea-design-mint.jpg',
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'MỘT CHẠM THÔNG MINH, GẬP NGHIÊNG LINH HOẠT',
		'items' => array(
			array(
				'title' => 'Chức năng bảng ký điện tử chỉ với một nút gập tự động',
				'desc' => 'Chỉ với một lần nhấn nút gập tự động, màn hình dễ dàng xoay nghiêng về phía khách hàng để dùng ngay như bảng ký xác nhận thanh toán.',
				'image' => 'products/mint/etc-mint-key-item01.jpg',
				'even' => false,
			),
			array(
				'title' => 'Tích hợp sẵn máy in hóa đơn tốc độ cao',
				'desc' => 'Máy in nhiệt tốc độ cao đến 250 mm/giây tích hợp dao cắt tự động giúp rút ngắn thời gian thanh toán, đồng thời loại bỏ dây nguồn và cáp máy in rời để giữ khu vực quầy luôn gọn gàng.',
				'image' => 'products/mint/etc-mint-key-item02.jpg',
				'even' => true,
			),
			array(
				'title' => 'Mở rộng tiện lợi &<br>bảo trì dễ dàng',
				'desc' => 'Đầy đủ các cổng USB và Serial sẵn sàng kết nối với hệ thống thiết bị hiện có tại cửa hàng. Cụm cổng bố trí khoa học phía đáy máy giúp dễ tiếp cận, lắp đặt nhanh và giấu dây thẩm mỹ.',
				'image' => 'products/mint/etc-mint-key-item03.jpg',
				'even' => false,
			),
		),
	),
	'connectivity' => array(
		'cate' => 'KẾT NỐI ĐA DẠNG',
		'title' => 'Kết nối linh hoạt đa dạng thiết bị ngoại vi',
		'desc' => 'Hệ thống cổng I/O phong phú cho phép kết nối thuận tiện két tiền, máy quét mã vạch và các phụ kiện phục vụ vận hành điểm bán.',
		'bg' => 'products/mint/bg-mint-fea-connectivity.jpg',
		'is_dark' => true,
	),
	'options' => array(
		'cate' => 'NGOẠI VI & TÙY CHỌN',
		'title' => 'Tích hợp đa năng gọn gàng',
		'desc' => 'MINT là máy POS tất cả trong một nhỏ gọn tích hợp đồng thời thanh toán và in hóa đơn, cùng hệ thống cổng USB/Serial linh hoạt mở rộng kết nối thiết bị ngoại vi tại quầy.',
		'bg' => 'products/mint/bg-mint-fea-options.jpg',
		'cards' => array(
			array(
				'value' => 'Printer',
				'key' => '',
				'image' => '',
			),
			array(
				'value' => 'Payments',
				'key' => '',
				'image' => '',
			),
			array(
				'value' => 'Sign pad',
				'key' => '',
				'image' => '',
			),
		),
	),
	'applications' => array(
		'title' => 'ỨNG DỤNG LẮP ĐẶT',
		'desc' => 'Dù sở hữu kích thước siêu gọn, màn hình 10.1 inch vẫn hiển thị thông tin sắc nét và trực quan — lựa chọn hoàn hảo cho các cửa hàng có không gian quầy hạn chế cần tối đa hóa diện tích sử dụng.',
		'items' => array(
			array(
				'image' => 'products/mint/etc-mint-applications01.jpg',
				'label' => 'Quầy thu ngân (Counter)',
			),
			array(
				'image' => 'products/mint/etc-mint-applications02.jpg',
				'label' => 'Không gian lắp đặt hẹp',
			),
		),
	),
	'specs' => array(
		array(
			'group' => 'Hệ thống (System)',
			'rows' => array(
				array(
					'key' => 'Vi xử lý (Processors)',
					'val' => '[MINT TL]

Intel® Processor N150 6M Cache, tối đa 3.60 GHz



[MINT EL]

Intel® Celeron® Processor J6412 1.5M Cache, tối đa 2.60 GHz



[MINT A2]

RK3399

Dual-core Cortex-A72 tối đa 1.8GHz

Quad-core Cortex-A53 tối đa 1.4GHz',
				),
				array(
					'key' => 'Chipset',
					'val' => '[MINT TL]

Intel® Twin Lake



[MINT EL]

Intel® Elkhart Lake



[MINT A2]

-',
				),
				array(
					'key' => 'Bộ nhớ RAM',
					'val' => '[MINT TL]

4GB Tiêu chuẩn (DDR4 3200 MT/s, Socket 1 x SODIMM, Max. 16GB)



[MINT EL]

4GB Tiêu chuẩn (DDR4 3200 MT/s, Socket 1 x SODIMM, Max. 32GB)



[MINT A2]

4GB Tiêu chuẩn, LPDDR4, On-board',
				),
				array(
					'key' => 'Lưu trữ (Storage)',
					'val' => 'Windows:

Chuẩn khe cắm: NVMe M.2 2242-D2-M (Không giới hạn dung lượng)

Hỗ trợ lắp đặt: 1 x NVMe M.2 2242 128GB (Factory default)



Android:

eMMC 32GB, On-board (Max.64GB)',
				),
				array(
					'key' => 'Hệ điều hành',
					'val' => 'Windows:

Windows 10 IoT Enterprise LTSC Ver. 21H2 or higher

Windows 11 IoT Enterprise LTSC Ver. 24H2 or higher



Android:

Android 9 / 12 GMS',
				),
				array(
					'key' => 'Máy in tích hợp',
					'val' => '3" Jam-Free Thermal, Max. 250mm/s, Auto Cutter (Built-in)',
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
					'val' => '400 cd/m²',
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
					'val' => '5 (4 x USB 2.0, 1 x USB C-Type)',
				),
				array(
					'key' => 'Cổng nối tiếp (Serial)',
					'val' => '4 (COM1~2, RJ-45, Full Signal)

(COM3~4, RJ-12, Only Tx/Rx)',
				),
				array(
					'key' => 'Cổng két tiền',
					'val' => '1 x RJ-12 (Mạch tích hợp GPIO)',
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
					'val' => 'Adaptor 24V / 2.5A (DIN 3 Pin Jack)',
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
					'val' => '244 x 200 x 172(mm), 9.6 x 8 x 6.8(in)',
				),
				array(
					'key' => 'Kích thước đóng gói (R x S x C)',
					'val' => '320 x 330 x 316(mm), 12.6 x 13 x 12.4(in)',
				),
				array(
					'key' => 'Trọng lượng máy',
					'val' => '2.42kg, 5.3lbs',
				),
				array(
					'key' => 'Trọng lượng đóng gói',
					'val' => '4.2kg, 9.26lbs',
				),
				array(
					'key' => 'Chứng nhận',
					'val' => 'CE, FCC, KC',
				),
				array(
					'key' => 'Màu sắc',
					'val' => 'Đen (Black), Trắng (White)',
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
					'val' => 'EMV Level 1 (Tùy chọn tại nhà máy)',
				),
				array(
					'key' => 'Loa tích hợp',
					'val' => '1 x 1W (Mono)',
				),
				array(
					'key' => 'Kết nối Wi-Fi',
					'val' => 'Windows:

N/A



Android:

Wi-Fi 2.4G/5G, BT 5.0 Combo (Tùy chọn tại nhà máy)',
				),
				array(
					'key' => 'Kết nối Bluetooth',
					'val' => 'Windows:

N/A



Android:

Wi-Fi 2.4G/5G, BT 5.0 Combo (Tùy chọn tại nhà máy)',
				),
			),
		),
	),
);
