<?php
/**
 * POSBANK Việt Nam – Query lọc sản phẩm, render lưới dùng chung (SSR & AJAX),
 * lấy tài liệu liên quan & sản phẩm gợi ý cho trang chi tiết.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * JOIN postmeta cho sắp xếp theo pb_sort_order và tìm theo mã model.
 *
 * @param string   $join  Mệnh đề JOIN hiện tại.
 * @param WP_Query $query Đối tượng query.
 * @return string
 */
function posbank_vn_product_filter_join( $join, $query ) {
	global $wpdb;
	if ( ! $query->get( 'pbvn_product_filter' ) ) {
		return $join;
	}

	$join .= " LEFT JOIN {$wpdb->postmeta} AS pbvn_sort ON ({$wpdb->posts}.ID = pbvn_sort.post_id AND pbvn_sort.meta_key = 'pb_sort_order') ";

	$kw = trim( (string) $query->get( 'pbvn_kw' ) );
	if ( '' !== $kw ) {
		$join .= " LEFT JOIN {$wpdb->postmeta} AS pbvn_model ON ({$wpdb->posts}.ID = pbvn_model.post_id AND pbvn_model.meta_key IN ('pb_model_code', '_pbvn_model')) ";
	}

	return $join;
}

/**
 * WHERE tìm kiếm theo tên sản phẩm, mô tả ngắn/nội dung và mã model.
 *
 * @param string   $where Mệnh đề WHERE hiện tại.
 * @param WP_Query $query Đối tượng query.
 * @return string
 */
function posbank_vn_product_filter_where( $where, $query ) {
	global $wpdb;
	if ( ! $query->get( 'pbvn_product_filter' ) ) {
		return $where;
	}

	$kw = trim( (string) $query->get( 'pbvn_kw' ) );
	if ( '' !== $kw ) {
		$like   = '%' . $wpdb->esc_like( $kw ) . '%';
		$where .= $wpdb->prepare(
			" AND ({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_excerpt LIKE %s OR {$wpdb->posts}.post_content LIKE %s OR pbvn_model.meta_value LIKE %s) ",
			$like,
			$like,
			$like,
			$like
		);
	}

	return $where;
}

/**
 * ORDER BY ưu tiên pb_sort_order (mặc định 100 khi chưa nhập), sau đó tiêu đề & ngày đăng.
 *
 * @param string   $orderby Mệnh đề ORDER BY hiện tại.
 * @param WP_Query $query   Đối tượng query.
 * @return string
 */
function posbank_vn_product_filter_orderby( $orderby, $query ) {
	global $wpdb;
	if ( ! $query->get( 'pbvn_product_filter' ) ) {
		return $orderby;
	}

	return " CAST(COALESCE(NULLIF(pbvn_sort.meta_value, ''), '100') AS UNSIGNED) ASC, {$wpdb->posts}.post_title ASC, {$wpdb->posts}.post_date DESC ";
}

/**
 * DISTINCT khi JOIN postmeta theo từ khoá để tránh trùng sản phẩm.
 *
 * @param string   $distinct Mệnh đề DISTINCT.
 * @param WP_Query $query    Đối tượng query.
 * @return string
 */
function posbank_vn_product_filter_distinct( $distinct, $query ) {
	if ( ! $query->get( 'pbvn_product_filter' ) ) {
		return $distinct;
	}
	if ( '' !== trim( (string) $query->get( 'pbvn_kw' ) ) ) {
		return 'DISTINCT';
	}
	return $distinct;
}

/**
 * Truy vấn sản phẩm đã lọc theo 4 tiêu chí + phân trang.
 *
 * @param array $args {
 *     @type string $cat      Slug posbank_product_cat.
 *     @type string $series   Slug posbank_product_series.
 *     @type string $os       Slug posbank_product_os.
 *     @type string $kw       Từ khoá tên sản phẩm / mã model.
 *     @type int    $paged    Trang hiện tại.
 *     @type int    $per_page Số sản phẩm mỗi trang.
 * }
 * @return WP_Query
 */
