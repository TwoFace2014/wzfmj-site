<?php
/**
 * Applications page template.
 *
 * Template Name: 应用方案
 * Template Post Type: page
 *
 * @package WZFMJ
 */

get_header();
$applications = array(
	array( wzfmj_t( 'app_metal' ), wzfmj_t( 'app_metal_desc' ) ),
	array( wzfmj_t( 'app_coating' ), wzfmj_t( 'app_coating_desc' ) ),
	array( wzfmj_t( 'app_auto' ), wzfmj_t( 'app_auto_desc' ) ),
	array( wzfmj_t( 'app_automation' ), wzfmj_t( 'app_automation_desc' ) ),
);
?>
<main id="top" class="site-main page-main">
	<section class="page-hero section-shell">
		<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'applications_eyebrow' ) ); ?></span></p>
		<h1><?php echo wp_kses_post( wzfmj_t( 'applications_title' ) ); ?></h1>
		<p class="page-intro"><?php echo esc_html( wzfmj_t( 'applications_intro' ) ); ?></p>
	</section>
	<section class="content-section section-shell">
		<div class="application-page-list">
			<?php foreach ( $applications as $index => $application ) : ?>
				<article class="application-page-card">
					<span class="application-index"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
					<div>
						<h2><?php echo esc_html( $application[0] ); ?></h2>
						<p><?php echo esc_html( $application[1] ); ?></p>
					</div>
					<a class="text-link" href="<?php echo esc_url( wzfmj_inquiry_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'application_cta' ) ); ?></span><span aria-hidden="true">↗</span></a>
				</article>
			<?php endforeach; ?>
		</div>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="page-content entry-content"><?php the_content(); ?></div>
			<?php endif; ?>
		<?php endwhile; ?>
	</section>
</main>
<?php
get_footer();
