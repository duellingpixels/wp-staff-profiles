/* WP Staff Profiles — Fade-in on scroll using IntersectionObserver */
( function() {
	'use strict';

	var selector = '.wsp-fade-in';

	function init() {
		var elements = document.querySelectorAll( selector );
		if ( ! elements.length ) {
			return;
		}

		// If IntersectionObserver not supported, show all immediately
		if ( ! ( 'IntersectionObserver' in window ) ) {
			elements.forEach( function( el ) {
				el.classList.add( 'wsp-visible' );
			} );
			return;
		}

		var observer = new IntersectionObserver(
			function( entries ) {
				entries.forEach( function( entry ) {
					if ( entry.isIntersecting ) {
						// Stagger gallery cards
						var delay = 0;
						var card = entry.target;

						if ( card.hasAttribute( 'data-wsp-delay' ) ) {
							delay = parseInt( card.getAttribute( 'data-wsp-delay' ), 10 ) || 0;
						}

						setTimeout( function() {
							card.classList.add( 'wsp-visible' );
						}, delay );

						observer.unobserve( card );
					}
				} );
			},
			{
				threshold: 0.1,
				rootMargin: '0px 0px -40px 0px',
			}
		);

		elements.forEach( function( el ) {
			observer.observe( el );
		} );
	}

	// Run on DOMContentLoaded or immediately if already loaded
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
