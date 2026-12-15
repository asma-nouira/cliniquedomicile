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
			<div class="photo" data-anim style="--i:1"><?php vsc_accueil_image( $vsc['image_1'], 'infirmiere-tient-main-homme-age', 480, 359 ); ?></div>
			<div class="photo" data-anim style="--i:2"><?php vsc_accueil_image( $vsc['image_2'], 'pansement-bras-enfant', 480, 359 ); ?></div>
		</div>
	</div>
</section>
