<?php
/**
 * About page template.
 *
 * Template Name: 关于五子方
 * Template Post Type: page
 *
 * @package WZFMJ
 */

get_header();
?>
<main id="top" class="site-main page-main">
	<section class="page-hero section-shell">
		<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'about_eyebrow' ) ); ?></span></p>
		<h1><?php echo wp_kses_post( wzfmj_t( 'about_title' ) ); ?></h1>
		<p class="page-intro"><?php echo esc_html( wzfmj_t( 'about_description' ) ); ?></p>
	</section>
	<section class="about-section section-shell page-about-section">
		<div class="about-visual">
			<div class="about-card about-card-back"><span class="about-card-number">A—01</span><span class="about-card-mark">G</span></div>
			<div class="about-card about-card-front"><span class="about-card-label"><?php echo esc_html( wzfmj_t( 'about_card_label' ) ); ?></span><span class="about-card-lines"></span><span class="about-card-year">2010 — <?php echo esc_html( gmdate( 'Y' ) ); ?></span></div>
			<div class="about-stamp"><strong>GOFINE</strong><span>ABRASIVES</span></div>
		</div>
		<div class="about-copy entry-content">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<?php the_content(); ?>
			<?php endwhile; ?>
			<p><?php echo esc_html( wzfmj_t( 'about_description_2' ) ); ?></p>
			<a class="text-link" href="<?php echo esc_url( wzfmj_inquiry_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'contact_button' ) ); ?></span><span aria-hidden="true">↗</span></a>
		</div>
	</section>
</main>
<?php
get_footer();
