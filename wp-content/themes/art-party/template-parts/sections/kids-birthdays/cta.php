<?php
/**
 * Kids Birthdays — CTA section
 *
 * @package Art_Party
 */

$cta_title    = function_exists( 'get_field' ) ? get_field( 'kb_cta_title' ) : '';
$cta_title    = $cta_title ?: 'Plan Your Party Today!';
$cta_subtitle = function_exists( 'get_field' ) ? get_field( 'kb_cta_subtitle' ) : '';
$cta_subtitle = $cta_subtitle ?: 'Contact me to start planning the perfect art party for your child.';
$cta_phone_label = function_exists( 'get_field' ) ? get_field( 'kb_cta_phone_label' ) : '';
$cta_phone_label = $cta_phone_label ?: 'Call or Text:';
$cta_phone       = function_exists( 'get_field' ) ? get_field( 'kb_cta_phone' ) : '';
$cta_phone       = $cta_phone ?: '980-253-4829';
$cta_btn      = function_exists( 'get_field' ) ? get_field( 'kb_cta_button_text' ) : '';
$cta_btn      = $cta_btn ?: 'Book Now';
$cta_url      = function_exists( 'get_field' ) ? get_field( 'kb_cta_button_url' ) : '';
$cta_url      = $cta_url ?: home_url( '/#contact' );
$cta_bg       = get_template_directory_uri() . '/assets/images/book-cta-bg.jpg';
if ( function_exists( 'get_field' ) ) {
	$cta_bg_img = get_field( 'kb_cta_background_image' );
	if ( $cta_bg_img && is_array( $cta_bg_img ) ) {
		$cta_bg = $cta_bg_img['url'];
	}
}
?>

<section class="relative py-24 md:py-32 pb-32 md:pb-40 overflow-hidden z-20 -mb-[50px]">
	<img src="<?php echo esc_url( $cta_bg ); ?>" alt="" class="absolute inset-0 w-full h-full object-cover">
	<div class="absolute inset-0 bg-pink/80"></div>
	<!-- Paint drips from top -->
	<div class="paint-drip-gold" style="top:-30px; bottom:auto; left:15%; height:70px; width:50px;"></div>
	<div class="paint-drip-teal" style="top:-30px; bottom:auto; left:55%; height:55px;"></div>
	<div class="paint-drip-gold" style="top:-30px; bottom:auto; right:20%; height:80px; width:45px;"></div>

	<!-- Blobs -->
	<div class="blob blob-animate bg-white/10 w-[300px] h-[300px] -top-20 -left-20 blur-xl"></div>
	<div class="blob blob-animate bg-white/10 w-[250px] h-[250px] -bottom-10 -right-10 blur-xl" style="animation-delay:-3s;"></div>

	<div class="relative z-10 max-w-4xl mx-auto px-4 text-center animate-on-scroll">
		<h2 class="font-display text-white text-5xl md:text-[72px] uppercase leading-tight" style="text-shadow: 3px 3px 0 rgba(0,0,0,0.2);">
			<?php echo esc_html( $cta_title ); ?>
		</h2>
		<p class="text-white/90 text-lg mt-4"><?php echo esc_html( $cta_subtitle ); ?></p>
		<p class="text-white/90 text-xl mt-5 font-bold">
			<?php echo esc_html( $cta_phone_label ); ?> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $cta_phone ) ); ?>" class="fun-underline text-white"><?php echo esc_html( $cta_phone ); ?></a>
		</p>
		<a href="<?php echo esc_url( $cta_url ); ?>" class="btn-chunky bg-white text-pink mt-10 inline-block hover:bg-gold hover:text-dark text-xl">
			<?php echo esc_html( $cta_btn ); ?>
		</a>
	</div>

</section>
