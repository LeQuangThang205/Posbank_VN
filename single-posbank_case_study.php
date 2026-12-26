<?php
/**
 * Chi tiết Dự án tiêu biểu (posbank_case_study) — chuẩn 1:1 posbank.com/marketing/case-view.php.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_top = posbank_vn_get_case_study_data( get_the_ID(), 35 );

posbank_vn_head(
	array(
		'title'       => get_the_title() . ' – Dự án tiêu biểu POSBANK',
		'description' => ! empty( $pbvn_top['excerpt'] ) ? $pbvn_top['excerpt'] : 'Dự án triển khai thiết bị POSBANK chính hãng.',
		'body_class'  => 'pbvn-case-single-page pbvn-case-official',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );

while ( have_posts() ) :
	the_post();
	$post_id   = get_the_ID();
	$cs        = posbank_vn_get_case_study_data( $post_id, 35 );
	$prev_post = get_previous_post();
	$next_post = get_next_post();
	?>
	<main class="pbvn-case-official-main">
		<div class="pbvn-container">
			<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
				<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
				<span class="sep">/</span>
				<a href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">Dự án tiêu biểu</a>
				<span class="sep">/</span>
				<span><?php echo esc_html( $cs['title'] ); ?></span>
			</nav>
		</div>

		<section class="sub-header">
			<div class="sub-tit">DỰ ÁN TIÊU BIỂU</div>
			<div class="sub-desc">
				Chúng tôi mang đến các sản phẩm và dịch vụ tốt nhất cho khách hàng với chuyên môn sâu rộng<br />
				trong các giải pháp thiết bị POS và Kiosk tự phục vụ.
			</div>
		</section>

		<section class="sub-page-wrap">
			<article class="view-page-wrap">
				<div class="vpw-header">
					<div class="tit">
						<span>Chủ đề</span>
						<h1><?php echo esc_html( $cs['title'] ); ?></h1>
					</div>
					<ul>
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
							<span><?php echo esc_html( $cs['date'] ); ?></span>
						</li>
					</ul>
				</div>

				<div class="vpw-cont">
					<?php if ( ! empty( $cs['hero_image'] ) ) : ?>
						<div class="pic-item">
							<img src="<?php echo esc_url( $cs['hero_image'] ); ?>" alt="<?php echo esc_attr( $cs['title'] ); ?>" decoding="async"/>
						</div>
					<?php endif; ?>

					<div class="pbvn-case-dl-wrap">
						<?php echo wp_kses_post( $cs['content'] ); ?>
					</div>
				</div>

				<div class="list-ft-wrap">
					<?php if ( $prev_post instanceof WP_Post ) : ?>
						<a class="btn-page-prev" href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
							<span>Bài cũ hơn</span>
						</a>
					<?php else : ?>
						<span class="pbvn-vpw-spacer"></span>
					<?php endif; ?>

					<a class="btn-page-list" href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">
						<span>Danh sách</span>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
					</a>

					<?php if ( $next_post instanceof WP_Post ) : ?>
						<a class="btn-page-next" href="<?php echo esc_url( get_permalink( $next_post ) ); ?>">
							<span>Bài mới hơn</span>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
						</a>
					<?php else : ?>
						<span class="pbvn-vpw-spacer"></span>
					<?php endif; ?>
				</div>
			</article>
		</section>
	</main>
	<?php
endwhile;
?>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Muốn triển khai giải pháp tương tự cho doanh nghiệp?</h2>
			<p>Liên hệ Multimex Việt Nam — nhà phân phối chính thức POSBANK tại Việt Nam để nhận tư vấn cấu hình và báo giá.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
