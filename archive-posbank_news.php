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
	<nav class="pbvn-crumbs" aria-label="Breadcrumb">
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
		$pbvn_fallback_news = array(
			array(
				'cat'     => 'Tin tức',
				'date'    => '12/2026',
				'title'   => 'Multimex Việt Nam phân phối chính thức giải pháp POSBANK tại Việt Nam',
				'excerpt' => 'POSBANK đồng hành cùng Multimex Việt Nam cung cấp các dòng máy POS, Kiosk tự phục vụ và KDS chính hãng cùng dịch vụ bảo hành tại Hà Nội, TP.HCM và Đà Nẵng.',
				'image'   => posbank_vn_vn_asset( 'img/vn-activity-1.jpg' ),
			),
			array(
				'cat'     => 'Dự án',
				'date'    => '12/2026',
				'title'   => 'Triển khai hệ thống hiển thị bếp KDS & POS cho chuỗi F&B',
				'excerpt' => 'Thiết bị KDS chuẩn chống bụi nước IP54 kết hợp máy POS FORGED và MAZIC PRIME giúp tối ưu quy trình order – chế biến tại nhà hàng, quán cà phê.',
				'image'   => posbank_vn_vn_asset( 'img/vn-activity-2.jpg' ),
			),
			array(
				'cat'     => 'Sản phẩm',
				'date'    => '12/2026',
				'title'   => 'Kiosk MAZIC K & BIGPOS – Giải pháp tự phục vụ thế hệ mới',
				'excerpt' => 'Thiết kế hiện đại, màn hình cảm ứng đa điểm 15.6" đến 27" cùng tùy chọn tích hợp máy in, đầu đọc mã vạch 2D và thanh toán không tiền mặt.',
				'image'   => posbank_vn_vn_asset( 'img/vn-activity-3.jpg' ),
			),
			array(
				'cat'     => 'Hoạt động',
				'date'    => '12/2026',
				'title'   => 'POSBANK giới thiệu hệ sinh thái Embedded IoT & MDM PCCL',
				'excerpt' => 'Mở rộng giải pháp phần cứng nhúng công nghiệp (PMC BOX, CR Box, Panel PC) và phần mềm quản trị thiết bị Android tập trung cho doanh nghiệp bán lẻ.',
				'image'   => posbank_vn_asset( 'uploads/news_th/Newsroom_NRF%202027.jpg' ),
			),
		);
		?>
		<div class="pbvn-news-grid">
			<?php foreach ( $pbvn_fallback_news as $pbvn_item ) : ?>
				<article class="pbvn-news-card">
					<a class="pbvn-news-thumb" href="<?php echo esc_url( home_url( '/lien-he/#bao-gia' ) ); ?>">
						<img src="<?php echo esc_url( $pbvn_item['image'] ); ?>" alt="<?php echo esc_attr( $pbvn_item['title'] ); ?>" loading="lazy"/>
					</a>
					<div class="pbvn-news-body">
						<div class="pbvn-news-meta">
							<span class="pbvn-news-cat"><?php echo esc_html( $pbvn_item['cat'] ); ?></span>
							<span><?php echo esc_html( $pbvn_item['date'] ); ?></span>
						</div>
						<h3><a href="<?php echo esc_url( home_url( '/lien-he/#bao-gia' ) ); ?>"><?php echo esc_html( $pbvn_item['title'] ); ?></a></h3>
						<p><?php echo esc_html( $pbvn_item['excerpt'] ); ?></p>
						<a class="pbvn-news-more" href="<?php echo esc_url( home_url( '/lien-he/#bao-gia' ) ); ?>">Tìm hiểu thêm →</a>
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
		<a class="pbvn-btn" href="<?php echo esc_url( home_url( '/lien-he/#bao-gia' ) ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
