<?php
/**
 * Site metadata files: humans.txt, security.txt, manifest.webmanifest.
 *
 * - humans.txt credits the humans behind the site.
 * - security.txt (RFC 9116) gives a security contact; served at the
 *   canonical /.well-known/security.txt and the legacy /security.txt.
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
	$vars[] = 'ffn_humans_txt';
	$vars[] = 'ffn_security_txt';
	$vars[] = 'ffn_manifest';
	return $vars;
}
add_filter( 'query_vars', 'ffn_site_files_query_vars' );

/**
 * Contact address of the site administrator.
 *
 * @return string
 */
function ffn_site_contact_email(): string {
	return sanitize_email( (string) get_option( 'admin_email' ) );
}

/**
 * Serve /humans.txt.
 *
 * @return void
 */
function ffn_serve_humans_txt(): void {
	if ( ! get_query_var( 'ffn_humans_txt' ) ) {
		return;
	}

	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: text/plain; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex' );

	$lines   = array();
	$lines[] = '/* TEAM */';
	$lines[] = 'Owner: ' . ffn_plain_text( (string) get_bloginfo( 'name' ) );
	$email   = ffn_site_contact_email();
	if ( '' !== $email ) {
		$lines[] = 'Contact: ' . $email;
	}
	$lines[] = 'Site: ' . ffn_home_url();
	$lines[] = '';
	$lines[] = '/* SITE */';
	$lines[] = 'Language: ' . get_bloginfo( 'language' );
	$lines[] = 'Doctype: HTML5';
	$lines[] = 'Software: WordPress, FetchFolio Next';

	echo implode( "\n", $lines ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- plain-text response.
	exit;
}
add_action( 'template_redirect', 'ffn_serve_humans_txt', 0 );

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
	$email   = ffn_site_contact_email();
	if ( '' !== $email ) {
		$lines[] = 'Contact: mailto:' . $email;
	}
	$lines[] = 'Expires: ' . $expires;
	$lines[] = 'Preferred-Languages: ' . substr( (string) get_bloginfo( 'language' ), 0, 2 );
	$lines[] = 'Canonical: ' . $canonical;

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
