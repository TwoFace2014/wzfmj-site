<?php
/**
 * Generic page template.
 *
 * @package WZFMJ
 */

get_header();
?>
<main id="top" class="site-main page-main">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<section class="page-hero section-shell">
			<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( 'zh' === wzfmj_lang() ? '五子方' : 'Gofine' ); ?></span></p>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="page-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</section>
		<section class="page-content section-shell entry-content">
			<?php the_content(); ?>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
