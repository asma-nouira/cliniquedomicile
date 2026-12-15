/**
 * Éléments Visual Composer de l'accueil. Fichier écrit à la main : aucune compilation.
 *
 * Les champs viennent de inc/accueil/champs.php, par window.vscAccueil.
 * L'emplacement (public/dist/element.bundle.js) est imposé par Visual Composer.
 */
( window.vcvWebpackJsonp4x = window.vcvWebpackJsonp4x || [] ).push( [ [ 'element' ], {
	'./vscAccueil/index.js': function( module, exports, charger ) {
		var cake = charger( './node_modules/vc-cake/index.js' ),
			React = charger( './node_modules/react/index.js' ),
			config = window.vscAccueil,
			attente = [],
			AIDE_IMAGE = 'Cliquez sur l’image pour la remplacer. Le X remet l’image de départ. Le texte alternatif se modifie dans la médiathèque.',
			AIDE_LOGO = 'Le texte alternatif se modifie dans la médiathèque.',
			AIDE_LIEN = 'Laissez vide pour le lien automatique vers la page du site.';

		if ( ! config || ! cake.getService ) {
			return;
		}

		/**
		 * Définition d'un champ au format de Visual Composer.
		 */
		function reglage( champ ) {
			var types = { texte: 'string', paragraphe: 'textarea', image: 'attachimage', lien: 'url', bascule: 'toggle', liste: 'paramsGroup' },
				resultat = {
					type: types[ champ.type ],
					access: 'public',
					value: valeurInitiale( champ, champ.defaut ),
					options: { label: champ.libelle }
				};

			if ( 'image' === champ.type ) {
				resultat.options.multiple = false;
				resultat.options.description = champ.maquette ? AIDE_IMAGE : AIDE_LOGO;
			}
			if ( 'lien' === champ.type ) {
				resultat.options.description = AIDE_LIEN;
			}
			if ( 'liste' === champ.type ) {
				resultat.options.title = champ.nouveau;
				resultat.options.settings = reglages( champ.champs );
				resultat.options.settings.editFormTab1 = {
					type: 'group',
					access: 'protected',
					value: Object.keys( champ.champs ),
					options: { label: 'Contenu' }
				};
				resultat.options.settings.metaEditFormTabs = {
					type: 'group',
					access: 'protected',
					value: [ 'editFormTab1' ]
				};
			}
			return resultat;
		}

		function reglages( champs ) {
			var resultat = {};

			Object.keys( champs ).forEach( function( cle ) {
				resultat[ cle ] = reglage( champs[ cle ] );
			} );
			return resultat;
		}

		function valeurInitiale( champ, defaut ) {
			if ( 'image' === champ.type && champ.maquette && ! defaut ) {
				return config.images + champ.maquette + '.webp';
			}
			if ( 'lien' === champ.type ) {
				// « cle » : page visée par le lien automatique.
				return { url: '', title: '', targetBlank: false, relNofollow: false, cle: defaut };
			}
			if ( 'liste' === champ.type ) {
				return {
					value: defaut.map( function( ligne ) {
						var copie = {};

						Object.keys( champ.champs ).forEach( function( cle ) {
							var sous = champ.champs[ cle ];
							copie[ cle ] = valeurInitiale( sous, undefined === ligne[ cle ] ? sous.defaut : ligne[ cle ] );
						} );
						return copie;
					} )
				};
			}
			return defaut;
		}

		/**
		 * Remplace l'adresse du site par {accueil} : le contenu suit un changement de domaine.
		 */
		function relatif( url ) {
			return 0 === url.indexOf( config.accueil ) ? '{accueil}' + url.slice( config.accueil.length ) : url;
		}

		/**
		 * Image de la maquette : envoyée vide, pour que le gabarit affiche ses versions légères.
		 */
		function imageMaquette( champ, url ) {
			return !! champ.maquette && url.slice( - ( '/images/accueil/' + champ.maquette + '.webp' ).length ) === '/images/accueil/' + champ.maquette + '.webp';
		}

		/**
		 * Valeurs envoyées au gabarit PHP.
		 */
		function donnees( champs, valeurs ) {
			var resultat = {};

			Object.keys( champs ).forEach( function( cle ) {
				var champ = champs[ cle ],
					valeur = valeurs[ cle ],
					image,
					url;

				if ( undefined === valeur || null === valeur ) {
					return;
				}
				if ( 'liste' === champ.type ) {
					resultat[ cle ] = ( valeur.value || [] ).map( function( ligne ) {
						return donnees( champ.champs, ligne );
					} );
				} else if ( 'lien' === champ.type ) {
					resultat[ cle ] = {
						url: relatif( valeur.url || '' ),
						cle: valeur.cle || '',
						cible: !! valeur.targetBlank,
						nofollow: !! valeur.relNofollow
					};
				} else if ( 'image' === champ.type ) {
					image = valeur.urls ? valeur.urls[ 0 ] : Array.isArray( valeur ) ? valeur[ 0 ] : valeur;
					url = image ? String( image.full || ( 'string' === typeof image ? image : '' ) ) : '';
					resultat[ cle ] = image && image.id ? String( image.id ) : imageMaquette( champ, url ) ? '' : relatif( url );
				} else {
					resultat[ cle ] = valeur;
				}
			} );
			return resultat;
		}

		/**
		 * Base64 compatible avec un attribut de shortcode (accents compris).
		 */
		function encoder( objet ) {
			return window.btoa( unescape( encodeURIComponent( JSON.stringify( objet ) ) ) ).replace( /\+/g, '-' ).replace( /\//g, '_' ).replace( /=+$/, '' );
		}

		/**
		 * Demande au serveur l'aperçu d'un shortcode. Les demandes faites en même temps
		 * (ouverture de la page) partent dans une seule requête.
		 */
		function rendre( shortcode, retour ) {
			attente.push( { shortcode: shortcode, retour: retour } );
			if ( attente.length > 1 ) {
				return;
			}
			setTimeout( function() {
				var lot = attente,
					donneesPage = cake.getService( 'dataManager' );

				attente = [];
				cake.getService( 'dataProcessor' ).appServerRequest( {
					'vcv-action': 'elements:ajaxShortcodes:get:html:all:adminNonce',
					'vcv-shortcode-list': lot.map( function( demande ) {
						return demande.shortcode;
					} ),
					'vcv-source-id': donneesPage.get( 'sourceID' ),
					'vcv-nonce': donneesPage.get( 'nonce' )
				} ).then( function( reponse ) {
					var rendus = 'string' === typeof reponse ? JSON.parse( reponse ) : reponse;

					lot.forEach( function( demande, i ) {
						demande.retour( rendus[ i ].shortcodeRenderContent.shortcodeContent );
					} );
				} ).catch( function( erreur ) {
					window.console.warn( 'Aperçu de la section indisponible.', erreur );
				} );
			}, 0 );
		}

		/**
		 * Carrousels et apparitions de js/home.js, dans la page affichée par l'éditeur.
		 */
		function animer( zone ) {
			var page = zone.ownerDocument.defaultView;

			if ( page && page.vscAccueilPret ) {
				page.vscAccueilPret();
			}
		}

		/**
		 * Composant d'une section : l'aperçu est rendu par le gabarit PHP.
		 */
		function composant( nom, champs ) {
			var Base = cake.getService( 'api' ).elementComponent;

			return class extends Base {
				constructor( props ) {
					super( props );
					this.zone = React.createRef();
				}

				shortcode( props ) {
					return '[vsc_accueil section="' + nom + '" donnees="' + encoder( donnees( champs, props.atts ) ) + '"]';
				}

				afficher() {
					var demande = this.shortcode( this.props );

					this.demande = demande;
					rendre( demande, function( html ) {
						// Une réponse périmée ne remplace jamais une saisie plus récente.
						if ( this.zone.current && demande === this.demande ) {
							this.zone.current.innerHTML = html;
							animer( this.zone.current );
						}
					}.bind( this ) );
				}

				componentDidMount() {
					this.afficher();
				}

				componentDidUpdate( avant ) {
					if ( this.shortcode( avant ) !== this.shortcode( this.props ) ) {
						clearTimeout( this.minuterie );
						this.minuterie = setTimeout( this.afficher.bind( this ), 500 );
					}
				}

				componentWillUnmount() {
					clearTimeout( this.minuterie );
				}

				render() {
					return React.createElement(
						'div',
						Object.assign( { className: 'vsc-section', id: 'el-' + this.props.id }, this.props.editor ),
						React.createElement( 'div', {
							className: 'vcvhelper',
							ref: this.zone,
							'data-vcvs-html': this.shortcode( this.props )
						} )
					);
				}
			};
		}

		Object.keys( config.sections ).forEach( function( nom ) {
			var section = config.sections[ nom ],
				definition = reglages( section.champs );

			Object.assign( definition, {
				tag: { type: 'string', access: 'protected', value: section.tag },
				// Les noms contentTab et contentSection sont imposés par Visual Composer.
				relatedTo: { type: 'group', access: 'protected', value: [ 'General', 'RootElements' ] },
				metaEditFormTabs: { type: 'group', access: 'protected', value: [ 'contentTab' ] },
				contentTab: { type: 'group', access: 'protected', value: [ 'contentSection' ], options: { label: 'Contenu', isSections: true } },
				contentSection: { type: 'group', access: 'protected', value: Object.keys( section.champs ), options: { label: 'Contenu' } }
			} );

			cake.getService( 'cook' ).add( definition, function( element ) {
				element.add( composant( nom, section.champs ) );
			}, { css: false, editorCss: false }, '' );
		} );
	}
}, [ [ './vscAccueil/index.js' ] ] ] );
