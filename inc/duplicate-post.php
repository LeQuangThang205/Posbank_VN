<?php
/**
 * POSBANK Việt Nam – Nhân bản nhanh (Duplicate) cho 5 CPT quản trị.
 *
 * Hỗ trợ: posbank_product, posbank_news, posbank_case_study,
 * posbank_download, posbank_faq. Chỉ dành cho Administrator (manage_options).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Danh sách CPT được phép nhân bản nhanh.
 *
 * @return string[]
 */
function posbank_vn_duplicatable_post_types() {
	return array(
		'posbank_product',
		'posbank_news',
		'posbank_case_study',
		'posbank_download',
		'posbank_faq',
	);
}

/**
 * Thêm liên kết "Nhân bản" vào danh sách bài viết trong WP Admin.
 *
 * @param array   $actions Các action hiện có.
 * @param WP_Post $post    Đối tượng bài viết.
 * @return array
 */
function posbank_vn_add_duplicate_row_action( $actions, $post ) {
	if ( ! $post instanceof WP_Post ) {
		return $actions;
	}
	if ( ! in_array( $post->post_type, posbank_vn_duplicatable_post_types(), true ) ) {
		return $actions;
	}
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_post', $post->ID ) ) {
		return $actions;
	}

	$url = wp_nonce_url(
		admin_url( 'admin.php?action=posbank_vn_duplicate_post&post=' . $post->ID ),
		'pbvn_duplicate_post_' . $post->ID
	);

	$actions['pbvn_duplicate'] = '<a href="' . esc_url( $url ) . '" title="Tạo bản sao nháp">Nhân bản</a>';
	return $actions;
}
add_filter( 'post_row_actions', 'posbank_vn_add_duplicate_row_action', 10, 2 );

/**
 * Xử lý nhân bản bài viết, taxonomies và toàn bộ post meta (kể cả ACF Free & ảnh đại diện).
 */
function posbank_vn_handle_duplicate_post() {
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! $post_id ) {
		wp_die( 'Không xác định được nội dung cần nhân bản.', 'Lỗi nhân bản', array( 'response' => 400 ) );
	}

	$post = get_post( $post_id );
	if ( ! $post || ! in_array( $post->post_type, posbank_vn_duplicatable_post_types(), true ) ) {
		wp_die( 'Nội dung này không tồn tại hoặc không hỗ trợ nhân bản.', 'Lỗi nhân bản', array( 'response' => 404 ) );
	}

	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( 'Bạn không có quyền thực hiện thao tác này.', 'Từ chối truy cập', array( 'response' => 403 ) );
	}

	check_admin_referer( 'pbvn_duplicate_post_' . $post_id );

	$new_post_id = wp_insert_post(
		array(
			'post_author'    => get_current_user_id(),
			'post_content'   => wp_slash( $post->post_content ),
			'post_excerpt'   => wp_slash( $post->post_excerpt ),
			'post_title'     => $post->post_title . ' (Bản sao)',
			'post_status'    => 'draft',
			'post_type'      => $post->post_type,
			'post_parent'    => $post->post_parent,
			'menu_order'     => $post->menu_order,
			'comment_status' => $post->comment_status,
			'ping_status'    => $post->ping_status,
		),
		true
	);

	if ( is_wp_error( $new_post_id ) || ! $new_post_id ) {
		wp_die( 'Không thể tạo bản sao lúc này. Vui lòng thử lại.', 'Lỗi nhân bản', array( 'response' => 500 ) );
	}

	// Sao chép toàn bộ taxonomies.
	$taxonomies = get_object_taxonomies( $post->post_type );
	if ( is_array( $taxonomies ) ) {
		foreach ( $taxonomies as $taxonomy ) {
			$term_ids = wp_get_object_terms( $post_id, $taxonomy, array( 'fields' => 'ids' ) );
			if ( ! is_wp_error( $term_ids ) && ! empty( $term_ids ) ) {
				wp_set_object_terms( $new_post_id, array_map( 'intval', $term_ids ), $taxonomy, false );
			}
		}
	}

	// Sao chép toàn bộ post meta (bao gồm ACF Free, key tham chiếu _* và _thumbnail_id).
	$excluded_meta = array( '_edit_lock', '_edit_last', '_wp_old_slug', '_wp_old_date' );
	$all_meta      = get_post_meta( $post_id );
	if ( is_array( $all_meta ) ) {
		foreach ( $all_meta as $meta_key => $meta_values ) {
			if ( in_array( $meta_key, $excluded_meta, true ) ) {
				continue;
			}
			foreach ( $meta_values as $raw_value ) {
				add_post_meta( $new_post_id, $meta_key, wp_slash( maybe_unserialize( $raw_value ) ) );
			}
		}
	}

	$edit_url = add_query_arg(
		array(
			'post'            => $new_post_id,
			'action'          => 'edit',
			'pbvn_duplicated' => '1',
		),
		admin_url( 'post.php' )
	);

	wp_safe_redirect( $edit_url );
	exit;
}
add_action( 'admin_action_posbank_vn_duplicate_post', 'posbank_vn_handle_duplicate_post' );

/**
 * Hiển thị thông báo xác nhận sau khi nhân bản thành công.
 */
function posbank_vn_duplicate_admin_notice() {
	global $pagenow;
	if ( 'post.php' !== $pagenow ) {
		return;
	}
	if ( ! isset( $_GET['pbvn_duplicated'] ) || '1' !== sanitize_key( wp_unslash( $_GET['pbvn_duplicated'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	echo '<div class="notice notice-success is-dismissible"><p>Đã nhân bản nội dung thành công ở trạng thái <strong>Bản nháp (Draft)</strong>. Hãy chỉnh sửa tiêu đề/thông tin trước khi xuất bản.</p></div>';
}
add_action( 'admin_notices', 'posbank_vn_duplicate_admin_notice' );
