<?php
/**
 * Front-end helpers.
 *
 * @package WZFMJ
 */

/**
 * Return the current site language slug.
 *
 * @return string
 */
function wzfmj_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
		if ( 'en' === $lang ) {
			return 'en';
		}
	}

	return 'zh';
}

/**
 * Return a page URL in the current language.
 *
 * @param string $slug Page slug.
 * @return string
 */
function wzfmj_page_url( $slug ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );

	if ( ! $page ) {
		return home_url( '/' );
	}

	$page_id = $page->ID;
	if ( function_exists( 'pll_get_post' ) ) {
		$translated = pll_get_post( $page_id );
		if ( $translated ) {
			$page_id = $translated;
		}
	}

	$url = get_permalink( $page_id );
	return $url ? $url : home_url( '/' );
}

/**
 * Return the contact page URL.
 *
 * @return string
 */
function wzfmj_contact_url() {
	return wzfmj_page_url( 'contact' );
}

/**
 * Return the products page URL.
 *
 * @return string
 */
function wzfmj_products_url() {
	return wzfmj_page_url( 'products' );
}

/**
 * Return the Alibaba.com product live session URL.
 *
 * @return string
 */
function wzfmj_live_url() {
	return 'https://www.alibaba.com/live/expert-is-online-to-answer-all_f43cd9b9-25ae-4bd5-8907-67766fc0e715.html?referrer=copylink&from=share';
}

/**
 * Return top-level product categories for the current language.
 *
 * @param bool $hide_empty Whether to hide empty categories.
 * @return WP_Term[]
 */
function wzfmj_top_product_categories( $hide_empty = false ) {
	$args = array(
		'taxonomy'   => 'product_category',
		'parent'     => 0,
		'hide_empty' => $hide_empty,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	);

	if ( function_exists( 'pll_current_language' ) ) {
		$args['lang'] = wzfmj_lang();
	}

	$terms = get_terms( $args );
	return is_array( $terms ) ? $terms : array();
}

/**
 * Return child categories for a term.
 *
 * @param int $parent_id Parent term ID.
 * @return WP_Term[]
 */
function wzfmj_child_product_categories( $parent_id ) {
	$args = array(
		'taxonomy'   => 'product_category',
		'parent'     => (int) $parent_id,
		'hide_empty' => false,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	);

	if ( function_exists( 'pll_current_language' ) ) {
		$args['lang'] = wzfmj_lang();
	}

	$terms = get_terms( $args );
	return is_array( $terms ) ? $terms : array();
}

/**
 * Map a category slug to the placeholder visual used by the front end.
 *
 * @param string $slug Term slug.
 * @return string
 */
function wzfmj_visual_for_slug( $slug ) {
	$map = array(
		'abrasive-belts'  => 'belt',
		'belts'           => 'belt',
		'hard-cloth'      => 'belt',
		'soft-cloth'      => 'belt',
		'paper-belts'     => 'belt',
		'abrasive-discs'  => 'disc',
		'discs'           => 'disc',
		'discs-sheets'    => 'disc',
		'hook-loop'       => 'disc',
		'psa'             => 'disc',
		'other-discs'     => 'disc',
		'dry-sanding'     => 'disc',
		'wet-sanding'     => 'disc',
		'flap-discs'      => 'flap',
		'flap'            => 'flap',
		'flap-wheels'     => 'flap',
		'fiber-discs'     => 'flap',
		'cloth-discs'     => 'flap',
		'nonwoven'        => 'nonwoven',
		'industrial-pads' => 'nonwoven',
	);

	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'belt';
}

/**
 * Return the visual class for a product category term.
 *
 * @param WP_Term|null $term Term object.
 * @return string
 */
function wzfmj_term_visual_class( $term ) {
	if ( ! $term instanceof WP_Term ) {
		return 'belt';
	}

	$visual = wzfmj_visual_for_slug( $term->slug );
	if ( 'belt' === $visual && $term->parent ) {
		$parent = get_term( $term->parent, 'product_category' );
		if ( $parent instanceof WP_Term ) {
			$visual = wzfmj_visual_for_slug( $parent->slug );
		}
	}

	return $visual;
}

