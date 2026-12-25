<?php
/**
 * Template Name: POSBANK VN – Lĩnh vực ứng dụng
 * Description: Giải pháp phần cứng POSBANK tối ưu cho 4 ngành trọng điểm: Bán lẻ, F&B, Khách sạn, Siêu thị.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_all_cats = posbank_vn_product_categories();

$pbvn_industries = array(
	array(
		'slug'     => 'ban-le',
		'kicker'   => 'Bán lẻ',
		'title'    => 'Chuỗi cửa hàng Bán lẻ',
		'desc'     => 'Tối ưu tốc độ thanh toán, nâng tầm thẩm mỹ quầy thu ngân và đồng bộ kết nối máy quét mã vạch, máy in hóa đơn cho chuỗi cửa hàng thời trang, mỹ phẩm, điện máy và nhà thuốc.',
		'cats'     => array( 'pos', 'all-in-one-pos', 'pos-monitor', 'pos-printer', 'peripherals' ),
		'interest' => 'Giải pháp Chuỗi cửa hàng Bán lẻ',
	),
	array(
		'slug'     => 'fb-nha-hang',
		'kicker'   => 'Ẩm thực & Đồ uống',
		'title'    => 'Nhà hàng, Quán ăn & Chuỗi cà phê',
		'desc'     => 'Vận hành bền bỉ giờ cao điểm với máy POS thu ngân không quạt, màn hình bếp KDS chống bụi nước IP54, màn hình gọi món tại bàn và máy in tem dán ly không giấy đế.',
		'cats'     => array( 'pos', 'all-in-one-pos', 'kds', 'table-ordering', 'kiosk', 'linerless-printer' ),
		'interest' => 'Giải pháp Nhà hàng & Đồ uống',
	),
	array(
		'slug'     => 'khach-san',
		'kicker'   => 'Lưu trú & Nghỉ dưỡng',
		'title'    => 'Khách sạn & Khu nghỉ dưỡng',
		'desc'     => 'Đồng bộ trải nghiệm dịch vụ từ quầy lễ tân, Kiosk tự nhận phòng, máy tính bảng gọi món khu vực sảnh chờ/bể bơi tới máy tính nhúng điều khiển màn hình thông tin sảnh.',
		'cats'     => array( 'pos', 'kiosk', 'tablet', 'box-pc' ),
		'interest' => 'Giải pháp Khách sạn & Khu nghỉ dưỡng',
	),
	array(
		'slug'     => 'sieu-thi',
		'kicker'   => 'Siêu thị & Tiện lợi',
		'title'    => 'Siêu thị & Cửa hàng tiện lợi',
		'desc'     => 'Xử lý lưu lượng khách liên tục 24/7 với cụm quầy thu ngân hiệu năng cao kết hợp làn Kiosk tự thanh toán nhanh giúp giảm tối đa thời gian xếp hàng chờ đợi.',
		'cats'     => array( 'pos', 'kiosk', 'pos-monitor', 'pos-printer' ),
		'interest' => 'Giải pháp Siêu thị & Cửa hàng tiện lợi',
	),
);

posbank_vn_head(
	array(
		'title'       => 'Lĩnh vực ứng dụng – POSBANK Việt Nam',
		'description' => 'Giải pháp thiết bị POSBANK chuyên biệt cho ngành Bán lẻ, Nhà hàng & Đồ uống, Khách sạn và Siêu thị tại Việt Nam.',
		'body_class'  => 'pbvn-industries-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Giới thiệu</span>
		<h1>Lĩnh vực ứng dụng</h1>
		<p>Khám phá cấu hình thiết bị POSBANK tối ưu cho từng ngành hàng trọng điểm tại Việt Nam — từ cửa hàng đơn lẻ đến chuỗi doanh nghiệp quy mô lớn.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( home_url( '/gioi-thieu/' ) ); ?>">Giới thiệu</a>
		<span class="sep">/</span>
		<span>Lĩnh vực ứng dụng</span>
	</nav>
</div>

<?php posbank_vn_render_about_subnav( 'linh-vuc-ung-dung' ); ?>

<section class="pbvn-section">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">4 Ngành trọng điểm</span>
			<h2>Thiết kế chuyên biệt cho từng mô hình vận hành</h2>
			<p>Chọn lĩnh vực của doanh nghiệp để xem các dòng thiết bị khuyến nghị và dự án thực tế đã triển khai.</p>
		</div>

		<div class="pbvn-industry-grid">
			<?php foreach ( $pbvn_industries as $ind ) : ?>
				<?php
				$ind_term = get_term_by( 'slug', $ind['slug'], 'posbank_case_industry' );
				$case_url = ( $ind_term && ! is_wp_error( $ind_term ) ) ? get_term_link( $ind_term ) : home_url( '/du-an/' );
				if ( is_wp_error( $case_url ) ) {
					$case_url = home_url( '/du-an/' );
				}
				?>
				<article class="pbvn-industry-card">
					<span class="pbvn-solution-tag"><?php echo esc_html( $ind['kicker'] ); ?></span>
					<h3><?php echo esc_html( $ind['title'] ); ?></h3>
					<p><?php echo esc_html( $ind['desc'] ); ?></p>

					<div class="pbvn-industry-suggest">
						<div class="pbvn-industry-suggest-label">Dòng thiết bị gợi ý:</div>
						<div class="pbvn-industry-chips">
							<?php foreach ( $ind['cats'] as $cat_slug ) : ?>
								<?php if ( isset( $pbvn_all_cats[ $cat_slug ] ) ) : ?>
									<a class="pbvn-tax-chip is-cat" href="<?php echo esc_url( posbank_vn_product_cat_link( $cat_slug ) ); ?>">
										<?php echo esc_html( $pbvn_all_cats[ $cat_slug ]['name'] ); ?>
									</a>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="pbvn-industry-actions">
						<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm" href="<?php echo esc_url( posbank_vn_quote_url( $ind['interest'] ) ); ?>">Nhận tư vấn giải pháp</a>
						<a class="pbvn-btn pbvn-btn-outline pbvn-btn-sm" href="<?php echo esc_url( $case_url ); ?>">Xem dự án thực tế</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần tư vấn bộ thiết bị tối ưu cho mô hình của bạn?</h2>
			<p>Đội ngũ Multimex Việt Nam sẽ đề xuất cấu hình phù hợp nhất với ngân sách và quy mô triển khai.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
