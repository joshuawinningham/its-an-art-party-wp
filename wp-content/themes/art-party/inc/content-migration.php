<?php
/**
 * One-time Content Migration Script
 *
 * Maps old meta keys (from the imported database) to new SCF field names.
 * Trigger: Visit /wp-admin/?migrate_content=1 as an admin user.
 *
 * @package Art_Party
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_init',
	function () {
		if ( ! isset( $_GET['migrate_content'] ) || '1' !== $_GET['migrate_content'] ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized' );
		}

		$log = array();

		// ──────────────────────────────────────
		// Home Page (ID 1731)
		// ──────────────────────────────────────
		$home_id      = (int) get_option( 'page_on_front' );
		$home_mappings = array(
			// Hero section.
			'hero_section_hero_subheadline'  => 'hero_subtitle',
			'hero_section_hero_description'  => 'hero_text',
			'hero_section_hero_button_text'  => 'hero_cta_text',
			'hero_section_hero_button_link'  => 'hero_cta_url',
			'hero_section_hero_image'        => 'hero_background_image',
			// About section.
			'about_section_title'            => 'about_heading',
			'about_section_content'          => 'about_text',
			'about_section_zip_codes'        => 'service_area_text',
			'about_section_art_lessons_content' => 'art_lessons_text',
			// CTA section.
			'cta_section_heading'            => 'cta_heading',
			'cta_section_phone'              => 'cta_phone',
			'cta_section_button_text'        => 'cta_button_text',
			'cta_section_button_url'         => 'cta_button_url',
			'cta_section_background_image'   => 'cta_background_image',
			// Contact section.
			'contact_section_heading'        => 'contact_heading',
			'contact_section_subtitle'       => 'contact_subtitle',
			'contact_section_address'        => 'contact_address',
			'contact_section_email'          => 'contact_email',
			'contact_section_phone'          => 'contact_phone',
			// Gallery.
			'gallery_section_heading'        => 'gallery_heading',
			'gallery_section_subtext'        => 'gallery_subtext',
			// Party Options.
			'party_options_heading'          => 'parties_heading',
			'party_options_subtext'          => 'parties_subtext',
			// Pricing.
			'pricing_section_heading'        => 'pricing_heading',
			'pricing_section_subtext'        => 'pricing_subtext',
		);

		if ( $home_id ) {
			$log[] = "=== HOME PAGE (ID: {$home_id}) ===";
			$log   = array_merge( $log, art_party_migrate_fields( $home_id, $home_mappings ) );

			// Migrate testimonials repeater.
			$log = array_merge( $log, art_party_migrate_repeater(
				$home_id,
				'testimonials',
				array(
					'author' => 'name',
				)
			) );

			// Migrate feature_cards repeater.
			$log = array_merge( $log, art_party_migrate_repeater(
				$home_id,
				'feature_cards',
				array()
			) );
		}

		// ──────────────────────────────────────
		// About Page (ID 1733)
		// ──────────────────────────────────────
		$about_page = get_page_by_path( 'about' );
		$about_id   = $about_page ? $about_page->ID : 0;

		if ( $about_id ) {
			$about_mappings = array(
				'hero_subtitle_quote'              => 'about_hero_quote',
				'intro_section_intro_text'         => 'about_intro_text',
				'intro_section_owner_name'         => 'about_owner_name',
				'intro_section_owner_title'        => 'about_owner_title',
				'intro_section_owner_photo'        => 'about_owner_photo',
				'about_me_about_me_content'        => 'about_bio',
				'about_me_content'                 => 'about_bio',
				'why_choose_section_title'         => 'about_why_title',
				'why_choose_section_description'   => 'about_why_description',
			);
			$log[] = '';
			$log[] = "=== ABOUT PAGE (ID: {$about_id}) ===";
			$log   = array_merge( $log, art_party_migrate_fields( $about_id, $about_mappings ) );

			// Migrate why_choose_section features repeater.
			$log = array_merge( $log, art_party_migrate_repeater(
				$about_id,
				'about_why_features',
				array(),
				'why_choose_section_features'
			) );
		}

		// ──────────────────────────────────────
		// Kids Birthdays Page (ID 1800)
		// ──────────────────────────────────────
		$kb_page = get_page_by_path( 'kids-birthdays' );
		if ( ! $kb_page ) {
			$kb_page = get_page_by_path( 'kids-birthday-art-parties' );
		}
		$kb_id = $kb_page ? $kb_page->ID : 0;

		if ( $kb_id ) {
			$kb_mappings = array(
				'hero_subtitle_quote'           => 'kb_hero_quote',
				'main_content_description'      => 'kb_description',
				'main_content_pricing_text'     => 'kb_pricing_text',
				'what_to_expect_title'          => 'kb_expect_title',
				'what_to_expect_content'        => 'kb_expect_content',
				'cta_section_title'             => 'kb_cta_title',
				'cta_section_subtitle'          => 'kb_cta_subtitle',
			);
			$log[] = '';
			$log[] = "=== KIDS BIRTHDAYS PAGE (ID: {$kb_id}) ===";
			$log   = array_merge( $log, art_party_migrate_fields( $kb_id, $kb_mappings ) );

			// Migrate repeaters.
			$log = array_merge( $log, art_party_migrate_repeater( $kb_id, 'kb_features', array(), 'main_content_features' ) );
			$log = array_merge( $log, art_party_migrate_repeater( $kb_id, 'kb_detail_cards', array(), 'detail_cards' ) );
		}

		// ──────────────────────────────────────
		// Art Lessons Page (ID 1801)
		// ──────────────────────────────────────
		$al_page = get_page_by_path( 'art-lessons' );
		if ( ! $al_page ) {
			$al_page = get_page_by_path( 'kids-art-lessons' );
		}
		$al_id = $al_page ? $al_page->ID : 0;

		if ( $al_id ) {
			$al_mappings = array(
				'hero_subtitle_quote'           => 'al_hero_quote',
				'main_content_description'      => 'al_description',
				'main_content_pricing_text'     => 'al_pricing_text',
				'ideas_title'                   => 'al_ideas_title',
				'ideas_content'                 => 'al_ideas_content',
				'what_to_expect_title'          => 'al_ideas_title',
				'what_to_expect_content'        => 'al_ideas_content',
				'cta_section_title'             => 'al_cta_title',
				'cta_section_subtitle'          => 'al_cta_subtitle',
			);
			$log[] = '';
			$log[] = "=== ART LESSONS PAGE (ID: {$al_id}) ===";
			$log   = array_merge( $log, art_party_migrate_fields( $al_id, $al_mappings ) );

			$log = array_merge( $log, art_party_migrate_repeater( $al_id, 'al_features', array(), 'main_content_features' ) );
			$log = array_merge( $log, art_party_migrate_repeater( $al_id, 'al_detail_cards', array(), 'detail_cards' ) );
		}

		// ──────────────────────────────────────
		// Contact Page (ID 1734)
		// ──────────────────────────────────────
		$contact_page = get_page_by_path( 'contact' );
		$contact_id   = $contact_page ? $contact_page->ID : 0;

		if ( $contact_id ) {
			$contact_mappings = array(
				'form_section_title'             => 'contact_page_form_title',
				'form_section_subtitle'          => 'contact_page_form_subtitle',
				'hear_from_you_section_title'    => 'contact_page_hear_title',
				'hear_from_you_section_content'  => 'contact_page_hear_text',
				'hear_from_you_section_text'     => 'contact_page_hear_text',
			);
			$log[] = '';
			$log[] = "=== CONTACT PAGE (ID: {$contact_id}) ===";
			$log   = array_merge( $log, art_party_migrate_fields( $contact_id, $contact_mappings ) );
		}

		// Output log.
		echo '<div style="font-family:monospace; padding:40px; max-width:800px; margin:0 auto;">';
		echo '<h1>Content Migration Results</h1>';
		echo '<pre>' . esc_html( implode( "\n", $log ) ) . '</pre>';
		echo '<p><a href="' . esc_url( admin_url() ) . '">Back to Dashboard</a></p>';
		echo '</div>';
		exit;
	}
);

/**
 * Migrate simple fields from old meta keys to new ones.
 *
 * @param int   $post_id  The post ID.
 * @param array $mappings Array of old_key => new_key.
 * @return array Log messages.
 */
