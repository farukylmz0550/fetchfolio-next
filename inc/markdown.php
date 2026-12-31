<?php
/**
 * Markdown companion URLs (.md).
 *
 * Public pages, posts, the blog index, and the homepage are served as
 * plain Markdown at their .md URL (e.g. /about.md, /blog/<slug>.md,
 * /home.md). The HTML-to-Markdown converter is adapted from the original
 * FetchFolio and extended with tables, ordered lists, and code-block
 * languages.
 *
 * The regular page URLs also negotiate: a client that asks for
 * text/markdown in its Accept header gets the same Markdown there, and
 * both representations carry "Vary: Accept" so caches keep them apart.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Markdown query var.
 *
 * @param array<string, string> $vars Registered query vars.
 * @return array<string, string>
 */
function ffn_markdown_query_vars( array $vars ): array {
	$vars[] = 'ffn_markdown';
	return $vars;
}
add_filter( 'query_vars', 'ffn_markdown_query_vars' );

/**
 * Absolute .md URL for a post, page, or the posts page.
 *
 * @param WP_Post $post Post object.
 * @return string
 */
function ffn_markdown_url( WP_Post $post ): string {
	return untrailingslashit( get_permalink( $post ) ) . '.md';
}

/**
 * Convert an HTML fragment into Markdown.
 *
 * Adapted from the original FetchFolio's converter (GPL-3.0, relicensed
 * by the author) and extended: tables render as GitHub-flavored tables,
 * ordered lists keep their numbering, code blocks keep their language
 * class, and body H1 headings become H2 because the document title is
 * the H1.
 *
 * @param string $html HTML fragment.
 * @return string Markdown text.
 */
