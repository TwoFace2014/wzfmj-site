<?php
/**
 * Site header.
 *
 * @package WZFMJ
 */

$language_links = wzfmj_language_links();
$current_lang   = wzfmj_lang();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#f5f5f2">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#top"><?php echo esc_html( 'zh' === $current_lang ? '跳到主要内容' : 'Skip to content' ); ?></a>

<header class="site-header">
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( 'zh' === $current_lang ? '五子方首页' : 'Gofine home' ); ?>">
		<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/logo.png' ); ?>" width="192" height="74" alt="上海五子方磨具有限公司 · GOFINE ABRASIVES">
	</a>
	<button class="menu-toggle" type="button" aria-label="<?php echo esc_attr( wzfmj_t( 'menu_open' ) ); ?>" aria-expanded="false" aria-controls="primary-navigation">
		<span></span><span></span>
	</button>
	<nav class="main-nav" id="primary-navigation" aria-label="<?php echo esc_attr( 'zh' === $current_lang ? '主导航' : 'Primary navigation' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'main-nav-list',
				'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
				'fallback_cb'    => 'wzfmj_nav_fallback',
				'depth'          => 1,
			)
		);
		?>
	</nav>
	<div class="header-actions">
		<?php if ( ! empty( $language_links ) ) : ?>
			<div class="language-switch" aria-label="<?php echo esc_attr( wzfmj_t( 'language_switch_label' ) ); ?>">
				<?php foreach ( $language_links as $slug => $language ) : ?>
					<?php
					$is_current = ! empty( $language['current_lang'] );
					$label      = 'en' === $slug ? 'EN' : '中';
					?>
					<a class="language-link<?php echo $is_current ? ' is-current' : ''; ?>" href="<?php echo esc_url( $language['url'] ); ?>" hreflang="<?php echo esc_attr( $slug ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
					<?php if ( $slug !== array_key_last( $language_links ) ) : ?>
						<span class="language-separator" aria-hidden="true">/</span>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<a class="header-cta" href="<?php echo esc_url( wzfmj_contact_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'nav_quote' ) ); ?></span><span aria-hidden="true">↗</span></a>
	</div>
</header>
