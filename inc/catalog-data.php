<?php
/**
 * POSBANK Việt Nam – Dữ liệu danh mục & chi tiết sản phẩm chính gốc từ posbank.com.
 *
 * Toàn bộ 52 sản phẩm phủ đủ 12 danh mục được đọc từ file JSON đã kiểm chứng
 * `inc/posbank-official-products.json` kèm ảnh thật tải về `assets/posbank/products/`.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Đọc danh sách sản phẩm chính gốc từ JSON (có static cache trong 1 request).
 *
 * @return array
 */
function posbank_vn_load_official_products_json() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}

	$file = get_stylesheet_directory() . '/inc/posbank-official-products.json';
	if ( ! file_exists( $file ) ) {
		$cache = array();
		return $cache;
	}

	$raw  = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$data = json_decode( (string) $raw, true );
	if ( ! is_array( $data ) || empty( $data['products'] ) || ! is_array( $data['products'] ) ) {
		$cache = array();
		return $cache;
	}

	$cache = $data['products'];
	return $cache;
}

/**
 * Danh sách toàn bộ dòng sản phẩm POSBANK gom theo danh mục từ dữ liệu chính gốc.
 *
 * @return array
 */
function posbank_vn_hardware_catalog() {
	$products = posbank_vn_load_official_products_json();
	$cats     = function_exists( 'posbank_vn_product_categories' ) ? posbank_vn_product_categories() : array();
	$grouped  = array();

	foreach ( $products as $p ) {
		$cat_slug = isset( $p['cat'] ) ? (string) $p['cat'] : '';
		$series   = isset( $p['series'] ) ? (string) $p['series'] : '';
		$key      = $cat_slug . '|' . $series;
		if ( ! isset( $grouped[ $key ] ) ) {
			$grouped[ $key ] = array(
				'title'    => $series ? $series : ( isset( $p['title'] ) ? (string) $p['title'] : '' ),
				'category' => isset( $cats[ $cat_slug ]['name'] ) ? $cats[ $cat_slug ]['name'] : $cat_slug,
				'cat_slug' => $cat_slug,
				'image'    => isset( $p['image'] ) ? (string) $p['image'] : '',
				'models'   => array(),
			);
		}
		if ( ! empty( $p['model'] ) ) {
			$grouped[ $key ]['models'][] = (string) $p['model'];
		}
	}

	return array_values( $grouped );
}

/**
 * Tìm URL cho một model trong danh mục chuẩn:
 * ưu tiên permalink bài viết posbank_product nếu đã tạo trong WP Admin,
 * nếu chưa có thì dẫn tới trang yêu cầu tư vấn / báo giá kèm tên model.
 *
 * @param string $model_name Tên model (VD: FORGED 1560).
 * @return array [ 'url' => string, 'is_post' => bool ]
 */
function posbank_vn_resolve_model_link( $model_name ) {
	static $map = null;
	if ( null === $map ) {
		$map   = array();
		$posts = get_posts(
			array(
				'post_type'      => 'posbank_product',
				'post_status'    => 'publish',
				'posts_per_page' => 200,
			)
		);
		foreach ( $posts as $post ) {
			$permalink = get_permalink( $post );
			$keys      = array(
				$post->post_title,
				$post->post_name,
				(string) posbank_vn_get_acf_or_meta( $post->ID, 'pb_model_code', '_pbvn_model', '' ),
				(string) get_post_meta( $post->ID, '_pbvn_model', true ),
			);
			foreach ( $keys as $raw_key ) {
				$raw_key = strtolower( trim( $raw_key ) );
				if ( '' === $raw_key ) {
					continue;
				}
				$map[ $raw_key ]                                    = $permalink;
				$map[ sanitize_title( $raw_key ) ]                  = $permalink;
				$map[ preg_replace( '/[^a-z0-9]/', '', $raw_key ) ] = $permalink;
			}
		}
	}

	$norm = strtolower( trim( $model_name ) );
	$slug = sanitize_title( $model_name );
	$flat = preg_replace( '/[^a-z0-9]/', '', $norm );

	foreach ( array( $norm, $slug, $flat ) as $candidate ) {
		if ( '' !== $candidate && isset( $map[ $candidate ] ) ) {
			return array( 'url' => $map[ $candidate ], 'is_post' => true );
		}
	}

	return array( 'url' => posbank_vn_quote_url( $model_name ), 'is_post' => false );
}

/**
 * Tạo HTML khối tính năng xen kẽ ảnh – chữ cho nội dung chi tiết sản phẩm.
 * Ảnh dùng đường dẫn root-relative từ assets/posbank/ để không hardcode domain local.
 *
 * @param array $blocks Danh sách [kicker, title, desc, bullets, image].
 * @return string
 */
