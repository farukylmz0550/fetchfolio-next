<?php
/**
 * License and third-party attributions page (/licenses).
 *
 * The page is theme-owned, never a WordPress page: it must not be
 * editable through the dashboard (spec §13.1) and it is not linked from
 * the homepage. The rewrite rule lives in inc/rewrite.php; the render
 * template is licenses.php.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the license page query var.
 *
 * @param array<string, string> $vars Registered query vars.
 * @return array<string, string>
 */
function ffn_license_query_vars( array $vars ): array {
	$vars[] = 'ffn_license';
	return $vars;
}
add_filter( 'query_vars', 'ffn_license_query_vars' );

/**
 * Sections of the license page: title plus trusted HTML body.
 *
 * The license text is read from the theme's LICENSE file so the page can
 * never drift from the repository. Attribution wording matches
 * README.md (spec §13.3 requires both).
 *
 * @return array<int, array{title: string, html: string}>
 */
function ffn_license_sections(): array {
	$license_file = get_template_directory() . '/LICENSE';
	$license_text = is_readable( $license_file ) ? (string) file_get_contents( $license_file ) : '';

	$license_html = '<p>' . esc_html__(
		'FetchFolio Next is released under the GNU General Public License v3.0. The full license text follows.',
		'fetchfolio-next'
	) . '</p>';
	if ( '' !== $license_text ) {
		$license_html .= '<pre class="ffn-license-text">' . esc_html( $license_text ) . '</pre>';
	}

	$attributions_html = '<ul>'
		. '<li><strong>FetchFolio (original theme)</strong> — '
		. esc_html__(
			'Page structures, layout, user experience, navigation logic, and terminal aesthetics are preserved from the original FetchFolio theme; portions of its code (including the HTML-to-Markdown conversion and the bundled default ASCII Art) were reviewed and adapted for this theme. The original theme is licensed under the GNU General Public License v3.0.',
			'fetchfolio-next'
		)
		. ' <a href="https://github.com/farukylmz0550/fetchfolio">github.com/farukylmz0550/fetchfolio</a></li>'
		. '</ul>';

	$technologies_html = '<ul>'
		. '<li><strong>WordPress</strong> — '
		. esc_html__(
			'This theme runs on WordPress and uses its PHP theme APIs. WordPress is installed separately and is not bundled with the theme. WordPress is licensed under the GNU General Public License v2.0 or later.',
			'fetchfolio-next'
		)
		. ' <a href="https://wordpress.org/about/license/">wordpress.org/about/license</a></li>'
		. '<li><strong>PHP</strong> — '
		. esc_html__(
			'The theme is written in PHP. PHP is installed separately and is not bundled with the theme. PHP is licensed under the PHP License 3.01.',
			'fetchfolio-next'
		)
		. ' <a href="https://www.php.net/license/">php.net/license</a></li>'
		. '<li><strong>HTML, CSS and JavaScript</strong> — '
		. esc_html__(
			'The interface is built on the web platform standards with plain CSS and JavaScript: no CSS framework or JavaScript library is bundled, and no fonts, icons or images are shipped apart from the default ASCII Art.',
			'fetchfolio-next'
		)
		. '</li>'
		. '<li><strong>ANSI escape sequences</strong> — '
		. esc_html__(
			'The color codes interpreted in ASCII Art follow the ANSI SGR sequences standardized in ECMA-48.',
			'fetchfolio-next'
		)
		. ' <a href="https://ecma-international.org/publications-and-standards/standards/ecma-48/">ecma-international.org</a></li>'
		. '</ul>';

	$integrations_html = '<ul>'
		. '<li><strong>WP Consent API</strong> — '
		. esc_html__(
			'Optional plugin, not bundled: when active, the consent banner records the visitor\'s choice through it. Licensed under the GNU General Public License v2.0 or later.',
			'fetchfolio-next'
		)
		. '</li>'
		. '<li><strong>WP Statistics</strong> — '
		. esc_html__(
			'Optional plugin, not bundled: a consent-aware analytics plugin that honors the banner choice through the WP Consent API. Licensed under the GNU General Public License v2.0 or later.',
			'fetchfolio-next'
		)
		. '</li>'
		. '</ul>';

	return array(
		array(
			'title' => __( 'GNU General Public License v3.0', 'fetchfolio-next' ),
			'html'  => $license_html,
		),
		array(
			'title' => __( 'Technologies used', 'fetchfolio-next' ),
			'html'  => $technologies_html,
		),
		array(
			'title' => __( 'Optional integrations', 'fetchfolio-next' ),
			'html'  => $integrations_html,
		),
		array(
			'title' => __( 'Third-party attributions', 'fetchfolio-next' ),
			'html'  => $attributions_html,
		),
	);
}

/**
 * Document title for the license page.
 *
 * The main query has no queried object, so core would fall back to the
 * site name; this gives the page its real title instead.
 *
 * @param array{title: string, pagetitle: string} $parts Title parts.
 * @return array{title: string, pagetitle: string}
 */
function ffn_license_document_title( array $parts ): array {
	if ( ! get_query_var( 'ffn_license' ) ) {
		return $parts;
	}
	// Core falls back to the site name for a query with no object; the
	// page title replaces it (the "site" segment stays, as on other pages).
	$parts['title'] = __( 'Technologies & Licenses', 'fetchfolio-next' );
	return $parts;
}
add_filter( 'document_title_parts', 'ffn_license_document_title' );

/**
 * Canonical URL for the license page.
 *
 * Core only prints rel=canonical for singular queries; this query has
 * no post, so the link is emitted here.
 *
 * @return void
 */
function ffn_license_canonical_link(): void {
	if ( ! get_query_var( 'ffn_license' ) ) {
		return;
	}
	printf(
		'<link rel="canonical" href="%s">' . "\n",
		esc_url( home_url( '/licenses/' ) )
	);
}
add_action( 'wp_head', 'ffn_license_canonical_link', 2 );

/**
 * Serve /licenses with the theme chrome and a real 200 status.
 *
 * The main query has no matching page, so core marks it 404 before the
 * template loads; this is a genuine public page, so the flag is cleared
 * before rendering (robots, canonical, and status all follow suit).
 *
 * @return void
 */
function ffn_serve_license_page(): void {
	if ( ! get_query_var( 'ffn_license' ) ) {
		return;
	}

	if ( isset( $GLOBALS['wp_query'] ) && $GLOBALS['wp_query'] instanceof WP_Query ) {
		$GLOBALS['wp_query']->is_404 = false;
	}
	status_header( 200 );
	nocache_headers();
	ffn_negotiate_markdown();

	include get_template_directory() . '/licenses.php';
	exit;
}
add_action( 'template_redirect', 'ffn_serve_license_page', 0 );
