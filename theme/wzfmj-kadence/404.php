<?php
/**
 * Not found template.
 *
 * @package WZFMJ
 */

get_header();
?>
<main id="top" class="site-main page-main">
	<section class="page-hero section-shell">
		<p class="eyebrow"><span class="eyebrow-line"></span><span>404</span></p>
		<h1><?php echo esc_html( wzfmj_t( 'page_not_found_title' ) ); ?></h1>
		<p class="page-intro"><?php echo esc_html( wzfmj_t( 'page_not_found_text' ) ); ?></p>
		<div class="hero-actions">
			<a class="button button-dark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php echo esc_html( wzfmj_t( 'back_home' ) ); ?></span><span aria-hidden="true">↗</span></a>
			<a class="text-link" href="<?php echo esc_url( wzfmj_contact_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'nav_contact' ) ); ?></span><span aria-hidden="true">→</span></a>
		</div>
	</section>
</main>
<?php
get_footer();
