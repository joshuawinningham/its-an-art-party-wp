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
	<?php
	$kb_cta_bg     = get_field( 'kb_cta_background_image' );
	$kb_cta_bg_url = $kb_cta_bg && is_array( $kb_cta_bg ) ? $kb_cta_bg['url'] : '';
	get_template_part( 'template-parts/sections/cta', null, array(
		'heading'          => get_field( 'kb_cta_title' ),
		'subtitle'         => get_field( 'kb_cta_subtitle' ),
		'phone_label'      => get_field( 'kb_cta_phone_label' ),
		'phone'            => get_field( 'kb_cta_phone' ),
		'button_text'      => get_field( 'kb_cta_button_text' ),
		'button_url'       => get_field( 'kb_cta_button_url' ),
		'background_image' => $kb_cta_bg_url,
	) );
	?>

</main>

<?php
get_footer();
