<?php
/**
 * FetchFolio Next theme bootstrap.
 *
 * Loads the theme modules. No presentation logic lives here.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FETCHFOLIO_NEXT_VERSION', '1.6.0' );

$fetchfolio_next_modules = array(
	'/inc/options.php',
	'/inc/setup.php',
	'/inc/assets.php',
	'/inc/template-tags.php',
	'/inc/ascii-colors.php',
	'/inc/color-profiles.php',
	'/inc/colors.php',
	'/inc/typography.php',
	'/inc/rewrite.php',
	'/inc/comments.php',
	'/inc/consent.php',
	'/inc/markdown.php',
	'/inc/technical-files.php',
	'/inc/ai-catalog.php',
	'/inc/api-catalog.php',
	'/inc/agent-skills.php',
	'/inc/site-files.php',
	'/inc/sitemap.php',
	'/inc/seo.php',
	'/inc/social-meta.php',
	'/inc/image-alt.php',
	'/inc/license-page.php',
	'/inc/starter-content.php',
	'/inc/settings-page.php',
	'/inc/settings-transfer.php',
);

foreach ( $fetchfolio_next_modules as $fetchfolio_next_module ) {
	require get_template_directory() . $fetchfolio_next_module;
}
