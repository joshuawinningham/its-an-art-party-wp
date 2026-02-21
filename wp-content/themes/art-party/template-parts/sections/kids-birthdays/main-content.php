<?php
/**
 * Kids Birthdays — Main content with description + pricing + feature badges
 *
 * @package Art_Party
 */

$description  = function_exists( 'get_field' ) ? get_field( 'kb_description' ) : '';
$description  = $description ?: '<p>It\'s an Art Party specializes in kids birthday parties featuring canvas painting and mixed media art projects. We bring all the supplies and instruction right to your location — your home, a park, a community center, or anywhere you want to celebrate!</p><p>Our parties are perfect for ages 4 and up, and each project is customized to match the birthday child\'s interests and party theme.</p>';
$pricing_text = function_exists( 'get_field' ) ? get_field( 'kb_pricing_text' ) : '';
$pricing_text = $pricing_text ?: 'Parties start at $250 for up to 10 painters';

$default_features = array( 'Ages 4+', 'All Supplies Included', 'We Come to You', 'Custom Projects' );
$features         = array();
if ( function_exists( 'get_field' ) && get_field( 'kb_features' ) ) {
	$acf_features = get_field( 'kb_features' );
	if ( ! empty( $acf_features ) && is_array( $acf_features ) ) {
		foreach ( $acf_features as $f ) {
			$features[] = $f['feature_text'] ?? '';
		}
	}
}
if ( empty( $features ) ) {
	$features = $default_features;
}

$badge_colors = array( 'bg-pink/10 text-pink', 'bg-teal/10 text-teal', 'bg-gold/10 text-gold-dark', 'bg-pink/10 text-pink' );
?>

<section class="bg-cream py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-teal/5 w-[300px] h-[300px] -top-20 -right-20"></div>

	<div class="max-w-4xl mx-auto px-6 relative z-10">
		<!-- Feature Badges -->
		<div class="flex flex-wrap justify-center gap-3 mb-12 animate-on-scroll">
			<?php foreach ( $features as $i => $feature ) : ?>
				<?php if ( empty( $feature ) ) { continue; } ?>
				<span class="<?php echo esc_attr( $badge_colors[ $i % 4 ] ); ?> px-5 py-2 rounded-full text-sm font-bold uppercase tracking-wide">
					<?php echo esc_html( $feature ); ?>
				</span>
			<?php endforeach; ?>
		</div>

		<!-- Description -->
		<div class="prose prose-lg max-w-none animate-on-scroll delay-200">
			<?php echo wp_kses_post( $description ); ?>
		</div>

		<!-- Pricing callout -->
		<?php if ( $pricing_text ) : ?>
			<div class="mt-10 bg-white rounded-2xl p-6 shadow-md border-l-4 border-pink animate-on-scroll delay-300">
				<p class="font-display text-pink text-2xl uppercase"><?php echo esc_html( $pricing_text ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
