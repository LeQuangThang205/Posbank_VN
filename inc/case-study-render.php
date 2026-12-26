<?php
/**
 * POSBANK Việt Nam – Hàm truy vấn & render dùng chung cho Dự án tiêu biểu (posbank_case_study).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Chuẩn hóa dữ liệu 1 dự án tiêu biểu (tương thích ACF Free).
 *
 * @param int|WP_Post|null $post  Post ID hoặc WP_Post.
 * @param int              $words Số từ trích đoạn ngắn.
 * @return array
 */
function posbank_vn_get_case_study_data( $post = null, $words = 26 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$id = (int) $post->ID;

	$fallback_imgs = array(
		'uploads/case_study/case-study-01.png',
		'uploads/case_study/case-study-02.jpg',
		'uploads/case_study/case-study-03.jpg',
		'uploads/case_study/case-study-04.jpg',
		'uploads/case_study/case-study-05.jpg',
	);
	$image = get_the_post_thumbnail_url( $id, 'large' );
	if ( ! $image ) {
		$default_img = trim( (string) get_post_meta( $id, '_pbvn_default_image', true ) );
		if ( '' !== $default_img ) {
			$image = ( 0 === strpos( $default_img, 'http' ) || 0 === strpos( $default_img, '/' ) ) ? $default_img : posbank_vn_asset( $default_img );
		}
	}
	if ( ! $image ) {
		$image = posbank_vn_asset( $fallback_imgs[ $id % count( $fallback_imgs ) ] );
	}

	$excerpt = $post->post_excerpt ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$excerpt = wp_trim_words( wp_strip_all_tags( $excerpt ), $words, '…' );

	$industries = get_the_terms( $id, 'posbank_case_industry' );
	if ( is_wp_error( $industries ) || ! is_array( $industries ) ) {
		$industries = array();
	}
	$primary_industry = ! empty( $industries ) ? $industries[0] : null;

	$raw_used      = posbank_vn_get_acf_or_meta( $id, 'cs_used_products', '', array() );
	$used_products = array();
	if ( is_array( $raw_used ) ) {
		foreach ( $raw_used as $pid ) {
			$pid = absint( $pid );
			if ( $pid > 0 && 'posbank_product' === get_post_type( $pid ) && 'publish' === get_post_status( $pid ) ) {
				$used_products[] = $pid;
			}
		}
	}
	$used_products = array_values( array_unique( $used_products ) );

	$hero_raw   = trim( (string) get_post_meta( $id, '_pbvn_case_hero_image', true ) );
	$hero_image = '';
	if ( '' !== $hero_raw ) {
		$hero_image = ( 0 === strpos( $hero_raw, 'http' ) || 0 === strpos( $hero_raw, '/' ) ) ? $hero_raw : posbank_vn_asset( $hero_raw );
	}
	if ( '' === $hero_image ) {
		$hero_image = $image;
	}

	return array(
		'id'               => $id,
		'title'            => get_the_title( $id ),
		'link'             => get_permalink( $id ),
		'image'            => $image,
		'hero_image'       => $hero_image,
		'date'             => get_the_date( 'Y.m.d', $id ),
		'excerpt'          => $excerpt,
		'content'          => apply_filters( 'the_content', $post->post_content ),
		'client_name'      => trim( (string) posbank_vn_get_acf_or_meta( $id, 'cs_client_name', '', '' ) ),
		'location'         => trim( (string) posbank_vn_get_acf_or_meta( $id, 'cs_location', '', '' ) ),
		'year'             => trim( (string) posbank_vn_get_acf_or_meta( $id, 'cs_year', '', '' ) ),
		'used_products'    => $used_products,
		'industries'       => $industries,
		'primary_industry' => $primary_industry,
	);
}

/**
 * In thẻ Dự án tiêu biểu dùng chung cho /du-an/, taxonomy và dự án liên quan.
 *
 * @param int $post_id ID bản ghi posbank_case_study.
 */
function posbank_vn_render_case_study_card( $post_id ) {
	$cs = posbank_vn_get_case_study_data( $post_id, 24 );
	if ( empty( $cs ) ) {
		return;
	}
	?>
	<article class="pbvn-news-card pbvn-case-card">
		<a class="pbvn-news-thumb" href="<?php echo esc_url( $cs['link'] ); ?>" aria-label="<?php echo esc_attr( $cs['title'] ); ?>">
			<img src="<?php echo esc_url( $cs['image'] ); ?>" alt="<?php echo esc_attr( $cs['title'] ); ?>" loading="lazy" decoding="async"/>
		</a>
		<div class="pbvn-news-body">
			<div class="pbvn-news-meta">
				<?php if ( ! empty( $cs['primary_industry'] ) ) : ?>
					<span class="pbvn-news-cat"><?php echo esc_html( $cs['primary_industry']->name ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $cs['year'] ) : ?>
					<span><?php echo esc_html( $cs['year'] ); ?></span>
				<?php endif; ?>
			</div>

			<h3><a href="<?php echo esc_url( $cs['link'] ); ?>"><?php echo esc_html( $cs['title'] ); ?></a></h3>

			<?php if ( '' !== $cs['client_name'] || '' !== $cs['location'] ) : ?>
				<ul class="pbvn-case-meta">
					<?php if ( '' !== $cs['client_name'] ) : ?>
						<li><strong>Khách hàng:</strong> <?php echo esc_html( $cs['client_name'] ); ?></li>
					<?php endif; ?>
					<?php if ( '' !== $cs['location'] ) : ?>
						<li><strong>Khu vực:</strong> <?php echo esc_html( $cs['location'] ); ?></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>

			<?php if ( '' !== $cs['excerpt'] ) : ?>
				<p><?php echo esc_html( $cs['excerpt'] ); ?></p>
			<?php endif; ?>

			<a class="pbvn-news-more" href="<?php echo esc_url( $cs['link'] ); ?>">Xem chi tiết dự án →</a>
		</div>
	</article>
	<?php
}

/**
 * Lấy danh sách dự án liên quan (ưu tiên cùng ngành hàng posbank_case_industry).
 *
 * @param int $post_id ID dự án hiện tại.
 * @param int $limit   Số lượng tối đa.
 * @return int[]
 */
function posbank_vn_get_related_case_studies( $post_id, $limit = 3 ) {
	$post_id = absint( $post_id );
	$limit   = max( 1, absint( $limit ) );
	$ids     = array();

	$terms = get_the_terms( $post_id, 'posbank_case_industry' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$term_ids = wp_list_pluck( $terms, 'term_id' );
		$same_ind = get_posts(
			array(
				'post_type'      => 'posbank_case_study',
				'post_status'    => 'publish',
				'posts_per_page' => $limit,
				'post__not_in'   => array( $post_id ),
				'fields'         => 'ids',
				'tax_query'      => array(
					array(
						'taxonomy' => 'posbank_case_industry',
						'field'    => 'term_id',
						'terms'    => $term_ids,
					),
				),
			)
		);
		$ids = array_map( 'intval', $same_ind );
	}

	if ( count( $ids ) < $limit ) {
		$exclude = array_merge( array( $post_id ), $ids );
		$more    = get_posts(
			array(
				'post_type'      => 'posbank_case_study',
				'post_status'    => 'publish',
				'posts_per_page' => $limit - count( $ids ),
				'post__not_in'   => $exclude,
				'fields'         => 'ids',
			)
		);
		$ids = array_merge( $ids, array_map( 'intval', $more ) );
	}

	return array_slice( array_values( array_unique( $ids ) ), 0, $limit );
}
