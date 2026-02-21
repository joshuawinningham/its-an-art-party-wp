<?php
/**
 * SCF Field Seeder
 *
 * Imports images from assets/images/ into the Media Library and populates
 * SCF fields on the front page so the client can manage them from wp-admin.
 *
 * Trigger: Visit /wp-admin/?seed_scf_fields=1 while logged in as admin.
 *
 * @package Art_Party
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_init',
	function () {
		if ( ! isset( $_GET['seed_scf_fields'] ) || '1' !== $_GET['seed_scf_fields'] ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized.' );
		}

		if ( ! function_exists( 'get_field' ) || ! function_exists( 'update_field' ) ) {
			wp_die( 'SCF/ACF plugin must be active before running the seeder.' );
		}

		$front_page_id = (int) get_option( 'page_on_front' );
		if ( ! $front_page_id ) {
			wp_die( 'No front page set. Go to Settings > Reading and set a static front page first.' );
		}

		$img_dir  = get_template_directory() . '/assets/images';
		$imported = array(); // Cache: filename => attachment ID.

		/**
		 * Import a theme image into the Media Library.
		 *
		 * @param string $filename File name inside assets/images/.
		 * @return int Attachment ID, or 0 on failure.
		 */
		$import_image = function ( $filename ) use ( $img_dir, &$imported ) {
			// Return cached ID if already imported this run.
			if ( isset( $imported[ $filename ] ) ) {
				return $imported[ $filename ];
			}

			$filepath = $img_dir . '/' . $filename;
			if ( ! file_exists( $filepath ) ) {
				$imported[ $filename ] = 0;
				return 0;
			}

			// Check if already in Media Library (avoid duplicates).
			$existing = get_posts(
				array(
					'post_type'   => 'attachment',
					'post_status' => 'inherit',
					'meta_query'  => array(
						array(
							'key'   => '_art_party_source_file',
							'value' => $filename,
						),
					),
					'numberposts' => 1,
					'fields'      => 'ids',
				)
			);

			if ( ! empty( $existing ) ) {
				$imported[ $filename ] = $existing[0];
				return $existing[0];
			}

			// Copy file to uploads directory.
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';

			$upload_dir = wp_upload_dir();
			$new_file   = $upload_dir['path'] . '/' . $filename;

			// Avoid overwriting existing uploads.
			if ( file_exists( $new_file ) ) {
				$info     = pathinfo( $filename );
				$new_file = $upload_dir['path'] . '/' . $info['filename'] . '-' . wp_generate_password( 4, false ) . '.' . $info['extension'];
			}

			copy( $filepath, $new_file );

			$filetype   = wp_check_filetype( $new_file );
			$title      = sanitize_title( pathinfo( $filename, PATHINFO_FILENAME ) );
			$attachment = array(
				'post_mime_type' => $filetype['type'],
				'post_title'    => $title,
				'post_content'  => '',
				'post_status'   => 'inherit',
			);

			$attach_id = wp_insert_attachment( $attachment, $new_file );
			if ( is_wp_error( $attach_id ) || ! $attach_id ) {
				$imported[ $filename ] = 0;
				return 0;
			}

			$metadata = wp_generate_attachment_metadata( $attach_id, $new_file );
			wp_update_attachment_metadata( $attach_id, $metadata );

			// Tag it so we can detect duplicates on re-run.
			update_post_meta( $attach_id, '_art_party_source_file', $filename );

			$imported[ $filename ] = $attach_id;
			return $attach_id;
		};

		// ──────────────────────────────────────
		// Hero Section
		// ──────────────────────────────────────
		$hero_bg_id = $import_image( 'hero-bg.jpg' );
		if ( $hero_bg_id ) {
			update_field( 'hero_background_image', $hero_bg_id, $front_page_id );
		}
		update_field( 'hero_subtitle', 'CELEBRATE AND CREATE!', $front_page_id );
		update_field( 'hero_text', 'Mobile art and canvas painting parties with all supplies included for ages 4 and up', $front_page_id );
		update_field( 'hero_cta_text', 'Request Your Party', $front_page_id );
		update_field( 'hero_cta_url', '#book', $front_page_id );

		// ──────────────────────────────────────
		// Feature Cards
		// ──────────────────────────────────────
		$feature_cards = array(
			array(
				'image'       => $import_image( 'custom-parties.jpg' ),
				'badge'       => 'Custom',
				'title'       => 'Custom Parties',
				'description' => 'I will work with your party theme to create an art project everyone will enjoy!',
			),
			array(
				'image'       => $import_image( 'supplies-included.jpg' ),
				'badge'       => 'Included',
				'title'       => 'Supplies Included',
				'description' => 'All art supplies are included in the party price along with full setup and clean-up.',
			),
			array(
				'image'       => $import_image( 'mobile-parties.jpg' ),
				'badge'       => 'Mobile',
				'title'       => 'Mobile Parties',
				'description' => 'Canvas painting parties for kids ages 4 and up. I come to your home, park, or party location.',
			),
		);
		update_field( 'feature_cards', $feature_cards, $front_page_id );

		// ──────────────────────────────────────
		// About Section
		// ──────────────────────────────────────
		$about_img_id = $import_image( 'girl-painting.png' );
		if ( $about_img_id ) {
			update_field( 'about_image', $about_img_id, $front_page_id );
		}
		update_field( 'about_heading', 'Charlotte Painting Parties for Kids', $front_page_id );
		update_field( 'about_text', '<p>It\'s an Art Party is a mobile art and paint party service! I specialize in <strong>kids birthday parties</strong> including canvas painting and mixed media art projects for ages 4 and up. I bring the creativity to you with all supplies included.</p><p>My goal is for children to experience the fun of art and paint in a celebratory atmosphere. Art parties fuel their creativity with personalized projects that create unforgettable memories.</p><p><a href="#contact">Contact me</a> today to plan your next party!</p>', $front_page_id );
		update_field( 'about_cta_text', 'Read More', $front_page_id );
		update_field( 'art_lessons_text', 'I also offer options for art lessons in small groups for ages 4 and up. Provide your kids with a creative outlet through one-on-one instruction and encouragement. Art provides many developmental benefits and may even improve academic performance.', $front_page_id );
		update_field( 'service_area_text', '<span class="font-bold text-dark">Service Area:</span> Charlotte, NC and surrounding zip codes — 28207, 28209, 28211, 28210, 28226, 28270, 28105, 28277, 28104, 28173, 29715, 28273, 28278, 28079, 29708, 28078*, 28031*, 28036*', $front_page_id );

		// ──────────────────────────────────────
		// As Seen In
		// ──────────────────────────────────────
		$logo_files = array(
			array( 'file' => 'charlotte-parent.png', 'name' => 'Charlotte Parent' ),
			array( 'file' => 'macaroni-kid.png', 'name' => 'Macaroni Kid' ),
			array( 'file' => 'charlotte-observer.png', 'name' => 'The Charlotte Observer' ),
			array( 'file' => 'creative-child.png', 'name' => 'Creative Child' ),
			array( 'file' => 'brittanys-rabbit-hole.png', 'name' => "Brittany's Rabbit Hole" ),
		);
		$as_seen_in = array();
		foreach ( $logo_files as $logo ) {
			$logo_id = $import_image( $logo['file'] );
			if ( $logo_id ) {
				$as_seen_in[] = array(
					'logo' => $logo_id,
					'name' => $logo['name'],
				);
			}
		}
		if ( ! empty( $as_seen_in ) ) {
			update_field( 'as_seen_in_logos', $as_seen_in, $front_page_id );
		}

		// ──────────────────────────────────────
		// Gallery
		// ──────────────────────────────────────
		update_field( 'gallery_heading', 'Photo Gallery', $front_page_id );
		update_field( 'gallery_subtext', 'Here are a few examples of some great parties!', $front_page_id );

		$gallery_files = array(
			'gallery-1.jpg',
			'gallery-2.jpg',
			'gallery-3.jpg',
			'gallery-4.jpg',
			'gallery-5.jpg',
			'gallery-6.png',
			'gallery-7.jpg',
			'gallery-8.jpg',
			'gallery-9.jpg',
		);
		$gallery_rows = array();
		foreach ( $gallery_files as $file ) {
			$img_id = $import_image( $file );
			if ( $img_id ) {
				$gallery_rows[] = array( 'image' => $img_id );
			}
		}
		if ( ! empty( $gallery_rows ) ) {
			update_field( 'gallery_images', $gallery_rows, $front_page_id );
		}

		// ──────────────────────────────────────
		// Party Options
		// ──────────────────────────────────────
		update_field( 'parties_heading', 'Plan Your Upcoming Party', $front_page_id );
		update_field( 'parties_subtext', 'Mobile party options are endless! Contact me today to help you plan something fantastic.', $front_page_id );

		$party_cards = array(
			array(
				'image'       => $import_image( 'gallery-8.jpg' ),
				'badge'       => 'Indoor',
				'title'       => 'Indoor Party',
				'color'       => 'teal',
				'description' => 'Art parties are messy! Let us handle the prep and clean up of the party area inside your home or venue.',
			),
			array(
				'image'       => $import_image( 'outdoor-party.jpg' ),
				'badge'       => 'Outdoor',
				'title'       => 'Outdoor Party',
				'color'       => 'pink',
				'description' => 'Love the weather? We can set up our art stations outside! Perfect for spring and fall parties.',
			),
			array(
				'image'       => $import_image( 'gallery-9.jpg' ),
				'badge'       => 'Theme',
				'title'       => 'Theme Party',
				'color'       => 'gold',
				'description' => 'Have a creative theme? We can come up with custom paintings to match your theme! Just ask!',
			),
		);
		update_field( 'party_option_cards', $party_cards, $front_page_id );

		// ──────────────────────────────────────
		// Pricing
		// ──────────────────────────────────────
		update_field( 'pricing_heading', 'Choose Your Path to Art!', $front_page_id );
		update_field( 'pricing_subtext', 'Options include do-it-yourself, full-service art parties, or art lessons.', $front_page_id );

		// ──────────────────────────────────────
		// CTA
		// ──────────────────────────────────────
		$cta_bg_id = $import_image( 'book-cta-bg.jpg' );
		if ( $cta_bg_id ) {
			update_field( 'cta_background_image', $cta_bg_id, $front_page_id );
		}
		update_field( 'cta_heading', 'Ready to Book Your Party?', $front_page_id );
		update_field( 'cta_phone', '980-253-4829', $front_page_id );
		update_field( 'cta_button_text', 'Book Party Online', $front_page_id );
		update_field( 'cta_button_url', '#contact', $front_page_id );

		// ──────────────────────────────────────
		// Testimonials
		// ──────────────────────────────────────
		$testimonials = array(
			array(
				'photo'  => $import_image( 'gallery-1.jpg' ),
				'quote'  => "Thank you for the awesome party for my daughter's 11th. They painted a custom otter for our otter themed party. My daughter and her friends loved it!",
				'name'   => 'Juliet',
				'avatar' => $import_image( 'juliet.png' ),
			),
			array(
				'photo'  => $import_image( 'gallery-4.jpg' ),
				'quote'  => "Robin did an amazing job for my daughter's party! For everything you get, the party price is a total bargain and doesn't even compare to what else is out there!",
				'name'   => 'Kelley',
				'avatar' => $import_image( 'kelley.png' ),
			),
			array(
				'photo'  => $import_image( 'gallery-7.jpg' ),
				'quote'  => "Had a great experience with 'It's An Art Party'. Robin brought all of the supplies and guided everyone in a fun project. My daughter loved it.",
				'name'   => 'Lyndsi',
				'avatar' => $import_image( 'lyndsi.png' ),
			),
		);
		update_field( 'testimonials', $testimonials, $front_page_id );

		// ──────────────────────────────────────
		// Contact
		// ──────────────────────────────────────
		update_field( 'contact_heading', 'Plan Your Paint Party Today', $front_page_id );
		update_field( 'contact_subtitle', 'Please include date, time, approx # of painters, age, and location so that we can start creating your custom party!', $front_page_id );
		update_field( 'contact_address', "7845 Colony Rd Ste C4-227\nCharlotte, NC 28226", $front_page_id );
		update_field( 'contact_email', 'robin@itsanartparty.com', $front_page_id );
		update_field( 'contact_phone', '980-253-4829', $front_page_id );

		// Done — redirect with success message.
		wp_safe_redirect( admin_url( 'post.php?post=' . $front_page_id . '&action=edit&seeded=1' ) );
		exit;
	}
);

// Show admin notice after seeding.
add_action(
	'admin_notices',
	function () {
		if ( isset( $_GET['seeded'] ) && '1' === $_GET['seeded'] ) {
			echo '<div class="notice notice-success is-dismissible"><p><strong>SCF fields seeded successfully!</strong> All images have been imported into the Media Library and fields populated.</p></div>';
		}
	}
);
