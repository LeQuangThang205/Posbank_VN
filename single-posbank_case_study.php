<?php
/**
 * Chi tiết Dự án tiêu biểu (posbank_case_study).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_top = posbank_vn_get_case_study_data( get_the_ID(), 35 );

posbank_vn_head(
	array(
		'title'       => get_the_title() . ' – Dự án tiêu biểu POSBANK',
		'description' => ! empty( $pbvn_top['excerpt'] ) ? $pbvn_top['excerpt'] : 'Dự án triển khai thiết bị POSBANK chính hãng tại Việt Nam bởi Multimex.',
		'body_class'  => 'pbvn-case-single-page',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );

while ( have_posts() ) :
	the_post();
	$post_id = get_the_ID();
	$cs      = posbank_vn_get_case_study_data( $post_id, 35 );
	$related = posbank_vn_get_related_case_studies( $post_id, 3 );
	?>
	<div class="pbvn-container">
		<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
			<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">Dự án tiêu biểu</a>
			<?php if ( ! empty( $cs['primary_industry'] ) ) : ?>
				<span class="sep">/</span>
				<a href="<?php echo esc_url( get_term_link( $cs['primary_industry'] ) ); ?>"><?php echo esc_html( $cs['primary_industry']->name ); ?></a>
			<?php endif; ?>
			<span class="sep">/</span>
			<span><?php echo esc_html( $cs['title'] ); ?></span>
		</nav>

		<article class="pbvn-news-single pbvn-case-single">
			<div class="pbvn-news-meta">
				<?php if ( ! empty( $cs['primary_industry'] ) ) : ?>
					<span class="pbvn-news-cat"><?php echo esc_html( $cs['primary_industry']->name ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $cs['year'] ) : ?>
					<span>Năm <?php echo esc_html( $cs['year'] ); ?></span>
				<?php endif; ?>
			</div>

			<h1><?php echo esc_html( $cs['title'] ); ?></h1>

			<div class="pbvn-case-summary-box">
				<div class="pbvn-case-summary-item">
					<span class="label">Khách hàng</span>
					<strong><?php echo '' !== $cs['client_name'] ? esc_html( $cs['client_name'] ) : 'Đang cập nhật'; ?></strong>
				</div>
				<div class="pbvn-case-summary-item">
					<span class="label">Ngành hàng</span>
					<strong>
						<?php
						if ( ! empty( $cs['industries'] ) ) {
							echo esc_html( implode( ', ', wp_list_pluck( $cs['industries'], 'name' ) ) );
						} else {
							echo '—';
						}
						?>
					</strong>
				</div>
				<div class="pbvn-case-summary-item">
					<span class="label">Khu vực</span>
					<strong><?php echo '' !== $cs['location'] ? esc_html( $cs['location'] ) : 'Việt Nam'; ?></strong>
				</div>
				<div class="pbvn-case-summary-item">
					<span class="label">Năm triển khai</span>
					<strong><?php echo '' !== $cs['year'] ? esc_html( $cs['year'] ) : '—'; ?></strong>
				</div>
			</div>

			<?php if ( ! empty( $cs['image'] ) ) : ?>
				<figure class="pbvn-news-cover">
					<img src="<?php echo esc_url( $cs['image'] ); ?>" alt="<?php echo esc_attr( $cs['title'] ); ?>"/>
				</figure>
			<?php endif; ?>

			<div class="pbvn-article-content">
				<?php echo wp_kses_post( $cs['content'] ); ?>
			</div>

			<a class="pbvn-back-link" href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">← Quay lại danh sách dự án tiêu biểu</a>
		</article>
	</div>

	<?php if ( ! empty( $cs['used_products'] ) ) : ?>
		<section class="pbvn-section is-soft pbvn-case-used-products">
			<div class="pbvn-container">
				<div class="pbvn-section-head">
					<span class="pbvn-kicker">Cấu hình thực tế</span>
					<h2>Thiết bị POSBANK đã triển khai</h2>
					<p>Các dòng máy và thiết bị ngoại vi được lựa chọn trong dự án này.</p>
				</div>
				<div class="pbvn-products-grid">
					<?php
					foreach ( $cs['used_products'] as $pbvn_pid ) {
						posbank_vn_render_product_card( $pbvn_pid );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $related ) ) : ?>
		<section class="pbvn-section<?php echo ! empty( $cs['used_products'] ) ? '' : ' is-soft'; ?>">
			<div class="pbvn-container">
				<div class="pbvn-section-head">
					<span class="pbvn-kicker">Tham khảo thêm</span>
					<h2>Dự án liên quan</h2>
				</div>
				<div class="pbvn-news-grid" style="padding-bottom:0;">
					<?php
					foreach ( $related as $pbvn_rel_id ) {
						posbank_vn_render_case_study_card( $pbvn_rel_id );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;
?>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Muốn triển khai giải pháp tương tự cho doanh nghiệp?</h2>
			<p>Liên hệ Multimex Việt Nam để nhận tư vấn cấu hình, báo giá và lịch trải nghiệm thiết bị mẫu.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
