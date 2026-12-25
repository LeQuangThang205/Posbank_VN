<?php
/**
 * Chi tiết sản phẩm POSBANK (chuẩn nhịp trải nghiệm posbank.com, tương thích ACF Free & fallback _pbvn_*).
 *
 * Hiển thị trọn vẹn theo chiều dọc (không giấu bảng thông số vào tab ẩn):
 * Breadcrumb -> Sibling Model Bar -> Product Hero -> Sticky Section Nav
 * -> Tính năng nổi bật (4 chỉ số màn hình + Features Showcase + Highlights + Ứng dụng)
 * -> Thông số kỹ thuật (CPU Variants + 6 nhóm chuẩn hãng)
 * -> Tài liệu & Datasheet -> Sản phẩm liên quan -> CTA Báo giá.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c   = posbank_vn_contact_info();
$pbvn_top = posbank_vn_get_product_data( get_the_ID() );

posbank_vn_head(
	array(
		'title'       => get_the_title() . ' – Sản phẩm POSBANK',
		'description' => ! empty( $pbvn_top['short_desc'] ) ? $pbvn_top['short_desc'] : 'Sản phẩm POSBANK phân phối chính thức tại Việt Nam bởi Multimex.',
		'body_class'  => 'pbvn-product-single-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );

while ( have_posts() ) :
	the_post();
	$post_id = get_the_ID();
	$p       = posbank_vn_get_product_data( $post_id );

	// Taxonomies: Danh mục, Series, Hệ điều hành, Badge.
	$pbvn_cats      = get_the_terms( $post_id, 'posbank_product_cat' );
	$pbvn_series    = get_the_terms( $post_id, 'posbank_product_series' );
	$pbvn_os        = get_the_terms( $post_id, 'posbank_product_os' );
	$pbvn_badges    = get_the_terms( $post_id, 'posbank_product_badge' );
	$pbvn_prim_term = ( $pbvn_cats && ! is_wp_error( $pbvn_cats ) ) ? $pbvn_cats[0] : null;
	$pbvn_siblings  = function_exists( 'posbank_vn_get_sibling_products' ) ? posbank_vn_get_sibling_products( $post_id, 24 ) : array();

	// Gộp ảnh đại diện + tối đa 5 ảnh phụ (pb_gallery hoặc fallback), loại trùng URL.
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

	$pbvn_model_param = ! empty( $p['model'] ) ? $p['model'] : $p['title'];
	$pbvn_quote_url   = posbank_vn_quote_url( $pbvn_model_param );

	// 6 nhóm thông số kỹ thuật chuẩn hãng POSBANK (riêng máy in dùng nhãn in ấn phù hợp).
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

	$pbvn_downloads = posbank_vn_get_product_downloads( $post_id );
	$pbvn_related   = posbank_vn_get_related_products( $post_id, 4 );
	$pbvn_has_body  = ( ! empty( $p['content'] ) && '' !== trim( wp_strip_all_tags( $p['content'] ) ) );
	?>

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

	<!-- Thanh chuyển nhanh các model cùng danh mục (Sibling Model Bar) -->
	<?php if ( count( $pbvn_siblings ) >= 2 ) : ?>
		<nav class="pbvn-sibling-bar" aria-label="Chuyển nhanh các mã máy cùng danh mục">
			<div class="pbvn-container pbvn-sibling-inner">
				<span class="pbvn-sibling-label"><?php echo $pbvn_prim_term ? esc_html( $pbvn_prim_term->name . ':' ) : 'Cùng dòng:'; ?></span>
				<div class="pbvn-sibling-list">
					<?php foreach ( $pbvn_siblings as $sib ) : ?>
						<a class="pbvn-sibling-link<?php echo ! empty( $sib['is_current'] ) ? ' is-active' : ''; ?>"
							href="<?php echo esc_url( $sib['link'] ); ?>"
							<?php echo ! empty( $sib['is_current'] ) ? 'aria-current="page"' : ''; ?>>
							<?php echo esc_html( $sib['model'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</nav>
	<?php endif; ?>

	<div class="pbvn-container">
		<div class="pbvn-product-single">
			<!-- Cột trái: Gallery nhiều góc ảnh + Zoom -->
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

			<!-- Cột phải: Thông tin sản phẩm & CTA kép -->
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

	<!-- Thanh điều hướng dính theo chiều dọc (Sticky Section Nav) -->
	<nav class="pbvn-sticky-nav" id="pbvn-sticky-nav" aria-label="Điều hướng chi tiết sản phẩm">
		<div class="pbvn-container pbvn-sticky-nav-inner">
			<a href="#tinh-nang" class="pbvn-sticky-link is-active" data-pbvn-anchor="tinh-nang">Tính năng nổi bật</a>
			<a href="#thong-so" class="pbvn-sticky-link" data-pbvn-anchor="thong-so">Thông số kỹ thuật</a>
			<a href="#tai-lieu" class="pbvn-sticky-link" data-pbvn-anchor="tai-lieu">Tài liệu kỹ thuật (<?php echo (int) count( $pbvn_downloads ); ?>)</a>
			<a href="#bao-gia-san-pham" class="pbvn-sticky-link" data-pbvn-anchor="bao-gia-san-pham">Yêu cầu báo giá</a>
		</div>
	</nav>

	<!-- Khối 1: Tính năng nổi bật (Features Showcase) -->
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

	<!-- Khối 2: Tóm tắt phiên bản CPU + Bảng Thông số kỹ thuật đủ 6 nhóm -->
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
						$cnt = isset( $r['values'] ) ? count( $r['values'] ) : 0;
						if ( $cnt > $max_cols ) {
							$max_cols = $cnt;
						}
					}
					?>
					<div class="pbvn-spec-group">
						<h3><?php echo esc_html( $s_label ); ?></h3>
						<div class="pbvn-specs-scroll">
							<table class="pbvn-specs-table">
								<tbody>
									<?php foreach ( $rows as $r ) : ?>
										<tr>
											<?php if ( '' !== $r['label'] ) : ?>
												<th scope="row"><?php echo esc_html( $r['label'] ); ?></th>
												<?php for ( $c = 0; $c < $max_cols; $c++ ) : ?>
													<td><?php echo isset( $r['values'][ $c ] ) ? wp_kses_post( $r['values'][ $c ] ) : '—'; ?></td>
												<?php endfor; ?>
											<?php else : ?>
												<td colspan="<?php echo (int) ( $max_cols + 1 ); ?>"><?php echo esc_html( implode( ' / ', $r['values'] ) ); ?></td>
											<?php endif; ?>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				<?php endforeach; ?>
			<?php elseif ( ! empty( $p['specs'] ) ) : ?>
				<div class="pbvn-specs-scroll">
					<table class="pbvn-specs-table">
						<tbody>
							<?php foreach ( $p['specs'] as $pbvn_spec ) : ?>
								<tr>
									<?php if ( '' !== $pbvn_spec['label'] ) : ?>
										<th scope="row"><?php echo esc_html( $pbvn_spec['label'] ); ?></th>
										<td><?php echo wp_kses_post( $pbvn_spec['value'] ); ?></td>
									<?php else : ?>
										<td colspan="2"><?php echo wp_kses_post( $pbvn_spec['value'] ); ?></td>
									<?php endif; ?>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php else : ?>
				<p class="pbvn-product-note">Thông số kỹ thuật chi tiết đang được cập nhật. Vui lòng <a href="<?php echo esc_url( $pbvn_quote_url ); ?>">liên hệ Multimex</a> để nhận tài liệu thông số mới nhất.</p>
			<?php endif; ?>

			<p class="pbvn-spec-disclaimer">* Thông số kỹ thuật có thể thay đổi mà không cần báo trước tùy theo phiên bản và cấu hình đặt hàng.</p>
		</div>
	</section>

	<!-- Khối 3: Tài liệu kỹ thuật liên quan -->
	<section class="pbvn-single-block pbvn-scroll-target" id="tai-lieu">
		<div class="pbvn-container">
			<div class="pbvn-section-head">
				<span class="pbvn-kicker">Tài liệu tải về</span>
				<h2>Tài liệu kỹ thuật</h2>
			</div>

			<?php if ( ! empty( $pbvn_downloads ) ) : ?>
				<div class="pbvn-specs-scroll">
					<table class="pbvn-downloads-table pbvn-dl-center-table">
						<thead>
							<tr>
								<th class="col-stt">STT</th>
								<th class="col-title">Tài liệu &amp; Phiên bản</th>
								<th class="col-type">Loại tài liệu</th>
								<th class="col-date">Ngày cập nhật</th>
								<th class="col-action">Tải về</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $pbvn_downloads as $dl_idx => $dl ) : ?>
								<tr>
									<td class="col-stt"><?php echo (int) ( $dl_idx + 1 ); ?></td>
									<td class="col-title">
										<strong class="pbvn-dl-title"><?php echo esc_html( $dl['title'] ); ?></strong>
										<?php if ( '' !== $dl['version'] ) : ?>
											<span class="pbvn-dl-ver"><?php echo esc_html( $dl['version'] ); ?></span>
										<?php endif; ?>
									</td>
									<td class="col-type"><span class="pbvn-news-cat"><?php echo esc_html( $dl['types'] ); ?></span></td>
									<td class="col-date"><?php echo '' !== $dl['release_date'] ? esc_html( $dl['release_date'] ) : '—'; ?></td>
									<td class="col-action">
										<?php if ( ! empty( $dl['url'] ) ) : ?>
											<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm" href="<?php echo esc_url( $dl['url'] ); ?>" target="_blank" rel="noopener noreferrer">Tải về</a>
										<?php else : ?>
											<a class="pbvn-btn pbvn-btn-outline pbvn-btn-sm" href="<?php echo esc_url( posbank_vn_tech_support_url( $pbvn_model_param ) ); ?>">Liên hệ</a>
										<?php endif; ?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php else : ?>
				<div class="pbvn-empty-state">
					<p>Chưa có tài liệu đính kèm riêng cho sản phẩm này. Bạn có thể xem tại <a href="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">Trung tâm tải về</a> hoặc <a href="<?php echo esc_url( $pbvn_quote_url ); ?>">yêu cầu Multimex gửi tài liệu thông số &amp; trình điều khiển</a>.</p>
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

	<!-- Lightbox Zoom ảnh sản phẩm -->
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

	<?php
endwhile;
?>

<section class="pbvn-cta-band pbvn-scroll-target" id="bao-gia-san-pham">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần báo giá hoặc tư vấn cấu hình <?php echo esc_html( $pbvn_top['title'] ); ?>?</h2>
			<p>Gửi yêu cầu tới Multimex Việt Nam – chúng tôi phản hồi trong vòng 24 giờ làm việc.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url( ! empty( $pbvn_top['model'] ) ? $pbvn_top['model'] : $pbvn_top['title'] ) ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
