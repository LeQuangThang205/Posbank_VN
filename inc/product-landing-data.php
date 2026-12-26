<?php
/**
 * POSBANK Việt Nam – Bộ nạp tự động dữ liệu Landing Page 1:1 posbank.com.
 *
 * Tự động đọc dữ liệu theo từng model tại `inc/product-landing/{slug}.php`
 * với cache tĩnh trong request, giữ tương thích 100% với `single-posbank_product.php`
 * và `inc/setup.php`.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trả về cấu trúc dữ liệu trình diễn full-width chuẩn 1:1 posbank.com cho từng model.
 *
 * @param string $slug Slug sản phẩm (post_name).
 * @return array|null
 */
function posbank_vn_get_official_landing_data( $slug ) {
	static $cache = array();

	$slug = sanitize_title( (string) $slug );
	if ( '' === $slug ) {
		return null;
	}
	if ( array_key_exists( $slug, $cache ) ) {
		return $cache[ $slug ];
	}

	$file = get_stylesheet_directory() . '/inc/product-landing/' . $slug . '.php';
	if ( ! is_readable( $file ) ) {
		$cache[ $slug ] = null;
		return null;
	}

	$data           = include $file;
	$cache[ $slug ] = is_array( $data ) ? $data : null;
	return $cache[ $slug ];
}

/**
 * Liệt kê toàn bộ slug sản phẩm đã có file dữ liệu Landing Page 1:1 trong `inc/product-landing/`.
 *
 * @return string[]
 */
function posbank_vn_list_official_landing_slugs() {
	$dir = get_stylesheet_directory() . '/inc/product-landing';
	if ( ! is_dir( $dir ) ) {
		return array();
	}

	$slugs = array();
	$files = glob( $dir . '/*.php' );
	if ( is_array( $files ) ) {
		foreach ( $files as $file ) {
			$base = basename( $file, '.php' );
			if ( '' === $base || 0 === strpos( $base, '_' ) ) {
				continue;
			}
			$slugs[] = sanitize_title( $base );
		}
	}
	return array_values( array_unique( $slugs ) );
}
