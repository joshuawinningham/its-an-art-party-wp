<?php
/**
 * Feature Cards Section
 *
 * @package Art_Party
 */

$img_dir = get_template_directory_uri() . '/assets/images';

$default_cards = array(
	array(
		'image'       => $img_dir . '/custom-parties.jpg',
		'badge_text'  => 'Custom',
		'badge_color' => 'bg-gold text-dark',
		'title'       => 'Custom Parties',
		'title_color' => 'text-pink',
		'description' => 'I will work with your party theme to create an art project everyone will enjoy!',
		'tilt'        => 'tilt-left',
		'delay'       => '',
		'overlay'     => 'from-pink/40',
	),
	array(
		'image'       => $img_dir . '/supplies-included.jpg',
		'badge_text'  => 'Included',
		'badge_color' => 'bg-teal text-white',
		'title'       => 'Supplies Included',
		'title_color' => 'text-teal',
		'description' => 'All art supplies are included in the party price along with full setup and clean-up.',
		'tilt'        => '',
		'delay'       => 'delay-200',
		'overlay'     => 'from-teal/40',
	),
	array(
		'image'       => $img_dir . '/mobile-parties.jpg',
		'badge_text'  => 'Mobile',
		'badge_color' => 'bg-pink text-white',
		'title'       => 'Mobile Parties',
		'title_color' => 'text-gold',
		'description' => 'Canvas painting parties for kids ages 4 and up. I come to your home, park, or party location.',
		'tilt'        => 'tilt-right',
		'delay'       => 'delay-400',
		'overlay'     => 'from-gold/40',
	),
);

$cards = $default_cards;
if ( function_exists( 'get_field' ) && get_field( 'feature_cards' ) ) {
	$acf_cards = get_field( 'feature_cards' );
	if ( ! empty( $acf_cards ) && is_array( $acf_cards ) ) {
		$cards = array();
		$colors = array(
			array( 'bg-gold text-dark', 'text-pink', 'from-pink/40', 'tilt-left', '' ),
			array( 'bg-teal text-white', 'text-teal', 'from-teal/40', '', 'delay-200' ),
			array( 'bg-pink text-white', 'text-gold', 'from-gold/40', 'tilt-right', 'delay-400' ),
		);
		foreach ( $acf_cards as $i => $c ) {
			$ci = $i % 3;
			$cards[] = array(
				'image'       => ! empty( $c['image'] ) ? $c['image']['url'] : $default_cards[ $ci ]['image'],
				'badge_text'  => $c['badge'] ?? $default_cards[ $ci ]['badge_text'],
				'badge_color' => $colors[ $ci ][0],
				'title'       => $c['title'] ?? $default_cards[ $ci ]['title'],
				'title_color' => $colors[ $ci ][1],
				'description' => $c['description'] ?? $default_cards[ $ci ]['description'],
				'tilt'        => $colors[ $ci ][3],
				'delay'       => $colors[ $ci ][4],
				'overlay'     => $colors[ $ci ][2],
			);
		}
	}
}
?>

<!-- Feature Cards -->
<section class="bg-pink relative pt-20 pb-20 md:pt-24 md:pb-28 speckle-bg">
	<div class="blob bg-pink-dark/30 w-[180px] h-[180px] top-10 right-[5%] blur-md"></div>
	<div class="blob bg-white/10 w-[120px] h-[120px] bottom-20 left-[8%] blur-sm" style="animation-delay:-2s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">
			<?php foreach ( $cards as $i => $card ) : ?>
				<div class="bg-white rounded-3xl shadow-xl overflow-hidden animate-on-scroll <?php echo esc_attr( $card['tilt'] ); ?> <?php echo esc_attr( $card['delay'] ); ?> transition-all duration-500 group cursor-pointer <?php echo 1 === $i ? 'md:-translate-y-4' : ''; ?>">
					<div class="h-[260px] overflow-hidden relative">
						<img src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" class="w-full h-full object-cover scale-110 group-hover:scale-125 transition-transform duration-700">
						<div class="absolute inset-0 bg-gradient-to-t <?php echo esc_attr( $card['overlay'] ); ?> to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
					</div>
					<div class="p-6 text-center relative">
						<div class="absolute -top-5 left-1/2 -translate-x-1/2 <?php echo esc_attr( $card['badge_color'] ); ?> font-display text-sm uppercase px-4 py-1 rounded-full shadow-md <?php echo 0 === $i ? '-rotate-2' : ( 1 === $i ? 'rotate-1' : '-rotate-1' ); ?>">
							<?php echo esc_html( $card['badge_text'] ); ?>
						</div>
						<h3 class="font-display <?php echo esc_attr( $card['title_color'] ); ?> text-3xl uppercase tracking-wide mt-2"><?php echo esc_html( $card['title'] ); ?></h3>
						<p class="text-muted text-base mt-3 leading-relaxed"><?php echo esc_html( $card['description'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- Diagonal bottom -->
	<div class="absolute bottom-0 left-0 w-full" style="line-height:0;">
		<svg viewBox="0 0 1440 60" preserveAspectRatio="none" class="w-full h-[40px] md:h-[60px]">
			<path d="M0,20 L1440,60 L1440,60 L0,60 Z" fill="#fffbf0"/>
		</svg>
	</div>
</section>
