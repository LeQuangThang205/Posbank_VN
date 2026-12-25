<?php
/**
 * Template Name: POSBANK VN – Trung tâm tải về
 * Description: Trang Trung tâm tải về (Catalogue, Datasheet, Firmware & Drivers, Images, Manuals & Guides) với bộ lọc AJAX phụ thuộc 3 cấp.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Đọc tham số bộ lọc khởi đầu (hỗ trợ share link & F5 giữ trạng thái).
$pbvn_init_type       = isset( $_GET['type'] ) ? sanitize_title( wp_unslash( $_GET['type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_cat        = isset( $_GET['cat'] ) ? sanitize_title( wp_unslash( $_GET['cat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_product_id = isset( $_GET['product_id'] ) ? absint( $_GET['product_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_kw         = isset( $_GET['kw'] ) ? sanitize_text_field( wp_unslash( $_GET['kw'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$pbvn_init_paged      = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$pbvn_has_filter = ( '' !== $pbvn_init_type || '' !== $pbvn_init_cat || $pbvn_init_product_id > 0 || '' !== $pbvn_init_kw );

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

$pbvn_initial_table = posbank_vn_render_downloads_table(
	array(
		'type'       => $pbvn_init_type,
		'cat'        => $pbvn_init_cat,
		'product_id' => $pbvn_init_product_id,
		'kw'         => $pbvn_init_kw,
		'paged'      => $pbvn_init_paged,
		'per_page'   => 10,
	)
);

posbank_vn_head(
	array(
		'title'       => 'Trung tâm tải về – POSBANK Việt Nam',
		'description' => 'Tải ấn phẩm giới thiệu, thông số kỹ thuật, trình điều khiển, phần mềm, hình ảnh và tài liệu hướng dẫn chính hãng POSBANK tại Việt Nam.',
		'body_class'  => 'pbvn-download-center',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Hỗ trợ</span>
		<h1>Trung tâm tải về</h1>
		<p>Tra cứu và tải trực tiếp ấn phẩm giới thiệu, tài liệu thông số kỹ thuật, trình điều khiển, phần mềm hệ thống, hình ảnh sản phẩm và hướng dẫn sử dụng chính hãng POSBANK theo đúng danh mục và dòng thiết bị.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( home_url( '/ho-tro/' ) ); ?>">Hỗ trợ</a>
		<span class="sep">/</span>
		<span>Trung tâm tải về</span>
	</nav>
</div>

<section class="pbvn-section pbvn-dl-section">
	<div class="pbvn-container">
		<!-- Bộ lọc AJAX phụ thuộc 3 cấp + Từ khóa -->
		<form id="pbvn-download-filter-form" class="pbvn-filter-bar pbvn-dl-filter-bar" method="get" action="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">
			<div class="pbvn-filter-controls pbvn-dl-controls">
				<div class="pbvn-filter-field">
					<label for="pbvn-dl-type">1. Loại tài liệu</label>
					<select id="pbvn-dl-type" name="type">
						<option value="">Tất cả loại tài liệu</option>
						<?php foreach ( $pbvn_dl_types as $pbvn_t ) : ?>
							<option value="<?php echo esc_attr( $pbvn_t->slug ); ?>" <?php selected( $pbvn_init_type, $pbvn_t->slug ); ?>><?php echo esc_html( $pbvn_t->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="pbvn-filter-field">
					<label for="pbvn-dl-cat">2. Danh mục sản phẩm</label>
					<select id="pbvn-dl-cat" name="cat">
						<option value="">Tất cả danh mục</option>
						<?php foreach ( $pbvn_cats as $pbvn_slug => $pbvn_cat ) : ?>
							<option value="<?php echo esc_attr( $pbvn_slug ); ?>" <?php selected( $pbvn_init_cat, $pbvn_slug ); ?>><?php echo esc_html( $pbvn_cat['name'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="pbvn-filter-field">
					<label for="pbvn-dl-product">3. Tên sản phẩm / Mã máy</label>
					<select id="pbvn-dl-product" name="product_id">
						<option value="">Tất cả sản phẩm</option>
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

				<div class="pbvn-filter-field is-grow">
					<label for="pbvn-dl-kw">Từ khóa / Phiên bản</label>
					<input type="search" id="pbvn-dl-kw" name="kw" value="<?php echo esc_attr( $pbvn_init_kw ); ?>" placeholder="Tìm tên tài liệu, phiên bản (VD: v2.1, trình điều khiển)..."/>
				</div>

				<div class="pbvn-filter-actions">
					<button type="submit" class="pbvn-btn pbvn-btn-primary pbvn-btn-sm">Lọc</button>
					<button type="button" id="pbvn-dl-reset" class="pbvn-btn pbvn-btn-ghost pbvn-btn-sm" <?php echo $pbvn_has_filter ? '' : 'hidden'; ?>>Xóa bộ lọc</button>
				</div>
			</div>
		</form>

		<div class="pbvn-filter-meta">
			<span id="pbvn-dl-count">
				<?php echo esc_html( 'Hiển thị ' . (int) $pbvn_initial_table['total'] . ' tài liệu' ); ?>
			</span>
			<span id="pbvn-dl-loading" class="pbvn-loading-indicator" hidden>Đang tải...</span>
		</div>

		<div id="pbvn-dl-results" class="pbvn-product-results" aria-live="polite">
			<?php echo $pbvn_initial_table['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Đã escape bên trong posbank_vn_render_downloads_table(). ?>
		</div>
	</div>
</section>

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
