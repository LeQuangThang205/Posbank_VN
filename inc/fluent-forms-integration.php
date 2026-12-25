<?php
/**
 * POSBANK Việt Nam – Tích hợp Fluent Forms (Free 7.x).
 *
 * - Tự động khởi tạo 1 lần Form 1 (Tư vấn & Báo giá) trong bảng fluentform_forms
 *   kèm 2 email notification (Đội Sale Multimex + Auto-reply cho khách hàng).
 * - Fluent Forms bản Free giới hạn trường Upload file (`input_file`), nên mặc định
 *   Form 2 (`/lien-he-ky-thuat/`) dùng form PHP bảo mật có upload <= 5MB & mã tiếp nhận.
 *   Admin vẫn có thể nhập/chọn `ff_tech_form_id` trong POSBANK VN Settings nếu nâng cấp Pro.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kiểm tra plugin Fluent Forms đang hoạt động và có hàm wpFluent().
 *
 * @return bool
 */
function posbank_vn_ff_is_active() {
	return defined( 'FLUENTFORM' ) && function_exists( 'wpFluent' );
}

/**
 * Kiểm tra 1 form ID có tồn tại và đang published trong fluentform_forms.
 *
 * @param int $form_id ID Fluent Form.
 * @return bool
 */
function posbank_vn_ff_form_exists( $form_id ) {
	$form_id = absint( $form_id );
	if ( ! $form_id || ! posbank_vn_ff_is_active() ) {
		return false;
	}
	try {
		$form = wpFluent()->table( 'fluentform_forms' )
			->where( 'id', $form_id )
			->where( 'status', 'published' )
			->first();
		return ! empty( $form );
	} catch ( \Exception $e ) {
		return false;
	}
}

/**
 * Lấy danh sách Fluent Forms đã xuất bản cho dropdown trong POSBANK VN Settings.
 *
 * @return array<int, string>
 */
function posbank_vn_get_fluent_forms_list() {
	if ( ! posbank_vn_ff_is_active() ) {
		return array();
	}
	try {
		$rows = wpFluent()->table( 'fluentform_forms' )
			->select( array( 'id', 'title' ) )
			->where( 'status', 'published' )
			->orderBy( 'id', 'DESC' )
			->get();
		$list = array();
		if ( $rows ) {
			foreach ( $rows as $row ) {
				$list[ (int) $row->id ] = (string) $row->title;
			}
		}
		return $list;
	} catch ( \Exception $e ) {
		return array();
	}
}

/**
 * Xây dựng mảng advanced_options cho Select / Checkbox của Fluent Forms.
 *
 * @param string[] $labels Danh sách nhãn.
 * @return array
 */
function posbank_vn_ff_make_options( $labels ) {
	$opts = array();
	foreach ( $labels as $i => $label ) {
		$opts[] = array(
			'label'      => (string) $label,
			'value'      => (string) $label,
			'calc_value' => '',
			'image'      => '',
			'id'         => $i + 1,
		);
	}
	return $opts;
}

/**
 * Schema chuẩn Fluent Forms 7.x cho Form 1 (Tư vấn & Báo giá).
 *
 * @return array
 */
