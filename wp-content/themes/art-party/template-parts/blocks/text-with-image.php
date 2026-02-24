<?php
/**
 * Block: Text with Image
 *
 * Two-column split layout with text and image.
 *
 * @package Art_Party
 */

$heading  = get_sub_field( 'heading' );
$content  = get_sub_field( 'content' );
$image    = get_sub_field( 'image' );
$position = get_sub_field( 'image_position' ) ?: 'right';
$btn_text = get_sub_field( 'button_text' );
$btn_url  = get_sub_field( 'button_url' );
$bg_color = get_sub_field( 'background_color' ) ?: 'cream';

$image_url = $image ? $image['url'] : '';
$image_alt = $image ? $image['alt'] : '';

$bg_classes = array(
	'cream' => 'bg-cream',
	'white' => 'bg-white',
	'light' => 'bg-bg-light',
	'teal'  => 'bg-teal',
	'pink'  => 'bg-pink',
	'dark'  => 'bg-dark',
);
$bg_class = $bg_classes[ $bg_color ] ?? 'bg-cream';

$is_dark      = in_array( $bg_color, array( 'teal', 'pink', 'dark' ), true );
$heading_class = $is_dark ? 'text-white' : 'text-teal';
$text_class    = $is_dark ? 'text-white/90 prose-invert' : '';
$btn_class     = $is_dark ? 'bg-white text-dark hover:bg-gold hover:text-dark' : 'bg-teal text-white hover:bg-teal-dark';
?>

<section class="<?php echo esc_attr( $bg_class ); ?> py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-teal/5 w-[400px] h-[400px] -top-20 -right-20"></div>
	<div class="blob blob-animate bg-pink/5 w-[300px] h-[300px] bottom-10 -left-10" style="animation-delay:-4s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<div class="grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16 items-center">
			<!-- Text Column -->
			<div class="<?php echo 'left' === $position ? 'order-2' : 'order-2 md:order-1'; ?>">
				<?php if ( $heading ) : ?>
					<h2 class="font-display <?php echo esc_attr( $heading_class ); ?> text-4xl md:text-[56px] uppercase leading-tight animate-on-scroll">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $content ) : ?>
					<div class="<?php echo $heading ? 'mt-6' : ''; ?> entry-content prose prose-lg max-w-none animate-on-scroll delay-200 <?php echo esc_attr( $text_class ); ?>">
						<?php echo wp_kses_post( $content ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $btn_text && $btn_url ) : ?>
					<a href="<?php echo esc_url( $btn_url ); ?>" class="btn-chunky <?php echo esc_attr( $btn_class ); ?> mt-8 text-base inline-block animate-on-scroll delay-300">
						<?php echo esc_html( $btn_text ); ?>
					</a>
				<?php endif; ?>
			</div>

			<!-- Image Column -->
			<?php if ( $image_url ) : ?>
				<div class="<?php echo 'left' === $position ? 'order-1' : 'order-1 md:order-2'; ?> relative animate-on-scroll animate-scale-in">
					<div class="relative">
						<div class="absolute -inset-4 bg-gradient-to-br from-pink via-teal to-gold rounded-3xl rotate-3 opacity-20"></div>
						<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" class="relative w-full rounded-2xl">
					</div>
					<div class="absolute -top-6 -right-4 w-12 h-12 bg-gold rounded-full shadow-lg hidden md:block"></div>
					<div class="absolute -bottom-4 -left-4 w-8 h-8 bg-pink rounded-full shadow-lg hidden md:block"></div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
