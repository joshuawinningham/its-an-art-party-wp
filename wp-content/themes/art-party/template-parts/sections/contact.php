<?php
/**
 * Contact Section
 *
 * @package Art_Party
 */

$contact_heading  = function_exists( 'get_field' ) ? get_field( 'contact_heading' ) : '';
$contact_heading  = $contact_heading ?: 'Plan Your Paint Party Today';
$contact_subtitle = function_exists( 'get_field' ) ? get_field( 'contact_subtitle' ) : '';
$contact_subtitle = $contact_subtitle ?: 'Please include date, time, approx # of painters, age, and location so that we can start creating your custom party!';
$contact_address  = function_exists( 'get_field' ) ? get_field( 'contact_address' ) : '';
$contact_address  = $contact_address ?: "7845 Colony Rd Ste C4-227\nCharlotte, NC 28226";
$contact_email    = function_exists( 'get_field' ) ? get_field( 'contact_email' ) : '';
$contact_email    = $contact_email ?: 'robin@itsanartparty.com';
$contact_phone    = function_exists( 'get_field' ) ? get_field( 'contact_phone' ) : '';
$contact_phone    = $contact_phone ?: '980-253-4829';
?>

<!-- Contact Form -->
<section id="contact" class="bg-cream py-16 md:py-24 relative overflow-hidden">
	<div class="blob blob-animate bg-pink/5 w-[300px] h-[300px] top-10 -right-10"></div>
	<div class="blob blob-animate bg-teal/5 w-[250px] h-[250px] bottom-20 -left-10" style="animation-delay:-3s;"></div>

	<div class="max-w-6xl mx-auto px-4 relative z-10">
		<div class="grid grid-cols-1 lg:grid-cols-[380px_1fr] gap-10 md:gap-14">
			<!-- Left Side -->
			<div class="animate-on-scroll">
				<h2 class="font-display text-teal text-4xl md:text-[52px] uppercase leading-[1.15] tracking-wide">
					Plan Your<br>
					<span class="relative inline-block">
						Paint Party
						<span class="absolute -bottom-1 left-0 w-full h-3 bg-gold/30 -skew-x-3 rounded"></span>
					</span><br>
					Today
				</h2>
				<p class="text-pink text-sm font-bold mt-4 leading-relaxed"><?php echo esc_html( $contact_subtitle ); ?></p>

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
							<label for="website-hp">Website</label>
							<input type="text" id="website-hp" name="website" tabindex="-1" autocomplete="off">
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
