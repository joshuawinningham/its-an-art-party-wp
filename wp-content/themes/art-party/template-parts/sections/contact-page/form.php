<?php
/**
 * Contact Page — Contact form + info section
 *
 * Reuses the same layout pattern as the home page contact section.
 *
 * @package Art_Party
 */

$form_title    = function_exists( 'get_field' ) ? get_field( 'contact_page_form_title' ) : '';
$form_title    = $form_title ?: 'Plan Your Paint Party Today';
$form_subtitle = function_exists( 'get_field' ) ? get_field( 'contact_page_form_subtitle' ) : '';
$form_subtitle = $form_subtitle ?: 'Please include date, time, approx # of painters, age, and location so that we can start creating your custom party!';

// Reuse home page contact info if available, otherwise use defaults.
$front_id      = (int) get_option( 'page_on_front' );
$contact_address = function_exists( 'get_field' ) ? get_field( 'contact_address', $front_id ) : '';
$contact_address = $contact_address ?: "7845 Colony Rd Ste C4-227\nCharlotte, NC 28226";
$contact_email   = function_exists( 'get_field' ) ? get_field( 'contact_email', $front_id ) : '';
$contact_email   = $contact_email ?: 'robin@itsanartparty.com';
$contact_phone   = function_exists( 'get_field' ) ? get_field( 'contact_phone', $front_id ) : '';
$contact_phone   = $contact_phone ?: '980-253-4829';

$hear_title = function_exists( 'get_field' ) ? get_field( 'contact_page_hear_title' ) : '';
$hear_title = $hear_title ?: 'I\'d Love to Hear From You';
$hear_text  = function_exists( 'get_field' ) ? get_field( 'contact_page_hear_text' ) : '';
$hear_text  = $hear_text ?: '<p>Whether you\'re interested in booking a birthday party, scheduling art lessons, or just have questions about our services, I\'m here to help! Fill out the form or contact me directly using the information below.</p>';
?>

