<?php
/**
 * Accueil : équipe.
 *
 * @package vsc-theme
 */

$vsc_badges = array(
	__( 'Membres de l\'OIIQ et de l\'OIIAQ', 'vsc-theme' ),
	__( 'Assurance responsabilité professionnelle', 'vsc-theme' ),
	__( 'Antécédents judiciaires vérifiés', 'vsc-theme' ),
	__( 'Formations obligatoires à jour (ex. RCR)', 'vsc-theme' ),
);
?>
<section id="qui-sommes-nous" class="equipe">
	<div class="equipe__intro">
		<span class="equipe__etiquette" data-anim><?php esc_html_e( 'Qui sommes-nous ?', 'vsc-theme' ); ?></span>
		<h2 class="equipe__titre" data-anim><?php esc_html_e( 'Une équipe de confiance, près de chez vous', 'vsc-theme' ); ?></h2>
		<p class="equipe__texte" data-anim><?php esc_html_e( 'La Clinique à domicile est une clinique infirmière de proximité, spécialisée en maintien à domicile. Notre équipe réunit des professionnels qualifiés qui se déplacent chez vous, avec une approche axée sur la prévention, la coordination des soins et l\'autonomie des personnes. Nous travaillons en lien avec les professionnels qui vous suivent déjà, comme votre médecin traitant, votre pharmacie et, le cas échéant, votre infirmière praticienne spécialisée (IPS).', 'vsc-theme' ); ?></p>
		<ul class="equipe__badges">
			<?php foreach ( $vsc_badges as $vsc_i => $vsc_badge ) : ?>
				<li data-anim style="--i:<?php echo (int) $vsc_i; ?>"><?php echo esc_html( $vsc_badge ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>

	<div class="equipe__collage">
		<div class="bulle bulle--principale photo" data-anim="zoom"><?php vsc_theme_image( 'equipe', 600, 600, __( 'Trois professionnels de la santé, dont une infirmière qui consulte un dossier.', 'vsc-theme' ) ); ?></div>
		<div class="bulle bulle--1 photo" data-anim="zoom" style="--i:1"><?php vsc_theme_image( 'cercle-1', 265, 265, __( 'Un couple avec un bébé lors d’une visite.', 'vsc-theme' ) ); ?></div>
		<div class="bulle bulle--3 photo" data-anim="zoom" style="--i:2"><?php vsc_theme_image( 'cercle-3', 200, 200, __( 'Un infirmier fait un bandage au bras d’une patiente.', 'vsc-theme' ) ); ?></div>
		<div class="bulle bulle--4 photo" data-anim="zoom" style="--i:3"><?php vsc_theme_image( 'cercle-4', 265, 265, __( 'Prise de la tension artérielle.', 'vsc-theme' ) ); ?></div>
		<div class="bulle bulle--2 photo" data-anim="zoom" style="--i:4"><?php vsc_theme_image( 'cercle-2', 220, 220, __( 'Une infirmière sourit à une dame âgée.', 'vsc-theme' ) ); ?></div>
	</div>
</section>
