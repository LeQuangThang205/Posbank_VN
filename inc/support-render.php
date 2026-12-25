<?php
/**
 * POSBANK Việt Nam – Query & Render dùng chung cho Trung tâm tải về (SSR & AJAX 3 cấp)
 * và Trang Câu hỏi thường gặp (FAQ).
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tạo nhánh meta_query khớp chính xác ID trong ACF serialized array
 * (cả dạng string "45" và int i:45;) hoặc giá trị scalar, tránh khớp nhầm ID 14/40
 * hoặc chỉ số mảng i:1;.
 *
 * @param string $meta_key Tên meta key ACF (VD: dl_product_category, dl_products).
 * @param int    $id       ID cần khớp.
 * @return array
 */
function posbank_vn_build_acf_id_meta_clause( $meta_key, $id ) {
	$id = absint( $id );

	return array(
		'relation' => 'OR',
		array(
			'key'     => $meta_key,
			'value'   => (string) $id,
			'compare' => '=',
		),
		array(
			'key'     => $meta_key,
			'value'   => '"' . $id . '"',
			'compare' => 'LIKE',
		),
		array(
			'key'     => $meta_key,
			'value'   => '^a:[0-9]+:\{(i:[0-9]+;(s:[0-9]+:"[0-9]+";|i:[0-9]+;))*i:[0-9]+;i:' . $id . ';',
			'compare' => 'REGEXP',
		),
	);
}

/**
 * Lấy danh sách sản phẩm cho dropdown Cấp 3 ở Trung tâm tải về.
 *
 * @param string $cat_slug Slug danh mục posbank_product_cat (rỗng = tất cả).
 * @return array<int, array{id:int, title:string, model:string}>
 */
function posbank_vn_get_products_for_download_filter( $cat_slug = '' ) {
	$cat_slug = sanitize_title( (string) $cat_slug );

	$query_args = array(
		'post_type'      => 'posbank_product',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
		'fields'         => 'ids',
	);

	if ( '' !== $cat_slug ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'posbank_product_cat',
				'field'    => 'slug',
				'terms'    => $cat_slug,
			),
		);
	}

	$ids      = get_posts( $query_args );
	$products = array();

	foreach ( $ids as $pid ) {
		$pid        = (int) $pid;
		$products[] = array(
			'id'    => $pid,
			'title' => get_the_title( $pid ),
			'model' => (string) posbank_vn_get_acf_or_meta( $pid, 'pb_model_code', '_pbvn_model', '' ),
		);
	}

	return $products;
}

/**
 * JOIN postmeta cho tìm kiếm theo phiên bản (dl_version) trong Trung tâm tải về.
 *
 * @param string   $join  Mệnh đề JOIN.
 * @param WP_Query $query Đối tượng query.
 * @return string
 */
function posbank_vn_download_filter_join( $join, $query ) {
	global $wpdb;
	if ( ! $query->get( 'pbvn_download_filter' ) ) {
		return $join;
	}

	$kw = trim( (string) $query->get( 'pbvn_dl_kw' ) );
	if ( '' !== $kw ) {
		$join .= " LEFT JOIN {$wpdb->postmeta} AS pbvn_dl_ver ON ({$wpdb->posts}.ID = pbvn_dl_ver.post_id AND pbvn_dl_ver.meta_key = 'dl_version') ";
	}

	return $join;
}

/**
 * WHERE tìm kiếm theo tiêu đề tài liệu hoặc phiên bản (dl_version).
 *
 * @param string   $where Mệnh đề WHERE.
 * @param WP_Query $query Đối tượng query.
 * @return string
 */
function posbank_vn_download_filter_where( $where, $query ) {
	global $wpdb;
	if ( ! $query->get( 'pbvn_download_filter' ) ) {
		return $where;
	}

	$kw = trim( (string) $query->get( 'pbvn_dl_kw' ) );
	if ( '' !== $kw ) {
		$like   = '%' . $wpdb->esc_like( $kw ) . '%';
		$where .= $wpdb->prepare(
			" AND ({$wpdb->posts}.post_title LIKE %s OR pbvn_dl_ver.meta_value LIKE %s) ",
			$like,
			$like
		);
	}

	return $where;
}

