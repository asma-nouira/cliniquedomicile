<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package vsc-theme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php if ( ! has_site_icon() ) : // Sinon, WordPress affiche l'icône choisie dans Personnaliser. ?>
	<?php $vsc_favicon = get_template_directory_uri() . '/images/favicon'; ?>
	<link rel="icon" href="<?php echo esc_url( $vsc_favicon . '/favicon.ico' ); ?>" sizes="48x48">
	<link rel="icon" href="<?php echo esc_url( $vsc_favicon . '/favicon.svg' ); ?>" type="image/svg+xml">
	<link rel="icon" href="<?php echo esc_url( $vsc_favicon . '/favicon-32x32.png' ); ?>" type="image/png" sizes="32x32">
	<link rel="icon" href="<?php echo esc_url( $vsc_favicon . '/favicon-16x16.png' ); ?>" type="image/png" sizes="16x16">
	<link rel="apple-touch-icon" href="<?php echo esc_url( $vsc_favicon . '/apple-touch-icon.png' ); ?>" sizes="180x180">
	<link rel="manifest" href="<?php echo esc_url( $vsc_favicon . '/site.webmanifest' ); ?>">
	<?php endif; ?>
	<meta name="theme-color" content="#004E38">
	<script>document.documentElement.classList.add('js');</script>

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">

	<header id="masthead" class="site-header">
		<div class="site-header__barre">
			<a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<picture>
					<source media="(max-width: 1199px)" srcset="<?php echo esc_url( vsc_theme_logo( 'blanc' ) ); ?>">
					<img src="<?php echo esc_url( vsc_theme_logo( 'couleur' ) ); ?>" width="278" height="100" alt="<?php esc_attr_e( 'Clinique à domicile – accueil', 'vsc-theme' ); ?>">
				</picture>
			</a>

			<div class="site-header__liens">
				<div class="site-header__espaces">
					<a href="<?php echo esc_url( vsc_theme_lien( 'espace-client' ) ); ?>"><?php esc_html_e( 'Espace client', 'vsc-theme' ); ?></a>
					<a href="<?php echo esc_url( vsc_theme_lien( 'espace-employe' ) ); ?>"><?php esc_html_e( 'Espace employé', 'vsc-theme' ); ?></a>
				</div>
				<nav class="nav-principale" aria-label="<?php esc_attr_e( 'Menu principal', 'vsc-theme' ); ?>">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 'vsc_theme_menu_defaut',
					) );
					?>
				</nav>
			</div>

			<a class="btn btn--or btn--bas" href="<?php echo esc_url( VSC_THEME_TEL_LIEN, array( 'tel' ) ); ?>"><?php echo esc_html( VSC_THEME_TEL ); ?></a>
			<a class="btn btn--vert btn--bas" href="<?php echo esc_url( vsc_theme_lien( 'contact' ) ); ?>"><?php esc_html_e( 'Contactez-nous', 'vsc-theme' ); ?></a>

			<button class="menu-toggle" type="button" aria-controls="menu-mobile" aria-expanded="false">
				<span class="menu-toggle__icone" aria-hidden="true"></span>
				<?php esc_html_e( 'Menu', 'vsc-theme' ); ?>
			</button>
		</div>
	</header><!-- #masthead -->

	<?php get_template_part( 'template-parts/header/menu-mobile' ); ?>

	<div id="content" class="site-content">
