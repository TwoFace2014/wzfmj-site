<?php
/**
 * Inquiry form handling and private submission records.
 *
 * @package WZFMJ
 */

/**
 * Register the private inquiry post type.
 */
function wzfmj_register_inquiry_post_type() {
	register_post_type(
		'inquiry',
		array(
			'labels'              => array(
				'name'          => '询盘',
				'singular_name' => '询盘',
				'menu_name'     => '询盘',
				'all_items'     => '全部询盘',
				'edit_item'     => '查看询盘',
				'view_item'     => '查看询盘',
				'search_items'  => '搜索询盘',
				'not_found'     => '暂无询盘',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_position'       => 26,
			'menu_icon'           => 'dashicons-email-alt',
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'supports'            => array( 'title', 'editor' ),
			'has_archive'         => false,
			'rewrite'             => false,
		)
	);
}
add_action( 'init', 'wzfmj_register_inquiry_post_type', 5 );

/**
 * Return the inquiry notification recipient.
 *
 * @return string
 */
function wzfmj_inquiry_recipient() {
	$email = get_option( 'wzfmj_inquiry_email' );

	if ( ! is_email( $email ) ) {
		$email = get_option( 'admin_email' );
	}

	return (string) apply_filters( 'wzfmj_inquiry_recipient', $email );
}

/**
 * Return the contact page URL with an optional product prefilled.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function wzfmj_inquiry_url( $product_id = 0 ) {
	$url = wzfmj_contact_url();

	if ( $product_id ) {
		$url = add_query_arg( 'inquiry_product', (int) $product_id, $url );
	}

	return $url . '#inquiry';
}

/**
 * Return the contact page URL for a specific language.
 *
 * @param string $lang Language slug.
 * @return string
 */
function wzfmj_inquiry_page_url( $lang = '' ) {
	if ( ! $lang || $lang === wzfmj_lang() ) {
		return wzfmj_contact_url();
	}

	$page = get_page_by_path( 'contact', OBJECT, 'page' );
	if ( $page instanceof WP_Post && function_exists( 'pll_get_post' ) ) {
		$translated = pll_get_post( $page->ID, $lang );
		if ( $translated ) {
			$url = get_permalink( $translated );
			if ( $url ) {
				return $url;
			}
		}
	}

	return wzfmj_contact_url();
}

/**
 * Return the product label used to prefill the form.
 *
 * @return string
 */
function wzfmj_inquiry_product_value() {
	$product_id = isset( $_GET['inquiry_product'] ) ? absint( wp_unslash( $_GET['inquiry_product'] ) ) : 0;

	if ( ! $product_id || 'product' !== get_post_type( $product_id ) ) {
		return '';
	}

	$title = get_the_title( $product_id );
	$model = wzfmj_pods_field( $product_id, 'model' );

	if ( ! $title ) {
		return '';
	}

	return $model ? sprintf( '%s (%s)', $title, $model ) : $title;
}

/**
 * Return the current inquiry status from the query string.
 *
 * @return string
 */
function wzfmj_inquiry_status() {
	$status = isset( $_GET['inquiry'] ) ? sanitize_key( wp_unslash( $_GET['inquiry'] ) ) : '';
	return in_array( $status, array( 'success', 'error' ), true ) ? $status : '';
}

/**
 * Return a user-facing message for the current inquiry status.
 *
 * @return string
 */
function wzfmj_inquiry_status_message() {
	$status = wzfmj_inquiry_status();

	if ( 'success' === $status ) {
		return wzfmj_t( 'inquiry_success' );
	}

	if ( 'error' !== $status ) {
		return '';
	}

	$reason = isset( $_GET['reason'] ) ? sanitize_key( wp_unslash( $_GET['reason'] ) ) : '';
	$map    = array(
		'required'    => 'inquiry_error_required',
		'email'       => 'inquiry_error_email',
		'spam'        => 'inquiry_error_spam',
		'rate'        => 'inquiry_error_rate',
		'nonce'       => 'inquiry_error_nonce',
		'save'        => 'inquiry_error_generic',
	);

	return isset( $map[ $reason ] ) ? wzfmj_t( $map[ $reason ] ) : wzfmj_t( 'inquiry_error_generic' );
}

/**
 * Redirect back to the inquiry form with a status.
 *
 * @param string $status Status slug.
 * @param string $reason Optional reason slug.
 * @param string $lang   Language slug.
 */
function wzfmj_inquiry_redirect( $status, $reason = '', $lang = '' ) {
	$args = array( 'inquiry' => $status );

	if ( $reason ) {
		$args['reason'] = $reason;
	}

	wp_safe_redirect( add_query_arg( $args, wzfmj_inquiry_page_url( $lang ) ) . '#inquiry' );
	exit;
}

/**
 * Process an inquiry form submission.
 */
function wzfmj_handle_inquiry() {
	$nonce = isset( $_POST['wzfmj_inquiry_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['wzfmj_inquiry_nonce'] ) ) : '';
	$lang  = isset( $_POST['wzfmj_lang'] ) ? sanitize_key( wp_unslash( $_POST['wzfmj_lang'] ) ) : 'zh';
	$lang  = in_array( $lang, array( 'zh', 'en' ), true ) ? $lang : 'zh';

	if ( ! wp_verify_nonce( $nonce, 'wzfmj_inquiry' ) ) {
		wzfmj_inquiry_redirect( 'error', 'nonce', $lang );
	}

	if ( ! empty( $_POST['website'] ) ) {
		wzfmj_inquiry_redirect( 'error', 'spam', $lang );
	}

	$started_at = isset( $_POST['started_at'] ) ? absint( wp_unslash( $_POST['started_at'] ) ) : 0;
	if ( $started_at && ( ( time() - $started_at ) < 2 || ( time() - $started_at ) > 7200 ) ) {
		wzfmj_inquiry_redirect( 'error', 'spam', $lang );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$company = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$product = isset( $_POST['product'] ) ? sanitize_text_field( wp_unslash( $_POST['product'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$name    = mb_substr( $name, 0, 120 );
	$company = mb_substr( $company, 0, 160 );
	$phone   = mb_substr( $phone, 0, 80 );
	$product = mb_substr( $product, 0, 200 );
	$message = mb_substr( $message, 0, 5000 );

	if ( '' === $name || '' === $message ) {
		wzfmj_inquiry_redirect( 'error', 'required', $lang );
	}

	if ( ! is_email( $email ) ) {
		wzfmj_inquiry_redirect( 'error', 'email', $lang );
	}

	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rate_key = 'wzfmj_inquiry_' . md5( $ip );

	if ( $ip && get_transient( $rate_key ) ) {
		wzfmj_inquiry_redirect( 'error', 'rate', $lang );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'inquiry',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s - %s', $name, current_time( 'Y-m-d H:i' ) ),
			'post_content' => $message,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wzfmj_inquiry_redirect( 'error', 'save', $lang );
	}

	$meta = array(
		'_wzfmj_inquiry_name'    => $name,
		'_wzfmj_inquiry_company' => $company,
		'_wzfmj_inquiry_email'   => $email,
		'_wzfmj_inquiry_phone'   => $phone,
		'_wzfmj_inquiry_product' => $product,
		'_wzfmj_inquiry_lang'    => $lang,
		'_wzfmj_inquiry_ip_hash' => $ip ? wp_hash( $ip ) : '',
	);

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	$subject = ( 'en' === $lang ? 'Website enquiry' : '网站询盘' ) . ' - ' . $name;
	$body    = implode(
		"\n",
		array(
			'Name: ' . $name,
			'Company: ' . $company,
			'Email: ' . $email,
			'Phone / WeChat: ' . $phone,
			'Product: ' . $product,
			'Language: ' . $lang,
			'',
			$message,
			'',
			'Edit: ' . admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' ),
		)
	);
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );

	if ( is_email( $email ) ) {
		$headers[] = sprintf( 'Reply-To: %s <%s>', $name, $email );
	}

	$sent = wp_mail( wzfmj_inquiry_recipient(), $subject, $body, $headers );
	update_post_meta( $post_id, '_wzfmj_inquiry_mail_sent', $sent ? '1' : '0' );

	if ( $ip ) {
		set_transient( $rate_key, 1, 30 );
	}

	wzfmj_inquiry_redirect( 'success', '', $lang );
}
add_action( 'admin_post_nopriv_wzfmj_inquiry', 'wzfmj_handle_inquiry' );
add_action( 'admin_post_wzfmj_inquiry', 'wzfmj_handle_inquiry' );

/**
 * Register the inquiry notification settings.
 */
function wzfmj_inquiry_register_settings() {
	register_setting(
		'wzfmj_inquiry_settings',
		'wzfmj_inquiry_email',
		array(
			'type'              => 'string',
			'default'           => '',
			'sanitize_callback' => 'wzfmj_inquiry_sanitize_email',
		)
	);

	add_settings_section(
		'wzfmj_inquiry_notifications',
		'邮件通知',
		'wzfmj_inquiry_notifications_intro',
		'wzfmj-inquiry-settings'
	);

	add_settings_field(
		'wzfmj_inquiry_email',
		'接收询盘的邮箱',
		'wzfmj_inquiry_email_field',
		'wzfmj-inquiry-settings',
		'wzfmj_inquiry_notifications'
	);
}
add_action( 'admin_init', 'wzfmj_inquiry_register_settings' );

/**
 * Sanitize the inquiry notification email.
 *
 * @param string $value Submitted value.
 * @return string
 */
function wzfmj_inquiry_sanitize_email( $value ) {
	$value = trim( (string) $value );
	$email = sanitize_email( $value );

	if ( '' !== $value && ! is_email( $email ) ) {
		add_settings_error( 'wzfmj_inquiry_email', 'invalid_email', '请输入有效的电子邮箱地址。', 'error' );
		return (string) get_option( 'wzfmj_inquiry_email', '' );
	}

	return $email;
}

/**
 * Print the notification settings introduction.
 */
function wzfmj_inquiry_notifications_intro() {
	echo '<p>新询盘会保存在“询盘”后台列表，并尝试通过 <code>wp_mail()</code> 发送通知。是否真正送达取决于正式服务器的邮件发送配置。</p>';
}

/**
 * Render the inquiry notification email field.
 */
function wzfmj_inquiry_email_field() {
	$value       = (string) get_option( 'wzfmj_inquiry_email', '' );
	$recipient   = wzfmj_inquiry_recipient();
	$admin_email = (string) get_option( 'admin_email' );

	echo '<input type="email" class="regular-text" name="wzfmj_inquiry_email" value="' . esc_attr( $value ) . '" autocomplete="email">';
	echo '<p class="description">留空时使用 WordPress 管理员邮箱：' . esc_html( $admin_email ) . '。当前通知接收地址：' . esc_html( $recipient ) . '。</p>';
}

/**
 * Add the inquiry settings page.
 */
function wzfmj_inquiry_settings_menu() {
	add_submenu_page(
		'edit.php?post_type=inquiry',
		'询盘设置',
		'询盘设置',
		'manage_options',
		'wzfmj-inquiry-settings',
		'wzfmj_render_inquiry_settings'
	);
}
add_action( 'admin_menu', 'wzfmj_inquiry_settings_menu' );

/**
 * Render the inquiry settings page.
 */
function wzfmj_render_inquiry_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>询盘设置</h1>
		<?php settings_errors(); ?>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'wzfmj_inquiry_settings' );
			do_settings_sections( 'wzfmj-inquiry-settings' );
			submit_button( '保存设置' );
			?>
		</form>
	</div>
	<?php
}

/**
 * Add inquiry details to the admin list.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function wzfmj_inquiry_admin_columns( $columns ) {
	return array(
		'cb'                  => $columns['cb'],
		'title'               => '提交人',
		'inquiry_email'       => '邮箱',
		'inquiry_company'     => '公司',
		'inquiry_product'     => '产品',
		'inquiry_language'    => '语言',
		'inquiry_mail'        => '邮件通知',
		'date'                => '时间',
	);
}
add_filter( 'manage_inquiry_posts_columns', 'wzfmj_inquiry_admin_columns' );

/**
 * Render inquiry admin list values.
 *
 * @param string $column  Column key.
 * @param int    $post_id Inquiry ID.
 */
function wzfmj_inquiry_admin_column_value( $column, $post_id ) {
	$map = array(
		'inquiry_email'    => '_wzfmj_inquiry_email',
		'inquiry_company'  => '_wzfmj_inquiry_company',
		'inquiry_product'  => '_wzfmj_inquiry_product',
		'inquiry_language' => '_wzfmj_inquiry_lang',
	);

	if ( isset( $map[ $column ] ) ) {
		$value = get_post_meta( $post_id, $map[ $column ], true );
		echo esc_html( 'inquiry_language' === $column && 'en' === $value ? 'EN' : $value );
	} elseif ( 'inquiry_mail' === $column ) {
		$sent  = get_post_meta( $post_id, '_wzfmj_inquiry_mail_sent', true );
		$label = array(
			'1' => '已交给邮件系统',
			'0' => '邮件调用失败',
		);

		echo esc_html( isset( $label[ $sent ] ) ? $label[ $sent ] : '未记录' );
	}
}
add_action( 'manage_inquiry_posts_custom_column', 'wzfmj_inquiry_admin_column_value', 10, 2 );

/**
 * Register the inquiry details meta box.
 */
function wzfmj_inquiry_add_meta_box() {
	add_meta_box( 'wzfmj_inquiry_details', '询盘详情', 'wzfmj_inquiry_render_meta_box', 'inquiry', 'normal', 'high' );
}
add_action( 'add_meta_boxes_inquiry', 'wzfmj_inquiry_add_meta_box' );

/**
 * Render the inquiry details meta box.
 *
 * @param WP_Post $post Inquiry post.
 */
function wzfmj_inquiry_render_meta_box( $post ) {
	$fields = array(
		'姓名'      => '_wzfmj_inquiry_name',
		'公司'      => '_wzfmj_inquiry_company',
		'邮箱'      => '_wzfmj_inquiry_email',
		'电话 / 微信' => '_wzfmj_inquiry_phone',
		'产品'      => '_wzfmj_inquiry_product',
		'语言'      => '_wzfmj_inquiry_lang',
	);

	echo '<table class="form-table" role="presentation"><tbody>';

	foreach ( $fields as $label => $key ) {
		$value = (string) get_post_meta( $post->ID, $key, true );

		if ( '语言' === $label ) {
			$value = 'en' === $value ? 'English' : '中文';
		}

		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>';
		if ( '邮箱' === $label && is_email( $value ) ) {
			echo '<a href="mailto:' . esc_attr( $value ) . '">' . esc_html( $value ) . '</a>';
		} else {
			echo esc_html( $value ? $value : '—' );
		}
		echo '</td></tr>';
	}

	$sent        = get_post_meta( $post->ID, '_wzfmj_inquiry_mail_sent', true );
	$mail_status = array(
		'1' => '已交给服务器邮件系统（不代表已确认送达）',
		'0' => '邮件调用失败，请查看后台记录并直接联系客户',
	);

	echo '<tr><th scope="row">邮件通知</th><td>' . esc_html( isset( $mail_status[ $sent ] ) ? $mail_status[ $sent ] : '未记录' ) . '</td></tr>';
	echo '</tbody></table>';
}
