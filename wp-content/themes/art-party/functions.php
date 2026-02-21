<?php
/**
 * Art Party functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Art_Party
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function art_party_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Art Party, use a find and replace
		* to change 'art-party' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'art-party', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// Register navigation menus.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'art-party' ),
			'footer' => esc_html__( 'Footer', 'art-party' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'art_party_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'art_party_setup' );

/**
 * Remove the "Category:", "Tag:", etc. prefix from archive titles.
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function art_party_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'art_party_content_width', 800 );
}
add_action( 'after_setup_theme', 'art_party_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function art_party_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'art-party' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'art-party' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer', 'art-party' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Footer widget area.', 'art-party' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title text-white font-semibold mb-4">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'art_party_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function art_party_scripts() {
	// Google Fonts: Chewy + Lato.
	wp_enqueue_style( 'art-party-fonts', 'https://fonts.googleapis.com/css2?family=Chewy&family=Lato:wght@400;700;900&display=swap', array(), null );

	// Main Tailwind CSS.
	wp_enqueue_style( 'art-party-tailwind', get_template_directory_uri() . '/assets/css/main.css', array( 'art-party-fonts' ), _S_VERSION );

	// WordPress required style.css (contains theme header only).
	wp_enqueue_style( 'art-party-style', get_stylesheet_uri(), array( 'art-party-tailwind' ), _S_VERSION );
	wp_style_add_data( 'art-party-style', 'rtl', 'replace' );

	wp_enqueue_script( 'art-party-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );
	wp_enqueue_script( 'art-party-animations', get_template_directory_uri() . '/js/animations.js', array(), _S_VERSION, true );

	// Contact form script (on contact page and front page).
	if ( is_page( 'contact' ) || is_front_page() ) {
		wp_enqueue_script( 'art-party-contact-form', get_template_directory_uri() . '/js/contact-form.js', array(), _S_VERSION, true );
		wp_localize_script(
			'art-party-contact-form',
			'artPartyContactForm',
			array(
				'restUrl'   => esc_url_raw( rest_url( 'art-party/v1/inquiry' ) ),
				'restNonce' => wp_create_nonce( 'wp_rest' ),
			)
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'art_party_scripts' );

/**
 * Custom navigation walker for Tailwind CSS.
 */
require get_template_directory() . '/inc/class-tailwind-nav-walker.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Contact form REST API handler.
 */
require get_template_directory() . '/inc/contact-form-handler.php';

/**
 * Inquiries custom post type (stores form submissions).
 */
require get_template_directory() . '/inc/inquiry-post-type.php';

/**
 * SCF/ACF Field Groups (registered via PHP for version control).
 */
require get_template_directory() . '/inc/acf-fields.php';

/**
 * SCF Field Seeder (populates fields with default content + images).
 */
require get_template_directory() . '/inc/scf-seeder.php';

/**
 * Content migration (one-time use).
 */
require get_template_directory() . '/inc/content-migration.php';

/**
 * Map alternate page slugs to the correct page template.
 *
 * The old site may use "kids-birthday-art-parties" or "kids-art-lessons" as slugs,
 * but our templates are page-kids-birthdays.php and page-art-lessons.php.
 */
add_filter(
	'page_template',
	function ( $template ) {
		global $post;
		if ( ! $post ) {
			return $template;
		}
		$slug_map = array(
			'kids-birthday-art-parties' => 'page-kids-birthdays.php',
			'kids-art-lessons'          => 'page-art-lessons.php',
		);
		if ( isset( $slug_map[ $post->post_name ] ) ) {
			$new_template = locate_template( $slug_map[ $post->post_name ] );
			if ( $new_template ) {
				return $new_template;
			}
		}
		return $template;
	}
);

/**
 * Disable Gutenberg for pages that use SCF fields.
 */
add_filter(
	'use_block_editor_for_post',
	function ( $use_block_editor, $post ) {
		if ( 'page' !== $post->post_type ) {
			return $use_block_editor;
		}
		// Disable for front page.
		if ( (int) get_option( 'page_on_front' ) === $post->ID ) {
			return false;
		}
		// Disable for blog listing page (content is ignored, home.php controls output).
		if ( (int) get_option( 'page_for_posts' ) === $post->ID ) {
			return false;
		}
		// Disable for interior pages with SCF-driven templates.
		$scf_slugs = array( 'about', 'kids-birthdays', 'kids-birthday-art-parties', 'art-lessons', 'kids-art-lessons', 'contact' );
		if ( in_array( $post->post_name, $scf_slugs, true ) ) {
			return false;
		}
		return $use_block_editor;
	},
	10,
	2
);

/**
 * Hide the classic editor on SCF-driven pages - clients only see SCF fields.
 */
add_action(
	'admin_head',
	function () {
		global $post;
		if ( ! $post || 'page' !== $post->post_type ) {
			return;
		}
		$scf_slugs = array( 'about', 'kids-birthdays', 'kids-birthday-art-parties', 'art-lessons', 'kids-art-lessons', 'contact' );
		if ( (int) get_option( 'page_on_front' ) === $post->ID || in_array( $post->post_name, $scf_slugs, true ) ) {
			echo '<style>#postdivrich { display: none; }</style>';
		}
	}
);
