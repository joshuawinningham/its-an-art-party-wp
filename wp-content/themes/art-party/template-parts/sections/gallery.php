<?php
/**
 * Gallery Section
 *
 * @package Art_Party
 */

$img_dir = get_template_directory_uri() . '/assets/images';

$default_images = array();
for ( $i = 1; $i <= 9; $i++ ) {
	$ext              = ( 6 === $i ) ? 'png' : 'jpg';
	$default_images[] = $img_dir . '/gallery-' . $i . '.' . $ext;
}

$images = $default_images;
if ( function_exists( 'get_field' ) && get_field( 'gallery_images' ) ) {
	$acf_images = get_field( 'gallery_images' );
	if ( ! empty( $acf_images ) && is_array( $acf_images ) ) {
		$images = array();
		foreach ( $acf_images as $i => $img ) {
			if ( ! empty( $img['image'] ) ) {
				$images[] = $img['image']['url'];
			} elseif ( isset( $default_images[ $i ] ) ) {
				$images[] = $default_images[ $i ];
			}
		}
	}
}

$heading = function_exists( 'get_field' ) ? get_field( 'gallery_heading' ) : '';
$heading = $heading ?: 'Photo Gallery';
$subtext = function_exists( 'get_field' ) ? get_field( 'gallery_subtext' ) : '';
$subtext = $subtext ?: 'Here are a few examples of some great parties!';

$delays  = array( '', 'delay-100', 'delay-200', 'delay-100', 'delay-200', 'delay-300', 'delay-200', 'delay-300', 'delay-400' );
$rotates = array( 'hover:-rotate-1', 'hover:rotate-1', 'hover:-rotate-1', 'hover:rotate-1', 'hover:-rotate-1', 'hover:rotate-1', 'hover:-rotate-1', 'hover:rotate-1', 'hover:-rotate-1' );
?>

<!-- Gallery -->
<section class="bg-cream py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-pink/5 w-[350px] h-[350px] top-20 -left-20"></div>
	<div class="blob blob-animate bg-gold/5 w-[280px] h-[280px] bottom-10 -right-10" style="animation-delay:-3s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<div class="text-center animate-on-scroll">
			<h2 class="font-display text-teal text-4xl md:text-[64px] uppercase"><?php echo esc_html( $heading ); ?></h2>
			<p class="text-pink text-xl mt-3 italic font-bold"><?php echo esc_html( $subtext ); ?></p>
		</div>

		<div class="masonry mt-12">
			<?php foreach ( $images as $i => $image ) : ?>
				<div class="masonry-item animate-on-scroll <?php echo esc_attr( $delays[ $i ] ?? '' ); ?>">
					<div class="rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 group <?php echo esc_attr( $rotates[ $i ] ?? '' ); ?>">
						<img src="<?php echo esc_url( $image ); ?>" alt="Gallery <?php echo esc_attr( $i + 1 ); ?>" class="w-full object-cover group-hover:scale-125 transition-transform duration-700">
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
