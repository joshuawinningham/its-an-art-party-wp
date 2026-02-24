<?php
/**
 * Block: FAQ / Accordion
 *
 * Collapsible Q&A pairs with smooth open/close animation.
 *
 * @package Art_Party
 */

$heading  = get_sub_field( 'heading' );
$subtext  = get_sub_field( 'subtext' );
$items    = get_sub_field( 'items' );
$bg_color = get_sub_field( 'background_color' ) ?: 'cream';

if ( empty( $items ) ) {
	return;
}

$bg_classes = array(
	'cream' => 'bg-cream',
	'white' => 'bg-white',
	'light' => 'bg-bg-light',
	'teal'  => 'bg-teal',
	'pink'  => 'bg-pink',
	'dark'  => 'bg-dark',
);
$bg_class = $bg_classes[ $bg_color ] ?? 'bg-cream';

$is_dark       = in_array( $bg_color, array( 'teal', 'pink', 'dark' ), true );
$heading_class = $is_dark ? 'text-white' : 'text-teal';
$text_class    = $is_dark ? 'text-white/80' : 'text-muted';
$card_bg       = $is_dark ? 'bg-white/10' : 'bg-white';
$card_border   = $is_dark ? 'border-white/10' : 'border-gray-100';
$q_text        = $is_dark ? 'text-white' : 'text-dark';
$a_text        = $is_dark ? 'text-white/80' : 'text-body';
$icon_color    = $is_dark ? 'text-white' : 'text-pink';

$accent_cycle = array( 'border-l-pink', 'border-l-teal', 'border-l-gold' );
?>

<section class="<?php echo esc_attr( $bg_class ); ?> py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-teal/5 w-[300px] h-[300px] -top-20 -right-20"></div>

	<div class="max-w-3xl mx-auto px-4 relative z-10">
		<?php if ( $heading || $subtext ) : ?>
			<div class="text-center mb-12 animate-on-scroll">
				<?php if ( $heading ) : ?>
					<h2 class="font-display <?php echo esc_attr( $heading_class ); ?> text-4xl md:text-[56px] uppercase leading-tight">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( $subtext ) : ?>
					<p class="<?php echo esc_attr( $text_class ); ?> text-lg mt-3"><?php echo esc_html( $subtext ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="space-y-4">
			<?php foreach ( $items as $i => $item ) :
				if ( empty( $item['question'] ) ) {
					continue;
				}
				$accent = $accent_cycle[ $i % 3 ];
				?>
				<div class="faq-item <?php echo esc_attr( $card_bg ); ?> rounded-xl border <?php echo esc_attr( $card_border ); ?> border-l-4 <?php echo esc_attr( $accent ); ?> shadow-sm overflow-hidden animate-on-scroll" style="animation-delay: <?php echo esc_attr( $i * 100 ); ?>ms;">
					<button type="button" class="faq-toggle w-full flex items-center justify-between px-6 py-5 text-left cursor-pointer group" aria-expanded="false">
						<span class="font-bold <?php echo esc_attr( $q_text ); ?> text-base md:text-lg pr-4 group-hover:text-pink transition-colors"><?php echo esc_html( $item['question'] ); ?></span>
						<span class="<?php echo esc_attr( $icon_color ); ?> flex-shrink-0 transition-transform duration-300 faq-icon">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
						</span>
					</button>
					<?php if ( ! empty( $item['answer'] ) ) : ?>
						<div class="faq-answer overflow-hidden max-h-0 transition-all duration-300 ease-in-out">
							<div class="px-6 pb-5 <?php echo esc_attr( $a_text ); ?> text-base leading-relaxed">
								<?php echo wp_kses_post( $item['answer'] ); ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('.faq-toggle').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = btn.closest('.faq-item');
			var answer = item.querySelector('.faq-answer');
			var icon = item.querySelector('.faq-icon');
			var isOpen = btn.getAttribute('aria-expanded') === 'true';

			if (isOpen) {
				answer.style.maxHeight = '0';
				btn.setAttribute('aria-expanded', 'false');
				icon.style.transform = 'rotate(0deg)';
			} else {
				answer.style.maxHeight = answer.scrollHeight + 'px';
				btn.setAttribute('aria-expanded', 'true');
				icon.style.transform = 'rotate(45deg)';
			}
		});
	});
});
</script>
