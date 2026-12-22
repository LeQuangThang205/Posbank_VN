<?php
/**
 * POSBANK Việt Nam – SEO nền tảng (Meta Description, Open Graph) & Schema JSON-LD.
 *
 * Tự động nhường quyền Meta Description / Open Graph / Organization Schema nếu
 * plugin SEO chuyên dụng (Rank Math hoặc Yoast SEO) đã được kích hoạt để không bị trùng thẻ.
 *
 * @package hello-elementor-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kiểm tra xem Rank Math hoặc Yoast SEO đã kích hoạt chưa.
 *
 * @return bool
 */
function posbank_vn_has_seo_plugin() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' );
}

/**
 * Lấy URL canonical chuẩn cho trang hiện tại.
 *
 * @return string
 */
function posbank_vn_get_current_canonical_url() {
	if ( is_front_page() || is_home() ) {
		return trailingslashit( home_url( '/' ) );
	}
	if ( is_singular() ) {
		$link = get_permalink();
		return $link ? $link : trailingslashit( home_url( '/' ) );
	}
	if ( is_tax() || is_category() || is_tag() ) {
		$term = get_queried_object();
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}
	if ( is_post_type_archive() ) {
		$post_type = get_query_var( 'post_type' );
		if ( is_array( $post_type ) ) {
			$post_type = reset( $post_type );
		}
		if ( $post_type ) {
			$link = get_post_type_archive_link( $post_type );
			if ( $link ) {
				return $link;
			}
		}
	}
	global $wp;
	$path = ( isset( $wp->request ) && is_string( $wp->request ) ) ? $wp->request : '';
	return trailingslashit( home_url( $path ) );
}

/**
 * Lấy ảnh đại diện Open Graph cho trang hiện tại.
 *
 * @return string
 */
function posbank_vn_get_og_image() {
	if ( is_singular() ) {
		$thumb = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
		if ( $thumb ) {
			return (string) $thumb;
		}
	}
	return posbank_vn_asset( 'assets/image/etc/etc-provider-bg.jpg' );
}

/**
 * Dựng Schema Organization (POSBANK Việt Nam – Multimex Việt Nam).
 *
 * @return array
 */
function posbank_vn_schema_organization() {
	$c             = posbank_vn_contact_info();
	$email_support = ! empty( $c['email_support'] ) ? $c['email_support'] : $c['email'];
	$same_as       = array_values( array_filter( array( $c['facebook'], $c['website'] ) ) );

	$schema = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'Organization',
		'name'      => 'POSBANK Việt Nam – ' . $c['short'],
		'legalName' => $c['distributor'],
		'url'       => trailingslashit( home_url( '/' ) ),
		'logo'      => posbank_vn_asset( 'assets/image/etc/etc-logo.png' ),
		'taxID'     => $c['tax'],
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $c['address_hn'],
			'addressLocality' => 'Hà Nội',
			'addressCountry'  => 'VN',
		),
		'contactPoint' => array(
			array(
				'@type'             => 'ContactPoint',
				'telephone'         => $c['hotline_tel'],
				'email'             => $c['email'],
				'contactType'       => 'sales',
				'areaServed'        => 'VN',
				'availableLanguage' => 'Vietnamese',
			),
			array(
				'@type'             => 'ContactPoint',
				'telephone'         => $c['hotline_tel'],
				'email'             => $email_support,
				'contactType'       => 'technical support',
				'areaServed'        => 'VN',
				'availableLanguage' => 'Vietnamese',
			),
		),
	);

	if ( ! empty( $same_as ) ) {
		$schema['sameAs'] = $same_as;
	}

	return $schema;
}

/**
 * Dựng Schema Product cho trang chi tiết sản phẩm posbank_product.
 *
 * @param int $post_id ID sản phẩm.
 * @return array|null
 */
function posbank_vn_schema_product( $post_id ) {
	if ( ! function_exists( 'posbank_vn_get_product_data' ) ) {
		return null;
	}
	$p = posbank_vn_get_product_data( $post_id );
	if ( empty( $p ) ) {
		return null;
	}

	$terms    = get_the_terms( $post_id, 'posbank_product_cat' );
	$category = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	$desc     = wp_trim_words( wp_strip_all_tags( ! empty( $p['short_desc'] ) ? $p['short_desc'] : $p['content'] ), 45, '…' );
	$image    = ! empty( $p['image'] ) ? $p['image'] : posbank_vn_fallback_image();

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Product',
		'name'        => $p['title'],
		'image'       => array( $image ),
		'description' => $desc,
		'brand'       => array(
			'@type' => 'Brand',
			'name'  => 'POSBANK',
		),
		'url'         => $p['link'],
	);

	if ( ! empty( $p['model'] ) ) {
		$schema['sku'] = $p['model'];
		$schema['mpn'] = $p['model'];
	}
	if ( '' !== $category ) {
		$schema['category'] = $category;
	}

	return $schema;
}