/**
 * Return the visual class for a product.
 *
 * @param int $post_id Product ID.
 * @return string
 */
function wzfmj_product_visual_class( $post_id ) {
	$terms = get_the_terms( $post_id, 'product_category' );
	if ( is_array( $terms ) && ! empty( $terms ) ) {
		return wzfmj_term_visual_class( $terms[0] );
	}

	return 'belt';
}

/**
 * Get a Pods field with a post meta fallback.
 *
 * @param int    $post_id Post ID.
 * @param string $field Field name.
 * @return mixed
 */
function wzfmj_pods_field( $post_id, $field ) {
	if ( function_exists( 'pods' ) ) {
		$pod = pods( 'product', $post_id );
		if ( $pod && $pod->exists() ) {
			$value = $pod->field( $field );
			if ( ! empty( $value ) ) {
				return $value;
			}
		}
	}

	return get_post_meta( $post_id, $field, true );
}

/**
 * Build a short plain-text excerpt that also works for Chinese text.
 *
 * @param string $text   Source text.
 * @param int    $length Maximum characters.
 * @return string
 */
function wzfmj_excerpt( $text, $length = 90 ) {
	$text = wp_strip_all_tags( (string) $text );
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );

	if ( function_exists( 'mb_strlen' ) && mb_strlen( $text, 'UTF-8' ) > $length ) {
		return mb_substr( $text, 0, $length, 'UTF-8' ) . '…';
	}

	return $text;
}

/**
 * Render a product card.
 *
 * @param int $post_id Product ID.
 * @param int $index   Display index.
 */
function wzfmj_product_card( $post_id, $index = 1 ) {
	$permalink = get_permalink( $post_id );
	$title     = get_the_title( $post_id );
	$model     = wzfmj_pods_field( $post_id, 'model' );
	$excerpt   = get_the_excerpt( $post_id );

	if ( ! $excerpt ) {
		$excerpt = wzfmj_excerpt( get_post_field( 'post_content', $post_id ) );
	}

	if ( ! $model ) {
		$terms = get_the_terms( $post_id, 'product_category' );
		if ( is_array( $terms ) && ! empty( $terms ) ) {
			$model = $terms[0]->name;
		}
	}

	$visual = wzfmj_product_visual_class( $post_id );
	?>
	<article class="product-card">
		<a class="product-visual product-visual-<?php echo esc_attr( $visual ); ?>" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
			<span class="product-visual-index"><?php echo esc_html( sprintf( '%02d', $index ) ); ?></span>
			<?php if ( has_post_thumbnail( $post_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $post_id, 'medium_large', array( 'class' => 'product-photo', 'loading' => 'lazy' ) ); ?>
			<?php else : ?>
				<span class="product-shape"></span>
				<span class="product-grain"></span>
			<?php endif; ?>
			<span class="product-visual-word">GOFINE</span>
		</a>
		<div class="product-details">
			<h3><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a></h3>
			<p><?php echo esc_html( $excerpt ); ?></p>
			<?php if ( $model ) : ?>
				<span class="product-specification"><?php echo esc_html( $model ); ?></span>
			<?php endif; ?>
			<a class="product-link" href="<?php echo esc_url( $permalink ); ?>"><span><?php echo esc_html( wzfmj_t( 'product_details' ) ); ?></span><span aria-hidden="true">↗</span></a>
		</div>
	</article>
	<?php
}

/**
 * Render a category card used on the homepage and product landing page.
 *
 * @param WP_Term $term  Term object.
 * @param int     $index Display index.
 */
function wzfmj_category_card( $term, $index = 1 ) {
	$link     = get_term_link( $term );
	$children = wzfmj_child_product_categories( $term->term_id );
	$spec     = '';

	if ( ! empty( $children ) ) {
		$spec = implode( ' · ', wp_list_pluck( $children, 'name' ) );
	} elseif ( $term->count ) {
		$spec = sprintf( '%d %s', (int) $term->count, wzfmj_t( 'category_count' ) );
	}

	$visual = wzfmj_term_visual_class( $term );
	if ( is_wp_error( $link ) ) {
		$link = wzfmj_products_url();
	}
	?>
	<article class="product-card">
		<a class="product-visual product-visual-<?php echo esc_attr( $visual ); ?>" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( $term->name ); ?>">
			<span class="product-visual-index"><?php echo esc_html( sprintf( '%02d', $index ) ); ?></span>
			<span class="product-shape"></span>
			<span class="product-grain"></span>
			<span class="product-visual-word">GOFINE</span>
		</a>
		<div class="product-details">
			<h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $term->name ); ?></a></h3>
			<p><?php echo esc_html( $term->description ? $term->description : wzfmj_t( 'products_intro' ) ); ?></p>
			<?php if ( $spec ) : ?>
				<span class="product-specification"><?php echo esc_html( $spec ); ?></span>
			<?php endif; ?>
			<a class="product-link" href="<?php echo esc_url( $link ); ?>"><span><?php echo esc_html( wzfmj_t( 'category_view' ) ); ?></span><span aria-hidden="true">↗</span></a>
		</div>
	</article>
	<?php
}

