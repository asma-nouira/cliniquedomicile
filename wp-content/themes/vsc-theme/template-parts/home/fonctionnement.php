<?php
/**
 * Accueil : étapes du fonctionnement.
 *
 * @package vsc-theme
 */

$vsc_etapes = array(
	__( 'Premier contact', 'vsc-theme' )            => __( 'Un simple appel suffit pour discuter de votre situation. Pour la majorité de nos services, aucune référence médicale n\'est requise pour entamer les démarches.', 'vsc-theme' ),
	__( 'Évaluation des besoins', 'vsc-theme' )     => __( 'Par téléphone ou à domicile, une première évaluation permet de comprendre votre situation et celle de votre proche.', 'vsc-theme' ),
	__( 'Plan de soins personnalisé', 'vsc-theme' ) => __( 'Nous élaborons un plan de soins sur mesure et assignons la personne la mieux adaptée à votre situation.', 'vsc-theme' ),
	__( 'Accompagnement et suivi', 'vsc-theme' )    => __( 'Vous gardez un point de contact stable, et nous ajustons les services selon l\'évolution de la situation.', 'vsc-theme' ),
);
$vsc_i      = 0;
?>
<section class="fonctionnement">
	<div class="fonctionnement__contenu">
		<h2 class="fonctionnement__titre" data-anim><?php esc_html_e( 'Notre fonctionnement est simple', 'vsc-theme' ); ?></h2>
		<a class="btn btn--blanc" href="<?php echo esc_url( vsc_theme_lien( 'contact' ) ); ?>"><?php esc_html_e( 'Contactez-nous', 'vsc-theme' ); ?></a>
		<ul class="fonctionnement__etapes">
			<?php foreach ( $vsc_etapes as $vsc_titre => $vsc_texte ) : ?>
				<li class="etape" data-anim style="--i:<?php echo (int) $vsc_i++; ?>">
					<div class="etape__tete">
						<span><?php echo esc_html( sprintf( 'Étape %02d', $vsc_i ) ); ?></span>
						<span class="etape__cercle" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $vsc_i ) ); ?></span>
					</div>
					<h3 class="etape__titre"><?php echo esc_html( $vsc_titre ); ?></h3>
					<p class="etape__texte"><?php echo esc_html( $vsc_texte ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
