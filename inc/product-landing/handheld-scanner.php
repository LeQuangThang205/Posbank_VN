<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho HANDHELD SCANNER.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'handheld-scanner',
	'css_class' => 'handheld-scanner',
	'model' => 'HANDHELD SCANNER',
	'cat_label' => 'THIẾT BỊ NGOẠI VI',
	'cat_icon' => 'assets/image/ico/ico-hardware-list03.png',
	'datasheet_url' => '',
	'datasheet_title' => 'Tài liệu thông số Máy quét mã vạch cầm tay POSBANK',
	'datasheet_desc' => 'Thông tin kỹ thuật cho dòng máy quét mã vạch cầm tay chính hãng POSBANK.',
	'datasheet_date' => '01/03/2026',
	'hero' => array(
		'title' => 'MÁY QUÉT MÃ VẠCH CẦM TAY',
		'desc' => 'Máy quét mã vạch cầm tay chính hãng POSBANK sở hữu thiết kế công thái học vừa tay, tốc độ giải mã 1D & 2D cực nhanh ngay cả trên màn hình điện thoại hoặc tem nhãn bị mờ, kết nối Plug & Play tiện lợi với toàn bộ hệ sinh thái POS và Kiosk POSBANK.',
		'bg' => 'products/handheld-scanner/bg-fea-intro-handheld-scanner.jpg',
	),
	'versatile' => array(
		'slogan' => 'QUÉT NHANH · CHÍNH XÁC · THIẾT KẾ CÔNG THÁI HỌC',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-list02.png',
				'label' => 'Giải mã nhạy cả mã vạch<br>1D và 2D (QR Code, PDF417)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list03.png',
				'label' => 'Đọc tốt mã trên giấy<br>và màn hình điện thoại',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list07.png',
				'label' => 'Kết nối USB Plug & Play<br>không cần cài đặt phức tạp',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list08.png',
				'label' => 'Tùy chọn chân đế rảnh tay<br>tự động cảm biến quét',
			),
		),
	),
	'design' => array(
		'title' => 'THIẾT KẾ & ỨNG DỤNG',
		'headline' => 'Gọn nhẹ, bền bỉ cho thu ngân & kiểm kho',
		'paragraphs' => array(
			'Tay cầm công thái học giảm mỏi khi quét hàng hóa liên tục suốt ca làm việc. Khung vỏ chống va đập tốt, đồng bộ màu sắc và kiểu dáng hiện đại cùng máy POS POSBANK tại quầy bán lẻ, siêu thị mini, nhà thuốc và kho vận.',
		),
		'image' => 'products/etc-all-list-handheld-scanner.jpg',
	),
	'proc_rows' => array(),
	'specs' => array(
		array(
			'group' => 'Khả năng giải mã (Decoding)',
			'rows' => array(
				array(
					'key' => 'Loại mã vạch hỗ trợ',
					'val' => '1D (EAN-13, EAN-8, UPC-A, UPC-E, Code 128, Code 39, ITF...) & 2D (QR Code, Data Matrix, PDF417)',
				),
				array(
					'key' => 'Nguồn đọc',
					'val' => 'Đọc mượt trên tem nhãn giấy, thẻ thành viên và màn hình điện thoại thông minh',
				),
			),
		),
		array(
			'group' => 'Giao tiếp (Interface)',
			'rows' => array(
				array(
					'key' => 'Cổng kết nối',
					'val' => 'USB HID / USB Virtual COM (Plug & Play)',
				),
				array(
					'key' => 'Hệ điều hành tương thích',
					'val' => 'Windows, Android, Linux',
				),
			),
		),
		array(
			'group' => 'Chế độ hoạt động (Operation)',
			'rows' => array(
				array(
					'key' => 'Chế độ quét',
					'val' => 'Nhấn nút thủ công hoặc quét tự động rảnh tay khi đặt trên chân đế',
				),
				array(
					'key' => 'Tín hiệu báo',
					'val' => 'Đèn LED hiển thị trạng thái & còi bíp xác nhận đọc thành công',
				),
			),
		),
		array(
			'group' => 'Vật lý & Độ bền (Physical)',
			'rows' => array(
				array(
					'key' => 'Thiết kế',
					'val' => 'Cầm tay công thái học gọn nhẹ, chống va đập chuẩn thương mại',
				),
				array(
					'key' => 'Màu sắc',
					'val' => 'Đen tiêu chuẩn POSBANK',
				),
			),
		),
		array(
			'group' => 'Ứng dụng (Applications)',
			'rows' => array(
				array(
					'key' => 'Lĩnh vực phù hợp',
					'val' => 'Quầy thu ngân siêu thị, cửa hàng bán lẻ, nhà thuốc, quét mã voucher/thanh toán QR tại chuỗi F&B',
				),
			),
		),
	),
);
