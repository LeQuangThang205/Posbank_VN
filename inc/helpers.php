<?php
/**
 * POSBANK Việt Nam – Hàm hỗ trợ dùng chung.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL tới thư mục assets/posbank/ của theme.
 *
 * @param string $path Đường dẫn tương đối.
 * @return string
 */
function posbank_vn_asset( $path = '' ) {
	return trailingslashit( get_stylesheet_directory_uri() ) . 'assets/posbank/' . ltrim( $path, '/' );
}

/**
 * URL tới thư mục assets/posbank/vn/ (hình ảnh riêng cho bản Việt Nam).
 *
 * @param string $path Đường dẫn tương đối.
 * @return string
 */
function posbank_vn_vn_asset( $path = '' ) {
	return posbank_vn_asset( 'vn/' . ltrim( $path, '/' ) );
}

/**
 * Chuẩn hoá số điện thoại dùng cho thuộc tính href="tel:...".
 *
 * @param string $phone Số điện thoại gốc.
 * @return string
 */
function posbank_vn_format_tel( $phone ) {
	$clean = preg_replace( '/[^0-9+]/', '', (string) $phone );
	if ( '' === $clean ) {
		return '';
	}
	if ( 0 === strpos( $clean, '0' ) ) {
		return '+84' . substr( $clean, 1 );
	}
	return $clean;
}

/**
 * Giá trị mặc định cho option pbvn_site_settings (dùng làm fallback an toàn).
 *
 * @return array
 */
function posbank_vn_default_settings() {
	$hero_slides = array(
		array(
			'enabled'       => 1,
			'desktop_image' => '',
			'mobile_image'  => '',
			'title'         => 'POSBANK',
			'subtitle'      => 'Công ty sản xuất POS & Kiosk toàn cầu',
			'cta_text'      => 'Xem thêm +',
			'cta_url'       => home_url( '/danh-muc-san-pham/pos/' ),
		),
		array(
			'enabled'       => 1,
			'desktop_image' => '',
			'mobile_image'  => '',
			'title'         => 'MAZIC K',
			'subtitle'      => 'Kiosk đổi mới đột phá',
			'cta_text'      => 'Xem thêm +',
			'cta_url'       => home_url( '/danh-muc-san-pham/kiosk/' ),
		),
		array(
			'enabled'       => 1,
			'desktop_image' => '',
			'mobile_image'  => '',
			'title'         => 'KDS',
			'subtitle'      => 'Hệ thống màn hình hiển thị bếp siêu bền bỉ',
			'cta_text'      => 'Xem thêm +',
			'cta_url'       => home_url( '/danh-muc-san-pham/kds/' ),
		),
		array(
			'enabled'       => 0,
			'desktop_image' => '',
			'mobile_image'  => '',
			'title'         => '',
			'subtitle'      => '',
			'cta_text'      => '',
			'cta_url'       => '',
		),
		array(
			'enabled'       => 0,
			'desktop_image' => '',
			'mobile_image'  => '',
			'title'         => '',
			'subtitle'      => '',
			'cta_text'      => '',
			'cta_url'       => '',
		),
	);

	$stats = array(
		array(
			'number' => '#1',
			'label'  => 'Niêm yết KOSDAQ (Ngành POS)',
		),
		array(
			'number' => '#120+',
			'label'  => 'Nhà phân phối toàn cầu',
		),
		array(
			'number' => '#283K',
			'label'  => 'Sản lượng sản xuất hằng năm',
		),
		array(
			'number' => '#50M',
			'label'  => 'Giải thưởng Tháp xuất khẩu (KITA, 2022)',
		),
	);

	return array(
		// Tab 1: Thông tin Multimex & Liên hệ.
		'company_name'          => 'Công Ty TNHH Thương Mại Và Dịch Vụ Tổng Hợp Multimex Việt Nam',
		'short_name'            => 'Multimex Việt Nam',
		'tax_code'              => '0107267493',
		'address_hn'            => 'Số 24 ngách 1/34 Phan Đình Giót, Phường Phương Liệt, TP. Hà Nội',
		'map_hn'                => '',
		'address_dn'            => 'Số 276/5 đường Hải Phòng, Quận Thanh Khê, Tp. Đà Nẵng',
		'map_dn'                => '',
		'address_hcm'           => 'Số 159/43/12 Bạch Đằng, Phường 2, Quận Tân Bình, Tp. Hồ Chí Minh',
		'map_hcm'               => '',
		'phone_hn'              => '0243.9949.888',
		'phone_hcm'             => '0283.8826.668',
		'hotline'               => '094 145 8866',
		'email_sales'           => 'sale@multimex.com.vn',
		'email_support'         => 'sale@multimex.com.vn',
		'website'               => 'https://multimex.com.vn/',
		'distributor_article'   => 'https://multimex.com.vn/multimex-viet-nam-tu-hao-la-nha-phan-phoi-chinh-thuc-cua-posbank',
		'facebook_url'          => 'https://www.facebook.com/masomavachmultimexvn/',
		'zalo_url'              => '',
		// Tab 2: Trang chủ & Marketing.
		'hero_slides'      => $hero_slides,
		'stats'            => $stats,
		'popup_enabled'    => 0,
		'popup_image'      => '',
		'popup_title'      => '',
		'popup_url'        => '',
		'ga4_id'           => '',
		'gsc_verification' => '',
		'ff_quote_form_id' => 0,
		'ff_tech_form_id'  => 0,
	);
}

/**
 * Lấy toàn bộ cấu hình website từ option pbvn_site_settings kèm fallback mặc định.
 *
 * @return array
 */
