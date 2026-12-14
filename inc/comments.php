<?php
/**
 * Comment behavior toggle.
 *
 * Comments on posts can be enabled or disabled from the theme settings
 * screen. Pages keep WordPress's own comment setting.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the theme allows comments on blog posts.
 *
 * @return bool
 */
function ffn_comments_enabled(): bool {
	$settings = ffn_get_option( 'settings' );
	return ! isset( $settings['comments_enabled'] ) || (bool) $settings['comments_enabled'];
}

/**
 * Apply the theme comment toggle to posts.
 *
 * @param bool $open    Whether comments are open.
 * @param int  $post_id Post ID.
 * @return bool
 */
function ffn_filter_comments_open( $open, $post_id ) {
	if ( 'post' !== get_post_type( $post_id ) ) {
		return $open;
	}
	return ffn_comments_enabled();
}
add_filter( 'comments_open', 'ffn_filter_comments_open', 10, 2 );
