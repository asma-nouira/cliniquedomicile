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
		<div class="bulle bulle--principale photo" data-anim="zoom"><?php vsc_accueil_image( $vsc['image'], 'equipe', 600, 600, __( 'Trois professionnels de la santé, dont une infirmière qui consulte un dossier.', 'vsc-theme' ) ); ?></div>
		<div class="bulle bulle--1 photo" data-anim="zoom" style="--i:1"><?php vsc_accueil_image( $vsc['bulle_1'], 'cercle-1', 265, 265, __( 'Un couple avec un bébé lors d’une visite.', 'vsc-theme' ) ); ?></div>
		<div class="bulle bulle--3 photo" data-anim="zoom" style="--i:2"><?php vsc_accueil_image( $vsc['bulle_3'], 'cercle-3', 200, 200, __( 'Un infirmier fait un bandage au bras d’une patiente.', 'vsc-theme' ) ); ?></div>
		<div class="bulle bulle--4 photo" data-anim="zoom" style="--i:3"><?php vsc_accueil_image( $vsc['bulle_4'], 'cercle-4', 265, 265, __( 'Prise de la tension artérielle.', 'vsc-theme' ) ); ?></div>
		<div class="bulle bulle--2 photo" data-anim="zoom" style="--i:4"><?php vsc_accueil_image( $vsc['bulle_2'], 'cercle-2', 220, 220, __( 'Une infirmière sourit à une dame âgée.', 'vsc-theme' ) ); ?></div>
	</div>
</section>
