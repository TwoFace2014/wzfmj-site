<?php
/**
 * Fallback template.
 *
 * @package WZFMJ
 */

get_header();
?>
<main id="top" class="site-main page-main">
	<section class="page-hero section-shell">
		<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></p>
		<h1><?php echo esc_html( 'zh' === wzfmj_lang() ? '新闻与动态' : 'News and updates' ); ?></h1>
	</section>
	<section class="page-content section-shell entry-content">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article class="post-summary">
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php echo esc_html( 'zh' === wzfmj_lang() ? '暂时没有内容。' : 'No content yet.' ); ?></p>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
