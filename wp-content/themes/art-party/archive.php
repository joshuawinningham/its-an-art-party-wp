<?php
/**
 * The template for displaying archive pages
 *
 * Same layout as home.php but hero shows the_archive_title() and
 * the matching category filter is highlighted.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Art_Party
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php get_template_part( 'template-parts/sections/blog/hero', null, array( 'title' => get_the_archive_title() ) ); ?>

	<!-- Filters & List Section -->
	<section class="py-12 bg-cream pb-24">
		<div class="container mx-auto px-6">

			<?php get_template_part( 'template-parts/sections/blog/filters' ); ?>

			<?php if ( have_posts() ) : ?>

				<!-- Articles List -->
				<div class="space-y-8 max-w-wide mx-auto">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'blog' );
					endwhile;
					?>
				</div>

				<!-- Pagination -->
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

				<div class="max-w-wide mx-auto text-center py-16">
					<p class="font-display text-teal text-3xl mb-4"><?php esc_html_e( 'No posts yet!', 'art-party' ); ?></p>
					<p class="text-gray-500 text-lg"><?php esc_html_e( 'Check back soon for creative inspiration and party ideas.', 'art-party' ); ?></p>
				</div>

			<?php endif; ?>

		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
