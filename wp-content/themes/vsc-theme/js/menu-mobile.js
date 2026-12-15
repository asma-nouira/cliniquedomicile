/**
 * Menu plein écran : ouverture, fermeture (bouton, lien, Échap), focus piégé.
 */
( function() {
	var bouton = document.querySelector( '.menu-toggle' ),
		menu = document.getElementById( 'menu-mobile' ),
		fermer, desktop;

	if ( ! bouton || ! menu ) {
		return;
	}

	fermer = menu.querySelector( '.menu-mobile__fermer' );
	desktop = window.matchMedia( '(min-width: 1200px)' );

	function basculer( ouvrir ) {
		menu.classList.toggle( 'est-ouvert', ouvrir );
		menu.inert = ! ouvrir;
		bouton.setAttribute( 'aria-expanded', String( ouvrir ) );
		document.documentElement.classList.toggle( 'menu-ouvert', ouvrir );
		( ouvrir ? fermer : bouton ).focus( { preventScroll: true } );
	}

	bouton.addEventListener( 'click', function() {
		basculer( true );
	} );

	fermer.addEventListener( 'click', function() {
		basculer( false );
	} );

	menu.addEventListener( 'click', function( e ) {
		if ( e.target.closest( 'a' ) ) {
			basculer( false );
		}
	} );

	menu.addEventListener( 'keydown', function( e ) {
		var cibles, premier, dernier;

		if ( 'Escape' === e.key ) {
			basculer( false );
			return;
		}
		if ( 'Tab' !== e.key ) {
			return;
		}

		cibles = menu.querySelectorAll( 'a[href], button' );
		premier = cibles[ 0 ];
		dernier = cibles[ cibles.length - 1 ];

		if ( e.shiftKey && document.activeElement === premier ) {
			e.preventDefault();
			dernier.focus();
		} else if ( ! e.shiftKey && document.activeElement === dernier ) {
			e.preventDefault();
			premier.focus();
		}
	} );

	// Si l'écran s'élargit pendant que le menu est ouvert, on rend la page.
	desktop.addEventListener( 'change', function( e ) {
		if ( e.matches && menu.classList.contains( 'est-ouvert' ) ) {
			basculer( false );
		}
	} );
}() );
