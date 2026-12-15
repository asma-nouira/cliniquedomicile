<?php
/**
 * Accueil : clientèles.
 *
 * Textes par défaut : inc/accueil/champs.php.
 *
 * @package vsc-theme
 */

$vsc = vsc_accueil_valeurs( 'clientele', $args );
?>
<section id="clienteles" class="clientele">
	<div class="clientele__carte" data-anim>
		<div class="clientele__texte">
			<span class="etiquette etiquette--vert"><?php echo esc_html( $vsc['etiquette'] ); ?></span>
			<h2 class="clientele__titre"><?php echo esc_html( $vsc['titre'] ); ?></h2>
			<p class="clientele__intro"><?php echo esc_html( $vsc['intro'] ); ?></p>
			<ul class="clientele__liste">
				<?php foreach ( $vsc['profils'] as $vsc_i => $vsc_profil ) : ?>
					<li data-anim style="--i:<?php echo (int) $vsc_i; ?>"><?php echo esc_html( $vsc_profil['title'] ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php vsc_accueil_bouton( $vsc['bouton'], $vsc['lien'], 'btn btn--vert clientele__bouton' ); ?>
		</div>
		<div class="clientele__photos">
			<div class="photo" data-anim style="--i:1"><?php vsc_accueil_image( $vsc['image_1'], 'clientele-1', 480, 359, __( 'Une infirmière tient la main d’un homme âgé assis dans son salon.', 'vsc-theme' ) ); ?></div>
			<div class="photo" data-anim style="--i:2"><?php vsc_accueil_image( $vsc['image_2'], 'clientele-2', 480, 359, __( 'Pose d’un pansement sur le bras d’un enfant.', 'vsc-theme' ) ); ?></div>
		</div>
	</div>
</section>
