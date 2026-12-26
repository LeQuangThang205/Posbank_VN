<?php
/**
 * POSBANK Việt Nam – Khởi tạo trang & danh mục mặc định một lần.
 *
 * Bảo đảm các đường dẫn trên menu (/ve-posbank/, /ho-tro/, /lien-he/)
 * và các danh mục sản phẩm / tin tức hoạt động ngay trên LocalWP mà không
 * bị lỗi 404. Chỉ chạy một lần theo phiên bản cài đặt, không ghi đè nội dung
 * người dùng đã chỉnh sửa.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'POSBANK_VN_SETUP_VERSION', '1.0.23' );

/**
 * Lưu field ACF an toàn khi auto-seed (hoạt động ngay cả khi ACF chưa nạp hook).
 *
 * @param int    $post_id    ID bài viết.
 * @param string $field_key  ACF field key (field_pbvn_*).
 * @param string $field_name Tên meta/field ACF.
 * @param mixed  $value      Giá trị lưu.
 */
function posbank_vn_setup_save_acf( $post_id, $field_key, $field_name, $value ) {
	if ( function_exists( 'update_field' ) ) {
		update_field( $field_key, $value, $post_id );
		return;
	}
	update_post_meta( $post_id, $field_name, $value );
	update_post_meta( $post_id, '_' . $field_name, $field_key );
}

/**
 * Tạo các trang và danh mục mặc định nếu chưa tồn tại, sau đó flush rewrite rules.
 */
function posbank_vn_maybe_provision() {
	$done_version = get_option( 'pbvn_setup_version', '' );
	if ( POSBANK_VN_SETUP_VERSION === $done_version ) {
		return;
	}

	/* 1. Tạo các trang cốt lõi nếu chưa có */
	$pages = array(
		'iot'        => array(
			'title'    => 'IoT – Hệ thống nhúng',
			'template' => 'page-iot.php',
		),
		'oem-odm'    => array(
			'title'    => 'Thiết kế & Sản xuất theo yêu cầu',
			'template' => 'page-oem-odm.php',
		),
		'mdm'        => array(
			'title'    => 'Quản lý thiết bị từ xa',
			'template' => 'page-mdm.php',
		),
		've-posbank'          => array(
			'title'    => 'Về POSBANK',
			'template' => 'page-ve-posbank.php',
		),
		'gioi-thieu'          => array(
			'title'    => 'Giới thiệu POSBANK & Multimex',
			'template' => 'page-gioi-thieu.php',
		),
		'chung-nhan'          => array(
			'title'    => 'Chứng nhận chất lượng',
			'template' => 'page-chung-nhan.php',
		),
		'linh-vuc-ung-dung'   => array(
			'title'    => 'Lĩnh vực ứng dụng',
			'template' => 'page-linh-vuc-ung-dung.php',
		),
		'phan-phoi-viet-nam'  => array(
			'title'    => 'Phân phối tại Việt Nam',
			'template' => 'page-phan-phoi-viet-nam.php',
		),
		'giai-phap-iot'       => array(
			'title'    => 'Giải pháp IoT',
			'template' => 'page-giai-phap-iot.php',
		),
		'ho-tro'           => array(
			'title'    => 'Hỗ trợ',
			'template' => 'page-ho-tro.php',
		),
		'trung-tam-tai-ve' => array(
			'title'    => 'Trung tâm tải về',
			'template' => 'page-trung-tam-tai-ve.php',
		),
		'faq'              => array(
			'title'    => 'Câu hỏi thường gặp',
			'template' => 'page-faq.php',
		),
		'ho-tro-ky-thuat'  => array(
			'title'    => 'Hỗ trợ kỹ thuật & Bảo hành',
			'template' => 'page-ho-tro-ky-thuat.php',
		),
		'lien-he'             => array(
			'title'    => 'Liên hệ',
			'template' => 'page-lien-he.php',
		),
		'lien-he-bao-gia'     => array(
			'title'    => 'Tư vấn & Báo giá',
			'template' => 'page-lien-he-bao-gia.php',
		),
		'lien-he-ky-thuat'    => array(
			'title'    => 'Hỗ trợ kỹ thuật & Bảo hành',
			'template' => 'page-lien-he-ky-thuat.php',
		),
		'chinh-sach-bao-mat'  => array(
			'title'    => 'Chính sách bảo mật',
			'template' => 'page-chinh-sach-bao-mat.php',
		),
	);

	foreach ( $pages as $slug => $cfg ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $existing ) {
			$page_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $cfg['title'],
					'post_name'    => $slug,
					'post_content' => '',
				),
				true
			);
			if ( ! is_wp_error( $page_id ) && $page_id ) {
				update_post_meta( $page_id, '_wp_page_template', $cfg['template'] );
			}
		} elseif ( 'publish' === $existing->post_status ) {
			$tpl = get_post_meta( $existing->ID, '_wp_page_template', true );
			if ( empty( $tpl ) || 'default' === $tpl ) {
				update_post_meta( $existing->ID, '_wp_page_template', $cfg['template'] );
			}
		}
	}

	/* 2. Khởi tạo & chuẩn hoá 12 danh mục sản phẩm (giữ riêng cả 'pos' và 'all-in-one-pos') */
	if ( taxonomy_exists( 'posbank_product_cat' ) ) {
		foreach ( posbank_vn_product_categories() as $slug => $cat ) {
			$term_check = term_exists( $slug, 'posbank_product_cat' );
			if ( ! $term_check ) {
				wp_insert_term(
					$cat['name'],
					'posbank_product_cat',
					array( 'slug' => $slug )
				);
			} else {
				$cat_id = is_array( $term_check ) ? (int) $term_check['term_id'] : (int) $term_check;
				wp_update_term(
					$cat_id,
					'posbank_product_cat',
					array( 'name' => $cat['name'] )
				);
			}
		}
	}

	if ( taxonomy_exists( 'posbank_news_cat' ) ) {
		foreach ( posbank_vn_news_categories() as $slug => $name ) {
			if ( ! term_exists( $slug, 'posbank_news_cat' ) ) {
				wp_insert_term(
					$name,
					'posbank_news_cat',
					array( 'slug' => $slug )
				);
			}
		}
	}

	if ( taxonomy_exists( 'posbank_download_type' ) && function_exists( 'posbank_vn_download_types' ) ) {
		foreach ( posbank_vn_download_types() as $slug => $name ) {
			$dt_check = term_exists( $slug, 'posbank_download_type' );
			if ( ! $dt_check ) {
				wp_insert_term(
					$name,
					'posbank_download_type',
					array( 'slug' => $slug )
				);
			} else {
				$dt_id = is_array( $dt_check ) ? (int) $dt_check['term_id'] : (int) $dt_check;
				wp_update_term( $dt_id, 'posbank_download_type', array( 'name' => $name ) );
			}
		}
	}

	if ( taxonomy_exists( 'posbank_faq_cat' ) && function_exists( 'posbank_vn_faq_categories' ) ) {
		foreach ( posbank_vn_faq_categories() as $slug => $name ) {
			$fc_check = term_exists( $slug, 'posbank_faq_cat' );
			if ( ! $fc_check ) {
				wp_insert_term(
					$name,
					'posbank_faq_cat',
					array( 'slug' => $slug )
				);
			} else {
				$fc_id = is_array( $fc_check ) ? (int) $fc_check['term_id'] : (int) $fc_check;
				wp_update_term( $fc_id, 'posbank_faq_cat', array( 'name' => $name ) );
			}
		}
	}

	if ( taxonomy_exists( 'posbank_case_industry' ) && function_exists( 'posbank_vn_case_industries' ) ) {
		foreach ( posbank_vn_case_industries() as $slug => $name ) {
			$ci_check = term_exists( $slug, 'posbank_case_industry' );
			if ( ! $ci_check ) {
				wp_insert_term(
					$name,
					'posbank_case_industry',
					array( 'slug' => $slug )
				);
			} else {
				$ci_id = is_array( $ci_check ) ? (int) $ci_check['term_id'] : (int) $ci_check;
				wp_update_term( $ci_id, 'posbank_case_industry', array( 'name' => $name ) );
			}
		}
	}

	/* 3. Seed/enrich sản phẩm chuẩn hãng (chỉ điền field trống, không ghi đè Admin) */
	posbank_vn_maybe_seed_and_enrich_products();

	/* 3b. Seed dữ liệu mẫu có điều kiện cho posbank_download, posbank_faq & posbank_case_study */
	posbank_vn_maybe_seed_support_samples();
	posbank_vn_maybe_seed_case_study_samples();

	/* 3c. Đảm bảo mỗi sản phẩm có tối thiểu 1 Datasheet liên kết hai chiều */
	posbank_vn_maybe_link_product_datasheets();

	/* 3d. Khởi tạo / đồng bộ nhãn tiếng Việt Form 1 (Tư vấn & Báo giá) trong Fluent Forms */
	if ( function_exists( 'posbank_vn_ff_maybe_create_quote_form' ) ) {
		posbank_vn_ff_maybe_create_quote_form( true );
	}

	/* 3e. Đồng bộ Việt hóa toàn diện cho dữ liệu mẫu đã seed trước đó (v1.0.9) */
	posbank_vn_migrate_vietnamese_localization_109();

	/* 3f. Tách riêng danh mục 'pos' (Máy POS) và 'all-in-one-pos' (Máy POS tất cả trong một) (v1.0.10) */
	posbank_vn_migrate_split_pos_category_110();

	/* 3g. Đồng bộ toàn bộ sản phẩm, ảnh thật & thông số chính gốc từ posbank.com (v1.0.11–1.0.12) */
	posbank_vn_migrate_official_catalog_111();

	/* 3h. Dọn 6 model bị hãng ẩn trong comment HTML (v1.0.12) */
	posbank_vn_cleanup_hidden_vendor_models_112();

	/* 3i. Gắn datasheet liên kết hai chiều cho các sản phẩm mới vừa tạo */
	posbank_vn_maybe_link_product_datasheets();

	/* 3j. Đồng bộ 3 địa chỉ Multimex mới vào pbvn_site_settings & 4 bài tin sự kiện chính gốc (v1.0.13) */
	posbank_vn_migrate_sync_official_home_113();

	/* 3k. Đồng bộ ảnh chính gốc từ uploads/case_study/ cho toàn bộ bài posbank_case_study (v1.0.14) */
	posbank_vn_migrate_sync_case_studies_114();

	/* 3l. Đồng bộ dữ liệu Việt hóa 100% chuẩn hãng cho toàn bộ các model trong inc/product-landing/ (v1.0.16) */
	posbank_vn_migrate_official_landings_116();

	/* 4. Làm mới rewrite rules một lần cho cấu trúc URL danh mục & trang */
	flush_rewrite_rules( true );
	update_option( 'pbvn_setup_version', POSBANK_VN_SETUP_VERSION, true );
}
add_action( 'init', 'posbank_vn_maybe_provision', 99 );

/**
 * Seed 4 dự án tiêu biểu mẫu (posbank_case_study) phủ đủ 4 ngành hàng khi CPT có 0 bản ghi.
 */
