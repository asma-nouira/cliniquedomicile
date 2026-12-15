<?php
/**
 * Accueil : carrousel de recrutement.
 *
 * Textes : document « Homepage finale approuvée », section « Bulles de l'équipe ».
 *
 * @package vsc-theme
 */

$vsc_diapos = array(
	array(
		'poste' => __( 'Personnel infirmier', 'vsc-theme' ),
		'texte' => __( 'Évalue la situation de santé et réalise les soins techniques', 'vsc-theme' ),
	),
	array(
		'poste' => __( 'Personnel infirmier auxiliaire', 'vsc-theme' ),
		'texte' => __( 'Intervient selon le plan de soins', 'vsc-theme' ),
	),
	array(
		'poste' => __( 'Personnel préposé aux bénéficiaires', 'vsc-theme' ),
		'texte' => __( 'Accompagne dans l’hygiène, les repas, les déplacements', 'vsc-theme' ),
	),
	array(
		'poste' => __( 'Aides à domicile', 'vsc-theme' ),
		'texte' => __( 'Compagnie, soutien social et préparation des repas', 'vsc-theme' ),
	),
	array(
		'poste' => __( 'Professionnels de la santé et des services sociaux', 'vsc-theme' ),
		'texte' => __( 'Travail social, physiothérapie, ergothérapie, nutrition, psychologie, soins des pieds', 'vsc-theme' ),
	),
);
?>
<section class="recrutement" aria-roledescription="<?php esc_attr_e( 'carrousel', 'vsc-theme' ); ?>" aria-label="<?php esc_attr_e( 'Recrutement', 'vsc-theme' ); ?>" data-carrousel>
	<div class="recrutement__fenetre" data-anim>
		<div class="recrutement__piste">
			<?php foreach ( $vsc_diapos as $vsc_diapo ) : ?>
				<div class="recrutement__diapo">
					<p><strong><?php echo esc_html( $vsc_diapo['poste'] ); ?>&nbsp;:</strong> <?php echo esc_html( $vsc_diapo['texte'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<a class="btn btn--vert" href="<?php echo esc_url( vsc_theme_lien( 'carrieres' ) ); ?>"><?php esc_html_e( 'Joignez notre équipe', 'vsc-theme' ); ?></a>
	<div class="points recrutement__points">
		<?php foreach ( $vsc_diapos as $vsc_i => $vsc_diapo ) : ?>
			<button type="button" aria-label="<?php echo esc_attr( sprintf( 'Diapo %1$d : %2$s', $vsc_i + 1, $vsc_diapo['poste'] ) ); ?>"<?php echo 0 === $vsc_i ? ' aria-current="true"' : ''; ?>></button>
		<?php endforeach; ?>
	</div>
</section>