/**
 * DISTINCT khi JOIN postmeta theo từ khóa để tránh trùng bản ghi tài liệu.
 *
 * @param string   $distinct Mệnh đề DISTINCT.
 * @param WP_Query $query    Đối tượng query.
 * @return string
 */
function posbank_vn_download_filter_distinct( $distinct, $query ) {
	if ( ! $query->get( 'pbvn_download_filter' ) ) {
		return $distinct;
	}
	if ( '' !== trim( (string) $query->get( 'pbvn_dl_kw' ) ) ) {
		return 'DISTINCT';
	}
	return $distinct;
}

/**
 * Truy vấn tài liệu posbank_download theo bộ lọc 3 cấp + từ khóa + phân trang.
 *
 * @param array $args {
 *     @type string $type       Slug posbank_download_type.
 *     @type string $cat        Slug posbank_product_cat.
 *     @type int    $product_id ID posbank_product.
 *     @type string $kw         Từ khóa tên tài liệu / phiên bản.
 *     @type int    $paged      Trang hiện tại.
 *     @type int    $per_page   Số bản ghi mỗi trang.
 * }
 * @return WP_Query
 */
function posbank_vn_query_filtered_downloads( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'type'       => '',
			'cat'        => '',
			'product_id' => 0,
			'kw'         => '',
			'paged'      => 1,
			'per_page'   => 10,
		)
	);

	$type       = sanitize_title( (string) $args['type'] );
	$cat        = sanitize_title( (string) $args['cat'] );
	$product_id = absint( $args['product_id'] );
	$kw         = sanitize_text_field( (string) $args['kw'] );
	$paged      = max( 1, absint( $args['paged'] ) );
	$per_page   = max( 1, min( 50, absint( $args['per_page'] ) ) );

	$query_args = array(
		'post_type'            => 'posbank_download',
		'post_status'          => 'publish',
		'posts_per_page'       => $per_page,
		'paged'                => $paged,
		'orderby'              => 'date',
		'order'                => 'DESC',
		'ignore_sticky_posts'  => true,
		'pbvn_download_filter' => true,
		'pbvn_dl_kw'           => $kw,
	);

	if ( '' !== $type ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'posbank_download_type',
				'field'    => 'slug',
				'terms'    => $type,
			),
		);
	}

	$meta_query = array();

	if ( '' !== $cat ) {
		$term = get_term_by( 'slug', $cat, 'posbank_product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$meta_query[] = posbank_vn_build_acf_id_meta_clause( 'dl_product_category', (int) $term->term_id );
		} else {
			$query_args['post__in'] = array( 0 );
		}
	}

	if ( $product_id > 0 ) {
		$meta_query[] = posbank_vn_build_acf_id_meta_clause( 'dl_products', $product_id );
	}

	if ( ! empty( $meta_query ) ) {
		if ( count( $meta_query ) > 1 ) {
			$meta_query['relation'] = 'AND';
		}
		$query_args['meta_query'] = $meta_query;
	}

	add_filter( 'posts_join', 'posbank_vn_download_filter_join', 10, 2 );
	add_filter( 'posts_where', 'posbank_vn_download_filter_where', 10, 2 );
	add_filter( 'posts_distinct', 'posbank_vn_download_filter_distinct', 10, 2 );

	$query = new WP_Query( $query_args );

	remove_filter( 'posts_join', 'posbank_vn_download_filter_join', 10 );
	remove_filter( 'posts_where', 'posbank_vn_download_filter_where', 10 );
	remove_filter( 'posts_distinct', 'posbank_vn_download_filter_distinct', 10 );

	return $query;
}

/**
 * Render HTML bảng tài liệu tải về 5 cột + phân trang AJAX (dùng chung cho SSR & AJAX).
 *
 * @param array $args Tham số lọc (type, cat, product_id, kw, paged, per_page).
 * @return array{html:string, total:int, max_pages:int, paged:int}
 */
