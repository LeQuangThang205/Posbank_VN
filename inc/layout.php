<?php
/**
 * POSBANK Việt Nam – Layout dùng chung cho các trang con (Sản phẩm, Tin tức,
 * Về POSBANK, Hỗ trợ, Liên hệ...) và các khối header/footer dùng lại cho trang chủ.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nội dung popup Bản quyền (tiếng Việt).
 *
 * @return string
 */
function posbank_vn_copyright_content() {
	return '<p>Website này có thể chứa nhãn hiệu, thiết kế sản phẩm của POSBANK cũng như của các công ty liên kết hoặc công ty khác dưới dạng chữ, hình ảnh và biểu trưng. <strong>Toàn bộ tệp và thông tin trên website này thuộc bản quyền của POSBANK Co., Ltd.</strong> và không được sao chép, chỉnh sửa hoặc chuyển thể dưới bất kỳ hình thức nào khi chưa có sự đồng ý bằng văn bản của POSBANK. Nội dung bao gồm logo công ty, thiết kế sản phẩm và hình ảnh trên website được bảo hộ theo quy định về bản quyền của Hàn Quốc, Hoa Kỳ và các quốc gia khác.</p>';
}

/**
 * Nội dung popup Chính sách bảo mật (tiếng Việt, áp dụng cho POSBANK Việt Nam
 * do Multimex vận hành).
 *
 * @return string
 */
function posbank_vn_privacy_content() {
	$c = posbank_vn_contact_info();
	ob_start();
	?>
	<p>POSBANK Việt Nam là website giới thiệu sản phẩm và tiếp nhận yêu cầu tư vấn của POSBANK dành cho thị trường Việt Nam, do <strong><?php echo esc_html( $c['distributor'] ); ?></strong> (Multimex Việt Nam) vận hành với vai trò đại lý phân phối của POSBANK tại Việt Nam. Chúng tôi coi trọng việc bảo vệ dữ liệu cá nhân của khách hàng. Chính sách này giải thích loại thông tin chúng tôi thu thập, mục đích sử dụng và quyền của bạn khi truy cập website. Khi sử dụng website, bạn đồng ý với các điều khoản trong chính sách này.</p>

	<h5>1. Thông tin chúng tôi thu thập</h5>
	<ul>
		<li>• Thông tin bạn chủ động cung cấp qua form “Yêu cầu tư vấn / báo giá”: họ tên, tên công ty, số điện thoại, email, sản phẩm hoặc nhu cầu quan tâm và nội dung yêu cầu.</li>
		<li>• Thông tin kỹ thuật được thu thập tự động khi bạn truy cập website: loại trình duyệt, hệ điều hành, địa chỉ IP, thời gian truy cập và các trang đã xem.</li>
		<li>• Cookie và dữ liệu thống kê truy cập phục vụ việc cải thiện chất lượng website.</li>
	</ul>

	<h5>2. Mục đích sử dụng thông tin</h5>
	<ul>
		<li>• Tiếp nhận, phản hồi yêu cầu tư vấn, báo giá và cung cấp thông tin sản phẩm theo yêu cầu của bạn.</li>
		<li>• Hỗ trợ kỹ thuật, xử lý đơn hàng và các thắc mắc, khiếu nại liên quan.</li>
		<li>• Gửi thông tin về sản phẩm, chương trình, sự kiện của POSBANK Việt Nam khi bạn đăng ký nhận tin hoặc đồng ý nhận thông tin.</li>
		<li>• Thống kê, phân tích hành vi truy cập nhằm nâng cao trải nghiệm người dùng.</li>
	</ul>
	<p>Chúng tôi không bán, cho thuê hoặc tiết lộ dữ liệu cá nhân của khách hàng cho bên thứ ba vì mục đích thương mại, trừ trường hợp pháp luật yêu cầu hoặc có sự đồng ý của khách hàng.</p>

	<h5>3. Thời gian lưu trữ</h5>
	<ul>
		<li>• Dữ liệu yêu cầu tư vấn được lưu trữ để phục vụ chăm sóc khách hàng cho đến khi khách hàng yêu cầu xóa hoặc khi không còn cần thiết.</li>
		<li>• Dữ liệu liên quan đến giao dịch, hợp đồng, hóa đơn được lưu theo thời hạn quy định của pháp luật Việt Nam.</li>
	</ul>

	<h5>4. Quyền của khách hàng</h5>
	<p>Bạn có quyền yêu cầu truy cập, chỉnh sửa, xóa hoặc hạn chế sử dụng dữ liệu cá nhân của mình, cũng như rút lại sự đồng ý nhận thông tin tiếp thị bất kỳ lúc nào. Vui lòng liên hệ chúng tôi theo thông tin ở mục 6 bên dưới; chúng tôi sẽ xử lý sau khi xác minh danh tính.</p>

	<h5>5. Cookie và liên kết bên thứ ba</h5>
	<p>Bạn có thể thiết lập trình duyệt để từ chối cookie hoặc cảnh báo khi cookie được gửi; một số chức năng của website có thể hoạt động không đầy đủ nếu cookie bị tắt. Website có thể chứa liên kết tới các trang web bên thứ ba (Facebook, YouTube, website Multimex...); chúng tôi không kiểm soát và không chịu trách nhiệm về nội dung hay chính sách bảo mật của các trang này.</p>

	<h5>6. Thông tin liên hệ</h5>
	<p>Mọi câu hỏi về chính sách bảo mật hoặc dữ liệu cá nhân của bạn, vui lòng liên hệ:</p>
	<ul>
		<li>• <strong><?php echo esc_html( $c['distributor'] ); ?></strong></li>
		<li>• Trụ sở: <?php echo esc_html( $c['address_hn'] ); ?></li>
		<li>• Hotline: <?php echo esc_html( $c['hotline'] ); ?> – Email: <a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a></li>
	</ul>

	<h5>7. Thay đổi chính sách</h5>
	<p>Chúng tôi có thể cập nhật chính sách này theo từng thời điểm và sẽ đăng tải nội dung mới trên trang website. Việc tiếp tục sử dụng website sau khi cập nhật đồng nghĩa với việc bạn chấp nhận chính sách đã được điều chỉnh.</p>
	<?php
	return trim( ob_get_clean() );
}

