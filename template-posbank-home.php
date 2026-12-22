<?php
/**
 * Template Name: POSBANK Trang chủ
 * Description: Trang chủ POSBANK Việt Nam – giao diện theo posbank.com, nội dung tiếng Việt, vận hành bởi Multimex Việt Nam.
 *
 * Cách dùng: trang chủ tĩnh được gán template này (provisioning tự động),
 * hoặc xem nhanh: /?posbank_home=1
 *
 * @package hello-elementor-child
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$posbank_asset_base = posbank_vn_asset();
ob_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>POSBANK Việt Nam | Thiết bị POS, Kiosk, KDS &amp; giải pháp bán lẻ – Multimex</title>
<?php
if ( function_exists( 'posbank_vn_render_seo_head' ) ) {
	posbank_vn_render_seo_head(
		array(
			'title'       => 'POSBANK Việt Nam | Thiết bị POS, Kiosk, KDS & giải pháp bán lẻ – Multimex',
			'description' => 'POSBANK Việt Nam – nhà cung cấp thiết bị POS, Kiosk, KDS và giải pháp phần cứng cho bán lẻ, nhà hàng, khách sạn. Phân phối chính thức bởi Multimex Việt Nam.',
		)
	);
} else {
	echo '<meta name="description" content="POSBANK Việt Nam – nhà cung cấp thiết bị POS, Kiosk, KDS và giải pháp phần cứng cho bán lẻ, nhà hàng, khách sạn. Phân phối chính thức bởi Multimex Việt Nam."/>' . "\n";
}
?>
<link rel="apple-touch-icon" sizes="180x180" href="%%ASSET%%favicon/apple-touch-icon.png"/>
<link rel="icon" type="image/png" sizes="32x32" href="%%ASSET%%favicon/favicon-32x32.png"/>
<link rel="icon" type="image/png" sizes="16x16" href="%%ASSET%%favicon/favicon-16x16.png"/>
<meta name="theme-color" content="#006bcc"/>

<link rel="stylesheet" href="%%ASSET%%css/swiper.css"/>
<link rel="stylesheet" href="%%ASSET%%css/base.css"/>
<link rel="stylesheet" href="%%ASSET%%css/common.css"/>
<link rel="stylesheet" href="%%ASSET%%css/custom.css"/>
<link rel="stylesheet" href="%%ASSET%%css/fullpage.css"/>
<link rel="stylesheet" href="%%ASSET%%css/posbank-vn.css?ver=<?php echo esc_attr( POSBANK_VN_VERSION ); ?>"/>
<?php posbank_vn_render_tracking_head(); ?>

<!-- Typekit (font Klavika cho tiêu đề sản phẩm / banner, giống posbank.com) -->
<script>
(function(d){var config={kitId:'auj7vku',scriptTimeout:3000,async:true},h=d.documentElement,t=setTimeout(function(){h.className=h.className.replace(/\bwf-loading\b/g,"")+" wf-inactive";},config.scriptTimeout),tk=d.createElement("script"),f=false,s=d.getElementsByTagName("script")[0],a;h.className+=" wf-loading";tk.src='https://use.typekit.net/'+config.kitId+'.js';tk.async=true;tk.onload=tk.onreadystatechange=function(){a=this.readyState;if(f||a&&a!="complete"&&a!="loaded")return;f=true;clearTimeout(t);try{Typekit.load(config)}catch(e){}};s.parentNode.insertBefore(tk,s)})(document);
</script>

<!-- Vendor bundle: jQuery 3.4.1 + jQuery UI + AOS (giống ui.js của posbank.com) -->
<script src="%%ASSET%%js/ui.js"></script>
<script src="%%ASSET%%js/swiper.js"></script>
<script src="%%ASSET%%js/common.js"></script>
</head>
<body class="pbvn-home">

<div class="wrapper home">
<?php posbank_vn_site_header( array( 'context' => 'home' ) ); ?>

    <div class="container header-top" id="contents"><!-- start : container -->
        <div id="fullpage">
            <ul id="nav-menu">
                <li data-menuanchor="main"><a href="#main">TRANG CHỦ</a></li>
                <li data-menuanchor="products"><a href="#products">SẢN PHẨM</a></li>
                <li data-menuanchor="solutions"><a href="#solutions">GIẢI PHÁP</a></li>
                <li data-menuanchor="company"><a href="#company">CÔNG TY</a></li>
                <li data-menuanchor="news"><a href="#news">TIN TỨC</a></li>
            </ul>

            <section class="main-latest-wrap section">
                <div class="rela">
                    <!-- Swiper -->
                    <div id="main-slide" class="swiper-container">
                        <div class="swiper-wrapper">
                            <?php posbank_vn_render_home_hero(); ?>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </section>

            <section class="main-product-wrap hei-100vh section">
                <div class="rela">
                    <!-- Swiper -->
                    <div id="product-slide" class="swiper-container">
                        <div class="swiper-wrapper">
                            <?php posbank_vn_render_home_products(); ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="pbvn-home-solutions hei-100vh section">
                <?php posbank_vn_render_home_solutions(); ?>
            </section>

            <section class="main-company-wrap hei-100vh section">
                <div class="rela">
                    <div class="cont-header txt-wh">
                        <h2>Nhà cung cấp giải pháp POS hàng đầu thế giới</h2>
                        <span>POSBANK cam kết trở thành đối tác tin cậy trên phạm vi toàn cầu trong lĩnh vực giải pháp POS,<br>mang đến phần cứng và dịch vụ đổi mới giúp khách hàng thành công.</span>
                    </div>
                    <div class="grid-cont">
                        <?php posbank_vn_render_home_stats(); ?>
                    </div>
                    <?php $pbvn_c = posbank_vn_contact_info(); ?>
                    <p class="pbvn-company-note">Tại Việt Nam, POSBANK được phân phối chính thức bởi <strong><?php echo esc_html( $pbvn_c['short'] ); ?></strong> – Hotline <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a> · <a href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn</a></p>
                </div>
            </section>

        <section class="sub-page-wrap main-newsroom-wrap hei-100vh section">
        <div class="rela">
            <div class="cont-header">
                <h2>Tin tức</h2>
                <span>Cập nhật tin tức, dự án và hoạt động của POSBANK tại Việt Nam –<br>đồng hành cùng doanh nghiệp bán lẻ, nhà hàng và khách sạn.</span>
            </div>
            <div class="view-more"><a href="%%HOME%%tin-tuc/">Xem thêm <img src="%%ASSET%%assets/image/ico/arrow-right-ico.png" alt=""/></a></div>
            <div id="page-tab01" class="page-area on" style="padding-top:50px;">
                <div class="news-list-wrap">
                    <ul>
                        <?php posbank_vn_render_home_news(); ?>
                    </ul>
                </div>
            </div>
        </div>
        </section>
            
            <section class="section fp-auto-height">
            <?php posbank_vn_footer_markup(); ?>
            </section>
        </div>
    </div><!-- end : container -->
<?php posbank_vn_render_event_popup(); ?>
<?php posbank_vn_render_floating_actions(); ?>
<script src="%%ASSET%%js/custom.js"></script>
<script src="%%ASSET%%js/fullpage.js"></script>
<script src="%%ASSET%%js/home.js"></script>
<script src="%%ASSET%%js/pbvn-frontend.js?ver=<?php echo esc_attr( POSBANK_VN_VERSION ); ?>"></script>
<?php if ( function_exists( 'is_customize_preview' ) && is_customize_preview() ) : ?>
	<?php wp_footer(); ?>
<?php endif; ?>
</body>
</html>
<?php
$posbank_html = ob_get_clean();
echo posbank_vn_replace_placeholders( $posbank_html, $posbank_asset_base );