function posbank_vn_get_settings() {
	$defaults = posbank_vn_default_settings();
	$saved    = get_option( 'pbvn_site_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$settings = array_merge( $defaults, $saved );

	// Bảo đảm các trường liên hệ cốt lõi không bị rỗng trước khi Admin cấu hình.
	$non_empty_keys = array(
		'company_name',
		'short_name',
		'tax_code',
		'address_hn',
		'address_dn',
		'address_hcm',
		'phone_hn',
		'phone_hcm',
		'hotline',
		'email_sales',
		'website',
		'facebook_url',
	);
	foreach ( $non_empty_keys as $k ) {
		if ( ! isset( $settings[ $k ] ) || '' === trim( (string) $settings[ $k ] ) ) {
			$settings[ $k ] = $defaults[ $k ];
		}
	}

	// Chuẩn hoá đủ 5 slot Hero Slider.
	$raw_slides = ( isset( $saved['hero_slides'] ) && is_array( $saved['hero_slides'] ) ) ? $saved['hero_slides'] : array();
	$slides     = array();
	for ( $i = 0; $i < 5; $i++ ) {
		$row          = ( isset( $raw_slides[ $i ] ) && is_array( $raw_slides[ $i ] ) ) ? $raw_slides[ $i ] : array();
		$slides[ $i ] = array_merge( $defaults['hero_slides'][ $i ], $row );
	}
	$settings['hero_slides'] = $slides;

	// Chuẩn hoá đủ 4 ô số liệu thương hiệu.
	$raw_stats = ( isset( $saved['stats'] ) && is_array( $saved['stats'] ) ) ? $saved['stats'] : array();
	$stats     = array();
	for ( $i = 0; $i < 4; $i++ ) {
		$row         = ( isset( $raw_stats[ $i ] ) && is_array( $raw_stats[ $i ] ) ) ? $raw_stats[ $i ] : array();
		$stats[ $i ] = array_merge( $defaults['stats'][ $i ], $row );
	}
	$settings['stats'] = $stats;

	return $settings;
}

/**
 * Lấy một giá trị cấu hình cụ thể từ pbvn_site_settings.
 *
 * @param string $key     Tên key cấu hình.
 * @param mixed  $default Giá trị mặc định nếu trống hoặc chưa có.
 * @return mixed
 */
function posbank_vn_get_setting( $key, $default = '' ) {
	$settings = posbank_vn_get_settings();
	if ( ! array_key_exists( $key, $settings ) ) {
		return $default;
	}
	$val = $settings[ $key ];
	if ( ( '' === $val || null === $val ) && '' !== $default ) {
		return $default;
	}
	return $val;
}

/**
 * Thông tin liên hệ của Multimex – đơn vị phụ trách thị trường Việt Nam.
 * Đọc động từ option pbvn_site_settings với fallback mặc định.
 *
 * @return array
 */
function posbank_vn_contact_info() {
	$s = posbank_vn_get_settings();

	$email_support = ! empty( $s['email_support'] ) ? $s['email_support'] : $s['email_sales'];

	$info = array(
		'brand'         => 'POSBANK Việt Nam',
		'distributor'   => $s['company_name'],
		'short'         => $s['short_name'],
		'hotline'       => $s['hotline'],
		'hotline_tel'   => posbank_vn_format_tel( $s['hotline'] ),
		'phone_hn'      => $s['phone_hn'],
		'phone_hn_tel'  => posbank_vn_format_tel( $s['phone_hn'] ),
		'phone_hcm'     => $s['phone_hcm'],
		'phone_hcm_tel' => posbank_vn_format_tel( $s['phone_hcm'] ),
		'email'           => $s['email_sales'],
		'email_support'   => $email_support,
		'website'         => $s['website'],
		'distributor_url' => ! empty( $s['distributor_article'] ) ? $s['distributor_article'] : 'https://multimex.com.vn/multimex-viet-nam-tu-hao-la-nha-phan-phoi-chinh-thuc-cua-posbank',
		'facebook'        => $s['facebook_url'],
		'zalo'          => $s['zalo_url'],
		'tax'           => $s['tax_code'],
		'address_hn'    => $s['address_hn'],
		'address_hcm'   => $s['address_hcm'],
		'address_dn'    => $s['address_dn'],
		'map_hn'        => $s['map_hn'],
		'map_hcm'       => $s['map_hcm'],
		'map_dn'        => $s['map_dn'],
	);

	return apply_filters( 'posbank_vn_contact_info', $info );
}

/**
 * Danh sách 12 nhóm danh mục sản phẩm chuẩn (slug => tên + icon mobile).
 * Dùng cho menu, bộ lọc và seed tự động khi chưa có term.
 *
 * @return array
 */
function posbank_vn_product_categories() {
	return array(
		'pos'               => array( 'name' => 'Máy POS', 'icon' => 'ico-mob-hardware-list03.png' ),
		'all-in-one-pos'    => array( 'name' => 'Máy POS tất cả trong một', 'icon' => 'ico-mob-hardware-list17.png' ),
		'kiosk'             => array( 'name' => 'Kiosk tự phục vụ', 'icon' => 'ico-mob-hardware-list18.png' ),
		'panel-pc'          => array( 'name' => 'Máy tính công nghiệp', 'icon' => 'ico-mob-hardware-list15.png' ),
		'kds'               => array( 'name' => 'Màn hình hiển thị bếp', 'icon' => 'ico-mob-hardware-list15.png' ),
		'tablet'            => array( 'name' => 'Máy tính bảng POS', 'icon' => 'ico-mob-hardware-list15.png' ),
		'table-ordering'    => array( 'name' => 'Thiết bị gọi món tại bàn', 'icon' => 'ico-mob-hardware-list20.png' ),
		'box-pc'            => array( 'name' => 'Máy tính nhúng mini', 'icon' => 'ico-mob-hardware-list09.png' ),
		'pos-monitor'       => array( 'name' => 'Màn hình cảm ứng POS', 'icon' => 'ico-mob-hardware-list11.png' ),
		'pos-printer'       => array( 'name' => 'Máy in hóa đơn', 'icon' => 'ico-mob-hardware-list12.png' ),
		'linerless-printer' => array( 'name' => 'Máy in tem không đế', 'icon' => 'ico-mob-hardware-list12.png' ),
		'peripherals'       => array( 'name' => 'Thiết bị ngoại vi & Phụ kiện', 'icon' => 'ico-mob-hardware-list13.png' ),
	);
}

/**
 * Danh sách 5 nhóm loại tài liệu mặc định (posbank_download_type).
 *
 * @return array
 */
function posbank_vn_download_types() {
	return array(
		'catalogue'        => 'Ấn phẩm giới thiệu',
		'datasheet'        => 'Tài liệu thông số kỹ thuật',
		'firmware-drivers' => 'Trình điều khiển & Phần mềm',
		'images'           => 'Hình ảnh sản phẩm',
		'manuals-guides'   => 'Hướng dẫn sử dụng',
	);
}

/**
 * Danh sách 5 chủ đề FAQ mặc định (posbank_faq_cat).
 *
 * @return array
 */
function posbank_vn_faq_categories() {
	return array(
		'phan-cung-pos'     => 'Phần cứng POS',
		'man-hinh-cam-ung'  => 'Màn hình & Cảm ứng',
		'nguon-khoi-dong'   => 'Nguồn & Khởi động',
		'driver-phan-mem'   => 'Trình điều khiển & Phần mềm',
		'bao-hanh-multimex' => 'Bảo hành Multimex',
	);
}

/**
 * Danh sách 4 ngành hàng dự án mặc định (posbank_case_industry).
 *
 * @return array
 */
function posbank_vn_case_industries() {
	return array(
		'fb-nha-hang' => 'Nhà hàng & Đồ uống',
		'ban-le'      => 'Bán lẻ',
		'sieu-thi'    => 'Siêu thị',
		'khach-san'   => 'Khách sạn',
	);
}

/**
 * Việt hóa nhãn nổi bật sản phẩm (posbank_product_badge) khi hiển thị ra giao diện.
 *
 * @param string $label Tên hoặc slug của nhãn.
 * @return string
 */
function posbank_vn_translate_badge_label( $label ) {
	$raw  = trim( (string) $label );
	$norm = strtoupper( $raw );
	$map  = array(
		'NEW'     => 'MỚI',
		'BEST'    => 'BÁN CHẠY',
		'OEM-ODM' => 'ĐẶT THEO YÊU CẦU',
		'OEM·ODM' => 'ĐẶT THEO YÊU CẦU',
		'HOT'     => 'NỔI BẬT',
	);
	return isset( $map[ $norm ] ) ? $map[ $norm ] : $raw;
}

/**
 * Danh sách danh mục tin tức (slug => tên).
 *
 * @return array
 */
function posbank_vn_news_categories() {
	return array(
		'tin-tuc'   => 'Tin tức',
		'hoat-dong' => 'Hoạt động',
		'du-an'     => 'Dự án',
		'san-pham'  => 'Sản phẩm',
	);
}

/**
 * Link tới danh mục sản phẩm (term nếu có, nếu chưa có thì về archive).
 *
 * @param string $slug Slug danh mục.
 * @return string
 */
function posbank_vn_product_cat_link( $slug ) {
	$term = get_term_by( 'slug', $slug, 'posbank_product_cat' );
	if ( $term && ! is_wp_error( $term ) ) {
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return home_url( '/san-pham/' );
}

/**
 * Link tới danh mục tin tức (term nếu có, nếu chưa có thì về archive).
 *
 * @param string $slug Slug danh mục.
 * @return string
 */
function posbank_vn_news_cat_link( $slug ) {
	$term = get_term_by( 'slug', $slug, 'posbank_news_cat' );
	if ( $term && ! is_wp_error( $term ) ) {
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return home_url( '/tin-tuc/' );
}

/**
 * URL icon tính năng sản phẩm.
 *
 * Hỗ trợ: URL đầy đủ, đường dẫn tuyệt đối, tên file trong uploads/ hoặc assets/image/ico/.
 *
 * @param string $icon Giá trị lưu trong meta.
 * @return string
 */
function posbank_vn_icon_url( $icon ) {
	$icon = trim( (string) $icon );
	if ( '' === $icon ) {
		return '';
	}
	if ( preg_match( '#^(https?:)?//#i', $icon ) || 0 === strpos( $icon, 'data:' ) ) {
		return $icon;
	}
	if ( 0 === strpos( $icon, '/' ) ) {
		return home_url( $icon );
	}

	$theme_dir = get_stylesheet_directory();
	$candidates = array(
		'assets/posbank/uploads/' . $icon,
		'assets/posbank/assets/image/ico/' . $icon,
		'assets/posbank/vn/img/' . $icon,
	);
	foreach ( $candidates as $rel ) {
		if ( file_exists( $theme_dir . '/' . $rel ) ) {
			return trailingslashit( get_stylesheet_directory_uri() ) . $rel;
		}
	}
	return '';
}

/**
 * Tách chuỗi tính năng thành mảng [label, icon].
 *
 * @param string $raw Chuỗi meta.
 * @return array
 */
function posbank_vn_parse_features( $raw ) {
	$items = array();
	if ( empty( $raw ) ) {
		return $items;
	}
	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$label = $parts[0];
		$icon  = isset( $parts[1] ) ? $parts[1] : '';
		if ( '' === $label ) {
			continue;
		}
		$items[] = array(
			'label' => $label,
			'icon'  => posbank_vn_icon_url( $icon ),
		);
	}
	return $items;
}

/**
 * Tách chuỗi thông số kỹ thuật thành mảng [label, value].
 *
 * @param string $raw Chuỗi meta.
 * @return array
 */
function posbank_vn_parse_specs( $raw ) {
	$rows = array();
	if ( empty( $raw ) ) {
		return $rows;
	}
	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$pos = strpos( $line, ':' );
		if ( false === $pos ) {
			$rows[] = array(
				'label' => '',
				'value' => $line,
			);
		} else {
			$rows[] = array(
				'label' => trim( substr( $line, 0, $pos ) ),
				'value' => trim( substr( $line, $pos + 1 ) ),
			);
		}
	}
	return $rows;
}

/**
 * Đọc field ACF trước, nếu trống thì fallback về post meta cũ (_pbvn_*).
 *
 * @param int    $post_id     ID bài viết.
 * @param string $acf_field   Tên field ACF.
 * @param string $legacy_meta Tên meta key cũ (tuỳ chọn).
 * @param mixed  $default     Giá trị mặc định nếu cả hai đều trống.
 * @return mixed
 */
function posbank_vn_get_acf_or_meta( $post_id, $acf_field, $legacy_meta = '', $default = '' ) {
	if ( function_exists( 'get_field' ) && '' !== $acf_field ) {
		$val = get_field( $acf_field, $post_id );
		if ( null !== $val && false !== $val && '' !== $val && ( ! is_array( $val ) || ! empty( $val ) ) ) {
			return $val;
		}
	}
	if ( '' !== $legacy_meta ) {
		$legacy = get_post_meta( $post_id, $legacy_meta, true );
		if ( null !== $legacy && false !== $legacy && '' !== $legacy && ( ! is_array( $legacy ) || ! empty( $legacy ) ) ) {
			return $legacy;
		}
	}
	return $default;
}

/**
 * Tách chuỗi điểm mạnh ACF (pb_highlights) theo cú pháp: Tên icon | Nội dung ngắn.
 *
 * @param string $raw Chuỗi textarea.
 * @return array
 */
function posbank_vn_parse_highlights( $raw ) {
	$items = array();
	if ( empty( $raw ) || ! is_string( $raw ) ) {
		return $items;
	}
	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( false !== strpos( $line, '|' ) ) {
			$parts    = array_map( 'trim', explode( '|', $line, 2 ) );
			$icon_raw = $parts[0];
			$label    = isset( $parts[1] ) ? $parts[1] : '';
		} else {
			$icon_raw = '';
			$label    = $line;
		}
		if ( '' === $label ) {
			continue;
		}
		$items[] = array(
			'label'    => $label,
			'icon'     => posbank_vn_icon_url( $icon_raw ),
			'icon_raw' => $icon_raw,
		);
	}
	return $items;
}

