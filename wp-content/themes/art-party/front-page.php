<?php
/**
 * The template for displaying the front page
 *
 * @package Art_Party
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php get_template_part( 'template-parts/sections/hero' ); ?>
	<?php get_template_part( 'template-parts/sections/feature-cards' ); ?>
	<?php get_template_part( 'template-parts/sections/about' ); ?>
	<?php get_template_part( 'template-parts/sections/as-seen-in' ); ?>
	<?php get_template_part( 'template-parts/sections/gallery' ); ?>
	<?php get_template_part( 'template-parts/sections/party-options' ); ?>
	<?php get_template_part( 'template-parts/sections/pricing' ); ?>
	<?php get_template_part( 'template-parts/sections/cta' ); ?>
	<?php get_template_part( 'template-parts/sections/testimonials' ); ?>
	<?php get_template_part( 'template-parts/sections/contact' ); ?>

</main>

<?php
get_footer();
