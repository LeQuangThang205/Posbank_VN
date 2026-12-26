<?php
if (! defined('ABSPATH')) {
    exit;
}

function posbank_child_enqueue_styles()
{
    wp_enqueue_style(
        'posbank-child-style',
        get_stylesheet_uri(),
        ['hello-elementor-theme-style'],
        wp_get_theme()->get('Version')
    );
    wp_enqueue_script(
        'pbvn-frontend',
        posbank_vn_asset('js/pbvn-frontend.js'),
        [],
        POSBANK_VN_VERSION,
        true
    );
    if (is_post_type_archive('posbank_product') || is_tax(['posbank_product_cat', 'posbank_product_series', 'posbank_product_os'])) {
        wp_enqueue_script(
            'pbvn-product-filter',
            posbank_vn_asset('js/product-filter.js'),
            [],
            POSBANK_VN_VERSION,
            true
        );
        $default_cat = (is_tax('posbank_product_cat') && get_queried_object()) ? (string) get_queried_object()->slug : '';
        wp_localize_script(
            'pbvn-product-filter',
            'pbvnProductFilter',
            [
                'ajax_url'    => admin_url('admin-ajax.php'),
                'nonce'       => wp_create_nonce('pbvn_product_filter_nonce'),
                'archive_url' => home_url('/san-pham/'),
                'default_cat' => $default_cat,
            ]
        );
    }
    if (is_singular('posbank_product')) {
        wp_enqueue_script(
            'pbvn-product-single',
            posbank_vn_asset('js/product-single.js'),
            [],
            POSBANK_VN_VERSION,
            true
        );
    }
    if (is_page('trung-tam-tai-ve')) {
        wp_enqueue_script(
            'pbvn-download-filter',
            posbank_vn_asset('js/download-filter.js'),
            [],
            POSBANK_VN_VERSION,
            true
        );
        wp_localize_script(
            'pbvn-download-filter',
            'pbvnDownloadFilter',
            [
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('pbvn_download_filter_nonce'),
                'page_url' => home_url('/trung-tam-tai-ve/'),
            ]
        );
    }
    if (is_page('faq')) {
        wp_enqueue_script(
            'pbvn-faq-accordion',
            posbank_vn_asset('js/faq-accordion.js'),
            [],
            POSBANK_VN_VERSION,
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'posbank_child_enqueue_styles', 20);

define( 'POSBANK_VN_VERSION', '1.0.37' );

require_once get_stylesheet_directory() . '/inc/helpers.php';
require_once get_stylesheet_directory() . '/inc/news-official-data.php';
require_once get_stylesheet_directory() . '/inc/case-official-data.php';
require_once get_stylesheet_directory() . '/inc/product-render.php';
require_once get_stylesheet_directory() . '/inc/product-landing-data.php';
require_once get_stylesheet_directory() . '/inc/support-render.php';
require_once get_stylesheet_directory() . '/inc/case-study-render.php';
require_once get_stylesheet_directory() . '/inc/fluent-forms-integration.php';
require_once get_stylesheet_directory() . '/inc/ajax-handlers.php';
require_once get_stylesheet_directory() . '/inc/seo-schema.php';
require_once get_stylesheet_directory() . '/inc/security-perf.php';
require_once get_stylesheet_directory() . '/inc/catalog-data.php';
require_once get_stylesheet_directory() . '/inc/cpt.php';
require_once get_stylesheet_directory() . '/inc/acf-fields.php';
require_once get_stylesheet_directory() . '/inc/meta.php';
require_once get_stylesheet_directory() . '/inc/site-settings.php';
require_once get_stylesheet_directory() . '/inc/duplicate-post.php';
require_once get_stylesheet_directory() . '/inc/leads.php';
require_once get_stylesheet_directory() . '/inc/layout.php';
require_once get_stylesheet_directory() . '/inc/home-sections.php';
require_once get_stylesheet_directory() . '/inc/setup.php';

/**
 * Chuyển hướng 301 an toàn các đường dẫn cũ sang cấu trúc URL chuẩn hoá (TASK-07).
 */
add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}
	if ( is_page( 've-posbank' ) ) {
		wp_safe_redirect( home_url( '/gioi-thieu/' ), 301 );
		exit;
	}
	if ( is_page( 'iot' ) ) {
		wp_safe_redirect( home_url( '/giai-phap-iot/' ), 301 );
		exit;
	}
} );

