<?php
/**
 * POSBANK Việt Nam – Custom Post Types & Taxonomies
 *
 * - posbank_product    : Sản phẩm (lưu trong theme, quản trị độc lập trong WP Admin)
 * - posbank_news       : Tin tức & Sự kiện
 * - posbank_lead       : Yêu cầu tư vấn / báo giá (lưu từ form Liên hệ)
 * - posbank_download   : Trung tâm tải về (private, quản trị trong Admin)
 * - posbank_faq        : Câu hỏi thường gặp (private, quản trị trong Admin)
 * - posbank_case_study : Dự án tiêu biểu / Case Study (/du-an/)
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Đăng ký các post type & taxonomy.
 */
function posbank_vn_register_content() {

	/* -----------------------------------------------------------------
	 * Sản phẩm
	 * ----------------------------------------------------------------- */
	register_post_type(
		'posbank_product',
		array(
			'labels'        => array(
				'name'               => 'Sản phẩm',
				'singular_name'      => 'Sản phẩm',
				'menu_name'          => 'Sản phẩm POSBANK',
				'add_new'            => 'Thêm sản phẩm',
				'add_new_item'       => 'Thêm sản phẩm mới',
				'edit_item'          => 'Chỉnh sửa sản phẩm',
				'new_item'           => 'Sản phẩm mới',
				'view_item'          => 'Xem sản phẩm',
				'view_items'         => 'Xem danh sách sản phẩm',
				'search_items'       => 'Tìm kiếm sản phẩm',
				'not_found'          => 'Không tìm thấy sản phẩm nào.',
				'not_found_in_trash' => 'Không có sản phẩm nào trong thùng rác.',
				'all_items'          => 'Tất cả sản phẩm',
				'archives'           => 'Danh sách sản phẩm',
				'attributes'         => 'Thuộc tính sản phẩm',
				'insert_into_item'   => 'Chèn vào sản phẩm',
				'uploaded_to_this_item' => 'Tệp đã tải lên sản phẩm này',
			),
			'public'        => true,
			'has_archive'   => 'san-pham',
			'rewrite'       => array(
				'slug'       => 'san-pham',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-screenoptions',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		'posbank_product_cat',
		'posbank_product',
		array(
			'labels'            => array(
				'name'              => 'Danh mục sản phẩm',
				'singular_name'     => 'Danh mục sản phẩm',
				'menu_name'         => 'Danh mục sản phẩm',
				'all_items'         => 'Tất cả danh mục',
				'edit_item'         => 'Sửa danh mục',
				'view_item'         => 'Xem danh mục',
				'update_item'       => 'Cập nhật danh mục',
				'add_new_item'      => 'Thêm danh mục mới',
				'new_item_name'     => 'Tên danh mục mới',
				'parent_item'       => 'Danh mục cha',
				'parent_item_colon' => 'Danh mục cha:',
				'search_items'      => 'Tìm danh mục',
				'not_found'         => 'Chưa có danh mục nào.',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'danh-muc-san-pham',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'posbank_product_series',
		'posbank_product',
		array(
			'labels'            => array(
				'name'                       => 'Dòng sản phẩm (Series)',
				'singular_name'              => 'Dòng sản phẩm',
				'menu_name'                  => 'Dòng sản phẩm (Series)',
				'all_items'                  => 'Tất cả dòng sản phẩm',
				'edit_item'                  => 'Sửa dòng sản phẩm',
				'view_item'                  => 'Xem dòng sản phẩm',
				'update_item'                => 'Cập nhật dòng sản phẩm',
				'add_new_item'               => 'Thêm dòng sản phẩm mới',
				'new_item_name'              => 'Tên dòng sản phẩm mới',
				'search_items'               => 'Tìm dòng sản phẩm',
				'popular_items'              => 'Dòng sản phẩm phổ biến',
				'separate_items_with_commas' => 'Phân tách bằng dấu phẩy',
				'add_or_remove_items'        => 'Thêm hoặc xoá dòng sản phẩm',
				'choose_from_most_used'      => 'Chọn từ các dòng hay dùng',
				'not_found'                  => 'Chưa có dòng sản phẩm nào.',
			),
			'public'            => true,
			'hierarchical'      => false,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'dong-san-pham',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'posbank_product_os',
		'posbank_product',
		array(
			'labels'            => array(
				'name'                       => 'Hệ điều hành',
				'singular_name'              => 'Hệ điều hành',
				'menu_name'                  => 'Hệ điều hành',
				'all_items'                  => 'Tất cả hệ điều hành',
				'edit_item'                  => 'Sửa hệ điều hành',
				'view_item'                  => 'Xem hệ điều hành',
				'update_item'                => 'Cập nhật hệ điều hành',
				'add_new_item'               => 'Thêm hệ điều hành mới',
				'new_item_name'              => 'Tên hệ điều hành mới',
				'search_items'               => 'Tìm hệ điều hành',
				'separate_items_with_commas' => 'Phân tách bằng dấu phẩy',
				'not_found'                  => 'Chưa có hệ điều hành nào.',
			),
			'public'            => true,
			'hierarchical'      => false,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'he-dieu-hanh',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'posbank_product_badge',
		'posbank_product',
		array(
			'labels'            => array(
				'name'                       => 'Nhãn nổi bật (Badge)',
				'singular_name'              => 'Nhãn nổi bật',
				'menu_name'                  => 'Nhãn nổi bật (Badge)',
				'all_items'                  => 'Tất cả nhãn',
				'edit_item'                  => 'Sửa nhãn',
				'update_item'                => 'Cập nhật nhãn',
				'add_new_item'               => 'Thêm nhãn mới',
				'new_item_name'              => 'Tên nhãn mới (VD: NEW, BEST, OEM-ODM)',
				'search_items'               => 'Tìm nhãn',
				'separate_items_with_commas' => 'Phân tách bằng dấu phẩy',
				'not_found'                  => 'Chưa có nhãn nào.',
			),
			'public'            => false,
			'show_ui'           => true,
			'hierarchical'      => false,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => false,
		)
	);

	/* -----------------------------------------------------------------
	 * Tin tức
	 * ----------------------------------------------------------------- */
	register_post_type(
		'posbank_news',
		array(
			'labels'        => array(
				'name'               => 'Tin tức',
				'singular_name'      => 'Tin tức',
				'menu_name'          => 'Tin tức & Dự án',
				'add_new'            => 'Thêm tin tức',
				'add_new_item'       => 'Thêm tin tức mới',
				'edit_item'          => 'Chỉnh sửa tin tức',
				'new_item'           => 'Tin tức mới',
				'view_item'          => 'Xem tin tức',
				'view_items'         => 'Xem danh sách tin tức',
				'search_items'       => 'Tìm kiếm tin tức',
				'not_found'          => 'Không tìm thấy tin tức nào.',
				'not_found_in_trash' => 'Không có tin tức nào trong thùng rác.',
				'all_items'          => 'Tất cả tin tức',
				'archives'           => 'Danh sách tin tức',
			),
			'public'        => true,
			'has_archive'   => 'tin-tuc',
			'rewrite'       => array(
				'slug'       => 'tin-tuc',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-megaphone',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		'posbank_news_cat',
		'posbank_news',
		array(
			'labels'            => array(
				'name'          => 'Danh mục tin tức',
				'singular_name' => 'Danh mục tin tức',
				'menu_name'     => 'Danh mục tin tức',
				'all_items'     => 'Tất cả danh mục',
				'edit_item'     => 'Sửa danh mục',
				'view_item'     => 'Xem danh mục',
				'update_item'   => 'Cập nhật danh mục',
				'add_new_item'  => 'Thêm danh mục mới',
				'new_item_name' => 'Tên danh mục mới',
				'search_items'  => 'Tìm danh mục',
				'not_found'     => 'Chưa có danh mục nào.',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'danh-muc-tin-tuc',
				'with_front' => false,
			),
		)
	);

	/* -----------------------------------------------------------------
	 * Yêu cầu tư vấn (lead) – không public, chỉ hiển thị trong admin
	 * ----------------------------------------------------------------- */
	register_post_type(
		'posbank_lead',
		array(
			'labels'              => array(
				'name'          => 'Yêu cầu tư vấn',
				'singular_name' => 'Yêu cầu tư vấn',
				'menu_name'     => 'Yêu cầu tư vấn',
				'all_items'     => 'Tất cả yêu cầu',
				'edit_item'     => 'Chi tiết yêu cầu',
				'view_item'     => 'Xem yêu cầu',
				'search_items'  => 'Tìm yêu cầu',
				'not_found'     => 'Chưa có yêu cầu tư vấn nào.',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 22,
			'supports'            => array( 'title' ),
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'        => true,
		)
	);

	/* -----------------------------------------------------------------
	 * Trung tâm tải về (download) – không public, hiển thị qua trang /trung-tam-tai-ve/
	 * ----------------------------------------------------------------- */
	register_post_type(
		'posbank_download',
		array(
			'labels'              => array(
				'name'               => 'Tài liệu tải về',
				'singular_name'      => 'Tài liệu',
				'menu_name'          => 'Trung tâm tải về',
				'add_new'            => 'Thêm tài liệu',
				'add_new_item'       => 'Thêm tài liệu mới',
				'edit_item'          => 'Chỉnh sửa tài liệu',
				'new_item'           => 'Tài liệu mới',
				'view_item'          => 'Xem tài liệu',
				'search_items'       => 'Tìm kiếm tài liệu',
				'not_found'          => 'Chưa có tài liệu nào.',
				'not_found_in_trash' => 'Không có tài liệu nào trong thùng rác.',
				'all_items'          => 'Tất cả tài liệu',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-download',
			'menu_position'       => 23,
			'supports'            => array( 'title' ),
		)
	);

	register_taxonomy(
		'posbank_download_type',
		'posbank_download',
		array(
			'labels'            => array(
				'name'              => 'Loại tài liệu',
				'singular_name'     => 'Loại tài liệu',
				'menu_name'         => 'Loại tài liệu',
				'all_items'         => 'Tất cả loại tài liệu',
				'edit_item'         => 'Sửa loại tài liệu',
				'view_item'         => 'Xem loại tài liệu',
				'update_item'       => 'Cập nhật loại tài liệu',
				'add_new_item'      => 'Thêm loại tài liệu mới',
				'new_item_name'     => 'Tên loại tài liệu mới',
				'parent_item'       => 'Loại cha',
				'parent_item_colon' => 'Loại cha:',
				'search_items'      => 'Tìm loại tài liệu',
				'not_found'         => 'Chưa có loại tài liệu nào.',
			),
			'public'            => false,
			'show_ui'           => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => false,
		)
	);

	/* -----------------------------------------------------------------
	 * Câu hỏi thường gặp (FAQ) – không public, hiển thị qua trang /faq/
	 * ----------------------------------------------------------------- */
	register_post_type(
		'posbank_faq',
		array(
			'labels'              => array(
				'name'               => 'Câu hỏi thường gặp (FAQ)',
				'singular_name'      => 'Câu hỏi FAQ',
				'menu_name'          => 'Câu hỏi FAQ',
				'add_new'            => 'Thêm câu hỏi',
				'add_new_item'       => 'Thêm câu hỏi mới',
				'edit_item'          => 'Chỉnh sửa câu hỏi',
				'new_item'           => 'Câu hỏi mới',
				'view_item'          => 'Xem câu hỏi',
				'search_items'       => 'Tìm kiếm câu hỏi',
				'not_found'          => 'Chưa có câu hỏi nào.',
				'not_found_in_trash' => 'Không có câu hỏi nào trong thùng rác.',
				'all_items'          => 'Tất cả câu hỏi',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-editor-help',
			'menu_position'       => 24,
			'supports'            => array( 'title', 'editor' ),
		)
	);

	register_taxonomy(
		'posbank_faq_cat',
		'posbank_faq',
		array(
			'labels'            => array(
				'name'              => 'Chủ đề FAQ',
				'singular_name'     => 'Chủ đề FAQ',
				'menu_name'         => 'Chủ đề FAQ',
				'all_items'         => 'Tất cả chủ đề',
				'edit_item'         => 'Sửa chủ đề',
				'view_item'         => 'Xem chủ đề',
				'update_item'       => 'Cập nhật chủ đề',
				'add_new_item'      => 'Thêm chủ đề mới',
				'new_item_name'     => 'Tên chủ đề mới',
				'parent_item'       => 'Chủ đề cha',
				'parent_item_colon' => 'Chủ đề cha:',
				'search_items'      => 'Tìm chủ đề',
				'not_found'         => 'Chưa có chủ đề nào.',
			),
			'public'            => false,
			'show_ui'           => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => false,
		)
	);

	/* -----------------------------------------------------------------
	 * Dự án tiêu biểu (Case Study) – public, slug /du-an/
	 * ----------------------------------------------------------------- */
	register_post_type(
		'posbank_case_study',
		array(
			'labels'        => array(
				'name'               => 'Dự án tiêu biểu',
				'singular_name'      => 'Dự án tiêu biểu',
				'menu_name'          => 'Dự án tiêu biểu',
				'add_new'            => 'Thêm dự án',
				'add_new_item'       => 'Thêm dự án mới',
				'edit_item'          => 'Chỉnh sửa dự án',
				'new_item'           => 'Dự án mới',
				'view_item'          => 'Xem dự án',
				'view_items'         => 'Xem danh sách dự án',
				'search_items'       => 'Tìm kiếm dự án',
				'not_found'          => 'Chưa có dự án nào.',
				'not_found_in_trash' => 'Không có dự án nào trong thùng rác.',
				'all_items'          => 'Tất cả dự án',
				'archives'           => 'Danh sách dự án tiêu biểu',
			),
			'public'        => true,
			'has_archive'   => 'du-an',
			'rewrite'       => array(
				'slug'       => 'du-an',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-portfolio',
			'menu_position' => 25,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		'posbank_case_industry',
		'posbank_case_study',
		array(
			'labels'            => array(
				'name'              => 'Ngành hàng',
				'singular_name'     => 'Ngành hàng',
				'menu_name'         => 'Ngành hàng',
				'all_items'         => 'Tất cả ngành hàng',
				'edit_item'         => 'Sửa ngành hàng',
				'view_item'         => 'Xem ngành hàng',
				'update_item'       => 'Cập nhật ngành hàng',
				'add_new_item'      => 'Thêm ngành hàng mới',
				'new_item_name'     => 'Tên ngành hàng mới',
				'parent_item'       => 'Ngành cha',
				'parent_item_colon' => 'Ngành cha:',
				'search_items'      => 'Tìm ngành hàng',
				'not_found'         => 'Chưa có ngành hàng nào.',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'nganh-hang-du-an',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'posbank_vn_register_content' );

/**
 * Bật rewrite cho taxonomy sản phẩm/tin tức khi cần (gọi khi kích hoạt theme).
 */
function posbank_vn_flush_rewrites() {
	posbank_vn_register_content();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'posbank_vn_flush_rewrites' );
