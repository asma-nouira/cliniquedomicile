<?php
/**
 * Liens du site et petits helpers d'affichage.
 *
 * @package vsc-theme
 */

define( 'VSC_THEME_TEL', '450-663-1010' );
define( 'VSC_THEME_TEL_LIEN', 'tel:4506631010' );

/**
 * Adresse d'une page du site.
 *
 * Tant que la page n'existe pas dans WordPress, le lien mène à la section
 * correspondante de l'accueil : aucun bouton ne tombe sur une erreur 404.
 * Les slugs sont à confirmer (voir la note dev de la maquette).
 *
 * @param string $cle Clé du tableau ci-dessous.
 * @return string
 */
function vsc_theme_lien( $cle ) {
	$pages = array(
		// clé => array( slug de la page, ancre de repli sur l'accueil ).
		'services'        => array( 'services', 'services' ),
		'soins'           => array( 'soins-infirmiers-a-domicile', 'services' ),
		'autonomie'       => array( 'soutien-a-lautonomie', 'services' ),
		'professionnels'  => array( 'professionnels-de-la-sante', 'services' ),
		'entreprises'     => array( 'entreprises-et-milieu-scolaire', 'services' ),
		'territoire'      => array( 'territoire-et-clienteles', 'territoire' ),
		'clienteles'      => array( 'territoire-et-clienteles', 'clienteles' ),
		'tarifs'          => array( 'tarifs', 'tarifs' ),
		'equipe'          => array( 'qui-sommes-nous', 'qui-sommes-nous' ),
		'faq'             => array( 'faq', 'contact' ),
		'contact'         => array( 'contact', 'contact' ),
		'carrieres'       => array( 'carrieres', 'contact' ),
		'confidentialite' => array( 'politique-de-confidentialite', '' ),
		'espace-client'   => array( 'espace-client', '' ),
		'espace-employe'  => array( 'espace-employe', '' ),
	);

	if ( ! isset( $pages[ $cle ] ) ) {
		return home_url( '/' );
	}

	list( $slug, $ancre ) = $pages[ $cle ];
	$page                 = get_page_by_path( $slug );

	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}

	return home_url( '/' ) . ( $ancre ? '#' . $ancre : '' );
}

/**
 * Menu affiché tant qu'aucun menu WordPress n'est assigné à l'emplacement « Primary ».
 *
 * @param array $args Arguments de wp_nav_menu().
 */
function vsc_theme_menu_defaut( $args ) {
	$liens = array(
		'services'   => __( 'Services', 'vsc-theme' ),
		'territoire' => __( 'Territoire et clientèles', 'vsc-theme' ),
		'tarifs'     => __( 'Tarifs', 'vsc-theme' ),
		'equipe'     => __( 'Qui sommes-nous ?', 'vsc-theme' ),
		'faq'        => __( 'FAQ', 'vsc-theme' ),
	);

	printf( '<ul id="%s">', esc_attr( $args['menu_id'] ) );
	foreach ( $liens as $cle => $libelle ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( vsc_theme_lien( $cle ) ), esc_html( $libelle ) );
	}
	echo '</ul>';
}

/**
 * Image WebP de l'accueil, en deux résolutions.
 *
 * @param string $nom     Nom de base du fichier dans images/accueil.
 * @param int    $largeur Largeur affichée sur la maquette (le 2x est le double).
 * @param int    $hauteur Hauteur affichée sur la maquette.
 * @param string $alt     Texte alternatif.
 */
function vsc_theme_image( $nom, $largeur, $hauteur, $alt ) {
	$base = get_template_directory_uri() . '/images/accueil/' . $nom;

	printf(
		'<img src="%1$s-%2$d.webp" srcset="%1$s-%2$d.webp 1x, %1$s-%3$d.webp 2x" width="%2$d" height="%4$d" alt="%5$s" loading="lazy" decoding="async">',
		esc_url( $base ),
		(int) $largeur,
		(int) $largeur * 2,
		(int) $hauteur,
		esc_attr( $alt )
	);
}

/**
 * Adresse d'un logo : celui choisi dans Apparence > Personnaliser, sinon celui du thème.
 *
 * @param string $version « couleur » ou « blanc ».
 * @return string
 */
function vsc_theme_logo( $version ) {
	$id  = (int) get_theme_mod( 'couleur' === $version ? 'custom_logo' : 'vsc_logo_blanc' );
	$url = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';

	return $url ? $url : get_template_directory_uri() . '/images/logo-' . $version . '.svg';
}
