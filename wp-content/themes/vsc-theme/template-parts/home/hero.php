<?php
/**
 * Accueil : hero et citation.
 *
 * @package vsc-theme
 */

$vsc_base = get_template_directory_uri() . '/images/accueil/';
?>
<section class="hero">
	<div class="hero__image">
		<picture>
			<source media="(max-width: 767px)" type="image/webp" sizes="100vw" srcset="<?php echo esc_url( $vsc_base . 'hero-mobile-390.webp' ); ?> 390w, <?php echo esc_url( $vsc_base . 'hero-mobile-780.webp' ); ?> 780w, <?php echo esc_url( $vsc_base . 'hero-mobile-1170.webp' ); ?> 1170w">
			<img src="<?php echo esc_url( $vsc_base . 'hero-1920.webp' ); ?>" srcset="<?php echo esc_url( $vsc_base . 'hero-1280.webp' ); ?> 1280w, <?php echo esc_url( $vsc_base . 'hero-1920.webp' ); ?> 1920w, <?php echo esc_url( $vsc_base . 'hero-2880.webp' ); ?> 2880w" sizes="100vw" width="1920" height="960" alt="<?php esc_attr_e( 'Une professionnelle de la santé souriante, stéthoscope au cou, discute avec une dame.', 'vsc-theme' ); ?>" fetchpriority="high">
		</picture>
	</div>

	<div class="hero__contenu">
		<h1 class="hero__titre"><?php esc_html_e( 'Soins à domicile – grande région de Montréal et ailleurs au Québec', 'vsc-theme' ); ?></h1>
		<div class="hero__actions">
			<a class="btn btn--blanc" href="<?php echo esc_url( vsc_theme_lien( 'services' ) ); ?>"><?php esc_html_e( 'Découvrez nos services', 'vsc-theme' ); ?></a>
			<a class="hero__fleche" href="#citation" aria-label="<?php esc_attr_e( 'Aller à la section suivante', 'vsc-theme' ); ?>">
				<svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.33" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 6.57v18.86M7.51 16.94 16 25.43l8.49-8.49"/></svg>
			</a>
		</div>
	</div>
</section>

<section id="citation" class="citation">
	<p data-anim><?php esc_html_e( 'Unir les expertises autour de vous et de vos proches, pour des soins coordonnés et évolutifs, là où vous êtes, à toute étape de votre vie', 'vsc-theme' ); ?></p>
</section>