/**
 * Dựng Schema FAQPage cho trang /faq/.
 *
 * @return array|null
 */
function posbank_vn_schema_faq_page() {
	if ( ! function_exists( 'posbank_vn_query_faqs' ) ) {
		return null;
	}
	$query = posbank_vn_query_faqs( array( 'limit' => 100 ) );
	if ( ! $query->have_posts() ) {
		return null;
	}

	$entities = array();
	while ( $query->have_posts() ) {
		$query->the_post();
		$q_text = trim( wp_strip_all_tags( get_the_title() ) );
		$a_text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) ) );
		if ( '' === $q_text || '' === $a_text ) {
			continue;
		}
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $q_text,
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $a_text,
			),
		);
	}
	wp_reset_postdata();

	if ( empty( $entities ) ) {
		return null;
	}

	return array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $entities,
	);
}

/**
 * Dựng Schema BreadcrumbList tự động theo trang hiện tại.
 *
 * @return array|null
 */
function posbank_vn_schema_breadcrumbs() {
	$home  = trailingslashit( home_url( '/' ) );
	$items = array(
		array(
			'name' => 'Trang chủ',
			'item' => $home,
		),
	);

	if ( is_post_type_archive( 'posbank_product' ) ) {
		$items[] = array( 'name' => 'Sản phẩm', 'item' => home_url( '/san-pham/' ) );
	} elseif ( is_tax( 'posbank_product_cat' ) ) {
		$term    = get_queried_object();
		$items[] = array( 'name' => 'Sản phẩm', 'item' => home_url( '/san-pham/' ) );
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			$items[] = array( 'name' => $term->name, 'item' => ! is_wp_error( $link ) ? $link : home_url( '/san-pham/' ) );
		}
	} elseif ( is_singular( 'posbank_product' ) ) {
		$items[] = array( 'name' => 'Sản phẩm', 'item' => home_url( '/san-pham/' ) );
		$terms   = get_the_terms( get_queried_object_id(), 'posbank_product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$link = get_term_link( $terms[0] );
			$items[] = array( 'name' => $terms[0]->name, 'item' => ! is_wp_error( $link ) ? $link : home_url( '/san-pham/' ) );
		}
		$items[] = array( 'name' => get_the_title(), 'item' => get_permalink() );
	} elseif ( is_post_type_archive( 'posbank_news' ) ) {
		$items[] = array( 'name' => 'Tin tức & Dự án', 'item' => home_url( '/tin-tuc/' ) );
	} elseif ( is_tax( 'posbank_news_cat' ) ) {
		$term    = get_queried_object();
		$items[] = array( 'name' => 'Tin tức', 'item' => home_url( '/tin-tuc/' ) );
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			$items[] = array( 'name' => $term->name, 'item' => ! is_wp_error( $link ) ? $link : home_url( '/tin-tuc/' ) );
		}
	} elseif ( is_singular( 'posbank_news' ) ) {
		$items[] = array( 'name' => 'Tin tức', 'item' => home_url( '/tin-tuc/' ) );
		$items[] = array( 'name' => get_the_title(), 'item' => get_permalink() );
	} elseif ( is_post_type_archive( 'posbank_case_study' ) ) {
		$items[] = array( 'name' => 'Dự án tiêu biểu', 'item' => home_url( '/du-an/' ) );
	} elseif ( is_tax( 'posbank_case_industry' ) ) {
		$term    = get_queried_object();
		$items[] = array( 'name' => 'Dự án tiêu biểu', 'item' => home_url( '/du-an/' ) );
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			$items[] = array( 'name' => $term->name, 'item' => ! is_wp_error( $link ) ? $link : home_url( '/du-an/' ) );
		}
	} elseif ( is_singular( 'posbank_case_study' ) ) {
		$items[] = array( 'name' => 'Dự án tiêu biểu', 'item' => home_url( '/du-an/' ) );
		$terms   = get_the_terms( get_queried_object_id(), 'posbank_case_industry' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$link = get_term_link( $terms[0] );
			$items[] = array( 'name' => $terms[0]->name, 'item' => ! is_wp_error( $link ) ? $link : home_url( '/du-an/' ) );
		}
		$items[] = array( 'name' => get_the_title(), 'item' => get_permalink() );
	} elseif ( is_page( array( 'chung-nhan', 'linh-vuc-ung-dung', 'phan-phoi-viet-nam' ) ) ) {
		$items[] = array( 'name' => 'Giới thiệu', 'item' => home_url( '/gioi-thieu/' ) );
		$items[] = array( 'name' => get_the_title(), 'item' => get_permalink() );
	} elseif ( is_page( array( 'trung-tam-tai-ve', 'ho-tro-ky-thuat', 'faq' ) ) ) {
		$items[] = array( 'name' => 'Hỗ trợ', 'item' => home_url( '/ho-tro/' ) );
		$items[] = array( 'name' => get_the_title(), 'item' => get_permalink() );
	} elseif ( is_page( array( 'lien-he-bao-gia', 'lien-he-ky-thuat' ) ) ) {
		$items[] = array( 'name' => 'Liên hệ', 'item' => home_url( '/lien-he/' ) );
		$items[] = array( 'name' => get_the_title(), 'item' => get_permalink() );
	} elseif ( is_page() ) {
		$items[] = array( 'name' => get_the_title(), 'item' => get_permalink() );
	} elseif ( is_search() ) {
		$items[] = array( 'name' => 'Tìm kiếm', 'item' => get_search_link() );
	} else {
		return null;
	}

	if ( count( $items ) < 2 ) {
		return null;
	}

	$list = array();
	foreach ( $items as $idx => $entry ) {
		$list[] = array(
			'@type'    => 'ListItem',
			'position' => $idx + 1,
			'name'     => wp_strip_all_tags( (string) $entry['name'] ),
			'item'     => (string) $entry['item'],
		);
	}

	return array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $list,
	);
}

