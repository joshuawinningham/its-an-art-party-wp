<?php
/**
 * CTA Section
 *
 * @package Art_Party
 */

$img_dir = get_template_directory_uri() . '/assets/images';

$cta_bg      = $img_dir . '/book-cta-bg.jpg';
$cta_heading = function_exists( 'get_field' ) ? get_field( 'cta_heading' ) : '';
$cta_heading = $cta_heading ?: 'Ready to Book Your Party?';
$cta_phone_label = function_exists( 'get_field' ) ? get_field( 'cta_phone_label' ) : '';
$cta_phone_label = $cta_phone_label ?: 'Call or Text:';
$cta_phone       = function_exists( 'get_field' ) ? get_field( 'cta_phone' ) : '';
$cta_phone       = $cta_phone ?: '980-253-4829';
$cta_btn     = function_exists( 'get_field' ) ? get_field( 'cta_button_text' ) : '';
$cta_btn     = $cta_btn ?: 'Book Party Online';
$cta_url     = function_exists( 'get_field' ) ? get_field( 'cta_button_url' ) : '';
$cta_url     = $cta_url ?: '#contact';

if ( function_exists( 'get_field' ) ) {
	$acf_bg = get_field( 'cta_background_image' );
	if ( $acf_bg && is_array( $acf_bg ) ) {
		$cta_bg = $acf_bg['url'];
	} elseif ( $acf_bg && is_numeric( $acf_bg ) ) {
		$cta_bg = wp_get_attachment_url( (int) $acf_bg ) ?: $cta_bg;
	} elseif ( $acf_bg && is_string( $acf_bg ) ) {
		$cta_bg = $acf_bg;
	}
}
?>

<!-- CTA -->
<section id="book" class="relative py-24 md:py-32 overflow-hidden">
	<img src="<?php echo esc_url( $cta_bg ); ?>" alt="" class="absolute inset-0 w-full h-full object-cover">
	<div class="absolute inset-0 bg-pink/80"></div>

	<!-- Paint drips from top -->
	<div class="paint-drip-gold" style="top:-30px; bottom:auto; left:15%; height:70px; width:50px;"></div>
	<div class="paint-drip-teal" style="top:-30px; bottom:auto; left:55%; height:55px;"></div>
	<div class="paint-drip-gold" style="top:-30px; bottom:auto; right:20%; height:80px; width:45px;"></div>

	<!-- Decorative blobs -->
	<div class="blob blob-animate bg-white/10 w-[300px] h-[300px] -top-20 -left-20 blur-xl"></div>
	<div class="blob blob-animate bg-white/10 w-[250px] h-[250px] -bottom-10 -right-10 blur-xl" style="animation-delay:-3s;"></div>

	<div class="relative z-10 max-w-4xl mx-auto px-4 text-center animate-on-scroll">
		<h2 class="font-display text-white text-5xl md:text-[72px] uppercase leading-tight" style="text-shadow: 3px 3px 0 rgba(0,0,0,0.2);">
			<?php
			// Split heading with a <br> after the first half (concept: "Ready to Book<br>Your Party?")
			$cta_words = explode( ' ', $cta_heading );
			$cta_mid   = (int) ceil( count( $cta_words ) / 2 );
			echo esc_html( implode( ' ', array_slice( $cta_words, 0, $cta_mid ) ) );
			?>
			<br><?php echo esc_html( implode( ' ', array_slice( $cta_words, $cta_mid ) ) ); ?>
		</h2>
		<p class="text-white/90 text-xl mt-5 font-bold"><?php echo esc_html( $cta_phone_label ); ?> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $cta_phone ) ); ?>" class="fun-underline text-white"><?php echo esc_html( $cta_phone ); ?></a></p>
		<a href="<?php echo esc_url( $cta_url ); ?>" class="btn-chunky bg-white text-pink mt-10 inline-block hover:bg-gold hover:text-dark text-xl">
			<?php echo esc_html( $cta_btn ); ?>
		</a>
	</div>
</section>