/**
 * Xuất thẻ xác minh Google Search Console và Google Analytics 4 (chỉ Frontend).
 * Dùng static flag để không bao giờ in trùng trong 1 request.
 */
function posbank_vn_render_tracking_head() {
	static $printed = false;
	if ( $printed || is_admin() ) {
		return;
	}
	$printed = true;

	$gsc = trim( (string) posbank_vn_get_setting( 'gsc_verification', '' ) );
	if ( '' !== $gsc ) {
		echo '<meta name="google-site-verification" content="' . esc_attr( $gsc ) . '"/>' . "\n";
	}

	$ga4 = strtoupper( trim( (string) posbank_vn_get_setting( 'ga4_id', '' ) ) );
	if ( '' !== $ga4 && preg_match( '/^G-[A-Z0-9]{4,20}$/', $ga4 ) ) {
		?>
		<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga4 ); ?>"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());
			gtag('config', '<?php echo esc_js( $ga4 ); ?>');
		</script>
		<?php
	}
}
add_action( 'wp_head', 'posbank_vn_render_tracking_head', 5 );

/**
 * Render Popup thông báo sự kiện (chỉ khi popup_enabled = 1 và có ảnh).
 */
function posbank_vn_render_event_popup() {
	$enabled = (int) posbank_vn_get_setting( 'popup_enabled', 0 );
	$image   = trim( (string) posbank_vn_get_setting( 'popup_image', '' ) );
	if ( ! $enabled || '' === $image ) {
		return;
	}

	$title = trim( (string) posbank_vn_get_setting( 'popup_title', 'Thông báo sự kiện POSBANK Việt Nam' ) );
	$url   = trim( (string) posbank_vn_get_setting( 'popup_url', '' ) );
	?>
	<div id="pbvn-event-popup" class="pbvn-event-popup" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( $title ? $title : 'Thông báo sự kiện' ); ?>" hidden>
		<div class="pbvn-event-popup__dim" data-pbvn-popup-close></div>
		<div class="pbvn-event-popup__inner">
			<button type="button" class="pbvn-event-popup__close" data-pbvn-popup-close aria-label="Đóng">&times;</button>
			<div class="pbvn-event-popup__media">
				<?php if ( '' !== $url ) : ?>
					<a href="<?php echo esc_url( $url ); ?>">
						<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>"/>
					</a>
				<?php else : ?>
					<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>"/>
				<?php endif; ?>
			</div>
			<div class="pbvn-event-popup__bar">
				<button type="button" class="pbvn-event-popup__dismiss-today" data-pbvn-popup-dismiss-today>Không hiển thị lại hôm nay</button>
				<button type="button" class="pbvn-event-popup__btn-close" data-pbvn-popup-close>Đóng</button>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Render cụm nút liên hệ nổi (Hotline, Zalo OA nếu có, Báo giá nhanh).
 */
function posbank_vn_render_floating_actions() {
	$c = posbank_vn_contact_info();
	?>
	<div class="pbvn-fab" aria-label="Liên hệ nhanh">
		<?php if ( ! empty( $c['hotline'] ) ) : ?>
			<a class="pbvn-fab-btn is-hotline" href="tel:<?php echo esc_attr( $c['hotline_tel'] ); ?>" title="Gọi Hotline <?php echo esc_attr( $c['hotline'] ); ?>" aria-label="Gọi Hotline <?php echo esc_attr( $c['hotline'] ); ?>">
				<i class="el-icon-phone-outline" aria-hidden="true"></i>
				<span class="pbvn-fab-label"><?php echo esc_html( $c['hotline'] ); ?></span>
			</a>
		<?php endif; ?>

		<?php if ( ! empty( $c['zalo'] ) ) : ?>
			<a class="pbvn-fab-btn is-zalo" href="<?php echo esc_url( $c['zalo'] ); ?>" target="_blank" rel="noopener noreferrer" title="Chat Zalo" aria-label="Chat Zalo">
				<span class="pbvn-fab-zalo-badge" aria-hidden="true">Zalo</span>
				<span class="pbvn-fab-label">Chat Zalo</span>
			</a>
		<?php endif; ?>

		<a class="pbvn-fab-btn is-quote" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>" title="Báo giá nhanh" aria-label="Báo giá nhanh">
			<i class="el-icon-document" aria-hidden="true"></i>
			<span class="pbvn-fab-label">Báo giá</span>
		</a>
	</div>
	<?php
}

/**
 * Render Global Search overlay (dùng chung cho header trang chủ & trang con).
 */
function posbank_vn_render_search_overlay() {
	$query = get_search_query();
	?>
	<div id="pbvn-search-overlay" class="pbvn-search-overlay" role="dialog" aria-modal="true" aria-label="Tìm kiếm toàn trang" hidden>
		<div class="pbvn-search-overlay__dim" data-pbvn-search-close></div>
		<div class="pbvn-search-overlay__panel">
			<button type="button" class="pbvn-search-overlay__close" data-pbvn-search-close aria-label="Đóng tìm kiếm">&times;</button>
			<form class="pbvn-search-overlay__form" role="search" method="get" action="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">
				<input type="search" id="pbvn-global-search-input" name="s" value="<?php echo esc_attr( $query ); ?>" placeholder="Tìm sản phẩm, mã model (VD: FORGED 1560), tin tức, FAQ, tài liệu..." aria-label="Từ khoá tìm kiếm"/>
				<button type="submit" class="pbvn-btn pbvn-btn-primary">Tìm kiếm</button>
			</form>
		</div>
	</div>
	<?php
}

/**
 * Head chung cho trang con.
 *
 * @param array $args {
 *     @type string $title       Tiêu đề trang (chưa gồm thương hiệu).
 *     @type string $description Meta description.
 *     @type string $body_class  Class thêm cho body.
 * }
 */
function posbank_vn_head( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'title'       => get_bloginfo( 'name' ),
			'description' => 'POSBANK Việt Nam – Nhà phân phối thiết bị POS, Kiosk, KDS và giải pháp bán lẻ hàng đầu, vận hành bởi Multimex Việt Nam.',
			'body_class'  => '',
		)
	);

	$full_title = $args['title'];
	if ( false === strpos( $full_title, 'POSBANK' ) ) {
		$full_title .= ' | POSBANK Việt Nam';
	}
	$asset = posbank_vn_asset();
	?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?php echo esc_html( $full_title ); ?></title>
