<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Art_Party
 */

get_header();
?>

<main id="primary" class="site-main">

	<section class="bg-cream min-h-[70vh] flex items-center relative overflow-hidden">
		<!-- Blobs -->
		<div class="blob blob-animate bg-pink/5 w-[300px] h-[300px] -top-20 -left-20"></div>
		<div class="blob blob-animate bg-teal/5 w-[250px] h-[250px] bottom-10 -right-20" style="animation-delay:-3s;"></div>
		<div class="blob blob-animate bg-gold/5 w-[200px] h-[200px] top-1/3 right-[10%]" style="animation-delay:-5s;"></div>

		<div class="container mx-auto px-6 max-w-content text-center relative z-10 py-24">
			<h1 class="font-display text-teal text-[120px] md:text-[180px] leading-none" style="text-shadow: 3px 3px 0 rgba(0,0,0,0.05);">
				<?php esc_html_e( '404', 'art-party' ); ?>
			</h1>
			<h2 class="font-display text-dark text-3xl md:text-4xl uppercase mt-2 mb-4">
				<span class="relative inline-block">
					<?php esc_html_e( 'Page Not Found', 'art-party' ); ?>
					<span class="absolute -bottom-1 left-0 w-full h-3 bg-gold/30 -skew-x-3 rounded"></span>
				</span>
			</h2>
			<p class="text-gray-500 mb-10 text-lg max-w-md mx-auto">
				<?php esc_html_e( 'Oops! Looks like this page wandered off to find more paint supplies. Let\'s get you back on track.', 'art-party' ); ?>
			</p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-chunky bg-pink text-white hover:bg-pink-dark">
				<?php esc_html_e( 'Back to Home', 'art-party' ); ?>
			</a>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
