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
		<p>Thương hiệu thiết bị POS, Kiosk và giải pháp phần cứng bán lẻ – nhà hàng toàn cầu từ Hàn Quốc, đồng hành cùng doanh nghiệp Việt Nam qua nhà phân phối chính thức Multimex.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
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
			<p><strong>POSBANK</strong> (Hàn Quốc) là nhà sản xuất chuyên sâu thiết bị <strong>máy POS cảm ứng</strong>, <strong>Kiosk tự phục vụ</strong>, <strong>máy tính công nghiệp</strong>, <strong>màn hình hiển thị bếp</strong>, <strong>máy tính bảng thu ngân</strong>, <strong>thiết bị gọi món tại bàn</strong>, <strong>máy tính nhúng mini</strong>, màn hình và máy in hóa đơn phục vụ ngành bán lẻ, ẩm thực, khách sạn và dịch vụ.</p>
			<p>Tại thị trường Việt Nam, <strong><?php echo esc_html( $pbvn_c['distributor'] ); ?></strong> (<strong><?php echo esc_html( $pbvn_c['short'] ); ?></strong>, MST: <?php echo esc_html( $pbvn_c['tax'] ); ?>) là đơn vị phụ trách phân phối chính thức, tư vấn giải pháp, bảo hành và hỗ trợ kỹ thuật trên toàn quốc.</p>
			<div class="pbvn-cta-actions" style="margin-top:22px;">
				<a class="pbvn-btn pbvn-btn-primary" href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>">Xem danh mục sản phẩm</a>
				<a class="pbvn-btn pbvn-btn-outline" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Liên hệ tư vấn / báo giá</a>
			</div>
		</div>
		<div class="pbvn-media-card">
			<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-provider-bg.jpg' ); ?>" alt="Tập đoàn giải pháp phần cứng POSBANK toàn cầu" loading="lazy"/>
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
			<span class="pbvn-kicker">Triết lý &amp; Tầm nhìn POSBANK</span>
			<h2>Giá trị cốt lõi từ nhà sản xuất toàn cầu</h2>
			<p>POSBANK phát triển dựa trên nền tảng nghiên cứu phần cứng chuyên sâu, quy trình kiểm định quốc tế và cam kết đồng hành lâu dài cùng đối tác.</p>
		</div>

		<div class="pbvn-phil-grid">
			<article class="pbvn-phil-card">
				<div class="pbvn-phil-thumb">
					<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-comp-phil-list01.jpg' ); ?>" alt="Chất lượng &amp; độ tin cậy chuẩn POSBANK" loading="lazy" decoding="async"/>
				</div>
				<div class="pbvn-phil-body">
					<h3>Chất lượng &amp; Độ tin cậy</h3>
					<p>Thiết kế bền bỉ chuẩn công nghiệp, kiểm thử nghiêm ngặt từng lô xuất xưởng nhằm đảm bảo vận hành liên tục 24/7.</p>
				</div>
			</article>

			<article class="pbvn-phil-card">
				<div class="pbvn-phil-thumb">
					<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-comp-phil-list02.jpg' ); ?>" alt="Đổi mới công nghệ phần cứng POS &amp; Kiosk" loading="lazy" decoding="async"/>
				</div>
				<div class="pbvn-phil-body">
					<h3>Đổi mới công nghệ</h3>
					<p>Liên tục nâng cấp kiến trúc vi xử lý, thiết kế tản nhiệt không quạt và giải pháp Kiosk, IoT thích ứng mô hình bán lẻ hiện đại.</p>
				</div>
			</article>

			<article class="pbvn-phil-card">
				<div class="pbvn-phil-thumb">
					<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-comp-phil-list03.jpg' ); ?>" alt="Đồng hành cùng đối tác và doanh nghiệp" loading="lazy" decoding="async"/>
				</div>
				<div class="pbvn-phil-body">
					<h3>Đồng hành cùng khách hàng</h3>
					<p>Lắng nghe thực tế vận hành để tùy biến cấu hình, hỗ trợ kỹ thuật nhanh chóng và tối ưu tổng chi phí sở hữu.</p>
				</div>
			</article>
		</div>

		<div class="pbvn-vision-grid">
			<article class="pbvn-vision-card">
				<div class="pbvn-vision-icon">
					<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-comp-vision-list01.jpg' ); ?>" alt="Giải pháp hệ thống nhúng IoT" loading="lazy" decoding="async"/>
				</div>
				<div>
					<h3>Giải pháp hệ thống nhúng IoT</h3>
					<p>Bo mạch chủ công nghiệp, máy tính nhúng không quạt và máy tính màn hình cảm ứng phục vụ tự động hóa và bán lẻ thông minh.</p>
					<a class="pbvn-inline-link" href="<?php echo esc_url( home_url( '/giai-phap-iot/' ) ); ?>">Khám phá Giải pháp IoT →</a>
				</div>
			</article>

			<article class="pbvn-vision-card">
				<div class="pbvn-vision-icon">
					<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-comp-vision-list02.jpg' ); ?>" alt="Thiết kế &amp; Sản xuất theo yêu cầu" loading="lazy" decoding="async"/>
				</div>
				<div>
					<h3>Thiết kế &amp; Sản xuất theo yêu cầu</h3>
					<p>Tùy biến thiết kế cơ khí, màu sắc thương hiệu, cấu hình phần cứng và tích hợp ngoại vi riêng cho dự án chuỗi lớn.</p>
					<a class="pbvn-inline-link" href="<?php echo esc_url( home_url( '/oem-odm/' ) ); ?>">Tìm hiểu dịch vụ gia công →</a>
				</div>
			</article>

			<article class="pbvn-vision-card">
				<div class="pbvn-vision-icon">
					<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-comp-vision-list03.jpg' ); ?>" alt="Quản trị từ xa &amp; Chứng nhận quốc tế" loading="lazy" decoding="async"/>
				</div>
				<div>
					<h3>Quản trị từ xa &amp; Chứng nhận quốc tế</h3>
					<p>Quản trị thiết bị Android POS tập trung (PCCL) trên nền tảng phần cứng đạt chuẩn ISO 9001/14001, CE, FCC, KC.</p>
					<a class="pbvn-inline-link" href="<?php echo esc_url( home_url( '/chung-nhan/' ) ); ?>">Xem Chứng nhận chất lượng →</a>
				</div>
			</article>
		</div>
	</div>
