<?php
/**
 * POSBANK Việt Nam – Trang cấu hình tập trung (WordPress Settings API).
 *
 * Menu cấp 1: POSBANK VN (slug: posbank-vn-settings, quyền: manage_options).
 * Lưu toàn bộ trong 1 option: pbvn_site_settings.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Đăng ký menu cấp 1 trên sidebar WP Admin (chỉ Administrator).
 */
function posbank_vn_add_settings_menu() {
	add_menu_page(
		'Cấu hình POSBANK Việt Nam',
		'POSBANK VN',
		'manage_options',
		'posbank-vn-settings',
		'posbank_vn_render_settings_page',
		'dashicons-admin-generic',
		26
	);
}
add_action( 'admin_menu', 'posbank_vn_add_settings_menu' );

/**
 * Đăng ký setting pbvn_site_settings qua WordPress Settings API.
 */
function posbank_vn_register_site_settings() {
	register_setting(
		'pbvn_site_settings_group',
		'pbvn_site_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'posbank_vn_sanitize_site_settings',
			'default'           => posbank_vn_default_settings(),
		)
	);
}
add_action( 'admin_init', 'posbank_vn_register_site_settings' );

/**
 * Chỉ nạp wp_enqueue_media(), JS chọn ảnh và CSS trên đúng trang POSBANK VN Settings.
 *
 * @param string $hook_suffix Hook màn hình Admin hiện tại.
 */
