<?php
/**
 * Import the curated product sample from the original WZFMJ site.
 *
 * Run with:
 * wp eval-file scripts/import-original-products.php
 *
 * The manifest stores source URLs and curated bilingual copy. Product images
 * are downloaded into the local WordPress media library on first import.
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

if ( ! function_exists( 'pods' ) ) {
	WP_CLI::error( 'Pods is required.' );
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/**
 * Allow the explicitly configured source host in restricted local networks.
 *
 * The source may resolve to a benchmarking or private address in development
 * environments. Only the exact host used by this manifest is allowed through.
 */
add_filter(
	'http_request_host_is_external',
	static function ( $is_external, $host, $url ) {
		if ( 'www.wzfmj.com' === strtolower( (string) $host ) && 0 === strpos( (string) $url, 'http://www.wzfmj.com/' ) ) {
			return true;
		}

		return $is_external;
	},
	10,
	3
);

/**
 * Load and validate the product manifest.
 *
 * @return array
 */
function wzfmj_import_manifest() {
	$path = dirname( __DIR__ ) . '/data/original-products.json';

	if ( ! is_readable( $path ) ) {
		WP_CLI::error( 'Product manifest not found: ' . $path );
	}

	$data = json_decode( (string) file_get_contents( $path ), true );

	if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $data ) || empty( $data['products'] ) ) {
		WP_CLI::error( 'Could not parse data/original-products.json.' );
	}

	return $data;
}

/**
 * Find an imported product by original ID and language.
 *
 * @param string $original_id Original product ID.
 * @param string $lang        Language slug.
 * @return WP_Post|null
 */
function wzfmj_import_find_post( $original_id, $lang ) {
	$posts = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'lang'           => '',
			'meta_key'       => '_wzfmj_original_id',
			'meta_value'     => (string) $original_id,
		)
	);

	foreach ( $posts as $post ) {
		if ( $lang === pll_get_post_language( $post->ID ) ) {
			return $post;
		}
	}

	return null;
}

/**
 * Create or update a product post in one language.
 *
 * @param array  $product Product manifest entry.
 * @param string $lang    Language slug.
 * @param int    $order   Menu order.
 * @return int
 */
function wzfmj_import_upsert_post( $product, $lang, $order ) {
	$data      = $product[ $lang ];
	$existing  = wzfmj_import_find_post( $product['original_id'], $lang );
	$post_args = array(
		'post_type'    => 'product',
		'post_status'  => 'publish',
		'post_title'   => $data['title'],
		'post_name'    => $data['slug'],
		'post_excerpt' => $data['excerpt'],
		'menu_order'   => (int) $order,
	);

	if ( $existing ) {
		$post_args['ID'] = $existing->ID;
		$post_id         = wp_update_post( $post_args, true );
	} else {
		$post_id = wp_insert_post( $post_args, true );
	}

	if ( is_wp_error( $post_id ) ) {
		WP_CLI::error( sprintf( 'Could not save product %s (%s): %s', $product['original_id'], $lang, $post_id->get_error_message() ) );
	}

	pll_set_post_language( (int) $post_id, $lang );

	wp_update_post(
		array(
			'ID'        => (int) $post_id,
			'post_name' => $data['slug'],
		)
	);

	update_post_meta( (int) $post_id, '_wzfmj_original_id', (string) $product['original_id'] );
	update_post_meta( (int) $post_id, '_wzfmj_original_url', esc_url_raw( $product['source_url'] ) );
	update_post_meta( (int) $post_id, '_wzfmj_source_category_url', esc_url_raw( $product['category_source_url'] ) );
	update_post_meta( (int) $post_id, '_wzfmj_source_specs', wp_json_encode( $data['specs'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );

	$term_map = get_option( 'wzfmj_term_ids', array() );
	$term_id  = isset( $term_map[ $lang ][ $product['category'] ] ) ? (int) $term_map[ $lang ][ $product['category'] ] : 0;

	if ( $term_id ) {
		wp_set_object_terms( (int) $post_id, array( $term_id ), 'product_category', false );
	} else {
		WP_CLI::warning( sprintf( 'Missing %s category term: %s', $lang, $product['category'] ) );
	}

	return (int) $post_id;
}

/**
 * Find an attachment previously downloaded from a source URL.
 *
 * @param string $url Source image URL.
 * @return int
 */
function wzfmj_import_find_attachment( $url ) {
	$attachments = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'meta_key'       => '_wzfmj_source_image_url',
			'meta_value'     => $url,
		)
	);

	return ! empty( $attachments ) ? (int) $attachments[0]->ID : 0;
}

/**
 * Download an image into the media library or reuse an existing attachment.
 *
 * @param string $url     Source image URL.
 * @param int    $post_id Parent post ID.
 * @param string $label   Stable file label.
 * @param string $alt     Image alt text.
 * @return int
 */
