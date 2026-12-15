<?php
/**
 * Accueil : cartes de services (carrousel tactile sur mobile).
 *
 * @package vsc-theme
 */

$vsc_services = array(
	array(
		'titre' => __( 'Soins infirmiers à domicile', 'vsc-theme' ),
		'texte' => __( 'Évaluations cliniques, prélèvements, pansements et soins de plaies, vaccination, gestion des maladies chroniques et bien d’autres actes infirmiers, réalisés chez vous par notre personnel infirmier et infirmier auxiliaire.', 'vsc-theme' ),
		'lien'  => 'soins',
	),
	array(
		'titre' => __( 'Soutien à l\'autonomie et aide à domicile', 'vsc-theme' ),
		'texte' => __( 'Accompagnement dans les activités quotidiennes, aide aux déplacements, préparation des repas et présence rassurante. Ces services sont destinés aux personnes qui souhaitent rester autonomes à la maison le plus longtemps possible.', 'vsc-theme' ),
		'lien'  => 'autonomie',
		'fonce' => true,
	),
	array(
		'titre' => __( 'Professionnels de la santé et des services sociaux à domicile', 'vsc-theme' ),
		'texte' => __( 'Un accès à d\'autres professionnels de la santé et des services sociaux pour compléter le suivi infirmier, selon les besoins de votre famille.', 'vsc-theme' ),
		'lien'  => 'professionnels',
	),
	array(
		'titre' => __( 'Services en entreprise et santé en milieu scolaire', 'vsc-theme' ),
		'texte' => __( 'Des services de dépistage, de prévention et d\'enseignement en santé, adaptés aux entreprises, aux résidences pour aînés (RI et RPA) et aux milieux scolaires.', 'vsc-theme' ),
		'lien'  => 'entreprises',
	),
);
?>
<section id="services" class="services">
	<h2 class="services__titre" data-anim><?php esc_html_e( 'Découvrez nos services', 'vsc-theme' ); ?></h2>
	<div class="services__liste" role="group" aria-label="<?php esc_attr_e( 'Nos services', 'vsc-theme' ); ?>">
		<?php foreach ( $vsc_services as $vsc_i => $vsc_service ) : ?>
			<article class="service<?php echo empty( $vsc_service['fonce'] ) ? '' : ' service--fonce'; ?>" data-anim style="--i:<?php echo (int) $vsc_i; ?>">
				<span class="service__numero"><?php echo esc_html( sprintf( 'Service %02d', $vsc_i + 1 ) ); ?></span>
				<h3 class="service__titre"><?php echo esc_html( $vsc_service['titre'] ); ?></h3>
				<p class="service__texte"><?php echo esc_html( $vsc_service['texte'] ); ?></p>
				<a class="btn btn--bas <?php echo empty( $vsc_service['fonce'] ) ? 'btn--vert' : 'btn--blanc'; ?>" href="<?php echo esc_url( vsc_theme_lien( $vsc_service['lien'] ) ); ?>" aria-label="<?php echo esc_attr( 'En savoir plus : ' . $vsc_service['titre'] ); ?>"><?php esc_html_e( 'En savoir plus', 'vsc-theme' ); ?></a>
			</article>
		<?php endforeach; ?>
	</div>
	<div class="points services__points">
		<?php foreach ( $vsc_services as $vsc_i => $vsc_service ) : ?>
			<button type="button" aria-label="<?php echo esc_attr( sprintf( 'Service %1$d : %2$s', $vsc_i + 1, $vsc_service['titre'] ) ); ?>"<?php echo 0 === $vsc_i ? ' aria-current="true"' : ''; ?>></button>
		<?php endforeach; ?>
	</div>
</section>
