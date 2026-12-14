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

	<?php $vsc_favicon = get_template_directory_uri() . '/images/favicon'; ?>
	<link rel="icon" href="<?php echo esc_url( $vsc_favicon . '/favicon.ico' ); ?>" sizes="48x48">
	<link rel="icon" href="<?php echo esc_url( $vsc_favicon . '/favicon.svg' ); ?>" type="image/svg+xml">
	<link rel="icon" href="<?php echo esc_url( $vsc_favicon . '/favicon-32x32.png' ); ?>" type="image/png" sizes="32x32">
	<link rel="icon" href="<?php echo esc_url( $vsc_favicon . '/favicon-16x16.png' ); ?>" type="image/png" sizes="16x16">
	<link rel="apple-touch-icon" href="<?php echo esc_url( $vsc_favicon . '/apple-touch-icon.png' ); ?>" sizes="180x180">
	<link rel="manifest" href="<?php echo esc_url( $vsc_favicon . '/site.webmanifest' ); ?>">
	<meta name="theme-color" content="#004E38">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<div id="page" class="site">

	<header id="masthead" class="site-header">
		<div class="site-branding">
			<?php
			the_custom_logo();
				?>	
		</div><!-- .site-branding -->

		<nav id="site-navigation" class="main-navigation">
			<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Primary Menu', 'vsc-theme' ); ?></button>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'menu-1',
				'menu_id'        => 'primary-menu',
			) );
			?>
		</nav><!-- #site-navigation -->
	</header><!-- #masthead -->

	<div id="content" class="site-content">
