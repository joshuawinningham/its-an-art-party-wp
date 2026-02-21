<?php
/**
 * About Page Intro Section — Photo + intro text
 *
 * @package Art_Party
 */

$img_dir = get_template_directory_uri() . '/assets/images';

$intro_text  = function_exists( 'get_field' ) ? get_field( 'about_intro_text' ) : '';
$intro_text  = $intro_text ?: 'Hi! I\'m Robin, the artist and party planner behind It\'s an Art Party. I bring mobile art and canvas painting parties to the Charlotte area, making celebrations creative and unforgettable.';
$owner_name  = function_exists( 'get_field' ) ? get_field( 'about_owner_name' ) : '';
$owner_name  = $owner_name ?: 'Robin';
$owner_title = function_exists( 'get_field' ) ? get_field( 'about_owner_title' ) : '';
$owner_title = $owner_title ?: 'Owner & Artist';
$owner_photo = $img_dir . '/girl-painting.png';

if ( function_exists( 'get_field' ) ) {
	$acf_photo = get_field( 'about_owner_photo' );
	if ( $acf_photo ) {
		$owner_photo = $acf_photo['url'];
	}
}
?>

<section class="bg-cream py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-teal/5 w-[300px] h-[300px] -top-20 -right-20"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<div class="grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16 items-center">
			<!-- Photo -->
			<div class="relative animate-on-scroll animate-scale-in">
				<div class="relative">
					<div class="absolute -inset-4 bg-gradient-to-br from-pink via-teal to-gold rounded-3xl rotate-3 opacity-20"></div>
					<img src="<?php echo esc_url( $owner_photo ); ?>" alt="<?php echo esc_attr( $owner_name ); ?>" class="relative w-full rounded-2xl shadow-xl">
				</div>
				<div class="absolute -top-6 -right-4 w-12 h-12 bg-gold rounded-full shadow-lg hidden md:block"></div>
				<div class="absolute -bottom-4 -left-4 w-8 h-8 bg-pink rounded-full shadow-lg hidden md:block"></div>
			</div>

			<!-- Intro Text -->
			<div class="animate-on-scroll delay-200">
				<h2 class="font-display text-teal text-4xl md:text-[56px] uppercase leading-tight">
					<?php esc_html_e( 'Meet', 'art-party' ); ?>
					<span class="relative inline-block">
						<?php echo esc_html( $owner_name ); ?>
						<span class="absolute -bottom-1 left-0 w-full h-3 bg-gold/30 -skew-x-3 rounded"></span>
					</span>
				</h2>
				<p class="text-body text-lg leading-relaxed mt-6">
					<?php echo esc_html( $intro_text ); ?>
				</p>
				<p class="mt-4 font-bold text-pink text-sm uppercase tracking-wider">
					<?php echo esc_html( $owner_name ); ?> &mdash; <?php echo esc_html( $owner_title ); ?>
				</p>
			</div>
		</div>
	</div>
</section>
