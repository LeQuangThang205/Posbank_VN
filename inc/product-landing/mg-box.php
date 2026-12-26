<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho MG BOX.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'mg-box',
	'css_class' => 'mg-box',
	'model' => 'MG BOX',
	'cat_label' => 'BOX PC',
	'cat_icon' => 'assets/image/ico/ico-hardware-list09.png',
	'datasheet_url' => 'https://file.spqms.co.kr/download/down.html?2955_75748',
	'datasheet_title' => 'Tài liệu thông số kỹ thuật MG BOX (Data Sheet)',
	'datasheet_desc' => 'Tài liệu thông số kỹ thuật chính hãng cho dòng máy tính nhúng MG BOX.',
	'datasheet_date' => '01/03/2026',
	'hero' => array(
		'title' => 'MG BOX',
		'desc' => 'MG BOX là máy tính nhúng công nghiệp (Box PC) trang bị bo mạch chủ hai tầng bền bỉ cùng vi xử lý Intel® Core™ / Celeron® hiệu năng cao. Thiết bị đáp ứng linh hoạt vai trò máy trạm POS, máy chủ cửa hàng và tích hợp trong nhiều hệ thống công nghiệp, bán lẻ khác nhau.',
		'bg' => 'products/mg-box/bg-fea-intro-mgbox.jpg',
	),
	'versatile' => array(
		'slogan' => 'BỀN BỈ & MỞ RỘNG LINH HOẠT',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-list02.png',
				'label' => 'Tối ưu cho ngành bán lẻ<br>Máy trạm POS hoặc Máy chủ',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list23.png',
				'label' => 'Thiết kế bo mạch chủ<br>hai tầng (Dual Layer)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-boxpos-list03.png',
				'label' => 'Độ bền & ổn định cao<br>Chuẩn máy tính POS công nghiệp',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list03.png',
				'label' => 'Hiệu năng xử lý mạnh mẽ<br>Vi xử lý Intel® thế hệ mới',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list07.png',
				'label' => 'Đa dạng cổng kết nối I/O<br>Ổn định & dễ dàng mở rộng',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list22.png',
				'label' => 'Hỗ trợ RAID (tùy chọn)<br>Bảo vệ dữ liệu an toàn',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list36.png',
				'label' => 'Hỗ trợ Powered USB (tùy chọn)<br>Đơn giản hóa kết nối ngoại vi',
			),
		),
	),
	'processor' => array(
		'title' => 'BỘ VI XỬ LÝ',
		'headline' => 'Hiệu năng xử lý mạnh mẽ hàng đầu',
		'desc' => 'MG BOX là giải pháp Box PC công nghiệp linh hoạt, dễ dàng nâng cấp nhờ nền tảng vi xử lý hiệu suất cao kết hợp bo mạch mở rộng chuyên dụng. Thiết bị hỗ trợ các tùy chọn CPU Intel® Core™ i5, Core™ i3 và Celeron® J6412.',
		'bg' => 'products/mg-box/bg-fea-performence-mgbox.jpg',
		'cpus' => array(
			array(
				'icon' => 'assets/image/etc/etc-performence-cpu-i5.png',
				'label' => 'Intel® Core™ i5',
			),
			array(
				'icon' => 'assets/image/etc/etc-performence-cpu-i3.png',
				'label' => 'Intel® Core™ i3',
			),
			array(
				'icon' => 'assets/image/etc/etc-performence-cpu-celeron.png',
				'label' => 'Intel® Celeron® J6412',
			),
		),
	),
	'design' => array(
		'title' => 'THIẾT KẾ',
		'headline' => 'Kết cấu chắc chắn, chuẩn công nghiệp',
		'paragraphs' => array(
			'MG BOX được trang bị cấu trúc bo mạch chủ hai tầng trong khung vỏ kim loại cứng cáp, mang lại độ ổn định cao khi vận hành liên tục. Hệ thống cổng kết nối bố trí khoa học giúp mở rộng linh hoạt trong mọi môi trường triển khai.',
		),
		'image' => 'products/mg-box/etc-fea-design-mgbox.jpg',
	),
	'key_features' => array(
		'title' => 'TÍNH NĂNG NỔI BẬT',
		'headline' => 'THIẾT KẾ HIỆN ĐẠI & TỐI ƯU VẬN HÀNH',
		'items' => array(
			array(
				'cate' => 'KIẾN TRÚC',
				'title' => 'Kiểu dáng hai tầng
đột phá & linh hoạt',
				'desc' => 'MG BOX ứng dụng kiến trúc bo mạch hai tầng (Dual Layer) giúp tùy biến linh hoạt các nhóm cổng I/O theo từng nhu cầu triển khai thực tế của khách hàng doanh nghiệp.',
				'image' => 'products/mg-box/etc-mgbox-key-item01.jpg',
				'even' => false,
			),
			array(
				'cate' => 'CỔNG KẾT NỐI',
				'title' => 'Hỗ trợ đa dạng cổng I/O',
				'desc' => 'Trang bị đầy đủ cổng vào/ra tiện lợi cho cả người vận hành lẫn đội ngũ kỹ thuật khi bảo trì và đi dây gọn gàng, với 6 cổng USB ở tầng 1 và 2 cổng mở rộng ở tầng 2 cùng các tùy chọn Powered USB 12V/24V.',
				'image' => 'products/mg-box/etc-mgbox-key-item02.jpg',
				'even' => true,
			),
			array(
				'cate' => 'ĐỘ BỀN CÔNG NGHIỆP',
				'title' => 'Tối ưu cho máy tính công nghiệp (IPC)',
				'desc' => 'Vận hành trên nền tảng vi xử lý Intel® hiệu suất cao, MG BOX đảm bảo tính ổn định, độ bền bỉ và tin cậy lâu dài, đáp ứng tốt các yêu cầu khắt khe trong vận hành 24/7.',
				'image' => 'products/mg-box/etc-mgbox-key-item03.jpg',
				'even' => false,
			),
		),
	),
	'connectivity' => array(
		'cate' => 'KẾT NỐI',
		'title' => 'Khả năng mở rộng phong phú',
		'desc' => 'Trang bị hệ thống cổng kết nối đa dạng (3 cổng hiển thị, 8 cổng USB, LAN 1GbE + 2.5GbE, COM RS-232/422/485 và bo mạch mở rộng Powered USB), MG BOX tương thích toàn diện với các thiết bị ngoại vi POS và hỗ trợ mở rộng ổ lưu trữ linh hoạt.',
		'bg' => 'products/mg-box/bg-mgbox-fea-connectivity.jpg',
	),
	'applications' => array(
		'title' => 'Ứng dụng triển khai',
		'desc' => 'MG BOX là bộ máy tính nhúng công nghiệp lý tưởng để lắp đặt bên trong hệ thống KDS, Kiosk tự phục vụ, Kiosk tra cứu thông tin DID, máy ATM cũng như thiết bị tự động hóa và điều khiển nhà máy.',
		'items' => array(),
	),
	'proc_rows' => array(
		array(
			'name' => 'MG BOX (TL)',
			'cpu' => 'Intel® Core™ i5-1135G7 / Intel® Core™ i3-1115G4',
		),
		array(
			'name' => 'MG BOX (EL)',
			'cpu' => 'Intel® Celeron® J6412 (Không quạt)',
		),
	),
	'specs' => array(
		array(
			'group' => 'Hệ thống (System)',
			'rows' => array(
				array(
					'key' => 'Vi xử lý (CPU)',
					'val' => '(TL)
Intel® Core® i5-1135G7 (8M Cache, 2.4/4.20 GHz(Burst), 4 Cores)
Intel® Core® i3-1115G4 (6M Cache, 3.0/4.10 GHz(Burst), 2 Cores)
(EL)
Intel® Celeron® J6412 (1.5M Cache, 2.0/2.60 GHz(Burst), 4 Cores), Fanless',
				),
				array(
					'key' => 'Chipset',
					'val' => '(TL)
Intel® Tiger Lake
(EL)
Intel® Elkhart Lake',
				),
				array(
					'key' => 'Bộ nhớ (RAM)',
					'val' => '4GB Standard, DDR4 3200 MT/s, 2 x SODIMM Sockets (Max. 64GB)',
				),
				array(
					'key' => 'Lưu trữ (Storage)',
					'val' => '1 x NVMe M.2 2242 / 1 x NVMe M.2 2280 / 2 x M.2 SATA 2242
* Mặc định nhà máy : 1 x NVMe M.2 2242 128GB',
				),
				array(
					'key' => 'Hỗ trợ RAID',
					'val' => '(TL)
* RAID 0.1
(EL) : -',
				),
				array(
					'key' => 'Hệ điều hành',
					'val' => 'Windows 10 IoT Enterprise LTSC',
				),
				array(
					'key' => 'Âm thanh (Audio)',
					'val' => 'HD Audio Codec',
				),
			),
		),
		array(
			'group' => 'Cổng kết nối (Interface)',
			'rows' => array(
				array(
					'key' => 'Cổng hiển thị',
					'val' => '3 x Displayport (2 x HDMI, 1 x USB-C (DP Alt-mode))',
				),
				array(
					'key' => 'Cổng USB',
					'val' => '8, Front 2 (2 x USB 2.0), Rear 6 (3 x USB 2.0, 2 x USB 3.0, 1 x USB-C)',
				),
				array(
					'key' => 'Cổng Serial (COM)',
					'val' => '1, COM1 RJ45, with DTR/12V Power Output on Pin6, Bios : Can select RS-232/RS-422/RS-485, Bios (Default : RS-232)
\'EXT I/O Sub board Tùy chọn (Select one)
- EXT 2U5C
2 x USB (1 x 12V Powered USB, 1 x 24V Powered USB)
5 x Serial (1 x DSUB9, with RI/12V/5V Power Output on Pin9, Bios, 4 x RJ45, Full Signal)
- EXT 3U4C
3 x USB (2 x 12V Powered USB, 1 x 24V Powered USB)
4 x Serial (4 x RJ45, Full Signal)
1 x Cash Drawer (RJ11)
- EXT 4U4C
4 x USB (3 x 12V Powered USB, 1 x 24V Powered USB)
4 x Serial (4 x RJ45, Full Signal)',
				),
				array(
					'key' => 'Cổng mạng LAN',
					'val' => '1 x 1 Gigabit Ethernet(RJ-45)
1 x 2.5 Gigabit Ethernet(RJ-45)',
				),
				array(
					'key' => 'Âm thanh (Audio)',
					'val' => '1 x Line-out',
				),
				array(
					'key' => 'Cổng nguồn DC-IN',
					'val' => '3 Pin DIN Jack',
				),
				array(
					'key' => 'Khe cắm mở rộng',
					'val' => 'Mini PCIe',
				),
			),
		),
		array(
			'group' => 'Nguồn điện (Power)',
			'rows' => array(
				array(
					'key' => 'Nguồn điện',
					'val' => 'Adapter 24V, 6.35A',
				),
			),
		),
		array(
			'group' => 'Vật lý & Môi trường (Physical & Environmental)',
			'rows' => array(
				array(
					'key' => 'Nhiệt độ hoạt động',
					'val' => '0 ℃ ~ 60 ℃ at 10% ~ 80% độ ẩm',
				),
				array(
					'key' => 'Nhiệt độ bảo quản',
					'val' => '-20℃ ~ 80℃ at 10% ~ 90% độ ẩm',
				),
				array(
					'key' => 'Kích thước (R x S x C)',
					'val' => '209 x 57 x 193(mm), 8.2 x 2.2 x 7.6(in)',
				),
				array(
					'key' => 'Kích thước đóng gói',
					'val' => '340 x 220 x 80(mm), 13.4 x 8.7 x 3.1(in)',
				),
				array(
					'key' => 'Trọng lượng tịnh',
					'val' => '1,090g, 2.4 lbs',
				),
				array(
					'key' => 'Trọng lượng đóng gói',
					'val' => '2.8kg, 6.17 lbs',
				),
				array(
					'key' => 'Chứng nhận tiêu chuẩn',
					'val' => 'CE, FCC, KC',
				),
				array(
					'key' => 'Màu sắc',
					'val' => 'Theo cấu hình dự án',
				),
			),
		),
		array(
			'group' => 'Tùy chọn & Ngoại vi (Options & Peripherals)',
			'rows' => array(
				array(
					'key' => 'Cổng hiển thị',
					'val' => 'Theo cấu hình dự án',
				),
				array(
					'key' => 'Lưu trữ (Storage)',
					'val' => 'NVMe M.2 128G',
				),
				array(
					'key' => 'Giá treo tường VESA',
					'val' => 'VESA-Compatible, 100 x 100 (mm)',
				),
				array(
					'key' => 'Cáp chuyển đổi Serial',
					'val' => 'RJ-45 to D-sub 9',
				),
				array(
					'key' => 'Kết nối Wi-Fi',
					'val' => 'M.2 for WiFi/BT',
				),
				array(
					'key' => 'Kết nối Bluetooth',
					'val' => 'M.2 for WiFi/BT',
				),
			),
		),
	),
);
