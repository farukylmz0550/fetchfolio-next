<?php
/**
 * Front-end asset registration.
 *
 * Styles are split by responsibility and loaded in dependency order:
 * base (variables/reset) -> layout (structure) -> terminal (components).
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue front-end styles.
 *
 * @return void
 */
function ffn_enqueue_assets(): void {
	wp_enqueue_style( 'ffn-base', get_theme_file_uri( '/css/base.css' ), array(), FETCHFOLIO_NEXT_VERSION );
	wp_enqueue_style( 'ffn-layout', get_theme_file_uri( '/css/layout.css' ), array( 'ffn-base' ), FETCHFOLIO_NEXT_VERSION );
	wp_enqueue_style( 'ffn-terminal', get_theme_file_uri( '/css/terminal.css' ), array( 'ffn-layout' ), FETCHFOLIO_NEXT_VERSION );
	wp_enqueue_style( 'ffn-style', get_stylesheet_uri(), array( 'ffn-terminal' ), FETCHFOLIO_NEXT_VERSION );

	wp_enqueue_script(
		'ffn-preferences',
		get_theme_file_uri( '/assets/js/preferences.js' ),
		array(),
		FETCHFOLIO_NEXT_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ffn_enqueue_assets' );
