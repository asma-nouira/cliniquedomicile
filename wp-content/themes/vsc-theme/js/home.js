/**
 * Accueil : entrées au défilement, ancres fluides et carrousel de recrutement.
 */
( function() {
	var calme = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches,
		// Dans Visual Composer, le contenu s'affiche sans attendre le défilement.
		editeur = /[?&]vcv-editable=/.test( window.location.search ),
		observateur;

	// Visual Composer rappelle cette fonction après chaque section modifiée.
	window.vscAccueilPret = demarrer;

	function reveler( el ) {
		el.classList.add( 'est-visible' );
	}

	if ( ! calme && ! editeur && 'IntersectionObserver' in window ) {
		observateur = new IntersectionObserver( function( entrees ) {
			entrees.forEach( function( entree ) {
				if ( entree.isIntersecting ) {
					reveler( entree.target );
					observateur.unobserve( entree.target );
				}
			} );
		}, { rootMargin: '0px 0px -10% 0px', threshold: 0.01 } );
	}

	/**
	 * Éléments pas encore préparés : dans l'éditeur, les sections arrivent une à une.
	 *
	 * @param {string} selecteur Sélecteur CSS.
	 * @return {Element[]} Éléments à préparer.
	 */
	function nouveaux( selecteur ) {
		return Array.prototype.filter.call( document.querySelectorAll( selecteur ), function( el ) {
			var pret = el.vscPret;

			el.vscPret = true;
			return ! pret;
		} );
	}

	function demarrer() {
		nouveaux( '[data-anim]' ).forEach( function( el ) {
			if ( observateur ) {
				observateur.observe( el );
			} else {
				reveler( el );
			}
		} );
		nouveaux( '[data-carrousel]' ).forEach( carrouselRecrutement );
		nouveaux( '.services__liste' ).forEach( carrouselServices );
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

	function carrouselRecrutement( carrousel ) {
		var piste = carrousel.querySelector( '.recrutement__piste' ),
			points = carrousel.querySelectorAll( '.recrutement__points button' ),
			diapos = piste.children,
			index = 0,
			depart = null;

		function aller( i ) {
			index = Math.max( 0, Math.min( i, diapos.length - 1 ) );
			piste.style.transform = 'translateX(' + ( -100 * index ) + '%)';
			Array.prototype.forEach.call( diapos, function( diapo, n ) {
				diapo.inert = n !== index;
			} );
			marquerPoint( points, index );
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

		glisserSouris( piste, {
			fin: function( ecart ) {
				if ( Math.abs( ecart ) > 40 ) {
					aller( index + ( ecart < 0 ? 1 : -1 ) );
				}
			}
		} );

		aller( 0 );
	}

	// Cartes de services : le doigt utilise le défilement natif, la souris passe par ici.
	function carrouselServices( liste ) {
		var points = liste.parentNode.querySelectorAll( '.services__points button' ),
			origine = 0,
			minuterie;

		if ( liste.children.length < 2 ) {
			points.forEach( function( point ) {
				point.hidden = true;
			} );
			return;
		}

		function pasCarte() {
			return liste.children[ 1 ].offsetLeft - liste.children[ 0 ].offsetLeft;
		}

		function finCourse() {
			return liste.scrollWidth - liste.clientWidth;
		}

		// Une carte déjà visible en fin de course n'a pas besoin de son propre point.
		function majPoints() {
			var dernier = Math.ceil( ( finCourse() - 1 ) / pasCarte() ),
				enFin = liste.scrollLeft >= finCourse() - 2;

			points.forEach( function( point, n ) {
				point.hidden = n > dernier;
			} );
			marquerPoint( points, enFin ? dernier : Math.round( liste.scrollLeft / pasCarte() ) );
		}

		function allerCarte( n ) {
			clearTimeout( minuterie );
			liste.classList.add( 'est-saisie' );
			liste.scrollTo( { left: n * pasCarte(), behavior: calme ? 'auto' : 'smooth' } );
			// L'aimantation CSS revient une fois la carte en place, sinon elle coupe le mouvement.
			minuterie = setTimeout( function() {
				liste.classList.remove( 'est-saisie' );
			}, 600 );
		}

		points.forEach( function( point, n ) {
			point.addEventListener( 'click', function() {
				allerCarte( n );
			} );
		} );
		liste.addEventListener( 'scroll', majPoints, { passive: true } );
		window.addEventListener( 'resize', majPoints );
		majPoints();

		glisserSouris( liste, {
			permis: function() {
				return liste.scrollWidth > liste.clientWidth + 1;
			},
			debut: function() {
				clearTimeout( minuterie );
				origine = liste.scrollLeft;
				liste.classList.add( 'est-saisie' );
			},
			bouge: function( ecart ) {
				liste.scrollLeft = origine - ecart;
			},
			fin: function( ecart ) {
				var pas = pasCarte(),
					cible = Math.round( origine / pas );

				if ( Math.abs( ecart ) > 40 ) {
					cible = ecart < 0 ? Math.max( cible + 1, Math.round( liste.scrollLeft / pas ) ) : Math.min( cible - 1, Math.round( liste.scrollLeft / pas ) );
				}
				allerCarte( cible );
			}
		} );
	}

	/**
	 * Indique le point actif d'un carrousel.
	 *
	 * @param {NodeList} points Boutons de navigation.
	 * @param {number}   actif  Position active.
	 */
	function marquerPoint( points, actif ) {
		points.forEach( function( point, n ) {
			if ( n === actif ) {
				point.setAttribute( 'aria-current', 'true' );
			} else {
				point.removeAttribute( 'aria-current' );
			}
		} );
	}

	/**
	 * Glisser à la souris, sans sélectionner le texte ni déclencher les liens.
	 *
	 * @param {Element} zone    Élément à faire glisser.
	 * @param {Object}  actions permis(), debut(), bouge( ecart ), fin( ecart ).
	 */
	function glisserSouris( zone, actions ) {
		var depart = null,
			ecart = 0,
			actif = false;

		zone.addEventListener( 'dragstart', function( e ) {
			e.preventDefault();
		} );

		zone.addEventListener( 'mousedown', function( e ) {
			if ( 0 !== e.button || ( actions.permis && ! actions.permis() ) ) {
				return;
			}
			e.preventDefault();
			depart = e.clientX;
			ecart = 0;
			actif = false;
		} );

		window.addEventListener( 'mousemove', function( e ) {
			if ( null === depart ) {
				return;
			}
			ecart = e.clientX - depart;
			if ( ! actif && Math.abs( ecart ) > 5 ) {
				actif = true;
				if ( actions.debut ) {
					actions.debut();
				}
			}
			if ( actif && actions.bouge ) {
				actions.bouge( ecart );
			}
		} );

		window.addEventListener( 'mouseup', function() {
			if ( null === depart ) {
				return;
			}
			depart = null;
			if ( actif ) {
				actions.fin( ecart );
				// Le clic éventuel suit le relâchement : on remet à zéro juste après.
				setTimeout( function() {
					actif = false;
				}, 0 );
			}
		} );

		zone.addEventListener( 'click', function( e ) {
			if ( actif ) {
				e.preventDefault();
				e.stopPropagation();
			}
		}, true );
	}

	demarrer();
}() );
