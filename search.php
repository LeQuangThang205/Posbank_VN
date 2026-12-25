<?php
/**
 * Trang kết quả tìm kiếm toàn trang POSBANK Việt Nam.
 * Hỗ trợ: posbank_product (kèm mã model), posbank_news, posbank_case_study,
 * posbank_faq, posbank_download, post, page.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_query = get_search_query();

$pbvn_type_labels = array(
	'posbank_product'    => 'Sản phẩm',
	'posbank_news'       => 'Tin tức',
	'posbank_case_study' => 'Dự án',
	'posbank_faq'        => 'Câu hỏi thường gặp',
	'posbank_download'   => 'Tài liệu tải về',
	'page'               => 'Trang thông tin',
	'post'               => 'Bài viết',
);

posbank_vn_head(
	array(
		'title'       => $pbvn_query ? 'Tìm kiếm: ' . $pbvn_query : 'Tìm kiếm',
		'description' => 'Tìm kiếm sản phẩm, mã máy, tin tức, dự án, câu hỏi thường gặp và tài liệu tải về trên POSBANK Việt Nam.',
		'body_class'  => 'pbvn-search',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Tìm kiếm</span>
		<h1><?php echo $pbvn_query ? 'Kết quả cho: “' . esc_html( $pbvn_query ) . '”' : 'Tìm kiếm sản phẩm &amp; thông tin'; ?></h1>
		<form class="pbvn-search-bar" role="search" method="get" action="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">
			<input type="search" name="s" value="<?php echo esc_attr( $pbvn_query ); ?>" placeholder="Nhập tên sản phẩm, mã máy, tin tức, câu hỏi thường gặp, tài liệu..." aria-label="Từ khóa tìm kiếm"/>
			<button type="submit" class="pbvn-btn pbvn-btn-primary">Tìm kiếm</button>
		</form>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<span>Tìm kiếm</span>
	</nav>

	<?php if ( have_posts() ) : ?>
		<div class="pbvn-products-grid" style="padding-top:28px;">
			<?php
			while ( have_posts() ) :
				the_post();
				$pbvn_id    = get_the_ID();
				$pbvn_type  = get_post_type();
				$pbvn_label = isset( $pbvn_type_labels[ $pbvn_type ] ) ? $pbvn_type_labels[ $pbvn_type ] : 'Nội dung';

				if ( 'posbank_product' === $pbvn_type ) {
					posbank_vn_render_product_card( $pbvn_id );
				} elseif ( 'posbank_news' === $pbvn_type ) {
					posbank_vn_render_news_card( $pbvn_id );
				} else {
					$pbvn_item_url = get_permalink( $pbvn_id );
					$pbvn_cta      = 'Xem chi tiết →';
					$pbvn_ext      = false;

					if ( 'posbank_download' === $pbvn_type ) {
						$dl_url = posbank_vn_get_download_url( $pbvn_id );
						if ( '' !== $dl_url ) {
							$pbvn_item_url = $dl_url;
							$pbvn_cta      = 'Tải tài liệu →';
							$pbvn_ext      = true;
						} else {
							$pbvn_item_url = home_url( '/trung-tam-tai-ve/' );
							$pbvn_cta      = 'Xem Trung tâm tải về →';
						}
					} elseif ( 'posbank_faq' === $pbvn_type ) {
						$pbvn_item_url = home_url( '/faq/' );
						$pbvn_cta      = 'Xem câu hỏi thường gặp →';
					}
					?>
					<article class="pbvn-news-card">
						<div class="pbvn-news-body">
							<div class="pbvn-news-meta">
								<span class="pbvn-news-cat"><?php echo esc_html( $pbvn_label ); ?></span>
								<?php if ( 'posbank_download' === $pbvn_type ) : ?>
									<?php $pbvn_ver = (string) posbank_vn_get_acf_or_meta( $pbvn_id, 'dl_version', '', '' ); ?>
									<?php if ( '' !== $pbvn_ver ) : ?>
										<span>Phiên bản: <?php echo esc_html( $pbvn_ver ); ?></span>
									<?php endif; ?>
								<?php endif; ?>
							</div>
							<h3>
								<a href="<?php echo esc_url( $pbvn_item_url ); ?>" <?php echo $pbvn_ext ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<?php the_title(); ?>
								</a>
							</h3>
							<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ? get_the_excerpt() : get_the_content() ), 24, '…' ) ); ?></p>
							<a class="pbvn-news-more" href="<?php echo esc_url( $pbvn_item_url ); ?>" <?php echo $pbvn_ext ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
								<?php echo esc_html( $pbvn_cta ); ?>
							</a>
						</div>
					</article>
					<?php
				}
			endwhile;
			?>
		</div>
		<?php posbank_vn_pagination(); ?>
	<?php else : ?>
		<div class="pbvn-prose" style="padding:36px 0 64px;">
			<p>Không tìm thấy nội dung phù hợp với từ khóa của bạn. Bạn có thể xem toàn bộ <a href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>">danh mục sản phẩm POSBANK</a>, <a href="<?php echo esc_url( home_url( '/ho-tro/' ) ); ?>">trang hỗ trợ khách hàng</a> hoặc <a href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">liên hệ Multimex</a> để được tư vấn trực tiếp.</p>
		</div>
	<?php endif; ?>
</div>

<?php
posbank_vn_site_footer();
