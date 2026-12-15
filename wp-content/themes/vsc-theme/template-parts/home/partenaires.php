<?php
/**
 * Accueil : partenaires. Logos à venir : 5 emplacements gris comme dans la maquette.
 *
 * @package vsc-theme
 */

?>
<section class="partenaires">
	<h2 class="partenaires__titre" data-anim><?php esc_html_e( 'Nos partenaires', 'vsc-theme' ); ?></h2>
	<ul aria-hidden="true">
		<?php for ( $vsc_i = 0; $vsc_i < 5; $vsc_i++ ) : ?>
			<li data-anim style="--i:<?php echo (int) $vsc_i; ?>"></li>
		<?php endfor; ?>
	</ul>
</section>
