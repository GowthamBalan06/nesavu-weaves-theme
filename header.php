<?php
/**
 * Site header.
 *
 * Edit texts in Appearance → Customize → Theme Options → Header,
 * and the navigation in Appearance → Menus (location "Primary Menu").
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'bg-surface text-on-surface antialiased font-body-md text-body-md selection:bg-primary-fixed selection:text-primary' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:bg-primary-container focus:text-on-primary focus:px-4 focus:py-2 focus:rounded" href="#primary"><?php esc_html_e( 'Skip to content', 'nesavu-weaves' ); ?></a>

<?php
if ( mh_opt( 'topbar_enable' ) ) {
	get_template_part( 'template-parts/header/topbar' );
}
?>

<header id="mh-header" class="mh-header w-full z-50" data-sticky="<?php echo mh_opt( 'header_sticky' ) ? '1' : '0'; ?>">
	<?php get_template_part( 'template-parts/header/desktop' ); ?>
</header>

<?php
get_template_part( 'template-parts/header/search-overlay' );
get_template_part( 'template-parts/header/mobile-drawer' );
if ( mh_opt( 'mini_cart' ) && function_exists( 'WC' ) ) {
	get_template_part( 'template-parts/header/mini-cart' );
}
?>

<main id="primary" class="mh-main">