function posbank_vn_enqueue_settings_assets( $hook_suffix ) {
	if ( 'toplevel_page_posbank-vn-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'pbvn-admin-settings',
		posbank_vn_asset( 'js/admin-settings.js' ),
		array( 'jquery' ),
		POSBANK_VN_VERSION,
		true
	);

	wp_register_style( 'pbvn-admin-settings', false, array(), POSBANK_VN_VERSION );
	wp_enqueue_style( 'pbvn-admin-settings' );
	wp_add_inline_style(
		'pbvn-admin-settings',
		'
		.pbvn-settings-wrap { max-width: 1080px; }
		.pbvn-settings-card { background: #fff; border: 1px solid #c3c4c7; border-radius: 4px; padding: 18px 22px; margin: 18px 0; }
		.pbvn-settings-card h2 { margin: 0 0 12px; padding-bottom: 10px; border-bottom: 1px solid #dcdcde; font-size: 16px; }
		.pbvn-settings-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
		.pbvn-settings-slide { background: #f6f7f7; border: 1px solid #dcdcde; border-radius: 4px; padding: 14px 16px; margin-bottom: 14px; }
		.pbvn-settings-slide-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; font-weight: 600; }
		.pbvn-field-row { margin-bottom: 12px; }
		.pbvn-field-row label { display: block; font-weight: 600; margin-bottom: 4px; }
		.pbvn-field-row input[type=text], .pbvn-field-row input[type=url], .pbvn-field-row input[type=email], .pbvn-field-row textarea { width: 100%; }
		.pbvn-media-field { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
		.pbvn-media-field input[type=url] { flex: 1 1 240px; }
		.pbvn-media-preview { display: block; max-width: 180px; max-height: 90px; margin-top: 8px; border: 1px solid #dcdcde; border-radius: 3px; background: #fff; padding: 2px; object-fit: cover; }
		@media (max-width: 782px) { .pbvn-settings-grid-2 { grid-template-columns: 1fr; } }
		'
	);
}
add_action( 'admin_enqueue_scripts', 'posbank_vn_enqueue_settings_assets' );

/**
 * Làm sạch URL bản đồ Google Maps (chỉ lưu URL http/https, trích src nếu dán iframe).
 *
 * @param string $raw Giá trị người dùng dán.
 * @return string
 */
function posbank_vn_sanitize_map_value( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return '';
	}
	if ( false !== stripos( $raw, '<iframe' ) ) {
		if ( preg_match( '/src=["\']([^"\']+)["\']/i', $raw, $matches ) ) {
			$raw = html_entity_decode( $matches[1], ENT_QUOTES, 'UTF-8' );
		} else {
			return '';
		}
	}
	return esc_url_raw( $raw, array( 'http', 'https' ) );
}

/**
 * Làm sạch mã xác minh Google Search Console (chỉ lưu token, trích content nếu dán thẻ meta).
 *
 * @param string $raw Giá trị người dùng dán.
 * @return string
 */
function posbank_vn_sanitize_gsc_value( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return '';
	}
	if ( false !== stripos( $raw, '<meta' ) ) {
		if ( preg_match( '/content=["\']([^"\']+)["\']/i', $raw, $matches ) ) {
			$raw = $matches[1];
		} else {
			return '';
		}
	}
	return preg_replace( '/[^A-Za-z0-9_\-.]/', '', $raw );
}

/**
 * Sanitize toàn bộ dữ liệu form Settings theo từng tab (không ghi đè dữ liệu tab kia).
 *
 * @param mixed $input Dữ liệu POST từ Settings API.
 * @return array
 */
function posbank_vn_sanitize_site_settings( $input ) {
	$existing = posbank_vn_get_settings();
	if ( ! is_array( $input ) ) {
		return $existing;
	}

	$tab    = isset( $input['_active_tab'] ) ? sanitize_key( $input['_active_tab'] ) : 'all';
	$output = $existing;

	// Tab 1: Thông tin Multimex & Liên hệ.
	if ( 'contact' === $tab || 'all' === $tab ) {
		$text_keys = array( 'company_name', 'short_name', 'tax_code', 'address_hn', 'address_dn', 'address_hcm', 'phone_hn', 'phone_hcm', 'hotline' );
		foreach ( $text_keys as $k ) {
			if ( array_key_exists( $k, $input ) ) {
				$output[ $k ] = sanitize_text_field( (string) $input[ $k ] );
			}
		}

		$map_keys = array( 'map_hn', 'map_dn', 'map_hcm' );
		foreach ( $map_keys as $k ) {
			if ( array_key_exists( $k, $input ) ) {
				$output[ $k ] = posbank_vn_sanitize_map_value( (string) $input[ $k ] );
			}
		}

		if ( array_key_exists( 'email_sales', $input ) ) {
			$output['email_sales'] = sanitize_email( (string) $input['email_sales'] );
		}
		if ( array_key_exists( 'email_support', $input ) ) {
			$output['email_support'] = sanitize_email( (string) $input['email_support'] );
		}

		$url_keys = array( 'website', 'facebook_url', 'zalo_url' );
		foreach ( $url_keys as $k ) {
			if ( array_key_exists( $k, $input ) ) {
				$output[ $k ] = esc_url_raw( trim( (string) $input[ $k ] ), array( 'http', 'https' ) );
			}
		}

		if ( array_key_exists( 'ff_quote_form_id', $input ) ) {
			$output['ff_quote_form_id'] = absint( $input['ff_quote_form_id'] );
		}
		if ( array_key_exists( 'ff_tech_form_id', $input ) ) {
			$output['ff_tech_form_id'] = absint( $input['ff_tech_form_id'] );
		}
	}

	// Tab 2: Trang chủ & Marketing.
	if ( 'marketing' === $tab || 'all' === $tab ) {
		$slides = array();
		for ( $i = 0; $i < 5; $i++ ) {
			$row          = ( isset( $input['hero_slides'][ $i ] ) && is_array( $input['hero_slides'][ $i ] ) ) ? $input['hero_slides'][ $i ] : array();
			$slides[ $i ] = array(
				'enabled'       => ! empty( $row['enabled'] ) ? 1 : 0,
				'desktop_image' => isset( $row['desktop_image'] ) ? esc_url_raw( trim( (string) $row['desktop_image'] ), array( 'http', 'https' ) ) : '',
				'mobile_image'  => isset( $row['mobile_image'] ) ? esc_url_raw( trim( (string) $row['mobile_image'] ), array( 'http', 'https' ) ) : '',
				'title'         => isset( $row['title'] ) ? sanitize_text_field( (string) $row['title'] ) : '',
				'subtitle'      => isset( $row['subtitle'] ) ? sanitize_textarea_field( (string) $row['subtitle'] ) : '',
				'cta_text'      => isset( $row['cta_text'] ) ? sanitize_text_field( (string) $row['cta_text'] ) : '',
				'cta_url'       => isset( $row['cta_url'] ) ? esc_url_raw( trim( (string) $row['cta_url'] ), array( 'http', 'https' ) ) : '',
			);
		}
		$output['hero_slides'] = $slides;

		$stats = array();
		for ( $i = 0; $i < 4; $i++ ) {
			$row         = ( isset( $input['stats'][ $i ] ) && is_array( $input['stats'][ $i ] ) ) ? $input['stats'][ $i ] : array();
			$stats[ $i ] = array(
				'number' => isset( $row['number'] ) ? sanitize_text_field( (string) $row['number'] ) : '',
				'label'  => isset( $row['label'] ) ? sanitize_text_field( (string) $row['label'] ) : '',
			);
		}
		$output['stats'] = $stats;

		$output['popup_enabled'] = ! empty( $input['popup_enabled'] ) ? 1 : 0;
		$output['popup_image']   = isset( $input['popup_image'] ) ? esc_url_raw( trim( (string) $input['popup_image'] ), array( 'http', 'https' ) ) : '';
		$output['popup_title']   = isset( $input['popup_title'] ) ? sanitize_text_field( (string) $input['popup_title'] ) : '';
		$output['popup_url']     = isset( $input['popup_url'] ) ? esc_url_raw( trim( (string) $input['popup_url'] ), array( 'http', 'https' ) ) : '';

		if ( array_key_exists( 'ga4_id', $input ) ) {
			$ga4_raw = strtoupper( trim( (string) $input['ga4_id'] ) );
			if ( '' === $ga4_raw ) {
				$output['ga4_id'] = '';
			} elseif ( preg_match( '/^G-[A-Z0-9]{4,20}$/', $ga4_raw ) ) {
				$output['ga4_id'] = $ga4_raw;
			} else {
				add_settings_error(
					'pbvn_site_settings',
					'pbvn_invalid_ga4',
					'Mã GA4 Measurement ID không hợp lệ (định dạng đúng: G-XXXXXXXXXX). Giá trị cũ được giữ nguyên.',
					'error'
				);
			}
		}

		if ( array_key_exists( 'gsc_verification', $input ) ) {
			$output['gsc_verification'] = posbank_vn_sanitize_gsc_value( (string) $input['gsc_verification'] );
		}
	}

	return $output;
}

/**
 * In ô chọn ảnh bằng WordPress Media Uploader.
 *
 * @param string $id    HTML id của input.
 * @param string $name  HTML name của input.
 * @param string $value URL ảnh hiện tại.
 * @param string $label Nhãn trường.
 */
function posbank_vn_render_media_input( $id, $name, $value, $label ) {
	$preview_id = $id . '_preview';
	$has_img    = ! empty( $value );
	?>
	<div class="pbvn-field-row">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<div class="pbvn-media-field">
			<input type="url" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" placeholder="https://..." />
			<button type="button" class="button pbvn-media-pick" data-target="#<?php echo esc_attr( $id ); ?>" data-preview="#<?php echo esc_attr( $preview_id ); ?>">Chọn ảnh</button>
			<button type="button" class="button pbvn-media-clear" data-target="#<?php echo esc_attr( $id ); ?>" data-preview="#<?php echo esc_attr( $preview_id ); ?>" <?php echo $has_img ? '' : 'style="display:none;"'; ?>>Xoá ảnh</button>
		</div>
		<img id="<?php echo esc_attr( $preview_id ); ?>" class="pbvn-media-preview" src="<?php echo $has_img ? esc_url( $value ) : ''; ?>" alt="" <?php echo $has_img ? '' : 'style="display:none;"'; ?> />
	</div>
	<?php
}

/**
 * Render giao diện trang Cấu hình POSBANK Việt Nam (2 tab).
 */
function posbank_vn_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$active_tab = ( isset( $_GET['tab'] ) && 'marketing' === sanitize_key( wp_unslash( $_GET['tab'] ) ) ) ? 'marketing' : 'contact'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$s          = posbank_vn_get_settings();
	$tab1_url   = admin_url( 'admin.php?page=posbank-vn-settings&tab=contact' );
	$tab2_url   = admin_url( 'admin.php?page=posbank-vn-settings&tab=marketing' );
	?>
	<div class="wrap pbvn-settings-wrap">
		<h1>Cấu hình POSBANK Việt Nam</h1>
		<p class="description">Quản lý thông tin liên hệ Multimex, 3 chi nhánh, Hero Banner, số liệu thương hiệu, Popup sự kiện và mã theo dõi Marketing. Dữ liệu lưu tập trung trong option <code>pbvn_site_settings</code>.</p>

		<?php settings_errors( 'pbvn_site_settings' ); ?>

		<h2 class="nav-tab-wrapper">
			<a href="<?php echo esc_url( $tab1_url ); ?>" class="nav-tab <?php echo 'contact' === $active_tab ? 'nav-tab-active' : ''; ?>">Thông tin Multimex &amp; Liên hệ</a>
			<a href="<?php echo esc_url( $tab2_url ); ?>" class="nav-tab <?php echo 'marketing' === $active_tab ? 'nav-tab-active' : ''; ?>">Trang chủ &amp; Marketing</a>
		</h2>

		<form method="post" action="options.php">
			<?php settings_fields( 'pbvn_site_settings_group' ); ?>
			<input type="hidden" name="pbvn_site_settings[_active_tab]" value="<?php echo esc_attr( $active_tab ); ?>" />

			<?php if ( 'contact' === $active_tab ) : ?>
				<div class="pbvn-settings-card">
					<h2>Thông tin pháp nhân Multimex Việt Nam</h2>
					<div class="pbvn-settings-grid-2">
						<div class="pbvn-field-row">
							<label for="pbvn_company_name">Tên pháp nhân công ty</label>
							<input type="text" id="pbvn_company_name" name="pbvn_site_settings[company_name]" value="<?php echo esc_attr( $s['company_name'] ); ?>" />
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_short_name">Tên gọi ngắn</label>
							<input type="text" id="pbvn_short_name" name="pbvn_site_settings[short_name]" value="<?php echo esc_attr( $s['short_name'] ); ?>" />
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_tax_code">Mã số thuế (MST)</label>
							<input type="text" id="pbvn_tax_code" name="pbvn_site_settings[tax_code]" value="<?php echo esc_attr( $s['tax_code'] ); ?>" />
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_website">Website công ty</label>
							<input type="url" id="pbvn_website" name="pbvn_site_settings[website]" value="<?php echo esc_attr( $s['website'] ); ?>" placeholder="https://multimex.com.vn/" />
						</div>
					</div>
				</div>

				<div class="pbvn-settings-card">
					<h2>Hotline, Email &amp; Kênh mạng xã hội</h2>
					<div class="pbvn-settings-grid-2">
						<div class="pbvn-field-row">
							<label for="pbvn_hotline">Hotline di động</label>
							<input type="text" id="pbvn_hotline" name="pbvn_site_settings[hotline]" value="<?php echo esc_attr( $s['hotline'] ); ?>" placeholder="094 145 8866" />
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_phone_hn">Điện thoại bàn Hà Nội</label>
							<input type="text" id="pbvn_phone_hn" name="pbvn_site_settings[phone_hn]" value="<?php echo esc_attr( $s['phone_hn'] ); ?>" placeholder="0243.9949.888" />
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_phone_hcm">Điện thoại bàn TP. Hồ Chí Minh</label>
							<input type="text" id="pbvn_phone_hcm" name="pbvn_site_settings[phone_hcm]" value="<?php echo esc_attr( $s['phone_hcm'] ); ?>" placeholder="0283.8826.668" />
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_email_sales">Email Kinh doanh / Sale</label>
							<input type="email" id="pbvn_email_sales" name="pbvn_site_settings[email_sales]" value="<?php echo esc_attr( $s['email_sales'] ); ?>" placeholder="sale@multimex.com.vn" />
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_email_support">Email Hỗ trợ kỹ thuật</label>
							<input type="email" id="pbvn_email_support" name="pbvn_site_settings[email_support]" value="<?php echo esc_attr( $s['email_support'] ); ?>" placeholder="support@multimex.com.vn" />
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_facebook_url">Link Facebook Fanpage</label>
							<input type="url" id="pbvn_facebook_url" name="pbvn_site_settings[facebook_url]" value="<?php echo esc_attr( $s['facebook_url'] ); ?>" placeholder="https://www.facebook.com/masomavachmultimexvn/" />
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_zalo_url">Link Zalo OA / Zalo tư vấn</label>
							<input type="url" id="pbvn_zalo_url" name="pbvn_site_settings[zalo_url]" value="<?php echo esc_attr( $s['zalo_url'] ); ?>" placeholder="https://zalo.me/..." />
						</div>
					</div>
				</div>

				<div class="pbvn-settings-card">
					<h2>Địa chỉ 3 chi nhánh &amp; Google Maps</h2>
					<p class="description" style="margin-bottom:14px;">Bạn có thể dán URL Google Maps Embed hoặc nguyên đoạn mã <code>&lt;iframe ...&gt;</code> — hệ thống sẽ tự trích xuất và chỉ lưu URL an toàn.</p>
					<?php
					$branches = array(
						'hn'  => 'Chi nhánh Hà Nội (Trụ sở chính)',
						'dn'  => 'Chi nhánh Đà Nẵng',
						'hcm' => 'Chi nhánh TP. Hồ Chí Minh',
					);
					foreach ( $branches as $code => $branch_label ) :
						?>
						<div class="pbvn-settings-slide">
							<div class="pbvn-settings-slide-head"><span><?php echo esc_html( $branch_label ); ?></span></div>
							<div class="pbvn-field-row">
								<label for="pbvn_address_<?php echo esc_attr( $code ); ?>">Địa chỉ</label>
								<input type="text" id="pbvn_address_<?php echo esc_attr( $code ); ?>" name="pbvn_site_settings[address_<?php echo esc_attr( $code ); ?>]" value="<?php echo esc_attr( $s[ 'address_' . $code ] ); ?>" />
							</div>
							<div class="pbvn-field-row">
								<label for="pbvn_map_<?php echo esc_attr( $code ); ?>">URL / iframe Google Maps</label>
								<input type="text" id="pbvn_map_<?php echo esc_attr( $code ); ?>" name="pbvn_site_settings[map_<?php echo esc_attr( $code ); ?>]" value="<?php echo esc_attr( $s[ 'map_' . $code ] ); ?>" placeholder="https://www.google.com/maps/embed?pb=..." />
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="pbvn-settings-card">
					<h2>Cấu hình Form (Fluent Forms &amp; FluentSMTP)</h2>
					<p class="description" style="margin-bottom:14px;">Để <code>0</code> nếu muốn hệ thống tự dùng form đã khởi tạo sẵn / form PHP chuẩn. Vui lòng cấu hình <strong>Settings → FluentSMTP</strong> để toàn bộ email gửi về Sale (<code><?php echo esc_html( $s['email_sales'] ); ?></code>) và Kỹ thuật (<code><?php echo esc_html( $s['email_support'] ? $s['email_support'] : $s['email_sales'] ); ?></code>) ổn định.</p>
					<?php $pbvn_ff_forms = function_exists( 'posbank_vn_get_fluent_forms_list' ) ? posbank_vn_get_fluent_forms_list() : array(); ?>
					<div class="pbvn-settings-grid-2">
						<div class="pbvn-field-row">
							<label for="pbvn_ff_quote_form_id">ID Fluent Form Báo giá (<code>/lien-he-bao-gia/</code>)</label>
							<?php if ( ! empty( $pbvn_ff_forms ) ) : ?>
								<select id="pbvn_ff_quote_form_id" name="pbvn_site_settings[ff_quote_form_id]" style="width:100%;">
									<option value="0">Tự động dùng form POSBANK VN mặc định (0)</option>
									<?php foreach ( $pbvn_ff_forms as $fid => $ftitle ) : ?>
										<option value="<?php echo (int) $fid; ?>" <?php selected( (int) $s['ff_quote_form_id'], (int) $fid ); ?>><?php echo esc_html( '#' . $fid . ' – ' . $ftitle ); ?></option>
									<?php endforeach; ?>
								</select>
							<?php else : ?>
								<input type="number" min="0" step="1" id="pbvn_ff_quote_form_id" name="pbvn_site_settings[ff_quote_form_id]" value="<?php echo (int) $s['ff_quote_form_id']; ?>" />
							<?php endif; ?>
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_ff_tech_form_id">ID Fluent Form Kỹ thuật (<code>/lien-he-ky-thuat/</code>)</label>
							<?php if ( ! empty( $pbvn_ff_forms ) ) : ?>
								<select id="pbvn_ff_tech_form_id" name="pbvn_site_settings[ff_tech_form_id]" style="width:100%;">
									<option value="0">Dùng Form PHP Kỹ thuật (có upload file ≤ 5MB)</option>
									<?php foreach ( $pbvn_ff_forms as $fid => $ftitle ) : ?>
										<option value="<?php echo (int) $fid; ?>" <?php selected( (int) $s['ff_tech_form_id'], (int) $fid ); ?>><?php echo esc_html( '#' . $fid . ' – ' . $ftitle ); ?></option>
									<?php endforeach; ?>
								</select>
							<?php else : ?>
								<input type="number" min="0" step="1" id="pbvn_ff_tech_form_id" name="pbvn_site_settings[ff_tech_form_id]" value="<?php echo (int) $s['ff_tech_form_id']; ?>" />
							<?php endif; ?>
							<p class="description">Fluent Forms bản Free giới hạn Upload file, nên mặc định khuyến nghị giữ <code>0</code> để dùng Form PHP bảo mật có đính kèm file và mã tiếp nhận.</p>
						</div>
					</div>
				</div>

			<?php else : ?>
				<div class="pbvn-settings-card">
					<h2>Hero Banner Slider (tối đa 5 slide)</h2>
					<p class="description" style="margin-bottom:14px;">Để trống ô ảnh nếu muốn giữ hình/video mặc định trên giao diện. Các slide bật sẽ được nối ra trang chủ ở TASK-04.</p>
					<?php for ( $i = 0; $i < 5; $i++ ) : ?>
						<?php $slide = $s['hero_slides'][ $i ]; ?>
						<div class="pbvn-settings-slide">
							<div class="pbvn-settings-slide-head">
								<span>Slide <?php echo (int) ( $i + 1 ); ?></span>
								<label style="font-weight:400;">
									<input type="checkbox" name="pbvn_site_settings[hero_slides][<?php echo (int) $i; ?>][enabled]" value="1" <?php checked( ! empty( $slide['enabled'] ) ); ?> />
									Bật slide này
								</label>
							</div>
							<div class="pbvn-settings-grid-2">
								<?php
								posbank_vn_render_media_input(
									'pbvn_slide_' . $i . '_desktop',
									'pbvn_site_settings[hero_slides][' . $i . '][desktop_image]',
									$slide['desktop_image'],
									'Ảnh Desktop'
								);
								posbank_vn_render_media_input(
									'pbvn_slide_' . $i . '_mobile',
									'pbvn_site_settings[hero_slides][' . $i . '][mobile_image]',
									$slide['mobile_image'],
									'Ảnh Mobile'
								);
								?>
								<div class="pbvn-field-row">
									<label for="pbvn_slide_<?php echo (int) $i; ?>_title">Tiêu đề</label>
									<input type="text" id="pbvn_slide_<?php echo (int) $i; ?>_title" name="pbvn_site_settings[hero_slides][<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( $slide['title'] ); ?>" placeholder="VD: POSBANK" />
								</div>
								<div class="pbvn-field-row">
									<label for="pbvn_slide_<?php echo (int) $i; ?>_subtitle">Mô tả ngắn</label>
									<input type="text" id="pbvn_slide_<?php echo (int) $i; ?>_subtitle" name="pbvn_site_settings[hero_slides][<?php echo (int) $i; ?>][subtitle]" value="<?php echo esc_attr( $slide['subtitle'] ); ?>" placeholder="VD: Công ty sản xuất POS & Kiosk toàn cầu" />
								</div>
								<div class="pbvn-field-row">
									<label for="pbvn_slide_<?php echo (int) $i; ?>_cta_text">Chữ nút CTA</label>
									<input type="text" id="pbvn_slide_<?php echo (int) $i; ?>_cta_text" name="pbvn_site_settings[hero_slides][<?php echo (int) $i; ?>][cta_text]" value="<?php echo esc_attr( $slide['cta_text'] ); ?>" placeholder="VD: Xem thêm +" />
								</div>
								<div class="pbvn-field-row">
									<label for="pbvn_slide_<?php echo (int) $i; ?>_cta_url">Đường dẫn CTA</label>
									<input type="url" id="pbvn_slide_<?php echo (int) $i; ?>_cta_url" name="pbvn_site_settings[hero_slides][<?php echo (int) $i; ?>][cta_url]" value="<?php echo esc_attr( $slide['cta_url'] ); ?>" placeholder="<?php echo esc_attr( home_url( '/san-pham/' ) ); ?>" />
								</div>
							</div>
						</div>
					<?php endfor; ?>
				</div>

				<div class="pbvn-settings-card">
					<h2>4 ô Số liệu thương hiệu (Stats Counter)</h2>
					<div class="pbvn-settings-grid-2">
						<?php for ( $i = 0; $i < 4; $i++ ) : ?>
							<?php $stat = $s['stats'][ $i ]; ?>
							<div class="pbvn-settings-slide" style="margin-bottom:0;">
								<div class="pbvn-settings-slide-head"><span>Ô số liệu <?php echo (int) ( $i + 1 ); ?></span></div>
								<div class="pbvn-field-row">
									<label for="pbvn_stat_<?php echo (int) $i; ?>_number">Số liệu</label>
									<input type="text" id="pbvn_stat_<?php echo (int) $i; ?>_number" name="pbvn_site_settings[stats][<?php echo (int) $i; ?>][number]" value="<?php echo esc_attr( $stat['number'] ); ?>" placeholder="VD: 283K+" />
								</div>
								<div class="pbvn-field-row">
									<label for="pbvn_stat_<?php echo (int) $i; ?>_label">Nhãn mô tả</label>
									<input type="text" id="pbvn_stat_<?php echo (int) $i; ?>_label" name="pbvn_site_settings[stats][<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( $stat['label'] ); ?>" placeholder="VD: Sản lượng sản xuất hằng năm" />
								</div>
							</div>
						<?php endfor; ?>
					</div>
				</div>

				<div class="pbvn-settings-card">
					<h2>Popup thông báo sự kiện</h2>
					<div class="pbvn-field-row">
						<label>
							<input type="checkbox" name="pbvn_site_settings[popup_enabled]" value="1" <?php checked( ! empty( $s['popup_enabled'] ) ); ?> />
							Bật Popup thông báo trên trang chủ
						</label>
					</div>
					<?php
					posbank_vn_render_media_input(
						'pbvn_popup_image',
						'pbvn_site_settings[popup_image]',
						$s['popup_image'],
						'Ảnh Popup'
					);
					?>
					<div class="pbvn-settings-grid-2">
						<div class="pbvn-field-row">
							<label for="pbvn_popup_title">Tiêu đề / Alt ảnh</label>
							<input type="text" id="pbvn_popup_title" name="pbvn_site_settings[popup_title]" value="<?php echo esc_attr( $s['popup_title'] ); ?>" placeholder="VD: Sự kiện ra mắt dòng FORGED mới" />
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_popup_url">Link khi bấm vào ảnh</label>
							<input type="url" id="pbvn_popup_url" name="pbvn_site_settings[popup_url]" value="<?php echo esc_attr( $s['popup_url'] ); ?>" placeholder="https://..." />
						</div>
					</div>
				</div>

				<div class="pbvn-settings-card">
					<h2>Mã theo dõi Marketing</h2>
					<div class="pbvn-settings-grid-2">
						<div class="pbvn-field-row">
							<label for="pbvn_ga4_id">Google Analytics 4 Measurement ID</label>
							<input type="text" id="pbvn_ga4_id" name="pbvn_site_settings[ga4_id]" value="<?php echo esc_attr( $s['ga4_id'] ); ?>" placeholder="G-XXXXXXXXXX" />
							<p class="description">Chỉ nhập mã ID dạng <code>G-XXXXXXXXXX</code>, không dán thẻ <code>&lt;script&gt;</code>.</p>
						</div>
						<div class="pbvn-field-row">
							<label for="pbvn_gsc_verification">Google Search Console verification token</label>
							<input type="text" id="pbvn_gsc_verification" name="pbvn_site_settings[gsc_verification]" value="<?php echo esc_attr( $s['gsc_verification'] ); ?>" placeholder="Chuỗi content từ thẻ meta xác minh" />
							<p class="description">Nếu dán cả thẻ <code>&lt;meta name="google-site-verification" ...&gt;</code>, hệ thống sẽ tự trích phần token.</p>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<?php submit_button( 'Lưu cấu hình' ); ?>
		</form>
	</div>
	<?php
}