/**
 * Xem trước trang chủ ở front-end: /?posbank_home=1
 * (Không cần tạo Page hay đổi Reading Settings)
 */
add_filter( 'template_include', function ( $template ) {
	if ( isset( $_GET['posbank_home'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$replica = get_stylesheet_directory() . '/template-posbank-home.php';
		if ( file_exists( $replica ) ) {
			return $replica;
		}
	}
	return $template;
} );

/**
 * Tiêu đề tài liệu cho các trang do theme đảm nhiệm (trang chủ, sản phẩm, tin tức...).
 * Các trang dùng template standalone đã tự in <title>, hàm này chủ yếu phục vụ
 * các trang archive/single dùng get_header() mặc định của WordPress.
 */
add_filter( 'document_title_separator', function () {
	return '|';
} );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_post_type_archive( 'posbank_product' ) ) {
		$parts['title'] = 'Sản phẩm';
	} elseif ( is_tax( 'posbank_product_cat' ) ) {
		$parts['title'] = single_term_title( '', false ) . ' – Sản phẩm';
	} elseif ( is_singular( 'posbank_product' ) ) {
		$parts['title'] = get_the_title();
	} elseif ( is_post_type_archive( 'posbank_news' ) ) {
		$parts['title'] = 'Tin tức & Dự án';
	} elseif ( is_tax( 'posbank_news_cat' ) ) {
		$parts['title'] = single_term_title( '', false ) . ' – Tin tức';
	} elseif ( is_singular( 'posbank_news' ) ) {
		$parts['title'] = get_the_title();
	} elseif ( is_page( 'lien-he' ) ) {
		$parts['title'] = 'Liên hệ – POSBANK Việt Nam';
	} elseif ( is_page( 'lien-he-bao-gia' ) ) {
		$parts['title'] = 'Tư vấn & Báo giá';
	} elseif ( is_page( 'lien-he-ky-thuat' ) ) {
		$parts['title'] = 'Hỗ trợ kỹ thuật & Bảo hành';
	} elseif ( is_page( 'chinh-sach-bao-mat' ) ) {
		$parts['title'] = 'Chính sách bảo mật';
	} elseif ( is_page( 've-posbank' ) || is_page( 'gioi-thieu' ) ) {
		$parts['title'] = 'Giới thiệu POSBANK & Multimex Việt Nam';
	} elseif ( is_page( 'chung-nhan' ) ) {
		$parts['title'] = 'Chứng nhận chất lượng';
	} elseif ( is_page( 'linh-vuc-ung-dung' ) ) {
		$parts['title'] = 'Lĩnh vực ứng dụng';
	} elseif ( is_page( 'phan-phoi-viet-nam' ) ) {
		$parts['title'] = 'Phân phối tại Việt Nam';
	} elseif ( is_page( 'giai-phap-iot' ) ) {
		$parts['title'] = 'Giải pháp IoT – Hệ thống nhúng';
	} elseif ( is_page( 'oem-odm' ) ) {
		$parts['title'] = 'Thiết kế & Sản xuất theo yêu cầu';
	} elseif ( is_page( 'mdm' ) ) {
		$parts['title'] = 'Quản lý thiết bị POS tập trung từ xa';
	} elseif ( is_post_type_archive( 'posbank_case_study' ) ) {
		$parts['title'] = 'Dự án tiêu biểu';
	} elseif ( is_tax( 'posbank_case_industry' ) ) {
		$parts['title'] = single_term_title( '', false ) . ' – Dự án tiêu biểu';
	} elseif ( is_singular( 'posbank_case_study' ) ) {
		$parts['title'] = get_the_title() . ' – Dự án tiêu biểu';
	} elseif ( is_page( 'ho-tro' ) ) {
		$parts['title'] = 'Hỗ trợ khách hàng';
	} elseif ( is_page( 'trung-tam-tai-ve' ) ) {
		$parts['title'] = 'Trung tâm tải về';
	} elseif ( is_page( 'faq' ) ) {
		$parts['title'] = 'Câu hỏi thường gặp';
	} elseif ( is_page( 'ho-tro-ky-thuat' ) ) {
		$parts['title'] = 'Hỗ trợ kỹ thuật & Bảo hành';
	} elseif ( is_search() ) {
		$parts['title'] = 'Kết quả tìm kiếm';
	}
	return $parts;
} );