/**
 * Tách chuỗi thông số đa phiên bản (pb_spec_*) theo cú pháp: Nhãn | Bản 1 | Bản 2.
 * Hỗ trợ fallback dòng dạng "Nhãn: Giá trị" hoặc văn bản đơn.
 *
 * @param string $raw Chuỗi textarea.
 * @return array
 */
function posbank_vn_parse_multi_specs( $raw ) {
	$rows = array();
	if ( empty( $raw ) || ! is_string( $raw ) ) {
		return $rows;
	}
	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( false !== strpos( $line, '|' ) ) {
			$parts  = array_map( 'trim', explode( '|', $line ) );
			$label  = array_shift( $parts );
			$values = array_values( $parts );
			$rows[] = array(
				'label'  => $label,
				'values' => $values,
			);
		} else {
			$pos = strpos( $line, ':' );
			if ( false === $pos ) {
				$rows[] = array(
					'label'  => '',
					'values' => array( $line ),
				);
			} else {
				$rows[] = array(
					'label'  => trim( substr( $line, 0, $pos ) ),
					'values' => array( trim( substr( $line, $pos + 1 ) ) ),
				);
			}
		}
	}
	return $rows;
}

/**
 * Tách chuỗi dạng "Giá trị 1 | Giá trị 2" theo từng dòng.
 * Dùng cho pb_display_metrics, pb_cpu_variants, pb_applications.
 *
 * @param string $raw Chuỗi textarea.
 * @return array<int, array{primary:string, secondary:string}>
 */
