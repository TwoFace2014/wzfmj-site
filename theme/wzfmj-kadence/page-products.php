<?php
/**
 * Product landing page template.
 *
 * Template Name: 产品中心
 * Template Post Type: page
 *
 * @package WZFMJ
 */

get_header();
get_template_part( 'template-parts/product-listing', null, array( 'term' => null ) );
get_footer();
