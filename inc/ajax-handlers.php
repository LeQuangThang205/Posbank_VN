<?php
/**
 * POSBANK Việt Nam – Các endpoint AJAX Frontend.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Endpoint AJAX lọc danh sách sản phẩm theo 4 tiêu chí + phân trang.
 * Actions: wp_ajax_posbank_vn_filter_products / wp_ajax_nopriv_posbank_vn_filter_products
 */
function posbank_vn_ajax_filter_products() {
	check_ajax_referer( 'pbvn_product_filter_nonce', 'nonce' );

	$args = array(
		'cat'      => isset( $_POST['cat'] ) ? sanitize_title( wp_unslash( $_POST['cat'] ) ) : '',
		'series'   => isset( $_POST['series'] ) ? sanitize_title( wp_unslash( $_POST['series'] ) ) : '',
		'os'       => isset( $_POST['os'] ) ? sanitize_title( wp_unslash( $_POST['os'] ) ) : '',
		'kw'       => isset( $_POST['kw'] ) ? sanitize_text_field( wp_unslash( $_POST['kw'] ) ) : '',
		'paged'    => isset( $_POST['paged'] ) ? max( 1, absint( $_POST['paged'] ) ) : 1,
		'per_page' => 12,
	);

	$result = posbank_vn_render_product_grid( $args );

	wp_send_json_success( $result );
}
add_action( 'wp_ajax_posbank_vn_filter_products', 'posbank_vn_ajax_filter_products' );
add_action( 'wp_ajax_nopriv_posbank_vn_filter_products', 'posbank_vn_ajax_filter_products' );

/**
 * Endpoint AJAX lấy danh sách sản phẩm theo danh mục (Cấp 2 -> Cấp 3 ở Trung tâm tải về).
 * Actions: wp_ajax_posbank_vn_get_products_by_cat / wp_ajax_nopriv_posbank_vn_get_products_by_cat
 */
function posbank_vn_ajax_get_products_by_cat() {
	check_ajax_referer( 'pbvn_download_filter_nonce', 'nonce' );

	$cat      = isset( $_POST['cat'] ) ? sanitize_title( wp_unslash( $_POST['cat'] ) ) : '';
	$products = posbank_vn_get_products_for_download_filter( $cat );

	wp_send_json_success(
		array(
			'products' => $products,
		)
	);
}
add_action( 'wp_ajax_posbank_vn_get_products_by_cat', 'posbank_vn_ajax_get_products_by_cat' );
add_action( 'wp_ajax_nopriv_posbank_vn_get_products_by_cat', 'posbank_vn_ajax_get_products_by_cat' );

/**
 * Endpoint AJAX lọc tài liệu Trung tâm tải về theo 3 cấp + từ khóa + phân trang.
 * Actions: wp_ajax_posbank_vn_filter_downloads / wp_ajax_nopriv_posbank_vn_filter_downloads
 */
function posbank_vn_ajax_filter_downloads() {
	check_ajax_referer( 'pbvn_download_filter_nonce', 'nonce' );

	$args = array(
		'type'       => isset( $_POST['type'] ) ? sanitize_title( wp_unslash( $_POST['type'] ) ) : '',
		'cat'        => isset( $_POST['cat'] ) ? sanitize_title( wp_unslash( $_POST['cat'] ) ) : '',
		'product_id' => isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0,
		'kw'         => isset( $_POST['kw'] ) ? sanitize_text_field( wp_unslash( $_POST['kw'] ) ) : '',
		'paged'      => isset( $_POST['paged'] ) ? max( 1, absint( $_POST['paged'] ) ) : 1,
		'per_page'   => 10,
	);

	$result = posbank_vn_render_downloads_table( $args );

	wp_send_json_success( $result );
}
add_action( 'wp_ajax_posbank_vn_filter_downloads', 'posbank_vn_ajax_filter_downloads' );
add_action( 'wp_ajax_nopriv_posbank_vn_filter_downloads', 'posbank_vn_ajax_filter_downloads' );

/**
 * Endpoint AJAX đăng ký nhận bản tin (Newsletter Footer).
 * Lưu vào CPT posbank_lead với _pbvn_lead_type = 'newsletter'.
 */
function posbank_vn_ajax_subscribe_newsletter() {
	check_ajax_referer( 'pbvn_newsletter_nonce', 'nonce' );

	if ( function_exists( 'posbank_vn_check_rate_limit' ) && ! posbank_vn_check_rate_limit( 'newsletter', 5, 600 ) ) {
		wp_send_json_error( array( 'message' => 'Bạn thao tác quá nhanh. Vui lòng thử lại sau vài phút.' ) );
	}

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( '' === $email || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Vui lòng nhập địa chỉ email hợp lệ.' ) );
	}

	$existing = get_posts(
		array(
			'post_type'      => 'posbank_lead',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				'relation' => 'AND',
				array(
					'key'   => '_pbvn_lead_type',
					'value' => 'newsletter',
				),
				array(
					'key'   => '_pbvn_lead_email',
					'value' => $email,
				),
			),
		)
	);

	if ( ! empty( $existing ) ) {
		wp_send_json_success( array( 'message' => 'Email này đã đăng ký nhận tin từ POSBANK Việt Nam.' ) );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'posbank_lead',
			'post_status' => 'publish',
			'post_title'  => '[Newsletter] ' . $email,
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_send_json_error( array( 'message' => 'Chưa thể lưu đăng ký lúc này. Vui lòng thử lại sau.' ) );
	}

	update_post_meta( $post_id, '_pbvn_lead_type', 'newsletter' );
	update_post_meta( $post_id, '_pbvn_lead_email', $email );
	update_post_meta( $post_id, '_pbvn_lead_newsletter', '1' );
	update_post_meta( $post_id, '_pbvn_lead_source', wp_get_referer() ? esc_url_raw( wp_get_referer() ) : home_url( '/' ) );
	update_post_meta( $post_id, '_pbvn_lead_time', current_time( 'd/m/Y H:i' ) );
	update_post_meta( $post_id, '_pbvn_lead_status', 'new' );

	wp_send_json_success( array( 'message' => 'Đăng ký thành công! Cảm ơn bạn đã quan tâm POSBANK Việt Nam.' ) );
}
add_action( 'wp_ajax_posbank_vn_subscribe_newsletter', 'posbank_vn_ajax_subscribe_newsletter' );
add_action( 'wp_ajax_nopriv_posbank_vn_subscribe_newsletter', 'posbank_vn_ajax_subscribe_newsletter' );
