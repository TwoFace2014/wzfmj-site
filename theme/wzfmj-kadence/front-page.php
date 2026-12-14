<?php
/**
 * Front page.
 *
 * @package WZFMJ
 */

get_header();

$categories = array_slice( wzfmj_top_product_categories(), 0, 4 );
?>
<main id="top" class="site-main">
	<section class="hero section-shell">
		<div class="hero-copy">
			<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'hero_eyebrow' ) ); ?></span></p>
			<h1><?php echo wp_kses_post( wzfmj_t( 'hero_title' ) ); ?></h1>
			<p class="hero-description"><?php echo esc_html( wzfmj_t( 'hero_description' ) ); ?></p>
			<div class="hero-actions">
				<a class="button button-dark" href="<?php echo esc_url( wzfmj_products_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'hero_primary' ) ); ?></span><span aria-hidden="true">↗</span></a>
				<a class="text-link" href="<?php echo esc_url( wzfmj_page_url( 'applications' ) ); ?>"><span><?php echo esc_html( wzfmj_t( 'hero_secondary' ) ); ?></span><span aria-hidden="true">↓</span></a>
			</div>
			<div class="hero-footnote"><span class="status-dot"></span><span><?php echo esc_html( wzfmj_t( 'hero_footnote' ) ); ?></span></div>
		</div>
		<div class="hero-visual" aria-label="<?php echo esc_attr( 'zh' === wzfmj_lang() ? '工业研磨材料展示' : 'Industrial abrasive materials' ); ?>">
			<div class="visual-grid"></div>
			<div class="hero-orbit orbit-one"></div>
			<div class="hero-orbit orbit-two"></div>
			<div class="belt-loop"><div class="belt-inner"><span>GOFINE · ABRASIVE BELT · </span></div></div>
			<div class="visual-disc disc-large"><span></span></div>
			<div class="visual-disc disc-small"><span></span></div>
			<div class="visual-caption"><span>01 / 04</span><strong><?php echo esc_html( wzfmj_t( 'visual_caption' ) ); ?></strong></div>
			<div class="visual-label"><span class="label-dot"></span><span><?php echo esc_html( wzfmj_t( 'visual_label' ) ); ?></span></div>
		</div>
		<div class="hero-side-note" aria-hidden="true">SURFACE · PROCESS · PERFORMANCE</div>
	</section>

	<section class="proof-strip" aria-label="<?php echo esc_attr( 'zh' === wzfmj_lang() ? '公司优势' : 'Company strengths' ); ?>">
		<div class="proof-inner">
			<p><?php echo esc_html( wzfmj_t( 'proof_intro' ) ); ?></p>
			<div class="proof-item"><strong>2010</strong><span><?php echo esc_html( wzfmj_t( 'proof_founded' ) ); ?></span></div>
			<div class="proof-item"><strong><?php echo wp_kses_post( wzfmj_t( 'proof_capacity_value' ) ); ?></strong><span><?php echo esc_html( wzfmj_t( 'proof_capacity' ) ); ?></span></div>
			<div class="proof-item"><strong><?php echo wp_kses_post( wzfmj_t( 'proof_range_value' ) ); ?></strong><span><?php echo esc_html( wzfmj_t( 'proof_range' ) ); ?></span></div>
			<div class="proof-note"><?php echo esc_html( wzfmj_t( 'proof_note' ) ); ?></div>
		</div>
	</section>

	<section class="live-section section-shell" aria-labelledby="home-live-title">
		<a class="live-card" href="<?php echo esc_url( wzfmj_live_url() ); ?>" target="_blank" rel="noopener noreferrer">
			<div class="live-copy">
				<p class="eyebrow eyebrow-light"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'live_eyebrow' ) ); ?></span></p>
				<h2 id="home-live-title"><?php echo wp_kses_post( wzfmj_t( 'live_title' ) ); ?></h2>
				<p class="live-description"><?php echo esc_html( wzfmj_t( 'live_description' ) ); ?></p>
			</div>
			<div class="live-action">
				<span class="live-badge"><span class="live-badge-dot" aria-hidden="true"></span><span>LIVE</span></span>
				<span class="button button-light live-button"><span><?php echo esc_html( wzfmj_t( 'live_cta' ) ); ?></span><span aria-hidden="true">↗</span></span>
				<span class="live-note"><?php echo esc_html( wzfmj_t( 'live_note' ) ); ?></span>
			</div>
		</a>
	</section>

	<section class="content-section products-section section-shell" id="products">
		<div class="section-heading">
			<div>
				<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'products_eyebrow' ) ); ?></span></p>
				<h2><?php echo wp_kses_post( wzfmj_t( 'products_title' ) ); ?></h2>
			</div>
			<p class="section-intro"><?php echo esc_html( wzfmj_t( 'products_intro' ) ); ?></p>
		</div>
		<?php if ( ! empty( $categories ) ) : ?>
			<div class="product-grid">
				<?php foreach ( $categories as $index => $category ) : ?>
					<?php wzfmj_category_card( $category, $index + 1 ); ?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="content-empty">
				<strong><?php echo esc_html( wzfmj_t( 'products_empty_title' ) ); ?></strong>
				<p><?php echo esc_html( wzfmj_t( 'products_empty_text' ) ); ?></p>
				<a class="button button-dark" href="<?php echo esc_url( wzfmj_inquiry_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'products_contact' ) ); ?></span><span aria-hidden="true">↗</span></a>
			</div>
		<?php endif; ?>
		<div class="product-bottom"><span><?php echo esc_html( wzfmj_t( 'product_hint' ) ); ?></span><a href="<?php echo esc_url( wzfmj_inquiry_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'product_ask' ) ); ?></span><span aria-hidden="true">↗</span></a></div>
	</section>

	<section class="application-section" id="applications">
		<div class="application-inner section-shell">
			<div class="application-heading">
				<p class="eyebrow eyebrow-light"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'applications_eyebrow' ) ); ?></span></p>
				<h2><?php echo wp_kses_post( wzfmj_t( 'applications_title' ) ); ?></h2>
				<p><?php echo esc_html( wzfmj_t( 'applications_intro' ) ); ?></p>
				<a class="button button-light" href="<?php echo esc_url( wzfmj_page_url( 'applications' ) ); ?>"><span><?php echo esc_html( wzfmj_t( 'application_cta' ) ); ?></span><span aria-hidden="true">↗</span></a>
			</div>
			<div class="application-list">
				<a class="application-card" href="<?php echo esc_url( wzfmj_page_url( 'applications' ) ); ?>"><span class="application-index">01</span><span class="application-content"><strong><?php echo esc_html( wzfmj_t( 'app_metal' ) ); ?></strong><small><?php echo esc_html( wzfmj_t( 'app_metal_desc' ) ); ?></small></span><span class="application-arrow">↗</span><span class="application-texture texture-metal"></span></a>
				<a class="application-card" href="<?php echo esc_url( wzfmj_page_url( 'applications' ) ); ?>"><span class="application-index">02</span><span class="application-content"><strong><?php echo esc_html( wzfmj_t( 'app_coating' ) ); ?></strong><small><?php echo esc_html( wzfmj_t( 'app_coating_desc' ) ); ?></small></span><span class="application-arrow">↗</span><span class="application-texture texture-coating"></span></a>
				<a class="application-card" href="<?php echo esc_url( wzfmj_page_url( 'applications' ) ); ?>"><span class="application-index">03</span><span class="application-content"><strong><?php echo esc_html( wzfmj_t( 'app_auto' ) ); ?></strong><small><?php echo esc_html( wzfmj_t( 'app_auto_desc' ) ); ?></small></span><span class="application-arrow">↗</span><span class="application-texture texture-auto"></span></a>
				<a class="application-card" href="<?php echo esc_url( wzfmj_page_url( 'applications' ) ); ?>"><span class="application-index">04</span><span class="application-content"><strong><?php echo esc_html( wzfmj_t( 'app_automation' ) ); ?></strong><small><?php echo esc_html( wzfmj_t( 'app_automation_desc' ) ); ?></small></span><span class="application-arrow">↗</span><span class="application-texture texture-automation"></span></a>
			</div>
			<div class="application-mark" aria-hidden="true">GF</div>
		</div>
	</section>

	<section class="about-section section-shell" id="about">
		<div class="about-visual">
			<div class="about-card about-card-back"><span class="about-card-number">A—01</span><span class="about-card-mark">G</span></div>
			<div class="about-card about-card-front"><span class="about-card-label"><?php echo esc_html( wzfmj_t( 'about_card_label' ) ); ?></span><span class="about-card-lines"></span><span class="about-card-year">2010 — <?php echo esc_html( gmdate( 'Y' ) ); ?></span></div>
			<div class="about-stamp"><strong>GOFINE</strong><span>ABRASIVES</span></div>
		</div>
		<div class="about-copy">
			<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'about_eyebrow' ) ); ?></span></p>
			<h2><?php echo wp_kses_post( wzfmj_t( 'about_title' ) ); ?></h2>
			<p><?php echo esc_html( wzfmj_t( 'about_description' ) ); ?></p>
			<p><?php echo esc_html( wzfmj_t( 'about_description_2' ) ); ?></p>
			<a class="text-link" href="<?php echo esc_url( wzfmj_page_url( 'about' ) ); ?>"><span><?php echo esc_html( wzfmj_t( 'about_cta' ) ); ?></span><span aria-hidden="true">↗</span></a>
		</div>
	</section>

	<section class="contact-section" id="contact">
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
				<a class="button button-orange" href="<?php echo esc_url( wzfmj_inquiry_url() ); ?>"><span><?php echo esc_html( wzfmj_t( 'contact_button' ) ); ?></span><span aria-hidden="true">↗</span></a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
