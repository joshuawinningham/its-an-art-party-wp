<?php
/**
 * Block: Rich Text
 *
 * Simple WYSIWYG content area with background color option.
 *
 * @package Art_Party
 */

$content  = get_sub_field( 'content' );
$bg_color = get_sub_field( 'background_color' ) ?: 'cream';

if ( ! $content ) {
	return;
}

$bg_classes = array(
	'cream' => 'bg-cream',
	'white' => 'bg-white',
	'light' => 'bg-bg-light',
	'teal'  => 'bg-teal',
	'pink'  => 'bg-pink',
	'dark'  => 'bg-dark',
);
$bg_class = $bg_classes[ $bg_color ] ?? 'bg-cream';

$is_dark    = in_array( $bg_color, array( 'teal', 'pink', 'dark' ), true );
$text_class = $is_dark ? 'text-white prose-invert' : '';
?>

<section class="<?php echo esc_attr( $bg_class ); ?> py-16 md:py-24">
	<div class="max-w-content mx-auto px-6">
		<div class="entry-content prose prose-lg max-w-none animate-on-scroll <?php echo esc_attr( $text_class ); ?>">
			<?php echo wp_kses_post( $content ); ?>
		</div>
	</div>
</section>
