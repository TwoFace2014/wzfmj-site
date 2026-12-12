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
				<a class="button button-orange" href="#inquiry"><span><?php echo esc_html( wzfmj_t( 'contact_button' ) ); ?></span><span aria-hidden="true">↓</span></a>
			</div>
		</div>
	</section>
	<section class="inquiry-section" id="inquiry">
		<div class="inquiry-inner section-shell">
			<div class="inquiry-copy">
				<p class="eyebrow"><span class="eyebrow-line"></span><span><?php echo esc_html( wzfmj_t( 'inquiry_eyebrow' ) ); ?></span></p>
				<h2><?php echo wp_kses_post( wzfmj_t( 'inquiry_title' ) ); ?></h2>
				<p><?php echo esc_html( wzfmj_t( 'inquiry_intro' ) ); ?></p>
			</div>
			<div class="inquiry-panel">
				<?php $inquiry_status = wzfmj_inquiry_status(); ?>
				<?php $inquiry_message = wzfmj_inquiry_status_message(); ?>
				<?php if ( $inquiry_message ) : ?>
					<div class="inquiry-status inquiry-status-<?php echo esc_attr( $inquiry_status ); ?>" role="<?php echo 'error' === $inquiry_status ? 'alert' : 'status'; ?>" aria-live="polite">
						<?php echo esc_html( $inquiry_message ); ?>
					</div>
				<?php endif; ?>
				<form class="inquiry-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
					<input type="hidden" name="action" value="wzfmj_inquiry">
					<?php wp_nonce_field( 'wzfmj_inquiry', 'wzfmj_inquiry_nonce', false ); ?>
					<input type="hidden" name="started_at" value="<?php echo esc_attr( (string) time() ); ?>">
					<input type="hidden" name="wzfmj_lang" value="<?php echo esc_attr( wzfmj_lang() ); ?>">
					<div class="inquiry-honeypot" aria-hidden="true">
						<label for="inquiry-website">Website</label>
						<input id="inquiry-website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
					</div>
					<div class="inquiry-fields">
						<div class="inquiry-field">
							<label for="inquiry-name"><?php echo esc_html( wzfmj_t( 'inquiry_name' ) ); ?> <span aria-hidden="true">*</span></label>
							<input id="inquiry-name" type="text" name="name" maxlength="120" autocomplete="name" placeholder="<?php echo esc_attr( wzfmj_t( 'inquiry_name_placeholder' ) ); ?>" required>
						</div>
						<div class="inquiry-field">
							<label for="inquiry-company"><?php echo esc_html( wzfmj_t( 'inquiry_company' ) ); ?></label>
							<input id="inquiry-company" type="text" name="company" maxlength="160" autocomplete="organization" placeholder="<?php echo esc_attr( wzfmj_t( 'inquiry_company_placeholder' ) ); ?>">
						</div>
						<div class="inquiry-field">
							<label for="inquiry-email"><?php echo esc_html( wzfmj_t( 'inquiry_email' ) ); ?> <span aria-hidden="true">*</span></label>
							<input id="inquiry-email" type="email" name="email" maxlength="254" autocomplete="email" placeholder="<?php echo esc_attr( wzfmj_t( 'inquiry_email_placeholder' ) ); ?>" required>
						</div>
						<div class="inquiry-field">
							<label for="inquiry-phone"><?php echo esc_html( wzfmj_t( 'inquiry_phone' ) ); ?></label>
							<input id="inquiry-phone" type="tel" name="phone" maxlength="80" autocomplete="tel" placeholder="<?php echo esc_attr( wzfmj_t( 'inquiry_phone_placeholder' ) ); ?>">
						</div>
						<div class="inquiry-field inquiry-field-wide">
							<label for="inquiry-product"><?php echo esc_html( wzfmj_t( 'inquiry_product' ) ); ?></label>
							<input id="inquiry-product" type="text" name="product" maxlength="200" value="<?php echo esc_attr( wzfmj_inquiry_product_value() ); ?>" placeholder="<?php echo esc_attr( wzfmj_t( 'inquiry_product_placeholder' ) ); ?>">
						</div>
						<div class="inquiry-field inquiry-field-wide">
							<label for="inquiry-message"><?php echo esc_html( wzfmj_t( 'inquiry_message' ) ); ?> <span aria-hidden="true">*</span></label>
							<textarea id="inquiry-message" name="message" rows="6" maxlength="5000" placeholder="<?php echo esc_attr( wzfmj_t( 'inquiry_message_placeholder' ) ); ?>" required></textarea>
						</div>
					</div>
					<div class="inquiry-form-footer">
						<div class="inquiry-form-note">
							<span><?php echo esc_html( wzfmj_t( 'inquiry_required_note' ) ); ?></span>
							<span><?php echo esc_html( wzfmj_t( 'inquiry_privacy' ) ); ?></span>
						</div>
						<button class="button button-dark inquiry-submit" type="submit"><span><?php echo esc_html( wzfmj_t( 'inquiry_submit' ) ); ?></span><span aria-hidden="true">↗</span></button>
					</div>
				</form>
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
