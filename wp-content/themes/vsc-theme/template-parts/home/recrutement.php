<?php
/**
 * Accueil : carrousel de recrutement.
 *
 * La maquette prévoit 5 diapos, mais seule la première est rédigée. Il suffit de
 * remplir les suivantes ici : leur point de navigation s'active automatiquement.
 *
 * @package vsc-theme
 */

$vsc_diapos = array(
	array(
		'poste' => __( 'Personnel infirmier :', 'vsc-theme' ),
		'texte' => __( 'évalue la situation de santé et réalise les soins techniques', 'vsc-theme' ),
	),
	null,
	null,
	null,
	null,
);
?>
<section class="recrutement" aria-roledescription="<?php esc_attr_e( 'carrousel', 'vsc-theme' ); ?>" aria-label="<?php esc_attr_e( 'Recrutement', 'vsc-theme' ); ?>" data-carrousel>
	<div class="recrutement__fenetre" data-anim>
		<div class="recrutement__piste">
			<?php foreach ( array_filter( $vsc_diapos ) as $vsc_diapo ) : ?>
				<div class="recrutement__diapo">
					<p><strong><?php echo esc_html( $vsc_diapo['poste'] ); ?></strong> <?php echo esc_html( $vsc_diapo['texte'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<a class="btn btn--vert" href="<?php echo esc_url( vsc_theme_lien( 'carrieres' ) ); ?>"><?php esc_html_e( 'Joignez notre équipe', 'vsc-theme' ); ?></a>
	<div class="recrutement__points">
		<?php foreach ( $vsc_diapos as $vsc_i => $vsc_diapo ) : ?>
			<button type="button" aria-label="<?php echo esc_attr( sprintf( 'Diapo %d', $vsc_i + 1 ) ); ?>"<?php echo 0 === $vsc_i ? ' aria-current="true"' : ''; ?><?php disabled( ! $vsc_diapo ); ?>></button>
		<?php endforeach; ?>
	</div>
</section>
