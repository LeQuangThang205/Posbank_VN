<?php
/**
 * Danh sách tin tức / dự án POSBANK Việt Nam.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_is_tax   = is_tax( 'posbank_news_cat' );
$pbvn_term     = $pbvn_is_tax ? get_queried_object() : null;
$pbvn_cur_slug = $pbvn_is_tax && $pbvn_term ? $pbvn_term->slug : '';

if ( $pbvn_is_tax && $pbvn_term ) {
	$pbvn_title = $pbvn_term->name;
	$pbvn_desc  = $pbvn_term->description ? $pbvn_term->description : 'Tin tức, dự án và hoạt động của POSBANK tại Việt Nam – chuyên mục ' . $pbvn_term->name . '.';
} else {
	$pbvn_title = 'Tin tức &amp; Dự án';
	$pbvn_desc  = 'Cập nhật tin tức, dự án triển khai, hoạt động và thông tin sản phẩm mới nhất của POSBANK tại Việt Nam.';
}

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
		'title'       => $pbvn_is_tax ? $pbvn_title . ' – Tin tức POSBANK' : 'Tin tức & Dự án – POSBANK Việt Nam',
		'description' => wp_strip_all_tags( $pbvn_desc ),
		'body_class'  => 'pbvn-news',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Tin tức</span>
		<h1><?php echo wp_kses_post( $pbvn_title ); ?></h1>
		<p><?php echo esc_html( $pbvn_desc ); ?></p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>">Tin tức</a>
		<?php if ( $pbvn_is_tax && $pbvn_term ) : ?>
			<span class="sep">/</span>
			<span><?php echo esc_html( $pbvn_term->name ); ?></span>
		<?php endif; ?>
	</nav>

	<div class="pbvn-filter" role="navigation" aria-label="Lọc theo danh mục tin tức">
		<a class="pbvn-pill <?php echo $pbvn_cur_slug ? '' : 'is-active'; ?>" href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>">Tất cả</a>
		<?php if ( ! empty( $pbvn_cats ) ) : ?>
			<?php foreach ( $pbvn_cats as $pbvn_cat ) : ?>
				<a class="pbvn-pill <?php echo ( $pbvn_cur_slug === $pbvn_cat->slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $pbvn_cat ) ); ?>">
					<?php echo esc_html( $pbvn_cat->name ); ?> <span class="count">(<?php echo (int) $pbvn_cat->count; ?>)</span>
				</a>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>

	<?php if ( have_posts() ) : ?>
		<div class="pbvn-news-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				posbank_vn_render_news_card( get_the_ID() );
			endwhile;
			?>
		</div>
		<?php posbank_vn_pagination(); ?>
	<?php else : ?>
		<?php
		$pbvn_fallback_news = function_exists( 'posbank_vn_official_news_samples' ) ? posbank_vn_official_news_samples() : array();
		?>
		<div class="pbvn-news-grid">
			<?php foreach ( $pbvn_fallback_news as $pbvn_item ) : ?>
				<?php $pbvn_img_url = posbank_vn_asset( $pbvn_item['image'] ); ?>
				<article class="pbvn-news-card">
					<a class="pbvn-news-thumb" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">
						<img src="<?php echo esc_url( $pbvn_img_url ); ?>" alt="<?php echo esc_attr( $pbvn_item['title'] ); ?>" loading="lazy" decoding="async"/>
					</a>
					<div class="pbvn-news-body">
						<div class="pbvn-news-meta">
							<span class="pbvn-news-cat">Sự kiện</span>
							<span><?php echo esc_html( date_i18n( 'd/m/Y', strtotime( $pbvn_item['date'] ) ) ); ?></span>
						</div>
						<h3><a href="<?php echo esc_url( posbank_vn_quote_url() ); ?>"><?php echo esc_html( $pbvn_item['title'] ); ?></a></h3>
						<p><?php echo esc_html( $pbvn_item['excerpt'] ); ?></p>
						<a class="pbvn-news-more" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Đọc thêm</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Bạn đang tìm giải pháp cho dự án của mình?</h2>
			<p>Liên hệ Multimex Việt Nam để được tư vấn thiết bị POSBANK phù hợp với mô hình bán lẻ, nhà hàng, khách sạn.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
