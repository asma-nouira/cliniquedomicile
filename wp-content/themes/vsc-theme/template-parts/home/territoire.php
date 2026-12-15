<?php
/**
 * Accueil : territoire desservi et tarifs.
 *
 * Textes par défaut : inc/accueil/champs.php.
 *
 * @package vsc-theme
 */

$vsc = vsc_accueil_valeurs( 'territoire', $args );
?>
<div class="infos">
	<section id="territoire" class="info info--territoire" data-anim>
		<span class="etiquette etiquette--vert"><?php echo esc_html( $vsc['etiquette'] ); ?></span>
		<h2 class="info__titre"><?php echo esc_html( $vsc['titre'] ); ?></h2>
		<div class="photo"><?php vsc_accueil_image( $vsc['image'], 'carte-territoire', 588, 275, __( 'Carte de la grande région de Montréal.', 'vsc-theme' ) ); ?></div>
		<p class="info__texte"><?php echo esc_html( $vsc['texte'] ); ?></p>
		<ul class="info__liste">
			<?php foreach ( $vsc['regions'] as $vsc_territoire ) : ?>
				<li><?php echo esc_html( $vsc_territoire['title'] ); ?></li>
			<?php endforeach; ?>
		</ul>
		<p class="info__cloture"><?php echo esc_html( $vsc['cloture'] ); ?></p>
		<?php vsc_accueil_bouton( $vsc['bouton'], $vsc['lien'], 'btn btn--vert' ); ?>
	</section>

	<section id="tarifs" class="info info--tarifs" data-anim style="--i:1">
		<span class="etiquette etiquette--pale"><?php echo esc_html( $vsc['tarifs_etiquette'] ); ?></span>
		<h2 class="info__titre"><?php echo esc_html( $vsc['tarifs_titre'] ); ?></h2>
		<div class="photo"><?php vsc_accueil_image( $vsc['tarifs_image'], 'tarifs', 588, 275, __( 'Une infirmière échange avec une dame âgée, une main sur son épaule.', 'vsc-theme' ) ); ?></div>
		<p class="info__texte"><?php echo esc_html( $vsc['tarifs_texte'] ); ?></p>
		<?php vsc_accueil_bouton( $vsc['tarifs_bouton'], $vsc['tarifs_lien'], 'btn btn--blanc' ); ?>
	</section>
</div>