function posbank_vn_parse_pipe_pairs( $raw ) {
	$items = array();
	if ( empty( $raw ) || ! is_string( $raw ) ) {
		return $items;
	}
	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( false !== strpos( $line, '|' ) ) {
			$parts     = array_map( 'trim', explode( '|', $line, 2 ) );
			$primary   = $parts[0];
			$secondary = isset( $parts[1] ) ? $parts[1] : '';
		} else {
			$primary   = $line;
			$secondary = '';
		}
		if ( '' === $primary ) {
			continue;
		}
		$items[] = array(
			'primary'   => $primary,
			'secondary' => $secondary,
		);
	}
	return $items;
}

/**
 * Lấy dữ liệu sản phẩm đã chuẩn hoá cho template (ưu tiên ACF Free, fallback _pbvn_*).
 *
 * @param int|WP_Post|null $post Post.
 * @return array
 */
function posbank_vn_get_product_data( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$id = $post->ID;

	$tagline = get_post_meta( $id, '_pbvn_tagline', true );
	if ( '' === $tagline ) {
		$terms = get_the_terms( $id, 'posbank_product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$tagline = $terms[0]->name;
		}
	}

	$short_desc = (string) posbank_vn_get_acf_or_meta( $id, 'pb_short_desc', '_pbvn_short_desc', '' );
	if ( '' === $short_desc ) {
		$short_desc = wp_trim_words( wp_strip_all_tags( $post->post_excerpt ? $post->post_excerpt : $post->post_content ), 26, '…' );
	}

	$image = get_the_post_thumbnail_url( $id, 'full' );
	if ( ! $image ) {
		$default_img = trim( (string) get_post_meta( $id, '_pbvn_default_image', true ) );
		if ( '' !== $default_img ) {
			$image = ( 0 === strpos( $default_img, 'http' ) || 0 === strpos( $default_img, '/' ) ) ? $default_img : posbank_vn_asset( $default_img );
		}
	}
	$model = (string) posbank_vn_get_acf_or_meta( $id, 'pb_model_code', '_pbvn_model', '' );

	// Điểm mạnh (ưu tiên ACF pb_highlights "Icon | Nội dung", fallback _pbvn_features "Nhãn | icon.png").
	$raw_highlights = posbank_vn_get_acf_or_meta( $id, 'pb_highlights', '', '' );
	if ( '' !== $raw_highlights ) {
		$highlights = posbank_vn_parse_highlights( $raw_highlights );
	} else {
		$highlights = posbank_vn_parse_features( get_post_meta( $id, '_pbvn_features', true ) );
	}

	// Thư viện ảnh phụ (ACF group img_1..img_5, fallback _pbvn_default_gallery).
	$gallery     = array();
	$raw_gallery = posbank_vn_get_acf_or_meta( $id, 'pb_gallery', '', array() );
	if ( is_array( $raw_gallery ) ) {
		for ( $i = 1; $i <= 5; $i++ ) {
			$key = 'img_' . $i;
			if ( ! empty( $raw_gallery[ $key ] ) ) {
				$gallery[] = $raw_gallery[ $key ];
			}
		}
	}
	if ( empty( $gallery ) ) {
		$default_gallery = get_post_meta( $id, '_pbvn_default_gallery', true );
		if ( is_array( $default_gallery ) ) {
			foreach ( $default_gallery as $g_item ) {
				$g_item = trim( (string) $g_item );
				if ( '' !== $g_item ) {
					$gallery[] = ( 0 === strpos( $g_item, 'http' ) || 0 === strpos( $g_item, '/' ) ) ? $g_item : posbank_vn_asset( $g_item );
				}
			}
		}
	}

	// 4 chỉ số màn hình, các phiên bản CPU & kiểu lắp đặt/ứng dụng.
	$display_metrics = posbank_vn_parse_pipe_pairs( (string) posbank_vn_get_acf_or_meta( $id, 'pb_display_metrics', '', '' ) );
	$cpu_variants    = posbank_vn_parse_pipe_pairs( (string) posbank_vn_get_acf_or_meta( $id, 'pb_cpu_variants', '', '' ) );
	$applications    = posbank_vn_parse_pipe_pairs( (string) posbank_vn_get_acf_or_meta( $id, 'pb_applications', '', '' ) );

	// Datasheet PDF (ưu tiên ACF pb_datasheet_file, fallback _pbvn_datasheet).
	$datasheet_raw = posbank_vn_get_acf_or_meta( $id, 'pb_datasheet_file', '_pbvn_datasheet', '' );
	$datasheet     = '';
	if ( is_array( $datasheet_raw ) && ! empty( $datasheet_raw['url'] ) ) {
		$datasheet = (string) $datasheet_raw['url'];
	} elseif ( is_numeric( $datasheet_raw ) ) {
		$att_url   = wp_get_attachment_url( (int) $datasheet_raw );
		$datasheet = $att_url ? $att_url : '';
	} elseif ( is_string( $datasheet_raw ) ) {
		$datasheet = $datasheet_raw;
	}

	// 6 nhóm thông số kỹ thuật đa phiên bản.
	$spec_map    = array(
		'system'    => 'pb_spec_system',
		'display'   => 'pb_spec_display',
		'interface' => 'pb_spec_interface',
		'power'     => 'pb_spec_power',
		'physical'  => 'pb_spec_physical',
		'options'   => 'pb_spec_options',
	);
	$spec_groups = array();
	$flat_specs  = array();
	foreach ( $spec_map as $group_key => $field_name ) {
		$raw_spec = posbank_vn_get_acf_or_meta( $id, $field_name, '', '' );
		$rows     = posbank_vn_parse_multi_specs( $raw_spec );
		$spec_groups[ $group_key ] = $rows;
		foreach ( $rows as $row ) {
			$flat_specs[] = array(
				'label' => $row['label'],
				'value' => implode( ' / ', array_filter( $row['values'], 'strlen' ) ),
			);
		}
	}
	if ( empty( $flat_specs ) ) {
		$flat_specs = posbank_vn_parse_specs( get_post_meta( $id, '_pbvn_specs', true ) );
	}

	$related_downloads = posbank_vn_get_acf_or_meta( $id, 'pb_related_downloads', '', array() );
	$related_downloads = is_array( $related_downloads ) ? array_map( 'intval', $related_downloads ) : array();

	$related_products = posbank_vn_get_acf_or_meta( $id, 'pb_related_products', '', array() );
	$related_products = is_array( $related_products ) ? array_map( 'intval', $related_products ) : array();

	$sort_order = (int) posbank_vn_get_acf_or_meta( $id, 'pb_sort_order', '', 100 );

	return array(
		'id'                => $id,
		'title'             => get_the_title( $id ),
		'link'              => get_permalink( $id ),
		'tagline'           => $tagline,
		'short_desc'        => $short_desc,
		'image'             => $image,
		'image_alt'         => get_post_meta( get_post_thumbnail_id( $id ), '_wp_attachment_image_alt', true ),
		'model'             => $model,
		'highlights'        => $highlights,
		'features'          => $highlights,
		'display_metrics'   => $display_metrics,
		'cpu_variants'      => $cpu_variants,
		'applications'      => $applications,
		'gallery'           => $gallery,
		'datasheet'         => $datasheet,
		'datasheet_file'    => is_array( $datasheet_raw ) ? $datasheet_raw : null,
		'spec_groups'       => $spec_groups,
		'specs'             => $flat_specs,
		'related_downloads' => $related_downloads,
		'related_products'  => $related_products,
		'sort_order'        => $sort_order,
		'content'           => apply_filters( 'the_content', $post->post_content ),
	);
}

