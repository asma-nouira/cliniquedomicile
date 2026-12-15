<?php
/**
 * Accueil : bande défilante. La liste est doublée pour boucler sans saut.
 *
 * Textes par défaut : inc/accueil/champs.php.
 *
 * @package vsc-theme
 */

$vsc = vsc_accueil_valeurs( 'bande', $args );
?>
<div class="bande">
	<div class="bande__piste">
		<?php for ( $vsc_copie = 0; $vsc_copie < 2; $vsc_copie++ ) : ?>
			<ul<?php echo $vsc_copie ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( $vsc['mots'] as $vsc_mot ) : ?>
					<li><?php echo esc_html( $vsc_mot['title'] ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endfor; ?>
	</div>
</div>