function posbank_vn_query_filtered_products( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'cat'      => '',
			'series'   => '',
			'os'       => '',
			'kw'       => '',
			'paged'    => 1,
			'per_page' => 24,
		)
	);

	$cat      = sanitize_title( (string) $args['cat'] );
	$series   = sanitize_title( (string) $args['series'] );
	$os       = sanitize_title( (string) $args['os'] );
	$kw       = sanitize_text_field( (string) $args['kw'] );
	$paged    = max( 1, absint( $args['paged'] ) );
	$per_page = max( 1, min( 200, absint( $args['per_page'] ) ) );

	$tax_query = array();
	if ( '' !== $cat ) {
		$tax_query[] = array(
			'taxonomy' => 'posbank_product_cat',
			'field'    => 'slug',
			'terms'    => $cat,
		);
	}
	if ( '' !== $series ) {
		$tax_query[] = array(
			'taxonomy' => 'posbank_product_series',
			'field'    => 'slug',
			'terms'    => $series,
		);
	}
	if ( '' !== $os ) {
		$tax_query[] = array(
			'taxonomy' => 'posbank_product_os',
			'field'    => 'slug',
			'terms'    => $os,
		);
	}

	$query_args = array(
		'post_type'           => 'posbank_product',
		'post_status'         => 'publish',
		'posts_per_page'      => $per_page,
		'paged'               => $paged,
		'ignore_sticky_posts' => true,
		'pbvn_product_filter' => true,
		'pbvn_kw'             => $kw,
	);

	if ( ! empty( $tax_query ) ) {
		if ( count( $tax_query ) > 1 ) {
			$tax_query['relation'] = 'AND';
		}
		$query_args['tax_query'] = $tax_query;
	}

	add_filter( 'posts_join', 'posbank_vn_product_filter_join', 10, 2 );
	add_filter( 'posts_where', 'posbank_vn_product_filter_where', 10, 2 );
	add_filter( 'posts_orderby', 'posbank_vn_product_filter_orderby', 10, 2 );
	add_filter( 'posts_distinct', 'posbank_vn_product_filter_distinct', 10, 2 );

	$query = new WP_Query( $query_args );

	remove_filter( 'posts_join', 'posbank_vn_product_filter_join', 10 );
	remove_filter( 'posts_where', 'posbank_vn_product_filter_where', 10 );
	remove_filter( 'posts_orderby', 'posbank_vn_product_filter_orderby', 10 );
	remove_filter( 'posts_distinct', 'posbank_vn_product_filter_distinct', 10 );

	return $query;
}

/**
 * Render HTML lưới sản phẩm gom theo dòng máy chuẩn posbank.com (dùng chung SSR & AJAX).
 *
 * Ví dụ mục Máy POS hiển thị đúng 7 thẻ dòng máy (FORGED, MAZIC PRIME, MAZIC,
 * APEXA CORE, APEXA, EDGE, ACT), mỗi thẻ có ảnh thật riêng và danh sách nút
 * "Xem chi tiết →" cho từng phiên bản kích thước bên trong.
 *
 * @param array $args Tham số lọc (cat, series, os, kw, paged, per_page).
 * @return array { html, found_posts, group_count, count_label, max_num_pages, paged }
 */
