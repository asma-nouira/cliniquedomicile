<?php
/**
 * Sections de l'accueil modifiables dans Visual Composer Website Builder.
 *
 * Chaque section devient un élément de l'éditeur (visual-composer/). L'élément
 * enregistre ses champs dans le shortcode [vsc_accueil], et ce shortcode affiche
 * le gabarit template-parts/home/ correspondant : un seul HTML pour le site et l'éditeur.
 *
 * @package vsc-theme
 */

/**
 * Nom de l'élément Visual Composer d'une section.
 *
 * @param string $section Nom de la section.
 * @return string
 */
function vsc_accueil_tag( $section ) {
	return 'vscAccueil' . ucfirst( $section );
}

/**
 * Affiche une section : [vsc_accueil section="hero" donnees="…"].
 *
 * @param array $atts Attributs.
 * @return string
 */
function vsc_accueil_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'section' => '', 'donnees' => '' ), $atts, 'vsc_accueil' );

	if ( ! in_array( $atts['section'], vsc_accueil_sections(), true ) ) {
		return '';
	}

	// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
	$saisie = json_decode( (string) base64_decode( strtr( $atts['donnees'], '-_', '+/' ) ), true );

	wp_enqueue_script( 'vsc-home' );
	ob_start();
	get_template_part( 'template-parts/home/' . $atts['section'], null, is_array( $saisie ) ? $saisie : array() );

	return ob_get_clean();
}
add_shortcode( 'vsc_accueil', 'vsc_accueil_shortcode' );

/**
 * La page ouverte est-elle affichée dans l'éditeur visuel ?
 *
 * @return bool
 */
function vsc_accueil_dans_editeur() {
	return function_exists( 'vchelper' ) && vchelper( 'Frontend' )->isPageEditable();
}

/**
 * L'accueil doit-il afficher le contenu de Visual Composer ?
 * Non tant qu'aucune section n'y est enregistrée : l'accueil du thème reste affiché.
 *
 * @return bool
 */
function vsc_accueil_contenu_editeur() {
	$page = get_post( get_queried_object_id() );

	return $page && 'page' === $page->post_type && ( vsc_accueil_dans_editeur() || has_shortcode( $page->post_content, 'vsc_accueil' ) );
}

/**
 * Enregistre les éléments dans l'éditeur.
 */
add_action( 'vcv:api', function ( $api ) {
	$api->elements->add( get_template_directory() . '/visual-composer/manifest.json', get_template_directory_uri() . '/visual-composer' );

	$filtres = vchelper( 'Filters' );

	// Un seul fichier JavaScript contient les dix éléments : on ne le charge qu'une fois.
	$filtres->listen( 'vcv:hub:output:elementBundle', function ( $afficher, $infos ) {
		$tag = isset( $infos['element'] ) ? $infos['element'] : '';

		return 0 === strpos( $tag, 'vscAccueil' ) ? vsc_accueil_tag( 'hero' ) === $tag : $afficher;
	} );

	// Définition des champs, lue par ce fichier JavaScript.
	$filtres->listen( 'vcv:frontend:head:extraOutput', function ( $sortie ) {
		$donnees = array(
			'accueil'  => home_url( '/' ),
			'sections' => array(),
		);
		foreach ( vsc_accueil_champs() as $section => $champs ) {
			foreach ( $champs as $cle => $champ ) {
				if ( ! empty( $champ['maquette'] ) ) {
					$champs[ $cle ]['defaut'] = vsc_accueil_image_editeur( $champ['maquette'] );
				}
			}
			$donnees['sections'][ $section ] = array(
				'tag'    => vsc_accueil_tag( $section ),
				'champs' => $champs,
			);
		}

		return array_merge( (array) $sortie, array( '<script>window.vscAccueil = ' . wp_json_encode( $donnees, JSON_HEX_TAG | JSON_HEX_AMP ) . ';</script>' ) );
	} );
} );

/**
 * Ouverture d'une page dans l'éditeur : les champs image montrent l'image affichée sur le site.
 * Première ouverture de l'accueil : les dix sections sont déjà en place.
 * Rien n'est écrit dans la base de données avant l'enregistrement de la page.
 */
add_filter( 'get_post_metadata', function ( $valeur, $post_id, $cle, $unique ) {
	if ( 'vcv-pageContent' !== $cle || ! function_exists( 'vchelper' ) ) {
		return $valeur;
	}
	// La requête de l'éditeur est compressée : seul son helper sait la lire.
	if ( 'getData:adminNonce' !== vchelper( 'Request' )->input( 'vcv-action' ) ) {
		return $valeur;
	}

	// Lecture par le cache : get_post_meta() rappellerait ce filtre en boucle.
	$metas   = update_meta_cache( 'post', array( $post_id ) );
	$meta    = isset( $metas[ $post_id ][ $cle ][0] ) ? json_decode( rawurldecode( $metas[ $post_id ][ $cle ][0] ), true ) : array();

	if ( ! empty( $meta['elements'] ) ) {
		foreach ( vsc_accueil_champs() as $section => $champs ) {
			foreach ( $meta['elements'] as $id => $element ) {
				if ( isset( $element['tag'] ) && vsc_accueil_tag( $section ) === $element['tag'] ) {
					$meta['elements'][ $id ] = vsc_accueil_images_visibles( $champs, $element );
				}
			}
		}

		return array( rawurlencode( wp_json_encode( $meta ) ) );
	}

	$contenu = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id, 'raw' ) );
	if ( (int) get_option( 'page_on_front' ) !== (int) $post_id || '' !== trim( $contenu ) ) {
		return $valeur;
	}

	$elements = array();
	foreach ( vsc_accueil_sections() as $ordre => $section ) {
		$id              = 'vsc' . ( $ordre + 1 ) . $section;
		$elements[ $id ] = array(
			'id'     => $id,
			'tag'    => vsc_accueil_tag( $section ),
			'order'  => $ordre,
			'parent' => false,
			'hidden' => false,
		);
	}

	return array( rawurlencode( wp_json_encode( array( 'elements' => $elements ) ) ) );
}, 10, 4 );
