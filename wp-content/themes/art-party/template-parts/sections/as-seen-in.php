<?php
/**
 * As Seen In Section
 *
 * @package Art_Party
 */

$img_dir = get_template_directory_uri() . '/assets/images';

$default_logos = array(
	array( 'url' => $img_dir . '/charlotte-parent.png', 'alt' => 'Charlotte Parent' ),
	array( 'url' => $img_dir . '/macaroni-kid.png', 'alt' => 'Macaroni Kid' ),
	array( 'url' => $img_dir . '/charlotte-observer.svg', 'alt' => 'The Charlotte Observer' ),
	array( 'url' => $img_dir . '/creative-child.png', 'alt' => 'Creative Child' ),
	array( 'url' => $img_dir . '/brittanys-rabbit-hole.png', 'alt' => 'Brittany\'s Rabbit Hole' ),
);

$logos = $default_logos;
if ( function_exists( 'get_field' ) && get_field( 'as_seen_in_logos' ) ) {
	$acf_logos = get_field( 'as_seen_in_logos' );
	if ( ! empty( $acf_logos ) && is_array( $acf_logos ) ) {
		$logos = array();
		foreach ( $acf_logos as $i => $logo ) {
			if ( ! empty( $logo['logo'] ) ) {
				$logos[] = array(
					'url' => $logo['logo']['url'],
					'alt' => $logo['logo']['alt'] ?: ( $logo['name'] ?? $logo['logo']['title'] ),
				);
			} elseif ( isset( $default_logos[ $i ] ) ) {
				$logos[] = $default_logos[ $i ];
			}
		}
	}
}
?>

<!-- As Seen In -->
<section class="bg-dark py-8 md:py-10 relative overflow-hidden">
	<div class="absolute inset-0 opacity-5" style="background-image: repeating-linear-gradient(-45deg, transparent, transparent 8px, rgba(255,255,255,0.3) 8px, rgba(255,255,255,0.3) 16px);"></div>
	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<p class="text-white/50 text-xs font-bold uppercase tracking-[0.3em] text-center mb-5">As Seen In</p>
		<div class="flex flex-wrap md:flex-nowrap items-center justify-center gap-8 md:gap-12 animate-on-scroll">
			<?php foreach ( $logos as $i => $logo ) : ?>
				<?php if ( 2 === $i ) : ?>
					<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" style="width: clamp(130px, 18vw, 180px);" class="object-contain opacity-80">
				<?php else : ?>
					<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" class="h-9 md:h-11 object-contain opacity-80">
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