function art_party_migrate_fields( $post_id, $mappings ) {
	$log = array();

	foreach ( $mappings as $old_key => $new_key ) {
		$old_value = get_post_meta( $post_id, $old_key, true );
		$new_value = get_post_meta( $post_id, $new_key, true );

		if ( ! empty( $old_value ) && empty( $new_value ) ) {
			update_post_meta( $post_id, $new_key, $old_value );

			// Copy the ACF reference key if it exists.
			$old_ref = get_post_meta( $post_id, '_' . $old_key, true );
			if ( $old_ref ) {
				$new_ref = str_replace( $old_key, $new_key, $old_ref );
				update_post_meta( $post_id, '_' . $new_key, $new_ref );
			}

			$display = is_array( $old_value ) ? wp_json_encode( $old_value ) : substr( (string) $old_value, 0, 80 );
			$log[]   = "  MIGRATED: {$old_key} => {$new_key} ({$display})";
		} elseif ( ! empty( $new_value ) ) {
			$log[] = "  SKIPPED:  {$old_key} => {$new_key} (new key already has data)";
		} else {
			$log[] = "  EMPTY:    {$old_key} (no old data found)";
		}
	}

	return $log;
}

/**
 * Migrate a repeater field.
 *
 * @param int    $post_id      The post ID.
 * @param string $new_repeater New repeater field name.
 * @param array  $sub_mappings Sub-field name mappings (old => new).
 * @param string $old_repeater Old repeater field name (defaults to $new_repeater).
 * @return array Log messages.
 */
