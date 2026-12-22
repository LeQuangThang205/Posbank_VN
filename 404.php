<?php
/**
 * Trang 404 POSBANK Việt Nam.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

posbank_vn_head(
	array(
		'title'       => 'Không tìm thấy trang (404)',
		'description' => 'Trang bạn tìm không tồn tại hoặc đã được di chuyển.',
		'body_class'  => 'pbvn-404',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">Lỗi 404</span>
		<h1>Không tìm thấy trang</h1>
		<p>Đường dẫn bạn truy cập không tồn tại hoặc đã được thay đổi. Vui lòng quay lại trang chủ hoặc chọn danh mục bên dưới.</p>
	</div>
</section>

<section class="pbvn-section">
	<div class="pbvn-container pbvn-prose">
		<p>Bạn có thể truy cập nhanh các trang chính của POSBANK Việt Nam:</p>
		<div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:20px;">
			<a class="pbvn-btn pbvn-btn-primary" href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Về trang chủ</a>
			<a class="pbvn-btn pbvn-btn-outline" href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>">Danh mục sản phẩm</a>
			<a class="pbvn-btn pbvn-btn-ghost" href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>">Tin tức &amp; Dự án</a>
			<a class="pbvn-btn pbvn-btn-ghost" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Liên hệ Multimex</a>
		</div>
	</div>
</section>

<?php
posbank_vn_site_footer();
