<?php
/**
 * Site metadata files: security.txt and manifest.webmanifest.
 *
 * - security.txt (RFC 9116) gives the theme creator's security contact;
 *   served at the canonical /.well-known/security.txt and /security.txt.
 * - manifest.webmanifest describes the site for installable contexts;
 *   its <link> and the theme color are printed in the document head.
 *
 * The rewrite rules live in inc/rewrite.php.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the query vars of the site metadata files.
 *
 * @param array<string, string> $vars Registered query vars.
 * @return array<string, string>
 */
function ffn_site_files_query_vars( array $vars ): array {
	$vars[] = 'ffn_security_txt';
	$vars[] = 'ffn_manifest';
	return $vars;
}
add_filter( 'query_vars', 'ffn_site_files_query_vars' );

/**
 * Serve /security.txt and /.well-known/security.txt (RFC 9116).
 *
 * @return void
 */
function ffn_serve_security_txt(): void {
	if ( ! get_query_var( 'ffn_security_txt' ) ) {
		return;
	}

	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: text/plain; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex' );

	$canonical = home_url( '/.well-known/security.txt' );
	$expires   = gmdate( 'Y-m-d\TH:i:s\Z', time() + ( 364 * DAY_IN_SECONDS ) );

	$lines   = array();
	$lines[] = 'Contact: mailto:farukylmz0550@gmail.com';
	$lines[] = 'Expires: ' . $expires;
	$lines[] = 'Preferred-Languages: ' . substr( (string) get_bloginfo( 'language' ), 0, 2 );
	$lines[] = 'Canonical: ' . $canonical;
	$lines[] = '';
	$lines[] = '# FetchFolio Next theme creator';

	echo implode( "\n", $lines ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- plain-text response.
	exit;
}
add_action( 'template_redirect', 'ffn_serve_security_txt', 0 );

/**
 * Serve /manifest.webmanifest.
 *
 * @return void
 */
function ffn_serve_manifest(): void {
	if ( ! get_query_var( 'ffn_manifest' ) ) {
		return;
	}

	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: application/manifest+json; charset=UTF-8' );

	$palette = ffn_color_palette();
	$name    = ffn_plain_text( (string) get_bloginfo( 'name' ) );

	$icons = array();
	foreach ( array( 192, 512 ) as $size ) {
		$icon = get_site_icon_url( $size );
		if ( $icon ) {
			$icons[] = array(
				'src'     => $icon,
				'sizes'   => $size . 'x' . $size,
				'type'    => 'image/png',
				'purpose' => 'any',
			);
		}
	}

	$manifest = array(
		'name'             => $name,
		'short_name'       => $name,
		'description'      => ffn_plain_text( (string) get_bloginfo( 'description' ) ),
		'lang'             => get_bloginfo( 'language' ),
		'start_url'        => (string) ( wp_parse_url( ffn_home_url(), PHP_URL_PATH ) ?: '/' ),
		'scope'            => (string) ( wp_parse_url( home_url( '/' ), PHP_URL_PATH ) ?: '/' ),
		'display'          => 'standalone',
		'background_color' => $palette['bg'],
		'theme_color'      => $palette['bar'],
		'icons'            => $icons,
	);

	echo wp_json_encode( $manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); // phpcs:ignore WordPress.Security.EscapeOutput -- JSON response.
	exit;
}
add_action( 'template_redirect', 'ffn_serve_manifest', 0 );

/**
 * Print the manifest link and the theme color in the document head.
 *
 * @return void
 */
function ffn_manifest_head_links(): void {
	$palette = ffn_color_palette();

	printf( '<link rel="manifest" href="%s">' . "\n", esc_url( home_url( '/manifest.webmanifest' ) ) );
	printf( '<meta name="theme-color" content="%s">' . "\n", esc_attr( $palette['bar'] ) );
}
add_action( 'wp_head', 'ffn_manifest_head_links', 2 );