function posbank_vn_ff_build_quote_form_schema() {
	$policy_url = home_url( '/chinh-sach-bao-mat/' );
	$req_msg    = 'Vui lòng điền trường thông tin này.';

	$fields = array(
		array(
			'index'          => 1,
			'element'        => 'input_text',
			'attributes'     => array(
				'type'         => 'text',
				'name'         => 'full_name',
				'value'        => '',
				'class'        => '',
				'placeholder'  => 'VD: Nguyễn Văn A',
				'autocomplete' => 'name',
			),
			'settings'       => array(
				'container_class'    => 'pbvn-ff-col-half',
				'label'              => 'Họ và tên',
				'label_placement'    => 'top',
				'admin_field_label'  => 'Họ và tên',
				'validation_rules'   => array(
					'required' => array(
						'value'   => true,
						'message' => $req_msg,
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Simple Text',
				'icon_class' => 'ff-edit-text',
				'template'   => 'inputText',
			),
			'uniqElKey'      => 'el_pbvn_q_name',
		),
		array(
			'index'          => 2,
			'element'        => 'input_text',
			'attributes'     => array(
				'type'         => 'text',
				'name'         => 'company',
				'value'        => '',
				'class'        => '',
				'placeholder'  => 'VD: Công ty TNHH ABC',
				'autocomplete' => 'organization',
			),
			'settings'       => array(
				'container_class'    => 'pbvn-ff-col-half',
				'label'              => 'Công ty / Đơn vị',
				'label_placement'    => 'top',
				'admin_field_label'  => 'Công ty / Đơn vị',
				'validation_rules'   => array(
					'required' => array(
						'value'   => true,
						'message' => $req_msg,
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Simple Text',
				'icon_class' => 'ff-edit-text',
				'template'   => 'inputText',
			),
			'uniqElKey'      => 'el_pbvn_q_company',
		),
		array(
			'index'          => 3,
			'element'        => 'input_text',
			'attributes'     => array(
				'type'         => 'tel',
				'name'         => 'phone',
				'value'        => '',
				'class'        => '',
				'placeholder'  => 'VD: 09xx xxx xxx',
				'autocomplete' => 'tel',
			),
			'settings'       => array(
				'container_class'    => 'pbvn-ff-col-half',
				'label'              => 'Số điện thoại',
				'label_placement'    => 'top',
				'admin_field_label'  => 'Số điện thoại',
				'validation_rules'   => array(
					'required' => array(
						'value'   => true,
						'message' => $req_msg,
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Simple Text',
				'icon_class' => 'ff-edit-text',
				'template'   => 'inputText',
			),
			'uniqElKey'      => 'el_pbvn_q_phone',
		),
		array(
			'index'          => 4,
			'element'        => 'input_email',
			'attributes'     => array(
				'type'         => 'email',
				'name'         => 'email',
				'value'        => '',
				'class'        => '',
				'placeholder'  => 'VD: ban@congty.vn',
				'autocomplete' => 'email',
			),
			'settings'       => array(
				'container_class'    => 'pbvn-ff-col-half',
				'label'              => 'Email',
				'label_placement'    => 'top',
				'admin_field_label'  => 'Email',
				'validation_rules'   => array(
					'required' => array(
						'value'   => true,
						'message' => $req_msg,
					),
					'email'    => array(
						'value'   => true,
						'message' => 'Địa chỉ email không hợp lệ.',
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Email',
				'icon_class' => 'ff-edit-email',
				'template'   => 'inputText',
			),
			'uniqElKey'      => 'el_pbvn_q_email',
		),
		array(
			'index'          => 5,
			'element'        => 'select',
			'attributes'     => array(
				'name'        => 'province',
				'value'       => '',
				'class'       => '',
				'placeholder' => '— Chọn Tỉnh / Thành phố —',
			),
			'settings'       => array(
				'container_class'    => 'pbvn-ff-col-half',
				'label'              => 'Tỉnh / Thành phố',
				'label_placement'    => 'top',
				'admin_field_label'  => 'Tỉnh / Thành phố',
				'placeholder'        => '— Chọn Tỉnh / Thành phố —',
				'advanced_options'   => posbank_vn_ff_make_options( posbank_vn_vietnam_provinces() ),
				'enable_select_2'    => 'no',
				'validation_rules'   => array(
					'required' => array(
						'value'   => true,
						'message' => 'Vui lòng chọn Tỉnh / Thành phố.',
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Dropdown',
				'icon_class' => 'ff-edit-dropdown',
				'template'   => 'select',
			),
			'uniqElKey'      => 'el_pbvn_q_province',
		),
		array(
			'index'          => 6,
			'element'        => 'input_text',
			'attributes'     => array(
				'type'        => 'text',
				'name'        => 'address',
				'value'       => '',
				'class'       => '',
				'placeholder' => 'Số nhà, đường, quận/huyện...',
			),
			'settings'       => array(
				'container_class'    => 'pbvn-ff-col-half',
				'label'              => 'Địa chỉ',
				'label_placement'    => 'top',
				'admin_field_label'  => 'Địa chỉ',
				'validation_rules'   => array(
					'required' => array(
						'value'   => false,
						'message' => $req_msg,
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Simple Text',
				'icon_class' => 'ff-edit-text',
				'template'   => 'inputText',
			),
			'uniqElKey'      => 'el_pbvn_q_address',
		),
		array(
			'index'          => 7,
			'element'        => 'input_checkbox',
			'attributes'     => array(
				'type'  => 'checkbox',
				'name'  => 'product_groups',
				'value' => array(),
				'class' => '',
			),
			'settings'       => array(
				'container_class'    => 'pbvn-ff-checkbox-grid',
				'label'              => 'Sản phẩm / Giải pháp quan tâm',
				'label_placement'    => 'top',
				'admin_field_label'  => 'Sản phẩm quan tâm',
				'display_type'       => 'inline',
				'advanced_options'   => posbank_vn_ff_make_options( posbank_vn_interest_groups() ),
				'validation_rules'   => array(
					'required' => array(
						'value'   => false,
						'message' => $req_msg,
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Check Box',
				'icon_class' => 'ff-edit-checkbox-1',
				'template'   => 'inputCheckable',
			),
			'uniqElKey'      => 'el_pbvn_q_groups',
		),
		array(
			'index'          => 8,
			'element'        => 'input_text',
			'attributes'     => array(
				'type'        => 'text',
				'name'        => 'product_model',
				'value'       => '{get.model}',
				'class'       => 'pbvn-ff-model-input',
				'placeholder' => 'VD: FORGED 1560, MAZIC K...',
			),
			'settings'       => array(
				'container_class'    => '',
				'label'              => 'Mã máy đang quan tâm',
				'label_placement'    => 'top',
				'admin_field_label'  => 'Mã máy đang quan tâm',
				'validation_rules'   => array(
					'required' => array(
						'value'   => false,
						'message' => $req_msg,
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Simple Text',
				'icon_class' => 'ff-edit-text',
				'template'   => 'inputText',
			),
			'uniqElKey'      => 'el_pbvn_q_model',
		),
		array(
			'index'          => 9,
			'element'        => 'textarea',
			'attributes'     => array(
				'name'        => 'message',
				'value'       => '',
				'class'       => '',
				'rows'        => 4,
				'cols'        => 2,
				'placeholder' => 'Số lượng dự kiến, mô hình triển khai, thời gian cần báo giá...',
			),
			'settings'       => array(
				'container_class'    => '',
				'label'              => 'Nội dung yêu cầu',
				'label_placement'    => 'top',
				'admin_field_label'  => 'Nội dung yêu cầu',
				'validation_rules'   => array(
					'required' => array(
						'value'   => true,
						'message' => $req_msg,
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Text Area',
				'icon_class' => 'ff-edit-textarea',
				'template'   => 'inputTextarea',
			),
			'uniqElKey'      => 'el_pbvn_q_message',
		),
		array(
			'index'          => 10,
			'element'        => 'input_checkbox',
			'attributes'     => array(
				'type'  => 'checkbox',
				'name'  => 'newsletter_optin',
				'value' => array(),
				'class' => '',
			),
			'settings'       => array(
				'container_class'    => 'pbvn-ff-newsletter-optin',
				'label'              => 'Đăng ký nhận tin',
				'label_placement'    => 'hide_label',
				'admin_field_label'  => 'Đăng ký nhận bản tin',
				'advanced_options'   => posbank_vn_ff_make_options( array( 'Đăng ký nhận bản tin sản phẩm & ưu đãi từ POSBANK Việt Nam' ) ),
				'validation_rules'   => array(
					'required' => array(
						'value'   => false,
						'message' => $req_msg,
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Check Box',
				'icon_class' => 'ff-edit-checkbox-1',
				'template'   => 'inputCheckable',
			),
			'uniqElKey'      => 'el_pbvn_q_newsletter',
		),
		array(
			'index'          => 11,
			'element'        => 'terms_and_condition',
			'attributes'     => array(
				'type'  => 'checkbox',
				'name'  => 'privacy_consent',
				'value' => false,
				'class' => '',
			),
			'settings'       => array(
				'tnc_html'           => 'Tôi đã đọc và đồng ý với <a href="' . esc_url( $policy_url ) . '" target="_blank" rel="noopener noreferrer">Chính sách bảo mật</a> của POSBANK Việt Nam.',
				'has_checkbox'       => true,
				'admin_field_label'  => 'Đồng ý Chính sách bảo mật',
				'container_class'    => '',
				'validation_rules'   => array(
					'required' => array(
						'value'   => true,
						'message' => 'Vui lòng đồng ý với Chính sách bảo mật để tiếp tục.',
					),
				),
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => 'Terms & Conditions',
				'icon_class' => 'ff-edit-terms-condition',
				'template'   => 'termsCheckbox',
			),
			'uniqElKey'      => 'el_pbvn_q_privacy',
		),
	);

	return array(
		'fields'       => $fields,
		'submitButton' => array(
			'uniqElKey'      => 'el_pbvn_q_submit',
			'element'        => 'button',
			'attributes'     => array(
				'type'  => 'submit',
				'class' => 'pbvn-btn pbvn-btn-primary',
			),
			'settings'       => array(
				'align'            => 'left',
				'button_style'     => 'default',
				'container_class'  => '',
				'help_message'     => '',
				'background_color' => '#006bcc',
				'button_size'      => 'md',
				'color'            => '#ffffff',
				'button_ui'        => array(
					'type'    => 'default',
					'text'    => 'Gửi yêu cầu tư vấn / báo giá',
					'img_url' => '',
				),
			),
			'editor_options' => array(
				'title' => 'Submit Button',
			),
		),
	);
}

/**
 * Tự động tạo Form 1 (Tư vấn & Báo giá) trong Fluent Forms nếu chưa có (chạy 1 lần, không tạo trùng).
 *
 * @param bool $force_sync Có đồng bộ lại schema biểu mẫu đã tồn tại hay không (chỉ bật khi nâng cấp phiên bản setup).
 * @return int ID form (0 nếu không thể tạo hoặc plugin chưa active).
 */
function posbank_vn_ff_maybe_create_quote_form( $force_sync = false ) {
	if ( ! posbank_vn_ff_is_active() ) {
		return 0;
	}

	$saved_id = (int) get_option( 'pbvn_ff_quote_form_id', 0 );
	if ( $saved_id > 0 && posbank_vn_ff_form_exists( $saved_id ) ) {
		if ( $force_sync ) {
			try {
				wpFluent()->table( 'fluentform_forms' )
					->where( 'id', $saved_id )
					->update(
						array(
							'form_fields' => wp_json_encode( posbank_vn_ff_build_quote_form_schema() ),
							'updated_at'  => current_time( 'mysql' ),
						)
					);
			} catch ( \Exception $e ) {
				// Bỏ qua nếu không thể cập nhật schema.
			}
		}
		return $saved_id;
	}

	$c      = posbank_vn_contact_info();
	$now    = current_time( 'mysql' );
	$schema = posbank_vn_ff_build_quote_form_schema();

	try {
		$form_id = (int) wpFluent()->table( 'fluentform_forms' )->insertGetId(
			array(
				'title'       => 'POSBANK VN – Tư vấn & Báo giá',
				'status'      => 'published',
				'form_fields' => wp_json_encode( $schema ),
				'has_payment' => 0,
				'type'        => 'form',
				'created_by'  => get_current_user_id() ? get_current_user_id() : 1,
				'created_at'  => $now,
				'updated_at'  => $now,
			)
		);

		if ( $form_id <= 0 ) {
			return 0;
		}

		$form_settings = array(
			'confirmation' => array(
				'redirectTo'           => 'samePage',
				'messageToShow'        => '<p><strong>Cảm ơn quý khách!</strong> Yêu cầu tư vấn / báo giá đã được gửi tới đội ngũ kinh doanh Multimex Việt Nam. Chúng tôi sẽ phản hồi trong vòng 24 giờ làm việc.</p>',
				'customPage'           => null,
				'samePageFormBehavior' => 'hide_form',
				'customUrl'            => null,
			),
			'restrictions' => array(
				'limitNumberOfEntries' => array(
					'enabled'         => false,
					'numberOfEntries' => null,
					'period'          => 'total',
					'limitReachedMsg' => 'Đã đạt giới hạn số lượng gửi biểu mẫu.',
				),
				'scheduleForm'         => array(
					'enabled'      => false,
					'start'        => null,
					'end'          => null,
					'selectedDays' => null,
					'pendingMsg'   => 'Biểu mẫu chưa mở.',
					'expiredMsg'   => 'Biểu mẫu đã đóng.',
				),
				'requireLogin'         => array(
					'enabled'         => false,
					'requireLoginMsg' => 'Vui lòng đăng nhập để gửi yêu cầu.',
				),
				'denyEmptySubmission'  => array(
					'enabled' => true,
					'message' => 'Vui lòng điền đầy đủ thông tin trước khi gửi.',
				),
			),
			'layout'       => array(
				'labelPlacement'        => 'top',
				'helpMessagePlacement'  => 'with_label',
				'errorMessagePlacement' => 'inline',
				'asteriskPlacement'     => 'asterisk-right',
			),
		);

		wpFluent()->table( 'fluentform_form_meta' )->insert(
			array(
				'form_id'  => $form_id,
				'meta_key' => 'formSettings',
				'value'    => wp_json_encode( $form_settings ),
			)
		);

		wpFluent()->table( 'fluentform_form_meta' )->insert(
			array(
				'form_id'  => $form_id,
				'meta_key' => 'template_name',
				'value'    => 'pbvn_quote_form',
			)
		);

		// Notification 1: Thông báo nội bộ cho đội Sale Multimex.
		$admin_notification = array(
			'name'         => 'Thông báo nội bộ (Đội Sale Multimex)',
			'sendTo'       => array(
				'type'    => 'email',
				'email'   => $c['email'],
				'field'   => null,
				'routing' => array(),
			),
			'fromName'     => 'POSBANK Việt Nam',
			'fromEmail'    => '',
			'replyTo'      => '{inputs.email}',
			'bcc'          => '',
			'subject'      => '[POSBANK VN] Yêu cầu tư vấn / báo giá từ {inputs.full_name}',
			'message'      => '<p>Website POSBANK Việt Nam vừa nhận được yêu cầu tư vấn / báo giá mới:</p><p>{all_data}</p><p>Nguồn: {embed_post.permalink}</p>',
			'conditionals' => array(
				'status'     => false,
				'type'       => 'all',
				'conditions' => array(),
			),
			'enabled'      => true,
			'asPlainText'  => 'no',
		);

		// Notification 2: Email xác nhận tự động (Auto-reply) cho khách hàng.
		$customer_autoreply = array(
			'name'         => 'Xác nhận tự động gửi khách hàng',
			'sendTo'       => array(
				'type'    => 'field',
				'email'   => '',
				'field'   => 'email',
				'routing' => array(),
			),
			'fromName'     => 'POSBANK Việt Nam – Multimex',
			'fromEmail'    => '',
			'replyTo'      => $c['email'],
			'bcc'          => '',
			'subject'      => '[POSBANK Việt Nam] Xác nhận tiếp nhận yêu cầu tư vấn / báo giá',
			'message'      => '<p>Chào <strong>{inputs.full_name}</strong>,</p><p>Cảm ơn quý khách đã liên hệ <strong>POSBANK Việt Nam (Multimex Việt Nam)</strong>. Chúng tôi đã tiếp nhận yêu cầu tư vấn / báo giá của quý khách và sẽ phản hồi trong vòng 24 giờ làm việc.</p><p><strong>Thông tin đã gửi:</strong></p><p>{all_data}</p><p>Nếu cần hỗ trợ gấp, vui lòng gọi Hotline: <strong>' . esc_html( $c['hotline'] ) . '</strong> hoặc email <a href="mailto:' . esc_attr( $c['email'] ) . '">' . esc_html( $c['email'] ) . '</a>.</p><p>Trân trọng,<br/>Multimex Việt Nam</p>',
			'conditionals' => array(
				'status'     => false,
				'type'       => 'all',
				'conditions' => array(),
			),
			'enabled'      => true,
			'asPlainText'  => 'no',
		);

		wpFluent()->table( 'fluentform_form_meta' )->insert(
			array(
				'form_id'  => $form_id,
				'meta_key' => 'notifications',
				'value'    => wp_json_encode( $admin_notification ),
			)
		);
		wpFluent()->table( 'fluentform_form_meta' )->insert(
			array(
				'form_id'  => $form_id,
				'meta_key' => 'notifications',
				'value'    => wp_json_encode( $customer_autoreply ),
			)
		);

		update_option( 'pbvn_ff_quote_form_id', $form_id, true );
		return $form_id;
	} catch ( \Exception $e ) {
		return 0;
	}
}

/**
 * Lấy ID Fluent Form đang dùng cho trang Báo giá (0 = fallback PHP form).
 *
 * @return int
 */
function posbank_vn_get_active_quote_form_id() {
	if ( ! posbank_vn_ff_is_active() ) {
		return 0;
	}
	$configured = (int) posbank_vn_get_setting( 'ff_quote_form_id', 0 );
	if ( $configured > 0 && posbank_vn_ff_form_exists( $configured ) ) {
		return $configured;
	}
	return posbank_vn_ff_maybe_create_quote_form();
}

/**
 * Lấy ID Fluent Form đang dùng cho trang Kỹ thuật (mặc định 0 = Form PHP có upload <= 5MB).
 *
 * @return int
 */
function posbank_vn_get_active_tech_form_id() {
	if ( ! posbank_vn_ff_is_active() ) {
		return 0;
	}
	$configured = (int) posbank_vn_get_setting( 'ff_tech_form_id', 0 );
	if ( $configured > 0 && posbank_vn_ff_form_exists( $configured ) ) {
		return $configured;
	}
	return 0;
}
