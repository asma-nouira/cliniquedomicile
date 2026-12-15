<?php
/**
 * Accueil : étapes du fonctionnement.
 *
 * Textes par défaut : inc/accueil/champs.php.
 *
 * @package vsc-theme
 */

$vsc = vsc_accueil_valeurs( 'fonctionnement', $args );
?>
<section class="fonctionnement">
	<div class="fonctionnement__contenu">
		<h2 class="fonctionnement__titre" data-anim><?php echo esc_html( $vsc['titre'] ); ?></h2>
		<?php vsc_accueil_bouton( $vsc['bouton'], $vsc['lien'], 'btn btn--blanc' ); ?>
		<ul class="fonctionnement__etapes">
			<?php foreach ( $vsc['etapes'] as $vsc_i => $vsc_etape ) : ?>
				<li class="etape" data-anim style="--i:<?php echo (int) $vsc_i; ?>">
					<div class="etape__tete">
						<span><?php echo esc_html( sprintf( 'Étape %02d', $vsc_i + 1 ) ); ?></span>
						<span class="etape__cercle" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $vsc_i + 1 ) ); ?></span>
					</div>
					<h3 class="etape__titre"><?php echo esc_html( $vsc_etape['title'] ); ?></h3>
					<p class="etape__texte"><?php echo esc_html( $vsc_etape['texte'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
