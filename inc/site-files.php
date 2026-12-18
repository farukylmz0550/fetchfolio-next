<?php
/**
 * Site metadata files: security.txt.
 *
 * security.txt (RFC 9116) gives the theme creator's security contact;
 * it is served at the canonical /.well-known/security.txt and
 * /security.txt.
 *
 * The rewrite rules live in inc/rewrite.php.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the query var of security.txt.
 *
 * @param array<string, string> $vars Registered query vars.
 * @return array<string, string>
 */
function ffn_site_files_query_vars( array $vars ): array {
	$vars[] = 'ffn_security_txt';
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
