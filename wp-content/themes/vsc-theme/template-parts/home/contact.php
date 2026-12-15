<?php
/**
 * Accueil : appel à l'action.
 *
 * @package vsc-theme
 */

?>
<section id="contact" class="contact">
	<h2 class="contact__titre" data-anim><span><?php esc_html_e( 'Une question ?', 'vsc-theme' ); ?></span> <?php esc_html_e( 'Un proche à accompagner ?', 'vsc-theme' ); ?></h2>
	<p class="contact__texte" data-anim><?php esc_html_e( 'Contactez-nous dès aujourd’hui pour discuter de vos besoins en soins à domicile dans la grande région de Montréal, sans engagement.', 'vsc-theme' ); ?></p>
	<div class="contact__actions" data-anim>
		<a class="btn btn--vert" href="<?php echo esc_url( vsc_theme_lien( 'contact' ) ); ?>"><?php esc_html_e( 'Contactez-nous', 'vsc-theme' ); ?></a>
		<a class="btn btn--blanc" href="<?php echo esc_url( VSC_THEME_TEL_LIEN, array( 'tel' ) ); ?>"><?php echo esc_html( 'Appeler : ' . VSC_THEME_TEL ); ?></a>
	</div>
</section>
