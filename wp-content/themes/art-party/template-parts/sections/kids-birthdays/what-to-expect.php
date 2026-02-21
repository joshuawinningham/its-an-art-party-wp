<?php
/**
 * Kids Birthdays — What to Expect section
 *
 * @package Art_Party
 */

$expect_title   = function_exists( 'get_field' ) ? get_field( 'kb_expect_title' ) : '';
$expect_title   = $expect_title ?: 'What to Expect';
$expect_content = function_exists( 'get_field' ) ? get_field( 'kb_expect_content' ) : '';
$expect_content = $expect_content ?: '<p>When you book an It\'s an Art Party, here\'s what happens: I arrive about 30 minutes early to set up everything. Each child gets their own canvas, easel, paints, brushes, and smock. I guide everyone through the project step by step, making sure each artist feels confident and creative.</p><p>The painting portion usually takes about 60-90 minutes, and children take their artwork home as a party favor. I handle all cleanup, so you can focus on the celebration!</p>';
?>

<section class="bg-cream py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-gold/5 w-[250px] h-[250px] -top-10 -right-10" style="animation-delay:-2s;"></div>

	<div class="max-w-content mx-auto px-6 relative z-10 animate-on-scroll">
		<h2 class="font-display text-teal text-4xl md:text-[52px] uppercase text-center mb-10">
			<?php echo esc_html( $expect_title ); ?>
		</h2>
		<div class="prose prose-lg max-w-none">
			<?php echo wp_kses_post( $expect_content ); ?>
		</div>
	</div>
</section>
