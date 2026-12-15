<?php
/**
 * Accueil : carrousel de recrutement.
 *
 * Textes par défaut : inc/accueil/champs.php.
 *
 * @package vsc-theme
 */

$vsc = vsc_accueil_valeurs( 'recrutement', $args );
?>
<section class="recrutement" aria-roledescription="<?php esc_attr_e( 'carrousel', 'vsc-theme' ); ?>" aria-label="<?php esc_attr_e( 'Recrutement', 'vsc-theme' ); ?>" data-carrousel>
	<div class="recrutement__fenetre" data-anim>
		<div class="recrutement__piste">
			<?php foreach ( $vsc['diapos'] as $vsc_diapo ) : ?>
				<div class="recrutement__diapo">
					<p><strong><?php echo esc_html( $vsc_diapo['title'] ); ?>&nbsp;:</strong> <?php echo esc_html( $vsc_diapo['texte'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php vsc_accueil_bouton( $vsc['bouton'], $vsc['lien'], 'btn btn--vert' ); ?>
	<div class="points recrutement__points">
		<?php foreach ( $vsc['diapos'] as $vsc_i => $vsc_diapo ) : ?>
			<button type="button" aria-label="<?php echo esc_attr( sprintf( 'Diapo %1$d : %2$s', $vsc_i + 1, $vsc_diapo['title'] ) ); ?>"<?php echo 0 === $vsc_i ? ' aria-current="true"' : ''; ?>></button>
		<?php endforeach; ?>
	</div>
</section>
