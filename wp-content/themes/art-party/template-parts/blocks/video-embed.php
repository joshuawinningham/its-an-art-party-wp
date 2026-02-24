<?php
/**
 * Block: Video Embed
 *
 * YouTube/Vimeo embed with optional heading and description.
 *
 * @package Art_Party
 */

$heading     = get_sub_field( 'heading' );
$description = get_sub_field( 'description' );
$video_url   = get_sub_field( 'video_url' );
$bg_color    = get_sub_field( 'background_color' ) ?: 'cream';

if ( ! $video_url ) {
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

$is_dark       = in_array( $bg_color, array( 'teal', 'pink', 'dark' ), true );
$heading_class = $is_dark ? 'text-white' : 'text-teal';
$text_class    = $is_dark ? 'text-white/80' : 'text-muted';

// Convert YouTube/Vimeo URLs to embed URLs.
$embed_url = '';
if ( preg_match( '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $video_url, $m ) ) {
	$embed_url = 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0';
} elseif ( preg_match( '/vimeo\.com\/(\d+)/', $video_url, $m ) ) {
	$embed_url = 'https://player.vimeo.com/video/' . $m[1] . '?dnt=1';
}

if ( ! $embed_url ) {
	return;
}
?>

<section class="<?php echo esc_attr( $bg_class ); ?> py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-pink/5 w-[300px] h-[300px] -top-20 -left-20"></div>

	<div class="max-w-4xl mx-auto px-4 relative z-10">
		<?php if ( $heading || $description ) : ?>
			<div class="text-center mb-10 animate-on-scroll">
				<?php if ( $heading ) : ?>
					<h2 class="font-display <?php echo esc_attr( $heading_class ); ?> text-4xl md:text-[56px] uppercase leading-tight">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( $description ) : ?>
					<p class="<?php echo esc_attr( $text_class ); ?> text-lg mt-3 max-w-2xl mx-auto"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="animate-on-scroll relative">
			<div class="absolute -inset-3 bg-gradient-to-br from-pink via-teal to-gold rounded-2xl rotate-1 opacity-20"></div>
			<div class="relative rounded-xl overflow-hidden shadow-xl aspect-video">
				<iframe
					src="<?php echo esc_url( $embed_url ); ?>"
					class="w-full h-full"
					frameborder="0"
					allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
					allowfullscreen
					loading="lazy"
					title="<?php echo esc_attr( $heading ?: 'Video' ); ?>"
				></iframe>
			</div>
		</div>
	</div>
</section>
