<?php
/**
 * Idempotent local WordPress setup for the WZFMJ site.
 *
 * Run with:
 * wp eval-file scripts/setup-wordpress.php
 *
 * @package WZFMJ
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	fwrite( STDERR, "This script must be run with WP-CLI.\n" );
	exit( 1 );
}

if ( ! function_exists( 'pll_set_post_language' ) || ! function_exists( 'pll_save_post_translations' ) ) {
	WP_CLI::error( 'Polylang is required.' );
}

if ( ! function_exists( 'pods_api' ) ) {
	WP_CLI::error( 'Pods is required.' );
}

/**
 * Write a setup log line.
 *
 * @param string $message Message.
 */
function wzfmj_setup_log( $message ) {
	WP_CLI::log( $message );
}

/**
 * Set a post slug directly so translated posts can share the same slug.
 *
 * @param int    $post_id Post ID.
 * @param string $slug    Desired slug.
 */
function wzfmj_force_post_slug( $post_id, $slug ) {
	global $wpdb;
	$wpdb->update( $wpdb->posts, array( 'post_name' => $slug ), array( 'ID' => (int) $post_id ) );
	clean_post_cache( $post_id );
}

/**
 * Set a term slug directly so translated terms can share the same slug.
 *
 * @param int    $term_id Term ID.
 * @param string $slug    Desired slug.
 */
function wzfmj_force_term_slug( $term_id, $slug ) {
	global $wpdb;
	$wpdb->update( $wpdb->terms, array( 'slug' => $slug ), array( 'term_id' => (int) $term_id ) );
	clean_term_cache( $term_id, 'product_category' );
}

/**
 * Ensure the Polylang settings include the product post type and taxonomy.
 */
function wzfmj_setup_polylang_options() {
	$options = get_option( 'polylang' );
	if ( ! is_array( $options ) ) {
		WP_CLI::error( 'Polylang settings were not found.' );
	}

	$options['post_types'] = isset( $options['post_types'] ) && is_array( $options['post_types'] ) ? $options['post_types'] : array();
	$options['taxonomies'] = isset( $options['taxonomies'] ) && is_array( $options['taxonomies'] ) ? $options['taxonomies'] : array();
	$options['redirect_lang'] = 1;

	if ( ! in_array( 'product', $options['post_types'], true ) ) {
		$options['post_types'][] = 'product';
	}

	if ( ! in_array( 'product_category', $options['taxonomies'], true ) ) {
		$options['taxonomies'][] = 'product_category';
	}

	update_option( 'polylang', $options );
	if ( function_exists( 'PLL' ) && PLL()->model ) {
		PLL()->model->clean_languages_cache();
	}
	wzfmj_setup_log( 'Polylang: product and product_category are translatable.' );
}

/**
 * Ensure a product category exists in a language.
 *
 * @param string $slug        Stable logical slug.
 * @param string $name        Term name.
 * @param string $description Term description.
 * @param string $lang        Language slug.
 * @param int    $parent_id   Parent term ID.
 * @return int
 */
function wzfmj_setup_term( $slug, $name, $description, $lang, $parent_id = 0 ) {
	$map = get_option( 'wzfmj_term_ids', array() );
	$map = is_array( $map ) ? $map : array();
	$key = $lang . '|' . $slug;

	if ( ! empty( $map[ $lang ][ $slug ] ) ) {
		$term = get_term( (int) $map[ $lang ][ $slug ], 'product_category' );
		if ( $term instanceof WP_Term ) {
			wp_update_term(
				$term->term_id,
				'product_category',
				array(
					'name'        => $name,
					'description' => $description,
					'parent'      => (int) $parent_id,
				)
			);
			wzfmj_force_term_slug( $term->term_id, $slug );
			return $term->term_id;
		}
	}

	$found = get_terms(
		array(
			'taxonomy'   => 'product_category',
			'hide_empty' => false,
			'number'     => 1,
			'lang'       => '',
			'meta_query' => array(
				array(
					'key'   => '_wzfmj_setup_key',
					'value' => $key,
				),
			),
		)
	);

	if ( ! is_wp_error( $found ) && ! empty( $found ) ) {
		$term_id = (int) $found[0]->term_id;
		wp_update_term(
			$term_id,
			'product_category',
			array(
				'name'        => $name,
				'description' => $description,
				'parent'      => (int) $parent_id,
			)
		);
	} else {
		$temp_slug = $slug . '-' . $lang;
		$result = wp_insert_term(
			$name,
			'product_category',
			array(
				'slug'        => $temp_slug,
				'description' => $description,
				'parent'      => (int) $parent_id,
			)
		);

		if ( is_wp_error( $result ) ) {
			$data = $result->get_error_data();
			if ( is_array( $data ) && ! empty( $data['term_id'] ) ) {
				$term_id = (int) $data['term_id'];
			} else {
				WP_CLI::warning( sprintf( 'Could not create term %s (%s): %s', $slug, $lang, $result->get_error_message() ) );
				return 0;
			}
		} else {
			$term_id = (int) $result['term_id'];
		}

		pll_set_term_language( $term_id, $lang );
		update_term_meta( $term_id, '_wzfmj_setup_key', $key );
	}

	wp_update_term(
		$term_id,
		'product_category',
		array(
			'name'        => $name,
			'slug'        => $slug,
			'description' => $description,
			'parent'      => (int) $parent_id,
		)
	);
	wzfmj_force_term_slug( $term_id, $slug );

	$map[ $lang ][ $slug ] = $term_id;
	update_option( 'wzfmj_term_ids', $map );
	return $term_id;
}