</section>

<section class="pbvn-section is-soft">
	<div class="pbvn-container">
		<div class="pbvn-two-col">
			<div class="pbvn-prose">
				<span class="pbvn-kicker">Đại diện tại Việt Nam</span>
				<h2 style="margin-top:0;"><?php echo esc_html( $pbvn_c['short'] ); ?> – Nhà phân phối chính thức POSBANK</h2>
				<p><strong><?php echo esc_html( $pbvn_c['distributor'] ); ?></strong> (MST: <?php echo esc_html( $pbvn_c['tax'] ); ?>) đồng hành trọn vòng đời thiết bị từ tư vấn chọn dòng máy, cung cấp hàng chính hãng đầy đủ CO/CQ đến bảo hành trực tiếp tại Hà Nội, Đà Nẵng và TP. Hồ Chí Minh.</p>
				<p>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><strong><?php echo esc_html( $pbvn_c['hotline'] ); ?></strong></a> · Email: <a href="mailto:<?php echo esc_attr( $pbvn_c['email'] ); ?>"><?php echo esc_html( $pbvn_c['email'] ); ?></a></p>
				<?php if ( ! empty( $pbvn_c['distributor_url'] ) ) : ?>
					<p><a class="pbvn-inline-link" href="<?php echo esc_url( $pbvn_c['distributor_url'] ); ?>" target="_blank" rel="noopener noreferrer">Xem thông cáo Multimex là nhà phân phối chính thức của POSBANK ↗</a></p>
				<?php endif; ?>
				<div class="pbvn-cta-actions" style="margin-top:20px;">
					<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm" href="<?php echo esc_url( home_url( '/phan-phoi-viet-nam/' ) ); ?>">Xem mạng lưới 3 chi nhánh</a>
					<a class="pbvn-btn pbvn-btn-outline pbvn-btn-sm" href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">Xem Dự án tiêu biểu</a>
				</div>
			</div>
			<div class="pbvn-media-card pbvn-distributor-box">
				<img src="<?php echo esc_url( posbank_vn_vn_asset( 'img/multimex-logo.png' ) ); ?>" alt="<?php echo esc_attr( $pbvn_c['short'] ); ?>" style="max-height:106px;width:auto;margin:0 auto 14px;" loading="lazy"/>
				<p style="margin:0;color:#3c3c3b;font-size:14.5px;">Đơn vị phân phối chính thức &amp; trung tâm hỗ trợ kỹ thuật POSBANK tại Việt Nam</p>
			</div>
		</div>
	</div>
</section>

<section class="pbvn-section" id="nhan-dien-thuong-hieu">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Nhận diện thương hiệu</span>
			<h2>Bộ nhận diện chính thức POSBANK (Corporate Identity)</h2>
			<p>Logo POSBANK thể hiện tinh thần tin cậy, chính xác và đổi mới không ngừng của nhà sản xuất phần cứng POS hàng đầu Hàn Quốc.</p>
		</div>
		<div class="pbvn-ci-grid">
			<figure class="pbvn-ci-card">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-overview-logo01.jpg' ); ?>" alt="Logo thương hiệu POSBANK tiêu chuẩn" loading="lazy" decoding="async"/>
				<figcaption>Logo POSBANK tiêu chuẩn (Signature Wordmark)</figcaption>
			</figure>
			<figure class="pbvn-ci-card">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-overview-logo02.jpg' ); ?>" alt="Khẩu hiệu &amp; nhận diện POSBANK" loading="lazy" decoding="async"/>
				<figcaption>Biểu trưng &amp; định vị thương hiệu POSBANK toàn cầu</figcaption>
			</figure>
		</div>
	</div>
</section>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần tư vấn giải pháp POSBANK hoặc hợp tác phân phối?</h2>
			<p>Liên hệ Multimex Việt Nam để nhận báo giá, tư vấn cấu hình và chính sách hợp tác đại lý dự án.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
