<?php
/**
 * Chi tiết tin tức / dự án POSBANK Việt Nam.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_top = posbank_vn_get_news_data( get_the_ID(), 40 );

posbank_vn_head(
	array(
		'title'       => get_the_title() . ' – Tin tức POSBANK',
		'description' => $pbvn_top['excerpt'],
		'body_class'  => 'pbvn-news-single-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );

while ( have_posts() ) :
	the_post();
	$n = posbank_vn_get_news_data( get_the_ID(), 40 );
	?>
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>">Tin tức</a>
			<span class="sep">/</span>
			<span><?php echo esc_html( $n['title'] ); ?></span>
		</nav>

		<article class="pbvn-news-single">
			<div class="pbvn-news-meta">
				<?php if ( ! empty( $n['cat_name'] ) ) : ?>
					<span class="pbvn-news-cat"><?php echo esc_html( $n['cat_name'] ); ?></span>
				<?php endif; ?>
				<span><?php echo esc_html( $n['date'] ); ?></span>
			</div>
			<h1><?php echo esc_html( $n['title'] ); ?></h1>

			<?php if ( ! empty( $n['image'] ) ) : ?>
				<figure class="pbvn-news-cover">
					<img src="<?php echo esc_url( $n['image'] ); ?>" alt="<?php echo esc_attr( $n['title'] ); ?>"/>
				</figure>
			<?php endif; ?>

			<div class="pbvn-article-content">
				<?php echo wp_kses_post( $n['content'] ); ?>
			</div>

			<a class="pbvn-back-link" href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>">← Quay lại danh sách tin tức</a>
		</article>
	</div>

	<?php
	$pbvn_related = new WP_Query(
		array(
			'post_type'           => 'posbank_news',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $pbvn_related->have_posts() ) :
		?>
		<section class="pbvn-section is-soft">
			<div class="pbvn-container">
				<div class="pbvn-section-head">
					<span class="pbvn-kicker">Tin tức khác</span>
					<h2>Bài viết liên quan</h2>
				</div>
				<div class="pbvn-news-grid" style="padding-bottom:0;">
					<?php
					while ( $pbvn_related->have_posts() ) {
						$pbvn_related->the_post();
						posbank_vn_render_news_card( get_the_ID() );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;
?>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần thêm thông tin hoặc báo giá sản phẩm POSBANK?</h2>
			<p>Liên hệ Multimex Việt Nam – nhà phân phối chính thức POSBANK tại Việt Nam.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