<section class="bg-cream py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-pink/5 w-[300px] h-[300px] top-10 -right-10"></div>
	<div class="blob blob-animate bg-teal/5 w-[250px] h-[250px] bottom-20 -left-10" style="animation-delay:-3s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<!-- Hear From You section -->
		<?php if ( $hear_title || $hear_text ) : ?>
			<div class="text-center max-w-2xl mx-auto mb-16 animate-on-scroll">
				<h2 class="font-display text-teal text-4xl md:text-[52px] uppercase leading-tight">
					<?php echo esc_html( $hear_title ); ?>
				</h2>
				<?php if ( $hear_text ) : ?>
					<div class="text-body text-lg leading-relaxed mt-4">
						<?php echo wp_kses_post( $hear_text ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="grid grid-cols-1 lg:grid-cols-[380px_1fr] gap-10 md:gap-14">
			<!-- Left Side — Contact Info -->
			<div class="animate-on-scroll">
				<h3 class="font-display text-teal text-3xl uppercase leading-tight mb-2">
					<?php echo esc_html( $form_title ); ?>
				</h3>
				<p class="text-pink text-sm font-bold leading-relaxed"><?php echo esc_html( $form_subtitle ); ?></p>

				<div class="mt-6 space-y-4">
					<div class="flex items-start gap-3 group">
						<div class="w-10 h-10 bg-pink/10 rounded-full flex items-center justify-center shrink-0 group-hover:bg-pink/20 transition-colors">
							<span class="text-pink text-lg">&#128205;</span>
						</div>
						<div>
							<p class="text-body text-sm font-bold">Address</p>
							<p class="text-muted text-sm"><?php echo nl2br( esc_html( $contact_address ) ); ?></p>
						</div>
					</div>
					<div class="flex items-start gap-3 group">
						<div class="w-10 h-10 bg-teal/10 rounded-full flex items-center justify-center shrink-0 group-hover:bg-teal/20 transition-colors">
							<span class="text-teal text-lg">&#9993;</span>
						</div>
						<div>
							<p class="text-body text-sm font-bold">Email</p>
							<a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="text-muted text-sm hover:text-pink transition-colors"><?php echo esc_html( $contact_email ); ?></a>
						</div>
					</div>
					<div class="flex items-start gap-3 group">
						<div class="w-10 h-10 bg-gold/10 rounded-full flex items-center justify-center shrink-0 group-hover:bg-gold/20 transition-colors">
							<span class="text-gold text-lg">&#128222;</span>
						</div>
						<div>
							<p class="text-body text-sm font-bold">Phone</p>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $contact_phone ) ); ?>" class="text-muted text-sm hover:text-pink transition-colors"><?php echo esc_html( $contact_phone ); ?></a>
						</div>
					</div>
				</div>
			</div>

			<!-- Right Side: Form -->
			<div class="animate-on-scroll delay-200">
				<div class="bg-white rounded-3xl p-8 md:p-10 shadow-xl border-t-4 border-pink relative overflow-hidden">
					<div class="blob bg-teal/3 w-[200px] h-[200px] -bottom-10 -right-10"></div>
					<form id="contact-form" class="space-y-5 relative z-10" novalidate>
						<!-- Honeypot -->
						<div class="hidden" aria-hidden="true">
							<label for="website-cp">Website</label>
							<input type="text" id="website-cp" name="website" tabindex="-1" autocomplete="off">
						</div>

						<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
							<div>
								<input type="text" name="name" placeholder="Name" required class="w-full h-[50px] bg-bg-gray border-2 border-transparent rounded-xl px-4 text-sm font-bold shadow-sm focus:outline-none focus:border-teal focus:bg-white placeholder-light-gray transition-all duration-300">
							</div>
							<div>
								<input type="email" name="email" placeholder="Email" required class="w-full h-[50px] bg-bg-gray border-2 border-transparent rounded-xl px-4 text-sm font-bold shadow-sm focus:outline-none focus:border-teal focus:bg-white placeholder-light-gray transition-all duration-300">
							</div>
						</div>
						<div>
							<input type="tel" name="phone" placeholder="Phone" class="w-full h-[50px] bg-bg-gray border-2 border-transparent rounded-xl px-4 text-sm font-bold shadow-sm focus:outline-none focus:border-teal focus:bg-white placeholder-light-gray transition-all duration-300">
						</div>
						<div>
							<textarea name="message" rows="5" placeholder="Tell us about your party! Include date, time, # of painters, ages, and location..." required class="w-full bg-bg-gray border-2 border-transparent rounded-xl px-4 py-3 text-sm shadow-sm focus:outline-none focus:border-teal focus:bg-white resize-none placeholder-light-gray transition-all duration-300" style="min-height:150px;"></textarea>
						</div>

						<!-- Error Message -->
						<div id="contact-form-error" class="hidden p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm font-bold"></div>

						<button type="submit" class="btn-chunky bg-pink text-white w-full hover:bg-pink-dark text-center block">Send Message</button>

						<?php wp_nonce_field( 'art_party_contact_form', 'contact_nonce' ); ?>
					</form>
				</div>

				<!-- Success Message -->
				<div id="contact-form-success" class="hidden">
					<div class="bg-white rounded-3xl p-8 md:p-10 shadow-xl border-t-4 border-teal text-center">
						<div class="w-16 h-16 bg-teal/10 rounded-full flex items-center justify-center mx-auto mb-6">
							<span class="text-teal text-3xl">&#10003;</span>
						</div>
						<h3 class="font-display text-teal text-3xl uppercase mb-4"><?php esc_html_e( 'Thank You!', 'art-party' ); ?></h3>
						<p class="text-muted text-lg leading-relaxed max-w-md mx-auto"><?php esc_html_e( "We've received your message and will be in touch soon!", 'art-party' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
