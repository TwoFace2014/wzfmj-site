<?php
/**
 * Product post type archive.
 *
 * @package WZFMJ
 */

get_header();
get_template_part( 'template-parts/product-listing', null, array( 'term' => null ) );
get_footer();