function posbank_vn_render_downloads_table( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'type'       => '',
			'cat'        => '',
			'product_id' => 0,
			'kw'         => '',
			'paged'      => 1,
			'per_page'   => 10,
		)
	);

	$per_page   = max( 1, min( 50, absint( $args['per_page'] ) ) );
	$current    = max( 1, absint( $args['paged'] ) );
	$type       = sanitize_title( (string) $args['type'] );
	$cat        = sanitize_title( (string) $args['cat'] );
	$product_id = absint( $args['product_id'] );
	$kw         = sanitize_text_field( (string) $args['kw'] );
	$has_filter = ( '' !== $type || '' !== $cat || $product_id > 0 || '' !== $kw );

	$query     = posbank_vn_query_filtered_downloads( $args );
	$total     = (int) $query->found_posts;
	$max_pages = (int) $query->max_num_pages;
	$tech_url  = posbank_vn_tech_support_url();
	$page_url  = home_url( '/trung-tam-tai-ve/' );

	ob_start();
	if ( $query->have_posts() ) :
		?>
		<div class="pbvn-specs-scroll">
			<table class="pbvn-downloads-table pbvn-dl-center-table">
				<thead>
					<tr>
						<th class="col-stt">STT</th>
						<th class="col-title">Tên tài liệu &amp; Phiên bản</th>
						<th class="col-type">Loại tài liệu</th>
						<th class="col-date">Ngày cập nhật</th>
						<th class="col-action">Tải xuống</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$idx = 0;
					while ( $query->have_posts() ) :
						$query->the_post();
						$dl_id      = get_the_ID();
						$stt        = ( ( $current - 1 ) * $per_page ) + $idx + 1;
						$version    = trim( (string) posbank_vn_get_acf_or_meta( $dl_id, 'dl_version', '', '' ) );
						$date_raw   = (string) posbank_vn_get_acf_or_meta( $dl_id, 'dl_release_date', '', '' );
						$date_label = posbank_vn_format_acf_date( $date_raw, $dl_id );
						$dl_url     = posbank_vn_get_download_url( $dl_id );
						$type_terms = get_the_terms( $dl_id, 'posbank_download_type' );
						$type_names = array();
						if ( $type_terms && ! is_wp_error( $type_terms ) ) {
							foreach ( $type_terms as $term ) {
								$type_names[] = $term->name;
							}
						}
						$type_label = ! empty( $type_names ) ? implode( ', ', $type_names ) : 'Tài liệu';
						$idx++;
						?>
						<tr>
							<td class="col-stt"><?php echo (int) $stt; ?></td>
							<td class="col-title">
								<strong class="pbvn-dl-title"><?php echo esc_html( get_the_title( $dl_id ) ); ?></strong>
								<?php if ( '' !== $version ) : ?>
									<span class="pbvn-dl-ver"><?php echo esc_html( $version ); ?></span>
								<?php endif; ?>
							</td>
							<td class="col-type">
								<span class="pbvn-news-cat"><?php echo esc_html( $type_label ); ?></span>
							</td>
							<td class="col-date"><?php echo '' !== $date_label ? esc_html( $date_label ) : '—'; ?></td>
							<td class="col-action">
								<?php if ( '' !== $dl_url ) : ?>
									<a class="pbvn-btn pbvn-btn-primary pbvn-btn-sm" href="<?php echo esc_url( $dl_url ); ?>" target="_blank" rel="noopener noreferrer">Tải về</a>
								<?php else : ?>
									<a class="pbvn-btn pbvn-btn-outline pbvn-btn-sm" href="<?php echo esc_url( $tech_url ); ?>">Liên hệ kỹ thuật</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				</tbody>
			</table>
		</div>

		<?php if ( $max_pages > 1 ) : ?>
			<nav class="pbvn-pagination pbvn-dl-pagination" aria-label="Phân trang tài liệu">
				<?php
				$base_args = array_filter(
					array(
						'type'       => $type,
						'cat'        => $cat,
						'product_id' => $product_id > 0 ? (string) $product_id : '',
						'kw'         => $kw,
					),
					'strlen'
				);

				if ( $current > 1 ) {
					$prev_url = add_query_arg( array_merge( $base_args, array( 'paged' => $current - 1 ) ), $page_url );
					echo '<a class="page-numbers" href="' . esc_url( $prev_url ) . '" data-paged="' . (int) ( $current - 1 ) . '">‹ Trước</a>';
				}
				for ( $i = 1; $i <= $max_pages; $i++ ) {
					if ( $i === $current ) {
						echo '<span class="page-numbers current">' . (int) $i . '</span>';
					} else {
						$link_url = add_query_arg( array_merge( $base_args, array( 'paged' => $i ) ), $page_url );
						echo '<a class="page-numbers" href="' . esc_url( $link_url ) . '" data-paged="' . (int) $i . '">' . (int) $i . '</a>';
					}
				}
				if ( $current < $max_pages ) {
					$next_url = add_query_arg( array_merge( $base_args, array( 'paged' => $current + 1 ) ), $page_url );
					echo '<a class="page-numbers" href="' . esc_url( $next_url ) . '" data-paged="' . (int) ( $current + 1 ) . '">Sau ›</a>';
				}
				?>
			</nav>
		<?php endif; ?>
	<?php else : ?>
		<div class="pbvn-empty-state">
			<p>
				<?php if ( $has_filter ) : ?>
					Không tìm thấy tài liệu phù hợp với bộ lọc hiện tại. Quý khách có thể thử điều chỉnh điều kiện lọc hoặc <a href="<?php echo esc_url( $tech_url ); ?>">liên hệ kỹ thuật Multimex</a> để được gửi đúng tài liệu hoặc trình điều khiển.
				<?php else : ?>
					Hiện chưa có tài liệu nào được xuất bản trong Trung tâm tải về. Quý khách vui lòng <a href="<?php echo esc_url( $tech_url ); ?>">liên hệ đội ngũ kỹ thuật Multimex</a> để nhận tài liệu thông số và trình điều khiển theo dòng máy.
				<?php endif; ?>
			</p>
			<?php if ( $has_filter ) : ?>
				<a href="<?php echo esc_url( $page_url ); ?>" class="pbvn-btn pbvn-btn-outline pbvn-btn-sm" data-pbvn-dl-reset>Xóa bộ lọc</a>
			<?php endif; ?>
		</div>
		<?php
	endif;

	return array(
		'html'      => ob_get_clean(),
		'total'     => $total,
		'max_pages' => $max_pages,
		'paged'     => $current,
	);
}

