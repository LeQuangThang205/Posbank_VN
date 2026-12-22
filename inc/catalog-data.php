<?php
/**
 * POSBANK Việt Nam – Dữ liệu danh mục phần cứng chuẩn POSBANK
 * (tham chiếu https://posbank.com/trans_hardware/all-list.php?trans=eng).
 *
 * Dùng để hiển thị lưới sản phẩm chuẩn .all-list-wrap tại /san-pham/ và
 * các danh mục con, đồng thời tự động liên kết tới bài viết posbank_product
 * tương ứng nếu quản trị viên đã tạo trong WP Admin.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Danh sách toàn bộ dòng sản phẩm POSBANK.
 *
 * @return array
 */
function posbank_vn_hardware_catalog() {
	return array(
		array(
			'title'     => 'FORGED',
			'category'  => 'POS cao cấp (Premium POS)',
			'cat_slug'  => 'all-in-one-pos',
			'image'     => 'assets/image/etc/All-product_forged_1560.jpg',
			'models'    => array( 'FORGED 1560', 'FORGED 1500' ),
		),
		array(
			'title'     => 'MAZIC PRIME',
			'category'  => 'POS cao cấp',
			'cat_slug'  => 'all-in-one-pos',
			'image'     => 'assets/image/etc/etc-all-list-mazic-prime.jpg',
			'models'    => array( 'MAZIC PRIME 1560', 'MAZIC PRIME 1500' ),
		),
		array(
			'title'     => 'MAZIC',
			'category'  => 'POS cao cấp',
			'cat_slug'  => 'all-in-one-pos',
			'image'     => 'assets/image/etc/etc-all-list-mazic-cl.jpg',
			'models'    => array( 'MAZIC 1560R/S', 'MAZIC 1500R/S', 'MAZIC CX-1560', 'MAZIC CX-1500' ),
		),
		array(
			'title'     => 'APEXA CORE',
			'category'  => 'Modular POS',
			'cat_slug'  => 'all-in-one-pos',
			'image'     => 'assets/image/etc/etc-all-list-apexa-core.jpg',
			'models'    => array( 'APEXA CORE 1560', 'APEXA CORE 1500', 'APEXA CX-1500' ),
		),
		array(
			'title'     => 'APEXA',
			'category'  => 'Modular POS',
			'cat_slug'  => 'all-in-one-pos',
			'image'     => 'assets/image/etc/etc-all-list-apexa-tl.jpg',
			'models'    => array( 'APEXA 2150', 'APEXA 1560FH', 'APEXA 1560', 'APEXA 1500', 'APEXA X-1500' ),
		),
		array(
			'title'     => 'EDGE',
			'category'  => 'Modular POS',
			'cat_slug'  => 'all-in-one-pos',
			'image'     => 'assets/image/etc/etc-all-list-edge-1560.jpg',
			'models'    => array( 'EDGE 1560' ),
		),
		array(
			'title'     => 'ACT',
			'category'  => 'Android POS',
			'cat_slug'  => 'all-in-one-pos',
			'image'     => 'assets/image/etc/etc-all-list-act.jpg',
			'models'    => array( 'ACT 1560' ),
		),
		array(
			'title'     => 'MINT',
			'category'  => 'All-in-one POS',
			'cat_slug'  => 'all-in-one-pos',
			'image'     => 'assets/image/etc/etc-all-list-mint.jpg',
			'models'    => array( 'MINT' ),
		),
		array(
			'title'     => 'MAZIC K-2150',
			'category'  => 'Kiosk',
			'cat_slug'  => 'kiosk',
			'image'     => 'assets/image/etc/etc-all-list-mazic-k-2150.jpg',
			'models'    => array( 'MAZIC K-2150' ),
		),
		array(
			'title'     => 'MAZIC K-1560',
			'category'  => 'Kiosk',
			'cat_slug'  => 'kiosk',
			'image'     => 'assets/image/etc/etc-all-list-mazic-k-1560.jpg',
			'models'    => array( 'MAZIC K-1560' ),
		),
		array(
			'title'     => 'MCK 3200',
			'category'  => 'Customized Kiosk',
			'cat_slug'  => 'kiosk',
			'image'     => 'assets/image/etc/etc-all-list-mck-3200.jpg',
			'models'    => array( 'MCK 3200' ),
		),
		array(
			'title'     => 'BIGPOS',
			'category'  => 'Kiosk',
			'cat_slug'  => 'kiosk',
			'image'     => 'assets/image/etc/etc-all-list-bigpos.jpg',
			'models'    => array( 'BIGPOS 2700', 'BIGPOS 2150' ),
		),
		array(
			'title'     => 'BCK',
			'category'  => 'Customized Kiosk',
			'cat_slug'  => 'kiosk',
			'image'     => 'assets/image/etc/etc-all-list-bck.jpg',
			'models'    => array( 'BCK 4300', 'BCK 3200' ),
		),
		array(
			'title'     => 'PTM',
			'category'  => 'Panel PC',
			'cat_slug'  => 'panel-pc',
			'image'     => 'assets/image/etc/etc-all-product-ptm.jpg',
			'models'    => array( 'PTM 2150' ),
		),
		array(
			'title'     => 'PTC',
			'category'  => 'Panel PC',
			'cat_slug'  => 'panel-pc',
			'image'     => 'assets/image/etc/etc-all-list-ptc.jpg',
			'models'    => array( 'PTC 2150', 'PTC 1560', 'PTC 1500' ),
		),
		array(
			'title'     => 'KDS',
			'category'  => 'Hệ thống hiển thị bếp (KDS)',
			'cat_slug'  => 'kds',
			'image'     => 'assets/image/etc/etc-all-list-kds.jpg',
			'models'    => array( 'KDS 2700', 'KDS 2150' ),
		),
		array(
			'title'     => 'PAI TAB',
			'category'  => 'Tablet',
			'cat_slug'  => 'tablet',
			'image'     => 'assets/image/etc/etc-all-product-pai-tab.jpg',
			'models'    => array( 'PAI TAB' ),
		),
		array(
			'title'     => 'PAI',
			'category'  => 'Mini Kiosk · Gọi món tại bàn',
			'cat_slug'  => 'table-ordering',
			'image'     => 'assets/image/etc/etc-all-list-pai-order.jpg',
			'models'    => array( 'PAI 1010' ),
		),
		array(
			'title'     => 'MG BOX',
			'category'  => 'Box PC',
			'cat_slug'  => 'box-pc',
			'image'     => 'assets/image/etc/etc-all-list-mgbox.jpg',
			'models'    => array( 'MG BOX' ),
		),
		array(
			'title'     => 'CR BOX',
			'category'  => 'Box PC',
			'cat_slug'  => 'box-pc',
			'image'     => 'assets/image/etc/etc-all-list-crbox.jpg',
			'models'    => array( 'CR BOX' ),
		),
		array(
			'title'     => 'POSMO',
			'category'  => 'Màn hình POS',
			'cat_slug'  => 'pos-monitor',
			'image'     => 'assets/image/etc/etc-all-list-posmo.png',
			'models'    => array( 'POSMO III' ),
		),
		array(
			'title'     => 'L Series',
			'category'  => 'Máy in không giấy (Linerless)',
			'cat_slug'  => 'linerless-printer',
			'image'     => 'assets/image/etc/All-product-L8.jpg',
			'models'    => array( 'L8' ),
		),
		array(
			'title'     => 'A SERIES',
			'category'  => 'Máy in POS',
			'cat_slug'  => 'pos-printer',
			'image'     => 'assets/image/etc/etc-all-list-a400-series.jpg',
			'models'    => array( 'A400' ),
		),
		array(
			'title'     => 'A SERIES',
			'category'  => 'Máy in POS',
			'cat_slug'  => 'pos-printer',
			'image'     => 'assets/image/etc/All-product-A250.jpg',
			'models'    => array( 'A250' ),
		),
		array(
			'title'     => 'A SERIES',
			'category'  => 'Máy in POS',
			'cat_slug'  => 'pos-printer',
			'image'     => 'assets/image/etc/etc-all-list-a-series.jpg',
			'models'    => array( 'A6E' ),
		),
		array(
			'title'     => 'A SERIES',
			'category'  => 'Máy in POS',
			'cat_slug'  => 'pos-printer',
			'image'     => 'assets/image/etc/etc-all-list-a8-series.jpg',
			'models'    => array( 'A8' ),
		),
		array(
			'title'     => 'A SERIES',
			'category'  => 'Máy in POS',
			'cat_slug'  => 'pos-printer',
			'image'     => 'assets/image/etc/etc-all-list-a11-series.jpg',
			'models'    => array( 'A11' ),
		),
		array(
			'title'     => 'CASH DRAWER',
			'category'  => 'Phụ kiện POS',
			'cat_slug'  => 'peripherals',
			'image'     => 'assets/image/etc/etc-all-list-cash-drawer.jpg',
			'models'    => array( 'EC 425' ),
			'extra_cls' => 'bn',
		),
	);
}

