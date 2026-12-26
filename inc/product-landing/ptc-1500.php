<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho PTC 1500.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'ptc-1500',
	'css_class' => 'ptc-1500',
	'model' => 'PTC 1500',
	'cat_label' => 'PANEL PC',
	'cat_icon' => 'assets/image/ico/ico-hardware-list15.png',
	'datasheet_url' => '',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật PTC 1500 (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho dòng thiết bị PTC 1500.',
	'datasheet_date' => '2026',
	'hero' => array(
		'title' => 'PTC 1500',
		'desc' => 'PTC 1500 là dòng máy tính cảm ứng công nghiệp khung mở (Open Frame Panel PC) trang bị tấm nền LED 15 inch sáng nét, tiết kiệm điện, tối ưu cho điều khiển nhà máy thông minh, lắp âm Kiosk và hiển thị thương mại.',
		'bg' => 'products/ptc/bg-fea-intro-ptc1500.jpg',
	),
	'versatile' => array(
		'slogan' => 'MÁY TÍNH CẢM ỨNG KHUNG MỞ CHUẨN CÔNG NGHIỆP',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-list01.png',
				'label' => 'Màn hình 15" gọn gàng<br>hiển thị rõ nét',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list04.png',
				'label' => 'Cảm ứng PCAP chính xác,<br>đèn nền LED sáng rõ',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list03.png',
				'label' => 'Trang bị vi xử lý<br>Intel® Core™ / Celeron®',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list07.png',
				'label' => 'Đầy đủ cổng I/O kết nối<br>đa dạng thiết bị ngoại vi',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list06.png',
				'label' => 'Thân máy mỏng gọn<br>tối ưu không gian lắp đặt',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list09.png',
				'label' => 'Đi dây và quản lý cáp<br>gọn gàng, dễ dàng',
			),
		),
	),
	'display' => array(
		'title' => 'MÀN HÌNH HIỂN THỊ',
		'sub_1' => 'Màn hình sáng rõ nét,',
		'sub_2' => 'cảm ứng mượt mà tinh tế',
		'desc' => 'Màn hình 15 inch đèn nền LED sáng rõ cùng cảm ứng điện dung PCAP chính xác, linh hoạt điều chỉnh góc thao tác phù hợp nhiều không gian.',
		'bg' => 'products/ptc/bg-fea-display-ptc1500.jpg',
		'metrics' => array(
			array(
				'value' => '15"',
				'key' => '15" TFT LCD / PCAP Touch',
			),
			array(
				'value' => '300',
				'key' => 'Độ sáng 300 cd/m², đèn nền LED',
			),
			array(
				'value' => '1024 x 768',
				'key' => 'Độ phân giải màn hình',
			),
		),
	),
	'processor' => array(
		'title' => 'BỘ VI XỬ LÝ',
		'headline' => 'Tốc độ xử lý nhanh & mạnh mẽ',
		'desc' => 'Trang bị vi xử lý Intel® Core™ / Celeron® chạy hệ điều hành Windows mang lại tốc độ xử lý nhanh, độ bảo mật cao và khả năng tương thích rộng rãi với các phần mềm điều khiển công nghiệp, bán lẻ.',
		'bg' => 'products/ptc/bg-fea-performence-ptc1500.jpg',
		'cpus' => array(
			array(
				'icon' => 'assets/image/etc/cpu-i5.png',
				'label' => 'Intel® Core™ i5-1135G7',
			),
			array(
				'icon' => 'assets/image/etc/cpu-i3-new.png',
				'label' => 'Intel® Core™ i3-1115G4',
			),
			array(
				'icon' => 'assets/image/etc/cpu-celeron.png',
				'label' => 'Intel® Celeron® J6412',
			),
		),
		'proc_rows' => array(),
		'summary_lines' => array(
			'Intel® Core™ i5-1135G7',
			'Intel® Core™ i3-1115G4',
			'Intel® Celeron® J6412',
		),
	),
	'design' => array(
		'title' => 'THIẾT KẾ',
		'headline' => 'Tối ưu diện tích lắp đặt<br>với độ mỏng ấn tượng',
		'desc' => 'Thiết kế mỏng gọn tối ưu không gian với chuẩn lỗ gắn VESA, hỗ trợ ngàm lắp đặt chuyên dụng ở cả 4 cạnh và đường đi dây gọn gàng.',
		'image' => 'products/ptc/etc-fea-design-ptc1500.jpg',
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'MÁY TÍNH CẢM ỨNG KHUNG MỞ CHUẨN CÔNG NGHIỆP',
		'items' => array(
			array(
				'title' => 'Tấm nền LED công nghiệp tiết kiệm điện',
				'desc' => 'Tấm nền LCD 15 inch chuẩn công nghiệp sáng rõ, tiết kiệm điện năng, đáp ứng bền bỉ các ứng dụng vận hành liên tục.',
				'image' => 'products/ptc/etc-ptc1500-key-item01.jpg',
				'even' => false,
			),
			array(
				'title' => 'Cảm ứng đa điểm chính xác cao',
				'desc' => 'Màn hình phẳng hoàn toàn (True-Flat) tích hợp cảm ứng đa điểm PCAP mang lại thao tác chạm chính xác và dễ vệ sinh.',
				'image' => 'products/ptc/etc-ptc1500-key-item02.jpg',
				'even' => true,
			),
			array(
				'title' => 'Đa dạng kịch bản ứng dụng thực tế',
				'desc' => 'Ứng dụng đa dạng: máy tính điều khiển – giám sát nhà máy thông minh, bảng Digital Signage triển lãm, lắp âm thân Kiosk, trạm tra cứu giá siêu thị và màn hình gọi món.',
				'image' => 'products/ptc/etc-ptc-key-item03.jpg',
				'even' => false,
			),
		),
	),
	'extra_banners' => array(),
	'connectivity' => array(
		'cate' => 'KẾT NỐI ĐA DẠNG',
		'title' => 'Giao tiếp kết nối<br>đa dạng thiết bị ngoại vi',
		'desc' => 'Hỗ trợ kết nối và gắn thêm nhiều mô-đun tùy chọn tiện lợi thông qua cổng USB 2.0 và Micro USB.',
		'bg' => 'products/ptc/bg-ptc1500-fea-connectivity.jpg',
		'image' => '',
		'is_dark' => true,
	),
	'options' => array(
		'cate' => 'NGOẠI VI & TÙY CHỌN',
		'title' => 'Khả năng mở rộng thiết bị vượt trội',
		'desc' => 'PTC 1500 hỗ trợ kết nối phong phú các thiết bị ngoại vi, linh hoạt tích hợp cùng hạ tầng hiện hữu của doanh nghiệp.',
		'bg' => 'products/ptc/bg-ptc1500-fea-options.jpg',
		'cards' => array(
			array(
				'value' => 'M.2 Stoarage',
				'key' => '',
				'image' => '',
			),
			array(
				'value' => 'Serial conversion cable',
				'key' => '',
				'image' => '',
			),
			array(
				'value' => 'Speaker',
				'key' => '',
				'image' => '',
			),
			array(
				'value' => 'Wifi/BT',
				'key' => '',
				'image' => '',
			),
		),
	),
	'applications' => array(
		'title' => 'ỨNG DỤNG LẮP ĐẶT',
		'desc' => 'Dù lắp đặt trên quầy, gắn âm tủ hay treo tường, dòng PTC đều là lựa chọn tối ưu cho nhà máy, nhà hàng, cửa hàng chuyên doanh và chuỗi nhượng quyền có không gian hạn chế.',
		'items' => array(
			array(
				'image' => 'products/ptc/etc-ptc1500-applications01.jpg',
				'label' => 'Quầy thu ngân (Counter)',
			),
			array(
				'image' => 'products/ptc/etc-ptc1500-applications02.jpg',
				'label' => 'Không gian lắp đặt nhỏ gọn',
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
					'val' => '[PTC EL-1500]

Intel® Celeron® Processor J6412 1.5M Cache, tối đa 2.60 GHz



[PTC AP-1500]

Intel® Core™ i3-1215U Processor 10M Cache, tối đa 4.40 GHz

Intel® Core™ i5-1235U Processor 12M Cache, tối đa 4.40 GHz



[PTC RL-1500]

Intel® Core™ i3-1315U Processor 10M Cache, tối đa 4.50 GHz

Intel® Core™ i5-1335U Processor 12M Cache, tối đa 4.60 GHz',
				),
				array(
					'key' => 'Chipset',
					'val' => '[PTC EL-1500]

Intel® Elkhart Lake



[PTC AP-1500]

Intel® Alder Lake-P



[PTC RL-1500]

Intel® Raptor Lake',
				),
				array(
					'key' => 'Bộ nhớ RAM',
					'val' => '[PTC EL-1500]

4GB Tiêu chuẩn, DDR4 3200 MT/s, Socket 1 x SODIMM (Max. 32GB)



[PTC AP-1500]

4GB Tiêu chuẩn, DDR4 3200 MT/s, Socket 1 x SODIMM (Max. 64GB)



[PTC RL-1500]

4GB Tiêu chuẩn, DDR4 3200 MT/s, Socket 1 x SODIMM (Max. 96GB)',
				),
				array(
					'key' => 'Lưu trữ (Storage)',
					'val' => 'SATA 3 (6Gb/s) 2.5 inch SSD 64GB, Support AHCI',
				),
				array(
					'key' => 'RAID',
					'val' => '[PTC EL-1500]

-



[PTC AP-1500]

RAID 0,1



[PTC RL-1500]

RAID 0,1',
				),
				array(
					'key' => 'Hệ điều hành',
					'val' => '[PTC EL-1500]

Windows 10 IoT Enterprise LTSC



[PTC AP-1500]

Windows 10 version 21H1 or higher



[PTC RL-1500]

Windows 10 version 21H1 or higher',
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
					'val' => '15" TFT LCD, Đèn nền LED Backlight',
				),
				array(
					'key' => 'Độ phân giải',
					'val' => '1024 x 768',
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
					'val' => 'VGA x 1 (With Power Output)',
				),
				array(
					'key' => 'Cổng USB',
					'val' => '6 (Rear 2, Back 4, USB 3.0 x 2, USB 2.0 x 2)

3 (Reserved for MSR, SCR, i-Button/Touch Controller/Camera), RJ-45',
				),
				array(
					'key' => 'Cổng nối tiếp (Serial)',
					'val' => '6 (COM 1 with 5V/12V Power Output on 9 Pins, BIOS)

(COM2~3 RJ-45 , Full Signal)

(COM4 RJ-12, Only TX/RX, 12V Power Output, Reserved for CDP)

(COM5, Full Signal)

(COM6 RJ-45, Only TX/RX, 5V Power Output, Reserved for MSR)',
				),
				array(
					'key' => 'Cổng két tiền',
					'val' => 'Cash Drawer Port(GPIO Communication) (RJ-12 6 Pins) x 1 + USB 2.0 x 2 (Default)',
				),
				array(
					'key' => 'Mạng LAN',
					'val' => 'Gigabit Ethernet x 1 (RJ-45)',
				),
				array(
					'key' => 'Âm thanh (Audio)',
					'val' => 'Line-out x 1',
				),
				array(
					'key' => 'Đầu vào nguồn (DC-IN)',
					'val' => '3 Pin DIN Jack',
				),
			),
		),
		array(
			'group' => 'Nguồn điện (Power)',
			'rows' => array(
				array(
					'key' => 'Bộ nguồn (Power Supply)',
					'val' => 'Adapter 24V, 2.5A (Nomarl) / 24V, 6.35A(Powered USB Option)',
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
					'val' => '346 x 52.3 x 280(mm)',
				),
				array(
					'key' => 'Kích thước đóng gói (R x S x C)',
					'val' => '540 x 110 x 400(mm)',
				),
				array(
					'key' => 'Trọng lượng máy',
					'val' => '3,500g',
				),
				array(
					'key' => 'Trọng lượng đóng gói',
					'val' => '4.700g',
				),
				array(
					'key' => 'Chứng nhận',
					'val' => 'TBD',
				),
				array(
					'key' => 'Màu sắc',
					'val' => 'Matte Black',
				),
			),
		),
		array(
			'group' => 'Tùy chọn & Thiết bị ngoại vi (Options & Peripherals)',
			'rows' => array(
				array(
					'key' => 'Hộp mở rộng I/O',
					'val' => 'Gigabit Ethernet x 1 (RJ-45) + USB 2.0 x 2 (Tùy chọn tại nhà máy)

12V Powered USB 2.0 x 1 + 24V Powered USB 2.0 x 1 (Tùy chọn tại nhà máy)

12V Powered USB 2.0 x 1 + 12V Powered USB 2.0 x 1 (Tùy chọn tại nhà máy)

24V Powered USB 2.0 x 1 + 24V Powered USB 2.0 x 1 (Tùy chọn tại nhà máy)

12V Powered USB 2.0 x 1 + USB 2.0 x 1 (Tùy chọn tại nhà máy)

24V Powered USB 2.0 x 1 + USB 2.0 x 1 (Tùy chọn tại nhà máy)

COM5 x 1 (RJ-45 , Full signal) + USB 2.0 x 2 (Tùy chọn tại nhà máy)

USB A 2.0 x 4 (Tùy chọn tại nhà máy)

One option attachable at a time',
				),
				array(
					'key' => 'Lưu trữ (Storage)',
					'val' => '2.5 inch SSD 128GB, HDD 500GB, 1TB

M.2 2242-D2-M(SATA or NVMe)',
				),
				array(
					'key' => 'Bộ ngàm treo tường',
					'val' => 'Chuẩn VESA, 100 x 100(mm), 100 x 200(mm)',
				),
				array(
					'key' => 'Cáp chuyển Serial',
					'val' => 'RJ-45 to D-sub 9',
				),
				array(
					'key' => 'Loa tích hợp',
					'val' => '2 x 1W (Stereo) (Tùy chọn tại nhà máy)',
				),
				array(
					'key' => 'Kết nối Bluetooth',
					'val' => 'USB to WiFi Module (Tùy chọn tại nhà máy), M.2 for WiFi/BT',
				),
			),
		),
	),
);