<?php
if ( function_exists( 'posbank_vn_render_seo_head' ) ) {
	posbank_vn_render_seo_head(
		array(
			'title'       => $full_title,
			'description' => $args['description'],
		)
	);
} else {
	echo '<meta name="description" content="' . esc_attr( $args['description'] ) . '"/>' . "\n";
}
?>
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $asset . 'favicon/apple-touch-icon.png' ); ?>"/>
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( $asset . 'favicon/favicon-32x32.png' ); ?>"/>
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( $asset . 'favicon/favicon-16x16.png' ); ?>"/>
<meta name="theme-color" content="#006bcc"/>
<link rel="stylesheet" href="<?php echo esc_url( $asset . 'css/swiper.css' ); ?>"/>
<link rel="stylesheet" href="<?php echo esc_url( $asset . 'css/base.css' ); ?>"/>
<link rel="stylesheet" href="<?php echo esc_url( $asset . 'css/common.css' ); ?>"/>
<link rel="stylesheet" href="<?php echo esc_url( $asset . 'css/custom.css' ); ?>"/>
<link rel="stylesheet" href="<?php echo esc_url( $asset . 'css/posbank-vn.css?ver=' . POSBANK_VN_VERSION ); ?>"/>
<?php posbank_vn_render_tracking_head(); ?>
<script>
(function(d){var config={kitId:'auj7vku',scriptTimeout:3000,async:true},h=d.documentElement,t=setTimeout(function(){h.className=h.className.replace(/\bwf-loading\b/g,"")+" wf-inactive";},config.scriptTimeout),tk=d.createElement("script"),f=false,s=d.getElementsByTagName("script")[0],a;h.className+=" wf-loading";tk.src='https://use.typekit.net/'+config.kitId+'.js';tk.async=true;tk.onload=tk.onreadystatechange=function(){a=this.readyState;if(f||a&&a!="complete"&&a!="loaded")return;f=true;clearTimeout(t);try{Typekit.load(config)}catch(e){}};s.parentNode.insertBefore(tk,s)})(document);
</script>
</head>
<body class="pbvn-inner <?php echo esc_attr( $args['body_class'] ); ?>">
<div class="wrapper pbvn-page">
	<?php
}

/**
 * Render thanh điều hướng phụ (Sub-nav) chuyển nhanh giữa 4 trang con Giới thiệu.
 *
 * @param string $active_slug Slug trang đang xem (gioi-thieu, chung-nhan, linh-vuc-ung-dung, phan-phoi-viet-nam).
 */
function posbank_vn_render_about_subnav( $active_slug = 'gioi-thieu' ) {
	$tabs = array(
		'gioi-thieu'         => 'Tổng quan',
		'chung-nhan'         => 'Chứng nhận chất lượng',
		'linh-vuc-ung-dung'  => 'Lĩnh vực ứng dụng',
		'phan-phoi-viet-nam' => 'Phân phối tại Việt Nam',
	);
	?>
	<nav class="pbvn-subnav" aria-label="Điều hướng nhóm trang Giới thiệu">
		<div class="pbvn-container pbvn-subnav-inner">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a class="pbvn-subnav-link<?php echo ( $active_slug === $slug ) ? ' is-active' : ''; ?>"
					href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>"
					<?php echo ( $active_slug === $slug ) ? 'aria-current="page"' : ''; ?>>
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</nav>
	<?php
}

