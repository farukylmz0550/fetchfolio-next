<?php
/**
 * Rewrite rules and permalink structure.
 *
 * Blog posts are served from /blog/<slug>. Markdown companion URLs
 * (/about.md, /blog/example-post.md) are registered here and served by the
 * markdown module added in the URL/Markdown phase.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme rewrite rules.
 *
 * @return void
 */
function ffn_add_rewrite_rules(): void {
	// Blog posts at /blog/<slug>; pages keep their own slugs.
	add_rewrite_rule( '^blog/([^/]+)/?$', 'index.php?name=$matches[1]', 'top' );
}
add_action( 'init', 'ffn_add_rewrite_rules' );

/**
 * Build /blog/<slug> permalinks for posts.
 *
 * @param string  $permalink Original permalink.
 * @param WP_Post $post      Post object.
 * @param bool    $leavename Whether to keep the post name placeholder.
 * @param bool    $sample    Whether this is a sample permalink.
 * @return string
 */
function ffn_blog_post_permalink( string $permalink, $post, bool $leavename = false, bool $sample = false ): string {
	if ( 'post' !== $post->post_type ) {
		return $permalink;
	}
	$slug = $leavename ? '%postname%' : $post->post_name;
	return home_url( '/blog/' . $slug );
}
add_filter( 'post_link', 'ffn_blog_post_permalink', 10, 4 );

/**
 * Keep /blog/<slug> free of a trailing slash in canonical redirects.
 *
 * @param string $redirect_url   Canonical redirect target.
 * @param string $requested_url  Requested URL.
 * @return string|false
 */
function ffn_blog_canonical_no_trailing_slash( $redirect_url, $requested_url ) {
	$path = (string) wp_parse_url( $requested_url, PHP_URL_PATH );
	if ( ! preg_match( '#^/blog/[^/]+/?$#', $path ) ) {
		return $redirect_url;
	}
	return substr( $path, -1 ) === '/' ? untrailingslashit( $redirect_url ) : false;
}
add_filter( 'redirect_canonical', 'ffn_blog_canonical_no_trailing_slash', 10, 2 );

/**
 * Flush rewrite rules once after theme activation.
 *
 * @return void
 */
function ffn_flush_rewrite_rules_on_activation(): void {
	ffn_add_rewrite_rules();
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'ffn_flush_rewrite_rules_on_activation' );
