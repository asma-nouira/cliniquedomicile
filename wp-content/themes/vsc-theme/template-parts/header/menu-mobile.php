<?php
/**
 * Menu plein écran (mobile et tablette).
 *
 * @package vsc-theme
 */

?>
<div id="menu-mobile" class="menu-mobile" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'vsc-theme' ); ?>" inert>
	<div class="menu-mobile__entete">
		<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-blanc.svg' ); ?>" width="123" height="44" alt="<?php esc_attr_e( 'Clinique à domicile', 'vsc-theme' ); ?>">
		<button class="menu-mobile__fermer" type="button">
			<span class="menu-mobile__x" aria-hidden="true"></span>
			<?php esc_html_e( 'Fermer', 'vsc-theme' ); ?>
		</button>
	</div>

	<nav class="menu-mobile__nav" aria-label="<?php esc_attr_e( 'Menu mobile', 'vsc-theme' ); ?>">
		<?php
		wp_nav_menu( array(
			'theme_location' => 'menu-1',
			'menu_id'        => 'mobile-menu',
			'container'      => false,
			'depth'          => 1,
			'fallback_cb'    => 'vsc_theme_menu_defaut',
		) );
		?>
	</nav>

	<div class="menu-mobile__actions">
		<a class="btn btn--or" href="<?php echo esc_url( VSC_THEME_TEL_LIEN, array( 'tel' ) ); ?>"><?php echo esc_html( 'Appeler : ' . VSC_THEME_TEL ); ?></a>
		<a class="btn btn--blanc" href="<?php echo esc_url( vsc_theme_lien( 'contact' ) ); ?>"><?php esc_html_e( 'Contactez-nous', 'vsc-theme' ); ?></a>
	</div>

	<div class="menu-mobile__espaces">
		<a href="<?php echo esc_url( vsc_theme_lien( 'espace-client' ) ); ?>"><?php esc_html_e( 'Espace client', 'vsc-theme' ); ?></a>
		<span aria-hidden="true">·</span>
		<a href="<?php echo esc_url( vsc_theme_lien( 'espace-employe' ) ); ?>"><?php esc_html_e( 'Espace employé', 'vsc-theme' ); ?></a>
	</div>

	<p class="menu-mobile__signature"><?php esc_html_e( 'Soins à domicile – grande région de Montréal et ailleurs au Québec', 'vsc-theme' ); ?></p>
</div>
