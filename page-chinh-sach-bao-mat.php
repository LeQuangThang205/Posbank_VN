<?php
/**
 * Template Name: POSBANK VN – Chính sách bảo mật
 * Description: Trang Chính sách bảo mật dữ liệu & Quyền sở hữu trí tuệ chuẩn Việt Nam cho posbank.com.vn (Multimex Việt Nam).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_c = posbank_vn_contact_info();

posbank_vn_head(
	array(
		'title'       => 'Chính sách bảo mật – POSBANK Việt Nam',
		'description' => 'Chính sách bảo vệ dữ liệu cá nhân và quyền sở hữu trí tuệ áp dụng trên website POSBANK Việt Nam do Multimex vận hành.',
		'body_class'  => 'pbvn-policy-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Pháp lý</span>
		<h1>Chính sách bảo mật &amp; Quyền sở hữu trí tuệ</h1>
		<p>Áp dụng cho khách hàng và đối tác truy cập, gửi yêu cầu tư vấn, báo giá hoặc hỗ trợ kỹ thuật trên website POSBANK Việt Nam.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<span>Chính sách bảo mật</span>
	</nav>

	<article class="pbvn-policy-wrap pbvn-article-content">
		<p>Website <strong>POSBANK Việt Nam</strong> (<code>posbank.com.vn</code>) do <strong><?php echo esc_html( $pbvn_c['distributor'] ); ?></strong> (<strong><?php echo esc_html( $pbvn_c['short'] ); ?></strong>, MST: <?php echo esc_html( $pbvn_c['tax'] ); ?>) vận hành với vai trò đơn vị phân phối chính thức của POSBANK tại Việt Nam. Chúng tôi cam kết tuân thủ quy định pháp luật Việt Nam về bảo vệ dữ liệu cá nhân.</p>

		<h2>1. Thông tin chúng tôi thu thập</h2>
		<ul>
			<li><strong>Thông tin liên hệ nghiệp vụ:</strong> Họ tên, công ty/đơn vị, số điện thoại, email, tỉnh/thành phố, địa chỉ, sản phẩm/mã máy quan tâm và nội dung yêu cầu khi khách hàng điền Biểu mẫu Tư vấn / Báo giá hoặc Biểu mẫu Hỗ trợ kỹ thuật.</li>
			<li><strong>Thông tin thiết bị &amp; tệp đính kèm:</strong> Mã máy, số sê-ri (S/N), ảnh chụp hoặc nhật ký lỗi mà khách hàng chủ động gửi để phục vụ chẩn đoán kỹ thuật và bảo hành.</li>
			<li><strong>Dữ liệu kỹ thuật truy cập:</strong> Loại trình duyệt, địa chỉ IP (phục vụ chống spam &amp; bảo mật), thời gian truy cập và dữ liệu thống kê lưu lượng truy cập website.</li>
		</ul>

		<h2>2. Mục đích sử dụng dữ liệu</h2>
		<ul>
			<li>Tiếp nhận, xử lý và phản hồi yêu cầu tư vấn, báo giá thiết bị POSBANK hoặc hợp tác dự án/đại lý.</li>
			<li>Xác thực bảo hành, chẩn đoán sự cố và cung cấp dịch vụ hỗ trợ kỹ thuật chính hãng tại Việt Nam.</li>
			<li>Gửi bản tin sản phẩm, tài liệu kỹ thuật hoặc thông báo sự kiện khi khách hàng chủ động đăng ký nhận tin.</li>
			<li>Đảm bảo an toàn hệ thống và cải thiện trải nghiệm người dùng trên website.</li>
		</ul>
		<p><strong>Cam kết:</strong> Chúng tôi không bán, trao đổi hoặc chuyển giao dữ liệu cá nhân của khách hàng cho bên thứ ba vì mục đích thương mại, trừ trường hợp có sự đồng ý của khách hàng hoặc theo yêu cầu của cơ quan nhà nước có thẩm quyền theo pháp luật Việt Nam.</p>

		<h2>3. Bảo mật &amp; Thời gian lưu trữ</h2>
		<p>Dữ liệu biểu mẫu được truyền qua kết nối bảo mật và lưu trữ có kiểm soát quyền truy cập nội bộ. Tệp đính kèm kỹ thuật được kiểm tra định dạng và giới hạn dung lượng (tối đa 5MB) trước khi lưu trữ. Dữ liệu chỉ được lưu trong thời gian cần thiết để hoàn tất hỗ trợ khách hàng, thực hiện nghĩa vụ bảo hành hoặc tuân thủ quy định lưu trữ chứng từ tại Việt Nam.</p>

		<h2>4. Quyền của khách hàng</h2>
		<p>Theo quy định pháp luật Việt Nam về bảo vệ dữ liệu cá nhân, quý khách có quyền yêu cầu truy cập, chỉnh sửa, cập nhật hoặc xóa thông tin cá nhân đã gửi cho chúng tôi, cũng như hủy đăng ký nhận bản tin bất kỳ lúc nào thông qua kênh liên hệ ở mục 6.</p>

		<h2>5. Quyền sở hữu trí tuệ</h2>
		<p>Tên thương hiệu, biểu trưng <strong>POSBANK</strong>, thiết kế sản phẩm, hình ảnh kỹ thuật và tài liệu thông số kỹ thuật gốc thuộc quyền sở hữu của <strong>Tập đoàn POSBANK</strong>. Nội dung biên tập tiếng Việt, tài liệu triển khai và nhận diện dịch vụ tại Việt Nam thuộc quyền quản lý của <strong><?php echo esc_html( $pbvn_c['short'] ); ?></strong>. Nghiêm cấm sao chép, chỉnh sửa hoặc khai thác thương mại trái phép khi chưa có chấp thuận bằng văn bản.</p>

		<h2>6. Thông tin đơn vị chịu trách nhiệm &amp; Liên hệ</h2>
		<ul>
			<li><strong>Đơn vị vận hành:</strong> <?php echo esc_html( $pbvn_c['distributor'] ); ?> (MST: <?php echo esc_html( $pbvn_c['tax'] ); ?>)</li>
			<li><strong>Trụ sở Hà Nội:</strong> <?php echo esc_html( $pbvn_c['address_hn'] ); ?></li>
			<li><strong>Chi nhánh Đà Nẵng:</strong> <?php echo esc_html( $pbvn_c['address_dn'] ); ?></li>
			<li><strong>Chi nhánh TP. Hồ Chí Minh:</strong> <?php echo esc_html( $pbvn_c['address_hcm'] ); ?></li>
			<li><strong>Hotline:</strong> <a href="tel:<?php echo esc_attr( $pbvn_c['hotline_tel'] ); ?>"><?php echo esc_html( $pbvn_c['hotline'] ); ?></a> · <strong>Email:</strong> <a href="mailto:<?php echo esc_attr( $pbvn_c['email'] ); ?>"><?php echo esc_html( $pbvn_c['email'] ); ?></a></li>
		</ul>
	</article>
</div>

<?php
posbank_vn_site_footer();
