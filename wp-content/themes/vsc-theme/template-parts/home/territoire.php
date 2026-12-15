<?php
/**
 * Accueil : territoire desservi et tarifs.
 *
 * @package vsc-theme
 */

$vsc_territoires = array(
	__( 'Île de Montréal et Ouest de l\'Île', 'vsc-theme' ),
	__( 'Laval', 'vsc-theme' ),
	__( 'Longueuil, Brossard et ailleurs en Montérégie', 'vsc-theme' ),
	__( 'Laurentides', 'vsc-theme' ),
	__( 'Lanaudière', 'vsc-theme' ),
);
?>
<div class="infos">
	<section id="territoire" class="info info--territoire" data-anim>
		<span class="etiquette etiquette--vert"><?php esc_html_e( 'Territoire', 'vsc-theme' ); ?></span>
		<h2 class="info__titre"><?php esc_html_e( 'Des soins là où vous êtes : où nous déplaçons-nous ?', 'vsc-theme' ); ?></h2>
		<div class="photo"><?php vsc_theme_image( 'carte-territoire', 588, 275, __( 'Carte de la grande région de Montréal.', 'vsc-theme' ) ); ?></div>
		<p class="info__texte"><?php esc_html_e( 'Nos services sont offerts dans la Grande Région de Montréal et se déploient progressivement ailleurs au Québec :', 'vsc-theme' ); ?></p>
		<ul class="info__liste">
			<?php foreach ( $vsc_territoires as $vsc_territoire ) : ?>
				<li><?php echo esc_html( $vsc_territoire ); ?></li>
			<?php endforeach; ?>
		</ul>
		<p class="info__cloture"><?php esc_html_e( 'Vous habitez dans une autre région ? Contactez-nous : nous évaluons chaque demande.', 'vsc-theme' ); ?></p>
		<a class="btn btn--vert" href="<?php echo esc_url( vsc_theme_lien( 'territoire' ) ); ?>"><?php esc_html_e( 'En savoir plus sur nos territoires desservis', 'vsc-theme' ); ?></a>
	</section>

	<section id="tarifs" class="info info--tarifs" data-anim style="--i:1">
		<span class="etiquette etiquette--pale"><?php esc_html_e( 'Tarifs', 'vsc-theme' ); ?></span>
		<h2 class="info__titre"><?php esc_html_e( 'Tarifs et crédit d\'impôt', 'vsc-theme' ); ?></h2>
		<div class="photo"><?php vsc_theme_image( 'tarifs', 588, 275, __( 'Une infirmière échange avec une dame âgée, une main sur son épaule.', 'vsc-theme' ) ); ?></div>
		<p class="info__texte"><?php esc_html_e( 'Nos tarifs varient selon le type de service, la fréquence des visites et la durée du suivi requis. Nous prenons le temps de vous présenter des options claires avant de débuter, sans surprise. Si votre proche a 70 ans ou plus, certains services de soutien à domicile peuvent aussi être admissibles au crédit d\'impôt pour maintien à domicile des aînés, offert par le gouvernement du Québec. Nous vous invitons à valider votre admissibilité avec un comptable ou avec Revenu Québec.', 'vsc-theme' ); ?></p>
		<a class="btn btn--blanc" href="<?php echo esc_url( vsc_theme_lien( 'tarifs' ) ); ?>"><?php esc_html_e( 'En savoir plus sur nos tarifs', 'vsc-theme' ); ?></a>
	</section>
</div>
