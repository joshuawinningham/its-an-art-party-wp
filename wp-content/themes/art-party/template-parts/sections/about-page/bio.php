<?php
/**
 * About Page Bio Section — Full biography with WYSIWYG content
 *
 * @package Art_Party
 */

$bio = function_exists( 'get_field' ) ? get_field( 'about_bio' ) : '';
$bio = $bio ?: '<p>I started It\'s an Art Party because I believe every child deserves to experience the joy of creating art. With years of experience in art education and event planning, I\'ve developed a unique approach that combines structured instruction with creative freedom.</p><p>Every party is customized to the birthday child\'s interests, and I bring all supplies so parents can relax and enjoy the celebration. From canvas painting to mixed media projects, there\'s something for every age group.</p>';
?>

<section class="bg-white py-16 md:py-20 relative overflow-hidden">
	<!-- Diagonal top -->
	<div class="absolute top-0 left-0 w-full" style="line-height:0; z-index:10;">
		<svg viewBox="0 0 1440 50" preserveAspectRatio="none" class="w-full h-[30px] md:h-[50px]">
			<path d="M0,0 L1440,0 L1440,20 L0,50 Z" fill="#fffbf0"/>
		</svg>
	</div>

	<div class="blob blob-animate bg-pink/5 w-[250px] h-[250px] bottom-10 -left-10" style="animation-delay:-4s;"></div>

	<div class="max-w-3xl mx-auto px-6 relative z-10 animate-on-scroll">
		<h2 class="font-display text-teal text-3xl md:text-[44px] uppercase text-center mb-10">
			<?php esc_html_e( 'My Story', 'art-party' ); ?>
		</h2>
		<div class="prose prose-lg prose-p:text-body prose-p:leading-relaxed prose-a:text-pink prose-a:font-bold hover:prose-a:text-pink-dark max-w-none">
			<?php echo wpautop( wp_kses_post( $bio ) ); ?>
		</div>
	</div>
</section>