/**
 * Create the bilingual product category tree.
 */
function wzfmj_setup_categories() {
	$tree = array(
		'abrasive-belts' => array(
			'zh' => array( '砂带', '面向金属磨削与表面处理，按设备、工件和工序匹配砂带方案。' ),
			'en' => array( 'Abrasive belts', 'Belt solutions matched to your equipment, workpiece and finishing process.' ),
			'children' => array(
				'hard-cloth-belts' => array( '硬布基砂带', 'Hard cloth belts', 'Heavy-duty cloth-backed belts for demanding stock removal.' ),
				'soft-cloth-belts' => array( '软布基砂带', 'Soft cloth belts', 'Flexible cloth-backed belts for contours and finishing.' ),
				'paper-belts'      => array( '纸基砂带', 'Paper belts', 'Paper-backed belts for woodworking and surface preparation.' ),
			),
		),
		'discs-sheets' => array(
			'zh' => array( '砂碟与砂纸', '覆盖金属、涂装和非金属表面处理，支持多种背基与连接方式。' ),
			'en' => array( 'Discs & sheets', 'For metal, coating and non-metal surface preparation, with a range of backings and attachment options.' ),
			'children' => array(
				'hook-loop-discs' => array( '绒扣砂纸', 'Hook & loop discs', 'Quick-change discs for random orbital and hand sanding.' ),
				'psa-discs'       => array( '自粘砂纸', 'PSA discs', 'Pressure-sensitive adhesive discs for consistent attachment.' ),
				'other-discs'     => array( '其它砂碟', 'Other discs', 'Additional disc formats for specific equipment and processes.' ),
				'dry-sanding'     => array( '干磨砂纸', 'Dry sanding sheets', 'Sheets for dry sanding, stock removal and surface preparation.' ),
				'wet-sanding'     => array( '水砂纸', 'Wet sanding sheets', 'Water-resistant sheets for fine finishing and paint preparation.' ),
			),
		),
		'flap-mounting' => array(
			'zh' => array( '砂页盘与磨片', '为焊缝打磨、去毛刺和表面抛磨提供稳定高效的研磨选择。' ),
			'en' => array( 'Flap discs & mounted wheels', 'Consistent grinding options for weld removal, deburring and surface finishing.' ),
			'children' => array(
				'flap-discs'   => array( '砂页盘', 'Flap discs', 'Layered abrasive discs for weld blending and surface finishing.' ),
				'fiber-discs'  => array( '钢纸磨片', 'Fibre discs', 'Fibre-backed discs for aggressive grinding and blending.' ),
				'cloth-discs'  => array( '砂布磨片', 'Cloth discs', 'Cloth-backed discs for metal grinding and deburring.' ),
			),
		),
		'nonwoven' => array(
			'zh' => array( '工业百洁布', '适用于拉丝、去氧化层、清洁和表面纹理整理等工序。' ),
			'en' => array( 'Non-woven abrasives', 'For brushing, oxide removal, cleaning and controlled surface texturing.' ),
			'children' => array(),
		),
		'hand-finishing' => array(
			'zh' => array( '手动打磨系列', '用于焊缝去除、局部修整和手持打磨的研磨产品。' ),
			'en' => array( 'Hand finishing', 'Abrasive products for weld removal, local repair and hand finishing.' ),
			'children' => array(
				'weld-removal' => array( '焊缝去除', 'Weld removal', 'Products for weld dressing, blending and local metal finishing.' ),
			),
		),
	);

	$term_map = get_option( 'wzfmj_term_ids', array() );
	$term_map = is_array( $term_map ) ? $term_map : array();

	foreach ( $tree as $slug => $data ) {
		$zh_parent = wzfmj_setup_term( $slug, $data['zh'][0], $data['zh'][1], 'zh' );
		$en_parent = wzfmj_setup_term( $slug, $data['en'][0], $data['en'][1], 'en' );

		if ( $zh_parent && $en_parent ) {
			pll_save_term_translations( array( 'zh' => $zh_parent, 'en' => $en_parent ) );
		}

		foreach ( $data['children'] as $child_slug => $child ) {
			$zh_child = wzfmj_setup_term( $child_slug, $child[0], '', 'zh', $zh_parent );
			$en_child = wzfmj_setup_term( $child_slug, $child[1], $child[2], 'en', $en_parent );

			if ( $zh_child && $en_child ) {
				pll_save_term_translations( array( 'zh' => $zh_child, 'en' => $en_child ) );
			}
		}
	}

	WP_CLI::log( 'Product categories: bilingual category tree is ready.' );
}

