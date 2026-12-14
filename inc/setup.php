<?php
/**
 * Theme setup: supports, menus, and content width.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and navigation menus.
 *
 * @return void
 */
function ffn_setup(): void {
	load_theme_textdomain( 'fetchfolio-next', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Terminal sections', 'fetchfolio-next' ),
		)
	);
}
add_action( 'after_setup_theme', 'ffn_setup' );

/**
 * Set the content width used for media embeds.
 *
 * @return void
 */
function ffn_content_width(): void {
	$GLOBALS['content_width'] = apply_filters( 'ffn_content_width', 800 );
}
add_action( 'after_setup_theme', 'ffn_content_width', 0 );
