<?php
/**
 * Template Name: POSBANK VN – Lĩnh vực hoạt động & Sản xuất (Business)
 * Description: Bản dựng chuẩn 1:1 theo https://posbank.com/company/business.php (Sản xuất phần cứng & Nghiên cứu phát triển R&D) — Việt hóa 100%, 33 ảnh chính hãng cục bộ.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_asset = posbank_vn_asset();

posbank_vn_head(
	array(
		'title'       => 'Lĩnh vực hoạt động & Sản xuất – POSBANK Việt Nam',
		'description' => 'Năng lực sản xuất phần cứng POS/Kiosk 200.000 thiết bị/năm, hệ thống quản trị chất lượng SMART QMS và trung tâm Nghiên cứu & Phát triển (R&D) chính hãng POSBANK.',
		'body_class'  => 'pbvn-industries-page pbvn-business-page',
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
			<span>Lĩnh vực hoạt động</span>
		</nav>
	</div>

	<?php posbank_vn_render_about_subnav( 'linh-vuc-ung-dung' ); ?>

	<section class="sub-header">
		<h1 class="sub-tit">LĨNH VỰC HOẠT ĐỘNG</h1>
		<div class="sub-desc">POSBANK là doanh nghiệp chuyên sâu về thiết bị POS/Kiosk, mang đến những sản phẩm<br/>và dịch vụ tốt nhất dựa trên kinh nghiệm lâu năm cùng nền tảng công nghệ tiên tiến.</div>
	</section>

	<section class="sub-page-wrap">
		<ul class="page-tabs" role="tablist" aria-label="Chọn lĩnh vực hoạt động" style="max-width:620px;">
			<li><a href="#page-tab01" class="on" role="tab" aria-selected="true" aria-controls="page-tab01" data-id="page-tab01">Sản xuất Phần cứng</a></li>
			<li><a href="#page-tab02" role="tab" aria-selected="false" aria-controls="page-tab02" data-id="page-tab02">Nghiên cứu &amp; Phát triển (R&amp;D)</a></li>
		</ul>

		<!-- TAB 1: SẢN XUẤT PHẦN CỨNG (HARDWARE MANUFACTURING) -->
		<div id="page-tab01" class="page-area on" role="tabpanel">
			<div class="biz-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-header01.jpg' ); ?>" alt="Nhà máy sản xuất phần cứng POS và Kiosk POSBANK"/>
			</div>

			<div class="biz-made">
				<h2 class="tit">SẢN XUẤT BỞI<br/>POSBANK</h2>
				<ul>
					<li>
						<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-made-list01.png' ); ?>" alt="Nhà sản xuất hàng đầu toàn cầu" loading="lazy" decoding="async"/></div>
						<div class="cont">
							<div class="stit">Nhà sản xuất hàng đầu toàn cầu</div>
							<div class="desc">POSBANK là nhà sản xuất thiết bị phần cứng POS/Kiosk hàng đầu thế giới. Với đội ngũ kỹ thuật tiên tiến và nhiều năm kinh nghiệm, chúng tôi trực tiếp sản xuất đa dạng máy POS thu ngân, Kiosk tự phục vụ, màn hình cảm ứng, máy in hóa đơn và thiết bị ngoại vi cho ngành bán lẻ, nhà hàng và khách sạn.</div>
						</div>
					</li>
					<li>
						<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-made-list02.png' ); ?>" alt="Giải pháp POS toàn diện" loading="lazy" decoding="async"/></div>
						<div class="cont">
							<div class="stit">Giải pháp POS toàn diện</div>
							<div class="desc">Là doanh nghiệp cung cấp giải pháp POS tổng thể, POSBANK tự chủ khép kín từ thiết kế, sản xuất đến dịch vụ kỹ thuật. Chúng tôi tích hợp và quản trị đồng bộ thiết kế hệ thống, phân tích kỹ thuật, dây chuyền sản xuất và kiểm soát chất lượng dựa trên đội ngũ nhân sự chuyên sâu để đáp ứng chính xác từng yêu cầu khách hàng.</div>
						</div>
					</li>
					<li>
						<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-made-list03.png' ); ?>" alt="Sản phẩm đáng tin cậy nhất" loading="lazy" decoding="async"/></div>
						<div class="cont">
							<div class="stit">Sản phẩm đáng tin cậy nhất</div>
							<div class="desc">POSBANK cung cấp dịch vụ OEM/ODM với khả năng tùy biến linh hoạt nhất theo từng mô hình kinh doanh. Chúng tôi đồng hành chuyên sâu từ khâu thiết kế cơ khí, sản xuất hàng loạt đến kiểm định chất lượng để tạo ra những thiết bị bền bỉ, tin cậy hàng đầu cho dự án của bạn.</div>
						</div>
					</li>
					<li>
						<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-made-list04.png' ); ?>" alt="Quy trình sản xuất và kiểm soát chất lượng nghiêm ngặt" loading="lazy" decoding="async"/></div>
						<div class="cont">
							<div class="stit">Quy trình sản xuất &amp; kiểm soát chất lượng nghiêm ngặt</div>
							<div class="desc">Là doanh nghiệp đạt chứng nhận quốc tế ISO 9001 và ISO 14001, POSBANK áp dụng quy trình sản xuất và kiểm soát chất lượng khắt khe nhằm đảm bảo mọi thiết bị xuất xưởng đều an toàn, ổn định và giàu sức cạnh tranh.</div>
						</div>
					</li>
				</ul>
			</div>

			<div class="biz-stream">
				<h2 class="tit">QUY TRÌNH TINH GỌN, TỐI ĐA CÔNG SUẤT</h2>
				<div class="desc">Quy trình sản xuất tinh gọn giúp POSBANK đạt công suất xuất xưởng 200.000 thiết bị mỗi năm.</div>
				<ul>
					<li>
						<div class="item">
							<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-stream-list01.png' ); ?>" alt="Công suất 200.000 thiết bị mỗi năm" loading="lazy" decoding="async"/>
							<div class="srela">
								<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-stream-list01.png' ); ?>" alt="Biểu tượng công suất năm" loading="lazy" decoding="async"/></div>
								<div class="cont">
									<div class="cnt">200.000 thiết bị</div>
									<div class="sdesc">Công suất sản xuất hàng năm</div>
								</div>
							</div>
						</div>
						<div class="item"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-stream-list02.png' ); ?>" alt="Lắp ráp dây chuyền POSBANK 1" loading="lazy" decoding="async"/></div>
						<div class="item"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-stream-list03.png' ); ?>" alt="Lắp ráp dây chuyền POSBANK 2" loading="lazy" decoding="async"/></div>
					</li>
					<li>
						<div class="item"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-stream-list04.png' ); ?>" alt="Kiểm tra linh kiện POSBANK" loading="lazy" decoding="async"/></div>
						<div class="item"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-stream-list05.png' ); ?>" alt="Dây chuyền hoàn thiện POSBANK" loading="lazy" decoding="async"/></div>
						<div class="item">
							<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-stream-list06.png' ); ?>" alt="Công suất 1.000 thiết bị mỗi ngày" loading="lazy" decoding="async"/>
							<div class="srela">
								<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-stream-list02.png' ); ?>" alt="Biểu tượng công suất ngày" loading="lazy" decoding="async"/></div>
								<div class="cont">
									<div class="cnt">1.000 thiết bị</div>
									<div class="sdesc">Công suất sản xuất mỗi ngày</div>
								</div>
							</div>
						</div>
					</li>
					<li>
						<div class="item">
							<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-stream-list07.png' ); ?>" alt="Hệ thống SMART QMS quản lý dây chuyền" loading="lazy" decoding="async"/>
							<div class="srela">
								<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-stream-list03.png' ); ?>" alt="Biểu tượng SMART QMS" loading="lazy" decoding="async"/></div>
								<div class="cont">
									<div class="cnt">SMART QMS</div>
									<div class="sdesc">Hệ thống quản trị hiệu quả dây chuyền lắp ráp</div>
								</div>
							</div>
						</div>
						<div class="item"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-stream-list08.png' ); ?>" alt="Kiểm thử thành phẩm POSBANK" loading="lazy" decoding="async"/></div>
						<div class="item"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-stream-list09.png' ); ?>" alt="Đóng gói xuất xưởng POSBANK" loading="lazy" decoding="async"/></div>
					</li>
				</ul>
				<div class="help-msg">Mọi linh kiện đều được gia công, lắp ráp bởi đội ngũ kỹ thuật viên lành nghề trước khi trở thành sản phẩm hoàn chỉnh.</div>
			</div>

			<div class="biz-smart">
				<h3>SMART QMS</h3>
				<div class="cont">
					<div class="desc">Hệ thống quản lý chất lượng thông minh trên nền web (SMART QMS) của POSBANK cho phép các bộ phận theo dõi, kiểm soát và xử lý nhanh mọi yêu cầu kỹ thuật theo thời gian thực — nâng cao đồng bộ chất lượng sản phẩm, quy trình nội bộ, khả năng phối hợp liên phòng ban và mức độ hài lòng của khách hàng.</div>
					<ul>
						<li>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-smart-list01.png' ); ?>" alt="Trạng thái quy trình sản xuất SMART QMS" loading="lazy" decoding="async"/></div>
							<div class="sdesc">Trạng thái quy trình sản xuất</div>
						</li>
						<li>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-smart-list02.png' ); ?>" alt="Trạng thái kiểm soát theo từng lô sản xuất" loading="lazy" decoding="async"/></div>
							<div class="sdesc">Trạng thái theo từng lô hàng (Lot)</div>
						</li>
						<li>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-smart-list03.png' ); ?>" alt="Trạng thái chạy thử lão hóa Aging Test" loading="lazy" decoding="async"/></div>
							<div class="sdesc">Trạng thái chạy thử lão hóa (Aging)</div>
						</li>
						<li>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-smart-list04.png' ); ?>" alt="Trạng thái danh sách xuất xưởng" loading="lazy" decoding="async"/></div>
							<div class="sdesc">Trạng thái danh sách xuất xưởng</div>
						</li>
					</ul>
				</div>
			</div>

			<div class="biz-market">
				<h3>Chất lượng được thị trường kiểm chứng</h3>
				<div class="biz-market-list">
					<ul>
						<li>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-market-list01.png' ); ?>" alt="Tiêu chuẩn nghiêm ngặt POSBANK" loading="lazy" decoding="async"/></div>
							<div class="cont">
								<div class="etc">CHẤT LƯỢNG</div>
								<div class="tit">Tiêu chuẩn nghiêm ngặt</div>
								<div class="desc">Chất lượng đã được kiểm chứng toàn cầu của POSBANK bắt nguồn từ nỗ lực đáp ứng những tiêu chuẩn khắt khe nhất tại trung tâm R&amp;D và nhà máy nội bộ.</div>
							</div>
						</li>
						<li>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-market-list02.png' ); ?>" alt="Thử nghiệm độ tin cậy cao POSBANK" loading="lazy" decoding="async"/></div>
							<div class="cont">
								<div class="etc">ĐỘ TIN CẬY</div>
								<div class="tit">Thử nghiệm độ tin cậy cao</div>
								<div class="desc">Mọi thiết bị POSBANK đều trải qua quy trình kiểm thử độ bền và độ ổn định nghiêm ngặt trên hệ thống máy đo chuyên dụng.</div>
							</div>
						</li>
						<li>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-market-list03.png' ); ?>" alt="Mục tiêu sự hài lòng của khách hàng" loading="lazy" decoding="async"/></div>
							<div class="cont">
								<div class="etc">MỤC TIÊU</div>
								<div class="tit">Sự hài lòng của khách hàng</div>
								<div class="desc">POSBANK luôn hướng tới chuẩn mực chất lượng cao nhất, sự hài lòng tối đa và cam kết đúng tiến độ bàn giao cho mọi khách hàng.</div>
							</div>
						</li>
					</ul>
				</div>
			</div>

			<div class="biz-passion">
				<h3>ĐAM MÊ,<br/>CẢI TIẾN,<br/>HOÀN HẢO</h3>
				<div class="desc">Nhờ không ngừng cải tiến quy trình sản xuất và nghiên cứu phát triển, POSBANK đạt sản lượng hơn 150.000 thiết bị tiêu thụ mỗi năm với tỷ lệ lỗi dưới 0,5%. Chúng tôi tiếp tục nâng cao tiêu chuẩn và hoàn thiện từng khâu vận hành để mang lại giá trị bền vững cho đối tác và doanh nghiệp.</div>
			</div>
		</div>

		<!-- TAB 2: NGHIÊN CỨU & PHÁT TRIỂN (RESEARCH AND DEVELOPMENT) -->
		<div id="page-tab02" class="page-area" role="tabpanel">
			<div class="biz-pic">
				<img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/etc-biz-header02.jpg' ); ?>" alt="Trung tâm Nghiên cứu và Phát triển R&D POSBANK" loading="lazy" decoding="async"/>
			</div>
			<div class="biz-desc">Với kinh nghiệm dày dặn trong lĩnh vực bán lẻ, nhà hàng và khách sạn, POSBANK phát triển trọn bộ hệ thống thiết bị POS/Kiosk tích hợp nhằm đáp ứng đặc thù của từng ngành hàng. Chúng tôi không ngừng nghiên cứu và chế tạo phần cứng POS/Kiosk chất lượng cao nhất với công nghệ tiên phong cho thị trường toàn cầu.</div>

			<div class="biz-rsch-wrap">
				<ul>
					<li>
						<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-rsch-list01.png' ); ?>" alt="Kỹ thuật hướng tới khách hàng" loading="lazy" decoding="async"/></div>
						<div class="cont">
							<div class="tit">KỸ THUẬT HƯỚNG TỚI<br/>KHÁCH HÀNG</div>
							<div class="desc">Ngay từ giai đoạn lên ý tưởng, đội ngũ kỹ sư POSBANK tập trung thiết kế những dòng máy POS/Kiosk đột phá, tối ưu hiệu suất dựa trên nhu cầu thực tế của người vận hành — giúp doanh nghiệp sở hữu giải pháp bền bỉ, sẵn sàng thích ứng với mọi thay đổi.</div>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/company-w-01.jpg' ); ?>" alt="Đội ngũ kỹ sư R&D POSBANK" loading="lazy" decoding="async"/></div>
						</div>
					</li>
					<li>
						<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-rsch-list02.png' ); ?>" alt="Thiết kế sản phẩm nội bộ CAD & PCB" loading="lazy" decoding="async"/></div>
						<div class="cont">
							<div class="tit">THIẾT KẾ SẢN PHẨM<br/>NỘI BỘ (CAD &amp; PCB)</div>
							<div class="desc">Từ kiểu dáng công nghiệp bên ngoài đến bo mạch chủ (PCB) bên trong đều được thiết kế trực tiếp bằng hệ thống phần mềm CAD chuyên dụng, kết hợp mô phỏng 3D để đo đạc và tối ưu độ bền, tản nhiệt trước khi sản xuất.</div>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/company-w-03.jpg' ); ?>" alt="Thiết kế cơ khí CAD và bo mạch PCB" loading="lazy" decoding="async"/></div>
						</div>
					</li>
					<li>
						<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-rsch-list03.png' ); ?>" alt="Mô hình hóa 3D và đánh giá mẫu thử" loading="lazy" decoding="async"/></div>
						<div class="cont">
							<div class="tit">MÔ HÌNH HÓA 3D &amp;<br/>ĐÁNH GIÁ MẪU THỬ</div>
							<div class="desc">Mọi thiết bị POSBANK đều được dựng mẫu vật lý để thẩm định toàn diện ngoại quan và chức năng trước khi đưa vào sản xuất hàng loạt. Quá trình gia công mẫu bằng dữ liệu CAM đảm bảo độ chính xác cao từ vỏ máy đến bố trí bo mạch PCB và linh kiện.</div>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/company-w-02.jpg' ); ?>" alt="Dựng mẫu thử 3D và kiểm tra linh kiện" loading="lazy" decoding="async"/></div>
						</div>
					</li>
					<li>
						<div class="ico"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/ico/ico-biz-rsch-list04.png' ); ?>" alt="Đo lường và phân tích kiểm định EMC EMI EMS" loading="lazy" decoding="async"/></div>
						<div class="cont">
							<div class="tit">ĐO LƯỜNG &amp; PHÂN TÍCH<br/>KIỂM ĐỊNH TIÊU CHUẨN</div>
							<div class="desc">Tất cả sản phẩm POSBANK bắt buộc vượt qua hệ thống kiểm thử độ tin cậy tiêu chuẩn cao cùng các bài đo tương thích điện từ để ngăn ngừa nhiễu sóng giữa các thiết bị điện tử trong môi trường thương mại:</div>
							<ul>
								<li>Tương thích điện từ — Electromagnetic Compatibility (EMC)</li>
								<li>Nhiễu điện từ — Electromagnetic Interference (EMI)</li>
								<li>Khả năng chống nhiễu điện từ — Electromagnetic Susceptibility (EMS)</li>
							</ul>
							<div class="pic"><img src="<?php echo esc_url( $pbvn_asset . 'assets/image/etc/company-w-04.jpg' ); ?>" alt="Phòng thí nghiệm đo kiểm định EMC EMI EMS" loading="lazy" decoding="async"/></div>
						</div>
					</li>
				</ul>
			</div>
		</div>
	</section>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Cần tư vấn giải pháp phần cứng POSBANK chính hãng tại Việt Nam?</h2>
			<p>Đội ngũ Multimex Việt Nam sẵn sàng tư vấn cấu hình, cung cấp mẫu thử nghiệm và báo giá dự án tối ưu.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
