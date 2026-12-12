<?php
/**
 * Single product template.
 *
 * @package WZFMJ
 */

get_header();
?>
<main id="top" class="site-main product-detail-page">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php
		$post_id   = get_the_ID();
		$terms     = get_the_terms( $post_id, 'product_category' );
		$primary   = is_array( $terms ) && ! empty( $terms ) ? $terms[0] : null;
		$specs     = wzfmj_product_specs( $post_id );
		$model     = wzfmj_pods_field( $post_id, 'model' );
		$summary   = get_the_excerpt( $post_id );
		$visual    = wzfmj_product_visual_class( $post_id );
		$content   = get_the_content();

		if ( ! $summary ) {
			$summary = wzfmj_excerpt( $content, 140 );
		}
		?>
		<section class="product-detail-hero section-shell">
			<div class="product-detail-copy">
				<nav class="breadcrumbs" aria-label="<?php echo esc_attr( 'zh' === wzfmj_lang() ? '面包屑' : 'Breadcrumb' ); ?>">
					<a href="<?php echo esc_url( wzfmj_products_url() ); ?>"><?php echo esc_html( wzfmj_t( 'nav_products' ) ); ?></a>
					<?php if ( $primary ) : ?>
						<span aria-hidden="true">/</span>
						<?php $primary_link = get_term_link( $primary ); ?>
						<a href="<?php echo esc_url( is_wp_error( $primary_link ) ? wzfmj_products_url() : $primary_link ); ?>"><?php echo esc_html( $primary->name ); ?></a>
					<?php endif; ?>
				</nav>
				<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( $primary ? $primary->name : wzfmj_t( 'nav_products' ) ); ?></span></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( $model ) : ?>
					<p class="product-detail-model"><span><?php echo esc_html( wzfmj_t( 'product_model' ) ); ?></span><strong><?php echo esc_html( $model ); ?></strong></p>
				<?php endif; ?>
				<p class="product-detail-summary"><?php echo esc_html( $summary ); ?></p>
				<div class="hero-actions">
					<a class="button button-dark" href="<?php echo esc_url( wzfmj_inquiry_url( $post_id ) ); ?>"><span><?php echo esc_html( wzfmj_t( 'product_inquiry' ) ); ?></span><span aria-hidden="true">↗</span></a>
					<a class="text-link" href="<?php echo esc_url( wzfmj_products_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'product_back' ) ); ?></span><span aria-hidden="true">←</span></a>
				</div>
			</div>
			<div class="product-detail-visual product-visual-<?php echo esc_attr( $visual ); ?>">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
				<?php else : ?>
					<span class="product-shape"></span>
					<span class="product-grain"></span>
					<span class="product-visual-word">GOFINE</span>
				<?php endif; ?>
			</div>
		</section>

		<section class="product-detail-body section-shell">
			<div class="product-detail-content entry-content">
				<?php if ( $content ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<p><?php echo esc_html( wzfmj_t( 'product_no_content' ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $specs ) ) : ?>
				<aside class="product-specs">
					<h2><?php echo esc_html( wzfmj_t( 'product_specs' ) ); ?></h2>
					<dl>
						<?php foreach ( $specs as $label => $value ) : ?>
							<div class="product-spec-row">
								<dt><?php echo esc_html( $label ); ?></dt>
								<dd><?php echo nl2br( esc_html( $value ) ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				</aside>
			<?php endif; ?>
		</section>

		<?php
		if ( $primary ) {
			$related_query = new WP_Query(
				array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'posts_per_page' => 3,
					'post__not_in'   => array( $post_id ),
					'tax_query'      => array(
						array(
							'taxonomy' => 'product_category',
							'field'    => 'term_id',
							'terms'    => $primary->term_id,
						),
					),
				)
			);
		}
		?>
		<?php if ( ! empty( $related_query ) && $related_query->have_posts() ) : ?>
			<section class="related-products section-shell">
				<div class="section-heading">
					<div>
						<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'product_related' ) ); ?></span></p>
						<h2><?php echo esc_html( wzfmj_t( 'product_related' ) ); ?></h2>
					</div>
				</div>
				<div class="product-grid product-grid-three">
					<?php $related_index = 1; ?>
					<?php while ( $related_query->have_posts() ) : ?>
						<?php $related_query->the_post(); ?>
						<?php wzfmj_product_card( get_the_ID(), $related_index ); ?>
						<?php ++$related_index; ?>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