function posbank_vn_build_feature_showcase_html( $blocks ) {
	$html = '';
	foreach ( $blocks as $b ) {
		$img_rel = isset( $b['image'] ) ? ltrim( (string) $b['image'], '/' ) : '';
		$img_url = $img_rel ? wp_make_link_relative( posbank_vn_asset( $img_rel ) ) : '';
		$html   .= '<div class="pbvn-showcase-row">';
		$html   .= '<div class="pbvn-showcase-media">';
		if ( '' !== $img_url ) {
			$html .= '<img src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $b['title'] ) . '" loading="lazy" decoding="async"/>';
		}
		$html .= '</div>';
		$html .= '<div class="pbvn-showcase-text">';
		if ( ! empty( $b['kicker'] ) ) {
			$html .= '<span class="pbvn-showcase-kicker">' . esc_html( $b['kicker'] ) . '</span>';
		}
		$html .= '<h3>' . esc_html( $b['title'] ) . '</h3>';
		if ( ! empty( $b['desc'] ) ) {
			$html .= '<p>' . esc_html( $b['desc'] ) . '</p>';
		}
		if ( ! empty( $b['bullets'] ) && is_array( $b['bullets'] ) ) {
			$html .= '<ul>';
			foreach ( $b['bullets'] as $li ) {
				$html .= '<li>' . esc_html( $li ) . '</li>';
			}
			$html .= '</ul>';
		}
		$html .= '</div></div>';
	}
	return $html;
}

/**
 * Trả về toàn bộ blueprint sản phẩm chính gốc từ `inc/posbank-official-products.json`
 * (30 dòng máy / 46 model hiển thị thật phủ đủ 12 danh mục chuẩn của posbank.com).
 *
 * @return array
 */
function posbank_vn_seeded_product_blueprints() {
	static $blueprints = null;
	if ( null !== $blueprints ) {
		return $blueprints;
	}

	$raw_items  = posbank_vn_load_official_products_json();
	$blueprints = array();

	foreach ( $raw_items as $item ) {
		$showcase_blocks = ( ! empty( $item['showcase_blocks'] ) && is_array( $item['showcase_blocks'] ) ) ? $item['showcase_blocks'] : array();
		$content_html    = ! empty( $showcase_blocks ) ? posbank_vn_build_feature_showcase_html( $showcase_blocks ) : '';

		$blueprints[] = array(
			'slug'            => isset( $item['slug'] ) ? (string) $item['slug'] : '',
			'title'           => isset( $item['title'] ) ? (string) $item['title'] : '',
			'model'           => isset( $item['model'] ) ? (string) $item['model'] : '',
			'cat'             => isset( $item['cat'] ) ? (string) $item['cat'] : '',
			'card_group'      => isset( $item['card_group'] ) ? (string) $item['card_group'] : '',
			'card_subtitle'   => isset( $item['card_subtitle'] ) ? (string) $item['card_subtitle'] : '',
			'series_heading'  => isset( $item['series_heading'] ) ? (string) $item['series_heading'] : '',
			'series'          => isset( $item['series'] ) ? (string) $item['series'] : '',
			'os'              => ( isset( $item['os'] ) && is_array( $item['os'] ) ) ? $item['os'] : array(),
			'badge'           => ( isset( $item['badge'] ) && is_array( $item['badge'] ) ) ? $item['badge'] : array(),
			'sort_order'      => isset( $item['sort_order'] ) ? (int) $item['sort_order'] : 100,
			'image'           => isset( $item['image'] ) ? (string) $item['image'] : '',
			'gallery'         => ( isset( $item['gallery'] ) && is_array( $item['gallery'] ) ) ? $item['gallery'] : array(),
			'short_desc'      => isset( $item['short_desc'] ) ? (string) $item['short_desc'] : '',
			'highlights'      => isset( $item['highlights'] ) ? (string) $item['highlights'] : '',
			'display_metrics' => isset( $item['display_metrics'] ) ? (string) $item['display_metrics'] : '',
			'cpu_variants'    => isset( $item['cpu_variants'] ) ? (string) $item['cpu_variants'] : '',
			'applications'    => isset( $item['applications'] ) ? (string) $item['applications'] : '',
			'spec_system'     => isset( $item['spec_system'] ) ? (string) $item['spec_system'] : '',
			'spec_display'    => isset( $item['spec_display'] ) ? (string) $item['spec_display'] : '',
			'spec_interface'  => isset( $item['spec_interface'] ) ? (string) $item['spec_interface'] : '',
			'spec_power'      => isset( $item['spec_power'] ) ? (string) $item['spec_power'] : '',
			'spec_physical'   => isset( $item['spec_physical'] ) ? (string) $item['spec_physical'] : '',
			'spec_options'    => isset( $item['spec_options'] ) ? (string) $item['spec_options'] : '',
			'datasheet_url'   => isset( $item['datasheet_url'] ) ? (string) $item['datasheet_url'] : '',
			'source_url'      => isset( $item['source_url'] ) ? (string) $item['source_url'] : '',
			'content'         => $content_html,
		);
	}

	return $blueprints;
}
