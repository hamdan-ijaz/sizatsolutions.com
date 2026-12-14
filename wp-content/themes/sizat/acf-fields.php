<?php
if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return;
}

/* ============================================================
   GLOBAL SITE SETTINGS (Options Page)
   ============================================================ */
acf_add_local_field_group( array(
	'key' => 'group_sizat_options',
	'title' => 'Global Site Settings',
	'fields' => array(
		array( 'key' => 'field_topbar_message', 'label' => 'Top Bar Message', 'name' => 'topbar_message', 'type' => 'text', 'default_value' => 'Compassionate medical assistance, wherever you need it' ),
		array( 'key' => 'field_topbar_phone', 'label' => 'Top Bar Phone', 'name' => 'topbar_phone', 'type' => 'text', 'default_value' => '+1 (234) 567-890' ),
		array( 'key' => 'field_topbar_email', 'label' => 'Top Bar Email', 'name' => 'topbar_email', 'type' => 'text', 'default_value' => 'info@sizatsolution.com' ),
		array( 'key' => 'field_topbar_badge', 'label' => 'Top Bar Badge', 'name' => 'topbar_badge', 'type' => 'text', 'default_value' => '24/7 Patient Support' ),

		array( 'key' => 'field_logo_mark', 'label' => 'Logo Letter', 'name' => 'logo_mark', 'type' => 'text', 'default_value' => 'S' ),
		array( 'key' => 'field_logo_text', 'label' => 'Logo Text', 'name' => 'logo_text', 'type' => 'text', 'default_value' => 'SIZAT' ),
		array( 'key' => 'field_logo_subtext', 'label' => 'Logo Subtext', 'name' => 'logo_subtext', 'type' => 'text', 'default_value' => 'SOLUTION PVT LTD' ),

		array( 'key' => 'field_header_cta_text', 'label' => 'Header CTA Text', 'name' => 'header_cta_text', 'type' => 'text', 'default_value' => 'Get a Free Consultation' ),
		array( 'key' => 'field_header_cta_link', 'label' => 'Header CTA Link', 'name' => 'header_cta_link', 'type' => 'page_link' ),

		array( 'key' => 'field_footer_about_text', 'label' => 'Footer About Text', 'name' => 'footer_about_text', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'Your trusted partner in healthcare navigation. We connect patients with expert medical care and coordinate every step of their treatment journey.' ),
		array(
			'key' => 'field_footer_social', 'label' => 'Footer Social Links', 'name' => 'footer_social', 'type' => 'repeater', 'layout' => 'table',
			'sub_fields' => array(
				array( 'key' => 'field_fs_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text', 'placeholder' => 'fa-brands fa-facebook-f' ),
				array( 'key' => 'field_fs_url', 'label' => 'URL', 'name' => 'url', 'type' => 'url' ),
			),
		),

		array( 'key' => 'field_footer_services_title', 'label' => 'Footer Services Column Title', 'name' => 'footer_services_title', 'type' => 'text', 'default_value' => 'Patient Services' ),
		array(
			'key' => 'field_footer_services_links', 'label' => 'Footer Services Links', 'name' => 'footer_services_links', 'type' => 'repeater', 'layout' => 'table',
			'sub_fields' => array(
				array( 'key' => 'field_fsl_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ),
				array( 'key' => 'field_fsl_link', 'label' => 'Link', 'name' => 'link', 'type' => 'page_link' ),
			),
		),

		array( 'key' => 'field_contact_phone', 'label' => 'Contact Phone', 'name' => 'contact_phone', 'type' => 'text', 'default_value' => '+1 (234) 567-890' ),
		array( 'key' => 'field_contact_email', 'label' => 'Contact Email', 'name' => 'contact_email', 'type' => 'text', 'default_value' => 'info@sizatsolution.com' ),
		array( 'key' => 'field_contact_office', 'label' => 'Office Address', 'name' => 'contact_office', 'type' => 'text', 'default_value' => 'Office Address Placeholder' ),
		array( 'key' => 'field_contact_hours_value', 'label' => '24/7 Availability Value', 'name' => 'contact_hours_value', 'type' => 'text', 'default_value' => 'Always here for you' ),
		array( 'key' => 'field_emergency_phone', 'label' => 'Emergency Line Phone', 'name' => 'emergency_phone', 'type' => 'text', 'default_value' => '+[Emergency Line Placeholder]' ),

		array( 'key' => 'field_newsletter_heading', 'label' => 'Newsletter Heading', 'name' => 'newsletter_heading', 'type' => 'text', 'default_value' => 'Stay Informed About Your Health' ),
		array( 'key' => 'field_newsletter_text', 'label' => 'Newsletter Text', 'name' => 'newsletter_text', 'type' => 'text', 'default_value' => 'Get healthcare insights and patient guides delivered to your inbox.' ),

		array( 'key' => 'field_footer_copyright', 'label' => 'Copyright Text', 'name' => 'footer_copyright', 'type' => 'text', 'default_value' => '© 2026 SIZAT Solution Pvt Ltd. All rights reserved.' ),
		array(
			'key' => 'field_footer_legal_links', 'label' => 'Footer Legal Links', 'name' => 'footer_legal_links', 'type' => 'repeater', 'layout' => 'table',
			'sub_fields' => array(
				array( 'key' => 'field_fll_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ),
				array( 'key' => 'field_fll_url', 'label' => 'URL', 'name' => 'url', 'type' => 'url' ),
			),
		),
	),
	'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'sizat-site-settings' ) ) ),
) );

/* ============================================================
   HOME PAGE
   ============================================================ */
acf_add_local_field_group( array(
	'key' => 'group_sizat_home',
	'title' => 'Home Page Content',
	'fields' => array(
		array( 'key' => 'field_h_tab_hero', 'label' => 'Hero', 'type' => 'tab' ),
		array( 'key' => 'field_h_hero_eyebrow', 'label' => 'Eyebrow', 'name' => 'hero_eyebrow', 'type' => 'text', 'default_value' => 'TRUSTED HEALTHCARE, BEYOND BORDERS' ),
		array( 'key' => 'field_h_hero_heading_1', 'label' => 'Heading Line 1', 'name' => 'hero_heading_line1', 'type' => 'text', 'default_value' => 'Your Journey to' ),
		array( 'key' => 'field_h_hero_heading_accent', 'label' => 'Heading Accent', 'name' => 'hero_heading_accent', 'type' => 'text', 'default_value' => 'Better Health' ),
		array( 'key' => 'field_h_hero_heading_3', 'label' => 'Heading Line 3', 'name' => 'hero_heading_line3', 'type' => 'text', 'default_value' => 'Starts with SIZAT' ),
		array( 'key' => 'field_h_hero_text', 'label' => 'Paragraph', 'name' => 'hero_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'From specialist consultation to treatment, travel and recovery, our patient-care team supports every step of your medical journey.' ),
		array( 'key' => 'field_h_hero_btn1_text', 'label' => 'Button 1 Text', 'name' => 'hero_btn1_text', 'type' => 'text', 'default_value' => 'Request Free Consultation' ),
		array( 'key' => 'field_h_hero_btn1_link', 'label' => 'Button 1 Link', 'name' => 'hero_btn1_link', 'type' => 'page_link' ),
		array( 'key' => 'field_h_hero_btn2_text', 'label' => 'Button 2 Text', 'name' => 'hero_btn2_text', 'type' => 'text', 'default_value' => 'Explore Our Services' ),
		array( 'key' => 'field_h_hero_btn2_link', 'label' => 'Button 2 Link', 'name' => 'hero_btn2_link', 'type' => 'page_link' ),
		array( 'key' => 'field_h_hero_trust_line', 'label' => 'Trust Line', 'name' => 'hero_trust_line', 'type' => 'text', 'default_value' => 'Confidential consultation · Personalized guidance · 24/7 assistance' ),
		array( 'key' => 'field_h_hero_image', 'label' => 'Hero Image', 'name' => 'hero_image', 'type' => 'image', 'return_format' => 'array' ),
		array( 'key' => 'field_h_hero_float1_title', 'label' => 'Float Card 1 Title', 'name' => 'hero_float1_title', 'type' => 'text', 'default_value' => 'Global Patients' ),
		array( 'key' => 'field_h_hero_float1_sub', 'label' => 'Float Card 1 Subtitle', 'name' => 'hero_float1_sub', 'type' => 'text', 'default_value' => 'Treated Worldwide' ),
		array( 'key' => 'field_h_hero_float2_title', 'label' => 'Float Card 2 Title', 'name' => 'hero_float2_title', 'type' => 'text', 'default_value' => 'Next Available' ),
		array( 'key' => 'field_h_hero_float2_sub', 'label' => 'Float Card 2 Subtitle', 'name' => 'hero_float2_sub', 'type' => 'text', 'default_value' => 'Consultant Today' ),
		array(
			'key' => 'field_h_trust_strip', 'label' => 'Trust Strip', 'name' => 'trust_strip', 'type' => 'repeater', 'layout' => 'table',
			'sub_fields' => array(
				array( 'key' => 'field_h_ts_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text' ),
				array( 'key' => 'field_h_ts_stat', 'label' => 'Stat', 'name' => 'stat', 'type' => 'text' ),
				array( 'key' => 'field_h_ts_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ),
			),
		),

		array( 'key' => 'field_h_tab_about', 'label' => 'About Teaser', 'type' => 'tab' ),
		array( 'key' => 'field_h_about_image', 'label' => 'Image', 'name' => 'about_image', 'type' => 'image', 'return_format' => 'array' ),
		array( 'key' => 'field_h_about_eyebrow', 'label' => 'Eyebrow', 'name' => 'about_eyebrow', 'type' => 'text', 'default_value' => 'About SIZAT' ),
		array( 'key' => 'field_h_about_heading', 'label' => 'Heading', 'name' => 'about_heading', 'type' => 'text', 'default_value' => 'Healthcare Support Designed Around You' ),
		array( 'key' => 'field_h_about_text', 'label' => 'Text', 'name' => 'about_text', 'type' => 'textarea', 'rows' => 2 ),
		array(
			'key' => 'field_h_about_list', 'label' => 'Priority List', 'name' => 'about_priority_list', 'type' => 'repeater', 'layout' => 'table',
			'sub_fields' => array(
				array( 'key' => 'field_h_apl_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text' ),
				array( 'key' => 'field_h_apl_text', 'label' => 'Text', 'name' => 'text', 'type' => 'text' ),
			),
		),
		array( 'key' => 'field_h_about_btn_text', 'label' => 'Button Text', 'name' => 'about_btn_text', 'type' => 'text', 'default_value' => 'Discover SIZAT' ),
		array( 'key' => 'field_h_about_btn_link', 'label' => 'Button Link', 'name' => 'about_btn_link', 'type' => 'page_link' ),

		array( 'key' => 'field_h_tab_offer', 'label' => 'What We Offer', 'type' => 'tab' ),
		array( 'key' => 'field_h_offer_eyebrow', 'label' => 'Eyebrow', 'name' => 'offer_eyebrow', 'type' => 'text', 'default_value' => 'What We Offer' ),
		array( 'key' => 'field_h_offer_heading', 'label' => 'Heading', 'name' => 'offer_heading', 'type' => 'text', 'default_value' => 'Complete Support for Your Medical Journey' ),
		array( 'key' => 'field_h_offer_note', 'label' => 'Cards', 'type' => 'message', 'message' => 'Shows up to 6 Services marked "Featured on Home" — manage from Services (left admin menu), not here.' ),

		array( 'key' => 'field_h_tab_specialty', 'label' => 'Specialties', 'type' => 'tab' ),
		array( 'key' => 'field_h_spec_eyebrow', 'label' => 'Eyebrow', 'name' => 'specialty_eyebrow', 'type' => 'text', 'default_value' => 'Medical Specialties' ),
		array( 'key' => 'field_h_spec_heading', 'label' => 'Heading', 'name' => 'specialty_heading', 'type' => 'text', 'default_value' => 'Find Care for Your Medical Needs' ),
		array(
			'key' => 'field_h_spec_filters', 'label' => 'Filter Buttons', 'name' => 'specialty_filters', 'type' => 'repeater', 'layout' => 'table',
			'sub_fields' => array( array( 'key' => 'field_h_sf_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ) ),
		),
		array(
			'key' => 'field_h_spec_cards', 'label' => 'Specialty Cards', 'name' => 'specialty_cards', 'type' => 'repeater', 'layout' => 'block',
			'sub_fields' => array(
				array( 'key' => 'field_h_sc_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text' ),
				array( 'key' => 'field_h_sc_color', 'label' => 'Color', 'name' => 'color', 'type' => 'select', 'choices' => array( '' => 'Default', 'pink' => 'Pink', 'mint' => 'Mint', 'purple' => 'Purple', 'peach' => 'Peach' ) ),
				array( 'key' => 'field_h_sc_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ),
				array( 'key' => 'field_h_sc_text', 'label' => 'Text', 'name' => 'text', 'type' => 'text' ),
			),
		),

		array( 'key' => 'field_h_tab_process', 'label' => 'Process', 'type' => 'tab' ),
		array( 'key' => 'field_h_process_eyebrow', 'label' => 'Eyebrow', 'name' => 'process_eyebrow', 'type' => 'text', 'default_value' => 'The SIZAT Process' ),
		array( 'key' => 'field_h_process_heading', 'label' => 'Heading', 'name' => 'process_heading', 'type' => 'text', 'default_value' => 'How It Works' ),
		array(
			'key' => 'field_h_process_steps', 'label' => 'Steps', 'name' => 'process_steps', 'type' => 'repeater', 'layout' => 'block',
			'sub_fields' => array(
				array( 'key' => 'field_h_ps_num', 'label' => 'Number', 'name' => 'number', 'type' => 'text' ),
				array( 'key' => 'field_h_ps_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text' ),
				array( 'key' => 'field_h_ps_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ),
				array( 'key' => 'field_h_ps_text', 'label' => 'Text', 'name' => 'text', 'type' => 'textarea', 'rows' => 2 ),
			),
		),

		array( 'key' => 'field_h_tab_priority', 'label' => 'Why SIZAT', 'type' => 'tab' ),
		array( 'key' => 'field_h_priority_eyebrow', 'label' => 'Eyebrow', 'name' => 'priority_eyebrow', 'type' => 'text', 'default_value' => 'Why SIZAT' ),
		array( 'key' => 'field_h_priority_heading', 'label' => 'Heading', 'name' => 'priority_heading', 'type' => 'text', 'default_value' => 'Your Health, Our Priority' ),
		array( 'key' => 'field_h_priority_text', 'label' => 'Text', 'name' => 'priority_text', 'type' => 'textarea', 'rows' => 2 ),
		array(
			'key' => 'field_h_priority_list', 'label' => 'Priority List', 'name' => 'priority_list', 'type' => 'repeater', 'layout' => 'table',
			'sub_fields' => array(
				array( 'key' => 'field_h_pl_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text' ),
				array( 'key' => 'field_h_pl_text', 'label' => 'Text', 'name' => 'text', 'type' => 'text' ),
			),
		),
		array( 'key' => 'field_h_priority_image', 'label' => 'Image', 'name' => 'priority_image', 'type' => 'image', 'return_format' => 'array' ),
		array( 'key' => 'field_h_priority_stat_title', 'label' => 'Stat Card Title', 'name' => 'priority_stat_title', 'type' => 'text', 'default_value' => 'Patients Trust SIZAT' ),

		array( 'key' => 'field_h_tab_testimonials', 'label' => 'Testimonials', 'type' => 'tab' ),
		array( 'key' => 'field_h_test_eyebrow', 'label' => 'Eyebrow', 'name' => 'testimonial_eyebrow', 'type' => 'text', 'default_value' => 'Patient Stories' ),
		array( 'key' => 'field_h_test_heading', 'label' => 'Heading', 'name' => 'testimonial_heading', 'type' => 'text', 'default_value' => 'What Our Patients Say' ),
		array(
			'key' => 'field_h_testimonials', 'label' => 'Testimonials', 'name' => 'testimonials', 'type' => 'repeater', 'layout' => 'block',
			'sub_fields' => array(
				array( 'key' => 'field_h_t_text', 'label' => 'Quote', 'name' => 'text', 'type' => 'textarea', 'rows' => 3 ),
				array( 'key' => 'field_h_t_initials', 'label' => 'Initials', 'name' => 'initials', 'type' => 'text' ),
				array( 'key' => 'field_h_t_name', 'label' => 'Name', 'name' => 'name', 'type' => 'text' ),
				array( 'key' => 'field_h_t_role', 'label' => 'Role', 'name' => 'role', 'type' => 'text' ),
			),
		),

		array( 'key' => 'field_h_tab_insights', 'label' => 'Insights', 'type' => 'tab' ),
		array( 'key' => 'field_h_insight_eyebrow', 'label' => 'Eyebrow', 'name' => 'insight_eyebrow', 'type' => 'text', 'default_value' => 'Resources' ),
		array( 'key' => 'field_h_insight_heading', 'label' => 'Heading', 'name' => 'insight_heading', 'type' => 'text', 'default_value' => 'Latest Health Insights' ),
		array( 'key' => 'field_h_insight_note', 'label' => 'Cards', 'type' => 'message', 'message' => 'The 3 cards below automatically show the latest Blog posts — manage them from Posts, not here.' ),

		array( 'key' => 'field_h_tab_cta', 'label' => 'CTA Banner', 'type' => 'tab' ),
		array( 'key' => 'field_h_cta_heading', 'label' => 'Heading', 'name' => 'cta_heading', 'type' => 'text', 'default_value' => 'Need Help Planning Your Treatment?' ),
		array( 'key' => 'field_h_cta_text', 'label' => 'Text', 'name' => 'cta_text', 'type' => 'text', 'default_value' => 'Our patient-care coordinators are ready to help you every step of the way.' ),
		array( 'key' => 'field_h_cta_btn1', 'label' => 'Button 1 Text', 'name' => 'cta_btn1_text', 'type' => 'text', 'default_value' => 'Request Free Consultation' ),
		array( 'key' => 'field_h_cta_btn2', 'label' => 'Button 2 Text', 'name' => 'cta_btn2_text', 'type' => 'text', 'default_value' => 'Talk to Our Team' ),
		array( 'key' => 'field_h_cta_link', 'label' => 'CTA Link', 'name' => 'cta_link', 'type' => 'page_link' ),
	),
	'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-home.php' ) ) ),
) );

/* ============================================================
   ABOUT PAGE
   ============================================================ */
acf_add_local_field_group( array(
	'key' => 'group_sizat_about',
	'title' => 'About Page Content',
	'fields' => array(
		array( 'key' => 'field_a_tab_hero', 'label' => 'Page Hero', 'type' => 'tab' ),
		array( 'key' => 'field_a_hero_heading', 'label' => 'Heading', 'name' => 'page_hero_heading', 'type' => 'text', 'default_value' => 'Compassionate Guidance. Reliable Healthcare Support.' ),
		array( 'key' => 'field_a_hero_text', 'label' => 'Text', 'name' => 'page_hero_text', 'type' => 'textarea', 'rows' => 2 ),

		array( 'key' => 'field_a_tab_story', 'label' => 'Our Story', 'type' => 'tab' ),
		array( 'key' => 'field_a_story_eyebrow', 'label' => 'Eyebrow', 'name' => 'story_eyebrow', 'type' => 'text', 'default_value' => 'Our Story' ),
		array( 'key' => 'field_a_story_heading', 'label' => 'Heading', 'name' => 'story_heading', 'type' => 'text', 'default_value' => 'Why SIZAT Was Founded' ),
		array( 'key' => 'field_a_story_para1', 'label' => 'Paragraph 1', 'name' => 'story_para1', 'type' => 'textarea', 'rows' => 3 ),
		array( 'key' => 'field_a_story_para2', 'label' => 'Paragraph 2', 'name' => 'story_para2', 'type' => 'textarea', 'rows' => 3 ),
		array( 'key' => 'field_a_story_para3', 'label' => 'Paragraph 3', 'name' => 'story_para3', 'type' => 'textarea', 'rows' => 2 ),
		array( 'key' => 'field_a_story_image', 'label' => 'Image', 'name' => 'story_image', 'type' => 'image', 'return_format' => 'array' ),

		array( 'key' => 'field_a_tab_mvv', 'label' => 'Mission / Vision / Values', 'type' => 'tab' ),
		array( 'key' => 'field_a_mvv_heading', 'label' => 'Heading', 'name' => 'mvv_heading', 'type' => 'text', 'default_value' => 'Our Mission, Vision &amp; Values' ),
		array(
			'key' => 'field_a_mvv_cards', 'label' => 'Cards', 'name' => 'mvv_cards', 'type' => 'repeater', 'layout' => 'block',
			'sub_fields' => array(
				array( 'key' => 'field_a_mvv_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text' ),
				array( 'key' => 'field_a_mvv_color', 'label' => 'Color', 'name' => 'color', 'type' => 'select', 'choices' => array( '' => 'Default', 'purple2' => 'Purple', 'mint' => 'Mint' ) ),
				array( 'key' => 'field_a_mvv_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ),
				array( 'key' => 'field_a_mvv_text', 'label' => 'Text', 'name' => 'text', 'type' => 'textarea', 'rows' => 2 ),
			),
		),

		array( 'key' => 'field_a_tab_approach', 'label' => 'Approach', 'type' => 'tab' ),
		array( 'key' => 'field_a_approach_heading', 'label' => 'Heading', 'name' => 'approach_heading', 'type' => 'text', 'default_value' => 'Our Approach to Patient Care' ),
		array(
			'key' => 'field_a_approach_steps', 'label' => 'Steps', 'name' => 'approach_steps', 'type' => 'repeater', 'layout' => 'block',
			'sub_fields' => array(
				array( 'key' => 'field_a_as_num', 'label' => 'Number', 'name' => 'number', 'type' => 'text' ),
				array( 'key' => 'field_a_as_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text' ),
				array( 'key' => 'field_a_as_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ),
				array( 'key' => 'field_a_as_text', 'label' => 'Text', 'name' => 'text', 'type' => 'textarea', 'rows' => 2 ),
			),
		),

		array( 'key' => 'field_a_tab_team', 'label' => 'Team', 'type' => 'tab' ),
		array( 'key' => 'field_a_team_eyebrow', 'label' => 'Eyebrow', 'name' => 'team_eyebrow', 'type' => 'text', 'default_value' => 'Meet the Team' ),
		array( 'key' => 'field_a_team_heading', 'label' => 'Heading', 'name' => 'team_heading', 'type' => 'text', 'default_value' => 'Our Patient-Care Team' ),
		array( 'key' => 'field_a_team_note', 'label' => 'Note', 'name' => 'team_note', 'type' => 'text' ),
		array(
			'key' => 'field_a_team_members', 'label' => 'Team Members', 'name' => 'team_members', 'type' => 'repeater', 'layout' => 'block',
			'sub_fields' => array(
				array( 'key' => 'field_a_tm_photo', 'label' => 'Photo', 'name' => 'photo', 'type' => 'image', 'return_format' => 'array' ),
				array( 'key' => 'field_a_tm_name', 'label' => 'Name', 'name' => 'name', 'type' => 'text' ),
				array( 'key' => 'field_a_tm_role', 'label' => 'Role', 'name' => 'role', 'type' => 'text' ),
				array( 'key' => 'field_a_tm_bio', 'label' => 'Bio', 'name' => 'bio', 'type' => 'textarea', 'rows' => 2 ),
			),
		),

		array( 'key' => 'field_a_tab_trust', 'label' => 'Trust Row', 'type' => 'tab' ),
		array(
			'key' => 'field_a_trust_cards', 'label' => 'Trust Cards', 'name' => 'trust_cards', 'type' => 'repeater', 'layout' => 'block',
			'sub_fields' => array(
				array( 'key' => 'field_a_tc_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text' ),
				array( 'key' => 'field_a_tc_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ),
				array( 'key' => 'field_a_tc_text', 'label' => 'Text', 'name' => 'text', 'type' => 'text' ),
			),
		),

		array( 'key' => 'field_a_tab_cta', 'label' => 'CTA Banner', 'type' => 'tab' ),
		array( 'key' => 'field_a_cta_heading', 'label' => 'Heading', 'name' => 'cta_heading', 'type' => 'text', 'default_value' => 'Talk to Our Patient-Care Team' ),
		array( 'key' => 'field_a_cta_text', 'label' => 'Text', 'name' => 'cta_text', 'type' => 'text' ),
		array( 'key' => 'field_a_cta_btn_text', 'label' => 'Button Text', 'name' => 'cta_btn_text', 'type' => 'text', 'default_value' => 'Get a Free Consultation' ),
		array( 'key' => 'field_a_cta_link', 'label' => 'Button Link', 'name' => 'cta_link', 'type' => 'page_link' ),
	),
	'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-about.php' ) ) ),
) );

/* ============================================================
   SERVICES PAGE
   ============================================================ */
acf_add_local_field_group( array(
	'key' => 'group_sizat_services',
	'title' => 'Services Page Content',
	'fields' => array(
		array( 'key' => 'field_s_tab_hero', 'label' => 'Page Hero', 'type' => 'tab' ),
		array( 'key' => 'field_s_hero_heading', 'label' => 'Heading', 'name' => 'page_hero_heading', 'type' => 'text', 'default_value' => 'Complete Medical &amp; Patient Assistance' ),
		array( 'key' => 'field_s_hero_text', 'label' => 'Text', 'name' => 'page_hero_text', 'type' => 'textarea', 'rows' => 2 ),

		array( 'key' => 'field_s_tab_grid', 'label' => 'Service Grid', 'type' => 'tab' ),
		array( 'key' => 'field_s_grid_heading', 'label' => 'Heading', 'name' => 'services_heading', 'type' => 'text', 'default_value' => 'Our Full Service Range' ),
		array( 'key' => 'field_s_items_note', 'label' => 'Service Items', 'type' => 'message', 'message' => 'Managed from the Services post type (left admin menu), not here.' ),

		array( 'key' => 'field_s_tab_featured', 'label' => 'Featured Service', 'type' => 'tab' ),
		array( 'key' => 'field_s_featured_eyebrow', 'label' => 'Eyebrow', 'name' => 'featured_eyebrow', 'type' => 'text', 'default_value' => 'Featured Service' ),
		array( 'key' => 'field_s_featured_heading', 'label' => 'Heading', 'name' => 'featured_heading', 'type' => 'text', 'default_value' => 'Personalized Treatment Coordination' ),
		array( 'key' => 'field_s_featured_text', 'label' => 'Text', 'name' => 'featured_text', 'type' => 'textarea', 'rows' => 3 ),
		array(
			'key' => 'field_s_checklist', 'label' => 'Checklist', 'name' => 'featured_checklist', 'type' => 'repeater', 'layout' => 'table',
			'sub_fields' => array( array( 'key' => 'field_s_cl_text', 'label' => 'Text', 'name' => 'text', 'type' => 'text' ) ),
		),
		array( 'key' => 'field_s_featured_btn_text', 'label' => 'Button Text', 'name' => 'featured_btn_text', 'type' => 'text', 'default_value' => 'Request This Service' ),
		array( 'key' => 'field_s_featured_btn_link', 'label' => 'Button Link', 'name' => 'featured_btn_link', 'type' => 'page_link' ),
		array( 'key' => 'field_s_featured_image', 'label' => 'Image', 'name' => 'featured_image', 'type' => 'image', 'return_format' => 'array' ),

		array( 'key' => 'field_s_tab_journey', 'label' => 'Patient Journey', 'type' => 'tab' ),
		array( 'key' => 'field_s_journey_heading', 'label' => 'Heading', 'name' => 'journey_heading', 'type' => 'text', 'default_value' => 'Your Patient Journey' ),
		array(
			'key' => 'field_s_journey_steps', 'label' => 'Journey Steps', 'name' => 'journey_steps', 'type' => 'repeater', 'layout' => 'table',
			'sub_fields' => array(
				array( 'key' => 'field_s_js_num', 'label' => 'Number', 'name' => 'number', 'type' => 'text' ),
				array( 'key' => 'field_s_js_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ),
			),
		),
		array(
			'key' => 'field_s_journey_icons', 'label' => 'Journey Icons', 'name' => 'journey_icons', 'type' => 'repeater', 'layout' => 'table',
			'sub_fields' => array(
				array( 'key' => 'field_s_ji_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text' ),
				array( 'key' => 'field_s_ji_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ),
			),
		),

		array( 'key' => 'field_s_tab_faq', 'label' => 'FAQ', 'type' => 'tab' ),
		array( 'key' => 'field_s_faq_heading', 'label' => 'Heading', 'name' => 'faq_heading', 'type' => 'text', 'default_value' => 'Frequently Asked Questions' ),
		array(
			'key' => 'field_s_faqs', 'label' => 'FAQs', 'name' => 'faqs', 'type' => 'repeater', 'layout' => 'block',
			'sub_fields' => array(
				array( 'key' => 'field_s_faq_q', 'label' => 'Question', 'name' => 'question', 'type' => 'text' ),
				array( 'key' => 'field_s_faq_a', 'label' => 'Answer', 'name' => 'answer', 'type' => 'textarea', 'rows' => 2 ),
			),
		),

		array( 'key' => 'field_s_tab_cta', 'label' => 'CTA Banner', 'type' => 'tab' ),
		array( 'key' => 'field_s_cta_heading', 'label' => 'Heading', 'name' => 'cta_heading', 'type' => 'text', 'default_value' => 'Let Us Coordinate Your Medical Journey' ),
		array( 'key' => 'field_s_cta_text', 'label' => 'Text', 'name' => 'cta_text', 'type' => 'text' ),
		array( 'key' => 'field_s_cta_btn_text', 'label' => 'Button Text', 'name' => 'cta_btn_text', 'type' => 'text', 'default_value' => 'Get a Free Consultation' ),
		array( 'key' => 'field_s_cta_link', 'label' => 'Button Link', 'name' => 'cta_link', 'type' => 'page_link' ),
	),
	'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-services.php' ) ) ),
) );

/* ============================================================
   CONTACT PAGE
   ============================================================ */
acf_add_local_field_group( array(
	'key' => 'group_sizat_contact',
	'title' => 'Contact Page Content',
	'fields' => array(
		array( 'key' => 'field_c_tab_hero', 'label' => 'Page Hero', 'type' => 'tab' ),
		array( 'key' => 'field_c_hero_heading', 'label' => 'Heading', 'name' => 'page_hero_heading', 'type' => 'text', 'default_value' => "We're Here to Help You Take the Next Step" ),
		array( 'key' => 'field_c_hero_text', 'label' => 'Text', 'name' => 'page_hero_text', 'type' => 'textarea', 'rows' => 2 ),

		array( 'key' => 'field_c_tab_cards', 'label' => 'Contact Cards', 'type' => 'tab' ),
		array(
			'key' => 'field_c_cards', 'label' => 'Contact Cards', 'name' => 'contact_cards', 'type' => 'repeater', 'layout' => 'block',
			'sub_fields' => array(
				array( 'key' => 'field_c_cc_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text' ),
				array( 'key' => 'field_c_cc_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ),
				array( 'key' => 'field_c_cc_value', 'label' => 'Value', 'name' => 'value', 'type' => 'text' ),
				array( 'key' => 'field_c_cc_sub', 'label' => 'Sub Text', 'name' => 'sub', 'type' => 'text' ),
				array( 'key' => 'field_c_cc_color', 'label' => 'Color', 'name' => 'color', 'type' => 'select', 'choices' => array( 'blue' => 'Blue', 'purple' => 'Purple', 'mint' => 'Mint' ) ),
			),
		),

		array( 'key' => 'field_c_tab_form', 'label' => 'Form', 'type' => 'tab' ),
		array( 'key' => 'field_c_form_heading', 'label' => 'Heading', 'name' => 'form_heading', 'type' => 'text', 'default_value' => 'Request a Consultation' ),
		array( 'key' => 'field_c_form_text', 'label' => 'Text', 'name' => 'form_text', 'type' => 'text' ),

		array( 'key' => 'field_c_tab_office', 'label' => 'Office', 'type' => 'tab' ),
		array( 'key' => 'field_c_office_heading', 'label' => 'Heading', 'name' => 'office_heading', 'type' => 'text', 'default_value' => 'Office Location' ),
		array( 'key' => 'field_c_office_text', 'label' => 'Text', 'name' => 'office_text', 'type' => 'text' ),
		array( 'key' => 'field_c_office_map_embed', 'label' => 'Map Embed (iframe HTML)', 'name' => 'office_map_embed', 'type' => 'textarea', 'rows' => 3 ),

		array( 'key' => 'field_c_tab_faq', 'label' => 'FAQ', 'type' => 'tab' ),
		array( 'key' => 'field_c_faq_heading', 'label' => 'Heading', 'name' => 'faq_heading', 'type' => 'text', 'default_value' => 'Common Questions' ),
		array(
			'key' => 'field_c_faqs', 'label' => 'FAQs', 'name' => 'faqs', 'type' => 'repeater', 'layout' => 'block',
			'sub_fields' => array(
				array( 'key' => 'field_c_faq_q', 'label' => 'Question', 'name' => 'question', 'type' => 'text' ),
				array( 'key' => 'field_c_faq_a', 'label' => 'Answer', 'name' => 'answer', 'type' => 'textarea', 'rows' => 2 ),
			),
		),
		array( 'key' => 'field_c_faq_btn_text', 'label' => 'View All FAQs Button Text', 'name' => 'faq_btn_text', 'type' => 'text', 'default_value' => 'View All FAQs' ),
		array( 'key' => 'field_c_faq_btn_link', 'label' => 'View All FAQs Button Link', 'name' => 'faq_btn_link', 'type' => 'page_link' ),

		array( 'key' => 'field_c_tab_emergency', 'label' => 'Emergency Banner', 'type' => 'tab' ),
		array( 'key' => 'field_c_emergency_label', 'label' => 'Label', 'name' => 'emergency_label', 'type' => 'text', 'default_value' => 'For urgent assistance' ),
		array( 'key' => 'field_c_emergency_text', 'label' => 'Text', 'name' => 'emergency_text', 'type' => 'text', 'default_value' => 'Contact our 24/7 support team immediately' ),
	),
	'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-contact.php' ) ) ),
) );

/* ============================================================
   BLOG LISTING (Posts Page)
   ============================================================ */
acf_add_local_field_group( array(
	'key' => 'group_sizat_blog',
	'title' => 'Blog Page Content',
	'fields' => array(
		array( 'key' => 'field_b_hero_heading', 'label' => 'Heading', 'name' => 'blog_hero_heading', 'type' => 'text', 'default_value' => 'Health Information &amp; Patient Guidance' ),
		array( 'key' => 'field_b_hero_text', 'label' => 'Text', 'name' => 'blog_hero_text', 'type' => 'textarea', 'rows' => 2 ),
		array( 'key' => 'field_b_cta_heading', 'label' => 'CTA Heading', 'name' => 'cta_heading', 'type' => 'text', 'default_value' => 'Have a Question About Your Treatment?' ),
		array( 'key' => 'field_b_cta_text', 'label' => 'CTA Text', 'name' => 'cta_text', 'type' => 'text' ),
		array( 'key' => 'field_b_cta_btn_text', 'label' => 'CTA Button Text', 'name' => 'cta_btn_text', 'type' => 'text', 'default_value' => 'Get a Free Consultation' ),
		array( 'key' => 'field_b_cta_link', 'label' => 'CTA Button Link', 'name' => 'cta_link', 'type' => 'page_link' ),
	),
	'location' => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'posts_page' ) ) ),
) );

