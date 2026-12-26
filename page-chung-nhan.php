<?php
/**
 * Template Name: POSBANK VN – Chứng nhận chất lượng (Certificates)
 * Description: Bản dựng chuẩn 1:1 theo https://posbank.com/company/certificates.php — đầy đủ 36/36 bộ chứng nhận chính hãng (20 Chứng nhận Sản phẩm + 16 Bằng sáng chế & Chứng nhận khác), ảnh cục bộ 100%, Việt hóa 100%.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c     = posbank_vn_contact_info();
$pbvn_asset = posbank_vn_asset();

$pbvn_product_certs = array(
	array( 'file' => 'uploads/cert/prod-01.jpg', 'label' => 'APEXA – FCC (86 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-02.jpg', 'label' => 'MAZIC – FCC (12 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-03.jpg', 'label' => 'ARC – CE (6 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-04.jpg', 'label' => 'BIGPOS – FCC (20 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-05.jpg', 'label' => 'DCR – FCC (25 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-06.jpg', 'label' => 'IMPREX PRIME – CE (40 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-07.jpg', 'label' => 'ANYSHOP PRIME – CE (65 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-08.jpg', 'label' => 'CR BOX – CE (12 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-09.jpg', 'label' => 'BOXPOS – CE (8 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-10.jpg', 'label' => 'PMC BOX – KC (2 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-11.jpg', 'label' => 'POSMO III – FCC (16 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-12.jpg', 'label' => 'PTC 2150 – KC (2 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-13.jpg', 'label' => 'A6S – CB (61 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-14.jpg', 'label' => 'PTAB10 – CE (5 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-15.jpg', 'label' => 'PANDORA – KC (10 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-16.jpg', 'label' => 'BLUO – CCC (9 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-17.jpg', 'label' => 'KB21U – KC (2 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-18.jpg', 'label' => 'C** *** – CE (8 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-19.jpg', 'label' => 'E*** ******* – CB (102 chứng nhận)' ),
	array( 'file' => 'uploads/cert/prod-20.jpg', 'label' => 'P** ***** – UL (8 chứng nhận)' ),
);

$pbvn_patent_certs = array(
	array( 'file' => 'uploads/cert/patent-01.jpg', 'label' => 'APEXA – Hoa Kỳ (5 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-02.jpg', 'label' => 'MAZIC – Châu Âu (13 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-03.jpg', 'label' => 'ACT – Châu Âu (4 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-04.jpg', 'label' => 'A2 – Châu Âu (2 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-05.jpg', 'label' => 'BIGPOS – Hoa Kỳ (5 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-06.jpg', 'label' => 'DCR – Hoa Kỳ (5 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-07.jpg', 'label' => 'IMPREX – Đài Loan (5 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-08.jpg', 'label' => 'ANYSHOP – Đài Loan (5 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-09.jpg', 'label' => 'PANDORA – Hàn Quốc (4 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-10.jpg', 'label' => 'BLUO – Hoa Kỳ (1 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-11.jpg', 'label' => 'miniO – Hàn Quốc (1 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-12.jpg', 'label' => 'R PROJECT – Hoa Kỳ (2 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-13.jpg', 'label' => 'PAD POS – Hoa Kỳ (1 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-14.jpg', 'label' => 'POS CRADLE – Trung Quốc (5 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-15.jpg', 'label' => 'PTAB CRADLE – Trung Quốc (5 bằng sáng chế)' ),
	array( 'file' => 'uploads/cert/patent-16.jpg', 'label' => 'CUBI PRINTER – Hoa Kỳ (1 bằng sáng chế)' ),
);

$pbvn_certs = array(
	array(
		'code'  => 'ISO 9001',
		'title' => 'Hệ thống Quản lý Chất lượng',
		'desc'  => 'Đảm bảo toàn bộ quy trình thiết kế, sản xuất, kiểm thử và xuất xưởng thiết bị POS/Kiosk tuân thủ tiêu chuẩn chất lượng quốc tế.',
	),
	array(
		'code'  => 'ISO 14001',
		'title' => 'Hệ thống Quản lý Môi trường',
		'desc'  => 'Kiểm soát tác động môi trường trong quá trình sản xuất, hướng đến linh kiện an toàn và vận hành bền vững lâu dài.',
	),
	array(
		'code'  => 'CE',
		'title' => 'Chứng nhận An toàn Châu Âu',
		'desc'  => 'Đáp ứng đầy đủ yêu cầu an toàn điện, sức khỏe người dùng và tương thích điện từ theo quy chuẩn nghiêm ngặt của Liên minh Châu Âu.',
	),
	array(
		'code'  => 'FCC',
		'title' => 'Chứng nhận Liên bang Hoa Kỳ',
		'desc'  => 'Đảm bảo thiết bị không gây nhiễu điện từ trong môi trường thương mại có nhiều thiết bị thanh toán, mạng Wi-Fi và máy quét.',
	),
	array(
		'code'  => 'KC',
		'title' => 'Chứng nhận An toàn Hàn Quốc',
		'desc'  => 'Tiêu chuẩn kiểm định nghiêm ngặt của Hàn Quốc về độ an toàn nguồn điện, nhiệt độ vận hành và độ bền phần cứng.',
	),
	array(
		'code'  => 'KOSDAQ',
		'title' => 'Doanh nghiệp niêm yết sàn KOSDAQ',
		'desc'  => 'POSBANK là doanh nghiệp niêm yết chính thức trên sàn chứng khoán KOSDAQ tại Hàn Quốc, khẳng định minh bạch tài chính, năng lực nghiên cứu và vị thế dẫn đầu ngành POS.',
	),
	array(
		'code'  => '$50M',
		'title' => 'Giải thưởng Tháp Xuất khẩu 50 triệu USD',
		'desc'  => 'Giải thưởng Tháp Xuất khẩu do Hiệp hội Thương mại Quốc tế Hàn Quốc trao tặng, ghi nhận quy mô cung ứng thiết bị POSBANK trên hơn 80 quốc gia.',
	),
);

posbank_vn_head(
	array(
		'title'       => 'Chứng nhận chất lượng & Bằng sáng chế – POSBANK Việt Nam',
		'description' => 'Trọn bộ 36 chứng nhận sản phẩm quốc tế (FCC, CE, KC, CB, UL, CCC) và bằng sáng chế toàn cầu của POSBANK — phân phối chính thức tại Việt Nam bởi Multimex.',
		'body_class'  => 'pbvn-cert-page pbvn-certificates-official',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<div class="container pbvn-replica-wrap" id="contents">
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( home_url( '/gioi-thieu/' ) ); ?>">Giới thiệu</a>
			<span class="sep">/</span>
			<span>Chứng nhận</span>
		</nav>
	</div>

	<?php posbank_vn_render_about_subnav( 'chung-nhan' ); ?>

	<section class="sub-header">
		<h1 class="sub-tit">CHỨNG NHẬN</h1>
		<div class="sub-desc">POSBANK là nhà sản xuất thiết bị POS và Kiosk hàng đầu, mang đến những sản phẩm và dịch vụ chất lượng vượt trội dựa trên hơn 25 năm kinh nghiệm cùng nền tảng công nghệ chuyên sâu.</div>
	</section>

	<section class="sub-page-wrap">
		<ul class="page-tabs" role="tablist" aria-label="Chọn nhóm chứng nhận" style="max-width:660px;">
			<li><a href="#page-tab01" class="on" role="tab" aria-selected="true" aria-controls="page-tab01" data-id="page-tab01">CHỨNG NHẬN SẢN PHẨM (<?php echo count( $pbvn_product_certs ); ?>)</a></li>
			<li><a href="#page-tab02" role="tab" aria-selected="false" aria-controls="page-tab02" data-id="page-tab02">BẰNG SÁNG CHẾ &amp; CHỨNG NHẬN KHÁC (<?php echo count( $pbvn_patent_certs ); ?>)</a></li>
		</ul>

		<!-- TAB 1: CHỨNG NHẬN SẢN PHẨM (20 BỘ) -->
		<div id="page-tab01" class="page-area on" role="tabpanel">
			<div class="certificate-list-wrap">
				<ul>
					<?php foreach ( $pbvn_product_certs as $item ) : ?>
						<?php $img_url = $pbvn_asset . $item['file']; ?>
						<li>
							<a class="pbvn-cert-item-link" href="<?php echo esc_url( $img_url ); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo esc_attr( 'Xem bản lớn: ' . $item['label'] ); ?>">
								<div class="pic">
									<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $item['label'] ); ?>" loading="lazy" decoding="async"/>
								</div>
								<div class="txt"><?php echo esc_html( $item['label'] ); ?></div>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<!-- TAB 2: BẰNG SÁNG CHẾ & CHỨNG NHẬN KHÁC (16 BỘ) -->
		<div id="page-tab02" class="page-area" role="tabpanel">
			<div class="certificate-list-wrap">
				<ul>
					<?php foreach ( $pbvn_patent_certs as $item ) : ?>
						<?php $img_url = $pbvn_asset . $item['file']; ?>
						<li>
							<a class="pbvn-cert-item-link" href="<?php echo esc_url( $img_url ); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo esc_attr( 'Xem bản lớn: ' . $item['label'] ); ?>">
								<div class="pic">
									<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $item['label'] ); ?>" loading="lazy" decoding="async"/>
								</div>
								<div class="txt"><?php echo esc_html( $item['label'] ); ?></div>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>
</div>

<section class="pbvn-section is-soft">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Tiêu chuẩn quốc tế</span>
			<h2>Cam kết chất lượng trên từng thiết bị xuất xưởng</h2>
			<p>Mỗi dòng máy POS, Kiosk và KDS của POSBANK đều trải qua kiểm thử độ bền cơ học, tản nhiệt và tương thích điện từ trước khi phân phối tới doanh nghiệp tại Việt Nam thông qua <?php echo esc_html( $pbvn_c['short'] ); ?>.</p>
		</div>

		<div class="pbvn-cert-grid">
			<?php foreach ( $pbvn_certs as $cert ) : ?>
				<article class="pbvn-cert-card">
					<div class="pbvn-cert-badge"><?php echo esc_html( $cert['code'] ); ?></div>
					<h3><?php echo esc_html( $cert['title'] ); ?></h3>
					<p><?php echo esc_html( $cert['desc'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần hồ sơ CO / CQ và bản sao chứng nhận cho hồ sơ dự thầu?</h2>
			<p>Liên hệ <?php echo esc_html( $pbvn_c['short'] ); ?> để nhận đầy đủ chứng từ xuất xứ và chứng nhận hợp chuẩn cho từng mã thiết bị POSBANK.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url( 'Hồ sơ CO/CQ & Chứng nhận' ) ); ?>">Yêu cầu hồ sơ dự án</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
