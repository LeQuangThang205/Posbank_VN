<?php
/**
 * Danh sách sản phẩm POSBANK (archive /san-pham/ và danh mục /danh-muc-san-pham/{slug}/).
 *
 * Kết hợp bộ lọc AJAX 4 tiêu chí (Danh mục, Series, Hệ điều hành, Từ khoá/Mã model)
 * dùng chung hàm render posbank_vn_render_product_grid() cho cả SSR và AJAX,
 * cùng lưới danh mục dòng máy tham khảo chuẩn posbank.com bên dưới khi chưa lọc sâu.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_is_tax   = is_tax( 'posbank_product_cat' );
$pbvn_term     = $pbvn_is_tax ? get_queried_object() : null;
$pbvn_cur_slug = $pbvn_is_tax && $pbvn_term ? $pbvn_term->slug : '';

// Giá trị bộ lọc khởi đầu (ưu tiên GET query string, fallback taxonomy hiện tại).
$pbvn_init_cat    = isset( $_GET['cat'] ) ? sanitize_title( wp_unslash( $_GET['cat'] ) ) : $pbvn_cur_slug; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_series = isset( $_GET['series'] ) ? sanitize_title( wp_unslash( $_GET['series'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_os     = isset( $_GET['os'] ) ? sanitize_title( wp_unslash( $_GET['os'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_kw     = isset( $_GET['kw'] ) ? sanitize_text_field( wp_unslash( $_GET['kw'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_paged  = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : max( 1, (int) get_query_var( 'paged' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$pbvn_has_filter      = ( '' !== $pbvn_init_cat || '' !== $pbvn_init_series || '' !== $pbvn_init_os || '' !== $pbvn_init_kw );
$pbvn_hide_showcase   = ( '' !== $pbvn_init_series || '' !== $pbvn_init_os || '' !== $pbvn_init_kw );

if ( $pbvn_is_tax && $pbvn_term ) {
	$pbvn_title = $pbvn_term->name;
	$pbvn_desc  = $pbvn_term->description ? $pbvn_term->description : 'Các sản phẩm POSBANK thuộc danh mục ' . $pbvn_term->name . ' – phân phối chính thức tại Việt Nam bởi Multimex.';
} else {
	$pbvn_title = 'Tất cả sản phẩm POSBANK';
	$pbvn_desc  = 'Khám phá trọn bộ thiết bị POS, All-in-One POS, Kiosk, Panel PC, KDS, Tablet, Box PC, màn hình và máy in POSBANK – lựa chọn phần cứng tối ưu cho doanh nghiệp tại Việt Nam.';
}

$pbvn_asset = posbank_vn_asset();
$pbvn_all   = posbank_vn_hardware_catalog();
$pbvn_cats  = posbank_vn_product_categories();

$pbvn_series_terms = get_terms(
	array(
		'taxonomy'   => 'posbank_product_series',
		'hide_empty' => false,
	)
);
if ( is_wp_error( $pbvn_series_terms ) ) {
	$pbvn_series_terms = array();
}

$pbvn_os_terms = get_terms(
	array(
		'taxonomy'   => 'posbank_product_os',
		'hide_empty' => false,
	)
);
if ( is_wp_error( $pbvn_os_terms ) ) {
	$pbvn_os_terms = array();
}

$pbvn_initial_grid = posbank_vn_render_product_grid(
	array(
		'cat'      => $pbvn_init_cat,
		'series'   => $pbvn_init_series,
		'os'       => $pbvn_init_os,
		'kw'       => $pbvn_init_kw,
		'paged'    => $pbvn_init_paged,
		'per_page' => 12,
	)
);

/* Lọc catalog dòng máy chuẩn theo danh mục đang xem */
$pbvn_catalog = array();
foreach ( $pbvn_all as $pbvn_item ) {
	if ( '' === $pbvn_init_cat || $pbvn_item['cat_slug'] === $pbvn_init_cat ) {
		$pbvn_catalog[] = $pbvn_item;
	}
}

