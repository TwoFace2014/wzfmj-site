<?php
/**
 * Search and social metadata.
 *
 * @package WZFMJ
 */

/**
 * Return the site name for the current language.
 *
 * @return string
 */
function wzfmj_seo_site_name() {
	return 'en' === wzfmj_lang() ? 'Gofine Abrasives' : '五子方磨具';
}

/**
 * Return the canonical URL for the current request.
 *
 * @return string
 */
function wzfmj_seo_canonical_url() {
	if ( is_front_page() ) {
		return function_exists( 'pll_home_url' ) ? pll_home_url( wzfmj_lang() ) : home_url( '/' );
	}

	if ( is_singular() ) {
		$canonical = wp_get_canonical_url( get_queried_object_id() );
		return $canonical ? $canonical : (string) get_permalink();
	}

	if ( is_tax( 'product_category' ) ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? '' : $link;
	}

	if ( is_post_type_archive( 'product' ) ) {
		return (string) get_post_type_archive_link( 'product' );
	}

	return '';
}

/**
 * Return a concise description for the current request.
 *
 * @return string
 */
function wzfmj_seo_description() {
	$description = '';

	if ( is_front_page() ) {
		$description = wzfmj_t( 'site_description' );
	} elseif ( is_singular( 'product' ) ) {
		$post_id     = get_queried_object_id();
		$description = get_the_excerpt( $post_id );

		if ( ! $description ) {
			$description = get_post_field( 'post_content', $post_id );
		}
	} elseif ( is_tax( 'product_category' ) ) {
		$description = term_description();

		if ( ! $description ) {
			$description = wzfmj_t( 'products_page_intro' );
		}
	} elseif ( is_post_type_archive( 'product' ) ) {
		$description = wzfmj_t( 'products_page_intro' );
	} elseif ( is_page() ) {
		$post_id = get_queried_object_id();
		$slug    = get_post_field( 'post_name', $post_id );
		$map     = array(
			'products'     => 'products_page_intro',
			'our-products' => 'products_page_intro',
			'applications' => 'applications_intro',
			'solutions'    => 'applications_intro',
			'about'        => 'about_description',
			'about-gofine' => 'about_description',
			'contact'      => 'contact_page_intro',
			'contact-us'   => 'contact_page_intro',
		);

		if ( isset( $map[ $slug ] ) ) {
			$description = wzfmj_t( $map[ $slug ] );
		} else {
			$description = get_the_excerpt( $post_id );
		}
	} elseif ( is_singular() ) {
		$description = get_the_excerpt( get_queried_object_id() );
	}

	if ( ! $description ) {
		$description = get_bloginfo( 'description' );
	}

	if ( ! $description ) {
		$description = wzfmj_t( 'site_description' );
	}

	return wzfmj_excerpt( wp_strip_all_tags( (string) $description ), 160 );
}

/**
 * Return a representative social sharing image.
 *
 * @return string
 */
function wzfmj_seo_image_url() {
	$post_id = get_queried_object_id();

	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		$image = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( $image ) {
			return $image;
		}
	}

	if ( is_front_page() || is_post_type_archive( 'product' ) || is_tax( 'product_category' ) ) {
		$products = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'meta_key'       => '_thumbnail_id',
				'lang'           => wzfmj_lang(),
			)
		);

		if ( ! empty( $products ) && has_post_thumbnail( $products[0]->ID ) ) {
			$image = get_the_post_thumbnail_url( $products[0]->ID, 'large' );
			if ( $image ) {
				return $image;
			}
		}
	}

	return get_stylesheet_directory_uri() . '/assets/logo.png';
}

/**
 * Return the organization schema.
 *
 * @return array
 */
function wzfmj_seo_organization_schema() {
	return array(
		'@type'       => 'Organization',
		'@id'         => home_url( '/#organization' ),
		'name'        => '上海五子方磨具有限公司',
		'alternateName' => 'GOFINE Abrasives',
		'url'         => home_url( '/' ),
		'logo'        => get_stylesheet_directory_uri() . '/assets/logo.png',
		'email'       => '272386649@qq.com',
		'telephone'   => '+86-21-6989-6629',
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '龙盘路 655 号 A 幢',
			'addressLocality' => '上海市嘉定区马陆镇',
			'addressCountry'  => 'CN',
		),
	);
}

/**
 * Return the website schema.
 *
 * @return array
 */
function wzfmj_seo_website_schema() {
	return array(
		'@type'      => 'WebSite',
		'@id'        => home_url( '/#website' ),
		'url'        => home_url( '/' ),
		'name'       => wzfmj_seo_site_name(),
		'inLanguage' => 'en' === wzfmj_lang() ? 'en-US' : 'zh-CN',
		'publisher'  => array( '@id' => home_url( '/#organization' ) ),
	);
}

/**
 * Return the product schema for a product post.
 *
 * @param int $post_id Product ID.
 * @return array
 */
