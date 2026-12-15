<?php
/**
 * Page d'accueil (maquette Figma « Accueil – Concept V3_FINALE »).
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package vsc-theme
 */

get_header();
?>

	<main id="main" class="accueil">
		<?php
		$vsc_sections = array( 'hero', 'clientele', 'services', 'bande', 'equipe', 'recrutement', 'partenaires', 'fonctionnement', 'territoire', 'contact' );

		foreach ( $vsc_sections as $vsc_section ) {
			get_template_part( 'template-parts/home/' . $vsc_section );
		}
		?>
	</main><!-- #main -->

<?php
get_footer();
