<?php
/**
 * Inquiries Custom Post Type
 *
 * Stores contact form submissions as posts in wp-admin.
 *
 * @package Art_Party
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the art_party_inquiry custom post type.
 */
add_action(
	'init',
	function () {
		register_post_type(
			'art_party_inquiry',
			array(
				'labels'              => array(
					'name'               => __( 'Inquiries', 'art-party' ),
					'singular_name'      => __( 'Inquiry', 'art-party' ),
					'menu_name'          => __( 'Inquiries', 'art-party' ),
					'all_items'          => __( 'All Inquiries', 'art-party' ),
					'view_item'          => __( 'View Inquiry', 'art-party' ),
					'search_items'       => __( 'Search Inquiries', 'art-party' ),
					'not_found'          => __( 'No inquiries found.', 'art-party' ),
					'not_found_in_trash' => __( 'No inquiries found in Trash.', 'art-party' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'menu_position'       => 25,
				'menu_icon'           => 'dashicons-email-alt',
				'supports'            => array( 'title' ),
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'capabilities'        => array(
					'create_posts' => 'do_not_allow',
				),
				'map_meta_cap'        => true,
			)
		);
	}
);

/**
 * Disable Gutenberg for art_party_inquiry post type.
 */
add_filter(
	'use_block_editor_for_post_type',
	function ( $use, $post_type ) {
		if ( 'art_party_inquiry' === $post_type ) {
			return false;
		}
		return $use;
	},
	10,
	2
);

/**
 * Add custom admin columns for the inquiries list.
 */
add_filter(
	'manage_art_party_inquiry_posts_columns',
	function ( $columns ) {
		$new_columns         = array();
		$new_columns['cb']   = $columns['cb'];
		$new_columns['title'] = __( 'Name', 'art-party' );
		$new_columns['email'] = __( 'Email', 'art-party' );
		$new_columns['phone'] = __( 'Phone', 'art-party' );
		$new_columns['date']  = __( 'Date', 'art-party' );
		return $new_columns;
	}
);

/**
 * Populate custom column values.
 */
add_action(
	'manage_art_party_inquiry_posts_custom_column',
	function ( $column, $post_id ) {
		switch ( $column ) {
			case 'email':
				echo esc_html( get_post_meta( $post_id, '_inquiry_email', true ) );
				break;
			case 'phone':
				echo esc_html( get_post_meta( $post_id, '_inquiry_phone', true ) );
				break;
		}
	},
	10,
	2
);

/**
 * Make the date column sortable (default sort: newest first).
 */
add_filter(
	'manage_edit-art_party_inquiry_sortable_columns',
	function ( $columns ) {
		$columns['date'] = 'date';
		return $columns;
	}
);

/**
 * Remove row actions — keep only View and Trash.
 */
add_filter(
	'post_row_actions',
	function ( $actions, $post ) {
		if ( 'art_party_inquiry' === $post->post_type ) {
			$allowed = array();
			if ( isset( $actions['view'] ) ) {
				$allowed['view'] = $actions['view'];
			}
			if ( isset( $actions['trash'] ) ) {
				$allowed['trash'] = $actions['trash'];
			}
			return $allowed;
		}
		return $actions;
	},
	10,
	2
);

/**
 * Add a read-only meta box on the single inquiry edit screen.
 */
add_action(
	'add_meta_boxes',
	function () {
		add_meta_box(
			'art_party_inquiry_details',
			__( 'Inquiry Details', 'art-party' ),
			'art_party_render_inquiry_meta_box',
			'art_party_inquiry',
			'normal',
			'high'
		);
	}
);

/**
 * Render the Inquiry Details meta box.
 *
 * @param WP_Post $post The post object.
 */
function art_party_render_inquiry_meta_box( $post ) {
	$fields = array(
		'_inquiry_email'   => __( 'Email', 'art-party' ),
		'_inquiry_phone'   => __( 'Phone', 'art-party' ),
		'_inquiry_message' => __( 'Message', 'art-party' ),
	);

	echo '<table class="form-table" role="presentation"><tbody>';

	foreach ( $fields as $meta_key => $label ) {
		$value = get_post_meta( $post->ID, $meta_key, true );
		echo '<tr>';
		echo '<th scope="row">' . esc_html( $label ) . '</th>';
		if ( '_inquiry_message' === $meta_key ) {
			echo '<td><div style="white-space: pre-wrap; background: #f9f9f9; padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px;">' . esc_html( $value ) . '</div></td>';
		} else {
			echo '<td>' . esc_html( $value ) . '</td>';
		}
		echo '</tr>';
	}

	echo '</tbody></table>';
}

/**
 * Hide the title input from being editable — display it as read-only text.
 */
add_action(
	'admin_head',
	function () {
		$screen = get_current_screen();
		if ( $screen && 'art_party_inquiry' === $screen->post_type && 'post' === $screen->base ) {
			echo '<style>#titlewrap #title { background: #f9f9f9; pointer-events: none; }</style>';
		}
	}
);
