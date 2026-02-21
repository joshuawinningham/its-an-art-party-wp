/**
 * Art Party Navigation
 *
 * Mobile menu toggle with max-height animation,
 * SVG path swap (hamburger/close), and resize handler.
 */
( function() {
	const mobileMenuBtn = document.getElementById( 'mobile-menu-btn' );
	const mobileMenu = document.getElementById( 'mobile-menu' );
	const menuIcon = document.getElementById( 'menu-icon' );

	if ( ! mobileMenuBtn || ! mobileMenu || ! menuIcon ) {
		return;
	}

	mobileMenuBtn.addEventListener( 'click', function() {
		const isOpen = mobileMenu.classList.contains( 'open' );
		if ( isOpen ) {
			mobileMenu.classList.remove( 'open' );
			menuIcon.setAttribute( 'd', 'M4 6h16M4 12h16M4 18h16' );
		} else {
			mobileMenu.classList.add( 'open' );
			menuIcon.setAttribute( 'd', 'M6 18L18 6M6 6l12 12' );
		}
	} );

	// Close mobile menu when a link is clicked.
	mobileMenu.querySelectorAll( 'a' ).forEach( function( link ) {
		link.addEventListener( 'click', function() {
			mobileMenu.classList.remove( 'open' );
			menuIcon.setAttribute( 'd', 'M4 6h16M4 12h16M4 18h16' );
		} );
	} );

	// Close mobile menu on resize to desktop.
	window.addEventListener( 'resize', function() {
		if ( window.innerWidth >= 768 ) {
			mobileMenu.classList.remove( 'open' );
			menuIcon.setAttribute( 'd', 'M4 6h16M4 12h16M4 18h16' );
		}
	} );
} )();
