<?php
/**
 * Comment feature disable.
 *
 * The theme ships without a comment template, comment form, or settings
 * toggle. While the theme is active, comments and pings stay closed,
 * comment feeds answer 404, and the comment REST routes are removed so
 * comments cannot be read or written through wp-json. Existing comment
 * rows stay in the database; switching themes restores core behavior.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Close comments and pings on every post and page.
 *
 * @param bool $open Whether comments are open.
 * @return bool Always false: the theme has no comment UI.
 */
function ffn_comments_closed( $open ) {
	return false;
}
add_filter( 'comments_open', 'ffn_comments_closed' );
add_filter( 'pings_open', 'ffn_comments_closed' );

/**
 * Disable the site-wide and per-post comment feeds.
 *
 * Comment feeds (/comments/feed/, /blog/<slug>/feed/) are answered with a
 * 404 before the feed handler runs; the regular posts feed is unaffected.
 *
 * @return void
 */
function ffn_block_comment_feeds(): void {
	if ( is_comment_feed() ) {
		status_header( 404 );
		nocache_headers();
		exit;
	}
}
add_action( 'template_redirect', 'ffn_block_comment_feeds', 1 );

/**
 * Remove the comment REST routes (list, create, edit) from wp-json.
 *
 * @param array<string, mixed> $endpoints Registered REST endpoints.
 * @return array<string, mixed>
 */
function ffn_disable_comment_rest_routes( array $endpoints ): array {
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( preg_match( '#^/wp/v2/comments#', $route ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'ffn_disable_comment_rest_routes' );
