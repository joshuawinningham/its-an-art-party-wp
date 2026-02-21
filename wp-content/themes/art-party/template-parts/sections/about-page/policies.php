<?php
/**
 * About Page — Other Policies Section
 *
 * @package Art_Party
 */

$policies_title    = function_exists( 'get_field' ) ? get_field( 'policies_section_policies_title' ) : '';
$policies_title    = $policies_title ?: 'Other Policies';
$policies_subtitle = function_exists( 'get_field' ) ? get_field( 'policies_section_policies_subtitle' ) : '';
$policies_subtitle = $policies_subtitle ?: 'Read more about what to expect and contact me with any questions.';

$default_policies = array(
	array(
		'title'       => 'Age Limitation',
		'description' => 'Art parties are best suited for ages 4 and up.',
		'icon_color'  => 'teal',
	),
	array(
		'title'       => 'Food & Drink',
		'description' => 'I do not supply food or drinks.',
		'icon_color'  => 'yellow',
	),
	array(
		'title'       => 'Decorations',
		'description' => 'Decorations are up to you, but I can use your theme to design custom canvases.',
		'icon_color'  => 'pink',
	),
	array(
		'title'       => 'Deposit',
		'description' => 'I require a $75 deposit at the time of booking to secure your party date and time.',
		'icon_color'  => 'blue',
	),
);

$policies = array();
if ( function_exists( 'get_field' ) && get_field( 'policies_section_policies' ) ) {
	$acf_policies = get_field( 'policies_section_policies' );
	if ( ! empty( $acf_policies ) ) {
		$policies = $acf_policies;
	}
}
if ( empty( $policies ) ) {
	$policies = $default_policies;
}

$color_map = array(
	'teal'   => array( 'bg' => 'bg-teal/10', 'text' => 'text-teal' ),
	'pink'   => array( 'bg' => 'bg-pink/10', 'text' => 'text-pink' ),
	'gold'   => array( 'bg' => 'bg-gold/10', 'text' => 'text-gold-dark' ),
	'yellow' => array( 'bg' => 'bg-gold/10', 'text' => 'text-gold-dark' ),
	'blue'   => array( 'bg' => 'bg-teal/10', 'text' => 'text-teal' ),
);
?>

<section class="bg-bg-light py-16 md:py-24 relative overflow-hidden speckle-bg">
	<div class="blob blob-animate bg-pink/5 w-[250px] h-[250px] -top-10 -left-10" style="animation-delay:-3s;"></div>

	<div class="max-w-4xl mx-auto px-6 relative z-10">
		<div class="text-center animate-on-scroll">
			<h2 class="font-display text-teal text-4xl md:text-[56px] uppercase leading-tight">
				<?php echo esc_html( $policies_title ); ?>
			</h2>
			<p class="text-body text-lg mt-4 max-w-2xl mx-auto"><?php echo esc_html( $policies_subtitle ); ?></p>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-12 animate-on-scroll delay-200">
			<?php foreach ( $policies as $policy ) : ?>
				<?php
				$color  = $policy['icon_color'] ?? 'teal';
				$colors = $color_map[ $color ] ?? $color_map['teal'];
				?>
				<div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-shadow">
					<div class="flex items-start gap-4">
						<div class="w-10 h-10 <?php echo esc_attr( $colors['bg'] ); ?> rounded-full flex items-center justify-center shrink-0 mt-0.5">
							<svg class="w-5 h-5 <?php echo esc_attr( $colors['text'] ); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
						</div>
						<div>
							<h3 class="font-display text-dark text-lg uppercase"><?php echo esc_html( $policy['title'] ); ?></h3>
							<p class="text-muted text-sm mt-1 leading-relaxed"><?php echo esc_html( $policy['description'] ); ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
