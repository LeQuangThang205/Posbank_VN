<?php
/**
 * Dữ liệu 42 bài Tin tức & Sự kiện chính gốc từ posbank.com/marketing/news-list.php
 * (đủ 11 trang, 4 bài/trang, 100% Việt hóa & dùng ảnh cục bộ trong uploads/news_official/).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trả về trọn bộ 42 sự kiện chính gốc POSBANK theo đúng thứ tự mới nhất -> cũ nhất.
 *
 * @return array<int, array<string, mixed>>
 */
function posbank_vn_official_news_articles() {
	return array(
		// =========================================================================
		// TRANG 1 (1 - 4)
		// =========================================================================
		array(
			'slug'    => 'nrf-2027',
			'title'   => 'NRF 2027',
			'date'    => '2026-11-20 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/01-nrf-2027.jpg',
			'excerpt' => 'Hội nghị NRF 2027, ngày 10–12 tháng 1 năm 2027 · Trung tâm Hội nghị Jacob K. Javits, New York, Hoa Kỳ · Gian hàng #3247.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm bán lẻ hàng đầu thế giới <strong>NRF 2027: Retail’s Big Show</strong>.</p><ul><li><strong>Thời gian:</strong> 10 – 12/01/2027</li><li><strong>Địa điểm:</strong> Trung tâm Hội nghị Jacob K. Javits, New York, Hoa Kỳ</li><li><strong>Gian hàng:</strong> #3247</li></ul><p>Tại sự kiện, POSBANK giới thiệu hệ sinh thái thiết bị phần cứng bán lẻ thế hệ mới gồm máy POS cao cấp FORGED, MAZIC PRIME, Kiosk tự phục vụ và giải pháp quản trị thiết bị tập trung.</p>',
		),
		array(
			'slug'    => 'gitex-global-2026',
			'title'   => 'GITEX Toàn cầu 2026',
			'date'    => '2026-11-13 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/02-gitex-gloabl-2026.jpg',
			'excerpt' => 'GITEX Global 2026, ngày 08–11 tháng 12 năm 2026 · Trung tâm Triển lãm Dubai (DEC), Expo City Dubai, UAE · Gian hàng H39-C42.',
			'content' => '<p><strong>POSBANK</strong> tham gia triển lãm công nghệ toàn cầu <strong>GITEX Global 2026</strong> tại Dubai.</p><ul><li><strong>Thời gian:</strong> 08 – 11/12/2026</li><li><strong>Địa điểm:</strong> Trung tâm Triển lãm Dubai (DEC), Expo City Dubai, UAE</li><li><strong>Gian hàng:</strong> H39-C42</li></ul><p>Kính mời Quý đối tác và khách hàng đến trải nghiệm các dòng máy POS không quạt, Kiosk tự thanh toán và giải pháp phần cứng thông minh mới nhất của POSBANK.</p>',
		),
		array(
			'slug'    => 'rspa-2026',
			'title'   => 'RSPA 2026',
			'date'    => '2026-07-07 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/03-rspa-2026.jpg',
			'excerpt' => 'POSBANK tham gia RSPA 2026 tại Las Vegas! Ngày 26–29 tháng 7 năm 2026 · Caesars Forum, Las Vegas · Gian hàng số 819.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm <strong>RSPA RetailNOW 2026</strong> tại Las Vegas, Hoa Kỳ.</p><ul><li><strong>Thời gian:</strong> 26 – 29/07/2026</li><li><strong>Địa điểm:</strong> Caesars Forum, Las Vegas, Hoa Kỳ</li><li><strong>Gian hàng:</strong> Số 819</li></ul><p>Sự kiện quy tụ cộng đồng nhà phát triển phần mềm bán lẻ và tích hợp hệ thống, nơi POSBANK trình diễn các dòng POS siêu mỏng, máy gọi món tại bàn và năng lực OEM·ODM.</p>',
		),
		array(
			'slug'    => 'computex-2026',
			'title'   => 'COMPUTEX 2026',
			'date'    => '2026-05-11 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/04-computex-2026.jpg',
			'excerpt' => 'POSBANK tham gia COMPUTEX 2026 tổ chức tại Đài Bắc · Ngày 02–05 tháng 6 năm 2026 · Trung tâm Triển lãm Đài Bắc Nangang · Gian hàng P0704.',
			'content' => '<p><strong>POSBANK</strong> góp mặt tại triển lãm công nghệ quốc tế <strong>COMPUTEX 2026</strong> tổ chức tại Đài Bắc, Đài Loan.</p><ul><li><strong>Thời gian:</strong> 02 – 05/06/2026</li><li><strong>Địa điểm:</strong> Trung tâm Triển lãm Đài Bắc Nangang, Đài Loan</li><li><strong>Gian hàng:</strong> P0704</li></ul><p>Tại gian hàng P0704, POSBANK trưng bày trọn bộ giải pháp phần cứng bán lẻ, hệ thống nhúng IoT, máy tính công nghiệp không quạt và máy in hóa đơn nhiệt tốc độ cao.</p>',
		),

		// =========================================================================
		// TRANG 2 (5 - 8)
		// =========================================================================
		array(
			'slug'    => 'nra-show-2026',
			'title'   => 'NRA SHOW 2026',
			'date'    => '2026-04-30 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/05-nra-show-2026.jpg',
			'excerpt' => 'POSBANK tham gia NRA SHOW 2026 tại Chicago · Ngày 16–19 tháng 5 năm 2026 · McCormick Place, Chicago, IL · Gian hàng 5728.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm ngành nhà hàng – ẩm thực lớn nhất Bắc Mỹ <strong>NRA SHOW 2026</strong> tại Chicago.</p><ul><li><strong>Thời gian:</strong> 16 – 19/05/2026</li><li><strong>Địa điểm:</strong> McCormick Place, Chicago, Illinois, Hoa Kỳ</li><li><strong>Gian hàng:</strong> 5728</li></ul><p>Khám phá hệ sinh thái thiết bị chuyên dụng cho chuỗi F&amp;B gồm máy POS chống bắn nước, màn hình hiển thị bếp KDS và Kiosk gọi món tự phục vụ.</p>',
		),
		array(
			'slug'    => 'euroshop-2026',
			'title'   => 'EuroShop 2026',
			'date'    => '2025-12-23 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/06-euroshop-2026.jpg',
			'excerpt' => 'POSBANK tham gia EuroShop 2026 tại Düsseldorf, Đức · Ngày 22–26 tháng 2 năm 2026 · Gian hàng 6F61.',
			'content' => '<p><strong>POSBANK</strong> tham dự hội chợ thương mại bán lẻ số 1 thế giới <strong>EuroShop 2026</strong> tại Düsseldorf, Đức.</p><ul><li><strong>Thời gian:</strong> 22 – 26/02/2026</li><li><strong>Địa điểm:</strong> Messe Düsseldorf, CHLB Đức</li><li><strong>Gian hàng:</strong> 6F61</li></ul><p>POSBANK mang đến các giải pháp phần cứng bán lẻ thế hệ mới đáp ứng tiêu chuẩn châu Âu CE cùng thiết kế thân thiện vận hành 24/7.</p>',
		),
		array(
			'slug'    => 'nrf-2026',
			'title'   => 'NRF 2026',
			'date'    => '2025-11-14 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/07-nrf-2026.jpg',
			'excerpt' => 'POSBANK tham dự NRF 2026 tại New York · Ngày 11–13 tháng 1 năm 2026 · Trung tâm Hội nghị Jacob K. Javits, New York · Gian hàng #3547.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm <strong>NRF 2026: Retail’s Big Show</strong> tại New York, Hoa Kỳ.</p><ul><li><strong>Thời gian:</strong> 11 – 13/01/2026</li><li><strong>Địa điểm:</strong> Trung tâm Hội nghị Jacob K. Javits, New York, Hoa Kỳ</li><li><strong>Gian hàng:</strong> #3547</li></ul>',
		),
		array(
			'slug'    => 'nacs-show-2025',
			'title'   => 'NACS SHOW 2025',
			'date'    => '2025-09-19 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/08-nacs-show-2025.jpg',
			'excerpt' => 'POSBANK tham gia NACS SHOW 2025 · Ngày 15–17 tháng 10 năm 2025 · McCormick Place, Chicago · Gian hàng S3358.',
			'content' => '<p><strong>POSBANK</strong> tham gia triển lãm ngành cửa hàng tiện lợi và bán lẻ nhiên liệu <strong>NACS SHOW 2025</strong>.</p><ul><li><strong>Thời gian:</strong> 15 – 17/10/2025</li><li><strong>Địa điểm:</strong> McCormick Place, Chicago, Hoa Kỳ</li><li><strong>Gian hàng:</strong> S3358</li></ul>',
		),

		// =========================================================================
		// TRANG 3 (9 - 12)
		// =========================================================================
		array(
			'slug'    => 'gitex-global-2025',
			'title'   => 'GITEX Global 2025',
			'date'    => '2025-08-22 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/09-gitex-global-2025.jpg',
			'excerpt' => 'POSBANK tham gia GITEX Global 2025 · Ngày 13–17 tháng 10 năm 2025 · Trung tâm Thương mại Thế giới Dubai · Gian hàng #H15-33.',
			'content' => '<p><strong>POSBANK</strong> góp mặt tại <strong>GITEX Global 2025</strong> ở Dubai, UAE.</p><ul><li><strong>Thời gian:</strong> 13 – 17/10/2025</li><li><strong>Địa điểm:</strong> Dubai World Trade Centre, Dubai, UAE</li><li><strong>Gian hàng:</strong> #H15-33</li></ul>',
		),
		array(
			'slug'    => 'wsaa-2025',
			'title'   => 'WSAA 2025',
			'date'    => '2025-08-07 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/10-wsaa-2025.jpg',
			'excerpt' => 'POSBANK tham gia WSAA 2025 · Ngày 08–10 tháng 9 năm 2025 · Fairmont Scottsdale Princess, Arizona, Hoa Kỳ · Gian hàng #413.',
			'content' => '<p><strong>POSBANK</strong> tham dự hội nghị thanh toán và thương mại <strong>WSAA 2025</strong> (Western States Acquirers Association).</p><ul><li><strong>Thời gian:</strong> 08 – 10/09/2025</li><li><strong>Địa điểm:</strong> Fairmont Scottsdale Princess, Arizona, Hoa Kỳ</li><li><strong>Gian hàng:</strong> #413</li></ul>',
		),
		array(
			'slug'    => 'rspa-2025',
			'title'   => 'RSPA 2025',
			'date'    => '2025-07-01 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/11-rspa-2025.jpg',
			'excerpt' => 'POSBANK tham gia RSPA 2025 tại Hoa Kỳ · Ngày 27–29 tháng 7 năm 2025 · Caesars Palace, Las Vegas · Gian hàng #507.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm giải pháp bán lẻ <strong>RSPA RetailNOW 2025</strong> tổ chức tại Hoa Kỳ.</p><ul><li><strong>Thời gian:</strong> 27 – 29/07/2025</li><li><strong>Địa điểm:</strong> Caesars Palace, Las Vegas, Hoa Kỳ</li><li><strong>Gian hàng:</strong> #507</li></ul>',
		),
		array(
			'slug'    => 'seaa-2025',
			'title'   => 'SEAA 2025',
			'date'    => '2025-05-27 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/12-seaa-2025.jpg',
			'excerpt' => 'POSBANK tham gia SEAA 2025 tại Hoa Kỳ · Ngày 02–04 tháng 6 năm 2025 · JW Marriott Orlando Bonnet Creek, Florida · Gian hàng số 22.',
			'content' => '<p><strong>POSBANK</strong> tham gia hội nghị thường niên <strong>SEAA 2025</strong> (Southeast Acquirers Association) tổ chức tại Hoa Kỳ.</p><ul><li><strong>Thời gian:</strong> 02 – 04/06/2025</li><li><strong>Địa điểm:</strong> JW Marriott Orlando Bonnet Creek Resort &amp; Spa, Orlando, Florida, Hoa Kỳ</li><li><strong>Gian hàng:</strong> Số 22</li></ul>',
		),

		// =========================================================================
		// TRANG 4 (13 - 16)
		// =========================================================================
		array(
			'slug'    => 'computex-2025',
			'title'   => 'COMPUTEX 2025',
			'date'    => '2025-04-28 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/13-computex-2025.jpg',
			'excerpt' => 'POSBANK tham gia COMPUTEX 2025 tại Đài Bắc · Ngày 20–23 tháng 5 năm 2025 · Trung tâm Triển lãm Đài Bắc Nangang · Sảnh 2, Gian hàng P1204.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm công nghệ <strong>COMPUTEX 2025</strong> tổ chức tại Đài Bắc, Đài Loan.</p><ul><li><strong>Thời gian:</strong> 20 – 23/05/2025</li><li><strong>Địa điểm:</strong> Trung tâm Triển lãm Đài Bắc Nangang, Đài Loan</li><li><strong>Gian hàng:</strong> Sảnh 2, Gian hàng P1204</li></ul>',
		),
		array(
			'slug'    => 'nra-show-2025',
			'title'   => 'NRA SHOW 2025',
			'date'    => '2025-04-25 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/14-nra-show-2025.jpg',
			'excerpt' => 'POSBANK tham gia NRA SHOW 2025 tại Chicago, IL · Ngày 17–20 tháng 5 năm 2025 · McCormick Place, Chicago · Gian hàng 5665.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm nhà hàng <strong>NRA SHOW 2025</strong> tại Chicago, Hoa Kỳ.</p><ul><li><strong>Thời gian:</strong> 17 – 20/05/2025</li><li><strong>Địa điểm:</strong> McCormick Place, Chicago, Illinois, Hoa Kỳ</li><li><strong>Gian hàng:</strong> 5665</li></ul>',
		),
		array(
			'slug'    => 'neaa-2025',
			'title'   => 'NEAA 2025',
			'date'    => '2025-03-18 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/15-neaa-2025.jpg',
			'excerpt' => 'POSBANK tham gia NEAA 2025 tại Atlantic City · Ngày 17–19 tháng 3 năm 2025 · Harrah’s Resort Atlantic City, NJ · Gian hàng 50.',
			'content' => '<p><strong>POSBANK</strong> tham dự hội nghị <strong>NEAA 2025</strong> (Northeast Acquirers Association) tổ chức tại Atlantic City, Hoa Kỳ.</p><ul><li><strong>Thời gian:</strong> 17 – 19/03/2025</li><li><strong>Địa điểm:</strong> Harrah’s Resort Atlantic City, New Jersey, Hoa Kỳ</li><li><strong>Gian hàng:</strong> Số 50</li></ul>',
		),
		array(
			'slug'    => 'eurocis-2025',
			'title'   => 'EuroCIS 2025',
			'date'    => '2024-12-16 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/16-eurocis-2025.jpg',
			'excerpt' => 'POSBANK tham gia EuroCIS 2025 tại Đức · Ngày 18–20 tháng 2 năm 2025 · Messe Düsseldorf, Đức · Sảnh 10, Gian hàng #10A02.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm công nghệ bán lẻ hàng đầu châu Âu <strong>EuroCIS 2025</strong> tại CHLB Đức.</p><ul><li><strong>Thời gian:</strong> 18 – 20/02/2025</li><li><strong>Địa điểm:</strong> Messe Düsseldorf, CHLB Đức</li><li><strong>Gian hàng:</strong> Sảnh 10, Gian hàng #10A02</li></ul>',
		),

		// =========================================================================
		// TRANG 5 (17 - 20)
		// =========================================================================
		array(
			'slug'    => 'nrf-2025',
			'title'   => 'NRF 2025',
			'date'    => '2024-11-14 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/17-nrf-2025.jpg',
			'excerpt' => 'POSBANK tham gia NRF 2025 Retail’s Big Show tại New York · Ngày 12–14 tháng 1 năm 2025 · Jacob K. Javits Convention Center · Tầng 3, #3547.',
			'content' => '<p><strong>POSBANK</strong> tham dự sự kiện bán lẻ quy mô toàn cầu <strong>NRF 2025: Retail’s Big Show</strong> tại New York.</p><ul><li><strong>Thời gian:</strong> 12 – 14/01/2025</li><li><strong>Địa điểm:</strong> Trung tâm Hội nghị Jacob K. Javits, New York, Hoa Kỳ</li><li><strong>Gian hàng:</strong> Tầng 3, Gian hàng #3547</li></ul>',
		),
		array(
			'slug'    => 'parcel-postexpo-2024',
			'title'   => 'Parcel+PostExpo 2024',
			'date'    => '2024-10-28 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/18-parcel-postexpo-2024.jpg',
			'excerpt' => 'POSBANK tham gia Parcel+PostExpo 2024 tại RAI Amsterdam, Hà Lan · Ngày 22–24 tháng 10 năm 2024 · Gian hàng 10.302.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm bưu chính &amp; logistics quốc tế <strong>Parcel+PostExpo 2024</strong> tại Amsterdam, Hà Lan.</p><ul><li><strong>Thời gian:</strong> 22 – 24/10/2024</li><li><strong>Địa điểm:</strong> Trung tâm Hội nghị RAI Amsterdam, Hà Lan</li><li><strong>Gian hàng:</strong> 10.302</li></ul>',
		),
		array(
			'slug'    => 'gitex-2024',
			'title'   => 'GITEX 2024',
			'date'    => '2024-08-26 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/19-gitex-2024.jpg',
			'excerpt' => 'POSBANK tham gia GITEX 2024 tại Dubai, UAE · Ngày 14–18 tháng 10 năm 2024 · Dubai World Trade Centre · Gian hàng #H-20.',
			'content' => '<p><strong>POSBANK</strong> tham dự <strong>GITEX Global 2024</strong> tổ chức tại Dubai, Các Tiểu vương quốc Ả Rập Thống nhất.</p><ul><li><strong>Thời gian:</strong> 14 – 18/10/2024</li><li><strong>Địa điểm:</strong> Dubai World Trade Centre, Dubai, UAE</li><li><strong>Gian hàng:</strong> POSBANK Booth #H-20</li></ul>',
		),
		array(
			'slug'    => 'retail-now-2024',
			'title'   => 'Retail Now 2024',
			'date'    => '2024-07-19 12:05:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/20-retail-now-2024.jpg',
			'excerpt' => 'POSBANK tham gia Retail Now 2024 (RSPA 2024) tại Las Vegas, Hoa Kỳ · Ngày 28–30 tháng 7 năm 2024 · Paris Hotel, Las Vegas · Gian hàng 427.',
			'content' => '<p><strong>POSBANK</strong> tham dự sự kiện <strong>RSPA RetailNOW 2024</strong> tại Las Vegas, Hoa Kỳ.</p><ul><li><strong>Thời gian:</strong> 28 – 30/07/2024</li><li><strong>Địa điểm:</strong> Paris Hotel, Las Vegas, Hoa Kỳ</li><li><strong>Gian hàng:</strong> Số 427</li></ul>',
		),

		// =========================================================================
		// TRANG 6 (21 - 24)
		// =========================================================================
		array(
			'slug'    => 'mwaa-2024',
			'title'   => 'MWAA 2024',
			'date'    => '2024-07-19 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/21-mwaa-2024.jpg',
			'excerpt' => 'POSBANK tham gia hội nghị MWAA 2024 · Ngày 24–25 tháng 7 năm 2024 · Trung tâm Chicago, Illinois, Hoa Kỳ.',
			'content' => '<p><strong>POSBANK</strong> tham dự hội nghị <strong>MWAA 2024</strong> (Midwest Acquirers Association) tại Chicago.</p><ul><li><strong>Thời gian:</strong> 24 – 25/07/2024</li><li><strong>Địa điểm:</strong> Downtown Chicago, Illinois, Hoa Kỳ</li></ul>',
		),
		array(
			'slug'    => 'computex-2024',
			'title'   => 'COMPUTEX 2024',
			'date'    => '2024-05-03 12:10:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/22-computex-2024.jpg',
			'excerpt' => 'POSBANK tham gia COMPUTEX 2024 · Ngày 04–07 tháng 6 năm 2024 · TaiNEX 2, Nangang, Đài Bắc · Tầng 4, Gian hàng R0324.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm công nghệ quốc tế <strong>COMPUTEX 2024</strong> tại Đài Bắc.</p><ul><li><strong>Thời gian:</strong> 04 – 07/06/2024</li><li><strong>Địa điểm:</strong> Trung tâm Triển lãm Nangang TaiNEX 2, Đài Bắc, Đài Loan</li><li><strong>Gian hàng:</strong> Tầng 4, R0324</li></ul>',
		),
		array(
			'slug'    => 'money20-20-europe',
			'title'   => 'Money20/20 Europe',
			'date'    => '2024-05-03 12:05:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/23-money20-20-europe.jpg',
			'excerpt' => 'POSBANK tham gia MONEY 20/20 EUROPE 2024 · Ngày 04–06 tháng 6 năm 2024 · The RAI, Amsterdam · Gian hàng 1G96.',
			'content' => '<p><strong>POSBANK</strong> tham dự diễn đàn công nghệ tài chính &amp; thanh toán hàng đầu châu Âu <strong>Money20/20 Europe 2024</strong>.</p><ul><li><strong>Thời gian:</strong> 04 – 06/06/2024</li><li><strong>Địa điểm:</strong> The RAI, Amsterdam, Hà Lan</li><li><strong>Gian hàng:</strong> 1G96</li></ul>',
		),
		array(
			'slug'    => 'gitex-africa-2024',
			'title'   => 'GITEX Africa 2024',
			'date'    => '2024-05-03 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/24-gitex-africa-2024.jpg',
			'excerpt' => 'POSBANK tham gia GITEX AFRICA 2024 · Ngày 29–31 tháng 5 năm 2024 · Place Bab Jdid, Marrakech, Maroc · Gian hàng 4D-61.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm công nghệ <strong>GITEX Africa 2024</strong> tại Marrakech, Maroc.</p><ul><li><strong>Thời gian:</strong> 29 – 31/05/2024</li><li><strong>Địa điểm:</strong> Place Bab Jdid, Boulevard Al Yarmouk, Marrakech, Maroc</li><li><strong>Gian hàng:</strong> 4D-61</li></ul>',
		),

		// =========================================================================
		// TRANG 7 (25 - 28)
		// =========================================================================
		array(
			'slug'    => 'chinashop-2024',
			'title'   => 'Chinashop 2024',
			'date'    => '2024-03-05 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/25-chinashop-2024.jpg',
			'excerpt' => 'POSBANK tham gia Chinashop 2024 tại Thượng Hải · Ngày 13–15 tháng 3 năm 2024 · Trung tâm Triển lãm Quốc gia Thượng Hải · Gian hàng 72C30.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm bán lẻ <strong>Chinashop 2024</strong> tại Thượng Hải, giới thiệu các sản phẩm phần cứng và công nghệ bán lẻ thế hệ mới.</p><ul><li><strong>Thời gian:</strong> 13 – 15/03/2024</li><li><strong>Địa điểm:</strong> National Exhibition &amp; Convention Center, Thượng Hải, Trung Quốc</li><li><strong>Gian hàng:</strong> 72C30</li></ul>',
		),
		array(
			'slug'        => 'eurocis-2024',
			'title'       => 'EuroCIS 2024',
			'date'        => '2024-02-16 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/26-eurocis-2024.jpg',
			'body_images' => array( 'uploads/news_official/26-eurocis-2024-body-1.jpg' ),
			'excerpt'     => 'POSBANK tham gia EuroCIS 2024 tại CHLB Đức · Ngày 27–29 tháng 2 năm 2024 · Düsseldorf, Đức · Sảnh 10, Gian hàng 10D42.',
			'content'     => '<p><strong>POSBANK</strong> tham dự triển lãm công nghệ bán lẻ <strong>EuroCIS 2024</strong> tại CHLB Đức, mang đến nhiều giải pháp phần cứng tiên tiến cho hệ thống bán lẻ hiện đại.</p><ul><li><strong>Thời gian:</strong> 27 – 29/02/2024</li><li><strong>Địa điểm:</strong> Messe Düsseldorf, CHLB Đức</li><li><strong>Gian hàng:</strong> Sảnh 10 / 10D42</li></ul>',
		),
		array(
			'slug'    => 'nrf-2024',
			'title'   => 'NRF 2024',
			'date'    => '2023-12-22 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/27-nrf-2024.jpg',
			'excerpt' => 'POSBANK tham gia NRF 2024 – triển lãm chuyên ngành bán lẻ tại Hoa Kỳ · Ngày 14–16 tháng 1 năm 2024 · Javits Center, New York · Gian hàng #4466.',
			'content' => '<p><strong>POSBANK</strong> tham dự <strong>NRF 2024</strong> — triển lãm hàng đầu của ngành bán lẻ Hoa Kỳ, nơi khách tham quan trực tiếp trải nghiệm công nghệ dẫn dắt tương lai ngành bán lẻ.</p><ul><li><strong>Thời gian:</strong> 14 – 16/01/2024</li><li><strong>Địa điểm:</strong> Trung tâm Hội nghị Javits, New York, Hoa Kỳ</li><li><strong>Gian hàng:</strong> #4466</li></ul>',
		),
		array(
			'slug'        => 'gitex-2023',
			'title'       => 'GITEX 2023',
			'date'        => '2023-10-04 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/28-gitex-2023.jpg',
			'body_images' => array( 'uploads/news_official/28-gitex-2023-body-1.jpg' ),
			'excerpt'     => 'POSBANK tham gia GITEX 2023 tại Dubai, UAE · Ngày 16–20 tháng 10 năm 2023 · Dubai, UAE · Gian hàng POSBANK #H-2.',
			'content'     => '<p><strong>POSBANK</strong> tham dự triển lãm công nghệ quốc tế <strong>GITEX 2023</strong> tại Dubai, UAE.</p><ul><li><strong>Thời gian:</strong> 16 – 20/10/2023</li><li><strong>Địa điểm:</strong> Dubai, UAE</li><li><strong>Gian hàng:</strong> POSBANK Booth #H-2</li></ul>',
		),

		// =========================================================================
		// TRANG 8 (29 - 32)
		// =========================================================================
		array(
			'slug'        => 'retail-now-2023',
			'title'       => 'Retail Now 2023',
			'date'        => '2023-06-29 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/29-retail-now-2023.jpg',
			'body_images' => array( 'uploads/news_official/29-retail-now-2023-body-1.jpg' ),
			'excerpt'     => 'POSBANK tham gia Retail Now 2023 tại Orlando, Hoa Kỳ · Ngày 30/07 – 01/08/2023 · Gian hàng số 125.',
			'content'     => '<p><strong>POSBANK</strong> tham dự triển lãm <strong>Retail Now 2023</strong> tổ chức tại Orlando, Hoa Kỳ.</p><ul><li><strong>Thời gian:</strong> 30/07 – 01/08/2023</li><li><strong>Địa điểm:</strong> Orlando, Hoa Kỳ</li><li><strong>Gian hàng:</strong> Số 125</li></ul>',
		),
		array(
			'slug'        => 'computex-2023',
			'title'       => 'COMPUTEX 2023',
			'date'        => '2023-05-23 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/30-computex-2023.jpg',
			'body_images' => array( 'uploads/news_official/30-computex-2023-body-1.jpg' ),
			'excerpt'     => 'POSBANK tham gia COMPUTEX 2023 tại Đài Bắc · Ngày 30/05 – 02/06/2023 · Trung tâm TaiNEX, Đài Bắc · Gian hàng J11311, Sảnh 1.',
			'content'     => '<p><strong>POSBANK</strong> tham dự triển lãm công nghệ <strong>COMPUTEX 2023</strong> tổ chức tại Đài Bắc, Đài Loan.</p><ul><li><strong>Thời gian:</strong> 30/05 – 02/06/2023</li><li><strong>Địa điểm:</strong> TaiNEX (Trung tâm Triển lãm Đài Bắc Nangang), Đài Bắc</li><li><strong>Gian hàng:</strong> J11311, Sảnh 1</li></ul>',
		),
		array(
			'slug'        => 'retail-technology-show-2023',
			'title'       => 'Retail Technology Show 2023',
			'date'        => '2023-03-31 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/31-retail-technology-show-2023.jpg',
			'body_images' => array( 'uploads/news_official/31-retail-technology-show-2023-body-1.jpg' ),
			'excerpt'     => 'POSBANK tham gia Retail Technology Show 2023 tại London, Vương quốc Anh · Ngày 26–27 tháng 4 năm 2023 · Gian hàng #6H70.',
			'content'     => '<p><strong>POSBANK</strong> tham dự triển lãm <strong>Retail Technology Show 2023</strong> tại Vương quốc Anh — sự kiện quy tụ những nhà bán lẻ tiên phong và các doanh nghiệp đổi mới công nghệ hàng đầu châu Âu.</p><ul><li><strong>Thời gian:</strong> 26 – 27/04/2023</li><li><strong>Địa điểm:</strong> London, Vương quốc Anh</li><li><strong>Gian hàng:</strong> #6H70</li></ul>',
		),
		array(
			'slug'    => 'euroshop-2023',
			'title'   => 'EuroShop 2023',
			'date'    => '2023-02-06 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/32-euroshop-2023.jpg',
			'excerpt' => 'POSBANK tham gia EuroShop 2023 – hội chợ bán lẻ hàng đầu thế giới tại Đức · Ngày 26/02 – 02/03/2023 · Düsseldorf, Đức · Sảnh 6 / F61.',
			'content' => '<p><strong>POSBANK</strong> tham dự <strong>EuroShop 2023</strong> — hội chợ thương mại bán lẻ số 1 thế giới tại CHLB Đức, nơi khách tham quan khám phá các công nghệ bán lẻ thế hệ mới.</p><ul><li><strong>Thời gian:</strong> 26/02 – 02/03/2023</li><li><strong>Địa điểm:</strong> Düsseldorf, CHLB Đức</li><li><strong>Gian hàng:</strong> Sảnh 6 / F61</li></ul>',
		),

		// =========================================================================
		// TRANG 9 (33 - 36)
		// =========================================================================
		array(
			'slug'    => 'nrf-2023',
			'title'   => 'NRF 2023',
			'date'    => '2023-01-11 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/33-nrf-2023.jpg',
			'excerpt' => 'POSBANK tham gia NRF 2023 tại New York, Hoa Kỳ · Ngày 15–17 tháng 1 năm 2023 · Javits Center, New York · Gian hàng #5649, Tầng 3.',
			'content' => '<p><strong>POSBANK</strong> tham dự <strong>NRF 2023</strong> — triển lãm chuyên ngành bán lẻ tại Hoa Kỳ, mang đến trải nghiệm các công nghệ định hình tương lai ngành bán lẻ.</p><ul><li><strong>Thời gian:</strong> 15 – 17/01/2023</li><li><strong>Địa điểm:</strong> Trung tâm Hội nghị Javits, New York, Hoa Kỳ</li><li><strong>Gian hàng:</strong> #5649, Tầng 3</li></ul>',
		),
		array(
			'slug'    => 'aiot-korea-exhibition',
			'title'   => 'Triển lãm AIoT Korea',
			'date'    => '2022-10-19 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/34-aiot-korea-exhibition.jpg',
			'excerpt' => 'POSBANK tham gia Triển lãm & Hội nghị Quốc tế AIoT Korea 2022 tại Hàn Quốc · Ngày 19–21/10/2022 · COEX Sảnh B, Seoul · Gian hàng G129.',
			'content' => '<p><strong>POSBANK</strong> tham dự <strong>Triển lãm &amp; Hội nghị Quốc tế AIoT Korea 2022</strong> tại Seoul, Hàn Quốc, giới thiệu các thiết bị nhúng thông minh và nền tảng kết nối IoT.</p><ul><li><strong>Thời gian:</strong> 19 – 21/10/2022</li><li><strong>Địa điểm:</strong> Trung tâm Triển lãm COEX Sảnh B, Seoul, Hàn Quốc</li><li><strong>Gian hàng:</strong> G129</li></ul>',
		),
		array(
			'slug'    => 'retailnow-2022',
			'title'   => 'RetailNOW 2022',
			'date'    => '2022-07-08 12:00:00',
			'cat'     => 'hoat-dong',
			'image'   => 'uploads/news_official/35-retailnow-2022.jpg',
			'excerpt' => 'POSBANK tham gia triển lãm công nghệ bán lẻ RetailNOW 2022 tại Hoa Kỳ · Ngày 24–26/07/2022 · The Gaylord Palms, Orlando, FL · Gian hàng 837.',
			'content' => '<p><strong>POSBANK</strong> tham dự triển lãm công nghệ bán lẻ <strong>RetailNOW 2022</strong> tại Hoa Kỳ.</p><ul><li><strong>Thời gian:</strong> 24 – 26/07/2022</li><li><strong>Địa điểm:</strong> The Gaylord Palms, Orlando, Florida, Hoa Kỳ</li><li><strong>Gian hàng:</strong> Số 837</li></ul>',
		),
		array(
			'slug'        => 'korea-mat-2022',
			'title'       => 'KOREA MAT 2022',
			'date'        => '2022-06-13 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/36-korea-mat-2022.jpg',
			'body_images' => array( 'uploads/news_official/36-korea-mat-2022-body-1.jpg' ),
			'excerpt'     => 'POSBANK tham gia triển lãm Logistics & Xử lý vật liệu KOREA MAT 2022 tại KINTEX 1, Hàn Quốc · Ngày 14–17/06/2022 · Gian hàng #1B605.',
			'content'     => '<p><strong>POSBANK</strong> tham dự <strong>KOREA MAT 2022</strong> — triển lãm quốc tế về logistics và xử lý vật liệu tổ chức tại KINTEX 1, tỉnh Gyeonggi, Hàn Quốc.</p><ul><li><strong>Thời gian:</strong> 14 – 17/06/2022</li><li><strong>Địa điểm:</strong> Trung tâm Triển lãm KINTEX, Gyeonggi, Hàn Quốc</li><li><strong>Gian hàng:</strong> #1B605</li></ul>',
		),

		// =========================================================================
		// TRANG 10 (37 - 40)
		// =========================================================================
		array(
			'slug'        => 'smart-tech-korea',
			'title'       => 'Smart Tech Korea',
			'date'        => '2022-06-07 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/37-smart-tech-korea.jpg',
			'body_images' => array( 'uploads/news_official/37-smart-tech-korea-body-1.jpg' ),
			'excerpt'     => 'POSBANK tham gia Smart Tech Korea 2022 tại COEX, Seoul · Ngày 08–10/06/2022 · Gian hàng #C727.',
			'content'     => '<p><strong>POSBANK</strong> tham dự <strong>Smart Tech Korea 2022</strong> tại COEX, Seoul — sự kiện trình diễn các giải pháp công nghệ thông minh hàng đầu Hàn Quốc.</p><ul><li><strong>Thời gian:</strong> 08 – 10/06/2022</li><li><strong>Địa điểm:</strong> Trung tâm Triển lãm COEX, Seoul, Hàn Quốc</li><li><strong>Gian hàng:</strong> #C727</li></ul>',
		),
		array(
			'slug'        => 'eurocis-2022',
			'title'       => 'EuroCIS 2022',
			'date'        => '2022-05-02 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/38-eurocis-2022.jpg',
			'body_images' => array( 'uploads/news_official/38-eurocis-2022-body-1.jpg' ),
			'excerpt'     => 'POSBANK tham gia hội chợ công nghệ bán lẻ EuroCIS 2022 tại Düsseldorf, Đức · Ngày 31/05 – 02/06/2022 · Sảnh 10, Gian hàng 10D50.',
			'content'     => '<p><strong>POSBANK</strong> tham dự <strong>EuroCIS 2022</strong> — hội chợ công nghệ bán lẻ hàng đầu châu Âu tại CHLB Đức.</p><ul><li><strong>Thời gian:</strong> 31/05 – 02/06/2022</li><li><strong>Địa điểm:</strong> Düsseldorf, CHLB Đức</li><li><strong>Gian hàng:</strong> 10D50, Sảnh 10</li></ul>',
		),
		array(
			'slug'        => 'world-it-show',
			'title'       => 'World IT Show',
			'date'        => '2022-04-18 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/39-world-it-show.jpg',
			'body_images' => array( 'uploads/news_official/39-world-it-show-body-1.jpg' ),
			'excerpt'     => 'POSBANK tham gia World IT Show 2022 – triển lãm chuyên ngành CNTT tại COEX, Seoul · Ngày 20–22/04/2022 · Gian hàng #AF114.',
			'content'     => '<p><strong>POSBANK</strong> tham dự <strong>World IT Show 2022</strong> — triển lãm chuyên ngành công nghệ thông tin và truyền thông lớn nhất Hàn Quốc.</p><ul><li><strong>Thời gian:</strong> 20 – 22/04/2022</li><li><strong>Địa điểm:</strong> COEX, Seoul, Hàn Quốc</li><li><strong>Gian hàng:</strong> #AF114</li></ul>',
		),
		array(
			'slug'        => 'nrf-2022',
			'title'       => 'NRF 2022',
			'date'        => '2022-01-18 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/40-nrf-2022.jpg',
			'body_images' => array( 'uploads/news_official/40-nrf-2022-body-2.jpg' ),
			'excerpt'     => 'POSBANK tham gia NRF 2022 tại New York, Hoa Kỳ · Ngày 16–18/01/2022 · Javits Center, New York · Gian hàng #6511, Tầng 3.',
			'content'     => '<p><strong>POSBANK</strong> tham dự triển lãm bán lẻ <strong>NRF 2022</strong> tại New York, Hoa Kỳ.</p><ul><li><strong>Thời gian:</strong> 16 – 18/01/2022</li><li><strong>Địa điểm:</strong> Trung tâm Hội nghị Javits, New York, Hoa Kỳ</li><li><strong>Gian hàng:</strong> #6511, Tầng 3</li></ul>',
		),

		// =========================================================================
		// TRANG 11 (41 - 42)
		// =========================================================================
		array(
			'slug'        => 'euroshop-2020',
			'title'       => 'EUROSHOP 2020',
			'date'        => '2020-02-20 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/41-euroshop-2020.jpg',
			'body_images' => array( 'uploads/news_official/41-euroshop-2020-body-1.jpg' ),
			'excerpt'     => 'Lời cảm ơn từ POSBANK gửi tới Quý khách hàng và đối tác đã ghé thăm gian hàng tại EuroShop 2020 với dòng thiết kế POS & Kiosk mới.',
			'content'     => '<p>Kính gửi Quý khách tham quan,</p><p>Chúng tôi vô cùng trân trọng khi được gặp gỡ và lắng nghe Quý vị tại triển lãm <strong>EuroShop 2020</strong>. Sự quan tâm của Quý đối tác đã tạo nên những khoảnh khắc đáng quý cho đội ngũ POSBANK.</p><p>Tại kỳ triển lãm này, POSBANK đã giới thiệu các giải pháp <strong>POS &amp; Kiosk thế hệ thiết kế mới</strong>. Nếu Quý vị cần thêm thông tin kỹ thuật hoặc tư vấn cấu hình, xin vui lòng liên hệ đội ngũ kinh doanh của chúng tôi.</p><p><strong>Lịch các sự kiện quốc tế tiêu biểu năm 2020 của POSBANK:</strong></p><ul><li>COMPUTEX 2020 — Đài Bắc, Đài Loan (02 – 06/06)</li><li>RSPA RetailNOW 2020 — Las Vegas, Hoa Kỳ (02 – 05/08)</li><li>GITEX 2020 — Dubai, UAE (27/09 – 01/10)</li><li>CHINASHOP 2020 — Thượng Hải, Trung Quốc (19 – 21/11)</li></ul><p>Trân trọng,<br /><strong>Đội ngũ POSBANK</strong></p>',
		),
		array(
			'slug'        => 'nrf-2020',
			'title'       => 'NRF 2020',
			'date'        => '2020-01-22 12:00:00',
			'cat'         => 'hoat-dong',
			'image'       => 'uploads/news_official/42-nrf-2020.jpg',
			'body_images' => array( 'uploads/news_official/42-nrf-2020-body-1.jpg' ),
			'excerpt'     => 'Cảm ơn Quý khách hàng đã ghé thăm gian hàng POSBANK tại NRF 2020 Retail’s Big Show và trải nghiệm giải pháp POS & Kiosk thiết kế mới.',
			'content'     => '<p>Kính gửi Quý khách tham quan,</p><p>Chân thành cảm ơn Quý vị đã ghé thăm gian hàng <strong>POSBANK</strong> tại <strong>NRF 2020: Retail’s Big Show</strong>. Chúng tôi hy vọng Quý vị đã có những trải nghiệm hữu ích cùng các dòng sản phẩm POS và Kiosk thiết kế mới ra mắt trong năm.</p><p>Nếu Quý vị có bất kỳ câu hỏi hay yêu cầu tư vấn dự án nào, đội ngũ kinh doanh của POSBANK luôn sẵn sàng hỗ trợ.</p><p><strong>Các sự kiện triển lãm quốc tế của POSBANK trong năm 2020:</strong></p><ul><li>EUROSHOP — Düsseldorf, CHLB Đức (Tháng 02)</li><li>COMPUTEX — Đài Bắc, Đài Loan (Tháng 06)</li><li>RSPA RetailNOW — Las Vegas, Hoa Kỳ (Tháng 08)</li><li>GITEX — Dubai, UAE (Tháng 10)</li><li>CHINASHOP — Thượng Hải, Trung Quốc (Tháng 11)</li></ul><p>Hẹn gặp lại Quý đối tác!<br /><strong>Đội ngũ POSBANK</strong></p>',
		),
	);
}
