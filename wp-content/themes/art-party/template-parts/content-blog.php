<?php
/**
 * Template part for displaying blog article cards
 *
 * Horizontal card reused by home.php, archive.php, search.php.
 * Left: featured image (or placeholder). Right: date, category, title, excerpt.
 *
 * @package Art_Party
 */

$has_thumbnail = has_post_thumbnail();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden flex flex-col group animate-on-scroll' ); ?>>
	<!-- Thumbnail -->
	<div class="w-full h-[220px] overflow-hidden">
		<?php if ( $has_thumbnail ) : ?>
			<a href="<?php the_permalink(); ?>" class="block h-full">
				<?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500' ) ); ?>
			</a>
		<?php else : ?>
			<a href="<?php the_permalink(); ?>" class="w-full h-full bg-pink/10 flex items-center justify-center block">
				<svg class="w-16 h-16 text-pink/30" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
			</a>
		<?php endif; ?>
	</div>

	<!-- Content -->
	<div class="flex flex-col flex-1 justify-between p-6">
		<div>
			<div class="flex items-center gap-3 mb-3">
				<span class="text-gray-400 text-xs font-semibold uppercase tracking-wider">
					<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
				</span>
				<?php
				$category = get_the_category();
				if ( ! empty( $category ) ) :
					?>
					<a href="<?php echo esc_url( get_category_link( $category[0]->term_id ) ); ?>" class="inline-block bg-pink/10 text-pink px-3 py-0.5 rounded-full text-xs font-bold uppercase tracking-wide hover:bg-pink/20 transition-colors">
						<?php echo esc_html( $category[0]->name ); ?>
					</a>
				<?php endif; ?>
			</div>
			<h2 class="text-xl font-bold text-dark mb-3 group-hover:text-pink transition-colors leading-tight">
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</h2>
			<p class="text-gray-600 leading-relaxed mb-4 text-sm">
				<?php echo esc_html( get_the_excerpt() ); ?>
			</p>
		</div>
		<div>
			<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-2 text-sm font-bold text-teal hover:text-teal-dark transition-colors group/link">
				<?php esc_html_e( 'Read More', 'art-party' ); ?>
				<span class="transform group-hover/link:translate-x-1 transition-transform">&rarr;</span>
			</a>
		</div>
	</div>
</article>
