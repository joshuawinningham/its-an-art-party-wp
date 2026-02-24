<?php
/**
 * Block: Logo Carousel
 *
 * Row of partner/press logos on dark background.
 *
 * @package Art_Party
 */

$heading = get_sub_field( 'heading' ) ?: 'As Seen In';
$logos   = get_sub_field( 'logos' );

if ( empty( $logos ) ) {
	return;
}
?>

<section class="bg-dark py-8 md:py-10 relative overflow-hidden">
	<div class="absolute inset-0 opacity-5" style="background-image: repeating-linear-gradient(-45deg, transparent, transparent 8px, rgba(255,255,255,0.3) 8px, rgba(255,255,255,0.3) 16px);"></div>
	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<p class="text-white/50 text-xs font-bold uppercase tracking-[0.3em] text-center mb-5"><?php echo esc_html( $heading ); ?></p>
		<div class="flex flex-wrap md:flex-nowrap items-center justify-center gap-8 md:gap-12 animate-on-scroll">
			<?php foreach ( $logos as $logo ) :
				$logo_url = ! empty( $logo['logo'] ) ? $logo['logo']['url'] : '';
				$logo_alt = ! empty( $logo['logo'] ) ? ( $logo['logo']['alt'] ?: ( $logo['name'] ?? '' ) ) : ( $logo['name'] ?? '' );
				if ( ! $logo_url ) {
					continue;
				}
				?>
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $logo_alt ); ?>" class="h-9 md:h-11 object-contain opacity-80">
			<?php endforeach; ?>
		</div>
	</div>
</section>
