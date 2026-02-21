<?php
/**
 * Template part for displaying posts
 *
 * On single posts: prose typography via @tailwindcss/typography.
 * On archive/listing pages: basic entry with title and excerpt.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Art_Party
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php if ( is_singular() ) : ?>

		<!-- Single post content with prose styling -->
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

	<?php else : ?>

		<header class="entry-header">
			<?php the_title( '<h2 class="entry-title text-h3 text-navy"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="hover:text-accent transition-colors">', '</a></h2>' ); ?>

			<?php if ( 'post' === get_post_type() ) : ?>
				<div class="entry-meta text-sm text-gray-500 mt-2">
					<?php
					art_party_posted_on();
					art_party_posted_by();
					?>
				</div><!-- .entry-meta -->
			<?php endif; ?>
		</header><!-- .entry-header -->

		<div class="entry-content mt-4">
			<?php the_excerpt(); ?>
		</div><!-- .entry-content -->

		<footer class="entry-footer mt-4 text-sm text-gray-500">
			<?php art_party_entry_footer(); ?>
		</footer><!-- .entry-footer -->

	<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->
