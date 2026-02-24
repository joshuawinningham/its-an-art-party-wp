<?php
/**
 * Block: Team / Staff
 *
 * Photo + name + role + bio cards.
 *
 * @package Art_Party
 */

$heading = get_sub_field( 'heading' );
$subtext = get_sub_field( 'subtext' );
$members = get_sub_field( 'members' );
$bg_color = get_sub_field( 'background_color' ) ?: 'cream';

if ( empty( $members ) ) {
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
$name_color    = $is_dark ? 'text-white' : 'text-dark';
$role_color    = $is_dark ? 'text-gold' : 'text-pink';
$bio_color     = $is_dark ? 'text-white/70' : 'text-muted';

$border_cycle = array( 'border-pink', 'border-teal', 'border-gold' );

// Grid columns: 2 for 1-2 members, 3 for 3+.
$grid_cols = count( $members ) <= 2 ? 'md:grid-cols-2' : 'md:grid-cols-3';
?>

<section class="<?php echo esc_attr( $bg_class ); ?> py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-teal/5 w-[300px] h-[300px] -top-10 -right-20"></div>
	<div class="blob blob-animate bg-pink/5 w-[250px] h-[250px] bottom-10 -left-10" style="animation-delay:-3s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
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

		<div class="grid grid-cols-1 <?php echo esc_attr( $grid_cols ); ?> gap-8 md:gap-10 justify-items-center">
			<?php foreach ( $members as $i => $member ) :
				$photo_url = ! empty( $member['photo'] ) ? $member['photo']['url'] : '';
				$photo_alt = ! empty( $member['photo'] ) ? $member['photo']['alt'] : '';
				$border    = $border_cycle[ $i % 3 ];
				?>
				<div class="<?php echo esc_attr( $card_bg ); ?> rounded-2xl shadow-lg overflow-hidden text-center max-w-sm w-full animate-on-scroll group" style="animation-delay: <?php echo esc_attr( $i * 150 ); ?>ms;">
					<?php if ( $photo_url ) : ?>
						<div class="h-64 overflow-hidden">
							<img src="<?php echo esc_url( $photo_url ); ?>" alt="<?php echo esc_attr( $photo_alt ?: ( $member['name'] ?? '' ) ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
						</div>
					<?php endif; ?>
					<div class="p-6 border-t-4 <?php echo esc_attr( $border ); ?>">
						<?php if ( ! empty( $member['name'] ) ) : ?>
							<h3 class="font-display <?php echo esc_attr( $name_color ); ?> text-2xl uppercase tracking-wide"><?php echo esc_html( $member['name'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $member['role'] ) ) : ?>
							<p class="<?php echo esc_attr( $role_color ); ?> font-bold text-sm uppercase tracking-wider mt-1"><?php echo esc_html( $member['role'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $member['bio'] ) ) : ?>
							<p class="<?php echo esc_attr( $bio_color ); ?> text-sm leading-relaxed mt-3"><?php echo esc_html( $member['bio'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
