<?php
/**
 * Party Options Section
 *
 * @package Art_Party
 */

$img_dir = get_template_directory_uri() . '/assets/images';

$heading = function_exists( 'get_field' ) ? get_field( 'parties_heading' ) : '';
$heading = $heading ?: 'Plan Your Upcoming Party';
$subtext = function_exists( 'get_field' ) ? get_field( 'parties_subtext' ) : '';
$subtext = $subtext ?: 'Mobile party options are endless! Contact me today to help you plan something fantastic.';

$default_parties = array(
	array(
		'image'       => $img_dir . '/gallery-8.jpg',
		'badge_text'  => 'Indoor',
		'badge_color' => 'bg-teal text-white',
		'badge_rotate' => 'rotate-[-3deg]',
		'title'       => 'Indoor Party',
		'title_color' => 'text-teal',
		'description' => 'Art parties are messy! Let us handle the prep and clean up of the party area inside your home or venue.',
		'btn_color'   => 'bg-teal hover:bg-teal-dark text-white',
		'tilt'        => 'tilt-left',
		'delay'       => '',
	),
	array(
		'image'       => $img_dir . '/outdoor-party.jpg',
		'badge_text'  => 'Outdoor',
		'badge_color' => 'bg-pink text-white',
		'badge_rotate' => 'rotate-[2deg]',
		'title'       => 'Outdoor Party',
		'title_color' => 'text-pink',
		'description' => 'Love the weather? We can set up our art stations outside! Perfect for spring and fall parties.',
		'btn_color'   => 'bg-pink hover:bg-pink-dark text-white',
		'tilt'        => '',
		'delay'       => 'delay-200',
	),
	array(
		'image'       => $img_dir . '/gallery-9.jpg',
		'badge_text'  => 'Theme',
		'badge_color' => 'bg-gold text-dark',
		'badge_rotate' => 'rotate-[-2deg]',
		'title'       => 'Theme Party',
		'title_color' => 'text-gold-dark',
		'description' => 'Have a creative theme? We can come up with custom paintings to match your theme! Just ask!',
		'btn_color'   => 'bg-gold hover:bg-gold-dark text-dark',
		'tilt'        => 'tilt-right',
		'delay'       => 'delay-400',
	),
);

$parties = $default_parties;
if ( function_exists( 'get_field' ) && get_field( 'party_option_cards' ) ) {
	$acf_parties = get_field( 'party_option_cards' );
	if ( ! empty( $acf_parties ) && is_array( $acf_parties ) ) {
		$parties = array();
		$color_map = array(
			'teal' => array( 'bg-teal text-white', 'rotate-[-3deg]', 'text-teal', 'bg-teal hover:bg-teal-dark text-white', 'tilt-left', '' ),
			'pink' => array( 'bg-pink text-white', 'rotate-[2deg]', 'text-pink', 'bg-pink hover:bg-pink-dark text-white', '', 'delay-200' ),
			'gold' => array( 'bg-gold text-dark', 'rotate-[-2deg]', 'text-gold-dark', 'bg-gold hover:bg-gold-dark text-dark', 'tilt-right', 'delay-400' ),
		);
		foreach ( $acf_parties as $i => $c ) {
			$color  = $c['color'] ?? 'teal';
			$styles = $color_map[ $color ] ?? $color_map['teal'];
			$parties[] = array(
				'image'        => ! empty( $c['image'] ) ? $c['image']['url'] : $default_parties[ $i ]['image'] ?? $img_dir . '/gallery-8.jpg',
				'badge_text'   => $c['badge'] ?? $default_parties[ $i ]['badge_text'] ?? '',
				'badge_color'  => $styles[0],
				'badge_rotate' => $styles[1],
				'title'        => $c['title'] ?? $default_parties[ $i ]['title'] ?? '',
				'title_color'  => $styles[2],
				'description'  => $c['description'] ?? $default_parties[ $i ]['description'] ?? '',
				'btn_color'    => $styles[3],
				'tilt'         => $styles[4],
				'delay'        => $styles[5],
			);
		}
	}
}
?>

<!-- Party Options -->
<section id="parties" class="relative overflow-hidden">
	<!-- Diagonal top -->
	<div class="absolute top-0 left-0 w-full" style="line-height:0; z-index:10;">
		<svg viewBox="0 0 1440 60" preserveAspectRatio="none" class="w-full h-[40px] md:h-[60px]">
			<path d="M0,0 L1440,0 L1440,40 L0,60 Z" fill="#fffbf0"/>
		</svg>
	</div>

	<div class="bg-gold pt-24 pb-20 md:pt-28 md:pb-28 relative">
		<div class="absolute inset-0 speckle-bg opacity-50"></div>
		<span class="absolute top-16 left-[5%] text-dark/5 text-[120px] select-none pointer-events-none font-display">&#9733;</span>
		<span class="absolute bottom-10 right-[8%] text-dark/5 text-[80px] select-none pointer-events-none font-display rotate-12">&#9733;</span>

		<div class="max-w-6xl mx-auto px-4 relative z-10">
			<div class="text-center animate-on-scroll">
				<h2 class="font-display text-dark text-4xl md:text-[64px] uppercase"><?php echo esc_html( $heading ); ?></h2>
				<p class="text-dark/70 text-lg mt-3 font-bold"><?php echo esc_html( $subtext ); ?></p>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10 mt-12">
				<?php foreach ( $parties as $i => $party ) : ?>
					<div class="bg-white rounded-3xl shadow-xl overflow-hidden animate-on-scroll <?php echo esc_attr( $party['tilt'] ); ?> <?php echo esc_attr( $party['delay'] ); ?> transition-all duration-500 group <?php echo 1 === $i ? 'md:-translate-y-6' : ''; ?>">
						<div class="h-[240px] overflow-hidden relative">
							<img src="<?php echo esc_url( $party['image'] ); ?>" alt="<?php echo esc_attr( $party['title'] ); ?>" class="w-full h-full object-cover scale-110 group-hover:scale-125 transition-transform duration-700">
							<div class="absolute top-4 left-4 <?php echo esc_attr( $party['badge_color'] ); ?> font-display text-sm uppercase px-4 py-1 rounded-full shadow-md <?php echo esc_attr( $party['badge_rotate'] ); ?>"><?php echo esc_html( $party['badge_text'] ); ?></div>
						</div>
						<div class="p-6 text-center">
							<h3 class="font-display <?php echo esc_attr( $party['title_color'] ); ?> text-2xl uppercase"><?php echo esc_html( $party['title'] ); ?></h3>
							<p class="text-muted text-sm mt-3 leading-relaxed"><?php echo esc_html( $party['description'] ); ?></p>
							<a href="#book" class="btn-chunky <?php echo esc_attr( $party['btn_color'] ); ?> text-sm mt-5 inline-block py-3 px-8">Book Now</a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<!-- Diagonal bottom -->
	<div class="absolute bottom-0 left-0 w-full" style="line-height:0; z-index:10;">
		<svg viewBox="0 0 1440 60" preserveAspectRatio="none" class="w-full h-[40px] md:h-[60px]">
			<path d="M0,20 L1440,60 L1440,60 L0,60 Z" fill="#f8fafb"/>
		</svg>
	</div>
</section>
