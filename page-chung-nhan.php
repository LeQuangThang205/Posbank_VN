<?php
/**
 * Template Name: POSBANK VN – Chứng nhận chất lượng
 * Description: Các chứng nhận chất lượng, an toàn quốc tế và giải thưởng thương hiệu POSBANK.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c = posbank_vn_contact_info();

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
		'title' => 'Chứng nhận Châu Âu (Conformité Européenne)',
		'desc'  => 'Đáp ứng yêu cầu an toàn điện, sức khỏe người dùng và tương thích điện từ (EMC) theo quy chuẩn thị trường EU.',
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
		'title' => 'Doanh nghiệp niêm yết KOSDAQ Listed',
		'desc'  => 'POSBANK là doanh nghiệp niêm yết trên sàn KOSDAQ (Hàn Quốc), khẳng định minh bạch tài chính, năng lực R&D và vị thế dẫn đầu ngành POS.',
	),
	array(
		'code'  => '$50M',
		'title' => '50M Export Tower Award (KITA)',
		'desc'  => 'Giải thưởng Tháp xuất khẩu 50 triệu USD do Hiệp hội Thương mại Quốc tế Hàn Quốc (KITA) trao tặng, ghi nhận mạng lưới xuất khẩu toàn cầu.',
	),
);

posbank_vn_head(
	array(
		'title'       => 'Chứng nhận chất lượng – POSBANK Việt Nam',
		'description' => 'POSBANK đạt chứng nhận ISO 9001, ISO 14001, CE, FCC, KC, niêm yết KOSDAQ và giải thưởng 50M Export Tower Award (KITA).',
		'body_class'  => 'pbvn-cert-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Giới thiệu</span>
		<h1>Chứng nhận chất lượng &amp; Giải thưởng</h1>
		<p>Minh chứng cho độ bền bỉ, an toàn điện tử và năng lực sản xuất quy mô toàn cầu của thiết bị POSBANK khi triển khai tại Việt Nam.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Breadcrumb">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( home_url( '/gioi-thieu/' ) ); ?>">Giới thiệu</a>
		<span class="sep">/</span>
		<span>Chứng nhận chất lượng</span>
	</nav>
</div>

<?php posbank_vn_render_about_subnav( 'chung-nhan' ); ?>

<section class="pbvn-section">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Tiêu chuẩn quốc tế</span>
			<h2>Cam kết chất lượng trên từng thiết bị xuất xưởng</h2>
			<p>Mỗi dòng máy POS, Kiosk và KDS của POSBANK đều trải qua kiểm thử độ bền cơ học, tản nhiệt và tương thích điện từ trước khi phân phối tới doanh nghiệp.</p>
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

<section class="pbvn-section is-soft">
	<div class="pbvn-container">
		<div class="pbvn-two-col">
			<div class="pbvn-prose">
				<span class="pbvn-kicker">Giá trị cho doanh nghiệp Việt Nam</span>
				<h2 style="margin-top:0;">Hàng chính hãng đầy đủ chứng từ CO/CQ</h2>
				<p>Khi triển khai dự án thông qua <strong><?php echo esc_html( $pbvn_c['short'] ); ?></strong>, khách hàng và nhà tích hợp hệ thống (SI) nhận đầy đủ hồ sơ nguồn gốc xuất xứ (CO), chứng nhận chất lượng (CQ) theo lô hàng cùng dịch vụ bảo hành trực tiếp trong nước.</p>
			</div>
			<div class="pbvn-cap-card">
				<h3 style="margin-top:0;">Cần hồ sơ chứng nhận cho gói thầu?</h3>
				<p style="margin-bottom:18px;">Đội ngũ dự án Multimex Việt Nam hỗ trợ cung cấp bản sao chứng nhận tiêu chuẩn theo từng model phục vụ thẩm định và đấu thầu.</p>
				<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm" href="<?php echo esc_url( posbank_vn_quote_url( 'Hồ sơ CO/CQ & Dự án' ) ); ?>">Yêu cầu hồ sơ chứng nhận →</a>
			</div>
		</div>
	</div>
</section>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Tìm hiểu thêm các dòng thiết bị đạt chuẩn quốc tế</h2>
			<p>Liên hệ Multimex Việt Nam để nhận tư vấn cấu hình phù hợp và báo giá dự án.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
