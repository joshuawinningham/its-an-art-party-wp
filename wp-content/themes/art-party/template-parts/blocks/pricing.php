<?php
/**
 * Block: Pricing
 *
 * Pricing cards with feature lists, pins, and tilt effects.
 *
 * @package Art_Party
 */

$heading = get_sub_field( 'heading' );
$subtext = get_sub_field( 'subtext' );
$plans   = get_sub_field( 'plans' );

if ( empty( $plans ) ) {
	return;
}

$color_config = array(
	'teal' => array(
		'bg_header'  => 'bg-teal',
		'text_color' => 'text-white',
		'btn_hover'  => 'hover:bg-teal-dark',
	),
	'pink' => array(
		'bg_header'  => 'bg-gradient-to-r from-pink to-pink-dark',
		'text_color' => 'text-white',
		'btn_hover'  => 'hover:bg-pink-dark',
	),
	'gold' => array(
		'bg_header'  => 'bg-gold',
		'text_color' => 'text-dark',
		'btn_hover'  => 'hover:bg-gold-dark',
	),
);

$rotations = array( '2deg', '-1deg', '-1.5deg' );
?>

<section class="bg-bg-light py-16 md:py-24 relative overflow-hidden speckle-bg">
	<div class="blob blob-animate bg-teal/5 w-[300px] h-[300px] top-10 -right-20" style="animation-delay:-2s;"></div>
	<div class="blob blob-animate bg-pink/5 w-[250px] h-[250px] bottom-20 -left-10" style="animation-delay:-5s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<?php if ( $heading || $subtext ) : ?>
			<div class="text-center animate-on-scroll">
				<?php if ( $heading ) : ?>
					<h2 class="font-display text-teal text-4xl md:text-[68px] uppercase leading-tight"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $subtext ) : ?>
					<p class="text-pink text-xl mt-3 italic font-bold"><?php echo esc_html( $subtext ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-6 mt-14 items-start">
			<?php foreach ( $plans as $i => $plan ) :
				$color      = $plan['color'] ?? 'teal';
				$config     = $color_config[ $color ] ?? $color_config['teal'];
				$is_popular = ! empty( $plan['popular'] );
				$rotation   = $rotations[ $i % 3 ];
				$features   = array_filter( array_map( 'trim', explode( "\n", $plan['features'] ?? '' ) ) );
				$btn_text   = $plan['button_text'] ?? 'Read More';
				$btn_url    = $plan['button_url'] ?? home_url( '/contact/' );
				$delay      = 0 === ( $i % 3 ) ? 'delay-200' : ( 2 === ( $i % 3 ) ? 'delay-400' : '' );
				?>
				<div class="relative animate-on-scroll <?php echo esc_attr( $delay ); ?> <?php echo $is_popular ? 'md:-translate-y-4' : ''; ?>">
					<div class="pin"></div>
					<div class="bg-white rounded-3xl <?php echo $is_popular ? 'shadow-2xl border-4 border-pink/30' : 'shadow-xl'; ?> overflow-hidden transition-all duration-500 hover:-translate-y-2 <?php echo $is_popular ? 'hover:shadow-[0_20px_60px_rgba(234,82,131,0.25)]' : 'hover:shadow-2xl'; ?> relative" style="transform: rotate(<?php echo esc_attr( $rotation ); ?>);">
						<?php if ( $is_popular ) : ?>
							<div class="absolute top-0 right-0 bg-dark text-white text-[10px] font-black uppercase tracking-wider px-5 py-2 shadow-lg z-10 rounded-bl-xl">Popular</div>
						<?php endif; ?>
						<div class="<?php echo esc_attr( $config['bg_header'] ); ?> py-7 text-center relative overflow-hidden">
							<?php if ( $is_popular ) : ?>
								<div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 12px 12px;"></div>
							<?php endif; ?>
							<h3 class="font-display text-white text-3xl uppercase tracking-wider relative"><?php echo esc_html( $plan['title'] ?? '' ); ?></h3>
						</div>
						<div class="p-7 text-center">
							<?php if ( ! empty( $plan['price'] ) ) : ?>
								<div class="flex items-baseline justify-center">
									<span class="font-display text-<?php echo esc_attr( $color ); ?> text-2xl">$</span>
									<span class="font-display text-<?php echo esc_attr( $color ); ?> text-6xl"><?php echo esc_html( $plan['price'] ); ?></span>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $plan['price_label'] ) ) : ?>
								<p class="text-light-gray text-xs font-bold mt-1 uppercase tracking-wider"><?php echo esc_html( $plan['price_label'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $features ) ) : ?>
								<ul class="mt-6 space-y-4 text-left">
									<?php foreach ( $features as $feature ) : ?>
										<li class="flex items-center gap-3">
											<span class="w-6 h-6 rounded-full bg-<?php echo esc_attr( $color ); ?>/10 flex items-center justify-center shrink-0">
												<svg class="w-3 h-3 text-<?php echo esc_attr( $color ); ?>" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 3L4.5 8.5 2 6"/></svg>
											</span>
											<span class="text-body text-sm"><?php echo esc_html( $feature ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<a href="<?php echo esc_url( $btn_url ); ?>" class="btn-chunky bg-<?php echo esc_attr( $color ); ?> <?php echo esc_attr( $config['text_color'] ); ?> text-sm block mt-7 <?php echo esc_attr( $config['btn_hover'] ); ?> py-3 text-center">
								<?php echo esc_html( $btn_text ); ?>
							</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
