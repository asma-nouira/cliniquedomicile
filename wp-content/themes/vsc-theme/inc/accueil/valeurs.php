<?php
/**
 * Valeurs des sections de l'accueil et helpers d'affichage.
 *
 * @package vsc-theme
 */

require_once get_template_directory() . '/inc/accueil/champs.php';
require_once get_template_directory() . '/inc/accueil/images.php';

/**
 * Sections de l'accueil, dans l'ordre de la maquette.
 *
 * @return string[]
 */
function vsc_accueil_sections() {
	return array( 'hero', 'clientele', 'services', 'bande', 'equipe', 'recrutement', 'partenaires', 'fonctionnement', 'territoire', 'contact' );
}

/**
 * Valeurs d'une section : saisie de l'éditeur, complétée par les textes par défaut.
 *
 * @param string $section Nom de la section.
 * @param array  $saisie  Valeurs venant de Visual Composer.
 * @return array
 */
function vsc_accueil_valeurs( $section, $saisie = array() ) {
	$champs = vsc_accueil_champs();

	return vsc_accueil_completer( $champs[ $section ], is_array( $saisie ) ? $saisie : array() );
}

/**
 * Nettoie et complète les valeurs d'un groupe de champs.
 *
 * @param array $champs Définition des champs.
 * @param array $saisie Valeurs reçues.
 * @return array
 */
function vsc_accueil_completer( $champs, $saisie ) {
	$valeurs = array();

	foreach ( $champs as $cle => $champ ) {
		$valeur = isset( $saisie[ $cle ] ) ? $saisie[ $cle ] : $champ['defaut'];

		switch ( $champ['type'] ) {
			case 'liste':
				$lignes = array();
				foreach ( is_array( $valeur ) ? $valeur : array() as $ligne ) {
					$lignes[] = vsc_accueil_completer( $champ['champs'], is_array( $ligne ) ? $ligne : array() );
				}
				$valeurs[ $cle ] = $lignes;
				break;
			case 'lien':
				$valeurs[ $cle ] = vsc_accueil_lien( $valeur, $champ['defaut'] );
				break;
			case 'bascule':
				$valeurs[ $cle ] = (bool) $valeur;
				break;
			default:
				$valeurs[ $cle ] = is_scalar( $valeur ) ? trim( (string) $valeur ) : '';
		}
	}

	return $valeurs;
}

/**
 * Lien prêt à afficher. Sans adresse saisie, il suit vsc_theme_lien().
 *
 * @param array|string $valeur Lien saisi, ou clé de vsc_theme_lien().
 * @param string       $defaut Clé de vsc_theme_lien().
 * @return array url, cible (nouvel onglet), nofollow.
 */
function vsc_accueil_lien( $valeur, $defaut ) {
	if ( is_string( $valeur ) ) {
		$defaut = $valeur ? $valeur : $defaut;
		$valeur = array();
	}
	if ( ! empty( $valeur['cle'] ) ) {
		$defaut = (string) $valeur['cle'];
	}
	$url = isset( $valeur['url'] ) && is_string( $valeur['url'] ) ? $valeur['url'] : '';

	return array(
		// « {accueil} » remplace l'adresse du site : le lien survit à un changement de domaine.
		'url'      => $url ? str_replace( '{accueil}', home_url( '/' ), $url ) : vsc_theme_lien( $defaut ),
		'cible'    => ! empty( $valeur['cible'] ),
		'nofollow' => ! empty( $valeur['nofollow'] ),
	);
}

/**
 * Bouton de l'accueil. Rien n'est affiché si le texte est vide.
 *
 * @param string $texte  Texte du bouton.
 * @param array  $lien   Lien de vsc_accueil_lien().
 * @param string $classe Classes CSS.
 * @param string $label  Nom accessible, s'il diffère du texte.
 */
