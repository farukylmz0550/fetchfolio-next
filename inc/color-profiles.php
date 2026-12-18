<?php
/**
 * Named user color profiles.
 *
 * The Colors tab can save the current interface palette under a name and
 * apply or delete it later. Profiles live in their own `ffn_profiles`
 * option group so they are exported and imported with the other settings.
 * Every name and color is sanitized on the way in and out.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Maximum number of profiles kept from an import.
 */
const FFN_MAX_COLOR_PROFILES = 50;

/**
 * Saved color profiles with validated names and palettes.
 *
 * @return array<string, array<string, string>>
 */
function ffn_color_profiles(): array {
	$raw = ffn_get_option( 'profiles' );
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$fallback = ffn_color_presets()['terminal'];
	$profiles = array();

	foreach ( $raw as $name => $palette ) {
		$name = trim( sanitize_text_field( (string) $name ) );
		if ( '' === $name || ! is_array( $palette ) ) {
			continue;
		}
		$profiles[ $name ] = ffn_sanitize_palette( $palette, $fallback );
	}

	return $profiles;
}

/**
 * Save one profile, replacing a profile with the same name.
 *
 * @param string                $name    Profile name.
 * @param array<string, string> $palette Palette to store.
 * @return bool Whether a profile was stored.
 */
function ffn_color_profiles_save( string $name, array $palette ): bool {
	$name = trim( sanitize_text_field( $name ) );
	if ( '' === $name ) {
		return false;
	}

	$profiles          = ffn_color_profiles();
	$profiles[ $name ] = ffn_sanitize_palette( $palette, ffn_color_presets()['terminal'] );
	ffn_update_option( 'profiles', $profiles );

	return true;
}

/**
 * Delete one profile by name.
 *
 * @param string $name Profile name.
 * @return void
 */
function ffn_color_profiles_delete( string $name ): void {
	$name     = trim( sanitize_text_field( $name ) );
	$profiles = ffn_color_profiles();
	unset( $profiles[ $name ] );
	ffn_update_option( 'profiles', $profiles );
}

/**
 * Validate imported profiles.
 *
 * Unknown keys are dropped, invalid colors fall back to the terminal
 * preset, and the list is capped so a malformed file cannot bloat the
 * option.
 *
 * @param mixed $raw Decoded JSON value of the profiles group.
 * @return array<string, array<string, string>>
 */
function ffn_sanitize_color_profiles( $raw ): array {
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$fallback = ffn_color_presets()['terminal'];
	$profiles = array();

	foreach ( $raw as $name => $palette ) {
		$name = trim( sanitize_text_field( (string) $name ) );
		if ( '' === $name || ! is_array( $palette ) ) {
			continue;
		}
		$profiles[ $name ] = ffn_sanitize_palette( $palette, $fallback );
		if ( count( $profiles ) >= FFN_MAX_COLOR_PROFILES ) {
			break;
		}
	}

	return $profiles;
}
