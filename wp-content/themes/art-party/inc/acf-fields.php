<?php
/**
 * SCF/ACF Field Group Registration
 *
 * Registers field groups programmatically so they're version controlled.
 *
 * @package Art_Party
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'acf/include_fields',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		// ──────────────────────────────────────
		// Sale Banner
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_sale_banner',
				'title'    => 'Sale Banner',
				'fields'   => array(
					array(
						'key'           => 'field_sale_banner_text',
						'label'         => 'Banner Text',
						'name'          => 'sale_banner_text',
						'type'          => 'text',
						'instructions'  => 'Leave blank to hide the banner. Example: Book a party in January and get 10% off!',
						'default_value' => '',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 0,
			)
		);

		// ──────────────────────────────────────
		// Hero Section
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_hero',
				'title'    => 'Hero Section',
				'fields'   => array(
					array(
						'key'           => 'field_hero_background_image',
						'label'         => 'Background Image',
						'name'          => 'hero_background_image',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
						'instructions'  => 'Recommended: 1920x1080 minimum.',
					),
					array(
						'key'           => 'field_hero_subtitle',
						'label'         => 'Subtitle',
						'name'          => 'hero_subtitle',
						'type'          => 'text',
						'default_value' => 'Charlotte\'s Premier Kids Painting Party',
					),
					array(
						'key'           => 'field_hero_text',
						'label'         => 'Description',
						'name'          => 'hero_text',
						'type'          => 'textarea',
						'rows'          => 3,
						'default_value' => 'We bring the art studio to you! Canvas painting parties for kids of all ages across the Charlotte area.',
					),
					array(
						'key'           => 'field_hero_cta_text',
						'label'         => 'Button Text',
						'name'          => 'hero_cta_text',
						'type'          => 'text',
						'default_value' => 'Book Your Party',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_hero_cta_url',
						'label'         => 'Button URL',
						'name'          => 'hero_cta_url',
						'type'          => 'url',
						'default_value' => '#contact',
						'wrapper'       => array( 'width' => '50' ),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 1,
			)
		);

		// ──────────────────────────────────────
		// Feature Cards
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_feature_cards',
				'title'    => 'Feature Cards',
				'fields'   => array(
					array(
						'key'          => 'field_feature_cards',
						'label'        => 'Cards',
						'name'         => 'feature_cards',
						'type'         => 'repeater',
						'layout'       => 'block',
						'min'          => 0,
						'max'          => 3,
						'button_label' => 'Add Card',
						'sub_fields'   => array(
							array(
								'key'           => 'field_fc_image',
								'label'         => 'Image',
								'name'          => 'image',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'medium',
							),
							array(
								'key'   => 'field_fc_badge',
								'label' => 'Badge Text',
								'name'  => 'badge',
								'type'  => 'text',
							),
							array(
								'key'   => 'field_fc_title',
								'label' => 'Title',
								'name'  => 'title',
								'type'  => 'text',
							),
							array(
								'key'  => 'field_fc_description',
								'label' => 'Description',
								'name' => 'description',
								'type' => 'textarea',
								'rows' => 2,
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 2,
			)
		);

		// ──────────────────────────────────────
		// About Section
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_about',
				'title'    => 'About Section',
				'fields'   => array(
					array(
						'key'           => 'field_about_heading',
						'label'         => 'Heading',
						'name'          => 'about_heading',
						'type'          => 'text',
						'default_value' => 'Meet Robin',
					),
					array(
						'key'           => 'field_about_text',
						'label'         => 'About Text',
						'name'          => 'about_text',
						'type'          => 'wysiwyg',
						'toolbar'       => 'basic',
						'media_upload'  => 0,
						'instructions'  => 'Main about section text.',
					),
					array(
						'key'           => 'field_about_image',
						'label'         => 'Photo',
						'name'          => 'about_image',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
					),
					array(
						'key'           => 'field_about_cta_text',
						'label'         => 'CTA Button Text',
						'name'          => 'about_cta_text',
						'type'          => 'text',
						'default_value' => 'Learn More About Me',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_about_cta_url',
						'label'         => 'CTA Button URL',
						'name'          => 'about_cta_url',
						'type'          => 'url',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'          => 'field_art_lessons_text',
						'label'        => 'Art Lessons Text',
						'name'         => 'art_lessons_text',
						'type'         => 'textarea',
						'rows'         => 3,
						'instructions' => 'Text for the teal art lessons block.',
					),
					array(
						'key'          => 'field_service_area_text',
						'label'        => 'Service Area Text',
						'name'         => 'service_area_text',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => 'Service area description text.',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 3,
			)
		);

		// ──────────────────────────────────────
		// As Seen In
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_as_seen_in',
				'title'    => 'As Seen In',
				'fields'   => array(
					array(
						'key'          => 'field_as_seen_in_logos',
						'label'        => 'Logos',
						'name'         => 'as_seen_in_logos',
						'type'         => 'repeater',
						'layout'       => 'table',
						'min'          => 0,
						'max'          => 8,
						'button_label' => 'Add Logo',
						'sub_fields'   => array(
							array(
								'key'           => 'field_asi_logo',
								'label'         => 'Logo Image',
								'name'          => 'logo',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'thumbnail',
							),
							array(
								'key'   => 'field_asi_name',
								'label' => 'Name',
								'name'  => 'name',
								'type'  => 'text',
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 4,
			)
		);

		// ──────────────────────────────────────
		// Gallery
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_gallery',
				'title'    => 'Gallery Section',
				'fields'   => array(
					array(
						'key'           => 'field_gallery_heading',
						'label'         => 'Heading',
						'name'          => 'gallery_heading',
						'type'          => 'text',
						'default_value' => 'Photo Gallery',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_gallery_subtext',
						'label'         => 'Subtext',
						'name'          => 'gallery_subtext',
						'type'          => 'text',
						'default_value' => 'Here are a few examples of some great parties!',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'          => 'field_gallery_images',
						'label'        => 'Gallery Images',
						'name'         => 'gallery_images',
						'type'         => 'repeater',
						'layout'       => 'table',
						'min'          => 0,
						'max'          => 12,
						'button_label' => 'Add Image',
						'sub_fields'   => array(
							array(
								'key'           => 'field_gi_image',
								'label'         => 'Image',
								'name'          => 'image',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'medium',
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 5,
			)
		);

		// ──────────────────────────────────────
		// Party Options
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_party_options',
				'title'    => 'Party Options Section',
				'fields'   => array(
					array(
						'key'           => 'field_parties_heading',
						'label'         => 'Heading',
						'name'          => 'parties_heading',
						'type'          => 'text',
						'default_value' => 'Plan Your Upcoming Party',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_parties_subtext',
						'label'         => 'Subtext',
						'name'          => 'parties_subtext',
						'type'          => 'text',
						'default_value' => 'Mobile party options are endless! Contact me today to help you plan something fantastic.',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'          => 'field_party_option_cards',
						'label'        => 'Party Cards',
						'name'         => 'party_option_cards',
						'type'         => 'repeater',
						'layout'       => 'block',
						'min'          => 0,
						'max'          => 3,
						'button_label' => 'Add Party Card',
						'sub_fields'   => array(
							array(
								'key'           => 'field_poc_image',
								'label'         => 'Image',
								'name'          => 'image',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'medium',
							),
							array(
								'key'     => 'field_poc_badge',
								'label'   => 'Badge Text',
								'name'    => 'badge',
								'type'    => 'text',
								'wrapper' => array( 'width' => '33' ),
							),
							array(
								'key'     => 'field_poc_title',
								'label'   => 'Title',
								'name'    => 'title',
								'type'    => 'text',
								'wrapper' => array( 'width' => '33' ),
							),
							array(
								'key'           => 'field_poc_color',
								'label'         => 'Color',
								'name'          => 'color',
								'type'          => 'select',
								'choices'       => array(
									'teal' => 'Teal',
									'pink' => 'Pink',
									'gold' => 'Gold',
								),
								'default_value' => 'teal',
								'wrapper'       => array( 'width' => '33' ),
							),
							array(
								'key'  => 'field_poc_description',
								'label' => 'Description',
								'name' => 'description',
								'type' => 'textarea',
								'rows' => 2,
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 6,
			)
		);

		// ──────────────────────────────────────
		// Pricing
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_pricing',
				'title'    => 'Pricing Section',
				'fields'   => array(
					array(
						'key'           => 'field_pricing_heading',
						'label'         => 'Heading',
						'name'          => 'pricing_heading',
						'type'          => 'text',
						'default_value' => 'Choose Your Path to Art!',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_pricing_subtext',
						'label'         => 'Subtext',
						'name'          => 'pricing_subtext',
						'type'          => 'text',
						'default_value' => 'Options include do-it-yourself, full-service art parties, or art lessons.',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'          => 'field_pricing_plans',
						'label'        => 'Plans',
						'name'         => 'pricing_plans',
						'type'         => 'repeater',
						'layout'       => 'block',
						'button_label' => 'Add Plan',
						'max'          => 3,
						'sub_fields'   => array(
							array(
								'key'     => 'field_pp_title',
								'label'   => 'Title',
								'name'    => 'title',
								'type'    => 'text',
								'wrapper' => array( 'width' => '25' ),
							),
							array(
								'key'     => 'field_pp_price',
								'label'   => 'Price',
								'name'    => 'price',
								'type'    => 'text',
								'wrapper' => array( 'width' => '25' ),
							),
							array(
								'key'           => 'field_pp_label',
								'label'         => 'Price Label',
								'name'          => 'label',
								'type'          => 'text',
								'default_value' => 'Starting Price',
								'wrapper'       => array( 'width' => '25' ),
							),
							array(
								'key'     => 'field_pp_color',
								'label'   => 'Color',
								'name'    => 'color',
								'type'    => 'select',
								'choices' => array(
									'teal' => 'Teal',
									'pink' => 'Pink',
									'gold' => 'Gold',
								),
								'wrapper' => array( 'width' => '25' ),
							),
							array(
								'key'     => 'field_pp_popular',
								'label'   => 'Popular?',
								'name'    => 'popular',
								'type'    => 'true_false',
								'ui'      => 1,
								'wrapper' => array( 'width' => '25' ),
							),
							array(
								'key'     => 'field_pp_features',
								'label'   => 'Features (one per line)',
								'name'    => 'features',
								'type'    => 'textarea',
								'rows'    => 5,
								'wrapper' => array( 'width' => '75' ),
							),
							array(
								'key'           => 'field_pp_button_text',
								'label'         => 'Button Text',
								'name'          => 'button_text',
								'type'          => 'text',
								'default_value' => 'Read More',
								'wrapper'       => array( 'width' => '25' ),
							),
							array(
								'key'     => 'field_pp_button_url',
								'label'   => 'Button URL',
								'name'    => 'button_url',
								'type'    => 'url',
								'wrapper' => array( 'width' => '75' ),
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 7,
			)
		);

		// ──────────────────────────────────────
		// CTA Section
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_cta',
				'title'    => 'CTA Section',
				'fields'   => array(
					array(
						'key'           => 'field_cta_heading',
						'label'         => 'Heading',
						'name'          => 'cta_heading',
						'type'          => 'text',
						'default_value' => 'Ready to Book Your Party?',
					),
					array(
						'key'           => 'field_cta_phone_label',
						'label'         => 'Phone Label',
						'name'          => 'cta_phone_label',
						'type'          => 'text',
						'default_value' => 'Call or Text:',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_cta_phone',
						'label'         => 'Phone Number',
						'name'          => 'cta_phone',
						'type'          => 'text',
						'default_value' => '980-253-4829',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_cta_button_text',
						'label'         => 'Button Text',
						'name'          => 'cta_button_text',
						'type'          => 'text',
						'default_value' => 'Book Party Online',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_cta_button_url',
						'label'         => 'Button URL',
						'name'          => 'cta_button_url',
						'type'          => 'url',
						'default_value' => '#contact',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_cta_background_image',
						'label'         => 'Background Image',
						'name'          => 'cta_background_image',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 8,
			)
		);

		// ──────────────────────────────────────
		// Testimonials
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_testimonials',
				'title'    => 'Testimonials Section',
				'fields'   => array(
					array(
						'key'          => 'field_testimonials',
						'label'        => 'Testimonials',
						'name'         => 'testimonials',
						'type'         => 'repeater',
						'layout'       => 'block',
						'min'          => 0,
						'max'          => 6,
						'button_label' => 'Add Testimonial',
						'sub_fields'   => array(
							array(
								'key'   => 'field_t_quote',
								'label' => 'Quote',
								'name'  => 'quote',
								'type'  => 'textarea',
								'rows'  => 3,
							),
							array(
								'key'     => 'field_t_name',
								'label'   => 'Name',
								'name'    => 'name',
								'type'    => 'text',
								'wrapper' => array( 'width' => '50' ),
							),
							array(
								'key'           => 'field_t_avatar',
								'label'         => 'Avatar',
								'name'          => 'avatar',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'thumbnail',
								'wrapper'       => array( 'width' => '50' ),
							),
							array(
								'key'           => 'field_t_photo',
								'label'         => 'Photo',
								'name'          => 'photo',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'medium',
								'instructions'  => 'The polaroid photo above the quote.',
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 9,
			)
		);

		// ──────────────────────────────────────
		// Contact Section
		// ──────────────────────────────────────
		acf_add_local_field_group(
			array(
				'key'      => 'group_contact',
				'title'    => 'Contact Section',
				'fields'   => array(
					array(
						'key'           => 'field_contact_heading',
						'label'         => 'Heading',
						'name'          => 'contact_heading',
						'type'          => 'text',
						'default_value' => 'Plan Your Paint Party Today',
					),
					array(
						'key'           => 'field_contact_subtitle',
						'label'         => 'Subtitle',
						'name'          => 'contact_subtitle',
						'type'          => 'textarea',
						'rows'          => 2,
						'default_value' => 'Please include date, time, approx # of painters, age, and location so that we can start creating your custom party!',
					),
					array(
						'key'           => 'field_contact_address',
						'label'         => 'Address',
						'name'          => 'contact_address',
						'type'          => 'textarea',
						'rows'          => 2,
						'default_value' => "7845 Colony Rd Ste C4-227\nCharlotte, NC 28226",
					),
					array(
						'key'           => 'field_contact_email',
						'label'         => 'Email',
						'name'          => 'contact_email',
						'type'          => 'email',
						'default_value' => 'robin@itsanartparty.com',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_contact_phone',
						'label'         => 'Phone',
						'name'          => 'contact_phone',
						'type'          => 'text',
						'default_value' => '980-253-4829',
						'wrapper'       => array( 'width' => '50' ),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
				'menu_order' => 10,
			)
		);

		// ══════════════════════════════════════
		// INTERIOR PAGE FIELD GROUPS
		// ══════════════════════════════════════

		// Look up page IDs by slug for location rules.
		$about_page = get_page_by_path( 'about' );
		$about_id   = $about_page ? (string) $about_page->ID : '0';

		$kb_page = get_page_by_path( 'kids-birthdays' );
		if ( ! $kb_page ) {
			$kb_page = get_page_by_path( 'kids-birthday-art-parties' );
		}
		$kb_id = $kb_page ? (string) $kb_page->ID : '0';

		$al_page = get_page_by_path( 'art-lessons' );
		if ( ! $al_page ) {
			$al_page = get_page_by_path( 'kids-art-lessons' );
		}
		$al_id = $al_page ? (string) $al_page->ID : '0';

		$contact_page = get_page_by_path( 'contact' );
		$contact_id   = $contact_page ? (string) $contact_page->ID : '0';

		$blog_page_id = get_option( 'page_for_posts' );
		$blog_id      = $blog_page_id ? (string) $blog_page_id : '0';

		// ══════════════════════════════════════
		// ABOUT PAGE
		// ══════════════════════════════════════

		$about_location = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => $about_id ) ) );

		// ── About: Hero ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_about_hero',
				'title'      => 'Hero Section',
				'fields'     => array(
					array(
						'key'           => 'field_about_hero_quote',
						'label'         => 'Hero Quote',
						'name'          => 'about_hero_quote',
						'type'          => 'text',
						'default_value' => 'Creating art, creating memories, creating smiles.',
					),
				),
				'location'   => $about_location,
				'menu_order' => 20,
			)
		);

		// ── About: Bio ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_about_bio',
				'title'      => 'Bio Section',
				'fields'     => array(
					array(
						'key'           => 'field_about_intro_text',
						'label'         => 'Intro Text',
						'name'          => 'about_intro_text',
						'type'          => 'textarea',
						'rows'          => 4,
					),
					array(
						'key'           => 'field_about_owner_name',
						'label'         => 'Owner Name',
						'name'          => 'about_owner_name',
						'type'          => 'text',
						'default_value' => 'Robin',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_about_owner_title',
						'label'         => 'Owner Title',
						'name'          => 'about_owner_title',
						'type'          => 'text',
						'default_value' => 'Owner & Artist',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_about_owner_photo',
						'label'         => 'Owner Photo',
						'name'          => 'about_owner_photo',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
					),
					array(
						'key'          => 'field_about_bio',
						'label'        => 'Full Bio',
						'name'         => 'about_bio',
						'type'         => 'wysiwyg',
						'toolbar'      => 'full',
						'media_upload' => 1,
					),
				),
				'location'   => $about_location,
				'menu_order' => 21,
			)
		);

		// ── About: Why Choose Us ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_about_why_choose',
				'title'      => 'Why Choose Us Section',
				'fields'     => array(
					array(
						'key'           => 'field_about_why_title',
						'label'         => 'Title',
						'name'          => 'about_why_title',
						'type'          => 'text',
						'default_value' => 'Why Choose It\'s an Art Party?',
					),
					array(
						'key'   => 'field_about_why_description',
						'label' => 'Description',
						'name'  => 'about_why_description',
						'type'  => 'textarea',
						'rows'  => 2,
					),
					array(
						'key'          => 'field_about_why_features',
						'label'        => 'Features List',
						'name'         => 'about_why_features',
						'type'         => 'repeater',
						'layout'       => 'table',
						'min'          => 0,
						'max'          => 10,
						'button_label' => 'Add Feature',
						'sub_fields'   => array(
							array(
								'key'   => 'field_awf_text',
								'label' => 'Feature',
								'name'  => 'feature_text',
								'type'  => 'text',
							),
						),
					),
					array(
						'key'           => 'field_about_collage',
						'label'         => 'Collage Images',
						'name'          => 'about_collage_images',
						'type'          => 'gallery',
						'return_format' => 'array',
						'preview_size'  => 'medium',
						'min'           => 0,
						'max'           => 6,
						'instructions'  => 'Add up to 6 images for the gallery grid below the features list.',
					),
				),
				'location'   => $about_location,
				'menu_order' => 22,
			)
		);

		// ── About: Policies ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_about_policies',
				'title'      => 'Policies Section',
				'fields'     => array(
					array(
						'key'           => 'field_about_policies_title',
						'label'         => 'Title',
						'name'          => 'policies_section_policies_title',
						'type'          => 'text',
						'default_value' => 'Other Policies',
					),
					array(
						'key'   => 'field_about_policies_subtitle',
						'label' => 'Subtitle',
						'name'  => 'policies_section_policies_subtitle',
						'type'  => 'textarea',
						'rows'  => 2,
					),
					array(
						'key'          => 'field_about_policies_list',
						'label'        => 'Policies',
						'name'         => 'policies_section_policies',
						'type'         => 'repeater',
						'layout'       => 'block',
						'min'          => 0,
						'max'          => 8,
						'button_label' => 'Add Policy',
						'sub_fields'   => array(
							array(
								'key'     => 'field_ap_title',
								'label'   => 'Title',
								'name'    => 'title',
								'type'    => 'text',
								'wrapper' => array( 'width' => '40' ),
							),
							array(
								'key'     => 'field_ap_description',
								'label'   => 'Description',
								'name'    => 'description',
								'type'    => 'textarea',
								'rows'    => 2,
								'wrapper' => array( 'width' => '40' ),
							),
							array(
								'key'           => 'field_ap_icon_color',
								'label'         => 'Color',
								'name'          => 'icon_color',
								'type'          => 'select',
								'choices'       => array(
									'teal'   => 'Teal',
									'pink'   => 'Pink',
									'gold'   => 'Gold',
									'yellow' => 'Yellow',
									'blue'   => 'Blue',
								),
								'default_value' => 'teal',
								'wrapper'       => array( 'width' => '20' ),
							),
						),
					),
				),
				'location'   => $about_location,
				'menu_order' => 23,
			)
		);

		// ── About: CTA ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_about_cta',
				'title'      => 'CTA Section',
				'fields'     => array(
					array(
						'key'           => 'field_about_cta_heading',
						'label'         => 'Heading',
						'name'          => 'cta_heading',
						'type'          => 'text',
						'default_value' => 'Ready to Book Your Party?',
					),
					array(
						'key'           => 'field_about_cta_phone_label',
						'label'         => 'Phone Label',
						'name'          => 'cta_phone_label',
						'type'          => 'text',
						'default_value' => 'Call or Text:',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_about_cta_phone',
						'label'         => 'Phone Number',
						'name'          => 'cta_phone',
						'type'          => 'text',
						'default_value' => '980-253-4829',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_about_cta_button_text',
						'label'         => 'Button Text',
						'name'          => 'cta_button_text',
						'type'          => 'text',
						'default_value' => 'Book Party Online',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_about_cta_button_url',
						'label'         => 'Button URL',
						'name'          => 'cta_button_url',
						'type'          => 'url',
						'default_value' => '#contact',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_about_cta_bg_image',
						'label'         => 'Background Image',
						'name'          => 'cta_background_image',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
					),
				),
				'location'   => $about_location,
				'menu_order' => 24,
			)
		);

		// ══════════════════════════════════════
		// KIDS BIRTHDAY PARTIES PAGE
		// ══════════════════════════════════════

		$kb_location = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => $kb_id ) ) );

		// ── Kids Birthdays: Hero ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_kb_hero',
				'title'      => 'Hero Section',
				'fields'     => array(
					array(
						'key'           => 'field_kb_hero_quote',
						'label'         => 'Hero Quote',
						'name'          => 'kb_hero_quote',
						'type'          => 'text',
						'default_value' => 'Every child is an artist.',
					),
				),
				'location'   => $kb_location,
				'menu_order' => 25,
			)
		);

		// ── Kids Birthdays: Main Content ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_kb_main',
				'title'      => 'Main Content Section',
				'fields'     => array(
					array(
						'key'          => 'field_kb_description',
						'label'        => 'Description',
						'name'         => 'kb_description',
						'type'         => 'wysiwyg',
						'toolbar'      => 'full',
						'media_upload' => 1,
					),
					array(
						'key'   => 'field_kb_pricing_text',
						'label' => 'Pricing Text',
						'name'  => 'kb_pricing_text',
						'type'  => 'text',
					),
					array(
						'key'          => 'field_kb_features',
						'label'        => 'Feature Badges',
						'name'         => 'kb_features',
						'type'         => 'repeater',
						'layout'       => 'table',
						'min'          => 0,
						'max'          => 6,
						'button_label' => 'Add Badge',
						'sub_fields'   => array(
							array(
								'key'   => 'field_kbf_text',
								'label' => 'Text',
								'name'  => 'feature_text',
								'type'  => 'text',
							),
						),
					),
				),
				'location'   => $kb_location,
				'menu_order' => 26,
			)
		);

		// ── Kids Birthdays: Detail Cards ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_kb_detail_cards',
				'title'      => 'Detail Cards Section',
				'fields'     => array(
					array(
						'key'          => 'field_kb_detail_cards',
						'label'        => 'Detail Cards',
						'name'         => 'kb_detail_cards',
						'type'         => 'repeater',
						'layout'       => 'block',
						'min'          => 0,
						'max'          => 6,
						'button_label' => 'Add Card',
						'sub_fields'   => array(
							array(
								'key'     => 'field_kbd_title',
								'label'   => 'Title',
								'name'    => 'title',
								'type'    => 'text',
								'wrapper' => array( 'width' => '50' ),
							),
							array(
								'key'   => 'field_kbd_description',
								'label' => 'Description',
								'name'  => 'description',
								'type'  => 'textarea',
								'rows'  => 3,
							),
							array(
								'key'           => 'field_kbd_color',
								'label'         => 'Color',
								'name'          => 'color',
								'type'          => 'select',
								'choices'       => array(
									'pink' => 'Pink',
									'teal' => 'Teal',
									'gold' => 'Gold',
								),
								'default_value' => 'pink',
								'wrapper'       => array( 'width' => '50' ),
							),
						),
					),
				),
				'location'   => $kb_location,
				'menu_order' => 27,
			)
		);

		// ── Kids Birthdays: What to Expect ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_kb_expect',
				'title'      => 'What to Expect Section',
				'fields'     => array(
					array(
						'key'           => 'field_kb_expect_title',
						'label'         => 'Title',
						'name'          => 'kb_expect_title',
						'type'          => 'text',
						'default_value' => 'What to Expect',
					),
					array(
						'key'          => 'field_kb_expect_content',
						'label'        => 'Content',
						'name'         => 'kb_expect_content',
						'type'         => 'wysiwyg',
						'toolbar'      => 'full',
						'media_upload' => 0,
					),
				),
				'location'   => $kb_location,
				'menu_order' => 28,
			)
		);

		// ── Kids Birthdays: CTA ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_kb_cta',
				'title'      => 'CTA Section',
				'fields'     => array(
					array(
						'key'           => 'field_kb_cta_title',
						'label'         => 'Heading',
						'name'          => 'kb_cta_title',
						'type'          => 'text',
						'default_value' => 'Plan Your Party Today!',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'     => 'field_kb_cta_subtitle',
						'label'   => 'Subtitle',
						'name'    => 'kb_cta_subtitle',
						'type'    => 'text',
						'wrapper' => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_kb_cta_phone_label',
						'label'         => 'Phone Label',
						'name'          => 'kb_cta_phone_label',
						'type'          => 'text',
						'default_value' => 'Call or Text:',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_kb_cta_phone',
						'label'         => 'Phone Number',
						'name'          => 'kb_cta_phone',
						'type'          => 'text',
						'default_value' => '980-253-4829',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_kb_cta_button_text',
						'label'         => 'Button Text',
						'name'          => 'kb_cta_button_text',
						'type'          => 'text',
						'default_value' => 'Book Now',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'     => 'field_kb_cta_button_url',
						'label'   => 'Button URL',
						'name'    => 'kb_cta_button_url',
						'type'    => 'url',
						'wrapper' => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_kb_cta_background_image',
						'label'         => 'Background Image',
						'name'          => 'kb_cta_background_image',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
					),
				),
				'location'   => $kb_location,
				'menu_order' => 29,
			)
		);

		// ══════════════════════════════════════
		// ART LESSONS PAGE
		// ══════════════════════════════════════

		$al_location = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => $al_id ) ) );

		// ── Art Lessons: Hero ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_al_hero',
				'title'      => 'Hero Section',
				'fields'     => array(
					array(
						'key'           => 'field_al_hero_quote',
						'label'         => 'Hero Quote',
						'name'          => 'al_hero_quote',
						'type'          => 'text',
						'default_value' => 'Art is not what you see, but what you make others see.',
					),
				),
				'location'   => $al_location,
				'menu_order' => 30,
			)
		);

		// ── Art Lessons: Main Content ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_al_main',
				'title'      => 'Main Content Section',
				'fields'     => array(
					array(
						'key'          => 'field_al_description',
						'label'        => 'Description',
						'name'         => 'al_description',
						'type'         => 'wysiwyg',
						'toolbar'      => 'full',
						'media_upload' => 1,
					),
					array(
						'key'   => 'field_al_pricing_text',
						'label' => 'Pricing Text',
						'name'  => 'al_pricing_text',
						'type'  => 'text',
					),
					array(
						'key'          => 'field_al_features',
						'label'        => 'Feature Badges',
						'name'         => 'al_features',
						'type'         => 'repeater',
						'layout'       => 'table',
						'min'          => 0,
						'max'          => 6,
						'button_label' => 'Add Badge',
						'sub_fields'   => array(
							array(
								'key'   => 'field_alf_text',
								'label' => 'Text',
								'name'  => 'feature_text',
								'type'  => 'text',
							),
						),
					),
				),
				'location'   => $al_location,
				'menu_order' => 31,
			)
		);

		// ── Art Lessons: Detail Cards ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_al_detail_cards',
				'title'      => 'Detail Cards Section',
				'fields'     => array(
					array(
						'key'          => 'field_al_detail_cards',
						'label'        => 'Detail Cards',
						'name'         => 'al_detail_cards',
						'type'         => 'repeater',
						'layout'       => 'block',
						'min'          => 0,
						'max'          => 6,
						'button_label' => 'Add Card',
						'sub_fields'   => array(
							array(
								'key'     => 'field_ald_title',
								'label'   => 'Title',
								'name'    => 'title',
								'type'    => 'text',
								'wrapper' => array( 'width' => '50' ),
							),
							array(
								'key'   => 'field_ald_description',
								'label' => 'Description',
								'name'  => 'description',
								'type'  => 'textarea',
								'rows'  => 3,
							),
							array(
								'key'           => 'field_ald_color',
								'label'         => 'Color',
								'name'          => 'color',
								'type'          => 'select',
								'choices'       => array(
									'gold' => 'Gold',
									'teal' => 'Teal',
									'pink' => 'Pink',
								),
								'default_value' => 'gold',
								'wrapper'       => array( 'width' => '50' ),
							),
						),
					),
				),
				'location'   => $al_location,
				'menu_order' => 32,
			)
		);

		// ── Art Lessons: Ideas ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_al_ideas',
				'title'      => 'Ideas Section',
				'fields'     => array(
					array(
						'key'           => 'field_al_ideas_title',
						'label'         => 'Title',
						'name'          => 'al_ideas_title',
						'type'          => 'text',
						'default_value' => 'Ideas to Get You Started',
					),
					array(
						'key'          => 'field_al_ideas_content',
						'label'        => 'Content',
						'name'         => 'al_ideas_content',
						'type'         => 'wysiwyg',
						'toolbar'      => 'full',
						'media_upload' => 0,
					),
				),
				'location'   => $al_location,
				'menu_order' => 33,
			)
		);

		// ── Art Lessons: CTA ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_al_cta',
				'title'      => 'CTA Section',
				'fields'     => array(
					array(
						'key'           => 'field_al_cta_title',
						'label'         => 'Heading',
						'name'          => 'al_cta_title',
						'type'          => 'text',
						'default_value' => 'Contact Me Today!',
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'     => 'field_al_cta_subtitle',
						'label'   => 'Subtitle',
						'name'    => 'al_cta_subtitle',
						'type'    => 'text',
						'wrapper' => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_al_cta_phone_label',
						'label'         => 'Phone Label',
						'name'          => 'al_cta_phone_label',
						'type'          => 'text',
						'default_value' => 'Call or Text:',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_al_cta_phone',
						'label'         => 'Phone Number',
						'name'          => 'al_cta_phone',
						'type'          => 'text',
						'default_value' => '980-253-4829',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_al_cta_button_text',
						'label'         => 'Button Text',
						'name'          => 'al_cta_button_text',
						'type'          => 'text',
						'default_value' => 'Get Started',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'     => 'field_al_cta_button_url',
						'label'   => 'Button URL',
						'name'    => 'al_cta_button_url',
						'type'    => 'url',
						'wrapper' => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_al_cta_background_image',
						'label'         => 'Background Image',
						'name'          => 'al_cta_background_image',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
					),
				),
				'location'   => $al_location,
				'menu_order' => 34,
			)
		);

		// ══════════════════════════════════════
		// CONTACT PAGE
		// ══════════════════════════════════════

		$contact_location = array( array( array( 'param' => 'page', 'operator' => '==', 'value' => $contact_id ) ) );

		// ── Contact: Form Section ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_contact_form',
				'title'      => 'Form Section',
				'fields'     => array(
					array(
						'key'           => 'field_contact_page_form_title',
						'label'         => 'Title',
						'name'          => 'contact_page_form_title',
						'type'          => 'text',
						'default_value' => 'Plan Your Paint Party Today',
					),
					array(
						'key'   => 'field_contact_page_form_subtitle',
						'label' => 'Subtitle',
						'name'  => 'contact_page_form_subtitle',
						'type'  => 'textarea',
						'rows'  => 2,
					),
				),
				'location'   => $contact_location,
				'menu_order' => 35,
			)
		);

		// ── Contact: Hear From You ──
		acf_add_local_field_group(
			array(
				'key'        => 'group_contact_hear',
				'title'      => 'Hear From You Section',
				'fields'     => array(
					array(
						'key'           => 'field_contact_page_hear_title',
						'label'         => 'Title',
						'name'          => 'contact_page_hear_title',
						'type'          => 'text',
						'default_value' => 'I\'d Love to Hear From You',
					),
					array(
						'key'          => 'field_contact_page_hear_text',
						'label'        => 'Text',
						'name'         => 'contact_page_hear_text',
						'type'         => 'wysiwyg',
						'toolbar'      => 'basic',
						'media_upload' => 0,
					),
				),
				'location'   => $contact_location,
				'menu_order' => 36,
			)
		);

		// ══════════════════════════════════════
		// PAGE BUILDER (Flexible Content)
		// ══════════════════════════════════════
		// Shows on all pages EXCEPT dedicated template pages.

		acf_add_local_field_group(
			array(
				'key'      => 'group_page_builder',
				'title'    => 'Page Sections',
				'fields'   => array(
					array(
						'key'          => 'field_pb_sections',
						'label'        => 'Sections',
						'name'         => 'page_sections',
						'type'         => 'flexible_content',
						'button_label' => 'Add Section',
						'layouts'      => array(

							// ── Rich Text ──
							'rich_text' => array(
								'key'        => 'layout_rich_text',
								'name'       => 'rich_text',
								'label'      => 'Rich Text',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'          => 'field_pb_rt_content',
										'label'        => 'Content',
										'name'         => 'content',
										'type'         => 'wysiwyg',
										'toolbar'      => 'full',
										'media_upload' => 1,
									),
									array(
										'key'           => 'field_pb_rt_bg_color',
										'label'         => 'Background Color',
										'name'          => 'background_color',
										'type'          => 'select',
										'choices'       => array(
											'cream' => 'Cream',
											'white' => 'White',
											'light' => 'Light Gray',
											'teal'  => 'Teal',
											'pink'  => 'Pink',
											'dark'  => 'Dark',
										),
										'default_value' => 'cream',
										'wrapper'       => array( 'width' => '30' ),
									),
								),
							),

							// ── Text with Image ──
							'text_with_image' => array(
								'key'        => 'layout_text_with_image',
								'name'       => 'text_with_image',
								'label'      => 'Text with Image',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'   => 'field_pb_ti_heading',
										'label' => 'Heading',
										'name'  => 'heading',
										'type'  => 'text',
									),
									array(
										'key'          => 'field_pb_ti_content',
										'label'        => 'Content',
										'name'         => 'content',
										'type'         => 'wysiwyg',
										'toolbar'      => 'full',
										'media_upload' => 0,
									),
									array(
										'key'           => 'field_pb_ti_image',
										'label'         => 'Image',
										'name'          => 'image',
										'type'          => 'image',
										'return_format' => 'array',
										'preview_size'  => 'medium',
									),
									array(
										'key'           => 'field_pb_ti_image_position',
										'label'         => 'Image Position',
										'name'          => 'image_position',
										'type'          => 'select',
										'choices'       => array(
											'right' => 'Right',
											'left'  => 'Left',
										),
										'default_value' => 'right',
										'wrapper'       => array( 'width' => '30' ),
									),
									array(
										'key'           => 'field_pb_ti_bg_color',
										'label'         => 'Background Color',
										'name'          => 'background_color',
										'type'          => 'select',
										'choices'       => array(
											'cream' => 'Cream',
											'white' => 'White',
											'light' => 'Light Gray',
											'teal'  => 'Teal',
											'pink'  => 'Pink',
											'dark'  => 'Dark',
										),
										'default_value' => 'cream',
										'wrapper'       => array( 'width' => '30' ),
									),
									array(
										'key'     => 'field_pb_ti_button_text',
										'label'   => 'Button Text',
										'name'    => 'button_text',
										'type'    => 'text',
										'wrapper' => array( 'width' => '35' ),
									),
									array(
										'key'     => 'field_pb_ti_button_url',
										'label'   => 'Button URL',
										'name'    => 'button_url',
										'type'    => 'url',
										'wrapper' => array( 'width' => '35' ),
									),
								),
							),

							// ── Feature Cards ──
							'feature_cards' => array(
								'key'        => 'layout_feature_cards',
								'name'       => 'feature_cards',
								'label'      => 'Feature Cards',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'     => 'field_pb_fc_heading',
										'label'   => 'Heading',
										'name'    => 'heading',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'     => 'field_pb_fc_subtext',
										'label'   => 'Subtext',
										'name'    => 'subtext',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'          => 'field_pb_fc_cards',
										'label'        => 'Cards',
										'name'         => 'cards',
										'type'         => 'repeater',
										'layout'       => 'block',
										'min'          => 1,
										'max'          => 3,
										'button_label' => 'Add Card',
										'sub_fields'   => array(
											array(
												'key'           => 'field_pb_fcc_image',
												'label'         => 'Image',
												'name'          => 'image',
												'type'          => 'image',
												'return_format' => 'array',
												'preview_size'  => 'medium',
											),
											array(
												'key'     => 'field_pb_fcc_badge',
												'label'   => 'Badge Text',
												'name'    => 'badge',
												'type'    => 'text',
												'wrapper' => array( 'width' => '50' ),
											),
											array(
												'key'     => 'field_pb_fcc_title',
												'label'   => 'Title',
												'name'    => 'title',
												'type'    => 'text',
												'wrapper' => array( 'width' => '50' ),
											),
											array(
												'key'  => 'field_pb_fcc_description',
												'label' => 'Description',
												'name' => 'description',
												'type' => 'textarea',
												'rows' => 2,
											),
										),
									),
								),
							),

							// ── Gallery ──
							'gallery' => array(
								'key'        => 'layout_gallery',
								'name'       => 'gallery',
								'label'      => 'Gallery',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'     => 'field_pb_gal_heading',
										'label'   => 'Heading',
										'name'    => 'heading',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'     => 'field_pb_gal_subtext',
										'label'   => 'Subtext',
										'name'    => 'subtext',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'          => 'field_pb_gal_images',
										'label'        => 'Images',
										'name'         => 'images',
										'type'         => 'repeater',
										'layout'       => 'table',
										'min'          => 1,
										'max'          => 12,
										'button_label' => 'Add Image',
										'sub_fields'   => array(
											array(
												'key'           => 'field_pb_gali_image',
												'label'         => 'Image',
												'name'          => 'image',
												'type'          => 'image',
												'return_format' => 'array',
												'preview_size'  => 'medium',
											),
										),
									),
								),
							),

							// ── Testimonials ──
							'testimonials' => array(
								'key'        => 'layout_testimonials',
								'name'       => 'testimonials',
								'label'      => 'Testimonials',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'           => 'field_pb_test_heading',
										'label'         => 'Heading',
										'name'          => 'heading',
										'type'          => 'text',
										'default_value' => 'Testimonials',
										'wrapper'       => array( 'width' => '50' ),
									),
									array(
										'key'     => 'field_pb_test_subtext',
										'label'   => 'Subtext',
										'name'    => 'subtext',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'          => 'field_pb_test_items',
										'label'        => 'Testimonials',
										'name'         => 'items',
										'type'         => 'repeater',
										'layout'       => 'block',
										'min'          => 1,
										'max'          => 6,
										'button_label' => 'Add Testimonial',
										'sub_fields'   => array(
											array(
												'key'           => 'field_pb_testi_photo',
												'label'         => 'Photo',
												'name'          => 'photo',
												'type'          => 'image',
												'return_format' => 'array',
												'preview_size'  => 'medium',
												'instructions'  => 'The polaroid photo above the quote.',
											),
											array(
												'key'  => 'field_pb_testi_quote',
												'label' => 'Quote',
												'name' => 'quote',
												'type' => 'textarea',
												'rows' => 3,
											),
											array(
												'key'     => 'field_pb_testi_name',
												'label'   => 'Name',
												'name'    => 'name',
												'type'    => 'text',
												'wrapper' => array( 'width' => '50' ),
											),
											array(
												'key'           => 'field_pb_testi_avatar',
												'label'         => 'Avatar',
												'name'          => 'avatar',
												'type'          => 'image',
												'return_format' => 'array',
												'preview_size'  => 'thumbnail',
												'wrapper'       => array( 'width' => '50' ),
											),
										),
									),
								),
							),

							// ── Pricing ──
							'pricing' => array(
								'key'        => 'layout_pricing',
								'name'       => 'pricing',
								'label'      => 'Pricing',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'     => 'field_pb_pr_heading',
										'label'   => 'Heading',
										'name'    => 'heading',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'     => 'field_pb_pr_subtext',
										'label'   => 'Subtext',
										'name'    => 'subtext',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'          => 'field_pb_pr_plans',
										'label'        => 'Plans',
										'name'         => 'plans',
										'type'         => 'repeater',
										'layout'       => 'block',
										'min'          => 1,
										'max'          => 3,
										'button_label' => 'Add Plan',
										'sub_fields'   => array(
											array(
												'key'     => 'field_pb_prp_title',
												'label'   => 'Title',
												'name'    => 'title',
												'type'    => 'text',
												'wrapper' => array( 'width' => '50' ),
											),
											array(
												'key'           => 'field_pb_prp_color',
												'label'         => 'Color',
												'name'          => 'color',
												'type'          => 'select',
												'choices'       => array(
													'teal' => 'Teal',
													'pink' => 'Pink',
													'gold' => 'Gold',
												),
												'default_value' => 'teal',
												'wrapper'       => array( 'width' => '25' ),
											),
											array(
												'key'     => 'field_pb_prp_popular',
												'label'   => 'Popular?',
												'name'    => 'popular',
												'type'    => 'true_false',
												'ui'      => 1,
												'wrapper' => array( 'width' => '25' ),
											),
											array(
												'key'     => 'field_pb_prp_price',
												'label'   => 'Price',
												'name'    => 'price',
												'type'    => 'text',
												'wrapper' => array( 'width' => '25' ),
											),
											array(
												'key'           => 'field_pb_prp_price_label',
												'label'         => 'Price Label',
												'name'          => 'price_label',
												'type'          => 'text',
												'default_value' => 'Starting Price',
												'wrapper'       => array( 'width' => '25' ),
											),
											array(
												'key'          => 'field_pb_prp_features',
												'label'        => 'Features',
												'name'         => 'features',
												'type'         => 'textarea',
												'rows'         => 5,
												'instructions' => 'One feature per line.',
											),
											array(
												'key'           => 'field_pb_prp_button_text',
												'label'         => 'Button Text',
												'name'          => 'button_text',
												'type'          => 'text',
												'default_value' => 'Read More',
												'wrapper'       => array( 'width' => '50' ),
											),
											array(
												'key'     => 'field_pb_prp_button_url',
												'label'   => 'Button URL',
												'name'    => 'button_url',
												'type'    => 'url',
												'wrapper' => array( 'width' => '50' ),
											),
										),
									),
								),
							),

							// ── FAQ / Accordion ──
							'faq' => array(
								'key'        => 'layout_faq',
								'name'       => 'faq',
								'label'      => 'FAQ / Accordion',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'     => 'field_pb_faq_heading',
										'label'   => 'Heading',
										'name'    => 'heading',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'     => 'field_pb_faq_subtext',
										'label'   => 'Subtext',
										'name'    => 'subtext',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'           => 'field_pb_faq_bg_color',
										'label'         => 'Background Color',
										'name'          => 'background_color',
										'type'          => 'select',
										'choices'       => array(
											'cream' => 'Cream',
											'white' => 'White',
											'light' => 'Light Gray',
											'teal'  => 'Teal',
											'pink'  => 'Pink',
											'dark'  => 'Dark',
										),
										'default_value' => 'cream',
										'wrapper'       => array( 'width' => '30' ),
									),
									array(
										'key'          => 'field_pb_faq_items',
										'label'        => 'Questions',
										'name'         => 'items',
										'type'         => 'repeater',
										'layout'       => 'block',
										'min'          => 1,
										'max'          => 20,
										'button_label' => 'Add Question',
										'sub_fields'   => array(
											array(
												'key'   => 'field_pb_faqi_question',
												'label' => 'Question',
												'name'  => 'question',
												'type'  => 'text',
											),
											array(
												'key'          => 'field_pb_faqi_answer',
												'label'        => 'Answer',
												'name'         => 'answer',
												'type'         => 'wysiwyg',
												'toolbar'      => 'basic',
												'media_upload' => 0,
												'rows'         => 3,
											),
										),
									),
								),
							),

							// ── Video Embed ──
							'video_embed' => array(
								'key'        => 'layout_video_embed',
								'name'       => 'video_embed',
								'label'      => 'Video Embed',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'     => 'field_pb_vid_heading',
										'label'   => 'Heading',
										'name'    => 'heading',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'     => 'field_pb_vid_description',
										'label'   => 'Description',
										'name'    => 'description',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'          => 'field_pb_vid_url',
										'label'        => 'Video URL',
										'name'         => 'video_url',
										'type'         => 'url',
										'instructions' => 'Paste a YouTube or Vimeo URL.',
									),
									array(
										'key'           => 'field_pb_vid_bg_color',
										'label'         => 'Background Color',
										'name'          => 'background_color',
										'type'          => 'select',
										'choices'       => array(
											'cream' => 'Cream',
											'white' => 'White',
											'light' => 'Light Gray',
											'teal'  => 'Teal',
											'pink'  => 'Pink',
											'dark'  => 'Dark',
										),
										'default_value' => 'cream',
										'wrapper'       => array( 'width' => '30' ),
									),
								),
							),

							// ── CTA Banner ──
							'cta_banner' => array(
								'key'        => 'layout_cta_banner',
								'name'       => 'cta_banner',
								'label'      => 'CTA Banner',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'     => 'field_pb_ctab_heading',
										'label'   => 'Heading',
										'name'    => 'heading',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'     => 'field_pb_ctab_subtext',
										'label'   => 'Subtext',
										'name'    => 'subtext',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'     => 'field_pb_ctab_button_text',
										'label'   => 'Button Text',
										'name'    => 'button_text',
										'type'    => 'text',
										'wrapper' => array( 'width' => '33' ),
									),
									array(
										'key'     => 'field_pb_ctab_button_url',
										'label'   => 'Button URL',
										'name'    => 'button_url',
										'type'    => 'url',
										'wrapper' => array( 'width' => '33' ),
									),
									array(
										'key'           => 'field_pb_ctab_bg_color',
										'label'         => 'Background Color',
										'name'          => 'background_color',
										'type'          => 'select',
										'choices'       => array(
											'pink' => 'Pink',
											'teal' => 'Teal',
											'gold' => 'Gold',
											'dark' => 'Dark',
										),
										'default_value' => 'pink',
										'wrapper'       => array( 'width' => '33' ),
									),
								),
							),

							// ── Team / Staff ──
							'team' => array(
								'key'        => 'layout_team',
								'name'       => 'team',
								'label'      => 'Team / Staff',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'     => 'field_pb_team_heading',
										'label'   => 'Heading',
										'name'    => 'heading',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'     => 'field_pb_team_subtext',
										'label'   => 'Subtext',
										'name'    => 'subtext',
										'type'    => 'text',
										'wrapper' => array( 'width' => '50' ),
									),
									array(
										'key'           => 'field_pb_team_bg_color',
										'label'         => 'Background Color',
										'name'          => 'background_color',
										'type'          => 'select',
										'choices'       => array(
											'cream' => 'Cream',
											'white' => 'White',
											'light' => 'Light Gray',
											'teal'  => 'Teal',
											'pink'  => 'Pink',
											'dark'  => 'Dark',
										),
										'default_value' => 'cream',
										'wrapper'       => array( 'width' => '30' ),
									),
									array(
										'key'          => 'field_pb_team_members',
										'label'        => 'Members',
										'name'         => 'members',
										'type'         => 'repeater',
										'layout'       => 'block',
										'min'          => 1,
										'max'          => 6,
										'button_label' => 'Add Member',
										'sub_fields'   => array(
											array(
												'key'           => 'field_pb_teamm_photo',
												'label'         => 'Photo',
												'name'          => 'photo',
												'type'          => 'image',
												'return_format' => 'array',
												'preview_size'  => 'medium',
											),
											array(
												'key'     => 'field_pb_teamm_name',
												'label'   => 'Name',
												'name'    => 'name',
												'type'    => 'text',
												'wrapper' => array( 'width' => '50' ),
											),
											array(
												'key'     => 'field_pb_teamm_role',
												'label'   => 'Role',
												'name'    => 'role',
												'type'    => 'text',
												'wrapper' => array( 'width' => '50' ),
											),
											array(
												'key'  => 'field_pb_teamm_bio',
												'label' => 'Bio',
												'name' => 'bio',
												'type' => 'textarea',
												'rows' => 3,
											),
										),
									),
								),
							),

							// ── Logo Carousel ──
							'logo_carousel' => array(
								'key'        => 'layout_logo_carousel',
								'name'       => 'logo_carousel',
								'label'      => 'Logo Carousel',
								'display'    => 'block',
								'sub_fields' => array(
									array(
										'key'           => 'field_pb_lc_heading',
										'label'         => 'Heading',
										'name'          => 'heading',
										'type'          => 'text',
										'default_value' => 'As Seen In',
									),
									array(
										'key'          => 'field_pb_lc_logos',
										'label'        => 'Logos',
										'name'         => 'logos',
										'type'         => 'repeater',
										'layout'       => 'table',
										'min'          => 1,
										'max'          => 8,
										'button_label' => 'Add Logo',
										'sub_fields'   => array(
											array(
												'key'           => 'field_pb_lcl_logo',
												'label'         => 'Logo',
												'name'          => 'logo',
												'type'          => 'image',
												'return_format' => 'array',
												'preview_size'  => 'thumbnail',
											),
											array(
												'key'   => 'field_pb_lcl_name',
												'label' => 'Name',
												'name'  => 'name',
												'type'  => 'text',
											),
										),
									),
								),
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'page',
						),
						array(
							'param'    => 'page_type',
							'operator' => '!=',
							'value'    => 'front_page',
						),
						array(
							'param'    => 'page',
							'operator' => '!=',
							'value'    => $blog_id,
						),
						array(
							'param'    => 'page',
							'operator' => '!=',
							'value'    => $about_id,
						),
						array(
							'param'    => 'page',
							'operator' => '!=',
							'value'    => $kb_id,
						),
						array(
							'param'    => 'page',
							'operator' => '!=',
							'value'    => $al_id,
						),
						array(
							'param'    => 'page',
							'operator' => '!=',
							'value'    => $contact_id,
						),
					),
				),
				'menu_order' => 30,
			)
		);
	}
);
