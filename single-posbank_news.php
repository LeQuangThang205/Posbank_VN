<?php
/**
 * Chi tiết Tin tức & Sự kiện POSBANK Việt Nam — chuẩn 1:1 posbank.com/marketing/news-view.php.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_top = posbank_vn_get_news_data( get_the_ID(), 40 );

posbank_vn_head(
	array(
		'title'       => get_the_title() . ' – Tin tức & Sự kiện POSBANK',
		'description' => $pbvn_top['excerpt'],
		'body_class'  => 'pbvn-news-single-page pbvn-news-official',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );

while ( have_posts() ) :
	the_post();
	$n           = posbank_vn_get_news_data( get_the_ID(), 40 );
	$body_images = get_post_meta( get_the_ID(), '_pbvn_news_body_images', true );
	if ( ! is_array( $body_images ) ) {
		$body_images = array();
	}
	$prev_post = get_previous_post();
	$next_post = get_next_post();
	?>
	<main class="pbvn-news-official-main">
		<div class="pbvn-container">
			<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
				<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
				<span class="sep">/</span>
				<a href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>">Tin tức &amp; Sự kiện</a>
				<span class="sep">/</span>
				<span><?php echo esc_html( $n['title'] ); ?></span>
			</nav>
		</div>

		<section class="sub-header">
			<div class="sub-tit">TIN TỨC &amp; SỰ KIỆN</div>
			<div class="sub-desc">
				Chúng tôi hướng tới trở thành doanh nghiệp uy tín và được tin cậy hàng đầu trong lĩnh vực Bán lẻ, Nhà hàng và Khách sạn<br />
				và làm hài lòng khách hàng bằng các sản phẩm và dịch vụ vượt trội.
			</div>
		</section>

		<section class="sub-page-wrap">
			<article class="view-page-wrap">
				<div class="vpw-header">
					<div class="tit">
						<span>Chủ đề</span>
						<h1><?php echo esc_html( $n['title'] ); ?></h1>
					</div>
					<ul>
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
							<span><?php echo esc_html( $n['date'] ); ?></span>
						</li>
					</ul>
				</div>

				<div class="vpw-cont">
					<?php if ( ! empty( $n['image'] ) ) : ?>
						<figure class="pbvn-vpw-cover">
							<img src="<?php echo esc_url( $n['image'] ); ?>" alt="<?php echo esc_attr( $n['title'] ); ?>" decoding="async"/>
						</figure>
					<?php endif; ?>

					<div class="pbvn-vpw-body">
						<?php echo wp_kses_post( $n['content'] ); ?>
					</div>

					<?php if ( ! empty( $body_images ) ) : ?>
						<div class="pbvn-vpw-gallery">
							<?php foreach ( $body_images as $rel_img ) : ?>
								<?php if ( '' !== trim( (string) $rel_img ) ) : ?>
									<figure class="pbvn-vpw-gallery-item">
										<img src="<?php echo esc_url( posbank_vn_asset( $rel_img ) ); ?>" alt="<?php echo esc_attr( $n['title'] ); ?>" loading="lazy" decoding="async"/>
									</figure>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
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

					<a class="btn-page-list" href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>">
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
			<h2>Cần thêm thông tin hoặc báo giá sản phẩm POSBANK?</h2>
			<p>Liên hệ Multimex Việt Nam — nhà phân phối chính thức POSBANK tại Việt Nam.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
