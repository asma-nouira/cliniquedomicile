<?php
/**
 * Titre SEO et méta description de l'accueil (document « Homepage finale approuvée »).
 *
 * Si un plugin SEO est activé plus tard, il prend le relais.
 *
 * @package vsc-theme
 */

/**
 * Un plugin SEO gère-t-il déjà ces balises ?
 *
 * @return bool
 */
function vsc_theme_plugin_seo_actif() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

add_filter( 'pre_get_document_title', function ( $titre ) {
	if ( ! is_front_page() || vsc_theme_plugin_seo_actif() ) {
		return $titre;
	}
	return 'Soins et services de santé à domicile | Clinique à domicile';
} );

add_action( 'wp_head', function () {
	if ( ! is_front_page() || vsc_theme_plugin_seo_actif() ) {
		return;
	}
	printf(
		'<meta name="description" content="%s">' . "\n",
		esc_attr( 'Soins infirmiers et soutien à domicile dans la grande région de Montréal et ailleurs au Québec, pour vous et vos proches. Une équipe qui coordonne les soins.' )
	);
}, 1 );