/**
 * In Meta Description, Open Graph cơ bản & Schema JSON-LD (có static guard tránh in trùng).
 *
 * @param array $args {
 *     @type string $title       Tiêu đề trang.
 *     @type string $description Mô tả ngắn.
 * }
 */
function posbank_vn_render_seo_head( $args = array() ) {
	static $printed = false;
	if ( $printed || is_admin() ) {
		return;
	}
	$printed = true;

	$args = wp_parse_args(
		$args,
		array(
			'title'       => wp_get_document_title(),
			'description' => 'POSBANK Việt Nam – Nhà phân phối thiết bị POS, Kiosk, KDS và giải pháp bán lẻ hàng đầu, vận hành bởi Multimex Việt Nam.',
		)
	);

	$title     = trim( wp_strip_all_tags( (string) $args['title'] ) );
	$desc      = trim( wp_strip_all_tags( (string) $args['description'] ) );
	$canonical = posbank_vn_get_current_canonical_url();
	$og_image  = posbank_vn_get_og_image();
	$og_type   = is_singular( array( 'posbank_news', 'posbank_case_study' ) ) ? 'article' : 'website';

	$schemas = array();

	if ( ! posbank_vn_has_seo_plugin() ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '"/>' . "\n";
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '"/>' . "\n";
		echo '<meta property="og:locale" content="vi_VN"/>' . "\n";
		echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '"/>' . "\n";
		echo '<meta property="og:site_name" content="POSBANK Việt Nam"/>' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '"/>' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '"/>' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '"/>' . "\n";
		echo '<meta property="og:image" content="' . esc_url( $og_image ) . '"/>' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image"/>' . "\n";

		$schemas[] = posbank_vn_schema_organization();
	}

	if ( is_singular( 'posbank_product' ) ) {
		$product_schema = posbank_vn_schema_product( get_queried_object_id() );
		if ( $product_schema ) {
			$schemas[] = $product_schema;
		}
	}

	if ( is_page( 'faq' ) ) {
		$faq_schema = posbank_vn_schema_faq_page();
		if ( $faq_schema ) {
			$schemas[] = $faq_schema;
		}
	}

	if ( ! is_front_page() && ! is_home() && ! is_404() ) {
		$bc_schema = posbank_vn_schema_breadcrumbs();
		if ( $bc_schema ) {
			$schemas[] = $bc_schema;
		}
	}

	$json_flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
	foreach ( $schemas as $schema ) {
		$encoded = wp_json_encode( $schema, $json_flags );
		if ( $encoded ) {
			echo '<script type="application/ld+json">' . $encoded . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Đã encode an toàn với cờ JSON_HEX_*.
		}
	}
}
add_action( 'wp_head', 'posbank_vn_render_seo_head', 6 );
