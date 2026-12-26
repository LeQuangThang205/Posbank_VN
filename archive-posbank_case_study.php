<?php
/**
 * Danh sách Dự án tiêu biểu (/du-an/ và /nganh-hang-du-an/{slug}/) — chuẩn 1:1 posbank.com/marketing/case.php.
 * Hiển thị 5 dự án/trang theo bố cục hàng ngang (ảnh trái, nội dung & nút Đọc thêm bên phải) kèm thanh phân trang 5 trang.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

$pbvn_is_tax   = is_tax( 'posbank_case_industry' );
$pbvn_term     = $pbvn_is_tax ? get_queried_object() : null;
$pbvn_cur_slug = ( $pbvn_is_tax && $pbvn_term ) ? $pbvn_term->slug : '';

$pbvn_page_title = ( $pbvn_is_tax && $pbvn_term )
	? $pbvn_term->name . ' – Dự án tiêu biểu POSBANK'
	: 'Dự án tiêu biểu – POSBANK Việt Nam';
$pbvn_page_desc  = 'Chúng tôi mang đến các sản phẩm và dịch vụ tốt nhất cho khách hàng bằng chuyên môn sâu rộng về giải pháp POS và Kiosk.';

$pbvn_paged     = max( 1, (int) get_query_var( 'paged' ) );
$pbvn_max_pages = max( 1, (int) $wp_query->max_num_pages );

posbank_vn_head(
	array(
		'title'       => $pbvn_page_title,
		'description' => $pbvn_page_desc,
		'body_class'  => 'pbvn-case-studies pbvn-case-official',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<main class="pbvn-case-official-main">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<?php if ( $pbvn_is_tax && $pbvn_term ) : ?>
				<a href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">Dự án tiêu biểu</a>
				<span class="sep">/</span>
				<span><?php echo esc_html( $pbvn_term->name ); ?></span>
			<?php else : ?>
				<span>Dự án tiêu biểu</span>
			<?php endif; ?>
		</nav>
	</div>

	<section class="sub-header">
		<h1 class="sub-tit">DỰ ÁN TIÊU BIỂU</h1>
		<div class="sub-desc">
			Chúng tôi mang đến các sản phẩm và dịch vụ tốt nhất cho khách hàng với chuyên môn sâu rộng<br />
			trong các giải pháp thiết bị POS và Kiosk tự phục vụ.
		</div>
	</section>

	<section class="sub-page-wrap" id="anc01">
		<div id="page-tab01" class="page-area on">
			<div class="case-list-wrap">
				<?php if ( have_posts() ) : ?>
					<ul>
						<?php
						while ( have_posts() ) :
							the_post();
							$cs = posbank_vn_get_case_study_data( get_the_ID(), 42 );
							?>
							<li>
								<div class="pic">
									<a href="<?php echo esc_url( $cs['link'] ); ?>" aria-label="<?php echo esc_attr( $cs['title'] ); ?>">
										<img src="<?php echo esc_url( $cs['image'] ); ?>" alt="<?php echo esc_attr( $cs['title'] ); ?>" decoding="async"/>
									</a>
								</div>
								<div class="cont">
									<div class="tit">
										<a href="<?php echo esc_url( $cs['link'] ); ?>"><?php echo esc_html( $cs['title'] ); ?></a>
									</div>
									<div class="desc"><?php echo esc_html( $cs['excerpt'] ); ?></div>
									<div class="etc">
										<div class="date">
											<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
											<span><?php echo esc_html( $cs['date'] ); ?></span>
										</div>
										<a class="pbvn-case-readmore-btn" href="<?php echo esc_url( $cs['link'] ); ?>">Đọc thêm</a>
									</div>
								</div>
							</li>
							<?php
						endwhile;
						?>
					</ul>

					<?php if ( $pbvn_max_pages > 1 ) : ?>
						<?php
						$pbvn_block_size  = 5;
						$pbvn_block_start = (int) ( floor( ( $pbvn_paged - 1 ) / $pbvn_block_size ) * $pbvn_block_size ) + 1;
						$pbvn_block_end   = min( $pbvn_max_pages, $pbvn_block_start + $pbvn_block_size - 1 );
						$pbvn_prev_page   = max( 1, $pbvn_paged - 1 );
						$pbvn_next_page   = min( $pbvn_max_pages, $pbvn_paged + 1 );
						?>
						<nav class="paging-wrap" aria-label="Phân trang Dự án tiêu biểu">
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
				<?php else : ?>
					<ul>
						<li class="nodata">Hiện chưa có dự án nào trong chuyên mục này.</li>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Bạn đang lên kế hoạch triển khai dự án POS / Kiosk?</h2>
			<p>Liên hệ Multimex Việt Nam — nhà phân phối chính thức POSBANK tại Việt Nam để nhận tư vấn cấu hình và báo giá dự án.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url( 'Dự án triển khai' ) ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
