<?php
/**
 * Template for the Art Lessons page
 *
 * Also matches slug "kids-art-lessons" via template redirect.
 *
 * @package Art_Party
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php get_template_part( 'template-parts/sections/art-lessons/hero' ); ?>
	<?php get_template_part( 'template-parts/sections/art-lessons/main-content' ); ?>
	<?php get_template_part( 'template-parts/sections/art-lessons/detail-cards' ); ?>
	<?php get_template_part( 'template-parts/sections/art-lessons/ideas' ); ?>
	<?php get_template_part( 'template-parts/sections/art-lessons/cta' ); ?>

</main>

<?php
get_footer();
