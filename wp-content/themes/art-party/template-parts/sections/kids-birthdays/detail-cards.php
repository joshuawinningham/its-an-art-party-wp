<?php
/**
 * Kids Birthdays — Detail info cards
 *
 * @package Art_Party
 */

$default_cards = array(
	array(
		'title'       => 'What to Wear',
		'description' => 'Wear clothes that can get messy! We provide smocks but paint can be unpredictable with little artists.',
		'color'       => 'pink',
	),
	array(
		'title'       => 'Art Supplies',
		'description' => 'We bring everything — canvases, paint, brushes, easels, smocks, and all cleanup supplies.',
		'color'       => 'teal',
	),
	array(
		'title'       => 'Party Favors',
		'description' => 'Each child takes home their finished artwork as a party favor — a unique keepsake they created themselves!',
		'color'       => 'gold',
	),
	array(
		'title'       => 'Instruction',
		'description' => 'Step-by-step guided instruction adapted for different age groups, so every child can participate and succeed.',
		'color'       => 'pink',
	),
);

$cards = array();
if ( function_exists( 'get_field' ) && get_field( 'kb_detail_cards' ) ) {
	$acf_cards = get_field( 'kb_detail_cards' );
	if ( ! empty( $acf_cards ) && is_array( $acf_cards ) ) {
		$color_cycle = array( 'pink', 'teal', 'gold' );
		foreach ( $acf_cards as $i => $c ) {
			$cards[] = array(
				'title'       => $c['title'] ?? '',
				'description' => $c['description'] ?? '',
				'color'       => $c['color'] ?? $color_cycle[ $i % 3 ],
			);
		}
	}
}
if ( empty( $cards ) ) {
	$cards = $default_cards;
}

$color_map = array(
	'pink' => array( 'bg' => 'bg-pink/10', 'border' => 'border-pink', 'icon' => 'text-pink' ),
	'teal' => array( 'bg' => 'bg-teal/10', 'border' => 'border-teal', 'icon' => 'text-teal' ),
	'gold' => array( 'bg' => 'bg-gold/10', 'border' => 'border-gold', 'icon' => 'text-gold-dark' ),
);
?>

<section class="bg-white py-16 md:py-24 relative overflow-hidden">
	<!-- Diagonal top -->
	<div class="absolute top-0 left-0 w-full" style="line-height:0; z-index:10;">
		<svg viewBox="0 0 1440 50" preserveAspectRatio="none" class="w-full h-[30px] md:h-[50px]">
			<path d="M0,0 L1440,0 L1440,20 L0,50 Z" fill="#fffbf0"/>
		</svg>
	</div>

	<div class="blob blob-animate bg-pink/5 w-[250px] h-[250px] bottom-10 -left-10" style="animation-delay:-4s;"></div>

	<div class="max-w-6xl mx-auto px-6 relative z-10">
		<h2 class="font-display text-teal text-4xl md:text-[52px] uppercase text-center mb-12 animate-on-scroll">
			<?php esc_html_e( 'What\'s Included', 'art-party' ); ?>
		</h2>

		<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
			<?php foreach ( $cards as $i => $card ) : ?>
				<?php
				$color  = $card['color'] ?: 'pink';
				$styles = $color_map[ $color ] ?? $color_map['pink'];
				$delay  = 'delay-' . ( ( $i % 4 ) * 100 + 100 );
				?>
				<div class="<?php echo esc_attr( $styles['bg'] ); ?> rounded-2xl p-8 border-l-4 <?php echo esc_attr( $styles['border'] ); ?> shadow-md hover:shadow-lg transition-shadow animate-on-scroll <?php echo esc_attr( $delay ); ?>">
					<h3 class="font-display <?php echo esc_attr( $styles['icon'] ); ?> text-2xl uppercase mb-3">
						<?php echo esc_html( $card['title'] ); ?>
					</h3>
					<p class="text-body leading-relaxed">
						<?php echo esc_html( $card['description'] ); ?>
					</p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