function ffn_html_to_markdown( string $html ): string {
	if ( ! class_exists( 'DOMDocument' ) ) {
		return trim( wp_strip_all_tags( $html ) );
	}

	$previous = libxml_use_internal_errors( true );
	$document = new DOMDocument( '1.0', 'UTF-8' );
	$document->loadHTML(
		'<?xml encoding="UTF-8"><div>' . $html . '</div>',
		LIBXML_NONET | LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
	);
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );

	$children = static function ( $node ) use ( &$convert ): string {
		$out = '';
		foreach ( $node->childNodes as $child ) {
			$out .= $convert( $child );
		}
		return $out;
	};

	$convert = static function ( $node ) use ( &$convert, &$children ): string {
		if ( XML_TEXT_NODE === $node->nodeType ) {
			return (string) $node->nodeValue;
		}
		if ( XML_ELEMENT_NODE !== $node->nodeType ) {
			return '';
		}

		$tag   = strtolower( $node->nodeName );
		$inner = trim( $children( $node ) );

		switch ( $tag ) {
			case 'h1':
			case 'h2':
			case 'h3':
			case 'h4':
			case 'h5':
			case 'h6':
				// The document title is the H1; body H1s become H2.
				$level = max( 2, (int) substr( $tag, 1 ) );
				return "\n\n" . str_repeat( '#', $level ) . ' ' . $inner . "\n\n";

			case 'p':
			case 'div':
				return '' === $inner ? '' : "\n\n" . $inner . "\n\n";

			case 'br':
				return "  \n";

			case 'strong':
			case 'b':
				return '' === $inner ? '' : '**' . $inner . '**';

			case 'em':
			case 'i':
				return '' === $inner ? '' : '*' . $inner . '*';

			case 'code':
				return '`' . (string) $node->textContent . '`';

			case 'pre':
				$lang = '';
				foreach ( $node->childNodes as $child ) {
					if ( XML_ELEMENT_NODE === $child->nodeType && 'code' === strtolower( $child->nodeName ) ) {
						if ( preg_match( '/(?:language|lang)-([\w#+-]+)/i', (string) $child->getAttribute( 'class' ), $matches ) ) {
							$lang = $matches[1];
						}
						break;
					}
				}
				return "\n\n```{$lang}\n" . trim( (string) $node->textContent ) . "\n```\n\n";

			case 'a':
				$href = trim( (string) $node->getAttribute( 'href' ) );
				return '' === $href ? $inner : '[' . $inner . '](' . $href . ')';

			case 'img':
				$src = trim( (string) $node->getAttribute( 'src' ) );
				if ( '' === $src ) {
					return '';
				}
				return '![' . (string) $node->getAttribute( 'alt' ) . '](' . $src . ')';

			case 'li':
				// Indent continuation lines so nested lists stay nested.
				return '- ' . str_replace( "\n", "\n  ", $inner ) . "\n";

			case 'ul':
				return "\n" . $inner . "\n";

			case 'ol':
				$out   = "\n";
				$index = 0;
				foreach ( $node->childNodes as $child ) {
					if ( XML_ELEMENT_NODE !== $child->nodeType || 'li' !== strtolower( $child->nodeName ) ) {
						continue;
					}
					++$index;
					// "N. " is three characters wide; match the indent.
					$item = str_replace( "\n", "\n   ", trim( $children( $child ) ) );
					$out .= $index . '. ' . $item . "\n";
				}
				return $out . "\n";

			case 'table':
				$rows = array();
				foreach ( $node->getElementsByTagName( 'tr' ) as $row ) {
					$cells = array();
					foreach ( $row->childNodes as $cell ) {
						if ( XML_ELEMENT_NODE !== $cell->nodeType ) {
							continue;
						}
						$cell_tag = strtolower( $cell->nodeName );
						if ( 'th' !== $cell_tag && 'td' !== $cell_tag ) {
							continue;
						}
						$cells[] = ffn_plain_text( $children( $cell ) );
					}
					if ( array() !== $cells ) {
						$rows[] = $cells;
					}
				}
				if ( array() === $rows ) {
					return $inner;
				}
				$width  = max( array_map( 'count', $rows ) );
				$md     = '';
				foreach ( $rows as $index => $cells ) {
					$cells = array_pad( $cells, $width, '' );
					$md   .= '| ' . implode( ' | ', $cells ) . " |\n";
					if ( 0 === $index ) {
						$md .= '|' . str_repeat( '---|', $width ) . "\n";
					}
				}
				return "\n\n" . $md . "\n";

			case 'blockquote':
				return "\n\n> " . str_replace( "\n", "\n> ", $inner ) . "\n\n";

			case 'hr':
				return "\n\n---\n\n";

			default:
				return $inner;
		}
	};

	$markdown = '';
	foreach ( $document->documentElement->childNodes as $child ) {
		$markdown .= $convert( $child );
	}
	$markdown = (string) preg_replace( "/\n{3,}/", "\n\n", $markdown );

	return trim( html_entity_decode( $markdown, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
}

/**
 * Markdown for the theme-managed homepage.
 *
 * Mirrors the HTML homepage (identity, intro, sections, social links)
 * since the front page has no post content of its own.
 *
 * @return string
 */
function ffn_markdown_for_home(): string {
	$identity = ffn_get_option( 'identity' );
	$user     = (string) ( $identity['user'] ?? 'fetch' );
	$host     = (string) ( $identity['host'] ?? 'folio' );

	$home  = ffn_get_option( 'home' );
	$intro = ffn_plain_text( (string) ( $home['about_text'] ?? '' ) );
	if ( '' === $intro ) {
		$intro = ffn_plain_text( (string) get_bloginfo( 'description' ) );
	}

	$lines   = array();
	$lines[] = '# ' . ffn_plain_text( (string) get_bloginfo( 'name' ) );
	$lines[] = '';
	$lines[] = '`' . $user . '@' . $host . '`';
	$lines[] = '';
	if ( '' !== $intro ) {
		$lines[] = $intro;
		$lines[] = '';
	}

	$sections = array();
	foreach ( ffn_home_nav_items() as $item ) {
		$sections[] = '- [' . ffn_plain_text( $item['title'] ) . '](' . ffn_markdown_url( $item['page'] ) . ') — ' . $item['excerpt'];
	}
	if ( array() !== $sections ) {
		$lines[] = '## Sections';
		$lines[] = '';
		$lines   = array_merge( $lines, $sections );
		$lines[] = '';
	}

	$social = ffn_social_links();
	if ( array() !== $social ) {
		$lines[] = '## Profiles';
		$lines[] = '';
		foreach ( $social as $link ) {
			$lines[] = '- [' . ffn_plain_text( $link['label'] ) . '](' . $link['url'] . ')';
		}
		$lines[] = '';
	}

	$lines[] = '---';
	$lines[] = '';
	$lines[] = '- Source: ' . ffn_home_url();

	return implode( "\n", $lines );
}

/**
 * Markdown for a blog post, including author and date metadata.
 *
 * @param WP_Post $post Post object.
 * @return string
 */
function ffn_markdown_for_post( WP_Post $post ): string {
	$body = ffn_html_to_markdown( (string) apply_filters( 'the_content', $post->post_content ) );

	$lines   = array();
	$lines[] = '# ' . ffn_plain_text( get_the_title( $post ) );
	$lines[] = '';
	$lines[] = '- Author: ' . ffn_plain_text( get_the_author_meta( 'display_name', (int) $post->post_author ) );
	$lines[] = '- Published: ' . get_the_date( 'Y-m-d', $post );
	if ( get_the_modified_date( 'Y-m-d', $post ) !== get_the_date( 'Y-m-d', $post ) ) {
		$lines[] = '- Updated: ' . get_the_modified_date( 'Y-m-d', $post );
	}
	$lines[] = '- Source: ' . get_permalink( $post );
	$lines[] = '';
	$lines[] = $body;

	return implode( "\n", $lines );
}

/**
 * Markdown for a regular page.
 *
 * @param WP_Post $page Page object.
 * @return string
 */
function ffn_markdown_for_page( WP_Post $page ): string {
	$body = ffn_html_to_markdown( (string) apply_filters( 'the_content', $page->post_content ) );

	$lines   = array();
	$lines[] = '# ' . ffn_plain_text( get_the_title( $page ) );
	$lines[] = '';
	$lines[] = '- Published: ' . get_the_date( 'Y-m-d', $page );
	$lines[] = '- Source: ' . get_permalink( $page );
	$lines[] = '';
	$lines[] = $body;

	return implode( "\n", $lines );
}

/**
 * Markdown for the blog index: a directory of published posts.
 *
 * @param WP_Post $posts_page The posts page.
 * @return string
 */
function ffn_markdown_for_blog_index( WP_Post $posts_page ): string {
	$posts = get_posts(
		array(
			'numberposts' => -1,
			'orderby'     => 'date',
			'order'       => 'DESC',
		)
	);

	$lines   = array();
	$lines[] = '# ' . ffn_plain_text( get_the_title( $posts_page ) );
	$lines[] = '';
	$lines[] = '- Source: ' . get_permalink( $posts_page );
	$lines[] = '';
	$lines[] = '## Posts';
	$lines[] = '';
	foreach ( $posts as $post ) {
		$lines[] = '- [' . ffn_plain_text( get_the_title( $post ) ) . '](' . ffn_markdown_url( $post ) . ') — ' . get_the_date( 'Y-m-d', $post );
	}

	return implode( "\n", $lines );
}

/**
 * Markdown for the theme-owned license and attributions page.
 *
 * @return string
 */
function ffn_markdown_for_license(): string {
	$lines   = array();
	$lines[] = '# ' . ffn_plain_text( __( 'Technologies & Licenses', 'fetchfolio-next' ) );
	$lines[] = '';
	$lines[] = '- Source: ' . home_url( '/licenses/' );
	$lines[] = '';
	foreach ( ffn_license_sections() as $section ) {
		$lines[] = '## ' . ffn_plain_text( $section['title'] );
		$lines[] = '';
		$lines[] = ffn_html_to_markdown( $section['html'] );
		$lines[] = '';
	}

	return implode( "\n", $lines );
}

/**
 * Markdown for any public post or page, including the homepage and the
 * posts page.
 *
 * @param WP_Post $post Post object.
 * @return string
 */
function ffn_markdown_for_object( WP_Post $post ): string {
	if ( (int) $post->ID === (int) get_option( 'page_on_front' ) ) {
		return ffn_markdown_for_home();
	}
	if ( (int) $post->ID === (int) get_option( 'page_for_posts' ) ) {
		return ffn_markdown_for_blog_index( $post );
	}
	if ( 'post' === $post->post_type ) {
		return ffn_markdown_for_post( $post );
	}
	return ffn_markdown_for_page( $post );
}

/**
 * Send a Markdown response body.
 *
 * A .md URL duplicates its HTML page and is kept out of search indexes. A
 * negotiated response shares the canonical URL, so it must not be marked
 * noindex: that would apply to the page itself.
 *
 * @param string       $markdown   Markdown text.
 * @param WP_Post|null $post       Post whose canonical URL to advertise.
 * @param bool         $negotiated Whether this answers a regular page URL.
 * @return void
 */
function ffn_markdown_response( string $markdown, ?WP_Post $post = null, bool $negotiated = false ): void {
	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: text/markdown; charset=UTF-8' );
	if ( ! $negotiated ) {
		header( 'X-Robots-Tag: noindex, follow' );
	}
	if ( $post ) {
		header( 'Link: <' . esc_url_raw( (string) wp_get_canonical_url( $post ) ) . '>; rel=canonical' );
	}
	echo $markdown . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- plain-text Markdown response.
	exit;
}

/**
 * Answer a missing .md URL with a plain-text 404.
 *
 * @return void
 */
function ffn_markdown_not_found(): void {
	status_header( 404 );
	nocache_headers();
	header( 'Content-Type: text/plain; charset=UTF-8' );
	echo __( 'Not found', 'fetchfolio-next' ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- plain-text response.
	exit;
}

/**
 * Serve the Markdown companion for the requested path.
 *
 * @return void
 */
function ffn_serve_markdown(): void {
	$path = (string) get_query_var( 'ffn_markdown' );
	if ( '' === $path ) {
		return;
	}
	$path = trim( sanitize_text_field( $path ), '/' );
	if ( '' === $path ) {
		ffn_markdown_not_found();
	}

	// The theme-owned license page is not a WordPress page.
	if ( 'licenses' === $path ) {
		ffn_markdown_response( ffn_markdown_for_license() );
	}

	if ( 0 === strpos( $path, 'blog/' ) ) {
		$slug = substr( $path, 5 );
		$post = '' !== $slug ? get_page_by_path( $slug, OBJECT, 'post' ) : null;
	} else {
		$post = get_page_by_path( $path, OBJECT, array( 'page', 'post' ) );
	}

	if ( ! $post instanceof WP_Post || ! is_post_publicly_viewable( $post ) || post_password_required( $post ) ) {
		ffn_markdown_not_found();
	}

	ffn_markdown_response( ffn_markdown_for_object( $post ), $post );
}
add_action( 'template_redirect', 'ffn_serve_markdown', 0 );

/**
 * Whether an Accept header prefers Markdown over HTML.
 *
 * text/markdown must be named explicitly: browsers and plain HTTP clients
 * send wildcards, and those keep getting HTML. On equal quality values
 * Markdown wins, because naming it at all is a deliberate request.
 *
 * @param string $accept Accept header value.
 * @return bool
 */
function ffn_accept_prefers_markdown( string $accept ): bool {
	$quality = array();
	foreach ( explode( ',', strtolower( $accept ) ) as $entry ) {
		$params = array_map( 'trim', explode( ';', $entry ) );
		$range  = (string) array_shift( $params );
		$q      = 1.0;
		foreach ( $params as $param ) {
			if ( preg_match( '/^q\s*=\s*([0-9.]+)$/', $param, $match ) ) {
				$q = min( 1.0, (float) $match[1] );
			}
		}
		$quality[ $range ] = max( $q, $quality[ $range ] ?? 0.0 );
	}

	$markdown = $quality['text/markdown'] ?? 0.0;
	$html     = $quality['text/html'] ?? $quality['text/*'] ?? $quality['*/*'] ?? 0.0;

	return $markdown > 0.0 && $markdown >= $html;
}

/**
 * Serve Markdown at a regular page URL when the client asks for it.
 *
 * Runs after the canonical redirects (priority 10), so only final URLs
 * negotiate. The license page exits earlier and calls this itself.
 *
 * @return void
 */
function ffn_negotiate_markdown(): void {
	if ( is_404() || is_feed() || is_embed() || is_preview() || is_paged() ) {
		return;
	}

	$post       = null;
	$is_license = (bool) get_query_var( 'ffn_license' );
	if ( ! $is_license ) {
		if ( is_singular( array( 'post', 'page' ) ) || ( is_home() && ! is_front_page() ) ) {
			$post = get_queried_object();
		}
		if ( ! $post instanceof WP_Post || ! is_post_publicly_viewable( $post ) || post_password_required( $post ) ) {
			return;
		}
	}

	// Sent with the HTML too: a cache must know that the answer depends on
	// the Accept header. Appended, so an existing Vary header survives.
	header( 'Vary: Accept', false );

	$accept = sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT'] ?? '' ) );
	if ( ! ffn_accept_prefers_markdown( $accept ) ) {
		return;
	}

	if ( $is_license ) {
		ffn_markdown_response( ffn_markdown_for_license(), null, true );
	}
	ffn_markdown_response( ffn_markdown_for_object( $post ), $post, true );
}
add_action( 'template_redirect', 'ffn_negotiate_markdown', 11 );

/**
 * Advertise the Markdown companion in the document head.
 *
 * @return void
 */
function ffn_markdown_alternate_link(): void {
	$url = '';
	if ( get_query_var( 'ffn_license' ) ) {
		$url = home_url( '/licenses/' );
	} elseif ( is_front_page() ) {
		$url = ffn_home_url();
	} elseif ( is_singular() ) {
		$url = (string) get_permalink();
	} elseif ( is_home() && (int) get_option( 'page_for_posts' ) ) {
		$url = (string) get_permalink( (int) get_option( 'page_for_posts' ) );
	}
	if ( '' === $url ) {
		return;
	}
	printf(
		'<link rel="alternate" type="text/markdown" href="%s">' . "\n",
		esc_url( untrailingslashit( $url ) . '.md' )
	);
}
add_action( 'wp_head', 'ffn_markdown_alternate_link', 2 );