function vsc_accueil_bouton( $texte, $lien, $classe, $label = '' ) {
	if ( '' === $texte ) {
		return;
	}
	$rel = array_filter( array( $lien['cible'] ? 'noopener' : '', $lien['nofollow'] ? 'nofollow' : '' ) );

	printf(
		'<a class="%1$s" href="%2$s"%3$s%4$s%5$s>%6$s</a>',
		esc_attr( $classe ),
		esc_url( $lien['url'] ),
		$label ? ' aria-label="' . esc_attr( $label ) . '"' : '',
		$lien['cible'] ? ' target="_blank"' : '',
		$rel ? ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"' : '',
		esc_html( $texte )
	);
}

/**
 * Image choisie dans la médiathèque, sinon celle de la maquette.
 *
 * @param string $image   ID ou adresse de l'image choisie, ou vide.
 * @param string $nom     Nom de l'image par défaut (inc/accueil/images.php).
 * @param int    $largeur Largeur affichée.
 * @param int    $hauteur Hauteur affichée.
 */
function vsc_accueil_image( $image, $nom, $largeur, $hauteur ) {
	$html = vsc_accueil_image_choisie( $image, 'large', '(max-width: 767px) 100vw, ' . (int) $largeur . 'px' );

	if ( $html ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	vsc_theme_image( $nom, $largeur, $hauteur, vsc_accueil_images()[ $nom ]['alt'] );
}

/**
 * Balise de l'image choisie. Son texte alternatif vient de la médiathèque.
 *
 * @param string $image ID ou adresse.
 * @param string $taille Taille WordPress.
 * @param string $sizes Attribut sizes.
 * @param array  $attributs Attributs supplémentaires.
 * @return string Vide si aucune image valide n'est choisie.
 */
function vsc_accueil_image_choisie( $image, $taille, $sizes, $attributs = array() ) {
	if ( '' === $image ) {
		return '';
	}
	if ( ctype_digit( $image ) ) {
		return wp_get_attachment_image( (int) $image, $taille, false, array_merge( array( 'sizes' => $sizes ), $attributs ) );
	}
	$url = esc_url( str_replace( '{accueil}', home_url( '/' ), $image ) );

	return $url ? sprintf( '<img src="%s" alt="%s" decoding="async">', $url, isset( $attributs['alt'] ) ? esc_attr( $attributs['alt'] ) : '' ) : '';
}

/**
 * Attribut srcset de l'image choisie, pour une balise <source>.
 *
 * @param string $image ID ou adresse.
 * @return string Vide si aucune image valide n'est choisie.
 */
function vsc_accueil_srcset( $image ) {
	if ( ctype_digit( $image ) ) {
		$srcset = wp_get_attachment_image_srcset( (int) $image, 'full' );

		return $srcset ? $srcset : (string) wp_get_attachment_image_url( (int) $image, 'full' );
	}

	return esc_url( str_replace( '{accueil}', home_url( '/' ), $image ) );
}

/**
 * Montre l'image de la maquette dans les champs image laissés vides.
 *
 * @param array $champs  Définition des champs d'une section.
 * @param array $element Valeurs enregistrées par Visual Composer.
 * @return array
 */
function vsc_accueil_images_visibles( $champs, $element ) {
	foreach ( $champs as $cle => $champ ) {
		if ( empty( $champ['maquette'] ) ) {
			continue;
		}
		$valeur = isset( $element[ $cle ] ) ? $element[ $cle ] : '';
		$vide   = ! $valeur || ( is_array( $valeur ) && isset( $valeur['urls'] ) && ! $valeur['urls'] );
		// Image du thème enregistrée avant l'import dans la médiathèque.
		if ( $vide || false !== strpos( wp_json_encode( $valeur, JSON_UNESCAPED_SLASHES ), '/vsc-theme/images/accueil/' ) ) {
			$element[ $cle ] = vsc_accueil_image_editeur( $champ['maquette'] );
		}
	}

	return $element;
}
