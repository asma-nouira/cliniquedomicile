<?php
/**
 * Accueil : bande défilante. La liste est doublée pour boucler sans saut.
 *
 * @package vsc-theme
 */

$vsc_mots = array(
	'SOINS INFIRMIERS À DOMICILE',
	'SOUTIEN À L’AUTONOMIE',
	'PAS DE RÉFÉRENCE MÉDICALE REQUISE POUR LA MAJORITÉ DES SERVICES',
	'GRANDE RÉGION DE MONTRÉAL ET AILLEURS AU QUÉBEC',
);
?>
<div class="bande">
	<div class="bande__piste">
		<?php for ( $vsc_copie = 0; $vsc_copie < 2; $vsc_copie++ ) : ?>
			<ul<?php echo $vsc_copie ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( $vsc_mots as $vsc_mot ) : ?>
					<li><?php echo esc_html( $vsc_mot ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endfor; ?>
	</div>
</div>