/**
 * Header dùng chung (topbar + GNB + mobile menu).
 *
 * @param array $args {
 *     @type string $context 'inner' (mặc định) hoặc 'home' (nền trong suốt trên trang chủ).
 * }
 */
function posbank_vn_site_header( $args = array() ) {
	$args    = wp_parse_args( $args, array( 'context' => 'inner' ) );
	$is_home = ( 'home' === $args['context'] );

	$home         = trailingslashit( home_url( '/' ) );
	$asset        = posbank_vn_asset();
	$c            = posbank_vn_contact_info();
	$cats         = posbank_vn_product_categories();
	$products_url = home_url( '/san-pham/' );
	$iot_url      = home_url( '/giai-phap-iot/' );
	$oem_url      = home_url( '/oem-odm/' );
	$mdm_url      = home_url( '/mdm/' );
	$about_url    = home_url( '/gioi-thieu/' );
	$support_url  = home_url( '/ho-tro/' );
	$news_url     = home_url( '/tin-tuc/' );
	$case_url     = home_url( '/du-an/' );
	$contact_url  = home_url( '/lien-he/' );
	$quote_url    = posbank_vn_quote_url();
	$tech_url     = posbank_vn_tech_support_url();

	$relabar_class = $is_home ? 'home' : 'pbvn-bar';
	$gnb_class     = $is_home ? 'pbvn-gnb home' : 'pbvn-gnb';
	?>
	<header>
		<div class="topbar">
			<div class="pbvn-topbar-left">
				<a href="<?php echo esc_url( $home ); ?>"><strong>POSBANK Việt Nam</strong></a>
				<span class="pbvn-sep">·</span>
				<span>Phân phối bởi <?php echo esc_html( $c['short'] ); ?></span>
			</div>
			<ul class="mem-link-wrap">
				<li><a href="tel:<?php echo esc_attr( $c['hotline_tel'] ); ?>"><span>Hotline: <?php echo esc_html( $c['hotline'] ); ?></span></a></li>
				<li><a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><span><?php echo esc_html( $c['email'] ); ?></span></a></li>
				<li><a class="pbvn-top-cta" href="<?php echo esc_url( $quote_url ); ?>">Tư vấn &amp; Báo giá</a></li>
			</ul>
		</div>

		<div id="relabar" class="<?php echo esc_attr( $relabar_class ); ?>">
			<h1>
				<a href="<?php echo esc_url( $home ); ?>">
					<img src="<?php echo esc_url( $asset . 'assets/image/etc/etc-logo.png' ); ?>" alt="POSBANK Việt Nam"/>
				</a>
			</h1>

			<ul class="gnb-list <?php echo esc_attr( $gnb_class ); ?>">
				<li class="product_menu">
					<a href="<?php echo esc_url( $products_url ); ?>">Sản phẩm</a>
					<ul class="product_dept">
						<?php foreach ( $cats as $slug => $cat ) : ?>
							<li><a href="<?php echo esc_url( posbank_vn_product_cat_link( $slug ) ); ?>"><?php echo esc_html( $cat['name'] ); ?></a></li>
						<?php endforeach; ?>
						<li><a href="<?php echo esc_url( $products_url ); ?>" style="color:#1f94ff">Tất cả sản phẩm</a></li>
					</ul>
				</li>
				<li><a href="<?php echo esc_url( $iot_url ); ?>" class="txt_iot">Giải pháp IoT</a></li>
				<li><a href="<?php echo esc_url( $oem_url ); ?>" class="txt_iot">OEM · ODM</a></li>
				<li><a href="<?php echo esc_url( $mdm_url ); ?>" class="txt_iot">MDM</a></li>
				<li class="product_menu">
					<a href="<?php echo esc_url( $about_url ); ?>">Giới thiệu</a>
					<ul class="product_dept">
						<li><a href="<?php echo esc_url( home_url( '/gioi-thieu/' ) ); ?>">Tổng quan</a></li>
						<li><a href="<?php echo esc_url( home_url( '/chung-nhan/' ) ); ?>">Chứng nhận</a></li>
						<li><a href="<?php echo esc_url( home_url( '/linh-vuc-ung-dung/' ) ); ?>">Lĩnh vực ứng dụng</a></li>
						<li><a href="<?php echo esc_url( home_url( '/phan-phoi-viet-nam/' ) ); ?>">Phân phối tại Việt Nam</a></li>
					</ul>
				</li>
				<li class="product_menu">
					<a href="<?php echo esc_url( $support_url ); ?>">Hỗ trợ</a>
					<ul class="product_dept">
						<li><a href="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">Trung tâm tải về</a></li>
						<li><a href="<?php echo esc_url( home_url( '/ho-tro-ky-thuat/' ) ); ?>">Hỗ trợ kỹ thuật</a></li>
						<li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a></li>
					</ul>
				</li>
				<li class="product_menu">
					<a href="<?php echo esc_url( $news_url ); ?>">Tin tức &amp; Dự án</a>
					<ul class="product_dept">
						<li><a href="<?php echo esc_url( $news_url ); ?>">Tin tức &amp; Sự kiện</a></li>
						<li><a href="<?php echo esc_url( $case_url ); ?>">Dự án tiêu biểu</a></li>
					</ul>
				</li>
				<li class="product_menu">
					<a href="<?php echo esc_url( $contact_url ); ?>">Liên hệ</a>
					<ul class="product_dept">
						<li><a href="<?php echo esc_url( $quote_url ); ?>">Tư vấn &amp; Báo giá</a></li>
						<li><a href="<?php echo esc_url( $tech_url ); ?>">Hỗ trợ kỹ thuật</a></li>
					</ul>
				</li>
			</ul>

			<button type="button" class="pbvn-search-trigger" data-pbvn-search-open aria-label="Tìm kiếm" aria-controls="pbvn-search-overlay" aria-expanded="false">
				<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
					<path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
				</svg>
			</button>
			<a href="javascript:void(0)" class="btn-total-nav" aria-label="Mở menu"><span></span><span></span><span></span></a>
		</div>
		<?php posbank_vn_render_search_overlay(); ?>

		<!-- Mobile menu -->
		<div class="mob-menu-wrap">
			<div class="wrela">
				<div class="mob-header">
					<h1><a href="<?php echo esc_url( $home ); ?>"><img src="<?php echo esc_url( $asset . 'assets/image/etc/etc-logo.png' ); ?>" alt="POSBANK Việt Nam"/></a></h1>
					<div class="mob-side">
						<a href="javascript:void(0)" class="btn-mob-close" aria-label="Đóng menu"><i class="el-icon-close"></i></a>
					</div>
				</div>
				<ul class="mob-gnb-list">
					<li><a href="javascript:void(0)" data-id="sb01"><div class="txt txt_iot">Sản phẩm</div><div class="ico"><i class="el-icon-arrow-right"></i></div></a></li>
					<li><a href="<?php echo esc_url( $iot_url ); ?>"><div class="txt txt_iot">Giải pháp IoT</div><div class="ico"><i class="el-icon-arrow-right"></i></div></a></li>
					<li><a href="<?php echo esc_url( $oem_url ); ?>"><div class="txt txt_iot">OEM · ODM</div><div class="ico"><i class="el-icon-arrow-right"></i></div></a></li>
					<li><a href="<?php echo esc_url( $mdm_url ); ?>"><div class="txt txt_iot">MDM</div><div class="ico"><i class="el-icon-arrow-right"></i></div></a></li>
					<li><a href="javascript:void(0)" data-id="sb02"><div class="txt">Giới thiệu</div><div class="ico"><i class="el-icon-arrow-right"></i></div></a></li>
					<li><a href="javascript:void(0)" data-id="sb05"><div class="txt">Hỗ trợ</div><div class="ico"><i class="el-icon-arrow-right"></i></div></a></li>
					<li><a href="javascript:void(0)" data-id="sb07"><div class="txt">Tin tức &amp; Dự án</div><div class="ico"><i class="el-icon-arrow-right"></i></div></a></li>
					<li><a href="javascript:void(0)" data-id="sb06"><div class="txt">Liên hệ</div><div class="ico"><i class="el-icon-arrow-right"></i></div></a></li>
				</ul>
				<div class="lnb-login-wrap">
					<a href="<?php echo esc_url( $quote_url ); ?>"><div class="txt">Tư vấn &amp; Báo giá</div></a>
				</div>
			</div>
		</div>

		<div class="mob-submenu-wrap">
			<div class="mob-header">
				<a href="javascript:void(0)" class="btn-sb-prev" aria-label="Quay lại"><i class="el-icon-back"></i></a>
				<div class="mob-side">
					<a href="javascript:void(0)" class="btn-sb-close" aria-label="Đóng"><i class="el-icon-close"></i></a>
				</div>
			</div>
			<div class="mob-cont">
				<ul id="sb01" class="mob-sb-ico-list">
					<?php foreach ( $cats as $slug => $cat ) : ?>
						<li>
							<a href="<?php echo esc_url( posbank_vn_product_cat_link( $slug ) ); ?>">
								<div class="ico"><img src="<?php echo esc_url( $asset . 'assets/image/ico/' . $cat['icon'] ); ?>" alt=""/></div>
								<div class="txt"><?php echo esc_html( $cat['name'] ); ?></div>
							</a>
						</li>
					<?php endforeach; ?>
					<li>
						<a href="<?php echo esc_url( $products_url ); ?>">
							<div class="ico"><img src="<?php echo esc_url( $asset . 'assets/image/ico/ico-mob-hardware-list14.png' ); ?>" alt=""/></div>
							<div class="txt">Tất cả sản phẩm</div>
						</a>
					</li>
				</ul>
				<ul id="sb02" class="mob-sb-txt-list">
					<li><a href="<?php echo esc_url( home_url( '/gioi-thieu/' ) ); ?>">Tổng quan</a></li>
					<li><a href="<?php echo esc_url( home_url( '/chung-nhan/' ) ); ?>">Chứng nhận</a></li>
					<li><a href="<?php echo esc_url( home_url( '/linh-vuc-ung-dung/' ) ); ?>">Lĩnh vực ứng dụng</a></li>
					<li><a href="<?php echo esc_url( home_url( '/phan-phoi-viet-nam/' ) ); ?>">Phân phối tại Việt Nam</a></li>
				</ul>
				<ul id="sb05" class="mob-sb-txt-list">
					<li><a href="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">Trung tâm tải về</a></li>
					<li><a href="<?php echo esc_url( home_url( '/ho-tro-ky-thuat/' ) ); ?>">Hỗ trợ kỹ thuật</a></li>
					<li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a></li>
				</ul>
				<ul id="sb07" class="mob-sb-txt-list">
					<li><a href="<?php echo esc_url( $news_url ); ?>">Tin tức &amp; Sự kiện</a></li>
					<li><a href="<?php echo esc_url( $case_url ); ?>">Dự án tiêu biểu</a></li>
				</ul>
				<ul id="sb06" class="mob-sb-txt-list">
					<li><a href="<?php echo esc_url( $quote_url ); ?>">Tư vấn &amp; Báo giá</a></li>
					<li><a href="<?php echo esc_url( $tech_url ); ?>">Hỗ trợ kỹ thuật</a></li>
					<li><a href="tel:<?php echo esc_attr( $c['hotline_tel'] ); ?>">Hotline: <?php echo esc_html( $c['hotline'] ); ?></a></li>
				</ul>
			</div>
		</div>
	</header>
	<?php if ( ! $is_home ) : ?>
	<main class="pbvn-main">
	<?php endif; ?>
	<?php
}

