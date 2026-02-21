<?php
/**
 * Custom Navigation Walker for Tailwind CSS
 *
 * Applies Tailwind utility classes to nav menu links.
 * Supports current-page highlighting and dropdown submenus.
 *
 * @package Art_Party
 */

class Art_Party_Tailwind_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Starts the element output.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$has_children = in_array( 'menu-item-has-children', (array) $item->classes, true );
		$is_active    = in_array( 'current-menu-item', (array) $item->classes, true ) ||
		                in_array( 'current-menu-ancestor', (array) $item->classes, true );

		// Link attributes.
		$atts           = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';

		if ( $is_active ) {
			$atts['aria-current'] = 'page';
		}

		// Top-level link classes.
		$link_classes = 'text-white text-xs font-black uppercase tracking-widest hover:text-gold transition-colors duration-300 relative group';

		if ( $is_active ) {
			$link_classes .= ' text-gold';
		}

		// Parent items with children.
		if ( $has_children && 0 === $depth ) {
			$link_classes .= ' flex items-center gap-1';
		}

		// Submenu item classes.
		if ( $depth > 0 ) {
			$link_classes = 'block px-4 py-2 text-sm text-white font-bold uppercase tracking-wider hover:text-gold hover:bg-white/10 rounded transition-colors';
			if ( $is_active ) {
				$link_classes .= ' text-gold bg-white/10';
			}
		}

		$atts['class'] = $link_classes;
		$atts          = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$item_output = '';

		// Wrap parent items with dropdown container.
		if ( $has_children && 0 === $depth ) {
			$item_output .= '<div class="relative group">';
		}

		$item_output .= '<a' . $attributes . '>';
		$item_output .= esc_html( $title );

		// Add chevron for parent items.
		if ( $has_children && 0 === $depth ) {
			$item_output .= '<svg class="w-3 h-3 ml-1 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>';
		}

		// Gold underline animation for top-level links.
		if ( 0 === $depth ) {
			$underline_width = $is_active ? 'w-full' : 'w-0';
			$item_output    .= '<span class="absolute -bottom-1 left-0 ' . $underline_width . ' h-[3px] bg-gold rounded-full group-hover:w-full transition-all duration-300"></span>';
		}

		$item_output .= '</a>';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}

	/**
	 * End element output.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$has_children = in_array( 'menu-item-has-children', (array) $item->classes, true );

		if ( $has_children && 0 === $depth ) {
			$output .= '</div>';
		}
	}

	/**
	 * Start submenu wrapper.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= '<div class="absolute top-full left-0 pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 w-48 z-50">';
			$output .= '<div class="bg-teal-dark border border-white/10 rounded-lg shadow-xl overflow-hidden p-1 flex flex-col">';
		}
	}

	/**
	 * End submenu wrapper.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= '</div></div>';
		}
	}
}
