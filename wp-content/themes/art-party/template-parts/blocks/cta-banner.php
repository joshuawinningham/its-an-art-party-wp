<?php
/**
 * Block: CTA Banner
 *
 * A mid-page call-to-action strip with heading, optional subtext, and button.
 *
 * @package Art_Party
 */

$heading  = get_sub_field( 'heading' );
$subtext  = get_sub_field( 'subtext' );
$btn_text = get_sub_field( 'button_text' );
$btn_url  = get_sub_field( 'button_url' );
$bg_color = get_sub_field( 'background_color' ) ?: 'pink';

if ( ! $heading ) {
	return;
}

$bg_classes = array(
	'pink' => 'bg-pink',
	'teal' => 'bg-teal',
	'gold' => 'bg-gold',
	'dark' => 'bg-dark',
);
$bg_class = $bg_classes[ $bg_color ] ?? 'bg-pink';

$is_gold    = 'gold' === $bg_color;
$text_color = $is_gold ? 'text-dark' : 'text-white';
$sub_color  = $is_gold ? 'text-dark/70' : 'text-white/80';

$btn_classes = array(
	'pink' => 'bg-white text-pink hover:bg-gold hover:text-dark',
	'teal' => 'bg-white text-teal hover:bg-gold hover:text-dark',
	'gold' => 'bg-dark text-white hover:bg-pink hover:text-white',
	'dark' => 'bg-pink text-white hover:bg-gold hover:text-dark',
);
$btn_class = $btn_classes[ $bg_color ] ?? $btn_classes['pink'];
?>

<section class="<?php echo esc_attr( $bg_class ); ?> py-12 md:py-16 relative overflow-hidden">
	<!-- Paint drips -->
	<div class="paint-drip-gold" style="top:-30px; bottom:auto; left:10%; height:50px; width:40px;"></div>
	<div class="paint-drip-teal" style="top:-30px; bottom:auto; right:15%; height:40px;"></div>

	<div class="max-w-4xl mx-auto px-4 relative z-10 text-center animate-on-scroll">
		<h2 class="font-display <?php echo esc_attr( $text_color ); ?> text-3xl md:text-5xl uppercase leading-tight" style="text-shadow: 2px 2px 0 rgba(0,0,0,0.1);">
			<?php echo esc_html( $heading ); ?>
		</h2>
		<?php if ( $subtext ) : ?>
			<p class="<?php echo esc_attr( $sub_color ); ?> text-lg mt-3"><?php echo esc_html( $subtext ); ?></p>
		<?php endif; ?>
		<?php if ( $btn_text && $btn_url ) : ?>
			<a href="<?php echo esc_url( $btn_url ); ?>" class="btn-chunky <?php echo esc_attr( $btn_class ); ?> mt-8 text-lg inline-block">
				<?php echo esc_html( $btn_text ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>
