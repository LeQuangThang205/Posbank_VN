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

<?php $pbvn_asset = posbank_vn_asset(); ?>

<section class="pbvn-section pbvn-biz-intro-sec">
	<div class="pbvn-container">
		<div class="pbvn-biz-banner">
			<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-header01.jpg' ); ?>" alt="Dây chuyền sản xuất và năng lực cung ứng toàn diện POSBANK" loading="lazy" decoding="async"/>
		</div>
		<div class="pbvn-section-head" style="margin-top:44px;">
			<span class="pbvn-kicker">MADE BY POSBANK</span>
			<h2>Năng lực sản xuất khép kín &amp; Kiểm soát chất lượng chuẩn quốc tế</h2>
			<p>Mọi thiết bị POS, Kiosk, KDS và máy in POSBANK đều được nghiên cứu, sản xuất và kiểm thử độ bền nghiêm ngặt theo hệ thống quản trị chất lượng Smart QMS trước khi tới tay doanh nghiệp Việt Nam.</p>
		</div>
		<div class="pbvn-made-grid">
			<article class="pbvn-made-card">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-made-list01.png' ); ?>" alt="Nhà sản xuất hàng đầu toàn cầu" loading="lazy" decoding="async"/>
				<h3>Nhà sản xuất toàn cầu</h3>
				<p>Hiện diện tại hơn 80 quốc gia với năng lực cung ứng ổn định cho các tập đoàn bán lẻ và F&amp;B quốc tế.</p>
			</article>
			<article class="pbvn-made-card">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-made-list02.png' ); ?>" alt="Giải pháp POS toàn diện" loading="lazy" decoding="async"/>
				<h3>Giải pháp POS toàn diện</h3>
				<p>Hệ sinh thái đồng bộ từ máy POS, Kiosk tự phục vụ, màn hình bếp KDS, Box PC đến máy in và ngoại vi.</p>
			</article>
			<article class="pbvn-made-card">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-made-list03.png' ); ?>" alt="Độ tin cậy hàng đầu" loading="lazy" decoding="async"/>
				<h3>Sản phẩm tin cậy 24/7</h3>
				<p>Vỏ nhôm đúc tản nhiệt không quạt, linh kiện chuẩn công nghiệp đảm bảo vận hành liên tục giờ cao điểm.</p>
			</article>
			<article class="pbvn-made-card">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-made-list04.png' ); ?>" alt="Kiểm soát chất lượng nghiêm ngặt" loading="lazy" decoding="async"/>
				<h3>Quy trình QC nghiêm ngặt</h3>
				<p>Kiểm định toàn diện từng lô xuất xưởng theo tiêu chuẩn ISO 9001, ISO 14001, CE, FCC và KC.</p>
			</article>
		</div>
	</div>
</section>

<section class="pbvn-section is-soft">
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