/**
 * Ensure a page exists in a language.
 *
 * @param string $key     Stable setup key.
 * @param string $slug    Page slug.
 * @param string $title   Page title.
 * @param string $content Page content.
 * @param string $lang    Language slug.
 * @param string $template Optional page template file.
 * @return int
 */
function wzfmj_setup_page( $key, $slug, $title, $content, $lang, $template = '' ) {
	$map = get_option( 'wzfmj_page_ids', array() );
	$map = is_array( $map ) ? $map : array();
	$setup_key = $lang . '|' . $key;

	if ( ! empty( $map[ $lang ][ $key ] ) ) {
		$page = get_post( (int) $map[ $lang ][ $key ] );
		if ( $page instanceof WP_Post ) {
			wp_update_post(
				array(
					'ID'           => $page->ID,
					'post_title'   => $title,
					'post_content' => $content,
					'post_status'  => 'publish',
				)
			);
			if ( $template ) {
				update_post_meta( $page->ID, '_wp_page_template', $template );
			}
			wzfmj_force_post_slug( $page->ID, $slug );
			return $page->ID;
		}
	}

	$posts = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'meta_key'       => '_wzfmj_setup_key',
			'meta_value'     => $setup_key,
		)
	);

	if ( ! empty( $posts ) ) {
		$page_id = (int) $posts[0]->ID;
		wp_update_post(
			array(
				'ID'           => $page_id,
				'post_title'   => $title,
				'post_content' => $content,
				'post_status'  => 'publish',
			)
		);
	} else {
		$temp_slug = $slug . '-' . $lang;
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => $title,
				'post_name'    => $temp_slug,
				'post_content' => $content,
				'post_status'  => 'publish',
			)
		);

		if ( is_wp_error( $page_id ) ) {
			WP_CLI::warning( sprintf( 'Could not create page %s (%s): %s', $slug, $lang, $page_id->get_error_message() ) );
			return 0;
		}

		pll_set_post_language( $page_id, $lang );
		update_post_meta( $page_id, '_wzfmj_setup_key', $setup_key );
	}

	wp_update_post(
		array(
			'ID'         => $page_id,
			'post_name'  => $slug,
			'post_title' => $title,
		)
	);
	if ( $template ) {
		update_post_meta( $page_id, '_wp_page_template', $template );
	}
	wzfmj_force_post_slug( $page_id, $slug );

	$map[ $lang ][ $key ] = $page_id;
	update_option( 'wzfmj_page_ids', $map );
	return $page_id;
}

/**
 * Create the bilingual pages and connect their translations.
 */
