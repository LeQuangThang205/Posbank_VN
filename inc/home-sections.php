<?php
/**
 * POSBANK Việt Nam – Render slider sản phẩm & danh sách tin tức trên trang chủ.
 *
 * Dữ liệu lấy từ CPT posbank_product / posbank_news để quản trị độc lập.
 * Nếu chưa có dữ liệu, dùng phương án dự phòng để trang chủ vẫn hiển thị đẹp.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hero Banner Slider trang chủ (#main-slide .swiper-wrapper).
 * Đọc từ pbvn_site_settings['hero_slides']; fallback về bộ slide gốc khi chưa có ảnh slide nào.
 */
function posbank_vn_render_home_hero() {
	$asset  = posbank_vn_asset();
	$saved  = posbank_vn_get_setting( 'hero_slides', array() );
	$slides = array();

	if ( is_array( $saved ) ) {
		foreach ( $saved as $row ) {
			if ( empty( $row['enabled'] ) ) {
				continue;
			}
			$desktop = ! empty( $row['desktop_image'] ) ? trim( (string) $row['desktop_image'] ) : '';
			$mobile  = ! empty( $row['mobile_image'] ) ? trim( (string) $row['mobile_image'] ) : '';
			if ( '' === $desktop && '' === $mobile ) {
				continue;
			}
			if ( '' === $desktop ) {
				$desktop = $mobile;
			}
			if ( '' === $mobile ) {
				$mobile = $desktop;
			}
			$slides[] = array(
				'pc'       => $desktop,
				'tablet'   => $desktop,
				'mobile'   => $mobile,
				'subtitle' => isset( $row['subtitle'] ) ? (string) $row['subtitle'] : '',
				'title'    => isset( $row['title'] ) ? (string) $row['title'] : '',
				'cta_text' => ! empty( $row['cta_text'] ) ? (string) $row['cta_text'] : 'Xem thêm +',
				'cta_url'  => ! empty( $row['cta_url'] ) ? (string) $row['cta_url'] : '',
			);
		}
	}

	if ( empty( $slides ) ) {
		$slides = array(
			array(
				'pc'       => $asset . 'uploads/home_short_POSBANK.mp4',
				'tablet'   => $asset . 'uploads/home_short_POSBANK.mp4',
				'mobile'   => $asset . 'uploads/home_short_POSBANK.mp4',
				'subtitle' => 'Công ty sản xuất POS & Kiosk toàn cầu',
				'title'    => 'POSBANK',
				'cta_text' => 'Xem thêm +',
				'cta_url'  => posbank_vn_product_cat_link( 'pos' ),
			),
			array(
				'pc'       => $asset . 'uploads/MAZIC_K-2150_cut.mp4',
				'tablet'   => $asset . 'uploads/MAZIC_K-2150_cut.mp4',
				'mobile'   => $asset . 'uploads/MAZIC_K-2150_cut.mp4',
				'subtitle' => 'Kiosk đổi mới đột phá',
				'title'    => 'MAZIC K',
				'cta_text' => 'Xem thêm +',
				'cta_url'  => posbank_vn_product_cat_link( 'kiosk' ),
			),
			array(
				'pc'       => $asset . 'uploads/bg-main-banner-kds-left.jpg',
				'tablet'   => $asset . 'uploads/bg-main-banner-kds-left.jpg',
				'mobile'   => $asset . 'uploads/main-kds-mo.jpg',
				'subtitle' => 'Hệ thống màn hình hiển thị bếp siêu bền bỉ',
				'title'    => 'KDS',
				'cta_text' => 'Xem thêm +',
				'cta_url'  => posbank_vn_product_cat_link( 'kds' ),
			),
		);
	}

	foreach ( $slides as $slide ) {
		?>
		<div class="swiper-slide">
			<div class="media-wrap video-container"
				data-pc="<?php echo esc_url( $slide['pc'] ); ?>"
				data-mobile="<?php echo esc_url( $slide['mobile'] ); ?>"
				data-tablet="<?php echo esc_url( $slide['tablet'] ); ?>">
			</div>
			<div class="main-banner-txt-con txt-con-right">
				<div class="main-banner-txt-box txt-box-right">
					<div class="main-banner-txt-inner txt-inner-right">
						<ul>
							<?php if ( '' !== $slide['subtitle'] ) : ?>
								<li class="main-pro-intro"><?php echo esc_html( $slide['subtitle'] ); ?></li>
							<?php endif; ?>
							<?php if ( '' !== $slide['title'] ) : ?>
								<li class="main-pro-name"><?php echo esc_html( $slide['title'] ); ?></li>
							<?php endif; ?>
							<?php if ( '' !== $slide['cta_url'] ) : ?>
								<li><a href="<?php echo esc_url( $slide['cta_url'] ); ?>" class="more-btn"><?php echo esc_html( $slide['cta_text'] ); ?></a></li>
							<?php endif; ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

/**
 * Khối Giải pháp mở rộng trên trang chủ (IoT / OEM·ODM / MDM).
 */
function posbank_vn_render_home_solutions() {
	$asset = posbank_vn_asset();
	$items = array(
		array(
			'tag'   => 'Hệ thống nhúng IoT',
			'title' => 'Hệ thống nhúng & Bo mạch công nghiệp',
			'desc'  => 'Bo mạch chủ công nghiệp, máy tính nhúng không quạt PMC BOX, CR Box và nền tảng phần cứng chuyên sâu tối ưu cho tự động hóa & bán lẻ thông minh.',
			'image' => $asset . 'assets/image/etc/oemodm-03.jpg',
			'url'   => home_url( '/giai-phap-iot/' ),
			'cta'   => 'Khám phá giải pháp',
		),
		array(
			'tag'   => 'Sản xuất theo yêu cầu',
			'title' => 'Thiết kế & Sản xuất theo yêu cầu',
			'desc'  => 'Tùy biến thiết bị POS và Kiosk từ kiểu dáng, màu sắc đến cấu hình phần cứng và tích hợp thiết bị ngoại vi chuyên biệt cho dự án chuỗi lớn.',
			'image' => $asset . 'assets/image/etc/oemodm-01.jpg',
			'url'   => home_url( '/oem-odm/' ),
			'cta'   => 'Tìm hiểu dịch vụ',
		),
		array(
			'tag'   => 'Quản trị từ xa',
			'title' => 'Quản trị thiết bị tập trung từ xa',
			'desc'  => 'Giải pháp quản trị trực tuyến giúp đội ngũ kỹ thuật giám sát trạng thái, phân phối ứng dụng, đồng bộ cấu hình và bảo mật toàn bộ thiết bị Android POS.',
			'image' => $asset . 'assets/image/etc/mdm-configuration-01.jpg',
			'url'   => home_url( '/mdm/' ),
			'cta'   => 'Xem giải pháp quản trị',
		),
	);
	?>
	<div class="rela pbvn-home-solutions-inner">
		<div class="cont-header">
			<h2>Giải pháp mở rộng</h2>
			<span>Hệ sinh thái công nghệ toàn diện của POSBANK – đáp ứng linh hoạt bài toán<br>phần cứng nhúng, tùy biến dự án và quản trị thiết bị chuỗi cửa hàng.</span>
		</div>
		<div class="pbvn-solutions-grid">
			<?php foreach ( $items as $item ) : ?>
				<article class="pbvn-solution-card">
					<a class="pbvn-solution-media" href="<?php echo esc_url( $item['url'] ); ?>" aria-label="<?php echo esc_attr( $item['title'] ); ?>">
						<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy"/>
					</a>
					<div class="pbvn-solution-body">
						<span class="pbvn-solution-tag"><?php echo esc_html( $item['tag'] ); ?></span>
						<h3><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h3>
						<p><?php echo esc_html( $item['desc'] ); ?></p>
						<a class="pbvn-solution-link" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['cta'] ); ?> →</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/**
 * 4 ô Số liệu thương hiệu (Stats Counter) trên trang chủ.
 * Đọc động từ pbvn_site_settings['stats'], fallback mặc định nếu trống.
 */
function posbank_vn_render_home_stats() {
	$asset    = posbank_vn_asset();
	$defaults = posbank_vn_default_settings()['stats'];
	$saved    = posbank_vn_get_setting( 'stats', $defaults );
	$icons    = array(
		'assets/image/ico/kosdaq-ico.png',
		'assets/image/ico/peo-ico.png',
		'assets/image/ico/fac-ico.png',
		'assets/image/ico/ship_ico.png',
	);

	for ( $i = 0; $i < 4; $i++ ) {
		$num   = ! empty( $saved[ $i ]['number'] ) ? $saved[ $i ]['number'] : $defaults[ $i ]['number'];
		$label = ! empty( $saved[ $i ]['label'] ) ? $saved[ $i ]['label'] : $defaults[ $i ]['label'];
		$icon  = $asset . $icons[ $i ];
		?>
		<div>
			<ul class="grid-card">
				<li class="company-ico"><img src="<?php echo esc_url( $icon ); ?>" alt="<?php echo esc_attr( $label ); ?>"/></li>
				<li class="company-num"><?php echo esc_html( $num ); ?></li>
				<li class="company-disc"><?php echo esc_html( $label ); ?></li>
			</ul>
		</div>
		<?php
	}
}

/**
 * Slider sản phẩm trang chủ (#product-slide .swiper-wrapper).
 * Hiển thị đúng 5 dòng sản phẩm tiêu biểu chuẩn 1:1 posbank.com (FORGED, KDS, MAZIC PRIME, EDGE, PAI)
 * với bộ ảnh PNG tách nền chính gốc từ uploads/ và liên kết trực tiếp tới trang chi tiết CPT posbank_product.
 */
function posbank_vn_render_home_products() {
	$asset = posbank_vn_asset();
	$arrow = $asset . 'assets/image/ico/arrow-right-ico.png';

	$slides = array(
		array(
			'slug'       => 'forged-1560',
			'name'       => 'FORGED',
			'tagline'    => 'Máy POS cao cấp',
			'short_desc' => 'Hiệu năng mạnh mẽ, hỗ trợ đa dạng cổng kết nối ngoại vi',
			'image'      => $asset . 'uploads/forged-3.png',
			'link'       => posbank_vn_resolve_model_link( 'FORGED 1560' )['url'],
			'features'   => array(
				array( 'label' => 'Thân nhôm đúc nguyên khối', 'icon' => $asset . 'uploads/ico-versatile-list99.png' ),
				array( 'label' => 'Bộ xử lý Intel thế hệ 13 hiệu năng cao', 'icon' => $asset . 'uploads/ico-versatile-list52.png' ),
				array( 'label' => 'Hộp cổng mở rộng dạng trượt tiện lợi', 'icon' => $asset . 'uploads/ico-versatile-list103.png' ),
				array( 'label' => 'Linh hoạt lắp đặt với ngàm VESA', 'icon' => $asset . 'uploads/ico-versatile-list102.png' ),
			),
		),
		array(
			'slug'       => 'kds-2700',
			'name'       => 'KDS',
			'tagline'    => 'Màn hình hiển thị nhà bếp',
			'short_desc' => 'Độ bền vượt trội với thiết kế kháng nước, kháng bụi chuyên dụng',
			'image'      => $asset . 'uploads/etc-slide-product-kds.png',
			'link'       => posbank_vn_resolve_model_link( 'KDS 2700' )['url'],
			'features'   => array(
				array( 'label' => 'Hỗ trợ Windows và Android', 'icon' => $asset . 'uploads/ico-versatile-list03.png' ),
				array( 'label' => 'Phủ mạch bảo vệ & chuẩn kháng nước IP54', 'icon' => $asset . 'uploads/ico-versatile-list85.png' ),
				array( 'label' => 'Cấp nguồn qua cáp mạng PoE', 'icon' => $asset . 'uploads/ico-versatile-list91.png' ),
				array( 'label' => 'Màn hình lớn 27 inch chống chói', 'icon' => $asset . 'uploads/ico-versatile-list92.png' ),
			),
		),
		array(
			'slug'       => 'mazic-prime-1560',
			'name'       => 'MAZIC PRIME',
			'tagline'    => 'Máy POS cảm ứng',
			'short_desc' => 'Phân khúc cao cấp với tản nhiệt không quạt nâng cấp và thiết kế mỏng hơn',
			'image'      => $asset . 'uploads/etc-slide-product-mazic-prime.png',
			'link'       => posbank_vn_resolve_model_link( 'MAZIC PRIME 1560' )['url'],
			'features'   => array(
				array( 'label' => 'Thân nhôm đúc nguyên khối', 'icon' => $asset . 'uploads/ico-versatile-list99.png' ),
				array( 'label' => 'Vận hành không quạt êm ái 24/7', 'icon' => $asset . 'uploads/ico-versatile-list38.png' ),
				array( 'label' => 'Dễ dàng nâng cấp RAM và ổ cứng SSD', 'icon' => $asset . 'uploads/ico-versatile-list11.png' ),
				array( 'label' => 'Điều chỉnh độ cao & gập phẳng linh hoạt', 'icon' => $asset . 'uploads/ico-versatile-list65.png' ),
			),
		),
		array(
			'slug'       => 'edge-1560',
			'name'       => 'EDGE',
			'tagline'    => 'Máy POS siêu mỏng',
			'short_desc' => 'Thiết kế siêu mỏng, không quạt, hỗ trợ chứng nhận GMS và quản trị MDM',
			'image'      => $asset . 'uploads/etc-slide-product-edge.png',
			'link'       => posbank_vn_resolve_model_link( 'EDGE 1560' )['url'],
			'features'   => array(
				array( 'label' => 'Vi xử lý Android / Intel thế hệ mới', 'icon' => $asset . 'uploads/ico-apexa-a-1500-list02.png' ),
				array( 'label' => 'Thiết kế siêu mỏng, thanh lịch', 'icon' => $asset . 'uploads/ico-versatile-list69.png' ),
				array( 'label' => 'Chân đế gọn nhẹ, tiết kiệm diện tích quầy', 'icon' => $asset . 'uploads/ico-versatile-list06.png' ),
				array( 'label' => 'Màn hình phẳng không viền dễ vệ sinh', 'icon' => $asset . 'uploads/ico-versatile-list46.png' ),
			),
		),
		array(
			'slug'       => 'pai-1010',
			'name'       => 'PAI',
			'tagline'    => 'Thiết bị gọi món tại bàn',
			'short_desc' => 'Kiosk mini đặt bàn giúp khách hàng tự gọi món và thanh toán nhanh chóng',
			'image'      => $asset . 'uploads/etc-product-pai2.png',
			'link'       => posbank_vn_resolve_model_link( 'PAI 1010' )['url'],
			'features'   => array(
				array( 'label' => 'Màn hình cảm ứng 10.1 inch sắc nét', 'icon' => $asset . 'uploads/ico-versatile-list01.png' ),
				array( 'label' => 'Bộ vi xử lý 8 nhân mượt mà', 'icon' => $asset . 'uploads/ico-versatile-list03.png' ),
				array( 'label' => 'Chân đế xoay ngang linh hoạt', 'icon' => $asset . 'uploads/ico-versatile-list93.png' ),
				array( 'label' => 'Điều chỉnh góc nghiêng chống lóa', 'icon' => $asset . 'uploads/ico-versatile-list94.png' ),
			),
		),
	);

	foreach ( $slides as $p ) {
		posbank_vn_render_product_slide( $p, $asset, $arrow );
	}
}

/**
 * In một slide sản phẩm (dùng chung cho dữ liệu CPT và dự phòng).
 *
 * @param array  $p     Dữ liệu sản phẩm.
 * @param string $asset URL assets/posbank/.
 * @param string $arrow URL ảnh mũi tên.
 */
function posbank_vn_render_product_slide( $p, $asset, $arrow ) {
	$name  = ! empty( $p['name'] ) ? $p['name'] : ( ! empty( $p['title'] ) ? $p['title'] : '' );
	$image = ! empty( $p['image'] ) ? $p['image'] : posbank_vn_fallback_image();
	?>
	<div class="swiper-slide">
		<div class="product-wrap">
			<div class="pro-img-box">
				<img class="wimg" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $name ); ?>"/>
				<img class="mimg" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $name ); ?>"/>
				<img class="timg" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $name ); ?>"/>
			</div>
			<div class="pro-txt-box">
				<ul>
					<li class="pro-cate"><?php echo esc_html( $p['tagline'] ); ?></li>
					<li class="pro-name no-translate" translate="no"><?php echo esc_html( $name ); ?></li>
					<li class="pro-disc"><?php echo esc_html( $p['short_desc'] ); ?></li>
				</ul>
				<?php if ( ! empty( $p['features'] ) ) : ?>
					<div class="pro-icon">
						<?php foreach ( $p['features'] as $i => $feature ) : ?>
							<div class="pro-icon-wrap">
								<?php if ( ! empty( $feature['icon'] ) ) : ?>
									<img src="<?php echo esc_url( $feature['icon'] ); ?>" alt="icon<?php echo esc_attr( $i + 1 ); ?>"/>
								<?php endif; ?>
								<div class="pro-icon-label"><?php echo esc_html( $feature['label'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<div class="view-more">
					<a href="<?php echo esc_url( $p['link'] ); ?>">Xem thêm <img src="<?php echo esc_url( $arrow ); ?>" alt=""/></a>
				</div>
			</div>
		</div>
		<div class="swiper-button-next"><img src="<?php echo esc_url( $asset . 'assets/image/ico/swiper-button-next.png' ); ?>" alt=""/></div>
		<div class="swiper-button-prev"><img src="<?php echo esc_url( $asset . 'assets/image/ico/swiper-button-prev.png' ); ?>" alt=""/></div>
	</div>
	<?php
}

/**
 * Bộ 4 sự kiện tin tức chính gốc từ posbank.com (NRF 2027, GITEX 2026, RSPA 2026, COMPUTEX 2026),
 * dịch ngắn gọn chuẩn doanh nghiệp B2B kèm ảnh gốc cục bộ trong uploads/news_th/.
 *
 * @return array
 */
function posbank_vn_official_news_samples() {
	return array(
		array(
			'slug'    => 'nrf-2027',
			'title'   => 'NRF 2027',
			'date'    => '2026-12-20 09:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_th/newsroom-nrf-2027.jpg',
			'excerpt' => '10–12/01/2027 · Trung tâm Hội nghị Jacob K. Javits, New York, Hoa Kỳ · Gian hàng #3247.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm bán lẻ hàng đầu thế giới <strong>NRF 2027: Retail’s Big Show</strong> diễn ra từ ngày 10 đến 12/01/2027 tại Trung tâm Hội nghị Jacob K. Javits, New York, Hoa Kỳ (Gian hàng #3247).</p><p>Tại sự kiện, POSBANK giới thiệu hệ sinh thái thiết bị phần cứng mới nhất gồm dòng máy POS cao cấp FORGED, MAZIC PRIME, Kiosk tự phục vụ MAZIC K và giải pháp quản trị thiết bị tập trung cho chuỗi bán lẻ toàn cầu.</p><p>Tại Việt Nam, doanh nghiệp có thể liên hệ <strong>Multimex Việt Nam</strong> — nhà phân phối chính thức của POSBANK — để trải nghiệm sản phẩm mẫu và nhận tư vấn cấu hình trực tiếp.</p>',
		),
		array(
			'slug'    => 'gitex-global-2026',
			'title'   => 'GITEX Global 2026',
			'date'    => '2026-12-10 09:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_th/newsroom-gitex-2026.jpg',
			'excerpt' => '08–11/12/2026 · Trung tâm Triển lãm Dubai (DEC), Expo City Dubai, UAE.',
			'content' => '<p><strong>POSBANK</strong> góp mặt tại <strong>GITEX Global 2026</strong> — triển lãm công nghệ quy mô hàng đầu Trung Đông &amp; toàn cầu, diễn ra từ ngày 08 đến 11/12/2026 tại Trung tâm Triển lãm Dubai (DEC), Expo City Dubai.</p><p>Gian hàng POSBANK tập trung trình diễn các dòng máy POS không quạt, Kiosk tự thanh toán màn hình lớn và màn hình hiển thị nhà bếp chuẩn kháng bụi nước IP54 cho ngành bán lẻ và nhà hàng.</p>',
		),
		array(
			'slug'    => 'rspa-2026',
			'title'   => 'RSPA 2026',
			'date'    => '2026-07-26 09:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_th/newsroom-rspa-2026.jpg',
			'excerpt' => '26–29/07/2026 · Caesars Forum, Las Vegas, Hoa Kỳ · Triển lãm giải pháp công nghệ bán lẻ.',
			'content' => '<p><strong>POSBANK</strong> đồng hành cùng cộng đồng đối tác phần mềm và tích hợp hệ thống bán lẻ tại <strong>RSPA RetailNOW 2026</strong>, tổ chức từ ngày 26 đến 29/07/2026 tại Caesars Forum, Las Vegas, Hoa Kỳ.</p><p>Sự kiện là dịp giới thiệu năng lực thiết kế OEM·ODM theo dự án, thiết bị POS siêu mỏng EDGE và giải pháp gọi món tại bàn PAI dành cho chuỗi nhà hàng, khách sạn.</p>',
		),
		array(
			'slug'    => 'computex-2026',
			'title'   => 'COMPUTEX 2026',
			'date'    => '2026-06-02 09:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_th/newsroom-computex-2026.jpg',
			'excerpt' => '02–05/06/2026 · Trung tâm Triển lãm Đài Bắc Nangang · Phần cứng POS & Hệ thống nhúng.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm công nghệ quốc tế <strong>COMPUTEX 2026</strong> từ ngày 02 đến 05/06/2026 tại Trung tâm Triển lãm Đài Bắc Nangang, Đài Loan.</p><p>Tại triển lãm, POSBANK trưng bày trọn bộ giải pháp phần cứng bán lẻ, bo mạch công nghiệp, máy tính nhúng không quạt và máy in hóa đơn nhiệt tốc độ cao.</p>',
		),
	);
}

/**
 * Danh sách tin tức trang chủ (4 tin mới nhất — khung viền chuẩn posbank.com, ảnh gốc cục bộ).
 */
function posbank_vn_render_home_news() {
	$query = new WP_Query(
		array(
			'post_type'           => 'posbank_news',
			'post_status'         => 'publish',
			'posts_per_page'      => 4,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$n     = posbank_vn_get_news_data( get_the_ID(), 22 );
			$image = ! empty( $n['image'] ) ? $n['image'] : posbank_vn_asset( 'uploads/news_th/newsroom-nrf-2027.jpg' );
			?>
			<li>
				<div class="pic">
					<a href="<?php echo esc_url( $n['link'] ); ?>"><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $n['title'] ); ?>" loading="lazy" decoding="async"/></a>
				</div>
				<div class="cont">
					<div class="tit"><a href="<?php echo esc_url( $n['link'] ); ?>"><?php echo esc_html( $n['title'] ); ?></a></div>
					<div class="desc"><?php echo esc_html( $n['excerpt'] ); ?></div>
					<div class="etc">
						<a class="pbvn-news-readmore" href="<?php echo esc_url( $n['link'] ); ?>">Đọc thêm</a>
					</div>
				</div>
			</li>
			<?php
		}
		wp_reset_postdata();
		return;
	}

	/* -------- Dự phòng 4 sự kiện chính gốc khi chưa có bài tin -------- */
	foreach ( posbank_vn_official_news_samples() as $n ) {
		$img_url = posbank_vn_asset( $n['image'] );
		$link    = home_url( '/tin-tuc/' );
		?>
		<li>
			<div class="pic">
				<a href="<?php echo esc_url( $link ); ?>"><img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $n['title'] ); ?>" loading="lazy" decoding="async"/></a>
			</div>
			<div class="cont">
				<div class="tit"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $n['title'] ); ?></a></div>
				<div class="desc"><?php echo esc_html( $n['excerpt'] ); ?></div>
				<div class="etc">
					<a class="pbvn-news-readmore" href="<?php echo esc_url( $link ); ?>">Đọc thêm</a>
				</div>
			</div>
		</li>
		<?php
	}
}
