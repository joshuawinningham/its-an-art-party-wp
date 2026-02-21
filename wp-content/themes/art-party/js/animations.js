/**
 * Art Party Animations
 *
 * Scroll animations (Intersection Observer),
 * rotating word carousel, and smooth anchor scrolling.
 */
( function() {
	// Rotating Words Carousel.
	const rotatingWord = document.getElementById( 'rotating-word' );
	if ( rotatingWord ) {
		const words = [ 'AMAZING', 'FUN', 'MEMORABLE' ];
		let wordIndex = 0;

		setInterval( function() {
			rotatingWord.classList.add( 'fade-out' );
			setTimeout( function() {
				wordIndex = ( wordIndex + 1 ) % words.length;
				rotatingWord.textContent = words[ wordIndex ];
				rotatingWord.classList.remove( 'fade-out' );
			}, 400 );
		}, 2500 );
	}

	// Scroll Animations (Intersection Observer).
	const scrollElements = document.querySelectorAll( '.animate-on-scroll' );
	if ( scrollElements.length ) {
		const scrollObserver = new IntersectionObserver(
			function( entries ) {
				entries.forEach( function( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						scrollObserver.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.12 }
		);
		scrollElements.forEach( function( el ) {
			scrollObserver.observe( el );
		} );
	}

	// Smooth scrolling for anchor links.
	document.querySelectorAll( 'a[href^="#"]' ).forEach( function( anchor ) {
		anchor.addEventListener( 'click', function( e ) {
			const targetId = this.getAttribute( 'href' );
			if ( targetId === '#' ) {
				return;
			}
			const targetElement = document.querySelector( targetId );
			if ( targetElement ) {
				e.preventDefault();
				const nav = document.querySelector( 'nav' );
				const navHeight = nav ? nav.offsetHeight : 0;
				const targetPosition = targetElement.getBoundingClientRect().top + window.scrollY - navHeight;
				window.scrollTo( { top: targetPosition, behavior: 'smooth' } );
			}
		} );
	} );
} )();