/**
 * Lấy dữ liệu tin tức đã chuẩn hoá.
 *
 * @param int|WP_Post|null $post Post.
 * @param int              $words Số từ mô tả ngắn.
 * @return array
 */
function posbank_vn_get_news_data( $post = null, $words = 28 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$id = $post->ID;

	$excerpt = get_post_meta( $id, '_pbvn_news_excerpt', true );
	if ( '' === $excerpt ) {
		$excerpt = $post->post_excerpt ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	}
	$excerpt = wp_trim_words( wp_strip_all_tags( $excerpt ), $words, '…' );

	$cat_name = '';
	$terms    = get_the_terms( $id, 'posbank_news_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$cat_name = $terms[0]->name;
	}

	$image = get_the_post_thumbnail_url( $id, 'large' );
	if ( ! $image ) {
		$default_img = trim( (string) get_post_meta( $id, '_pbvn_default_image', true ) );
		if ( '' !== $default_img ) {
			$image = ( 0 === strpos( $default_img, 'http' ) || 0 === strpos( $default_img, '/' ) ) ? $default_img : posbank_vn_asset( $default_img );
		}
	}

	return array(
		'id'       => $id,
		'title'    => get_the_title( $id ),
		'link'     => get_permalink( $id ),
		'excerpt'  => $excerpt,
		'image'    => $image,
		'cat_name' => $cat_name,
		'date'     => get_the_date( 'd/m/Y', $id ),
		'content'  => apply_filters( 'the_content', $post->post_content ),
	);
}

