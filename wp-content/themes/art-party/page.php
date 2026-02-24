<?php
/**
 * The template for displaying all pages
 *
 * Pages with dedicated templates (about, contact, etc.) use their own
 * page-{slug}.php files. This template handles all other pages using
 * the Flexible Content page builder, with a fallback to the_content().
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

		// Determine the first section's background color for the hero diagonal.
		$first_section_fill = '#fffbf0'; // Default: cream.
		if ( have_rows( 'page_sections' ) ) {
			$sections = get_field( 'page_sections' );
			if ( ! empty( $sections[0] ) ) {
				$layout = $sections[0]['acf_fc_layout'];
				$color_map = array(
					'cream' => '#fffbf0',
					'white' => '#ffffff',
					'light' => '#f8fafb',
					'teal'  => '#4ecdc4',
					'pink'  => '#ea5283',
					'dark'  => '#333333',
					'gold'  => '#f7b731',
				);
				$fill_map = array(
					'rich_text'       => $color_map,
					'text_with_image' => $color_map,
					'faq'             => $color_map,
					'video_embed'     => $color_map,
					'team'            => $color_map,
					'cta_banner'      => array(
						'pink' => '#ea5283',
						'teal' => '#4ecdc4',
						'gold' => '#f7b731',
						'dark' => '#333333',
					),
					'feature_cards'   => '#ea5283',
					'gallery'         => '#fffbf0',
					'testimonials'    => '#4ecdc4',
					'pricing'         => '#f8fafb',
					'logo_carousel'   => '#333333',
				);
				if ( isset( $fill_map[ $layout ] ) && is_array( $fill_map[ $layout ] ) ) {
					$bg = $sections[0]['background_color'] ?? 'cream';
					$first_section_fill = $fill_map[ $layout ][ $bg ] ?? '#fffbf0';
				} elseif ( isset( $fill_map[ $layout ] ) && is_string( $fill_map[ $layout ] ) ) {
					$first_section_fill = $fill_map[ $layout ];
				}
			}
		}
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
					<path d="M0,50 L1440,15 L1440,50 Z" fill="<?php echo esc_attr( $first_section_fill ); ?>"/>
				</svg>
			</div>
		</section>

		<?php if ( have_rows( 'page_sections' ) ) : ?>

			<?php
			while ( have_rows( 'page_sections' ) ) :
				the_row();
				get_template_part( 'template-parts/blocks/' . str_replace( '_', '-', get_row_layout() ) );
			endwhile;
			?>

		<?php else : ?>

			<!-- Fallback: regular content -->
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

		<?php endif; ?>

		<!-- CTA -->
		<?php get_template_part( 'template-parts/sections/cta' ); ?>

	<?php endwhile; ?>

</main><!-- #primary -->

<?php
get_footer();
