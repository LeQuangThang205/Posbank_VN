<?php
/**
 * Template Name: POSBANK VN – Câu hỏi thường gặp (FAQ)
 * Description: Trang FAQ gồm khối Top 10 câu hỏi phổ biến và toàn bộ câu hỏi lọc theo chủ đề dạng Accordion.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_top_faqs = posbank_vn_query_faqs(
	array(
		'top10_only' => true,
		'limit'      => 10,
	)
);

$pbvn_all_faqs = posbank_vn_query_faqs(
	array(
		'top10_only' => false,
		'limit'      => 200,
	)
);

$pbvn_faq_cats = get_terms(
	array(
		'taxonomy'   => 'posbank_faq_cat',
		'hide_empty' => false,
	)
);
if ( is_wp_error( $pbvn_faq_cats ) ) {
	$pbvn_faq_cats = array();
}

posbank_vn_head(
	array(
		'title'       => 'Câu hỏi thường gặp – POSBANK Việt Nam',
		'description' => 'Giải đáp nhanh 10 câu hỏi phổ biến nhất và hướng dẫn xử lý sự cố thiết bị POSBANK, trình điều khiển, màn hình cảm ứng và bảo hành Multimex.',
		'body_class'  => 'pbvn-faq-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Hỗ trợ</span>
		<h1>Câu hỏi thường gặp</h1>
		<p>Tổng hợp các thắc mắc phổ biến về phần cứng POSBANK, màn hình cảm ứng, nguồn khởi động, trình điều khiển phần mềm và chính sách bảo hành chính hãng tại Multimex Việt Nam.</p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<a href="<?php echo esc_url( home_url( '/ho-tro/' ) ); ?>">Hỗ trợ</a>
		<span class="sep">/</span>
		<span>Câu hỏi thường gặp</span>
	</nav>
</div>

<?php if ( $pbvn_top_faqs->have_posts() ) : ?>
<section class="pbvn-section" id="top-10-faq">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Phổ biến nhất</span>
			<h2>10 câu hỏi thường gặp nhất</h2>
			<p>Những câu hỏi được khách hàng và kỹ thuật viên quan tâm nhiều nhất khi triển khai thiết bị POSBANK.</p>
		</div>

		<div class="pbvn-acc-list">
			<?php
			$pbvn_i = 0;
			while ( $pbvn_top_faqs->have_posts() ) :
				$pbvn_top_faqs->the_post();
				$pbvn_fid   = get_the_ID();
				$pbvn_terms = get_the_terms( $pbvn_fid, 'posbank_faq_cat' );
				$c_slugs    = array();
				$c_names    = array();
				if ( $pbvn_terms && ! is_wp_error( $pbvn_terms ) ) {
					foreach ( $pbvn_terms as $t ) {
						$c_slugs[] = $t->slug;
						$c_names[] = $t->name;
					}
				}
				posbank_vn_render_faq_accordion_item( $pbvn_fid, 'top-faq', ( 0 === $pbvn_i ), $c_slugs, $c_names );
				$pbvn_i++;
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="pbvn-section is-soft" id="tat-ca-faq">
	<div class="pbvn-container">
		<div class="pbvn-section-head">
			<span class="pbvn-kicker">Tra cứu theo chủ đề</span>
			<h2>Toàn bộ câu hỏi theo chủ đề</h2>
			<p>Lọc theo từng nhóm chủ đề hoặc nhập từ khóa để tìm nhanh câu trả lời.</p>
		</div>

		<div class="pbvn-faq-toolbar">
			<div class="pbvn-filter pbvn-faq-pills" role="navigation" aria-label="Lọc câu hỏi theo chủ đề">
				<button type="button" class="pbvn-pill pbvn-faq-cat-pill is-active" data-faq-cat="">Tất cả</button>
				<?php foreach ( $pbvn_faq_cats as $pbvn_cat ) : ?>
					<button type="button" class="pbvn-pill pbvn-faq-cat-pill" data-faq-cat="<?php echo esc_attr( $pbvn_cat->slug ); ?>"><?php echo esc_html( $pbvn_cat->name ); ?></button>
				<?php endforeach; ?>
			</div>

			<div class="pbvn-faq-search-row">
				<div class="pbvn-faq-search-wrap">
					<label for="pbvn-faq-search" class="pbvn-sr-only">Tìm kiếm câu hỏi thường gặp</label>
					<input type="search" id="pbvn-faq-search" placeholder="Nhập từ khóa tìm nhanh câu hỏi (VD: bảo hành, trình điều khiển, màn hình)..."/>
				</div>
				<span id="pbvn-faq-count" class="pbvn-faq-count">
					<?php echo esc_html( 'Hiển thị ' . (int) $pbvn_all_faqs->post_count . ' câu hỏi' ); ?>
				</span>
			</div>
		</div>

		<?php if ( $pbvn_all_faqs->have_posts() ) : ?>
			<div class="pbvn-acc-list" id="pbvn-faq-all-list">
				<?php
				while ( $pbvn_all_faqs->have_posts() ) :
					$pbvn_all_faqs->the_post();
					$pbvn_fid   = get_the_ID();
					$pbvn_terms = get_the_terms( $pbvn_fid, 'posbank_faq_cat' );
					$c_slugs    = array();
					$c_names    = array();
					if ( $pbvn_terms && ! is_wp_error( $pbvn_terms ) ) {
						foreach ( $pbvn_terms as $t ) {
							$c_slugs[] = $t->slug;
							$c_names[] = $t->name;
						}
					}
					posbank_vn_render_faq_accordion_item( $pbvn_fid, 'all-faq', false, $c_slugs, $c_names );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<div id="pbvn-faq-empty" class="pbvn-empty-state" hidden>
				<p>Không tìm thấy câu hỏi phù hợp với từ khóa hoặc chủ đề đang chọn.</p>
				<button type="button" class="pbvn-btn pbvn-btn-outline pbvn-btn-sm" id="pbvn-faq-reset">Xóa bộ lọc</button>
			</div>
		<?php else : ?>
			<div class="pbvn-empty-state">
				<p>Hiện chưa có câu hỏi nào được xuất bản. Quý khách vui lòng <a href="<?php echo esc_url( posbank_vn_tech_support_url() ); ?>">liên hệ kỹ thuật Multimex</a> để được hỗ trợ.</p>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Chưa tìm thấy câu trả lời bạn cần?</h2>
			<p>Tham khảo quy trình bảo hành tại Multimex hoặc gửi yêu cầu trực tiếp tới đội ngũ kỹ thuật POSBANK Việt Nam.</p>
		</div>
		<div class="pbvn-cta-actions">
			<a class="pbvn-btn pbvn-btn-outline-light" href="<?php echo esc_url( home_url( '/ho-tro-ky-thuat/' ) ); ?>">Xem hỗ trợ kỹ thuật</a>
			<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_tech_support_url() ); ?>">Gửi yêu cầu kỹ thuật</a>
		</div>
	</div>
</section>

<?php
posbank_vn_site_footer();
