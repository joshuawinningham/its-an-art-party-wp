<?php
/**
 * Pricing Section
 *
 * @package Art_Party
 */

$heading = function_exists( 'get_field' ) ? get_field( 'pricing_heading' ) : '';
$heading = $heading ?: 'Choose Your Path to Art!';
$subtext = function_exists( 'get_field' ) ? get_field( 'pricing_subtext' ) : '';
$subtext = $subtext ?: 'Options include do-it-yourself, full-service art parties, or art lessons.';

// Try SCF repeater first, fall back to hardcoded defaults.
$plans = array();
if ( function_exists( 'get_field' ) && get_field( 'pricing_plans' ) ) {
	$scf_plans = get_field( 'pricing_plans' );
	$colors_config = array(
		'teal' => array( 'bg_header' => 'bg-teal' ),
		'pink' => array( 'bg_header' => 'bg-gradient-to-r from-pink to-pink-dark' ),
		'gold' => array( 'bg_header' => 'bg-gold' ),
	);
	$rotations = array( '2deg', '-1deg', '-1.5deg' );
	$orders    = array( 'md:order-1', 'md:order-2', 'md:order-3' );

	foreach ( $scf_plans as $i => $p ) {
		$color    = $p['color'] ?: 'teal';
		$features = array_filter( array_map( 'trim', explode( "\n", $p['features'] ?? '' ) ) );
		$plans[]  = array(
			'title'       => $p['title'] ?: 'Plan',
			'price'       => $p['price'] ?: '0',
			'label'       => $p['label'] ?: 'Starting Price',
			'color'       => $color,
			'bg_header'   => $colors_config[ $color ]['bg_header'] ?? 'bg-teal',
			'popular'     => ! empty( $p['popular'] ),
			'order'       => $orders[ $i ] ?? 'md:order-' . ( $i + 1 ),
			'rotate'      => $rotations[ $i ] ?? '0deg',
			'features'    => $features,
			'button_text' => $p['button_text'] ?: 'Read More',
			'button_url'  => $p['button_url'] ?: '#book',
		);
	}
}

if ( empty( $plans ) ) {
	$plans = array(
		array(
			'title'       => 'Art Lessons',
			'price'       => '45',
			'label'       => 'Starting Price',
			'color'       => 'teal',
			'bg_header'   => 'bg-teal',
			'popular'     => false,
			'order'       => 'md:order-1',
			'rotate'      => '2deg',
			'features'    => array( 'Private or Group lessons', '1 hour session', 'Skill building focus', 'Ages 6 and up', 'Various mediums available' ),
			'button_text' => 'Read More',
			'button_url'  => '#book',
		),
		array(
			'title'       => 'Mobile Party',
			'price'       => '240',
			'label'       => 'Starting Price',
			'color'       => 'pink',
			'bg_header'   => 'bg-gradient-to-r from-pink to-pink-dark',
			'popular'     => true,
			'order'       => 'md:order-2',
			'rotate'      => '-1deg',
			'features'    => array( '2 hours of party time', 'Full set up/clean up', 'Canvas painting', 'Supplies included', 'Instructor led step-by-step' ),
			'button_text' => 'Read More',
			'button_url'  => '#book',
		),
		array(
			'title'       => 'DIY Party',
			'price'       => '200',
			'label'       => 'Starting Price',
			'color'       => 'gold',
			'bg_header'   => 'bg-gold',
			'popular'     => false,
			'order'       => 'md:order-3',
			'rotate'      => '-1.5deg',
			'features'    => array( 'Up to 10 kids', 'Pre-sketched canvas', 'Paint included', 'Supplies included', 'Instruction sheet provided' ),
			'button_text' => 'Read More',
			'button_url'  => '#book',
		),
	);
}
?>

<!-- Pricing -->
<section class="bg-bg-light py-16 md:py-24 relative overflow-hidden speckle-bg">
	<div class="blob blob-animate bg-teal/5 w-[300px] h-[300px] top-10 -right-20" style="animation-delay:-2s;"></div>
	<div class="blob blob-animate bg-pink/5 w-[250px] h-[250px] bottom-20 -left-10" style="animation-delay:-5s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<div class="text-center animate-on-scroll">
			<h2 class="font-display text-teal text-4xl md:text-[68px] uppercase leading-tight"><?php echo esc_html( $heading ); ?></h2>
			<p class="text-pink text-xl mt-3 italic font-bold"><?php echo esc_html( $subtext ); ?></p>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-6 mt-14 items-start">
			<?php foreach ( $plans as $i => $plan ) : ?>
				<div class="relative animate-on-scroll <?php echo esc_attr( $plan['order'] ); ?> <?php echo 0 === $i ? 'delay-200' : ( 2 === $i ? 'delay-400' : '' ); ?> <?php echo $plan['popular'] ? 'md:-translate-y-4' : ''; ?>">
					<div class="pin"></div>
					<div class="bg-white rounded-3xl <?php echo $plan['popular'] ? 'shadow-2xl border-4 border-pink/30' : 'shadow-xl'; ?> overflow-hidden transition-all duration-500 hover:-translate-y-2 <?php echo $plan['popular'] ? 'hover:shadow-[0_20px_60px_rgba(234,82,131,0.25)]' : 'hover:shadow-2xl'; ?> relative" style="transform: rotate(<?php echo esc_attr( $plan['rotate'] ); ?>);">
						<?php if ( $plan['popular'] ) : ?>
							<div class="absolute top-0 right-0 bg-dark text-white text-[10px] font-black uppercase tracking-wider px-5 py-2 shadow-lg z-10 rounded-bl-xl">Popular</div>
						<?php endif; ?>
						<div class="<?php echo esc_attr( $plan['bg_header'] ); ?> py-7 text-center relative overflow-hidden">
							<?php if ( $plan['popular'] ) : ?>
								<div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 12px 12px;"></div>
							<?php endif; ?>
							<h3 class="font-display text-white text-3xl uppercase tracking-wider relative"><?php echo esc_html( $plan['title'] ); ?></h3>
						</div>
						<div class="p-7 text-center">
							<div class="flex items-baseline justify-center">
								<span class="font-display text-<?php echo esc_attr( $plan['color'] ); ?> text-2xl">$</span>
								<span class="font-display text-<?php echo esc_attr( $plan['color'] ); ?> text-6xl"><?php echo esc_html( $plan['price'] ); ?></span>
							</div>
							<p class="text-light-gray text-xs font-bold mt-1 uppercase tracking-wider"><?php echo esc_html( $plan['label'] ); ?></p>
							<ul class="mt-6 space-y-4 text-left">
								<?php foreach ( $plan['features'] as $feature ) : ?>
									<li class="flex items-center gap-3">
										<span class="w-6 h-6 rounded-full bg-<?php echo esc_attr( $plan['color'] ); ?>/10 flex items-center justify-center shrink-0">
											<svg class="w-3 h-3 text-<?php echo esc_attr( $plan['color'] ); ?>" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 3L4.5 8.5 2 6"/></svg>
										</span>
										<span class="text-body text-sm"><?php echo esc_html( $feature ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
							<a href="<?php echo esc_url( $plan['button_url'] ); ?>" class="btn-chunky bg-<?php echo esc_attr( $plan['color'] ); ?> <?php echo 'gold' === $plan['color'] ? 'text-dark' : 'text-white'; ?> text-sm block mt-7 hover:bg-<?php echo esc_attr( $plan['color'] ); ?>-dark py-3 text-center"><?php echo esc_html( $plan['button_text'] ); ?></a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
