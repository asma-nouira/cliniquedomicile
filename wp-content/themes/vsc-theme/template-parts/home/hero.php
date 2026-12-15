<?php
/**
 * Accueil : hero et citation.
 *
 * Textes par défaut : inc/accueil/champs.php.
 *
 * @package vsc-theme
 */

$vsc = vsc_accueil_valeurs( 'hero', $args );
$vsc_base = get_template_directory_uri() . '/images/accueil/';
?>
<section class="hero">
	<div class="hero__image">
		<?php
		$vsc_photo  = vsc_accueil_image_choisie( $vsc['image'], 'full', '100vw', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) );
		$vsc_mobile = vsc_accueil_srcset( $vsc['image_mobile'] );
		?>
		<picture>
			<?php if ( $vsc_mobile ) : ?>
			<source media="(max-width: 767px)" sizes="100vw" srcset="<?php echo esc_attr( $vsc_mobile ); ?>">
			<?php else : ?>
			<source media="(max-width: 767px)" type="image/webp" sizes="100vw" srcset="<?php echo esc_url( $vsc_base . 'professionnelle-sante-souriante-mobile-390.webp' ); ?> 390w, <?php echo esc_url( $vsc_base . 'professionnelle-sante-souriante-mobile-780.webp' ); ?> 780w, <?php echo esc_url( $vsc_base . 'professionnelle-sante-souriante-mobile-1170.webp' ); ?> 1170w">
			<?php endif; ?>
			<?php if ( $vsc_photo ) : ?>
				<?php echo $vsc_photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php else : ?>
			<img src="<?php echo esc_url( $vsc_base . 'professionnelle-sante-discute-avec-dame-1920.webp' ); ?>" srcset="<?php echo esc_url( $vsc_base . 'professionnelle-sante-discute-avec-dame-1280.webp' ); ?> 1280w, <?php echo esc_url( $vsc_base . 'professionnelle-sante-discute-avec-dame-1920.webp' ); ?> 1920w, <?php echo esc_url( $vsc_base . 'professionnelle-sante-discute-avec-dame-2880.webp' ); ?> 2880w" sizes="100vw" width="1920" height="960" alt="<?php echo esc_attr( vsc_accueil_images()['professionnelle-sante-discute-avec-dame']['alt'] ); ?>" fetchpriority="high">
			<?php endif; ?>
		</picture>
	</div>

	<div class="hero__contenu">
		<h1 class="hero__titre"><?php echo esc_html( $vsc['titre'] ); ?></h1>
		<div class="hero__actions">
			<?php vsc_accueil_bouton( $vsc['bouton'], $vsc['lien'], 'btn btn--blanc' ); ?>
			<a class="hero__fleche" href="#citation" aria-label="<?php esc_attr_e( 'Aller à la section suivante', 'vsc-theme' ); ?>">
				<svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.33" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 6.57v18.86M7.51 16.94 16 25.43l8.49-8.49"/></svg>
			</a>
		</div>
	</div>
</section>

<section id="citation" class="citation">
	<p data-anim><?php echo esc_html( $vsc['citation'] ); ?></p>
</section>
