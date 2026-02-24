<?php
/**
 * Block: Testimonials
 *
 * Polaroid-style testimonial cards with tape effect.
 *
 * @package Art_Party
 */

$heading = get_sub_field( 'heading' ) ?: 'Testimonials';
$subtext = get_sub_field( 'subtext' );
$items   = get_sub_field( 'items' );

if ( empty( $items ) ) {
	return;
}

$styles = array(
	array( '-3deg', '5deg', 'text-pink', 'border-pink', '' ),
	array( '2deg', '-3deg', 'text-teal', 'border-teal', 'delay-200' ),
	array( '-1.5deg', '4deg', 'text-gold', 'border-gold', 'delay-400' ),
);
?>

<section class="bg-teal py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-white/5 w-[400px] h-[400px] -top-20 -right-20"></div>
	<div class="blob blob-animate bg-white/5 w-[300px] h-[300px] bottom-10 -left-20" style="animation-delay:-4s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<div class="text-center animate-on-scroll">
			<h2 class="font-display text-white text-4xl md:text-[64px] uppercase" style="text-shadow: 2px 2px 0 rgba(0,0,0,0.15);">
				<?php echo esc_html( $heading ); ?>
			</h2>
			<?php if ( $subtext ) : ?>
				<p class="text-white/80 text-sm font-bold mt-3"><?php echo esc_html( $subtext ); ?></p>
			<?php endif; ?>
			<div class="flex justify-center mt-5 gap-2">
				<span class="text-gold text-2xl">&#9733;</span>
				<span class="text-gold text-2xl">&#9733;</span>
				<span class="text-gold text-2xl">&#9733;</span>
			</div>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-8 mt-12">
			<?php foreach ( $items as $i => $item ) :
				$si        = $i % 3;
				$style     = $styles[ $si ];
				$photo_url = ! empty( $item['photo'] ) ? $item['photo']['url'] : '';
				$avatar_url = ! empty( $item['avatar'] ) ? $item['avatar']['url'] : '';
				?>
				<div class="relative animate-on-scroll <?php echo esc_attr( $style[4] ); ?>">
					<div class="polaroid relative" style="--rotation: <?php echo esc_attr( $style[0] ); ?>;">
						<div class="tape" style="--tape-rotation: <?php echo esc_attr( $style[1] ); ?>;"></div>
						<?php if ( $photo_url ) : ?>
							<div class="aspect-[4/3] overflow-hidden rounded-sm bg-gray-100">
								<img src="<?php echo esc_url( $photo_url ); ?>" alt="" class="w-full h-full object-cover scale-110">
							</div>
						<?php endif; ?>
						<div class="mt-4 text-center px-4">
							<span class="<?php echo esc_attr( $style[2] ); ?> text-[60px] font-display leading-none block -mb-4 opacity-40">&ldquo;</span>
							<?php if ( ! empty( $item['quote'] ) ) : ?>
								<p class="text-body text-sm leading-relaxed italic"><?php echo esc_html( $item['quote'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $item['name'] ) ) : ?>
								<div class="flex items-center justify-center gap-3 mt-4">
									<?php if ( $avatar_url ) : ?>
										<img src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>" class="w-10 h-10 rounded-full object-cover border-2 <?php echo esc_attr( $style[3] ); ?>">
									<?php endif; ?>
									<span class="font-display text-dark text-sm uppercase tracking-wider"><?php echo esc_html( $item['name'] ); ?></span>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