/**
 * URL trang Liên hệ Báo giá kèm mã model / sản phẩm quan tâm (nếu có).
 * Tự trỏ về /lien-he-bao-gia/ nếu trang đã xuất bản, ngược lại fallback /lien-he/#bao-gia.
 *
 * @param string $product Tên sản phẩm / model / nhu cầu.
 * @return string
 */
function posbank_vn_quote_url( $product = '' ) {
	$page = get_page_by_path( 'lien-he-bao-gia', OBJECT, 'page' );
	if ( $page && 'publish' === $page->post_status ) {
		$url = get_permalink( $page );
		if ( '' !== $product ) {
			$url = add_query_arg( 'model', rawurlencode( $product ), $url );
		}
	} else {
		$url = home_url( '/lien-he/' );
		if ( '' !== $product ) {
			$url = add_query_arg( 'model', rawurlencode( $product ), $url );
		}
		$url .= '#bao-gia';
	}
	return apply_filters( 'posbank_vn_quote_url', $url, $product );
}

/**
 * URL trang Form Liên hệ kỹ thuật / Bảo hành.
 * Tự trỏ về /lien-he-ky-thuat/ nếu đã xuất bản, fallback về /lien-he/#ky-thuat.
 *
 * @param string $model Mã model sản phẩm (tùy chọn).
 * @return string
 */
function posbank_vn_tech_support_url( $model = '' ) {
	$page = get_page_by_path( 'lien-he-ky-thuat', OBJECT, 'page' );
	if ( $page && 'publish' === $page->post_status ) {
		$url = get_permalink( $page );
		if ( '' !== $model ) {
			$url = add_query_arg( 'model', rawurlencode( $model ), $url );
		}
	} else {
		$url = home_url( '/lien-he/' );
		if ( '' !== $model ) {
			$url = add_query_arg( 'model', rawurlencode( $model ), $url );
		}
		$url .= '#ky-thuat';
	}
	return apply_filters( 'posbank_vn_tech_support_url', $url, $model );
}

/**
 * Danh sách 63 tỉnh / thành phố Việt Nam (5 thành phố trực thuộc TW ở đầu).
 *
 * @return string[]
 */
function posbank_vn_vietnam_provinces() {
	return array(
		'Hà Nội',
		'TP. Hồ Chí Minh',
		'Đà Nẵng',
		'Hải Phòng',
		'Cần Thơ',
		'An Giang',
		'Bà Rịa - Vũng Tàu',
		'Bắc Giang',
		'Bắc Kạn',
		'Bạc Liêu',
		'Bắc Ninh',
		'Bến Tre',
		'Bình Định',
		'Bình Dương',
		'Bình Phước',
		'Bình Thuận',
		'Cà Mau',
		'Cao Bằng',
		'Đắk Lắk',
		'Đắk Nông',
		'Điện Biên',
		'Đồng Nai',
		'Đồng Tháp',
		'Gia Lai',
		'Hà Giang',
		'Hà Nam',
		'Hà Tĩnh',
		'Hải Dương',
		'Hậu Giang',
		'Hòa Bình',
		'Hưng Yên',
		'Khánh Hòa',
		'Kiên Giang',
		'Kon Tum',
		'Lai Châu',
		'Lâm Đồng',
		'Lạng Sơn',
		'Lào Cai',
		'Long An',
		'Nam Định',
		'Nghệ An',
		'Ninh Bình',
		'Ninh Thuận',
		'Phú Thọ',
		'Phú Yên',
		'Quảng Bình',
		'Quảng Nam',
		'Quảng Ngãi',
		'Quảng Ninh',
		'Quảng Trị',
		'Sóc Trăng',
		'Sơn La',
		'Tây Ninh',
		'Thái Bình',
		'Thái Nguyên',
		'Thanh Hóa',
		'Thừa Thiên Huế',
		'Tiền Giang',
		'Trà Vinh',
		'Tuyên Quang',
		'Vĩnh Long',
		'Vĩnh Phúc',
		'Yên Bái',
	);
}