function posbank_vn_maybe_seed_case_study_samples() {
	if ( ! post_type_exists( 'posbank_case_study' ) ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'posbank_case_study',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $existing ) ) {
		return;
	}

	$all_product_ids = get_posts(
		array(
			'post_type'      => 'posbank_product',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'fields'         => 'ids',
			'orderby'        => 'date',
			'order'          => 'ASC',
		)
	);
	$products_by_cat = array();
	foreach ( $all_product_ids as $pid ) {
		$terms = get_the_terms( (int) $pid, 'posbank_product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$products_by_cat[ $term->slug ][] = (int) $pid;
			}
		}
	}

	$samples = array(
		array(
			'title'    => 'Triển khai đồng bộ máy POS FORGED & hệ thống KDS cho chuỗi nhà hàng tại Hà Nội',
			'industry' => 'fb-nha-hang',
			'client'   => 'Chuỗi Nhà hàng Hương Vị Việt',
			'location' => 'Hà Nội',
			'year'     => '2026',
			'cats'     => array( 'pos', 'all-in-one-pos', 'kds' ),
			'excerpt'  => 'Đồng bộ phần cứng quầy thu ngân và màn hình hiển thị bếp chuẩn chống bụi nước giúp rút ngắn thời gian phục vụ giờ cao điểm.',
			'content'  => '<p><strong>Bối cảnh triển khai:</strong> Với hơn 12 cơ sở tại khu vực nội thành Hà Nội, chuỗi nhà hàng cần một hệ thống phần cứng hoạt động bền bỉ 14–16 giờ/ngày, chống hơi nóng và dầu mỡ tại khu bếp trung tâm.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Multimex Việt Nam tư vấn kết hợp máy tính tiền cảm ứng dòng FORGED và MAZIC PRIME tại quầy thu ngân cùng màn hình bếp KDS chuẩn IP54 tích hợp cấp nguồn PoE gọn gàng.</p><p><strong>Kết quả vận hành:</strong> Giảm đáng kể sai sót truyền đơn giữa quầy và bếp, tối ưu tốc độ ra món và đồng bộ hóa công tác bảo trì trên toàn chuỗi.</p>',
		),
		array(
			'title'    => 'Chuẩn hóa quầy thu ngân cảm ứng cho hệ thống bán lẻ thời trang & mỹ phẩm',
			'industry' => 'ban-le',
			'client'   => 'Hệ thống Thời trang & Mỹ phẩm An Khang',
			'location' => 'TP. Hồ Chí Minh',
			'year'     => '2026',
			'cats'     => array( 'pos', 'all-in-one-pos', 'pos-printer' ),
			'excerpt'  => 'Thiết kế tinh gọn, vận hành êm ái không quạt và đồng bộ thiết bị ngoại vi giúp nâng tầm thẩm mỹ không gian mua sắm hiện đại.',
			'content'  => '<p><strong>Bối cảnh triển khai:</strong> Hệ thống cửa hàng tại các trung tâm thương mại TP.HCM yêu cầu thiết bị POS có ngoại hình sang trọng, giấu dây gọn gàng và tương thích với đầu đọc mã vạch, máy in hóa đơn nhiệt tốc độ cao.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Trang bị đồng loạt máy POS cảm ứng vỏ nhôm đúc không quạt kết hợp máy in hóa đơn nhiệt nhỏ gọn ngay dưới quầy.</p><p><strong>Kết quả vận hành:</strong> Rút ngắn thời gian thanh toán mỗi lượt khách trong các đợt cao điểm khuyến mãi và đảm bảo vận hành ổn định, dễ nâng cấp SSD/RAM khi mở rộng phần mềm.</p>',
		),
		array(
			'title'    => 'Lắp đặt Kiosk tự thanh toán MAZIC K cho chuỗi Siêu thị Mini miền Trung',
			'industry' => 'sieu-thi',
			'client'   => 'Hệ thống Siêu thị Xanh Mart',
			'location' => 'Đà Nẵng',
			'year'     => '2025',
			'cats'     => array( 'kiosk', 'pos-printer' ),
			'excerpt'  => 'Bổ sung làn tự thanh toán nhanh giúp giảm tải cho quầy thu ngân truyền thống và hỗ trợ khách hàng thanh toán không tiền mặt.',
			'content'  => '<p><strong>Bối cảnh triển khai:</strong> Vào khung giờ tan tầm, các siêu thị mini tại Đà Nẵng thường xảy ra tình trạng xếp hàng chờ thanh toán cho các giỏ hàng nhỏ từ 1–5 sản phẩm.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Multimex triển khai cụm Kiosk tự phục vụ MAZIC K tích hợp đầu đọc mã vạch 2D, máy in hóa đơn tích hợp sẵn và giá gắn thiết bị quét mã QR / thẻ ngân hàng.</p><p><strong>Kết quả vận hành:</strong> Giải phóng lưu lượng khách tại quầy chính, mang lại trải nghiệm tự thanh toán hiện đại và tối ưu định biên nhân sự ca tối.</p>',
		),
		array(
			'title'    => 'Hệ thống POS lễ tân & gọi món tại bàn cho tổ hợp Khách sạn – Khu nghỉ dưỡng',
			'industry' => 'khach-san',
			'client'   => 'Tổ hợp Nghỉ dưỡng Biển Xanh',
			'location' => 'Đà Nẵng – Nha Trang',
			'year'     => '2025',
			'cats'     => array( 'pos', 'table-ordering', 'tablet' ),
			'excerpt'  => 'Đồng bộ trải nghiệm dịch vụ từ quầy lễ tân, khu vực nhà hàng tiệc tự chọn đến gọi món tại bàn bằng hệ sinh thái phần cứng POSBANK.',
			'content'  => '<p><strong>Bối cảnh triển khai:</strong> Khu nghỉ dưỡng cần đồng nhất thiết bị phần cứng giữa sảnh nhận phòng, nhà hàng ẩm thực và quầy đồ uống ngoài trời với tiêu chuẩn độ bền cao trong môi trường ven biển.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Lắp đặt máy POS cảm ứng cho lễ tân và thu ngân trung tâm, kết hợp thiết bị gọi món trực tiếp tại bàn và máy tính bảng chuyên dụng cho nhân viên phục vụ.</p><p><strong>Kết quả vận hành:</strong> Tăng tính chuyên nghiệp khi phục vụ du khách, đồng bộ dữ liệu gọi món trực tiếp về bếp và được hỗ trợ kỹ thuật kịp thời qua trung tâm Multimex miền Trung.</p>',
		),
	);

	foreach ( $samples as $item ) {
		$cs_id = wp_insert_post(
			array(
				'post_type'    => 'posbank_case_study',
				'post_status'  => 'publish',
				'post_title'   => $item['title'],
				'post_excerpt' => $item['excerpt'],
				'post_content' => $item['content'],
			),
			true
		);
		if ( is_wp_error( $cs_id ) || ! $cs_id ) {
			continue;
		}

		if ( taxonomy_exists( 'posbank_case_industry' ) ) {
			wp_set_object_terms( $cs_id, array( $item['industry'] ), 'posbank_case_industry', false );
		}

		$used_pids = array();
		foreach ( $item['cats'] as $cat_slug ) {
			if ( ! empty( $products_by_cat[ $cat_slug ] ) ) {
				foreach ( array_slice( $products_by_cat[ $cat_slug ], 0, 2 ) as $pid ) {
					$used_pids[] = (string) $pid;
				}
			}
		}
		if ( empty( $used_pids ) && ! empty( $all_product_ids ) ) {
			foreach ( array_slice( $all_product_ids, 0, 2 ) as $pid ) {
				$used_pids[] = (string) $pid;
			}
		}
		$used_pids = array_slice( array_values( array_unique( $used_pids ) ), 0, 4 );

		posbank_vn_setup_save_acf( $cs_id, 'field_pbvn_cs_client_name', 'cs_client_name', $item['client'] );
		posbank_vn_setup_save_acf( $cs_id, 'field_pbvn_cs_location', 'cs_location', $item['location'] );
		posbank_vn_setup_save_acf( $cs_id, 'field_pbvn_cs_year', 'cs_year', $item['year'] );
		posbank_vn_setup_save_acf( $cs_id, 'field_pbvn_cs_used_products', 'cs_used_products', $used_pids );
	}
}

/**
 * Tự động tạo hoặc bổ sung các trường còn trống cho 14 sản phẩm chuẩn hãng POSBANK.
 * TUYỆT ĐỐI KHÔNG ghi đè nội dung hoặc field ACF mà Admin đã nhập tay.
 */
