<?php
/**
 * Dữ liệu 24 Dự án tiêu biểu (Case Study) chính gốc từ posbank.com/marketing/case.php
 * (đủ 5 trang, 5 dự án/trang, 100% Việt hóa & dùng ảnh cục bộ trong uploads/case_official/).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Chuyển mảng các mục structured (<dt>/<dd><ul><li>) thành HTML chuẩn .vpw-cont của posbank.com.
 *
 * @param array<int, array{heading:string, bullets:string[]}> $sections Danh sách mục.
 * @return string
 */
function posbank_vn_build_case_dl_html( $sections ) {
	if ( empty( $sections ) || ! is_array( $sections ) ) {
		return '';
	}
	$out = '<dl>';
	foreach ( $sections as $sec ) {
		$heading = isset( $sec['heading'] ) ? trim( (string) $sec['heading'] ) : '';
		$bullets = isset( $sec['bullets'] ) && is_array( $sec['bullets'] ) ? $sec['bullets'] : array();
		if ( '' === $heading && empty( $bullets ) ) {
			continue;
		}
		$out .= '<dt>' . esc_html( $heading ) . '</dt><dd><ul>';
		foreach ( $bullets as $b ) {
			$out .= '<li>' . esc_html( $b ) . '</li>';
		}
		$out .= '</ul></dd>';
	}
	$out .= '</dl>';
	return $out;
}

/**
 * Trả về trọn bộ 24 dự án tiêu biểu chính gốc POSBANK theo đúng thứ tự trên posbank.com/marketing/case.php.
 *
 * @return array<int, array<string, mixed>>
 */
