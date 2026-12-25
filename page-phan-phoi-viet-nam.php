<?php
/**
 * Template Name: POSBANK VN – Phân phối tại Việt Nam
 * Description: Hệ thống 3 chi nhánh Multimex Việt Nam (Hà Nội, Đà Nẵng, TP.HCM), bản đồ Google Maps tương tác và chính sách hợp tác B2B.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c     = posbank_vn_contact_info();
$pbvn_asset = posbank_vn_asset();

$pbvn_branches = array(
	'hn'  => array(
		'tab_label' => 'Hà Nội (Trụ sở chính)',
		'badge'     => 'Miền Bắc · Trụ sở chính',
		'name'      => 'Văn phòng Hà Nội',
		'address'   => $pbvn_c['address_hn'],
		'phone'     => $pbvn_c['phone_hn'],
		'phone_tel' => $pbvn_c['phone_hn_tel'],
		'email'     => $pbvn_c['email'],
		'embed_url' => posbank_vn_safe_map_embed_url( $pbvn_c['map_hn'], $pbvn_c['address_hn'] ),
		'ext_url'   => posbank_vn_safe_map_external_url( $pbvn_c['map_hn'], $pbvn_c['address_hn'] ),
	),
	'dn'  => array(
		'tab_label' => 'Đà Nẵng',
		'badge'     => 'Miền Trung · Chi nhánh',
		'name'      => 'Văn phòng Đà Nẵng',
		'address'   => $pbvn_c['address_dn'],
		'phone'     => $pbvn_c['hotline'],
		'phone_tel' => $pbvn_c['hotline_tel'],
		'email'     => $pbvn_c['email'],
		'embed_url' => posbank_vn_safe_map_embed_url( $pbvn_c['map_dn'], $pbvn_c['address_dn'] ),
		'ext_url'   => posbank_vn_safe_map_external_url( $pbvn_c['map_dn'], $pbvn_c['address_dn'] ),
	),
	'hcm' => array(
		'tab_label' => 'TP. Hồ Chí Minh',
		'badge'     => 'Miền Nam · Chi nhánh',
		'name'      => 'Văn phòng TP. Hồ Chí Minh',
		'address'   => $pbvn_c['address_hcm'],
		'phone'     => $pbvn_c['phone_hcm'],
		'phone_tel' => $pbvn_c['phone_hcm_tel'],
		'email'     => $pbvn_c['email'],
		'embed_url' => posbank_vn_safe_map_embed_url( $pbvn_c['map_hcm'], $pbvn_c['address_hcm'] ),
		'ext_url'   => posbank_vn_safe_map_external_url( $pbvn_c['map_hcm'], $pbvn_c['address_hcm'] ),
	),
);

posbank_vn_head(
	array(
		'title'       => 'Phân phối tại Việt Nam – Multimex Việt Nam',
		'description' => 'Mạng lưới phân phối chính thức POSBANK tại Việt Nam bởi Multimex: Hà Nội, Đà Nẵng, TP. Hồ Chí Minh và chính sách hợp tác đại lý dự án.',
		'body_class'  => 'pbvn-distribution-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Giới thiệu</span>
		<h1>Phân phối tại Việt Nam</h1>
		<p><?php echo esc_html( $pbvn_c['distributor'] ); ?> trực tiếp vận hành hệ thống phân phối, kho hàng và trung tâm bảo hành chính hãng POSBANK tại 3 miền Bắc – Trung – Nam.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( home_url( '/gioi-thieu/' ) ); ?>">Giới thiệu</a>
		<span class="sep">/</span>
		<span>Phân phối tại Việt Nam</span>
	</nav>
</div>

<?php posbank_vn_render_about_subnav( 'phan-phoi-viet-nam' ); ?>

<section class="pbvn-section">
	<div class="pbvn-container">
		<div class="pbvn-two-col" style="margin-bottom:40px;">
			<div class="pbvn-prose">
				<span class="pbvn-kicker">Nhà phân phối chính thức</span>
				<h2 style="margin-top:0;"><?php echo esc_html( $pbvn_c['short'] ); ?></h2>
				<p><strong><?php echo esc_html( $pbvn_c['distributor'] ); ?></strong> (MST: <?php echo esc_html( $pbvn_c['tax'] ); ?>) cung cấp thiết bị POSBANK chính hãng cùng dịch vụ tư vấn dự án, lắp đặt và bảo hành trực tiếp tại Việt Nam.</p>
				<p>Hotline toàn quốc: <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><strong><?php echo esc_html( $pbvn_c['hotline'] ); ?></strong></a> · Email: <a href="mailto:<?php echo esc_attr( $pbvn_c['email'] ); ?>"><?php echo esc_html( $pbvn_c['email'] ); ?></a> · Website: <a href="<?php echo esc_url( $pbvn_c['website'] ); ?>" target="_blank" rel="noopener noreferrer">multimex.com.vn</a></p>
				<?php if ( ! empty( $pbvn_c['distributor_url'] ) ) : ?>
					<p><a class="pbvn-inline-link" href="<?php echo esc_url( $pbvn_c['distributor_url'] ); ?>" target="_blank" rel="noopener noreferrer">Multimex Việt Nam tự hào là nhà phân phối chính thức của POSBANK ↗</a></p>
				<?php endif; ?>
			</div>
			<div class="pbvn-media-card pbvn-network-banner">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-network3.jpg' ); ?>" alt="Mạng lưới phân phối POSBANK toàn cầu và tại Việt Nam" loading="lazy" decoding="async"/>
				<div class="pbvn-network-banner-cap">
					<img src="<?php echo esc_url( posbank_vn_vn_asset( 'img/multimex-logo.png' ) ); ?>" alt="<?php echo esc_attr( $pbvn_c['short'] ); ?>" style="max-height:44px;width:auto;" loading="lazy"/>
					<span>3 trung tâm giao dịch &amp; bảo hành chính hãng tại Hà Nội, Đà Nẵng và TP. Hồ Chí Minh</span>
				</div>
			</div>
		</div>

		<div class="pbvn-office-grid">
			<?php foreach ( $pbvn_branches as $key => $b ) : ?>
				<article class="pbvn-office-card">
					<span class="label"><?php echo esc_html( $b['badge'] ); ?></span>
					<h3><?php echo esc_html( $b['name'] ); ?></h3>
					<p><?php echo esc_html( $b['address'] ); ?></p>
					<p>Điện thoại: <a href="tel:<?php echo esc_attr( $b['phone_tel'] ); ?>"><?php echo esc_html( $b['phone'] ); ?></a></p>
					<p>Email: <a href="mailto:<?php echo esc_attr( $b['email'] ); ?>"><?php echo esc_html( $b['email'] ); ?></a></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="pbvn-section is-soft" id="ban-do-chi-nhanh">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Bản đồ chỉ đường</span>
			<h2>Vị trí 3 chi nhánh Multimex Việt Nam</h2>
			<p>Chọn chi nhánh bên dưới để xem bản đồ trực quan hoặc mở chỉ đường trực tiếp trên Google Maps.</p>
		</div>

		<div class="pbvn-map-tabs" role="tablist" aria-label="Chọn bản đồ chi nhánh">
			<?php
			$pbvn_first = true;
			foreach ( $pbvn_branches as $key => $b ) :
				?>
				<button type="button"
					role="tab"
					class="pbvn-map-tab<?php echo $pbvn_first ? ' is-active' : ''; ?>"
					aria-selected="<?php echo $pbvn_first ? 'true' : 'false'; ?>"
					aria-controls="pbvn-map-panel-<?php echo esc_attr( $key ); ?>"
					data-pbvn-map-tab="<?php echo esc_attr( $key ); ?>">
					<?php echo esc_html( $b['tab_label'] ); ?>
				</button>
				<?php
				$pbvn_first = false;
			endforeach;
			?>
		</div>

		<?php
		$pbvn_first = true;
		foreach ( $pbvn_branches as $key => $b ) :
			?>
			<div id="pbvn-map-panel-<?php echo esc_attr( $key ); ?>"
				class="pbvn-map-panel"
				role="tabpanel"
				data-pbvn-map-panel="<?php echo esc_attr( $key ); ?>"
				<?php echo $pbvn_first ? '' : 'hidden'; ?>>
				<div class="pbvn-map-frame-wrap">
					<iframe
						class="pbvn-map-frame"
						src="<?php echo esc_url( $b['embed_url'], array( 'https' ) ); ?>"
						title="<?php echo esc_attr( 'Bản đồ ' . $b['name'] . ' – Multimex Việt Nam' ); ?>"
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade"
						allowfullscreen></iframe>
				</div>
				<div class="pbvn-map-bar">
					<span><strong><?php echo esc_html( $b['name'] ); ?>:</strong> <?php echo esc_html( $b['address'] ); ?></span>
					<a class="pbvn-news-more" href="<?php echo esc_url( $b['ext_url'], array( 'https' ) ); ?>" target="_blank" rel="noopener noreferrer">Mở trên Google Maps ↗</a>
				</div>
			</div>
			<?php
			$pbvn_first = false;
		endforeach;
		?>
	</div>
</section>

<section class="pbvn-section" id="hop-tac-dai-ly">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Chương trình đối tác</span>
			<h2>Chính sách hợp tác Đại lý &amp; Đối tác dự án</h2>
			<p>Multimex Việt Nam đồng hành cùng các đơn vị phần mềm quản lý bán hàng, nhà tích hợp hệ thống và đại lý phân phối thiết bị trên toàn quốc.</p>
		</div>

		<div class="pbvn-b2b-grid">
			<article class="pbvn-step-card">
				<div class="pbvn-step-num">01</div>
				<h3>Chiết khấu đại lý &amp; dự án</h3>
				<p>Chính sách giá cạnh tranh, bảo vệ dự án rõ ràng theo số lượng và cam kết hợp tác dài hạn.</p>
			</article>
			<article class="pbvn-step-card">
				<div class="pbvn-step-num">02</div>
				<h3>Hồ sơ CO/CQ &amp; đấu thầu</h3>
				<p>Hỗ trợ đầy đủ chứng từ nhập khẩu chính hãng, tài liệu thông số kỹ thuật và hồ sơ tiêu chuẩn theo gói thầu.</p>
			</article>
			<article class="pbvn-step-card">
				<div class="pbvn-step-num">03</div>
				<h3>Thiết bị mẫu &amp; tư vấn cấu hình</h3>
				<p>Cung cấp máy mẫu kiểm thử tương thích phần mềm bán hàng/nhà hàng và tư vấn cấu hình tối ưu chi phí.</p>
			</article>
			<article class="pbvn-step-card">
				<div class="pbvn-step-num">04</div>
				<h3>Bảo hành chính hãng 3 miền</h3>
				<p>Đội ngũ kỹ thuật hỗ trợ từ xa và tiếp nhận bảo hành trực tiếp tại Hà Nội, Đà Nẵng, TP. Hồ Chí Minh.</p>
			</article>
		</div>

		<div style="text-align:center;margin-top:32px;">
			<a class="pbvn-btn pbvn-btn-primary" href="<?php echo esc_url( posbank_vn_quote_url( 'Hợp tác Đại lý & Đối tác dự án' ) ); ?>">Đăng ký hợp tác Đại lý &amp; Dự án</a>
		</div>
	</div>
</section>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần báo giá dự án hoặc hỗ trợ kỹ thuật?</h2>
			<p>Liên hệ Multimex Việt Nam để nhận phản hồi nhanh chóng trong giờ hành chính.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
