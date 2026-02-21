<?php
/**
 * Art Lessons — Ideas / content block
 *
 * @package Art_Party
 */

$ideas_title   = function_exists( 'get_field' ) ? get_field( 'al_ideas_title' ) : '';
$ideas_title   = $ideas_title ?: 'Ideas to Get You Started';
$ideas_content = function_exists( 'get_field' ) ? get_field( 'al_ideas_content' ) : '';
$ideas_content = $ideas_content ?: '<p>Not sure what kind of art lesson to book? Here are some popular options:</p><ul><li>Canvas painting (acrylic)</li><li>Watercolor techniques</li><li>Mixed media collage</li><li>Drawing fundamentals</li><li>Seasonal & holiday projects</li><li>Art history exploration</li></ul><p>I\'m happy to customize lessons based on your child\'s interests and skill level. Just let me know what they love!</p>';
?>

<section class="bg-cream py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-teal/5 w-[250px] h-[250px] -top-10 -right-10" style="animation-delay:-2s;"></div>

	<div class="max-w-content mx-auto px-6 relative z-10 animate-on-scroll">
		<h2 class="font-display text-teal text-4xl md:text-[52px] uppercase text-center mb-10">
			<?php echo esc_html( $ideas_title ); ?>
		</h2>
		<div class="prose prose-lg max-w-none">
			<?php echo wp_kses_post( $ideas_content ); ?>
		</div>
	</div>
</section>
