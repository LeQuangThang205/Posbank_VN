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

define( 'POSBANK_VN_SETUP_VERSION', '1.0.8' );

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
			'title'    => 'OEM·ODM',
			'template' => 'page-oem-odm.php',
		),
		'mdm'        => array(
			'title'    => 'MDM',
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
			'title'    => 'Câu hỏi thường gặp (FAQ)',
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

	/* 2. Khởi tạo & chuẩn hoá 11 danh mục sản phẩm, di chuyển an toàn term 'pos' cũ */
	if ( taxonomy_exists( 'posbank_product_cat' ) ) {
		foreach ( posbank_vn_product_categories() as $slug => $cat ) {
			$term_check = term_exists( $slug, 'posbank_product_cat' );
			if ( ! $term_check ) {
				wp_insert_term(
					$cat['name'],
					'posbank_product_cat',
					array( 'slug' => $slug )
				);
			} elseif ( 'all-in-one-pos' === $slug ) {
				$aio_id = is_array( $term_check ) ? (int) $term_check['term_id'] : (int) $term_check;
				wp_update_term(
					$aio_id,
					'posbank_product_cat',
					array( 'name' => $cat['name'] )
				);
			}
		}

		// Gộp an toàn sản phẩm từ term cũ 'pos' sang 'all-in-one-pos' trước khi xoá 'pos'.
		$old_pos_term = get_term_by( 'slug', 'pos', 'posbank_product_cat' );
		$aio_term     = get_term_by( 'slug', 'all-in-one-pos', 'posbank_product_cat' );
		if ( $old_pos_term && ! is_wp_error( $old_pos_term ) && $aio_term && ! is_wp_error( $aio_term ) ) {
			$object_ids = get_objects_in_term( (int) $old_pos_term->term_id, 'posbank_product_cat' );
			if ( is_array( $object_ids ) && ! empty( $object_ids ) ) {
				foreach ( $object_ids as $obj_id ) {
					wp_set_object_terms( (int) $obj_id, (int) $aio_term->term_id, 'posbank_product_cat', true );
				}
			}
			wp_delete_term( (int) $old_pos_term->term_id, 'posbank_product_cat' );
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
			if ( ! term_exists( $slug, 'posbank_download_type' ) ) {
				wp_insert_term(
					$name,
					'posbank_download_type',
					array( 'slug' => $slug )
				);
			}
		}
	}

	if ( taxonomy_exists( 'posbank_faq_cat' ) && function_exists( 'posbank_vn_faq_categories' ) ) {
		foreach ( posbank_vn_faq_categories() as $slug => $name ) {
			if ( ! term_exists( $slug, 'posbank_faq_cat' ) ) {
				wp_insert_term(
					$name,
					'posbank_faq_cat',
					array( 'slug' => $slug )
				);
			}
		}
	}

	if ( taxonomy_exists( 'posbank_case_industry' ) && function_exists( 'posbank_vn_case_industries' ) ) {
		foreach ( posbank_vn_case_industries() as $slug => $name ) {
			if ( ! term_exists( $slug, 'posbank_case_industry' ) ) {
				wp_insert_term(
					$name,
					'posbank_case_industry',
					array( 'slug' => $slug )
				);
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

	/* 3d. Khởi tạo 1 lần Form 1 (Tư vấn & Báo giá) trong Fluent Forms nếu plugin đang kích hoạt */
	if ( function_exists( 'posbank_vn_ff_maybe_create_quote_form' ) ) {
		posbank_vn_ff_maybe_create_quote_form();
	}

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
			'cats'     => array( 'all-in-one-pos', 'kds' ),
			'excerpt'  => 'Đồng bộ phần cứng quầy thu ngân và màn hình hiển thị bếp chuẩn chống bụi nước giúp rút ngắn thời gian phục vụ giờ cao điểm.',
			'content'  => '<p><strong>Bối cảnh triển khai:</strong> Với hơn 12 cơ sở tại khu vực nội thành Hà Nội, chuỗi nhà hàng cần một hệ thống phần cứng hoạt động bền bỉ 14–16 giờ/ngày, chống hơi nóng và dầu mỡ tại khu bếp trung tâm.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Multimex Việt Nam tư vấn kết hợp máy tính tiền cảm ứng All-in-One POS (dòng FORGED / MAZIC PRIME) tại quầy thu ngân và màn hình bếp KDS chuẩn IP54 tích hợp nguồn PoE gọn gàng.</p><p><strong>Kết quả vận hành:</strong> Giảm đáng kể sai sót truyền đơn giữa quầy và bếp, tối ưu tốc độ ra món và đồng bộ hóa công tác bảo trì trên toàn chuỗi.</p>',
		),
		array(
			'title'    => 'Chuẩn hóa quầy thu ngân All-in-One POS cho hệ thống bán lẻ thời trang & mỹ phẩm',
			'industry' => 'ban-le',
			'client'   => 'Chuỗi Bán lẻ An Khang Retail',
			'location' => 'TP. Hồ Chí Minh',
			'year'     => '2026',
			'cats'     => array( 'all-in-one-pos', 'pos-printer' ),
			'excerpt'  => 'Thiết kế tinh gọn, vận hành êm ái không quạt và đồng bộ thiết bị ngoại vi giúp nâng tầm thẩm mỹ không gian mua sắm hiện đại.',
			'content'  => '<p><strong>Bối cảnh triển khai:</strong> Hệ thống cửa hàng tại các trung tâm thương mại TP.HCM yêu cầu thiết bị POS có ngoại hình sang trọng, giấu dây gọn gàng và tương thích với đầu đọc mã vạch, máy in hóa đơn nhiệt tốc độ cao.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Trang bị đồng loạt All-in-One POS vỏ nhôm đúc không quạt kết hợp máy in hóa đơn nhiệt POS Printer nhỏ gọn ngay dưới quầy.</p><p><strong>Kết quả vận hành:</strong> Rút ngắn thời gian thanh toán mỗi lượt khách trong các đợt cao điểm khuyến mãi và đảm bảo vận hành ổn định, dễ nâng cấp SSD/RAM khi mở rộng phần mềm.</p>',
		),
		array(
			'title'    => 'Lắp đặt Kiosk tự thanh toán MAZIC K cho chuỗi Siêu thị Mini miền Trung',
			'industry' => 'sieu-thi',
			'client'   => 'Hệ thống Siêu thị Xanh Mart',
			'location' => 'Đà Nẵng',
			'year'     => '2025',
			'cats'     => array( 'kiosk', 'pos-printer' ),
			'excerpt'  => 'Bổ sung làn tự thanh toán Self-Checkout giúp giảm tải cho quầy thu ngân truyền thống và hỗ trợ khách hàng thanh toán không tiền mặt.',
			'content'  => '<p><strong>Bối cảnh triển khai:</strong> Vào khung giờ tan tầm, các siêu thị mini tại Đà Nẵng thường xảy ra tình trạng xếp hàng chờ thanh toán cho các giỏ hàng nhỏ từ 1–5 sản phẩm.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Multimex triển khai cụm Kiosk tự phục vụ MAZIC K tích hợp đầu đọc mã vạch 2D, máy in hóa đơn tích hợp sẵn và giá gắn thiết bị quét QR/thẻ ngân hàng.</p><p><strong>Kết quả vận hành:</strong> Giải phóng lưu lượng khách tại quầy chính, mang lại trải nghiệm tự thanh toán hiện đại và tối ưu định biên nhân sự ca tối.</p>',
		),
		array(
			'title'    => 'Hệ thống POS lễ tân & gọi món tại bàn cho tổ hợp Khách sạn – Resort',
			'industry' => 'khach-san',
			'client'   => 'Ocean View Hospitality Group',
			'location' => 'Đà Nẵng – Nha Trang',
			'year'     => '2025',
			'cats'     => array( 'all-in-one-pos', 'table-ordering', 'tablet' ),
			'excerpt'  => 'Đồng bộ trải nghiệm dịch vụ từ quầy lễ tân, khu vực nhà hàng buffet đến gọi món tại bàn bằng hệ sinh thái phần cứng POSBANK.',
			'content'  => '<p><strong>Bối cảnh triển khai:</strong> Khu nghỉ dưỡng cần đồng nhất thiết bị phần cứng giữa sảnh check-in, nhà hàng Âu – Á và quầy lounge ngoài trời với tiêu chuẩn độ bền cao trong môi trường ven biển.</p><p><strong>Giải pháp thiết bị POSBANK:</strong> Lắp đặt máy All-in-One POS cho lễ tân và thu ngân trung tâm, kết hợp thiết bị gọi món tại bàn Table Ordering và máy tính bảng chuyên dụng cho nhân viên phục vụ.</p><p><strong>Kết quả vận hành:</strong> Tăng tính chuyên nghiệp khi phục vụ khách quốc tế, đồng bộ dữ liệu gọi món trực tiếp về bếp và được hỗ trợ kỹ thuật kịp thời qua trung tâm Multimex miền Trung.</p>',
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
		foreach ( array( 'NEW', 'BEST', 'OEM-ODM' ) as $badge_name ) {
			if ( ! term_exists( $badge_name, 'posbank_product_badge' ) ) {
				wp_insert_term( $badge_name, 'posbank_product_badge', array( 'slug' => sanitize_title( $badge_name ) ) );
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

		// Tìm hoặc tạo Datasheet chung theo model.
		$model   = (string) posbank_vn_get_acf_or_meta( $pid, 'pb_model_code', '_pbvn_model', $prod->post_title );
		$dl_post = get_page_by_title( 'Datasheet kỹ thuật ' . $model, OBJECT, 'posbank_download' );
		if ( ! $dl_post ) {
			$new_dl_id = wp_insert_post(
				array(
					'post_type'   => 'posbank_download',
					'post_status' => 'publish',
					'post_title'  => 'Datasheet kỹ thuật ' . $model,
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
			'fb-nha-hang' => array( 'all-in-one-pos', 'kds' ),
			'ban-le'      => array( 'all-in-one-pos', 'pos-printer' ),
			'sieu-thi'    => array( 'kiosk', 'pos-printer' ),
			'khach-san'   => array( 'all-in-one-pos', 'table-ordering', 'tablet' ),
		);
		foreach ( $cases as $cs ) {
			$cur_used = posbank_vn_get_acf_or_meta( $cs->ID, 'cs_used_products', '', array() );
			if ( ! empty( $cur_used ) ) {
				continue;
			}
			$ind_terms = get_the_terms( $cs->ID, 'posbank_case_industry' );
			$pick_cats = array( 'all-in-one-pos' );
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
					'title'    => 'Catalogue tổng quan sản phẩm POSBANK Việt Nam',
					'type'     => 'catalogue',
					'cats'     => array( 'all-in-one-pos', 'kiosk', 'kds' ),
					'version'  => '2026 Ed.',
					'date'     => '20260301',
					'url'      => 'https://www.posbank.com/en/support/download/',
					'pick_all' => true,
				),
				array(
					'title'    => 'Datasheet kỹ thuật dòng All-in-One POS (FORGED / MAZIC PRIME)',
					'type'     => 'datasheet',
					'cats'     => array( 'all-in-one-pos' ),
					'version'  => 'v2.1',
					'date'     => '20260215',
					'url'      => 'https://www.posbank.com/en/support/download/',
					'pick_all' => false,
				),
				array(
					'title'    => 'Datasheet kỹ thuật Kiosk tự phục vụ MAZIC K',
					'type'     => 'datasheet',
					'cats'     => array( 'kiosk' ),
					'version'  => 'v1.4',
					'date'     => '20260220',
					'url'      => 'https://www.posbank.com/en/support/download/',
					'pick_all' => false,
				),
				array(
					'title'    => 'Bộ Driver & Firmware POS Windows 10/11 (All-in-One POS & Panel PC)',
					'type'     => 'firmware-drivers',
					'cats'     => array( 'all-in-one-pos', 'panel-pc' ),
					'version'  => 'v3.0.2',
					'date'     => '20260310',
					'url'      => 'https://www.posbank.com/en/support/download/',
					'pick_all' => false,
				),
				array(
					'title'    => 'Driver máy in nhiệt POS Printer & công cụ cấu hình Utility',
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
					'cats'     => array( 'all-in-one-pos', 'kiosk', 'kds', 'pos-monitor' ),
					'version'  => 'Rev 1.2',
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
					'content' => '<p>Có. Các dòng All-in-One POS và Kiosk POSBANK vận hành trên nền tảng Windows (Intel Core / Celeron) hoặc Android tiêu chuẩn, tương thích tốt với đa số phần mềm POS, F&amp;B, ERP và thiết bị thanh toán QR/thẻ phổ biến tại Việt Nam.</p>',
					'cat'     => 'driver-phan-mem',
					'top10'   => 1,
					'order'   => 20,
				),
				array(
					'title'   => 'Làm thế nào để tải đúng Driver và Firmware cho model đang sử dụng?',
					'content' => '<p>Quý khách truy cập mục <strong>Trung tâm tải về</strong>, chọn Loại tài liệu là <em>Firmware &amp; Drivers</em>, sau đó lọc theo Danh mục sản phẩm và đúng Model. Nếu chưa thấy bản driver phù hợp hệ điều hành, vui lòng gửi yêu cầu kèm mã Serial Number (S/N) cho kỹ thuật Multimex.</p>',
					'cat'     => 'driver-phan-mem',
					'top10'   => 1,
					'order'   => 30,
				),
				array(
					'title'   => 'Màn hình cảm ứng bị lệch điểm hoặc không phản hồi thì xử lý thế nào?',
					'content' => '<p>Trước tiên hãy vệ sinh bề mặt kính bằng khăn microfiber khô/ẩm nhẹ và kiểm tra lại dây tín hiệu USB/eDP kết nối màn hình. Sau đó chạy công cụ hiệu chỉnh cảm ứng (Touch Calibration) trên Windows hoặc cập nhật lại driver cảm ứng mới nhất từ Trung tâm tải về.</p>',
					'cat'     => 'man-hinh-cam-ung',
					'top10'   => 1,
					'order'   => 40,
				),
				array(
					'title'   => 'Máy POS không lên nguồn khi bấm nút Power cần kiểm tra những gì?',
					'content' => '<p>Vui lòng kiểm tra: (1) ổ cắm điện và đèn báo trên bộ nguồn Adapter; (2) đầu cắm DC vào cổng nguồn mặt sau máy đã khớp chặt chưa; (3) thử ngắt toàn bộ thiết bị ngoại vi USB/máy in rồi khởi động lại. Nếu đèn Adapter tắt hoặc máy vẫn không phản hồi, liên hệ ngay hotline kỹ thuật Multimex để được kiểm tra.</p>',
					'cat'     => 'nguon-khoi-dong',
					'top10'   => 1,
					'order'   => 50,
				),
				array(
					'title'   => 'Có thể nâng cấp RAM, ổ cứng SSD hoặc gắn thêm màn hình phụ cho máy POSBANK không?',
					'content' => '<p>Phần lớn các dòng All-in-One POS như FORGED, MAZIC PRIME hay APEXA thiết kế dạng module dễ tháo mở khay SSD/RAM và hỗ trợ cổng kết nối màn hình khách hàng (VFD, LCD phụ 9.7"/10.1"/15.6") cùng các tùy chọn MSR, iButton, NFC.</p>',
					'cat'     => 'phan-cung-pos',
					'top10'   => 0,
					'order'   => 60,
				),
				array(
					'title'   => 'Thời gian tiếp nhận và xử lý bảo hành tại Multimex là bao lâu?',
					'content' => '<p>Sau khi nhận thông tin Model và S/N, đội ngũ kỹ thuật Multimex hỗ trợ chẩn đoán từ xa ngay trong giờ hành chính. Đối với thiết bị gửi về trung tâm bảo hành Hà Nội, Đà Nẵng hoặc TP.HCM, thời gian kiểm tra tiêu chuẩn là 1–3 ngày làm việc tùy tình trạng linh kiện.</p>',
					'cat'     => 'bao-hanh-multimex',
					'top10'   => 0,
					'order'   => 70,
				),
				array(
					'title'   => 'Cách vệ sinh màn hình cảm ứng điện dung PCAP đúng chuẩn để tránh hư hỏng?',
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
