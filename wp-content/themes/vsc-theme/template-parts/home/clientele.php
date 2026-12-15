<?php
/**
 * Accueil : clientèles.
 *
 * @package vsc-theme
 */

$vsc_profils = array(
	__( 'Personnes âgées en perte d\'autonomie', 'vsc-theme' ),
	__( 'Personnes vivant avec une déficience physique', 'vsc-theme' ),
	__( 'Personnes en convalescence après une hospitalisation ou une chirurgie', 'vsc-theme' ),
	__( 'Personnes atteintes d\'une maladie chronique', 'vsc-theme' ),
	__( 'Toute personne qui a besoin d\'un soin infirmier précis, comme une prise de sang, une vaccination ou un pansement, etc.', 'vsc-theme' ),
	__( 'Jeunes familles (suivi post-partum, vaccination des enfants, etc.)', 'vsc-theme' ),
	__( 'Proches aidants, qui ont aussi besoin de répit et de soutien', 'vsc-theme' ),
	__( 'Résidences (RI et RPA), entreprises et milieux scolaires', 'vsc-theme' ),
);
?>
<section id="clienteles" class="clientele">
	<div class="clientele__carte" data-anim>
		<div class="clientele__texte">
			<span class="etiquette etiquette--vert"><?php esc_html_e( 'Clientèles', 'vsc-theme' ); ?></span>
			<h2 class="clientele__titre"><?php esc_html_e( 'Qui peut bénéficier de nos services à domicile ?', 'vsc-theme' ); ?></h2>
			<p class="clientele__intro"><?php esc_html_e( 'Nos services s’adressent à toute personne qui a besoin de soins ou de soutien, à tout âge et à chaque étape de la vie :', 'vsc-theme' ); ?></p>
			<ul class="clientele__liste">
				<?php foreach ( $vsc_profils as $vsc_i => $vsc_profil ) : ?>
					<li data-anim style="--i:<?php echo (int) $vsc_i; ?>"><?php echo esc_html( $vsc_profil ); ?></li>
				<?php endforeach; ?>
			</ul>
			<a class="btn btn--vert clientele__bouton" href="<?php echo esc_url( vsc_theme_lien( 'clienteles' ) ); ?>"><?php esc_html_e( 'Voir toutes les clientèles desservies', 'vsc-theme' ); ?></a>
		</div>
		<div class="clientele__photos">
			<div class="photo" data-anim style="--i:1"><?php vsc_theme_image( 'clientele-1', 480, 359, __( 'Une infirmière tient la main d’un homme âgé assis dans son salon.', 'vsc-theme' ) ); ?></div>
			<div class="photo" data-anim style="--i:2"><?php vsc_theme_image( 'clientele-2', 480, 359, __( 'Pose d’un pansement sur le bras d’un enfant.', 'vsc-theme' ) ); ?></div>
		</div>
	</div>
</section>
