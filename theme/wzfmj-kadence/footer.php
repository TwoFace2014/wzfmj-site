<?php
/**
 * Site footer.
 *
 * @package WZFMJ
 */
?>
<footer class="site-footer">
	<div class="footer-main section-shell">
		<a class="brand brand-footer" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( 'zh' === wzfmj_lang() ? '五子方首页' : 'Gofine home' ); ?>">
			<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/bottom-logo.png' ); ?>" width="180" height="54" alt="上海五子方磨具有限公司 · GOFINE ABRASIVES">
		</a>
		<p><?php echo esc_html( wzfmj_t( 'footer_statement' ) ); ?></p>
		<div class="footer-nav"><?php wzfmj_footer_nav(); ?></div>
	</div>
	<div class="footer-bottom section-shell">
		<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> 上海五子方磨具有限公司</span>
		<span><?php echo esc_html( wzfmj_t( 'footer_rights' ) ); ?></span>
		<span class="footer-note">沪ICP备12004856号-2</span>
		<a href="https://beian.miit.gov.cn" target="_blank" rel="noreferrer"><?php echo esc_html( 'zh' === wzfmj_lang() ? '备案信息' : 'Registration' ); ?></a>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
