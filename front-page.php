<?php

/**
 * Trang chủ POSBANK Việt Nam.
 *
 * Tự động hiển thị giao diện trang chủ POSBANK (template-posbank-home.php)
 * ngay cả khi WordPress chưa cấu hình Static Front Page. Nếu người dùng chủ động
 * chọn một trang tĩnh khác và chỉnh sửa bằng Elementor, hệ thống sẽ nhường
 * lại cho template chuẩn của Elementor / theme cha.
 *
 * @package hello-elementor-child
 */

if (! defined('ABSPATH')) {
	exit;
}

if ('page' === get_option('show_on_front')) {
	$pbvn_front_id = (int) get_option('page_on_front');
	if ($pbvn_front_id > 0) {
		$pbvn_tpl       = get_post_meta($pbvn_front_id, '_wp_page_template', true);
		$pbvn_elementor = get_post_meta($pbvn_front_id, '_elementor_edit_mode', true);
		if ('builder' === $pbvn_elementor && 'template-posbank-home.php' !== $pbvn_tpl) {
			$parent_page = get_template_directory() . '/page.php';
			if (file_exists($parent_page)) {
				require $parent_page;
				return;
			}
		}
	}
}

require get_stylesheet_directory() . '/template-posbank-home.php';