/**
 * Tìm kiếm trên site: mở rộng đủ 5 CPT (Sản phẩm, Tin tức, Dự án, FAQ, Tài liệu)
 * và hỗ trợ khớp thêm mã model (pb_model_code / _pbvn_model) của posbank_product.
 */
add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_search() ) {
		$query->set(
			'post_type',
			array(
				'post',
				'page',
				'posbank_product',
				'posbank_news',
				'posbank_case_study',
				'posbank_faq',
				'posbank_download',
			)
		);
	}
	if ( $query->is_post_type_archive( 'posbank_product' ) || $query->is_tax( 'posbank_product_cat' ) ) {
		$query->set( 'posts_per_page', 24 );
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
	if ( $query->is_post_type_archive( 'posbank_news' ) || $query->is_tax( 'posbank_news_cat' ) ) {
		$query->set( 'posts_per_page', 4 );
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
	if ( $query->is_post_type_archive( 'posbank_case_study' ) || $query->is_tax( 'posbank_case_industry' ) ) {
		$query->set( 'posts_per_page', 5 );
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
} );

/**
 * JOIN postmeta cho tìm kiếm Frontend theo mã model sản phẩm.
 */
add_filter( 'posts_join', function ( $join, $query ) {
	global $wpdb;
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() && '' !== trim( (string) $query->get( 's' ) ) ) {
		$join .= " LEFT JOIN {$wpdb->postmeta} AS pbvn_pm ON ({$wpdb->posts}.ID = pbvn_pm.post_id AND pbvn_pm.meta_key IN ('pb_model_code', '_pbvn_model')) ";
	}
	return $join;
}, 10, 2 );

/**
 * Bổ sung điều kiện OR khớp mã model trong postmeta khi tìm kiếm Frontend.
 */
add_filter( 'posts_search', function ( $search, $query ) {
	global $wpdb;
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() || '' === trim( (string) $search ) ) {
		return $search;
	}
	$term = trim( (string) $query->get( 's' ) );
	if ( '' === $term ) {
		return $search;
	}
	$like = '%' . $wpdb->esc_like( $term ) . '%';
	$cond = $wpdb->prepare( 'pbvn_pm.meta_value LIKE %s', $like );
	return preg_replace( '/\)\s*\)\s*$/', ") OR ({$cond}))", $search, 1 );
}, 10, 2 );

/**
 * Loại bỏ bản ghi trùng lặp khi JOIN postmeta cho tìm kiếm Frontend.
 */
add_filter( 'posts_distinct', function ( $distinct, $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() && '' !== trim( (string) $query->get( 's' ) ) ) {
		return 'DISTINCT';
	}
	return $distinct;
}, 10, 2 );

/**
 * URL chia sẻ / ảnh mặc định khi sản phẩm hoặc tin tức chưa có ảnh đại diện.
 */
add_filter( 'post_thumbnail_html', function ( $html, $post_id ) {
	if ( empty( $html ) && 'posbank_product' === get_post_type( $post_id ) ) {
		return '<img src="' . esc_url( posbank_vn_fallback_image() ) . '" alt="' . esc_attr( get_the_title( $post_id ) ) . '" loading="lazy"/>';
	}
	return $html;
}, 10, 2 );
