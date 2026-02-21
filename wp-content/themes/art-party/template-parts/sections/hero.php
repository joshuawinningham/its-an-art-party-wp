<?php
/**
 * Hero Section
 *
 * @package Art_Party
 */

$hero_bg    = get_template_directory_uri() . '/assets/images/hero-bg.jpg';
$hero_words = array( 'AMAZING', 'FUN', 'MEMORABLE' );

if ( function_exists( 'get_field' ) ) {
	$hero_image = get_field( 'hero_background_image' );
	if ( $hero_image && is_array( $hero_image ) ) {
		$hero_bg = $hero_image['url'];
	} elseif ( $hero_image && is_numeric( $hero_image ) ) {
		$hero_bg = wp_get_attachment_url( (int) $hero_image ) ?: $hero_bg;
	} elseif ( $hero_image && is_string( $hero_image ) ) {
		$hero_bg = $hero_image;
	}
}

$hero_subtitle   = function_exists( 'get_field' ) ? get_field( 'hero_subtitle' ) : '';
$hero_subtitle   = $hero_subtitle ?: 'CELEBRATE AND CREATE!';
$hero_text       = function_exists( 'get_field' ) ? get_field( 'hero_text' ) : '';
$hero_text       = $hero_text ?: 'Mobile art and canvas painting parties with all supplies included for ages 4 and up';
$hero_cta_text   = function_exists( 'get_field' ) ? get_field( 'hero_cta_text' ) : '';
$hero_cta_text   = $hero_cta_text ?: 'Request Your Party';
$hero_cta_url    = function_exists( 'get_field' ) ? get_field( 'hero_cta_url' ) : '';
$hero_cta_url    = $hero_cta_url ?: '#book';
?>

<!-- Hero -->
<section class="relative min-h-[650px] md:min-h-[750px] flex items-center justify-center overflow-hidden">
	<!-- Background image -->
	<img src="<?php echo esc_url( $hero_bg ); ?>" alt="" class="absolute inset-0 w-full h-full object-cover scale-110">
	<!-- Dark overlay -->
	<div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/60"></div>

	<!-- Blob decorations -->
	<div class="blob blob-animate bg-pink/20 w-[300px] h-[300px] -top-20 -left-20 blur-xl"></div>
	<div class="blob blob-animate bg-teal/20 w-[250px] h-[250px] -bottom-10 -right-10 blur-xl" style="animation-delay: -3s;"></div>
	<div class="blob blob-animate bg-gold/15 w-[200px] h-[200px] top-1/4 right-[10%] blur-lg" style="animation-delay: -5s;"></div>

	<!-- Splatter dots -->
	<div class="absolute top-[15%] left-[5%] w-4 h-4 bg-gold rounded-full opacity-60 hidden md:block"></div>
	<div class="absolute top-[25%] left-[12%] w-2 h-2 bg-pink rounded-full opacity-50 hidden md:block"></div>
	<div class="absolute top-[20%] right-[8%] w-3 h-3 bg-teal rounded-full opacity-50 hidden md:block"></div>
	<div class="absolute bottom-[30%] right-[15%] w-5 h-5 bg-gold rounded-full opacity-40 hidden md:block"></div>
	<div class="absolute bottom-[25%] left-[20%] w-3 h-3 bg-pink rounded-full opacity-40 hidden md:block"></div>

	<!-- Content -->
	<div class="relative z-10 text-center px-4 pt-16 pb-28 max-w-[950px] mx-auto">
		<div class="relative inline-block">
			<h1 class="font-display" style="text-shadow: 3px 3px 0 rgba(0,0,0,0.3), 0 0 40px rgba(78,205,196,0.3);">
				<span class="block text-white text-5xl sm:text-7xl md:text-[100px] leading-[1.05] tracking-wide">MAKE YOUR PARTY</span>
				<span class="relative inline-block my-2">
					<span class="absolute -inset-x-6 -inset-y-2 bg-gold/80 -skew-x-3 rounded-lg" style="z-index: -1;"></span>
					<span id="rotating-word" class="text-dark text-5xl sm:text-7xl md:text-[100px] leading-[1.05] tracking-wide relative"><?php echo esc_html( $hero_words[0] ); ?></span>
				</span>
				<span class="block text-white text-5xl sm:text-7xl md:text-[100px] leading-[1.05] tracking-wide">WITH ART!</span>
			</h1>
		</div>

		<p class="font-display text-teal text-2xl sm:text-3xl md:text-[44px] mt-6" style="text-shadow: 2px 2px 0 rgba(0,0,0,0.3);">
			<?php echo esc_html( $hero_subtitle ); ?>
		</p>
		<p class="text-white text-lg md:text-xl mt-5 leading-relaxed max-w-2xl mx-auto font-bold" style="text-shadow: 1px 1px 3px rgba(0,0,0,0.5);">
			<?php echo esc_html( $hero_text ); ?>
		</p>
		<a href="<?php echo esc_url( $hero_cta_url ); ?>" class="btn-chunky bg-pink text-white mt-10 mb-16 inline-block hover:bg-pink-dark">
			<?php echo esc_html( $hero_cta_text ); ?>
		</a>
	</div>

	<!-- Bottom angled edge -->
	<div class="absolute bottom-0 left-0 w-full overflow-hidden" style="line-height:0;">
		<svg viewBox="0 0 1440 60" preserveAspectRatio="none" class="w-full h-[40px] md:h-[60px]">
			<path d="M0,60 L1440,20 L1440,60 Z" fill="#ea5283"/>
		</svg>
	</div>
</section>
