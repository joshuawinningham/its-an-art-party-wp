<?php
/**
 * Block: Feature Cards
 *
 * 3-column card grid with image, badge, title, and description.
 *
 * @package Art_Party
 */

$heading = get_sub_field( 'heading' );
$subtext = get_sub_field( 'subtext' );
$cards   = get_sub_field( 'cards' );

if ( empty( $cards ) ) {
	return;
}

$color_cycle = array(
	array( 'bg-gold text-dark', 'text-pink', 'from-pink/40', 'tilt-left', '' ),
	array( 'bg-teal text-white', 'text-teal', 'from-teal/40', '', 'delay-200' ),
	array( 'bg-pink text-white', 'text-gold', 'from-gold/40', 'tilt-right', 'delay-400' ),
);
?>

<section class="bg-pink relative pt-20 pb-20 md:pt-24 md:pb-28 speckle-bg">
	<div class="blob bg-pink-dark/30 w-[180px] h-[180px] top-10 right-[5%] blur-md"></div>
	<div class="blob bg-white/10 w-[120px] h-[120px] bottom-20 left-[8%] blur-sm" style="animation-delay:-2s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<?php if ( $heading || $subtext ) : ?>
			<div class="text-center mb-10 animate-on-scroll">
				<?php if ( $heading ) : ?>
					<h2 class="font-display text-white text-4xl md:text-[64px] uppercase" style="text-shadow: 2px 2px 0 rgba(0,0,0,0.15);">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( $subtext ) : ?>
					<p class="text-white/80 text-xl mt-3 italic font-bold"><?php echo esc_html( $subtext ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">
			<?php foreach ( $cards as $i => $card ) :
				$ci        = $i % 3;
				$colors    = $color_cycle[ $ci ];
				$image_url = ! empty( $card['image'] ) ? $card['image']['url'] : '';
				$image_alt = ! empty( $card['image'] ) ? $card['image']['alt'] : '';
				?>
				<div class="bg-white rounded-3xl shadow-xl overflow-hidden animate-on-scroll <?php echo esc_attr( $colors[3] ); ?> <?php echo esc_attr( $colors[4] ); ?> transition-all duration-500 group cursor-pointer <?php echo 1 === $ci ? 'md:-translate-y-4' : ''; ?>">
					<?php if ( $image_url ) : ?>
						<div class="h-[260px] overflow-hidden relative">
							<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" class="w-full h-full object-cover scale-110 group-hover:scale-125 transition-transform duration-700">
							<div class="absolute inset-0 bg-gradient-to-t <?php echo esc_attr( $colors[2] ); ?> to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
						</div>
					<?php endif; ?>
					<div class="p-6 text-center relative">
						<?php if ( ! empty( $card['badge'] ) ) : ?>
							<div class="absolute -top-5 left-1/2 -translate-x-1/2 <?php echo esc_attr( $colors[0] ); ?> font-display text-sm uppercase px-4 py-1 rounded-full shadow-md <?php echo 0 === $ci ? '-rotate-2' : ( 1 === $ci ? 'rotate-1' : '-rotate-1' ); ?>">
								<?php echo esc_html( $card['badge'] ); ?>
							</div>
						<?php endif; ?>
						<?php if ( ! empty( $card['title'] ) ) : ?>
							<h3 class="font-display <?php echo esc_attr( $colors[1] ); ?> text-3xl uppercase tracking-wide mt-2"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $card['description'] ) ) : ?>
							<p class="text-muted text-base mt-3 leading-relaxed"><?php echo esc_html( $card['description'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

</section>