function posbank_vn_maybe_seed_and_enrich_products() {
	if ( ! post_type_exists( 'posbank_product' ) || ! function_exists( 'posbank_vn_seeded_product_blueprints' ) ) {
		return;
	}

	// Seed các term OS / Badge cơ bản nếu chưa có.
	if ( taxonomy_exists( 'posbank_product_os' ) ) {
		foreach ( array( 'Windows', 'Android' ) as $os_name ) {
			if ( ! term_exists( $os_name, 'posbank_product_os' ) ) {
				wp_insert_term( $os_name, 'posbank_product_os', array( 'slug' => sanitize_title( $os_name ) ) );
			}
		}
	}
	if ( taxonomy_exists( 'posbank_product_badge' ) ) {
		$default_badges = array(
			'new'     => 'MỚI',
			'best'    => 'BÁN CHẠY',
			'oem-odm' => 'ĐẶT THEO YÊU CẦU',
		);
		foreach ( $default_badges as $b_slug => $b_name ) {
			$b_check = term_exists( $b_slug, 'posbank_product_badge' );
			if ( ! $b_check ) {
				wp_insert_term( $b_name, 'posbank_product_badge', array( 'slug' => $b_slug ) );
			} else {
				$b_id = is_array( $b_check ) ? (int) $b_check['term_id'] : (int) $b_check;
				wp_update_term( $b_id, 'posbank_product_badge', array( 'name' => $b_name ) );
			}
		}
	}

	$acf_field_map = array(
		'model'           => array( 'field_pbvn_pb_model_code', 'pb_model_code' ),
		'short_desc'      => array( 'field_pbvn_pb_short_desc', 'pb_short_desc' ),
		'highlights'      => array( 'field_pbvn_pb_highlights', 'pb_highlights' ),
		'display_metrics' => array( 'field_pbvn_pb_display_metrics', 'pb_display_metrics' ),
		'cpu_variants'    => array( 'field_pbvn_pb_cpu_variants', 'pb_cpu_variants' ),
		'applications'    => array( 'field_pbvn_pb_applications', 'pb_applications' ),
		'spec_system'     => array( 'field_pbvn_pb_spec_system', 'pb_spec_system' ),
		'spec_display'    => array( 'field_pbvn_pb_spec_display', 'pb_spec_display' ),
		'spec_interface'  => array( 'field_pbvn_pb_spec_interface', 'pb_spec_interface' ),
		'spec_power'      => array( 'field_pbvn_pb_spec_power', 'pb_spec_power' ),
		'spec_physical'   => array( 'field_pbvn_pb_spec_physical', 'pb_spec_physical' ),
		'spec_options'    => array( 'field_pbvn_pb_spec_options', 'pb_spec_options' ),
		'sort_order'      => array( 'field_pbvn_pb_sort_order', 'pb_sort_order' ),
	);

	// Lập chỉ mục các bài viết sản phẩm hiện có.
	$existing_posts = get_posts(
		array(
			'post_type'      => 'posbank_product',
			'post_status'    => 'any',
			'posts_per_page' => 200,
		)
	);
	$index = array();
	foreach ( $existing_posts as $ep ) {
		$keys = array(
			$ep->post_name,
			$ep->post_title,
			(string) posbank_vn_get_acf_or_meta( $ep->ID, 'pb_model_code', '_pbvn_model', '' ),
		);
		foreach ( $keys as $rk ) {
			$rk = strtolower( trim( $rk ) );
			if ( '' !== $rk ) {
				$index[ $rk ]                                = $ep;
				$index[ preg_replace( '/[^a-z0-9]/', '', $rk ) ] = $ep;
			}
		}
	}

	foreach ( posbank_vn_seeded_product_blueprints() as $bp ) {
		$lookup_keys = array(
			strtolower( $bp['slug'] ),
			strtolower( $bp['model'] ),
			preg_replace( '/[^a-z0-9]/', '', strtolower( $bp['model'] ) ),
		);

		$target_post = null;
		foreach ( $lookup_keys as $lk ) {
			if ( isset( $index[ $lk ] ) ) {
				$target_post = $index[ $lk ];
				break;
			}
		}

		$is_new = false;
		if ( ! $target_post ) {
			$new_id = wp_insert_post(
				array(
					'post_type'    => 'posbank_product',
					'post_status'  => 'publish',
					'post_title'   => $bp['title'],
					'post_name'    => $bp['slug'],
					'post_excerpt' => $bp['short_desc'],
					'post_content' => $bp['content'],
					'menu_order'   => (int) $bp['sort_order'],
				),
				true
			);
			if ( is_wp_error( $new_id ) || ! $new_id ) {
				continue;
			}
			$target_post = get_post( $new_id );
			$is_new      = true;
		} else {
			// Chỉ điền post_content nếu Admin để trống hoàn toàn.
			if ( '' === trim( wp_strip_all_tags( $target_post->post_content ) ) && ! empty( $bp['content'] ) ) {
				wp_update_post(
					array(
						'ID'           => $target_post->ID,
						'post_content' => $bp['content'],
					)
				);
			}
		}

		$pid = (int) $target_post->ID;

		// Taxonomy: gán khi tạo mới hoặc khi bài chưa có term ở taxonomy tương ứng.
		if ( ! empty( $bp['cat'] ) && taxonomy_exists( 'posbank_product_cat' ) ) {
			$cur_cats = wp_get_object_terms( $pid, 'posbank_product_cat', array( 'fields' => 'ids' ) );
			if ( $is_new || is_wp_error( $cur_cats ) || empty( $cur_cats ) ) {
				wp_set_object_terms( $pid, array( $bp['cat'] ), 'posbank_product_cat', false );
			}
		}
		if ( ! empty( $bp['series'] ) && taxonomy_exists( 'posbank_product_series' ) ) {
			$cur_ser = wp_get_object_terms( $pid, 'posbank_product_series', array( 'fields' => 'ids' ) );
			if ( $is_new || is_wp_error( $cur_ser ) || empty( $cur_ser ) ) {
				wp_set_object_terms( $pid, array( $bp['series'] ), 'posbank_product_series', false );
			}
		}
		if ( ! empty( $bp['os'] ) && taxonomy_exists( 'posbank_product_os' ) ) {
			$cur_os = wp_get_object_terms( $pid, 'posbank_product_os', array( 'fields' => 'ids' ) );
			if ( $is_new || is_wp_error( $cur_os ) || empty( $cur_os ) ) {
				wp_set_object_terms( $pid, $bp['os'], 'posbank_product_os', false );
			}
		}
		if ( ! empty( $bp['badge'] ) && taxonomy_exists( 'posbank_product_badge' ) ) {
			$cur_b = wp_get_object_terms( $pid, 'posbank_product_badge', array( 'fields' => 'ids' ) );
			if ( $is_new || is_wp_error( $cur_b ) || empty( $cur_b ) ) {
				wp_set_object_terms( $pid, $bp['badge'], 'posbank_product_badge', false );
			}
		}

		// Ảnh đại diện & gallery fallback từ kho ảnh hãng trong child theme.
		if ( ! empty( $bp['image'] ) && '' === (string) get_post_meta( $pid, '_pbvn_default_image', true ) ) {
			update_post_meta( $pid, '_pbvn_default_image', $bp['image'] );
		}
		if ( ! empty( $bp['gallery'] ) && empty( get_post_meta( $pid, '_pbvn_default_gallery', true ) ) ) {
			update_post_meta( $pid, '_pbvn_default_gallery', $bp['gallery'] );
		}

		// Chỉ bổ sung từng trường ACF Free nếu hiện đang trống.
		foreach ( $acf_field_map as $bp_key => $meta_pair ) {
			if ( ! isset( $bp[ $bp_key ] ) || '' === (string) $bp[ $bp_key ] ) {
				continue;
			}
			$cur_val = posbank_vn_get_acf_or_meta( $pid, $meta_pair[1], '', '' );
			if ( '' === trim( (string) $cur_val ) ) {
				posbank_vn_setup_save_acf( $pid, $meta_pair[0], $meta_pair[1], $bp[ $bp_key ] );
			}
		}
	}
}

/**
 * Đảm bảo các sản phẩm chủ lực có tối thiểu 1 tài liệu Datasheet liên kết trong posbank_download,
 * và cập nhật cs_used_products cho các dự án posbank_case_study nào đang để trống.
 */
function posbank_vn_maybe_link_product_datasheets() {
	if ( ! post_type_exists( 'posbank_product' ) || ! post_type_exists( 'posbank_download' ) ) {
		return;
	}

	$products = get_posts(
		array(
			'post_type'      => 'posbank_product',
			'post_status'    => 'publish',
			'posts_per_page' => 200,
		)
	);
	$dl_ids = get_posts(
		array(
			'post_type'      => 'posbank_download',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'fields'         => 'ids',
		)
	);

	// Gom sản phẩm theo danh mục.
	$by_cat = array();
	foreach ( $products as $prod ) {
		$pid   = (int) $prod->ID;
		$terms = get_the_terms( $pid, 'posbank_product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$by_cat[ $t->slug ][] = $pid;
			}
		}

		// Kiểm tra đã có tài liệu liên kết chưa.
		$existing_rel = posbank_vn_get_acf_or_meta( $pid, 'pb_related_downloads', '', array() );
		if ( ! empty( $existing_rel ) ) {
			continue;
		}
		if ( function_exists( 'posbank_vn_get_product_downloads' ) ) {
			$already = posbank_vn_get_product_downloads( $pid );
			if ( ! empty( $already ) ) {
				continue;
			}
		}

		// Tìm hoặc tạo Tài liệu thông số kỹ thuật chung theo model.
		$model   = (string) posbank_vn_get_acf_or_meta( $pid, 'pb_model_code', '_pbvn_model', $prod->post_title );
		$dl_post = get_page_by_title( 'Tài liệu thông số kỹ thuật ' . $model, OBJECT, 'posbank_download' );
		if ( ! $dl_post ) {
			$dl_post = get_page_by_title( 'Datasheet kỹ thuật ' . $model, OBJECT, 'posbank_download' );
		}
		if ( ! $dl_post ) {
			$new_dl_id = wp_insert_post(
				array(
					'post_type'   => 'posbank_download',
					'post_status' => 'publish',
					'post_title'  => 'Tài liệu thông số kỹ thuật ' . $model,
				),
				true
			);
			if ( is_wp_error( $new_dl_id ) || ! $new_dl_id ) {
				continue;
			}
			$dl_id = (int) $new_dl_id;
			if ( taxonomy_exists( 'posbank_download_type' ) ) {
				wp_set_object_terms( $dl_id, array( 'datasheet' ), 'posbank_download_type', false );
			}
			$cat_ids = array();
			if ( $terms && ! is_wp_error( $terms ) ) {
				foreach ( $terms as $t ) {
					$cat_ids[] = (string) $t->term_id;
				}
			}
			posbank_vn_setup_save_acf( $dl_id, 'field_pbvn_dl_product_category', 'dl_product_category', $cat_ids );
			posbank_vn_setup_save_acf( $dl_id, 'field_pbvn_dl_products', 'dl_products', array( (string) $pid ) );
			posbank_vn_setup_save_acf( $dl_id, 'field_pbvn_dl_version', 'dl_version', 'v1.0' );
			posbank_vn_setup_save_acf( $dl_id, 'field_pbvn_dl_release_date', 'dl_release_date', current_time( 'Ymd' ) );
			posbank_vn_setup_save_acf( $dl_id, 'field_pbvn_dl_external_url', 'dl_external_url', 'https://www.posbank.com/en/support/download/' );
		} else {
			$dl_id = (int) $dl_post->ID;
		}

		posbank_vn_setup_save_acf( $pid, 'field_pbvn_pb_related_downloads', 'pb_related_downloads', array( (string) $dl_id ) );
		$dl_ids[] = $dl_id;
	}

	// Bổ sung cs_used_products cho các dự án posbank_case_study nếu đang trống.
	if ( post_type_exists( 'posbank_case_study' ) && ! empty( $by_cat ) ) {
		$cases = get_posts(
			array(
				'post_type'      => 'posbank_case_study',
				'post_status'    => 'publish',
				'posts_per_page' => 50,
			)
		);
		$map_ind_to_cats = array(
			'fb-nha-hang' => array( 'pos', 'all-in-one-pos', 'kds' ),
			'ban-le'      => array( 'pos', 'all-in-one-pos', 'pos-printer' ),
			'sieu-thi'    => array( 'kiosk', 'pos-printer' ),
			'khach-san'   => array( 'pos', 'table-ordering', 'tablet' ),
		);
		foreach ( $cases as $cs ) {
			$cur_used = posbank_vn_get_acf_or_meta( $cs->ID, 'cs_used_products', '', array() );
			if ( ! empty( $cur_used ) ) {
				continue;
			}
			$ind_terms = get_the_terms( $cs->ID, 'posbank_case_industry' );
			$pick_cats = array( 'pos' );
			if ( $ind_terms && ! is_wp_error( $ind_terms ) && isset( $map_ind_to_cats[ $ind_terms[0]->slug ] ) ) {
				$pick_cats = $map_ind_to_cats[ $ind_terms[0]->slug ];
			}
			$used = array();
			foreach ( $pick_cats as $cslug ) {
				if ( ! empty( $by_cat[ $cslug ] ) ) {
					foreach ( array_slice( $by_cat[ $cslug ], 0, 2 ) as $pid ) {
						$used[] = (string) $pid;
					}
				}
			}
			$used = array_slice( array_values( array_unique( $used ) ), 0, 4 );
			if ( ! empty( $used ) ) {
				posbank_vn_setup_save_acf( $cs->ID, 'field_pbvn_cs_used_products', 'cs_used_products', $used );
			}
		}
	}
}

/**
 * Seed tài liệu mẫu (posbank_download) và FAQ mẫu (posbank_faq) khi CPT chưa có bản ghi nào.
 */
