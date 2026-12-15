<?php
/**
 * Accueil : équipe.
 *
 * Textes par défaut : inc/accueil/champs.php.
 *
 * @package vsc-theme
 */

$vsc = vsc_accueil_valeurs( 'equipe', $args );
?>
<section id="qui-sommes-nous" class="equipe">
	<div class="equipe__intro">
		<span class="equipe__etiquette" data-anim><?php echo esc_html( $vsc['etiquette'] ); ?></span>
		<h2 class="equipe__titre" data-anim><?php echo esc_html( $vsc['titre'] ); ?></h2>
		<p class="equipe__texte" data-anim><?php echo esc_html( $vsc['texte'] ); ?></p>
		<ul class="equipe__badges">
			<?php foreach ( $vsc['badges'] as $vsc_i => $vsc_badge ) : ?>
				<li data-anim style="--i:<?php echo (int) $vsc_i; ?>"><?php echo esc_html( $vsc_badge['title'] ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>

	<div class="equipe__collage">
		<div class="bulle bulle--principale photo" data-anim="zoom"><?php vsc_accueil_image( $vsc['image'], 'equipe-professionnels-sante', 600, 600 ); ?></div>
		<div class="bulle bulle--1 photo" data-anim="zoom" style="--i:1"><?php vsc_accueil_image( $vsc['bulle_1'], 'couple-avec-bebe-visite', 265, 265 ); ?></div>
		<div class="bulle bulle--3 photo" data-anim="zoom" style="--i:2"><?php vsc_accueil_image( $vsc['bulle_3'], 'infirmier-bandage-bras-patiente', 200, 200 ); ?></div>
		<div class="bulle bulle--4 photo" data-anim="zoom" style="--i:3"><?php vsc_accueil_image( $vsc['bulle_4'], 'prise-tension-arterielle', 265, 265 ); ?></div>
		<div class="bulle bulle--2 photo" data-anim="zoom" style="--i:4"><?php vsc_accueil_image( $vsc['bulle_2'], 'infirmiere-sourit-dame-agee', 220, 220 ); ?></div>
	</div>
</section>
