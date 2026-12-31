<?php
/**
 * AI Catalog at /.well-known/ai-catalog.json.
 *
 * A machine-readable list of the AI-facing resources this theme serves,
 * following the AI Catalog specification v0.9
 * (https://github.com/Agent-Card/ai-catalog). Only resources that really
 * exist are listed; the theme offers no agent or MCP server, so none is
 * declared.
 *
 * The rewrite rule lives in inc/rewrite.php.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the AI Catalog query var.
 *
 * @param array<string, string> $vars Registered query vars.
 * @return array<string, string>
 */
function ffn_ai_catalog_query_vars( array $vars ): array {
	$vars[] = 'ffn_ai_catalog';
	return $vars;
}
add_filter( 'query_vars', 'ffn_ai_catalog_query_vars' );

/**
 * Build the catalog document.
 *
 * Each entry's type is the media type its URL is actually served with.
 *
 * @return array<string, mixed>
 */
function ffn_ai_catalog(): array {
	$host  = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$name  = ffn_plain_text( (string) get_bloginfo( 'name' ) );
	$entry = static function ( string $id, string $type, string $url, string $title, string $description ) use ( $host ): array {
		return array(
			'identifier'  => 'urn:air:' . $host . ':' . $id,
			'type'        => $type,
			'url'         => esc_url_raw( $url ),
			'displayName' => $title,
			'description' => $description,
		);
	};

	$entries = array(
		$entry( 'llms-txt', 'text/plain', home_url( '/llms.txt' ), 'llms.txt', 'Directory of the public pages and posts, with links to their Markdown versions.' ),
		$entry( 'ai-txt', 'text/plain', home_url( '/ai.txt' ), 'ai.txt', 'AI usage policy of this site.' ),
		$entry( 'sitemap', 'application/xml', home_url( '/sitemap.xml' ), 'Sitemap', 'XML sitemap of all public URLs.' ),
	);

	// The .md companions exist per page; these two are the entry points.
	if ( (int) get_option( 'page_on_front' ) ) {
		$entries[] = $entry( 'home-markdown', 'text/markdown', untrailingslashit( ffn_home_url() ) . '.md', 'Homepage (Markdown)', 'Markdown version of the homepage. Every public page and post has one at its own URL plus .md, or at its regular URL with "Accept: text/markdown".' );
	}
	$posts_page = get_post( (int) get_option( 'page_for_posts' ) );
	if ( (int) get_option( 'page_for_posts' ) && $posts_page instanceof WP_Post && is_post_publicly_viewable( $posts_page ) ) {
		$entries[] = $entry( 'blog-markdown', 'text/markdown', ffn_markdown_url( $posts_page ), 'Blog index (Markdown)', 'List of all published posts, with links to their Markdown versions.' );
	}

	return array(
		'specVersion' => '0.9',
		'host'        => array(
			'displayName' => '' !== $name ? $name : $host,
			'identifier'  => $host,
		),
		'entries'     => $entries,
	);
}

/**
 * Serve /.well-known/ai-catalog.json.
 *
 * @return void
 */
function ffn_serve_ai_catalog(): void {
	if ( ! get_query_var( 'ffn_ai_catalog' ) ) {
		return;
	}

	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: application/ai-catalog+json' );
	header( 'X-Robots-Tag: noindex' );

	echo wp_json_encode( ffn_ai_catalog(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON response.
	exit;
}
add_action( 'template_redirect', 'ffn_serve_ai_catalog', 0 );
