<?php
/**
 * DigiWatts theme functions.
 *
 * @package dw-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the theme stylesheet on the front end and in the editor.
 */
function dw_theme_setup() {
	add_theme_support( 'wp-block-styles' );
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'dw_theme_setup' );

/**
 * Enqueue the theme stylesheet.
 */
function dw_theme_enqueue_styles() {
	wp_enqueue_style(
		'dw-theme',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'dw_theme_enqueue_styles' );

/**
 * Register a pattern category for the theme's sections.
 */
function dw_theme_pattern_categories() {
	register_block_pattern_category(
		'dw-theme',
		array( 'label' => __( 'DigiWatts', 'dw-theme' ) )
	);
}
add_action( 'init', 'dw_theme_pattern_categories' );

/**
 * Style wp-login.php to match the theme.
 *
 * Block themes don't load on the login screen, so this prints the theme.json
 * preset variables itself and points the logo at the site logo, if one is set.
 */
function dw_theme_login_styles() {
	wp_enqueue_style(
		'dw-theme-login',
		get_theme_file_uri( 'assets/css/login.css' ),
		array( 'login' ),
		wp_get_theme()->get( 'Version' )
	);

	$inline = wp_get_global_stylesheet( array( 'variables' ) );

	$logo_url = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'thumbnail' );
	if ( $logo_url ) {
		$inline .= sprintf( '.login{--dw-login-logo:url("%s");}', esc_url_raw( $logo_url ) );
	}

	wp_add_inline_style( 'dw-theme-login', $inline );
}
add_action( 'login_enqueue_scripts', 'dw_theme_login_styles' );

/**
 * Flag the login body when there's a site logo to show beside the site name.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function dw_theme_login_body_class( $classes ) {
	if ( get_theme_mod( 'custom_logo' ) ) {
		$classes[] = 'dw-has-logo';
	}
	return $classes;
}
add_filter( 'login_body_class', 'dw_theme_login_body_class' );

/**
 * Link the login logo to this site, not wordpress.org.
 *
 * @return string
 */
function dw_theme_login_headerurl() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'dw_theme_login_headerurl' );

/**
 * Show the site name as the login heading.
 *
 * @return string
 */
function dw_theme_login_headertext() {
	return get_bloginfo( 'name', 'display' );
}
add_filter( 'login_headertext', 'dw_theme_login_headertext' );

/**
 * Serve theme updates from GitHub releases.
 */
require_once __DIR__ . '/inc/class-dw-theme-updater.php';
new DW_Theme_Updater( basename( __DIR__ ) );