posbank_vn_head(
	array(
		'title'       => $pbvn_is_tax ? $pbvn_title . ' – Sản phẩm POSBANK' : 'Tất cả sản phẩm POSBANK',
		'description' => wp_strip_all_tags( $pbvn_desc ),
		'body_class'  => 'pbvn-products',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>">Sản phẩm</a>
			<?php if ( $pbvn_is_tax && $pbvn_term ) : ?>
				<span class="sep">/</span>
				<span><?php echo esc_html( $pbvn_term->name ); ?></span>
			<?php endif; ?>
		</nav>
	</div>

	<section class="sub-header">
		<h2 class="sub-tit"><?php echo esc_html( $pbvn_title ); ?></h2>
		<div class="sub-desc"><?php echo esc_html( $pbvn_desc ); ?></div>
	</section>

	<div class="pbvn-container">
		<!-- Thanh lọc nhanh 11 nhóm danh mục -->
		<div class="pbvn-filter" role="navigation" aria-label="Lọc theo danh mục sản phẩm">
			<a class="pbvn-pill <?php echo '' === $pbvn_init_cat ? 'is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>" data-pbvn-cat="">Tất cả</a>
			<?php foreach ( $pbvn_cats as $pbvn_slug => $pbvn_cat ) : ?>
				<a class="pbvn-pill <?php echo ( $pbvn_init_cat === $pbvn_slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( posbank_vn_product_cat_link( $pbvn_slug ) ); ?>" data-pbvn-cat="<?php echo esc_attr( $pbvn_slug ); ?>">
					<?php echo esc_html( $pbvn_cat['name'] ); ?>
				</a>
			<?php endforeach; ?>
		</div>

		<!-- Bộ lọc AJAX kết hợp 4 tiêu chí -->
		<form id="pbvn-product-filter-form" class="pbvn-filter-bar" method="get" action="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>">
			<div class="pbvn-filter-controls">
				<div class="pbvn-filter-field">
					<label for="pbvn-filter-cat">Danh mục</label>
					<select id="pbvn-filter-cat" name="cat">
						<option value="">Tất cả danh mục</option>
						<?php foreach ( $pbvn_cats as $pbvn_slug => $pbvn_cat ) : ?>
							<option value="<?php echo esc_attr( $pbvn_slug ); ?>" <?php selected( $pbvn_init_cat, $pbvn_slug ); ?>><?php echo esc_html( $pbvn_cat['name'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="pbvn-filter-field">
					<label for="pbvn-filter-series">Dòng sản phẩm (Series)</label>
					<select id="pbvn-filter-series" name="series">
						<option value="">Tất cả Series</option>
						<?php foreach ( $pbvn_series_terms as $pbvn_st ) : ?>
							<option value="<?php echo esc_attr( $pbvn_st->slug ); ?>" <?php selected( $pbvn_init_series, $pbvn_st->slug ); ?>><?php echo esc_html( $pbvn_st->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="pbvn-filter-field">
					<label for="pbvn-filter-os">Hệ điều hành</label>
					<select id="pbvn-filter-os" name="os">
						<option value="">Tất cả HĐH</option>
						<?php foreach ( $pbvn_os_terms as $pbvn_ot ) : ?>
							<option value="<?php echo esc_attr( $pbvn_ot->slug ); ?>" <?php selected( $pbvn_init_os, $pbvn_ot->slug ); ?>><?php echo esc_html( $pbvn_ot->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="pbvn-filter-field is-grow">
					<label for="pbvn-filter-kw">Từ khóa / Mã model</label>
					<input type="search" id="pbvn-filter-kw" name="kw" value="<?php echo esc_attr( $pbvn_init_kw ); ?>" placeholder="Tìm tên sản phẩm, mã model (VD: FORGED 1560)..."/>
				</div>

				<div class="pbvn-filter-actions">
					<button type="submit" class="pbvn-btn pbvn-btn-primary pbvn-btn-sm">Lọc</button>
					<button type="button" id="pbvn-filter-reset" class="pbvn-btn pbvn-btn-ghost pbvn-btn-sm pbvn-filter-reset" <?php echo $pbvn_has_filter ? '' : 'hidden'; ?>>Xóa bộ lọc</button>
				</div>
			</div>
		</form>

		<div class="pbvn-filter-meta">
			<span id="pbvn-result-count">
				<?php echo esc_html( 'Hiển thị ' . (int) $pbvn_initial_grid['found_posts'] . ' sản phẩm' ); ?>
			</span>
			<span id="pbvn-loading-indicator" class="pbvn-loading-indicator" hidden>Đang tải...</span>
		</div>

		<div id="pbvn-product-results" class="pbvn-product-results" aria-live="polite">
			<?php echo $pbvn_initial_grid['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Đã escape bên trong posbank_vn_render_product_grid(). ?>
		</div>
	</div>

	<?php if ( ! empty( $pbvn_catalog ) ) : ?>
		<div id="pbvn-catalog-showcase" <?php echo $pbvn_hide_showcase ? 'hidden' : ''; ?>>
			<div class="pbvn-container" style="margin-top:32px;">
				<div class="pbvn-section-head">
					<span class="pbvn-kicker">Danh mục tổng quan POSBANK</span>
					<h2>Các dòng thiết bị phần cứng chính hãng</h2>
				</div>
			</div>
			<section class="all-list-wrap">
				<ul>
					<?php foreach ( $pbvn_catalog as $pbvn_item ) : ?>
						<li>
							<div class="pic">
								<img src="<?php echo esc_url( $pbvn_asset . $pbvn_item['image'] ); ?>" alt="<?php echo esc_attr( $pbvn_item['title'] ); ?>" loading="lazy"/>
							</div>
							<div class="cont">
								<div class="cate"><?php echo esc_html( $pbvn_item['category'] ); ?></div>
								<div class="tit no-translate <?php echo ! empty( $pbvn_item['extra_cls'] ) ? esc_attr( $pbvn_item['extra_cls'] ) : ''; ?>" translate="no">
									<?php echo esc_html( $pbvn_item['title'] ); ?>
								</div>
								<ul>
									<?php foreach ( $pbvn_item['models'] as $pbvn_model ) : ?>
										<?php $pbvn_res = posbank_vn_resolve_model_link( $pbvn_model ); ?>
										<li>
											<a class="no-translate" translate="no" href="<?php echo esc_url( $pbvn_res['url'] ); ?>"><?php echo esc_html( $pbvn_model ); ?></a>
											<a class="viewer-btn" href="<?php echo esc_url( $pbvn_res['url'] ); ?>"><?php echo $pbvn_res['is_post'] ? 'Xem chi tiết →' : 'Báo giá →'; ?></a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		</div>
	<?php endif; ?>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Bạn cần tư vấn chọn thiết bị POSBANK?</h2>
			<p>Đội ngũ Multimex Việt Nam sẵn sàng tư vấn cấu hình, báo giá và phương án triển khai phù hợp với mô hình kinh doanh của bạn.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
