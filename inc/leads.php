<?php
/**
 * POSBANK Việt Nam – Xử lý form nghiệp vụ (Báo giá fallback, Kỹ thuật có upload file <= 5MB,
 * mã tiếp nhận PBVN-TECH-*, rate limiting, Auto-reply, lọc & xuất CSV/Excel trong WP Admin).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Giới hạn tần suất gửi form theo IP (chống spam qua WordPress transient).
 *
 * @param string $bucket Nhóm hành động (quote / tech / newsletter).
 * @param int    $max    Số lần tối đa trong khung thời gian.
 * @param int    $window Độ dài khung thời gian (giây).
 * @return bool True nếu hợp lệ, False nếu vượt ngưỡng.
 */
function posbank_vn_check_rate_limit( $bucket, $max = 8, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'pbvn_rl_' . md5( $bucket . '|' . $ip );
	$cnt = (int) get_transient( $key );
	if ( $cnt >= $max ) {
		return false;
	}
	set_transient( $key, $cnt + 1, $window );
	return true;
}

/**
 * Kiểm tra & xử lý file đính kèm an toàn cho Form Kỹ thuật (<= 5MB, whitelist 5 đuôi).
 *
 * @param array $file Mảng $_FILES['pbvn_attachment'].
 * @return array{ok:bool, error:string, url:string, path:string}
 */
function posbank_vn_handle_tech_upload( $file ) {
	$result = array(
		'ok'    => true,
		'error' => '',
		'url'   => '',
		'path'  => '',
	);

	if ( empty( $file ) || ! isset( $file['error'] ) || UPLOAD_ERR_NO_FILE === (int) $file['error'] ) {
		return $result;
	}

	if ( UPLOAD_ERR_OK !== (int) $file['error'] ) {
		$result['ok']    = false;
		$result['error'] = 'upload_err';
		return $result;
	}

	$max_bytes = 5 * 1024 * 1024; // 5MB.
	if ( empty( $file['size'] ) || (int) $file['size'] > $max_bytes ) {
		$result['ok']    = false;
		$result['error'] = 'file_size';
		return $result;
	}

	$allowed_mimes = array(
		'jpg|jpeg' => 'image/jpeg',
		'png'      => 'image/png',
		'pdf'      => 'application/pdf',
		'zip'      => 'application/zip',
	);

	$checked = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], $allowed_mimes );
	$ext     = isset( $checked['ext'] ) ? strtolower( (string) $checked['ext'] ) : '';
	$type    = isset( $checked['type'] ) ? (string) $checked['type'] : '';

	if ( '' === $type || ! in_array( $ext, array( 'jpg', 'jpeg', 'png', 'pdf', 'zip' ), true ) ) {
		$result['ok']    = false;
		$result['error'] = 'file_type';
		return $result;
	}

	if ( ! function_exists( 'wp_handle_upload' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}

	$uploaded = wp_handle_upload(
		$file,
		array(
			'test_form' => false,
			'mimes'     => $allowed_mimes,
		)
	);

	if ( isset( $uploaded['error'] ) || empty( $uploaded['file'] ) || empty( $uploaded['url'] ) ) {
		$result['ok']    = false;
		$result['error'] = 'upload_err';
		return $result;
	}

	$result['url']  = (string) $uploaded['url'];
	$result['path'] = (string) $uploaded['file'];
	return $result;
}

/**
 * Xử lý submit Form 1 – Yêu cầu tư vấn / báo giá (fallback PHP & form trang IoT).
 * Action: admin-post.php?action=posbank_vn_lead
 */
