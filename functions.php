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
 * Serve theme updates from GitHub releases.
 */
require_once __DIR__ . '/inc/class-dw-theme-updater.php';
new DW_Theme_Updater( basename( __DIR__ ) );
