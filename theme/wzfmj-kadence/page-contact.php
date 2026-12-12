<?php
/**
 * Contact page template.
 *
 * Template Name: 联系我们
 * Template Post Type: page
 *
 * @package WZFMJ
 */

get_header();
?>
<main id="top" class="site-main page-main">
	<section class="page-hero section-shell">
		<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'contact_page_eyebrow' ) ); ?></span></p>
		<h1><?php echo wp_kses_post( wzfmj_t( 'contact_page_title' ) ); ?></h1>
		<p class="page-intro"><?php echo esc_html( wzfmj_t( 'contact_page_intro' ) ); ?></p>
	</section>
	<section class="contact-section contact-page-section">
		<div class="contact-inner section-shell">
			<div class="contact-copy">
				<p class="eyebrow eyebrow-light"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'contact_eyebrow' ) ); ?></span></p>
				<h2><?php echo wp_kses_post( wzfmj_t( 'contact_title' ) ); ?></h2>
				<p><?php echo esc_html( wzfmj_t( 'contact_intro' ) ); ?></p>
				<a class="contact-phone" href="tel:+862169896629"><span><?php echo esc_html( wzfmj_t( 'contact_phone_label' ) ); ?></span><strong>021-6989 6629</strong><span aria-hidden="true">↗</span></a>
			</div>
			<div class="contact-card">
				<div class="contact-card-heading"><strong><?php echo esc_html( wzfmj_t( 'contact_card_title' ) ); ?></strong><span><?php echo esc_html( wzfmj_t( 'contact_card_note' ) ); ?></span></div>
				<div class="contact-details">
					<a href="mailto:272386649@qq.com"><span><?php echo esc_html( wzfmj_t( 'contact_email' ) ); ?></span><strong>272386649@qq.com</strong><span aria-hidden="true">↗</span></a>
					<div><span><?php echo esc_html( wzfmj_t( 'contact_address' ) ); ?></span><strong><?php echo esc_html( wzfmj_t( 'contact_address_value' ) ); ?></strong></div>
				</div>
				<a class="button button-orange" href="mailto:272386649@qq.com?subject=<?php echo esc_attr( rawurlencode( 'zh' === wzfmj_lang() ? '产品咨询' : 'Product enquiry' ) ); ?>"><span><?php echo esc_html( wzfmj_t( 'contact_button' ) ); ?></span><span aria-hidden="true">↗</span></a>
			</div>
		</div>
	</section>
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php if ( trim( get_the_content() ) ) : ?>
			<section class="page-content section-shell entry-content"><?php the_content(); ?></section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
