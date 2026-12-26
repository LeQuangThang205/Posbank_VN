<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho ACT 1560.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'act-1560',
	'css_class' => 'act-1560',
	'model' => 'ACT 1560',
	'cat_label' => 'POS',
	'cat_icon' => 'assets/image/ico/ico-hardware-list16.png',
	'datasheet_url' => 'https://file.spqms.co.kr/download/down.html?4026_147987',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật ACT 1560 (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho dòng máy ACT 1560.',
	'datasheet_date' => '05/08/2025',
	'hero' => array(
		'title' => 'ACT 1560',
		'desc' => 'ACT 1560 là dòng máy POS đa nền tảng trang bị Android 12 (hỗ trợ chứng nhận Google GMS và giải pháp quản lý thiết bị từ xa MDM) cùng tùy chọn Windows sử dụng vi xử lý Intel thế hệ mới. Thiết kế mỏng sắc nét với màn hình rộng 15.6 inch mang lại sự gọn gàng và hiệu quả cho điểm bán.',
		'bg' => 'products/act/bg-fea-intro-act-1560.jpg',
	),
	'versatile' => array(
		'slogan' => 'NHỎ GỌN, MÀN HÌNH RỘNG & MẠNH MẼ',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-list03.png',
				'label' => 'Hỗ trợ cả Android &<br>vi xử lý Intel® mới nhất',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list69.png',
				'label' => 'Thiết kế mỏng gọn,<br>hài hòa nội thất hiện đại',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list06.png',
				'label' => 'Kích thước nhỏ gọn<br>tiết kiệm không gian quầy',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list50.png',
				'label' => 'Màn hình 15.6" cảm ứng PCAP<br>phản hồi chính xác',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list46.png',
				'label' => 'Màn hình tràn viền phẳng<br>giao diện trực quan',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list07.png',
				'label' => 'Đầy đủ cổng I/O hỗ trợ<br>mở rộng hệ thống dễ dàng',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list09.png',
				'label' => 'Lắp đặt nhanh &<br>bảo trì thuận tiện',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list02.png',
				'label' => 'Tối ưu cho bán lẻ, nhà hàng,<br>cửa hàng chuyên doanh & chuỗi',
			),
		),
	),
	'display' => array(
		'title' => 'MÀN HÌNH HIỂN THỊ',
		'sub_1' => 'Màn hình cảm ứng 15.6”',
		'sub_2' => 'Hiển thị sáng rõ, chạm mượt tinh tế',
		'desc' => 'ACT 1560 trang bị đèn nền LED cho hình ảnh sáng rõ, kết hợp công nghệ cảm ứng điện dung PCAP nhạy mượt giúp thao tác thanh toán nhanh và chính xác.',
		'bg' => 'products/act/bg-fea-display-act-1560.jpg',
		'metrics' => array(
			array(
				'value' => '15.6"',
				'key' => 'TFT LCD / PCAP Touch',
			),
			array(
				'value' => '300',
				'key' => 'Độ sáng 300 cd/m², đèn nền LED',
			),
			array(
				'value' => '1920 X 1080',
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
		'desc' => 'ACT 1560 vận hành linh hoạt trên nền tảng Android với vi xử lý ARM Cortex-A72/A53 hoặc nền tảng Windows với vi xử lý Intel® thế hệ mới, mang lại hiệu năng mạnh mẽ và ổn định.',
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
			array(
				'icon' => 'assets/image/etc/etc-performence-n97.png',
				'label' => 'Intel® N95
Intel® N97',
			),
		),
		'proc_rows' => array(
			array(
				'name' => 'ACT AN-1560',
				'lines' => array(
					'Intel® Processor N97 6M Cache, tối đa 3.60 GHz',
					'Intel® Processor N95 6M Cache, tối đa 3.60 GHz',
				),
			),
			array(
				'name' => 'ACT Q1-1560',
				'lines' => array(
					'QCS6490',
					'Kryo670',
					'1 x Gold @ 2.7GHz, 3 x Gold @ 2.4GHz, 4 x Silver @ 1.95GHz',
				),
			),
			array(
				'name' => 'ACT A4-1560',
				'lines' => array(
					'RK3576',
					'Quad Cortex-A72 @ 2.2 GHz',
					'Quad Cortex-A53 @ 2.0 GHz',
				),
			),
			array(
				'name' => 'ACT A2-1560',
				'lines' => array(
					'RK3399',
					'Dual-core Cortex-A72 tối đa 1.8GHz',
					'Quad-core Cortex-A53 tối đa 1.4GHz',
				),
			),
		),
		'summary_lines' => array(
			'ACT AN-1560: Intel® Processor N97 6M Cache, tối đa 3.60 GHz / Intel® Processor N95 6M Cache, tối đa 3.60 GHz',
			'ACT Q1-1560: QCS6490 / Kryo670 / 1 x Gold @ 2.7GHz, 3 x Gold @ 2.4GHz, 4 x Silver @ 1.95GHz',
			'ACT A4-1560: RK3576 / Quad Cortex-A72 @ 2.2 GHz / Quad Cortex-A53 @ 2.0 GHz',
			'ACT A2-1560: RK3399 / Dual-core Cortex-A72 tối đa 1.8GHz / Quad-core Cortex-A53 tối đa 1.4GHz',
		),
	),
	'design' => array(
		'title' => 'THIẾT KẾ',
		'headline' => 'Tối ưu không gian quầy,<br>làm bừng sáng cửa hàng',
		'desc' => 'Viền màn hình mảnh, đường bo cong tinh tế và thân máy siêu mỏng kiến tạo không gian thanh toán hiện đại. Chân đế tiết kiệm diện tích giúp tối ưu khu vực tiếp xúc khách hàng ngay tại quầy.',
		'image' => 'products/act/etc-fea-design-act-1560.jpg',
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'ĐƠN GIẢN, BỀN BỈ & HIỆU QUẢ ĐẦU TƯ',
		'items' => array(
			array(
				'title' => 'Tương thích linh hoạt đa dạng giải pháp',
				'desc' => 'Khả năng tương thích rộng với nhiều phần mềm và giải pháp trên nền tảng Android giúp ACT 1560 dễ dàng ứng dụng và tối ưu quy trình phục vụ ở nhiều lĩnh vực khác nhau.',
				'image' => 'products/act/etc-act-1560-key-item01.jpg',
				'even' => false,
			),
			array(
				'title' => 'Lắp đặt linh hoạt trên quầy<br>hoặc treo tường theo không gian',
				'desc' => 'Lắp đặt linh hoạt theo bố cục từng cửa hàng với tùy chọn bộ ngàm treo tường chuẩn VESA, dễ dàng bố trí trên quầy thu ngân hoặc gắn tường gọn gàng.',
				'image' => 'products/act/etc-act-1560-key-item02.jpg',
				'even' => true,
			),
			array(
				'title' => 'Rút ngắn thời gian & chi phí vận hành',
				'desc' => 'ACT 1560 thiết kế cụm cổng I/O đặt ở phía trên mặt sau giúp kỹ thuật viên thao tác kết nối và bảo trì tại cửa hàng nhanh chóng, thuận tiện.',
				'image' => 'products/act/etc-act-1560-key-item03.jpg',
				'even' => false,
			),
		),
	),
	'connectivity' => array(
		'cate' => 'KẾT NỐI ĐA DẠNG',
		'title' => 'Mở rộng dễ dàng &<br>bảo trì thuận tiện',
		'desc' => 'Tích hợp 5 cổng USB, 3 cổng Serial cùng các giao tiếp tiêu chuẩn ngay phía trên mặt sau thân máy, dễ dàng kết nối đồng bộ thiết bị ngoại vi tại cửa hàng và tiết kiệm đáng kể thời gian lắp đặt, bảo trì.',
		'bg' => 'products/act/bg-act-1560-fea-connectivity.jpg',
		'is_dark' => true,
	),
	'options' => array(
		'cate' => 'NGOẠI VI & TÙY CHỌN',
		'title' => 'Đa dạng tùy chọn,<br>cấu hình thiết bị thuận tiện',
		'desc' => 'Hỗ trợ đầy đủ phụ kiện như đầu đọc thẻ IC/MS, màn hình phụ và máy in hóa đơn giúp nâng cao hiệu quả phục vụ. Đặc biệt, màn hình phụ 10.1 inch hỗ trợ tính năng SoftPOS cho phép thanh toán thẻ và chạm không tiếp xúc trực tiếp mà không cần máy quẹt thẻ rời.',
		'bg' => 'products/act/bg-act-1560-fea-options.jpg',
		'cards' => array(
			array(
				'value' => '10.1"',
				'key' => 'Màn hình phụ (2nd Display)',
				'image' => '',
			),
		),
	),
	'applications' => array(
		'title' => 'ỨNG DỤNG LẮP ĐẶT',
		'desc' => 'Màn hình cảm ứng PCAP 15.6 inch gọn gàng, độ nhạy cao giúp tiết kiệm diện tích quầy thu ngân — đáp án hiệu quả cho ngành F&B và bán lẻ.',
		'items' => array(
			array(
				'image' => 'products/act/etc-act-1560-applications01.jpg',
				'label' => 'Đặt quầy (Counter Top)',
			),
			array(
				'image' => 'products/act/etc-act-1560-applications02.jpg',
				'label' => 'Treo tường (Wall Mount)',
			),
		),
	),
	'specs' => array(
		array(
			'group' => 'Hệ thống (System)',
			'rows' => array(
				array(
					'key' => 'Vi xử lý (Processors)',
					'val' => '[ACT AN-1560]

Intel® Processor N97 6M Cache, tối đa 3.60 GHz

Intel® Processor N95 6M Cache, tối đa 3.60 GHz



[ACT Q1-1560]

QCS6490

Kryo670

1 x Gold @ 2.7GHz, 3 x Gold @ 2.4GHz, 4 x Silver @ 1.95GHz



[ACT A4-1560]

RK3576

Quad Cortex-A72 @ 2.2 GHz

Quad Cortex-A53 @ 2.0 GHz



[ACT A2-1560]

RK3399

Dual-core Cortex-A72 tối đa 1.8GHz

Quad-core Cortex-A53 tối đa 1.4GHz',
				),
				array(
					'key' => 'Chipset',
					'val' => '[ACT AN-1560]

Intel Alder Lake-N



[ACT Q1-1560]

-



[ACT A4-1560]

-



[ACT A2-1560]

-',
				),
				array(
					'key' => 'Bộ nhớ RAM',
					'val' => '[ACT AN-1560]

4GB Tiêu chuẩn (DDR4 3200 MT/s, Socket 1 x SODIMM, Max. 16GB),



[ACT Q1-1560]

DDR4 6GB (Max 32GB)



[ACT A4-1560]

DDR4 6GB (Max 16GB)



[ACT A2-1560]

LPDDR4, 4GB Tiêu chuẩn, On-board',
				),
				array(
					'key' => 'Lưu trữ (Storage)',
					'val' => '[ACT AN-1560]

Chuẩn khe cắm: NVMe M.2 2242-D2-M (Không giới hạn dung lượng)

Hỗ trợ lắp đặt: 1 x NVMe M.2 2242 128GB (Factory default)



[ACT Q1-1560]

UFS 128GB (Max 128GB)



[ACT A4-1560]

eMMC 128GB (Max 128GB)



[ACT A2-1560]

eMMC 32GB, On-board (Max.64GB)',
				),
				array(
					'key' => 'Hệ điều hành',
					'val' => '[ACT AN-1560]

Windows 10 IoT Enterprise LTSC Ver. 21H2 or higher

Windows 11 IoT Enterprise LTSC Ver. 24H2 or higher



[ACT Q1-1560]

Android 13



[ACT A4-1560]

Android 14 GMS



[ACT A2-1560]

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
					'val' => '15.6" TFT LCD, Đèn nền LED Backlight (eDP Interface)',
				),
				array(
					'key' => 'Độ phân giải',
					'val' => '1920 x 1080',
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
					'key' => 'Xuất hình (Display)',
					'val' => '1 x Displayport (miniDP)',
				),
				array(
					'key' => 'Cổng USB',
					'val' => '[ACT AN-1560]

4 (2 x USB 3.0, 2 x USB 2.0)



[ACT Q1-1560]

5 (1 x USB C-Type, 4 x USB 2.0)



[ACT A4-1560]

5 (1 x USB C-Type, 4 x USB 2.0)



[ACT A2-1560]

5 (1 x USB C-Type, 4 x USB 2.0)',
				),
				array(
					'key' => 'Cổng nối tiếp (Serial)',
					'val' => '[ACT AN-1560]

2 (COM1~2, RJ-45, Full Signal



[ACT Q1-1560]

1 (COM3, RJ-45, Full Signal)



[ACT A4-1560]

1 (COM3, RJ-45, Full Signal)



[ACT A2-1560]

1 (COM3, RJ-45, Full Signal)',
				),
				array(
					'key' => 'Cổng két tiền',
					'val' => '1 x RJ-12 (Mạch tích hợp GPIO)',
				),
				array(
					'key' => 'Mạng LAN',
					'val' => '1 x Gigabit Ethernet (RJ-45)',
				),
				array(
					'key' => 'Âm thanh (Audio)',
					'val' => '1 x Line-out',
				),
			),
		),
		array(
			'group' => 'Nguồn điện (Power)',
			'rows' => array(
				array(
					'key' => 'Bộ nguồn (Power Supply)',
					'val' => '[ACT AN-1560]

Adaptor 12V, 5A(C-Type Plug)



[ACT Q1-1560]

Adaptor 12V, 5A (DIN 4 Pin Jack)



[ACT A4-1560]

Adaptor 12V, 5A (DIN 4 Pin Jack)



[ACT A2-1560]

Adaptor 12V, 5A (DIN 4 Pin Jack)',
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
					'val' => '(W)367 x (D)180 x (H)289 (mm), (W)14.4 x (D)7 x (H)11.4 (in)',
				),
				array(
					'key' => 'Kích thước đóng gói (R x S x C)',
					'val' => '(W)455 x (D)308x (H)163 (mm), (W)17.9 x (D)12.1 x (H)6.4 (in)',
				),
				array(
					'key' => 'Trọng lượng máy',
					'val' => '2.9kg, 6.39 lbs',
				),
				array(
					'key' => 'Trọng lượng đóng gói',
					'val' => '4.6kg, 10.14 lbs',
				),
				array(
					'key' => 'Chứng nhận',
					'val' => 'CE, FCC, KC',
				),
				array(
					'key' => 'Màu sắc',
					'val' => 'Xám đậm (Tối Grey) / Trắng (White)',
				),
			),
		),
		array(
			'group' => 'Tùy chọn & Thiết bị ngoại vi (Options & Peripherals)',
			'rows' => array(
				array(
					'key' => 'Màn hình phụ (2nd Displays)',
					'val' => '- Màn hình phụ (9.7" (1024 x 768))

- Màn hình phụ (10.1" (1280 x 800))

- Màn hình phụ (15" (1024 x 768))

- Màn hình phụ (15.6" (1920 x 1080))',
				),
				array(
					'key' => 'Màn hình khách hàng',
					'val' => 'VFD (2 dòng x 20 ký tự)',
				),
				array(
					'key' => 'Hộp mở rộng I/O',
					'val' => 'USB 2.0 x 2 (Tùy chọn tại nhà máy)

- Option 1 : 2 x 12V Powered USB 2.0 / 1 x 24V Powered USB 2.0 / 2 x RJ45 (Full Signal)

- Option 2 : 1 x 12V Powered USB 2.0 / 1 x 24V Powered USB 2.0 / 2 x USB 2.0 / 2 x RJ45 (Full Signal)

- Option 3 : 1 x 12V Powered USB 2.0 / 4 x USB 2.0 / 2 x RJ45 (Full Signal)

- Option 4 : 6 x USB 2.0 / 2 x RJ45 (Full Signal)',
				),
				array(
					'key' => 'Đầu đọc thẻ từ (MSR)',
					'val' => 'Tuân thủ chuẩn ISO 7811, Support 1/2/3 Track',
				),
				array(
					'key' => 'Đầu đọc thẻ chip (SCR)',
					'val' => 'EMV Level 1',
				),
				array(
					'key' => 'Khóa từ Dallas',
					'val' => 'Dallas i-button Reader',
				),
				array(
					'key' => 'Cảm biến vân tay',
					'val' => 'Hỗ trợ',
				),
				array(
					'key' => 'Bộ ngàm treo tường',
					'val' => 'Chuẩn VESA, 75 x 75(mm), 100 x 100(mm)',
				),
				array(
					'key' => 'Cáp chuyển Serial',
					'val' => 'RJ-45 to D-sub 9',
				),
				array(
					'key' => 'Loa tích hợp',
					'val' => '1 x 1W (Mono)',
				),
				array(
					'key' => 'Kết nối Wi-Fi',
					'val' => '[ACT AN-1560]

N/A



[ACT Q1-1560]

Wi-Fi 2.4G/5G, BT 5.3 Combo MIMO



[ACT A4-1560]

Wi-Fi 2.4G/5G, BT 5.3 Combo MIMO



[ACT A2-1560]

Wi-Fi 2.4G/5G, BT 5.0 Combo',
				),
			),
		),
	),
);
