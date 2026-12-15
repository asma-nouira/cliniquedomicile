<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package vsc-theme
 */

$vsc_colonnes = array(
	__( 'Services', 'vsc-theme' ) => array(
		'soins'          => __( 'Soins infirmiers à domicile', 'vsc-theme' ),
		'autonomie'      => __( 'Soutien à l\'autonomie', 'vsc-theme' ),
		'professionnels' => __( 'Professionnels de la santé', 'vsc-theme' ),
		'entreprises'    => __( 'Entreprises et milieu scolaire', 'vsc-theme' ),
	),
	__( 'Clinique', 'vsc-theme' ) => array(
		'equipe'     => __( 'Qui sommes-nous', 'vsc-theme' ),
		'territoire' => __( 'Territoires desservis', 'vsc-theme' ),
		'tarifs'     => __( 'Tarifs et crédit d’impôt', 'vsc-theme' ),
		'contact'    => __( 'Contact', 'vsc-theme' ),
	),
);
?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="site-footer__contenu">
			<div class="site-footer__colonnes">
				<div class="site-footer__marque">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-blanc.svg' ); ?>" width="248" height="89" alt="<?php esc_attr_e( 'Clinique à domicile', 'vsc-theme' ); ?>" loading="lazy">
					<p><?php esc_html_e( 'Soins à domicile – grande région de Montréal', 'vsc-theme' ); ?></p>
				</div>

				<?php foreach ( $vsc_colonnes as $vsc_titre => $vsc_liens ) : ?>
					<div class="site-footer__colonne">
						<p class="site-footer__titre"><?php echo esc_html( $vsc_titre ); ?></p>
						<ul>
							<?php foreach ( $vsc_liens as $vsc_cle => $vsc_libelle ) : ?>
								<li><a href="<?php echo esc_url( vsc_theme_lien( $vsc_cle ) ); ?>"><?php echo esc_html( $vsc_libelle ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>

				<div class="site-footer__colonne">
					<p class="site-footer__titre"><?php esc_html_e( 'Coordonnées', 'vsc-theme' ); ?></p>
					<ul>
						<li><a href="<?php echo esc_url( VSC_THEME_TEL_LIEN, array( 'tel' ) ); ?>"><?php echo esc_html( VSC_THEME_TEL ); ?></a></li>
						<?php // À fournir par le client : courriel et heures d'ouverture. ?>
						<li>[Courriel]</li>
						<li>[Heures d’ouverture]</li>
					</ul>
				</div>
			</div>

			<div class="site-footer__bas">
				<p><?php echo esc_html( sprintf( '© %s Groupe Aesthèa inc., faisant affaire sous le nom de Clinique à domicile. Tous droits réservés.', wp_date( 'Y' ) ) ); ?></p>
				<p><a href="<?php echo esc_url( vsc_theme_lien( 'confidentialite' ) ); ?>"><?php esc_html_e( 'Politique de confidentialité', 'vsc-theme' ); ?></a></p>
				<p><a href="<?php echo esc_url( vsc_theme_lien( 'espace-client' ) ); ?>"><?php esc_html_e( 'Espace client', 'vsc-theme' ); ?></a></p>
				<p><a href="<?php echo esc_url( vsc_theme_lien( 'espace-employe' ) ); ?>"><?php esc_html_e( 'Espace employé', 'vsc-theme' ); ?></a></p>
			</div>
		</div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
