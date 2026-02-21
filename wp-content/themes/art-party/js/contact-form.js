/**
 * Contact Form - AJAX submission handler
 *
 * @package Art_Party
 */

( function () {
	'use strict';

	const form = document.getElementById( 'contact-form' );
	if ( ! form ) {
		return;
	}

	const submitBtn = form.querySelector( 'button[type="submit"]' );
	const errorDiv = document.getElementById( 'contact-form-error' );
	const successDiv = document.getElementById( 'contact-form-success' );
	const formCard = form.closest( '.bg-white' );
	const originalBtnText = submitBtn.textContent;

	form.addEventListener( 'submit', async function ( e ) {
		e.preventDefault();

		// Hide previous error.
		errorDiv.classList.add( 'hidden' );
		errorDiv.textContent = '';

		// Loading state.
		submitBtn.disabled = true;
		submitBtn.textContent = 'Sending...';
		submitBtn.classList.add( 'opacity-75', 'cursor-not-allowed' );

		// Gather form data.
		const formData = new FormData( form );
		const data = {};
		formData.forEach( ( value, key ) => {
			data[ key ] = value;
		} );

		try {
			const response = await fetch( artPartyContactForm.restUrl, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': artPartyContactForm.restNonce,
				},
				body: JSON.stringify( data ),
			} );

			const result = await response.json();

			if ( result.success ) {
				// Hide form, show success.
				formCard.classList.add( 'hidden' );
				successDiv.classList.remove( 'hidden' );
				successDiv.scrollIntoView( { behavior: 'smooth', block: 'center' } );
			} else {
				errorDiv.textContent = result.message || 'An error occurred. Please try again.';
				errorDiv.classList.remove( 'hidden' );
				errorDiv.scrollIntoView( { behavior: 'smooth', block: 'center' } );
			}
		} catch ( err ) {
			errorDiv.textContent = 'A network error occurred. Please check your connection and try again.';
			errorDiv.classList.remove( 'hidden' );
			errorDiv.scrollIntoView( { behavior: 'smooth', block: 'center' } );
		} finally {
			submitBtn.disabled = false;
			submitBtn.textContent = originalBtnText;
			submitBtn.classList.remove( 'opacity-75', 'cursor-not-allowed' );
		}
	} );
} )();
