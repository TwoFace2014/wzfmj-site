<?php
/**
 * Product category archive.
 *
 * @package WZFMJ
 */

get_header();
$term = get_queried_object();
get_template_part( 'template-parts/product-listing', null, array( 'term' => $term instanceof WP_Term ? $term : null ) );
get_footer();
