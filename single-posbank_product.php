<?php
/**
 * Chi tiết sản phẩm POSBANK (chuẩn 1:1 posbank.com).
 *
 * - Với model đã cấu hình Landing Page chuẩn hãng (`posbank_vn_get_official_landing_data()`),
 *   hiển thị nguyên bản bố cục full-width 1:1 của posbank.com (.pos-header + #features + #spec + #download)
 *   với toàn bộ ảnh/icon cục bộ và nội dung Việt hóa 100%.
 * - Với các model còn lại, dùng chung thanh điều hướng .pos-header gọn (không scrollbar ngang)
 *   và bố cục chi tiết sản phẩm đầy đủ tương thích ACF Free & fallback _pbvn_*.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c        = posbank_vn_contact_info();
$pbvn_asset    = posbank_vn_asset();
$pbvn_top_post = get_post( get_the_ID() );
$pbvn_top      = posbank_vn_get_product_data( get_the_ID() );
$pbvn_official = ( $pbvn_top_post && function_exists( 'posbank_vn_get_official_landing_data' ) )
	? posbank_vn_get_official_landing_data( $pbvn_top_post->post_name )
	: null;

$pbvn_body_class = $pbvn_official ? 'pbvn-product-single-page pbvn-hw-official-page' : 'pbvn-product-single-page';
$pbvn_meta_desc  = $pbvn_official
	? wp_strip_all_tags( $pbvn_official['hero']['desc'] )
	: ( ! empty( $pbvn_top['short_desc'] ) ? $pbvn_top['short_desc'] : 'Sản phẩm POSBANK phân phối chính thức tại Việt Nam bởi Multimex.' );

posbank_vn_head(
	array(
		'title'       => get_the_title() . ' – Sản phẩm POSBANK',
		'description' => $pbvn_meta_desc,
		'body_class'  => $pbvn_body_class,
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );

while ( have_posts() ) :
	the_post();
	$post_id = get_the_ID();
	$p       = posbank_vn_get_product_data( $post_id );

	$pbvn_cats      = get_the_terms( $post_id, 'posbank_product_cat' );
	$pbvn_series    = get_the_terms( $post_id, 'posbank_product_series' );
	$pbvn_os        = get_the_terms( $post_id, 'posbank_product_os' );
	$pbvn_badges    = get_the_terms( $post_id, 'posbank_product_badge' );
	$pbvn_prim_term = ( $pbvn_cats && ! is_wp_error( $pbvn_cats ) ) ? $pbvn_cats[0] : null;
	$pbvn_siblings  = function_exists( 'posbank_vn_get_sibling_products' ) ? posbank_vn_get_sibling_products( $post_id, 30 ) : array();

	$pbvn_model_param = ! empty( $p['model'] ) ? $p['model'] : $p['title'];
	$pbvn_quote_url   = posbank_vn_quote_url( $pbvn_model_param );
	$pbvn_downloads   = posbank_vn_get_product_downloads( $post_id );

	// Danh sách model cùng danh mục chia 2 cột gọn cho dropdown .pos-rs-list (loại trừ model hiện tại giống hãng).
	$pbvn_other_siblings = array();
	foreach ( $pbvn_siblings as $sib ) {
		if ( empty( $sib['is_current'] ) ) {
			$pbvn_other_siblings[] = $sib;
		}
	}
	$pbvn_half   = (int) ceil( count( $pbvn_other_siblings ) / 2 );
	$pbvn_col_1  = $pbvn_half > 0 ? array_slice( $pbvn_other_siblings, 0, $pbvn_half ) : array();
	$pbvn_col_2  = $pbvn_half > 0 ? array_slice( $pbvn_other_siblings, $pbvn_half ) : array();

	// =========================================================================
	// NHÁNH 1: LANDING PAGE FULL-WIDTH CHUẨN 1:1 POSBANK.COM (VD: FORGED 1560)
	// =========================================================================
	if ( $pbvn_official ) :
		$o             = $pbvn_official;
		$css_cls       = sanitize_html_class( $o['css_class'] );
		$datasheet_url = ! empty( $p['datasheet'] ) ? $p['datasheet'] : ( ! empty( $o['datasheet_url'] ) ? $o['datasheet_url'] : '' );
		?>
		<div class="container pbvn-hw-container" id="contents">
			<!-- Thanh điều hướng dính chuẩn .pos-header (dropdown 2 cột, không scrollbar ngang) -->
			<section class="pos-header" aria-label="Điều hướng sản phẩm">
				<div class="rela">
					<div class="pos-select-menu">
						<a href="javascript:void(0)" role="button" aria-expanded="false" aria-haspopup="true">
							<img src="<?php echo esc_url( $pbvn_asset . $o['cat_icon'] ); ?>" alt="<?php echo esc_attr( $o['cat_label'] ); ?>"/>
							<strong><?php echo esc_html( $o['cat_label'] ); ?></strong>
							<span><?php echo esc_html( $o['model'] ); ?></span>
							<i class="el-icon-arrow-down" aria-hidden="true"></i>
						</a>
						<?php if ( ! empty( $pbvn_other_siblings ) ) : ?>
							<div class="pos-rs-list">
								<div class="neo">
									<ul>
										<?php foreach ( $pbvn_col_1 as $sib ) : ?>
											<li><a href="<?php echo esc_url( $sib['link'] ); ?>"><?php echo esc_html( $sib['model'] ); ?></a></li>
										<?php endforeach; ?>
									</ul>
									<?php if ( ! empty( $pbvn_col_2 ) ) : ?>
										<ul>
											<?php foreach ( $pbvn_col_2 as $sib ) : ?>
												<li><a href="<?php echo esc_url( $sib['link'] ); ?>"><?php echo esc_html( $sib['model'] ); ?></a></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
								<div class="pbvn-rs-footer">
									<a href="<?php echo esc_url( $pbvn_prim_term ? get_term_link( $pbvn_prim_term ) : home_url( '/san-pham/' ) ); ?>">
										<span>Xem tất cả <?php echo esc_html( $pbvn_prim_term ? $pbvn_prim_term->name : 'Sản phẩm' ); ?></span>
										<i class="el-icon-arrow-right" aria-hidden="true"></i>
									</a>
								</div>
							</div>
						<?php endif; ?>
					</div>

					<div class="pos-tabs-menu">
						<ul>
							<li><a href="#features" class="on" data-id="features">Tính năng</a></li>
							<li><a href="#spec" data-id="spec">Thông số kỹ thuật</a></li>
							<li><a href="#download" data-id="download">Trung tâm tải về</a></li>
							<li class="pbvn-pos-quote-li">
								<a href="<?php echo esc_url( $pbvn_quote_url ); ?>" class="pbvn-pos-quote-btn">Báo giá</a>
							</li>
						</ul>
					</div>
				</div>
			</section>

			<!-- TAB 1: TÍNH NĂNG (FULL-WIDTH LANDING PAGE CHUẨN 1:1 HÃNG) -->
			<section id="features" class="pos-tabarea on">
				<!-- 1. Hero sản phẩm full-width -->
				<?php $pbvn_hero_bg = ! empty( $o['hero']['bg'] ) ? esc_url( $pbvn_asset . $o['hero']['bg'] ) : ''; ?>
				<div class="fea-intro pbvn-hw-hero <?php echo esc_attr( $css_cls ); ?> type01" style="position:relative;<?php echo $pbvn_hero_bg ? '--pbvn-bg:url(\'' . $pbvn_hero_bg . '\');' : ''; ?>">
					<?php if ( '' !== $datasheet_url ) : ?>
						<a class="datasheet" href="<?php echo esc_url( $datasheet_url ); ?>" target="_blank" rel="noopener noreferrer">Datasheet</a>
					<?php endif; ?>
					<div class="cont">
						<h1 class="tit"><?php echo esc_html( $o['hero']['title'] ); ?></h1>
						<div class="desc"><?php echo esc_html( $o['hero']['desc'] ); ?></div>
					</div>
				</div>

				<!-- 2. Khẩu hiệu & điểm nổi bật -->
				<?php if ( ! empty( $o['versatile']['items'] ) ) : ?>
					<div class="fea-versatile">
						<div class="rela">
							<div class="cont">
								<div class="tit"><?php echo esc_html( $o['versatile']['slogan'] ); ?></div>
							</div>
							<ul class="list02">
								<?php foreach ( $o['versatile']['items'] as $v_item ) : ?>
									<li>
										<div class="ico">
											<?php if ( ! empty( $v_item['icon'] ) ) : ?>
												<img src="<?php echo esc_url( $pbvn_asset . $v_item['icon'] ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( $v_item['label'] ) ); ?>" loading="lazy" decoding="async"/>
											<?php endif; ?>
										</div>
										<div class="sdesc"><?php echo wp_kses( $v_item['label'], array( 'br' => array() ) ); ?></div>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endif; ?>

				<!-- 3. Màn hình hiển thị / Hiệu năng (DISPLAY / PERFORMANCE) -->
				<?php if ( ! empty( $o['display'] ) ) : ?>
					<?php $pbvn_disp_bg = ! empty( $o['display']['bg'] ) ? esc_url( $pbvn_asset . $o['display']['bg'] ) : ''; ?>
					<div class="fea-display pbvn-hw-display <?php echo esc_attr( $css_cls ); ?> type02" style="<?php echo $pbvn_disp_bg ? '--pbvn-bg:url(\'' . $pbvn_disp_bg . '\');' : ''; ?>">
						<div class="rela">
							<div class="cont">
								<div class="tit"><?php echo esc_html( $o['display']['title'] ); ?></div>
								<div class="etc">
									<?php if ( ! empty( $o['display']['sub_1'] ) || ! empty( $o['display']['sub_2'] ) ) : ?>
										<?php if ( ! empty( $o['display']['sub_1'] ) ) : ?>
											<div class="etc-item"><strong><?php echo esc_html( $o['display']['sub_1'] ); ?></strong></div>
										<?php endif; ?>
										<?php if ( ! empty( $o['display']['sub_2'] ) ) : ?>
											<div class="etc-item"><strong><?php echo esc_html( $o['display']['sub_2'] ); ?></strong></div>
										<?php endif; ?>
									<?php elseif ( ! empty( $o['display']['headline'] ) ) : ?>
										<div class="etc-item"><strong><?php echo wp_kses( nl2br( esc_html( $o['display']['headline'] ) ), array( 'br' => array() ) ); ?></strong></div>
									<?php endif; ?>
								</div>
							</div>
							<div class="desc"><?php echo esc_html( $o['display']['desc'] ); ?></div>
							<?php if ( ! empty( $o['display']['metrics'] ) ) : ?>
								<ul>
									<?php foreach ( $o['display']['metrics'] as $m ) : ?>
										<li>
											<div class="value"><?php echo esc_html( $m['value'] ); ?></div>
											<div class="key"><?php echo esc_html( $m['key'] ); ?></div>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- 4. Bộ vi xử lý (PROCESSOR) -->
				<?php if ( ! empty( $o['processor'] ) ) : ?>
					<?php $pbvn_cpu_bg = ! empty( $o['processor']['bg'] ) ? esc_url( $pbvn_asset . $o['processor']['bg'] ) : ''; ?>
					<div class="fea-performence pbvn-hw-processor perfor4" style="<?php echo $pbvn_cpu_bg ? '--pbvn-bg:url(\'' . $pbvn_cpu_bg . '\');' : ''; ?>">
						<div class="rela">
							<div class="cont">
								<div class="tit"><?php echo esc_html( $o['processor']['title'] ); ?></div>
								<div class="etc"><?php echo wp_kses( $o['processor']['headline'], array( 'br' => array() ) ); ?></div>
							</div>
							<div class="desc"><?php echo esc_html( $o['processor']['desc'] ); ?></div>
							<?php if ( ! empty( $o['processor']['cpus'] ) ) : ?>
								<ul>
									<?php foreach ( $o['processor']['cpus'] as $cpu ) : ?>
										<li>
											<?php if ( ! empty( $cpu['icon'] ) ) : ?>
												<div class="ico">
													<img src="<?php echo esc_url( $pbvn_asset . $cpu['icon'] ); ?>" alt="<?php echo esc_attr( $cpu['label'] ); ?>" loading="lazy" decoding="async"/>
												</div>
											<?php endif; ?>
											<div class="txt"><?php echo esc_html( $cpu['label'] ); ?></div>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- 5. Thiết kế (DESIGN — hỗ trợ cả ảnh img và ảnh nền full-width bg) -->
				<?php if ( ! empty( $o['design'] ) ) : ?>
					<?php
					$pbvn_design_bg   = ! empty( $o['design']['bg'] ) ? esc_url( $pbvn_asset . $o['design']['bg'] ) : '';
					$pbvn_design_desc = '';
					if ( ! empty( $o['design']['desc'] ) ) {
						$pbvn_design_desc = (string) $o['design']['desc'];
					} elseif ( ! empty( $o['design']['paragraphs'] ) && is_array( $o['design']['paragraphs'] ) ) {
						$pbvn_design_desc = implode( "\n", $o['design']['paragraphs'] );
					}
					?>
					<div class="fea-design<?php echo $pbvn_design_bg ? ' pbvn-hw-design-bg' : ''; ?>"<?php echo $pbvn_design_bg ? ' style="--pbvn-bg:url(\'' . $pbvn_design_bg . '\');"' : ''; ?>>
						<div class="rela">
							<div class="cont">
								<div class="tit"><?php echo esc_html( $o['design']['title'] ); ?></div>
								<div class="etc"><?php echo wp_kses( $o['design']['headline'], array( 'br' => array() ) ); ?></div>
							</div>
							<?php if ( '' !== $pbvn_design_desc ) : ?>
								<ul>
									<li><?php echo nl2br( esc_html( $pbvn_design_desc ) ); ?></li>
								</ul>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $o['design']['image'] ) ) : ?>
							<div class="pic">
								<img src="<?php echo esc_url( $pbvn_asset . $o['design']['image'] ); ?>" alt="<?php echo esc_attr( 'Thiết kế ' . $o['model'] ); ?>" loading="lazy" decoding="async"/>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<!-- 6. Tính năng nổi bật (KEY FEATURES — các khối xen kẽ) -->
				<?php if ( ! empty( $o['key_features']['items'] ) ) : ?>
					<div class="fea-key">
						<div class="rela">
							<div class="cont">
								<div class="tit"><?php echo esc_html( $o['key_features']['title'] ); ?></div>
								<div class="etc"><?php echo esc_html( $o['key_features']['headline'] ); ?></div>
							</div>
						</div>
						<?php foreach ( $o['key_features']['items'] as $k_item ) : ?>
							<div class="key-item">
								<div class="cont<?php echo ! empty( $k_item['even'] ) ? ' even' : ''; ?>">
									<div class="stit"><?php echo wp_kses( $k_item['title'], array( 'br' => array() ) ); ?></div>
									<div class="sdesc"><?php echo esc_html( $k_item['desc'] ); ?></div>
								</div>
								<?php if ( ! empty( $k_item['image'] ) ) : ?>
									<div class="pic">
										<img src="<?php echo esc_url( $pbvn_asset . $k_item['image'] ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( $k_item['title'] ) ); ?>" loading="lazy" decoding="async"/>
									</div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<!-- 6b. Các khối banner mở rộng đặc thù (VD: Kiosk màn hình lớn MCK 3200 / BCK 3200 / BCK 4300) -->
				<?php if ( ! empty( $o['extra_banners'] ) && is_array( $o['extra_banners'] ) ) : ?>
					<?php foreach ( $o['extra_banners'] as $eb_idx => $eb ) : ?>
						<?php
						$eb_bg   = ! empty( $eb['bg'] ) ? esc_url( $pbvn_asset . $eb['bg'] ) : '';
						$eb_tone = ! empty( $eb['is_dark'] ) ? 'is-dark' : 'is-light';
						$eb_side = ( 1 === $eb_idx % 2 ) ? 'is-right' : 'is-left';
						?>
						<div class="pbvn-hw-extra-banner <?php echo esc_attr( $eb_tone . ' ' . $eb_side ); ?>" style="<?php echo $eb_bg ? '--pbvn-bg:url(\'' . $eb_bg . '\');' : ''; ?>">
							<div class="rela">
								<div class="pbvn-hw-extra-box">
									<?php if ( ! empty( $eb['title'] ) ) : ?>
										<div class="cate"><?php echo esc_html( $eb['title'] ); ?></div>
									<?php endif; ?>
									<?php if ( ! empty( $eb['headline'] ) ) : ?>
										<div class="tit"><?php echo wp_kses( $eb['headline'], array( 'br' => array() ) ); ?></div>
									<?php endif; ?>
									<?php if ( ! empty( $eb['desc'] ) ) : ?>
										<div class="desc"><?php echo nl2br( esc_html( $eb['desc'] ) ); ?></div>
									<?php endif; ?>
									<?php if ( ! empty( $eb['cards'] ) ) : ?>
										<ul class="pbvn-hw-extra-stats">
											<?php foreach ( $eb['cards'] as $ec ) : ?>
												<li>
													<?php if ( ! empty( $ec['value'] ) ) : ?>
														<div class="value"><?php echo esc_html( $ec['value'] ); ?></div>
													<?php endif; ?>
													<?php if ( ! empty( $ec['key'] ) ) : ?>
														<div class="key"><?php echo esc_html( $ec['key'] ); ?></div>
													<?php endif; ?>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>

				<!-- 7. Kết nối đa dạng (CONNECTIVITY — hỗ trợ cả ảnh nền full-width và ảnh sơ đồ) -->
				<?php if ( ! empty( $o['connectivity'] ) ) : ?>
					<?php if ( ! empty( $o['connectivity']['bg'] ) ) : ?>
						<?php
						$pbvn_conn_bg   = esc_url( $pbvn_asset . $o['connectivity']['bg'] );
						$pbvn_conn_tone = ( ! isset( $o['connectivity']['is_dark'] ) || $o['connectivity']['is_dark'] ) ? 'type02' : 'is-light';
						?>
						<div class="fea-connectivity-item01 pbvn-hw-connectivity <?php echo esc_attr( $pbvn_conn_tone . ' ' . $css_cls ); ?>" style="--pbvn-bg:url('<?php echo $pbvn_conn_bg; ?>');">
							<div class="rela">
								<div class="cont">
									<div class="cate"><?php echo esc_html( $o['connectivity']['cate'] ); ?></div>
									<div class="stit"><?php echo wp_kses( $o['connectivity']['title'], array( 'br' => array() ) ); ?></div>
								</div>
								<div class="sdesc"><?php echo esc_html( $o['connectivity']['desc'] ); ?></div>
							</div>
						</div>
					<?php elseif ( ! empty( $o['connectivity']['image'] ) ) : ?>
						<div class="fea-connectivity-item03 pbvn-hw-conn-img-block">
							<div class="rela">
								<div class="cont">
									<div class="cate"><?php echo esc_html( $o['connectivity']['cate'] ); ?></div>
									<div class="stit"><?php echo wp_kses( $o['connectivity']['title'], array( 'br' => array() ) ); ?></div>
								</div>
								<div class="sdesc"><?php echo esc_html( $o['connectivity']['desc'] ); ?></div>
							</div>
							<div class="pbvn-hw-conn-pic">
								<img src="<?php echo esc_url( $pbvn_asset . $o['connectivity']['image'] ); ?>" alt="<?php echo esc_attr( 'Kết nối ' . $o['model'] ); ?>" loading="lazy" decoding="async"/>
							</div>
						</div>
					<?php endif; ?>
				<?php endif; ?>

				<!-- 8. Thiết bị ngoại vi & Tùy chọn (PERIPHERALS & OPTIONS) -->
				<?php if ( ! empty( $o['options'] ) ) : ?>
					<?php
					$pbvn_opt_bg      = ! empty( $o['options']['bg'] ) ? esc_url( $pbvn_asset . $o['options']['bg'] ) : '';
					$pbvn_opt_has_img = false;
					if ( ! empty( $o['options']['cards'] ) ) {
						foreach ( $o['options']['cards'] as $opt_check ) {
							if ( ! empty( $opt_check['image'] ) ) {
								$pbvn_opt_has_img = true;
								break;
							}
						}
					}
					?>
					<div class="fea-options pbvn-hw-options <?php echo esc_attr( $css_cls . ( $pbvn_opt_has_img ? ' pbvn-opt-gallery-mode' : ' type01' ) ); ?>" style="<?php echo $pbvn_opt_bg ? '--pbvn-bg:url(\'' . $pbvn_opt_bg . '\');' : ''; ?>">
						<div class="rela">
							<div class="cont">
								<div class="cate"><?php echo esc_html( $o['options']['cate'] ); ?></div>
								<div class="tit"><?php echo wp_kses( $o['options']['title'], array( 'br' => array() ) ); ?></div>
								<div class="desc"><?php echo esc_html( $o['options']['desc'] ); ?></div>
							</div>
							<?php if ( ! empty( $o['options']['cards'] ) ) : ?>
								<?php if ( $pbvn_opt_has_img ) : ?>
									<ul class="pbvn-hw-opt-gallery">
										<?php foreach ( $o['options']['cards'] as $opt ) : ?>
											<li>
												<?php if ( ! empty( $opt['value'] ) ) : ?>
													<div class="pbvn-opt-label"><?php echo esc_html( $opt['value'] ); ?></div>
												<?php endif; ?>
												<?php if ( ! empty( $opt['image'] ) ) : ?>
													<div class="pbvn-opt-pic">
														<img src="<?php echo esc_url( $pbvn_asset . $opt['image'] ); ?>" alt="<?php echo esc_attr( $opt['value'] ? $opt['value'] : $o['model'] ); ?>" loading="lazy" decoding="async"/>
													</div>
												<?php endif; ?>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php else : ?>
									<ul>
										<?php foreach ( $o['options']['cards'] as $opt ) : ?>
											<li>
												<div class="value"><?php echo esc_html( $opt['value'] ); ?></div>
												<?php if ( ! empty( $opt['key'] ) ) : ?>
													<div class="key"><?php echo esc_html( $opt['key'] ); ?></div>
												<?php endif; ?>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- 9. Ứng dụng lắp đặt (APPLICATIONS) -->
				<?php if ( ! empty( $o['applications'] ) && ( ! empty( $o['applications']['items'] ) || ! empty( $o['applications']['diagram_image'] ) || ! empty( $o['applications']['desc'] ) ) ) : ?>
					<div class="fea-applications">
						<div class="rela">
							<div class="cont">
								<div class="tit"><?php echo esc_html( $o['applications']['title'] ); ?></div>
								<div class="desc"><?php echo esc_html( $o['applications']['desc'] ); ?></div>
							</div>
							<?php if ( ! empty( $o['applications']['items'] ) ) : ?>
								<ul class="list03">
									<?php foreach ( $o['applications']['items'] as $app ) : ?>
										<li>
											<div class="pic">
												<img src="<?php echo esc_url( $pbvn_asset . $app['image'] ); ?>" alt="<?php echo esc_attr( $app['label'] ); ?>" loading="lazy" decoding="async"/>
											</div>
											<?php if ( ! empty( $app['label'] ) ) : ?>
												<div class="txt"><?php echo esc_html( $app['label'] ); ?></div>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- 10. Cụm nút mở rộng cuối trang (BỘ XỬ LÝ | THÔNG SỐ KỸ THUẬT | DATASHEET) -->
				<?php
				$pbvn_has_proc_panel = ! empty( $o['processor']['proc_rows'] ) || ! empty( $o['processor']['summary_lines'] ) || ! empty( $o['proc_rows'] );
				?>
				<div class="hw-spec-btn-box">
					<?php if ( $pbvn_has_proc_panel ) : ?>
						<button class="hw-spec-btn1 hi11" type="button">BỘ XỬ LÝ <i class="el-icon-arrow-down" aria-hidden="true"></i></button>
					<?php endif; ?>
					<button class="hw-spec-btn2<?php echo $pbvn_has_proc_panel ? '' : ' hi11'; ?>" type="button">THÔNG SỐ KỸ THUẬT <i class="el-icon-arrow-down" aria-hidden="true"></i></button>
					<button class="hw-spec-btn3" type="button">DATASHEET <i class="el-icon-arrow-down" aria-hidden="true"></i></button>
				</div>

				<!-- Panel A: Bộ xử lý -->
				<?php if ( $pbvn_has_proc_panel ) : ?>
					<div class="spec-rela hw-processor">
						<div class="spec-tit proc-tit"><?php echo esc_html( $o['model'] ); ?></div>
						<?php if ( ! empty( $o['processor']['proc_rows'] ) ) : ?>
							<?php foreach ( $o['processor']['proc_rows'] as $pr ) : ?>
								<div class="proc-body">
									<div class="proc-body-name"><?php echo esc_html( $pr['name'] ); ?></div>
									<div class="proc-body-cpu">
										<?php foreach ( $pr['lines'] as $cpu_line ) : ?>
											<div><?php echo esc_html( $cpu_line ); ?></div>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endforeach; ?>
						<?php elseif ( ! empty( $o['proc_rows'] ) ) : ?>
							<?php foreach ( $o['proc_rows'] as $pr ) : ?>
								<div class="proc-body">
									<div class="proc-body-name"><?php echo esc_html( $pr['name'] ); ?></div>
									<div class="proc-body-cpu">
										<div><?php echo esc_html( $pr['cpu'] ); ?></div>
									</div>
								</div>
							<?php endforeach; ?>
						<?php elseif ( ! empty( $o['processor']['summary_lines'] ) ) : ?>
							<div class="proc-body">
								<div class="proc-body-name"><?php echo esc_html( $o['model'] ); ?></div>
								<div class="proc-body-cpu">
									<?php foreach ( $o['processor']['summary_lines'] as $cpu_line ) : ?>
										<div><?php echo esc_html( $cpu_line ); ?></div>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<!-- Panel B: Bảng thông số kỹ thuật 6 nhóm chuẩn hãng -->
				<div class="spec-rela hw-spec-rela">
					<div class="spec-tit"><?php echo esc_html( $o['model'] ); ?></div>
					<dl>
						<?php foreach ( $o['specs'] as $s_group ) : ?>
							<dt class="on"><?php echo esc_html( $s_group['group'] ); ?></dt>
							<dd>
								<ul>
									<?php foreach ( $s_group['rows'] as $row ) : ?>
										<li>
											<div class="key"><?php echo esc_html( $row['key'] ); ?></div>
											<div class="value"><?php echo nl2br( esc_html( $row['val'] ) ); ?></div>
										</li>
									<?php endforeach; ?>
								</ul>
							</dd>
						<?php endforeach; ?>
					</dl>
					<div class="help-msg">* Thông số kỹ thuật có thể thay đổi mà không cần báo trước.</div>
				</div>

				<!-- Panel C: Bảng tải Datasheet -->
				<section class="download-result-wrap hw-datasheet">
					<table>
						<colgroup>
							<col class="mh" width="100" />
							<col width="" />
							<col width="140" />
							<col width="140" />
						</colgroup>
						<tr>
							<th class="mh">STT</th>
							<th>Tài liệu</th>
							<th colspan="2">Ngày cập nhật</th>
						</tr>
						<tr>
							<td class="mh"><div class="num">1</div></td>
							<td>
								<a href="<?php echo esc_url( $datasheet_url ? $datasheet_url : home_url( '/trung-tam-tai-ve/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="tit"><?php echo esc_html( $o['datasheet_title'] ); ?></a>
								<div class="desc"><?php echo esc_html( $o['datasheet_desc'] ); ?></div>
							</td>
							<td colspan="2">
								<ul>
									<li>
										<i class="el-icon-date" aria-hidden="true"></i>
										<span><?php echo esc_html( $o['datasheet_date'] ); ?></span>
									</li>
								</ul>
								<div class="tbl-btn-wrap">
									<?php if ( '' !== $datasheet_url ) : ?>
										<a class="pbvn-hw-dl-btn" href="<?php echo esc_url( $datasheet_url ); ?>" target="_blank" rel="noopener noreferrer">
											<span>Tải về</span>
											<i class="el-icon-download" aria-hidden="true"></i>
										</a>
									<?php endif; ?>
								</div>
							</td>
						</tr>
					</table>
				</section>
			</section>

			<!-- TAB 2: THÔNG SỐ KỸ THUẬT (Bấm từ .pos-tabs-menu) -->
			<section id="spec" class="pos-tabarea">
				<div class="spec-rela">
					<div class="spec-tit"><?php echo esc_html( $o['model'] ); ?></div>
					<dl>
						<?php foreach ( $o['specs'] as $s_group ) : ?>
							<dt class="on"><?php echo esc_html( $s_group['group'] ); ?></dt>
							<dd>
								<ul>
									<?php foreach ( $s_group['rows'] as $row ) : ?>
										<li>
											<div class="key"><?php echo esc_html( $row['key'] ); ?></div>
											<div class="value"><?php echo nl2br( esc_html( $row['val'] ) ); ?></div>
										</li>
									<?php endforeach; ?>
								</ul>
							</dd>
						<?php endforeach; ?>
					</dl>
					<div class="help-msg">* Thông số kỹ thuật có thể thay đổi mà không cần báo trước.</div>
				</div>
			</section>

			<!-- TAB 3: TRUNG TÂM TẢI VỀ (Bấm từ .pos-tabs-menu) -->
			<section id="download" class="pos-tabarea">
				<div class="pbvn-hw-dl-tab-wrap">
					<div class="spec-rela" style="margin-top:60px;margin-bottom:40px;">
						<div class="spec-tit">Tài liệu &amp; Datasheet – <?php echo esc_html( $o['model'] ); ?></div>
					</div>
					<section class="download-result-wrap" style="display:block;margin-bottom:80px;">
						<table>
							<colgroup>
								<col class="mh" width="100" />
								<col width="" />
								<col width="140" />
								<col width="140" />
							</colgroup>
							<tr>
								<th class="mh">STT</th>
								<th>Tài liệu</th>
								<th colspan="2">Ngày cập nhật</th>
							</tr>
							<tr>
								<td class="mh"><div class="num">1</div></td>
								<td>
									<a href="<?php echo esc_url( $datasheet_url ? $datasheet_url : home_url( '/trung-tam-tai-ve/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="tit"><?php echo esc_html( $o['datasheet_title'] ); ?></a>
									<div class="desc"><?php echo esc_html( $o['datasheet_desc'] ); ?></div>
								</td>
								<td colspan="2">
									<ul>
										<li>
											<i class="el-icon-date" aria-hidden="true"></i>
											<span><?php echo esc_html( $o['datasheet_date'] ); ?></span>
										</li>
									</ul>
									<div class="tbl-btn-wrap">
										<?php if ( '' !== $datasheet_url ) : ?>
											<a class="pbvn-hw-dl-btn" href="<?php echo esc_url( $datasheet_url ); ?>" target="_blank" rel="noopener noreferrer">
												<span>Tải về</span>
												<i class="el-icon-download" aria-hidden="true"></i>
											</a>
										<?php endif; ?>
									</div>
								</td>
							</tr>
							<?php
							$dl_idx = 2;
							foreach ( $pbvn_downloads as $dl_item ) :
								if ( ! empty( $dl_item['url'] ) && $dl_item['url'] === $datasheet_url ) {
									continue;
								}
								?>
								<tr>
									<td class="mh"><div class="num"><?php echo (int) $dl_idx; ?></div></td>
									<td>
										<a href="<?php echo esc_url( ! empty( $dl_item['url'] ) ? $dl_item['url'] : home_url( '/trung-tam-tai-ve/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="tit"><?php echo esc_html( $dl_item['title'] ); ?></a>
										<div class="desc"><?php echo esc_html( trim( $dl_item['type'] . ( ! empty( $dl_item['version'] ) ? ' · ' . $dl_item['version'] : '' ) ) ); ?></div>
									</td>
									<td colspan="2">
										<ul>
											<li>
												<i class="el-icon-date" aria-hidden="true"></i>
												<span><?php echo esc_html( $dl_item['date'] ); ?></span>
											</li>
										</ul>
										<div class="tbl-btn-wrap">
											<?php if ( ! empty( $dl_item['url'] ) ) : ?>
												<a class="pbvn-hw-dl-btn" href="<?php echo esc_url( $dl_item['url'] ); ?>" target="_blank" rel="noopener noreferrer">
													<span>Tải về</span>
													<i class="el-icon-download" aria-hidden="true"></i>
												</a>
											<?php endif; ?>
										</div>
									</td>
								</tr>
								<?php
								$dl_idx++;
							endforeach;
							?>
						</table>
						<div class="pbvn-hw-dl-more">
							<a class="pbvn-btn pbvn-btn-outline pbvn-btn-sm" href="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">Mở toàn bộ Trung tâm tải về →</a>
						</div>
					</section>
				</div>
			</section>
		</div>

		<!-- CTA Báo giá gắn thông tin đại diện chính thức Multimex Việt Nam -->
		<section class="pbvn-cta-band pbvn-scroll-target" id="bao-gia-san-pham">
			<div class="pbvn-container pbvn-cta-inner">
				<div>
					<h2>Cần báo giá hoặc tư vấn cấu hình <?php echo esc_html( $o['model'] ); ?>?</h2>
					<p>Phân phối chính thức &amp; bảo hành tại Việt Nam bởi <strong><?php echo esc_html( $pbvn_c['short'] ); ?></strong> — Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><strong><?php echo esc_html( $pbvn_c['hotline'] ); ?></strong></a> · Email: <a href="mailto:<?php echo esc_attr( $pbvn_c['email'] ); ?>"><?php echo esc_html( $pbvn_c['email'] ); ?></a>.</p>
				</div>
				<div class="pbvn-cta-actions">
					<a class="pbvn-btn" href="<?php echo esc_url( $pbvn_quote_url ); ?>">Yêu cầu tư vấn / Báo giá</a>
					<?php if ( '' !== $datasheet_url ) : ?>
						<a class="pbvn-btn pbvn-btn-outline-light" href="<?php echo esc_url( $datasheet_url ); ?>" target="_blank" rel="noopener noreferrer">Tải Datasheet</a>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	// =========================================================================
	// NHÁNH 2: CÁC MODEL KHÁC (GIỮ TƯƠNG THÍCH + DÙNG THANH .pos-header KHÔNG SCROLLBAR)
	// =========================================================================
	else :
		$pbvn_images   = array();
		$pbvn_seen     = array();
		$pbvn_main     = ! empty( $p['image'] ) ? $p['image'] : posbank_vn_fallback_image();
		$pbvn_images[] = array(
			'url' => $pbvn_main,
			'alt' => ! empty( $p['image_alt'] ) ? $p['image_alt'] : $p['title'],
		);
		$pbvn_seen[ $pbvn_main ] = true;

		if ( ! empty( $p['gallery'] ) && is_array( $p['gallery'] ) ) {
			foreach ( $p['gallery'] as $pbvn_g ) {
				$g_url = '';
				$g_alt = $p['title'];
				if ( is_array( $pbvn_g ) && ! empty( $pbvn_g['url'] ) ) {
					$g_url = (string) $pbvn_g['url'];
					if ( ! empty( $pbvn_g['alt'] ) ) {
						$g_alt = (string) $pbvn_g['alt'];
					}
				} elseif ( is_string( $pbvn_g ) ) {
					$g_url = $pbvn_g;
				} elseif ( is_numeric( $pbvn_g ) ) {
					$att = wp_get_attachment_image_url( (int) $pbvn_g, 'full' );
					if ( $att ) {
						$g_url = $att;
					}
				}
				if ( '' !== $g_url && ! isset( $pbvn_seen[ $g_url ] ) ) {
					$pbvn_images[]       = array(
						'url' => $g_url,
						'alt' => $g_alt,
					);
					$pbvn_seen[ $g_url ] = true;
				}
			}
		}

		$pbvn_is_printer = ( $pbvn_prim_term && in_array( $pbvn_prim_term->slug, array( 'pos-printer', 'linerless-printer' ), true ) );
		if ( $pbvn_is_printer ) {
			$pbvn_spec_labels = array(
				'system'    => 'Thông số in ấn',
				'display'   => 'Phông chữ & Mã vạch',
				'interface' => 'Giấy in & Kết nối',
				'power'     => 'Độ bền & Nguồn điện',
				'physical'  => 'Thông số chung & Vật lý',
				'options'   => 'Tùy chọn & Phần mềm',
			);
		} else {
			$pbvn_spec_labels = array(
				'system'    => 'Hệ thống',
				'display'   => 'Màn hình',
				'interface' => 'Cổng kết nối',
				'power'     => 'Nguồn điện',
				'physical'  => 'Vật lý & Môi trường',
				'options'   => 'Tùy chọn & Thiết bị ngoại vi',
			);
		}
		$pbvn_has_grouped_specs = false;
		if ( ! empty( $p['spec_groups'] ) && is_array( $p['spec_groups'] ) ) {
			foreach ( $pbvn_spec_labels as $s_key => $s_label ) {
				if ( ! empty( $p['spec_groups'][ $s_key ] ) ) {
					$pbvn_has_grouped_specs = true;
					break;
				}
			}
		}

		$pbvn_related  = posbank_vn_get_related_products( $post_id, 4 );
		$pbvn_has_body = ( ! empty( $p['content'] ) && '' !== trim( wp_strip_all_tags( $p['content'] ) ) );
		?>

		<section class="pos-header" aria-label="Điều hướng sản phẩm">
			<div class="rela">
				<div class="pos-select-menu">
					<a href="javascript:void(0)" role="button" aria-expanded="false" aria-haspopup="true">
						<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-hardware-list03.png' ); ?>" alt=""/>
						<strong><?php echo esc_html( $pbvn_prim_term ? $pbvn_prim_term->name : 'Sản phẩm' ); ?></strong>
						<span><?php echo esc_html( $pbvn_model_param ); ?></span>
						<i class="el-icon-arrow-down" aria-hidden="true"></i>
					</a>
					<?php if ( ! empty( $pbvn_other_siblings ) ) : ?>
						<div class="pos-rs-list">
							<div class="neo">
								<ul>
									<?php foreach ( $pbvn_col_1 as $sib ) : ?>
										<li><a href="<?php echo esc_url( $sib['link'] ); ?>"><?php echo esc_html( $sib['model'] ); ?></a></li>
									<?php endforeach; ?>
								</ul>
								<?php if ( ! empty( $pbvn_col_2 ) ) : ?>
									<ul>
										<?php foreach ( $pbvn_col_2 as $sib ) : ?>
											<li><a href="<?php echo esc_url( $sib['link'] ); ?>"><?php echo esc_html( $sib['model'] ); ?></a></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<div class="pos-tabs-menu">
					<ul>
						<li><a href="#tinh-nang" class="on">Tính năng</a></li>
						<li><a href="#thong-so">Thông số kỹ thuật</a></li>
						<li><a href="#tai-lieu">Trung tâm tải về</a></li>
						<li class="pbvn-pos-quote-li">
							<a href="<?php echo esc_url( $pbvn_quote_url ); ?>" class="pbvn-pos-quote-btn">Báo giá</a>
						</li>
					</ul>
				</div>
			</div>
		</section>

		<div class="pbvn-container">
			<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
				<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
				<span class="sep">/</span>
				<a href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>">Sản phẩm</a>
				<?php if ( $pbvn_prim_term ) : ?>
					<span class="sep">/</span>
					<a href="<?php echo esc_url( get_term_link( $pbvn_prim_term ) ); ?>"><?php echo esc_html( $pbvn_prim_term->name ); ?></a>
				<?php endif; ?>
				<span class="sep">/</span>
				<span><?php echo esc_html( $p['title'] ); ?></span>
			</nav>
		</div>

		<div class="pbvn-container">
			<div class="pbvn-product-single">
				<div class="pbvn-gallery-wrap">
					<button type="button" class="pbvn-gallery-main" id="pbvn-gallery-main" data-pbvn-zoom-open aria-label="Phóng to hình ảnh sản phẩm">
						<img id="pbvn-gallery-main-img" src="<?php echo esc_url( $pbvn_images[0]['url'] ); ?>" alt="<?php echo esc_attr( $pbvn_images[0]['alt'] ); ?>"/>
						<span class="pbvn-zoom-hint" aria-hidden="true">Phóng to +</span>
					</button>

					<?php if ( count( $pbvn_images ) > 1 ) : ?>
						<div class="pbvn-gallery-thumbs" role="list" aria-label="Các góc ảnh sản phẩm">
							<?php foreach ( $pbvn_images as $idx => $img ) : ?>
								<button type="button"
									class="pbvn-gallery-thumb <?php echo 0 === $idx ? 'is-active' : ''; ?>"
									data-index="<?php echo (int) $idx; ?>"
									data-src="<?php echo esc_url( $img['url'] ); ?>"
									data-alt="<?php echo esc_attr( $img['alt'] ); ?>"
									aria-label="<?php echo esc_attr( 'Xem ảnh ' . ( $idx + 1 ) ); ?>">
									<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ); ?>" loading="lazy" decoding="async"/>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="pbvn-product-summary">
					<?php if ( $pbvn_badges && ! is_wp_error( $pbvn_badges ) ) : ?>
						<div class="pbvn-single-badges">
							<?php foreach ( $pbvn_badges as $badge ) : ?>
								<?php $b_cls = 'is-' . sanitize_html_class( strtolower( $badge->slug ) ); ?>
								<span class="pbvn-badge <?php echo esc_attr( $b_cls ); ?>"><?php echo esc_html( posbank_vn_translate_badge_label( $badge->name ) ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div class="pbvn-single-tax-chips">
						<?php if ( $pbvn_cats && ! is_wp_error( $pbvn_cats ) ) : ?>
							<?php foreach ( $pbvn_cats as $t ) : ?>
								<a class="pbvn-tax-chip is-cat" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
							<?php endforeach; ?>
						<?php endif; ?>
						<?php if ( $pbvn_series && ! is_wp_error( $pbvn_series ) ) : ?>
							<?php foreach ( $pbvn_series as $t ) : ?>
								<?php $ser_txt = ( 0 === stripos( trim( $t->name ), 'Dòng' ) ) ? $t->name : 'Dòng: ' . $t->name; ?>
								<span class="pbvn-tax-chip is-series"><?php echo esc_html( $ser_txt ); ?></span>
							<?php endforeach; ?>
						<?php endif; ?>
						<?php if ( $pbvn_os && ! is_wp_error( $pbvn_os ) ) : ?>
							<?php foreach ( $pbvn_os as $t ) : ?>
								<span class="pbvn-tax-chip is-os"><?php echo esc_html( $t->name ); ?></span>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>

					<h1><?php echo esc_html( $p['title'] ); ?></h1>
					<?php if ( ! empty( $p['model'] ) ) : ?>
						<div class="pbvn-model-chip">Mã máy: <?php echo esc_html( $p['model'] ); ?></div>
					<?php endif; ?>
					<?php if ( ! empty( $p['short_desc'] ) ) : ?>
						<p class="lead"><?php echo esc_html( $p['short_desc'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $p['highlights'] ) ) : ?>
						<ul class="pbvn-summary-features">
							<?php foreach ( array_slice( $p['highlights'], 0, 8 ) as $pbvn_hl ) : ?>
								<li>
									<?php if ( ! empty( $pbvn_hl['icon'] ) ) : ?>
										<img src="<?php echo esc_url( $pbvn_hl['icon'] ); ?>" alt="" loading="lazy" decoding="async"/>
									<?php else : ?>
										<i class="el-icon-circle-check" aria-hidden="true"></i>
									<?php endif; ?>
									<span><?php echo esc_html( $pbvn_hl['label'] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<div class="pbvn-product-actions">
						<a class="pbvn-btn pbvn-btn-primary" href="<?php echo esc_url( $pbvn_quote_url ); ?>">Yêu cầu tư vấn / Báo giá</a>
						<?php if ( ! empty( $p['datasheet'] ) ) : ?>
							<a class="pbvn-btn pbvn-btn-outline" href="<?php echo esc_url( $p['datasheet'] ); ?>" target="_blank" rel="noopener noreferrer">Tải thông số kỹ thuật</a>
						<?php endif; ?>
						<a class="pbvn-btn pbvn-btn-ghost" href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>">Hotline: <?php echo esc_html( $pbvn_c['hotline'] ); ?></a>
					</div>

					<p class="pbvn-product-note">
						<i class="el-icon-info" aria-hidden="true"></i>
						<span>Phân phối chính thức tại Việt Nam bởi <strong><?php echo esc_html( $pbvn_c['short'] ); ?></strong> – bảo hành, hỗ trợ kỹ thuật và cung cấp linh phụ kiện theo tiêu chuẩn POSBANK.</span>
					</p>
				</div>
			</div>
		</div>

		<section class="pbvn-single-block pbvn-scroll-target" id="tinh-nang">
			<div class="pbvn-container">
				<div class="pbvn-section-head">
					<span class="pbvn-kicker">Tính năng &amp; Thiết kế</span>
					<h2>Khám phá chi tiết <?php echo esc_html( $p['title'] ); ?></h2>
				</div>

				<?php if ( ! empty( $p['display_metrics'] ) ) : ?>
					<div class="pbvn-metrics-grid">
						<?php foreach ( array_slice( $p['display_metrics'], 0, 4 ) as $metric ) : ?>
							<div class="pbvn-metric-card">
								<div class="pbvn-metric-val"><?php echo esc_html( $metric['primary'] ); ?></div>
								<?php if ( '' !== $metric['secondary'] ) : ?>
									<div class="pbvn-metric-label"><?php echo esc_html( $metric['secondary'] ); ?></div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( $pbvn_has_body ) : ?>
					<div class="pbvn-feature-showcase pbvn-prose">
						<?php echo wp_kses_post( $p['content'] ); ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $p['highlights'] ) ) : ?>
					<h3 class="pbvn-sub-heading">Điểm mạnh nổi bật</h3>
					<div class="pbvn-feature-grid">
						<?php foreach ( $p['highlights'] as $pbvn_hl ) : ?>
							<div class="pbvn-feature-card">
								<?php if ( ! empty( $pbvn_hl['icon'] ) ) : ?>
									<img src="<?php echo esc_url( $pbvn_hl['icon'] ); ?>" alt="" loading="lazy" decoding="async"/>
								<?php else : ?>
									<i class="el-icon-circle-check" aria-hidden="true"></i>
								<?php endif; ?>
								<div class="label"><?php echo esc_html( $pbvn_hl['label'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $p['applications'] ) ) : ?>
					<h3 class="pbvn-sub-heading" style="margin-top:38px;">Kiểu lắp đặt &amp; Ứng dụng</h3>
					<div class="pbvn-app-grid">
						<?php foreach ( $p['applications'] as $app ) : ?>
							<div class="pbvn-app-card">
								<h4><?php echo esc_html( $app['primary'] ); ?></h4>
								<?php if ( '' !== $app['secondary'] ) : ?>
									<p><?php echo esc_html( $app['secondary'] ); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<section class="pbvn-single-block pbvn-scroll-target is-soft" id="thong-so">
			<div class="pbvn-container">
				<div class="pbvn-section-head">
					<span class="pbvn-kicker">Thông số chi tiết</span>
					<h2>Thông số kỹ thuật <?php echo esc_html( $p['title'] ); ?></h2>
				</div>

				<?php if ( ! empty( $p['cpu_variants'] ) ) : ?>
					<div class="pbvn-cpu-grid">
						<?php foreach ( $p['cpu_variants'] as $var ) : ?>
							<div class="pbvn-cpu-card">
								<span class="pbvn-cpu-code"><?php echo esc_html( $var['primary'] ); ?></span>
								<?php if ( '' !== $var['secondary'] ) : ?>
									<strong class="pbvn-cpu-desc"><?php echo esc_html( $var['secondary'] ); ?></strong>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( $pbvn_has_grouped_specs ) : ?>
					<?php foreach ( $pbvn_spec_labels as $s_key => $s_label ) : ?>
						<?php
						$rows = ! empty( $p['spec_groups'][ $s_key ] ) ? $p['spec_groups'][ $s_key ] : array();
						if ( empty( $rows ) ) {
							continue;
						}
						$max_cols = 1;
						foreach ( $rows as $r ) {
							if ( count( $r['values'] ) > $max_cols ) {
								$max_cols = count( $r['values'] );
							}
						}
						?>
						<div class="pbvn-spec-group">
							<h3><?php echo esc_html( $s_label ); ?></h3>
							<div class="pbvn-table-scroll">
								<table class="pbvn-specs-table">
									<tbody>
										<?php foreach ( $rows as $r ) : ?>
											<tr>
												<th><?php echo esc_html( $r['label'] ); ?></th>
												<?php for ( $ci = 0; $ci < $max_cols; $ci++ ) : ?>
													<td><?php echo esc_html( isset( $r['values'][ $ci ] ) ? $r['values'][ $ci ] : '—' ); ?></td>
												<?php endfor; ?>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</div>
					<?php endforeach; ?>
				<?php elseif ( ! empty( $p['specs'] ) ) : ?>
					<div class="pbvn-spec-group">
						<div class="pbvn-table-scroll">
							<table class="pbvn-specs-table">
								<tbody>
									<?php foreach ( $p['specs'] as $sp ) : ?>
										<tr>
											<th><?php echo esc_html( $sp['label'] ); ?></th>
											<td><?php echo esc_html( $sp['value'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				<?php endif; ?>

				<p class="pbvn-spec-disclaimer">* Thông số kỹ thuật có thể thay đổi mà không cần báo trước.</p>
			</div>
		</section>

		<section class="pbvn-single-block pbvn-scroll-target" id="tai-lieu">
			<div class="pbvn-container">
				<div class="pbvn-section-head">
					<span class="pbvn-kicker">Hồ sơ kỹ thuật</span>
					<h2>Tài liệu &amp; Datasheet</h2>
				</div>

				<?php if ( ! empty( $pbvn_downloads ) ) : ?>
					<div class="pbvn-table-scroll">
						<table class="pbvn-dl-table">
							<thead>
								<tr>
									<th style="width:68px;">STT</th>
									<th>Loại tài liệu</th>
									<th>Tên tài liệu</th>
									<th>Phiên bản</th>
									<th>Ngày phát hành</th>
									<th style="width:140px;">Tải về</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $pbvn_downloads as $idx => $dl ) : ?>
									<tr>
										<td><?php echo (int) ( $idx + 1 ); ?></td>
										<td><span class="pbvn-dl-type"><?php echo esc_html( $dl['type'] ); ?></span></td>
										<td><strong><?php echo esc_html( $dl['title'] ); ?></strong></td>
										<td><?php echo esc_html( $dl['version'] ? $dl['version'] : '—' ); ?></td>
										<td><?php echo esc_html( $dl['date'] ? $dl['date'] : '—' ); ?></td>
										<td>
											<?php if ( ! empty( $dl['url'] ) ) : ?>
												<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm" href="<?php echo esc_url( $dl['url'] ); ?>" target="_blank" rel="noopener noreferrer">Tải xuống</a>
											<?php else : ?>
												<a class="pbvn-btn pbvn-btn-ghost pbvn-btn-sm" href="<?php echo esc_url( posbank_vn_tech_support_url( $pbvn_model_param ) ); ?>">Yêu cầu</a>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php else : ?>
					<div class="pbvn-empty-state">
						<p>Chưa có tài liệu đính kèm riêng cho model này. Quý khách có thể tra cứu tại <a href="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">Trung tâm tải về</a> hoặc <a href="<?php echo esc_url( posbank_vn_tech_support_url( $pbvn_model_param ) ); ?>">liên hệ kỹ thuật Multimex</a>.</p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( ! empty( $pbvn_related ) ) : ?>
			<section class="pbvn-related is-soft pbvn-single-block">
				<div class="pbvn-container">
					<div class="pbvn-section-head">
						<span class="pbvn-kicker">Có thể bạn quan tâm</span>
						<h2>Sản phẩm &amp; Phụ kiện liên quan</h2>
					</div>
					<div class="pbvn-products-grid">
						<?php
						foreach ( $pbvn_related as $pbvn_rel_id ) {
							posbank_vn_render_product_card( $pbvn_rel_id );
						}
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<div id="pbvn-lightbox" class="pbvn-lightbox" role="dialog" aria-modal="true" aria-label="Xem ảnh phóng to" hidden>
			<div class="pbvn-lightbox__dim" data-pbvn-lightbox-close></div>
			<button type="button" class="pbvn-lightbox__close" data-pbvn-lightbox-close aria-label="Đóng">&times;</button>
			<?php if ( count( $pbvn_images ) > 1 ) : ?>
				<button type="button" class="pbvn-lightbox__nav is-prev" data-pbvn-lightbox-prev aria-label="Ảnh trước">‹</button>
				<button type="button" class="pbvn-lightbox__nav is-next" data-pbvn-lightbox-next aria-label="Ảnh sau">›</button>
			<?php endif; ?>
			<div class="pbvn-lightbox__stage">
				<img id="pbvn-lightbox-img" src="<?php echo esc_url( $pbvn_images[0]['url'] ); ?>" alt="<?php echo esc_attr( $pbvn_images[0]['alt'] ); ?>"/>
				<div id="pbvn-lightbox-counter" class="pbvn-lightbox__counter"></div>
			</div>
		</div>

		<script type="application/json" id="pbvn-gallery-data"><?php echo wp_json_encode( $pbvn_images, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>

		<section class="pbvn-cta-band pbvn-scroll-target" id="bao-gia-san-pham">
			<div class="pbvn-container pbvn-cta-inner">
				<div>
					<h2>Cần báo giá hoặc tư vấn cấu hình <?php echo esc_html( $pbvn_top['title'] ); ?>?</h2>
					<p>Gửi yêu cầu tới Multimex Việt Nam – chúng tôi phản hồi trong vòng 24 giờ làm việc.</p>
				</div>
				<a class="pbvn-btn" href="<?php echo esc_url( $pbvn_quote_url ); ?>">Yêu cầu tư vấn / báo giá</a>
			</div>
		</section>
		<?php
	endif;
endwhile;

posbank_vn_site_footer();
