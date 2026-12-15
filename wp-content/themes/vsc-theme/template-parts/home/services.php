<?php
/**
 * Accueil : cartes de services (carrousel tactile sur mobile).
 *
 * Textes par défaut : inc/accueil/champs.php.
 *
 * @package vsc-theme
 */

$vsc = vsc_accueil_valeurs( 'services', $args );
?>
<section id="services" class="services">
	<h2 class="services__titre" data-anim><?php echo esc_html( $vsc['titre'] ); ?></h2>
	<div class="services__liste" role="group" aria-label="<?php esc_attr_e( 'Nos services', 'vsc-theme' ); ?>">
		<?php foreach ( $vsc['cartes'] as $vsc_i => $vsc_service ) : ?>
			<article class="service<?php echo $vsc_service['fonce'] ? ' service--fonce' : ''; ?>" data-anim style="--i:<?php echo (int) $vsc_i; ?>">
				<span class="service__numero"><?php echo esc_html( sprintf( 'Service %02d', $vsc_i + 1 ) ); ?></span>
				<h3 class="service__titre"><?php echo esc_html( $vsc_service['title'] ); ?></h3>
				<p class="service__texte"><?php echo esc_html( $vsc_service['texte'] ); ?></p>
				<?php vsc_accueil_bouton( $vsc['bouton'], $vsc_service['lien'], 'btn btn--bas ' . ( $vsc_service['fonce'] ? 'btn--blanc' : 'btn--vert' ), $vsc['bouton'] . ' : ' . $vsc_service['title'] ); ?>
			</article>
		<?php endforeach; ?>
	</div>
	<div class="points services__points">
		<?php foreach ( $vsc['cartes'] as $vsc_i => $vsc_service ) : ?>
			<button type="button" aria-label="<?php echo esc_attr( sprintf( 'Service %1$d : %2$s', $vsc_i + 1, $vsc_service['title'] ) ); ?>"<?php echo 0 === $vsc_i ? ' aria-current="true"' : ''; ?>></button>
		<?php endforeach; ?>
	</div>
</section>