function posbank_vn_maybe_seed_support_samples() {
	// Gom các sản phẩm posbank_product hiện có theo slug danh mục để gắn bộ lọc 3 cấp.
	$all_product_ids = get_posts(
		array(
			'post_type'      => 'posbank_product',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'fields'         => 'ids',
			'orderby'        => 'date',
			'order'          => 'ASC',
		)
	);
	$products_by_cat = array();
	foreach ( $all_product_ids as $pid ) {
		$terms = get_the_terms( (int) $pid, 'posbank_product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$products_by_cat[ $term->slug ][] = (int) $pid;
			}
		}
	}

	// 1. Seed 6 tài liệu mẫu (posbank_download).
	if ( post_type_exists( 'posbank_download' ) ) {
		$existing_dl = get_posts(
			array(
				'post_type'      => 'posbank_download',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( empty( $existing_dl ) ) {
			$dl_samples = array(
				array(
					'title'    => 'Ấn phẩm giới thiệu tổng quan sản phẩm POSBANK Việt Nam',
					'type'     => 'catalogue',
					'cats'     => array( 'pos', 'all-in-one-pos', 'kiosk', 'kds' ),
					'version'  => 'Ấn bản 2026',
					'date'     => '20260301',
					'url'      => 'https://www.posbank.com/en/support/download/',
					'pick_all' => true,
				),
				array(
					'title'    => 'Tài liệu thông số kỹ thuật dòng máy POS cảm ứng (FORGED / MAZIC PRIME)',
					'type'     => 'datasheet',
					'cats'     => array( 'pos' ),
					'version'  => 'v2.1',
					'date'     => '20260215',
					'url'      => 'https://www.posbank.com/en/support/download/',
					'pick_all' => false,
				),
				array(
					'title'    => 'Tài liệu thông số kỹ thuật Kiosk tự phục vụ MAZIC K',
					'type'     => 'datasheet',
					'cats'     => array( 'kiosk' ),
					'version'  => 'v1.4',
					'date'     => '20260220',
					'url'      => 'https://www.posbank.com/en/support/download/',
					'pick_all' => false,
				),
				array(
					'title'    => 'Bộ trình điều khiển & phần mềm hệ thống Windows 10/11 (Máy POS & Máy tính công nghiệp)',
					'type'     => 'firmware-drivers',
					'cats'     => array( 'pos', 'all-in-one-pos', 'panel-pc' ),
					'version'  => 'v3.0.2',
					'date'     => '20260310',
					'url'      => 'https://www.posbank.com/en/support/download/',
					'pick_all' => false,
				),
				array(
					'title'    => 'Trình điều khiển máy in hóa đơn nhiệt & công cụ thiết lập khổ giấy',
					'type'     => 'firmware-drivers',
					'cats'     => array( 'pos-printer', 'linerless-printer' ),
					'version'  => 'v1.8',
					'date'     => '20260128',
					'url'      => 'https://www.posbank.com/en/support/download/',
					'pick_all' => false,
				),
				array(
					'title'    => 'Hướng dẫn lắp đặt, nâng cấp RAM/SSD và vệ sinh màn hình cảm ứng',
					'type'     => 'manuals-guides',
					'cats'     => array( 'pos', 'all-in-one-pos', 'kiosk', 'kds', 'pos-monitor' ),
					'version'  => 'Bản 1.2',
					'date'     => '20260318',
					'url'      => 'https://www.posbank.com/en/support/download/',
					'pick_all' => false,
				),
			);

			foreach ( $dl_samples as $item ) {
				$dl_id = wp_insert_post(
					array(
						'post_type'   => 'posbank_download',
						'post_status' => 'publish',
						'post_title'  => $item['title'],
					),
					true
				);
				if ( is_wp_error( $dl_id ) || ! $dl_id ) {
					continue;
				}

				if ( taxonomy_exists( 'posbank_download_type' ) ) {
					wp_set_object_terms( $dl_id, array( $item['type'] ), 'posbank_download_type', false );
				}

				$cat_term_ids = array();
				$linked_pids  = array();
				foreach ( $item['cats'] as $cat_slug ) {
					$term = get_term_by( 'slug', $cat_slug, 'posbank_product_cat' );
					if ( $term && ! is_wp_error( $term ) ) {
						$cat_term_ids[] = (string) $term->term_id;
					}
					if ( ! empty( $products_by_cat[ $cat_slug ] ) ) {
						foreach ( $products_by_cat[ $cat_slug ] as $pid ) {
							$linked_pids[] = (string) $pid;
						}
					}
				}
				if ( ! empty( $item['pick_all'] ) && ! empty( $all_product_ids ) ) {
					foreach ( array_slice( $all_product_ids, 0, 5 ) as $pid ) {
						$linked_pids[] = (string) $pid;
					}
				} elseif ( empty( $linked_pids ) && ! empty( $all_product_ids ) ) {
					$linked_pids[] = (string) $all_product_ids[0];
				}

				$cat_term_ids = array_values( array_unique( $cat_term_ids ) );
				$linked_pids  = array_values( array_unique( $linked_pids ) );

				posbank_vn_setup_save_acf( $dl_id, 'field_pbvn_dl_product_category', 'dl_product_category', $cat_term_ids );
				posbank_vn_setup_save_acf( $dl_id, 'field_pbvn_dl_products', 'dl_products', $linked_pids );
				posbank_vn_setup_save_acf( $dl_id, 'field_pbvn_dl_version', 'dl_version', $item['version'] );
				posbank_vn_setup_save_acf( $dl_id, 'field_pbvn_dl_release_date', 'dl_release_date', $item['date'] );
				posbank_vn_setup_save_acf( $dl_id, 'field_pbvn_dl_external_url', 'dl_external_url', $item['url'] );
			}
		}
	}

	// 2. Seed 8 câu hỏi FAQ mẫu (posbank_faq).
	if ( post_type_exists( 'posbank_faq' ) ) {
		$existing_faq = get_posts(
			array(
				'post_type'      => 'posbank_faq',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( empty( $existing_faq ) ) {
			$faq_samples = array(
				array(
					'title'   => 'Thiết bị POSBANK do Multimex Việt Nam phân phối có bảo hành chính hãng không?',
					'content' => '<p>Có. Toàn bộ thiết bị POSBANK phân phối bởi Multimex Việt Nam là hàng chính hãng đầy đủ chứng từ CO/CQ theo lô dự án, được bảo hành và hỗ trợ kỹ thuật trực tiếp tại 3 trung tâm Hà Nội, Đà Nẵng và TP. Hồ Chí Minh.</p>',
					'cat'     => 'bao-hanh-multimex',
					'top10'   => 1,
					'order'   => 10,
				),
				array(
					'title'   => 'Máy POS và Kiosk POSBANK có tương thích với phần mềm bán hàng tại Việt Nam không?',
					'content' => '<p>Có. Các dòng máy POS cảm ứng và Kiosk tự phục vụ POSBANK vận hành trên nền tảng Windows (Intel Core / Celeron) hoặc Android tiêu chuẩn, tương thích tốt với đa số phần mềm quản lý bán hàng, nhà hàng, siêu thị và thiết bị thanh toán mã QR / thẻ phổ biến tại Việt Nam.</p>',
					'cat'     => 'driver-phan-mem',
					'top10'   => 1,
					'order'   => 20,
				),
				array(
					'title'   => 'Làm thế nào để tải đúng trình điều khiển và phần mềm hệ thống cho máy đang sử dụng?',
					'content' => '<p>Quý khách truy cập mục <strong>Trung tâm tải về</strong>, chọn Loại tài liệu là <em>Trình điều khiển &amp; Phần mềm</em>, sau đó lọc theo Danh mục sản phẩm và đúng Mã máy. Nếu chưa thấy bộ cài phù hợp hệ điều hành, vui lòng gửi yêu cầu kèm số sê-ri (S/N) cho kỹ thuật Multimex.</p>',
					'cat'     => 'driver-phan-mem',
					'top10'   => 1,
					'order'   => 30,
				),
				array(
					'title'   => 'Màn hình cảm ứng bị lệch điểm chạm hoặc không phản hồi thì xử lý thế nào?',
					'content' => '<p>Trước tiên hãy vệ sinh bề mặt kính bằng khăn mềm không xơ hơi ẩm nhẹ và kiểm tra lại cáp tín hiệu kết nối màn hình. Sau đó chạy công cụ căn chỉnh điểm chạm trên Windows hoặc cài đặt lại trình điều khiển cảm ứng mới nhất từ Trung tâm tải về.</p>',
					'cat'     => 'man-hinh-cam-ung',
					'top10'   => 1,
					'order'   => 40,
				),
				array(
					'title'   => 'Máy POS không lên điện khi bấm nút nguồn cần kiểm tra những gì?',
					'content' => '<p>Vui lòng kiểm tra: (1) ổ cắm điện và đèn báo trên bộ nguồn rời; (2) đầu cắm nguồn mặt sau máy đã khớp chặt chưa; (3) thử ngắt tạm các thiết bị ngoại vi USB/máy in rồi khởi động lại. Nếu đèn bộ nguồn tắt hoặc máy vẫn không phản hồi, liên hệ ngay đường dây nóng kỹ thuật Multimex để được kiểm tra.</p>',
					'cat'     => 'nguon-khoi-dong',
					'top10'   => 1,
					'order'   => 50,
				),
				array(
					'title'   => 'Có thể nâng cấp RAM, ổ cứng SSD hoặc gắn thêm màn hình phụ cho máy POSBANK không?',
					'content' => '<p>Phần lớn các dòng máy POS cảm ứng như FORGED, MAZIC PRIME hay APEXA thiết kế dạng mô-đun dễ tháo mở khay SSD/RAM và hỗ trợ cổng kết nối màn hình hiển thị khách hàng (màn hiển thị số 2 dòng, màn hình phụ LCD 9.7"/10.1"/15.6") cùng đầu đọc thẻ từ, khóa phân quyền nhân viên, thanh toán chạm NFC.</p>',
					'cat'     => 'phan-cung-pos',
					'top10'   => 0,
					'order'   => 60,
				),
				array(
					'title'   => 'Thời gian tiếp nhận và xử lý bảo hành tại Multimex là bao lâu?',
					'content' => '<p>Sau khi nhận thông tin Mã máy và số sê-ri (S/N), đội ngũ kỹ thuật Multimex hỗ trợ chẩn đoán từ xa ngay trong giờ hành chính. Đối với thiết bị gửi về trung tâm bảo hành Hà Nội, Đà Nẵng hoặc TP.HCM, thời gian kiểm tra tiêu chuẩn là 1–3 ngày làm việc tùy tình trạng linh kiện.</p>',
					'cat'     => 'bao-hanh-multimex',
					'top10'   => 0,
					'order'   => 70,
				),
				array(
					'title'   => 'Cách vệ sinh màn hình cảm ứng điện dung đúng chuẩn để tránh hư hỏng?',
					'content' => '<p>Nên tắt nguồn máy trước khi lau, sử dụng khăn mềm không xơ kết hợp dung dịch lau kính trung tính (xịt lên khăn, không xịt trực tiếp vào màn hình hoặc khe viền). Tránh sử dụng cồn nồng độ cao, hóa chất tẩy rửa mạnh hoặc vật sắc nhọn.</p>',
					'cat'     => 'man-hinh-cam-ung',
					'top10'   => 0,
					'order'   => 80,
				),
			);

			foreach ( $faq_samples as $faq ) {
				$faq_id = wp_insert_post(
					array(
						'post_type'    => 'posbank_faq',
						'post_status'  => 'publish',
						'post_title'   => $faq['title'],
						'post_content' => $faq['content'],
					),
					true
				);
				if ( is_wp_error( $faq_id ) || ! $faq_id ) {
					continue;
				}

				if ( taxonomy_exists( 'posbank_faq_cat' ) ) {
					wp_set_object_terms( $faq_id, array( $faq['cat'] ), 'posbank_faq_cat', false );
				}

				posbank_vn_setup_save_acf( $faq_id, 'field_pbvn_faq_is_top10', 'faq_is_top10', $faq['top10'] );
				posbank_vn_setup_save_acf( $faq_id, 'field_pbvn_faq_order', 'faq_order', $faq['order'] );
			}
		}
	}
}

/**
 * Migration v1.0.9: Đồng bộ Việt hóa toàn diện cho dữ liệu mẫu đã seed trên database
 * (Tên trang, Dòng sản phẩm Series, 14 sản phẩm mẫu, Tài liệu tải về, FAQ, Dự án tiêu biểu).
 */
function posbank_vn_migrate_vietnamese_localization_109() {
	// 1. Cập nhật tiêu đề các trang hệ thống sang thuần tiếng Việt.
	$page_titles = array(
		'faq'     => 'Câu hỏi thường gặp',
		'oem-odm' => 'Thiết kế & Sản xuất theo yêu cầu',
		'mdm'     => 'Quản lý thiết bị từ xa',
	);
	foreach ( $page_titles as $p_slug => $p_title ) {
		$pg = get_page_by_path( $p_slug, OBJECT, 'page' );
		if ( $pg && $pg->post_title !== $p_title ) {
			wp_update_post(
				array(
					'ID'         => $pg->ID,
					'post_title' => $p_title,
				)
			);
		}
	}

	// 2. Việt hóa tên các term thuộc posbank_product_series hiện có (giữ nguyên slug).
	if ( taxonomy_exists( 'posbank_product_series' ) ) {
		$series_map = array(
			'mazic-series'   => 'Dòng MAZIC',
			'forged-series'  => 'Dòng FORGED',
			'apexa-series'   => 'Dòng APEXA',
			'edge-series'    => 'Dòng EDGE',
			'mint-series'    => 'Dòng MINT',
			'mazic-k-series' => 'Dòng MAZIC K',
			'kds-series'     => 'Dòng KDS',
			'pai-series'     => 'Dòng PAI',
			'ptm-series'     => 'Dòng PTM',
			'box-pc'         => 'Dòng MG / CR BOX',
			'posmo-series'   => 'Dòng POSMO',
			'a-series'       => 'Dòng máy in A',
			'l-series'       => 'Dòng máy in L',
			'cash-drawer'    => 'Két đựng tiền',
		);
		foreach ( $series_map as $s_slug => $s_name ) {
			$s_term = get_term_by( 'slug', $s_slug, 'posbank_product_series' );
			if ( $s_term && ! is_wp_error( $s_term ) ) {
				wp_update_term( (int) $s_term->term_id, 'posbank_product_series', array( 'name' => $s_name ) );
			}
		}
	}

	// 3. Đồng bộ nội dung & thông số tiếng Việt cho 14 sản phẩm mẫu đã seed.
	if ( post_type_exists( 'posbank_product' ) && function_exists( 'posbank_vn_seeded_product_blueprints' ) ) {
		$acf_sync_map = array(
			'short_desc'      => array( 'field_pbvn_pb_short_desc', 'pb_short_desc' ),
			'highlights'      => array( 'field_pbvn_pb_highlights', 'pb_highlights' ),
			'display_metrics' => array( 'field_pbvn_pb_display_metrics', 'pb_display_metrics' ),
			'cpu_variants'    => array( 'field_pbvn_pb_cpu_variants', 'pb_cpu_variants' ),
			'applications'    => array( 'field_pbvn_pb_applications', 'pb_applications' ),
			'spec_system'     => array( 'field_pbvn_pb_spec_system', 'pb_spec_system' ),
			'spec_display'    => array( 'field_pbvn_pb_spec_display', 'pb_spec_display' ),
			'spec_interface'  => array( 'field_pbvn_pb_spec_interface', 'pb_spec_interface' ),
			'spec_power'      => array( 'field_pbvn_pb_spec_power', 'pb_spec_power' ),
			'spec_physical'   => array( 'field_pbvn_pb_spec_physical', 'pb_spec_physical' ),
			'spec_options'    => array( 'field_pbvn_pb_spec_options', 'pb_spec_options' ),
		);

		foreach ( posbank_vn_seeded_product_blueprints() as $bp ) {
			$prod = get_page_by_path( $bp['slug'], OBJECT, 'posbank_product' );
			if ( ! $prod ) {
				continue;
			}
			$pid = (int) $prod->ID;
			wp_update_post(
				array(
					'ID'           => $pid,
					'post_excerpt' => $bp['short_desc'],
					'post_content' => $bp['content'],
				)
			);
			foreach ( $acf_sync_map as $bp_key => $meta_pair ) {
				if ( isset( $bp[ $bp_key ] ) ) {
					posbank_vn_setup_save_acf( $pid, $meta_pair[0], $meta_pair[1], $bp[ $bp_key ] );
				}
			}
		}
	}

	// 4. Việt hóa tiêu đề & phiên bản các bản ghi posbank_download mẫu đã seed.
	if ( post_type_exists( 'posbank_download' ) ) {
		$dl_rename_map = array(
			'Catalogue tổng quan sản phẩm POSBANK Việt Nam'                          => 'Ấn phẩm giới thiệu tổng quan sản phẩm POSBANK Việt Nam',
			'Datasheet kỹ thuật dòng All-in-One POS (FORGED / MAZIC PRIME)'          => 'Tài liệu thông số kỹ thuật dòng máy POS cảm ứng (FORGED / MAZIC PRIME)',
			'Datasheet kỹ thuật Kiosk tự phục vụ MAZIC K'                            => 'Tài liệu thông số kỹ thuật Kiosk tự phục vụ MAZIC K',
			'Bộ Driver & Firmware POS Windows 10/11 (All-in-One POS & Panel PC)'     => 'Bộ trình điều khiển & phần mềm hệ thống Windows 10/11 (Máy POS & Máy tính công nghiệp)',
			'Driver máy in nhiệt POS Printer & công cụ cấu hình Utility'             => 'Trình điều khiển máy in hóa đơn nhiệt & công cụ thiết lập khổ giấy',
		);
		$all_dls = get_posts(
			array(
				'post_type'      => 'posbank_download',
				'post_status'    => 'any',
				'posts_per_page' => 200,
			)
		);
		foreach ( $all_dls as $dl ) {
			$new_t = $dl->post_title;
			if ( isset( $dl_rename_map[ $new_t ] ) ) {
				$new_t = $dl_rename_map[ $new_t ];
			} elseif ( 0 === strpos( $new_t, 'Datasheet kỹ thuật ' ) ) {
				$new_t = 'Tài liệu thông số kỹ thuật ' . substr( $new_t, strlen( 'Datasheet kỹ thuật ' ) );
			}
			if ( $new_t !== $dl->post_title ) {
				wp_update_post(
					array(
						'ID'         => $dl->ID,
						'post_title' => $new_t,
					)
				);
			}
			$cur_ver = trim( (string) posbank_vn_get_acf_or_meta( $dl->ID, 'dl_version', '', '' ) );
			if ( '2026 Ed.' === $cur_ver ) {
				posbank_vn_setup_save_acf( $dl->ID, 'field_pbvn_dl_version', 'dl_version', 'Ấn bản 2026' );
			} elseif ( 'Rev 1.2' === $cur_ver ) {
				posbank_vn_setup_save_acf( $dl->ID, 'field_pbvn_dl_version', 'dl_version', 'Bản 1.2' );
			}
		}
	}

	// 5. Việt hóa các câu hỏi posbank_faq mẫu đã seed.
	if ( post_type_exists( 'posbank_faq' ) ) {
		$faq_updates = array(
			'Máy POS và Kiosk POSBANK có tương thích với phần mềm bán hàng tại Việt Nam không?' => array(
				'title'   => 'Máy POS và Kiosk POSBANK có tương thích với phần mềm bán hàng tại Việt Nam không?',
				'content' => '<p>Có. Các dòng máy POS cảm ứng và Kiosk tự phục vụ POSBANK vận hành trên nền tảng Windows (Intel Core / Celeron) hoặc Android tiêu chuẩn, tương thích tốt với đa số phần mềm quản lý bán hàng, nhà hàng, siêu thị và thiết bị thanh toán mã QR / thẻ phổ biến tại Việt Nam.</p>',
			),
			'Làm thế nào để tải đúng Driver và Firmware cho model đang sử dụng?' => array(
				'title'   => 'Làm thế nào để tải đúng trình điều khiển và phần mềm hệ thống cho máy đang sử dụng?',
				'content' => '<p>Quý khách truy cập mục <strong>Trung tâm tải về</strong>, chọn Loại tài liệu là <em>Trình điều khiển &amp; Phần mềm</em>, sau đó lọc theo Danh mục sản phẩm và đúng Mã máy. Nếu chưa thấy bộ cài phù hợp hệ điều hành, vui lòng gửi yêu cầu kèm số sê-ri (S/N) cho kỹ thuật Multimex.</p>',
			),
			'Màn hình cảm ứng bị lệch điểm hoặc không phản hồi thì xử lý thế nào?' => array(
				'title'   => 'Màn hình cảm ứng bị lệch điểm chạm hoặc không phản hồi thì xử lý thế nào?',
				'content' => '<p>Trước tiên hãy vệ sinh bề mặt kính bằng khăn mềm không xơ hơi ẩm nhẹ và kiểm tra lại cáp tín hiệu kết nối màn hình. Sau đó chạy công cụ căn chỉnh điểm chạm trên Windows hoặc cài đặt lại trình điều khiển cảm ứng mới nhất từ Trung tâm tải về.</p>',
			),
			'Máy POS không lên nguồn khi bấm nút Power cần kiểm tra những gì?' => array(
				'title'   => 'Máy POS không lên điện khi bấm nút nguồn cần kiểm tra những gì?',
				'content' => '<p>Vui lòng kiểm tra: (1) ổ cắm điện và đèn báo trên bộ nguồn rời; (2) đầu cắm nguồn mặt sau máy đã khớp chặt chưa; (3) thử ngắt tạm các thiết bị ngoại vi USB/máy in rồi khởi động lại. Nếu đèn bộ nguồn tắt hoặc máy vẫn không phản hồi, liên hệ ngay đường dây nóng kỹ thuật Multimex để được kiểm tra.</p>',
			),
			'Có thể nâng cấp RAM, ổ cứng SSD hoặc gắn thêm màn hình phụ cho máy POSBANK không?' => array(
				'title'   => 'Có thể nâng cấp RAM, ổ cứng SSD hoặc gắn thêm màn hình phụ cho máy POSBANK không?',
				'content' => '<p>Phần lớn các dòng máy POS cảm ứng như FORGED, MAZIC PRIME hay APEXA thiết kế dạng mô-đun dễ tháo mở khay SSD/RAM và hỗ trợ cổng kết nối màn hình hiển thị khách hàng (màn hiển thị số 2 dòng, màn hình phụ LCD 9.7"/10.1"/15.6") cùng đầu đọc thẻ từ, khóa phân quyền nhân viên, thanh toán chạm NFC.</p>',
			),
			'Thời gian tiếp nhận và xử lý bảo hành tại Multimex là bao lâu?' => array(
				'title'   => 'Thời gian tiếp nhận và xử lý bảo hành tại Multimex là bao lâu?',
				'content' => '<p>Sau khi nhận thông tin Mã máy và số sê-ri (S/N), đội ngũ kỹ thuật Multimex hỗ trợ chẩn đoán từ xa ngay trong giờ hành chính. Đối với thiết bị gửi về trung tâm bảo hành Hà Nội, Đà Nẵng hoặc TP.HCM, thời gian kiểm tra tiêu chuẩn là 1–3 ngày làm việc tùy tình trạng linh kiện.</p>',
			),
			'Cách vệ sinh màn hình cảm ứng điện dung PCAP đúng chuẩn để tránh hư hỏng?' => array(
				'title'   => 'Cách vệ sinh màn hình cảm ứng điện dung đúng chuẩn để tránh hư hỏng?',
				'content' => '<p>Nên tắt nguồn máy trước khi lau, sử dụng khăn mềm không xơ kết hợp dung dịch lau kính trung tính (xịt lên khăn, không xịt trực tiếp vào màn hình hoặc khe viền). Tránh sử dụng cồn nồng độ cao, hóa chất tẩy rửa mạnh hoặc vật sắc nhọn.</p>',
			),
		);

		$all_faqs = get_posts(
			array(
				'post_type'      => 'posbank_faq',
				'post_status'    => 'any',
				'posts_per_page' => 100,
			)
		);
		foreach ( $all_faqs as $fq ) {
			if ( isset( $faq_updates[ $fq->post_title ] ) ) {
				wp_update_post(
					array(
						'ID'           => $fq->ID,
						'post_title'   => $faq_updates[ $fq->post_title ]['title'],
						'post_content' => $faq_updates[ $fq->post_title ]['content'],
					)
				);
			}
		}
	}

	// 6. Việt hóa 4 Dự án tiêu biểu mẫu đã seed (giữ nguyên post_name / URL).
	if ( post_type_exists( 'posbank_case_study' ) ) {
		$cs_updates = array(
			'trien-khai-dong-bo-may-pos-forged-he-thong-kds-cho-chuoi-nha-hang-tai-ha-noi' => array(
				'title'   => 'Triển khai đồng bộ máy POS FORGED & hệ thống KDS cho chuỗi nhà hàng tại Hà Nội',
				'client'  => 'Chuỗi Nhà hàng Hương Vị Việt',
				'excerpt' => 'Đồng bộ phần cứng quầy thu ngân và màn hình hiển thị bếp chuẩn chống bụi nước giúp rút ngắn thời gian phục vụ giờ cao điểm.',
				'content' => '<p><strong>Bối cảnh triển khai:</strong> Với hơn 12 cơ sở tại khu vực nội thành Hà Nội, chuỗi nhà hàng cần một hệ thống phần cứng hoạt động bền bỉ 14–16 giờ/ngày, chống hơi nóng và dầu mỡ tại khu bếp trung tâm.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Multimex Việt Nam tư vấn kết hợp máy tính tiền cảm ứng dòng FORGED và MAZIC PRIME tại quầy thu ngân cùng màn hình bếp KDS chuẩn IP54 tích hợp cấp nguồn PoE gọn gàng.</p><p><strong>Kết quả vận hành:</strong> Giảm đáng kể sai sót truyền đơn giữa quầy và bếp, tối ưu tốc độ ra món và đồng bộ hóa công tác bảo trì trên toàn chuỗi.</p>',
			),
			'chuan-hoa-quay-thu-ngan-all-in-one-pos-cho-he-thong-ban-le-thoi-trang-my-pham' => array(
				'title'   => 'Chuẩn hóa quầy thu ngân cảm ứng cho hệ thống bán lẻ thời trang & mỹ phẩm',
				'client'  => 'Hệ thống Thời trang & Mỹ phẩm An Khang',
				'excerpt' => 'Thiết kế tinh gọn, vận hành êm ái không quạt và đồng bộ thiết bị ngoại vi giúp nâng tầm thẩm mỹ không gian mua sắm hiện đại.',
				'content' => '<p><strong>Bối cảnh triển khai:</strong> Hệ thống cửa hàng tại các trung tâm thương mại TP.HCM yêu cầu thiết bị POS có ngoại hình sang trọng, giấu dây gọn gàng và tương thích với đầu đọc mã vạch, máy in hóa đơn nhiệt tốc độ cao.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Trang bị đồng loạt máy POS cảm ứng vỏ nhôm đúc không quạt kết hợp máy in hóa đơn nhiệt nhỏ gọn ngay dưới quầy.</p><p><strong>Kết quả vận hành:</strong> Rút ngắn thời gian thanh toán mỗi lượt khách trong các đợt cao điểm khuyến mãi và đảm bảo vận hành ổn định, dễ nâng cấp SSD/RAM khi mở rộng phần mềm.</p>',
			),
			'lap-dat-kiosk-tu-thanh-toan-mazic-k-cho-chuoi-sieu-thi-mini-mien-trung' => array(
				'title'   => 'Lắp đặt Kiosk tự thanh toán MAZIC K cho chuỗi Siêu thị Mini miền Trung',
				'client'  => 'Hệ thống Siêu thị Xanh Mart',
				'excerpt' => 'Bổ sung làn tự thanh toán nhanh giúp giảm tải cho quầy thu ngân truyền thống và hỗ trợ khách hàng thanh toán không tiền mặt.',
				'content' => '<p><strong>Bối cảnh triển khai:</strong> Vào khung giờ tan tầm, các siêu thị mini tại Đà Nẵng thường xảy ra tình trạng xếp hàng chờ thanh toán cho các giỏ hàng nhỏ từ 1–5 sản phẩm.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Multimex triển khai cụm Kiosk tự phục vụ MAZIC K tích hợp đầu đọc mã vạch 2D, máy in hóa đơn tích hợp sẵn và giá gắn thiết bị quét mã QR / thẻ ngân hàng.</p><p><strong>Kết quả vận hành:</strong> Giải phóng lưu lượng khách tại quầy chính, mang lại trải nghiệm tự thanh toán hiện đại và tối ưu định biên nhân sự ca tối.</p>',
			),
			'he-thong-pos-le-tan-goi-mon-tai-ban-cho-to-hop-khach-san-resort' => array(
				'title'   => 'Hệ thống POS lễ tân & gọi món tại bàn cho tổ hợp Khách sạn – Khu nghỉ dưỡng',
				'client'  => 'Tổ hợp Nghỉ dưỡng Biển Xanh',
				'excerpt' => 'Đồng bộ trải nghiệm dịch vụ từ quầy lễ tân, khu vực nhà hàng tiệc tự chọn đến gọi món tại bàn bằng hệ sinh thái phần cứng POSBANK.',
				'content' => '<p><strong>Bối cảnh triển khai:</strong> Khu nghỉ dưỡng cần đồng nhất thiết bị phần cứng giữa sảnh nhận phòng, nhà hàng ẩm thực và quầy đồ uống ngoài trời với tiêu chuẩn độ bền cao trong môi trường ven biển.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Lắp đặt máy POS cảm ứng cho lễ tân và thu ngân trung tâm, kết hợp thiết bị gọi món trực tiếp tại bàn và máy tính bảng chuyên dụng cho nhân viên phục vụ.</p><p><strong>Kết quả vận hành:</strong> Tăng tính chuyên nghiệp khi phục vụ du khách, đồng bộ dữ liệu gọi món trực tiếp về bếp và được hỗ trợ kỹ thuật kịp thời qua trung tâm Multimex miền Trung.</p>',
			),
		);

		foreach ( $cs_updates as $cs_slug => $cs_data ) {
			$cs_post = get_page_by_path( $cs_slug, OBJECT, 'posbank_case_study' );
			if ( ! $cs_post ) {
				continue;
			}
			wp_update_post(
				array(
					'ID'           => $cs_post->ID,
					'post_title'   => $cs_data['title'],
					'post_excerpt' => $cs_data['excerpt'],
					'post_content' => $cs_data['content'],
				)
			);
			posbank_vn_setup_save_acf( $cs_post->ID, 'field_pbvn_cs_client_name', 'cs_client_name', $cs_data['client'] );
		}
	}

	// 7. Nếu option pbvn_site_settings từng lưu câu phụ đề mặc định cũ có từ tiếng Anh thì đồng bộ sang tiếng Việt.
	$saved_settings = get_option( 'pbvn_site_settings', null );
	if ( is_array( $saved_settings ) && ! empty( $saved_settings['hero_slides'] ) && is_array( $saved_settings['hero_slides'] ) ) {
		$changed = false;
		foreach ( $saved_settings['hero_slides'] as $idx => $sl ) {
			if ( isset( $sl['subtitle'] ) && 'Hệ thống Kitchen Display siêu bền bỉ' === trim( (string) $sl['subtitle'] ) ) {
				$saved_settings['hero_slides'][ $idx ]['subtitle'] = 'Hệ thống màn hình hiển thị bếp siêu bền bỉ';
				$changed = true;
			}
		}
		if ( $changed ) {
			update_option( 'pbvn_site_settings', $saved_settings );
		}
	}
}

/**
 * Migration v1.0.10: Tách riêng danh mục 'pos' (Máy POS) và 'all-in-one-pos' (Máy POS tất cả trong một)
 * theo đúng cấu trúc chuẩn của posbank.com (product_pos.php vs product_allinone.php).
 */
function posbank_vn_migrate_split_pos_category_110() {
	if ( ! taxonomy_exists( 'posbank_product_cat' ) ) {
		return;
	}

	// 1. Đảm bảo hai term tồn tại đúng tên tiếng Việt.
	$pos_term = get_term_by( 'slug', 'pos', 'posbank_product_cat' );
	if ( ! $pos_term || is_wp_error( $pos_term ) ) {
		$inserted = wp_insert_term( 'Máy POS', 'posbank_product_cat', array( 'slug' => 'pos' ) );
		if ( ! is_wp_error( $inserted ) && isset( $inserted['term_id'] ) ) {
			$pos_term = get_term( (int) $inserted['term_id'], 'posbank_product_cat' );
		}
	} else {
		wp_update_term( (int) $pos_term->term_id, 'posbank_product_cat', array( 'name' => 'Máy POS' ) );
	}

	$aio_term = get_term_by( 'slug', 'all-in-one-pos', 'posbank_product_cat' );
	if ( ! $aio_term || is_wp_error( $aio_term ) ) {
		$inserted = wp_insert_term( 'Máy POS tất cả trong một', 'posbank_product_cat', array( 'slug' => 'all-in-one-pos' ) );
		if ( ! is_wp_error( $inserted ) && isset( $inserted['term_id'] ) ) {
			$aio_term = get_term( (int) $inserted['term_id'], 'posbank_product_cat' );
		}
	} else {
		wp_update_term( (int) $aio_term->term_id, 'posbank_product_cat', array( 'name' => 'Máy POS tất cả trong một' ) );
	}

	// 2. Chuyển 4 sản phẩm Máy POS đã seed sang term 'pos'.
	if ( post_type_exists( 'posbank_product' ) ) {
		$pos_slugs = array( 'mazic-prime-1560', 'forged-1560', 'apexa-1560', 'edge-1560' );
		foreach ( $pos_slugs as $slug ) {
			$prod = get_page_by_path( $slug, OBJECT, 'posbank_product' );
			if ( $prod ) {
				wp_set_object_terms( (int) $prod->ID, array( 'pos' ), 'posbank_product_cat', false );
			}
		}

		// Đảm bảo MINT thuộc 'all-in-one-pos' nếu đã tồn tại.
		$mint_prod = get_page_by_path( 'mint', OBJECT, 'posbank_product' );
		if ( $mint_prod ) {
			wp_set_object_terms( (int) $mint_prod->ID, array( 'all-in-one-pos' ), 'posbank_product_cat', false );
		}
	}

	// 3. Cập nhật dl_product_category trên các tài liệu posbank_download đang gắn all-in-one-pos.
	if (
		post_type_exists( 'posbank_download' )
		&& $pos_term && ! is_wp_error( $pos_term )
		&& $aio_term && ! is_wp_error( $aio_term )
	) {
		$pos_tid    = (string) $pos_term->term_id;
		$aio_tid    = (string) $aio_term->term_id;
		$pos_tokens = array( 'FORGED', 'MAZIC PRIME', 'APEXA', 'EDGE' );
		$all_dls    = get_posts(
			array(
				'post_type'      => 'posbank_download',
				'post_status'    => 'any',
				'posts_per_page' => 200,
			)
		);

		foreach ( $all_dls as $dl ) {
			$cats = posbank_vn_get_acf_or_meta( $dl->ID, 'dl_product_category', '', array() );
			if ( ! is_array( $cats ) || empty( $cats ) ) {
				continue;
			}
			$cats_str = array_map( 'strval', $cats );
			if ( ! in_array( $aio_tid, $cats_str, true ) ) {
				continue;
			}

			$title_upper  = strtoupper( (string) $dl->post_title );
			$is_pos_model = false;
			foreach ( $pos_tokens as $tok ) {
				if ( false !== strpos( $title_upper, $tok ) ) {
					$is_pos_model = true;
					break;
				}
			}

			if ( $is_pos_model ) {
				// Thay all-in-one-pos bằng pos cho tài liệu riêng của 4 model POS.
				$updated = array();
				foreach ( $cats_str as $cid ) {
					$updated[] = ( $cid === $aio_tid ) ? $pos_tid : $cid;
				}
				$updated = array_values( array_unique( $updated ) );
			} else {
				// Tài liệu dùng chung: giữ all-in-one-pos và bổ sung thêm pos.
				if ( in_array( $pos_tid, $cats_str, true ) ) {
					continue;
				}
				$updated = array_values( array_unique( array_merge( array( $pos_tid ), $cats_str ) ) );
			}

			posbank_vn_setup_save_acf( $dl->ID, 'field_pbvn_dl_product_category', 'dl_product_category', $updated );
		}
	}

	// 4. Cập nhật cta_url của Hero slide 1 nếu đang trỏ về /danh-muc-san-pham/all-in-one-pos/.
	$saved_settings = get_option( 'pbvn_site_settings', null );
	if ( is_array( $saved_settings ) && ! empty( $saved_settings['hero_slides'][0]['cta_url'] ) ) {
		$cur_url = (string) $saved_settings['hero_slides'][0]['cta_url'];
		if ( false !== strpos( $cur_url, '/danh-muc-san-pham/all-in-one-pos' ) ) {
			$saved_settings['hero_slides'][0]['cta_url'] = home_url( '/danh-muc-san-pham/pos/' );
			update_option( 'pbvn_site_settings', $saved_settings );
		}
	}
}

/**
 * Migration v1.0.11: Đồng bộ đầy đủ 52 sản phẩm, ảnh thật & thông số kỹ thuật chính gốc
 * từ `inc/posbank-official-products.json` (kéo trực tiếp từ https://posbank.com).
 * Thay thế toàn bộ ảnh/thông số ước lượng cũ bằng dữ liệu chuẩn từ hãng.
 */
function posbank_vn_migrate_official_catalog_111() {
	if ( ! post_type_exists( 'posbank_product' ) || ! function_exists( 'posbank_vn_seeded_product_blueprints' ) ) {
		return;
	}

	$acf_sync_map = array(
		'model'           => array( 'field_pbvn_pb_model_code', 'pb_model_code' ),
		'short_desc'      => array( 'field_pbvn_pb_short_desc', 'pb_short_desc' ),
		'highlights'      => array( 'field_pbvn_pb_highlights', 'pb_highlights' ),
		'display_metrics' => array( 'field_pbvn_pb_display_metrics', 'pb_display_metrics' ),
		'cpu_variants'    => array( 'field_pbvn_pb_cpu_variants', 'pb_cpu_variants' ),
		'applications'    => array( 'field_pbvn_pb_applications', 'pb_applications' ),
		'spec_system'     => array( 'field_pbvn_pb_spec_system', 'pb_spec_system' ),
		'spec_display'    => array( 'field_pbvn_pb_spec_display', 'pb_spec_display' ),
		'spec_interface'  => array( 'field_pbvn_pb_spec_interface', 'pb_spec_interface' ),
		'spec_power'      => array( 'field_pbvn_pb_spec_power', 'pb_spec_power' ),
		'spec_physical'   => array( 'field_pbvn_pb_spec_physical', 'pb_spec_physical' ),
		'spec_options'    => array( 'field_pbvn_pb_spec_options', 'pb_spec_options' ),
		'sort_order'      => array( 'field_pbvn_pb_sort_order', 'pb_sort_order' ),
	);

	foreach ( posbank_vn_seeded_product_blueprints() as $bp ) {
		if ( empty( $bp['slug'] ) || empty( $bp['title'] ) ) {
			continue;
		}

		$prod = get_page_by_path( $bp['slug'], OBJECT, 'posbank_product' );
		if ( ! $prod ) {
			$new_id = wp_insert_post(
				array(
					'post_type'    => 'posbank_product',
					'post_status'  => 'publish',
					'post_title'   => $bp['title'],
					'post_name'    => $bp['slug'],
					'post_excerpt' => $bp['short_desc'],
					'post_content' => $bp['content'],
					'menu_order'   => (int) $bp['sort_order'],
				),
				true
			);
			if ( is_wp_error( $new_id ) || ! $new_id ) {
				continue;
			}
			$pid = (int) $new_id;
		} else {
			$pid = (int) $prod->ID;
			wp_update_post(
				array(
					'ID'           => $pid,
					'post_title'   => $bp['title'],
					'post_excerpt' => $bp['short_desc'],
					'post_content' => $bp['content'],
					'menu_order'   => (int) $bp['sort_order'],
				)
			);
		}

		// Taxonomy chính gốc.
		if ( ! empty( $bp['cat'] ) && taxonomy_exists( 'posbank_product_cat' ) ) {
			wp_set_object_terms( $pid, array( $bp['cat'] ), 'posbank_product_cat', false );
		}
		if ( ! empty( $bp['series'] ) && taxonomy_exists( 'posbank_product_series' ) ) {
			wp_set_object_terms( $pid, array( $bp['series'] ), 'posbank_product_series', false );
		}
		if ( taxonomy_exists( 'posbank_product_os' ) ) {
			wp_set_object_terms( $pid, ! empty( $bp['os'] ) ? $bp['os'] : array(), 'posbank_product_os', false );
		}
		if ( taxonomy_exists( 'posbank_product_badge' ) ) {
			wp_set_object_terms( $pid, ! empty( $bp['badge'] ) ? $bp['badge'] : array(), 'posbank_product_badge', false );
		}

		// Ảnh đại diện & gallery thật từ cdn.posbank.com (lưu cục bộ tại assets/posbank/products/).
		if ( ! empty( $bp['image'] ) ) {
			update_post_meta( $pid, '_pbvn_default_image', $bp['image'] );
		}
		update_post_meta( $pid, '_pbvn_default_gallery', ! empty( $bp['gallery'] ) ? $bp['gallery'] : array() );

		// Lưu nhóm thẻ dòng máy (để gom 7 thẻ POS chuẩn posbank.com) & nguồn chính hãng.
		if ( ! empty( $bp['card_group'] ) ) {
			update_post_meta( $pid, '_pbvn_card_group', sanitize_text_field( (string) $bp['card_group'] ) );
		}
		if ( ! empty( $bp['card_subtitle'] ) ) {
			update_post_meta( $pid, '_pbvn_card_subtitle', sanitize_text_field( (string) $bp['card_subtitle'] ) );
		}
		if ( ! empty( $bp['series_heading'] ) ) {
			update_post_meta( $pid, '_pbvn_series_heading', sanitize_text_field( (string) $bp['series_heading'] ) );
		}
		if ( ! empty( $bp['datasheet_url'] ) ) {
			update_post_meta( $pid, '_pbvn_datasheet', esc_url_raw( $bp['datasheet_url'] ) );
		}
		if ( ! empty( $bp['source_url'] ) ) {
			update_post_meta( $pid, '_pbvn_official_source_url', esc_url_raw( $bp['source_url'] ) );
		}

		// Cập nhật toàn bộ ACF fields (ghi đè sạch thông số ước lượng cũ bằng thông số thật từ hãng).
		foreach ( $acf_sync_map as $bp_key => $meta_pair ) {
			$val = isset( $bp[ $bp_key ] ) ? $bp[ $bp_key ] : '';
			posbank_vn_setup_save_acf( $pid, $meta_pair[0], $meta_pair[1], $val );
		}
		update_post_meta( $pid, '_pbvn_model', (string) $bp['model'] );
		update_post_meta( $pid, '_pbvn_short_desc', (string) $bp['short_desc'] );
	}
}

/**
 * Migration v1.0.12: Chuyển vào thùng rác 6 model đang bị posbank.com ẩn trong comment HTML
 * (tránh hiển thị các model chưa công khai/404 trên website hãng).
 */
function posbank_vn_cleanup_hidden_vendor_models_112() {
	if ( ! post_type_exists( 'posbank_product' ) ) {
		return;
	}
	$hidden_slugs = array(
		'apexa-cx-1560',
		'dcr-x86-1330',
		'dcr-x86',
		'dcr-a2-1330',
		'dcr-a2-970',
		'boxpos',
	);
	foreach ( $hidden_slugs as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'posbank_product' );
		if ( $post && 'trash' !== $post->post_status ) {
			wp_trash_post( (int) $post->ID );
		}
	}
}

/**
 * Migration v1.0.13:
 * 1) Đồng bộ trực tiếp thông tin pháp nhân & 3 địa chỉ chi nhánh Multimex mới vào `pbvn_site_settings`.
 * 2) Đồng bộ trực tiếp 4 bài tin tức sự kiện chính gốc POSBANK (NRF 2027, GITEX Global 2026,
 *    RSPA 2026, COMPUTEX 2026) kèm 4 ảnh gốc trong `uploads/news_th/` vào CPT `posbank_news`.
 */
function posbank_vn_migrate_sync_official_home_113() {
	// 1. Cập nhật trực tiếp pbvn_site_settings với thông tin Multimex mới nhất.
	$defaults = posbank_vn_default_settings();
	$saved    = get_option( 'pbvn_site_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$sync_keys = array(
		'company_name',
		'short_name',
		'tax_code',
		'address_hn',
		'address_dn',
		'address_hcm',
		'phone_hn',
		'phone_hcm',
		'website',
		'facebook_url',
		'distributor_article',
	);
	foreach ( $sync_keys as $k ) {
		if ( isset( $defaults[ $k ] ) ) {
			$saved[ $k ] = $defaults[ $k ];
		}
	}
	// Reset link map HN cũ nếu từng lưu map của địa chỉ cũ.
	if ( ! empty( $saved['map_hn'] ) && false !== stripos( (string) $saved['map_hn'], 'Dinh+Cong' ) ) {
		$saved['map_hn'] = '';
	}
	update_option( 'pbvn_site_settings', $saved );

	// 2. Đồng bộ trọn bộ 42 bài Tin tức & Sự kiện chính gốc (11 trang) từ posbank.com vào CPT posbank_news.
	if ( ! post_type_exists( 'posbank_news' ) ) {
		return;
	}

	$official_samples = function_exists( 'posbank_vn_official_news_articles' )
		? posbank_vn_official_news_articles()
		: ( function_exists( 'posbank_vn_official_news_samples' ) ? posbank_vn_official_news_samples() : array() );

	if ( empty( $official_samples ) ) {
		return;
	}

	$official_slugs = array();

	foreach ( $official_samples as $item ) {
		$official_slugs[] = $item['slug'];
		$existing         = get_page_by_path( $item['slug'], OBJECT, 'posbank_news' );

		$postarr = array(
			'post_type'     => 'posbank_news',
			'post_status'   => 'publish',
			'post_title'    => $item['title'],
			'post_name'     => $item['slug'],
			'post_excerpt'  => $item['excerpt'],
			'post_content'  => $item['content'],
			'post_date'     => $item['date'],
			'post_date_gmt' => get_gmt_from_date( $item['date'] ),
		);

		if ( $existing ) {
			$postarr['ID'] = (int) $existing->ID;
			$nid           = (int) wp_update_post( $postarr );
		} else {
			$nid = (int) wp_insert_post( $postarr );
		}

		if ( $nid <= 0 || is_wp_error( $nid ) ) {
			continue;
		}

		if ( taxonomy_exists( 'posbank_news_cat' ) && ! empty( $item['cat'] ) ) {
			wp_set_object_terms( $nid, array( $item['cat'] ), 'posbank_news_cat', false );
		}

		// Gán ảnh đại diện chính gốc cục bộ từ uploads/news_official/ và danh sách ảnh thân bài (nếu có).
		delete_post_thumbnail( $nid );
		update_post_meta( $nid, '_pbvn_default_image', $item['image'] );
		update_post_meta( $nid, '_pbvn_news_excerpt', $item['excerpt'] );
		if ( ! empty( $item['body_images'] ) && is_array( $item['body_images'] ) ) {
			update_post_meta( $nid, '_pbvn_news_body_images', array_values( $item['body_images'] ) );
		} else {
			delete_post_meta( $nid, '_pbvn_news_body_images' );
		}
	}

	// Chuyển vào thùng rác các bài tin mẫu cũ ngoài danh sách 42 sự kiện chính gốc.
	$old_news = get_posts(
		array(
			'post_type'      => 'posbank_news',
			'post_status'    => 'publish',
			'posts_per_page' => 200,
		)
	);
	foreach ( $old_news as $npost ) {
		if ( ! in_array( $npost->post_name, $official_slugs, true ) ) {
			wp_trash_post( (int) $npost->ID );
		}
	}
}

/**
 * Migration v1.0.14 / v1.0.22:
 * Đồng bộ trọn bộ 24 Dự án tiêu biểu chính gốc từ posbank.com/marketing/case.php
 * (5 trang × 5 bài/trang, 48 ảnh cục bộ trong uploads/case_official/, Việt hóa 100%)
 * trực tiếp vào CPT `posbank_case_study` trên LocalWP.
 */
function posbank_vn_migrate_sync_case_studies_114() {
	if ( ! post_type_exists( 'posbank_case_study' ) || ! function_exists( 'posbank_vn_official_case_studies' ) ) {
		return;
	}

	$official_cases = posbank_vn_official_case_studies();
	if ( empty( $official_cases ) ) {
		return;
	}

	$official_slugs = array();

	foreach ( $official_cases as $item ) {
		$official_slugs[] = $item['slug'];
		$existing         = get_page_by_path( $item['slug'], OBJECT, 'posbank_case_study' );

		$postarr = array(
			'post_type'     => 'posbank_case_study',
			'post_status'   => 'publish',
			'post_title'    => $item['title'],
			'post_name'     => $item['slug'],
			'post_excerpt'  => $item['excerpt'],
			'post_content'  => $item['content'],
			'post_date'     => $item['date'],
			'post_date_gmt' => get_gmt_from_date( $item['date'] ),
		);

		if ( $existing ) {
			$postarr['ID'] = (int) $existing->ID;
			$cid           = (int) wp_update_post( $postarr );
		} else {
			$cid = (int) wp_insert_post( $postarr );
		}

		if ( $cid <= 0 || is_wp_error( $cid ) ) {
			continue;
		}

		if ( taxonomy_exists( 'posbank_case_industry' ) && ! empty( $item['industry'] ) ) {
			wp_set_object_terms( $cid, array( $item['industry'] ), 'posbank_case_industry', false );
		}

		delete_post_thumbnail( $cid );
		update_post_meta( $cid, '_pbvn_default_image', $item['thumb'] );
		update_post_meta( $cid, '_pbvn_case_hero_image', $item['hero'] );
		posbank_vn_setup_save_acf( $cid, 'field_pbvn_cs_client_name', 'cs_client_name', $item['client'] );
		posbank_vn_setup_save_acf( $cid, 'field_pbvn_cs_location', 'cs_location', $item['location'] );
		posbank_vn_setup_save_acf( $cid, 'field_pbvn_cs_year', 'cs_year', $item['year'] );
	}

	// Chuyển vào thùng rác các bài dự án mẫu cũ ngoài danh sách 24 dự án chính gốc.
	$old_cases = get_posts(
		array(
			'post_type'      => 'posbank_case_study',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
		)
	);
	foreach ( $old_cases as $cpost ) {
		if ( ! in_array( $cpost->post_name, $official_slugs, true ) ) {
			wp_trash_post( (int) $cpost->ID );
		}
	}
}

/**
 * Migration v1.0.16:
 * Đồng bộ dữ liệu Việt hóa 100% chuẩn 1:1 posbank.com cho toàn bộ model đã có file
 * trong `inc/product-landing/{slug}.php` trực tiếp vào DB LocalWP
 * (mô tả ngắn, điểm nổi bật, chỉ số màn hình, bộ xử lý, ứng dụng, 6 nhóm thông số kỹ thuật & datasheet).
 */
function posbank_vn_migrate_official_landings_116() {
	if ( ! post_type_exists( 'posbank_product' ) || ! function_exists( 'posbank_vn_list_official_landing_slugs' ) ) {
		return;
	}

	$spec_fields = array(
		0 => array( 'field_pbvn_pb_spec_system', 'pb_spec_system' ),
		1 => array( 'field_pbvn_pb_spec_display', 'pb_spec_display' ),
		2 => array( 'field_pbvn_pb_spec_interface', 'pb_spec_interface' ),
		3 => array( 'field_pbvn_pb_spec_power', 'pb_spec_power' ),
		4 => array( 'field_pbvn_pb_spec_physical', 'pb_spec_physical' ),
		5 => array( 'field_pbvn_pb_spec_options', 'pb_spec_options' ),
	);

	foreach ( posbank_vn_list_official_landing_slugs() as $slug ) {
		$prod = get_page_by_path( $slug, OBJECT, 'posbank_product' );
		if ( ! $prod ) {
			continue;
		}
		$o = posbank_vn_get_official_landing_data( $slug );
		if ( ! $o ) {
			continue;
		}
		$pid        = (int) $prod->ID;
		$short_desc = wp_strip_all_tags( (string) $o['hero']['desc'] );

		wp_update_post(
			array(
				'ID'           => $pid,
				'post_excerpt' => $short_desc,
			)
		);
		posbank_vn_setup_save_acf( $pid, 'field_pbvn_pb_short_desc', 'pb_short_desc', $short_desc );
		update_post_meta( $pid, '_pbvn_short_desc', $short_desc );
		update_post_meta( $pid, '_pbvn_model', (string) $o['model'] );

		if ( ! empty( $o['datasheet_url'] ) ) {
			update_post_meta( $pid, '_pbvn_datasheet', esc_url_raw( $o['datasheet_url'] ) );
		}

		// Điểm nổi bật
		$hl_lines = array();
		if ( ! empty( $o['versatile']['items'] ) ) {
			foreach ( $o['versatile']['items'] as $v ) {
				$ico_name   = ! empty( $v['icon'] ) ? basename( $v['icon'] ) : '';
				$label_txt  = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( '<br>', ' ', (string) $v['label'] ) ) ) );
				$hl_lines[] = $ico_name ? ( $ico_name . ' | ' . $label_txt ) : $label_txt;
			}
		}
		posbank_vn_setup_save_acf( $pid, 'field_pbvn_pb_highlights', 'pb_highlights', implode( "\n", $hl_lines ) );

		// 4 chỉ số màn hình
		$dm_lines = array();
		if ( ! empty( $o['display']['metrics'] ) ) {
			foreach ( $o['display']['metrics'] as $m ) {
				$dm_lines[] = $m['value'] . ' | ' . $m['key'];
			}
		}
		posbank_vn_setup_save_acf( $pid, 'field_pbvn_pb_display_metrics', 'pb_display_metrics', implode( "\n", $dm_lines ) );

		// CPU variants
		$cpu_lines = array();
		if ( ! empty( $o['processor']['summary_lines'] ) ) {
			foreach ( $o['processor']['summary_lines'] as $line ) {
				$cpu_lines[] = $o['model'] . ' | ' . $line;
			}
		}
		posbank_vn_setup_save_acf( $pid, 'field_pbvn_pb_cpu_variants', 'pb_cpu_variants', implode( "\n", $cpu_lines ) );

		// Applications
		$app_lines = array();
		if ( ! empty( $o['applications']['items'] ) ) {
			foreach ( $o['applications']['items'] as $app ) {
				$app_lines[] = $app['label'] . ' | Lắp đặt chính hãng cho ' . $o['model'];
			}
		}
		posbank_vn_setup_save_acf( $pid, 'field_pbvn_pb_applications', 'pb_applications', implode( "\n", $app_lines ) );

		// 6 nhóm thông số kỹ thuật
		foreach ( $spec_fields as $idx => $pair ) {
			if ( empty( $o['specs'][ $idx ]['rows'] ) ) {
				continue;
			}
			$lines = array();
			foreach ( $o['specs'][ $idx ]['rows'] as $row ) {
				$val_one_line = preg_replace( '/\s*\r?\n\s*/', ' ; ', trim( (string) $row['val'] ) );
				$lines[]      = $row['key'] . ' | ' . $val_one_line;
			}
			posbank_vn_setup_save_acf( $pid, $pair[0], $pair[1], implode( "\n", $lines ) );
		}
	}
}
