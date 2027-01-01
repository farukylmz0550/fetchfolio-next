<?php
/**
 * AI Catalog at /.well-known/ai-catalog.json.
 *
 * A machine-readable list of the AI-facing resources this theme serves,
 * following the AI Catalog specification v0.9
 * (https://github.com/Agent-Card/ai-catalog). Only resources that really
 * exist are listed. The theme ships no MCP server; when the site runs one
 * at /mcp (for example a Cloudflare Worker), its Server Card is detected
 * and listed.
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
 * Whether the site really serves an MCP Server Card at /mcp/server-card.
 *
 * The card is requested over HTTP because the MCP server runs outside
 * WordPress. The result is cached: an hour when found, ten minutes when
 * not, so a new server shows up soon. A host that cannot reach its own
 * public address can answer through the filter instead.
 *
 * @return bool
 */
function ffn_mcp_server_card_available(): bool {
	/**
	 * Filters the MCP Server Card detection.
	 *
	 * @param bool|null $available True or false skips the request; null checks the URL.
	 */
	$override = apply_filters( 'ffn_mcp_server_card_available', null );
	if ( null !== $override ) {
		return (bool) $override;
	}

	$cached = get_transient( 'ffn_mcp_server_card' );
	if ( false !== $cached ) {
		return 'yes' === $cached;
	}

	$response  = wp_remote_get(
		home_url( '/mcp/server-card' ),
		array(
			'timeout'             => 3,
			'redirection'         => 0,
			'limit_response_size' => 64 * KB_IN_BYTES,
			'headers'             => array( 'Accept' => 'application/mcp-server-card+json' ),
		)
	);
	$available = false;
	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
		$type      = explode( ';', (string) wp_remote_retrieve_header( $response, 'content-type' ) )[0];
		$card      = json_decode( wp_remote_retrieve_body( $response ), true );
		$available = 'application/mcp-server-card+json' === strtolower( trim( $type ) )
			&& is_array( $card ) && ! empty( $card['name'] );
	}

	set_transient( 'ffn_mcp_server_card', $available ? 'yes' : 'no', $available ? HOUR_IN_SECONDS : 10 * MINUTE_IN_SECONDS );

	return $available;
}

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

	if ( ffn_mcp_server_card_available() ) {
		$entries[] = $entry( 'mcp-server', 'application/mcp-server-card+json', home_url( '/mcp/server-card' ), 'MCP server', 'Server Card of the MCP server that gives read access to the public content of this site.' );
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

	ffn_json_document_response( ffn_ai_catalog(), 'application/ai-catalog+json' );
}
add_action( 'template_redirect', 'ffn_serve_ai_catalog', 0 );