function posbank_vn_handle_lead() {
	$contact      = posbank_vn_contact_info();
	$fallback_url = posbank_vn_quote_url();
	$redirect     = wp_get_referer() ? wp_get_referer() : $fallback_url;
	$redirect     = remove_query_arg( array( 'pbvn_lead', 'pbvn_code' ), $redirect );
	$redirect     = strtok( $redirect, '#' );

	$fail = static function ( $code ) use ( $redirect ) {
		$url = add_query_arg(
			array(
				'pbvn_lead' => 'error',
				'pbvn_code' => $code,
			),
			$redirect
		);
		wp_safe_redirect( $url . '#bao-gia' );
		exit;
	};

	/* 1. Nonce */
	$nonce = isset( $_POST['posbank_vn_lead_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['posbank_vn_lead_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'posbank_vn_lead' ) ) {
		$fail( 'session' );
	}

	/* 2. Honeypot */
	if ( ! empty( $_POST['pbvn_hp'] ) ) {
		wp_safe_redirect( add_query_arg( 'pbvn_lead', 'success', $redirect ) . '#bao-gia' );
		exit;
	}

	/* 3. Rate limit */
	if ( ! posbank_vn_check_rate_limit( 'quote', 8, 600 ) ) {
		$fail( 'rate_limit' );
	}

	/* 4. Làm sạch dữ liệu */
	$form_mode  = isset( $_POST['pbvn_form_mode'] ) ? sanitize_key( wp_unslash( $_POST['pbvn_form_mode'] ) ) : '';
	$name       = isset( $_POST['pbvn_name'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_name'] ) ) : '';
	$company    = isset( $_POST['pbvn_company'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_company'] ) ) : '';
	$phone      = isset( $_POST['pbvn_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_phone'] ) ) : '';
	$email      = isset( $_POST['pbvn_email'] ) ? sanitize_email( wp_unslash( $_POST['pbvn_email'] ) ) : '';
	$province   = isset( $_POST['pbvn_province'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_province'] ) ) : '';
	$address    = isset( $_POST['pbvn_address'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_address'] ) ) : '';
	$model      = isset( $_POST['pbvn_model'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_model'] ) ) : '';
	$interest   = isset( $_POST['pbvn_interest'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_interest'] ) ) : '';
	$message    = isset( $_POST['pbvn_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pbvn_message'] ) ) : '';
	$source     = isset( $_POST['pbvn_source'] ) ? esc_url_raw( wp_unslash( $_POST['pbvn_source'] ) ) : '';
	$newsletter = ! empty( $_POST['pbvn_newsletter'] ) ? '1' : '0';
	$consent    = ! empty( $_POST['pbvn_privacy_consent'] ) ? '1' : '0';

	if ( isset( $_POST['pbvn_product_groups'] ) && is_array( $_POST['pbvn_product_groups'] ) ) {
		$groups = array_filter( array_map( 'sanitize_text_field', wp_unslash( $_POST['pbvn_product_groups'] ) ) );
		if ( ! empty( $groups ) ) {
			$interest = implode( ', ', $groups );
		}
	}

	/* 5. Kiểm tra dữ liệu bắt buộc */
	if ( '' === $name ) {
		$fail( 'name' );
	}
	if ( '' !== $email && ! is_email( $email ) ) {
		$fail( 'email' );
	}
	$phone_digits = preg_replace( '/[^0-9]/', '', $phone );
	if ( 'quote_full' === $form_mode ) {
		if ( '' === $company ) {
			$fail( 'company' );
		}
		if ( strlen( $phone_digits ) < 8 ) {
			$fail( 'contact' );
		}
		if ( '' === $email || ! is_email( $email ) ) {
			$fail( 'email' );
		}
		if ( '' === $province ) {
			$fail( 'province' );
		}
		if ( '' === $message ) {
			$fail( 'message' );
		}
		if ( '1' !== $consent ) {
			$fail( 'consent' );
		}
	} else {
		if ( '' === $email && strlen( $phone_digits ) < 8 ) {
			$fail( 'contact' );
		}
		if ( '' === $phone && '' === $email ) {
			$fail( 'contact' );
		}
	}

	/* 6. Lưu lead */
	$title = $name;
	if ( '' !== $phone ) {
		$title .= ' – ' . $phone;
	} elseif ( '' !== $email ) {
		$title .= ' – ' . $email;
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'posbank_lead',
			'post_status' => 'publish',
			'post_title'  => $title,
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		$fail( 'save' );
	}

	$now = current_time( 'd/m/Y H:i' );

	update_post_meta( $post_id, '_pbvn_lead_type', 'quote' );
	update_post_meta( $post_id, '_pbvn_lead_name', $name );
	update_post_meta( $post_id, '_pbvn_lead_company', $company );
	update_post_meta( $post_id, '_pbvn_lead_phone', $phone );
	update_post_meta( $post_id, '_pbvn_lead_email', $email );
	update_post_meta( $post_id, '_pbvn_lead_province', $province );
	update_post_meta( $post_id, '_pbvn_lead_address', $address );
	update_post_meta( $post_id, '_pbvn_lead_model', $model );
	update_post_meta( $post_id, '_pbvn_lead_interest', $interest );
	update_post_meta( $post_id, '_pbvn_lead_message', $message );
	update_post_meta( $post_id, '_pbvn_lead_source', $source );
	update_post_meta( $post_id, '_pbvn_lead_newsletter', $newsletter );
	update_post_meta( $post_id, '_pbvn_lead_time', $now );
	update_post_meta( $post_id, '_pbvn_lead_status', 'new' );

	/* 7. Gửi email thông báo nội bộ & auto-reply cho khách */
	$to      = apply_filters( 'posbank_vn_lead_email_to', $contact['email'] );
	$subject = sprintf( '[POSBANK Việt Nam] Yêu cầu tư vấn / báo giá từ %s', $name );

	$rows = array(
		'Họ và tên'          => $name,
		'Công ty'            => $company ? $company : '—',
		'Điện thoại'         => $phone ? $phone : '—',
		'Email'              => $email ? $email : '—',
		'Tỉnh / Thành phố'   => $province ? $province : '—',
		'Địa chỉ'            => $address ? $address : '—',
		'Mã máy đang xem'    => $model ? $model : '—',
		'Sản phẩm / nhu cầu' => $interest ? $interest : '—',
		'Nội dung'           => $message ? $message : '—',
		'Đăng ký bản tin'    => '1' === $newsletter ? 'Có' : 'Không',
		'Nguồn'              => $source ? $source : '—',
		'Thời gian'          => $now,
	);

	$body = '<p>POSBANK Việt Nam vừa nhận được một yêu cầu tư vấn / báo giá mới:</p><table cellpadding="6" cellspacing="0" style="border-collapse:collapse;border:1px solid #ddd;">';
	foreach ( $rows as $label => $value ) {
		$body .= '<tr><td style="border:1px solid #ddd;background:#f6f7f7;font-weight:600;white-space:nowrap;">' . esc_html( $label ) . '</td><td style="border:1px solid #ddd;">' . nl2br( esc_html( $value ) ) . '</td></tr>';
	}
	$body .= '</table><p><a href="' . esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ) . '">Xem chi tiết trong trang quản trị</a></p>';

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( '' !== $email && is_email( $email ) ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}

	$sent = wp_mail( $to, $subject, $body, $headers );
	update_post_meta( $post_id, '_pbvn_lead_mail_sent', $sent ? '1' : '0' );

	// Email xác nhận tự động cho khách hàng.
	if ( '' !== $email && is_email( $email ) ) {
		$auto_subject = '[POSBANK Việt Nam] Xác nhận tiếp nhận yêu cầu tư vấn / báo giá';
		$auto_body    = '<p>Chào <strong>' . esc_html( $name ) . '</strong>,</p>'
			. '<p>Cảm ơn quý khách đã liên hệ <strong>POSBANK Việt Nam (' . esc_html( $contact['short'] ) . ')</strong>. Chúng tôi đã tiếp nhận yêu cầu tư vấn / báo giá và sẽ phản hồi trong vòng 24 giờ làm việc.</p>'
			. '<p>Hotline hỗ trợ nhanh: <strong>' . esc_html( $contact['hotline'] ) . '</strong> · Email: <a href="mailto:' . esc_attr( $contact['email'] ) . '">' . esc_html( $contact['email'] ) . '</a></p>'
			. '<p>Trân trọng,<br/>' . esc_html( $contact['short'] ) . '</p>';
		wp_mail( $email, $auto_subject, $auto_body, array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $contact['email'] ) );
	}

	wp_safe_redirect( add_query_arg( 'pbvn_lead', 'success', $redirect ) . '#bao-gia' );
	exit;
}
add_action( 'admin_post_nopriv_posbank_vn_lead', 'posbank_vn_handle_lead' );
add_action( 'admin_post_posbank_vn_lead', 'posbank_vn_handle_lead' );

/**
 * Xử lý submit Form 2 – Hỗ trợ kỹ thuật & Bảo hành (upload <= 5MB, mã tiếp nhận PBVN-TECH-*).
 * Action: admin-post.php?action=posbank_vn_tech_lead
 */
function posbank_vn_handle_tech_lead() {
	$contact      = posbank_vn_contact_info();
	$fallback_url = posbank_vn_tech_support_url();
	$redirect     = wp_get_referer() ? wp_get_referer() : $fallback_url;
	$redirect     = remove_query_arg( array( 'pbvn_tech', 'pbvn_code', 'ticket' ), $redirect );
	$redirect     = strtok( $redirect, '#' );

	$fail = static function ( $code ) use ( $redirect ) {
		$url = add_query_arg(
			array(
				'pbvn_tech' => 'error',
				'pbvn_code' => $code,
			),
			$redirect
		);
		wp_safe_redirect( $url . '#form-ky-thuat' );
		exit;
	};

	/* 1. Nonce */
	$nonce = isset( $_POST['posbank_vn_tech_lead_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['posbank_vn_tech_lead_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'posbank_vn_tech_lead' ) ) {
		$fail( 'session' );
	}

	/* 2. Honeypot */
	if ( ! empty( $_POST['pbvn_hp'] ) ) {
		wp_safe_redirect( add_query_arg( 'pbvn_tech', 'success', $redirect ) . '#form-ky-thuat' );
		exit;
	}

	/* 3. Rate limit */
	if ( ! posbank_vn_check_rate_limit( 'tech', 6, 600 ) ) {
		$fail( 'rate_limit' );
	}

	/* 4. Làm sạch dữ liệu */
	$name     = isset( $_POST['pbvn_name'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_name'] ) ) : '';
	$company  = isset( $_POST['pbvn_company'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_company'] ) ) : '';
	$phone    = isset( $_POST['pbvn_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_phone'] ) ) : '';
	$email    = isset( $_POST['pbvn_email'] ) ? sanitize_email( wp_unslash( $_POST['pbvn_email'] ) ) : '';
	$province = isset( $_POST['pbvn_province'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_province'] ) ) : '';
	$address  = isset( $_POST['pbvn_address'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_address'] ) ) : '';
	$model    = isset( $_POST['pbvn_model'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_model'] ) ) : '';
	$serial   = isset( $_POST['pbvn_serial'] ) ? sanitize_text_field( wp_unslash( $_POST['pbvn_serial'] ) ) : '';
	$message  = isset( $_POST['pbvn_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pbvn_message'] ) ) : '';
	$consent  = ! empty( $_POST['pbvn_privacy_consent'] ) ? '1' : '0';

	/* 5. Validate bắt buộc */
	$phone_digits = preg_replace( '/[^0-9]/', '', $phone );
	if ( '' === $name ) {
		$fail( 'name' );
	}
	if ( '' === $company ) {
		$fail( 'company' );
	}
	if ( strlen( $phone_digits ) < 8 ) {
		$fail( 'phone' );
	}
	if ( '' === $email || ! is_email( $email ) ) {
		$fail( 'email' );
	}
	if ( '' === $province ) {
		$fail( 'province' );
	}
	if ( '' === $model ) {
		$fail( 'model' );
	}
	if ( '' === $serial ) {
		$fail( 'serial' );
	}
	if ( '' === $message ) {
		$fail( 'message' );
	}
	if ( '1' !== $consent ) {
		$fail( 'consent' );
	}

	/* 6. Xử lý upload file an toàn (tùy chọn) */
	$upload = array(
		'ok'    => true,
		'error' => '',
		'url'   => '',
		'path'  => '',
	);
	if ( isset( $_FILES['pbvn_attachment'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$upload = posbank_vn_handle_tech_upload( $_FILES['pbvn_attachment'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( ! $upload['ok'] ) {
			$fail( $upload['error'] );
		}
	}

	/* 7. Sinh mã tiếp nhận & lưu CPT posbank_lead */
	$ticket = 'PBVN-TECH-' . current_time( 'Ymd' ) . '-' . strtoupper( substr( wp_generate_password( 10, false, false ), 0, 4 ) );
	$now    = current_time( 'd/m/Y H:i' );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'posbank_lead',
			'post_status' => 'publish',
			'post_title'  => '[' . $ticket . '] ' . $model . ' – ' . $name,
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		$fail( 'save' );
	}

	update_post_meta( $post_id, '_pbvn_lead_type', 'tech' );
	update_post_meta( $post_id, '_pbvn_lead_ticket', $ticket );
	update_post_meta( $post_id, '_pbvn_lead_name', $name );
	update_post_meta( $post_id, '_pbvn_lead_company', $company );
	update_post_meta( $post_id, '_pbvn_lead_phone', $phone );
	update_post_meta( $post_id, '_pbvn_lead_email', $email );
	update_post_meta( $post_id, '_pbvn_lead_province', $province );
	update_post_meta( $post_id, '_pbvn_lead_address', $address );
	update_post_meta( $post_id, '_pbvn_lead_model', $model );
	update_post_meta( $post_id, '_pbvn_lead_serial', $serial );
	update_post_meta( $post_id, '_pbvn_lead_interest', 'Hỗ trợ kỹ thuật – ' . $model );
	update_post_meta( $post_id, '_pbvn_lead_message', $message );
	update_post_meta( $post_id, '_pbvn_lead_source', home_url( '/lien-he-ky-thuat/' ) );
	update_post_meta( $post_id, '_pbvn_lead_attachment_url', $upload['url'] );
	update_post_meta( $post_id, '_pbvn_lead_attachment_file', $upload['path'] );
	update_post_meta( $post_id, '_pbvn_lead_time', $now );
	update_post_meta( $post_id, '_pbvn_lead_status', 'new' );

	/* 8. Gửi email nội bộ cho đội Kỹ thuật (kèm file đính kèm) */
	$to_support = ! empty( $contact['email_support'] ) ? $contact['email_support'] : $contact['email'];
	$to         = apply_filters( 'posbank_vn_tech_email_to', $to_support );
	$subject    = sprintf( '[POSBANK VN][%s] Yêu cầu hỗ trợ kỹ thuật – %s', $ticket, $model );

	$rows = array(
		'Mã tiếp nhận'     => $ticket,
		'Họ và tên'        => $name,
		'Công ty / Đơn vị' => $company,
		'Điện thoại'       => $phone,
		'Email'            => $email,
		'Tỉnh / Thành phố' => $province,
		'Địa chỉ'          => $address ? $address : '—',
		'Mã sản phẩm'      => $model,
		'Số sê-ri (S/N)'   => $serial,
		'Mô tả sự cố'      => $message,
		'Tệp đính kèm'     => $upload['url'] ? $upload['url'] : 'Không có',
		'Thời gian'        => $now,
	);

	$body = '<p>POSBANK Việt Nam vừa nhận được yêu cầu hỗ trợ kỹ thuật / bảo hành mới:</p><table cellpadding="6" cellspacing="0" style="border-collapse:collapse;border:1px solid #ddd;">';
	foreach ( $rows as $label => $value ) {
		$body .= '<tr><td style="border:1px solid #ddd;background:#f6f7f7;font-weight:600;white-space:nowrap;">' . esc_html( $label ) . '</td><td style="border:1px solid #ddd;">' . nl2br( esc_html( $value ) ) . '</td></tr>';
	}
	$body .= '</table><p><a href="' . esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ) . '">Xem chi tiết trong trang quản trị</a></p>';

	$headers     = array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>' );
	$attachments = $upload['path'] ? array( $upload['path'] ) : array();

	$sent = wp_mail( $to, $subject, $body, $headers, $attachments );
	update_post_meta( $post_id, '_pbvn_lead_mail_sent', $sent ? '1' : '0' );

	/* 9. Email xác nhận tự động cho khách hàng kèm mã tiếp nhận */
	$auto_subject = sprintf( '[POSBANK Việt Nam] Xác nhận tiếp nhận hỗ trợ kỹ thuật – Mã %s', $ticket );
	$auto_body    = '<p>Chào <strong>' . esc_html( $name ) . '</strong>,</p>'
		. '<p>Đội ngũ kỹ thuật <strong>' . esc_html( $contact['short'] ) . '</strong> đã tiếp nhận yêu cầu hỗ trợ của quý khách.</p>'
		. '<p><strong>Mã tiếp nhận:</strong> <span style="color:#006bcc;font-weight:700;">' . esc_html( $ticket ) . '</span><br/>'
		. '<strong>Mã máy:</strong> ' . esc_html( $model ) . '<br/>'
		. '<strong>Số sê-ri (S/N):</strong> ' . esc_html( $serial ) . '</p>'
		. '<p>Kỹ thuật viên sẽ liên hệ chẩn đoán và hướng dẫn xử lý trong giờ hành chính. Vui lòng lưu lại mã tiếp nhận để tiện tra cứu.</p>'
		. '<p>Hotline kỹ thuật: <strong>' . esc_html( $contact['hotline'] ) . '</strong> · Email: <a href="mailto:' . esc_attr( $to_support ) . '">' . esc_html( $to_support ) . '</a></p>'
		. '<p>Trân trọng,<br/>' . esc_html( $contact['short'] ) . '</p>';
	wp_mail( $email, $auto_subject, $auto_body, array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $to_support ) );

	wp_safe_redirect(
		add_query_arg(
			array(
				'pbvn_tech' => 'success',
				'ticket'    => $ticket,
			),
			$redirect
		) . '#form-ky-thuat'
	);
	exit;
}
add_action( 'admin_post_nopriv_posbank_vn_tech_lead', 'posbank_vn_handle_tech_lead' );
add_action( 'admin_post_posbank_vn_tech_lead', 'posbank_vn_handle_tech_lead' );

/**
 * Cột hiển thị danh sách yêu cầu tư vấn / kỹ thuật trong WP Admin.
 */
function posbank_vn_lead_columns( $columns ) {
	return array(
		'cb'            => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'         => 'Khách hàng / Phiếu',
		'pbvn_type'     => 'Loại',
		'pbvn_phone'    => 'Điện thoại',
		'pbvn_email'    => 'Email',
		'pbvn_interest' => 'Mã máy / Nhu cầu',
		'pbvn_status'   => 'Trạng thái',
		'date'          => isset( $columns['date'] ) ? $columns['date'] : 'Ngày gửi',
	);
}
add_filter( 'manage_posbank_lead_posts_columns', 'posbank_vn_lead_columns' );

function posbank_vn_lead_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'pbvn_type':
			$type   = get_post_meta( $post_id, '_pbvn_lead_type', true );
			$labels = array(
				'quote'      => 'Báo giá',
				'tech'       => 'Kỹ thuật',
				'newsletter' => 'Bản tin',
			);
			$key   = isset( $labels[ $type ] ) ? $type : 'quote';
			echo '<span class="pbvn-lead-type pbvn-lead-type-' . esc_attr( $key ) . '">' . esc_html( $labels[ $key ] ) . '</span>';
			break;
		case 'pbvn_phone':
			echo esc_html( get_post_meta( $post_id, '_pbvn_lead_phone', true ) );
			break;
		case 'pbvn_email':
			$email = get_post_meta( $post_id, '_pbvn_lead_email', true );
			if ( $email ) {
				echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
			}
			break;
		case 'pbvn_interest':
			$ticket = get_post_meta( $post_id, '_pbvn_lead_ticket', true );
			$model  = get_post_meta( $post_id, '_pbvn_lead_model', true );
			$inter  = get_post_meta( $post_id, '_pbvn_lead_interest', true );
			if ( $ticket ) {
				echo '<strong>' . esc_html( $ticket ) . '</strong><br/>';
			}
			echo esc_html( $model ? $model : $inter );
			break;
		case 'pbvn_status':
			$status   = get_post_meta( $post_id, '_pbvn_lead_status', true );
			$statuses = array(
				'new'       => 'Mới',
				'contacted' => 'Đã liên hệ',
				'quoted'    => 'Đã báo giá',
				'closed'    => 'Hoàn tất / Đóng',
			);
			$label    = isset( $statuses[ $status ] ) ? $statuses[ $status ] : 'Mới';
			echo '<span class="pbvn-lead-badge pbvn-lead-badge-' . esc_attr( $status ? $status : 'new' ) . '">' . esc_html( $label ) . '</span>';
			break;
	}
}
add_action( 'manage_posbank_lead_posts_custom_column', 'posbank_vn_lead_column_content', 10, 2 );

/**
 * Dropdown lọc theo loại + nút "Xuất CSV (Excel)" trên danh sách posbank_lead.
 */
function posbank_vn_lead_admin_filters( $post_type ) {
	if ( 'posbank_lead' !== $post_type ) {
		return;
	}
	$current = isset( $_GET['pbvn_lead_type'] ) ? sanitize_key( wp_unslash( $_GET['pbvn_lead_type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<select name="pbvn_lead_type">
		<option value="">Tất cả loại yêu cầu</option>
		<option value="quote" <?php selected( $current, 'quote' ); ?>>Báo giá / Tư vấn</option>
		<option value="tech" <?php selected( $current, 'tech' ); ?>>Hỗ trợ kỹ thuật</option>
		<option value="newsletter" <?php selected( $current, 'newsletter' ); ?>>Đăng ký bản tin</option>
	</select>
	<?php
	if ( current_user_can( 'manage_options' ) ) {
		$export_url = wp_nonce_url(
			add_query_arg(
				array(
					'action'    => 'posbank_vn_export_leads',
					'lead_type' => $current,
				),
				admin_url( 'admin-post.php' )
			),
			'pbvn_export_leads'
		);
		echo '<a href="' . esc_url( $export_url ) . '" class="button button-secondary" style="margin-left:6px;">Xuất CSV (Excel)</a>';
	}
}
add_action( 'restrict_manage_posts', 'posbank_vn_lead_admin_filters' );

/**
 * Áp dụng bộ lọc pbvn_lead_type trong WP Admin.
 */
function posbank_vn_filter_leads_admin_query( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'posbank_lead' !== $query->get( 'post_type' ) ) {
		return;
	}
	$type = isset( $_GET['pbvn_lead_type'] ) ? sanitize_key( wp_unslash( $_GET['pbvn_lead_type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( in_array( $type, array( 'quote', 'tech', 'newsletter' ), true ) ) {
		$query->set(
			'meta_query',
			array(
				array(
					'key'   => '_pbvn_lead_type',
					'value' => $type,
				),
			)
		);
	}
}
add_action( 'pre_get_posts', 'posbank_vn_filter_leads_admin_query' );

/**
 * Khử CSV formula injection (Excel/Sheets) trước khi ghi ô.
 *
 * @param string $value Giá trị ô.
 * @return string
 */
function posbank_vn_csv_safe_cell( $value ) {
	$val = (string) $value;
	if ( '' !== $val && in_array( substr( $val, 0, 1 ), array( '=', '+', '-', '@', "\t", "\r" ), true ) ) {
		return "'" . $val;
	}
	return $val;
}

/**
 * Endpoint xuất CSV (UTF-8 BOM cho Excel) toàn bộ bản ghi posbank_lead.
 */
function posbank_vn_export_leads_csv() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Không có quyền thực hiện.' );
	}
	check_admin_referer( 'pbvn_export_leads' );

	$type = isset( $_GET['lead_type'] ) ? sanitize_key( wp_unslash( $_GET['lead_type'] ) ) : '';
	$args = array(
		'post_type'      => 'posbank_lead',
		'post_status'    => 'publish',
		'posts_per_page' => 2000,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( in_array( $type, array( 'quote', 'tech', 'newsletter' ), true ) ) {
		$args['meta_query'] = array(
			array(
				'key'   => '_pbvn_lead_type',
				'value' => $type,
			),
		);
	}

	$leads    = get_posts( $args );
	$filename = 'posbank-leads-' . gmdate( 'Ymd-His' ) . '.csv';

	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=' . $filename );

	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" ); // UTF-8 BOM để mở đúng tiếng Việt trong Excel.

	fputcsv(
		$out,
		array( 'ID', 'Loại', 'Mã tiếp nhận', 'Họ tên', 'Công ty', 'Điện thoại', 'Email', 'Tỉnh/TP', 'Địa chỉ', 'Mã máy', 'S/N', 'Nhu cầu', 'Nội dung', 'Tệp đính kèm', 'Trạng thái', 'Thời gian' )
	);

	foreach ( $leads as $lead ) {
		$id = $lead->ID;
		$row = array(
			$id,
			get_post_meta( $id, '_pbvn_lead_type', true ),
			get_post_meta( $id, '_pbvn_lead_ticket', true ),
			get_post_meta( $id, '_pbvn_lead_name', true ),
			get_post_meta( $id, '_pbvn_lead_company', true ),
			get_post_meta( $id, '_pbvn_lead_phone', true ),
			get_post_meta( $id, '_pbvn_lead_email', true ),
			get_post_meta( $id, '_pbvn_lead_province', true ),
			get_post_meta( $id, '_pbvn_lead_address', true ),
			get_post_meta( $id, '_pbvn_lead_model', true ),
			get_post_meta( $id, '_pbvn_lead_serial', true ),
			get_post_meta( $id, '_pbvn_lead_interest', true ),
			get_post_meta( $id, '_pbvn_lead_message', true ),
			get_post_meta( $id, '_pbvn_lead_attachment_url', true ),
			get_post_meta( $id, '_pbvn_lead_status', true ),
			get_post_meta( $id, '_pbvn_lead_time', true ),
		);
		fputcsv( $out, array_map( 'posbank_vn_csv_safe_cell', $row ) );
	}

	fclose( $out );
	exit;
}
add_action( 'admin_post_posbank_vn_export_leads', 'posbank_vn_export_leads_csv' );

/**
 * Style badge loại yêu cầu & trạng thái trong WP Admin.
 */
function posbank_vn_admin_lead_css() {
	$screen = get_current_screen();
	if ( ! $screen || 'posbank_lead' !== $screen->post_type ) {
		return;
	}
	?>
	<style>
		.pbvn-lead-badge,.pbvn-lead-type{display:inline-block;padding:2px 8px;border-radius:10px;font-size:12px;line-height:1.6;background:#f0f0f1;color:#50575e;}
		.pbvn-lead-badge-new{background:#e7f3ff;color:#0b5cab;font-weight:600;}
		.pbvn-lead-badge-contacted{background:#fff3cd;color:#7a5900;}
		.pbvn-lead-badge-quoted{background:#e6f4ea;color:#136b2e;}
		.pbvn-lead-badge-closed{background:#f0f0f1;color:#666;}
		.pbvn-lead-type-quote{background:#eaf3ff;color:#006bcc;font-weight:600;}
		.pbvn-lead-type-tech{background:#fff1f0;color:#b42318;font-weight:600;}
		.pbvn-lead-type-newsletter{background:#ecfdf3;color:#067647;font-weight:600;}
		.column-pbvn_type{width:10%;}
		.column-pbvn_interest{width:18%;}
		.column-pbvn_status{width:12%;}
	</style>
	<?php
}
add_action( 'admin_head', 'posbank_vn_admin_lead_css' );