/**
 * Danh sách 14 nhóm sản phẩm / giải pháp quan tâm (11 nhóm SP + IoT + OEM·ODM + MDM).
 *
 * @return string[]
 */
function posbank_vn_interest_groups() {
	$groups = array();
	foreach ( posbank_vn_product_categories() as $cat ) {
		$groups[] = $cat['name'];
	}
	$groups[] = 'Giải pháp hệ thống nhúng IoT';
	$groups[] = 'Thiết kế & Sản xuất theo yêu cầu';
	$groups[] = 'Quản lý thiết bị tập trung từ xa';
	return $groups;
}

/**
 * Lấy URL tải xuống của 1 bản ghi posbank_download.
 * Ưu tiên dl_external_url (cho file Driver/Firmware nặng), fallback dl_file_upload
 * (hỗ trợ an toàn cả array, attachment ID và chuỗi URL từ ACF Free).
 *
 * @param int $post_id ID bản ghi tài liệu.
 * @return string
 */
function posbank_vn_get_download_url( $post_id ) {
	$post_id = absint( $post_id );
	if ( ! $post_id ) {
		return '';
	}

	$ext_url = trim( (string) posbank_vn_get_acf_or_meta( $post_id, 'dl_external_url', '', '' ) );
	if ( '' !== $ext_url ) {
		return $ext_url;
	}

	$file_raw = posbank_vn_get_acf_or_meta( $post_id, 'dl_file_upload', '', '' );
	if ( is_array( $file_raw ) && ! empty( $file_raw['url'] ) ) {
		return trim( (string) $file_raw['url'] );
	}
	if ( is_numeric( $file_raw ) ) {
		$att_url = wp_get_attachment_url( (int) $file_raw );
		return $att_url ? trim( (string) $att_url ) : '';
	}
	if ( is_string( $file_raw ) ) {
		return trim( $file_raw );
	}

	return '';
}

/**
 * Định dạng ngày phát hành từ ACF date_picker (hỗ trợ cả 'Ymd' thô và 'd/m/Y').
 *
 * @param string $raw_date         Giá trị ngày đọc từ ACF/meta.
 * @param int    $fallback_post_id ID bài viết để lấy ngày đăng nếu rỗng.
 * @return string
 */
function posbank_vn_format_acf_date( $raw_date, $fallback_post_id = 0 ) {
	$date = trim( (string) $raw_date );
	if ( preg_match( '/^\d{8}$/', $date ) ) {
		return substr( $date, 6, 2 ) . '/' . substr( $date, 4, 2 ) . '/' . substr( $date, 0, 4 );
	}
	if ( '' !== $date ) {
		return $date;
	}
	if ( $fallback_post_id > 0 ) {
		return get_the_date( 'd/m/Y', (int) $fallback_post_id );
	}
	return '';
}

/**
 * Tạo URL nhúng Google Maps iframe an toàn (chỉ chấp nhận https://).
 * Nếu URL trong Settings trống hoặc không phải dạng embed (bị chặn X-Frame-Options),
 * tự động fallback sang URL embed theo địa chỉ chi nhánh.
 *
 * @param string $raw_map_url      Giá trị map_hn / map_dn / map_hcm từ Settings.
 * @param string $fallback_address Địa chỉ chi nhánh làm fallback.
 * @return string
 */
function posbank_vn_safe_map_embed_url( $raw_map_url, $fallback_address ) {
	$raw = trim( (string) $raw_map_url );
	if ( '' !== $raw && 0 === stripos( $raw, 'https://' ) ) {
		$is_embed = ( false !== stripos( $raw, '/maps/embed' ) || false !== stripos( $raw, 'output=embed' ) );
		if ( $is_embed ) {
			return $raw;
		}
	}
	return 'https://maps.google.com/maps?q=' . rawurlencode( (string) $fallback_address ) . '&output=embed';
}

/**
 * Tạo URL mở trực tiếp trên Google Maps ở tab mới (chỉ chấp nhận https://).
 *
 * @param string $raw_map_url      Giá trị map_hn / map_dn / map_hcm từ Settings.
 * @param string $fallback_address Địa chỉ chi nhánh làm fallback.
 * @return string
 */
function posbank_vn_safe_map_external_url( $raw_map_url, $fallback_address ) {
	$raw = trim( (string) $raw_map_url );
	if ( '' !== $raw && 0 === stripos( $raw, 'https://' ) ) {
		return $raw;
	}
	return 'https://maps.google.com/?q=' . rawurlencode( (string) $fallback_address );
}

/**
 * URL trang theo slug (dùng cho các trang được tạo khi cài đặt).
 *
 * @param string $slug Slug.
 * @return string
 */
