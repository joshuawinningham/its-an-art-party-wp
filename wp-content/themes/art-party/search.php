<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Art_Party
 */

get_header();

/* translators: %s: search query */
$hero_title = sprintf( esc_html__( 'Search Results for: %s', 'art-party' ), get_search_query() );
?>

<main id="primary" class="site-main">

	<?php get_template_part( 'template-parts/sections/blog/hero', null, array( 'title' => $hero_title ) ); ?>

	<!-- Results Section -->
	<section class="py-12 bg-cream pb-24">
		<div class="container mx-auto px-6">

			<?php get_template_part( 'template-parts/sections/blog/filters' ); ?>

			<?php if ( have_posts() ) : ?>

				<div class="space-y-8 max-w-wide mx-auto">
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

				<div class="max-w-wide mx-auto text-center py-16">
					<p class="font-display text-teal text-3xl mb-4"><?php esc_html_e( 'Nothing found!', 'art-party' ); ?></p>
					<p class="text-gray-500 text-lg mb-8"><?php esc_html_e( 'Try a different search term and we\'ll help you find what you\'re looking for.', 'art-party' ); ?></p>
				</div>

			<?php endif; ?>

		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