function wzfmj_setup_pages() {
	$pages = array(
		'home' => array(
			'zh' => array( 'home', '首页', '' ),
			'en' => array( 'home-en', 'Home', '' ),
		),
		'products' => array(
			'zh' => array( 'products', '产品中心', '' ),
			'en' => array( 'our-products', 'Products', '' ),
		),
		'applications' => array(
			'zh' => array( 'applications', '应用方案', '' ),
			'en' => array( 'solutions', 'Applications', '' ),
		),
		'about' => array(
			'zh' => array( 'about', '关于五子方', '<p>上海五子方磨具有限公司成立于 2010 年，专注于涂附磨具产品与应用。我们相信，优秀的研磨方案要兼顾加工效率、表面效果与持续稳定。</p><p>从产品选择到应用匹配，团队持续积累不同材料、设备与工艺的实践经验，为制造现场提供更适宜的方案。</p>' ),
			'en' => array( 'about-gofine', 'About Gofine', '<p>Shanghai Gofine Abrasives Co., Ltd. was founded in 2010 and focuses on coated abrasive products and applications. We believe a good grinding solution balances efficiency, surface quality and consistency.</p><p>From product selection to application matching, our team draws on experience across materials, equipment and processes to support real manufacturing needs.</p>' ),
		),
		'contact' => array(
			'zh' => array( 'contact', '联系我们', '' ),
			'en' => array( 'contact-us', 'Contact', '' ),
		),
	);

	$ids = array();
	$templates = array(
		'products'     => 'page-products.php',
		'applications' => 'page-applications.php',
		'about'        => 'page-about.php',
		'contact'      => 'page-contact.php',
	);
	foreach ( $pages as $slug => $translations ) {
		$template = isset( $templates[ $slug ] ) ? $templates[ $slug ] : '';
		$ids[ $slug ]['zh'] = wzfmj_setup_page( $slug, $translations['zh'][0], $translations['zh'][1], $translations['zh'][2], 'zh', $template );
		$ids[ $slug ]['en'] = wzfmj_setup_page( $slug, $translations['en'][0], $translations['en'][1], $translations['en'][2], 'en', $template );

		if ( $ids[ $slug ]['zh'] && $ids[ $slug ]['en'] ) {
			pll_save_post_translations(
				array(
					'zh' => $ids[ $slug ]['zh'],
					'en' => $ids[ $slug ]['en'],
				)
			);
		}
	}

	if ( ! empty( $ids['home']['zh'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home']['zh'] );
	}

	WP_CLI::log( 'Pages: bilingual home, products, applications, about and contact pages are ready.' );
}

/**
 * Update Pods field labels and add fields needed by the product template.
 */
function wzfmj_setup_pods_fields() {
	$api = pods_api();

	$labels = array(
		'model'              => '型号',
		'abrasive'           => '磨料',
		'backing'            => '背基',
		'grit_range'         => '粒度范围',
		'dimensions'         => '尺寸 / 规格',
		'workpiece_material' => '适用工件材料',
		'process'            => '工序与应用',
	);

	foreach ( $labels as $name => $label ) {
		$field = $api->load_field(
			array(
				'pod'  => 'product',
				'name' => $name,
			)
		);

		if ( ! empty( $field ) ) {
			$field['label'] = $label;
			$api->save_field( $field );
		}
	}

	$fields = array(
		'packaging' => array( 'label' => '包装规格', 'type' => 'text' ),
		'highlights' => array( 'label' => '产品亮点', 'type' => 'paragraph' ),
		'applications' => array( 'label' => '应用说明', 'type' => 'paragraph' ),
		'notes' => array( 'label' => '注意事项', 'type' => 'paragraph' ),
		'datasheet_url' => array( 'label' => '技术资料链接', 'type' => 'text' ),
	);

	foreach ( $fields as $name => $config ) {
		if ( $api->field_exists( array( 'pod' => 'product', 'name' => $name ) ) ) {
			$field = $api->load_field( array( 'pod' => 'product', 'name' => $name ) );
			if ( ! empty( $field ) ) {
				$field['label'] = $config['label'];
				$api->save_field( $field );
			}
			continue;
		}

		$api->add_field(
			array(
				'pod'   => 'product',
				'name'  => $name,
				'label' => $config['label'],
				'type'  => $config['type'],
			)
		);
	}

	WP_CLI::log( 'Pods: product field labels are in Chinese and the extra fields are ready.' );
}

/**
 * Run the setup.
 */
wzfmj_setup_polylang_options();
wzfmj_setup_pods_fields();
wzfmj_setup_categories();
wzfmj_setup_pages();
flush_rewrite_rules();

WP_CLI::success( 'WZFMJ WordPress setup completed.' );
