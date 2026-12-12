<?php
/**
 * Bilingual interface copy.
 *
 * @package WZFMJ
 */

/**
 * Return the interface strings for both site languages.
 *
 * @return array
 */
function wzfmj_strings() {
	static $strings = null;

	if ( null !== $strings ) {
		return $strings;
	}

	$strings = array(
		'zh' => array(
			'site_title'                => '五子方磨具 | 研磨材料与应用方案',
			'nav_products'              => '产品中心',
			'nav_applications'          => '应用方案',
			'nav_about'                 => '关于五子方',
			'nav_contact'               => '联系我们',
			'nav_quote'                 => '获取选型建议',
			'hero_eyebrow'              => '涂附磨具 · 应用方案',
			'hero_title'                => '让每一道<br><em>研磨工序</em><br>更有把握。',
			'hero_description'          => '从砂带到表面处理方案，五子方帮助制造企业找到更合适的研磨材料，让效率、效果与稳定性一起提升。',
			'hero_primary'              => '探索产品',
			'hero_secondary'            => '按应用查找',
			'hero_footnote'             => '专注涂附磨具应用 · 始于 2010',
			'visual_caption'            => '精研每一面',
			'visual_label'              => '工业级研磨材料',
			'proof_intro'               => '为表面处理带来可靠选择',
			'proof_founded'             => '扎根行业',
			'proof_capacity'            => '砂带年产能',
			'proof_capacity_value'      => '150<span>万㎡</span>',
			'proof_range'               => '产品系列',
			'proof_range_value'         => '100<span>+</span>',
			'proof_note'                => '深耕涂附磨具应用',
			'products_eyebrow'          => '产品组合',
			'products_title'            => '找到适合工序的<br><em>研磨材料。</em>',
			'products_intro'            => '从基础打磨到精细抛磨，围绕工件、设备与加工目标，快速找到合适的产品方向。',
			'filter_all'                => '全部产品',
			'product_help'              => '需要帮助选型？',
			'product_hint'              => '产品规格与组合可根据应用需求定制',
			'product_ask'               => '咨询产品',
			'product_details'           => '了解产品',
			'product_model'             => '型号',
			'product_specs'             => '规格参数',
			'product_related'           => '相关产品',
			'product_back'              => '返回产品中心',
			'product_inquiry'           => '咨询此产品',
			'product_no_content'        => '产品资料正在整理中。欢迎联系我们获取完整规格、样品或选型建议。',
			'products_empty_title'      => '产品资料正在整理',
			'products_empty_text'       => '我们先按产品大类整理了入口。具体型号、规格和图片确认后会陆续补充，也欢迎直接联系我们获取选型建议。',
			'products_contact'          => '获取产品资料',
			'category_view'             => '查看分类',
			'category_count'            => '款产品',
			'products_page_eyebrow'     => '产品中心',
			'products_page_title'       => '围绕工序，找到合适的研磨材料。',
			'products_page_intro'       => '按产品大类浏览砂带、砂碟、砂纸、砂页盘和工业百洁布，也可以直接联系我们获取选型建议。',
			'applications_eyebrow'      => '从应用出发',
			'applications_title'        => '好方案，始于<br><em>理解加工现场。</em>',
			'applications_intro'        => '每种工件都有自己的表面要求。我们从加工目标出发，协助匹配合适的磨具、设备与工艺。',
			'application_cta'           => '聊聊您的工艺',
			'app_metal'                 => '金属表面加工',
			'app_metal_desc'            => '去焊缝、去毛刺、拉丝与抛光',
			'app_coating'               => '涂装表面处理',
			'app_coating_desc'          => '腻子打磨、漆面修整与精细抛磨',
			'app_auto'                  => '汽车零部件',
			'app_auto_desc'             => '面向稳定节拍与一致性要求',
			'app_automation'            => '自动化配套研磨',
			'app_automation_desc'       => '为自动化设备匹配研磨耗材',
			'about_card_label'          => '研磨 · 表面 · 价值',
			'about_eyebrow'             => '关于五子方',
			'about_title'               => '把研磨经验，<br>变成<em>可靠的选择。</em>',
			'about_description'         => '上海五子方磨具有限公司成立于 2010 年，专注于涂附磨具产品与应用。我们相信，优秀的研磨方案要兼顾加工效率、表面效果与持续稳定。',
			'about_description_2'       => '从产品选择到应用匹配，团队持续积累不同材料、设备与工艺的实践经验，为制造现场提供更适宜的方案。',
			'about_cta'                 => '了解我们的服务',
			'contact_eyebrow'           => '与我们联系',
			'contact_title'             => '下一道工序，<br><em>从一次交流开始。</em>',
			'contact_intro'             => '告诉我们您的工件、设备和加工要求，我们会协助您找到合适的产品方向。',
			'contact_phone_label'       => '销售咨询',
			'contact_card_title'        => '联系五子方',
			'contact_card_note'         => '我们期待了解您的需求',
			'contact_email'             => '电子邮箱',
			'contact_address'           => '公司地址',
			'contact_address_value'     => '上海市嘉定区马陆镇龙盘路 655 号 A 幢',
			'contact_button'            => '发送产品咨询',
			'contact_page_eyebrow'      => '联系我们',
			'contact_page_title'        => '告诉我们您的加工要求。',
			'contact_page_intro'        => '提供工件材料、设备、工序和表面要求，我们会协助匹配合适的研磨产品。',
			'footer_statement'          => '专注涂附磨具应用，为制造现场提供可靠研磨方案。',
			'footer_rights'             => '版权所有',
			'language_switch_label'     => '切换语言',
			'menu_open'                 => '打开导航',
			'menu_close'                => '关闭导航',
			'read_more'                 => '了解更多',
			'page_not_found_title'      => '页面没有找到',
			'page_not_found_text'       => '这个页面可能已经移动或删除。您可以返回首页，或直接联系我们。',
			'back_home'                 => '返回首页',
			'spec_abrasive'             => '磨料',
			'spec_backing'              => '背基',
			'spec_grit'                 => '粒度范围',
			'spec_dimensions'           => '尺寸 / 规格',
			'spec_material'             => '适用工件材料',
			'spec_process'              => '工序与应用',
			'spec_packaging'            => '包装规格',
			'spec_highlights'           => '产品亮点',
			'spec_applications'         => '应用说明',
			'spec_notes'                => '注意事项',
		),
		'en' => array(
			'site_title'                => 'Gofine Abrasives | Abrasives and Finishing Solutions',
			'nav_products'              => 'Products',
			'nav_applications'          => 'Applications',
			'nav_about'                 => 'About us',
			'nav_contact'               => 'Contact',
			'nav_quote'                 => 'Talk to our team',
			'hero_eyebrow'              => 'Coated abrasives · Application solutions',
			'hero_title'                => 'Confidence in<br><em>every grinding</em><br>process.',
			'hero_description'          => 'From abrasive belts to surface-finishing solutions, Gofine helps manufacturers find the right abrasive materials for greater efficiency, finish quality and consistency.',
			'hero_primary'              => 'Explore products',
			'hero_secondary'            => 'Browse by application',
			'hero_footnote'             => 'Focused on coated abrasives · Since 2010',
			'visual_caption'            => 'Precision in every finish',
			'visual_label'              => 'Industrial abrasives',
			'proof_intro'               => 'Reliable choices for surface finishing',
			'proof_founded'             => 'Industry experience',
			'proof_capacity'            => 'Belt capacity / year',
			'proof_capacity_value'      => '1.5M<span>m²</span>',
			'proof_range'               => 'Product lines',
			'proof_range_value'         => '100<span>+</span>',
			'proof_note'                => 'Coated abrasive specialists',
			'products_eyebrow'          => 'Our products',
			'products_title'            => 'The right abrasive<br>for <em>your process.</em>',
			'products_intro'            => 'From stock removal to fine finishing, find the right product direction for your workpiece, equipment and process goals.',
			'filter_all'                => 'All products',
			'product_help'              => 'Need help selecting?',
			'product_hint'              => 'Product specifications and combinations can be tailored to your application',
			'product_ask'               => 'Ask about a product',
			'product_details'           => 'Explore product',
			'product_model'             => 'Model',
			'product_specs'             => 'Specifications',
			'product_related'           => 'Related products',
			'product_back'              => 'Back to products',
			'product_inquiry'           => 'Ask about this product',
			'product_no_content'        => 'Product information is being prepared. Contact us for full specifications, samples or selection advice.',
			'products_empty_title'      => 'Product information is being prepared',
			'products_empty_text'       => 'We have organised the main product groups first. Models, specifications and images will be added as they are confirmed. Contact us for selection advice in the meantime.',
			'products_contact'          => 'Request product information',
			'category_view'             => 'View category',
			'category_count'            => 'products',
			'products_page_eyebrow'     => 'Products',
			'products_page_title'       => 'The right abrasive for your process.',
			'products_page_intro'       => 'Browse abrasive belts, discs, sheets, flap discs and non-woven products by category, or contact us for selection advice.',
			'applications_eyebrow'      => 'Solutions by application',
			'applications_title'        => 'Better solutions start<br>with <em>the workpiece.</em>',
			'applications_intro'        => 'Every workpiece has its own surface requirements. We start with your process goals and help match the abrasive, equipment and finishing method.',
			'application_cta'           => 'Discuss your process',
			'app_metal'                 => 'Metal surface finishing',
			'app_metal_desc'            => 'Weld removal, deburring, brushing and polishing',
			'app_coating'               => 'Coating surface preparation',
			'app_coating_desc'          => 'Filler sanding, paint repair and fine finishing',
			'app_auto'                  => 'Automotive components',
			'app_auto_desc'             => 'For consistent cycle times and repeatable results',
			'app_automation'            => 'Automated grinding',
			'app_automation_desc'       => 'Abrasives matched to automated equipment',
			'about_card_label'          => 'Abrasive · Surface · Value',
			'about_eyebrow'             => 'About Gofine',
			'about_title'               => 'Turning abrasive experience<br>into <em>reliable choices.</em>',
			'about_description'         => 'Shanghai Gofine Abrasives Co., Ltd. was founded in 2010 and focuses on coated abrasive products and applications. We believe a good grinding solution balances efficiency, surface quality and consistency.',
			'about_description_2'       => 'From product selection to application matching, our team draws on experience across materials, equipment and processes to support real manufacturing needs.',
			'about_cta'                 => 'Learn about our approach',
			'contact_eyebrow'           => 'Get in touch',
			'contact_title'             => 'Your next process<br>starts with <em>a conversation.</em>',
			'contact_intro'             => 'Tell us about your workpiece, equipment and finishing requirements. We will help identify a suitable product direction.',
			'contact_phone_label'       => 'Sales enquiries',
			'contact_card_title'        => 'Contact Gofine',
			'contact_card_note'         => 'We would like to hear about your application',
			'contact_email'             => 'Email',
			'contact_address'           => 'Address',
			'contact_address_value'     => 'Building A, 655 Longpan Road, Malu, Jiading, Shanghai, China',
			'contact_button'            => 'Send an enquiry',
			'contact_page_eyebrow'      => 'Contact us',
			'contact_page_title'        => 'Tell us about your process.',
			'contact_page_intro'        => 'Share your workpiece material, equipment, process and surface requirements. We will help identify a suitable abrasive product.',
			'footer_statement'          => 'Coated abrasive expertise for reliable finishing on the production floor.',
			'footer_rights'             => 'All rights reserved',
			'language_switch_label'     => 'Language',
			'menu_open'                 => 'Open navigation',
			'menu_close'                => 'Close navigation',
			'read_more'                 => 'Read more',
			'page_not_found_title'      => 'Page not found',
			'page_not_found_text'       => 'This page may have moved or been removed. Return to the home page or contact us directly.',
			'back_home'                 => 'Back to home',
			'spec_abrasive'             => 'Abrasive',
			'spec_backing'              => 'Backing',
			'spec_grit'                 => 'Grit range',
			'spec_dimensions'           => 'Dimensions / format',
			'spec_material'             => 'Workpiece material',
			'spec_process'              => 'Process and application',
			'spec_packaging'            => 'Packaging',
			'spec_highlights'           => 'Highlights',
			'spec_applications'         => 'Applications',
			'spec_notes'                => 'Notes',
		),
	);

	return $strings;
}

/**
 * Translate a front-end string.
 *
 * @param string $key String key.
 * @return string
 */
function wzfmj_t( $key ) {
	$strings = wzfmj_strings();
	$lang    = wzfmj_lang();

	if ( isset( $strings[ $lang ][ $key ] ) ) {
		return $strings[ $lang ][ $key ];
	}

	if ( isset( $strings['zh'][ $key ] ) ) {
		return $strings['zh'][ $key ];
	}

	return $key;
}