function posbank_vn_render_product_grid( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'cat'      => '',
			'series'   => '',
			'os'       => '',
			'kw'       => '',
			'paged'    => 1,
			'per_page' => 36,
		)
	);

	// Lấy đủ toàn bộ phiên bản khớp bộ lọc (tối đa 120) rồi gom theo dòng máy.
	$query_args             = $args;
	$query_args['paged']    = 1;
	$query_args['per_page'] = 120;

	$query       = posbank_vn_query_filtered_products( $query_args );
	$found_posts = (int) $query->found_posts;
	$has_filter  = ( '' !== $args['cat'] || '' !== $args['series'] || '' !== $args['os'] || '' !== $args['kw'] );
	$all_cats    = function_exists( 'posbank_vn_product_categories' ) ? posbank_vn_product_categories() : array();

	$groups = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$pid   = (int) get_the_ID();
			$p     = posbank_vn_get_product_data( $pid );
			$terms = get_the_terms( $pid, 'posbank_product_cat' );
			$cat_s = ( $terms && ! is_wp_error( $terms ) ) ? (string) $terms[0]->slug : 'other';
			$cat_n = ( $terms && ! is_wp_error( $terms ) ) ? (string) $terms[0]->name : '';

			$card_group     = trim( (string) get_post_meta( $pid, '_pbvn_card_group', true ) );
			$card_subtitle  = trim( (string) get_post_meta( $pid, '_pbvn_card_subtitle', true ) );
			$series_heading = trim( (string) get_post_meta( $pid, '_pbvn_series_heading', true ) );

			// Sản phẩm Admin tự tạo mới chưa có _pbvn_card_group sẽ hiển thị thành thẻ riêng.
			$g_key = ( '' !== $card_group ) ? ( $cat_s . '|' . strtolower( $card_group ) ) : ( 'post_' . $pid );

			$badges = get_the_terms( $pid, 'posbank_product_badge' );
			$b_arr  = array();
			if ( $badges && ! is_wp_error( $badges ) ) {
				foreach ( $badges as $b ) {
					$b_arr[ $b->slug ] = posbank_vn_translate_badge_label( $b->name );
				}
			}

			if ( ! isset( $groups[ $g_key ] ) ) {
				$groups[ $g_key ] = array(
					'cat_slug'       => $cat_s,
					'cat_name'       => $cat_n ? $cat_n : ( isset( $all_cats[ $cat_s ]['name'] ) ? $all_cats[ $cat_s ]['name'] : '' ),
					'series_heading' => $series_heading,
					'title'          => '' !== $card_group ? $card_group : $p['title'],
					'subtitle'       => '' !== $card_subtitle ? $card_subtitle : $cat_n,
					'image'          => ! empty( $p['image'] ) ? $p['image'] : posbank_vn_fallback_image(),
					'primary_link'   => $p['link'],
					'badges'         => $b_arr,
					'variants'       => array(),
				);
			} else {
				foreach ( $b_arr as $bslug => $bname ) {
					$groups[ $g_key ]['badges'][ $bslug ] = $bname;
				}
			}

			$groups[ $g_key ]['variants'][] = array(
				'id'    => $pid,
				'title' => ! empty( $p['model'] ) ? $p['model'] : $p['title'],
				'link'  => $p['link'],
			);
		}
		wp_reset_postdata();
	}

	$group_list  = array_values( $groups );
	$group_count = count( $group_list );
	$per_page    = max( 1, absint( $args['per_page'] ) );
	$max_pages   = max( 1, (int) ceil( $group_count / $per_page ) );
	$current     = min( $max_pages, max( 1, absint( $args['paged'] ) ) );
	$offset      = ( $current - 1 ) * $per_page;
	$page_groups = array_slice( $group_list, $offset, $per_page );

	if ( $group_count === $found_posts ) {
		$count_label = 'Hiển thị ' . $group_count . ' sản phẩm';
	} else {
		$count_label = 'Hiển thị ' . $group_count . ' dòng máy (' . $found_posts . ' phiên bản)';
	}

	// Khi đang xem 1 danh mục cụ thể, gom các thẻ theo tiêu đề nhóm series (VD: FORGED, MAZIC, APEXA CORE · APEXA, EDGE · ACT).
	$use_sections = ( '' !== $args['cat'] && '' === $args['series'] && '' === $args['kw'] );
	$sections     = array();
	if ( $use_sections ) {
		foreach ( $page_groups as $g ) {
			$sec_title = '' !== $g['series_heading'] ? $g['series_heading'] : $g['title'];
			if ( ! isset( $sections[ $sec_title ] ) ) {
				$sections[ $sec_title ] = array();
			}
			$sections[ $sec_title ][] = $g;
		}
	} else {
		$sections[''] = $page_groups;
	}

	ob_start();
	if ( ! empty( $page_groups ) ) :
		foreach ( $sections as $sec_title => $sec_items ) :
			?>
			<div class="pbvn-group-section">
				<?php if ( '' !== $sec_title ) : ?>
					<h3 class="pbvn-group-heading"><?php echo esc_html( $sec_title ); ?></h3>
				<?php endif; ?>
				<div class="pbvn-group-grid">
					<?php foreach ( $sec_items as $g ) : ?>
						<article class="pbvn-group-card">
							<div class="pbvn-group-card__info">
								<?php if ( ! empty( $g['badges'] ) ) : ?>
									<div class="pbvn-group-card__badges">
										<?php foreach ( $g['badges'] as $b_slug => $b_name ) : ?>
											<span class="pbvn-badge <?php echo esc_attr( 'is-' . sanitize_html_class( strtolower( $b_slug ) ) ); ?>"><?php echo esc_html( $b_name ); ?></span>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
								<?php if ( '' !== $g['subtitle'] ) : ?>
									<div class="pbvn-group-card__sub"><?php echo esc_html( $g['subtitle'] ); ?></div>
								<?php endif; ?>
								<h4 class="pbvn-group-card__title">
									<a href="<?php echo esc_url( $g['primary_link'] ); ?>"><?php echo esc_html( $g['title'] ); ?></a>
								</h4>
								<div class="pbvn-group-card__rule" aria-hidden="true"></div>
								<ul class="pbvn-group-variants">
									<?php foreach ( $g['variants'] as $v ) : ?>
										<li>
											<a class="pbvn-variant-name" href="<?php echo esc_url( $v['link'] ); ?>"><?php echo esc_html( $v['title'] ); ?></a>
											<a class="pbvn-variant-btn" href="<?php echo esc_url( $v['link'] ); ?>">Xem chi tiết →</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
							<a class="pbvn-group-card__media" href="<?php echo esc_url( $g['primary_link'] ); ?>" aria-label="<?php echo esc_attr( $g['title'] ); ?>">
								<img src="<?php echo esc_url( $g['image'] ); ?>" alt="<?php echo esc_attr( $g['title'] ); ?>" loading="lazy" decoding="async"/>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
			<?php
		endforeach;

		if ( $max_pages > 1 ) :
			?>
			<nav class="pbvn-pagination pbvn-ajax-pagination" aria-label="Phân trang sản phẩm">
				<?php
				$base_args = array_filter(
					array(
						'cat'    => $args['cat'],
						'series' => $args['series'],
						'os'     => $args['os'],
						'kw'     => $args['kw'],
					),
					'strlen'
				);
				$base_url  = home_url( '/san-pham/' );

				if ( $current > 1 ) {
					$prev_url = add_query_arg( array_merge( $base_args, array( 'paged' => $current - 1 ) ), $base_url );
					echo '<a class="page-numbers" href="' . esc_url( $prev_url ) . '" data-paged="' . (int) ( $current - 1 ) . '">‹ Trước</a>';
				}
				for ( $i = 1; $i <= $max_pages; $i++ ) {
					if ( $i === $current ) {
						echo '<span class="page-numbers current">' . (int) $i . '</span>';
					} else {
						$page_url = add_query_arg( array_merge( $base_args, array( 'paged' => $i ) ), $base_url );
						echo '<a class="page-numbers" href="' . esc_url( $page_url ) . '" data-paged="' . (int) $i . '">' . (int) $i . '</a>';
					}
				}
				if ( $current < $max_pages ) {
					$next_url = add_query_arg( array_merge( $base_args, array( 'paged' => $current + 1 ) ), $base_url );
					echo '<a class="page-numbers" href="' . esc_url( $next_url ) . '" data-paged="' . (int) ( $current + 1 ) . '">Sau ›</a>';
				}
				?>
			</nav>
			<?php
		endif;
	else :
		?>
		<div class="pbvn-empty-state">
			<p>
				<?php if ( $has_filter ) : ?>
					Không tìm thấy sản phẩm phù hợp với bộ lọc hiện tại.
				<?php else : ?>
					Hiện chưa có sản phẩm chi tiết nào được xuất bản trong hệ thống quản trị. Quý khách có thể <a href="<?php echo esc_url( posbank_vn_quote_url() ); ?>">liên hệ Multimex</a> để được tư vấn trực tiếp.
				<?php endif; ?>
			</p>
			<?php if ( $has_filter ) : ?>
				<a href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>" class="pbvn-btn pbvn-btn-outline pbvn-btn-sm pbvn-filter-reset-inline" data-pbvn-reset-filters>Xóa bộ lọc</a>
			<?php endif; ?>
		</div>
		<?php
	endif;

	return array(
		'html'          => ob_get_clean(),
		'found_posts'   => $found_posts,
		'group_count'   => $group_count,
		'count_label'   => $count_label,
		'max_num_pages' => $max_pages,
		'paged'         => $current,
	);
}

