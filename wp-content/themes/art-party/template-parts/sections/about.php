<?php
/**
 * About Section
 *
 * @package Art_Party
 */

$img_dir = get_template_directory_uri() . '/assets/images';

$about_heading     = function_exists( 'get_field' ) ? get_field( 'about_heading' ) : '';
$about_heading     = $about_heading ?: 'Charlotte Painting Parties for Kids';
$about_text        = function_exists( 'get_field' ) ? get_field( 'about_text' ) : '';
$about_text        = $about_text ?: '<p class="text-body text-xl leading-relaxed">It\'s an Art Party is a mobile art and paint party service! I specialize in <strong class="text-pink">kids birthday parties</strong> including canvas painting and mixed media art projects for ages 4 and up. I bring the creativity to you with all supplies included.</p><p class="text-body text-xl leading-relaxed mt-5">My goal is for children to experience the fun of art and paint in a celebratory atmosphere. Art parties fuel their creativity with personalized projects that create unforgettable memories.</p><p class="text-body text-xl leading-relaxed mt-5"><a href="#contact" class="fun-underline text-teal font-bold">Contact me</a> today to plan your next party!</p>';
$about_image       = $img_dir . '/girl-painting.png';
$about_cta_text    = function_exists( 'get_field' ) ? get_field( 'about_cta_text' ) : '';
$about_cta_text    = $about_cta_text ?: 'Read More';
$lessons_text      = function_exists( 'get_field' ) ? get_field( 'art_lessons_text' ) : '';
$lessons_text      = $lessons_text ?: 'I also offer options for art lessons in small groups for ages 4 and up. Provide your kids with a creative outlet through one-on-one instruction and encouragement. Art provides many developmental benefits and may even improve academic performance.';
$service_area_text = function_exists( 'get_field' ) ? get_field( 'service_area_text' ) : '';
$service_area_text = $service_area_text ?: '<span class="font-bold text-dark">Service Area:</span> Charlotte, NC and surrounding zip codes — 28207, 28209, 28211, 28210, 28226, 28270, 28105, 28277, 28104, 28173, 29715, 28273, 28278, 28079, 29708, 28078*, 28031*, 28036*';

if ( function_exists( 'get_field' ) ) {
	$acf_image = get_field( 'about_image' );
	if ( $acf_image && is_array( $acf_image ) ) {
		$about_image = $acf_image['url'];
	} elseif ( $acf_image && is_numeric( $acf_image ) ) {
		$about_image = wp_get_attachment_url( (int) $acf_image ) ?: $about_image;
	} elseif ( $acf_image && is_string( $acf_image ) ) {
		$about_image = $acf_image;
	}
}
?>

<!-- About -->
<section id="about" class="bg-cream py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-teal/5 w-[400px] h-[400px] -top-20 -right-20"></div>
	<div class="blob blob-animate bg-pink/5 w-[300px] h-[300px] bottom-10 -left-10" style="animation-delay:-4s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<div class="grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16 items-center">
			<!-- Text Column -->
			<div class="order-2 md:order-1">
				<h2 class="font-display text-teal text-4xl sm:text-5xl md:text-[68px] leading-[1.05] uppercase animate-on-scroll">
					<span class="relative inline-block">
						Charlotte
						<span class="absolute -bottom-1 left-0 w-full h-3 bg-gold/30 -skew-x-3 rounded"></span>
					</span><br>
					Painting<br>Parties for Kids
				</h2>

				<div class="mt-8 space-y-5 text-body text-xl leading-relaxed animate-on-scroll delay-200">
					<?php echo wp_kses_post( $about_text ); ?>
				</div>

				<a href="#parties" class="btn-chunky bg-teal text-white mt-8 hover:bg-teal-dark text-base animate-on-scroll delay-300">
					<?php echo esc_html( $about_cta_text ); ?>
				</a>
			</div>

			<!-- Image Column -->
			<div class="order-1 md:order-2 relative animate-on-scroll animate-scale-in">
				<div class="relative">
					<div class="absolute -inset-4 bg-gradient-to-br from-pink via-teal to-gold rounded-3xl rotate-3 opacity-20"></div>
					<img src="<?php echo esc_url( $about_image ); ?>" alt="<?php echo esc_attr( $about_heading ); ?>" class="relative w-full md:w-[460px] md:ml-auto rounded-2xl">
				</div>
				<div class="absolute -top-6 -right-4 w-12 h-12 bg-gold rounded-full shadow-lg hidden md:block"></div>
				<div class="absolute -bottom-4 -left-4 w-8 h-8 bg-pink rounded-full shadow-lg hidden md:block"></div>
				<div class="absolute top-1/2 -right-8 w-6 h-6 bg-teal rounded-full shadow-lg hidden md:block"></div>
			</div>
		</div>

		<!-- Art Lessons Block -->
		<div id="lessons" class="mt-16 relative animate-on-scroll delay-200">
			<div class="bg-teal rounded-3xl p-8 md:p-10 relative overflow-hidden shadow-xl">
				<div class="blob bg-white/10 w-[200px] h-[200px] -top-10 -right-10"></div>
				<div class="relative z-10">
					<h3 class="font-display text-white text-4xl uppercase tracking-wide">Art Lessons</h3>
					<p class="text-white/90 text-lg leading-relaxed mt-4 max-w-3xl">
						<?php echo wp_kses_post( $lessons_text ); ?>
					</p>
				</div>
			</div>
		</div>

		<!-- Service Area -->
		<div class="mt-8 bg-white rounded-2xl px-6 py-5 shadow-md border-l-4 border-gold animate-on-scroll delay-300">
			<p class="text-muted text-sm leading-relaxed">
				<?php echo wp_kses_post( $service_area_text ); ?>
			</p>
		</div>
	</div>
</section>