function art_party_migrate_repeater( $post_id, $new_repeater, $sub_mappings = array(), $old_repeater = '' ) {
	$log = array();

	if ( empty( $old_repeater ) ) {
		$old_repeater = $new_repeater;
	}

	$count = get_post_meta( $post_id, $old_repeater, true );
	if ( empty( $count ) || ! is_numeric( $count ) ) {
		$log[] = "  REPEATER: {$old_repeater} => {$new_repeater} (no repeater count found)";
		return $log;
	}

	$new_count = get_post_meta( $post_id, $new_repeater, true );
	if ( ! empty( $new_count ) && $old_repeater !== $new_repeater ) {
		$log[] = "  REPEATER: {$old_repeater} => {$new_repeater} (already migrated)";
		return $log;
	}

	// Only update the count if repeater names differ.
	if ( $old_repeater !== $new_repeater ) {
		update_post_meta( $post_id, $new_repeater, $count );
	}

	$count = (int) $count;
	for ( $i = 0; $i < $count; $i++ ) {
		// Get all meta for this repeater row.
		$all_meta = get_post_meta( $post_id );
		$prefix   = $old_repeater . '_' . $i . '_';

		foreach ( $all_meta as $meta_key => $meta_values ) {
			if ( 0 !== strpos( $meta_key, $prefix ) ) {
				continue;
			}
			if ( 0 === strpos( $meta_key, '_' ) ) {
				continue;
			}

			$sub_field = substr( $meta_key, strlen( $prefix ) );
			$new_sub   = isset( $sub_mappings[ $sub_field ] ) ? $sub_mappings[ $sub_field ] : $sub_field;
			$new_key   = $new_repeater . '_' . $i . '_' . $new_sub;

			if ( $meta_key !== $new_key ) {
				$value = $meta_values[0];
				update_post_meta( $post_id, $new_key, maybe_unserialize( $value ) );

				// Copy reference.
				$old_ref = get_post_meta( $post_id, '_' . $meta_key, true );
				if ( $old_ref ) {
					update_post_meta( $post_id, '_' . $new_key, $old_ref );
				}
			}
		}
	}

	$log[] = "  REPEATER: {$old_repeater} => {$new_repeater} ({$count} rows migrated)";
	return $log;
}