/**
 * Return a product's specification rows.
 *
 * @param int $post_id Product ID.
 * @return array<string,string>
 */
function wzfmj_product_specs( $post_id ) {
	$fields = array(
		'model'              => 'product_model',
		'abrasive'           => 'spec_abrasive',
		'backing'            => 'spec_backing',
		'grit_range'         => 'spec_grit',
		'dimensions'         => 'spec_dimensions',
		'workpiece_material' => 'spec_material',
		'process'            => 'spec_process',
		'packaging'          => 'spec_packaging',
		'highlights'         => 'spec_highlights',
		'applications'       => 'spec_applications',
		'notes'              => 'spec_notes',
	);

	$rows = array();
	foreach ( $fields as $field => $label_key ) {
		$value = wzfmj_pods_field( $post_id, $field );
		if ( is_array( $value ) ) {
			$value = implode( '、', array_filter( array_map( 'strval', $value ) ) );
		}
		$value = trim( (string) $value );
		if ( '' !== $value ) {
			$rows[ wzfmj_t( $label_key ) ] = $value;
		}
	}

	return $rows;
}

/**
 * Return Polylang language links for the language switch.
 *
 * @return array
 */
function wzfmj_language_links() {
	if ( function_exists( 'pll_the_languages' ) ) {
		$links = pll_the_languages(
			array(
				'raw'           => true,
				'hide_if_empty' => 0,
			)
		);

		if ( is_array( $links ) ) {
			return $links;
		}
	}

	return array();
}

/**
 * Fallback navigation when no menu has been assigned.
 */
function wzfmj_nav_fallback() {
	$items = array(
		wzfmj_t( 'nav_products' )     => wzfmj_page_url( 'products' ),
		wzfmj_t( 'nav_applications' ) => wzfmj_page_url( 'applications' ),
		wzfmj_t( 'nav_about' )        => wzfmj_page_url( 'about' ),
		wzfmj_t( 'nav_contact' )      => wzfmj_page_url( 'contact' ),
	);

	echo '<ul class="main-nav-list">';
	foreach ( $items as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Return the footer navigation markup.
 */
function wzfmj_footer_nav() {
	$items = array(
		wzfmj_t( 'nav_products' )     => wzfmj_page_url( 'products' ),
		wzfmj_t( 'nav_applications' ) => wzfmj_page_url( 'applications' ),
		wzfmj_t( 'nav_about' )        => wzfmj_page_url( 'about' ),
		wzfmj_t( 'nav_contact' )      => wzfmj_page_url( 'contact' ),
	);

	foreach ( $items as $label => $url ) {
		echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
	}
}
