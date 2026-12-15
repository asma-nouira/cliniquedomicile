/**
 * Accueil : entrées au défilement, ancres fluides et carrousel de recrutement.
 */
( function() {
	var calme = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches,
		elements = document.querySelectorAll( '[data-anim]' ),
		observateur;

	function reveler( el ) {
		el.classList.add( 'est-visible' );
	}

	if ( calme || ! ( 'IntersectionObserver' in window ) ) {
		elements.forEach( reveler );
	} else {
		observateur = new IntersectionObserver( function( entrees ) {
			entrees.forEach( function( entree ) {
				if ( entree.isIntersecting ) {
					reveler( entree.target );
					observateur.unobserve( entree.target );
				}
			} );
		}, { rootMargin: '0px 0px -10% 0px', threshold: 0.01 } );

		elements.forEach( function( el ) {
			observateur.observe( el );
		} );
	}

	document.addEventListener( 'click', function( e ) {
		var lien = e.target.closest( 'a[href*="#"]' ),
			cible;

		if ( ! lien || lien.pathname !== window.location.pathname || lien.host !== window.location.host || lien.hash.length < 2 ) {
			return;
		}
		cible = document.getElementById( lien.hash.slice( 1 ) );
		if ( cible ) {
			e.preventDefault();
			cible.scrollIntoView( { behavior: calme ? 'auto' : 'smooth' } );
			history.pushState( null, '', lien.hash );
		}
	} );

	document.querySelectorAll( '[data-carrousel]' ).forEach( function( carrousel ) {
		var piste = carrousel.querySelector( '.recrutement__piste' ),
			points = carrousel.querySelectorAll( '.recrutement__points button:not(:disabled)' ),
			diapos = piste.children,
			index = 0,
			depart = null;

		function aller( i ) {
			index = Math.max( 0, Math.min( i, diapos.length - 1 ) );
			piste.style.transform = 'translateX(' + ( -100 * index ) + '%)';
			Array.prototype.forEach.call( diapos, function( diapo, n ) {
				diapo.inert = n !== index;
			} );
			points.forEach( function( point, n ) {
				if ( n === index ) {
					point.setAttribute( 'aria-current', 'true' );
				} else {
					point.removeAttribute( 'aria-current' );
				}
			} );
		}

		if ( diapos.length < 2 ) {
			return;
		}

		points.forEach( function( point, n ) {
			point.addEventListener( 'click', function() {
				aller( n );
			} );
		} );

		piste.addEventListener( 'touchstart', function( e ) {
			depart = e.touches[ 0 ].clientX;
		}, { passive: true } );

		piste.addEventListener( 'touchend', function( e ) {
			var ecart = e.changedTouches[ 0 ].clientX - depart;

			if ( Math.abs( ecart ) > 40 ) {
				aller( index + ( ecart < 0 ? 1 : -1 ) );
			}
		} );

		aller( 0 );
	} );
}() );
