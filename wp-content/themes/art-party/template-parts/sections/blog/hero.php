<?php
/**
 * Template part for displaying the blog hero section
 *
 * Accepts a $title arg. Used by home.php (static title) and archive.php (dynamic archive title).
 *
 * @package Art_Party
 */

$hero_title    = $args['title'] ?? __( 'Blog', 'art-party' );
$hero_subtitle = $args['subtitle'] ?? '';
?>

<!-- Blog Hero Section -->
<section class="bg-teal text-white pt-28 pb-20 md:pt-32 md:pb-24 px-6 relative overflow-hidden">
	<!-- Blobs -->
	<div class="blob blob-animate bg-pink/10 w-[250px] h-[250px] -top-16 -left-16"></div>
	<div class="blob blob-animate bg-gold/10 w-[200px] h-[200px] top-10 -right-10" style="animation-delay:-3s;"></div>

	<div class="container mx-auto max-w-wide relative z-10 text-center">
		<h1 class="font-display text-5xl md:text-[72px] uppercase leading-tight" style="text-shadow: 2px 2px 0 rgba(0,0,0,0.15);">
			<?php echo esc_html( $hero_title ); ?>
		</h1>
		<?php if ( $hero_subtitle ) : ?>
			<p class="text-white/80 text-lg mt-3 font-bold"><?php echo esc_html( $hero_subtitle ); ?></p>
		<?php endif; ?>
	</div>

	<!-- Diagonal bottom edge -->
	<div class="absolute bottom-0 left-0 w-full" style="line-height:0;">
		<svg viewBox="0 0 1440 50" preserveAspectRatio="none" class="w-full h-[30px] md:h-[50px]">
			<path d="M0,50 L1440,15 L1440,50 Z" fill="#fffbf0"/>
		</svg>
	</div>
</section>
