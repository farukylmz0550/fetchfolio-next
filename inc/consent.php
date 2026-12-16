<?php
/**
 * Consent integration (WP Consent API).
 *
 * The theme's consent banner is the site's consent management provider:
 * it declares an opt-in consent model and records the visitor's choice
 * through the WP Consent API when that plugin is active, so consent-aware
 * plugins (WP Statistics, for example) can honor it. Without the plugin
 * nothing changes: the banner keeps its own browser memory.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the WP Consent API plugin provides its consent functions.
 *
 * @return bool
 */
function ffn_consent_api_active(): bool {
	return function_exists( 'wp_has_consent' ) && function_exists( 'wp_set_consent' );
}

/**
 * Declare the opt-in consent type used by the banner.
 *
 * Opt-in means no consent-requiring cookie is set before the visitor
 * chooses. A consent management plugin that already declared a type keeps
 * it; the banner only fills the gap.
 *
 * @param string $type Current consent type.
 * @return string
 */
function ffn_consent_type( string $type ): string {
	return '' === $type ? 'optin' : $type;
}

if ( ffn_consent_api_active() ) {
	add_filter( 'wp_get_consent_type', 'ffn_consent_type' );
}
