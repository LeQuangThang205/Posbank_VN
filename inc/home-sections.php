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
				'cta_url'  => posbank_vn_product_cat_link( 'all-in-one-pos' ),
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
				'subtitle' => 'Hệ thống Kitchen Display siêu bền bỉ',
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
			'tag'   => 'Embedded IoT',
			'title' => 'Hệ thống nhúng & Bo mạch IoT',
			'desc'  => 'Bo mạch chủ Mini-ITX/SOM, máy tính nhúng PMC BOX, CR Box và nền tảng phần cứng công nghiệp tối ưu cho tự động hoá & bán lẻ thông minh.',
			'image' => $asset . 'assets/image/etc/oemodm-03.jpg',
			'url'   => home_url( '/giai-phap-iot/' ),
			'cta'   => 'Khám phá IoT',
		),
		array(
			'tag'   => 'OEM · ODM',
			'title' => 'Thiết kế & Sản xuất theo yêu cầu',
			'desc'  => 'Tùy biến thiết bị POS và Kiosk từ kiểu dáng, màu sắc đến cấu hình phần cứng và tích hợp ngoại vi chuyên biệt cho dự án chuỗi lớn.',
			'image' => $asset . 'assets/image/etc/oemodm-01.jpg',
			'url'   => home_url( '/oem-odm/' ),
			'cta'   => 'Tìm hiểu OEM·ODM',
		),
		array(
			'tag'   => 'MDM · PCCL',
			'title' => 'Quản trị thiết bị tập trung từ xa',
			'desc'  => 'Giải pháp Web Console giúp đội ngũ IT giám sát trạng thái, phân phối ứng dụng, đồng bộ cấu hình và bảo mật toàn bộ thiết bị Android POS.',
			'image' => $asset . 'assets/image/etc/mdm-01.jpg',
			'url'   => home_url( '/mdm/' ),
			'cta'   => 'Xem giải pháp MDM',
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
 */
function posbank_vn_render_home_products() {
	$asset = posbank_vn_asset();
	$arrow = $asset . 'assets/image/ico/arrow-right-ico.png';

	$query = new WP_Query(
		array(
			'post_type'           => 'posbank_product',
			'post_status'         => 'publish',
			'posts_per_page'      => 5,
			'orderby'             => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$p = posbank_vn_get_product_data( get_the_ID() );
			posbank_vn_render_product_slide( $p, $asset, $arrow );
		}
		wp_reset_postdata();
		return;
	}

	/* -------- Dự phòng khi chưa có sản phẩm nào trong admin -------- */
	$fallback = array(
		array(
			'name'       => 'FORGED 1560',
			'tagline'    => 'POS cao cấp',
			'short_desc' => 'Hiệu năng mạnh mẽ, hỗ trợ đa dạng cổng I/O',
			'image'      => $asset . 'uploads/forged-3.png',
			'link'       => posbank_vn_resolve_model_link( 'FORGED 1560' )['url'],
			'features'   => array(
				array( 'label' => 'Thân nhôm đúc nguyên khối', 'icon' => $asset . 'uploads/ico-versatile-list99.png' ),
				array( 'label' => 'Bộ xử lý Intel thế hệ 13 hiệu năng cao', 'icon' => $asset . 'uploads/ico-versatile-list52.png' ),
				array( 'label' => 'Hộp I/O mở rộng dạng trượt', 'icon' => $asset . 'uploads/ico-versatile-list103.png' ),
				array( 'label' => 'Linh hoạt lắp đặt với giá đỡ VESA', 'icon' => $asset . 'uploads/ico-versatile-list102.png' ),
			),
		),
		array(
			'name'       => 'KDS 2700',
			'tagline'    => 'Hệ thống hiển thị bếp (Kitchen Display System)',
			'short_desc' => 'Độ bền vượt trội với thiết kế chống nước, chống bụi',
			'image'      => $asset . 'uploads/etc-slide-product-kds.png',
			'link'       => posbank_vn_resolve_model_link( 'KDS 2700' )['url'],
			'features'   => array(
				array( 'label' => 'Bộ xử lý Windows / Android', 'icon' => $asset . 'uploads/ico-versatile-list03.png' ),
				array( 'label' => 'Lớp phủ bảo vệ & chuẩn IP54', 'icon' => $asset . 'uploads/ico-versatile-list85.png' ),
				array( 'label' => 'Nguồn PoE', 'icon' => $asset . 'uploads/ico-versatile-list91.png' ),
				array( 'label' => 'Thiết kế dạng Kiosk', 'icon' => $asset . 'uploads/ico-versatile-list92.png' ),
			),
		),
		array(
			'name'       => 'MAZIC PRIME 1560',
			'tagline'    => 'POS Terminal',
			'short_desc' => 'Dành cho phân khúc cao cấp với tản nhiệt nâng cấp và thiết kế mỏng hơn',
			'image'      => $asset . 'uploads/etc-slide-product-mazic-prime.png',
			'link'       => posbank_vn_resolve_model_link( 'MAZIC PRIME 1560' )['url'],
			'features'   => array(
				array( 'label' => 'Thân nhôm đúc', 'icon' => $asset . 'uploads/ico-versatile-list99.png' ),
				array( 'label' => 'Hệ thống không quạt (Core và Celeron)', 'icon' => $asset . 'uploads/ico-versatile-list38.png' ),
				array( 'label' => 'Dễ dàng nâng cấp RAM và SSD', 'icon' => $asset . 'uploads/ico-versatile-list11.png' ),
				array( 'label' => 'Điều chỉnh độ cao & góc nhìn', 'icon' => $asset . 'uploads/ico-versatile-list65.png' ),
			),
		),
		array(
			'name'       => 'EDGE 1560',
			'tagline'    => 'POS Terminal',
			'short_desc' => 'Thiết kế siêu mỏng, không quạt, hỗ trợ xác thực GMS và giải pháp MDM',
			'image'      => $asset . 'uploads/etc-slide-product-edge.png',
			'link'       => posbank_vn_resolve_model_link( 'EDGE 1560' )['url'],
			'features'   => array(
				array( 'label' => 'Bộ xử lý Android / Intel mới nhất', 'icon' => $asset . 'uploads/ico-apexa-a-1500-list02.png' ),
				array( 'label' => 'Thiết kế mỏng, hiện đại', 'icon' => $asset . 'uploads/ico-versatile-list69.png' ),
				array( 'label' => 'Kích thước gọn nhẹ, tiết kiệm không gian quầy', 'icon' => $asset . 'uploads/ico-versatile-list06.png' ),
				array( 'label' => 'Màn hình không viền, giao diện tối ưu', 'icon' => $asset . 'uploads/ico-versatile-list46.png' ),
			),
		),
		array(
			'name'       => 'PAI 1010',
			'tagline'    => 'Gọi món tại bàn',
			'short_desc' => 'Kiosk mini cho phép khách hàng gọi món và thanh toán tại bàn',
			'image'      => $asset . 'uploads/etc-product-pai2.png',
			'link'       => posbank_vn_resolve_model_link( 'PAI 1010' )['url'],
			'features'   => array(
				array( 'label' => 'Màn hình cảm ứng LCD 10.1 inch', 'icon' => $asset . 'uploads/ico-versatile-list01.png' ),
				array( 'label' => 'Bộ xử lý Octa-core', 'icon' => $asset . 'uploads/ico-versatile-list03.png' ),
				array( 'label' => 'Xoay ngang linh hoạt', 'icon' => $asset . 'uploads/ico-versatile-list93.png' ),
				array( 'label' => 'Điều chỉnh góc nghiêng', 'icon' => $asset . 'uploads/ico-versatile-list94.png' ),
			),
		),
	);

	foreach ( $fallback as $p ) {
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
 * Danh sách tin tức trang chủ (4 tin mới nhất).
 */
function posbank_vn_render_home_news() {
	$asset = posbank_vn_asset();

	$query = new WP_Query(
		array(
			'post_type'           => 'posbank_news',
			'post_status'         => 'publish',
			'posts_per_page'      => 4,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$n = posbank_vn_get_news_data( get_the_ID(), 26 );
			$image = ! empty( $n['image'] ) ? $n['image'] : posbank_vn_fallback_image( 'bg-main-banner-kds-left.jpg' );
			?>
			<li>
				<div class="pic">
					<a href="<?php echo esc_url( $n['link'] ); ?>"><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $n['title'] ); ?>"/></a>
				</div>
				<div class="cont">
					<div class="tit"><a href="<?php echo esc_url( $n['link'] ); ?>"><?php echo esc_html( $n['title'] ); ?></a></div>
					<div class="desc"><?php echo esc_html( $n['excerpt'] ); ?></div>
					<div class="etc">
						<button type="button" onclick="location.href='<?php echo esc_url( $n['link'] ); ?>'">Đọc thêm</button>
					</div>
				</div>
			</li>
			<?php
		}
		wp_reset_postdata();
		return;
	}

	/* -------- Dự phòng khi chưa có tin tức -------- */
	$fallback = array(
		array(
			'title'   => 'Multimex phân phối POSBANK tại Việt Nam',
			'excerpt' => 'POSBANK chính thức đồng hành cùng Multimex Việt Nam trong việc cung cấp các giải pháp POS, Kiosk và KDS cho thị trường Việt Nam.',
			'image'   => posbank_vn_asset( 'uploads/news_th/Newsroom_NRF%202027.jpg' ),
			'link'    => home_url( '/tin-tuc/' ),
		),
		array(
			'title'   => 'Giải pháp KDS cho nhà hàng, quán cà phê',
			'excerpt' => 'Hệ thống hiển thị bếp (KDS) của POSBANK giúp tối ưu vận hành, giảm sai sót và nâng cao trải nghiệm phục vụ khách hàng.',
			'image'   => posbank_vn_asset( 'uploads/news_th/Newsroom_GITEX%202026.jpg' ),
			'link'    => home_url( '/tin-tuc/' ),
		),
		array(
			'title'   => 'Kiosk MAZIC K – Trải nghiệm tự phục vụ mới',
			'excerpt' => 'Thiết kế hiện đại, màn hình cảm ứng lớn cùng khả năng tùy biến cao, MAZIC K phù hợp cho bán lẻ, khách sạn và dịch vụ.',
			'image'   => posbank_vn_asset( 'uploads/bg-main-banner-kds-left.jpg' ),
			'link'    => home_url( '/tin-tuc/' ),
		),
		array(
			'title'   => 'POSBANK đồng hành chuyển đổi số bán lẻ',
			'excerpt' => 'Các giải pháp phần cứng POSBANK giúp doanh nghiệp Việt Nam chuẩn hóa vận hành và sẵn sàng cho tăng trưởng.',
			'image'   => posbank_vn_asset( 'uploads/etc-slide-product-mazic-prime.png' ),
			'link'    => home_url( '/tin-tuc/' ),
		),
	);
	foreach ( $fallback as $n ) {
		?>
		<li>
			<div class="pic">
				<a href="<?php echo esc_url( $n['link'] ); ?>"><img src="<?php echo esc_url( $n['image'] ); ?>" alt="<?php echo esc_attr( $n['title'] ); ?>"/></a>
			</div>
			<div class="cont">
				<div class="tit"><a href="<?php echo esc_url( $n['link'] ); ?>"><?php echo esc_html( $n['title'] ); ?></a></div>
				<div class="desc"><?php echo esc_html( $n['excerpt'] ); ?></div>
				<div class="etc">
					<button type="button" onclick="location.href='<?php echo esc_url( $n['link'] ); ?>'">Đọc thêm</button>
				</div>
			</div>
		</li>
		<?php
	}
}
