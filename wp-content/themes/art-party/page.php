<?php
/**
 * The template for displaying all pages
 *
 * This is the generic page template. Specific pages (about, contact, etc.)
 * use their own page-{slug}.php templates with SCF fields.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Art_Party
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php
	while ( have_posts() ) :
		the_post();
		?>

		<!-- Mini Hero -->
		<section class="bg-teal text-white pt-28 pb-16 md:pt-32 md:pb-20 px-6 relative overflow-hidden">
			<div class="blob blob-animate bg-pink/10 w-[200px] h-[200px] -top-10 -right-10"></div>
			<div class="container mx-auto max-w-wide relative z-10 text-center">
				<h1 class="font-display text-4xl md:text-[56px] uppercase leading-tight" style="text-shadow: 2px 2px 0 rgba(0,0,0,0.15);">
					<?php the_title(); ?>
				</h1>
			</div>
			<!-- Diagonal bottom edge -->
			<div class="absolute bottom-0 left-0 w-full" style="line-height:0;">
				<svg viewBox="0 0 1440 50" preserveAspectRatio="none" class="w-full h-[30px] md:h-[50px]">
					<path d="M0,50 L1440,15 L1440,50 Z" fill="#fffbf0"/>
				</svg>
			</div>
		</section>

		<!-- Content -->
		<section class="bg-cream py-16">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'max-w-content mx-auto px-6' ); ?>>
				<div class="entry-content prose prose-lg max-w-none">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'art-party' ),
							'after'  => '</div>',
						)
					);
					?>
				</div><!-- .entry-content -->

				<?php if ( get_edit_post_link() ) : ?>
					<footer class="entry-footer mt-8">
						<?php
						edit_post_link(
							sprintf(
								wp_kses(
									/* translators: %s: Name of current post. Only visible to screen readers */
									__( 'Edit <span class="screen-reader-text">%s</span>', 'art-party' ),
									array(
										'span' => array(
											'class' => array(),
										),
									)
								),
								wp_kses_post( get_the_title() )
							),
							'<span class="edit-link text-sm text-gray-400">',
							'</span>'
						);
						?>
					</footer>
				<?php endif; ?>
			</article>
		</section>

		<!-- CTA -->
		<?php get_template_part( 'template-parts/sections/cta' ); ?>

	<?php endwhile; ?>

</main><!-- #primary -->

<?php
get_footer();
