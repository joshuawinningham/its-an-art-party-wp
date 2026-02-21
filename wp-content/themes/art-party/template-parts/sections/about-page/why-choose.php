<?php
/**
 * About Page — Why Choose Us Section
 *
 * @package Art_Party
 */

$why_title = function_exists( 'get_field' ) ? get_field( 'about_why_title' ) : '';
$why_title = $why_title ?: 'Why Choose It\'s an Art Party?';
$why_desc  = function_exists( 'get_field' ) ? get_field( 'about_why_description' ) : '';
$why_desc  = $why_desc ?: 'We make every celebration special with our mobile art party service.';

$default_features = array(
	'All art supplies included — we bring everything to you',
	'Customized projects for the birthday child\'s interests',
	'Experienced, friendly art instruction for all ages',
	'We handle setup and cleanup',
	'Serving the greater Charlotte, NC area',
);

$collage_images = array();
if ( function_exists( 'get_field' ) && get_field( 'about_collage_images' ) ) {
	$collage_images = get_field( 'about_collage_images' );
}

$features = array();
if ( function_exists( 'get_field' ) && get_field( 'about_why_features' ) ) {
	$acf_features = get_field( 'about_why_features' );
	if ( ! empty( $acf_features ) ) {
		foreach ( $acf_features as $f ) {
			$features[] = $f['feature_text'] ?? '';
		}
	}
}
if ( empty( $features ) ) {
	$features = $default_features;
}
?>

<section class="bg-cream py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-gold/5 w-[300px] h-[300px] -top-10 -right-10" style="animation-delay:-2s;"></div>

	<div class="max-w-4xl mx-auto px-6 relative z-10">
		<div class="text-center animate-on-scroll">
			<h2 class="font-display text-teal text-4xl md:text-[56px] uppercase leading-tight">
				<?php echo esc_html( $why_title ); ?>
			</h2>
			<p class="text-body text-lg mt-4 max-w-2xl mx-auto"><?php echo esc_html( $why_desc ); ?></p>
		</div>

		<div class="mt-12 space-y-4 animate-on-scroll delay-200">
			<?php foreach ( $features as $i => $feature ) : ?>
				<?php if ( empty( $feature ) ) { continue; } ?>
				<div class="flex items-start gap-4 bg-white rounded-2xl p-5 shadow-md hover:shadow-lg transition-shadow">
					<div class="w-8 h-8 bg-teal/10 rounded-full flex items-center justify-center shrink-0 mt-0.5">
						<svg class="w-4 h-4 text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
					</div>
					<p class="text-body font-bold"><?php echo esc_html( $feature ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( ! empty( $collage_images ) ) : ?>
			<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-14 animate-on-scroll delay-400">
				<?php foreach ( $collage_images as $img ) : ?>
					<div class="rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300 group">
						<img src="<?php echo esc_url( $img['sizes']['medium_large'] ?? $img['url'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ); ?>" class="w-full h-[200px] md:h-[240px] object-cover group-hover:scale-105 transition-transform duration-500">
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
