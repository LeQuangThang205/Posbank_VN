<?php
/**
 * POSBANK Việt Nam – Khai báo ACF Free Field Groups bằng code.
 *
 * Tương thích 100% với Advanced Custom Fields (ACF) bản miễn phí:
 * chỉ sử dụng text, textarea, number, url, true_false, date_picker,
 * image, file, group, relationship, taxonomy.
 * KHÔNG dùng Repeater, Gallery, Flexible Content, Clone hay Options Page của bản Pro.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Đăng ký các Field Groups cho posbank_product, posbank_download,
 * posbank_faq và posbank_case_study.
 */
function posbank_vn_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	/* -----------------------------------------------------------------
	 * Group 1: Chi tiết Sản phẩm POSBANK (posbank_product)
	 * ----------------------------------------------------------------- */
	$gallery_sub_fields = array();
	for ( $i = 1; $i <= 5; $i++ ) {
		$gallery_sub_fields[] = array(
			'key'           => 'field_pbvn_pb_gallery_img_' . $i,
			'label'         => 'Ảnh phụ ' . $i,
			'name'          => 'img_' . $i,
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'thumbnail',
			'library'       => 'all',
			'wrapper'       => array( 'width' => '20' ),
		);
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_pbvn_product',
			'title'                 => 'Chi tiết Sản phẩm POSBANK',
			'fields'                => array(
				array(
					'key'          => 'field_pbvn_pb_model_code',
					'label'        => 'Mã model',
					'name'         => 'pb_model_code',
					'type'         => 'text',
					'instructions' => 'VD: FORGED 1560, MAZIC PRIME 1560, KDS 2700...',
					'placeholder'  => 'VD: FORGED 1560',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_pbvn_pb_sort_order',
					'label'         => 'Thứ tự ưu tiên',
					'name'          => 'pb_sort_order',
					'type'          => 'number',
					'instructions'  => 'Số nhỏ hơn sẽ hiển thị trước trong danh mục.',
					'default_value' => 100,
					'min'           => 0,
					'step'          => 1,
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_pbvn_pb_short_desc',
					'label'        => 'Mô tả ngắn',
					'name'         => 'pb_short_desc',
					'type'         => 'textarea',
					'instructions' => '2–3 dòng tóm tắt hiển thị trên thẻ sản phẩm và đầu trang chi tiết.',
					'rows'         => 3,
				),
				array(
					'key'          => 'field_pbvn_pb_highlights',
					'label'        => 'Điểm mạnh nổi bật (Icon)',
					'name'         => 'pb_highlights',
					'type'         => 'textarea',
					'instructions' => 'Mỗi dòng theo định dạng: Tên icon | Nội dung ngắn (VD: ico-versatile-list99.png | Thân nhôm đúc nguyên khối).',
					'rows'         => 5,
					'placeholder'  => "ico-versatile-list99.png | Thân nhôm đúc nguyên khối\nico-versatile-list52.png | Bộ xử lý Intel thế hệ 13",
				),
				array(
					'key'          => 'field_pbvn_pb_display_metrics',
					'label'        => 'Chỉ số màn hình nổi bật (4 thẻ)',
					'name'         => 'pb_display_metrics',
					'type'         => 'textarea',
					'instructions' => 'Mỗi dòng: Giá trị lớn | Nhãn phụ (VD: 15.6" | Màn hình cảm ứng điện dung đa điểm).',
					'rows'         => 4,
					'placeholder'  => "15.6\" | Màn hình cảm ứng điện dung đa điểm\n300 cd/m² | Độ sáng hiển thị rõ nét\n1920 x 1080 | Độ phân giải sắc nét Full HD\nĐộ cứng 7H | Kính cường lực chống xước",
				),
				array(
					'key'          => 'field_pbvn_pb_cpu_variants',
					'label'        => 'Các phiên bản cấu hình vi xử lý',
					'name'         => 'pb_cpu_variants',
					'type'         => 'textarea',
					'instructions' => 'Mỗi dòng: Mã phiên bản | Thông số vi xử lý (VD: MAZIC PRIME-1560 RL | Intel Core i3-1315U / i5-1335U).',
					'rows'         => 4,
					'placeholder'  => "MAZIC PRIME-1560 RL | Intel Core i3-1315U / i5-1335U\nMAZIC PRIME-1560 AL | Intel Core i3-1215U / i5-1235U",
				),
				array(
					'key'          => 'field_pbvn_pb_applications',
					'label'        => 'Kiểu lắp đặt & Ứng dụng',
					'name'         => 'pb_applications',
					'type'         => 'textarea',
					'instructions' => 'Mỗi dòng: Tiêu đề | Mô tả ngắn (VD: Đặt tại quầy thu ngân | Phù hợp chuỗi bán lẻ & nhà hàng).',
					'rows'         => 4,
					'placeholder'  => "Đặt tại quầy thu ngân | Phù hợp chuỗi bán lẻ & nhà hàng\nTreo tường linh hoạt | Hỗ trợ ngàm VESA tiêu chuẩn",
				),
				array(
					'key'          => 'field_pbvn_pb_gallery',
					'label'        => 'Thư viện ảnh phụ (tối đa 5 ảnh)',
					'name'         => 'pb_gallery',
					'type'         => 'group',
					'layout'       => 'block',
					'instructions' => 'Ảnh bổ sung bên cạnh Ảnh đại diện sản phẩm.',
					'sub_fields'   => $gallery_sub_fields,
				),
				array(
					'key'           => 'field_pbvn_pb_datasheet_file',
					'label'         => 'Tệp thông số kỹ thuật (PDF)',
					'name'          => 'pb_datasheet_file',
					'type'          => 'file',
					'instructions'  => 'Tải lên tệp PDF thông số kỹ thuật để gắn vào nút Tải thông số kỹ thuật trên trang chi tiết.',
					'return_format' => 'array',
					'library'       => 'all',
					'mime_types'    => 'pdf',
				),
				array(
					'key'          => 'field_pbvn_pb_spec_system',
					'label'        => 'Thông số — Hệ thống',
					'name'         => 'pb_spec_system',
					'type'         => 'textarea',
					'instructions' => 'Mỗi dòng theo định dạng: Nhãn | Bản 1 | Bản 2 (VD: Bộ vi xử lý | Intel Core i5 thế hệ 13 | Intel Core i3 thế hệ 13).',
					'rows'         => 5,
				),
				array(
					'key'          => 'field_pbvn_pb_spec_display',
					'label'        => 'Thông số — Màn hình',
					'name'         => 'pb_spec_display',
					'type'         => 'textarea',
					'instructions' => 'Mỗi dòng theo định dạng: Nhãn | Bản 1 | Bản 2.',
					'rows'         => 5,
				),
				array(
					'key'          => 'field_pbvn_pb_spec_interface',
					'label'        => 'Thông số — Cổng kết nối',
					'name'         => 'pb_spec_interface',
					'type'         => 'textarea',
					'instructions' => 'Mỗi dòng theo định dạng: Nhãn | Bản 1 | Bản 2.',
					'rows'         => 5,
				),
				array(
					'key'          => 'field_pbvn_pb_spec_power',
					'label'        => 'Thông số — Nguồn điện',
					'name'         => 'pb_spec_power',
					'type'         => 'textarea',
					'instructions' => 'Mỗi dòng theo định dạng: Nhãn | Bản 1 | Bản 2.',
					'rows'         => 3,
				),
				array(
					'key'          => 'field_pbvn_pb_spec_physical',
					'label'        => 'Thông số — Vật lý & Môi trường',
					'name'         => 'pb_spec_physical',
					'type'         => 'textarea',
					'instructions' => 'Mỗi dòng theo định dạng: Nhãn | Bản 1 | Bản 2.',
					'rows'         => 5,
				),
				array(
					'key'          => 'field_pbvn_pb_spec_options',
					'label'        => 'Thông số — Tùy chọn & Ngoại vi',
					'name'         => 'pb_spec_options',
					'type'         => 'textarea',
					'instructions' => 'Mỗi dòng theo định dạng: Nhãn | Bản 1 | Bản 2.',
					'rows'         => 5,
				),
				array(
					'key'           => 'field_pbvn_pb_related_downloads',
					'label'         => 'Tài liệu liên quan',
					'name'          => 'pb_related_downloads',
					'type'          => 'relationship',
					'instructions'  => 'Chọn các tài liệu từ Trung tâm tải về để hiển thị tại Tab Tài liệu.',
					'post_type'     => array( 'posbank_download' ),
					'filters'       => array( 'search', 'taxonomy' ),
					'return_format' => 'id',
				),
				array(
					'key'           => 'field_pbvn_pb_related_products',
					'label'         => 'Sản phẩm / Phụ kiện gợi ý',
					'name'          => 'pb_related_products',
					'type'          => 'relationship',
					'instructions'  => 'Chọn tối đa 4 sản phẩm liên quan hiển thị cuối trang chi tiết.',
					'post_type'     => array( 'posbank_product' ),
					'filters'       => array( 'search', 'taxonomy' ),
					'max'           => 4,
					'return_format' => 'id',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'posbank_product',
					),
				),
			),
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);

	/* -----------------------------------------------------------------
	 * Group 2: Thông tin Tài liệu (posbank_download)
	 * ----------------------------------------------------------------- */
	acf_add_local_field_group(
		array(
			'key'                   => 'group_pbvn_download',
			'title'                 => 'Thông tin Tài liệu',
			'fields'                => array(
				array(
					'key'           => 'field_pbvn_dl_product_category',
					'label'         => 'Danh mục sản phẩm áp dụng',
					'name'          => 'dl_product_category',
					'type'          => 'taxonomy',
					'instructions'  => 'Chọn một hoặc nhiều nhóm sản phẩm để phục vụ bộ lọc 3 cấp tại Trung tâm tải về.',
					'taxonomy'      => 'posbank_product_cat',
					'field_type'    => 'multi_select',
					'return_format' => 'id',
					'add_term'      => 0,
					'save_terms'    => 0,
					'load_terms'    => 0,
					'multiple'      => 1,
					'allow_null'    => 1,
				),
				array(
					'key'           => 'field_pbvn_dl_products',
					'label'         => 'Sản phẩm / Model áp dụng',
					'name'          => 'dl_products',
					'type'          => 'relationship',
					'post_type'     => array( 'posbank_product' ),
					'filters'       => array( 'search', 'taxonomy' ),
					'return_format' => 'id',
				),
				array(
					'key'         => 'field_pbvn_dl_version',
					'label'       => 'Phiên bản (Version)',
					'name'        => 'dl_version',
					'type'        => 'text',
					'placeholder' => 'VD: v1.2, Rev 2.0...',
					'wrapper'     => array( 'width' => '50' ),
				),
				array(
					'key'            => 'field_pbvn_dl_release_date',
					'label'          => 'Ngày phát hành',
					'name'           => 'dl_release_date',
					'type'           => 'date_picker',
					'display_format' => 'd/m/Y',
					'return_format'  => 'd/m/Y',
					'first_day'      => 1,
					'wrapper'        => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_pbvn_dl_file_upload',
					'label'         => 'Tải file lên (PDF, ZIP, Driver...)',
					'name'          => 'dl_file_upload',
					'type'          => 'file',
					'return_format' => 'array',
					'library'       => 'all',
				),
				array(
					'key'          => 'field_pbvn_dl_external_url',
					'label'        => 'Hoặc link ngoài (Google Drive / CDN hãng)',
					'name'         => 'dl_external_url',
					'type'         => 'url',
					'instructions' => 'Ưu tiên dùng cho bộ Driver / Firmware dung lượng lớn.',
					'placeholder'  => 'https://...',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'posbank_download',
					),
				),
			),
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);

	/* -----------------------------------------------------------------
	 * Group 3: Cấu hình FAQ (posbank_faq)
	 * ----------------------------------------------------------------- */
	acf_add_local_field_group(
		array(
			'key'                   => 'group_pbvn_faq',
			'title'                 => 'Cấu hình FAQ',
			'fields'                => array(
				array(
					'key'          => 'field_pbvn_faq_is_top10',
					'label'        => 'Ghim vào Top 10 câu hỏi phổ biến',
					'name'         => 'faq_is_top10',
					'type'         => 'true_false',
					'ui'           => 1,
					'ui_on_text'   => 'Có',
					'ui_off_text'  => 'Không',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_pbvn_faq_order',
					'label'         => 'Thứ tự hiển thị',
					'name'          => 'faq_order',
					'type'          => 'number',
					'instructions'  => 'Số nhỏ hơn sẽ hiển thị trước.',
					'default_value' => 100,
					'min'           => 0,
					'step'          => 1,
					'wrapper'       => array( 'width' => '50' ),
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'posbank_faq',
					),
				),
			),
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);

	/* -----------------------------------------------------------------
	 * Group 4: Thông tin Dự án tiêu biểu (posbank_case_study)
	 * ----------------------------------------------------------------- */
	acf_add_local_field_group(
		array(
			'key'                   => 'group_pbvn_case_study',
			'title'                 => 'Thông tin Dự án',
			'fields'                => array(
				array(
					'key'         => 'field_pbvn_cs_client_name',
					'label'       => 'Tên khách hàng / Thương hiệu',
					'name'        => 'cs_client_name',
					'type'        => 'text',
					'placeholder' => 'VD: Chuỗi cửa hàng ABC...',
					'wrapper'     => array( 'width' => '45' ),
				),
				array(
					'key'         => 'field_pbvn_cs_location',
					'label'       => 'Địa điểm triển khai',
					'name'        => 'cs_location',
					'type'        => 'text',
					'placeholder' => 'VD: Hà Nội / TP. Hồ Chí Minh',
					'wrapper'     => array( 'width' => '35' ),
				),
				array(
					'key'         => 'field_pbvn_cs_year',
					'label'       => 'Năm triển khai',
					'name'        => 'cs_year',
					'type'        => 'text',
					'placeholder' => 'VD: 2026',
					'wrapper'     => array( 'width' => '20' ),
				),
				array(
					'key'           => 'field_pbvn_cs_used_products',
					'label'         => 'Thiết bị POSBANK đã lắp đặt',
					'name'          => 'cs_used_products',
					'type'          => 'relationship',
					'instructions'  => 'Liên kết ngược tới các model sản phẩm POSBANK đã triển khai trong dự án.',
					'post_type'     => array( 'posbank_product' ),
					'filters'       => array( 'search', 'taxonomy' ),
					'return_format' => 'id',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'posbank_case_study',
					),
				),
			),
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
}
add_action( 'acf/init', 'posbank_vn_register_acf_fields' );
