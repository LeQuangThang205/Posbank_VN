<?php
/**
 * Dữ liệu Landing Page 1:1 posbank.com (đã Việt hóa 100%) cho PLU-KEYBOARD.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'slug' => 'plu-keyboard',
	'css_class' => 'plu-keyboard',
	'model' => 'PLU-KEYBOARD',
	'cat_label' => 'THIẾT BỊ NGOẠI VI',
	'cat_icon' => 'assets/image/ico/ico-hardware-list03.png',
	'datasheet_url' => '',
	'datasheet_title' => 'Tài liệu thông số Bàn phím lập trình PLU POSBANK',
	'datasheet_desc' => 'Thông tin kỹ thuật cho bàn phím lập trình chuyên dụng PLU-KEYBOARD chính hãng POSBANK.',
	'datasheet_date' => '01/03/2026',
	'hero' => array(
		'title' => 'BÀN PHÍM LẬP TRÌNH PLU',
		'desc' => 'Bàn phím lập trình PLU-KEYBOARD chính hãng POSBANK giúp tăng tốc tối đa thao tác thanh toán tại siêu thị và chuỗi bán lẻ lưu lượng cao. Hỗ trợ gán phím tắt mã hàng linh hoạt, tùy chọn tích hợp đầu đọc thẻ từ MSR và ổ khóa phân quyền quản trị an toàn.',
		'bg' => 'products/plu-keyboard/bg-fea-intro-plu-keyboard.jpg',
	),
	'versatile' => array(
		'slogan' => 'LẬP TRÌNH LINH HOẠT · BỀN BỈ · TỐI ƯU TỐC ĐỘ THU NGÂN',
		'desc' => '',
		'items' => array(
			array(
				'icon' => 'assets/image/ico/ico-versatile-list02.png',
				'label' => 'Gán phím tắt PLU linh hoạt<br>cho từng nhóm hàng hóa',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list03.png',
				'label' => 'Hỗ trợ tích hợp đầu đọc<br>thẻ từ MSR (tùy chọn)',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-cash-drawer-list14.png',
				'label' => 'Ổ khóa phân quyền đa chế độ<br>kiểm soát chặt chẽ thu ngân',
			),
			array(
				'icon' => 'assets/image/ico/ico-versatile-list07.png',
				'label' => 'Kết nối USB tiêu chuẩn<br>tương thích mọi máy POS',
			),
		),
	),
	'design' => array(
		'title' => 'THIẾT KẾ & ỨNG DỤNG',
		'headline' => 'Chuyên biệt cho quầy thanh toán tốc độ cao',
		'paragraphs' => array(
			'Các phím bấm cơ học độ nảy tốt, nắp phím trong suốt cho phép thay nhãn nhận diện mặt hàng dễ dàng. Thiết kế chắc chắn, chống bụi bẩn và tràn nước nhẹ, lý tưởng cho siêu thị, đại siêu thị và cửa hàng thực phẩm tươi sống.',
		),
		'image' => 'products/etc-all-list-plu-keyboard.jpg',
	),
	'proc_rows' => array(),
	'specs' => array(
		array(
			'group' => 'Chức năng lập trình (Programmable)',
			'rows' => array(
				array(
					'key' => 'Lập trình phím',
					'val' => 'Hỗ trợ gán mã phím tắt (PLU / Macro) nhiều lớp theo nghiệp vụ thu ngân',
				),
				array(
					'key' => 'Nắp phím',
					'val' => 'Nắp phím trong suốt dễ thay giấy ghi chú tên mặt hàng, hỗ trợ phím đơn & phím đôi',
				),
			),
		),
		array(
			'group' => 'Bảo mật & Tùy chọn (Security & Options)',
			'rows' => array(
				array(
					'key' => 'Ổ khóa phân quyền',
					'val' => 'Ổ khóa nhiều chế độ phân quyền (Thu ngân / Quản lý / Thiết lập)',
				),
				array(
					'key' => 'Đầu đọc thẻ MSR',
					'val' => 'Tùy chọn tích hợp đầu đọc thẻ từ chuẩn ISO 7811 (Track 1/2/3)',
				),
			),
		),
		array(
			'group' => 'Giao tiếp (Interface)',
			'rows' => array(
				array(
					'key' => 'Cổng kết nối',
					'val' => 'USB tiêu chuẩn',
				),
				array(
					'key' => 'Hệ điều hành tương thích',
					'val' => 'Windows, Linux',
				),
			),
		),
		array(
			'group' => 'Vật lý & Độ bền (Physical)',
			'rows' => array(
				array(
					'key' => 'Độ bền phím bấm',
					'val' => 'Thiết kế chịu cường độ bấm cao tại quầy siêu thị 24/7',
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
					'val' => 'Siêu thị, Đại siêu thị, Cửa hàng tiện lợi, Hệ thống bán lẻ POS kết hợp Box PC',
				),
			),
		),
	),
);
