<?php
/**
 * Accueil : partenaires. Sans logo choisi, l'emplacement reste gris comme dans la maquette.
 *
 * Textes par défaut : inc/accueil/champs.php.
 *
 * @package vsc-theme
 */

$vsc = vsc_accueil_valeurs( 'partenaires', $args );
$vsc_logos = array_filter( array_column( $vsc['logos'], 'image' ) );
?>
<section class="partenaires">
	<h2 class="partenaires__titre" data-anim><?php echo esc_html( $vsc['titre'] ); ?></h2>
	<ul<?php echo $vsc_logos ? '' : ' aria-hidden="true"'; ?>>
		<?php foreach ( $vsc['logos'] as $vsc_i => $vsc_partenaire ) : ?>
			<?php $vsc_logo = vsc_accueil_image_choisie( $vsc_partenaire['image'], 'medium', '160px', array( 'alt' => $vsc_partenaire['title'] ) ); ?>
			<li<?php echo $vsc_logo ? ' class="partenaires__logo"' : ''; ?> data-anim style="--i:<?php echo (int) $vsc_i; ?>"><?php echo $vsc_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
		<?php endforeach; ?>
	</ul>
</section>
