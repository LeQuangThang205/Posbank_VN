<?php
/**
 * Template Name: POSBANK VN – Giới thiệu (Overview)
 * Description: Bản dựng chuẩn 1:1 theo https://posbank.com/company/overview.php (Thông điệp CEO, Triết lý, Tầm nhìn, Nhận diện thương hiệu) kết hợp giới thiệu nhà phân phối chính thức Multimex Việt Nam.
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
		'title'       => 'Tổng quan – Giới thiệu POSBANK & Multimex Việt Nam',
		'description' => 'Tổng quan thương hiệu POSBANK Hàn Quốc với hơn 25 năm kinh nghiệm sản xuất thiết bị POS/Kiosk toàn cầu và nhà phân phối chính thức Multimex Việt Nam.',
		'body_class'  => 'pbvn-about pbvn-gioi-thieu pbvn-overview-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<span>Tổng quan</span>
		</nav>
	</div>

	<?php posbank_vn_render_about_subnav( 'gioi-thieu' ); ?>

	<section class="sub-header">
		<h1 class="sub-tit">TỔNG QUAN</h1>
		<div class="sub-desc">POSBANK là nhà sản xuất thiết bị POS và Kiosk hàng đầu, mang đến những sản phẩm và dịch vụ chất lượng vượt trội dựa trên hơn 25 năm kinh nghiệm cùng nền tảng công nghệ chuyên sâu.</div>
	</section>

	<section class="comp-msg">
		<dl>
			<dt>Thông điệp CEO</dt>
			<dd>
				<div class="desc">Chúng tôi xin gửi lời cảm ơn chân thành đến toàn thể Quý Đối tác và Quý Khách hàng. POSBANK luôn dẫn dắt các tiêu chuẩn của ngành POS nhờ thiết kế tinh tế và hiệu năng vượt trội. Với tinh thần không ngừng chinh phục thử thách, chúng tôi tập trung phát triển những dòng sản phẩm dẫn đầu thị trường. Là thương hiệu POS hàng đầu thế giới, POSBANK đã khẳng định vị thế nhà sản xuất thiết bị POS &amp; Kiosk được thị trường toàn cầu tin chọn. Chúng tôi cam kết luôn đặt mình vào góc nhìn của khách hàng để mang đến dịch vụ hài lòng tối đa về giá thành, chất lượng và hỗ trợ kỹ thuật. Kính chúc Quý vị luôn thành công và thịnh vượng trong hoạt động kinh doanh.</div>
				<div class="name">
					<span>Nhà sáng lập &amp; CEO</span>
					<strong>Steven Eun</strong>
				</div>
			</dd>
		</dl>
	</section>

	<section class="comp-phil">
		<dl>
			<dt>TRIẾT LÝ KINH DOANH</dt>
			<dd>Tại POSBANK, chúng tôi khát khao trở thành doanh nghiệp được tin cậy và tôn trọng hàng đầu trong lĩnh vực giải pháp thiết bị tại điểm bán, mang lại sự hài lòng tối đa cho khách hàng bằng những sản phẩm và dịch vụ chuẩn mực nhất.</dd>
		</dl>
		<ul>
			<li>
				<div class="pic">
					<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-comp-phil-list01.jpg' ); ?>" alt="Đổi mới thương hiệu POSBANK" loading="lazy" decoding="async"/>
					<div class="etc">SÁNG TẠO</div>
				</div>
				<div class="cont">
					<div class="tit">Đổi mới thương hiệu</div>
					<div class="desc">POSBANK kiến tạo xu hướng mới<br/>bằng các dòng POS/Kiosk hướng tới tương lai.</div>
				</div>
			</li>
			<li>
				<div class="pic">
					<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-comp-phil-list02.jpg' ); ?>" alt="Chiến lược toàn cầu hóa POSBANK" loading="lazy" decoding="async"/>
					<div class="etc">TÍCH CỰC</div>
				</div>
				<div class="cont">
					<div class="tit">Chiến lược toàn cầu hóa</div>
					<div class="desc">POSBANK chinh phục mọi mục tiêu<br/>với tinh thần tiên phong &ldquo;Mọi điều đều có thể&rdquo;.</div>
				</div>
			</li>
			<li>
				<div class="pic">
					<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-comp-phil-list03.jpg' ); ?>" alt="Doanh nghiệp dẫn đầu POSBANK" loading="lazy" decoding="async"/>
					<div class="etc">BỨT PHÁ</div>
				</div>
				<div class="cont">
					<div class="tit">Doanh nghiệp dẫn đầu</div>
					<div class="desc">POSBANK luôn chủ động hành động<br/>và không ngừng vượt qua mọi giới hạn.</div>
				</div>
			</li>
		</ul>
	</section>

	<section class="comp-vision">
		<h3>TẦM NHÌN</h3>
		<ul>
			<li>
				<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-comp-vision-list01.jpg' ); ?>" alt="Tiếp thị thương hiệu POSBANK" loading="lazy" decoding="async"/></div>
				<div class="txt">THƯƠNG HIỆU</div>
				<div class="cont">
					<div class="tit">Phát triển thương hiệu</div>
					<ul>
						<li>Khẳng định vị thế Thương hiệu POS số 1 tại Hàn Quốc</li>
						<li>Tạo dấu ấn khác biệt bằng thiết kế POS/Kiosk hiện đại, tinh tế</li>
						<li>Mở rộng thị trường mục tiêu trên phạm vi toàn cầu</li>
					</ul>
				</div>
			</li>
			<li>
				<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-comp-vision-list02.jpg' ); ?>" alt="Chiến lược toàn cầu hóa POSBANK" loading="lazy" decoding="async"/></div>
				<div class="txt">TOÀN CẦU</div>
				<div class="cont">
					<div class="tit">Chiến lược toàn cầu hóa</div>
					<ul>
						<li>Củng cố giá trị thương hiệu nhà sản xuất POS/Kiosk hàng đầu Hàn Quốc</li>
						<li>Xây dựng tập đoàn dẫn đầu toàn cầu thông qua đổi mới liên tục</li>
						<li>Tăng cường đồng bộ hoạt động tiếp thị trực tuyến và trực tiếp</li>
					</ul>
				</div>
			</li>
			<li>
				<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-comp-vision-list03.jpg' ); ?>" alt="Cam kết của POSBANK" loading="lazy" decoding="async"/></div>
				<div class="txt">SÁNG TẠO</div>
				<div class="cont">
					<div class="tit">Cam kết của POSBANK</div>
					<ul>
						<li>Chủ động lắng nghe và hỗ trợ khách hàng tận tâm</li>
						<li>Dẫn dắt xu hướng công nghệ bằng những thử thách mới</li>
						<li>Làm hài lòng khách hàng bằng sản phẩm và dịch vụ vượt trội</li>
					</ul>
				</div>
			</li>
		</ul>
	</section>

	<section class="comp-corp">
		<dl>
			<dt>NHẬN DIỆN THƯƠNG HIỆU</dt>
			<dd>Logo POSBANK là yếu tố thị giác biểu trưng cho bản sắc và uy tín của thương hiệu POSBANK. Phiên bản tiêu chuẩn sử dụng sắc xanh POSBANK Blue và được ưu tiên áp dụng trên mọi ấn phẩm truyền thông, tuân thủ quy chuẩn sử dụng thương hiệu chính hãng.</dd>
		</dl>
		<ul class="logo-list">
			<li><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-overview-logo01.jpg' ); ?>" alt="Logo POSBANK tiêu chuẩn" loading="lazy" decoding="async"/></li>
			<li><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-overview-logo02.jpg' ); ?>" alt="Biểu trưng nhận diện thương hiệu POSBANK" loading="lazy" decoding="async"/></li>
		</ul>

		<div class="download-btn">
			<a class="pbvn-ci-dl-link" href="https://cdn.posbank.com/uploads/POSBANK-CI.zip" target="_blank" rel="noopener noreferrer">
				<span>Tải bộ nhận diện thương hiệu (CI)</span>
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-download01.png' ); ?>" alt="Tải xuống bộ CI POSBANK" loading="lazy" decoding="async"/>
			</a>
		</div>
	</section>
</div>

<section class="pbvn-section is-soft" id="nang-luc">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Quy mô &amp; Năng lực toàn cầu</span>
			<h2>Con số khẳng định vị thế nhà sản xuất POSBANK</h2>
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
		<div class="pbvn-two-col">
			<div class="pbvn-prose">
				<span class="pbvn-kicker">Đại diện tại Việt Nam</span>
				<h2 style="margin-top:0;"><?php echo esc_html( $pbvn_c['short'] ); ?> – Nhà phân phối chính thức POSBANK</h2>
				<p><strong><?php echo esc_html( $pbvn_c['distributor'] ); ?></strong> (MST: <?php echo esc_html( $pbvn_c['tax'] ); ?>) đồng hành trọn vòng đời thiết bị từ tư vấn chọn dòng máy, cung cấp hàng chính hãng đầy đủ CO/CQ đến bảo hành trực tiếp tại Hà Nội, Đà Nẵng và TP. Hồ Chí Minh.</p>
				<p>Trụ sở Hà Nội: <?php echo esc_html( $pbvn_c['address_hn'] ); ?><br/>Hotline: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><strong><?php echo esc_html( $pbvn_c['hotline'] ); ?></strong></a> · Email: <a href="mailto:<?php echo esc_attr( $pbvn_c['email'] ); ?>"><?php echo esc_html( $pbvn_c['email'] ); ?></a></p>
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
