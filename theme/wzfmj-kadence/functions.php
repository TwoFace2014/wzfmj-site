<?php
/**
 * Theme setup and shared integrations.
 *
 * @package WZFMJ
 */

require_once get_stylesheet_directory() . '/inc/strings.php';
require_once get_stylesheet_directory() . '/inc/helpers.php';
require_once get_stylesheet_directory() . '/inc/seo.php';
require_once get_stylesheet_directory() . '/inc/inquiry.php';

/**
 * Register theme support and navigation locations.
 */
function wzfmj_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus(
		array(
			'primary' => __( '主导航', 'wzfmj' ),
			'footer'  => __( '页脚导航', 'wzfmj' ),
		)
	);
}
add_action( 'after_setup_theme', 'wzfmj_setup' );

/**
 * Register the product category taxonomy used by the product post type.
 */
function wzfmj_register_product_taxonomy() {
	register_taxonomy(
		'product_category',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'              => '产品分类',
				'singular_name'     => '产品分类',
				'search_items'      => '搜索产品分类',
				'all_items'         => '全部产品分类',
				'parent_item'       => '上级产品分类',
				'parent_item_colon' => '上级产品分类：',
				'edit_item'         => '编辑产品分类',
				'update_item'       => '更新产品分类',
				'add_new_item'      => '添加产品分类',
				'new_item_name'     => '新产品分类名称',
				'menu_name'         => '产品分类',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'product-category', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'wzfmj_register_product_taxonomy', 20 );

/**
 * Load the front-end assets.
 */
function wzfmj_enqueue_assets() {
	wp_enqueue_style(
		'wzfmj-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	$style_path = get_stylesheet_directory() . '/assets/site.css';
	wp_enqueue_style(
		'wzfmj-site',
		get_stylesheet_directory_uri() . '/assets/site.css',
		array( 'wzfmj-fonts' ),
		file_exists( $style_path ) ? (string) filemtime( $style_path ) : '0.1.0'
	);

	$script_path = get_stylesheet_directory() . '/assets/site.js';
	wp_enqueue_script(
		'wzfmj-site',
		get_stylesheet_directory_uri() . '/assets/site.js',
		array(),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : '0.1.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'wzfmj_enqueue_assets', 20 );

/**
 * Give the product archive and taxonomy pages a stable title.
 *
 * @param string $title Current title.
 * @return string
 */
function wzfmj_document_title( $title ) {
	if ( is_front_page() ) {
		return wzfmj_t( 'site_title' );
	}

	if ( is_post_type_archive( 'product' ) || is_tax( 'product_category' ) ) {
		$name = is_tax( 'product_category' ) ? single_term_title( '', false ) : wzfmj_t( 'products_page_title' );
		return $name . ' | ' . wzfmj_seo_site_name();
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'wzfmj_document_title', 20 );
