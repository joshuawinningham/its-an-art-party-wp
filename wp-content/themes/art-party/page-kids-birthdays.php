<?php
/**
 * Template for the Kids Birthday Parties page
 *
 * Also matches slug "kids-birthday-art-parties" via template redirect below.
 *
 * @package Art_Party
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php get_template_part( 'template-parts/sections/kids-birthdays/hero' ); ?>
	<?php get_template_part( 'template-parts/sections/kids-birthdays/main-content' ); ?>
	<?php get_template_part( 'template-parts/sections/kids-birthdays/detail-cards' ); ?>
	<?php get_template_part( 'template-parts/sections/kids-birthdays/what-to-expect' ); ?>
	<?php get_template_part( 'template-parts/sections/kids-birthdays/cta' ); ?>

</main>

<?php
get_footer();
