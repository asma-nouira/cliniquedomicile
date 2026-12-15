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
		if ( vsc_accueil_contenu_editeur() ) {
			// Sections enregistrées dans Visual Composer.
			while ( have_posts() ) {
				the_post();
				the_content();
			}
		} else {
			foreach ( vsc_accueil_sections() as $vsc_section ) {
				get_template_part( 'template-parts/home/' . $vsc_section, null, array() );
			}
		}
		?>
	</main><!-- #main -->

<?php
get_footer();
