<?php
/**
 * About Page Hero — Quote Banner
 *
 * @package Art_Party
 */

$quote = function_exists( 'get_field' ) ? get_field( 'about_hero_quote' ) : '';
$quote = $quote ?: 'Creating art, creating memories, creating smiles.';
?>

<section class="bg-teal text-white pt-28 pb-20 md:pt-32 md:pb-24 px-6 relative overflow-hidden">
	<!-- Blobs -->
	<div class="blob blob-animate bg-pink/10 w-[250px] h-[250px] -top-16 -left-16"></div>
	<div class="blob blob-animate bg-gold/10 w-[200px] h-[200px] top-10 -right-10" style="animation-delay:-3s;"></div>

	<div class="container mx-auto max-w-wide relative z-10 text-center">
		<h1 class="font-display text-5xl md:text-[72px] uppercase leading-tight" style="text-shadow: 2px 2px 0 rgba(0,0,0,0.15);">
			<?php esc_html_e( 'About', 'art-party' ); ?>
		</h1>
		<?php if ( $quote ) : ?>
			<p class="text-white/80 text-xl md:text-2xl mt-4 font-bold italic max-w-2xl mx-auto">
				&ldquo;<?php echo esc_html( $quote ); ?>&rdquo;
			</p>
		<?php endif; ?>
	</div>

	<!-- Diagonal bottom edge -->
	<div class="absolute bottom-0 left-0 w-full" style="line-height:0;">
		<svg viewBox="0 0 1440 50" preserveAspectRatio="none" class="w-full h-[30px] md:h-[50px]">
			<path d="M0,50 L1440,15 L1440,50 Z" fill="#fffbf0"/>
		</svg>
	</div>
</section>
