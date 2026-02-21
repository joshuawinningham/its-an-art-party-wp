<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Art_Party
 */

get_header();

while ( have_posts() ) :
	the_post();

	$blog_page_url = get_permalink( get_option( 'page_for_posts' ) );
	if ( ! $blog_page_url ) {
		$blog_page_url = home_url( '/' );
	}
	$categories  = get_the_category();
	$primary_cat = ! empty( $categories ) ? $categories[0] : null;

	// Cycle colors for category badges.
	$cat_colors = array(
		array( 'bg-pink/10', 'text-pink' ),
		array( 'bg-teal/10', 'text-teal' ),
		array( 'bg-gold/10', 'text-gold-dark' ),
	);
	$cat_color  = $primary_cat ? $cat_colors[ $primary_cat->term_id % 3 ] : $cat_colors[0];
	?>

	<main id="primary" class="site-main">

		<!-- Hero Section -->
		<section class="bg-teal text-white pt-28 pb-20 md:pt-32 md:pb-24 px-6 relative overflow-hidden">
			<!-- Blobs -->
			<div class="blob blob-animate bg-pink/10 w-[250px] h-[250px] -top-16 -left-16"></div>
			<div class="blob blob-animate bg-gold/10 w-[200px] h-[200px] top-10 -right-10" style="animation-delay:-3s;"></div>

			<div class="container mx-auto max-w-content relative z-10">
				<a href="<?php echo esc_url( $blog_page_url ); ?>" class="text-white/70 hover:text-gold transition-colors inline-flex items-center gap-2 mb-6 text-sm font-bold">
					&larr; <?php esc_html_e( 'Back to Blog', 'art-party' ); ?>
				</a>
				<h1 class="font-display text-4xl md:text-[56px] uppercase leading-tight" style="text-shadow: 2px 2px 0 rgba(0,0,0,0.15);">
					<?php the_title(); ?>
				</h1>
				<div class="text-white/70 text-sm flex items-center gap-2 mt-4 font-bold">
					<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
					<span>&bull;</span>
					<?php
					printf(
						/* translators: %s: post author */
						esc_html__( 'by %s', 'art-party' ),
						esc_html( get_the_author() )
					);
					?>
				</div>
			</div>

			<!-- Diagonal bottom edge -->
			<div class="absolute bottom-0 left-0 w-full" style="line-height:0;">
				<svg viewBox="0 0 1440 50" preserveAspectRatio="none" class="w-full h-[30px] md:h-[50px]">
					<path d="M0,50 L1440,15 L1440,50 Z" fill="#fffbf0"/>
				</svg>
			</div>
		</section>

		<!-- Content Section -->
		<section class="py-16 bg-cream">
			<div class="container mx-auto px-6 max-w-content">

				<?php if ( $primary_cat ) : ?>
					<div class="mb-8">
						<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>" class="inline-block <?php echo esc_attr( $cat_color[0] ); ?> <?php echo esc_attr( $cat_color[1] ); ?> px-4 py-1 rounded-full text-sm font-bold uppercase tracking-wide hover:opacity-80 transition-opacity">
							<?php echo esc_html( $primary_cat->name ); ?>
						</a>
					</div>
				<?php endif; ?>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="w-full rounded-2xl overflow-hidden shadow-lg mb-12">
						<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
					</div>
				<?php endif; ?>

				<!-- Post Content -->
				<?php get_template_part( 'template-parts/content', get_post_type() ); ?>

				<!-- Tags -->
				<?php
				$tags_list = get_the_tag_list( '', ', ' );
				if ( $tags_list ) :
					?>
					<div class="mt-12 pt-8 border-t border-gray-200">
						<span class="text-sm font-bold text-gray-500"><?php esc_html_e( 'Tags:', 'art-party' ); ?></span>
						<span class="text-sm text-gray-600"><?php echo wp_kses_post( $tags_list ); ?></span>
					</div>
				<?php endif; ?>

				<!-- Back to Blog -->
				<div class="mt-12 text-center">
					<a href="<?php echo esc_url( $blog_page_url ); ?>" class="btn-chunky bg-teal text-white hover:bg-teal-dark text-base">
						<?php esc_html_e( 'Back to Blog', 'art-party' ); ?>
					</a>
				</div>

			</div>
		</section>

		<!-- Related Articles -->
		<?php
		if ( $primary_cat ) :
			$related_args  = array(
				'category__in'   => array( $primary_cat->term_id ),
				'post__not_in'   => array( get_the_ID() ),
				'posts_per_page' => 3,
				'orderby'        => 'date',
				'order'          => 'DESC',
			);
			$related_query = new WP_Query( $related_args );

			if ( $related_query->have_posts() ) :
				?>
				<section class="py-16 bg-warm-white relative overflow-hidden">
					<!-- Diagonal top -->
					<div class="absolute top-0 left-0 w-full" style="line-height:0; z-index:10;">
						<svg viewBox="0 0 1440 50" preserveAspectRatio="none" class="w-full h-[30px] md:h-[50px]">
							<path d="M0,0 L1440,0 L1440,20 L0,50 Z" fill="#fffbf0"/>
						</svg>
					</div>

					<div class="blob blob-animate bg-pink/5 w-[250px] h-[250px] -top-10 -right-10"></div>

					<div class="container mx-auto px-6 relative z-10">
						<h2 class="font-display text-teal text-4xl md:text-[52px] uppercase text-center mb-12" style="text-shadow: 1px 1px 0 rgba(0,0,0,0.05);">
							<?php esc_html_e( 'Related Articles', 'art-party' ); ?>
						</h2>

						<div class="max-w-wide mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-8">
							<?php
							while ( $related_query->have_posts() ) :
								$related_query->the_post();
								get_template_part( 'template-parts/content', 'blog' );
							endwhile;
							?>
						</div>
					</div>
				</section>
				<?php
			endif;
			wp_reset_postdata();
		endif;
		?>

	</main><!-- #primary -->

	<?php
endwhile;

get_footer();
