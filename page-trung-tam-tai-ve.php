<?php
/**
 * Template Name: POSBANK VN – Trung tâm tải về
 * Description: Bản dựng chuẩn 1:1 theo https://posbank.com/support/download-list.php (nút Danh mục tải Catalogue 2026 POSBANK + bộ lọc AJAX phụ thuộc 3 cấp, chỉ hiện kết quả sau khi chọn tùy chọn).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_asset         = posbank_vn_asset();
$pbvn_catalogue_url = 'https://cdn.posbank.com/uploads/catalogue/2026%20POSBANK%20Catalogue-3Q.pdf';

// Đọc tham số bộ lọc khởi đầu (hỗ trợ share link & F5 giữ trạng thái).
$pbvn_init_type       = isset( $_GET['type'] ) ? sanitize_title( wp_unslash( $_GET['type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_cat        = isset( $_GET['cat'] ) ? sanitize_title( wp_unslash( $_GET['cat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_product_id = isset( $_GET['product_id'] ) ? absint( $_GET['product_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_paged      = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$pbvn_has_filter = ( '' !== $pbvn_init_type || '' !== $pbvn_init_cat || $pbvn_init_product_id > 0 );

$pbvn_dl_types = get_terms(
	array(
		'taxonomy'   => 'posbank_download_type',
		'hide_empty' => false,
	)
);
if ( is_wp_error( $pbvn_dl_types ) ) {
	$pbvn_dl_types = array();
}

$pbvn_cats     = posbank_vn_product_categories();
$pbvn_products = posbank_vn_get_products_for_download_filter( $pbvn_init_cat );

$pbvn_empty_prompt_html = '<section class="download-result-wrap"><table><colgroup><col class="mh" width="100"/><col width=""/><col width="140"/><col width="140"/></colgroup><tr><th class="mh">STT</th><th>Tài liệu</th><th colspan="2">Ngày cập nhật</th></tr><tr><td colspan="4" class="empty" style="text-align:center;height:200px;vertical-align:middle;font-size:18px;color:#666666;">Vui lòng chọn tùy chọn trước.</td></tr></table></section>';

$pbvn_initial_table = array(
	'html'  => $pbvn_empty_prompt_html,
	'total' => 0,
);
if ( $pbvn_has_filter ) {
	$pbvn_initial_table = posbank_vn_render_downloads_table(
		array(
			'type'       => $pbvn_init_type,
			'cat'        => $pbvn_init_cat,
			'product_id' => $pbvn_init_product_id,
			'kw'         => '',
			'paged'      => $pbvn_init_paged,
			'per_page'   => 10,
		)
	);
}

posbank_vn_head(
	array(
		'title'       => 'Trung tâm tải xuống – POSBANK Việt Nam',
		'description' => 'Tải Catalogue 2026 POSBANK, Datasheet thông số kỹ thuật, trình điều khiển (Driver/Firmware), hình ảnh và tài liệu hướng dẫn chính hãng POSBANK tại Việt Nam.',
		'body_class'  => 'pbvn-download-center pbvn-download-official',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( home_url( '/ho-tro/' ) ); ?>">Hỗ trợ</a>
			<span class="sep">/</span>
			<span>Trung tâm tải xuống</span>
		</nav>
	</div>

	<section class="sub-header pbvn-dl-sub-header">
		<h1 class="sub-tit">TRUNG TÂM TẢI XUỐNG</h1>
		<div class="sub-desc">POSBANK cung cấp các nguồn lực hỗ trợ khách hàng và tài liệu tải xuống từ trang web của chúng tôi.<br/>Để được hỗ trợ, hãy chọn sản phẩm và các tùy chọn.</div>
		<div class="pbvn-catalogue-cta-wrap">
			<a class="pbvn-catalogue-btn" href="<?php echo esc_url( $pbvn_catalogue_url ); ?>" target="_blank" rel="noopener noreferrer">
				<span>Danh mục</span>
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/common/catalogue_download_img.png' ); ?>" alt="Tải Catalogue POSBANK 2026" width="30" height="30"/>
			</a>
		</div>
	</section>

	<section class="download-form-wrap pbvn-dl-official-form">
		<form id="pbvn-download-filter-form" class="form-item pbvn-dl-official-row" method="get" action="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">
			<div class="pbvn-dl-select-wrap">
				<label class="screen-reader-text" for="pbvn-dl-type">Loại tài liệu</label>
				<select id="pbvn-dl-type" name="type" class="select">
					<option value="">Loại tài liệu</option>
					<?php foreach ( $pbvn_dl_types as $pbvn_t ) : ?>
						<option value="<?php echo esc_attr( $pbvn_t->slug ); ?>" <?php selected( $pbvn_init_type, $pbvn_t->slug ); ?>><?php echo esc_html( $pbvn_t->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="pbvn-dl-select-wrap">
				<label class="screen-reader-text" for="pbvn-dl-cat">Danh mục sản phẩm</label>
				<select id="pbvn-dl-cat" name="cat" class="select">
					<option value="">Danh mục sản phẩm</option>
					<?php foreach ( $pbvn_cats as $pbvn_slug => $pbvn_cat ) : ?>
						<option value="<?php echo esc_attr( $pbvn_slug ); ?>" <?php selected( $pbvn_init_cat, $pbvn_slug ); ?>><?php echo esc_html( $pbvn_cat['name'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="pbvn-dl-select-wrap">
				<label class="screen-reader-text" for="pbvn-dl-product">Tên sản phẩm</label>
				<select id="pbvn-dl-product" name="product_id" class="select">
					<option value="">Tên sản phẩm</option>
					<?php foreach ( $pbvn_products as $pbvn_p ) : ?>
						<?php
						$pbvn_label = $pbvn_p['title'];
						if ( '' !== $pbvn_p['model'] && false === stripos( $pbvn_label, $pbvn_p['model'] ) ) {
							$pbvn_label .= ' (' . $pbvn_p['model'] . ')';
						}
						?>
						<option value="<?php echo (int) $pbvn_p['id']; ?>" <?php selected( $pbvn_init_product_id, (int) $pbvn_p['id'] ); ?>><?php echo esc_html( $pbvn_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<button type="submit" class="pbvn-dl-search-btn" aria-label="Tìm kiếm tài liệu" title="Tìm kiếm tài liệu">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<circle cx="11" cy="11" r="7.5"></circle>
					<line x1="20.5" y1="20.5" x2="16.4" y2="16.4"></line>
				</svg>
			</button>
		</form>
	</section>

	<section class="pbvn-section pbvn-dl-section pbvn-dl-results-section">
		<div class="pbvn-container">
			<div class="pbvn-filter-meta" id="pbvn-dl-meta" <?php echo $pbvn_has_filter ? '' : 'hidden'; ?>>
				<span id="pbvn-dl-count">
					<?php echo $pbvn_has_filter ? esc_html( 'Hiển thị ' . (int) $pbvn_initial_table['total'] . ' tài liệu' ) : ''; ?>
				</span>
				<button type="button" id="pbvn-dl-reset" class="pbvn-btn pbvn-btn-ghost pbvn-btn-sm" <?php echo $pbvn_has_filter ? '' : 'hidden'; ?>>Xóa bộ lọc</button>
				<span id="pbvn-dl-loading" class="pbvn-loading-indicator" hidden>Đang tải...</span>
			</div>

			<div id="pbvn-dl-results" class="pbvn-product-results" aria-live="polite" data-empty-prompt="<?php echo esc_attr( $pbvn_empty_prompt_html ); ?>">
				<?php echo $pbvn_initial_table['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Đã escape bên trong posbank_vn_render_downloads_table(). ?>
			</div>
		</div>
	</section>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Không tìm thấy trình điều khiển hoặc tài liệu phù hợp?</h2>
			<p>Gửi mã máy và số sê-ri (S/N) cho đội ngũ kỹ thuật Multimex Việt Nam để nhận đúng bộ cài đặt chuẩn hãng.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_tech_support_url() ); ?>">Liên hệ kỹ thuật</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