function wzfmj_import_attachment( $url, $post_id, $label, $alt ) {
	$existing_id = wzfmj_import_find_attachment( $url );
	if ( $existing_id ) {
		return $existing_id;
	}

	$tmp_file = download_url( $url, 90 );
	if ( is_wp_error( $tmp_file ) ) {
		WP_CLI::warning( sprintf( 'Could not download %s: %s', $url, $tmp_file->get_error_message() ) );
		return 0;
	}

	$path      = (string) wp_parse_url( $url, PHP_URL_PATH );
	$extension = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
	$extension = $extension ? $extension : 'jpg';
	$file      = array(
		'name'     => 'wzfmj-' . sanitize_title( $label ) . '.' . $extension,
		'tmp_name' => $tmp_file,
	);

	$attachment_id = media_handle_sideload( $file, (int) $post_id, $alt );
	if ( is_wp_error( $attachment_id ) ) {
		if ( file_exists( $tmp_file ) ) {
			unlink( $tmp_file );
		}
		WP_CLI::warning( sprintf( 'Could not sideload %s: %s', $url, $attachment_id->get_error_message() ) );
		return 0;
	}

	update_post_meta( (int) $attachment_id, '_wzfmj_source_image_url', $url );
	update_post_meta( (int) $attachment_id, '_wp_attachment_image_alt', $alt );

	return (int) $attachment_id;
}

/**
 * Build the product body copy and append Chinese source detail images.
 *
 * @param int    $post_id     Product post ID.
 * @param array  $product     Product manifest entry.
 * @param string $lang        Language slug.
 * @param array  $detail_ids  Detail image attachment IDs.
 */
function wzfmj_import_content( $post_id, $product, $lang, $detail_ids ) {
	$data    = $product[ $lang ];
	$content = '<p>' . esc_html( $data['excerpt'] ) . '</p>';

	if ( 'zh' === $lang && ! empty( $detail_ids ) ) {
		$content .= '<h2>产品细节</h2>';

		foreach ( $detail_ids as $index => $attachment_id ) {
			$image = wp_get_attachment_image(
				$attachment_id,
				'large',
				false,
				array(
					'class'   => 'product-source-image',
					'loading' => 'lazy',
				)
			);

			if ( ! $image ) {
				continue;
			}

			$content .= '<figure class="product-source-figure">';
			$content .= $image;
			$content .= '<figcaption>' . esc_html( sprintf( '%s · 原站详情图 %d', $data['title'], $index + 1 ) ) . '</figcaption>';
			$content .= '</figure>';
		}

		$content .= '<p class="product-source-note">产品图片与参数整理自五子方原网站，实际规格与供货状态请与业务确认。</p>';
	} else {
		$content .= '<p>Please confirm the final specification, grit and availability with our team before ordering.</p>';
	}

	wp_update_post(
		array(
			'ID'           => (int) $post_id,
			'post_content' => $content,
		)
	);
}

/**
 * Save Pods specification fields.
 *
 * @param int   $post_id Product post ID.
 * @param array $specs   Specification values.
 */
function wzfmj_import_specs( $post_id, $specs ) {
	$pod = pods( 'product', $post_id );

	if ( ! $pod || ! $pod->exists() ) {
		WP_CLI::warning( sprintf( 'Pods product record not found for post %d.', $post_id ) );
		return;
	}

	$pod->save( array_filter( $specs, 'strlen' ) );
}

/**
 * Import one manifest product and its bilingual translation pair.
 *
 * @param array $product Product manifest entry.
 * @param int   $order   Menu order.
 */
function wzfmj_import_product( $product, $order ) {
	$zh_id = wzfmj_import_upsert_post( $product, 'zh', $order );
	$en_id = wzfmj_import_upsert_post( $product, 'en', $order );

	pll_save_post_translations(
		array(
			'zh' => $zh_id,
			'en' => $en_id,
		)
	);

	$main_alt = $product['zh']['title'] . ' - 产品主图';
	$main_id  = wzfmj_import_attachment( $product['images']['main'], $zh_id, $product['original_id'] . '-main', $main_alt );

	if ( $main_id ) {
		set_post_thumbnail( $zh_id, $main_id );
		set_post_thumbnail( $en_id, $main_id );
	}

	$detail_ids = array();
	foreach ( $product['images']['detail'] as $index => $url ) {
		$alt = sprintf( '%s - 产品详情图 %d', $product['zh']['title'], $index + 1 );
		$id  = wzfmj_import_attachment( $url, $zh_id, $product['original_id'] . '-detail-' . ( $index + 1 ), $alt );
		if ( $id ) {
			$detail_ids[] = $id;
		}
	}

	wzfmj_import_content( $zh_id, $product, 'zh', $detail_ids );
	wzfmj_import_content( $en_id, $product, 'en', array() );
	wzfmj_import_specs( $zh_id, $product['zh']['specs'] );
	wzfmj_import_specs( $en_id, $product['en']['specs'] );

	WP_CLI::log(
		sprintf(
			'Imported %s | zh #%d %s | en #%d %s',
			$product['original_id'],
			$zh_id,
			get_permalink( $zh_id ),
			$en_id,
			get_permalink( $en_id )
		)
	);
}

$manifest = wzfmj_import_manifest();
$order    = 10;

foreach ( $manifest['products'] as $product ) {
	wzfmj_import_product( $product, $order );
	$order += 10;
}

flush_rewrite_rules();
WP_CLI::success( sprintf( 'Imported %d bilingual product records from %s.', count( $manifest['products'] ), $manifest['source'] ) );