/**
 * JOIN postmeta sắp xếp FAQ theo faq_order (ASC, mặc định 100 khi trống).
 *
 * @param string   $join  Mệnh đề JOIN.
 * @param WP_Query $query Đối tượng query.
 * @return string
 */
function posbank_vn_faq_order_join( $join, $query ) {
	global $wpdb;
	if ( ! $query->get( 'pbvn_faq_sort' ) ) {
		return $join;
	}
	$join .= " LEFT JOIN {$wpdb->postmeta} AS pbvn_faq_ord ON ({$wpdb->posts}.ID = pbvn_faq_ord.post_id AND pbvn_faq_ord.meta_key = 'faq_order') ";
	return $join;
}

/**
 * ORDER BY ưu tiên faq_order (ASC, mặc định 100), sau đó ngày đăng mới nhất.
 *
 * @param string   $orderby Mệnh đề ORDER BY.
 * @param WP_Query $query   Đối tượng query.
 * @return string
 */
function posbank_vn_faq_order_orderby( $orderby, $query ) {
	global $wpdb;
	if ( ! $query->get( 'pbvn_faq_sort' ) ) {
		return $orderby;
	}
	return " CAST(COALESCE(NULLIF(pbvn_faq_ord.meta_value, ''), '100') AS UNSIGNED) ASC, {$wpdb->posts}.post_date DESC ";
}