/**
 * Lấy danh sách tài liệu liên quan của 1 sản phẩm (gộp & loại trùng từ 2 nguồn):
 * 1) Field ACF pb_related_downloads trên sản phẩm.
 * 2) Các bản ghi posbank_download có dl_products chứa ID sản phẩm.
 *
 * @param int $post_id ID sản phẩm.
 * @return array
 */
function posbank_vn_get_product_downloads( $post_id ) {
	$post_id = (int) $post_id;
	$ids     = array();

	$from_product = posbank_vn_get_acf_or_meta( $post_id, 'pb_related_downloads', '', array() );
	if ( is_array( $from_product ) ) {
		foreach ( $from_product as $dl_id ) {
			$ids[] = (int) $dl_id;
		}
	}

	$reverse_query = new WP_Query(
		array(
			'post_type'      => 'posbank_download',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array(
				array(
					'key'     => 'dl_products',
					'value'   => '"' . $post_id . '"',
					'compare' => 'LIKE',
				),
			),
		)
	);
	if ( ! empty( $reverse_query->posts ) ) {
		foreach ( $reverse_query->posts as $dl_id ) {
			$ids[] = (int) $dl_id;
		}
	}

	$ids = array_values( array_unique( array_filter( $ids ) ) );
	if ( empty( $ids ) ) {
		return array();
	}

	$downloads = array();
	foreach ( $ids as $dl_id ) {
		$dl_post = get_post( $dl_id );
		if ( ! $dl_post || 'posbank_download' !== $dl_post->post_type || 'publish' !== $dl_post->post_status ) {
			continue;
		}

		$type_terms = get_the_terms( $dl_id, 'posbank_download_type' );
		$type_names = array();
		if ( $type_terms && ! is_wp_error( $type_terms ) ) {
			foreach ( $type_terms as $term ) {
				$type_names[] = $term->name;
			}
		}

		$dl_url   = function_exists( 'posbank_vn_get_download_url' ) ? posbank_vn_get_download_url( $dl_id ) : '';
		$raw_date = (string) posbank_vn_get_acf_or_meta( $dl_id, 'dl_release_date', '', '' );
		$rel_date = function_exists( 'posbank_vn_format_acf_date' ) ? posbank_vn_format_acf_date( $raw_date, $dl_id ) : $raw_date;

		$downloads[] = array(
			'id'           => $dl_id,
			'title'        => get_the_title( $dl_id ),
			'types'        => ! empty( $type_names ) ? implode( ', ', $type_names ) : 'Tài liệu',
			'version'      => (string) posbank_vn_get_acf_or_meta( $dl_id, 'dl_version', '', '' ),
			'release_date' => $rel_date,
			'url'          => $dl_url,
		);
	}

	return $downloads;
}