/**
 * Khối footer + 2 popup (Bản quyền, Chính sách bảo mật).
 * Dùng chung cho trang chủ (đặt trong section fullpage) và trang con.
 */
function posbank_vn_footer_markup() {
	$asset = posbank_vn_asset();
	$c     = posbank_vn_contact_info();
	$cats  = posbank_vn_product_categories();

	$home         = trailingslashit( home_url( '/' ) );
	$iot_url      = home_url( '/giai-phap-iot/' );
	$oem_url      = home_url( '/oem-odm/' );
	$mdm_url      = home_url( '/mdm/' );
	$news_url     = home_url( '/tin-tuc/' );
	$case_url     = home_url( '/du-an/' );
	$products_url = home_url( '/san-pham/' );
	$quote_url    = posbank_vn_quote_url();
	$tech_url     = posbank_vn_tech_support_url();
	?>
	<footer>
		<div class="rela">
			<ul class="fnb-list">
				<li>
					<div class="tit_blue">Sản phẩm</div>
					<ul>
						<?php foreach ( $cats as $slug => $cat ) : ?>
							<li><a href="<?php echo esc_url( posbank_vn_product_cat_link( $slug ) ); ?>"><?php echo esc_html( $cat['name'] ); ?></a></li>
						<?php endforeach; ?>
						<li><a href="<?php echo esc_url( $products_url ); ?>">Tất cả sản phẩm</a></li>
					</ul>
				</li>
				<li>
					<div class="tit_blue">Giải pháp IoT</div>
					<ul><li><a href="<?php echo esc_url( $iot_url ); ?>">Embedded IoT</a></li></ul>
				</li>
				<li>
					<div class="tit_blue">OEM · ODM</div>
					<ul><li><a href="<?php echo esc_url( $oem_url ); ?>">OEM · ODM</a></li></ul>
				</li>
				<li>
					<div class="tit_blue">MDM</div>
					<ul><li><a href="<?php echo esc_url( $mdm_url ); ?>">MDM</a></li></ul>
				</li>
				<li>
					<div class="tit_blue">Giới thiệu</div>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/gioi-thieu/' ) ); ?>">Tổng quan</a></li>
						<li><a href="<?php echo esc_url( home_url( '/chung-nhan/' ) ); ?>">Chứng nhận</a></li>
						<li><a href="<?php echo esc_url( home_url( '/linh-vuc-ung-dung/' ) ); ?>">Lĩnh vực ứng dụng</a></li>
						<li><a href="<?php echo esc_url( home_url( '/phan-phoi-viet-nam/' ) ); ?>">Phân phối tại Việt Nam</a></li>
					</ul>
				</li>
				<li>
					<div class="tit_blue">Hỗ trợ</div>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/trung-tam-tai-ve/' ) ); ?>">Trung tâm tải về</a></li>
						<li><a href="<?php echo esc_url( home_url( '/ho-tro-ky-thuat/' ) ); ?>">Hỗ trợ kỹ thuật</a></li>
						<li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a></li>
					</ul>
				</li>
				<li>
					<div class="tit_blue">Tin tức &amp; Dự án</div>
					<ul>
						<li><a href="<?php echo esc_url( $news_url ); ?>">Tin tức &amp; Sự kiện</a></li>
						<li><a href="<?php echo esc_url( $case_url ); ?>">Dự án tiêu biểu</a></li>
					</ul>
				</li>
				<li>
					<div class="tit_blue">Liên hệ</div>
					<ul>
						<li><a href="<?php echo esc_url( $quote_url ); ?>">Tư vấn &amp; Báo giá</a></li>
						<li><a href="<?php echo esc_url( $tech_url ); ?>">Hỗ trợ kỹ thuật</a></li>
					</ul>
				</li>
			</ul>
			<div class="cust-item-wrap">
				<div class="cust-header"><strong>Đăng ký nhận tin</strong><span>Cập nhật thông tin mới nhất từ POSBANK Việt Nam.</span></div>
				<div id="newsleeter" class="form-item">
					<input type="email" class="inp" id="subscribeEmail" placeholder="Nhập email của bạn" aria-label="Email nhận tin"/>
					<button id="subscribeBtn" type="button">Đăng ký</button>
				</div>
				<div id="pbvn-newsletter-msg" class="pbvn-newsletter-msg" role="status" aria-live="polite" hidden></div>
				<?php
				$pbvn_nl_cfg = array(
					'ajax_url' => admin_url( 'admin-ajax.php' ),
					'nonce'    => wp_create_nonce( 'pbvn_newsletter_nonce' ),
				);
				?>
				<script>window.pbvnNewsletter = <?php echo wp_json_encode( $pbvn_nl_cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;</script>
			</div>
		</div>

		<div class="com-rela index-footer">
			<div class="com-info flex-bx">
				<div class="left-bx">
					<div class="top-bx">
						<p class="logo-wh">
							<img src="<?php echo esc_url( $asset . 'assets/image/etc/etc-ci-logo-wh.png' ); ?>" alt="POSBANK"/>
						</p>
						<p>
							<a href="javascript:void(0)" id="pop-copy-trigger">Bản quyền</a>
							<a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>">Chính sách bảo mật</a>
						</p>
					</div>
					<div class="bottom-bx">
						<div class="txt pbvn-footer-contact">
							<strong><?php echo esc_html( $c['distributor'] ); ?></strong><br/>
							Nhà phân phối POSBANK tại Việt Nam<br/>
							Trụ sở Hà Nội: <?php echo esc_html( $c['address_hn'] ); ?><br/>
							Chi nhánh TP. Hồ Chí Minh: <?php echo esc_html( $c['address_hcm'] ); ?><br/>
							Chi nhánh Đà Nẵng: <?php echo esc_html( $c['address_dn'] ); ?><br/>
							Hotline: <a href="tel:<?php echo esc_attr( $c['hotline_tel'] ); ?>"><?php echo esc_html( $c['hotline'] ); ?></a> · Tel: (HN) <?php echo esc_html( $c['phone_hn'] ); ?> / (HCM) <?php echo esc_html( $c['phone_hcm'] ); ?><br/>
							Email: <a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a> · Website: <a href="<?php echo esc_url( $c['website'] ); ?>" target="_blank" rel="noopener">multimex.com.vn</a> · MST: <?php echo esc_html( $c['tax'] ); ?>
						</div>
					</div>
				</div>
				<div class="right-bx">
					<div class="ico-link-wrap">
						<ul class="ft-sns-list">
							<li><a href="<?php echo esc_url( $c['facebook'] ); ?>" target="_blank" rel="noopener" aria-label="Facebook Multimex"><img src="<?php echo esc_url( $asset . 'assets/image/ico/ico-ft-sns-list05.png' ); ?>" alt="Facebook"/></a></li>
							<li><a href="<?php echo esc_url( $c['website'] ); ?>" target="_blank" rel="noopener" aria-label="Website Multimex"><img src="<?php echo esc_url( $asset . 'assets/image/ico/ico-ft-sns-list06.png' ); ?>" alt="Website"/></a></li>
							<li><a href="mailto:<?php echo esc_attr( $c['email'] ); ?>" aria-label="Email Multimex"><img src="<?php echo esc_url( $asset . 'assets/image/ico/ico-ft-sns-list07.png' ); ?>" alt="Email"/></a></li>
							<li><a href="tel:<?php echo esc_attr( $c['hotline_tel'] ); ?>" aria-label="Hotline"><img src="<?php echo esc_url( $asset . 'assets/image/ico/ico-ft-sns-list08.png' ); ?>" alt="Hotline"/></a></li>
						</ul>
					</div>
					<div class="txt">Copyright © <?php echo esc_html( date_i18n( 'Y' ) ); ?> POSBANK Việt Nam – Vận hành bởi Multimex. Bản quyền thương hiệu &amp; hình ảnh thuộc POSBANK Co., Ltd.</div>
				</div>
			</div>
		</div>
	</footer>

	<div id="pop-copyright" class="popup">
		<div class="popup__dim"></div>
		<div class="popup__inner">
			<div class="popup__content">
				<h3>Thông báo bản quyền</h3>
				<div class="cont"><?php echo wp_kses_post( posbank_vn_copyright_content() ); ?></div>
			</div>
			<a href="javascript:void(0)" class="close-btn">Đóng</a>
		</div>
	</div>

	<div id="pop-privacy" class="popup">
		<div class="popup__dim"></div>
		<div class="popup__inner">
			<div class="popup__content">
				<h3>Chính sách bảo mật</h3>
				<div class="cont"><?php echo wp_kses_post( posbank_vn_privacy_content() ); ?></div>
			</div>
			<a href="javascript:void(0)" class="close-btn">Đóng</a>
		</div>
	</div>
	<?php
}

/**
 * Footer + scripts cho trang con.
 */
function posbank_vn_site_footer() {
	$asset = posbank_vn_asset();
	?>
	</main>
	<?php posbank_vn_footer_markup(); ?>
</div><!-- /.wrapper -->

<?php posbank_vn_render_floating_actions(); ?>
<script src="<?php echo esc_url( $asset . 'js/ui.js' ); ?>"></script>
<script src="<?php echo esc_url( $asset . 'js/common.js' ); ?>"></script>
<script src="<?php echo esc_url( $asset . 'js/posbank-vn.js' ); ?>"></script>
<script src="<?php echo esc_url( $asset . 'js/pbvn-frontend.js?ver=' . POSBANK_VN_VERSION ); ?>"></script>
<?php if ( is_post_type_archive( 'posbank_product' ) || is_tax( array( 'posbank_product_cat', 'posbank_product_series', 'posbank_product_os' ) ) ) : ?>
	<?php
	$pbvn_filter_cfg = array(
		'ajax_url'    => admin_url( 'admin-ajax.php' ),
		'nonce'       => wp_create_nonce( 'pbvn_product_filter_nonce' ),
		'archive_url' => home_url( '/san-pham/' ),
		'default_cat' => is_tax( 'posbank_product_cat' ) && get_queried_object() ? (string) get_queried_object()->slug : '',
	);
	?>
	<script>window.pbvnProductFilter = <?php echo wp_json_encode( $pbvn_filter_cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;</script>
	<script src="<?php echo esc_url( $asset . 'js/product-filter.js?ver=' . POSBANK_VN_VERSION ); ?>"></script>
<?php endif; ?>
<?php if ( is_singular( 'posbank_product' ) ) : ?>
	<script src="<?php echo esc_url( $asset . 'js/product-single.js?ver=' . POSBANK_VN_VERSION ); ?>"></script>
<?php endif; ?>
<?php if ( is_page( 'trung-tam-tai-ve' ) ) : ?>
	<?php
	$pbvn_dl_cfg = array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'pbvn_download_filter_nonce' ),
		'page_url' => home_url( '/trung-tam-tai-ve/' ),
	);
	?>
	<script>window.pbvnDownloadFilter = <?php echo wp_json_encode( $pbvn_dl_cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;</script>
	<script src="<?php echo esc_url( $asset . 'js/download-filter.js?ver=' . POSBANK_VN_VERSION ); ?>"></script>
<?php endif; ?>
<?php if ( is_page( 'faq' ) ) : ?>
	<script src="<?php echo esc_url( $asset . 'js/faq-accordion.js?ver=' . POSBANK_VN_VERSION ); ?>"></script>
<?php endif; ?>
<?php
if ( defined( 'FLUENTFORM' ) && wp_script_is( 'fluent-form-submission', 'enqueued' ) ) {
	wp_print_styles( array( 'fluent-form-styles', 'fluentform-public-default' ) );
	global $wp_scripts;
	if ( isset( $wp_scripts ) && $wp_scripts instanceof WP_Scripts ) {
		// ui.js đã nạp jQuery 3.4.1 ở trên, đánh dấu done để tránh in trùng jQuery.
		foreach ( array( 'jquery', 'jquery-core', 'jquery-migrate' ) as $jq_handle ) {
			if ( ! in_array( $jq_handle, $wp_scripts->done, true ) ) {
				$wp_scripts->done[] = $jq_handle;
			}
		}
	}
	$ff_handles = array( 'fluent-form-submission' );
	if ( wp_script_is( 'fluentform-advanced', 'enqueued' ) ) {
		$ff_handles[] = 'fluentform-advanced';
	}
	wp_print_scripts( $ff_handles );
}
?>
<?php if ( function_exists( 'is_customize_preview' ) && is_customize_preview() ) : ?>
	<?php wp_footer(); ?>
<?php endif; ?>
</body>
</html>
	<?php
}

/**
 * Tạo URL ảnh fallback nếu sản phẩm/tin tức chưa có ảnh đại diện.
 *
 * @param string $filename Tên file trong uploads/.
 * @return string
 */
function posbank_vn_fallback_image( $filename = 'forged-3.png' ) {
	return posbank_vn_asset( 'uploads/' . ltrim( $filename, '/' ) );
}

/**
 * Phân trang đơn giản dùng chung.
 *
 * @param WP_Query|null $query Query (mặc định global).
 */
function posbank_vn_pagination( $query = null ) {
	global $wp_query;
	$query = $query ? $query : $wp_query;
	if ( $query->max_num_pages <= 1 ) {
		return;
	}
	$links = paginate_links(
		array(
			'total'     => $query->max_num_pages,
			'current'   => max( 1, get_query_var( 'paged' ) ),
			'prev_text' => '‹ Trước',
			'next_text' => 'Sau ›',
			'type'      => 'array',
		)
	);
	if ( empty( $links ) ) {
		return;
	}
	echo '<nav class="pbvn-pagination" aria-label="Phân trang">';
	foreach ( $links as $link ) {
		echo '<span class="pbvn-page-link">' . wp_kses_post( $link ) . '</span>';
	}
	echo '</nav>';
}
