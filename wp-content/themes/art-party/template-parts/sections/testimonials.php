<?php
/**
 * Testimonials Section
 *
 * @package Art_Party
 */

$img_dir = get_template_directory_uri() . '/assets/images';

$default_testimonials = array(
	array(
		'image'         => $img_dir . '/gallery-1.jpg',
		'quote'         => 'Thank you for the awesome party for my daughter\'s 11th. They painted a custom otter for our otter themed party. My daughter and her friends loved it!',
		'name'          => 'Juliet',
		'avatar'        => $img_dir . '/juliet.png',
		'rotation'      => '-3deg',
		'tape_rotation' => '5deg',
		'quote_color'   => 'text-pink',
		'border_color'  => 'border-pink',
		'delay'         => '',
	),
	array(
		'image'         => $img_dir . '/gallery-4.jpg',
		'quote'         => 'Robin did an amazing job for my daughter\'s party! For everything you get, the party price is a total bargain and doesn\'t even compare to what else is out there!',
		'name'          => 'Kelley',
		'avatar'        => $img_dir . '/kelley.png',
		'rotation'      => '2deg',
		'tape_rotation' => '-3deg',
		'quote_color'   => 'text-teal',
		'border_color'  => 'border-teal',
		'delay'         => 'delay-200',
	),
	array(
		'image'         => $img_dir . '/gallery-7.jpg',
		'quote'         => 'Had a great experience with \'It\'s An Art Party\'. Robin brought all of the supplies and guided everyone in a fun project. My daughter loved it.',
		'name'          => 'Lyndsi',
		'avatar'        => $img_dir . '/lyndsi.png',
		'rotation'      => '-1.5deg',
		'tape_rotation' => '4deg',
		'quote_color'   => 'text-gold',
		'border_color'  => 'border-gold',
		'delay'         => 'delay-400',
	),
);

$testimonials = $default_testimonials;
if ( function_exists( 'get_field' ) && get_field( 'testimonials' ) ) {
	$acf_testimonials = get_field( 'testimonials' );
	if ( ! empty( $acf_testimonials ) && is_array( $acf_testimonials ) ) {
		$testimonials = array();
		$styles       = array(
			array( '-3deg', '5deg', 'text-pink', 'border-pink', '' ),
			array( '2deg', '-3deg', 'text-teal', 'border-teal', 'delay-200' ),
			array( '-1.5deg', '4deg', 'text-gold', 'border-gold', 'delay-400' ),
		);
		foreach ( $acf_testimonials as $i => $t ) {
			$si = $i % 3;
			$testimonials[] = array(
				'image'         => ! empty( $t['photo'] ) ? $t['photo']['url'] : $default_testimonials[ $si ]['image'],
				'quote'         => $t['quote'] ?? $default_testimonials[ $si ]['quote'],
				'name'          => $t['name'] ?? $default_testimonials[ $si ]['name'],
				'avatar'        => ! empty( $t['avatar'] ) ? $t['avatar']['url'] : $default_testimonials[ $si ]['avatar'],
				'rotation'      => $styles[ $si ][0],
				'tape_rotation' => $styles[ $si ][1],
				'quote_color'   => $styles[ $si ][2],
				'border_color'  => $styles[ $si ][3],
				'delay'         => $styles[ $si ][4],
			);
		}
	}
}
?>

<!-- Testimonials -->
<section class="bg-teal py-16 md:py-24 relative overflow-hidden">

	<div class="blob blob-animate bg-white/5 w-[400px] h-[400px] -top-20 -right-20"></div>
	<div class="blob blob-animate bg-white/5 w-[300px] h-[300px] bottom-10 -left-20" style="animation-delay:-4s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<div class="text-center animate-on-scroll">
			<h2 class="font-display text-white text-4xl md:text-[64px] uppercase" style="text-shadow: 2px 2px 0 rgba(0,0,0,0.15);">Testimonials</h2>
			<p class="text-white/80 text-sm font-bold mt-3">Hear what Charlotte area moms are saying about It's an Art Party!</p>
			<div class="flex justify-center mt-5 gap-2">
				<span class="text-gold text-2xl">&#9733;</span>
				<span class="text-gold text-2xl">&#9733;</span>
				<span class="text-gold text-2xl">&#9733;</span>
			</div>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-8 mt-12">
			<?php foreach ( $testimonials as $t ) : ?>
				<div class="relative animate-on-scroll <?php echo esc_attr( $t['delay'] ); ?>">
					<div class="polaroid relative" style="--rotation: <?php echo esc_attr( $t['rotation'] ); ?>;">
						<div class="tape" style="--tape-rotation: <?php echo esc_attr( $t['tape_rotation'] ); ?>;"></div>
						<div class="aspect-[4/3] overflow-hidden rounded-sm bg-gray-100">
							<img src="<?php echo esc_url( $t['image'] ); ?>" alt="" class="w-full h-full object-cover scale-110">
						</div>
						<div class="mt-4 text-center px-4">
							<span class="<?php echo esc_attr( $t['quote_color'] ); ?> text-[60px] font-display leading-none block -mb-4 opacity-40">&ldquo;</span>
							<p class="text-body text-sm leading-relaxed italic"><?php echo esc_html( $t['quote'] ); ?></p>
							<div class="flex items-center justify-center gap-3 mt-4">
								<img src="<?php echo esc_url( $t['avatar'] ); ?>" alt="<?php echo esc_attr( $t['name'] ); ?>" class="w-10 h-10 rounded-full object-cover border-2 <?php echo esc_attr( $t['border_color'] ); ?>">
								<span class="font-display text-dark text-sm uppercase tracking-wider"><?php echo esc_html( $t['name'] ); ?></span>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