function wzfmj_seo_product_schema( $post_id ) {
	$model       = wzfmj_pods_field( $post_id, 'model' );
	$specs       = wzfmj_product_specs( $post_id );
	$terms       = get_the_terms( $post_id, 'product_category' );
	$image       = get_the_post_thumbnail_url( $post_id, 'large' );
	$properties  = array();

	foreach ( $specs as $name => $value ) {
		$properties[] = array(
			'@type' => 'PropertyValue',
			'name'  => $name,
			'value' => $value,
		);
	}

	$schema = array(
		'@type'       => 'Product',
		'@id'         => get_permalink( $post_id ) . '#product',
		'name'        => get_the_title( $post_id ),
		'description' => wzfmj_seo_description(),
		'url'         => get_permalink( $post_id ),
		'sku'         => $model ? (string) $model : (string) $post_id,
		'brand'       => array(
			'@type' => 'Brand',
			'name'  => 'GOFINE',
		),
	);

	if ( $image ) {
		$schema['image'] = array( $image );
	}

	if ( is_array( $terms ) && ! empty( $terms ) ) {
		$schema['category'] = $terms[0]->name;
	}

	if ( ! empty( $properties ) ) {
		$schema['additionalProperty'] = $properties;
	}

	return $schema;
}

/**
 * Return breadcrumb items for the current request.
 *
 * @return array<int,array<string,string>>
 */
function wzfmj_seo_breadcrumbs() {
	$items = array(
		array(
			'name' => 'zh' === wzfmj_lang() ? '首页' : 'Home',
			'url'  => function_exists( 'pll_home_url' ) ? pll_home_url( wzfmj_lang() ) : home_url( '/' ),
		),
		array(
			'name' => wzfmj_t( 'nav_products' ),
			'url'  => wzfmj_products_url(),
		),
	);

	if ( is_tax( 'product_category' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$link    = get_term_link( $term );
			$items[] = array(
				'name' => $term->name,
				'url'  => is_wp_error( $link ) ? wzfmj_products_url() : $link,
			);
		}
	} elseif ( is_singular( 'product' ) ) {
		$post_id = get_queried_object_id();
		$terms   = get_the_terms( $post_id, 'product_category' );

		if ( is_array( $terms ) && ! empty( $terms ) ) {
			$link = get_term_link( $terms[0] );
			if ( ! is_wp_error( $link ) ) {
				$items[] = array(
					'name' => $terms[0]->name,
					'url'  => $link,
				);
			}
		}

		$items[] = array(
			'name' => get_the_title( $post_id ),
			'url'  => get_permalink( $post_id ),
		);
	}

	return $items;
}

/**
 * Return breadcrumb schema.
 *
 * @return array
 */
function wzfmj_seo_breadcrumb_schema() {
	$items = array();

	foreach ( wzfmj_seo_breadcrumbs() as $index => $item ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => $item['name'],
			'item'     => $item['url'],
		);
	}

	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => wzfmj_seo_canonical_url() . '#breadcrumb',
		'itemListElement' => $items,
	);
}

/**
 * Print description, social metadata, canonical and JSON-LD.
 */
function wzfmj_seo_output_meta() {
	$title       = wp_get_document_title();
	$description = wzfmj_seo_description();
	$canonical   = wzfmj_seo_canonical_url();
	$image       = wzfmj_seo_image_url();
	$locale      = 'en' === wzfmj_lang() ? 'en_US' : 'zh_CN';
	$og_type     = 'website';
	if ( is_singular( 'product' ) ) {
		$og_type = 'product';
	} elseif ( is_singular() && ! is_front_page() ) {
		$og_type = 'article';
	}

	echo "\n<meta name=\"description\" content=\"" . esc_attr( $description ) . "\" />\n";

	if ( $canonical ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . "\n";
	}

	echo '<meta property="og:locale" content="' . esc_attr( $locale ) . '" />' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '" />' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( wzfmj_seo_site_name() ) . '" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";

	if ( $canonical ) {
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '" />' . "\n";
	}

	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
	}

	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";

	if ( $image ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />' . "\n";
	}

	$graph = array(
		wzfmj_seo_organization_schema(),
		wzfmj_seo_website_schema(),
	);

	if ( is_singular( 'product' ) ) {
		$graph[] = wzfmj_seo_product_schema( get_queried_object_id() );
	}

	if ( is_singular( 'product' ) || is_tax( 'product_category' ) ) {
		$graph[] = wzfmj_seo_breadcrumb_schema();
	}

	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
	);

	if ( $json ) {
		echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
	}
}

remove_action( 'wp_head', 'rel_canonical' );
add_action( 'wp_head', 'wzfmj_seo_output_meta', 2 );

/**
 * Add language-specific site names to page titles.
 *
 * @param array $parts Title parts.
 * @return array
 */
function wzfmj_seo_document_title_parts( $parts ) {
	$parts['site'] = wzfmj_seo_site_name();
	unset( $parts['tagline'] );
	return $parts;
}
add_filter( 'document_title_parts', 'wzfmj_seo_document_title_parts', 20 );
add_filter( 'document_title_separator', static function () { return '|'; } );

/**
 * Keep search results and error pages out of search indexes.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function wzfmj_seo_robots( $robots ) {
	if ( is_404() || is_search() ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'wzfmj_seo_robots' );

/**
 * Remove the users sitemap to avoid exposing author archives.
 *
 * @param object|false $provider Sitemap provider.
 * @param string       $name     Provider name.
 * @return object|false
 */
function wzfmj_seo_sitemap_providers( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'wzfmj_seo_sitemap_providers', 10, 2 );

/**
 * Add the sitemap to robots.txt.
 *
 * @param string $output Robots.txt contents.
 * @param bool   $public Whether the site is public.
 * @return string
 */
function wzfmj_seo_robots_txt( $output, $public ) {
	if ( $public && false === strpos( $output, 'Sitemap:' ) ) {
		$output .= "\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
	}

	return $output;
}
add_filter( 'robots_txt', 'wzfmj_seo_robots_txt', 20, 2 );
