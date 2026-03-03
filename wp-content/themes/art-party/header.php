<?php
/**
 * The header for our theme
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Art_Party
 */

?>
<!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

	<?php wp_head(); ?>
</head>

<body <?php body_class( 'font-body text-body bg-cream antialiased' ); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'art-party' ); ?></a>

	<?php
	$sale_banner_text = '';
	if ( function_exists( 'get_field' ) ) {
		$sale_banner_text = get_field( 'sale_banner_text', get_option( 'page_on_front' ) );
	}
	$sale_banner_text = $sale_banner_text ?: sprintf( "It's an Art Party is for Sale! Please <a href=\"%s\" class=\"underline hover:no-underline hover:text-gold transition-colors duration-300\">contact me here</a> if interested.", esc_url( home_url( '/#contact' ) ) );
	?>
	<?php if ( $sale_banner_text ) : ?>
	<!-- Sale Banner -->
	<div class="bg-pink text-center py-3 px-4 relative overflow-hidden">
		<div class="absolute inset-0 opacity-10" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(255,255,255,0.3) 10px, rgba(255,255,255,0.3) 20px);"></div>
		<p class="text-white text-base font-bold relative z-10">
			<?php echo wp_kses_post( $sale_banner_text ); ?>
		</p>
	</div>
	<?php endif; ?>

	<!-- Navigation -->
	<nav id="masthead" class="bg-teal sticky top-0 z-50">
		<div class="max-w-6xl mx-auto px-4 flex items-center justify-between h-16 md:h-20">
			<!-- Logo -->
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative z-10">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>?v=<?php echo filemtime( get_template_directory() . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-12 md:h-16">
				<?php endif; ?>
			</a>

			<!-- Desktop Nav -->
			<div id="site-navigation" class="hidden md:flex items-center gap-5" aria-label="<?php esc_attr_e( 'Primary Navigation', 'art-party' ); ?>">
				<?php
				if ( has_nav_menu( 'menu-1' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'primary-menu',
							'container'      => false,
							'items_wrap'     => '%3$s',
							'walker'         => new Art_Party_Tailwind_Nav_Walker(),
							'fallback_cb'    => false,
						)
					);
				} else {
					// Fallback nav links when no menu is set.
					?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white text-xs font-black uppercase tracking-widest hover:text-gold transition-colors duration-300 relative group">
						Home
						<span class="absolute -bottom-1 left-0 w-0 h-[3px] bg-gold rounded-full group-hover:w-full transition-all duration-300"></span>
					</a>
					<a href="#about" class="text-white text-xs font-black uppercase tracking-widest hover:text-gold transition-colors duration-300 relative group">
						About
						<span class="absolute -bottom-1 left-0 w-0 h-[3px] bg-gold rounded-full group-hover:w-full transition-all duration-300"></span>
					</a>
					<a href="#parties" class="text-white text-xs font-black uppercase tracking-widest hover:text-gold transition-colors duration-300 relative group">
						Kids Parties
						<span class="absolute -bottom-1 left-0 w-0 h-[3px] bg-gold rounded-full group-hover:w-full transition-all duration-300"></span>
					</a>
					<a href="#lessons" class="text-white text-xs font-black uppercase tracking-widest hover:text-gold transition-colors duration-300 relative group">
						Art Lessons
						<span class="absolute -bottom-1 left-0 w-0 h-[3px] bg-gold rounded-full group-hover:w-full transition-all duration-300"></span>
					</a>
					<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="text-white text-xs font-black uppercase tracking-widest hover:text-gold transition-colors duration-300 relative group">
						Blog
						<span class="absolute -bottom-1 left-0 w-0 h-[3px] bg-gold rounded-full group-hover:w-full transition-all duration-300"></span>
					</a>
					<a href="#contact" class="text-white text-xs font-black uppercase tracking-widest hover:text-gold transition-colors duration-300 relative group">
						Contact
						<span class="absolute -bottom-1 left-0 w-0 h-[3px] bg-gold rounded-full group-hover:w-full transition-all duration-300"></span>
					</a>
					<?php
				}
				?>
				<a href="tel:9802534829" class="bg-gold text-dark text-xs font-black uppercase tracking-wider px-5 py-2 rounded-full hover:bg-white hover:text-pink transition-all duration-300 shadow-md">980-253-4829</a>
			</div>

			<!-- Mobile Menu Button -->
			<button id="mobile-menu-btn" class="md:hidden text-white relative z-10" aria-label="<?php esc_attr_e( 'Toggle menu', 'art-party' ); ?>">
				<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
				</svg>
			</button>
		</div>

		<!-- Mobile Menu -->
		<div id="mobile-menu" class="md:hidden bg-teal-dark">
			<div class="flex flex-col items-center gap-4 py-6">
				<?php
				if ( has_nav_menu( 'menu-1' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'mobile-menu-list',
							'container'      => false,
							'items_wrap'     => '%3$s',
							'walker'         => new Art_Party_Tailwind_Nav_Walker(),
							'fallback_cb'    => false,
						)
					);
				} else {
					?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white font-bold text-lg uppercase tracking-wider">Home</a>
					<a href="#about" class="text-white font-bold text-lg uppercase tracking-wider">About</a>
					<a href="#parties" class="text-white font-bold text-lg uppercase tracking-wider">Kids Parties</a>
					<a href="#lessons" class="text-white font-bold text-lg uppercase tracking-wider">Art Lessons</a>
					<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="text-white font-bold text-lg uppercase tracking-wider">Blog</a>
					<a href="#contact" class="text-white font-bold text-lg uppercase tracking-wider">Contact</a>
					<?php
				}
				?>
				<a href="tel:9802534829" class="bg-gold text-dark font-bold text-lg px-6 py-2 rounded-full mt-2">980-253-4829</a>
			</div>
		</div>

		<!-- Wavy bottom edge -->
		<svg class="nav-wave" viewBox="0 0 1440 20" preserveAspectRatio="none">
			<path d="M0,0 C240,20 480,20 720,10 C960,0 1200,15 1440,5 L1440,0 L0,0 Z" fill="#4ecdc4"/>
		</svg>
	</nav>

	<div id="content" class="site-content">
