<?php
/**
 * Template Name: POSBANK VN – Về POSBANK
 * Description: Giới thiệu thương hiệu POSBANK, năng lực công nghệ (IoT, OEM·ODM, MDM), chứng nhận và hệ thống phân phối tại Việt Nam do Multimex vận hành.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c     = posbank_vn_contact_info();
$pbvn_asset = posbank_vn_asset();

posbank_vn_head(
	array(
		'title'       => 'Về POSBANK – Thương hiệu & Phân phối tại Việt Nam',
		'description' => 'POSBANK – Nhà cung cấp giải pháp POS, Kiosk, KDS hàng đầu thế giới, được phân phối chính thức tại Việt Nam bởi Multimex Việt Nam.',
		'body_class'  => 'pbvn-about',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Giới thiệu</span>
		<h1>Về POSBANK &amp; Multimex Việt Nam</h1>
		<p>Thương hiệu thiết bị POS, Kiosk và giải pháp phần cứng bán lẻ – F&amp;B toàn cầu, đồng hành cùng doanh nghiệp Việt Nam thông qua đại lý phân phối chính thức Multimex.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Breadcrumb">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<span>Về POSBANK</span>
	</nav>
</div>

<section class="pbvn-section" id="tong-quan">
	<div class="pbvn-container pbvn-two-col">
		<div class="pbvn-prose">
			<span class="pbvn-kicker">Tổng quan thương hiệu</span>
			<h2 style="margin-top:0;">Đối tác phần cứng POS tin cậy trên toàn cầu</h2>
			<p><strong>POSBANK</strong> là nhà sản xuất thiết bị <strong>POS</strong>, <strong>All-in-one POS</strong>, <strong>Kiosk</strong>, <strong>KDS</strong>, <strong>Box PC</strong>, <strong>Panel PC</strong> và các thiết bị ngoại vi chuyên dụng cho ngành bán lẻ, nhà hàng, café, khách sạn và dịch vụ.</p>
			<p>Tại thị trường Việt Nam, <strong><?php echo esc_html( $pbvn_c['distributor'] ); ?></strong> (<strong>Multimex Việt Nam</strong>) là đơn vị phụ trách phân phối, tư vấn giải pháp, bảo hành và hỗ trợ kỹ thuật chính thức cho khách hàng và đối tác triển khai hệ thống trên toàn quốc.</p>
			<div style="margin-top:22px;display:flex;flex-wrap:wrap;gap:12px;">
				<a class="pbvn-btn pbvn-btn-primary" href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>">Xem danh mục sản phẩm</a>
				<a class="pbvn-btn pbvn-btn-outline" href="<?php echo esc_url( home_url( '/lien-he/#bao-gia' ) ); ?>">Liên hệ Multimex</a>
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
			<h2>Quy mô sản xuất &amp; vị thế toàn cầu</h2>
			<p>POSBANK phát triển và sản xuất trực tiếp với dây chuyền tự động hóa hiện đại, đáp ứng tiêu chuẩn vận hành liên tục tại các chuỗi bán lẻ và F&amp;B quy mô lớn.</p>
		</div>

		<div class="pbvn-stats">
			<div class="pbvn-stat">
				<strong>#1</strong>
				<span>Doanh nghiệp niêm yết KOSDAQ trong ngành POS tại Hàn Quốc</span>
			</div>
			<div class="pbvn-stat">
				<strong>120+</strong>
				<span>Đối tác &amp; nhà phân phối POSBANK trên toàn cầu</span>
			</div>
			<div class="pbvn-stat">
				<strong>283K</strong>
				<span>Sản lượng thiết bị sản xuất hằng năm đáp ứng tiêu chuẩn quốc tế</span>
			</div>
			<div class="pbvn-stat">
				<strong>$50M</strong>
				<span>Giải thưởng Tháp xuất khẩu (KITA, 2022) cho thành tích xuất khẩu toàn cầu</span>
			</div>
		</div>
	</div>
</section>

<section class="pbvn-section">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Công nghệ &amp; Dịch vụ cốt lõi</span>
			<h2>IoT · OEM·ODM · MDM</h2>
			<p>Bên cạnh phần cứng tiêu chuẩn, POSBANK cung cấp hệ sinh thái công nghệ phục vụ tùy biến sản phẩm và quản trị thiết bị tập trung cho doanh nghiệp.</p>
		</div>

		<div class="pbvn-cap-grid">
			<article class="pbvn-cap-card" id="iot">
				<div class="pbvn-cap-icon"><i class="el-icon-cpu"></i></div>
				<h3>Embedded IoT</h3>
				<p>Tích hợp nền tảng phần cứng nhúng công nghiệp, hỗ trợ đa dạng giao tiếp I/O, kết nối cảm biến, thiết bị thanh toán và ngoại vi chuyên dụng cho hệ sinh thái IoT bán lẻ thông minh.</p>
			</article>

			<article class="pbvn-cap-card" id="oem-odm">
				<div class="pbvn-cap-icon"><i class="el-icon-setting"></i></div>
				<h3>OEM · ODM</h3>
				<p>Dịch vụ thiết kế và sản xuất theo yêu cầu (OEM/ODM) cho các dự án chuỗi lớn, từ tùy biến ngoại hình, màu sắc nhận diện thương hiệu đến cấu hình phần cứng và cổng kết nối riêng biệt.</p>
			</article>

			<article class="pbvn-cap-card" id="mdm">
				<div class="pbvn-cap-icon"><i class="el-icon-monitor"></i></div>
				<h3>Giải pháp MDM</h3>
				<p>Mobile Device Management (MDM) giúp đội ngũ IT giám sát trạng thái hoạt động, cập nhật phần mềm từ xa và quản lý tập trung hàng loạt thiết bị POS, Kiosk tại nhiều chi nhánh.</p>
			</article>
		</div>
	</div>
</section>

<section class="pbvn-section is-soft" id="chung-nhan">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Chứng nhận &amp; Tiêu chuẩn</span>
			<h2>Đạt chuẩn chất lượng và an toàn quốc tế</h2>
			<p>Sản phẩm POSBANK trải qua quy trình kiểm thử nghiêm ngặt về độ bền cơ học, tản nhiệt không quạt, tương thích điện từ và chứng nhận triển khai tại nhiều thị trường.</p>
		</div>

		<div class="pbvn-cap-grid">
			<div class="pbvn-cap-card">
				<div class="pbvn-cap-icon"><i class="el-icon-medal"></i></div>
				<h3>ISO 9001 &amp; ISO 14001</h3>
				<p>Hệ thống quản lý chất lượng sản xuất và quản lý môi trường đạt tiêu chuẩn quốc tế trong toàn bộ quy trình thiết kế, lắp ráp và kiểm định.</p>
			</div>
			<div class="pbvn-cap-card">
				<div class="pbvn-cap-icon"><i class="el-icon-circle-check"></i></div>
				<h3>CE · FCC · KC · UL</h3>
				<p>Tuân thủ các quy chuẩn an toàn điện, tương thích điện từ (EMC) và độ tin cậy phần cứng cho môi trường vận hành thương mại liên tục.</p>
			</div>
			<div class="pbvn-cap-card">
				<div class="pbvn-cap-icon"><i class="el-icon-lock"></i></div>
				<h3>Android GMS &amp; Bảo mật</h3>
				<p>Các dòng POS/Kiosk Android thế hệ mới hỗ trợ xác thực Google Mobile Services (GMS) và khả năng tích hợp giải pháp quản trị thiết bị doanh nghiệp.</p>
			</div>
		</div>
	</div>
</section>

<section class="pbvn-section" id="mang-luoi">
	<div class="pbvn-container">
		<div class="pbvn-two-col" style="margin-bottom:38px;">
			<div class="pbvn-prose">
				<span class="pbvn-kicker">Phân phối tại Việt Nam</span>
				<h2 style="margin-top:0;">Multimex Việt Nam – Đơn vị vận hành chính thức</h2>
				<p><strong><?php echo esc_html( $pbvn_c['distributor'] ); ?></strong> là đối tác phân phối và hỗ trợ kỹ thuật sản phẩm POSBANK tại Việt Nam, cung cấp giải pháp trọn gói từ tư vấn lựa chọn model, cung ứng thiết bị chính hãng đến bảo hành và hậu mãi trên toàn quốc.</p>
				<p>Hotline tư vấn: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><strong><?php echo esc_html( $pbvn_c['hotline'] ); ?></strong></a> · Email: <a href="mailto:<?php echo esc_attr( $pbvn_c['email'] ); ?>"><?php echo esc_html( $pbvn_c['email'] ); ?></a> · MST: <?php echo esc_html( $pbvn_c['tax'] ); ?></p>
			</div>
			<div class="pbvn-media-card" style="background:#fff;padding:26px;text-align:center;">
				<img src="<?php echo esc_url( posbank_vn_vn_asset( 'img/multimex-logo.png' ) ); ?>" alt="Multimex Việt Nam" style="max-height:110px;width:auto;margin:0 auto 18px;" loading="lazy"/>
				<p style="margin:0;color:#4b5563;font-size:15px;line-height:1.6;">Hệ thống văn phòng đại diện &amp; trung tâm hỗ trợ kỹ thuật tại Hà Nội, TP. Hồ Chí Minh và Đà Nẵng.</p>
			</div>
		</div>

		<div class="pbvn-office-grid">
			<div class="pbvn-office-card">
				<span class="label">Miền Bắc · Trụ sở chính</span>
				<h3>Văn phòng Hà Nội</h3>
				<p><?php echo esc_html( $pbvn_c['address_hn'] ); ?></p>
				<p>Tel: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hn_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hn'] ); ?></a></p>
			</div>
			<div class="pbvn-office-card">
				<span class="label">Miền Nam · Chi nhánh</span>
				<h3>Văn phòng TP. Hồ Chí Minh</h3>
				<p><?php echo esc_html( $pbvn_c['address_hcm'] ); ?></p>
				<p>Tel: <a href="tel:<?php echo esc_attr( $pbvn_c['phone_hcm_tel'] ); ?>"><?php echo esc_html( $pbvn_c['phone_hcm'] ); ?></a></p>
			</div>
			<div class="pbvn-office-card">
				<span class="label">Miền Trung · Chi nhánh</span>
				<h3>Văn phòng Đà Nẵng</h3>
				<p><?php echo esc_html( $pbvn_c['address_dn'] ); ?></p>
				<p>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a></p>
			</div>
		</div>

		<div class="pbvn-cap-grid" style="margin-top:28px;">
			<div class="pbvn-media-card"><img src="<?php echo esc_url( posbank_vn_asset( 'assets/image/etc/etc-comp-phil-list01.jpg' ) ); ?>" alt="Chất lượng &amp; độ tin cậy POSBANK" loading="lazy"/></div>
			<div class="pbvn-media-card"><img src="<?php echo esc_url( posbank_vn_asset( 'assets/image/etc/etc-comp-phil-list02.jpg' ) ); ?>" alt="Đổi mới công nghệ POSBANK" loading="lazy"/></div>
			<div class="pbvn-media-card"><img src="<?php echo esc_url( posbank_vn_asset( 'assets/image/etc/etc-comp-phil-list03.jpg' ) ); ?>" alt="Đồng hành cùng khách hàng POSBANK" loading="lazy"/></div>
		</div>
	</div>
</section>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần tư vấn giải pháp hoặc hợp tác phân phối?</h2>
			<p>Liên hệ Multimex Việt Nam để nhận báo giá, tư vấn cấu hình và thông tin chính sách đại lý POSBANK.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( home_url( '/lien-he/#bao-gia' ) ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