/**
 * Lấy danh sách sản phẩm liên quan (ưu tiên pb_related_products, fallback cùng posbank_product_cat).
 *
 * @param int $post_id ID sản phẩm hiện tại.
 * @param int $limit   Số lượng tối đa.
 * @return int[]
 */
function posbank_vn_get_related_products( $post_id, $limit = 4 ) {
	$post_id = (int) $post_id;
	$limit   = max( 1, (int) $limit );
	$ids     = array();

	$selected = posbank_vn_get_acf_or_meta( $post_id, 'pb_related_products', '', array() );
	if ( is_array( $selected ) ) {
		foreach ( $selected as $rel_id ) {
			$rel_id = (int) $rel_id;
			if ( $rel_id && $rel_id !== $post_id && 'publish' === get_post_status( $rel_id ) && 'posbank_product' === get_post_type( $rel_id ) ) {
				$ids[] = $rel_id;
			}
			if ( count( $ids ) >= $limit ) {
				return $ids;
			}
		}
	}

	if ( ! empty( $ids ) ) {
		return $ids;
	}

	$terms = get_the_terms( $post_id, 'posbank_product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$q = posbank_vn_query_products( $terms[0]->slug, $limit, $post_id );
		while ( $q->have_posts() ) {
			$q->the_post();
			$ids[] = get_the_ID();
		}
		wp_reset_postdata();
	}

	return array_slice( array_values( array_unique( $ids ) ), 0, $limit );
}

/**
 * Lấy danh sách các model anh em cùng danh mục chính để render thanh Sibling Model Bar.
 *
 * @param int $post_id ID sản phẩm hiện tại.
 * @param int $limit   Số lượng tối đa.
 * @return array<int, array{id:int, title:string, model:string, link:string, is_current:bool}>
 */
function posbank_vn_get_sibling_products( $post_id, $limit = 16 ) {
	$post_id = absint( $post_id );
	$terms   = get_the_terms( $post_id, 'posbank_product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array();
	}

	$query = posbank_vn_query_filtered_products(
		array(
			'cat'      => $terms[0]->slug,
			'paged'    => 1,
			'per_page' => max( 2, min( 24, absint( $limit ) ) ),
		)
	);

	$items = array();
	while ( $query->have_posts() ) {
		$query->the_post();
		$sid     = (int) get_the_ID();
		$model   = (string) posbank_vn_get_acf_or_meta( $sid, 'pb_model_code', '_pbvn_model', '' );
		$items[] = array(
			'id'         => $sid,
			'title'      => get_the_title( $sid ),
			'model'      => $model ? $model : get_the_title( $sid ),
			'link'       => get_permalink( $sid ),
			'is_current' => ( $sid === $post_id ),
		);
	}
	wp_reset_postdata();

	return $items;
}