/* ============================================================
   SERVICE (custom post type)
   ============================================================ */
acf_add_local_field_group( array(
	'key' => 'group_sizat_service',
	'title' => 'Service Details',
	'fields' => array(
		array( 'key' => 'field_svc_icon', 'label' => 'Icon Class', 'name' => 'icon_class', 'type' => 'text', 'placeholder' => 'fa-solid fa-video' ),
		array( 'key' => 'field_svc_text', 'label' => 'Description', 'name' => 'short_text', 'type' => 'textarea', 'rows' => 2 ),
		array( 'key' => 'field_svc_featured', 'label' => 'Featured on Home', 'name' => 'is_featured', 'type' => 'true_false', 'ui' => 1, 'instructions' => 'Show this service in the "What We Offer" section on the Home page (up to 6).' ),
	),
	'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'service' ) ) ),
) );

/* ============================================================
   BLOG POST — extra meta
   ============================================================ */
acf_add_local_field_group( array(
	'key' => 'group_sizat_post',
	'title' => 'Article Details',
	'fields' => array(
		array( 'key' => 'field_p_read_time', 'label' => 'Read Time (minutes)', 'name' => 'read_time', 'type' => 'number' ),
		array( 'key' => 'field_p_featured', 'label' => 'Show as Featured Article', 'name' => 'is_featured', 'type' => 'true_false', 'ui' => 1 ),
	),
	'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ) ),
) );
