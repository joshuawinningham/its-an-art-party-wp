<?php
/**
 * Template for the About page
 *
 * @package Art_Party
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php get_template_part( 'template-parts/sections/about-page/hero' ); ?>
	<?php get_template_part( 'template-parts/sections/about-page/intro' ); ?>
	<?php get_template_part( 'template-parts/sections/about-page/bio' ); ?>
	<?php get_template_part( 'template-parts/sections/about-page/why-choose' ); ?>
	<?php get_template_part( 'template-parts/sections/about-page/policies' ); ?>
	<?php get_template_part( 'template-parts/sections/cta' ); ?>

</main>

<?php
get_footer();
