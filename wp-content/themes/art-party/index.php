<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Art_Party
 */

get_header();
?>

<main id="primary" class="site-main py-16">
	<div class="container mx-auto px-6">

		<?php if ( have_posts() ) : ?>

			<?php if ( is_home() && ! is_front_page() ) : ?>
				<header class="mb-12">
					<h1 class="text-h1 text-navy"><?php single_post_title(); ?></h1>
				</header>
			<?php endif; ?>

			<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-wide mx-auto">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'blog' );
				endwhile;
				?>
			</div>

			<div class="mt-16">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => '&larr; <span class="sr-only">' . __( 'Previous', 'art-party' ) . '</span>',
						'next_text' => '<span class="sr-only">' . __( 'Next', 'art-party' ) . '</span> &rarr;',
					)
				);
				?>
			</div>

		<?php else : ?>

			<div class="text-center py-16">
				<h1 class="text-h2 text-navy mb-4"><?php esc_html_e( 'Nothing Found', 'art-party' ); ?></h1>
				<p class="text-gray-500"><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for.', 'art-party' ); ?></p>
			</div>

		<?php endif; ?>

	</div>
</main><!-- #primary -->

<?php
get_footer();
