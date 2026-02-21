<?php
/**
 * Template for the Contact page
 *
 * @package Art_Party
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php get_template_part( 'template-parts/sections/contact-page/hero' ); ?>
	<?php get_template_part( 'template-parts/sections/contact-page/form' ); ?>

</main>

<?php
get_footer();