/**
 * Truy vấn danh sách FAQ sắp xếp theo faq_order ASC (mặc định 100).
 *
 * @param array $args {
 *     @type bool $top10_only Chỉ lấy câu hỏi đánh dấu faq_is_top10 = 1.
 *     @type int  $limit      Số lượng tối đa.
 * }
 * @return WP_Query
 */
function posbank_vn_query_faqs( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'top10_only' => false,
			'limit'      => 100,
		)
	);

	$query_args = array(
		'post_type'           => 'posbank_faq',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, min( 200, absint( $args['limit'] ) ) ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'pbvn_faq_sort'       => true,
	);

	if ( ! empty( $args['top10_only'] ) ) {
		$query_args['meta_query'] = array(
			array(
				'key'     => 'faq_is_top10',
				'value'   => '1',
				'compare' => '=',
			),
		);
	}

	add_filter( 'posts_join', 'posbank_vn_faq_order_join', 10, 2 );
	add_filter( 'posts_orderby', 'posbank_vn_faq_order_orderby', 10, 2 );

	$query = new WP_Query( $query_args );

	remove_filter( 'posts_join', 'posbank_vn_faq_order_join', 10 );
	remove_filter( 'posts_orderby', 'posbank_vn_faq_order_orderby', 10 );

	return $query;
}

/**
 * Render một mục FAQ Accordion chuẩn khả năng tiếp cận (ARIA).
 *
 * @param int      $post_id   ID bản ghi posbank_faq.
 * @param string   $id_prefix Tiền tố HTML id (top / all) để không trùng ID.
 * @param bool     $is_open   Mở sẵn hay không.
 * @param string[] $cat_slugs Danh sách slug chủ đề FAQ.
 * @param string[] $cat_names Danh sách tên chủ đề FAQ.
 */
function posbank_vn_render_faq_accordion_item( $post_id, $id_prefix = 'faq', $is_open = false, $cat_slugs = array(), $cat_names = array() ) {
	$post_id   = (int) $post_id;
	$panel_id  = sanitize_html_class( $id_prefix ) . '-panel-' . $post_id;
	$btn_id    = sanitize_html_class( $id_prefix ) . '-btn-' . $post_id;
	$cats_attr = ! empty( $cat_slugs ) ? implode( ' ', array_map( 'sanitize_title', $cat_slugs ) ) : '';
	$title     = get_the_title( $post_id );
	$content   = apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) );
	$search_tx = wp_strip_all_tags( $title . ' ' . $content . ' ' . implode( ' ', $cat_names ) );
	?>
	<div class="pbvn-acc-item<?php echo $is_open ? ' is-open' : ''; ?>"
		data-faq-item
		data-faq-cats="<?php echo esc_attr( $cats_attr ); ?>"
		data-faq-search-text="<?php echo esc_attr( $search_tx ); ?>">
		<button type="button"
			id="<?php echo esc_attr( $btn_id ); ?>"
			class="pbvn-acc-trigger"
			aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
			aria-controls="<?php echo esc_attr( $panel_id ); ?>">
			<span class="pbvn-acc-title">
				<?php echo esc_html( $title ); ?>
				<?php if ( ! empty( $cat_names ) ) : ?>
					<span class="pbvn-acc-cat-list">
						<?php foreach ( $cat_names as $c_name ) : ?>
							<span class="pbvn-acc-cat-tag"><?php echo esc_html( $c_name ); ?></span>
						<?php endforeach; ?>
					</span>
				<?php endif; ?>
			</span>
			<span class="pbvn-acc-icon" aria-hidden="true"></span>
		</button>
		<div id="<?php echo esc_attr( $panel_id ); ?>"
			class="pbvn-acc-panel"
			role="region"
			aria-labelledby="<?php echo esc_attr( $btn_id ); ?>"
			<?php echo $is_open ? '' : 'hidden'; ?>>
			<div class="pbvn-acc-body">
				<?php echo wp_kses_post( $content ); ?>
			</div>
		</div>
	</div>
	<?php
}
