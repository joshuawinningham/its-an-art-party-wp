<?php
/**
 * Block: Gallery
 *
 * Masonry image grid with hover effects.
 *
 * @package Art_Party
 */

$heading = get_sub_field( 'heading' );
$subtext = get_sub_field( 'subtext' );
$images  = get_sub_field( 'images' );

if ( empty( $images ) ) {
	return;
}

$delays  = array( '', 'delay-100', 'delay-200', 'delay-100', 'delay-200', 'delay-300', 'delay-200', 'delay-300', 'delay-400', '', 'delay-100', 'delay-200' );
$rotates = array( 'hover:-rotate-1', 'hover:rotate-1', 'hover:-rotate-1', 'hover:rotate-1', 'hover:-rotate-1', 'hover:rotate-1', 'hover:-rotate-1', 'hover:rotate-1', 'hover:-rotate-1', 'hover:rotate-1', 'hover:-rotate-1', 'hover:rotate-1' );
?>

<section class="bg-cream py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-pink/5 w-[350px] h-[350px] top-20 -left-20"></div>
	<div class="blob blob-animate bg-gold/5 w-[280px] h-[280px] bottom-10 -right-10" style="animation-delay:-3s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<?php if ( $heading || $subtext ) : ?>
			<div class="text-center animate-on-scroll">
				<?php if ( $heading ) : ?>
					<h2 class="font-display text-teal text-4xl md:text-[64px] uppercase"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $subtext ) : ?>
					<p class="text-pink text-xl mt-3 italic font-bold"><?php echo esc_html( $subtext ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="masonry mt-12">
			<?php foreach ( $images as $i => $item ) :
				$image_url = ! empty( $item['image'] ) ? $item['image']['url'] : '';
				$image_alt = ! empty( $item['image'] ) ? $item['image']['alt'] : '';
				if ( ! $image_url ) {
					continue;
				}
				?>
				<div class="masonry-item animate-on-scroll <?php echo esc_attr( $delays[ $i ] ?? '' ); ?>">
					<div class="rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 group <?php echo esc_attr( $rotates[ $i ] ?? '' ); ?>">
						<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" class="w-full object-cover group-hover:scale-125 transition-transform duration-700">
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
