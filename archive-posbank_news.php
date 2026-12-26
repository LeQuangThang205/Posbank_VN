<?php
/**
 * Danh sách Tin tức & Sự kiện POSBANK Việt Nam — chuẩn 1:1 posbank.com/marketing/news-list.php.
 * Hiển thị 4 bài/trang với thanh phân trang đầy đủ (11 trang / 42 sự kiện chính gốc).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

$pbvn_is_tax   = is_tax( 'posbank_news_cat' );
$pbvn_term     = $pbvn_is_tax ? get_queried_object() : null;
$pbvn_cur_slug = ( $pbvn_is_tax && $pbvn_term ) ? $pbvn_term->slug : '';

$pbvn_page_title = ( $pbvn_is_tax && $pbvn_term )
	? $pbvn_term->name . ' – Tin tức & Sự kiện POSBANK Việt Nam'
	: 'Tin tức & Sự kiện – POSBANK Việt Nam';
$pbvn_page_desc  = 'Chúng tôi hướng tới trở thành doanh nghiệp uy tín và được tin cậy hàng đầu trong lĩnh vực Bán lẻ, Nhà hàng và Khách sạn, đồng hành cùng khách hàng bằng các sản phẩm và dịch vụ vượt trội.';

$pbvn_paged     = max( 1, (int) get_query_var( 'paged' ) );
$pbvn_max_pages = max( 1, (int) $wp_query->max_num_pages );

$pbvn_cats = get_terms(
	array(
		'taxonomy'   => 'posbank_news_cat',
		'hide_empty' => true,
	)
);
if ( is_wp_error( $pbvn_cats ) ) {
	$pbvn_cats = array();
}

posbank_vn_head(
	array(
		'title'       => $pbvn_page_title,
		'description' => $pbvn_page_desc,
		'body_class'  => 'pbvn-news pbvn-news-official',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<main class="pbvn-news-official-main">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<?php if ( $pbvn_is_tax && $pbvn_term ) : ?>
				<a href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>">Tin tức &amp; Sự kiện</a>
				<span class="sep">/</span>
				<span><?php echo esc_html( $pbvn_term->name ); ?></span>
			<?php else : ?>
				<span>Tin tức &amp; Sự kiện</span>
			<?php endif; ?>
		</nav>
	</div>

	<section class="sub-header">
		<h1 class="sub-tit">TIN TỨC &amp; SỰ KIỆN</h1>
		<div class="sub-desc">
			Chúng tôi hướng tới trở thành doanh nghiệp uy tín và được tin cậy hàng đầu trong lĩnh vực Bán lẻ, Nhà hàng và Khách sạn<br />
			và làm hài lòng khách hàng bằng các sản phẩm và dịch vụ vượt trội.
		</div>
	</section>

	<section class="sub-page-wrap">
		<ul class="page-tabs">
			<li>
				<a href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>" class="<?php echo '' === $pbvn_cur_slug ? 'on' : ''; ?>">SỰ KIỆN</a>
			</li>
			<?php if ( count( $pbvn_cats ) > 1 ) : ?>
				<?php foreach ( $pbvn_cats as $pbvn_cat ) : ?>
					<?php if ( 'hoat-dong' === $pbvn_cat->slug ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<li>
						<a href="<?php echo esc_url( get_term_link( $pbvn_cat ) ); ?>" class="<?php echo ( $pbvn_cur_slug === $pbvn_cat->slug ) ? 'on' : ''; ?>">
							<?php echo esc_html( mb_strtoupper( $pbvn_cat->name, 'UTF-8' ) ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			<?php endif; ?>
		</ul>

		<div id="page-tab01" class="page-area on">
			<div class="news-list-wrap">
				<ul>
					<?php if ( have_posts() ) : ?>
						<?php
						while ( have_posts() ) :
							the_post();
							$n     = posbank_vn_get_news_data( get_the_ID(), 24 );
							$image = ! empty( $n['image'] ) ? $n['image'] : posbank_vn_asset( 'uploads/news_official/01-nrf-2027.jpg' );
							?>
							<li>
								<div class="pic">
									<a href="<?php echo esc_url( $n['link'] ); ?>" aria-label="<?php echo esc_attr( $n['title'] ); ?>">
										<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $n['title'] ); ?>" decoding="async"/>
									</a>
								</div>
								<div class="cont">
									<div class="tit">
										<a href="<?php echo esc_url( $n['link'] ); ?>"><?php echo esc_html( $n['title'] ); ?></a>
									</div>
									<div class="desc"><?php echo esc_html( $n['excerpt'] ); ?></div>
									<div class="etc">
										<a class="pbvn-news-readmore-btn" href="<?php echo esc_url( $n['link'] ); ?>">Đọc thêm</a>
									</div>
								</div>
							</li>
							<?php
						endwhile;
						?>
					<?php else : ?>
						<?php
						$pbvn_fallback_news = function_exists( 'posbank_vn_official_news_samples' ) ? posbank_vn_official_news_samples() : array();
						foreach ( $pbvn_fallback_news as $pbvn_item ) :
							$pbvn_img_url = posbank_vn_asset( $pbvn_item['image'] );
							?>
							<li>
								<div class="pic">
									<a href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">
										<img src="<?php echo esc_url( $pbvn_img_url ); ?>" alt="<?php echo esc_attr( $pbvn_item['title'] ); ?>" loading="lazy" decoding="async"/>
									</a>
								</div>
								<div class="cont">
									<div class="tit"><a href="<?php echo esc_url( posbank_vn_quote_url() ); ?>"><?php echo esc_html( $pbvn_item['title'] ); ?></a></div>
									<div class="desc"><?php echo esc_html( $pbvn_item['excerpt'] ); ?></div>
									<div class="etc">
										<a class="pbvn-news-readmore-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Đọc thêm</a>
									</div>
								</div>
							</li>
						<?php endforeach; ?>
					<?php endif; ?>
				</ul>

				<?php if ( $pbvn_max_pages > 1 ) : ?>
					<?php
					// Cửa sổ 5 trang giống 1:1 posbank.com (1-5, 6-10, 11...).
					$pbvn_block_size  = 5;
					$pbvn_block_start = (int) ( floor( ( $pbvn_paged - 1 ) / $pbvn_block_size ) * $pbvn_block_size ) + 1;
					$pbvn_block_end   = min( $pbvn_max_pages, $pbvn_block_start + $pbvn_block_size - 1 );
					$pbvn_prev_page   = max( 1, $pbvn_paged - 1 );
					$pbvn_next_page   = min( $pbvn_max_pages, $pbvn_paged + 1 );
					?>
					<nav class="paging-wrap" aria-label="Phân trang Tin tức và Sự kiện">
						<a href="<?php echo esc_url( get_pagenum_link( 1 ) ); ?>" class="first<?php echo 1 === $pbvn_paged ? ' is-disabled' : ''; ?>" aria-label="Trang đầu">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg>
						</a>
						<a href="<?php echo esc_url( get_pagenum_link( $pbvn_prev_page ) ); ?>" class="prev<?php echo 1 === $pbvn_paged ? ' is-disabled' : ''; ?>" aria-label="Trang trước">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
						</a>

						<?php for ( $p = $pbvn_block_start; $p <= $pbvn_block_end; $p++ ) : ?>
							<?php if ( $p === $pbvn_paged ) : ?>
								<a href="<?php echo esc_url( get_pagenum_link( $p ) ); ?>" class="on" aria-current="page"><?php echo (int) $p; ?></a>
							<?php else : ?>
								<a href="<?php echo esc_url( get_pagenum_link( $p ) ); ?>"><?php echo (int) $p; ?></a>
							<?php endif; ?>
						<?php endfor; ?>

						<a href="<?php echo esc_url( get_pagenum_link( $pbvn_next_page ) ); ?>" class="next<?php echo $pbvn_paged >= $pbvn_max_pages ? ' is-disabled' : ''; ?>" aria-label="Trang sau">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
						</a>
						<a href="<?php echo esc_url( get_pagenum_link( $pbvn_max_pages ) ); ?>" class="last<?php echo $pbvn_paged >= $pbvn_max_pages ? ' is-disabled' : ''; ?>" aria-label="Trang cuối">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="13 17 18 12 13 7"/><polyline points="6 17 11 12 6 7"/></svg>
						</a>
					</nav>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Bạn đang tìm giải pháp phần cứng POSBANK cho dự án?</h2>
			<p>Liên hệ Multimex Việt Nam — nhà phân phối chính thức POSBANK tại Việt Nam để nhận tư vấn cấu hình và báo giá.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
