<?php
/**
 * Technical text files: robots.txt, ai.txt, llms.txt.
 *
 * - robots.txt is WordPress's virtual file, rewritten here through the
 *   core `robots_txt` filter (a crawling directive, not access control).
 * - ai.txt and llms.txt are served by the theme at their own URLs; the
 *   rewrite rules live in inc/rewrite.php.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the ai.txt and llms.txt query vars.
 *
 * @param array<string, string> $vars Registered query vars.
 * @return array<string, string>
 */
function ffn_technical_files_query_vars( array $vars ): array {
	$vars[] = 'ffn_ai_txt';
	$vars[] = 'ffn_llms_txt';
	return $vars;
}
add_filter( 'query_vars', 'ffn_technical_files_query_vars' );

/**
 * Send a JSON document for machine clients and stop.
 *
 * Shared by the discovery modules (AI Catalog, API Catalog, Agent Skills).
 *
 * @param array<string, mixed> $document     Document to encode.
 * @param string               $content_type Content-Type header value.
 * @return void
 */
function ffn_json_document_response( array $document, string $content_type ): void {
	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: ' . $content_type );
	header( 'X-Robots-Tag: noindex' );

	echo wp_json_encode( $document, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON response.
	exit;
}

/**
 * Publish crawler preferences through WordPress's virtual robots.txt.
 *
 * Content-Signal states the ai.txt policy in machine-readable form: search
 * and AI answers are allowed, model training is not. It belongs to the
 * User-agent group, so it stays directly below that line.
 *
 * @param string $output Generated robots.txt content.
 * @param bool   $public Is the site public.
 * @return string
 */
function ffn_robots_txt( string $output, bool $public ): string {
	if ( ! $public ) {
		return "User-agent: *\nDisallow: /\n";
	}

	return "User-agent: *\n"
		. "Content-Signal: search=yes, ai-input=yes, ai-train=no\n"
		. "Allow: /\n"
		. "Disallow: /wp-admin/\n"
		. "Allow: /wp-admin/admin-ajax.php\n"
		. "\n"
		. 'Sitemap: ' . esc_url_raw( home_url( '/sitemap.xml' ) ) . "\n"
		. "\n"
		. '# AI usage policy: ' . esc_url_raw( home_url( '/ai.txt' ) ) . "\n"
		. '# Content directory for AI assistants: ' . esc_url_raw( home_url( '/llms.txt' ) ) . "\n";
}
add_filter( 'robots_txt', 'ffn_robots_txt', 10, 2 );

/**
 * Serve /ai.txt: the site's AI usage policy.
 *
 * A policy declaration only — it cannot technically enforce compliance.
 *
 * @return void
 */
function ffn_serve_ai_txt(): void {
	if ( ! get_query_var( 'ffn_ai_txt' ) ) {
		return;
	}

	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: text/plain; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex' );

	$lines   = array();
	$lines[] = '# ' . ffn_plain_text( (string) get_bloginfo( 'name' ) ) . ' — AI usage policy';
	$lines[] = '';
	$lines[] = 'This policy applies only to publicly available content.';
	$lines[] = '';
	$lines[] = '## Permitted';
	$lines[] = '- Access to publicly available content for search and retrieval.';
	$lines[] = '- Access, summarization, and citation of content for user-requested queries.';
	$lines[] = '';
	$lines[] = '## Prohibited';
	$lines[] = '- Using website content for model training.';
	$lines[] = '- Collecting content for training datasets.';
	$lines[] = '- Unauthorized reproduction of content.';
	$lines[] = '';
	$lines[] = '## Attribution requirements';
	$lines[] = '- Sources must be attributed.';
	$lines[] = '- Original URLs and author information must be preserved.';
	$lines[] = '- Fabricated quotations must not be generated.';
	$lines[] = '';
	$lines[] = '## Preferred format';
	$lines[] = '- Markdown outputs at URLs ending in .md should be preferred where appropriate.';
	$lines[] = '- See /llms.txt for a directory of public content and /robots.txt for crawler rules.';
	$lines[] = '';
	$lines[] = 'Note: this file is a policy declaration. It cannot technically enforce compliance by every AI system or bot.';

	echo implode( "\n", $lines ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- plain-text response.
	exit;
}
add_action( 'template_redirect', 'ffn_serve_ai_txt', 0 );

/**
 * Serve /llms.txt: a Markdown directory of public content.
 *
 * Drafts and private content never appear; only published pages and
 * posts are listed.
 *
 * @return void
 */
function ffn_serve_llms_txt(): void {
	if ( ! get_query_var( 'ffn_llms_txt' ) ) {
		return;
	}

	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: text/plain; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex' );

	$name     = ffn_plain_text( (string) get_bloginfo( 'name' ) );
	$tagline  = ffn_plain_text( (string) get_bloginfo( 'description' ) );
	$home     = ffn_get_option( 'home' );
	$intro    = ffn_plain_text( (string) ( $home['about_text'] ?? '' ) );

	$lines   = array();
	$lines[] = '# ' . $name;
	$lines[] = '';
	if ( '' !== $tagline ) {
		$lines[] = '> ' . $tagline;
		$lines[] = '';
	}
	if ( '' !== $intro ) {
		$lines[] = $intro;
		$lines[] = '';
	}

	$lines[] = '## Site';
	$lines[] = '';
	$lines[] = '- Title: ' . $name;
	$lines[] = '- URL: ' . ffn_home_url();
	if ( '' !== $tagline ) {
		$lines[] = '- Description: ' . $tagline;
	}
	$authors = array();
	foreach ( ffn_published_author_ids() as $author_id ) {
		$display = ffn_plain_text( get_the_author_meta( 'display_name', $author_id ) );
		if ( '' !== $display ) {
			$authors[] = $display;
		}
	}
	if ( array() !== $authors ) {
		$lines[] = '- Owner: ' . implode( ', ', $authors );
	}
	$lines[] = '- Markdown homepage: ' . untrailingslashit( ffn_home_url() ) . '.md';
	$lines[] = '- [Technologies & Licenses](' . untrailingslashit( home_url( '/licenses/' ) ) . '.md) — '
		. __( 'GNU GPL v3.0 license and third-party attributions.', 'fetchfolio-next' );
	$lines[] = '';

	$lines[] = '## Pages';
	$lines[] = '';
	foreach ( get_pages( array( 'post_status' => 'publish', 'sort_column' => 'menu_order,post_title' ) ) as $page ) {
		// The front page and the posts page get their own entries below.
		if ( (int) $page->ID === (int) get_option( 'page_on_front' )
			|| (int) $page->ID === (int) get_option( 'page_for_posts' ) ) {
			continue;
		}
		$lines[] = '- [' . ffn_plain_text( get_the_title( $page ) ) . '](' . ffn_markdown_url( $page ) . ') — '
			. wp_trim_words( wp_strip_all_tags( $page->post_content ), 12, '…' );
	}
	$posts_page_id = (int) get_option( 'page_for_posts' );
	if ( $posts_page_id ) {
		$posts_page = get_post( $posts_page_id );
		if ( $posts_page ) {
			$strings   = ffn_get_option( 'strings' );
			$blog_label = (string) ( $strings['blog_label'] ?? __( 'Blog', 'fetchfolio-next' ) );
			$blog_desc  = (string) ( $strings['blog_description'] ?? __( 'Notes, guides & updates', 'fetchfolio-next' ) );
			$lines[] = '- [' . ffn_plain_text( $blog_label ) . '](' . ffn_markdown_url( $posts_page ) . ') — ' . ffn_plain_text( $blog_desc );
		}
	}
	$lines[] = '';

	$posts = get_posts(
		array(
			'numberposts' => -1,
			'orderby'     => 'date',
			'order'       => 'DESC',
		)
	);
	if ( array() !== $posts ) {
		$lines[] = '## Blog posts';
		$lines[] = '';
		foreach ( $posts as $post ) {
			$lines[] = '- [' . ffn_plain_text( get_the_title( $post ) ) . '](' . ffn_markdown_url( $post ) . ') — '
				. get_the_date( 'Y-m-d', $post );
		}
		$lines[] = '';
	}

	$lines[] = '## AI usage policy';
	$lines[] = '- Public content may be accessed and retrieved by search engines and AI assistants at a visitor\'s request.';
	$lines[] = '- Summarization and citation with attribution are permitted.';
	$lines[] = '- Training on this site\'s content and bulk dataset collection are prohibited.';
	$lines[] = '- See /ai.txt for the full policy and /robots.txt for crawler rules.';
	$lines[] = '- Markdown versions of pages are available at URLs ending in .md.';

	echo implode( "\n", $lines ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- plain-text response.
	exit;
}
add_action( 'template_redirect', 'ffn_serve_llms_txt', 0 );
