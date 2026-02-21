<?php
/**
 * Template part for displaying blog filters bar
 *
 * Search form + category pill buttons. Highlights active category via is_category().
 *
 * @package Art_Party
 */

// Add your category slugs here (these will show as filter pills).
$categories = array(
	// 'news'    => __( 'News', 'art-party' ),
	// 'updates' => __( 'Updates', 'art-party' ),
);
?>

<!-- Control Bar -->
<div class="flex flex-col lg:flex-row justify-between items-center gap-6 mb-12">
	<!-- Search -->
	<div class="w-full lg:w-1/3 relative">
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input type="search" name="s" placeholder="<?php esc_attr_e( 'Search articles...', 'art-party' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" class="w-full pl-4 pr-12 py-3 bg-white border-2 border-gray-200 rounded-full text-sm focus:outline-none focus:border-teal focus:ring-2 focus:ring-teal/20 transition-all shadow-sm">
			<button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-teal transition-colors">
				<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
				<span class="sr-only"><?php esc_html_e( 'Search', 'art-party' ); ?></span>
			</button>
		</form>
	</div>

	<?php if ( ! empty( $categories ) ) : ?>
		<!-- Filters -->
		<div class="flex flex-wrap justify-center gap-2">
			<?php
			$blog_url = get_permalink( get_option( 'page_for_posts' ) );
			if ( ! $blog_url ) {
				$blog_url = home_url( '/' );
			}
			$all_active = ! is_category() && ! is_search();
			?>
			<a href="<?php echo esc_url( $blog_url ); ?>" class="px-5 py-2 text-sm font-bold rounded-full transition-all <?php echo $all_active ? 'bg-pink text-white shadow-md' : 'bg-white border-2 border-gray-200 text-gray-600 hover:border-pink hover:text-pink'; ?>">
				<?php esc_html_e( 'All', 'art-party' ); ?>
			</a>

			<?php foreach ( $categories as $slug => $label ) : ?>
				<?php
				$cat = get_category_by_slug( $slug );
				if ( ! $cat ) {
					continue;
				}
				$cat_url   = get_category_link( $cat->term_id );
				$is_active = is_category( $slug );
				?>
				<a href="<?php echo esc_url( $cat_url ); ?>" class="px-5 py-2 text-sm font-bold rounded-full transition-all <?php echo $is_active ? 'bg-pink text-white shadow-md' : 'bg-white border-2 border-gray-200 text-gray-600 hover:border-pink hover:text-pink'; ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
