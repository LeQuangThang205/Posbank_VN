<?php
/**
 * Template Name: POSBANK VN – Giới thiệu
 * Description: Trang Tổng quan năng lực sản xuất POSBANK Hàn Quốc & vai trò nhà phân phối chính thức Multimex Việt Nam.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c        = posbank_vn_contact_info();
$pbvn_asset    = posbank_vn_asset();
$pbvn_defaults = posbank_vn_default_settings()['stats'];
$pbvn_stats    = posbank_vn_get_setting( 'stats', $pbvn_defaults );

posbank_vn_head(
	array(
		'title'       => 'Giới thiệu POSBANK & Multimex Việt Nam',
		'description' => 'Tổng quan năng lực sản xuất toàn cầu của POSBANK Hàn Quốc và vai trò nhà phân phối chính thức Multimex tại Việt Nam.',
		'body_class'  => 'pbvn-about pbvn-gioi-thieu',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Giới thiệu</span>
		<h1>Giới thiệu POSBANK &amp; Multimex Việt Nam</h1>
		<p>Thương hiệu thiết bị POS, Kiosk và giải pháp phần cứng bán lẻ – F&amp;B toàn cầu từ Hàn Quốc, đồng hành cùng doanh nghiệp Việt Nam qua nhà phân phối chính thức Multimex.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Breadcrumb">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<span>Giới thiệu</span>
	</nav>
</div>

<?php posbank_vn_render_about_subnav( 'gioi-thieu' ); ?>

<section class="pbvn-section" id="tong-quan">
	<div class="pbvn-container pbvn-two-col">
		<div class="pbvn-prose">
			<span class="pbvn-kicker">Tổng quan thương hiệu</span>
			<h2 style="margin-top:0;">Đối tác phần cứng POS tin cậy trên toàn cầu</h2>
			<p><strong>POSBANK</strong> (Hàn Quốc) là nhà sản xuất chuyên sâu thiết bị <strong>All-in-One POS</strong>, <strong>Kiosk tự phục vụ</strong>, <strong>Panel PC</strong>, <strong>KDS</strong>, <strong>Tablet</strong>, <strong>Table Ordering</strong>, <strong>Box PC</strong>, màn hình và máy in POS phục vụ ngành bán lẻ, F&amp;B, khách sạn và dịch vụ.</p>
			<p>Tại thị trường Việt Nam, <strong><?php echo esc_html( $pbvn_c['distributor'] ); ?></strong> (<strong><?php echo esc_html( $pbvn_c['short'] ); ?></strong>, MST: <?php echo esc_html( $pbvn_c['tax'] ); ?>) là đơn vị phụ trách phân phối chính thức, tư vấn giải pháp, bảo hành và hỗ trợ kỹ thuật trên toàn quốc.</p>
			<div class="pbvn-cta-actions" style="margin-top:22px;">
				<a class="pbvn-btn pbvn-btn-primary" href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>">Xem danh mục sản phẩm</a>
				<a class="pbvn-btn pbvn-btn-outline" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Liên hệ tư vấn / báo giá</a>
			</div>
		</div>
		<div class="pbvn-media-card">
			<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-provider-bg.jpg' ); ?>" alt="POSBANK Global Provider" loading="lazy"/>
		</div>
	</div>
</section>

<section class="pbvn-section is-soft" id="nang-luc">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Năng lực sản xuất</span>
			<h2>Quy mô toàn cầu &amp; kiểm soát chất lượng nghiêm ngặt</h2>
			<p>Dây chuyền sản xuất hiện đại của POSBANK đáp ứng tiêu chuẩn vận hành liên tục 24/7 tại các chuỗi bán lẻ, nhà hàng và tập đoàn dịch vụ quốc tế.</p>
		</div>

		<div class="pbvn-stats">
			<?php for ( $i = 0; $i < 4; $i++ ) : ?>
				<?php
				$num   = ! empty( $pbvn_stats[ $i ]['number'] ) ? $pbvn_stats[ $i ]['number'] : $pbvn_defaults[ $i ]['number'];
				$label = ! empty( $pbvn_stats[ $i ]['label'] ) ? $pbvn_stats[ $i ]['label'] : $pbvn_defaults[ $i ]['label'];
				?>
				<div class="pbvn-stat">
					<strong><?php echo esc_html( $num ); ?></strong>
					<span><?php echo esc_html( $label ); ?></span>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<section class="pbvn-section">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Hệ sinh thái công nghệ</span>
			<h2>Từ phần cứng tiêu chuẩn đến giải pháp dự án</h2>
			<p>POSBANK kết hợp năng lực R&amp;D nội bộ với tiêu chuẩn kiểm định quốc tế để phục vụ linh hoạt từng mô hình doanh nghiệp.</p>
		</div>

		<div class="pbvn-cap-grid">
			<article class="pbvn-cap-card pbvn-hub-card">
				<div class="pbvn-cap-icon"><i class="el-icon-cpu" aria-hidden="true"></i></div>
				<h3>Giải pháp IoT nhúng</h3>
				<p>Bo mạch chủ Mini-ITX/SOM, máy tính nhúng không quạt và Touch Computer phục vụ tự động hóa và bán lẻ thông minh.</p>
				<a class="pbvn-news-more pbvn-hub-cta" href="<?php echo esc_url( home_url( '/giai-phap-iot/' ) ); ?>">Khám phá Giải pháp IoT →</a>
			</article>

			<article class="pbvn-cap-card pbvn-hub-card">
				<div class="pbvn-cap-icon"><i class="el-icon-setting" aria-hidden="true"></i></div>
				<h3>Dịch vụ OEM · ODM</h3>
				<p>Tùy biến thiết kế cơ khí, nhận diện thương hiệu, cấu hình phần cứng và tích hợp ngoại vi riêng cho các dự án chuỗi lớn.</p>
				<a class="pbvn-news-more pbvn-hub-cta" href="<?php echo esc_url( home_url( '/oem-odm/' ) ); ?>">Tìm hiểu OEM · ODM →</a>
			</article>

			<article class="pbvn-cap-card pbvn-hub-card">
				<div class="pbvn-cap-icon"><i class="el-icon-monitor" aria-hidden="true"></i></div>
				<h3>MDM &amp; Chứng nhận quốc tế</h3>
				<p>Quản trị thiết bị Android POS tập trung (PCCL) trên nền tảng phần cứng đạt chuẩn ISO 9001/14001, CE, FCC, KC.</p>
				<a class="pbvn-news-more pbvn-hub-cta" href="<?php echo esc_url( home_url( '/chung-nhan/' ) ); ?>">Xem Chứng nhận chất lượng →</a>
			</article>
		</div>
	</div>
</section>

<section class="pbvn-section is-soft">
	<div class="pbvn-container">
		<div class="pbvn-two-col" style="margin-bottom:32px;">
			<div class="pbvn-prose">
				<span class="pbvn-kicker">Đại diện tại Việt Nam</span>
				<h2 style="margin-top:0;"><?php echo esc_html( $pbvn_c['short'] ); ?> – Đồng hành trọn vòng đời thiết bị</h2>
				<p>Từ tư vấn chọn model, cung cấp hàng chính hãng đầy đủ CO/CQ đến bảo hành trực tiếp tại Hà Nội, Đà Nẵng và TP. Hồ Chí Minh.</p>
				<p>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><strong><?php echo esc_html( $pbvn_c['hotline'] ); ?></strong></a> · Email: <a href="mailto:<?php echo esc_attr( $pbvn_c['email'] ); ?>"><?php echo esc_html( $pbvn_c['email'] ); ?></a></p>
				<div class="pbvn-cta-actions" style="margin-top:18px;">
					<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm" href="<?php echo esc_url( home_url( '/phan-phoi-viet-nam/' ) ); ?>">Xem mạng lưới 3 chi nhánh</a>
					<a class="pbvn-btn pbvn-btn-outline pbvn-btn-sm" href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">Xem Dự án tiêu biểu</a>
				</div>
			</div>
			<div class="pbvn-media-card" style="background:#fff;padding:28px;text-align:center;">
				<img src="<?php echo esc_url( posbank_vn_vn_asset( 'img/multimex-logo.png' ) ); ?>" alt="<?php echo esc_attr( $pbvn_c['short'] ); ?>" style="max-height:110px;width:auto;margin:0 auto 14px;" loading="lazy"/>
				<p style="margin:0;color:#4b5563;font-size:15px;">Đơn vị phân phối chính thức &amp; hỗ trợ kỹ thuật POSBANK tại Việt Nam</p>
			</div>
		</div>

		<div class="pbvn-cap-grid">
			<div class="pbvn-media-card"><img src="<?php echo esc_url( posbank_vn_vn_asset( 'img/vn-activity-1.jpg' ) ); ?>" alt="Hoạt động triển khai POSBANK tại Việt Nam" loading="lazy"/></div>
			<div class="pbvn-media-card"><img src="<?php echo esc_url( posbank_vn_vn_asset( 'img/vn-activity-2.jpg' ) ); ?>" alt="Giải pháp thiết bị POSBANK cho doanh nghiệp" loading="lazy"/></div>
			<div class="pbvn-media-card"><img src="<?php echo esc_url( posbank_vn_vn_asset( 'img/vn-activity-3.jpg' ) ); ?>" alt="Đội ngũ kỹ thuật Multimex Việt Nam" loading="lazy"/></div>
		</div>
	</div>
</section>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần tư vấn giải pháp POSBANK hoặc hợp tác phân phối?</h2>
			<p>Liên hệ Multimex Việt Nam để nhận báo giá, tư vấn cấu hình và chính sách đối tác B2B.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
