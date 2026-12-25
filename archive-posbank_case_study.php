<?php
/**
 * Danh sách Dự án tiêu biểu (archive /du-an/ và taxonomy /nganh-hang-du-an/{slug}/).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pbvn_is_tax   = is_tax( 'posbank_case_industry' );
$pbvn_term     = $pbvn_is_tax ? get_queried_object() : null;
$pbvn_cur_slug = $pbvn_is_tax && $pbvn_term ? $pbvn_term->slug : '';

if ( $pbvn_is_tax && $pbvn_term ) {
	$pbvn_title = $pbvn_term->name;
	$pbvn_desc  = $pbvn_term->description ? $pbvn_term->description : 'Các dự án triển khai thiết bị POSBANK tiêu biểu thuộc ngành ' . $pbvn_term->name . ' tại Việt Nam.';
} else {
	$pbvn_title = 'Dự án tiêu biểu';
	$pbvn_desc  = 'Tổng hợp các dự án triển khai máy POS, Kiosk tự phục vụ, KDS và thiết bị ngoại vi POSBANK do Multimex Việt Nam thực hiện trên toàn quốc.';
}

$pbvn_industries = get_terms(
	array(
		'taxonomy'   => 'posbank_case_industry',
		'hide_empty' => false,
	)
);
if ( is_wp_error( $pbvn_industries ) ) {
	$pbvn_industries = array();
}

posbank_vn_head(
	array(
		'title'       => $pbvn_is_tax ? $pbvn_title . ' – Dự án tiêu biểu POSBANK' : 'Dự án tiêu biểu – POSBANK Việt Nam',
		'description' => wp_strip_all_tags( $pbvn_desc ),
		'body_class'  => 'pbvn-case-studies',
	)
);
posbank_vn_site_header( array( 'context' => 'inner' ) );
?>

<section class="pbvn-hero is-compact">
	<div class="pbvn-container">
		<span class="pbvn-eyebrow">POSBANK Việt Nam · Dự án thực tế</span>
		<h1><?php echo esc_html( $pbvn_title ); ?></h1>
		<p><?php echo esc_html( $pbvn_desc ); ?></p>
	</div>
</section>

<div class="pbvn-container">
	<nav class="pbvn-crumbs" aria-label="Đường dẫn điều hướng">
		<a href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) ); ?>">Trang chủ</a>
		<span class="sep">/</span>
		<?php if ( $pbvn_is_tax && $pbvn_term ) : ?>
			<a href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">Dự án tiêu biểu</a>
			<span class="sep">/</span>
			<span><?php echo esc_html( $pbvn_term->name ); ?></span>
		<?php else : ?>
			<span>Dự án tiêu biểu</span>
		<?php endif; ?>
	</nav>

	<div class="pbvn-filter" role="navigation" aria-label="Lọc dự án theo ngành hàng">
		<a class="pbvn-pill <?php echo '' === $pbvn_cur_slug ? 'is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">Tất cả</a>
		<?php foreach ( $pbvn_industries as $pbvn_ind ) : ?>
			<a class="pbvn-pill <?php echo ( $pbvn_cur_slug === $pbvn_ind->slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $pbvn_ind ) ); ?>">
				<?php echo esc_html( $pbvn_ind->name ); ?> <span class="count">(<?php echo (int) $pbvn_ind->count; ?>)</span>
			</a>
		<?php endforeach; ?>
	</div>

	<?php if ( have_posts() ) : ?>
		<div class="pbvn-news-grid pbvn-cases-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				posbank_vn_render_case_study_card( get_the_ID() );
			endwhile;
			?>
		</div>
		<?php posbank_vn_pagination(); ?>
	<?php else : ?>
		<div class="pbvn-empty-state">
			<p>Hiện chưa có dự án nào trong ngành hàng này. Bạn có thể xem <a href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">tất cả dự án tiêu biểu</a> hoặc <a href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">liên hệ Multimex</a> để trao đổi về nhu cầu triển khai.</p>
		</div>
	<?php endif; ?>
</div>

<section class="pbvn-cta-band">
	<div class="pbvn-container pbvn-cta-inner">
		<div>
			<h2>Bạn đang lên kế hoạch triển khai dự án POS / Kiosk?</h2>
			<p>Liên hệ Multimex Việt Nam để nhận tư vấn cấu hình, mượn thiết bị mẫu thử nghiệm và báo giá dự án.</p>
		</div>
		<a class="pbvn-btn" href="<?php echo esc_url( posbank_vn_quote_url( 'Dự án triển khai' ) ); ?>">Yêu cầu tư vấn / báo giá</a>
	</div>
</section>

<?php
posbank_vn_site_footer();