/**
 * Tìm URL cho một model trong danh mục chuẩn:
 * ưu tiên permalink bài viết posbank_product nếu đã tạo trong WP Admin,
 * nếu chưa có thì dẫn tới trang yêu cầu tư vấn / báo giá kèm tên model.
 *
 * @param string $model_name Tên model (VD: FORGED 1560).
 * @return array [ 'url' => string, 'is_post' => bool ]
 */
function posbank_vn_resolve_model_link( $model_name ) {
	static $map = null;
	if ( null === $map ) {
		$map   = array();
		$posts = get_posts(
			array(
				'post_type'      => 'posbank_product',
				'post_status'    => 'publish',
				'posts_per_page' => 200,
			)
		);
		foreach ( $posts as $post ) {
			$permalink = get_permalink( $post );
			$keys      = array(
				$post->post_title,
				$post->post_name,
				(string) posbank_vn_get_acf_or_meta( $post->ID, 'pb_model_code', '_pbvn_model', '' ),
				(string) get_post_meta( $post->ID, '_pbvn_model', true ),
			);
			foreach ( $keys as $raw_key ) {
				$raw_key = strtolower( trim( $raw_key ) );
				if ( '' === $raw_key ) {
					continue;
				}
				$map[ $raw_key ]                                       = $permalink;
				$map[ sanitize_title( $raw_key ) ]                     = $permalink;
				$map[ preg_replace( '/[^a-z0-9]/', '', $raw_key ) ]    = $permalink;
			}
		}
	}

	$norm = strtolower( trim( $model_name ) );
	$slug = sanitize_title( $model_name );
	$flat = preg_replace( '/[^a-z0-9]/', '', $norm );

	foreach ( array( $norm, $slug, $flat ) as $candidate ) {
		if ( '' !== $candidate && isset( $map[ $candidate ] ) ) {
			return array( 'url' => $map[ $candidate ], 'is_post' => true );
		}
	}

	return array( 'url' => posbank_vn_quote_url( $model_name ), 'is_post' => false );
}

/**
 * Tạo HTML Features Showcase xen kẽ ảnh – chữ cho nội dung chi tiết sản phẩm.
 * Ảnh dùng đường dẫn root-relative từ assets/posbank/ để không hardcode domain local.
 *
 * @param array $blocks Danh sách [kicker, title, desc, bullets, image].
 * @return string
 */
function posbank_vn_build_feature_showcase_html( $blocks ) {
	$html = '';
	foreach ( $blocks as $b ) {
		$img_rel = isset( $b['image'] ) ? ltrim( (string) $b['image'], '/' ) : '';
		$img_url = $img_rel ? wp_make_link_relative( posbank_vn_asset( $img_rel ) ) : '';
		$html   .= '<div class="pbvn-showcase-row">';
		$html   .= '<div class="pbvn-showcase-media">';
		if ( '' !== $img_url ) {
			$html .= '<img src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $b['title'] ) . '" loading="lazy" decoding="async"/>';
		}
		$html .= '</div>';
		$html .= '<div class="pbvn-showcase-text">';
		if ( ! empty( $b['kicker'] ) ) {
			$html .= '<span class="pbvn-showcase-kicker">' . esc_html( $b['kicker'] ) . '</span>';
		}
		$html .= '<h3>' . esc_html( $b['title'] ) . '</h3>';
		$html .= '<p>' . esc_html( $b['desc'] ) . '</p>';
		if ( ! empty( $b['bullets'] ) && is_array( $b['bullets'] ) ) {
			$html .= '<ul>';
			foreach ( $b['bullets'] as $li ) {
				$html .= '<li>' . esc_html( $li ) . '</li>';
			}
			$html .= '</ul>';
		}
		$html .= '</div></div>';
	}
	return $html;
}

/**
 * Bộ 14 blueprint sản phẩm chủ lực chuẩn hãng POSBANK phủ đủ 11 danh mục.
 * Dùng cho auto-seed/enrich an toàn (chỉ điền vào field/nội dung còn trống).
 *
 * @return array
 */
