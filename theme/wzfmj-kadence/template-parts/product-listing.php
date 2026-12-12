<?php
/**
 * Product listing shared by the products page and category archives.
 *
 * @package WZFMJ
 */

$term       = isset( $args['term'] ) && $args['term'] instanceof WP_Term ? $args['term'] : null;
$categories = wzfmj_top_product_categories();
$title      = $term ? $term->name : wzfmj_t( 'products_page_title' );
$intro      = $term && $term->description ? $term->description : wzfmj_t( 'products_page_intro' );

$query_args = array(
	'post_type'      => 'product',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => array(
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	),
);

if ( $term ) {
	$query_args['tax_query'] = array(
		array(
			'taxonomy'         => 'product_category',
			'field'            => 'term_id',
			'terms'            => $term->term_id,
			'include_children' => true,
		),
	);
}

if ( function_exists( 'pll_current_language' ) ) {
	$query_args['lang'] = wzfmj_lang();
}

$product_query = new WP_Query( $query_args );
?>
<main id="top" class="site-main product-listing-page">
	<section class="page-hero product-listing-hero section-shell">
		<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'products_page_eyebrow' ) ); ?></span></p>
		<h1><?php echo esc_html( $title ); ?></h1>
		<p class="page-intro"><?php echo esc_html( $intro ); ?></p>
	</section>

	<section class="content-section product-listing-section section-shell">
		<div class="product-toolbar">
			<div class="filter-list" role="group" aria-label="<?php echo esc_attr( wzfmj_t( 'products_page_eyebrow' ) ); ?>">
				<a class="filter-button<?php echo ! $term ? ' is-active' : ''; ?>" href="<?php echo esc_url( wzfmj_products_url() ); ?>"><?php echo esc_html( wzfmj_t( 'filter_all' ) ); ?></a>
				<?php foreach ( $categories as $category ) : ?>
					<?php $link = get_term_link( $category ); ?>
					<a class="filter-button<?php echo $term && $term->term_id === $category->term_id ? ' is-active' : ''; ?>" href="<?php echo esc_url( is_wp_error( $link ) ? wzfmj_products_url() : $link ); ?>"><?php echo esc_html( $category->name ); ?></a>
				<?php endforeach; ?>
			</div>
			<a class="text-link desktop-only" href="<?php echo esc_url( wzfmj_contact_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'product_help' ) ); ?></span><span aria-hidden="true">↗</span></a>
		</div>

		<?php if ( $product_query->have_posts() ) : ?>
			<div class="product-grid">
				<?php $index = 1; ?>
				<?php while ( $product_query->have_posts() ) : ?>
					<?php $product_query->the_post(); ?>
					<?php wzfmj_product_card( get_the_ID(), $index ); ?>
					<?php ++$index; ?>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<div class="content-empty">
				<strong><?php echo esc_html( wzfmj_t( 'products_empty_title' ) ); ?></strong>
				<p><?php echo esc_html( wzfmj_t( 'products_empty_text' ) ); ?></p>
				<a class="button button-dark" href="<?php echo esc_url( wzfmj_contact_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'products_contact' ) ); ?></span><span aria-hidden="true">↗</span></a>
			</div>
			<?php if ( ! $term && ! empty( $categories ) ) : ?>
				<div class="product-grid category-fallback-grid">
					<?php foreach ( $categories as $index => $category ) : ?>
						<?php wzfmj_category_card( $category, $index + 1 ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<div class="product-bottom">
			<span><?php echo esc_html( wzfmj_t( 'product_hint' ) ); ?></span>
			<a href="<?php echo esc_url( wzfmj_contact_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'product_ask' ) ); ?></span><span aria-hidden="true">↗</span></a>
		</div>
	</section>
</main>
