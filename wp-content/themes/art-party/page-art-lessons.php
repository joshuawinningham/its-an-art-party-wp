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
	<?php
	$al_cta_bg     = get_field( 'al_cta_background_image' );
	$al_cta_bg_url = $al_cta_bg && is_array( $al_cta_bg ) ? $al_cta_bg['url'] : '';
	get_template_part( 'template-parts/sections/cta', null, array(
		'heading'          => get_field( 'al_cta_title' ),
		'subtitle'         => get_field( 'al_cta_subtitle' ),
		'phone_label'      => get_field( 'al_cta_phone_label' ),
		'phone'            => get_field( 'al_cta_phone' ),
		'button_text'      => get_field( 'al_cta_button_text' ),
		'button_url'       => get_field( 'al_cta_button_url' ),
		'background_image' => $al_cta_bg_url,
	) );
	?>

</main>

<?php
get_footer();