function posbank_vn_seeded_product_blueprints() {
	return array(
		array(
			'slug'            => 'mazic-prime-1560',
			'title'           => 'MAZIC PRIME 1560',
			'model'           => 'MAZIC PRIME 1560',
			'cat'             => 'all-in-one-pos',
			'series'          => 'MAZIC Series',
			'os'              => array( 'Windows' ),
			'badge'           => array( 'BEST' ),
			'sort_order'      => 10,
			'image'           => 'uploads/etc-slide-product-mazic-prime.png',
			'gallery'         => array(
				'assets/image/etc/etc-all-list-mazic-prime.jpg',
				'assets/image/etc/mazic-cs-01.jpg',
				'assets/image/etc/mazic-cs-02.jpg',
			),
			'short_desc'      => 'Máy POS All-in-One cao cấp 15.6" Full HD viền siêu mỏng, thân nhôm đúc nguyên khối không quạt, bản lề kép Dual-Hinge gập phẳng và hộp I/O mở rộng lên đến 10 cổng USB.',
			'highlights'      => "ico-versatile-list99.png | Thân nhôm đúc nguyên khối sang trọng\nico-versatile-list38.png | Hệ thống không quạt (Core & Celeron)\nico-versatile-list52.png | Intel Core i5/i3 Gen 12–13 & N97\nico-versatile-list65.png | Bản lề kép Dual-Hinge chỉnh góc & gập phẳng\nico-versatile-list11.png | Nâng cấp RAM và SSD M.2 nhanh chóng\nico-versatile-list103.png | Mở rộng tối đa 10 cổng USB qua I/O Box",
			'display_metrics' => "15.6\" | TFT LCD / PCAP Touch\n300 cd/m² | Độ sáng màn hình tiêu chuẩn\n1920 x 1080 | Độ phân giải Full HD\n7H | Kính cường lực chống vân tay",
			'cpu_variants'    => "MAZIC PRIME-1560 RL | Intel Core i3-1315U / i5-1335U (Gen 13)\nMAZIC PRIME-1560 AL | Intel Core i3-1215U / i5-1235U (Gen 12)\nMAZIC PRIME-1560 N97 | Intel Processor N97 (Fanless)",
			'applications'    => "Counter Top | Đặt quầy thu ngân chuỗi bán lẻ, thời trang & F&B\nFlat Folding | Gập phẳng tiết kiệm chi phí vận chuyển & bảo trì\n2nd Display Ready | Kết hợp màn hình khách hàng 9.7\" / 13.3\" hoặc VFD",
			'spec_system'     => "Bộ xử lý (CPU) | Intel Core i5-1335U / i3-1315U | Intel Core i5-1235U / i3-1215U | Intel N97\nBộ nhớ (RAM) | DDR4 8GB (nâng cấp tối đa 32GB) | DDR4 8GB (tối đa 32GB) | DDR4 8GB\nỔ cứng (Storage) | M.2 NVMe SSD 256GB / 512GB | M.2 SSD 128GB / 256GB | M.2 SSD 128GB / 256GB\nHệ điều hành | Windows 10/11 IoT Enterprise | Windows 10/11 IoT Enterprise | Windows 10/11 IoT",
			'spec_display'    => "Kích thước màn hình | 15.6 inch TFT LCD (đèn nền LED)\nĐộ phân giải | Full HD 1920 × 1080\nĐộ sáng | 300 cd/m² (typ.)\nCảm ứng | Projected Capacitive Touch (PCAP 10 điểm chạm), phủ chống vân tay AF\nKính bảo vệ | Kính cường lực độ cứng 7H, viền siêu mỏng",
			'spec_interface'  => "USB | Tối đa 10 cổng USB (gồm USB 3.0, USB 2.0, USB-C qua System & I/O Box)\nSerial / COM | Hỗ trợ cổng COM kết nối thiết bị ngoại vi (RJ-45 / DB9 tùy chọn)\nMạng LAN | 1 × Gigabit Ethernet (RJ-45)\nXuất hình | HDMI / Display output cho màn hình khách hàng\nKét đựng tiền | 1 × RJ-11 (Cash Drawer Port)\nÂm thanh | Line-out / Loa tích hợp",
			'spec_power'      => "Bộ nguồn | External Power Adapter (phù hợp cấu hình Core / I/O Box)\nTản nhiệt | Thiết kế không quạt (Fanless) vận hành êm ái 24/7",
			'spec_physical'   => "Chất liệu vỏ | Nhôm đúc nguyên khối (Aluminum Die-Casting)\nChân đế | Bản lề kép Dual-Hinge cho phép gập phẳng và điều chỉnh độ cao/góc nhìn\nNhiệt độ hoạt động | 0°C ~ 40°C (tiêu chuẩn thương mại)\nBảo trì | Khay RAM / SSD M.2 tháo lắp nhanh chóng",
			'spec_options'    => "Màn hình khách hàng | VFD (20×2 dòng), LCD phụ 9.7\" hoặc 13.3\" (có/không cảm ứng)\nĐầu đọc | MSR, Smart Card Reader (SCR), i-Button, cảm biến vân tay\nMở rộng I/O | External I/O Expansion Box cho quầy thu ngân đa thiết bị",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Display',
						'title'   => 'Màn hình 15.6" Full HD viền siêu mỏng, kính cường lực 7H',
						'desc'    => 'MAZIC PRIME 1560 sở hữu tấm nền 15.6 inch độ phân giải Full HD 1920 × 1080 sắc nét cùng độ sáng 300 cd/m². Cảm ứng điện dung PCAP phủ lớp chống vân tay (AF) và kính cường lực 7H chịu va đập, chống trầy xước vượt trội trong môi trường giao dịch tần suất cao.',
						'bullets' => array(
							'Màn hình True-Flat chống bám bụi và dễ lau chùi.',
							'Phản hồi cảm ứng nhạy ngay cả khi thao tác liên tục giờ cao điểm.',
						),
						'image'   => 'assets/image/etc/etc-all-list-mazic-prime.jpg',
					),
					array(
						'kicker'  => 'Processor',
						'title'   => 'Hiệu năng Intel thế hệ 12–13 mạnh mẽ, tản nhiệt không quạt',
						'desc'    => 'Tùy chọn đa dạng từ Intel N97 tiết kiệm điện đến Core i3/i5 thế hệ 12 và 13. Toàn bộ cấu hình vận hành không quạt (Fanless), giảm tiếng ồn, ngăn bụi bẩn và tăng độ bền linh kiện cho vận hành liên tục tại chuỗi cửa hàng.',
						'bullets' => array(
							'Sẵn sàng chạy phần mềm POS, F&B, ERP và thanh toán hiện đại.',
							'Hỗ trợ nâng cấp RAM DDR4 và SSD M.2 dễ dàng.',
						),
						'image'   => 'uploads/etc-slide-product-mazic-prime.png',
					),
					array(
						'kicker'  => 'Design',
						'title'   => 'Thân nhôm đúc nguyên khối & bản lề kép Dual-Hinge gập phẳng',
						'desc'    => 'Thiết kế vỏ nhôm đúc cao cấp giúp tản nhiệt tự nhiên hiệu quả và mang lại diện mạo sang trọng cho quầy thu ngân. Cơ cấu bản lề kép linh hoạt cho phép tùy chỉnh góc nhìn công thái học hoặc gập phẳng gọn gàng khi đóng gói vận chuyển.',
						'bullets' => array(
							'Giấu dây cáp gọn gàng bên trong thân chân đế.',
							'Tối ưu diện tích mặt quầy thu ngân hiện đại.',
						),
						'image'   => 'assets/image/etc/mazic-cs-01.jpg',
					),
					array(
						'kicker'  => 'Connectivity',
						'title'   => 'Kết nối mở rộng tối đa tới 10 cổng USB',
						'desc'    => 'Hỗ trợ kết hợp cổng trên thân máy và hộp mở rộng I/O Box ngoài giúp kết nối đồng thời máy in hóa đơn, máy quét mã vạch, cân điện tử, thiết bị thanh toán QR/thẻ và màn hình khách hàng.',
						'bullets' => array(
							'USB 3.0, USB 2.0, USB-C, Gigabit LAN và RJ-11 két tiền.',
							'Dễ dàng mở rộng cấu hình mà không cần thay mới toàn bộ máy.',
						),
						'image'   => 'assets/image/etc/mazic-cs-02.jpg',
					),
				)
			),
		),
		array(
			'slug'            => 'forged-1560',
			'title'           => 'FORGED 1560',
			'model'           => 'FORGED 1560',
			'cat'             => 'all-in-one-pos',
			'series'          => 'FORGED Series',
			'os'              => array( 'Windows' ),
			'badge'           => array( 'NEW' ),
			'sort_order'      => 20,
			'image'           => 'uploads/forged-3.png',
			'gallery'         => array( 'assets/image/etc/All-product_forged_1560.jpg' ),
			'short_desc'      => 'Flagship All-in-One POS thân nhôm đúc nguyên khối, Intel Core Gen 13, màn hình 15.6" FHD 350 cd/m² kính 7H và hộp I/O trượt dạng Slide-in hỗ trợ Powered USB.',
			'highlights'      => "ico-versatile-list99.png | Thân nhôm đúc nguyên khối chuẩn flagship\nico-versatile-list52.png | Bộ xử lý Intel Core i5/i3 Gen 13\nico-versatile-list103.png | Hộp I/O trượt dạng Slide-in hỗ trợ Powered USB\nico-versatile-list102.png | Linh hoạt lắp đặt với chuẩn VESA\nico-versatile-list85.png | Kháng bụi và chống nước văng hiệu quả\nico-versatile-list11.png | Nâng cấp RAM/SSD nhanh qua nắp sau",
			'display_metrics' => "15.6\" | TFT LCD / True-Flat PCAP\n350 cd/m² | Độ sáng cao dễ nhìn\n1920 x 1080 | Độ phân giải Full HD\n7H | Kính cường lực siêu bền",
			'cpu_variants'    => "FORGED 1560 i5 | Intel Core i5-1335U (Gen 13)\nFORGED 1560 i3 | Intel Core i3-1315U (Gen 13)",
			'applications'    => "Counter Top | Quầy thu ngân cao cấp cho chuỗi bán lẻ & nhà hàng\nVESA Mount | Gắn tay đỡ hoặc treo tường linh hoạt\nEasy Service | Hộp I/O trượt giúp thay thế/bảo trì trong vài phút",
			'spec_system'     => "Bộ xử lý (CPU) | Intel Core i5-1335U | Intel Core i3-1315U\nBộ nhớ (RAM) | DDR4 8GB / 16GB (SO-DIMM)\nỔ cứng (Storage) | M.2 NVMe SSD 256GB / 512GB\nHệ điều hành | Windows 10/11 IoT Enterprise",
			'spec_display'    => "Kích thước | 15.6 inch TFT LCD (viền siêu mỏng)\nĐộ phân giải | 1920 × 1080 (Full HD)\nĐộ sáng | 350 cd/m²\nCảm ứng | True-Flat PCAP Multi-Touch, kính 7H",
			'spec_interface'  => "Hộp I/O | Slide-in Type Expandable I/O Box\nUSB | USB 3.0 / USB 2.0 / USB-C / Powered USB (12V/24V tùy chọn)\nMạng LAN | 1 × Gigabit Ethernet (RJ-45)\nXuất hình | HDMI / DisplayPort (qua USB-C)\nKét tiền | 1 × RJ-11",
			'spec_power'      => "Bộ nguồn | External Power Adapter công suất cao\nTùy chọn cấp nguồn | Hỗ trợ Powered USB cấp điện trực tiếp ngoại vi",
			'spec_physical'   => "Vỏ máy | Aluminum Die-Casting, kháng bụi và nước văng\nGắn tường | Hỗ trợ chuẩn VESA\nBảo trì | Nắp sau mở nhanh khay RAM & SSD",
			'spec_options'    => "Màn hình phụ | 9.7\" / 10.1\" / 15.6\" Customer Display\nNgoại vi | MSR, NFC, i-Button, 2D Barcode Scanner",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Display',
						'title'   => 'Màn hình 15.6" độ sáng 350 cd/m² sắc nét mọi góc nhìn',
						'desc'    => 'Tấm nền Full HD 1920 × 1080 viền siêu mỏng, mặt kính cường lực 7H chống xước giúp hiển thị rõ ràng trong cả môi trường cửa hàng có ánh sáng mạnh.',
						'bullets' => array( 'Thiết kế True-Flat PCAP cảm ứng chính xác.', 'Chân đế chỉnh góc nhìn linh hoạt.' ),
						'image'   => 'assets/image/etc/All-product_forged_1560.jpg',
					),
					array(
						'kicker'  => 'Connectivity & Service',
						'title'   => 'Hộp I/O trượt Slide-in & Powered USB đột phá',
						'desc'    => 'Cơ chế hộp I/O trượt ra sau giúp kỹ thuật viên bảo trì hoặc nâng cấp cổng Powered USB mà không cần tháo rời thân máy.',
						'bullets' => array( 'Cấp nguồn trực tiếp cho máy in / máy quét qua Powered USB.', 'Rút ngắn tối đa thời gian dừng quầy khi bảo trì.' ),
						'image'   => 'uploads/forged-3.png',
					),
				)
			),
		),
		array(
			'slug'            => 'apexa-1560',
			'title'           => 'APEXA 1560',
			'model'           => 'APEXA 1560',
			'cat'             => 'all-in-one-pos',
			'series'          => 'APEXA Series',
			'os'              => array( 'Windows' ),
			'badge'           => array( 'BEST' ),
			'sort_order'      => 30,
			'image'           => 'assets/image/etc/etc-all-list-apexa-tl.jpg',
			'gallery'         => array( 'assets/image/etc/apexa-prime-01.jpg', 'assets/image/etc/apexa-prime-cs-01.jpg' ),
			'short_desc'      => 'All-in-One POS nhỏ gọn 15.6" Full HD độ sáng cao 400 nit, thiết kế tản nhiệt chống tràn nước và bảo trì nhanh không cần dụng cụ.',
			'highlights'      => "ico-versatile-list01.png | Màn hình 15.6\" FHD độ sáng lên tới 400 nit\nico-versatile-list06.png | Thiết kế gọn gàng tiết kiệm mặt quầy\nico-versatile-list85.png | Khe thông gió chống tràn nước và bụi bẩn\nico-versatile-list11.png | Bảo trì nhanh tool-less không cần dụng cụ\nico-versatile-list52.png | Đa tùy chọn Intel Core i5/i3, N97, J6412",
			'display_metrics' => "15.6\" | True-Flat Bezel-Free PCAP\n400 nit | Độ sáng nổi bật\n1920 x 1080 | Độ phân giải Full HD\nIP-Ready | Chống tràn & chống bụi",
			'cpu_variants'    => "APEXA 1560 Core | Intel Core i5-1235U / i3-1215U\nAPEXA 1560 Entry | Intel Processor N97 / Celeron J6412",
			'applications'    => "Retail & Cafe | Phù hợp quầy diện tích hẹp, quán café, trà sữa\nWall Mount | Hỗ trợ tháo chân đế gắn tường chuẩn VESA",
			'spec_system'     => "CPU | Intel Core i5-1235U / i3-1215U | Intel N97 / J6412\nRAM | DDR4 8GB / 16GB\nLưu trữ | M.2 SSD 128GB / 256GB / 512GB\nHệ điều hành | Windows 10/11 IoT",
			'spec_display'    => "Màn hình | 15.6\" TFT LCD LED Backlight\nĐộ phân giải | 1920 × 1080\nĐộ sáng | 400 nit\nCảm ứng | True-Flat Bezel-Free PCAP",
			'spec_interface'  => "USB | 6 × USB (tùy chọn mở rộng)\nSerial | 3 × COM\nLAN | 1 × Gigabit Ethernet\nXuất hình | HDMI / VGA (theo cấu hình)",
			'spec_power'      => "Nguồn | Adapter 12V / 19V DC tùy cấu hình CPU",
			'spec_physical'   => "Thiết kế | Khe thoát nhiệt đặc biệt chống nước văng & bụi\nLắp đặt | Để bàn / treo tường VESA",
			'spec_options'    => "Màn hình phụ | 9.7\" / 10.1\" / 15.6\" LCD, VFD\nNgoại vi | MSR, SCR, i-Button, Dallas Key",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Display & Style',
						'title'   => 'Độ sáng 400 nit vượt trội cho quầy cửa kính sáng',
						'desc'    => 'APEXA 1560 kết hợp màn hình không viền Full HD độ sáng 400 nit với đường nét hiện đại, dễ hòa hợp nhiều phong cách thiết kế cửa hàng.',
						'bullets' => array( 'Khả năng chống tràn nước tối ưu cho ngành F&B.', 'Tháo lắp linh kiện nhanh chóng, tiết kiệm thời gian vận hành.' ),
						'image'   => 'assets/image/etc/etc-all-list-apexa-tl.jpg',
					),
				)
			),
		),
		array(
			'slug'            => 'edge-1560',
			'title'           => 'EDGE 1560',
			'model'           => 'EDGE 1560',
			'cat'             => 'all-in-one-pos',
			'series'          => 'EDGE Series',
			'os'              => array( 'Windows', 'Android' ),
			'badge'           => array( 'NEW' ),
			'sort_order'      => 40,
			'image'           => 'uploads/etc-slide-product-edge.png',
			'gallery'         => array( 'assets/image/etc/etc-all-list-edge-1560.jpg' ),
			'short_desc'      => 'POS siêu mỏng không quạt hỗ trợ cả Windows và Android (chứng nhận Google GMS & quản trị MDM PCCL), tối ưu không gian quầy nhỏ.',
			'highlights'      => "ico-versatile-list69.png | Thiết kế siêu mỏng hiện đại\nico-versatile-list06.png | Chân đế nhỏ gọn tối ưu diện tích\nico-versatile-list46.png | Màn hình không viền True-Flat\nico-apexa-a-1500-list02.png | Tùy chọn Windows (Intel N95/N97) & Android\nico-versatile-list38.png | Vận hành không quạt êm ái",
			'display_metrics' => "15.6\" | True-Flat PCAP Touch\n300 cd/m² | Độ sáng LED Backlight\n1920 x 1080 | Độ phân giải Full HD\nGMS / MDM | Sẵn sàng quản trị từ xa",
			'cpu_variants'    => "EDGE 1560 Windows | Intel Processor N95 / N97\nEDGE 1560 Android | ARM Cortex-A72 + Cortex-A53",
			'applications'    => "Minimalist Counter | Cửa hàng boutique, café hiện đại, take-away\nChain Store | Dễ dàng đồng bộ qua nền tảng MDM PCCL",
			'spec_system'     => "CPU | Intel N95 / N97 (Windows) | ARM Cortex-A72/A53 (Android)\nRAM | 8GB DDR4 | 4GB LPDDR4\nLưu trữ | 128GB/256GB SSD | 32GB/64GB eMMC\nHệ điều hành | Windows 10/11 IoT | Android (hỗ trợ GMS)",
			'spec_display'    => "Màn hình | 15.6\" TFT LCD, True-Flat PCAP\nĐộ phân giải | 1920 × 1080\nĐộ sáng | 300 cd/m²",
			'spec_interface'  => "USB | USB 3.0 / USB 2.0 / USB-C\nLAN | 1 × Gigabit Ethernet\nKét tiền | 1 × RJ-11\nKết nối khác | Serial / Wi-Fi / Bluetooth (tùy chọn)",
			'spec_power'      => "Nguồn | External Power Adapter 12V DC",
			'spec_physical'   => "Kiểu dáng | Siêu mỏng không quạt (Fanless Ultra-Slim)\nMàu sắc | Đen mờ / Trắng (theo đơn dự án)",
			'spec_options'    => "Phần mềm quản trị | Hỗ trợ MDM PCCL (Web Console)\nMàn hình phụ | Customer Display tùy chọn",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Slim & Smart',
						'title'   => 'Siêu mỏng, không quạt, hỗ trợ cả Android GMS & MDM PCCL',
						'desc'    => 'EDGE 1560 là lựa chọn lý tưởng cho các chuỗi cửa hàng muốn triển khai nhanh, quản lý đồng loạt ứng dụng bán hàng và cập nhật từ xa qua Web Console.',
						'bullets' => array( 'Chứng nhận Google Mobile Services trên bản Android.', 'Chiếm diện tích cực nhỏ trên quầy thu ngân.' ),
						'image'   => 'assets/image/etc/etc-all-list-edge-1560.jpg',
					),
				)
			),
		),
		array(
			'slug'            => 'mazic-k-2150',
			'title'           => 'MAZIC K-2150',
			'model'           => 'MAZIC K-2150',
			'cat'             => 'kiosk',
			'series'          => 'MAZIC K Series',
			'os'              => array( 'Windows', 'Android' ),
			'badge'           => array( 'BEST' ),
			'sort_order'      => 50,
			'image'           => 'assets/image/etc/etc-all-list-mazic-k-2150.jpg',
			'gallery'         => array( 'assets/image/etc/etc-all-list-mazic-k-1560.jpg', 'assets/image/etc/mazic-cs-01.jpg' ),
			'short_desc'      => 'Kiosk tự phục vụ màn hình 21.5" Full HD cảm ứng 10 điểm chạm, tùy chọn tích hợp máy in nhiệt 3", đầu đọc mã vạch 2D và thanh toán QR/NFC.',
			'highlights'      => "ico-versatile-list01.png | Màn hình cảm ứng lớn 21.5\" Full HD\nico-versatile-list52.png | Tùy chọn Windows (Intel) hoặc Android\nico-versatile-list103.png | Tích hợp máy in 3\", 2D Scanner, NFC\nico-versatile-list102.png | Lắp đặt dạng để bàn, treo tường hoặc chân đứng",
			'display_metrics' => "21.5\" | TFT LCD Full HD\n300 cd/m² | Độ sáng LED Backlight\n10 Points | Cảm ứng đa điểm PCAP\nAll-in-One | Sẵn sàng Self-Ordering",
			'cpu_variants'    => "MAZIC K-2150 WIN | Intel Core i5/i3 hoặc N97\nMAZIC K-2150 AND | Rockchip RK3399 / ARM",
			'applications'    => "Self-Ordering | Nhà hàng fast-food, trà sữa, food court\nSelf-Checkout | Siêu thị mini & cửa hàng tiện lợi\nCheck-in | Khách sạn, phòng khám & khu dịch vụ",
			'spec_system'     => "CPU | Intel Core i5 / i3 / N97 | ARM / Rockchip\nRAM | 8GB / 16GB | 4GB\nLưu trữ | 256GB SSD | 32GB/64GB eMMC\nOS | Windows 10/11 IoT | Android",
			'spec_display'    => "Kích thước | 21.5 inch TFT LCD\nĐộ phân giải | 1920 × 1080 Full HD\nCảm ứng | PCAP 10 điểm chạm",
			'spec_interface'  => "USB | 4+ USB (kèm kết nối nội bộ máy in/scanner)\nMạng | Gigabit Ethernet / Wi-Fi tùy chọn\nSerial | COM mở rộng cho thiết bị thanh toán",
			'spec_power'      => "Nguồn | Internal / External Power Supply phù hợp máy in 3\" tích hợp",
			'spec_physical'   => "Lắp đặt | Counter Top / Wall Mount / Floor Stand tùy chọn\nBảo trì | Mở cửa trước thay giấy in nhanh chóng",
			'spec_options'    => "Tích hợp | Máy in nhiệt 3\" cắt tự động, đầu đọc mã vạch 2D, MSR, NFC, giá gắn POS quẹt thẻ",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Self-Service',
						'title'   => 'Trải nghiệm tự gọi món và thanh toán liền mạch trên màn hình 21.5"',
						'desc'    => 'MAZIC K-2150 giúp giảm thời gian chờ đợi, tăng giá trị đơn hàng trung bình và giải phóng nhân sự phục vụ giờ cao điểm.',
						'bullets' => array( 'Thay cuộn giấy in dễ dàng ngay mặt trước.', 'Hỗ trợ cả lắp đặt chân đứng sàn lẫn treo tường gọn gàng.' ),
						'image'   => 'assets/image/etc/etc-all-list-mazic-k-2150.jpg',
					),
				)
			),
		),
		array(
			'slug'            => 'kds-2700',
			'title'           => 'KDS 2700',
			'model'           => 'KDS 2700',
			'cat'             => 'kds',
			'series'          => 'KDS Series',
			'os'              => array( 'Windows', 'Android' ),
			'badge'           => array( 'BEST' ),
			'sort_order'      => 60,
			'image'           => 'uploads/etc-slide-product-kds.png',
			'gallery'         => array( 'assets/image/etc/etc-all-list-kds.jpg' ),
			'short_desc'      => 'Hệ thống hiển thị bếp 27" Full HD siêu bền bỉ đạt chuẩn IP54, lớp phủ chống ẩm dầu mỡ, hỗ trợ cấp nguồn PoE và ăng-ten Wi-Fi ngoài.',
			'highlights'      => "ico-versatile-list01.png | Màn hình lớn 27\" Full HD chống chói\nico-versatile-list85.png | Chuẩn IP54 & lớp phủ bảng mạch chống ẩm\nico-versatile-list91.png | Hỗ trợ cấp nguồn PoE tiện lợi\nico-versatile-list92.png | Tương thích Bump Bar 20 phím lập trình",
			'display_metrics' => "27\" | TFT LCD Anti-Glare\n300 cd/m² | Hiển thị rõ trong bếp\nIP54 | Kháng nước & bụi bẩn\nPoE | Truyền nguồn & mạng 1 dây",
			'cpu_variants'    => "KDS 2700 Windows | Intel Processor N97 / N95\nKDS 2700 Android | Qualcomm QCS6490 / Rockchip RK3576 / RK3399",
			'applications'    => "Kitchen Display | Khu bếp nóng, bếp trung tâm chuỗi nhà hàng\nExpo & Bar | Khu ra món và quầy pha chế đồ uống",
			'spec_system'     => "CPU | Intel N97 / N95 | Qualcomm / Rockchip\nRAM | 8GB | 4GB\nLưu trữ | 128GB/256GB SSD | 32GB/64GB eMMC\nOS | Windows 10/11 IoT | Android",
			'spec_display'    => "Kích thước | 27 inch Full HD (1920 × 1080)\nĐộ sáng | 300 cd/m², phủ chống chói & chống vân tay\nCảm ứng | PCAP Multi-Touch",
			'spec_interface'  => "Mạng | Gigabit LAN (hỗ trợ PoE), Wi-Fi với ăng-ten ngoài\nUSB / I/O | Kết nối Bump Bar, máy in bếp, loa cảnh báo",
			'spec_power'      => "Nguồn | DC Adapter hoặc Power over Ethernet (PoE)",
			'spec_physical'   => "Độ bền | Chuẩn IP54 + lớp phủ bảo vệ mạch (Conformal Coating)\nLắp đặt | Treo tường, kệ, giá đỡ trần chuẩn VESA",
			'spec_options'    => "Phụ kiện | Bump Bar 20 phím tùy biến, giá treo VESA chịu lực",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Kitchen Grade',
						'title'   => 'Chuyên dụng cho môi trường bếp nóng ẩm khắc nghiệt',
						'desc'    => 'KDS 2700 được gia cường khả năng kháng bụi nước IP54 và phủ bảo vệ linh kiện bên trong, duy trì hoạt động liên tục trước hơi nóng, dầu mỡ và thao tác tốc độ cao.',
						'bullets' => array( 'Ăng-ten Wi-Fi ngoài tăng vùng phủ sóng trong bếp inox.', 'Hỗ trợ cấp nguồn PoE giảm tối đa dây đi điện.' ),
						'image'   => 'uploads/etc-slide-product-kds.png',
					),
				)
			),
		),
		array(
			'slug'            => 'pai-1010',
			'title'           => 'PAI 1010',
			'model'           => 'PAI 1010',
			'cat'             => 'table-ordering',
			'series'          => 'PAI Series',
			'os'              => array( 'Android' ),
			'badge'           => array( 'NEW' ),
			'sort_order'      => 70,
			'image'           => 'uploads/etc-product-pai2.png',
			'gallery'         => array( 'assets/image/etc/etc-all-list-pai-order.jpg' ),
			'short_desc'      => 'Mini Kiosk gọi món tại bàn màn hình cảm ứng 10.1", vi xử lý Octa-Core, thiết kế xoay ngang và chỉnh góc nghiêng tiện lợi.',
			'highlights'      => "ico-versatile-list01.png | Màn hình cảm ứng LCD 10.1 inch\nico-versatile-list03.png | Bộ xử lý Octa-Core mượt mà\nico-versatile-list93.png | Xoay ngang linh hoạt cho khách gọi món\nico-versatile-list94.png | Điều chỉnh góc nghiêng công thái học",
			'display_metrics' => "10.1\" | LCD Multi-Touch\nOcta-Core | Vi xử lý hiệu năng cao\nSwivel | Xoay ngang tiện dụng\nTilt | Chỉnh góc nghiêng mượt",
			'cpu_variants'    => "PAI 1010 Android | Octa-Core ARM Processor",
			'applications'    => "Table Ordering | Nhà hàng lẩu nướng, quán ăn, beer club\nMini Kiosk | Quầy lễ tân và đặt dịch vụ nhanh",
			'spec_system'     => "CPU | Octa-Core Processor\nRAM / Lưu trữ | 4GB / 32GB (tùy cấu hình dự án)\nHệ điều hành | Android",
			'spec_display'    => "Kích thước | 10.1 inch LCD\nCảm ứng | PCAP Multi-Touch",
			'spec_interface'  => "Kết nối | Wi-Fi, Bluetooth, LAN / USB-C",
			'spec_power'      => "Nguồn | DC Adapter / Đế cấp nguồn gọn gàng",
			'spec_physical'   => "Chân đế | Xoay ngang, chỉnh góc nghiêng, cố định bàn ăn",
			'spec_options'    => "Tùy chọn | Giá gắn đầu đọc NFC/QR thanh toán tại bàn",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Table Ordering',
						'title'   => 'Tăng tốc độ gọi món ngay tại bàn khách hàng',
						'desc'    => 'PAI 1010 giúp khách tự xem thực đơn trực quan, gọi thêm món tức thì về bếp và giảm đáng kể áp lực phục vụ giờ cao điểm.',
						'bullets' => array( 'Xoay ngang và nghiêng mượt mà phù hợp mọi vị trí ngồi.', 'Thiết kế gọn nhẹ, sang trọng trên bàn ăn.' ),
						'image'   => 'uploads/etc-product-pai2.png',
					),
				)
			),
		),
		array(
			'slug'            => 'ptm-2150',
			'title'           => 'PTM 2150',
			'model'           => 'PTM 2150',
			'cat'             => 'panel-pc',
			'series'          => 'PTM Series',
			'os'              => array( 'Windows' ),
			'badge'           => array(),
			'sort_order'      => 80,
			'image'           => 'assets/image/etc/etc-all-product-ptm.jpg',
			'gallery'         => array( 'assets/image/etc/etc-all-list-ptc.jpg' ),
			'short_desc'      => 'Panel PC cảm ứng công nghiệp 21.5" Full HD tối ưu cho tích hợp kiosk, hiển thị thông tin và tự động hóa nhà máy.',
			'highlights'      => "ico-versatile-list01.png | Màn hình công nghiệp 21.5\" Full HD\nico-versatile-list102.png | Tương thích VESA & lắp âm tủ\nico-versatile-list38.png | Thiết kế tản nhiệt không quạt",
			'display_metrics' => "21.5\" | Full HD Panel PC\n1920 x 1080 | Sắc nét công nghiệp\nVESA | Lắp đặt đa hướng\n24/7 | Vận hành liên tục",
			'cpu_variants'    => "PTM 2150 | Intel Core / Celeron tùy chọn",
			'applications'    => "Smart Factory | Bảng điều khiển dây chuyền & kho vận\nOEM Integration | Lắp âm tủ Kiosk & hệ thống tự động",
			'spec_system'     => "CPU | Intel Core i5 / i3 / Celeron / N97\nRAM | DDR4 8GB / 16GB\nLưu trữ | M.2 SSD 128GB / 256GB",
			'spec_display'    => "Màn hình | 21.5 inch TFT LCD FHD, PCAP Touch",
			'spec_interface'  => "I/O | USB, LAN Gigabit, Serial COM, HDMI",
			'spec_power'      => "Nguồn | DC Power Adapter công nghiệp",
			'spec_physical'   => "Lắp đặt | VESA Mount / Panel Mount âm tủ",
			'spec_options'    => "Tùy chọn | Kính chống chói, khung mặt trước chuẩn bảo vệ cao",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Industrial Panel PC',
						'title'   => 'Bền bỉ 24/7 cho Kiosk OEM và tự động hóa',
						'desc'    => 'PTM 2150 được thiết kế mỏng gọn, linh hoạt lắp đặt trong nhà máy, bệnh viện, trạm thông tin và các dự án OEM/ODM.',
						'bullets' => array( 'Khung kim loại chắc chắn, tản nhiệt ổn định.', 'Dễ tích hợp cảm biến và ngoại vi công nghiệp.' ),
						'image'   => 'assets/image/etc/etc-all-product-ptm.jpg',
					),
				)
			),
		),
		array(
			'slug'            => 'pai-tab',
			'title'           => 'PAI TAB',
			'model'           => 'PAI TAB',
			'cat'             => 'tablet',
			'series'          => 'PAI Series',
			'os'              => array( 'Android' ),
			'badge'           => array(),
			'sort_order'      => 90,
			'image'           => 'assets/image/etc/etc-all-product-pai-tab.jpg',
			'gallery'         => array(),
			'short_desc'      => 'Máy tính bảng POS di động chuyên dụng cho nhân viên phục vụ, order tại bàn và kiểm kho linh hoạt.',
			'highlights'      => "ico-versatile-list06.png | Nhẹ gọn dễ cầm thao tác cả ca làm việc\nico-versatile-list03.png | Nền tảng Android hiệu năng ổn định\nico-versatile-list102.png | Hỗ trợ đế sạc nhanh & dock cố định",
			'display_metrics' => "Mobile | Cầm tay di động\nPCAP | Cảm ứng đa điểm mượt\nWi-Fi | Kết nối băng tần kép\nDock | Sạc & mở rộng cổng",
			'cpu_variants'    => "PAI TAB | Android Mobile POS Platform",
			'applications'    => "Tableside Order | Nhân viên gọi món tại bàn nhà hàng\nQueue Busting | Thanh toán lưu động giảm ùn tắc quầy",
			'spec_system'     => "Hệ điều hành | Android\nBộ nhớ | 4GB RAM / 32GB–64GB lưu trữ",
			'spec_display'    => "Cảm ứng | Màn hình cảm ứng điện dung đa điểm sắc nét",
			'spec_interface'  => "Không dây | Wi-Fi, Bluetooth, NFC tùy chọn",
			'spec_power'      => "Pin | Pin dung lượng cao cho 1 ca vận hành + Dock sạc",
			'spec_physical'   => "Vỏ | Chống va đập nhẹ, thiết kế bo tròn cầm chắc tay",
			'spec_options'    => "Phụ kiện | Dock sạc bàn, dây đeo tay cầm, bao da bảo vệ",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Mobile POS',
						'title'   => 'Linh hoạt phục vụ từ bàn ăn đến quầy thanh toán lưu động',
						'desc'    => 'PAI TAB giúp đội ngũ nhân viên chốt đơn trực tiếp bên cạnh khách hàng, đồng bộ tức thì về bếp và máy thu ngân trung tâm.',
						'bullets' => array( 'Pin bền bỉ đáp ứng trọn ca làm việc.', 'Tùy chọn đế dock biến thành máy POS để bàn gọn nhẹ.' ),
						'image'   => 'assets/image/etc/etc-all-product-pai-tab.jpg',
					),
				)
			),
		),
		array(
			'slug'            => 'mg-box',
			'title'           => 'MG BOX',
			'model'           => 'MG BOX',
			'cat'             => 'box-pc',
			'series'          => 'Box PC',
			'os'              => array( 'Windows' ),
			'badge'           => array(),
			'sort_order'      => 100,
			'image'           => 'assets/image/etc/etc-all-list-mgbox.jpg',
			'gallery'         => array( 'assets/image/etc/etc-all-list-crbox.jpg' ),
			'short_desc'      => 'Máy tính nhúng không quạt MG BOX vỏ nhôm nhỏ gọn, đa cổng USB/Serial/LAN chuyên dụng cho Kiosk, màn hình KDS và bảng quảng cáo số.',
			'highlights'      => "ico-versatile-list38.png | Thiết kế không quạt bền bỉ\nico-versatile-list06.png | Kích thước nhỏ gọn giấu kín sau màn hình\nico-versatile-list103.png | Đa dạng cổng USB, COM, HDMI, LAN",
			'display_metrics' => "Fanless | Không quạt êm ái\nDual Out | Hỗ trợ xuất nhiều màn hình\nCompact | Lắp đặt giấu kín\n24/7 | Độ tin cậy thương mại",
			'cpu_variants'    => "MG BOX | Intel Core / Celeron / N97 tùy chọn",
			'applications'    => "Digital Signage | Điều khiển màn hình quảng cáo sảnh\nKiosk & KDS Core | Bộ xử lý trung tâm cho màn hình cảm ứng",
			'spec_system'     => "CPU | Intel Core i5 / i3 / Celeron\nRAM | DDR4 8GB / 16GB\nSSD | M.2 SSD 128GB / 256GB / 512GB",
			'spec_display'    => "Xuất hình | HDMI / DisplayPort / VGA (tùy phiên bản)",
			'spec_interface'  => "I/O | Nhiều cổng USB, Serial COM, Gigabit Ethernet",
			'spec_power'      => "Nguồn | External DC Power Adapter",
			'spec_physical'   => "Vỏ | Khung kim loại tản nhiệt thụ động, hỗ trợ gắn VESA",
			'spec_options'    => "Tùy chọn | Wi-Fi/Bluetooth, giá đỡ gắn sau màn hình",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Embedded Box PC',
						'title'   => 'Trái tim xử lý gọn nhẹ cho mọi hệ thống POS, Kiosk & Signage',
						'desc'    => 'MG BOX dễ dàng bố trí sau màn hình hoặc trong hộc tủ kín, đảm bảo vận hành liên tục và kết nối ổn định với mọi ngoại vi.',
						'bullets' => array( 'Khung vỏ nhôm tản nhiệt tự nhiên không cần quạt.', 'Đầy đủ cổng Serial/USB cho thiết bị ngoại vi POS.' ),
						'image'   => 'assets/image/etc/etc-all-list-mgbox.jpg',
					),
				)
			),
		),
		array(
			'slug'            => 'posmo-iii',
			'title'           => 'POSMO III',
			'model'           => 'POSMO III',
			'cat'             => 'pos-monitor',
			'series'          => 'POSMO Series',
			'os'              => array( 'Windows' ),
			'badge'           => array(),
			'sort_order'      => 110,
			'image'           => 'assets/image/etc/etc-all-list-posmo.png',
			'gallery'         => array(),
			'short_desc'      => 'Màn hình cảm ứng POSMO III phẳng không viền PCAP, độ bền cao và linh hoạt kết nối HDMI/VGA/USB cho quầy thu ngân.',
			'highlights'      => "ico-versatile-list46.png | Thiết kế phẳng không viền tinh tế\nico-versatile-list01.png | Cảm ứng PCAP chính xác, nhạy\nico-versatile-list102.png | Tương thích gắn tay đỡ VESA",
			'display_metrics' => "True-Flat | Cảm ứng phẳng không viền\nPCAP | Đa điểm mượt mà\nVESA | Dễ dàng gắn giá đỡ\nMulti-In | Cổng HDMI / VGA / USB",
			'cpu_variants'    => "POSMO III | Màn hình cảm ứng kết nối ngoài (External Monitor)",
			'applications'    => "Box PC Pair | Ghép nối cùng MG BOX / CR BOX\nCustomer Monitor | Màn hình phụ tương tác cho khách hàng",
			'spec_system'     => "Loại thiết bị | Màn hình cảm ứng POS chuyên dụng (không kèm CPU)",
			'spec_display'    => "Tấm nền | TFT LCD LED Backlight, cảm ứng PCAP",
			'spec_interface'  => "Tín hiệu | HDMI / VGA, USB Touch",
			'spec_power'      => "Nguồn | DC Power Adapter 12V",
			'spec_physical'   => "Lắp đặt | Chân đế để bàn hoặc VESA Mount",
			'spec_options'    => "Tùy chọn | Giá treo tường, phụ kiện đầu đọc MSR",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'POS Monitor',
						'title'   => 'Hiển thị sắc nét, cảm ứng mượt mà cho mọi quầy thu ngân',
						'desc'    => 'POSMO III ghép nối hoàn hảo với dòng Box PC hoặc đóng vai trò màn hình hiển thị phụ hiện đại tại điểm bán.',
						'bullets' => array( 'Mặt kính chống bụi, dễ lau chùi hằng ngày.', 'Tín hiệu HDMI/VGA linh hoạt tương thích cao.' ),
						'image'   => 'assets/image/etc/etc-all-list-posmo.png',
					),
				)
			),
		),
		array(
			'slug'            => 'a11',
			'title'           => 'A11',
			'model'           => 'A11',
			'cat'             => 'pos-printer',
			'series'          => 'A Series',
			'os'              => array( 'Windows', 'Android' ),
			'badge'           => array( 'BEST' ),
			'sort_order'      => 120,
			'image'           => 'assets/image/etc/etc-all-list-a11-series.jpg',
			'gallery'         => array( 'assets/image/etc/etc-all-list-a8-series.jpg', 'assets/image/etc/All-product-A250.jpg' ),
			'short_desc'      => 'Máy in hóa đơn nhiệt 80mm tốc độ cao, dao cắt tự động bền bỉ, thiết kế nhỏ gọn hỗ trợ USB, Serial và LAN.',
			'highlights'      => "ico-versatile-list06.png | Thiết kế vuông gọn đặt vừa mọi quầy\nico-versatile-list103.png | Hỗ trợ USB / Serial / LAN linh hoạt\nico-versatile-list85.png | Hoạt động bền bỉ tần suất in cao",
			'display_metrics' => "80mm | Khổ giấy in nhiệt tiêu chuẩn\n250 mm/s | Tốc độ in nhanh\nAuto Cut | Dao cắt giấy tự động\nUSB/LAN | Dễ dàng kết nối",
			'cpu_variants'    => "A11 Standard | USB + Serial + Ethernet",
			'applications'    => "Receipt | In hóa đơn quầy thu ngân bán lẻ & siêu thị\nKitchen Order | In phiếu gọi món tại khu bếp / quầy bar",
			'spec_system'     => "Phương pháp in | In nhiệt trực tiếp (Direct Thermal)\nKhổ giấy | 80mm / 58mm (tùy chỉnh thanh chắn)",
			'spec_display'    => "Đèn báo | LED trạng thái nguồn, lỗi, hết giấy",
			'spec_interface'  => "Cổng kết nối | USB, Serial, Ethernet (LAN), RJ-11 két tiền",
			'spec_power'      => "Nguồn | Adapter 24V DC tiêu chuẩn POSBANK",
			'spec_physical'   => "Kích thước | Nhỏ gọn, nắp mở thay giấy phía trên tiện lợi",
			'spec_options'    => "Tương thích | Bộ lệnh ESC/POS, driver Windows / Linux / Android",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Thermal Printer',
						'title'   => 'Tốc độ in nhanh, giảm thiểu kẹt giấy trong giờ cao điểm',
						'desc'    => 'Máy in hóa đơn dòng A Series A11 đáp ứng trọn vẹn nhu cầu in liên tục tại siêu thị, nhà hàng và chuỗi bán lẻ.',
						'bullets' => array( 'Thay cuộn giấy chỉ trong vài giây.', 'Tương thích rộng rãi với các phần mềm bán hàng tại Việt Nam.' ),
						'image'   => 'assets/image/etc/etc-all-list-a11-series.jpg',
					),
				)
			),
		),
		array(
			'slug'            => 'l8',
			'title'           => 'L8',
			'model'           => 'L8',
			'cat'             => 'linerless-printer',
			'series'          => 'L Series',
			'os'              => array( 'Windows', 'Android' ),
			'badge'           => array( 'NEW' ),
			'sort_order'      => 130,
			'image'           => 'assets/image/etc/All-product-L8.jpg',
			'gallery'         => array(),
			'short_desc'      => 'Máy in nhãn không giấy nền Linerless L8 thân thiện môi trường, cắt nhãn tự động linh hoạt chiều dài cho F&B, trà sữa và giao hàng.',
			'highlights'      => "ico-versatile-list06.png | Không rác thải giấy nền (Eco-friendly)\nico-versatile-list103.png | Hỗ trợ cả USB / LAN / Wi-Fi tùy chọn\nico-versatile-list85.png | Thiết kế chống dính keo chuyên dụng",
			'display_metrics' => "Linerless | Không giấy nền tiết kiệm\nAuto Cut | Cắt nhãn theo nội dung\nF&B Ready | Chuyên tem ly & đơn giao\nESC/POS | Tương thích dễ dàng",
			'cpu_variants'    => "L8 Linerless | In nhãn dán trực tiếp không lớp đế",
			'applications'    => "Coffee & Tea | In tem dán ly trà sữa, cà phê mang đi\nDelivery | In nhãn túi đơn hàng giao đồ ăn nhanh",
			'spec_system'     => "Công nghệ | Direct Thermal Linerless\nHỗ trợ cuộn nhãn | Nhãn nhiệt không lớp đế chống dính",
			'spec_display'    => "Đèn báo | LED trạng thái & cảm biến nhận diện nhãn",
			'spec_interface'  => "Kết nối | USB, LAN (Wi-Fi/Bluetooth tùy chọn)",
			'spec_power'      => "Nguồn | Adapter 24V DC",
			'spec_physical'   => "Cấu tạo | Trục cuộn phủ chống dính keo đặc biệt",
			'spec_options'    => "Driver | Hỗ trợ Windows, Android, SDK tích hợp",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Linerless Label Printer',
						'title'   => 'Giải pháp in tem nhãn sạch sẽ, giảm rác thải cho chuỗi F&B',
						'desc'    => 'L8 loại bỏ hoàn toàn lớp giấy đế bỏ đi sau mỗi tem dán, giúp tăng số lượng tem trên mỗi cuộn và giữ quầy pha chế luôn gọn gàng.',
						'bullets' => array( 'Chiều dài nhãn tự động co giãn theo số món/ghi chú.', 'Hạn chế kẹt keo nhờ cơ chế dao cắt chuyên dụng.' ),
						'image'   => 'assets/image/etc/All-product-L8.jpg',
					),
				)
			),
		),
		array(
			'slug'            => 'ec-425',
			'title'           => 'EC 425',
			'model'           => 'EC 425',
			'cat'             => 'peripherals',
			'series'          => 'Cash Drawer',
			'os'              => array( 'Windows', 'Android' ),
			'badge'           => array(),
			'sort_order'      => 140,
			'image'           => 'assets/image/etc/etc-all-list-cash-drawer.jpg',
			'gallery'         => array(),
			'short_desc'      => 'Két đựng tiền thu ngân EC 425 khung thép chắc chắn, 5 ngăn tiền giấy / 8 ngăn xu, ổ khóa 3 chế độ an toàn và kết nối RJ-11.',
			'highlights'      => "ico-versatile-list99.png | Khung thép sơn tĩnh điện chịu lực cao\nico-versatile-list103.png | Cổng kết nối RJ-11 tương thích mọi máy in POS\nico-versatile-list11.png | Khay tiền tháo rời dễ kiểm đếm",
			'display_metrics' => "5B / 8C | 5 ngăn giấy · 8 ngăn xu\nRJ-11 | Mở tự động qua máy in\n3-Pos | Khóa cơ 3 chế độ an toàn\nSteel | Vỏ thép chịu lực bền bỉ",
			'cpu_variants'    => "EC 425 | Két tiền tiêu chuẩn 425mm",
			'applications'    => "Cashier Desk | Đồng bộ quầy thu ngân bán lẻ, nhà hàng, siêu thị",
			'spec_system'     => "Cấu tạo ngăn | 5 ngăn tiền giấy (kẹp inox) + 8 ngăn tiền xu tháo rời",
			'spec_display'    => "Khóa | Khóa 3 vị trí (Khóa cứng / Mở bằng tín hiệu / Mở thủ công)",
			'spec_interface'  => "Kết nối | RJ-11 (kích mở từ máy in hóa đơn / máy POS)",
			'spec_power'      => "Điện áp kích mở | 12V / 24V DC (theo chuẩn máy in)",
			'spec_physical'   => "Chất liệu | Thép dày sơn tĩnh điện bền đẹp, ray bi trượt êm",
			'spec_options'    => "Phụ kiện | Khe nhét hóa đơn/phiếu chi phía trước mặt két",
			'content'         => posbank_vn_build_feature_showcase_html(
				array(
					array(
						'kicker'  => 'Cash Drawer',
						'title'   => 'Bền bỉ hàng trăm nghìn chu kỳ đóng mở mỗi năm',
						'desc'    => 'Két đựng tiền EC 425 kết hợp ray bi mượt mà, kẹp giữ tiền kim loại chắc chắn và khóa an toàn 3 vị trí giúp bảo quản tiền mặt hiệu quả tại quầy thu ngân.',
						'bullets' => array( 'Tương thích hầu hết máy in hóa đơn có cổng RJ-11.', 'Khay ngăn dễ dàng vệ sinh và sắp xếp mệnh giá.' ),
						'image'   => 'assets/image/etc/etc-all-list-cash-drawer.jpg',
					),
				)
			),
		),
	);
}