function posbank_vn_official_case_studies() {
	$raw = array(
		// =========================================================================
		// TRANG 1 (1 - 5)
		// =========================================================================
		array(
			'slug'     => 'kiosk-ngoai-troi-cho-quan-ca-phe-robot-24-7',
			'title'    => 'Kiosk bán ngoài trời cho chuỗi quán cà phê Robot vận hành 24/7',
			'date'     => '2023-01-11 12:00:00',
			'year'     => '2023',
			'industry' => 'fb-nha-hang',
			'client'   => 'Chuỗi quán cà phê Robot tự động 24/7',
			'location' => 'Hàn Quốc',
			'thumb'    => 'uploads/case_official/01-outdoor-kiosk-for-24-7-robot-cafe-thumb.png',
			'hero'     => 'uploads/case_official/01-outdoor-kiosk-for-24-7-robot-cafe-hero.png',
			'excerpt'  => 'Thương hiệu chuỗi cà phê không người vận hành tại Hàn Quốc nơi robot barista làm việc 24/7 từ khâu nhận đơn, pha chế đến giao đồ uống cho khách tại trạm dừng cao tốc và ga tàu điện ngầm.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Là thương hiệu nhượng quyền cà phê tự động tại Hàn Quốc, nơi robot barista hoạt động 24 giờ mỗi ngày để tiếp nhận đơn hàng, pha chế cà phê và đưa đồ uống ra quầy cho khách tự lấy mà không cần nhân viên.',
						'Hệ thống vận hành chủ yếu tại các khu thương mại trọng điểm, trạm dừng nghỉ cao tốc và ga tàu điện ngầm nhằm đáp ứng nhu cầu tiêu dùng không tiếp xúc an toàn và tiện lợi.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Vì là mô hình bán mang đi không người phục vụ nên khách hàng phải tự đặt món và thanh toán không tiếp xúc hoàn toàn trên Kiosk.',
						'Khách nhận đồ uống bằng cách quét mã vạch trên hóa đơn nên Kiosk bắt buộc tích hợp sẵn máy in hóa đơn.',
						'Thiết kế Kiosk phải hài hòa với không gian tại trạm dừng nghỉ cao tốc và nhà ga tàu điện ngầm.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Quy trình tự gọi món và tự thanh toán phải nhanh gọn, dễ thao tác cho mọi đối tượng khách.',
						'Khách mua mang đi có thời gian chờ rất ngắn nên tốc độ in hóa đơn phải nhanh vượt trội.',
						'Thiết bị Kiosk không được cản trở luồng di chuyển của hành khách tại trạm dừng nghỉ và nhà ga.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Trang bị màn hình rộng 21.5" hiển thị thực đơn trực quan, tích hợp đầu đọc mã vạch và mô-đun thanh toán MSR/SCR.',
						'Tích hợp sẵn máy in nhiệt khổ 3 inch độ phân giải cao với tốc độ in tự động lên tới 250 mm/giây.',
						'Triển khai Kiosk chân đứng có đế mỏng nhưng chắc chắn cho khu vực bán ngoài trời, kết hợp phiên bản treo tường cho điểm bán trong ga tàu điện ngầm.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Trực tiếp gia tăng doanh thu nhờ tối ưu chi phí nhân sự và chi phí quản lý qua quy trình tự phục vụ hoàn toàn.',
						'Đặt món chính xác và in hóa đơn siêu tốc giúp rút ngắn hơn một nửa tổng thời gian chờ đồ uống của khách.',
						'Thiết kế mô-đun công thái học thích ứng đa dạng không gian, nâng cao tỷ lệ khách quay lại.',
					),
				),
			),
		),
		array(
			'slug'     => 'thu-gon-khu-bep-tiet-kiem-nhan-cong-voi-kiosk-tu-goi-mon',
			'title'    => 'Thu gọn không gian bếp và tiết kiệm nhân lực nhờ Kiosk tự gọi món hoàn toàn',
			'date'     => '2022-11-14 12:10:00',
			'year'     => '2022',
			'industry' => 'fb-nha-hang',
			'client'   => 'Chuỗi nhà hàng ẩm thực tự chọn (hơn 400 điểm bán)',
			'location' => 'Singapore, Nhật Bản & Châu Á',
			'thumb'    => 'uploads/case_official/02-succeeded-in-miniaturization-of-the-kitchen-and-labor-saving-through-thumb.jpg',
			'hero'     => 'uploads/case_official/02-succeeded-in-miniaturization-of-the-kitchen-and-labor-saving-through-hero.jpg',
			'excerpt'  => 'Triển khai giải pháp tự gọi món giúp tối ưu nhân sự: ngay khi khách hoàn tất thanh toán trên Kiosk, đơn hàng lập tức chuyển xuống bếp chế biến và mở rộng tối đa diện tích khu vực ngồi ăn.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Chuỗi nhà hàng ẩm thực tự chọn đặt trụ sở tại Singapore với hơn 400 cửa hàng tại Nhật Bản, Châu Á và Úc.',
						'Trong kế hoạch mở rộng chuỗi, doanh nghiệp chuyển dịch từ các khu ẩm thực lớn sang các mặt bằng nhỏ trong tòa nhà ga tàu và khu vực lân cận.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Tối ưu nhân sự quầy bằng cách áp dụng mô hình tự gọi món và tự nhận món qua màn hình.',
						'Ngay khi khách hoàn tất thanh toán, đơn hàng tự động đẩy xuống bếp chế biến và in phiếu nhận món, qua đó thu gọn diện tích quầy và bếp.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Các cửa hàng gần nhà ga có mặt bằng hẹp, bố cục không vuông vắn nên không gian đặt thiết bị gọi món phải cực kỳ gọn gàng.',
						'Cần Kiosk hỗ trợ hoàn toàn tự phục vụ, in hóa đơn tại chỗ và chấp nhận nhiều phương thức thanh toán bao gồm cả tiền mặt.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Lắp đặt Kiosk ngay lối vào cửa hàng giúp khách thoải mái xem thực đơn trên màn hình lớn trước khi vào chỗ ngồi.',
						'Tích hợp đồng thời mô-đun thanh toán không tiền mặt và thanh toán tiền mặt để tự động hóa 100% khâu đặt món.',
						'Tích hợp sẵn máy in hóa đơn ngay trên thân máy.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Thu gọn diện tích bếp và quầy thu ngân giúp mở rộng đáng kể khu vực bàn ăn, mang lại không gian thoải mái hơn cho thực khách.',
						'Quy trình tự phục vụ giúp cắt giảm chi phí nhân công và tăng tốc độ phục vụ giờ cao điểm.',
					),
				),
			),
		),
		array(
			'slug'     => 'kiosk-tu-check-in-cho-study-cafe-khong-nguoi-24h',
			'title'    => 'Kiosk tự check-in cho mô hình Study Cafe không người phục vụ 24 giờ',
			'date'     => '2022-11-14 12:05:00',
			'year'     => '2022',
			'industry' => 'khach-san',
			'client'   => 'Chuỗi Study Cafe vận hành 24/7',
			'location' => 'Hàn Quốc',
			'thumb'    => 'uploads/case_official/03-self-check-in-kiosk-for-24-hours-unmanned-study-cafe-thumb.jpg',
			'hero'     => 'uploads/case_official/03-self-check-in-kiosk-for-24-hours-unmanned-study-cafe-hero.jpg',
			'excerpt'  => 'Hệ thống Kiosk Android vận hành bền bỉ 24/365 tích hợp camera, đầu đọc NFC và lưu trữ mở rộng giúp khách tự đăng ký hội viên, chọn chỗ ngồi và check-in ra vào tự động.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Chuỗi Study Cafe (không gian kết hợp phòng đọc sách và quán cà phê) nổi tiếng tại Hàn Quốc cho phép khách thuê chỗ học tập hoặc họp theo giờ với mạng lưới cửa hàng trên toàn quốc.',
						'Vận hành hoàn toàn không nhân viên 24 giờ mỗi ngày và liên tục mở rộng số lượng chi nhánh.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Vận hành chuỗi Study Cafe tự động 24 giờ/ngày, 365 ngày/năm thông qua Kiosk.',
						'Hiển thị hình ảnh và video quảng bá trên màn hình chờ trước khi khách thao tác.',
						'Cho phép người dùng tự đăng ký hội viên kèm chụp ảnh xác thực và quản lý sổ khách điện tử tập trung.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Thiết bị hoạt động liên tục 24/7 nên đòi hỏi CPU hiệu năng cao, bộ nhớ và lưu trữ đủ lớn và ổn định.',
						'Cần hỗ trợ gắn thêm camera và mô-đun đọc thẻ để check-in/check-out và lưu nhật ký khách tự động.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Sử dụng hệ điều hành Android ổn định, hỗ trợ xác thực số điện thoại và gửi thông báo tự động khi đăng ký thành viên.',
						'Bổ sung thẻ nhớ Micro SD mở rộng dung lượng lưu trữ nội dung truyền thông trên màn hình chờ.',
						'Tích hợp camera chụp ảnh đăng ký thành viên và đầu đọc NFC phục vụ check-in định danh theo từng chi nhánh.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Giảm đáng kể chi phí nhân sự, đơn giản hóa quản lý hội viên và gói thuê giờ.',
						'Loại bỏ rủi ro lộ thông tin và sai sót của sổ ghi tay truyền thống, không tốn vật tư giấy bút.',
						'Khách hàng dễ dàng tra cứu biểu giá và thông báo ngay trên màn hình Kiosk khi ra vào.',
					),
				),
			),
		),
		array(
			'slug'     => 'kiosk-android-mua-goi-hoi-vien-trung-tam-the-hinh',
			'title'    => 'Kiosk Android tự mua gói hội viên cho chuỗi trung tâm thể hình (Fitness Center)',
			'date'     => '2022-11-14 12:00:00',
			'year'     => '2022',
			'industry' => 'khach-san',
			'client'   => 'Chuỗi trung tâm Fitness khu vực',
			'location' => 'Hàn Quốc',
			'thumb'    => 'uploads/case_official/04-android-kiosk-to-purchase-fitness-center-memberships-thumb.jpg',
			'hero'     => 'uploads/case_official/04-android-kiosk-to-purchase-fitness-center-memberships-hero.jpg',
			'excerpt'  => 'Lắp đặt Kiosk Android màn hình lớn 27 inch kết nối đồng bộ ứng dụng quản lý hội viên, cho phép khách tự chọn gói tập, thuê tủ đồ, đồng phục và lịch huấn luyện viên cá nhân.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Chuỗi trung tâm thể hình nhượng quyền khu vực tại Hàn Quốc đã phát triển ứng dụng quản lý hội viên riêng và mở rộng bán các dịch vụ bổ sung như đồ uống dinh dưỡng ngay trên ứng dụng.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Thay thế quy trình bán gói tập thủ công bằng Kiosk để hội viên tự xem và thanh toán.',
						'Liên kết đồng bộ dữ liệu giữa Kiosk tại sảnh và ứng dụng quản lý hội viên hiện có.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Gói tập đa dạng (1 ngày, 1 tháng, 3 tháng) đi kèm nhiều tùy chọn (tủ đồ, trang phục, PT) cần hiển thị trực quan trên cùng một màn hình.',
						'Cần nền tảng hệ điều hành di động để dễ dàng cập nhật đồng bộ theo các phiên bản ứng dụng hội viên.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Lắp đặt Kiosk màn hình lớn 27 inch giúp hội viên dễ dàng quan sát và chọn mua gói tập hoặc dịch vụ đi kèm.',
						'Triển khai hệ điều hành Android kết nối trực tiếp với ứng dụng hội viên, thuận tiện cho cả quản trị viên và người tập.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Giảm tải đáng kể tác vụ bán gói tập lặp lại cho lễ tân, mang lại trải nghiệm nhanh gọn cho hội viên.',
						'Nền tảng Android giúp quản trị danh mục dịch vụ thuận tiện và dễ nhân rộng cho các chi nhánh nhượng quyền mới.',
					),
				),
			),
		),
		array(
			'slug'     => 'he-thong-kiosk-tu-thanh-toan-chuoi-ga-ran-thuc-an-nhanh',
			'title'    => 'Xây dựng hệ thống Kiosk tự thanh toán cho chuỗi cửa hàng gà rán thức ăn nhanh',
			'date'     => '2022-08-05 12:05:00',
			'year'     => '2022',
			'industry' => 'fb-nha-hang',
			'client'   => 'Chuỗi nhà hàng gà rán thức ăn nhanh',
			'location' => 'Hàn Quốc',
			'thumb'    => 'uploads/case_official/05-established-a-self-pay-kiosk-system-for-a-fast-food-franchise-specia-thumb.jpg',
			'hero'     => 'uploads/case_official/05-established-a-self-pay-kiosk-system-for-a-fast-food-franchise-specia-hero.jpg',
			'excerpt'  => 'Triển khai đồng bộ Kiosk 21.5 inch đa kiểu lắp đặt (chân đứng, đặt bàn, treo tường) giúp giảm áp lực cho nhân viên quầy, rút ngắn thời gian xếp hàng và tăng lợi nhuận chuỗi.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Thương hiệu nhà hàng thức ăn nhanh chuyên về gà rán phong cách Mỹ đang vận hành hệ thống cửa hàng nhượng quyền tại Hàn Quốc.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Đáp ứng đặc thù ngành thức ăn nhanh bằng cách rút ngắn tối đa thời gian chờ và tăng tốc xử lý đơn.',
						'Xây dựng quy trình tự gọi món không tiếp xúc để nâng cao hiệu suất làm việc của nhân viên.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Thiết bị phải nhỏ gọn để bố trí được nhiều Kiosk cùng lúc phục vụ lượng khách lớn vào giờ cao điểm.',
						'Linh hoạt phương án lắp đặt phù hợp với không gian nội thất khác nhau của từng cửa hàng.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Trang bị bộ vi xử lý hiệu năng cao xử lý mượt số lượng đơn hàng lớn và hỗ trợ đa dạng phương thức thanh toán.',
						'Triển khai dòng Kiosk 21.5 inch với cả 3 kiểu lắp đặt: chân đứng, đặt quầy và treo tường nhằm tối ưu không gian.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Nhân viên cửa hàng giảm mệt mỏi khi tiếp xúc cao điểm và nâng cao mức độ hài lòng trong công việc.',
						'Chủ cửa hàng tăng doanh số và tối ưu lợi nhuận nhờ tiết giảm chi phí nhân sự.',
						'Thực khách đánh giá cao sự thuận tiện của quy trình tự đặt món và thanh toán không tiếp xúc.',
					),
				),
			),
		),

		// =========================================================================
		// TRANG 2 (6 - 10)
		// =========================================================================
		array(
			'slug'     => 'lap-dat-may-pos-cho-chuoi-ca-phe-dac-san-cao-cap',
			'title'    => 'Lắp đặt hệ thống máy POS cho chuỗi quán cà phê đặc sản cao cấp',
			'date'     => '2022-08-05 12:00:00',
			'year'     => '2022',
			'industry' => 'fb-nha-hang',
			'client'   => 'Thương hiệu cà phê rang xay đặc sản',
			'location' => 'Hàn Quốc',
			'thumb'    => 'uploads/case_official/06-pos-installation-at-premium-specialty-coffee-shops-thumb.jpg',
			'hero'     => 'uploads/case_official/06-pos-installation-at-premium-specialty-coffee-shops-hero.jpg',
			'excerpt'  => 'Trang bị máy POS vỏ hợp kim đúc thiết kế gập tinh tế kèm màn hình phụ cho khách tại chuỗi cà phê rang xay đặc sản, đồng bộ thanh toán tại quầy, đơn trực tuyến và tích điểm thành viên.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Thương hiệu cà phê đặc sản nơi hạt cà phê nhân xanh được rang trực tiếp bởi nghệ nhân rang xay và pha chế bởi đội ngũ barista chuyên nghiệp tại Hàn Quốc.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Lựa chọn mẫu máy POS có thiết kế thẩm mỹ tương xứng với nội thất cao cấp của quán cà phê đặc sản.',
						'Tích hợp màn hình phụ hiển thị thông tin thanh toán trực quan cho khách tại quầy.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Đòi hỏi ngoại hình POS khác biệt, sang trọng thay vì kiểu dáng phổ thông.',
						'Cấu hình phần cứng đủ mạnh để xử lý đồng thời đơn mua trực tuyến và đơn tại quầy.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Lựa chọn dòng máy POS khung nhôm đúc có chân đế gập tinh gọn với tông màu trung tính sang trọng.',
						'Trang bị CPU thế hệ mới xử lý đồng thời thanh toán và tích điểm hội viên mượt mà.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Màn hình phụ hiển thị rõ ràng số tiền và trạng thái thanh toán mang lại trải nghiệm phục vụ chu đáo, đồng bộ đẳng cấp không gian quán.',
					),
				),
			),
		),
		array(
			'slug'     => 'trien-khai-pos-thanh-toan-tai-chuoi-thoi-trang-da-thuong-hieu',
			'title'    => 'Triển khai thiết bị POS thanh toán tại chuỗi cửa hàng thời trang đa thương hiệu',
			'date'     => '2022-06-16 12:20:00',
			'year'     => '2022',
			'industry' => 'ban-le',
			'client'   => 'Thương hiệu thời trang quốc tế (1.047 cửa hàng tại 47 quốc gia)',
			'location' => 'Li-băng & Trung Đông',
			'thumb'    => 'uploads/case_official/07-installation-of-payment-pos-terminal-in-multi-purpose-clothing-brand-thumb.jpg',
			'hero'     => 'uploads/case_official/07-installation-of-payment-pos-terminal-in-multi-purpose-clothing-brand-hero.jpg',
			'excerpt'  => 'Đồng bộ phần cứng POS chống bụi sợi vải, ngoại vi quét mã vạch và gói in hóa đơn tiếng Ả Rập từ phải sang trái cho hệ thống bán lẻ thời trang 1.047 cửa hàng.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Thương hiệu thời trang Thổ Nhĩ Kỳ sở hữu 1.047 cửa hàng tại 47 quốc gia.',
						'Điểm bán tại Li-băng là tổ hợp thời trang đa lứa tuổi nằm trong trung tâm thương mại lớn.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Kết nối đồng bộ phần cứng POS, phần mềm bán hàng và máy quét mã vạch hoạt động trơn tru không gián đoạn.',
						'Chống bụi vải và tạp chất trong cửa hàng thời trang xâm nhập vào linh kiện bên trong máy POS.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Cần chuẩn hóa firmware và trình điều khiển cho nhiều thiết bị ngoại vi theo đúng hệ điều hành POS.',
						'Cấu hình phần cứng và phần mềm in hóa đơn chuẩn tiếng Ả Rập theo chiều từ phải sang trái.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Thiết lập lịch bảo trì và cập nhật firmware/driver định kỳ cho từng cửa hàng.',
						'Áp dụng vỏ máy POS thiết kế kín chống bụi xâm nhập.',
						'Chuẩn hóa gói ngôn ngữ tiếng Ả Rập và kiểm thử quy trình in hóa đơn trước khi đưa vào vận hành.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Quản lý và nhân viên cửa hàng vận hành thanh toán, đối soát và phân tích doanh thu ổn định.',
						'Xử lý nhanh chóng các tình huống thanh toán, hủy đơn và hoàn tiền ngay tại quầy.',
					),
				),
			),
		),
		array(
			'slug'     => 'lap-dat-may-pos-cho-chuoi-thoi-trang-tai-chau-phi',
			'title'    => 'Lắp đặt máy POS thanh toán cho chuỗi thương hiệu thời trang nổi tiếng tại Châu Phi',
			'date'     => '2022-06-16 12:15:00',
			'year'     => '2022',
			'industry' => 'ban-le',
			'client'   => 'Chuỗi thời trang gia đình tại Tunisia',
			'location' => 'Tunisia & Châu Phi',
			'thumb'    => 'uploads/case_official/08-installation-of-payment-pos-terminals-in-stores-of-famous-clothing-b-thumb.jpg',
			'hero'     => 'uploads/case_official/08-installation-of-payment-pos-terminals-in-stores-of-famous-clothing-b-hero.jpg',
			'excerpt'  => 'Trang bị hệ thống POS cấu hình cao (CPU, SSD, RAM thế hệ mới) sẵn sàng kết nối bán hàng đa kênh (O2O) và dễ dàng bảo trì, mở rộng chuỗi cửa hàng trên khắp Châu Phi.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Thương hiệu thời trang vận hành 33 cửa hàng tại Tunisia và đang mở rộng mạng lưới quốc tế khắp lục địa Châu Phi.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Tìm kiếm thiết bị POS phục vụ hiệu quả thanh toán, quản lý doanh thu và tồn kho tại cửa hàng.',
						'Đồng bộ phần cứng và phần mềm để mở rộng mô hình kinh doanh kết hợp trực tuyến và tại điểm bán (O2O).',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'CPU phải đủ mạnh để đáp ứng tốc độ mở rộng chuỗi và kết nối hệ thống thương mại điện tử.',
						'Việc nâng cấp linh kiện và bảo trì tại từng cửa hàng phải thuận tiện, nhanh chóng.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Trang bị CPU, ổ cứng SSD và RAM thế hệ mới tối ưu hóa hiệu năng xử lý.',
						'Phối hợp cùng đối tác phần mềm xây dựng giải pháp có khả năng mở rộng mạng lưới cửa hàng và liên kết kênh bán trực tuyến.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Đáp ứng mượt mà nhu cầu thanh toán đa dạng mặt hàng quần áo và phụ kiện thời trang không gặp sự cố kỹ thuật.',
						'Tạo nền tảng phần cứng linh hoạt sẵn sàng nâng cấp theo chiến lược mở rộng của doanh nghiệp.',
					),
				),
			),
		),
		array(
			'slug'     => 'trien-khai-pos-tai-chuoi-ban-le-khu-vuc-trung-dong',
			'title'    => 'Triển khai hệ thống POS tại chuỗi bán lẻ phân phối khu vực Trung Đông',
			'date'     => '2022-06-16 12:10:00',
			'year'     => '2022',
			'industry' => 'sieu-thi',
			'client'   => 'Hệ thống phân phối bán lẻ tại Kuwait',
			'location' => 'Kuwait · Trung Đông',
			'thumb'    => 'uploads/case_official/09-pos-installation-in-retail-chains-in-the-middle-east-thumb.jpg',
			'hero'     => 'uploads/case_official/09-pos-installation-in-retail-chains-in-the-middle-east-hero.jpg',
			'excerpt'  => 'Trang bị máy POS hiệu năng cao kèm ổ cứng SSD dung lượng lớn và mô-đun tiền mặt bản địa, đảm bảo vận hành bền bỉ dưới tần suất giao dịch dày đặc tại khu dân cư.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Mạng lưới phân phối bán lẻ tại trung tâm Kuwait với thị phần tăng trưởng liên tục trong lĩnh vực thực phẩm và hàng tiêu dùng thiết yếu.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Phục vụ lưu lượng mua sắm nhu yếu phẩm hằng ngày rất lớn tại các khu dân cư.',
						'Ưu tiên hàng đầu là sự ổn định tuyệt đối, không treo máy hay gián đoạn thanh toán.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Tần suất sử dụng cao đòi hỏi phần cứng bền bỉ và dễ bảo trì khi cần thiết.',
						'Hệ thống thanh toán phải tương thích mượt với lưu thông tiền mặt bản địa.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Trang bị CPU hiệu năng cao kết hợp mở rộng ổ cứng SSD dung lượng lớn giúp xử lý dữ liệu nhanh chóng.',
						'Tích hợp mô-đun quản lý tiền mặt chuẩn bản địa vào hệ thống quầy thu ngân.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Quy trình thanh toán diễn ra thông suốt, củng cố niềm tin vào độ bền phần cứng POSBANK.',
						'Hệ thống POS ổn định đóng góp trực tiếp vào quá trình mở rộng mạng lưới bán lẻ.',
					),
				),
			),
		),
		array(
			'slug'     => 'lap-dat-pos-cua-hang-tien-loi-thuoc-chuoi-tram-xang-trung-dong',
			'title'    => 'Lắp đặt máy POS cho chuỗi cửa hàng tiện lợi tích hợp trạm xăng tại Trung Đông',
			'date'     => '2022-06-16 12:05:00',
			'year'     => '2022',
			'industry' => 'ban-le',
			'client'   => 'Chuỗi cửa hàng tiện lợi & trạm xăng Kuwait',
			'location' => 'Kuwait · Trung Đông',
			'thumb'    => 'uploads/case_official/10-pos-installation-at-convenience-stores-affiliated-with-gas-station-c-thumb.jpg',
			'hero'     => 'uploads/case_official/10-pos-installation-at-convenience-stores-affiliated-with-gas-station-c-hero.jpg',
			'excerpt'  => 'Tích hợp hệ thống POS tốc độ cao liên kết thanh toán giữa trạm xăng và cửa hàng tiện lợi, đẩy nhanh tốc độ phục vụ và mở rộng dịch vụ đồ ăn nhanh, cà phê, giao hàng.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Chuỗi cửa hàng tiện lợi thành lập tại Kuwait, mở rộng hiện diện tại các trường đại học, trung tâm thương mại và hệ thống trạm xăng.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Đáp ứng đặc thù khách hàng ghé nhanh mua hàng tiêu dùng thiết yếu với tần suất lặp lại liên tục.',
						'Tăng tốc độ thanh toán và hợp nhất thanh toán giữa trạm xăng với cửa hàng tiện lợi trên cùng hệ thống.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Cần cấu hình phần cứng mạnh để xử lý linh hoạt nhiều tình huống thanh toán của khách vãng lai.',
						'Yêu cầu liên kết đồng bộ giữa phần cứng POS và phần mềm quản lý chuỗi cửa hàng.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Ứng dụng CPU đời mới kết hợp phần mềm linh hoạt cho phép thêm, sửa, xóa danh mục sản phẩm nhanh chóng.',
						'Thực hiện bảo trì định kỳ và nâng cấp ổ SSD theo chu kỳ tại các điểm bán để duy trì hiệu suất cao.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Đẩy nhanh quá trình ra mắt các nhóm dịch vụ mới như đồ ăn nhanh, cà phê và giao hàng tại trạm xăng, góp phần tăng trưởng doanh thu rõ rệt.',
					),
				),
			),
		),

		// =========================================================================
		// TRANG 3 (11 - 15)
		// =========================================================================
		array(
			'slug'     => 'lap-dat-pos-cho-chuoi-thoi-trang-da-ngoai-nam-phi',
			'title'    => 'Lắp đặt máy POS tại chuỗi cửa hàng thời trang dã ngoại nổi tiếng ở Nam Phi',
			'date'     => '2022-06-16 12:00:00',
			'year'     => '2022',
			'industry' => 'ban-le',
			'client'   => 'Tập đoàn bán lẻ 300 cửa hàng tại Cape Town',
			'location' => 'Cape Town, Nam Phi',
			'thumb'    => 'uploads/case_official/11-pos-installation-in-famous-outdoor-clothing-stores-in-south-africa-thumb.jpg',
			'hero'     => 'uploads/case_official/11-pos-installation-in-famous-outdoor-clothing-stores-in-south-africa-hero.jpg',
			'excerpt'  => 'Cung cấp hệ thống POS giàu cổng kết nối I/O và CPU tốc độ cao cho tập đoàn bán lẻ 300 cửa hàng thuộc 5 chuỗi đồ dã ngoại, giày dép, thời trang, trẻ em và gia dụng.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Đặt trụ sở tại Cape Town, Nam Phi với 300 cửa hàng thuộc 5 chuỗi bán lẻ lớn gồm đồ dã ngoại, giày dép, thời trang, đồ trẻ em và gia dụng.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Hỗ trợ kết nối nhiều thiết bị ngoại vi như máy quét mã vạch để bàn và máy quét cầm tay cho hàng hóa đa dạng kích cỡ.',
						'Xử lý mượt khối lượng giao dịch lớn trong những khung giờ cao điểm đông khách.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Số lượng cổng I/O phải đủ lớn để gắn đồng thời nhiều phụ kiện POS.',
						'Hiệu năng xử lý dữ liệu mạnh để nhận diện nhanh thiết bị ngoại vi và rút ngắn thời gian thanh toán.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Trang bị đầy đủ cổng USB, COM và các giao tiếp mở rộng cho đầu đọc thẻ MSR, máy quét mã vạch.',
						'Ứng dụng CPU thế hệ mới đảm bảo xử lý nhanh khối lượng giao dịch lớn cùng lúc.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Rút ngắn đáng kể hàng chờ tại quầy thu ngân, tăng mức độ hài lòng của cả thu ngân lẫn khách hàng.',
						'Một máy POS linh hoạt đáp ứng nhiều tổ hợp ngoại vi khác nhau tùy đặc thù từng quầy.',
					),
				),
			),
		),
		array(
			'slug'     => 'kiosk-tu-thanh-toan-sieu-thi-dai-giam-gia-dubai',
			'title'    => 'Kiosk tự thanh toán tại đại siêu thị bán lẻ quy mô lớn ở Dubai',
			'date'     => '2022-04-28 12:10:00',
			'year'     => '2022',
			'industry' => 'sieu-thi',
			'client'   => 'Hệ thống đại siêu thị đa quốc gia tại Dubai',
			'location' => 'Dubai, UAE',
			'thumb'    => 'uploads/case_official/12-dubai-large-discount-store-self-checkout-kiosk-thumb.jpg',
			'hero'     => 'uploads/case_official/12-dubai-large-discount-store-self-checkout-kiosk-hero.jpg',
			'excerpt'  => 'Triển khai Kiosk tự thanh toán BIGPOS chân đứng nhỏ gọn ngay khu ẩm thực ăn nhanh (salad, sandwich) trong đại siêu thị Dubai, tách biệt khỏi hàng chờ thu ngân chính.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Tập đoàn bán lẻ đa quốc gia của Pháp — nhà bán lẻ lớn thứ 8 thế giới theo doanh thu, hoạt động tại hơn 30 quốc gia.',
						'Tại Dubai, chuỗi đại siêu thị vận hành trong các trung tâm thương mại và tổ hợp giải trí quy mô lớn.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Lắp đặt Kiosk tự thanh toán riêng tại khu đồ ăn tiện lợi (salad, bánh mì sandwich) để khách thanh toán và dùng bữa ngay tại chỗ mà không phải ra quầy thu ngân chung.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Phần cứng Kiosk phải ổn định và tương thích mượt với hạ tầng vận hành hiện hữu của đại siêu thị.',
						'Hỗ trợ đầy đủ phương thức thanh toán như quầy thu ngân nhưng thiết kế phải gọn gàng, không cồng kềnh.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Trang bị vi xử lý hiệu năng cao kèm đầy đủ đầu đọc MSR, máy quét mã vạch và mô-đun thanh toán bản địa.',
						'Lựa chọn dòng BIGPOS chân đứng tối ưu diện tích lắp đặt.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Quy trình tự thanh toán vận hành trơn tru, giảm khối lượng công việc quản lý riêng cho nhân viên siêu thị.',
						'Khách hàng hài lòng khi có thể thanh toán và thưởng thức đồ ăn ngay tại quầy nhanh gọn.',
					),
				),
			),
		),
		array(
			'slug'     => 'kiosk-tu-phat-hanh-ve-tai-khu-vui-choi-tre-em-trong-nha',
			'title'    => 'Kiosk tự phát hành vé vào cửa tại khu vui chơi trẻ em trong nhà',
			'date'     => '2022-04-28 12:05:00',
			'year'     => '2022',
			'industry' => 'khach-san',
			'client'   => 'Tập đoàn khu vui chơi trẻ em (hơn 320 điểm)',
			'location' => 'Hàn Quốc & Quốc tế',
			'thumb'    => 'uploads/case_official/13-self-ticket-issuance-kiosk-at-indoor-playground-thumb.jpg',
			'hero'     => 'uploads/case_official/13-self-ticket-issuance-kiosk-at-indoor-playground-hero.jpg',
			'excerpt'  => 'Tích hợp Kiosk phát hành vé kèm máy in tem dán áo cho trẻ em, tự động áp dụng tích điểm hội viên và mã ưu đãi sinh nhật giúp rút ngắn hàng chờ tại quầy vé.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Tập đoàn khu vui chơi trẻ em quy mô toàn cầu của Hàn Quốc với hơn 300 khu vui chơi trong nước và 20 cơ sở nước ngoài đạt quy mô công viên chủ đề thể thao.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Lắp đặt Kiosk phát hành vé cho thành viên liên kết với ứng dụng khu vui chơi.',
						'Tự động tích điểm theo giá trị mua vé và áp dụng ưu đãi như phiếu quà tặng sinh nhật.',
						'Hướng dẫn khách hàng thao tác nhanh gọn nhằm giảm thiểu hàng chờ tại sảnh.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Cấu hình phần cứng cần đủ mạnh để tính toán đồng thời điểm thưởng và ưu đãi thành viên khi xuất vé.',
						'Ngoài hóa đơn mua vé, máy cần in thêm tem dán quần áo định danh cho trẻ em vào khu vui chơi.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Sử dụng CPU cao cấp đảm bảo xử lý tức thì điểm thưởng và mã khuyến mãi.',
						'Bổ sung thêm máy in tem dán vào cửa bên cạnh máy in hóa đơn tiêu chuẩn ngay trên Kiosk.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Giảm tải công việc xuất vé và dán tem tại quầy thông tin.',
						'Phụ huynh hài lòng khi mọi quyền lợi tích điểm và ưu đãi được áp dụng tự động.',
						'Giảm mạnh tình trạng ùn ứ tại quầy vé vào cuối tuần và dịp lễ.',
					),
				),
			),
		),
		array(
			'slug'     => 'kiosk-dang-ky-the-tich-diem-cua-hang-tien-loi-tram-xang',
			'title'    => 'Kiosk đăng ký thẻ tích điểm tại chuỗi cửa hàng tiện lợi trạm xăng ở Hoa Kỳ',
			'date'     => '2022-04-28 12:00:00',
			'year'     => '2022',
			'industry' => 'ban-le',
			'client'   => 'Chuỗi cửa hàng tiện lợi thuộc nhóm Inc 5000',
			'location' => 'Hoa Kỳ',
			'thumb'    => 'uploads/case_official/14-reward-card-registration-system-kiosk-at-convenience-store-in-gas-st-thumb.jpg',
			'hero'     => 'uploads/case_official/14-reward-card-registration-system-kiosk-at-convenience-store-in-gas-st-hero.jpg',
			'excerpt'  => 'Triển khai Kiosk Android cấu hình cao tích hợp đầu đọc MSR, máy quét mã vạch và màn hình cảm ứng để khách hàng tự đăng ký hội viên và nhận chiết khấu nhiên liệu liên chi nhánh.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Chuỗi cửa hàng tiện lợi thành lập từ năm 1976 tại Hoa Kỳ, liên tiếp 3 năm góp mặt trong danh sách Inc 5000 các doanh nghiệp tư nhân tăng trưởng nhanh nhất.',
						'Cung cấp đồ ăn nhẹ, thức uống, bữa trưa kết hợp dịch vụ tiếp nhiên liệu tại trạm xăng.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Cho phép khách tự đăng ký thẻ tích điểm tại Kiosk hoặc liên kết không cần thẻ qua ứng dụng di động.',
						'Đồng bộ mạng lưới Kiosk toàn chuỗi để tích điểm thống nhất cả khi đổ xăng lẫn mua hàng tiện lợi.',
						'Cần vi xử lý mạnh để đồng bộ thời gian thực dữ liệu tiêu dùng và mức giảm giá nhiên liệu.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Phải kết nối thông suốt với hệ thống thanh toán hiện có của cả trạm xăng và cửa hàng tiện lợi.',
						'Hỗ trợ linh hoạt cả quẹt thẻ vật lý, quét mã vạch ứng dụng hoặc nhập số điện thoại.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Áp dụng bộ xử lý Android cấu hình cao giúp tăng tốc quy trình đăng ký và đồng bộ chương trình ưu đãi.',
						'Trang bị trọn bộ tùy chọn chuyên dụng gồm đầu đọc thẻ MSR, máy quét mã vạch và màn hình cảm ứng nhạy bén.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Hệ thống vận hành ổn định cho cả dịch vụ giảm giá nhiên liệu theo mức chi tiêu lẫn chương trình tích điểm có thẻ và không thẻ, đơn giản hóa quản lý cho chủ cửa hàng.',
					),
				),
			),
		),
		array(
			'slug'     => 'kiosk-tu-thanh-toan-cang-tin-truong-trung-hoc-pho-thong',
			'title'    => 'Xây dựng hệ thống Kiosk tự thanh toán không tiếp xúc tại căng-tin trường THPT',
			'date'     => '2022-03-25 12:15:00',
			'year'     => '2022',
			'industry' => 'fb-nha-hang',
			'client'   => 'Trường Trung học Phổ thông vận hành căng-tin tự động',
			'location' => 'Hàn Quốc',
			'thumb'    => 'uploads/case_official/15-building-a-non-face-to-face-unmanned-self-payment-kiosk-system-in-a-thumb.jpg',
			'hero'     => 'uploads/case_official/15-building-a-non-face-to-face-unmanned-self-payment-kiosk-system-in-a-hero.jpg',
			'excerpt'  => 'Triển khai Kiosk đặt bàn tích hợp máy in nạp giấy nhanh và đa cổng ngoại vi tại căng-tin không người bán trong trường học, hỗ trợ cả tiền mặt và thẻ cho học sinh.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Trường trung học phổ thông tại Hàn Quốc triển khai mô hình căng-tin tự phục vụ không nhân viên trong khuôn viên nhà trường.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Giúp học sinh dễ dàng tự mua đồ uống, bánh mì và đồ ăn nhẹ qua Kiosk.',
						'Người quản lý trường học có thể tự cập nhật thêm sản phẩm hoặc điều chỉnh giá bán nhanh chóng.',
						'Hỗ trợ mượt cả thanh toán tiền mặt và thẻ tín dụng trong không gian căng-tin nhỏ gọn.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Do nhà trường tự vận hành nên việc bảo trì và thay giấy in phải cực kỳ đơn giản.',
						'Cần đầy đủ mô-đun thanh toán tiền mặt, thẻ và linh hoạt kiểu lắp đặt.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Thiết kế cổng I/O dễ tiếp cận cùng máy in tích hợp dạng nạp giấy thả trực tiếp (drop-in) giúp thay cuộn giấy nhanh trong vài giây.',
						'Bố trí đa cổng kết nối mặt sau hỗ trợ máy quét mã vạch 2D, MSR và hộp tiền mặt.',
						'Lắp đặt dạng đặt bàn trên kệ trưng bày sản phẩm giúp tiết kiệm tối đa diện tích.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Khơi gợi sự hứng thú trải nghiệm công nghệ ở học sinh, tăng mạnh tỷ lệ hài lòng với thanh toán không tiếp xúc.',
						'Giúp nhà trường tiết kiệm nhân sự vận hành căng-tin và rèn luyện tính tự giác cho học sinh.',
					),
				),
			),
		),

		// =========================================================================
		// TRANG 4 (16 - 20)
		// =========================================================================
		array(
			'slug'     => 'he-thong-pos-thanh-toan-cho-chuoi-sieu-thi-nhuong-quyen-lon',
			'title'    => 'Xây dựng hệ thống thanh toán POS cho chuỗi siêu thị nhượng quyền quy mô lớn',
			'date'     => '2022-03-25 12:10:00',
			'year'     => '2022',
			'industry' => 'sieu-thi',
			'client'   => 'Chuỗi siêu thị thực phẩm 904 điểm bán tại Argentina',
			'location' => 'Buenos Aires, Argentina & Châu Âu',
			'thumb'    => 'uploads/case_official/16-establishment-of-pos-payment-system-for-large-supermarket-franchises-thumb.jpg',
			'hero'     => 'uploads/case_official/16-establishment-of-pos-payment-system-for-large-supermarket-franchises-hero.jpg',
			'excerpt'  => 'Triển khai dòng máy POS APEXA G dùng chip Intel hiệu năng cao với thiết kế mặt lưng dễ bảo trì cho mạng lưới 904 siêu thị tại Argentina và hệ thống nhượng quyền châu Âu.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Thương hiệu dẫn đầu phân khúc siêu thị khu dân cư tại Buenos Aires (Argentina), đồng thời là chuỗi phân phối thực phẩm nhượng quyền lớn nhất Tây Ban Nha và thứ 4 Châu Âu.',
						'Sở hữu mạng lưới 904 cửa hàng tại Argentina cùng hệ thống nhượng quyền tại Brazil, Tây Ban Nha và Bồ Đào Nha.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Nâng cấp đồng bộ thiết bị quầy thu ngân nhằm tối ưu hiệu suất vận hành siêu thị.',
						'Đảm bảo tốc độ xử lý nhanh cho lượng hàng hóa lớn, hoạt động ổn định và dễ bảo trì tại điểm bán.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Cần cấu hình CPU mạnh đáp ứng khối lượng thanh toán dày đặc suốt ngày dài.',
						'Quét mã vạch chính xác, tốc độ cao và hỗ trợ đồng thời cả thanh toán thẻ lẫn tiền mặt.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Triển khai dòng máy POS APEXA G nổi tiếng ổn định tích hợp vi xử lý Intel hiệu năng cao.',
						'Cung cấp đa dạng cổng kết nối phía sau cho máy quét 2D, đầu đọc thẻ MSR và ngăn kéo đựng tiền.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Thu ngân thao tác mượt mà, rút ngắn thời gian xử lý từng giỏ hàng.',
						'Khách hàng hài lòng với tốc độ thanh toán nhanh và nhiều phương thức lựa chọn.',
						'Nhân viên tại cửa hàng dễ dàng mở nắp sau kiểm tra cổng kết nối và tự xử lý bảo trì cơ bản nhanh chóng.',
					),
				),
			),
		),
		array(
			'slug'     => 'xay-dung-kiosk-tu-goi-mon-cho-chuoi-ca-phe-nhuong-quyen',
			'title'    => 'Xây dựng Kiosk tự gọi món cho chuỗi cửa hàng cà phê nhượng quyền 1.300 điểm bán',
			'date'     => '2022-03-25 12:05:00',
			'year'     => '2022',
			'industry' => 'fb-nha-hang',
			'client'   => 'Chuỗi cà phê nhượng quyền 1.300 cửa hàng',
			'location' => 'Hàn Quốc',
			'thumb'    => 'uploads/case_official/17-building-a-kiosk-for-self-ordering-at-a-franchise-coffee-shop-thumb.jpg',
			'hero'     => 'uploads/case_official/17-building-a-kiosk-for-self-ordering-at-a-franchise-coffee-shop-hero.jpg',
			'excerpt'  => 'Trang bị Kiosk chạy CPU Intel hiệu năng cao kèm máy in nạp giấy nhanh và 3 kiểu lắp đặt linh hoạt cho chuỗi cà phê 1.300 cửa hàng, giải phóng barista tập trung pha chế.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Ra mắt năm 2014 tại Hàn Quốc, thương hiệu hiện vận hành 1.300 cửa hàng nhượng quyền cùng nhà máy rang xay công suất 80 tấn/tháng.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Lắp đặt Kiosk gọi món không tiếp xúc đồng bộ tại các điểm bán để tối ưu vận hành và nhân sự.',
						'Giảm thời gian xếp hàng cho khách và tăng sự hài lòng cho nhân viên pha chế.',
						'Thiết bị nhỏ gọn, không chiếm nhiều không gian trưng bày sản phẩm cà phê.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Xử lý mượt danh mục đồ uống nhiều tùy chọn (đá, đường, kích cỡ, topping) và danh sách chờ.',
						'Không giật lag hay quá tải trong giờ cao điểm và hỗ trợ nhiều cách lắp đặt khác nhau.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Trang bị CPU Intel hiệu năng cao giúp thao tác chọn món và thanh toán nhanh mượt.',
						'Sử dụng máy in tích hợp nạp giấy thả trực tiếp giúp nhân viên thay giấy cực nhanh.',
						'Triển khai linh hoạt dạng chân đứng, đặt bàn hoặc treo tường tùy diện tích từng quán.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Mức độ hài lòng tăng cao ở cả nhân viên và khách hàng vì barista không còn bị gián đoạn giữa lúc pha chế để tiếp nhận đơn hàng.',
					),
				),
			),
		),
		array(
			'slug'     => 'he-thong-kiosk-lay-so-xep-hang-cho-ngan-hang-lon',
			'title'    => 'Xây dựng hệ thống Kiosk lấy số xếp hàng thông minh cho ngân hàng lớn',
			'date'     => '2022-03-25 12:00:00',
			'year'     => '2022',
			'industry' => 'khach-san',
			'client'   => 'Ngân hàng Dự trữ Cộng hòa Dominica',
			'location' => 'Cộng hòa Dominica',
			'thumb'    => 'uploads/case_official/18-establishment-of-a-waitlist-kiosk-system-for-a-large-bank-thumb.jpg',
			'hero'     => 'uploads/case_official/18-establishment-of-a-waitlist-kiosk-system-for-a-large-bank-hero.jpg',
			'excerpt'  => 'Triển khai Kiosk BIGPOS cảm ứng đa điểm PCAP 10 điểm với thiết kế trắng – đen thanh lịch giúp phân luồng giao dịch tự động tại sảnh ngân hàng lớn thứ hai quốc gia.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Ngân hàng Dự trữ Cộng hòa Dominica — ngân hàng thương mại lớn thứ hai tại quốc gia này chỉ sau Ngân hàng Trung ương.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Phân loại nghiệp vụ theo từng quầy giao dịch qua Kiosk lấy số để tránh nhầm lẫn và tăng hiệu suất phục vụ.',
						'Lựa chọn thiết bị có kiểu dáng trang trọng phù hợp không gian ngân hàng.',
						'Xử lý danh sách chờ tốc độ cao cho lượng khách giao dịch đông đúc.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Giao diện điều hướng tại sảnh phải trực quan để khách dễ dàng lấy đúng phiếu thứ tự theo nhu cầu tư vấn.',
						'Đòi hỏi độ nhạy cảm ứng vượt trội, thiết kế tinh tế khác biệt và máy in phiếu dễ bảo trì.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Lựa chọn dòng Kiosk BIGPOS kiểu dáng thanh mảnh với tông màu trắng – đen trang nhã.',
						'Trang bị màn hình cảm ứng điện dung PCAP hỗ trợ đa điểm 10 điểm mượt mà.',
						'Cung cấp hỗ trợ kỹ thuật toàn diện và đào tạo vận hành đồng bộ Kiosk, bảng hiển thị số thứ tự và hệ thống gọi quầy.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Giao dịch viên tập trung hoàn toàn vào nghiệp vụ chuyên môn, nâng cao chất lượng phục vụ.',
						'Khách hàng đến ngân hàng di chuyển thuận tiện, rõ ràng theo đúng hướng dẫn từ Kiosk.',
					),
				),
			),
		),
		array(
			'slug'     => 'kiosk-tu-khai-bao-y-te-cho-benh-vien-tuyen-dau',
			'title'    => 'Kiosk tự khai báo sàng lọc y tế cho khách thăm và bệnh nhân tại bệnh viện lớn',
			'date'     => '2022-03-17 12:00:00',
			'year'     => '2022',
			'industry' => 'khach-san',
			'client'   => 'Bệnh viện đa khoa hàng đầu Hàn Quốc',
			'location' => 'Hàn Quốc',
			'thumb'    => 'uploads/case_official/19-self-assessment-kiosk-for-hospital-visitors-thumb.jpg',
			'hero'     => 'uploads/case_official/19-self-assessment-kiosk-for-hospital-visitors-hero.jpg',
			'excerpt'  => 'Bố trí hàng loạt Kiosk BIGPOS trắng thanh lịch màn hình rộng 27 inch Full HD cảm ứng PCAP tại sảnh bệnh viện lớn nhất Hàn Quốc giúp số hóa hoàn toàn phiếu khai báo.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Bệnh viện lớn hàng đầu tại Hàn Quốc sở hữu đội ngũ chuyên gia y tế đẳng cấp thế giới, tiên phong trong ghép tạng và điều trị các bệnh lý chuyên sâu.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Triển khai Kiosk tự khai báo sàng lọc y tế cho bệnh nhân và người thăm tại lối vào bệnh viện.',
						'Thiết bị nhỏ gọn, dễ di chuyển sắp xếp và màn hình cảm ứng cực nhạy cho mọi lứa tuổi.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Khách thăm gồm nhiều nhóm tuổi khác nhau nên giao diện khai báo trên màn hình lớn phải thật rõ ràng, dễ đọc.',
						'Lắp đặt nhiều máy tại sảnh nhưng vẫn giữ luồng di chuyển gọn gàng, không gây cản trở.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Trang bị màn hình rộng 27 inch độ phân giải Full HD hiển thị rõ nét từng câu hỏi khai báo.',
						'Bố trí thẳng hàng dòng Kiosk BIGPOS màu trắng tinh tế hài hòa với kiến trúc sảnh bệnh viện.',
						'Ứng dụng mô-đun cảm ứng điện dung PCAP giúp nhập liệu chính xác và nhẹ nhàng.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Bệnh nhân và người nhà hài lòng với quy trình khai báo số hóa nhanh gọn, giảm hẳn áp lực hướng dẫn thủ công cho nhân viên y tế.',
						'Luồng di chuyển tại khu vực sảnh đón tiếp được phân bổ khoa học và ngăn nắp.',
					),
				),
			),
		),
		array(
			'slug'     => 'kiosk-ban-the-qua-tang-cho-chuoi-cua-hang-tien-loi-lon-nhat-the-gioi',
			'title'    => 'Kiosk bán thẻ quà tặng cho chuỗi cửa hàng tiện lợi lớn nhất thế giới',
			'date'     => '2022-02-25 12:00:00',
			'year'     => '2022',
			'industry' => 'ban-le',
			'client'   => 'Chuỗi cửa hàng tiện lợi hơn 70.000 điểm bán toàn cầu',
			'location' => 'Nhật Bản & Quốc tế',
			'thumb'    => 'uploads/case_official/20-gift-card-sales-kiosk-for-the-world-s-largest-convenience-store-thumb.jpg',
			'hero'     => 'uploads/case_official/20-gift-card-sales-kiosk-for-the-world-s-largest-convenience-store-hero.jpg',
			'excerpt'  => 'Tích hợp Kiosk bán thẻ quà tặng điện tử liên kết doanh thu quầy thu ngân và quản trị từ xa MDM theo chuẩn bảo mật quốc tế cho chuỗi hơn 20.000 cửa hàng tại Nhật Bản.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Chuỗi cửa hàng tiện lợi tiên phong toàn cầu với hơn 70.000 cửa hàng tại 17 quốc gia.',
						'Là nhà bán lẻ lớn thứ hai tại Nhật Bản với doanh thu năm vượt 60 tỷ USD và hơn 20.000 điểm bán nội địa.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Triển khai Kiosk chuyên dụng bán thẻ quà tặng cho nhiều thương hiệu nhà hàng và dịch vụ ngay trong cửa hàng tiện lợi.',
						'Mở rộng nguồn doanh thu bổ sung và cho phép khách tự thanh toán an toàn không cần nhân viên hỗ trợ.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Đồng bộ doanh số thẻ quà tặng vào hệ thống kế toán bán hàng chung của cửa hàng.',
						'Dễ dàng cập nhật thêm các thương hiệu thẻ quà tặng mới và đảm bảo bảo mật cao khi gửi mã thẻ về điện thoại khách.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Tích hợp đồng bộ giữa hệ thống quầy thu ngân và hệ thống quản lý bán hàng trên Kiosk.',
						'Trang bị phần cứng CPU và đồ họa hiệu năng cao cùng cảm ứng PCAP siêu nhạy.',
						'Triển khai nền tảng quản lý thiết bị tập trung từ xa (MDM) tuân thủ chuẩn bảo mật kỹ thuật toàn cầu.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Gia tăng rõ rệt tổng doanh thu cửa hàng nhờ nguồn doanh số bổ sung từ thẻ quà tặng.',
						'Nâng cao trải nghiệm tiện ích, tăng lưu lượng khách ghé thăm và giá trị mua thẻ bình quân mỗi khách.',
					),
				),
			),
		),

		// =========================================================================
		// TRANG 5 (21 - 24)
		// =========================================================================
		array(
			'slug'     => 'giai-phap-dang-ky-the-tich-diem-cho-chuoi-ban-le-hoa-ky',
			'title'    => 'Giải pháp Kiosk đăng ký thẻ tích điểm cho tập đoàn bán lẻ lớn tại Hoa Kỳ',
			'date'     => '2022-01-14 12:05:00',
			'year'     => '2022',
			'industry' => 'ban-le',
			'client'   => 'Tập đoàn bán lẻ lớn thứ 8 Hoa Kỳ (1.900 cửa hàng)',
			'location' => 'Hoa Kỳ',
			'thumb'    => 'uploads/case_official/21-point-card-registration-solution-for-american-retail-thumb.jpg',
			'hero'     => 'uploads/case_official/21-point-card-registration-solution-for-american-retail-hero.jpg',
			'excerpt'  => 'Triển khai Kiosk BIGPOS nhỏ gọn chạy CPU Intel mới nhất tích hợp đầu đọc mã vạch và thẻ thành viên cho chuỗi phân phối 1.900 cửa hàng tại Hoa Kỳ.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Nhà bán lẻ lớn thứ 8 tại Hoa Kỳ với hệ thống phân phối quy mô 1.900 cửa hàng trên toàn quốc hợp tác phát triển giải pháp Kiosk cùng POSBANK.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Chuyên biệt hóa quy trình đăng ký thẻ tích điểm song song với thanh toán tại cửa hàng.',
						'Trang bị vi xử lý hiệu năng cao đáp ứng cơ sở dữ liệu khách hàng khổng lồ và cảm biến đọc mã vạch, đọc thẻ chính xác.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Lựa chọn dòng BIGPOS nhỏ gọn, trọng lượng nhẹ tích hợp CPU Intel thế hệ mới.',
						'Liên kết chặt chẽ với hệ thống thanh toán và phát triển phần mềm chuyên sâu cho quản trị khách hàng & điểm thưởng.',
						'Tích hợp gọn gàng đầu đọc mã vạch và đầu đọc thẻ độ nhạy cao bên trong thân máy tinh tế.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Tăng mạnh lượng giao dịch đăng ký thẻ tích điểm nhờ thao tác trực tiếp tiện lợi.',
						'Giảm tải các câu hỏi lặp lại về điểm thưởng giúp nhân viên tập trung tư vấn chuyên sâu hơn.',
						'Tối ưu hóa khai thác cơ sở dữ liệu khách hàng thân thiết trên toàn hệ thống.',
					),
				),
			),
		),
		array(
			'slug'     => 'giai-phap-dat-lich-dich-vu-cho-tap-doan-cham-soc-suc-khoe-hoa-ky',
			'title'    => 'Giải pháp Kiosk đặt lịch dịch vụ cho tập đoàn chăm sóc sức khỏe & sắc đẹp Hoa Kỳ',
			'date'     => '2022-01-14 12:00:00',
			'year'     => '2022',
			'industry' => 'ban-le',
			'client'   => 'Tập đoàn Health & Beauty lớn nhất Hoa Kỳ (9.600 cửa hàng)',
			'location' => '50 bang tại Hoa Kỳ',
			'thumb'    => 'uploads/case_official/22-reservation-service-solution-for-american-healthcare-company-thumb.jpg',
			'hero'     => 'uploads/case_official/22-reservation-service-solution-for-american-healthcare-company-hero.jpg',
			'excerpt'  => 'Cung cấp Kiosk tùy biến màu sắc theo nhận diện từng cửa hàng, kết hợp đặt lịch dịch vụ làm đẹp và trình chiếu quảng cáo Full HD cho chuỗi 9.600 cửa hàng tại 50 bang Hoa Kỳ.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Tập đoàn chăm sóc sức khỏe và sắc đẹp (Health & Beauty) lớn nhất Hoa Kỳ với 9.600 cửa hàng phủ khắp 50 tiểu bang.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Tách biệt quy trình mua sản phẩm và đặt lịch dịch vụ làm đẹp qua Kiosk để nhân viên tập trung tư vấn chuyên môn.',
						'Đơn giản hóa thủ tục đặt lịch, rút ngắn thời gian chờ và tận dụng màn hình chạy nội dung khuyến mãi liên tục.',
						'Thiết kế Kiosk có màu sắc hài hòa với không gian trưng bày mỹ phẩm hiện đại.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Cần cấu hình mạnh hiển thị danh mục sản phẩm, dịch vụ phong phú và phát video quảng cáo mượt khi ở chế độ chờ.',
						'Tùy biến màu sắc và kiểu dáng Kiosk linh hoạt theo phong cách từng chi nhánh.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Trang bị CPU hiệu năng cao, hỗ trợ đồ họa sắc nét và màn hình cảm ứng PCAP mượt mà.',
						'Cung cấp công cụ giúp quản lý cửa hàng chủ động cập nhật hình ảnh, video khuyến mãi riêng.',
						'Đề xuất sản xuất vỏ Kiosk phối màu theo yêu cầu (OEM·ODM) khớp nhận diện cửa hàng.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Tăng trưởng doanh thu bán hàng và số lượng khách đặt lịch định kỳ nhờ quảng bá trực quan trên màn hình Full HD.',
						'Khách hàng đánh giá cao giao diện cảm ứng nhạy bén và thiết kế thanh mảnh đồng bộ thẩm mỹ cửa hàng.',
					),
				),
			),
		),
		array(
			'slug'     => 'giai-phap-kiosk-tu-thanh-toan-cho-chuoi-nha-sach',
			'title'    => 'Giải pháp Kiosk tự thanh toán thiết kế kệ đặt sách riêng cho chuỗi nhà sách lớn',
			'date'     => '2021-06-16 12:00:00',
			'year'     => '2021',
			'industry' => 'ban-le',
			'client'   => 'Chuỗi nhà sách hàng đầu Hàn Quốc (42 chi nhánh)',
			'location' => 'Hàn Quốc',
			'thumb'    => 'uploads/case_official/23-self-check-out-kiosk-solution-for-book-store-thumb.jpg',
			'hero'     => 'uploads/case_official/23-self-check-out-kiosk-solution-for-book-store-hero.jpg',
			'excerpt'  => 'POSBANK tái thiết kế toàn bộ chân đế BIGPOS tích hợp kệ đặt sách chịu tải trên 100 kg nhưng vẫn thanh mảnh, đi kèm máy quét mã vạch và đầu đọc thẻ MSR/SCR cho 42 chi nhánh.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Một trong những chuỗi nhà sách lớn nhất Hàn Quốc vận hành 42 chi nhánh và dẫn đầu ngành xuất bản.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Xây dựng hệ thống tự thanh toán không tiếp xúc có trải nghiệm cảm ứng chính xác và hiệu năng mạnh mẽ.',
						'Tích hợp kệ đặt sách kích thước riêng để khách đặt chồng sách khi quét mã thanh toán trong không gian hạn chế.',
						'Trang bị sẵn đầu đọc mã vạch kiểm tra giá và mô-đun MSR/SCR đọc cả thẻ thành viên lẫn thẻ tín dụng.',
					),
				),
				array(
					'heading' => 'Thách thức',
					'bullets' => array(
						'Kệ đặt sách thiết kế riêng phải chịu tải trên 100 kg mà không làm mất đi vẻ thanh lịch của tổng thể Kiosk.',
						'Cân bằng hiệu năng tối ưu trong phạm vi ngân sách dự án.',
					),
				),
				array(
					'heading' => 'Giải pháp triển khai',
					'bullets' => array(
						'Đội ngũ kỹ sư POSBANK thiết kế lại toàn bộ chân đế BIGPOS với kệ đặt sách chịu lực trên 100 kg.',
						'Sử dụng màn hình cảm ứng điện dung PCAP độ chính xác cao và phối hợp chặt với đối tác phần mềm để tối ưu cấu hình chi phí.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Hoàn thiện Kiosk có kệ đặt sách tinh tế, chắc chắn, nâng cao sự tiện nghi khi thanh toán nhiều đầu sách.',
						'Vẫn giữ được kích thước thon gọn dễ lắp đặt tại mọi vị trí và tối ưu tổng chi phí đầu tư.',
					),
				),
			),
		),
		array(
			'slug'     => 'giai-phap-kiosk-tu-thanh-toan-cho-chuoi-ca-phe-2500-cua-hang',
			'title'    => 'Giải pháp Kiosk tự thanh toán BIGPOS cho chuỗi cà phê hơn 2.500 cửa hàng',
			'date'     => '2021-05-10 12:00:00',
			'year'     => '2021',
			'industry' => 'fb-nha-hang',
			'client'   => 'Chuỗi cà phê hàng đầu Hàn Quốc (hơn 2.500 cửa hàng)',
			'location' => 'Hàn Quốc',
			'thumb'    => 'uploads/case_official/24-self-check-out-kiosk-solution-for-coffee-franchise-thumb.png',
			'hero'     => 'uploads/case_official/24-self-check-out-kiosk-solution-for-coffee-franchise-hero.jpg',
			'excerpt'  => 'Dự án quy mô hơn 1.000 cửa hàng triển khai Kiosk BIGPOS dạng mô-đun (máy in, scanner, MSR/SCR, NFC, camera) hỗ trợ Samsung Pay & Kakao Pay, tối ưu tốc độ ra đơn và năng suất barista.',
			'sections' => array(
				array(
					'heading' => 'Mô tả khách hàng',
					'bullets' => array(
						'Một trong những chuỗi cà phê nhượng quyền hàng đầu Hàn Quốc với hơn 2.500 cửa hàng trên toàn quốc, hướng tới mốc vượt 3.000 điểm bán.',
						'Liên tục hợp tác cùng các barista nổi tiếng để phát triển đồ uống mới, nâng cao dịch vụ khách hàng và lợi nhuận cho chủ nhượng quyền.',
					),
				),
				array(
					'heading' => 'Mục tiêu dự án',
					'bullets' => array(
						'Giảm chi phí vận hành cửa hàng và phân bổ nhân sự khoa học hơn.',
						'Tách quy trình đặt món sang Kiosk tự phục vụ để barista tập trung hoàn toàn vào pha chế đồ uống chất lượng cao.',
					),
				),
				array(
					'heading' => 'Đặc điểm dự án',
					'bullets' => array(
						'Thời gian triển khai phát triển: 6 tháng.',
						'Mục tiêu trọng tâm: Đơn giản hóa tối đa quy trình đặt món và thanh toán trên Kiosk.',
						'Quy mô triển khai: Kế hoạch lắp đặt giải pháp BIGPOS tại hơn 1.000 cửa hàng.',
					),
				),
				array(
					'heading' => 'Điểm nổi bật kỹ thuật & Khác biệt',
					'bullets' => array(
						'Hỗ trợ đa dạng phương thức thanh toán hiện đại như Samsung Pay, Kakao Pay cùng tính năng hội viên và coupon tích hợp.',
						'Kiến trúc mô-đun linh hoạt (máy in, máy quét, MSR/SCR, NFC, camera) cho phép tùy chọn gọn đẹp trong thiết kế đồng nhất.',
						'Hỗ trợ đầy đủ 3 kiểu lắp đặt (chân đứng, đặt bàn, treo tường) và khả năng trình chiếu quảng cáo trên màn hình chính.',
					),
				),
				array(
					'heading' => 'Thách thức & Giải pháp',
					'bullets' => array(
						'Khắc phục hạn chế khó mở rộng ngoại vi của Kiosk thông thường bằng thiết kế mô-đun lắp ghép chuyên dụng.',
						'Phối hợp tinh giản tối đa các bước thao tác gọi món và thanh toán để khách hàng tự dùng ngay không cần hướng dẫn.',
					),
				),
				array(
					'heading' => 'Hiệu quả & Lợi ích',
					'bullets' => array(
						'Tinh gọn vận hành cửa hàng, tăng tốc độ nhận đơn và giảm sai sót nhập liệu thủ công.',
						'Giảm áp lực tâm lý cho nhân viên quầy, giải phóng nhân sự nhận đơn để barista tập trung nâng cao chất lượng đồ uống và doanh thu.',
					),
				),
			),
		),
	);

	foreach ( $raw as &$item ) {
		$item['content'] = posbank_vn_build_case_dl_html( $item['sections'] );
	}
	unset( $item );

	return $raw;
}
