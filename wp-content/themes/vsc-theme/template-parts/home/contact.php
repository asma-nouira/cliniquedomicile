<?php
/**
 * Accueil : appel à l'action.
 *
 * Textes par défaut : inc/accueil/champs.php.
 *
 * @package vsc-theme
 */

$vsc = vsc_accueil_valeurs( 'contact', $args );
?>
<section id="contact" class="contact">
	<h2 class="contact__titre" data-anim><span><?php echo esc_html( $vsc['titre_1'] ); ?></span> <?php echo esc_html( $vsc['titre_2'] ); ?></h2>
	<p class="contact__texte" data-anim><?php echo esc_html( $vsc['texte'] ); ?></p>
	<div class="contact__actions" data-anim>
		<?php vsc_accueil_bouton( $vsc['bouton'], $vsc['lien'], 'btn btn--vert' ); ?>
		<?php if ( $vsc['telephone'] ) : ?>
			<a class="btn btn--blanc" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $vsc['telephone'] ), array( 'tel' ) ); ?>"><?php echo esc_html( 'Appeler : ' . $vsc['telephone'] ); ?></a>
		<?php endif; ?>
	</div>
</section>