function posbank_vn_page_url( $slug ) {
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * In thẻ sản phẩm (dùng chung cho danh sách SSR, kết quả AJAX, tìm kiếm và SP liên quan).
 *
 * @param int $post_id ID sản phẩm.
 */
function posbank_vn_render_product_card( $post_id ) {
	$p          = posbank_vn_get_product_data( $post_id );
	$image      = ! empty( $p['image'] ) ? $p['image'] : posbank_vn_fallback_image();
	$badges     = get_the_terms( $post_id, 'posbank_product_badge' );
	$cats       = get_the_terms( $post_id, 'posbank_product_cat' );
	$series     = get_the_terms( $post_id, 'posbank_product_series' );
	$cat_label  = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : $p['tagline'];
	$ser_label  = ( $series && ! is_wp_error( $series ) ) ? $series[0]->name : '';
	$model_arg  = ! empty( $p['model'] ) ? $p['model'] : $p['title'];
	$quote_link = add_query_arg( 'model', $model_arg, posbank_vn_quote_url() );
	?>
	<article class="pbvn-product-card">
		<a class="pbvn-card-media" href="<?php echo esc_url( $p['link'] ); ?>" aria-label="<?php echo esc_attr( $p['title'] ); ?>">
			<?php if ( $badges && ! is_wp_error( $badges ) ) : ?>
				<div class="pbvn-card-badges">
					<?php foreach ( array_slice( $badges, 0, 2 ) as $badge ) : ?>
						<?php $b_cls = 'is-' . sanitize_html_class( strtolower( $badge->slug ) ); ?>
						<span class="pbvn-badge <?php echo esc_attr( $b_cls ); ?>"><?php echo esc_html( posbank_vn_translate_badge_label( $badge->name ) ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>" loading="lazy" decoding="async"/>
		</a>
		<div class="pbvn-card-body">
			<?php if ( '' !== (string) $cat_label || '' !== (string) $ser_label ) : ?>
				<div class="pbvn-card-meta-chips">
					<?php if ( '' !== (string) $cat_label ) : ?>
						<span class="pbvn-card-tag"><?php echo esc_html( $cat_label ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== (string) $ser_label ) : ?>
						<span class="pbvn-card-series"><?php echo esc_html( $ser_label ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<h3 class="pbvn-card-title"><a href="<?php echo esc_url( $p['link'] ); ?>"><?php echo esc_html( $p['title'] ); ?></a></h3>
			<?php if ( ! empty( $p['model'] ) ) : ?>
				<div class="pbvn-model-chip">Mã máy: <?php echo esc_html( $p['model'] ); ?></div>
			<?php endif; ?>
			<?php if ( ! empty( $p['short_desc'] ) ) : ?>
				<p class="pbvn-card-desc"><?php echo esc_html( $p['short_desc'] ); ?></p>
			<?php endif; ?>
			<div class="pbvn-card-actions">
				<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm" href="<?php echo esc_url( $p['link'] ); ?>">Xem chi tiết</a>
				<a class="pbvn-btn pbvn-btn-outline pbvn-btn-sm" href="<?php echo esc_url( $quote_link ); ?>">Báo giá</a>
			</div>
		</div>
	</article>
	<?php
}

/**
 * In thẻ tin tức (dùng cho danh sách tin tức và tin liên quan).
 *
 * @param int $post_id ID tin tức.
 */
function posbank_vn_render_news_card( $post_id ) {
	$n     = posbank_vn_get_news_data( $post_id, 26 );
	$image = ! empty( $n['image'] ) ? $n['image'] : posbank_vn_fallback_image( 'bg-main-banner-kds-left.jpg' );
	?>
	<article class="pbvn-news-card">
		<a class="pbvn-news-thumb" href="<?php echo esc_url( $n['link'] ); ?>" aria-label="<?php echo esc_attr( $n['title'] ); ?>">
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $n['title'] ); ?>" loading="lazy" decoding="async"/>
		</a>
		<div class="pbvn-news-body">
			<div class="pbvn-news-meta">
				<?php if ( ! empty( $n['cat_name'] ) ) : ?>
					<span class="pbvn-news-cat"><?php echo esc_html( $n['cat_name'] ); ?></span>
				<?php endif; ?>
				<span><?php echo esc_html( $n['date'] ); ?></span>
			</div>
			<h3><a href="<?php echo esc_url( $n['link'] ); ?>"><?php echo esc_html( $n['title'] ); ?></a></h3>
			<p><?php echo esc_html( $n['excerpt'] ); ?></p>
			<a class="pbvn-news-more" href="<?php echo esc_url( $n['link'] ); ?>">Đọc thêm</a>
		</div>
	</article>
	<?php
}

/**
 * Lấy danh sách ID sản phẩm theo danh mục (dùng cho bộ lọc, sản phẩm liên quan).
 *
 * @param string $slug Slug danh mục (rỗng = tất cả).
 * @param int    $limit Số lượng.
 * @param int    $exclude ID cần loại trừ.
 * @return WP_Query
 */
function posbank_vn_query_products( $slug = '', $limit = 12, $exclude = 0 ) {
	$args = array(
		'post_type'           => 'posbank_product',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'orderby'             => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
		'ignore_sticky_posts' => true,
	);
	if ( '' !== $slug ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'posbank_product_cat',
				'field'    => 'slug',
				'terms'    => $slug,
			),
		);
	}
	if ( $exclude ) {
		$args['post__not_in'] = array( (int) $exclude );
	}
	return new WP_Query( $args );
}

/**
 * Thay thế %%HOME%% và %%ASSET%% trong template trang chủ.
 *
 * @param string $html   Nội dung HTML.
 * @param string $assets URL assets.
 * @return string
 */
function posbank_vn_replace_placeholders( $html, $assets ) {
	return str_replace(
		array( '%%ASSET%%', '%%HOME%%' ),
		array( esc_url( $assets ), esc_url( home_url( '/' ) ) ),
		$html
	);
}
